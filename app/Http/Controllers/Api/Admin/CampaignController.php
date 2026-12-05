<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\CallLog;
use App\Models\Campaign;
use App\Models\CampaignContact;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CampaignController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Campaign::with([
            'organization:id,name',
            'agent:id,name',
        ])->withCount('contacts');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('organization_id')) {
            $query->where(
                'organization_id',
                $request->organization_id
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(
            $query->latest()->paginate(
                $request->integer('per_page', 15)
            )
        );
    }

 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'exists:organizations,id',
            ],

            'agent_id' => [
                'nullable',
                'exists:agents,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $organization = Organization::findOrFail(
            $validated['organization_id']
        );

        if ($organization->status !== 'active') {
            return response()->json([
                'message' => 'Organization is inactive.',
            ], 422);
        }

        if (!empty($validated['agent_id'])) {
            $agent = Agent::findOrFail(
                $validated['agent_id']
            );

            if (
                $agent->organization_id != $organization->id ||
                $agent->status !== 'active'
            ) {
                return response()->json([
                    'message' => 'Selected agent is invalid or inactive.',
                ], 422);
            }
        }

        $campaign = Campaign::create([
            'organization_id' => $organization->id,
            'agent_id' => $validated['agent_id'] ?? null,
            'name' => $validated['name'],
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Campaign created successfully.',
            'campaign' => $campaign,
        ], 201);
    }

    
    public function show(Campaign $campaign)
    {
        $campaign->load([
            'organization:id,name',
            'agent:id,name',
        ]);

        $contacts = $campaign->contacts()
            ->latest()
            ->paginate(20);

        return response()->json([
            'campaign' => $campaign,
            'contacts' => $contacts,
        ]);
    }

   
    public function uploadContacts(
        Request $request,
        Campaign $campaign
    ) {
        if ($campaign->status !== 'draft') {
            return response()->json([
                'message' => 'Contacts can only be uploaded to draft campaigns.',
            ], 422);
        }

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:5120',
            ],
        ]);

        $file = fopen(
            $request->file('file')->getRealPath(),
            'r'
        );

        if (!$file) {
            return response()->json([
                'message' => 'Unable to read uploaded file.',
            ], 422);
        }

        $inserted = 0;
        $invalid = 0;
        $duplicates = 0;
        $seen = [];

        $firstRow = true;

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($file)) !== false) {
                $phone = trim($row[0] ?? '');

                if ($firstRow) {
                    $firstRow = false;

                    if (strtolower($phone) === 'phone_number') {
                        continue;
                    }
                }

               
                if (!preg_match('/^\+[1-9]\d{7,14}$/', $phone)) {
                    $invalid++;
                    continue;
                }

                if (isset($seen[$phone])) {
                    $duplicates++;
                    continue;
                }

                $seen[$phone] = true;

                $exists = CampaignContact::where(
                    'campaign_id',
                    $campaign->id
                )->where(
                    'phone_number',
                    $phone
                )->exists();

                if ($exists) {
                    $duplicates++;
                    continue;
                }

                CampaignContact::create([
                    'campaign_id' => $campaign->id,
                    'phone_number' => $phone,
                    'status' => 'queued',
                ]);

                $inserted++;
            }

            fclose($file);

            $campaign->increment(
                'total_contacts',
                $inserted
            );

            DB::commit();

            return response()->json([
                'message' => 'CSV contacts imported successfully.',
                'inserted' => $inserted,
                'invalid' => $invalid,
                'duplicates' => $duplicates,
                'total_contacts' => $campaign->fresh()->total_contacts,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            if (is_resource($file)) {
                fclose($file);
            }

            throw $e;
        }
    }


   
    public function start(Campaign $campaign)
    {
        if ($campaign->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft campaigns can be started.',
            ], 422);
        }

        if (!$campaign->contacts()->exists()) {
            return response()->json([
                'message' => 'Please upload contacts before starting.',
            ], 422);
        }

        $campaign->update([
            'status' => 'running',
            'started_at' => now(),
        ]);

        return response()->json([
            'message' => 'Demo campaign started.',
            'campaign' => $campaign->fresh(),
        ]);
    }

    
    public function pause(Campaign $campaign)
    {
        if ($campaign->status !== 'running') {
            return response()->json([
                'message' => 'Only running campaigns can be paused.',
            ], 422);
        }

        $campaign->update([
            'status' => 'paused',
        ]);

        return response()->json([
            'message' => 'Campaign paused successfully.',
            'campaign' => $campaign->fresh(),
        ]);
    }

    
    public function resume(Campaign $campaign)
    {
        if ($campaign->status !== 'paused') {
            return response()->json([
                'message' => 'Only paused campaigns can be resumed.',
            ], 422);
        }

        $campaign->update([
            'status' => 'running',
        ]);

        return response()->json([
            'message' => 'Campaign resumed successfully.',
            'campaign' => $campaign->fresh(),
        ]);
    }

    
    public function stop(Campaign $campaign)
    {
        if (!in_array($campaign->status, [
            'running',
            'paused',
            'queued',
        ])) {
            return response()->json([
                'message' => 'Campaign cannot be stopped in its current state.',
            ], 422);
        }

        $campaign->update([
            'status' => 'stopped',
            'ended_at' => now(),
        ]);

        return response()->json([
            'message' => 'Campaign stopped successfully.',
            'campaign' => $campaign->fresh(),
        ]);
    }

    
    public function processDemoBatch(Campaign $campaign)
    {
        if ($campaign->status !== 'running') {
            return response()->json([
                'message' => 'Campaign must be running to process demo calls.',
            ], 422);
        }

        $processed = 0;
        $completed = 0;
        $failed = 0;

        DB::transaction(function () use (
            $campaign,
            &$processed,
            &$completed,
            &$failed
        ) {
            $contacts = $campaign->contacts()
                ->where('status', 'queued')
                ->limit(10)
                ->get();

            foreach ($contacts as $contact) {
                $outcome = fake()->randomElement([
                    'completed',
                    'completed',
                    'completed',
                    'failed',
                    'no_answer',
                ]);

                $duration = $outcome === 'completed'
                    ? fake()->numberBetween(20, 300)
                    : 0;

                $cost = round($duration * 0.15, 2);
                $revenue = round($duration * 0.25, 2);

                if ($outcome !== 'completed') {
                    $cost = 0;
                    $revenue = 0;
                }

                $contact->update([
                    'status' => $outcome,
                    'duration' => $duration,
                    'company_cost' => $cost,
                    'charged_amount' => $revenue,
                    'result' => $outcome === 'completed'
                        ? 'Demo call completed successfully'
                        : 'Demo call ' . str_replace('_', ' ', $outcome),
                    'called_at' => now(),
                ]);

                CallLog::create([
                    'organization_id' => $campaign->organization_id,
                    'agent_id' => $campaign->agent_id,
                    'call_id' => 'CAMPAIGN-' . $campaign->id . '-' . $contact->id,
                    'phone_number' => $contact->phone_number,
                    'call_type' => 'outbound',
                    'status' => $outcome,
                    'duration' => $duration,
                    'company_cost' => $cost,
                    'charged_amount' => $revenue,
                    'profit' => round($revenue - $cost, 2),
                    'called_at' => now(),
                ]);

                $processed++;

                if ($outcome === 'completed') {
                    $completed++;
                } else {
                    $failed++;
                }
            }

            $campaign->increment('processed_contacts', $processed);
            $campaign->increment('completed_calls', $completed);
            $campaign->increment('failed_calls', $failed);

            $remaining = $campaign->contacts()
                ->where('status', 'queued')
                ->exists();

            if (!$remaining) {
                $campaign->update([
                    'status' => 'completed',
                    'ended_at' => now(),
                ]);
            }
        });

        return response()->json([
            'message' => 'Demo batch processed.',
            'processed' => $processed,
            'completed' => $completed,
            'failed' => $failed,
            'campaign' => $campaign->fresh(),
        ]);
    }

    public function exportContacts(Campaign $campaign)
    {
        $contacts = $campaign->contacts()
            ->orderBy('id')
            ->get();

        $fileName = 'campaign_' . $campaign->id . '_contacts.csv';

        return response()->streamDownload(function () use ($contacts) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID',
                'Phone Number',
                'Status',
                'Duration',
                'Company Cost',
                'Charged Amount',
                'Result',
                'Called At',
            ]);

            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->id,
                    $contact->phone_number,
                    $contact->status,
                    $contact->duration,
                    $contact->company_cost,
                    $contact->charged_amount,
                    $contact->result,
                    $contact->called_at,
                ]);
            }

            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }
}

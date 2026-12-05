<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $query = Organization::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        foreach (
            [
                'sms_enabled',
                'call_transfer_enabled',
                'caller_memory_enabled',
            ] as $feature
        ) {
            if ($request->has($feature)) {
                $query->where(
                    $feature,
                    filter_var($request->$feature, FILTER_VALIDATE_BOOLEAN)
                );
            }
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $organizations = $query
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return response()->json($organizations);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:organizations,email',
            'phone' => 'nullable|string|max:30',
            'contact_person' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
            'sms_enabled' => 'sometimes|boolean',
            'call_transfer_enabled' => 'sometimes|boolean',
            'caller_memory_enabled' => 'sometimes|boolean',
            'address' => 'nullable|string|max:1000',
        ]);

        $organization = DB::transaction(function () use ($validated) {
            $organization = Organization::create($validated);

            Wallet::create([
                'organization_id' => $organization->id,
                'balance' => 0,
            ]);

            return $organization;
        });

        return response()->json([
            'message' => 'Organization created successfully',
            'data' => $organization->load('wallet'),
        ], 201);
    }



    public function show(Organization $organization)
    {
        $organization->load('wallet');

        $transactions = $organization->transactions()
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $organization,
            'transactions' => $transactions,
        ]);
    }


    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:organizations,email,' . $organization->id,
            'phone' => 'nullable|string|max:30',
            'contact_person' => 'nullable|string|max:255',
            'status' => 'sometimes|in:active,inactive',
            'sms_enabled' => 'sometimes|boolean',
            'call_transfer_enabled' => 'sometimes|boolean',
            'caller_memory_enabled' => 'sometimes|boolean',
            'address' => 'nullable|string',
        ]);

        $organization->update($validated);

        return response()->json([
            'message' => 'Organization updated successfully',
            'data' => $organization,
        ]);
    }

    public function toggleStatus(Organization $organization)
    {
        $organization->status =
            $organization->status === 'active'
            ? 'inactive'
            : 'active';

        $organization->save();

        return response()->json([
            'message' => 'Organization status updated',
            'data' => $organization,
        ]);
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();

        return response()->json([
            'message' => 'Organization deleted successfully',
        ]);
    }
}

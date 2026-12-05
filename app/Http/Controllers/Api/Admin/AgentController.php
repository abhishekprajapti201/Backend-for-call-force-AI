<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    public function index(Request $request)
    {
        $query = Agent::with('organization');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhereHas('organization', function ($org) use ($search) {
                        $org->where('name', 'like', "%{$search}%");
                    });
            });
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

        if ($request->filled('call_direction')) {
            $query->where(
                'call_direction',
                $request->call_direction
            );
        }

        if ($request->filled('connection_type')) {
            $query->where(
                'connection_type',
                $request->connection_type
            );
        }

        $agents = $query->latest()->paginate(
            min((int) $request->input('per_page', 10), 100)
        );

        return response()->json($agents);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:30',
            'voice' => 'required|string|max:100',
            'languages' => 'required|array|min:1',
            'languages.*' => 'string|max:50',
            'call_direction' => 'required|in:inbound,outbound,both',
            'connection_type' => 'required|in:sip,web',
            'transfer_enabled' => 'required|boolean',
            'transfer_number' => 'nullable|string|max:30',
            'status' => 'required|in:active,inactive',
        ]);

        $agent = Agent::create($validated);

        return response()->json([
            'message' => 'Agent created successfully',
            'data' => $agent->load('organization'),
        ], 201);
    }

    public function show(Agent $agent)
    {
        return response()->json([
            'data' => $agent->load('organization'),
        ]);
    }

    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'organization_id' => 'sometimes|required|exists:organizations,id',
            'name' => 'sometimes|required|string|max:255',
            'phone_number' => 'sometimes|required|string|max:30',
            'voice' => 'sometimes|required|string|max:100',
            'languages' => 'sometimes|required|array|min:1',
            'languages.*' => 'string|max:50',
            'call_direction' => 'sometimes|required|in:inbound,outbound,both',
            'connection_type' => 'sometimes|required|in:sip,web',
            'transfer_enabled' => 'sometimes|required|boolean',
            'transfer_number' => 'nullable|string|max:30',
            'status' => 'sometimes|required|in:active,inactive',
        ]);

        $agent->update($validated);

        return response()->json([
            'message' => 'Agent updated successfully',
            'data' => $agent->fresh()->load('organization'),
        ]);
    }

    public function toggleStatus(Agent $agent)
    {
        $agent->status = $agent->status === 'active'
            ? 'inactive'
            : 'active';

        $agent->save();

        return response()->json([
            'message' => 'Agent status updated successfully',
            'data' => $agent,
        ]);
    }

    public function destroy(Agent $agent)
    {
        $agent->delete();

        return response()->json([
            'message' => 'Agent deleted successfully',
        ]);
    }
}
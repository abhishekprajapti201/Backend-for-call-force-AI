<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallLog;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = CallLog::with([
            'organization:id,name',
            'agent:id,name',
        ]);

        if ($request->filled('organization_id')) {
            $query->where(
                'organization_id',
                $request->organization_id
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('call_type')) {
            $query->where('call_type', $request->call_type);
        }

        if ($request->filled('from')) {
            $query->whereDate('called_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('called_at', '<=', $request->to);
        }

        $summary = (clone $query)
            ->selectRaw('
                COUNT(*) as total_calls,
                SUM(company_cost) as total_cost,
                SUM(charged_amount) as total_revenue,
                SUM(profit) as total_profit
            ')
            ->first();

        $calls = $query
            ->latest('called_at')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'summary' => $summary,
            'calls' => $calls,
        ]);
    }
}
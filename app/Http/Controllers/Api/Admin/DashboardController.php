<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Agent;
use App\Models\CallLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrganizations = Organization::count();

        $activeOrganizations = Organization::where(
            'status',
            'active'
        )->count();

        $inactiveOrganizations = Organization::where(
            'status',
            'inactive'
        )->count();

        $activeAgents = Agent::where(
            'status',
            'active'
        )->count();

        $totalCalls = CallLog::count();

        $totalRevenue = CallLog::sum('charged_amount');

        $totalCost = CallLog::sum('company_cost');

        $totalProfit = $totalRevenue - $totalCost;

        $monthlyCalls = CallLog::selectRaw("
                DATE_FORMAT(called_at, '%Y-%m') as month,
                COUNT(*) as total_calls,
                SUM(charged_amount) as revenue,
                SUM(company_cost) as cost,
                SUM(profit) as profit
            ")
            ->where('called_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'stats' => [
                'total_organizations' => $totalOrganizations,
                'active_organizations' => $activeOrganizations,
                'inactive_organizations' => $inactiveOrganizations,
                'active_agents' => $activeAgents,
                'total_calls' => $totalCalls,
                'total_revenue' => round($totalRevenue, 2),
                'total_cost' => round($totalCost, 2),
                'total_profit' => round($totalProfit, 2),
            ],

            'monthly_chart' => $monthlyCalls,
        ]);
    }
}

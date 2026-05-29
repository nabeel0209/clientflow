<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Customer;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');

        switch ($period) {
            case 'today':
                $start = Carbon::today();
                $end = Carbon::now();
                break;
            case 'week':
                $start = Carbon::now()->startOfWeek();
                $end = Carbon::now();
                break;
            case 'year':
                $start = Carbon::now()->startOfYear();
                $end = Carbon::now();
                break;
            default:
                $start = Carbon::now()->startOfMonth();
                $end = Carbon::now();
        }

        // Period stats
        $leadsInPeriod = Lead::whereBetween('created_at', [$start, $end])->count();
        $convertedInPeriod = Lead::whereBetween('closed_at', [$start, $end])->where('status', 'converted')->count();
        $revenueInPeriod = Lead::whereBetween('closed_at', [$start, $end])->where('status', 'converted')->sum('actual_value');
        $conversionRate = $leadsInPeriod > 0 ? round(($convertedInPeriod / $leadsInPeriod) * 100, 1) : 0;

        // Leads per month for chart (last 12 months)
        $leadsPerMonth = [];
        $revenuePerMonth = [];
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M Y');
            $leadsPerMonth[] = Lead::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $revenuePerMonth[] = Lead::whereYear('closed_at', $month->year)
                ->whereMonth('closed_at', $month->month)
                ->where('status', 'converted')
                ->sum('actual_value');
        }

        // Lead status breakdown
        $statusBreakdown = [
            'new' => Lead::where('status', 'new')->count(),
            'contacted' => Lead::where('status', 'contacted')->count(),
            'negotiation' => Lead::where('status', 'negotiation')->count(),
            'converted' => Lead::where('status', 'converted')->count(),
            'lost' => Lead::where('status', 'lost')->count(),
        ];

        // Lead source breakdown
        $sourceBreakdown = [
            'website' => Lead::where('source', 'website')->count(),
            'referral' => Lead::where('source', 'referral')->count(),
            'social_media' => Lead::where('source', 'social_media')->count(),
            'cold_call' => Lead::where('source', 'cold_call')->count(),
            'other' => Lead::where('source', 'other')->count(),
        ];

        // Revenue stats
        $totalExpectedRevenue = Lead::whereIn('status', ['new', 'contacted', 'negotiation'])->sum('expected_value');
        $totalActualRevenue = Lead::where('status', 'converted')->sum('actual_value');
        $totalLostRevenue = Lead::where('status', 'lost')->sum('expected_value');
        $avgDealSize = Lead::where('status', 'converted')->avg('actual_value');

        // Budget
        $budget = \App\Models\Budget::where('month', Carbon::now()->format('Y-m'))->first();

        // Customer growth per month
        $customerGrowth = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $customerGrowth[] = Customer::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return view('admin.analytics', compact(
            'period',
            'leadsInPeriod',
            'convertedInPeriod',
            'revenueInPeriod',
            'conversionRate',
            'leadsPerMonth',
            'revenuePerMonth',
            'months',
            'statusBreakdown',
            'sourceBreakdown',
            'totalExpectedRevenue',
            'totalActualRevenue',
            'totalLostRevenue',
            'avgDealSize',
            'budget',
            'customerGrowth'
        ));
    }

    public function setBudget(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'month' => 'required|date_format:Y-m',
        ]);

        \App\Models\Budget::updateOrCreate(
            ['month' => $request->month],
            ['amount' => $request->amount]
        );

        return back()->with('success', 'Budget set successfully.');
    }
}
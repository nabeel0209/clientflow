<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::where('user_id', auth()->id())->count();
        $totalLeads     = Lead::where('user_id', auth()->id())->count();
        $pendingTasks   = Task::where('user_id', auth()->id())->where('status', 'pending')->count();
        $dealsWon       = Lead::where('user_id', auth()->id())->where('status', 'converted')->count();

        $latestLeads = Lead::where('user_id', auth()->id())
            ->with('customer')
            ->latest()
            ->take(5)
            ->get();

        $recentTasks = Task::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCustomers',
            'totalLeads',
            'pendingTasks',
            'dealsWon',
            'latestLeads',
            'recentTasks'
        ));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalCustomers = Customer::count();
        $totalLeads = Lead::count();
        $totalTasks = Task::count();
        $pendingTasks = Task::where('status', 'pending')->count();
        $dealsConverted = Lead::where('status', 'converted')->count();

        $recentUsers = User::latest()->take(5)->get();
        $userStats = User::withCount(['customers', 'leads', 'tasks'])->latest()->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCustomers',
            'totalLeads',
            'totalTasks',
            'pendingTasks',
            'dealsConverted',
            'recentUsers',
            'userStats'
        ));
    }
}
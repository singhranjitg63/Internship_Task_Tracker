<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Team Lead Dashboard
        if ($user->isTeamLead()) {

    $totalInterns = User::whereHas('role', function ($q) {
        $q->where('role_name', 'Intern');
    })->count();

    $totalTasks = Task::count();

    $pendingTasks = Task::where('status', 'pending')->count();

    $submittedTasks = Task::where('status', 'submitted')->count();

    $approvedTasks = Task::where('status', 'approved')->count();

    $rejectedTasks = Task::where('status', 'rejected')->count();

    $overdueTasks = Task::whereDate('deadline', '<', now())
        ->whereNotIn('status', ['approved'])
        ->count();

    // Recent assigned tasks
    $recentTasks = Task::with('intern')
        ->latest()
        ->take(5)
        ->get();

    // Recent submissions
    $recentSubmissions = Task::where('status', 'submitted')
        ->with('intern')
        ->latest()
        ->take(5)
        ->get();

    // Overdue tasks list
    $overdueTaskList = Task::with('intern')
        ->whereDate('deadline', '<', now())
        ->whereNotIn('status', ['approved'])
        ->take(5)
        ->get();

    return view(
        'dashboard.teamlead',
        compact(
            'totalInterns',
            'totalTasks',
            'pendingTasks',
            'submittedTasks',
            'approvedTasks',
            'rejectedTasks',
            'overdueTasks',
            'recentTasks',
            'recentSubmissions',
            'overdueTaskList'
        )
    );
}

        // Intern Dashboard
        $tasks = Task::where('user_id', $user->id);

        $totalTasks = $tasks->count();

        $pendingTasks = Task::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $inProgressTasks = Task::where('user_id', $user->id)
            ->where('status', 'in_progress')
            ->count();

        $submittedTasks = Task::where('user_id', $user->id)
            ->where('status', 'submitted')
            ->count();

        $approvedTasks = Task::where('user_id', $user->id)
            ->where('status', 'approved')
            ->count();

        $rejectedTasks = Task::where('user_id', $user->id)
            ->where('status', 'rejected')
            ->count();

        $upcomingTasks = Task::where('user_id', $user->id)
            ->orderBy('deadline')
            ->take(5)
            ->get();

        $recentTasks = Task::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view(
            'dashboard.intern',
            compact(
                'totalTasks',
                'pendingTasks',
                'inProgressTasks',
                'submittedTasks',
                'approvedTasks',
                'rejectedTasks',
                'upcomingTasks',
                'recentTasks'
            )
        );
    }
}
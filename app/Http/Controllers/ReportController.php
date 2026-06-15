<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\TaskReview;
use App\Models\User;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $logs = collect();

        /*
        |--------------------------------------------------------------------------
        | Task Created
        |--------------------------------------------------------------------------
        */

        $tasks = Task::with('intern')->get();

        foreach ($tasks as $task) {

            $logs->push([
                'date' => $task->created_at,
                'user' => $task->intern?->name,
                'role' => 'Intern',
                'action' => 'Created',
                'task' => $task->title,
                'description' => 'Task created'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Task Submitted
        |--------------------------------------------------------------------------
        */

        $submissions = TaskSubmission::with([
            'user',
            'task'
        ])->get();

        foreach ($submissions as $submission) {

            $logs->push([
                'date' => $submission->submitted_at,
                'user' => $submission->user?->name,
                'role' => 'Intern',
                'action' => 'Submitted',
                'task' => $submission->task?->title,
                'description' => $submission->submission_note
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Reviews
        |--------------------------------------------------------------------------
        */

        $reviews = TaskReview::with([
            'task',
            'reviewer'
        ])->get();

        foreach ($reviews as $review) {

            $logs->push([
                'date' => $review->reviewed_at,
                'user' => $review->reviewer?->name,
                'role' => 'Team Lead',
                'action' => ucfirst($review->status),
                'task' => $review->task?->title,
                'description' => $review->review_comment
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $logs = $logs->filter(function ($log) use ($request) {

                return str_contains(
                    strtolower($log['user']),
                    strtolower($request->search)
                )
                    ||
                    str_contains(
                        strtolower($log['task']),
                        strtolower($request->search)
                    );
            });
        }

        if ($request->filled('action')) {

            $logs = $logs->where(
                'action',
                $request->action
            );
        }

        if ($request->filled('role')) {

            $logs = $logs->where(
                'role',
                $request->role
            );
        }

        if ($request->filled('from_date')) {

            $logs = $logs->filter(function ($log) use ($request) {

                return $log['date']
                    ->format('Y-m-d')
                    >= $request->from_date;
            });
        }

        if ($request->filled('to_date')) {

            $logs = $logs->filter(function ($log) use ($request) {

                return $log['date']
                    ->format('Y-m-d')
                    <= $request->to_date;
            });
        }

        $logs = $logs
            ->sortByDesc('date')
            ->values();

       $stats = [
    'totalLogs'     => $logs->count(),
    'tasksCreated'  => Task::count(),
    'submissions'   => TaskSubmission::count(),
    'approvals'     => TaskReview::where('status', 'approved')->count(),
    'rejections'    => TaskReview::where('status', 'rejected')->count(),
    // 'comments'      => TaskComment::count(),
];

        return view(
            'reports.index',
            compact(
                'logs',
                'stats'
            )
        );
    }
}
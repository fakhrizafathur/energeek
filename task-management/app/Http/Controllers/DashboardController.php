<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function stats()
    {
        // Total active projects
        $totalActiveProjects = Project::where('status', 'active')->count();

        // Total incomplete (not in Done category) tasks
        $totalIncompleteTasks = Task::whereNull('deleted_at')
            ->whereNotIn('category_id', function ($query) {
                $query->select('id')->from('categories')->where('name', 'Done');
            })
            ->count();

        // Tasks approaching due date (next 7 days)
        $upcomingTasks = Task::whereNull('deleted_at')
            ->whereBetween('due_date', [Carbon::now(), Carbon::now()->addDays(7)])
            ->with(['project', 'category', 'creator'])
            ->orderBy('due_date', 'asc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'totalActiveProjects' => $totalActiveProjects,
                'totalIncompleteTasks' => $totalIncompleteTasks,
                'upcomingTasks' => $upcomingTasks,
            ]
        ], 200);
    }
}

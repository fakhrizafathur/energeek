<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Get all tasks (global) with optional filters
     */
    public function index(Request $request)
    {
        $query = Task::with(['project', 'category', 'creator', 'deleter']);

        // Only show non-deleted tasks
        $query->whereNull('deleted_at');

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $tasks = $query->orderByDesc('created_at')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $tasks,
        ], 200);
    }

    /**
     * Get single task
     */
    public function show(Task $task)
    {
        $task->load(['project', 'category', 'creator', 'deleter']);

        return response()->json([
            'success' => true,
            'data' => $task,
        ], 200);
    }

    /**
     * Create new task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'project_id' => 'required|exists:projects,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task = Task::create([
            ...$validated,
            'created_by' => auth()->id(),
        ]);

        $task->load(['project', 'category', 'creator']);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task,
        ], 201);
    }

    /**
     * Update task
     */
    public function update(Request $request, Task $task)
    {
        // Prevent updating deleted tasks
        if ($task->deleted_at) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot update a deleted task',
            ], 422);
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'project_id' => 'nullable|exists:projects,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Only update fields yang dikirim
        $task->update(array_filter($validated, fn($value) => $value !== null));

        $task->load(['project', 'category', 'creator']);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task,
        ], 200);
    }

    /**
     * Soft delete task
     */
    public function destroy(Task $task)
    {
        if ($task->deleted_at) {
            return response()->json([
                'success' => false,
                'message' => 'Task already deleted',
            ], 422);
        }

        $task->update(['deleted_by' => auth()->id()]);
        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully',
        ], 200);
    }

    /**
     * Restore soft deleted task
     */
    public function restore(Task $task)
    {
        if (!$task->deleted_at) {
            return response()->json([
                'success' => false,
                'message' => 'Task is not deleted',
            ], 422);
        }

        $task->restore();
        $task->update(['deleted_by' => null]);

        $task->load(['project', 'category', 'creator']);

        return response()->json([
            'success' => true,
            'message' => 'Task restored successfully',
            'data' => $task,
        ], 200);
    }
}

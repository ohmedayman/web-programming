<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskApiController extends Controller
{
    public function index()
    {
        $tasks = Task::with('category')->latest()->get();
        return response()->json($tasks, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'completed' => 'sometimes|boolean',
            'due_date' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task = Task::create($validated);

        return response()->json($task->load('category'), 201);
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return response()->noContent(); // 204
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller {
    protected $taskService;

    public function __construct(TaskService $taskService) {
        $this->taskService = $taskService;
    }

    public function index(Request $request) {
        return response()->json($this->taskService->getTasks($request));
    }

    public function store(Request $request) {
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,doing,done'
        ]);

        $task = $this->taskService->createTask($validated);
        return response()->json($task, 201);
    }
}
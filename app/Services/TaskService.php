<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskService {
    public function getTasks(Request $request) {
        
        $sortBy = $request->get('sort', 'id');
        $order = $request->get('order', 'asc');

        
        return Task::orderBy($sortBy, $order)->paginate(10);
    }

    public function createTask(array $data) {
        return Task::create($data);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = $request->user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
        ]);

        $request->user()->tasks()->create($data);

        return redirect()->route('tasks.index');
    }

    public function edit(Task $task)
    {
        $this->ownTask($task);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $this->ownTask($task);

        $data = $request->validate([
            'title' => 'required|max:255',
        ]);

        $task->update($data);

        return redirect()->route('tasks.index');
    }

    public function toggle(Task $task)
    {
        $this->ownTask($task);
        $task->update(['is_done' => ! $task->is_done]);

        return back();
    }

    public function destroy(Task $task)
    {
        $this->ownTask($task);
        $task->delete();

        return back();
    }

    private function ownTask(Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);
    }
}
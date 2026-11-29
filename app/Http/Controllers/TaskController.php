<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $current = $request->query('category');

        $tasks = $request->user()->tasks()
            ->when($current, fn ($q) => $q->where('category', $current))
            ->orderBy('is_done')
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->latest()
            ->get();

        return view('tasks.index', [
            'tasks' => $tasks,
            'categories' => Task::CATEGORIES,
            'current' => $current,
        ]);
    }

    public function store(Request $request)
    {
        $request->user()->tasks()->create($this->validated($request));

        return redirect()->route('tasks.index');
    }

    public function edit(Task $task)
    {
        $this->ownTask($task);

        return view('tasks.edit', [
            'task' => $task,
            'categories' => Task::CATEGORIES,
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $this->ownTask($task);
        $task->update($this->validated($request));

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

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|max:255',
            'category' => ['nullable', Rule::in(Task::CATEGORIES)],
            'due_date' => 'nullable|date',
        ]);
    }

    private function ownTask(Task $task): void
    {
        abort_unless($task->user_id === auth()->id(), 403);
    }
}
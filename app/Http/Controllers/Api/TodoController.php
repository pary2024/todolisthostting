<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $query = Todo::query()
            ->where('user_id', $request->user()->id)
            ->latest();

        // Optional filter: ?completed=1 or ?completed=0
        if ($request->has('completed')) {
            $query->where('is_completed', (bool) $request->boolean('completed'));
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['nullable', 'integer', 'in:1,2,3'],
        ]);

        $todo = Todo::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_at' => $data['due_at'] ?? null,
            'priority' => $data['priority'] ?? 2,
            'is_completed' => false,
            'completed_at' => null,
        ]);

        return response()->json($todo, 201);
    }

    public function update(Request $request, Todo $todo)
    {
        abort_unless($todo->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:120'],
            'description' => ['sometimes', 'nullable', 'string'],
            'due_at' => ['sometimes', 'nullable', 'date'],
            'priority' => ['sometimes', 'integer', 'in:1,2,3'],
            'is_completed' => ['sometimes', 'boolean'],
        ]);

        // If is_completed is being updated, manage completed_at correctly
        if (array_key_exists('is_completed', $data)) {
            $isCompleted = (bool) $data['is_completed'];
            $data['completed_at'] = $isCompleted ? now() : null;
        }

        $todo->update($data);

        return response()->json($todo);
    }

    public function toggle(Request $request, Todo $todo)
    {
        abort_unless($todo->user_id === $request->user()->id, 403);

        $todo->is_completed = ! $todo->is_completed;
        $todo->completed_at = $todo->is_completed ? now() : null;
        $todo->save();

        return response()->json($todo);
    }

    public function destroy(Request $request, Todo $todo)
    {
        abort_unless($todo->user_id === $request->user()->id, 403);

        $todo->delete(); // soft delete
        return response()->json(['message' => 'Deleted']);
    }
}
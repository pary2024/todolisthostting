<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    private function canManage(Request $request, Todo $todo): void
    {
        $isAdmin = (bool) ($request->user()->is_admin ?? false);

        abort_if(
            $todo->user_id !== $request->user()->id && !$isAdmin,
            403
        );
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $assigneeId = $request->integer('user_id'); // admin filter
        $status = (string) $request->query('status', 'all'); // all|open|done

        $isAdmin = (bool) ($request->user()->is_admin ?? false);

        $query = Todo::query()->with('user');

        // Normal user sees only own todos
        if (!$isAdmin) {
            $query->where('user_id', $request->user()->id);
        } else {
            // Admin can filter by user
            if ($assigneeId) {
                $query->where('user_id', $assigneeId);
            }
        }

        $todos = $query
            ->when($q !== '', function ($qb) use ($q) {
                $qb->where(function ($qq) use ($q) {
                    $qq->where('title', 'like', "%{$q}%")
                       ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($status === 'open', fn ($qb) => $qb->where('is_completed', false))
            ->when($status === 'done', fn ($qb) => $qb->where('is_completed', true))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $users = $isAdmin
            ? User::orderBy('name')->get(['id', 'name', 'email'])
            : collect();

        return view('todos.index', compact('todos', 'users'));
    }

    public function create(Request $request)
    {
        $isAdmin = (bool) ($request->user()->is_admin ?? false);

        $users = $isAdmin
            ? User::orderBy('name')->get(['id', 'name', 'email'])
            : collect();

        return view('todos.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'priority'    => ['required', 'integer', 'in:1,2,3'],
            'due_at'      => ['nullable', 'date'],

            // only admin can set this (we still validate safely)
            'user_id'     => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $isAdmin = (bool) ($request->user()->is_admin ?? false);

        // ✅ Assign to selected user (admin) OR current user (normal)
        $assigneeId = ($isAdmin && !empty($data['user_id']))
            ? (int) $data['user_id']
            : (int) $request->user()->id;

        Todo::create([
            'user_id'     => $assigneeId,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'priority'    => (int) $data['priority'],
            'due_at'      => $data['due_at'] ?? null,
        ]);

        return redirect()->route('todos.index')->with('success', 'Todo created.');
    }

    public function edit(Request $request, Todo $todo)
    {
        $this->canManage($request, $todo);

        $isAdmin = (bool) ($request->user()->is_admin ?? false);

        $users = $isAdmin
            ? User::orderBy('name')->get(['id', 'name', 'email'])
            : collect();

        return view('todos.edit', compact('todo', 'users'));
    }

    public function update(Request $request, Todo $todo)
    {
        $this->canManage($request, $todo);

        $data = $request->validate([
            'title'        => ['required', 'string', 'max:120'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'priority'     => ['required', 'integer', 'in:1,2,3'],
            'due_at'       => ['nullable', 'date'],
            'is_completed' => ['nullable', 'boolean'],

            'user_id'      => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $isAdmin = (bool) ($request->user()->is_admin ?? false);
        $isCompleted = (bool) $request->boolean('is_completed');

        $newUserId = $todo->user_id;
        if ($isAdmin && !empty($data['user_id'])) {
            $newUserId = (int) $data['user_id'];
        }

        $todo->update([
            'user_id'      => $newUserId,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'priority'     => (int) $data['priority'],
            'due_at'       => $data['due_at'] ?? null,
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? now() : null,
        ]);

        return redirect()->route('todos.index')->with('success', 'Todo updated.');
    }

    public function toggle(Request $request, Todo $todo)
    {
        $this->canManage($request, $todo);

        $new = ! $todo->is_completed;

        $todo->update([
            'is_completed' => $new,
            'completed_at' => $new ? now() : null,
        ]);

        return back();
    }

    public function destroy(Request $request, Todo $todo)
    {
        $this->canManage($request, $todo);

        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Todo deleted.');
    }
}
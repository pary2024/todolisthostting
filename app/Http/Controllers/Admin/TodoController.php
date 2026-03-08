<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status'); // all | done | pending

        $todos = Todo::with('user')
            ->when($q, fn($s) => $s->where('title','like',"%$q%")
                ->orWhere('description','like',"%$q%")
            )
            ->when($status === 'done', fn($s) => $s->where('is_completed', true))
            ->when($status === 'pending', fn($s) => $s->where('is_completed', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.todos.index', compact('todos', 'q', 'status'));
    }

    public function toggle(Todo $todo)
    {
        $todo->is_completed = ! $todo->is_completed;
        $todo->completed_at = $todo->is_completed ? now() : null;
        $todo->save();

        return back()->with('success', 'Todo updated.');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete(); // soft delete
        return back()->with('success', 'Todo deleted.');
    }
}
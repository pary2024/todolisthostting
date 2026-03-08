<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $users = User::query()
            ->when($q, fn($s) => $s->where('name','like',"%$q%")
                ->orWhere('email','like',"%$q%")
                ->orWhere('phone','like',"%$q%")
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function toggleAdmin(User $user)
    {
        // prevent removing yourself
        if (Auth::id() === $user->id) {
            return back()->with('error', "You can't change your own admin status.");
        }

        $user->is_admin = ! $user->is_admin;
        $user->save();

        return back()->with('success', 'Updated admin status.');
    }
}
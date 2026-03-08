<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalTodos = Todo::count();
        $completed = Todo::where('is_completed', true)->count();
        $pending = Todo::where('is_completed', false)->count();
        $tokens = PersonalAccessToken::count();

        $recentTodos = Todo::with('user')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTodos',
            'completed',
            'pending',
            'tokens',
            'recentTodos'
        ));
    }
    public function analytics()
{
    $totalUsers = User::count();
    $totalTodos = Todo::count();
    $completed  = Todo::where('is_completed', true)->count();
    $pending    = Todo::where('is_completed', false)->count();
    $tokens     = PersonalAccessToken::count();

    // Charts (Last 14 days)
    $days = collect(range(0, 13))->map(fn ($i) => now()->subDays(13 - $i)->toDateString());
    $from = now()->subDays(13)->startOfDay();
    $to   = now()->endOfDay();

    $createdMap = Todo::query()
        ->selectRaw("date(created_at) as day, count(*) as total")
        ->whereBetween('created_at', [$from, $to])
        ->groupBy('day')
        ->pluck('total', 'day');

    $doneMap = Todo::query()
        ->selectRaw("date(completed_at) as day, count(*) as total")
        ->whereNotNull('completed_at')
        ->whereBetween('completed_at', [$from, $to])
        ->groupBy('day')
        ->pluck('total', 'day');

    $chartDays     = $days->values()->all();
    $createdSeries = $days->map(fn ($d) => (int) ($createdMap[$d] ?? 0))->values()->all();
    $doneSeries    = $days->map(fn ($d) => (int) ($doneMap[$d] ?? 0))->values()->all();

    $top = Todo::query()
        ->join('users', 'todos.user_id', '=', 'users.id')
        ->selectRaw('users.email as label, count(todos.id) as total')
        ->groupBy('users.email')
        ->orderByDesc('total')
        ->limit(10)
        ->get();

    $topUserLabels = $top->pluck('label')->all();
    $topUserTotals = $top->pluck('total')->map(fn ($v) => (int) $v)->all();

    return view('admin.analytics', compact(
        'totalUsers','totalTodos','completed','pending','tokens',
        'chartDays','createdSeries','doneSeries',
        'topUserLabels','topUserTotals'
    ));
}
}
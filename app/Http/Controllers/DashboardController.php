<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Poll;
use App\Models\User;
use App\Models\Vote;

class DashboardController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('polls')->get();
        $polls = Poll::with(['category', 'options'])
            ->withCount('votes')
            ->latest()
            ->limit(10)
            ->get();

        $stats = [
            'total_polls'  => Poll::count(),
            'total_votes'  => Vote::count(),
            'total_users'  => User::count(),
            'active_polls' => Poll::where('is_closed', false)
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->count(),
        ];

        return view('dashboard.index', compact('categories', 'polls', 'stats'));
    }
}

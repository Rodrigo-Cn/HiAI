<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $questions = Question::withCount([
            'votes as likes' => fn ($query) => $query->where('like', true),
            'votes as unlikes' => fn ($query) => $query->where('unlike', true),
        ])
            ->orderBy('likes', 'desc')
            ->orderBy('unlikes', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard', compact('questions'));
    }
}

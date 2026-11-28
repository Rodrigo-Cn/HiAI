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
        ])->get();

        return view('dashboard', compact('questions'));
    }
}

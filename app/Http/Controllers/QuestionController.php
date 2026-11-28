<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\User;
use App\Rules\ValidateFinishQuestionRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255', 'min:5', new ValidateFinishQuestionRule],
        ]);

        Question::create($validated);

        return redirect()->route('dashboard');
    }

    public function like(Question $question)
    {
        $user = user();

        $user->like($question);

        return redirect()->route('dashboard');
    }

    public function unlike(Question $question)
    {
        $user = user();

        $user->unlike($question);

        return redirect()->route('dashboard');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}

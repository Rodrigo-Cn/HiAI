<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Rules\ValidateFinishQuestionRule;
use Illuminate\Http\Request;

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

        Question::create(array_merge($validated, [
            'draft' => true,
            'user_id' => user()->id,
        ]));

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

    public function publish(Question $question)
    {
        $this->authorize('publish', $question);

        $question->update([
            'draft' => false,
        ]);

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

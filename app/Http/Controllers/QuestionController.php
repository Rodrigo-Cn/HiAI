<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Rules\ValidateFinishQuestionRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(): View
    {
        return view('my-questions', [
            'questions' => user()
                ->questions()
                ->where('draft', true)
                ->get(),
            'archivedQuestions' => user()
                ->questions()
                ->onlyTrashed()
                ->get(),
        ]);
    }

    public function edit(Question $question): View
    {
        $this->authorize('edit', $question);

        return view('question.edit',
            compact('question')
        );
    }

    public function update(Question $question, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255', 'min:5', new ValidateFinishQuestionRule],
        ]);

        $this->authorize('edit', $question);

        $question->question = $validated['question'];

        $question->save();

        return redirect()->route('questions.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255', 'min:5', new ValidateFinishQuestionRule],
        ]);

        Question::create(array_merge($validated, [
            'draft' => true,
            'user_id' => user()->id,
        ]));

        return redirect()->route('questions.index');
    }

    public function like(Question $question): RedirectResponse
    {
        $user = user();

        $user->like($question);

        return redirect()->route('dashboard');
    }

    public function unlike(Question $question): RedirectResponse
    {
        $user = user();

        $user->unlike($question);

        return redirect()->route('dashboard');
    }

    public function publish(Question $question): RedirectResponse
    {
        $this->authorize('publish', $question);

        $question->update([
            'draft' => false,
        ]);

        return redirect()->route('questions.index');
    }

    public function archive(Question $question): RedirectResponse
    {
        $this->authorize('archive', $question);

        $question->delete();

        return redirect()->route('questions.index');
    }

    public function restore(Question $question): RedirectResponse
    {
        $this->authorize('restore', $question);

        $question->restore();

        return redirect()->route('questions.index');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $this->authorize('destroy', $question);

        $question->forceDelete();

        return redirect()->route('questions.index');
    }
}

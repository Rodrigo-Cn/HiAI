<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\put;

test('should successfully update a question', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    put(route('questions.update', $question), [
        'question' => 'Question is updated?',
    ])->assertRedirect();

    $question->refresh();

    expect($question->question)->toBe('Question is updated?');
});

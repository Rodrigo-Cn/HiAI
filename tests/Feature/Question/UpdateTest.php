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

test('question must have at least 10 characters', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    put(route('questions.update', $question), [
        'question' => str_repeat('*', 3).'?',
    ])->assertSessionHasErrorsIn('question');
});

test('question cannot exceed 255 characters', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    put(route('questions.update', $question), [
        'question' => str_repeat('*', 255).'?',
    ])->assertSessionHasErrorsIn('question');
});

test('question cannot end without a question mark', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    put(route('questions.update', $question), [
        'question' => 'What is Laravel',
    ])->assertSessionHasErrors('question');
});

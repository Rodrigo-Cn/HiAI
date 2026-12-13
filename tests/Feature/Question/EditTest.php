<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('should return successful response when user accesses question edit page', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    get(route('questions.edit', $question))
        ->assertSuccessful();
});

test('should render question edit view when user accesses edit page', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    get(route('questions.edit', $question))
        ->assertViewIs('question.edit');
});

test('should deny access when question does not belong to authenticated user', function () {
    $userRight = User::factory()->create();
    $question = Question::factory([
        'draft' => true,
    ])
        ->for($userRight)
        ->create();

    $userFalse = User::factory()->create();

    actingAs($userFalse);

    get(route('questions.edit', $question))
        ->assertForbidden();

    actingAs($userRight);

    get(route('questions.edit', $question))
        ->assertViewIs('question.edit');
});

test('should forbid editing non-draft questions', function () {
    $user = User::factory()->create();

    $questionRight = Question::factory([
        'draft' => true,
    ])
        ->for($user)
        ->create();

    $questionWrong = Question::factory([
        'draft' => false,
    ])
        ->for($user)
        ->create();

    actingAs($user);

    get(route('questions.edit', $questionWrong))
        ->assertForbidden();

    get(route('questions.edit', $questionRight))
        ->assertViewIs('question.edit');
});

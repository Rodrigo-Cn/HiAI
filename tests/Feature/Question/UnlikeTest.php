<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\post;

test('should unlike in question', function () {
    $user = User::factory()->create();
    $question = Question::factory()
        ->for($user, 'user')
        ->create();
    actingAs($user);

    post(route('questions.unlike', $question))
        ->assertRedirect();

    assertDatabaseHas('votes', [
        'question_id' => $question->id,
        'user_id' => $user->id,
        'like' => 0,
        'unlike' => 1,
    ]);
});

test('should allow a user to like a question only once', function () {
    $user = User::factory()->create();
    $question = Question::factory()
        ->for($user, 'user')
        ->create();
    actingAs($user);

    actingAs($user);

    post(route('questions.unlike', $question))->assertRedirect();
    post(route('questions.unlike', $question))->assertRedirect();
    post(route('questions.unlike', $question))->assertRedirect();

    assertDatabaseCount('votes', 1);
});

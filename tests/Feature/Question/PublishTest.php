<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\put;

test('should publish a draft question when requested', function () {
    $user = User::factory()->create();
    $question = Question::factory()
        ->for($user, 'user')
        ->create([
            'draft' => true,
        ]);

    actingAs($user);
    $response = put(route('questions.publish', $question));
    $question->refresh();

    $response->assertRedirect();
    expect($question->draft)->toBeFalse();
});

test('should user has permission to publish a draft question', function () {
    $userRight = User::factory()->create();
    $userWrong = User::factory()->create();
    $question = Question::factory()->create([
        'draft' => true,
        'user_id' => $userRight->id,
    ]);

    actingAs($userWrong);

    put(route('questions.publish', $question))
        ->assertForbidden();

    actingAs($userRight);

    put(route('questions.publish', $question))
        ->assertRedirect();

    $question->refresh();
    expect($question->draft)->toBeFalse();
});

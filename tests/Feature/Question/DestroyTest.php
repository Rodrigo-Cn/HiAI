<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\delete;

test('should publish a draft question when requested', function () {
    $user = User::factory()->create();
    $question = Question::factory()
        ->for($user, 'user')
        ->create();

    actingAs($user);
    $response = delete(route('questions.destroy', $question));

    $response->assertRedirect();
    assertDatabaseCount('questions', 0);
});

test('should user has permission to publish a draft question', function () {
    $userRight = User::factory()->create();
    $userWrong = User::factory()->create();
    $question = Question::factory()->create([
        'draft' => true,
        'user_id' => $userRight->id,
    ]);

    actingAs($userWrong);

    delete(route('questions.destroy', $question))
        ->assertForbidden();

    actingAs($userRight);

    delete(route('questions.destroy', $question))
        ->assertRedirect();

    assertDatabaseCount('questions', 0);
});

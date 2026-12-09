<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\post;

test('authenticated user can submit a question', function () {
    $user = User::factory()->create();

    actingAs($user);

    assertAuthenticatedAs($user);

    $response = post(route('questions.store'), [
        'question' => str_repeat('*', 50).'?',
    ]);

    $response->assertRedirect(route('questions.index'));
    assertDatabaseCount('questions', 1);
});

test('question must have at least 10 characters', function () {
    $user = User::factory()->create();

    actingAs($user);

    post(route('questions.store'), [
        'question' => str_repeat('*', 3).'?',
    ])->assertSessionHasErrorsIn('question');
});

test('question cannot exceed 255 characters', function () {
    $user = User::factory()->create();

    actingAs($user);

    post(route('questions.store'), [
        'question' => str_repeat('*', 255).'?',
    ])->assertSessionHasErrorsIn('question');
});

test('question cannot end without a question mark', function () {
    $user = User::factory()->create();

    actingAs($user);

    post(route('questions.store'), [
        'question' => 'What is Laravel',
    ])->assertSessionHasErrors('question');
});

test('question must have draft set to true', function () {
    $user = User::factory()->create();

    actingAs($user);

    assertAuthenticatedAs($user);

    $response = post(route('questions.store'), [
        'question' => str_repeat('*', 50).'?',
    ]);

    $response->assertRedirect(route('questions.index'));
    assertDatabaseHas('questions', [
        'draft' => true,
    ]);
});

test('only authenticated user can submit a question', function () {
    $response = post(route('questions.store'), [
        'question' => str_repeat('*', 50).'?',
    ]);

    $response->assertRedirect('login');
});

<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('list has questions', function () {
    $user = User::factory()->create();
    $questions = Question::factory(10)
        ->for($user, 'user')
        ->create();
    actingAs($user);

    $response = get(route('dashboard'));

    $response->assertStatus(200);

    foreach ($questions as $q) {
        $response->assertSee($q->question);
    }
});

test('list has paginate questions', function () {
    $user = User::factory()->create();
    Question::factory(20)
        ->for($user, 'user')
        ->create();
    actingAs($user);

    $response = get(route('dashboard'));

    $response->assertStatus(200);

    $response->assertViewHas('questions', function ($questions) {
        return $questions->total() === 20
            && $questions->hasMorePages();
    });
});

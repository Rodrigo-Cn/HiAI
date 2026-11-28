<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('list has questions', function () {
    $user = User::factory()->create();

    actingAs($user);

    $questions = Question::factory(10)->create();

    $response = get(route('dashboard'));

    $response->assertStatus(200);

    foreach ($questions as $q) {
        $response->assertSee($q->question);
    }
});

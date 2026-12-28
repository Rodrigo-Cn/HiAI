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

test('lists questions with most likes first', function () {
    $user = User::factory()->create();
    $questions = Question::factory(3)->for($user)->create();

    $questions[0]->votes()->create([
        'user_id' => $user->id,
        'like' => true,
        'unlike' => false,
    ]);

    $questions[1]->votes()->createMany([
        [
            'user_id' => $user->id,
            'like' => true,
            'unlike' => false,
        ],
        [
            'user_id' => User::factory()->create()->id,
            'like' => true,
            'unlike' => false,
        ],
    ]);

    actingAs($user);

    $response = get(route('dashboard'));

    $response->assertOk();
    $response->assertViewHas('questions', function ($page) use ($questions) {
        return $page->getCollection()->pluck('id')->all()
            === [$questions[1]->id, $questions[0]->id, $questions[2]->id];
    });
});

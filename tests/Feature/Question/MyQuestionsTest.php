<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('list has questions', function () {
    $user = User::factory()->create();
    $userWrong = User::factory()->create();

    $questions = Question::factory(10)
        ->state(['draft' => true])
        ->for($user, 'user')
        ->create();

    $questionsWrong = Question::factory(10)
        ->state(['draft' => true])
        ->for($userWrong, 'user')
        ->create();

    $publishedQuestion = Question::factory()
        ->state(['draft' => false])
        ->for($user, 'user')
        ->create();

    actingAs($user);

    $response = get(route('questions.index'));

    $response->assertStatus(200);

    foreach ($questions as $q) {
        $response->assertSee($q->question);
    }

    foreach ($questionsWrong as $q) {
        $response->assertDontSee($q->question);
    }

    $response->assertDontSee($publishedQuestion->question);
});

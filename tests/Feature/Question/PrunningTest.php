<?php

use App\Models\Question;
use App\Models\User;
use Carbon\Carbon;

use function Pest\Laravel\artisan;
use function Pest\Laravel\assertDatabaseMissing;

test('example', function () {
    $user = User::factory()->create();
    $question = Question::factory([
        'deleted_at' => Carbon::now()->subMonths(2),
    ])
        ->for($user)
        ->create();

    artisan('model:prune');

    assertDatabaseMissing('questions', ['id' => $question->id]);
});

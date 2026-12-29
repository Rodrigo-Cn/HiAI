<?php

use App\Models\Question;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertSoftDeleted;
use function Pest\Laravel\put;

test('should user archive questions', function () {
    $user = User::factory()->create();
    $question = Question::factory()
        ->for($user)
        ->create();

    actingAs($user);

    $response = put(route('questions.archive', $question));

    $response->assertRedirect(route('questions.index'));
    assertSoftDeleted('questions', ['id' => $question->id]);

    $archivedQuestion = Question::withTrashed()->findOrFail($question->id);

    expect($archivedQuestion->deleted_at)->not->toBeNull();
});

test('should user restore questions', function () {
    $user = User::factory()->create();
    $question = Question::factory()
        ->for($user)
        ->create();
    $question->delete();
    actingAs($user);

    $response = put(route('questions.restore', $question));

    $response->assertRedirect(route('questions.index'));

    $restoredQuestion = Question::findOrFail($question->id);

    expect($restoredQuestion->deleted_at)->toBeNull();
});

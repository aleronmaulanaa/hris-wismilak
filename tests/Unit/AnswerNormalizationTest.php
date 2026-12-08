<?php

use App\Services\HierarchyService;
use App\Services\QuizAnalyticsService;

beforeEach(function () {
    $this->analytics = new QuizAnalyticsService(new HierarchyService);
    // Kunci soal 2 pada data soal: Sendok (5), Garpu (6), Piring (8).
    $this->answerKey = [5, 6, 8];
});

it('normalizes an answer string into a sorted set of ids', function (string $answer, array $expected) {
    expect($this->analytics->normalizeAnswer($answer))->toBe($expected);
})->with([
    'already sorted' => ['5,6,8', [5, 6, 8]],
    'unsorted with duplicate' => ['8,6,5,5', [5, 6, 8]],
    'with spaces' => [' 8, 5 ,6 ', [5, 6, 8]],
    'single id' => ['3', [3]],
    'empty string' => ['', []],
]);

it('marks an answer correct only when it matches the key exactly (BR-06)', function (string $answer, bool $expected) {
    expect($this->analytics->isCorrect($answer, $this->answerKey))->toBe($expected);
})->with([
    'exact match' => ['5,6,8', true],
    'one wrong choice' => ['5,6,7', false],
    'missing one choice' => ['6,8', false],
    'different order and duplicate' => ['8,6,5,5', true],
    'extra choice' => ['5,6,7,8', false],
    'unanswered' => ['', false],
]);

it('never marks an answer correct when the question has no answer key', function () {
    expect($this->analytics->isCorrect('', []))->toBeFalse();
});

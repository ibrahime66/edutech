<?php

namespace Tests\Unit\Services;

use App\Models\{Question, Quiz, QuizResult, User};
use App\Services\QuizScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizScoringServiceTest extends TestCase
{
    use RefreshDatabase;

    private QuizScoringService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new QuizScoringService();
    }

    public function test_calculates_perfect_score(): void
    {
        $quiz = Quiz::factory()->create(['passing_score' => 50]);
        $q1   = Question::factory()->create([
            'quiz_id'        => $quiz->id,
            'question_type'  => 'multiple_choice',
            'correct_answer' => 'A',
            'points'         => 10,
        ]);
        $q2 = Question::factory()->create([
            'quiz_id'        => $quiz->id,
            'question_type'  => 'multiple_choice',
            'correct_answer' => 'B',
            'points'         => 10,
        ]);

        $user    = User::factory()->create(['role' => 'student']);
        $answers = [$q1->id => 'A', $q2->id => 'B'];
        $result  = $this->service->calculateScore($quiz, $user, $answers);

        $this->assertEquals(100.0, $result['score']);
        $this->assertTrue($result['passed']);
        $this->assertEquals(20, $result['earned_points']);
        $this->assertEquals(20, $result['total_points']);
    }

    public function test_calculates_zero_score_on_all_wrong(): void
    {
        $quiz = Quiz::factory()->create(['passing_score' => 50]);
        $q    = Question::factory()->create([
            'quiz_id'        => $quiz->id,
            'question_type'  => 'multiple_choice',
            'correct_answer' => 'A',
            'points'         => 10,
        ]);

        $user   = User::factory()->create(['role' => 'student']);
        $result = $this->service->calculateScore($quiz, $user, [$q->id => 'B']);

        $this->assertEquals(0.0, $result['score']);
        $this->assertFalse($result['passed']);
    }

    public function test_fails_when_score_below_passing_threshold(): void
    {
        $quiz = Quiz::factory()->create(['passing_score' => 70]);
        $q1   = Question::factory()->create([
            'quiz_id' => $quiz->id, 'question_type' => 'multiple_choice',
            'correct_answer' => 'A', 'points' => 10,
        ]);
        $q2 = Question::factory()->create([
            'quiz_id' => $quiz->id, 'question_type' => 'multiple_choice',
            'correct_answer' => 'B', 'points' => 10,
        ]);

        $user   = User::factory()->create(['role' => 'student']);
        $result = $this->service->calculateScore($quiz, $user, [$q1->id => 'A', $q2->id => 'WRONG']);

        $this->assertEquals(50.0, $result['score']);
        $this->assertFalse($result['passed']);
    }

    public function test_can_attempt_returns_true_when_under_limit(): void
    {
        $quiz = Quiz::factory()->create(['max_attempts' => 3]);
        $user = User::factory()->create(['role' => 'student']);

        $this->assertTrue($this->service->canAttempt($quiz, $user));
    }

    public function test_can_attempt_returns_false_when_limit_reached(): void
    {
        $quiz = Quiz::factory()->create(['max_attempts' => 2]);
        $user = User::factory()->create(['role' => 'student']);

        QuizResult::factory()->count(2)->create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
        ]);

        $this->assertFalse($this->service->canAttempt($quiz, $user));
    }

    public function test_saves_result_with_correct_attempt_number(): void
    {
        $quiz = Quiz::factory()->create();
        $user = User::factory()->create(['role' => 'student']);

        $scoreData = [
            'score'         => 80.0,
            'passed'        => true,
            'earned_points' => 8,
            'total_points'  => 10,
            'details'       => [],
        ];

        $result = $this->service->saveResult($quiz, $user, $scoreData);
        $this->assertEquals(1, $result->attempt_number);

        $result2 = $this->service->saveResult($quiz, $user, $scoreData);
        $this->assertEquals(2, $result2->attempt_number);
    }

    public function test_short_answer_comparison_is_case_insensitive(): void
    {
        $quiz = Quiz::factory()->create(['passing_score' => 50]);
        $q    = Question::factory()->create([
            'quiz_id'        => $quiz->id,
            'question_type'  => 'short_answer',
            'correct_answer' => 'Paris',
            'points'         => 10,
        ]);

        $user   = User::factory()->create(['role' => 'student']);
        $result = $this->service->calculateScore($quiz, $user, [$q->id => 'paris']);

        $this->assertTrue($result['details'][0]['is_correct']);
    }
}

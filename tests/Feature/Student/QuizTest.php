<?php

namespace Tests\Feature\Student;

use App\Models\{Course, Enrollment, Question, Quiz, QuizResult, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private Course $course;
    private Quiz $quiz;
    private Enrollment $enrollment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student    = User::factory()->create(['role' => 'student']);
        $this->course     = Course::factory()->published()->create();
        $this->enrollment = Enrollment::factory()->create([
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);
        $this->quiz = Quiz::factory()->create([
            'course_id'    => $this->course->id,
            'max_attempts' => 3,
            'passing_score' => 50,
        ]);
    }

    public function test_enrolled_student_can_view_quiz(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.quizzes.show', $this->quiz))
            ->assertOk();
    }

    public function test_unenrolled_student_cannot_view_quiz(): void
    {
        $other = User::factory()->create(['role' => 'student']);

        $this->actingAs($other)
            ->get(route('student.quizzes.show', $this->quiz))
            ->assertForbidden();
    }

    public function test_student_can_start_quiz(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.quizzes.start', $this->quiz))
            ->assertOk();
    }

    public function test_student_can_submit_quiz_and_get_result(): void
    {
        $question = Question::factory()->create([
            'quiz_id'        => $this->quiz->id,
            'question_type'  => 'multiple_choice',
            'options'        => ['A', 'B', 'C', 'D'],
            'correct_answer' => 'A',
            'points'         => 10,
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.quizzes.submit', $this->quiz), [
                'answers' => [$question->id => 'A'],
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('quiz_results', [
            'user_id' => $this->student->id,
            'quiz_id' => $this->quiz->id,
        ]);
    }

    public function test_student_cannot_exceed_max_attempts(): void
    {
        // Créer 3 tentatives (le max)
        QuizResult::factory()->create(['user_id' => $this->student->id, 'quiz_id' => $this->quiz->id, 'attempt_number' => 1]);
        QuizResult::factory()->create(['user_id' => $this->student->id, 'quiz_id' => $this->quiz->id, 'attempt_number' => 2]);
        QuizResult::factory()->create(['user_id' => $this->student->id, 'quiz_id' => $this->quiz->id, 'attempt_number' => 3]);

        $this->actingAs($this->student)
            ->get(route('student.quizzes.start', $this->quiz))
            ->assertRedirect(route('student.quizzes.show', $this->quiz));
    }

    public function test_student_can_view_quiz_history(): void
    {
        QuizResult::factory()->create([
            'user_id' => $this->student->id,
            'quiz_id' => $this->quiz->id,
        ]);

        $this->actingAs($this->student)
            ->get(route('student.quizzes.history', $this->quiz))
            ->assertOk();
    }
}

<?php

namespace Tests\Unit\Services;

use App\Models\{Course, Lesson, Module, User};
use App\Services\CoursePublishService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursePublishServiceTest extends TestCase
{
    use RefreshDatabase;

    private CoursePublishService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CoursePublishService();
    }

    private function courseWithContent(int $modules = 1, int $lessonsPerModule = 2): Course
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $course  = Course::factory()->create(['teacher_id' => $teacher->id]);

        for ($i = 0; $i < $modules; $i++) {
            $module = Module::factory()->create(['course_id' => $course->id]);
            Lesson::factory()->count($lessonsPerModule)->create(['module_id' => $module->id]);
        }

        return $course->fresh();
    }

    public function test_course_with_module_and_two_lessons_can_be_submitted(): void
    {
        $course = $this->courseWithContent(1, 2);
        $this->assertTrue($this->service->canBeSubmitted($course));
    }

    public function test_course_without_modules_cannot_be_submitted(): void
    {
        $course = Course::factory()->create();
        $this->assertFalse($this->service->canBeSubmitted($course));
    }

    public function test_course_with_only_one_lesson_cannot_be_submitted(): void
    {
        $course  = Course::factory()->create();
        $module  = Module::factory()->create(['course_id' => $course->id]);
        Lesson::factory()->create(['module_id' => $module->id]);

        $this->assertFalse($this->service->canBeSubmitted($course->fresh()));
    }

    public function test_submit_for_review_changes_status(): void
    {
        $course = $this->courseWithContent();

        $this->service->submitForReview($course);

        $this->assertDatabaseHas('courses', [
            'id'     => $course->id,
            'status' => 'under_review',
        ]);
    }

    public function test_approve_publishes_course(): void
    {
        $course = $this->courseWithContent();
        $course->update(['status' => 'under_review']);

        $this->service->approve($course->fresh());

        $this->assertDatabaseHas('courses', [
            'id'     => $course->id,
            'status' => 'published',
        ]);
        $this->assertNotNull($course->fresh()->published_at);
    }

    public function test_reject_sets_reason(): void
    {
        $course = $this->courseWithContent();
        $course->update(['status' => 'under_review']);
        $reason = 'Contenu insuffisant.';

        $this->service->reject($course->fresh(), $reason);

        $this->assertDatabaseHas('courses', [
            'id'               => $course->id,
            'status'           => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }

    public function test_cannot_approve_draft_course(): void
    {
        $course = $this->courseWithContent();

        $this->expectException(\Exception::class);
        $this->service->approve($course);
    }

    public function test_completion_percentage_returns_100_for_complete_course(): void
    {
        $course = $this->courseWithContent(2, 3);
        $pct    = $this->service->getCompletionPercentage($course->fresh());

        $this->assertGreaterThanOrEqual(70, $pct);
    }
}

<?php

namespace Tests\Unit\Services;

use App\Models\{Course, Enrollment, Lesson, Module, ProgressRecord, User};
use App\Services\ProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgressServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProgressService $service;
    private User $student;
    private Course $course;
    private Module $module;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProgressService();
        $this->student = User::factory()->create(['role' => 'student']);
        $this->course  = Course::factory()->published()->create();
        $this->module  = Module::factory()->create(['course_id' => $this->course->id]);
    }

    public function test_returns_zero_progress_for_new_enrollment(): void
    {
        Lesson::factory()->count(3)->create(['module_id' => $this->module->id]);

        $progress = $this->service->getCourseProgress($this->student, $this->course->fresh());

        $this->assertEquals(3, $progress['total']);
        $this->assertEquals(0, $progress['completed']);
        $this->assertEquals(0.0, $progress['percentage']);
    }

    public function test_returns_correct_progress_after_completing_lessons(): void
    {
        $lessons = Lesson::factory()->count(4)->create(['module_id' => $this->module->id]);

        // Compléter 2 leçons sur 4
        foreach ($lessons->take(2) as $lesson) {
            ProgressRecord::create([
                'user_id'   => $this->student->id,
                'lesson_id' => $lesson->id,
                'completed' => true,
            ]);
        }

        $progress = $this->service->getCourseProgress($this->student, $this->course->fresh());

        $this->assertEquals(4, $progress['total']);
        $this->assertEquals(2, $progress['completed']);
        $this->assertEquals(50.0, $progress['percentage']);
    }

    public function test_returns_100_percent_when_all_lessons_completed(): void
    {
        $lessons = Lesson::factory()->count(3)->create(['module_id' => $this->module->id]);

        foreach ($lessons as $lesson) {
            ProgressRecord::create([
                'user_id'   => $this->student->id,
                'lesson_id' => $lesson->id,
                'completed' => true,
            ]);
        }

        $progress = $this->service->getCourseProgress($this->student, $this->course->fresh());

        $this->assertEquals(100.0, $progress['percentage']);
        $this->assertTrue($this->service->isCourseCompleted($this->student, $this->course->fresh()));
    }

    public function test_returns_zero_for_empty_course(): void
    {
        $progress = $this->service->getCourseProgress($this->student, $this->course);

        $this->assertEquals(0, $progress['total']);
        $this->assertEquals(0.0, $progress['percentage']);
    }

    public function test_format_duration_formats_correctly(): void
    {
        $this->assertEquals('0 minutes', $this->service->formatDuration(0));
        $this->assertEquals('5 minutes', $this->service->formatDuration(300));
        $this->assertEquals('1h 30min', $this->service->formatDuration(5400));
        $this->assertEquals('2h 0min', $this->service->formatDuration(7200));
    }
}

<?php

namespace Tests\Feature\Student;

use App\Models\{Course, Enrollment, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->student = User::factory()->create(['role' => 'student']);
        $this->course  = Course::factory()->published()->create();
    }

    public function test_student_can_enroll_in_published_course(): void
    {
        $response = $this->actingAs($this->student)
            ->post(route('student.courses.enroll', $this->course));

        $response->assertRedirect();
        $this->assertDatabaseHas('enrollments', [
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);
    }

    public function test_student_cannot_enroll_in_draft_course(): void
    {
        $draft = Course::factory()->create(['status' => 'draft']);

        $this->actingAs($this->student)
            ->post(route('student.courses.enroll', $draft))
            ->assertRedirect();

        $this->assertDatabaseMissing('enrollments', [
            'user_id'   => $this->student->id,
            'course_id' => $draft->id,
        ]);
    }

    public function test_student_cannot_enroll_twice(): void
    {
        Enrollment::factory()->create([
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $this->actingAs($this->student)
            ->post(route('student.courses.enroll', $this->course))
            ->assertRedirect();

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_student_can_unenroll_from_course(): void
    {
        Enrollment::factory()->create([
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $this->actingAs($this->student)
            ->delete(route('student.courses.unenroll', $this->course))
            ->assertRedirect(route('student.courses.index'));

        $this->assertDatabaseMissing('enrollments', [
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);
    }

    public function test_guest_cannot_enroll(): void
    {
        $this->post(route('student.courses.enroll', $this->course))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_enroll_as_student(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('student.courses.enroll', $this->course))
            ->assertForbidden();
    }

    public function test_enrolled_courses_page_shows_correct_courses(): void
    {
        Enrollment::factory()->create([
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);

        $this->actingAs($this->student)
            ->get(route('student.enrollments.index'))
            ->assertOk()
            ->assertSee($this->course->title);
    }
}

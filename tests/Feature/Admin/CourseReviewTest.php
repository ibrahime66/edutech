<?php

namespace Tests\Feature\Admin;

use App\Models\{Course, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseReviewTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin  = User::factory()->create(['role' => 'admin']);
        $this->course = Course::factory()->underReview()->create();
    }

    public function test_admin_can_view_pending_courses_list(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.index'))
            ->assertOk()
            ->assertSee($this->course->title);
    }

    public function test_admin_can_view_course_review_page(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.review', $this->course))
            ->assertOk();
    }

    public function test_admin_can_approve_course(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.approve', $this->course))
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', [
            'id'     => $this->course->id,
            'status' => 'published',
        ]);
    }

    public function test_admin_can_reject_course_with_reason(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.reject', $this->course), [
                'rejection_reason' => 'Le cours manque de contenu suffisant.',
            ])
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', [
            'id'     => $this->course->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_cannot_reject_without_reason(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.courses.reject', $this->course), [
                'rejection_reason' => '',
            ])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertDatabaseHas('courses', [
            'id'     => $this->course->id,
            'status' => 'under_review',
        ]);
    }

    public function test_teacher_cannot_access_course_review(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($teacher)
            ->get(route('admin.courses.review', $this->course))
            ->assertForbidden();
    }

    public function test_cannot_approve_non_pending_course(): void
    {
        $published = Course::factory()->published()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.courses.approve', $published))
            ->assertRedirect();

        $this->assertDatabaseHas('courses', [
            'id'     => $published->id,
            'status' => 'published',
        ]);
    }

    public function test_admin_can_view_course_history(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.courses.history'))
            ->assertOk();
    }
}

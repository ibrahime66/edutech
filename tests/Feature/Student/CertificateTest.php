<?php

namespace Tests\Feature\Student;

use App\Models\{Certificate, Course, Enrollment, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateTest extends TestCase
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

    public function test_certificates_page_loads_for_student(): void
    {
        $this->actingAs($this->student)
            ->get(route('student.certificates.index'))
            ->assertOk();
    }

    public function test_student_cannot_generate_certificate_without_enrollment(): void
    {
        $this->actingAs($this->student)
            ->post(route('student.certificates.generate', $this->course))
            ->assertRedirect();

        $this->assertDatabaseMissing('certificates', [
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
        ]);
    }

    public function test_student_can_view_own_certificate(): void
    {
        $cert = Certificate::factory()->create([
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
            'pdf_path'  => '',
        ]);

        $this->actingAs($this->student)
            ->get(route('student.certificates.show', $cert))
            ->assertOk();
    }

    public function test_student_cannot_view_other_student_certificate(): void
    {
        $other = User::factory()->create(['role' => 'student']);
        $cert  = Certificate::factory()->create([
            'user_id'   => $other->id,
            'course_id' => $this->course->id,
            'pdf_path'  => '',
        ]);

        $this->actingAs($this->student)
            ->get(route('student.certificates.show', $cert))
            ->assertForbidden();
    }

    public function test_certificate_can_be_verified_publicly(): void
    {
        $cert = Certificate::factory()->create([
            'user_id'   => $this->student->id,
            'course_id' => $this->course->id,
            'pdf_path'  => '',
        ]);

        $this->get(route('certificates.verify', $cert->uuid))
            ->assertOk();
    }

    public function test_invalid_certificate_uuid_returns_not_found_page(): void
    {
        $this->get(route('certificates.verify', 'invalid-uuid-xyz'))
            ->assertOk() // La page s'affiche avec found=false
            ->assertSee('invalid-uuid-xyz');
    }
}

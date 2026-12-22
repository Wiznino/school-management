<?php

use App\Models\Campus;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function studentPayload(Campus $campus, array $overrides = []): array
{
    return array_merge([
        'campus_id' => $campus->id,
        'student_number' => 'STU-2026-001',
        'first_name' => 'Maya',
        'last_name' => 'Chen',
        'preferred_name' => 'May',
        'gender' => 'female',
        'date_of_birth' => '2012-04-16',
        'education_level' => 'k12',
        'grade_or_program' => 'Grade 8',
        'admission_date' => '2026-01-15',
        'status' => 'active',
        'email' => 'maya@example.test',
        'phone' => '+1 555 0110',
        'guardian_name' => 'Alex Chen',
        'guardian_email' => 'alex@example.test',
        'guardian_phone' => '+1 555 0111',
    ], $overrides);
}

it('allows administrators to enroll a student in a campus offering the selected level', function () {
    $campus = Campus::factory()->create(['education_levels' => ['k12']]);
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->post(route('students.store'), studentPayload($campus))
        ->assertRedirect(route('students.index'))
        ->assertSessionHas('status');

    $student = Student::query()->where('student_number', 'STU-2026-001')->firstOrFail();

    expect($student->campus_id)->toBe($campus->id)
        ->and($student->first_name)->toBe('Maya')
        ->and($student->guardian_name)->toBe('Alex Chen')
        ->and($student->education_level)->toBe('k12');
});

it('rejects a learning level that the selected campus does not offer', function () {
    $campus = Campus::factory()->create(['education_levels' => ['k12']]);
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->post(route('students.store'), studentPayload($campus, [
            'education_level' => 'higher_ed',
            'grade_or_program' => 'Bachelor of Science',
        ]))
        ->assertSessionHasErrors('education_level');

    $this->assertDatabaseMissing('students', ['student_number' => 'STU-2026-001']);
});

it('rejects duplicate student numbers within a campus', function () {
    $campus = Campus::factory()->create();
    Student::factory()->for($campus)->create(['student_number' => 'STU-2026-001']);
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->post(route('students.store'), studentPayload($campus, [
            'email' => 'another@example.test',
            'guardian_email' => 'guardian2@example.test',
        ]))
        ->assertSessionHasErrors('student_number');

    $this->assertDatabaseCount('students', 1);
});

it('permits a student number to be reused at another campus', function () {
    $firstCampus = Campus::factory()->create();
    $secondCampus = Campus::factory()->create();
    Student::factory()->for($firstCampus)->create(['student_number' => 'STU-2026-001']);
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->post(route('students.store'), studentPayload($secondCampus, [
            'email' => 'another@example.test',
            'guardian_email' => 'guardian2@example.test',
        ]))
        ->assertRedirect(route('students.index'));

    expect(Student::query()->where('student_number', 'STU-2026-001')->count())->toBe(2);
});

it('allows administrators to update a student profile without changing its campus scope', function () {
    $campus = Campus::factory()->create(['education_levels' => ['k12']]);
    $student = Student::factory()->for($campus)->create([
        'student_number' => 'STU-2026-001',
        'education_level' => 'k12',
    ]);
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->put(route('students.update', $student), studentPayload($campus, [
            'status' => 'graduated',
            'email' => $student->email,
            'guardian_email' => $student->guardian_email,
        ]))
        ->assertRedirect(route('students.index'));

    expect($student->fresh()->status)->toBe('graduated');
});

it('does not allow a campus administrator to enroll a learner at another campus', function () {
    $assignedCampus = Campus::factory()->create(['education_levels' => ['k12']]);
    $otherCampus = Campus::factory()->create(['education_levels' => ['k12']]);
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $assignedCampus->id,
    ]);

    $this->actingAs($campusAdministrator)
        ->post(route('students.store'), studentPayload($otherCampus))
        ->assertSessionHasErrors('campus_id');

    $this->assertDatabaseCount('students', 0);
});

it('hides another campus student record from a campus administrator', function () {
    $assignedCampus = Campus::factory()->create();
    $otherCampus = Campus::factory()->create();
    $otherStudent = Student::factory()->for($otherCampus)->create();
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $assignedCampus->id,
    ]);

    $this->actingAs($campusAdministrator)
        ->get(route('students.edit', $otherStudent))
        ->assertNotFound();
});

it('shows only the assigned campus students in the directory', function () {
    $assignedCampus = Campus::factory()->create();
    $otherCampus = Campus::factory()->create();
    $assignedStudent = Student::factory()->for($assignedCampus)->create([
        'first_name' => 'Assigned',
        'last_name' => 'Learner',
    ]);
    Student::factory()->for($otherCampus)->create([
        'first_name' => 'Private',
        'last_name' => 'Learner',
    ]);
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $assignedCampus->id,
    ]);

    $this->actingAs($campusAdministrator)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee($assignedStudent->student_number)
        ->assertDontSee('Private Learner');
});

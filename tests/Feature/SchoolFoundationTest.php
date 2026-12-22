<?php

use App\Models\Campus;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to sign in before showing the dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

it('authenticates an administrator and opens the dashboard', function () {
    $administrator = User::factory()->create([
        'role' => 'administrator',
        'password' => 'correct-horse-battery-staple',
    ]);

    $this->post(route('login.store'), [
        'email' => $administrator->email,
        'password' => 'correct-horse-battery-staple',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($administrator);
});

it('rejects invalid sign-in credentials', function () {
    $this->post(route('login.store'), [
        'email' => 'admin@example.test',
        'password' => 'incorrect',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('shows only campus-scoped totals to a campus administrator', function () {
    $campus = Campus::factory()->create(['name' => 'North Campus']);
    $otherCampus = Campus::factory()->create(['name' => 'South Campus']);
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $campus->id,
    ]);
    Student::factory()->for($campus)->create();
    Student::factory()->for($otherCampus)->create();

    $this->actingAs($campusAdministrator)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertViewHas('totalCampusCount', 1)
        ->assertViewHas('studentCount', 1)
        ->assertSee('North Campus')
        ->assertDontSee('South Campus');
});

it('allows administrators to create a multi-level campus', function () {
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->post(route('campuses.store'), [
            'name' => 'Riverside Campus',
            'code' => 'RIV-01',
            'email' => 'office@riverside.test',
            'phone' => '+1 555 0100',
            'address' => '12 River Road',
            'city' => 'Riverton',
            'country' => 'Exampleland',
            'timezone' => 'UTC',
            'education_levels' => ['k12', 'higher_ed'],
        ])
        ->assertRedirect(route('campuses.index'))
        ->assertSessionHas('status');

    $campus = Campus::query()->where('code', 'RIV-01')->firstOrFail();

    expect($campus->education_levels)->toBe(['k12', 'higher_ed'])
        ->and($campus->is_active)->toBeTrue();
});

it('shows only a campus administrators assigned campus', function () {
    $assignedCampus = Campus::factory()->create(['name' => 'Assigned Campus']);
    Campus::factory()->create(['name' => 'Other Campus']);
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $assignedCampus->id,
    ]);

    $this->actingAs($campusAdministrator)
        ->get(route('campuses.index'))
        ->assertOk()
        ->assertSee('Assigned Campus')
        ->assertDontSee('Other Campus');
});

it('prevents campus administrators from editing a different campus', function () {
    $assignedCampus = Campus::factory()->create();
    $otherCampus = Campus::factory()->create();
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $assignedCampus->id,
    ]);

    $this->actingAs($campusAdministrator)
        ->get(route('campuses.edit', $otherCampus))
        ->assertNotFound();
});

it('prevents campus administrators from creating campuses', function () {
    $assignedCampus = Campus::factory()->create();
    $campusAdministrator = User::factory()->create([
        'role' => 'campus_admin',
        'campus_id' => $assignedCampus->id,
    ]);

    $this->actingAs($campusAdministrator)
        ->post(route('campuses.store'), [
            'name' => 'Unauthorized Campus',
            'code' => 'NO-01',
            'city' => 'Town',
            'country' => 'Country',
            'timezone' => 'UTC',
            'education_levels' => ['k12'],
        ])
        ->assertForbidden();

    $this->assertDatabaseMissing('campuses', ['code' => 'NO-01']);
});

it('rejects invalid education levels without creating a campus', function () {
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->post(route('campuses.store'), [
            'name' => 'Invalid Campus',
            'code' => 'BAD-01',
            'city' => 'Town',
            'country' => 'Country',
            'timezone' => 'UTC',
            'education_levels' => ['adult-learning'],
        ])
        ->assertSessionHasErrors('education_levels.0');

    $this->assertDatabaseMissing('campuses', ['code' => 'BAD-01']);
});

it('prevents removing an education level while student records use it', function () {
    $campus = Campus::factory()->create(['education_levels' => ['k12', 'higher_ed']]);
    Student::factory()->for($campus)->create(['education_level' => 'k12']);
    $administrator = User::factory()->create(['role' => 'administrator']);

    $this->actingAs($administrator)
        ->put(route('campuses.update', $campus), [
            'name' => $campus->name,
            'code' => $campus->code,
            'city' => $campus->city,
            'country' => $campus->country,
            'timezone' => $campus->timezone,
            'education_levels' => ['higher_ed'],
            'is_active' => '1',
        ])
        ->assertSessionHasErrors('education_levels');

    expect($campus->fresh()->education_levels)->toBe(['k12', 'higher_ed']);
});

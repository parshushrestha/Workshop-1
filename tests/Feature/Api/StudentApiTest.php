<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('lists students as API resources without changing web route names', function () {
    $student = Student::create([
        'name' => 'Asha Sharma',
        'email' => 'asha@example.com',
        'phone' => '5551234567',
        'date_of_birth' => '2002-04-15',
    ]);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonPath('data.0.id', $student->id)
        ->assertJsonPath('data.0.name', 'Asha Sharma')
        ->assertJsonPath('data.0.date_of_birth', '2002-04-15')
        ->assertJsonPath('data.0.age', $student->age);

    expect(route('students.index', [], false))->toBe('/students');
    expect(route('api.students.index', [], false))->toBe('/api/students');
});

test('creates a student and returns a created resource', function () {
    $response = $this->postJson('/api/students', [
        'name' => 'Nima Rai',
        'email' => 'nima@example.com',
        'phone' => '5557654321',
        'address' => 'Kathmandu',
        'date_of_birth' => '2001-06-20',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Nima Rai')
        ->assertJsonPath('data.email', 'nima@example.com')
        ->assertJsonPath('data.date_of_birth', '2001-06-20');

    $this->assertDatabaseHas('students', [
        'name' => 'Nima Rai',
        'email' => 'nima@example.com',
        'phone' => '5557654321',
    ]);
});

test('shows a student through implicit API model binding', function () {
    $student = Student::create([
        'name' => 'Mina Gurung',
        'email' => 'mina@example.com',
        'phone' => '5551122334',
    ]);

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Mina Gurung')
        ->assertJsonPath('data.date_of_birth', null)
        ->assertJsonPath('data.age', null);
});

test('updates a student and returns the refreshed API resource', function () {
    $student = Student::create([
        'name' => 'Mina Gurung',
        'email' => 'mina@example.com',
        'phone' => '5551122334',
    ]);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Mina Gurung Updated',
        'email' => 'mina@example.com',
        'phone' => '5559988776',
        'address' => 'Pokhara',
        'date_of_birth' => '2001-11-20',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Mina Gurung Updated')
        ->assertJsonPath('data.date_of_birth', '2001-11-20');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Mina Gurung Updated',
        'phone' => '5559988776',
    ]);
});

test('rejects an API student update using another students email', function () {
    Student::create([
        'name' => 'First Student',
        'email' => 'first@example.com',
        'phone' => '5551000001',
    ]);
    $student = Student::create([
        'name' => 'Second Student',
        'email' => 'second@example.com',
        'phone' => '5551000002',
    ]);

    $this->putJson("/api/students/{$student->id}", [
        'name' => $student->name,
        'email' => 'first@example.com',
        'phone' => $student->phone,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('rejects invalid API student creation with JSON validation errors', function () {
    $this->postJson('/api/students', [
        'name' => '',
        'email' => 'not-an-email',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('deletes a student with a no-content response', function () {
    $student = Student::create([
        'name' => 'Deleted Student',
        'email' => 'deleted@example.com',
        'phone' => '5550000000',
    ]);

    $this->deleteJson("/api/students/{$student->id}")->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('returns not found for an unknown API student', function () {
    $this->getJson('/api/students/999999')->assertNotFound();
});

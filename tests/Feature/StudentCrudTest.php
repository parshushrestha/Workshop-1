<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('creates a student and stores the submitted details', function () {
    $response = $this->post('/students', [
        'name' => 'Asha Sharma',
        'email' => 'asha@example.com',
        'phone' => '5551234567',
        'address' => 'Kathmandu',
        'date_of_birth' => '2002-04-15',
    ]);

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success', 'Student Asha Sharma created successfully!');
    $this->assertDatabaseHas('students', [
        'name' => 'Asha Sharma',
        'email' => 'asha@example.com',
        'phone' => '5551234567',
        'address' => 'Kathmandu',
        'date_of_birth' => '2002-04-15',
    ]);
});

test('lists students', function () {
    $student = Student::create([
        'name' => 'Nima Rai',
        'email' => 'nima@example.com',
        'phone' => '5557654321',
    ]);

    $this->get(route('students.index'))
        ->assertSee($student->name)
        ->assertSee($student->email);
});

test('shows an individual student', function () {
    $student = Student::create([
        'name' => 'Sanjay Thapa',
        'email' => 'sanjay@example.com',
        'phone' => '5557890123',
    ]);

    $this->get('/students/'.$student->id)
        ->assertSee($student->name)
        ->assertSee($student->email);
});

test('updates a student without rejecting their unchanged email', function () {
    $student = Student::create([
        'name' => 'Mina Gurung',
        'email' => 'mina@example.com',
        'phone' => '5551122334',
    ]);

    $response = $this->put('/students/'.$student->id, [
        'name' => 'Mina Gurung Updated',
        'email' => 'mina@example.com',
        'phone' => '5559988776',
        'address' => 'Pokhara',
        'date_of_birth' => '2001-11-20',
    ]);

    $response->assertRedirect('/students/'.$student->id);
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Mina Gurung Updated',
        'email' => 'mina@example.com',
        'phone' => '5559988776',
        'address' => 'Pokhara',
        'date_of_birth' => '2001-11-20',
    ]);
});

test('rejects a student email already assigned to another student', function () {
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

    $response = $this->put('/students/'.$student->id, [
        'name' => $student->name,
        'email' => 'first@example.com',
        'phone' => $student->phone,
    ]);

    $response->assertSessionHasErrors([
        'email' => 'The email has already been taken.',
    ]);
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'email' => 'second@example.com',
    ]);
});

test('deletes a student', function () {
    $student = Student::create([
        'name' => 'Deleted Student',
        'email' => 'deleted@example.com',
        'phone' => '5550000000',
    ]);

    $response = $this->delete('/students/'.$student->id);

    $response->assertRedirect('/students');
    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

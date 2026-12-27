<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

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
    ]);
    expect(Student::where('email', 'asha@example.com')->firstOrFail()->date_of_birth->toDateString())
        ->toBe('2002-04-15');
});

test('renders the student page without querying student records', function () {
    $studentQueryExecuted = false;

    DB::listen(function (QueryExecuted $query) use (&$studentQueryExecuted): void {
        if (str_contains(strtolower($query->sql), 'students')) {
            $studentQueryExecuted = true;
        }
    });

    $this->get(route('students.index'))
        ->assertSee('student-table-body')
        ->assertSee('student-search')
        ->assertSee(route('students.data'))
        ->assertDontSee('Nima Rai');

    expect($studentQueryExecuted)->toBeFalse();
});

test('searches and paginates students through the data endpoint', function () {
    for ($index = 1; $index <= 12; $index++) {
        Student::create([
            'name' => 'Student '.$index,
            'email' => 'student'.$index.'@example.com',
            'phone' => '555000'.str_pad((string) $index, 4, '0', STR_PAD_LEFT),
        ]);
    }

    $this->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonCount(2, 'students')
        ->assertJsonPath('students.0.name', 'Student 11')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2);

    $this->getJson(route('students.data', [
        'search' => 'student12@example.com',
        'page' => 1,
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Student 12')
        ->assertJsonPath('last_page', 1);
});

test('returns a single empty page when a student search has no matches', function () {
    $this->getJson(route('students.data', ['search' => 'not-found']))
        ->assertOk()
        ->assertExactJson([
            'students' => [],
            'current_page' => 1,
            'last_page' => 1,
        ]);
});

test('student data rejects invalid page values', function () {
    $this->getJson(route('students.data', ['page' => 0]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('page');
});

test('shows an individual student', function () {
    $student = Student::create([
        'name' => 'Sanjay Thapa',
        'email' => 'sanjay@example.com',
        'phone' => '5557890123',
    ]);

    $this->get('/students/'.$student->id)
        ->assertSee($student->name)
        ->assertSee($student->email)
        ->assertSee('Not available');
});

test('shows a formatted birth date and calculated age', function () {
    $student = Student::create([
        'name' => 'Asha Sharma',
        'email' => 'asha@example.com',
        'phone' => '5551234567',
        'date_of_birth' => '2002-04-15',
    ]);

    $this->get(route('students.show', $student))
        ->assertSee('15 Apr 2002')
        ->assertSee('<strong>Age:</strong>', false)
        ->assertSee((string) $student->age);

    expect($student->fresh()->date_of_birth)
        ->toBeInstanceOf(Carbon::class);
});

test('returns not found for an unknown student', function () {
    $this->get('/students/999999')->assertNotFound();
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
    ]);
    expect($student->fresh()->date_of_birth->toDateString())
        ->toBe('2001-11-20');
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

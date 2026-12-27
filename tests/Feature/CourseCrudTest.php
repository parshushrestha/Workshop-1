<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('creates a course and stores its validated details', function () {
    $response = $this->post('/courses', [
        'name' => 'Web Development',
        'description' => 'Build websites using modern web technologies.',
        'duration' => 12,
        'fee' => '125.50',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ]);

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success', 'Course Web Development created successfully!');
    $this->assertDatabaseHas('courses', [
        'user_id' => auth()->id(),
        'name' => 'Web Development',
        'description' => 'Build websites using modern web technologies.',
        'duration' => 12,
        'fee' => '125.50',
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);
});

test('lists the available courses', function () {
    $course = Course::factory()->create([
        'user_id' => auth()->id(),
        'name' => 'Database Fundamentals',
    ]);

    $this->get(route('courses.index'))
        ->assertSee($course->name)
        ->assertSee('Create Course')
        ->assertSee(route('students.index'));
});

test('searches only the authenticated users courses by name', function () {
    $matchingCourse = Course::factory()->for(auth()->user())->create([
        'name' => 'Laravel Fundamentals',
    ]);
    Course::factory()->for(auth()->user())->create([
        'name' => 'Database Fundamentals',
    ]);
    Course::factory()->create([
        'name' => 'Laravel Administration',
    ]);

    $this->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1, 'courses')
        ->assertJsonPath('courses.0.id', $matchingCourse->id)
        ->assertJsonPath('courses.0.name', 'Laravel Fundamentals');
});

test('administrators can search courses owned by any user', function () {
    $course = Course::factory()->create([
        'name' => 'Laravel Administration',
    ]);

    $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1, 'courses')
        ->assertJsonPath('courses.0.id', $course->id);
});

test('course search rejects non-string search terms', function () {
    $this->getJson(route('courses.search', ['search' => ['invalid']]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('search');
});

test('renders the course creation form', function () {
    $this->get(route('courses.create'))
        ->assertSee('Create Course')
        ->assertSee('Difficulty')
        ->assertSee('Active');
});

test('shows an individual course', function () {
    $course = Course::factory()->create([
        'user_id' => auth()->id(),
        'name' => 'Network Essentials',
        'description' => 'An introduction to computer networking.',
    ]);

    $this->get(route('courses.show', $course->id))
        ->assertSee($course->name)
        ->assertSee($course->description);
});

test('returns not found for an unknown course', function () {
    $this->get('/courses/999999')->assertNotFound();
});

test('renders the course edit form with existing values', function () {
    $course = Course::factory()->create([
        'user_id' => auth()->id(),
        'name' => 'Existing Course',
        'difficulty' => 'Hard',
    ]);

    $this->get(route('courses.edit', $course->id))
        ->assertSee('Existing Course')
        ->assertSee('Hard');
});

test('updates a course including its active status', function () {
    $course = Course::factory()->create([
        'user_id' => auth()->id(),
        'name' => 'Old Course Name',
        'is_active' => true,
    ]);

    $response = $this->put(route('courses.update', $course->id), [
        'name' => 'Updated Course Name',
        'description' => 'Updated course description.',
        'duration' => 8,
        'fee' => '250.00',
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);

    $response->assertRedirect(route('courses.show', $course->id));
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course Name',
        'duration' => 8,
        'fee' => '250.00',
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);
});

test('rejects invalid duration fee and difficulty values', function () {
    $response = $this->post('/courses', [
        'name' => 'Invalid Course',
        'description' => 'Invalid values should not be stored.',
        'duration' => 0,
        'fee' => '10.999',
        'difficulty' => 'Expert',
        'is_active' => '1',
    ]);

    $response->assertSessionHasErrors(['duration', 'fee', 'difficulty']);
    $this->assertDatabaseCount('courses', 0);
});

test('deletes a course', function () {
    $course = Course::factory()->create([
        'user_id' => auth()->id(),
    ]);

    $response = $this->delete(route('courses.destroy', $course->id));

    $response->assertRedirect(route('courses.index'));
    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

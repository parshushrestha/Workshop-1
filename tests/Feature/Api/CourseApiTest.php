<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('lists courses as API resources', function () {
    $course = Course::factory()->create([
        'name' => 'Database Fundamentals',
        'fee' => '125.50',
    ]);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonPath('data.0.id', $course->id)
        ->assertJsonPath('data.0.name', 'Database Fundamentals')
        ->assertJsonPath('data.0.fee', '125.50')
        ->assertJsonPath('data.0.is_active', true);
});

test('creates a course and returns a created resource', function () {
    $this->postJson('/api/courses', [
        'name' => 'Web Development',
        'description' => 'Build websites using modern web technologies.',
        'duration' => 12,
        'fee' => '125.50',
        'difficulty' => 'Medium',
        'is_active' => true,
    ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Web Development')
        ->assertJsonPath('data.duration', 12)
        ->assertJsonPath('data.fee', '125.50')
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', [
        'name' => 'Web Development',
        'duration' => 12,
        'fee' => '125.50',
        'difficulty' => 'Medium',
    ]);
});

test('shows a course through implicit API model binding', function () {
    $course = Course::factory()->create([
        'name' => 'Network Essentials',
    ]);

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', 'Network Essentials');
});

test('updates a course and returns the refreshed API resource', function () {
    $course = Course::factory()->create([
        'name' => 'Old Course Name',
        'is_active' => true,
    ]);

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Updated Course Name',
        'description' => 'Updated course description.',
        'duration' => 8,
        'fee' => '250.00',
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Course Name')
        ->assertJsonPath('data.fee', '250.00')
        ->assertJsonPath('data.is_active', false);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course Name',
        'is_active' => false,
    ]);
});

test('rejects invalid API course creation with JSON validation errors', function () {
    $this->postJson('/api/courses', [
        'name' => '',
        'description' => '',
        'duration' => 0,
        'fee' => '10.999',
        'difficulty' => 'Expert',
        'is_active' => 'not-a-boolean',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);
});

test('deletes a course with a no-content response', function () {
    $course = Course::factory()->create();

    $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('returns not found for an unknown API course', function () {
    $this->getJson('/api/courses/999999')->assertNotFound();
});

<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guest can view login and registration forms', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Sign in')
        ->assertSee(route('register'));

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Create your account')
        ->assertSee(route('login'));
});

test('registration creates a hashed regular user and authenticates them', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Parshu Shrestha',
        'email' => 'parshu@example.com',
        'password' => 'SecurePassword123!',
        'password_confirmation' => 'SecurePassword123!',
        'role' => 'admin',
    ]);

    $user = User::query()->where('email', 'parshu@example.com')->firstOrFail();

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
    expect($user->role)->toBe('user')
        ->and($user->password)->not->toBe('SecurePassword123!')
        ->and(Hash::check('SecurePassword123!', $user->password))->toBeTrue();
});

test('registration validation rejects duplicate email invalid email missing values and mismatched passwords', function (array $input, array $expectedErrors) {
    User::factory()->create([
        'email' => 'existing@example.com',
    ]);

    $response = $this->from(route('register'))->post(route('register.store'), $input);

    $response->assertRedirect(route('register'))
        ->assertSessionHasErrors($expectedErrors);
})->with([
    'duplicate email' => [
        [
            'name' => 'New User',
            'email' => 'existing@example.com',
            'password' => 'SecurePassword123!',
            'password_confirmation' => 'SecurePassword123!',
        ],
        ['email'],
    ],
    'invalid email' => [
        [
            'name' => 'New User',
            'email' => 'not-an-email',
            'password' => 'SecurePassword123!',
            'password_confirmation' => 'SecurePassword123!',
        ],
        ['email'],
    ],
    'missing required fields' => [
        [
            'name' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ],
        ['name', 'email', 'password'],
    ],
    'mismatched passwords' => [
        [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'SecurePassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ],
        ['password'],
    ],
]);

test('valid login authenticates the user and regenerates the session', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'SecurePassword123!',
    ]);

    $this->get(route('login'));
    $sessionIdBeforeLogin = $this->app['session']->driver()->getId();

    $response = $this->post(route('login.submit'), [
        'email' => 'login@example.com',
        'password' => 'SecurePassword123!',
    ]);

    $sessionIdAfterLogin = $this->app['session']->driver()->getId();

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
    expect($sessionIdAfterLogin)->not->toBe($sessionIdBeforeLogin);
});

test('invalid login uses the same generic error for unknown email and wrong password', function () {
    User::factory()->create([
        'email' => 'known@example.com',
        'password' => 'SecurePassword123!',
    ]);

    foreach ([
        ['email' => 'known@example.com', 'password' => 'wrong-password'],
        ['email' => 'unknown@example.com', 'password' => 'wrong-password'],
    ] as $credentials) {
        $this->from(route('login'))
            ->post(route('login.submit'), $credentials)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);

        $this->assertGuest();
    }
});

test('all course and student operations require authentication', function () {
    $course = Course::factory()->create();
    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '5551234567',
    ]);

    foreach ([
        route('courses.index'),
        route('courses.create'),
        route('courses.show', $course),
        route('courses.edit', $course),
        route('courses.search'),
        route('students.index'),
        route('students.data'),
        route('students.create'),
        route('students.show', $student),
        route('students.edit', $student),
    ] as $uri) {
        $this->get($uri)->assertRedirect(route('login'));
    }

    $this->post(route('courses.store'), [])->assertRedirect(route('login'));
    $this->put(route('courses.update', $course), [])->assertRedirect(route('login'));
    $this->delete(route('courses.destroy', $course))->assertRedirect(route('login'));
    $this->post(route('students.store'), [])->assertRedirect(route('login'));
    $this->put(route('students.update', $student), [])->assertRedirect(route('login'));
    $this->delete(route('students.destroy', $student))->assertRedirect(route('login'));
});

test('logout invalidates the session and protects application pages again', function () {
    $this->actingAs(User::factory()->create())
        ->withSession(['private-value' => 'stored'])
        ->post(route('logout'))
        ->assertRedirect(route('login'))
        ->assertSessionMissing('private-value');

    $this->assertGuest();
    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get('/logout')->assertMethodNotAllowed();
});

test('navbar shows guest links or authenticated links with post logout', function () {
    $this->get(route('login'))
        ->assertSee('Register')
        ->assertSee('Login')
        ->assertDontSee('Logout');

    $this->actingAs(User::factory()->create())
        ->get(route('courses.index'))
        ->assertSee('Courses')
        ->assertSee('Students')
        ->assertSee('Logout')
        ->assertSee('method="POST"', false);
});

test('admin seeder creates an administrator with a hashed password', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    expect($admin->role)->toBe('admin')
        ->and($admin->password)->not->toBe('Admin@123')
        ->and(Hash::check('Admin@123', $admin->password))->toBeTrue();
});

test('course creation assigns the authenticated owner and ignores submitted user id', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($owner)
        ->post(route('courses.store'), [
            'name' => 'Owned Course',
            'description' => 'The authenticated user owns this course.',
            'duration' => 8,
            'fee' => '125.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
            'user_id' => $otherUser->id,
        ])
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Owned Course',
        'user_id' => $owner->id,
    ]);
});

test('regular users can only list and manage their own courses', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownedCourse = Course::factory()->for($owner)->create([
        'name' => 'Owner Course',
    ]);
    $otherCourse = Course::factory()->for($otherUser)->create([
        'name' => 'Private Course',
    ]);

    $this->actingAs($owner)
        ->get(route('courses.index'))
        ->assertSee('Owner Course')
        ->assertDontSee('Private Course');

    $this->actingAs($otherUser);
    $this->get(route('courses.show', $ownedCourse))->assertForbidden();
    $this->get(route('courses.edit', $ownedCourse))->assertForbidden();
    $this->put(route('courses.update', $ownedCourse), [
        'name' => 'Tampered Course',
        'description' => 'Not allowed.',
        'duration' => 8,
        'fee' => '125.00',
        'difficulty' => 'Medium',
        'is_active' => '1',
    ])->assertForbidden();
    $this->delete(route('courses.destroy', $ownedCourse))->assertForbidden();

    $this->assertDatabaseHas('courses', [
        'id' => $ownedCourse->id,
        'name' => 'Owner Course',
        'user_id' => $owner->id,
    ]);
});

test('administrator can manage other users courses and shared students', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create([
        'role' => 'admin',
    ]);
    $course = Course::factory()->for($owner)->create([
        'name' => 'Another Users Course',
    ]);
    $student = Student::create([
        'name' => 'Institute Student',
        'email' => 'institute@example.com',
        'phone' => '5557654321',
    ]);

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertSee('Another Users Course');
    $this->get(route('courses.show', $course))->assertOk();
    $this->get(route('courses.edit', $course))->assertOk();
    $this->put(route('courses.update', $course), [
        'name' => 'Admin Updated Course',
        'description' => 'Updated by the administrator.',
        'duration' => 10,
        'fee' => '300.00',
        'difficulty' => 'Hard',
        'is_active' => '1',
    ])->assertRedirect(route('courses.show', $course));

    $this->get(route('students.show', $student))->assertOk();
    $this->put(route('students.update', $student), [
        'name' => 'Admin Updated Student',
        'email' => 'institute@example.com',
        'phone' => '5557654321',
    ])->assertRedirect(route('students.show', $student));
    $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Admin Updated Student',
    ]);
    $this->assertDatabaseMissing('courses', [
        'id' => $course->id,
    ]);
});

test('students are shared between regular users', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared-student@example.com',
        'phone' => '5551000000',
    ]);

    $this->actingAs($userB)
        ->getJson(route('students.data'))
        ->assertJsonPath('students.0.name', 'Shared Student');
    $this->get(route('students.show', $student))->assertOk();
    $this->get(route('students.edit', $student))->assertOk();
    $this->put(route('students.update', $student), [
        'name' => 'Updated Shared Student',
        'email' => 'shared-student@example.com',
        'phone' => '5551000001',
    ])->assertRedirect(route('students.show', $student));
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Shared Student',
    ]);

    $this->actingAs($userA)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));
    $this->assertDatabaseMissing('students', [
        'id' => $student->id,
    ]);
});

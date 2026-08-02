<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use App\PermissionKey;
use App\RoleKey;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PhaseOneStructureTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seed_creates_initial_profiles_and_permissions(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $admin = Role::query()->where('key', RoleKey::Admin->value)->firstOrFail();
        $teacher = Role::query()->where('key', RoleKey::Teacher->value)->firstOrFail();
        $student = Role::query()->where('key', RoleKey::Student->value)->firstOrFail();

        $this->assertModelExists($admin);
        $this->assertModelExists($teacher);
        $this->assertModelExists($student);
        $this->assertTrue($admin->permissions()->where('key', PermissionKey::ManageStudents->value)->exists());
        $this->assertTrue($teacher->permissions()->where('key', PermissionKey::ViewStudents->value)->exists());
        $this->assertFalse($student->permissions()->exists());
    }

    public function test_user_can_receive_role_and_resolve_permission(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $admin = Role::query()->where('key', RoleKey::Admin->value)->firstOrFail();

        $user->roles()->attach($admin);

        $this->assertTrue($user->hasRole(RoleKey::Admin));
        $this->assertTrue($user->hasPermission(PermissionKey::ManagePermissions));
    }

    public function test_student_policy_uses_seeded_permissions(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $adminUser = User::factory()->create();
        $teacherUser = User::factory()->create();
        $studentUser = User::factory()->create();
        $student = Student::factory()->create();

        $adminUser->roles()->attach(Role::query()->where('key', RoleKey::Admin->value)->firstOrFail());
        $teacherUser->roles()->attach(Role::query()->where('key', RoleKey::Teacher->value)->firstOrFail());
        $studentUser->roles()->attach(Role::query()->where('key', RoleKey::Student->value)->firstOrFail());

        $this->assertTrue($adminUser->can('delete', $student));
        $this->assertTrue($teacherUser->can('view', $student));
        $this->assertFalse($teacherUser->can('update', $student));
        $this->assertFalse($studentUser->can('view', $student));
    }

    public function test_student_can_be_linked_to_auth_user(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->for($user)->create([
            'full_name' => 'Joao da Silva',
        ]);

        $this->assertModelExists($student);
        $this->assertSame($user->id, $student->user->id);
        $this->assertSame('Joao da Silva', $user->student->full_name);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\PermissionKey;
use App\RoleKey;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            PermissionKey::ManageRoles->value => Permission::query()->updateOrCreate(
                ['key' => PermissionKey::ManageRoles->value],
                ['name' => 'Gerenciar perfis', 'description' => 'Criar, editar e atribuir perfis de acesso.']
            ),
            PermissionKey::ManagePermissions->value => Permission::query()->updateOrCreate(
                ['key' => PermissionKey::ManagePermissions->value],
                ['name' => 'Gerenciar permissões', 'description' => 'Criar e alterar permissões do sistema.']
            ),
            PermissionKey::ManageStudents->value => Permission::query()->updateOrCreate(
                ['key' => PermissionKey::ManageStudents->value],
                ['name' => 'Gerenciar alunos', 'description' => 'Criar, editar e inativar cadastros de alunos.']
            ),
            PermissionKey::ViewStudents->value => Permission::query()->updateOrCreate(
                ['key' => PermissionKey::ViewStudents->value],
                ['name' => 'Visualizar alunos', 'description' => 'Consultar cadastros de alunos.']
            ),
        ];

        $admin = Role::query()->updateOrCreate(
            ['key' => RoleKey::Admin->value],
            ['name' => 'Administrador', 'description' => 'Acesso administrativo completo.']
        );

        $teacher = Role::query()->updateOrCreate(
            ['key' => RoleKey::Teacher->value],
            ['name' => 'Professor', 'description' => 'Acesso aos alunos e aulas sob sua responsabilidade.']
        );

        $student = Role::query()->updateOrCreate(
            ['key' => RoleKey::Student->value],
            ['name' => 'Aluno', 'description' => 'Acesso do aluno ao próprio acompanhamento.']
        );

        $admin->permissions()->sync(collect($permissions)->pluck('id'));
        $teacher->permissions()->sync([
            $permissions[PermissionKey::ViewStudents->value]->id,
        ]);
        $student->permissions()->sync([]);
    }
}

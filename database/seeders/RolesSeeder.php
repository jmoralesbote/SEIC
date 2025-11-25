<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear los roles
        $roles = [
            'admin',
            'directivo',
            'maestro',
            'padre',
            'alumno',
        ];

        foreach ($roles as $rol) {
            Role::firstOrCreate(['name' => $rol]);
        }

        // Crear usuario admin si no existe
        if (!User::where('email', 'admin@seic.local')->exists()) {
            $admin = User::create([
                'name' => 'Administrador',
                'email' => 'admin@seic.local',
                'password' => Hash::make('password123'),
            ]);
            $admin->assignRole('admin');
        }

        $admin = Role::where('name', 'admin')->first();
        $permissions = Permission::pluck('id', 'id')->all();
        $admin->syncPermissions($permissions);

        $maestro = Role::where('name', 'maestro')->first();
        $maestro->givePermissionTo([
            'alumno-list',
            'alumno-create',
            'alumno-edit',
            'alumno-delete',

            'grupo-list',
            'grupo-create',
            'grupo-edit',
            'grupo-delete',

            'calificacion-list',
            'calificacion-create',
            'calificacion-edit',
            'calificacion-delete',

            'materia-list',
            'materia-create',
            'materia-edit',
            'materia-delete',
        ]);

        $padre = Role::where('name', 'padre')->first();
        $padre->givePermissionTo([
            'alumno-list',
            'alumno-edit',
 
            'maestro-list',

            'grupo-list',

            'calificacion-list',

            'materia-list',
        ]);

        $alumno = Role::where('name', 'alumno')->first();
        $alumno->givePermissionTo([
            'alumno-list',

            'maestro-list',

            'grupo-list',

            'calificacion-list',

            'materia-list',
        ]);

        $directivo = Role::where('name', 'directivo')->first();
        $directivo->givePermissionTo([
            'alumno-list',
            'alumno-create',
            'alumno-edit',
            'alumno-delete',

            'maestro-list',
            'maestro-create',
            'maestro-edit',
            'maestro-delete',

            'grupo-list',
            'grupo-create',
            'grupo-edit',
            'grupo-delete',

            'calificacion-list',
            'calificacion-create',
            'calificacion-edit',
            'calificacion-delete',

            'materia-list',
            'materia-create',
            'materia-edit',
            'materia-delete',
        ]);
    }
}

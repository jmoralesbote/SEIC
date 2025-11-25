<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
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
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}

<?php

namespace Modules\Egresados\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SICA\Entities\Role;

class EgresadosDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Solo registra la aplicación SIGE y sus roles en las tablas existentes del ERP,
     * sin crear cuentas ni contraseñas predeterminadas.
     */
    public function run(): void
    {
        // 1. Crear o asegurar el registro de la App de Egresados en la tabla `apps` (Bloque: Procesos de Apoyo)
        $app = DB::table('apps')->where('name', 'like', '%Egresados%')->orWhere('url', 'like', '%egresados%')->first();
        if (!$app) {
            $appId = DB::table('apps')->insertGetId([
                'name' => 'Egresados (SIGE)',
                'url' => '/egresados',
                'color' => '#e65100',
                'icon' => 'fas fa-user-graduate',
                'description' => 'Sistema Integrado de Gestión y Seguimiento a Egresados (SIGE), directorio laboral, encuestas y eventos.',
                'description_english' => 'Integrated Alumni Management and Tracking System (SIGE), job board, surveys and events.',
                'bloque_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $appId = $app->id;
            DB::table('apps')->where('id', $appId)->update([
                'name' => 'Egresados (SIGE)',
                'url' => '/egresados',
                'color' => $app->color ?? '#e65100',
                'icon' => $app->icon ?? 'fas fa-user-graduate',
                'bloque_id' => 3,
                'updated_at' => now(),
            ]);
        }

        // 2. Crear / Asegurar los Roles de Egresados en la tabla `roles`
        Role::firstOrCreate(
            ['slug' => 'superadmin'],
            [
                'name' => 'Super Administrador',
                'description' => 'Acceso total al sistema y módulos',
                'description_english' => 'Full access to the system and modules',
                'full_access' => 'Si',
                'app_id' => 1,
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'egresados.admin'],
            [
                'name' => 'Administrador Egresados',
                'description' => 'Administrador general del módulo de egresados SIGE',
                'description_english' => 'General administrator of the SIGE alumni module',
                'full_access' => 'No',
                'app_id' => $appId,
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'egresados.instructor'],
            [
                'name' => 'Instructor Egresados',
                'description' => 'Instructor encargado del seguimiento y evaluación de egresados CEFA',
                'description_english' => 'Instructor in charge of tracking and evaluating CEFA alumni',
                'full_access' => 'No',
                'app_id' => $appId,
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'egresados.egresado'],
            [
                'name' => 'Egresado',
                'description' => 'Graduado / Egresado de formación profesional del CEFA',
                'description_english' => 'Graduate / Alumni of vocational training at CEFA',
                'full_access' => 'No',
                'app_id' => $appId,
            ]
        );

        $this->command->info('¡Aplicación y roles del módulo de Egresados (SIGE) verificados sin cuentas predeterminadas!');
    }
}

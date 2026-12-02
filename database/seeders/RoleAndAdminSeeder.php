<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndAdminSeeder extends Seeder
{
    // 0 est réservé aux rôles globaux de la plateforme.
    private const PLATFORM_TEAM_ID = 0;

    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);

        // Définir le contexte global de RESIDENCE PRO.
        $registrar->setPermissionsTeamId(
            self::PLATFORM_TEAM_ID
        );

        // Création du rôle administrateur global.
        $superAdminRole = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
            'residence_id' => self::PLATFORM_TEAM_ID,
        ]);

        // Création du rôle client global.
        Role::firstOrCreate([
            'name' => 'client',
            'guard_name' => 'web',
            'residence_id' => self::PLATFORM_TEAM_ID,
        ]);

        // Récupération des identifiants depuis .env.
        $email = env(
            'RESIDENCE_ADMIN_EMAIL',
            'admin@residence-pro.local'
        );

        $password = env('RESIDENCE_ADMIN_PASSWORD');

        if (empty($password)) {
            throw new \RuntimeException(
                'Définis RESIDENCE_ADMIN_PASSWORD dans le fichier .env.'
            );
        }

        // Création du compte administrateur.
        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrateur RESIDENCE PRO',
                'password' => $password,
                'status' => 'active',
            ]
        );

        // Vérifier le statut du compte.
        $admin->update([
            'status' => 'active',
        ]);

        // Attribuer le rôle global.
        $admin->syncRoles([
            $superAdminRole,
        ]);

        // Réinitialiser le contexte.
        $registrar->setPermissionsTeamId(null);
    }
}

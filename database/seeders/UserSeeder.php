<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('nom_role', 'Admin')->first();
        $clientRole = Role::where('nom_role', 'Client')->first();
        $particulierRole = Role::where('nom_role', 'Particulier')->first();
        $collaborateurRole = Role::where('nom_role', 'Collaborateur')->first();

        // Vérification (important)
        if (!$adminRole || !$clientRole || !$particulierRole || !$collaborateurRole) {
            throw new \Exception('Les rôles ne sont pas encore créés.');
        }

        // Admin
        User::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'username' => 'admin',
            'email' => 'ayoublabra80@gmail.com',
            'password' => Hash::make('123456789'),
            'role_id' => $adminRole->id,
            'telephone' => '0600000000',
        ]);

        // Client
        // User::create([
        //     'nom' => 'Client',
        //     'prenom' => 'Test',
        //     'username' => 'client',
        //     'email' => 'yahya@gmail.com',
        //     'password' => Hash::make('123456789'),
        //     'role_id' => $clientRole->id,
        //     'telephone' => '0611111111',
        // ]);

        // Particulier
        User::create([
            'nom' => 'Particulier',
            'prenom' => 'Test',
            'username' => 'particulier',
            'email' => 'particulier@gmail.com',
            'password' => Hash::make('123456789'),
            'role_id' => $particulierRole->id,
            'telephone' => '0622222222',
        ]);
        User::create([
            'nom' => 'Collaborateur',
            'prenom' => 'Test',
            'username' => 'colaborateur',
            'email' => 'colaborateur@gmail.com',
            'password' => Hash::make('123456789'),
            'role_id' => $collaborateurRole->id,
            'telephone' => '0622222222',
        ]);
    }
}

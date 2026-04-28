<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['nom_role' => 'Admin']);
        Role::create(['nom_role' => 'Particulier']);
        Role::create(['nom_role' => 'Client']);
        Role::create(['nom_role' => 'Collaborateur']);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prestation;


class PrestationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Prestation::create([
            'nom_prestation' => 'coupe normal',
            'shop_id' => 1,
            'user_id' => 2
        ]);
        Prestation::create([
            'nom_prestation' => 'coupe dégradé',
            'shop_id' => 1,
            'user_id' => 2
        ]);
    }
}

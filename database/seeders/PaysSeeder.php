<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pays;


class PaysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $pays = [

            // 🌍 AFRIQUE
            ['nom_pays' => 'Maroc', 'code' => 'MA'],
            ['nom_pays' => 'Algérie', 'code' => 'DZ'],
            ['nom_pays' => 'Tunisie', 'code' => 'TN'],
            ['nom_pays' => 'Sénégal', 'code' => 'SN'],
            ['nom_pays' => 'Côte d\'Ivoire', 'code' => 'CI'],
            ['nom_pays' => 'Mali', 'code' => 'ML'],
            ['nom_pays' => 'Égypte', 'code' => 'EG'],
            ['nom_pays' => 'Afrique du Sud', 'code' => 'ZA'],
            ['nom_pays' => 'Nigeria', 'code' => 'NG'],
            ['nom_pays' => 'Kenya', 'code' => 'KE'],
            ['nom_pays' => 'Ghana', 'code' => 'GH'],

            // 🌍 EUROPE
            ['nom_pays' => 'France', 'code' => 'FR'],
            ['nom_pays' => 'Espagne', 'code' => 'ES'],
            ['nom_pays' => 'Italie', 'code' => 'IT'],
            ['nom_pays' => 'Allemagne', 'code' => 'DE'],
            ['nom_pays' => 'Belgique', 'code' => 'BE'],
            ['nom_pays' => 'Pays-Bas', 'code' => 'NL'],
            ['nom_pays' => 'Portugal', 'code' => 'PT'],
            ['nom_pays' => 'Suisse', 'code' => 'CH'],
            ['nom_pays' => 'Royaume-Uni', 'code' => 'GB'],
            ['nom_pays' => 'Suède', 'code' => 'SE'],
            ['nom_pays' => 'Norvège', 'code' => 'NO'],

            // 🌎 AMÉRIQUE DU NORD
            ['nom_pays' => 'Canada', 'code' => 'CA'],
            ['nom_pays' => 'États-Unis', 'code' => 'US'],
            ['nom_pays' => 'Mexique', 'code' => 'MX'],

            // 🌎 AMÉRIQUE DU SUD
            ['nom_pays' => 'Brésil', 'code' => 'BR'],
            ['nom_pays' => 'Argentine', 'code' => 'AR'],
            ['nom_pays' => 'Colombie', 'code' => 'CO'],
            ['nom_pays' => 'Chili', 'code' => 'CL'],
            ['nom_pays' => 'Pérou', 'code' => 'PE'],
            ['nom_pays' => 'Venezuela', 'code' => 'VE'],
            ['nom_pays' => 'Uruguay', 'code' => 'UY'],
        ];

        foreach ($pays as $p) {
            Pays::create($p);
        }
    }
}

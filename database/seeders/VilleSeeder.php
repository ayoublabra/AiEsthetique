<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Ville;

class VilleSeeder extends Seeder
{
    public function run()
    {
        $data = [

            // 🇲🇦 MAROC
            'Marrakech-Safi' => [
                ['nom' => 'Marrakech', 'code' => '40000'],
                ['nom' => 'Safi', 'code' => '46000'],
                ['nom' => 'Essaouira', 'code' => '44000']
            ],

            'Casablanca-Settat' => [
                ['nom' => 'Casablanca', 'code' => '20000'],
                ['nom' => 'Settat', 'code' => '26000'],
                ['nom' => 'El Jadida', 'code' => '24000']
            ],

            'Rabat-Salé-Kénitra' => [
                ['nom' => 'Rabat', 'code' => '10000'],
                ['nom' => 'Salé', 'code' => '11000'],
                ['nom' => 'Kénitra', 'code' => '14000']
            ],

            // 🇫🇷 FRANCE
            // 'France' => [

                'Île-de-France' => [
                    ['nom' => 'Paris', 'code' => '75000'],
                    ['nom' => 'Versailles', 'code' => '78000'],
                    ['nom' => 'Boulogne-Billancourt', 'code' => '92100'],
                    ['nom' => 'Saint-Denis', 'code' => '93200'],
                    ['nom' => 'Nanterre', 'code' => '92000'],
                ],

                'Auvergne-Rhône-Alpes' => [
                    ['nom' => 'Lyon', 'code' => '69000'],
                    ['nom' => 'Grenoble', 'code' => '38000'],
                    ['nom' => 'Saint-Étienne', 'code' => '42000'],
                ],

                'Provence-Alpes-Côte d\'Azur' => [
                    ['nom' => 'Marseille', 'code' => '13000'],
                    ['nom' => 'Nice', 'code' => '06000'],
                    ['nom' => 'Toulon', 'code' => '83000'],
                ],

                'Occitanie' => [
                    ['nom' => 'Toulouse', 'code' => '31000'],
                    ['nom' => 'Montpellier', 'code' => '34000'],
                    ['nom' => 'Nîmes', 'code' => '30000'],
                ],

                'Nouvelle-Aquitaine' => [
                    ['nom' => 'Bordeaux', 'code' => '33000'],
                    ['nom' => 'Limoges', 'code' => '87000'],
                ],

                'Hauts-de-France' => [
                    ['nom' => 'Lille', 'code' => '59000'],
                    ['nom' => 'Amiens', 'code' => '80000'],
                ],
            // ],

            // 🇪🇸 ESPAGNE
            // 'Espagne' => [

                'Madrid' => [
                    ['nom' => 'Madrid', 'code' => '28001'],
                    ['nom' => 'Alcalá de Henares', 'code' => '28801'],
                    ['nom' => 'Getafe', 'code' => '28901'],
                ],

                'Catalogne' => [
                    ['nom' => 'Barcelone', 'code' => '08001'],
                    ['nom' => 'Gérone', 'code' => '17001'],
                    ['nom' => 'Tarragone', 'code' => '43001'],
                    ['nom' => 'Lleida', 'code' => '25001'],
                ],

                'Andalousie' => [
                    ['nom' => 'Séville', 'code' => '41001'],
                    ['nom' => 'Málaga', 'code' => '29001'],
                    ['nom' => 'Grenade', 'code' => '18001'],
                    ['nom' => 'Cordoue', 'code' => '14001'],
                ],

                'Valence' => [
                    ['nom' => 'Valence', 'code' => '46001'],
                    ['nom' => 'Alicante', 'code' => '03001'],
                    ['nom' => 'Castellón de la Plana', 'code' => '12001'],
                ],

                'Pays basque' => [
                    ['nom' => 'Bilbao', 'code' => '48001'],
                    ['nom' => 'Saint-Sébastien', 'code' => '20001'],
                    ['nom' => 'Vitoria-Gasteiz', 'code' => '01001'],
                ],

                'Galice' => [
                    ['nom' => 'La Corogne', 'code' => '15001'],
                    ['nom' => 'Vigo', 'code' => '36201'],
                    ['nom' => 'Saint-Jacques-de-Compostelle', 'code' => '15701'],
                ],

                'Canaries' => [
                    ['nom' => 'Las Palmas', 'code' => '35001'],
                    ['nom' => 'Santa Cruz de Tenerife', 'code' => '38001'],
                ],

                'Îles Baléares' => [
                    ['nom' => 'Palma', 'code' => '07001'],
                    ['nom' => 'Ibiza', 'code' => '07800'],
                ],

                'Murcie' => [
                    ['nom' => 'Murcie', 'code' => '30001'],
                    ['nom' => 'Cartagena', 'code' => '30201'],
                ],

                'Aragon' => [
                    ['nom' => 'Saragosse', 'code' => '50001'],
                    ['nom' => 'Huesca', 'code' => '22001'],
                ],

                'Asturies' => [
                    ['nom' => 'Oviedo', 'code' => '33001'],
                    ['nom' => 'Gijón', 'code' => '33201'],
                ],

                'Castille-et-León' => [
                    ['nom' => 'Valladolid', 'code' => '47001'],
                    ['nom' => 'Salamanque', 'code' => '37001'],
                    ['nom' => 'Burgos', 'code' => '09001'],
                ],

                'Castille-La Manche' => [
                    ['nom' => 'Tolède', 'code' => '45001'],
                    ['nom' => 'Albacete', 'code' => '02001'],
                ],

                'Estrémadure' => [
                    ['nom' => 'Badajoz', 'code' => '06001'],
                    ['nom' => 'Cáceres', 'code' => '10001'],
                ],

                'Navarre' => [
                    ['nom' => 'Pampelune', 'code' => '31001'],
                ],

                'Cantabrie' => [
                    ['nom' => 'Santander', 'code' => '39001'],
                ],

                'La Rioja' => [
                    ['nom' => 'Logroño', 'code' => '26001'],
                ],
            // ],

             // 🇩🇿 ALGÉRIE

            // 🇨🇦 CANADA
            // 'Canada' => [

                'Québec' => [
                        ['nom' => 'Montréal', 'code' => 'H1A'],
                        ['nom' => 'Québec', 'code' => 'G1A'],
                        ['nom' => 'Laval', 'code' => 'H7A'],
                        ['nom' => 'Gatineau', 'code' => 'J8X'],
                    ],

                    'Ontario' => [
                        ['nom' => 'Toronto', 'code' => 'M5H'],
                        ['nom' => 'Ottawa', 'code' => 'K1A'],
                        ['nom' => 'Hamilton', 'code' => 'L8P'],
                    ],

                    'Colombie-Britannique' => [
                        ['nom' => 'Vancouver', 'code' => 'V5K'],
                        ['nom' => 'Victoria', 'code' => 'V8W'],
                    ],

                    'Alberta' => [
                        ['nom' => 'Calgary', 'code' => 'T2P'],
                        ['nom' => 'Edmonton', 'code' => 'T5J'],
                    ],
                // ],

             // 🇩🇿 ALGÉRIE

            // 🇺🇸 USA
            //  'États-Unis' => [

                'Californie' => [
                    ['nom' => 'Los Angeles', 'code' => '90001'],
                    ['nom' => 'San Francisco', 'code' => '94101'],
                    ['nom' => 'San Diego', 'code' => '92101'],
                ],

                'New York' => [
                    ['nom' => 'New York', 'code' => '10001'],
                    ['nom' => 'Buffalo', 'code' => '14201'],
                ],

                'Texas' => [
                    ['nom' => 'Houston', 'code' => '77001'],
                    ['nom' => 'Dallas', 'code' => '75201'],
                    ['nom' => 'Austin', 'code' => '73301'],
                ],

                'Floride' => [
                    ['nom' => 'Miami', 'code' => '33101'],
                    ['nom' => 'Orlando', 'code' => '32801'],
                ],
            // ],

            // 🇨🇦 CANADA
            // 'Canada' => [

                'Québec' => [
                    ['nom' => 'Montréal', 'code' => 'H1A'],
                    ['nom' => 'Québec', 'code' => 'G1A'],
                ],

                'Ontario' => [
                    ['nom' => 'Toronto', 'code' => 'M5H'],
                    ['nom' => 'Ottawa', 'code' => 'K1A'],
                ],
            // ],

            // 🇧🇷 BRÉSIL
            // 'Brésil' => [
                'São Paulo' => [
                    ['nom' => 'São Paulo', 'code' => '01000'],
                    ['nom' => 'Campinas', 'code' => '13000'],
                ],

                'Rio de Janeiro' => [
                    ['nom' => 'Rio de Janeiro', 'code' => '20000'],
                ],
            // ],

            // 🇦🇷 ARGENTINE
            // 'Argentine' => [
                'Buenos Aires' => [
                    ['nom' => 'Buenos Aires', 'code' => 'C1000'],
                    ['nom' => 'La Plata', 'code' => 'B1900'],
                ],
            // ],

            // 🇨🇴 COLOMBIE
            // 'Colombie' => [
                'Bogotá' => [
                    ['nom' => 'Bogotá', 'code' => '110111'],
                ],
            // ],

            // 🇨🇱 CHILI
            // 'Chili' => [
                'Santiago' => [
                    ['nom' => 'Santiago', 'code' => '8320000'],
                ],
            // ],

            // 🇵🇪 PÉROU
            // 'Pérou' => [
                'Lima' => [
                    ['nom' => 'Lima', 'code' => '15001'],
                ],
            // ],
        ];

        foreach ($data as $nomRegion => $villes) {

            $region = Region::where('nom_region', $nomRegion)->first();

            if (!$region) continue;

            foreach ($villes as $ville) {
                Ville::updateOrCreate(
                    [
                        'nom_ville' => $ville['nom'],
                        'region_id' => $region->id
                    ],
                    [
                        'postal_code' => $ville['code']
                    ]
                );
            }
        }
    }
}

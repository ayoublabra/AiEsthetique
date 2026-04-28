<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pays;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run()
    {
        $data = [

            // 🇲🇦 MAROC (OFFICIEL)
            'Maroc' => [
                'Tanger-Tétouan-Al Hoceïma',
                'Oriental',
                'Fès-Meknès',
                'Rabat-Salé-Kénitra',
                'Béni Mellal-Khénifra',
                'Casablanca-Settat',
                'Marrakech-Safi',
                'Drâa-Tafilalet',
                'Souss-Massa',
                'Guelmim-Oued Noun',
                'Laâyoune-Sakia El Hamra',
                'Dakhla-Oued Ed-Dahab'
            ],

            // 🇫🇷 FRANCE (13 régions)
            'France' => [
                'Auvergne-Rhône-Alpes',
                'Bourgogne-Franche-Comté',
                'Bretagne',
                'Centre-Val de Loire',
                'Corse',
                'Grand Est',
                'Hauts-de-France',
                'Île-de-France',
                'Normandie',
                'Nouvelle-Aquitaine',
                'Occitanie',
                'Pays de la Loire',
                'Provence-Alpes-Côte d\'Azur'
            ],

            // 🇪🇸 ESPAGNE (Communautés autonomes)
            'Espagne' => [
                'Andalousie',
                'Aragon',
                'Asturies',
                'Îles Baléares',
                'Pays basque',
                'Canaries',
                'Cantabrie',
                'Castille-La Manche',
                'Castille-et-León',
                'Catalogne',
                'Estrémadure',
                'Galice',
                'La Rioja',
                'Madrid',
                'Murcie',
                'Navarre',
                'Valence'
            ],

            // 🇨🇦 CANADA (Provinces + territoires)
            'Canada' => [
                'Alberta',
                'Colombie-Britannique',
                'Manitoba',
                'Nouveau-Brunswick',
                'Terre-Neuve-et-Labrador',
                'Nouvelle-Écosse',
                'Ontario',
                'Île-du-Prince-Édouard',
                'Québec',
                'Saskatchewan',
                'Territoires du Nord-Ouest',
                'Nunavut',
                'Yukon'
            ],

            // 🇺🇸 USA (50 états)
            'États-Unis' => [
                'Alabama','Alaska','Arizona','Arkansas','Californie','Caroline du Nord',
                'Caroline du Sud','Colorado','Connecticut','Dakota du Nord','Dakota du Sud',
                'Delaware','Floride','Géorgie','Hawaï','Idaho','Illinois','Indiana','Iowa',
                'Kansas','Kentucky','Louisiane','Maine','Maryland','Massachusetts','Michigan',
                'Minnesota','Mississippi','Missouri','Montana','Nebraska','Nevada',
                'New Hampshire','New Jersey','New Mexico','New York','Ohio','Oklahoma',
                'Oregon','Pennsylvanie','Rhode Island','Tennessee','Texas','Utah','Vermont',
                'Virginie','Virginie-Occidentale','Washington','Wisconsin','Wyoming'
            ],

            // 🇩🇪 ALLEMAGNE (länder)
            'Allemagne' => [
                'Bade-Wurtemberg','Bavière','Berlin','Brandebourg','Brême','Hambourg',
                'Hesse','Mecklembourg-Poméranie-Occidentale','Basse-Saxe',
                'Rhénanie-du-Nord-Westphalie','Rhénanie-Palatinat','Sarre',
                'Saxe','Saxe-Anhalt','Schleswig-Holstein','Thuringe'
            ],

            // 🇮🇹 ITALIE (régions)
            'Italie' => [
                'Abruzzes','Basilicate','Calabre','Campanie','Émilie-Romagne','Frioul-Vénétie Julienne',
                'Latium','Ligurie','Lombardie','Marches','Molise','Piémont','Pouilles',
                'Sardaigne','Sicile','Toscane','Trentin-Haut-Adige','Ombrie','Vallée d\'Aoste','Vénétie'
            ],
        ];

        foreach ($data as $nomPays => $regions) {

            $pays = Pays::where('nom_pays', $nomPays)->first();

            if (!$pays) continue;

            foreach ($regions as $region) {
                Region::updateOrCreate(
                    [
                        'nom_region' => $region,
                        'pays_id' => $pays->id
                    ],
                    []
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuPhoto;
use App\Models\User;
use App\Models\Prestation;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // récupérer user et prestation existants
        $user = User::first();
        $prestation = Prestation::first();

        if (!$user || !$prestation) {
            echo "❌ Ajoute au moins un user et une prestation avant\n";
            return;
        }

        // 🔥 création de plusieurs menus
        $menus = [
            [
                'nom_menu' => 'Coupe Homme',
                'description' => 'Coupe moderne + finition',
                'prix' => 50,
                'duree' => 30,
            ],
            [
                'nom_menu' => 'Coupe Femme',
                'description' => 'Coupe + brushing',
                'prix' => 120,
                'duree' => 60,
            ],
            [
                'nom_menu' => 'Coloration',
                'description' => 'Coloration complète',
                'prix' => 200,
                'duree' => 90,
            ],
        ];

        foreach ($menus as $data) {

            $menu = Menu::create([
                'nom_menu' => $data['nom_menu'],
                'description' => $data['description'],
                'prix' => $data['prix'],
                'duree' => $data['duree'],
                'prestation_id' => $prestation->id,
                'user_id' => $user->id,
            ]);

            // 🔥 ajouter plusieurs photos pour chaque menu
            $photos = [
                'menu1.jpg',
                'menu2.jpg',
                'menu3.jpg',
            ];

            foreach ($photos as $photo) {
                MenuPhoto::create([
                    'filename' => $photo,
                    'path' => 'uploads/menus/' . $photo,
                    'menu_id' => $menu->id,
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}

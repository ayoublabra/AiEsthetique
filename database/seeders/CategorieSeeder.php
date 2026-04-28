<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
      // 🔹 BARBER SHOP (MALE)
        $barber = Categorie::create([
            'nom_categorie' => 'Barber shop',
            'gender' => 'MALE',
            'parent_id' => null
        ]);

        // Sous-catégories Barber
        Categorie::create(['nom_categorie' => 'Coupe homme', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Barbe', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Dégradé', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Line up', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Soin barbe', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Rasage', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Contour', 'gender' => 'MALE', 'parent_id' => $barber->id]);
        Categorie::create(['nom_categorie' => 'Coloration', 'gender' => 'MALE', 'parent_id' => $barber->id]);

        // 🔹 SALON FEMME
        $salon = Categorie::create([
            'nom_categorie' => 'Salon de coiffure',
            'gender' => 'FEMALE',
            'parent_id' => null
        ]);
        Categorie::create(['nom_categorie' => 'Coupe femme', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);
        Categorie::create(['nom_categorie' => 'Coiffage', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);
        Categorie::create(['nom_categorie' => 'Shampoing', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);
        Categorie::create(['nom_categorie' => 'Balayage', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);
        Categorie::create(['nom_categorie' => 'Brushing', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);
        Categorie::create(['nom_categorie' => 'Coloration', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);
        Categorie::create(['nom_categorie' => 'Soin cheveux', 'gender' => 'FEMALE', 'parent_id' => $salon->id]);


        // 🔹 ONGLERIE
        $onglerie = Categorie::create([
            'nom_categorie' => 'Onglerie',
            'gender' => 'FEMALE',
            'parent_id' => null
        ]);

        Categorie::create(['nom_categorie' => 'Manucure', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Pédicure', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Gel', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Remplissage', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Semi permanante', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Dépose', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Nail art', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Capsule', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);
        Categorie::create(['nom_categorie' => 'Manucure & Vernis', 'gender' => 'FEMALE', 'parent_id' => $onglerie->id]);

         // 🔹 ONGLERIE
        $cils = Categorie::create([
            'nom_categorie' => 'Cils & Sourcils',
            'gender' => 'FEMALE',
            'parent_id' => null
        ]);

        Categorie::create(['nom_categorie' => 'Soucils', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);
        Categorie::create(['nom_categorie' => 'Epilation sourcils', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);
        Categorie::create(['nom_categorie' => 'Rehaussement de cils', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);
        Categorie::create(['nom_categorie' => 'Cils', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);
        Categorie::create(['nom_categorie' => 'Extensions de cils', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);
        Categorie::create(['nom_categorie' => 'Sourcils au fil', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);
        Categorie::create(['nom_categorie' => 'Teinture sourcils', 'gender' => 'FEMALE', 'parent_id' => $cils->id]);

        $institut = Categorie::create([
            'nom_categorie' => 'Institut de beauté',
            'gender' => 'FEMALE',
            'parent_id' => null
        ]);

        Categorie::create(['nom_categorie' => 'Injection des lèvres', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Soin du visage', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Gommage corps', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Peeling', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'lifting', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Maquillage', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Détatouage', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Bronzage par brumisation', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);

        $make_up = Categorie::create([
            'nom_categorie' => 'Maquillage',
            'gender' => 'FEMALE',
            'parent_id' => null
        ]);
        Categorie::create(['nom_categorie' => 'Maquillage complet du visage', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Maquillage à l’aérographe', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Tatouage des sourcils', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Maquillage très sophistiqué', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Consultation maquillage', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Maquillage naturel', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Maquillage du réveillon du Nouvel An', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);
        Categorie::create(['nom_categorie' => 'Maquillage du mariage', 'gender' => 'FEMALE', 'parent_id' => $institut->id]);


        $epilation = Categorie::create([
            'nom_categorie' => 'Epilation',
            'gender' => 'FEMALE',
            'parent_id' => null
        ]);

        Categorie::create(['nom_categorie' => 'Aisselles', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Cuisses', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Dos', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Jambes', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Maillot', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Maillot Brésilien', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Mains', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);
        Categorie::create(['nom_categorie' => 'Visage', 'gender' => 'FEMALE', 'parent_id' => $epilation->id]);


        $spa = Categorie::create([
            'nom_categorie' => 'Spa & Massage',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);

        Categorie::create(['nom_categorie' => 'Massage traditionnel', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Drainage lymphatique', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Massage Thai', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Massage dos', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Massage aux pieds chaudes', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Massage ayurvédique', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Massage intégral', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);
        Categorie::create(['nom_categorie' => 'Massage femme enceinte', 'gender' => 'MIXTE', 'parent_id' => $spa->id]);

        $tato = Categorie::create([
            'nom_categorie' => 'Tatouage',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);

        Categorie::create(['nom_categorie' => 'Détatouage ', 'gender' => 'MIXTE', 'parent_id' => $tato->id]);
        Categorie::create(['nom_categorie' => 'Session tatouage', 'gender' => 'MIXTE', 'parent_id' => $tato->id]);
        Categorie::create(['nom_categorie' => 'Consultayion tatouage', 'gender' => 'MIXTE', 'parent_id' => $tato->id]);
        Categorie::create(['nom_categorie' => 'Tatouage temporaire', 'gender' => 'MIXTE', 'parent_id' => $tato->id]);
        Categorie::create(['nom_categorie' => 'Artiste tatoueur style aquarelle', 'gender' => 'MIXTE', 'parent_id' => $tato->id]);

        $tresse = Categorie::create([
            'nom_categorie' => 'Tresse',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);



        Categorie::create(['nom_categorie' => 'Cornrows', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Loc Retwist', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'kids Braids', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Hair Braids', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Senegalese Twist', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Box Braids', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Loc Maintenance', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Locs', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        $soin_est = Categorie::create([
            'nom_categorie' => 'Soins esthétique',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);
        Categorie::create(['nom_categorie' => 'Hyaluronic acid Filler', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Hair Loss traitement', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Botox', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Face Lift', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Stretch Mark Removal', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);
        Categorie::create(['nom_categorie' => 'Breast Implant Surgery', 'gender' => 'MIXTE', 'parent_id' => $tresse->id]);

        $percing = Categorie::create([
            'nom_categorie' => 'Piercing',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);
        Categorie::create(['nom_categorie' => 'Piercing oreille', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'Piercing corps', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'Piercing du nombril', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'Piercing du nez', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'Piercing intime', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'piercing du cartilage', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'Piercing pour bébé', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);
        Categorie::create(['nom_categorie' => 'Piercing langue', 'gender' => 'MIXTE', 'parent_id' => $percing->id]);

        $dentaire = Categorie::create([
            'nom_categorie' => 'Santé dentaires',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);
        Categorie::create(['nom_categorie' => 'Traitement dentaire', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'Grillz dentaires', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'blanchiment des dents', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'Facettes dentaires', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'Appareil dentaire', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'Prothèses dentaires', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'dévitalisation de la dent', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);
        Categorie::create(['nom_categorie' => 'obturation dentaire', 'gender' => 'MIXTE', 'parent_id' => $dentaire->id]);

        $sante_bien_etre = Categorie::create([
            'nom_categorie' => 'Santé & Bien-être',
            'gender' => 'MIXTE',
            'parent_id' => null
        ]);
        Categorie::create(['nom_categorie' => 'chiropraxie', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'Acupuncture', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'thérapie manuelle', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'Entraînement personne', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'Boxe', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'Entraînement cardio', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'Consultant en nutrition', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);
        Categorie::create(['nom_categorie' => 'Mesure du taux de masse grasse', 'gender' => 'MIXTE', 'parent_id' => $sante_bien_etre->id]);

    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Shop;
use App\Models\Pays;
class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::where('parent_id')->get();
        $shops = Shop::all();
        $pays= Pays::all();
        return view('home', compact('categories', 'shops', 'pays'));
    }
    public function categoriesPage(string $nom = null)
    {
        $pays = Pays::all();
        $categorie=null;
        $categories = null;
        if ($nom) {
            $categorie=categorie::where('nom_categorie',urldecode($nom))->first();
            // catégories principales uniquement
            $categories = Categorie::whereNull('parent_id')
                ->with('children') // 🔥 charge les sous-catégories
                ->get();
        }


        return view('categories', compact('pays', 'categories', 'categorie'));
    }
    public function shopsPage($nom)
    {
        $query = \App\Models\Shop::with(['prestations', 'profilePhoto']);

        // décoder le nom (ex: Barber%20shop)
        $nom = urldecode($nom);

        // récupérer la catégorie sélectionnée
        $categorie = \App\Models\Categorie::with('children')
            ->where('nom_categorie', $nom)
            ->first();

        if ($categorie) {

            // récupérer IDs children + parent
            $childrenIds = $categorie->children->pluck('id');
            $allIds = $childrenIds->push($categorie->id);

            // filtrer shops
            $query->whereHas('shopCategories', function ($q) use ($allIds) {
                $q->whereIn('categorie_id', $allIds);
            });
        }

        $shops = $query->get();

        // ❌ AVANT : toutes les catégories
        // ✅ MAINTENANT : seulement les children de la catégorie sélectionnée
        $children = $categorie ? $categorie->children : collect();

        return view('shops', compact('shops', 'children', 'categorie'));
    }
    public function detailShop($nom = null, $nom_shop = null)
    {
        $nom_shop = urldecode($nom_shop);

        $shop = \App\Models\Shop::with([
            'photos',
            'profilePhoto',
            'prestations.menus'
        ])->where('nom_salon', $nom_shop)->firstOrFail();

        // photos triées (profile en premier)
        $photos = $shop->photos;
        // dd($photos->first()->path);
        return view('detail', compact('shop', 'photos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

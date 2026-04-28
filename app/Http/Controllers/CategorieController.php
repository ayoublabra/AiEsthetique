<?php

namespace App\Http\Controllers;
use App\Models\Categorie;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::all();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all();

        return view('admin.categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Categorie::create($request->all());

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée avec succès');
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
        $categorie = Categorie::findOrFail($id);
        $categories = Categorie::all();

        // dd($categorie);
        return view('admin.categories.edit', compact('categorie','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $categorie = Categorie::findOrFail($id);
        $categorie->update($request->all());

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $categorie = Categorie::findOrFail($id);
        $categorie->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée avec succès');
    }
    // public function getSousCategorie(Request $request)
    // {
    //     $categoriesId = explode(',', $request->categoriesId);
    //     $categories = DB::table('categories')
    //         ->whereIn('categories.parent_id', $categoriesId)
    //         ->select(
    //             'categories.id',
    //             'categories.nom_categorie',
    //             'categories.parent_id'
    //         )
    //         ->get();

    //         dd($categories);

    //     return response()->json($categories);
    // }
    public function getSousCategorie(Request $request)
    {
        // 1. Transformer le string en tableau
        $categoriesId = explode(',', $request->categoriesId);
        $categoriesId = array_map('intval', $categoriesId); // nettoyer

        // 2. Requête avec jointure pour récupérer le nom du parent
        $categories = DB::table('categories as child')
            ->join('categories as parent', 'child.parent_id', '=', 'parent.id')
            ->whereIn('child.parent_id', $categoriesId)
            ->select(
                'child.id',
                'child.nom_categorie',
                'child.parent_id',
                'parent.nom_categorie as parent_name' // nom du parent
            )
            ->get()
            ->groupBy('parent_name'); // grouper par nom du parent
        // 3. Retourner
        return response()->json($categories);
    }


}

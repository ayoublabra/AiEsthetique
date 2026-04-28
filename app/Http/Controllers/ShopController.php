<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\ShopPhoto;

use App\Models\Categorie;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role_id == 1) {
            $shops = Shop::all();
            return view('admin.shops.index', compact('shops'));
        }elseif (Auth::user()->role_id==2) {
            $shops = Shop::where('user_id', Auth::user()->id )->get();
            return view('particulier.shops.index', compact('shops'));
        }

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoriesParent = Categorie::where('parent_id',null)->get();
         if (Auth::user()->role_id == 1) {
             return view('admin.shops.create', compact('categoriesParent'));
        }elseif (Auth::user()->role_id==2) {
            return view('particulier.shops.create', compact('categoriesParent'));
        }
        // dd($categoriesParent);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $user_id = Auth::user()->id; // Récupérer l'ID de l'utilisateur connecté
        // 1. Créer le shop
        $shop = new Shop($request->all());
        $shop->user_id = Auth::id();
        $shop->save();

        // 2. Upload des photos
        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $index => $file_local) {

                $extension = strtolower($file_local->getClientOriginalExtension());

                if (in_array($extension, ['jpg', 'png', 'jpeg'])) {

                    // Nom unique (important pour éviter écrasement)
                    $name = time() . '_' . uniqid() . '.' . $extension;

                    // Déplacement vers public
                    $file_local->move(public_path('images/shops'), $name);

                    // Chemin relatif (important pour affichage)
                    $relativePath = 'images/shops/' . $name;

                    // Enregistrement en base
                    ShopPhoto::create([
                        'shop_id' => $shop->id,
                        'user_id' => $user_id,
                        'filename' => $name,
                        'is_profile' => $request->profile_photo == $index ? true : false,
                        'path' => $relativePath,
                    ]);
                }
            }
        }
        if (Auth::user()->role_id==1) {
            return redirect()->route('admin.shops.index')->with('success', 'Shop ajouté avec succès');
        }elseif (Auth::user()->role_id==2) {
            return redirect()->route('particulier.shops.index')->with('success', 'Shop ajouté avec succès');
        }

    }
    // public function store(Request $request)
    // {
    //      Shop::create($request->all());

    //     return redirect()->route('admin.shops.index')->with('success', 'Shop créée avec succès');
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $shop = Shop::findOrFail($id);
        $shops = Shop::all();

        // dd($shop);
        return view('admin.shops.edit', compact('shop','shops'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $shop = Shop::findOrFail($id);
        $shops = Shop::all();

        // dd($shop);
        return view('admin.shops.edit', compact('shop','shops'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $shop = Shop::findOrFail($id);
        $shop->update($request->all());

        return redirect()->route('admin.shops.index')->with('success', 'Catégorie mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $shop = Shop::findOrFail($id);
        $shop->delete();

        return redirect()->route('admin.shops.index')->with('success', 'Catégorie supprimée avec succès');
    }

    // public function getSousCategorie(Request $request){
    //     $choice= $request->input('categorie');
    //     $sousCategories = Categorie::where('parent_id',$choice)->get();

    //     // dd($categories);
    //     return view('shops.sousCategorie',compact('sousCategories'));
    // }
    function saveShop(Request $request)  {

    }
    // public function setProfilePhoto($id)
    // {
    //     $photo = ShopPhoto::findOrFail($id);

    //     // reset
    //     ShopPhoto::where('shop_id', $photo->shop_id)->update(['is_profile' => false]);

    //     // set new
    //     $photo->is_profile = true;
    //     $photo->save();

    //     return back();
    // }
    // public function rotatePhoto($id)
    // {
    //     $photo = ShopPhoto::findOrFail($id);

    //     $path = public_path($photo->path);

    //     $image = imagecreatefromjpeg($path);

    //     // rotation 90°
    //     $rotated = imagerotate($image, 90, 0);

    //     imagejpeg($rotated, $path);

    //     imagedestroy($image);
    //     imagedestroy($rotated);

    //     return back();
    // }

}

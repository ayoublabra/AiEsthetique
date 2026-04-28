<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Pays;
use Illuminate\Support\Facades\Hash;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        // dd($users[0]);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        $pays = Pays::all();
        // dd($users[0]);
        return view('admin.users.create', compact('roles','pays'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = new User();
        $user->nom=$request->nom;
        $user->prenom=$request->prenom;
        $user->email=$request->email;
        $user->telephone=$request->telephone;
        $user->username=$request->username;
        $user->role_id=$request->role_id;
        $user->is_blocked=false;
        $user->password= Hash::make($request->password);

        $file_local = $request->file('photo_profil');
        $username = $request->username;

        if ($file_local) {
            $extension = $file_local->getClientOriginalExtension();

            if (in_array($extension, ['jpg', 'png', 'jpeg'])) {
                $name = $username . '.' . $extension;

                // Déplace le fichier et obtient le chemin relatif
                $file_local->move(public_path('photo_profils'), $name);
                $relativePath = 'images/photos_profils/' . $name;
                // Enregistre le chemin relatif dans la base de données
                $user->filename = $name;
                $user->path = $relativePath;

            }
        }
        $user->save();
        return redirect()->route('admin.users.index')->with('success', 'User créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.profile', compact('user'));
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
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User supprimé avec succès');
    }

}

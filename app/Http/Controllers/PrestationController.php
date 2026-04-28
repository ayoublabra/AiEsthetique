<?php

namespace App\Http\Controllers;
use App\Models\Prestation;

use App\Models\Shop;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PrestationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        if (Auth::user()->role_id == 1) {
            $prestations = Prestation::all();
            return view('admin.prestations.index', compact('prestations'));
        }elseif (Auth::user()->role_id==2) {
            $prestations = Prestation::where('user_id', Auth::user()->id )->get();
            return view('particulier.prestations.index', compact('prestations'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role_id == 1) {
            $shops = Shop::all();
            return view('admin.prestations.create', compact('shops'));
        }elseif (Auth::user()->role_id==2) {
            $shops = Shop::where('user_id', Auth::user()->id )->get();
            return view('particulier.prestations.create', compact('shops'));
        }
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

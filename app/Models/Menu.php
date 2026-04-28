<?php

namespace App\Models;
use App\Models\Prestation;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'nom_menu',
        'description',
        'prix',
        'duree',
        'prestation_id',
        'user_id'
    ];
    public function prestation()
    {
        return $this->belongsTo(Prestation::class, 'prestation_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function photos()
    {
        return $this->hasMany(MenuPhoto::class, 'menu_id');
    }
}

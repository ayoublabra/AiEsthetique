<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Shop;
use App\Models\User;


class Prestation extends Model
{
    protected $table = 'prestations'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'nom_prestation',
        'shop_id',
        'user_id'
    ];
    public function shop()
    {
        return $this->belongsTo(Shop::class, 'shop_id','id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }
    public function menus()
    {
        return $this->hasMany(Menu::class, 'prestation_id','id');
    }

}

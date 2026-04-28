<?php

namespace App\Models;
use App\Models\Categorie;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ShopCategorie extends Model
{
     use HasFactory;
    protected $fillable = [
        'categorie_id',
        'shop_id'
    ];
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id', 'id');
    }
    public function shop()
    {
        return $this->belongsTo(Shop::class, 'shop_id', 'id');
    }
}

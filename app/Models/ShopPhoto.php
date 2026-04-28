<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Shop;
use App\Models\User;

class ShopPhoto extends Model
{
    protected $table = 'shop_photos'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'filename',
        'path',
        'is_profile',
        'shop_id',
        'user_id'
    ];
    public function shop()
    {
        return $this->belongsTo(Shop::class, 'shop_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
      /**
     * Accessor pour générer l'URL complète de l'image
     */
    public function getImageUrlAttribute()
    {
        return $this->path
            ? asset('images/shops/' . $this->path)
            : asset('images/default.jpg');
    }
}

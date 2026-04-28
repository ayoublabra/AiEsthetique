<?php

namespace App\Models;
use App\Models\ShopPhoto;
use App\Models\Categorie;
use App\Models\ShopCategorie;
use App\Models\Prestation;
use App\Models\User;
use App\Models\Menu;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shop extends Model
{
    use HasFactory;

    protected $table = 'shops'; // ou tbl_shops si tu veux garder le même nom

    protected $fillable = [
        'nom_salon',
        'description',
        'site_web',
        'ice',
        'telephone',
        'email',
        'adresse',
        'gender',
        'user_id',
        'is_abonnement_active',
        'abonnement_expiration_date',
        // 'categorie_id'
    ];
     public function photos()
    {
        return $this->hasMany(ShopPhoto::class, 'shop_id');
    }
    public function prestations()
    {
        return $this->hasMany(Prestation::class, 'shop_id');
    }

    public function profilePhoto()
    {
        return $this->hasOne(ShopPhoto::class)->where('is_profile', true);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function shopCategories()
    {
        return $this->hasMany(ShopCategorie::class, 'shop_id', 'id');
    }
    public function menus()
    {
        return $this->hasManyThrough(
            Menu::class,
            Prestation::class,
            'shop_id',       // FK dans prestations
            'prestation_id', // FK dans menus
            'id',            // PK shop
            'id'             // PK prestation
        );
    }

}

<?php

namespace App\Models;
use App\Models\ShopCategorie;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
     protected $table = 'categories'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'nom_categorie',
        'parent_id',
        'gender'
    ];
    public function parent()
    {
        return $this->belongsTo(Categorie::class, 'parent_id');
    }
    public function children()
    {
        return $this->hasMany(Categorie::class, 'parent_id');
    }
    public function shopCategories()
    {
        return $this->hasMany(ShopCategorie::class, 'categorie_id', 'id');
    }

}

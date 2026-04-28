<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
     protected $table = 'villes'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'nom_ville',
        'region_id',
        'postal_code'
    ];
    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }
}

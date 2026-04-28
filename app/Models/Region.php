<?php

namespace App\Models;
use App\Models\Pays;

use App\Models\Ville;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $table = 'regions'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'nom_region'       ,
        'pays_id'
    ];
    public function pays()
    {
        return $this->belongsTo(Pays::class, 'pays_id');
    }
    public function villes()
    {
        return $this->hasMany(Ville::class, 'region_id');
    }
}

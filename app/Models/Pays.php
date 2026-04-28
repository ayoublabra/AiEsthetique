<?php

namespace App\Models;
use App\Models\Region;

use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    protected $table = 'pays'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'nom_pays'       ,
        'code'
    ];
    public function regions()
    {
        return $this->hasMany(Region::class, 'pays_id');
    }
}

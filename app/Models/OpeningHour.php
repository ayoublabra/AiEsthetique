<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Shop;
class OpeningHour extends Model
{
    use HasFactory;
    protected $table = 'opening_hours'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'shop_id',
        'day',
        'open_time',
        'close_time',
        'is_closed'
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}

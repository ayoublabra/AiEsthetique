<?php

namespace App\Models;
use App\Models\Menu;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class MenuPhoto extends Model
{
    protected $table = 'menu_photos'; // tbl_categories si tu veux garder le nom

    protected $fillable = [
        'filename',
        'path',
        'menu_id',
        'user_id'
    ];
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

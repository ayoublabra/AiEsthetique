<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;
use App\Models\Shop;
use App\Models\Prestation;
use App\Models\Menu;
use App\Models\Rendezvous;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'username',
        'prenom',
        'email',
        'password',
        'role_id',
        'is_blocked',
        'telephone',
        'adresse',
        ''
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    public function isAdmin()
    {
        return $this->role->nom_role === 'Admin';
    }

    public function isClient()
    {
        return $this->role->nom_role === 'Client';
    }

    public function isParticulier()
    {
        return $this->role->nom_role === 'Particulier';
    }

    public function shops()
    {
        return $this->hasMany(Shop::class, 'user_id');
    }
     public function prestations()
    {
        return $this->hasMany(Prestation::class, 'user_id');
    }
    public function menus()
    {
        return $this->hasMany(Menu::class, 'user_id');
    }
    // rdv pris par client
    public function rendezvousClient()
    {
        return $this->hasMany(Rendezvous::class, 'client_id');
    }

    // rdv reçus (prestataire)
    public function rendezvousPrestataire()
    {
        return $this->hasMany(Rendezvous::class, 'prestataire_id');
    }
}

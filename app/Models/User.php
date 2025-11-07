<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi: Satu User (Customer) bisa punya banyak Reservasi.
     */
    public function reservasi()
    {
        // Model 'Reservasi' sudah ada di namespace yang sama,
        // jadi 'use App\Models\Reservasi' tidak wajib,
        // tapi ini best practice untuk kejelasan.
        return $this->hasMany(Reservasi::class, 'user_id', 'id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_kursi';
    public $timestamps = false; 

    /**
     * Relasi: Satu Kursi dimiliki oleh satu Studio.
     */
    public function studio()
    {
        return $this->belongsTo(Studio::class, 'id_studio', 'id_studio');
    }

    /**
     * Relasi: Satu Kursi bisa ada di banyak Tiket.
     */
    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'id_kursi', 'id_kursi');
    }
}
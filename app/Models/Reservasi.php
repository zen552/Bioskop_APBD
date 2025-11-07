<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// TAMBAHKAN 'use' STATEMENT INI
use App\Models\User;
use App\Models\Tiket;
use App\Models\Pembayaran;

class Reservasi extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_reservasi';
    protected $fillable = ['user_id', 'tanggal_reservasi'];

    /**
     * Relasi: Satu Reservasi dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi: Satu Reservasi punya banyak Tiket.
     */
    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'id_reservasi', 'id_reservasi');
    }

    /**
     * Relasi: Satu Reservasi punya satu Pembayaran.
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_reservasi', 'id_reservasi');
    }
}
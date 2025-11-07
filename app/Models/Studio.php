<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// PASTIKAN 2 'use' STATEMENT INI ADA
use App\Models\Kursi;
use App\Models\Jadwal;

class Studio extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_studio';

    public function kursi()
    {
        return $this->hasMany(Kursi::class, 'id_studio', 'id_studio');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_studio', 'id_studio');
    }
}
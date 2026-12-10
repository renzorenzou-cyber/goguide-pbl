<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketFoto extends Model
{
    protected $table = 'paket_foto';
    protected $primaryKey = 'id_foto';
    protected $fillable = ['id_paket', 'foto', 'urutan'];

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto && file_exists(public_path($this->foto)) ? asset($this->foto) : null;
    }

    public function paket()
    {
        return $this->belongsTo(PaketWisata::class, 'id_paket', 'id_paket');
    }
}
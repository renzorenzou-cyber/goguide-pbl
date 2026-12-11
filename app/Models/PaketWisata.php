<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    protected $table = 'paket_wisata';
    protected $primaryKey = 'id_paket';
    protected $fillable = [
        'nama_paket', 'harga_paket', 'persen_fee_guide', 'durasi',
        'deskripsi', 'fasilitas', 'foto', 'status',
    ];

    public function scopeAktif($query)
    {
        return $query->where('paket_wisata.status', 'Aktif');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto && file_exists(public_path($this->foto)) ? asset($this->foto) : null;
    }

    public function objek()
    {
        return $this->belongsToMany(ObjekWisata::class, 'detail_paket_wisata', 'id_paket', 'id_objek', 'id_paket', 'id_objek')
            ->withPivot('urutan', 'durasi_kunjungan', 'keterangan')
            ->orderBy('detail_paket_wisata.urutan');
    }

    public function guide()
    {
        return $this->belongsToMany(Guide::class, 'tour_guide', 'id_paket', 'id_guide', 'id_paket', 'id_guide')
            ->wherePivot('status', 'Aktif');
    }

 /** Foto galeri yang diunggah admin (di luar foto cover). */
    public function galeri()
    {
        return $this->hasMany(PaketFoto::class, 'id_paket', 'id_paket')
            ->orderBy('urutan')
            ->orderBy('id_foto');
    }

        /** Semua ulasan untuk paket ini (lewat booking). Dipakai menghitung rating paket tanpa tabel baru. */
    public function ulasan()
    {
        return $this->hasManyThrough(
            Ulasan::class,   // tabel tujuan
            Booking::class,  // tabel perantara
            'id_paket',      // kolom di booking yang menunjuk ke paket
            'id_booking',    // kolom di ulasan yang menunjuk ke booking
            'id_paket',      // primary key paket
            'id_booking'     // primary key booking
        );
    }

        /** Durasi paket dalam menit, dibaca dari teks seperti "8 jam" atau "2,5 jam". */
    public function durasiMenit(): int
    {
        if (! preg_match('/\d+(?:[.,]\d+)?/', (string) $this->durasi, $m)) {
            return 0;
        }

        return (int) round((float) str_replace(',', '.', $m[0]) * 60);
    }

    /** Fee guide per peserta (harga paket x persentase fee). */
    public function feePerPeserta(): int
    {
        return (int) round($this->harga_paket * $this->persen_fee_guide / 100);
    }

    /** 90 menjadi "1 jam 30 menit". */
    public static function labelMenit(int $menit): string
    {
        $jam  = intdiv($menit, 60);
        $sisa = $menit % 60;

        return trim(($jam ? "{$jam} jam" : '') . ($jam && $sisa ? ' ' : '') . ($sisa ? "{$sisa} menit" : '')) ?: '0 menit';
    }

    /**
     * Rencana waktu per objek, dimulai dari $jamMulai ("08:00").
     * Lama di lokasi diambil dari detail paket. Sisa durasi paket (perjalanan dan istirahat)
     * dibagi rata sebagai jeda antar objek, sehingga objek terakhir selesai sekitar estimasi selesai tour.
     * Semua jam adalah perkiraan.
     */
    public function rencanaKunjungan(string $jamMulai = '08:00'): array
    {
        $fmt = fn (int $menit) => sprintf('%02d:%02d', intdiv($menit, 60) % 24, $menit % 60);

        [$h, $mnt] = array_map('intval', explode(':', substr($jamMulai, 0, 5)) + [0, 0]);
        $mulai     = $h * 60 + $mnt;

        $objek    = $this->objek;
        $n        = $objek->count();
        $total    = $this->durasiMenit();
        $dilokasi = (int) $objek->sum(fn ($o) => (int) $o->pivot->durasi_kunjungan);
        $jeda     = $n > 1 ? intdiv(max(0, $total - $dilokasi), $n - 1) : 0;

        $stops     = [];
        $t         = $mulai;
        $akhirStop = $mulai;
        foreach ($objek as $o) {
            $lama      = max(0, (int) $o->pivot->durasi_kunjungan);
            $stops[]   = ['objek' => $o, 'tiba' => $fmt($t), 'selesai' => $fmt($t + $lama), 'lama' => $lama];
            $akhirStop = $t + $lama;
            $t         = $akhirStop + $jeda;
        }

        return [
            'stops'   => $stops,
            'jeda'    => $jeda,
            'mulai'   => $fmt($mulai),
            'selesai' => $fmt(max($mulai + $total, $akhirStop)),
            'total'   => $total,
        ];
    }

    public function booking()
    {
        return $this->hasMany(Booking::class, 'id_paket', 'id_paket');
    }
}

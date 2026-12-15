<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Guide;
use App\Models\KategoriWisata;
use App\Models\ObjekWisata;
use App\Models\PaketWisata;
use App\Models\User;
use App\Services\JadwalOtomatis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * DATA WISATA BALI (untuk simulasi presentasi).
 *
 * YANG DIHAPUS : semua booking (ulasan & notifikasi booking ikut terhapus), semua paket,
 *                objek, area, kategori lama, dan 2 akun wisatawan contoh (customer1/2@goguide.test).
 * YANG DIISI   : kategori, area, 14 objek wisata, 8 paket, tautan guide-paket, jadwal guide.
 * TIDAK DISENTUH: akun admin, akun guide, dan akun wisatawan lain.
 *
 * Jalankan : php artisan db:seed --class=DataWisataAsliSeeder
 * Foto     : taruh file di public/images/objek/{slug}.jpg  dan  public/images/paket/{slug}.jpg
 *            (slug = nama dalam huruf kecil dipisah tanda minus, contoh: pura-tanah-lot.jpg),
 *            lalu jalankan seeder lagi. Atau upload lewat halaman admin.
 *
 * Harga tiket = perkiraan tiket masuk WNI dewasa 2026 (sumber berbeda-beda, bisa berubah) -> cek ulang.
 * Harga paket = jasa guide per peserta. Tiket masuk objek dianggap dibayar terpisah di lokasi.
 */
class DataWisataAsliSeeder extends Seeder
{
    public function run(): void
    {
        if (! $this->command || ! $this->command->confirm(
            'Ini MENGHAPUS semua booking, paket, objek, area & kategori lama, lalu mengisi data wisata baru. Lanjut?',
            false
        )) {
            $this->command?->warn('Dibatalkan, tidak ada yang diubah.');
            return;
        }

        DB::transaction(function () {
            $this->hapusDataTes();
            $objek = $this->isiObjekWisata();
            $paket = $this->isiPaket($objek);
            $this->hubungkanGuide($paket);
        });

        $this->isiJadwalGuide();

        $this->command->info('Selesai: ' . ObjekWisata::count() . ' objek wisata, ' . PaketWisata::count() . ' paket.');
    }

    // ------------------------------------------------------------------ HAPUS DATA TES
    private function hapusDataTes(): void
    {
        // Urutan penting karena foreign key: booking dulu, baru paket, objek, lalu area & kategori
        DB::table('booking')->delete();                       // ulasan, notifikasi booking, bahan bakar ikut terhapus
        if (Schema::hasTable('paket_foto')) {
            DB::table('paket_foto')->delete();
        }
        DB::table('paket_wisata')->delete();                  // detail_paket_wisata & tour_guide ikut terhapus
        DB::table('objek_wisata')->delete();
        DB::table('area')->delete();
        DB::table('kategori_wisata')->delete();

        DB::table('guide')->update(['rating' => 0]);          // ulasan lama sudah hilang

        // Akun wisatawan contoh dari DemoDataSeeder (profil wisatawan ikut terhapus)
        User::whereIn('email', ['customer1@goguide.test', 'customer2@goguide.test'])->delete();
    }

    // ------------------------------------------------------------------ OBJEK WISATA
    private function isiObjekWisata(): array
    {
        $kategori = [];
        foreach ([
            'Gunung'     => 'Wisata pendakian dan pemandangan pegunungan',
            'Danau'      => 'Wisata danau dan sekitarnya',
            'Pantai'     => 'Wisata pantai dan tebing pesisir',
            'Air Terjun' => 'Wisata air terjun',
            'Budaya'     => 'Wisata budaya, pura, dan sejarah',
            'Persawahan' => 'Wisata persawahan dan terasering',
        ] as $nama => $desk) {
            $kategori[$nama] = KategoriWisata::create(['nama_kategori' => $nama, 'deskripsi' => $desk]);
        }

        $area = [];
        foreach ([
            ['Kintamani', 'Bangli'], ['Ubud', 'Gianyar'], ['Tampaksiring', 'Gianyar'],
            ['Tanah Lot', 'Tabanan'], ['Bedugul', 'Tabanan'], ['Canggu', 'Badung'],
            ['Kuta', 'Badung'], ['Uluwatu', 'Badung'], ['Nusa Penida', 'Klungkung'], ['Sanur', 'Denpasar'],
        ] as [$nama, $kabupaten]) {
            $area[$nama] = Area::create(['nama_area' => $nama, 'kabupaten' => $kabupaten]);
        }

        // [nama, kategori, area, alamat, harga tiket (null = tidak ada tiket resmi / belum pasti), foto cadangan, deskripsi]
        $data = [
            ['Gunung Batur', 'Gunung', 'Kintamani', 'Kintamani, Kabupaten Bangli', null, null,
                'Gunung berapi aktif setinggi sekitar 1.717 mdpl di tepi kaldera Batur. Pendakian ke puncak ditempuh sekitar 2 jam dan terkenal sebagai tempat melihat matahari terbit dengan latar Gunung Agung, Gunung Abang, dan Danau Batur.'],
            ['Danau Batur', 'Danau', 'Kintamani', 'Kintamani, Kabupaten Bangli', null, null,
                'Danau kaldera terbesar di Bali yang terletak di kaki Gunung Batur. Di sekitarnya terdapat desa-desa tradisional dan pemandian air panas Toya Bungkah.'],
            ['Air Terjun Tegenungan', 'Air Terjun', 'Ubud', 'Desa Kemenuh, Kecamatan Sukawati, Kabupaten Gianyar', 20000, 'images/tours/tegenungan.jpg',
                'Air terjun setinggi sekitar 15 meter yang jatuh ke kolam berwarna hijau kebiruan dan dikelilingi tebing serta pepohonan. Lokasinya dekat dari pusat Ubud dan dicapai dengan menuruni tangga dari area parkir.'],
            ['Tegalalang Rice Terrace', 'Persawahan', 'Ubud', 'Desa Tegallalang, Kecamatan Tegallalang, Kabupaten Gianyar', 25000, null,
                'Sawah berundak khas Ubud yang dialiri sistem irigasi subak. Pagi hari paling nyaman untuk berjalan di antara teras sawah dan menikmati pemandangan lembahnya.'],
            ['Pura Tirta Empul', 'Budaya', 'Tampaksiring', 'Desa Manukaya, Kecamatan Tampaksiring, Kabupaten Gianyar', 50000, 'images/tours/ubud-temple.png',
                'Pura air suci yang dibangun sekitar abad ke-10. Umat Hindu melakukan melukat (pembersihan diri) di kolam-kolam pancurannya yang bersumber dari mata air alami.'],
            ['Pura Luhur Uluwatu', 'Budaya', 'Uluwatu', 'Desa Pecatu, Kecamatan Kuta Selatan, Kabupaten Badung', 50000, 'images/tours/uluwatu.jpg',
                'Pura laut yang berdiri di tepi tebing karang setinggi sekitar 70 meter di atas Samudra Hindia. Sore hari ada pertunjukan Tari Kecak dengan latar matahari terbenam. Waspadai monyet yang suka merebut barang.'],
            ['Pantai Kelingking', 'Pantai', 'Nusa Penida', 'Desa Bunga Mekar, Kecamatan Nusa Penida, Kabupaten Klungkung', 10000, 'images/tours/nusa-penida.jpg',
                'Tebing yang bentuknya menyerupai kepala dinosaurus, menghadap pantai berpasir putih dan laut biru. Jalur turun ke pantai curam dan berisiko, jadi banyak pengunjung memilih menikmati pemandangannya dari atas.'],
            ['Broken Beach', 'Pantai', 'Nusa Penida', 'Nusa Penida, Kabupaten Klungkung', null, null,
                'Lengkungan batu karang alami yang berlubang di tengahnya sehingga air laut masuk ke dalam kolam melingkar. Angel\'s Billabong, kolam alami yang ombaknya bisa berbahaya, berada tidak jauh dari sini.'],
            ['Pantai Sanur', 'Pantai', 'Sanur', 'Sanur, Kota Denpasar', null, 'images/tours/sanur.jpg',
                'Pantai berombak tenang dengan jalur pejalan kaki di sepanjang pesisir. Cocok untuk melihat matahari terbit, bersepeda santai, dan menyewa perahu jukung.'],
            ['Pantai Batu Bolong', 'Pantai', 'Canggu', 'Canggu, Kecamatan Kuta Utara, Kabupaten Badung', null, 'images/tours/canggu.jpg',
                'Pantai di Canggu yang namanya berasal dari batu karang berlubang di dekat pura kecil di tepinya. Ramai peselancar pemula dan terkenal dengan pemandangan matahari terbenam.'],
            ['Pantai Kuta', 'Pantai', 'Kuta', 'Kuta, Kecamatan Kuta, Kabupaten Badung', null, 'images/tours/kuta.jpg',
                'Pantai berpasir luas yang menjadi ikon wisata Bali dan tempat belajar berselancar. Tidak ada tiket masuk, dan sore hari ramai untuk menikmati matahari terbenam.'],
            ['Pura Tanah Lot', 'Budaya', 'Tanah Lot', 'Desa Beraban, Kecamatan Kediri, Kabupaten Tabanan', 40000, null,
                'Pura laut yang berdiri di atas batu karang di tepi pantai, dikaitkan dengan Dang Hyang Nirartha pada abad ke-16. Saat air pasang jalan ke batu ditutup, dan area dalam pura hanya untuk umat yang sembahyang.'],
            ['Pura Ulun Danu Beratan', 'Budaya', 'Bedugul', 'Desa Candikuning, Kecamatan Baturiti, Kabupaten Tabanan', 50000, null,
                'Kompleks pura di tepi Danau Beratan yang dipersembahkan kepada dewi air. Udara pegunungan Bedugul sejuk, dan bangunan meru bertingkatnya tampak seperti mengapung saat danau berkabut.'],
            ['Pantai Pandawa', 'Pantai', 'Uluwatu', 'Desa Kutuh, Kecamatan Kuta Selatan, Kabupaten Badung', null, null,
                'Pantai berpasir putih yang diapit tebing kapur dengan patung-patung tokoh Pandawa di dindingnya. Lautnya relatif tenang dan cocok untuk bersantai sebelum ke Uluwatu.'],
        ];

        $objek = [];
        foreach ($data as [$nama, $kat, $ar, $alamat, $tiket, $cadangan, $deskripsi]) {
            $objek[$nama] = ObjekWisata::create([
                'nama_objek'  => $nama,
                'id_kategori' => $kategori[$kat]->id_kategori,
                'id_area'     => $area[$ar]->id_area,
                'deskripsi'   => $deskripsi,
                'alamat'      => $alamat,
                'foto'        => $this->foto('objek', $nama, $cadangan),
                'harga_tiket' => $tiket,
                'status'      => 'Aktif',
            ]);
        }

        return $objek;
    }

    // ------------------------------------------------------------------ PAKET
    private function isiPaket(array $objek): array
    {
        // [nama, harga/peserta, persen fee guide, durasi, deskripsi, fasilitas, foto cadangan,
        //  [[objek, menit kunjungan, keterangan], ...]]
        $data = [
            ['Sunrise Trekking Gunung Batur', 450000, 70, '7 jam',
                'Berangkat dini hari menuju kaki Gunung Batur, mendaki sekitar 2 jam ke puncak untuk melihat matahari terbit, lalu turun sambil menikmati pemandangan Danau Batur dan Gunung Abang.',
                "Guide lokal berlisensi\nSenter kepala\nAir mineral\nSarapan di puncak", null, [
                    ['Gunung Batur', 180, 'Mendaki ke puncak dan menikmati matahari terbit'],
                    ['Danau Batur', 60, 'Turun melewati sisi danau dan menikmati pemandangan kaldera'],
                ]],
            ['Ubud Air Terjun dan Sawah Berundak', 350000, 70, '6 jam',
                'Perjalanan santai di sekitar Ubud: berfoto di Air Terjun Tegenungan lalu berjalan di antara teras sawah Tegalalang yang dialiri sistem subak.',
                "Guide lokal berlisensi\nAir mineral\nDokumentasi foto di spot utama", 'images/tours/tegenungan.jpg', [
                    ['Air Terjun Tegenungan', 90, 'Turun ke kolam dan menikmati air terjun'],
                    ['Tegalalang Rice Terrace', 90, 'Berjalan di teras sawah dan spot foto'],
                ]],
            ['Tirta Empul dan Tegalalang', 380000, 70, '6 jam',
                'Mengenal tradisi melukat dan sejarah Pura Tirta Empul bersama guide, dilanjutkan menikmati sawah berundak Tegalalang.',
                "Guide lokal berlisensi\nAir mineral\nPenjelasan sejarah dan adat", 'images/tours/ubud-temple.png', [
                    ['Pura Tirta Empul', 90, 'Mengenal ritual melukat dan sejarah pura'],
                    ['Tegalalang Rice Terrace', 90, 'Berjalan di teras sawah'],
                ]],
            ['Uluwatu Pura dan Sunset', 400000, 70, '6 jam',
                'Bersantai di Pantai Pandawa, lalu menjelajahi Pura Luhur Uluwatu di tepi tebing dan menyaksikan Tari Kecak saat matahari terbenam.',
                "Guide lokal berlisensi\nAir mineral\nPenjelasan sejarah pura", 'images/tours/uluwatu.jpg', [
                    ['Pantai Pandawa', 60, 'Bersantai di pantai dan melihat tebing berpatung'],
                    ['Pura Luhur Uluwatu', 120, 'Menjelajahi pura dan menonton Tari Kecak (tiket pertunjukan terpisah)'],
                ]],
            ['Nusa Penida Day Trip', 650000, 70, '10 jam',
                'Satu hari di Nusa Penida bersama guide lokal: panorama tebing Kelingking dan lengkungan batu Broken Beach.',
                "Guide lokal berlisensi\nAir mineral\nDokumentasi foto di spot utama", 'images/tours/nusa-penida.jpg', [
                    ['Pantai Kelingking', 90, 'Menikmati panorama tebing dari titik pandang'],
                    ['Broken Beach', 60, 'Melihat lengkungan batu alami'],
                ]],
            ['Sanur dan Kuta Pantai', 300000, 70, '5 jam',
                'Mulai dari suasana tenang Pantai Sanur, lalu menuju Pantai Kuta yang ramai untuk menikmati sore hingga matahari terbenam.',
                "Guide lokal berlisensi\nAir mineral", 'images/tours/sanur.jpg', [
                    ['Pantai Sanur', 90, 'Berjalan santai di jalur pantai'],
                    ['Pantai Kuta', 120, 'Menikmati pantai dan matahari terbenam'],
                ]],
            ['Tanah Lot dan Canggu Sunset', 350000, 70, '5 jam',
                'Dari suasana pantai Canggu di Batu Bolong menuju Pura Tanah Lot untuk melihat pura di atas karang saat sore.',
                "Guide lokal berlisensi\nAir mineral\nPenjelasan sejarah pura", 'images/tours/canggu.jpg', [
                    ['Pantai Batu Bolong', 90, 'Bersantai di pantai dan melihat pura kecil di batu karang'],
                    ['Pura Tanah Lot', 120, 'Melihat pura di atas karang dan matahari terbenam (jalan ke batu ditutup saat pasang)'],
                ]],
            ['Bedugul dan Tanah Lot', 550000, 70, '9 jam',
                'Perjalanan dari dataran tinggi ke pantai: Pura Ulun Danu Beratan di tepi danau yang sejuk, lalu Pura Tanah Lot menjelang matahari terbenam.',
                "Guide lokal berlisensi\nAir mineral\nPenjelasan sejarah dan adat", null, [
                    ['Pura Ulun Danu Beratan', 90, 'Menjelajahi pura di tepi Danau Beratan'],
                    ['Pura Tanah Lot', 120, 'Melihat pura di atas karang dan matahari terbenam'],
                ]],
        ];

        $paket = [];
        foreach ($data as [$nama, $harga, $fee, $durasi, $deskripsi, $fasilitas, $cadangan, $daftarObjek]) {
            $p = PaketWisata::create([
                'nama_paket'       => $nama,
                'harga_paket'      => $harga,
                'persen_fee_guide' => $fee,
                'durasi'           => $durasi,
                'deskripsi'        => $deskripsi,
                'fasilitas'        => $fasilitas,
                'foto'             => $this->foto('paket', $nama, $cadangan),
                'status'           => 'Aktif',
            ]);

            foreach ($daftarObjek as $urutan => [$namaObjek, $menit, $ket]) {
                $p->objek()->attach($objek[$namaObjek]->id_objek, [
                    'urutan'           => $urutan + 1,
                    'durasi_kunjungan' => $menit,
                    'keterangan'       => $ket,
                ]);
            }
            $paket[$nama] = $p;
        }

        return $paket;
    }

    // ------------------------------------------------------------------ GUIDE
    /** Semua guide yang sudah terverifikasi & aktif ditautkan ke semua paket supaya simulasi booking bisa jalan. */
    private function hubungkanGuide(array $paket): void
    {
        $baris = [];
        foreach (Guide::disetujui()->get() as $guide) {
            foreach ($paket as $p) {
                $baris[] = [
                    'id_guide'   => $guide->id_guide,
                    'id_paket'   => $p->id_paket,
                    'status'     => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        if ($baris) {
            DB::table('tour_guide')->insertOrIgnore($baris);
        }
    }

    /** Jadwal tersedia sampai akhir bulan depan (jadwal lama di dump sudah lewat). */
    private function isiJadwalGuide(): void
    {
        foreach (Guide::disetujui()->get() as $guide) {
            JadwalOtomatis::isiBulan($guide, now());
            JadwalOtomatis::isiBulan($guide, now()->addMonth());
        }
    }

    // ------------------------------------------------------------------ FOTO
    /** Pakai file public/images/{folder}/{slug}.(jpg|jpeg|png|webp) kalau ada, kalau tidak pakai foto cadangan, kalau tidak ada juga: null. */
    private function foto(string $folder, string $nama, ?string $cadangan): ?string
    {
        $slug = Str::slug($nama);
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = "images/{$folder}/{$slug}.{$ext}";
            if (file_exists(public_path($path))) {
                return $path;
            }
        }

        return $cadangan && file_exists(public_path($cadangan)) ? $cadangan : null;
    }
}
<?php

namespace App\Http\Controllers\Guide;

use App\Http\Controllers\Controller;
use App\Models\JadwalGuide;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\JadwalOtomatis;

class JadwalController extends Controller
{
    private const MAKS_HARI = 62;

    public function index(Request $request)
    {
        $guide = $request->user()->guide;
        abort_unless($guide, 403, 'Data guide belum terhubung. Hubungi admin.');

                // Jadwal otomatis: bulan berjalan diisi sendiri (selain dijalankan terjadwal tiap hari)
        if ($guide->jadwal_otomatis) {
            JadwalOtomatis::perbaruiOtomatis($guide);
        }

        $jadwal = $guide->jadwal()
            ->whereDate('tanggal_aktif', '>=', today())
            ->orderBy('tanggal_aktif')
            ->get();

        $terpesan = $guide->booking()
            ->where('status', '!=', 'dibatalkan')
            ->whereDate('tanggal_booking', '>=', today())
            ->get()
            ->map(fn ($b) => $b->tanggal_booking->toDateString())
            ->all();

        return view('guide.jadwal', [
            'guide'      => $guide,
            'jadwal'     => $jadwal,
            'terpesan'   => $terpesan,
            'jamMulai'   => substr((string) ($guide->jam_layanan_mulai ?: '08:00'), 0, 5),
            'jamSelesai' => substr((string) ($guide->jam_layanan_selesai ?: '17:00'), 0, 5),
            'besok'      => today()->addDay()->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $guide = $request->user()->guide;
        abort_unless($guide, 403, 'Data guide belum terhubung. Hubungi admin.');

        $besok = today()->addDay()->toDateString();

        $data = $request->validate([
            'dari'        => ['required', 'date', 'after_or_equal:' . $besok],
            'sampai'      => ['nullable', 'date', 'after_or_equal:dari'],
            'keterangan'  => ['nullable', 'string', 'max:255'],
        ], [
            'dari.required'         => 'Tanggal mulai wajib diisi.',
            'dari.after_or_equal'   => 'Tanggal minimal besok.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal mulai.',
        ]);

        // Jam layanan diambil dari pengaturan guide (diatur lewat tombol "Simpan jam layanan")
        $jamMulai   = substr((string) ($guide->jam_layanan_mulai ?: '08:00'), 0, 5);
        $jamSelesai = substr((string) ($guide->jam_layanan_selesai ?: '17:00'), 0, 5);

        $dari   = Carbon::parse($data['dari'])->startOfDay();
        $sampai = Carbon::parse($data['sampai'] ?? $data['dari'])->startOfDay();

        if ($dari->diffInDays($sampai) + 1 > self::MAKS_HARI) {
            return back()->withInput()->withErrors(['sampai' => 'Rentang maksimal ' . self::MAKS_HARI . ' hari sekali input.']);
        }

        $sudahAda = $guide->jadwal()
            ->whereBetween('tanggal_aktif', [$dari->toDateString(), $sampai->toDateString()])
            ->get()
            ->keyBy(fn ($j) => $j->tanggal_aktif->toDateString());

        $baru = 0;
        $diperbarui = 0;

        for ($t = $dari->copy(); $t->lte($sampai); $t->addDay()) {
            $tgl = $t->toDateString();
            $isi = [
                'jam_mulai'   => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status'      => 'Tersedia',
                'keterangan'  => $data['keterangan'] ?? null,
            ];

            if ($ada = $sudahAda->get($tgl)) {
                // Tanggal yang sudah ada: cuma catatan yang diperbarui, jam diatur lewat tombol jam layanan
                $ada->update(['keterangan' => $isi['keterangan'], 'status' => 'Tersedia']);
                $diperbarui++;
            } else {
                JadwalGuide::create(['id_guide' => $guide->id_guide, 'tanggal_aktif' => $tgl] + $isi);
                $baru++;
            }
        }

        return redirect()->route('guide.jadwal')
            ->with('success', "Jadwal disimpan: {$baru} tanggal baru" . ($diperbarui ? ", {$diperbarui} tanggal diperbarui." : '.'));
    }

    /** Ubah jam layanan tanpa memilih tanggal: berlaku untuk semua tanggal aktif mendatang yang belum dipesan. */
    public function updateJam(Request $request)
    {
        $guide = $request->user()->guide;
        abort_unless($guide, 403, 'Data guide belum terhubung. Hubungi admin.');

        $data = $request->validate([
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'jam_selesai.after'       => 'Jam selesai harus setelah jam mulai.',
            'jam_mulai.date_format'   => 'Format jam mulai harus JJ:MM.',
            'jam_selesai.date_format' => 'Format jam selesai harus JJ:MM.',
        ]);

        $guide->update([
            'jam_layanan_mulai'   => $data['jam_mulai'],
            'jam_layanan_selesai' => $data['jam_selesai'],
        ]);

        // Tanggal yang sudah dipesan wisatawan tidak diubah
        $terpesan = $guide->booking()
            ->where('status', '!=', 'dibatalkan')
            ->whereDate('tanggal_booking', '>=', today())
            ->get()
            ->map(fn ($b) => $b->tanggal_booking->toDateString())
            ->all();

        $diubah = $guide->jadwal()
            ->whereDate('tanggal_aktif', '>=', today())
            ->when($terpesan, fn ($q) => $q->whereNotIn('tanggal_aktif', $terpesan))
            ->update(['jam_mulai' => $data['jam_mulai'], 'jam_selesai' => $data['jam_selesai']]);

        return redirect()->route('guide.jadwal')
            ->with('success', "Jam layanan diubah ke {$data['jam_mulai']} - {$data['jam_selesai']}" . ($diubah ? " ({$diubah} tanggal aktif ikut diperbarui)." : '.'));
    }

    /** Aktifkan semua hari dari besok sampai akhir bulan ini, pakai jam layanan guide. */
        /** Aktifkan semua hari pada bulan pilihan (bulan ini sampai 11 bulan ke depan), pakai jam layanan guide. */
    public function aktifkanBulanIni(Request $request)
    {
        $guide = $request->user()->guide;
        abort_unless($guide, 403, 'Data guide belum terhubung. Hubungi admin.');

        $data = $request->validate([
            'bulan' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ], ['bulan.regex' => 'Format bulan tidak valid.']);

        $bulan = Carbon::createFromFormat('Y-m-d', ($data['bulan'] ?? now()->format('Y-m')) . '-01')->startOfDay();

        if ($bulan->lt(now()->startOfMonth()) || $bulan->gt(now()->startOfMonth()->addMonths(11))) {
            return back()->with('error', 'Pilih bulan dari bulan ini sampai 11 bulan ke depan.');
        }

        $baru       = JadwalOtomatis::isiBulan($guide, $bulan);
        $label      = $bulan->locale('id')->translatedFormat('F Y');
        $jamMulai   = substr((string) ($guide->jam_layanan_mulai ?: '08:00'), 0, 5);
        $jamSelesai = substr((string) ($guide->jam_layanan_selesai ?: '17:00'), 0, 5);

        return redirect()->route('guide.jadwal')
            ->with('success', $baru
                ? "{$baru} tanggal {$label} diaktifkan ({$jamMulai} - {$jamSelesai})."
                : "Semua tanggal {$label} yang bisa diaktifkan sudah aktif.");
    }

    /** Hidupkan atau matikan jadwal otomatis. Bila hidup, bulan berjalan langsung diisi. */
    public function simpanOtomatis(Request $request)
    {
        $guide = $request->user()->guide;
        abort_unless($guide, 403, 'Data guide belum terhubung. Hubungi admin.');

        $aktif = $request->boolean('jadwal_otomatis');
        $guide->update(['jadwal_otomatis' => $aktif]);

        if (! $aktif) {
            return redirect()->route('guide.jadwal')
                ->with('success', 'Jadwal otomatis dimatikan. Tanggal yang sudah aktif tidak diubah.');
        }

        $baru = JadwalOtomatis::perbaruiOtomatis($guide);

        return redirect()->route('guide.jadwal')
            ->with('success', 'Jadwal otomatis dihidupkan.'
                . ($baru ? " {$baru} tanggal diaktifkan untuk bulan berjalan." : ' Semua tanggal bulan berjalan sudah aktif.'));
    }

    public function destroy(Request $request, $id)
    {
        $guide = $request->user()->guide;
        abort_unless($guide, 403);

            if ($guide->jadwal_otomatis) {
            // Jadwal otomatis hidup: tanggal dijadikan libur (bukan dihapus) supaya tidak diaktifkan ulang
            $j->update(['status' => 'Tidak Tersedia', 'keterangan' => 'Libur']);

            return back()->with('success', 'Tanggal ' . $j->tanggal_aktif->format('d M Y') . ' dijadikan libur. Jadwal otomatis tidak akan mengaktifkannya lagi.');
        }

        $j = JadwalGuide::where('id_guide', $guide->id_guide)->findOrFail($id);

        $adaBooking = $guide->booking()
            ->where('status', '!=', 'dibatalkan')
            ->whereDate('tanggal_booking', $j->tanggal_aktif->toDateString())
            ->exists();

        if ($adaBooking) {
            return back()->with('error', 'Tanggal ' . $j->tanggal_aktif->format('d M Y') . ' sudah dipesan wisatawan, jadi tidak bisa dihapus.');
        }

        $j->delete();

        return back()->with('success', 'Tanggal ' . $j->tanggal_aktif->format('d M Y') . ' dihapus dari jadwal.');
    }
}
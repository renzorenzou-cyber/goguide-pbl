{{-- Pilihan jam format 24 jam (tidak tergantung AM/PM bawaan browser).
     Pakai: @include('partials.pilih-jam', ['id' => 'jam_mulai', 'name' => 'jam_mulai', 'nilai' => '08:00', 'class' => $in])
     Opsional: 'langkah' => 15 untuk pilihan tiap 15 menit (bawaan 30). --}}
@php
    $nilai   = substr((string) ($nilai ?? '08:00'), 0, 5);
    $langkah = $langkah ?? 30;

    $jamPilihan = [];
    for ($m = 0; $m < 24 * 60; $m += $langkah) {
        $jamPilihan[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
    }
    // Nilai yang tidak ada di daftar (misalnya 08:15 dari data lama) tetap muncul
    if (! in_array($nilai, $jamPilihan, true)) {
        $jamPilihan[] = $nilai;
        sort($jamPilihan);
    }
@endphp
<select id="{{ $id }}" name="{{ $name }}" required class="{{ $class ?? '' }}">
    @foreach ($jamPilihan as $j)
        <option value="{{ $j }}" @selected($j === $nilai)>{{ str_replace(':', '.', $j) }}</option>
    @endforeach
</select>
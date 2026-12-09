<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Daftar resmi 22 kabupaten/kota di Provinsi Nusa Tenggara Timur, plus
 * normalisasi penulisan yang beragam (mis. "Kab. Kupang", "Kab Kupang",
 * "TTU", "Rote", "Negekeo") ke satu nama baku. Dipakai oleh pilihan
 * Kabupaten/Kota di form Pekerjaan, statistik beranda, dan migrasi
 * pembersihan data lama.
 */
class WilayahNtt
{
    public const PROVINCE = 'Nusa Tenggara Timur';

    public const REGENCIES = [
        'Kabupaten Alor',
        'Kabupaten Belu',
        'Kabupaten Ende',
        'Kabupaten Flores Timur',
        'Kabupaten Kupang',
        'Kabupaten Lembata',
        'Kabupaten Malaka',
        'Kabupaten Manggarai',
        'Kabupaten Manggarai Barat',
        'Kabupaten Manggarai Timur',
        'Kabupaten Nagekeo',
        'Kabupaten Ngada',
        'Kabupaten Rote Ndao',
        'Kabupaten Sabu Raijua',
        'Kabupaten Sikka',
        'Kabupaten Sumba Barat',
        'Kabupaten Sumba Barat Daya',
        'Kabupaten Sumba Tengah',
        'Kabupaten Sumba Timur',
        'Kabupaten Timor Tengah Selatan',
        'Kabupaten Timor Tengah Utara',
        'Kota Kupang',
    ];

    /** Singkatan / ejaan lain (sudah tanpa awalan "kab."/"kabupaten") => nama baku. */
    private const ALIASES = [
        'tts' => 'Kabupaten Timor Tengah Selatan',
        'ttu' => 'Kabupaten Timor Tengah Utara',
        'rote' => 'Kabupaten Rote Ndao',
        'rote ndao' => 'Kabupaten Rote Ndao',
        'sabu' => 'Kabupaten Sabu Raijua',
        'savu' => 'Kabupaten Sabu Raijua',
        'negekeo' => 'Kabupaten Nagekeo',
        'flotim' => 'Kabupaten Flores Timur',
        'mabar' => 'Kabupaten Manggarai Barat',
        'matim' => 'Kabupaten Manggarai Timur',
        'sbd' => 'Kabupaten Sumba Barat Daya',
    ];

    /**
     * Nama baku untuk satu teks kabupaten/kota, atau null bila teks itu
     * bukan satu kabupaten/kota NTT (mis. "Pulau Flores", "-", kosong).
     */
    public static function normalize(?string $value): ?string
    {
        $text = strtolower(trim(preg_replace('/\s+/', ' ', (string) $value)));
        $text = trim($text, " .,-");

        if ($text === '') {
            return null;
        }

        if (preg_match('/^kota\.?\s+(.+)$/', $text, $m)) {
            return trim($m[1]) === 'kupang' ? 'Kota Kupang' : null;
        }

        $bare = trim(preg_replace('/^(kabupaten|kab\.?)\s*/', '', $text));

        if (isset(self::ALIASES[$bare])) {
            return self::ALIASES[$bare];
        }

        foreach (self::REGENCIES as $name) {
            if (str_starts_with($name, 'Kabupaten ') && strtolower(substr($name, 10)) === $bare) {
                return $name;
            }
        }

        return null;
    }

    public static function isOfficial(?string $value): bool
    {
        return in_array($value, self::REGENCIES, true);
    }

    /**
     * Rapikan kolom works.regency yang sudah ada. Nama yang bisa dikenali
     * diganti ke nama baku. Teks yang bukan satu kabupaten (mis. "Pulau
     * Timor") dikosongkan dari kolom kabupaten, tetapi teks aslinya
     * disalin ke Keterangan Lokasi supaya informasinya tidak hilang.
     * Untuk beberapa kabupaten sekaligus ("Manggarai Barat, Manggarai
     * Timur") kabupaten pertama dipakai dan teks lengkapnya dicatat di
     * Keterangan Lokasi. Aman dijalankan berulang.
     *
     * @return array<string, string|null> teks lama => nilai baru
     */
    public static function normalizeWorks(): array
    {
        $changes = [];

        $values = DB::table('works')->whereNotNull('regency')->distinct()->pluck('regency');

        foreach ($values as $old) {
            $canonical = self::normalize($old);
            $note = null;

            if ($canonical === null && str_contains($old, ',')) {
                $parts = array_values(array_filter(array_map([self::class, 'normalize'], explode(',', $old))));
                if ($parts !== []) {
                    $canonical = $parts[0];
                    $note = trim($old);
                }
            } elseif ($canonical === null && trim($old, " -.\t") !== '') {
                $note = trim($old);
            }

            if ($canonical === $old && $note === null) {
                continue;
            }

            $changes[$old] = $canonical;

            $rows = DB::table('works')->where('regency', $old)->get(['id', 'location_description']);
            foreach ($rows as $row) {
                $update = ['regency' => $canonical];

                if ($note !== null) {
                    $current = trim((string) $row->location_description);
                    if (! str_contains($current, $note)) {
                        $update['location_description'] = $current === '' ? "Lokasi: {$note}" : "{$current}; Lokasi: {$note}";
                    }
                }

                DB::table('works')->where('id', $row->id)->update($update);
            }
        }

        return $changes;
    }
}

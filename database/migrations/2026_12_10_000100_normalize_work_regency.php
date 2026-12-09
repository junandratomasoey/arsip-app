<?php

use App\Support\WilayahNtt;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Seragamkan penulisan Kabupaten/Kota pada data pekerjaan yang sudah
     * ada (lihat WilayahNtt::normalizeWorks). Teks yang bukan nama
     * kabupaten disalin ke Keterangan Lokasi, jadi tidak ada informasi
     * yang hilang.
     */
    public function up(): void
    {
        WilayahNtt::normalizeWorks();
    }

    public function down(): void
    {
        // Tidak dikembalikan: penulisan lama yang tidak seragam memang
        // tidak ingin dipulihkan.
    }
};

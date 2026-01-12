<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratPesanan extends Model
{
    protected $fillable = [
        'nomor_surat',
        'nama_pemesan',
        'jabatan_pemesan',
        'paket_pekerjaan',
        'tanggal_pemesan',
        'alamat_pemesan',
        'nama_penyedia',
        'nama_wakil_penyedia',
        'alamat_penyedia',
        'tanggal_penyedia',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraBinaan extends Model
{
    use HasFactory;
    
    // Nama tabel di database
    protected $table = 'mitra_binaan';
    
    // Nonaktifkan timestamps bawaan Laravel (created_at, updated_at)
    public $timestamps = false;
    
    // Tentukan primary key jika bukan 'id'
    protected $primaryKey = 'No';

    // Kolom yang bisa diisi
    protected $fillable = [
        'No', 'Regional_Office', 'Kantor_Cabang', 'Kode_Unit', 'BRI_Unit',
        'Nama_Mitra_Binaan', 'Alamat', 'Provinsi', 'Kabupaten_Kota',
        'Sektor_Ekonomi_BUMN', 'Jangka_Waktu', 'Tanggal_Realisasi',
        'Tanggal_Jatuh_Tempo', 'Jumlah_Realisasi_Rp', 'Outstanding_Rp',
        'Kolektabilitas_BUMN', 'Tanggal_Lunas', 'Jenis_Usaha', 'Accrued_Interest',
        'Angsuran_Bunga_yang_diterima_Giro_Bulanan'
    ];
}
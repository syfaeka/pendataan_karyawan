<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table            = 'project';
    protected $primaryKey       = 'id_project';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_project', 'client', 'durasi', 'nilai_kontrak', 'nomor_kontrak',
        'durasi_mulai', 'durasi_akhir', 'tanggal_serah_terima', 'kategori_pekerjaan',
        'persentase_pekerjaan', 'uraian_pekerjaan', 'ruang_lingkup_pekerjaan', 'kbli',
        'alamat_pekerjaan', 'negara', 'provinsi', 'kabupaten_kota', 'jenis_instansi',
        'nama_instansi', 'satuan_kerja', 'provinsi_instansi', 'kabupaten_kota_instansi',
        'alamat_instansi', 'telepon_instansi'
    ];

    protected $useTimestamps = false;
}

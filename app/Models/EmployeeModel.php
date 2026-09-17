<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table            = 'employee';
    protected $primaryKey       = 'id_employee';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama', 'skill', 'pendidikan', 'user_id', 'no_urut', 'status_kepegawaian', 
        'jenis_tenaga_ahli', 'kewarganegaraan', 'nik', 'npwp', 'no_bpjs_kesehatan', 
        'no_bpjs_ketenagakerjaan', 'negara_tempat_lahir', 'kabupaten_kota_tempat_lahir', 
        'tanggal_lahir', 'jenis_kelamin', 'email', 'telepon', 'website', 'alamat', 
        'provinsi', 'kabupaten_kota', 'lama_pengalaman_kerja_tahun', 'bahasa_indonesia', 
        'bahasa_inggris', 'bahasa_setempat', 'pendidikan_non_formal', 'pendidikan_akhir', 
        'profesi_keahlian'
    ];

    // Dates
    protected $useTimestamps = false;
}

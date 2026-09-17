<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\UserModel;

class Employees extends BaseController
{
    protected $employeeModel;
    protected $userModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Karyawan',
            'employees' => $this->employeeModel->findAll()
        ];
        return view('employees/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Karyawan',
        ];
        return view('employees/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama'              => 'required|max_length[150]',
            'email'             => 'required|valid_email|is_unique[employee.email]',
            'nik'               => 'required|max_length[30]',
            'profesi_keahlian'  => 'required|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Create user account first for the employee
        $userData = [
            'username' => strtolower(str_replace(' ', '', $this->request->getPost('nama'))) . rand(10, 99),
            'password' => password_hash('karyawan123', PASSWORD_BCRYPT),
            'role'     => 'employee'
        ];
        $this->userModel->insert($userData);
        $userId = $this->userModel->getInsertID();

        // Collect all employee fields from form
        $employeeData = [
            'user_id'                      => $userId,
            'no_urut'                      => $this->request->getPost('no_urut'),
            'nama'                         => $this->request->getPost('nama'),
            'status_kepegawaian'           => $this->request->getPost('status_kepegawaian'),
            'jenis_tenaga_ahli'            => $this->request->getPost('jenis_tenaga_ahli'),
            'kewarganegaraan'              => $this->request->getPost('kewarganegaraan'),
            'nik'                          => $this->request->getPost('nik'),
            'npwp'                         => $this->request->getPost('npwp'),
            'no_bpjs_kesehatan'            => $this->request->getPost('no_bpjs_kesehatan'),
            'no_bpjs_ketenagakerjaan'      => $this->request->getPost('no_bpjs_ketenagakerjaan'),
            'negara_tempat_lahir'          => $this->request->getPost('negara_tempat_lahir'),
            'kabupaten_kota_tempat_lahir'  => $this->request->getPost('kabupaten_kota_tempat_lahir'),
            'tanggal_lahir'                => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin'                => $this->request->getPost('jenis_kelamin'),
            'email'                        => $this->request->getPost('email'),
            'telepon'                      => $this->request->getPost('telepon'),
            'website'                      => $this->request->getPost('website'),
            'alamat'                       => $this->request->getPost('alamat'),
            'provinsi'                     => $this->request->getPost('provinsi'),
            'kabupaten_kota'               => $this->request->getPost('kabupaten_kota'),
            'lama_pengalaman_kerja_tahun'  => $this->request->getPost('lama_pengalaman_kerja_tahun'),
            'bahasa_indonesia'             => $this->request->getPost('bahasa_indonesia'),
            'bahasa_inggris'               => $this->request->getPost('bahasa_inggris'),
            'bahasa_setempat'              => $this->request->getPost('bahasa_setempat'),
            'pendidikan'                   => $this->request->getPost('pendidikan'),
            'pendidikan_non_formal'        => $this->request->getPost('pendidikan_non_formal'),
            'pendidikan_akhir'             => $this->request->getPost('pendidikan_akhir'),
            'profesi_keahlian'             => $this->request->getPost('profesi_keahlian'),
            'skill'                        => $this->request->getPost('skill'),
        ];

        $this->employeeModel->insert($employeeData);

        return redirect()->to('/employees')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $employee = $this->employeeModel->find($id);
        if (!$employee) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'    => 'Edit Data Karyawan',
            'employee' => $employee
        ];
        return view('employees/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama'              => 'required|max_length[150]',
            'email'             => "required|valid_email|is_unique[employee.email,id_employee,{$id}]",
            'nik'               => 'required|max_length[30]',
            'profesi_keahlian'  => 'required|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Collect all employee fields from form
        $employeeData = [
            'no_urut'                      => $this->request->getPost('no_urut'),
            'nama'                         => $this->request->getPost('nama'),
            'status_kepegawaian'           => $this->request->getPost('status_kepegawaian'),
            'jenis_tenaga_ahli'            => $this->request->getPost('jenis_tenaga_ahli'),
            'kewarganegaraan'              => $this->request->getPost('kewarganegaraan'),
            'nik'                          => $this->request->getPost('nik'),
            'npwp'                         => $this->request->getPost('npwp'),
            'no_bpjs_kesehatan'            => $this->request->getPost('no_bpjs_kesehatan'),
            'no_bpjs_ketenagakerjaan'      => $this->request->getPost('no_bpjs_ketenagakerjaan'),
            'negara_tempat_lahir'          => $this->request->getPost('negara_tempat_lahir'),
            'kabupaten_kota_tempat_lahir'  => $this->request->getPost('kabupaten_kota_tempat_lahir'),
            'tanggal_lahir'                => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin'                => $this->request->getPost('jenis_kelamin'),
            'email'                        => $this->request->getPost('email'),
            'telepon'                      => $this->request->getPost('telepon'),
            'website'                      => $this->request->getPost('website'),
            'alamat'                       => $this->request->getPost('alamat'),
            'provinsi'                     => $this->request->getPost('provinsi'),
            'kabupaten_kota'               => $this->request->getPost('kabupaten_kota'),
            'lama_pengalaman_kerja_tahun'  => $this->request->getPost('lama_pengalaman_kerja_tahun'),
            'bahasa_indonesia'             => $this->request->getPost('bahasa_indonesia'),
            'bahasa_inggris'               => $this->request->getPost('bahasa_inggris'),
            'bahasa_setempat'              => $this->request->getPost('bahasa_setempat'),
            'pendidikan'                   => $this->request->getPost('pendidikan'),
            'pendidikan_non_formal'        => $this->request->getPost('pendidikan_non_formal'),
            'pendidikan_akhir'             => $this->request->getPost('pendidikan_akhir'),
            'profesi_keahlian'             => $this->request->getPost('profesi_keahlian'),
            'skill'                        => $this->request->getPost('skill'),
        ];

        $this->employeeModel->update($id, $employeeData);
        return redirect()->to('/employees')->with('success', 'Data karyawan berhasil diubah.');
    }

    public function delete($id)
    {
        $employee = $this->employeeModel->find($id);
        if ($employee) {
            $this->employeeModel->delete($id);
            // Optionally delete user account as well, handled by cascading in DB
        }
        return redirect()->to('/employees')->with('success', 'Data karyawan berhasil dihapus.');
    }
}

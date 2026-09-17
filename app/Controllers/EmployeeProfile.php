<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class EmployeeProfile extends BaseController
{
    protected $employeeModel;

    // Fields that the employee is NOT allowed to edit (sensitive/HRD data)
    private const PROTECTED_FIELDS = [
        'nik', 'npwp', 'no_bpjs_kesehatan', 'no_bpjs_ketenagakerjaan',
        'status_kepegawaian', 'jenis_tenaga_ahli', 'no_urut', 'user_id'
    ];

    // Fields that the employee CAN edit
    private const EDITABLE_FIELDS = [
        'telepon', 'email', 'website', 'alamat', 'provinsi', 'kabupaten_kota',
        'bahasa_indonesia', 'bahasa_inggris', 'bahasa_setempat',
        'pendidikan_non_formal', 'skill'
    ];

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    /**
     * Get the employee record linked to the currently logged-in user.
     */
    private function getMyEmployee(): ?array
    {
        $userId = session()->get('id_user');
        return $this->employeeModel->where('user_id', $userId)->first();
    }

    /**
     * Display employee's own profile.
     */
    public function index()
    {
        $employee = $this->getMyEmployee();

        if (!$employee) {
            return redirect()->to('/dashboard')->with('error', 'Data profil tidak ditemukan. Hubungi admin.');
        }

        $data = [
            'title'           => 'Profil Saya',
            'employee'        => $employee,
            'editableFields'  => self::EDITABLE_FIELDS,
            'protectedFields' => self::PROTECTED_FIELDS,
        ];

        return view('employee_profile/index', $data);
    }

    /**
     * Process profile update — only safe fields allowed.
     */
    public function update()
    {
        $employee = $this->getMyEmployee();

        if (!$employee) {
            return redirect()->to('/dashboard')->with('error', 'Data profil tidak ditemukan.');
        }

        $rules = [
            'telepon' => 'permit_empty|max_length[20]',
            'email'   => "required|valid_email|is_unique[employee.email,id_employee,{$employee['id_employee']}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Only pick fields from the editable whitelist
        $updateData = [];
        foreach (self::EDITABLE_FIELDS as $field) {
            $value = $this->request->getPost($field);
            if ($value !== null) {
                $updateData[$field] = $value;
            }
        }

        $this->employeeModel->update($employee['id_employee'], $updateData);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}

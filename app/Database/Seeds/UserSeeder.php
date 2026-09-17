<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role'     => 'admin',
            ],
            [
                'username' => 'karyawan1',
                'password' => password_hash('karyawan123', PASSWORD_BCRYPT),
                'role'     => 'employee',
            ],
        ];

        $this->db->table('user')->insertBatch($data);
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKendalaHandlingToProgress extends Migration
{
    public function up()
    {
        $this->forge->addColumn('progress', [
            'status_kendala' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'komentar_kendala',
            ],
            'catatan_penanganan' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'status_kendala',
            ],
            'ditangani_pada' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'catatan_penanganan',
            ],
            'ditangani_oleh' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'ditangani_pada',
            ],
        ]);

        // Existing kendala were previously all treated as active alerts.
        $this->db->table('progress')
            ->where('status_progress', 'kendala')
            ->update(['status_kendala' => 'aktif']);
    }

    public function down()
    {
        $this->forge->dropColumn('progress', [
            'status_kendala', 'catatan_penanganan', 'ditangani_pada', 'ditangani_oleh',
        ]);
    }
}

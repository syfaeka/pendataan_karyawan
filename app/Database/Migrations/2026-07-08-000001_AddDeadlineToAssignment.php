<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDeadlineToAssignment extends Migration
{
    public function up()
    {
        // 1. Add tanggal_deadline column
        $this->forge->addColumn('assignment', [
            'tanggal_deadline' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'tanggal_assign',
            ],
        ]);

        // 2. Change status_assignment from ENUM to VARCHAR for flexibility
        //    This allows 'aktif', 'selesai', 'batal' without ENUM constraints
        $this->forge->modifyColumn('assignment', [
            'status_assignment' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'aktif',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('assignment', 'tanggal_deadline');

        // Revert status_assignment back to ENUM
        $this->forge->modifyColumn('assignment', [
            'status_assignment' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'selesai', 'pending'],
                'default'    => 'aktif',
            ],
        ]);
    }
}

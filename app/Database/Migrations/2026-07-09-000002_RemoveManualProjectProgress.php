<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveManualProjectProgress extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('project', 'persentase_pekerjaan');
    }

    public function down()
    {
        $this->forge->addColumn('project', [
            'persentase_pekerjaan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'kategori_pekerjaan',
            ],
        ]);
    }
}

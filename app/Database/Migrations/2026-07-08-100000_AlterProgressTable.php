<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterProgressTable extends Migration
{
    public function up()
    {
        // Modify status_progress ENUM to add 'kendala'
        $this->forge->modifyColumn('progress', [
            'status_progress' => [
                'type'       => 'ENUM',
                'constraint' => ['belum_mulai', 'proses', 'selesai', 'kendala'],
                'default'    => 'belum_mulai',
            ],
        ]);

        // Add komentar_kendala column
        $this->forge->addColumn('progress', [
            'komentar_kendala' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'status_progress',
            ],
        ]);
    }

    public function down()
    {
        // Remove komentar_kendala column
        $this->forge->dropColumn('progress', 'komentar_kendala');

        // Revert status_progress ENUM
        $this->forge->modifyColumn('progress', [
            'status_progress' => [
                'type'       => 'ENUM',
                'constraint' => ['belum_mulai', 'proses', 'selesai'],
                'default'    => 'belum_mulai',
            ],
        ]);
    }
}

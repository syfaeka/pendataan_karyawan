<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProgressTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_progress' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'assignment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'persentase' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'tanggal_progress' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status_progress' => [
                'type'       => 'ENUM',
                'constraint' => ['belum_mulai', 'proses', 'selesai'],
                'default'    => 'belum_mulai',
            ],
        ]);
        $this->forge->addKey('id_progress', true);
        $this->forge->addForeignKey('assignment_id', 'assignment', 'id_assignment', 'CASCADE', 'CASCADE');
        $this->forge->createTable('progress');
    }

    public function down()
    {
        $this->forge->dropTable('progress');
    }
}

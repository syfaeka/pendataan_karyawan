<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssignmentTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_assignment' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'employee_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'workload' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'tanggal_assign' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status_assignment' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'selesai', 'pending'],
                'default'    => 'aktif',
            ],
        ]);
        $this->forge->addKey('id_assignment', true);
        $this->forge->addForeignKey('employee_id', 'employee', 'id_employee', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_id', 'project', 'id_project', 'CASCADE', 'CASCADE');
        $this->forge->createTable('assignment');
    }

    public function down()
    {
        $this->forge->dropTable('assignment');
    }
}

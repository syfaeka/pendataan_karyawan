<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_project' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_project' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'client' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'durasi' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'nilai_kontrak' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'nomor_kontrak' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'durasi_mulai' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'durasi_akhir' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'tanggal_serah_terima' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'kategori_pekerjaan' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'persentase_pekerjaan' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'uraian_pekerjaan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'ruang_lingkup_pekerjaan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'kbli' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'alamat_pekerjaan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'negara' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'provinsi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'kabupaten_kota' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'jenis_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'nama_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'satuan_kerja' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'provinsi_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'kabupaten_kota_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'alamat_instansi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'telepon_instansi' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id_project', true);
        $this->forge->createTable('project');
    }

    public function down()
    {
        $this->forge->dropTable('project');
    }
}

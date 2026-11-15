<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RecalculateProjectDuration extends Migration
{
    public function up()
    {
        $projects = $this->db->table('project')
            ->select('id_project, durasi_mulai, durasi_akhir')
            ->where('durasi_mulai IS NOT NULL')
            ->where('durasi_akhir IS NOT NULL')
            ->get()
            ->getResultArray();

        foreach ($projects as $project) {
            $start = new \DateTimeImmutable($project['durasi_mulai']);
            $end = new \DateTimeImmutable($project['durasi_akhir']);
            if ($end >= $start) {
                $this->db->table('project')
                    ->where('id_project', $project['id_project'])
                    ->update(['durasi' => $start->diff($end)->days + 1]);
            }
        }
    }

    public function down()
    {
        // Durasi sebelumnya dihitung manual, sehingga nilainya tidak dapat dipulihkan.
    }
}

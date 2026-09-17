<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgressModel extends Model
{
    protected $table            = 'progress';
    protected $primaryKey       = 'id_progress';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'assignment_id', 'persentase', 'keterangan',
        'tanggal_progress', 'status_progress', 'komentar_kendala'
    ];

    protected $useTimestamps = false;

    /**
     * Get progress history for a specific assignment, newest first.
     */
    public function getHistoryByAssignment(int $assignmentId): array
    {
        return $this->where('assignment_id', $assignmentId)
                    ->orderBy('tanggal_progress', 'DESC')
                    ->orderBy('id_progress', 'DESC')
                    ->findAll();
    }

    /**
     * Get the latest progress entry for a specific assignment.
     */
    public function getLatestByAssignment(int $assignmentId): ?array
    {
        return $this->where('assignment_id', $assignmentId)
                    ->orderBy('tanggal_progress', 'DESC')
                    ->orderBy('id_progress', 'DESC')
                    ->first();
    }

    /**
     * Get all assignments that currently have 'kendala' as their latest status.
     * Returns the latest progress entry per assignment that has status 'kendala'.
     */
    public function getActiveKendala(): array
    {
        // Subquery to get max id_progress per assignment
        $db = \Config\Database::connect();
        $subquery = $db->table('progress')
            ->select('MAX(id_progress) as max_id')
            ->groupBy('assignment_id')
            ->getCompiledSelect();

        return $this->select('progress.*, assignment.employee_id, assignment.project_id, employee.nama as employee_name, project.nama_project')
                    ->join('assignment', 'assignment.id_assignment = progress.assignment_id')
                    ->join('employee', 'employee.id_employee = assignment.employee_id')
                    ->join('project', 'project.id_project = assignment.project_id')
                    ->where("progress.id_progress IN ({$subquery})", null, false)
                    ->where('progress.status_progress', 'kendala')
                    ->orderBy('progress.tanggal_progress', 'DESC')
                    ->findAll();
    }

    /**
     * Get latest progress for multiple assignments at once.
     * Returns an associative array keyed by assignment_id.
     */
    public function getLatestByAssignments(array $assignmentIds): array
    {
        if (empty($assignmentIds)) {
            return [];
        }

        $db = \Config\Database::connect();
        $subquery = $db->table('progress')
            ->select('MAX(id_progress) as max_id')
            ->whereIn('assignment_id', $assignmentIds)
            ->groupBy('assignment_id')
            ->getCompiledSelect();

        $results = $this->where("id_progress IN ({$subquery})", null, false)
                        ->findAll();

        $mapped = [];
        foreach ($results as $row) {
            $mapped[$row['assignment_id']] = $row;
        }

        return $mapped;
    }
}

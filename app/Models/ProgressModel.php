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
        'tanggal_progress', 'status_progress', 'komentar_kendala', 'status_kendala',
        'catatan_penanganan', 'ditangani_pada', 'ditangani_oleh'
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
        return $this->select('progress.*, assignment.employee_id, assignment.project_id, employee.nama as employee_name, project.nama_project')
                    ->join('assignment', 'assignment.id_assignment = progress.assignment_id')
                    ->join('employee', 'employee.id_employee = assignment.employee_id')
                    ->join('project', 'project.id_project = assignment.project_id')
                    ->where('progress.status_progress', 'kendala')
                    ->where('progress.status_kendala', 'aktif')
                    ->orderBy('progress.tanggal_progress', 'DESC')
                    ->orderBy('progress.id_progress', 'DESC')
                    ->findAll();
    }

    /**
     * Returns unresolved issues for one employee. Issues remain visible until an
     * administrator explicitly marks them handled, even if a later report exists.
     */
    public function getActiveKendalaByEmployee(int $employeeId): array
    {
        return $this->select('progress.*, assignment.project_id, project.nama_project')
                    ->join('assignment', 'assignment.id_assignment = progress.assignment_id')
                    ->join('project', 'project.id_project = assignment.project_id')
                    ->where('assignment.employee_id', $employeeId)
                    ->where('progress.status_progress', 'kendala')
                    ->where('progress.status_kendala', 'aktif')
                    ->orderBy('progress.tanggal_progress', 'DESC')
                    ->orderBy('progress.id_progress', 'DESC')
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

    /**
     * Calculate project progress as the unweighted average of every active or
     * completed assignment's latest report. An assignment without a report is 0%.
     */
    public function getProjectProgressMap(array $projectIds): array
    {
        $projectIds = array_values(array_unique(array_filter(array_map('intval', $projectIds))));
        if ($projectIds === []) {
            return [];
        }

        $db = \Config\Database::connect();
        $assignments = $db->table('assignment')
            ->select('id_assignment, project_id')
            ->whereIn('project_id', $projectIds)
            ->whereIn('status_assignment', ['aktif', 'selesai'])
            ->get()
            ->getResultArray();

        $grouped = array_fill_keys($projectIds, []);
        $latest = $this->getLatestByAssignments(array_column($assignments, 'id_assignment'));

        foreach ($assignments as $assignment) {
            $entry = $latest[$assignment['id_assignment']] ?? null;
            $grouped[$assignment['project_id']][] = $entry
                ? min(100, max(0, (float) $entry['persentase']))
                : 0;
        }

        $progress = [];
        foreach ($grouped as $projectId => $percentages) {
            $progress[$projectId] = $percentages === []
                ? 0
                : round(array_sum($percentages) / count($percentages), 2);
        }

        return $progress;
    }
}

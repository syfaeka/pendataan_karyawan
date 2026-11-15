<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\AssignmentModel;
use App\Models\ProgressModel;
use App\Libraries\WorkloadCalculator;

class EmployeeProgress extends BaseController
{
    protected $employeeModel;
    protected $assignmentModel;
    protected $progressModel;

    public function __construct()
    {
        $this->employeeModel   = new EmployeeModel();
        $this->assignmentModel = new AssignmentModel();
        $this->progressModel   = new ProgressModel();
    }

    /**
     * Get the employee record linked to the currently logged-in user.
     */
    private function getMyEmployee(): ?array
    {
        $userId = session()->get('id_user');
        return $this->employeeModel->where('user_id', $userId)->first();
    }

    /**
     * Verify that a given assignment belongs to the current employee.
     */
    private function verifyOwnership(int $assignmentId, int $employeeId): ?array
    {
        $assignment = $this->assignmentModel->find($assignmentId);

        if (!$assignment || (int) $assignment['employee_id'] !== $employeeId) {
            return null;
        }

        return $assignment;
    }

    /**
     * Display list of employee's active assignments with latest progress.
     */
    public function index()
    {
        $employee = $this->getMyEmployee();

        if (!$employee) {
            return redirect()->to('/dashboard')->with('error', 'Data karyawan tidak ditemukan. Hubungi admin.');
        }

        // Get all active assignments for this employee
        $myAssignments = $this->assignmentModel
            ->select('assignment.*, project.nama_project, project.client')
            ->join('project', 'project.id_project = assignment.project_id')
            ->where('assignment.employee_id', $employee['id_employee'])
            ->where('assignment.status_assignment', 'aktif')
            ->orderBy('assignment.tanggal_deadline', 'ASC')
            ->findAll();

        // Get latest progress for each assignment
        $assignmentIds = array_column($myAssignments, 'id_assignment');
        $latestProgress = $this->progressModel->getLatestByAssignments($assignmentIds);

        $data = [
            'title'          => 'Progress Pekerjaan',
            'employee'       => $employee,
            'myAssignments'  => $myAssignments,
            'latestProgress' => $latestProgress,
        ];

        return view('employee_progress/index', $data);
    }

    /**
     * Display progress history for a specific assignment.
     */
    public function history($assignmentId)
    {
        $employee = $this->getMyEmployee();

        if (!$employee) {
            return redirect()->to('/dashboard')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $assignment = $this->verifyOwnership((int) $assignmentId, (int) $employee['id_employee']);

        if (!$assignment) {
            return redirect()->to('/progress')->with('error', 'Anda tidak memiliki akses ke tugas ini.');
        }

        // Get project info
        $projectModel = new \App\Models\ProjectModel();
        $project = $projectModel->find($assignment['project_id']);

        // Get progress history
        $history = $this->progressModel->getHistoryByAssignment((int) $assignmentId);

        $data = [
            'title'      => 'Riwayat Progress',
            'employee'   => $employee,
            'assignment' => $assignment,
            'project'    => $project,
            'history'    => $history,
            'isLocked'   => $assignment['status_assignment'] !== 'aktif',
        ];

        return view('employee_progress/history', $data);
    }

    /**
     * Store a new progress entry.
     */
    public function store()
    {
        $employee = $this->getMyEmployee();

        if (!$employee) {
            return redirect()->to('/dashboard')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $assignmentId = (int) $this->request->getPost('assignment_id');

        // Verify ownership — critical security check
        $assignment = $this->verifyOwnership($assignmentId, (int) $employee['id_employee']);

        if (!$assignment) {
            return redirect()->to('/progress')->with('error', 'Akses ditolak. Tugas ini bukan milik Anda.');
        }

        if ($assignment['status_assignment'] !== 'aktif') {
            return redirect()->to('/progress')->with('error', 'Tugas ini sudah selesai dan tidak dapat menerima laporan baru.');
        }

        $rules = [
            'keterangan'      => 'required|max_length[1000]',
            'status_progress' => 'required|in_list[proses,selesai,kendala]',
        ];

        $statusProgress = $this->request->getPost('status_progress');
        if ($statusProgress !== 'selesai') {
            $rules['persentase'] = 'required|integer|greater_than_equal_to[0]|less_than_equal_to[99]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $komentarKendala = null;

        if ($statusProgress === 'kendala') {
            $komentarKendala = $this->request->getPost('komentar_kendala');
            if (empty($komentarKendala)) {
                return redirect()->back()->withInput()->with('errors', [
                    'komentar_kendala' => 'Komentar kendala wajib diisi jika status adalah Kendala.'
                ]);
            }
        }

        $persentase = $statusProgress === 'selesai'
            ? 100
            : (int) $this->request->getPost('persentase');

        $lastProgress = $this->progressModel->getLatestByAssignment($assignmentId);
        if ($lastProgress && $persentase < (int) $lastProgress['persentase']) {
            return redirect()->back()->withInput()->with('errors', [
                'persentase' => 'Progress tidak boleh lebih kecil dari laporan terakhir.'
            ]);
        }

        $this->progressModel->insert([
            'assignment_id'    => $assignmentId,
            'persentase'       => $persentase,
            'keterangan'       => $this->request->getPost('keterangan'),
            'status_progress'  => $statusProgress,
            'komentar_kendala' => $komentarKendala,
            'status_kendala'   => $statusProgress === 'kendala' ? 'aktif' : null,
            'tanggal_progress' => date('Y-m-d'),
        ]);

        if ($statusProgress === 'selesai') {
            $this->assignmentModel->update($assignmentId, [
                'status_assignment' => 'selesai',
                'workload' => 0,
            ]);
            WorkloadCalculator::recalculateForEmployee((int) $employee['id_employee']);
        }

        return redirect()->to('/progress/history/' . $assignmentId)->with('success', 'Progress berhasil dilaporkan.');
    }
}

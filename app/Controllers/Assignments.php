<?php

namespace App\Controllers;

use App\Models\AssignmentModel;
use App\Models\EmployeeModel;
use App\Models\ProjectModel;
use App\Models\ProgressModel;
use App\Libraries\WorkloadCalculator;

class Assignments extends BaseController
{
    protected $assignmentModel;
    protected $employeeModel;
    protected $projectModel;

    public function __construct()
    {
        $this->assignmentModel = new AssignmentModel();
        $this->employeeModel   = new EmployeeModel();
        $this->projectModel    = new ProjectModel();
    }

    public function index()
    {
        WorkloadCalculator::recalculateAllActiveEmployees();

        // Get filter parameters
        $filterProject  = $this->request->getGet('project') ?? '';
        $filterStatus   = $this->request->getGet('status') ?? '';
        $searchKeyword  = $this->request->getGet('search') ?? '';

        // Build query with filters
        $builder = $this->assignmentModel
            ->select('assignment.*, employee.nama as employee_name, project.nama_project, project.client')
            ->join('employee', 'employee.id_employee = assignment.employee_id')
            ->join('project', 'project.id_project = assignment.project_id');

        if (!empty($filterProject)) {
            $builder->where('assignment.project_id', $filterProject);
        }

        if (!empty($filterStatus)) {
            $builder->where('assignment.status_assignment', $filterStatus);
        }

        if (!empty($searchKeyword)) {
            $builder->groupStart()
                ->like('employee.nama', $searchKeyword)
                ->orLike('project.nama_project', $searchKeyword)
                ->orLike('project.client', $searchKeyword)
                ->groupEnd();
        }

        $assignments = $builder
            ->orderBy('assignment.id_assignment', 'DESC')
            ->findAll();

        // Get latest progress for each assignment
        $progressModel = new \App\Models\ProgressModel();
        $assignmentIds = array_column($assignments, 'id_assignment');
        $latestProgress = $progressModel->getLatestByAssignments($assignmentIds);

        // Get all projects for filter dropdown
        $allProjects = $this->projectModel->orderBy('nama_project', 'ASC')->findAll();

        // Build per-project member summary
        $projectMembers = $this->buildProjectMemberSummary();

        $data = [
            'title'          => 'Alokasi Pekerja',
            'assignments'    => $assignments,
            'employeeLoads'  => WorkloadCalculator::getEmployeeSummaries(),
            'latestProgress' => $latestProgress,
            'allProjects'    => $allProjects,
            'projectMembers' => $projectMembers,
            'filterProject'  => $filterProject,
            'filterStatus'   => $filterStatus,
            'searchKeyword'  => $searchKeyword,
        ];

        return view('assignments/index', $data);
    }

    public function create()
    {
        WorkloadCalculator::recalculateAllActiveEmployees();

        $data = [
            'title'     => 'Tambah Alokasi',
            'employees' => $this->employeeModel->where('status_kepegawaian !=', 'Nonaktif')->findAll(),
            'projects'  => $this->projectModel->findAll(),
            'employeeLoads' => WorkloadCalculator::getEmployeeSummaries(),
        ];
        return view('assignments/create', $data);
    }

    public function store()
    {
        $rules = [
            'employee_id'       => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $employeeId = (int) $this->request->getPost('employee_id');
        $assignmentRows = $this->request->getPost('assignments') ?? [];
        $errors = $this->validateAssignmentRows($employeeId, $assignmentRows);

        if (!empty($errors)) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        foreach ($assignmentRows as $row) {
            $status = $row['status_assignment'] ?? 'aktif';
            $this->assignmentModel->insert([
                'employee_id'       => $employeeId,
                'project_id'        => (int) $row['project_id'],
                'workload'          => $status === 'aktif'
                    ? WorkloadCalculator::calculateAssignmentWorkload($row['tanggal_deadline'])
                    : 0,
                'tanggal_assign'    => $row['tanggal_assign'],
                'tanggal_deadline'  => $row['tanggal_deadline'],
                'status_assignment' => $status,
            ]);
        }

        WorkloadCalculator::recalculateForEmployee($employeeId);

        return redirect()->to('/assignments')->with('success', 'Alokasi pekerja berhasil ditambahkan. Beban kerja dihitung otomatis.');
    }

    public function edit($id)
    {
        WorkloadCalculator::recalculateAllActiveEmployees();

        $assignment = $this->assignmentModel->find($id);
        if (!$assignment) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($assignment['status_assignment'] === 'selesai') {
            return view('assignments/reopen', [
                'title' => 'Buka Kembali Penugasan',
                'assignment' => $assignment,
                'employee' => $this->employeeModel->find($assignment['employee_id']),
                'project' => $this->projectModel->find($assignment['project_id']),
            ]);
        }

        $data = [
            'title'      => 'Edit Alokasi',
            'assignment' => $assignment,
            'employees'  => $this->employeeModel->where('status_kepegawaian !=', 'Nonaktif')->findAll(),
            'projects'   => $this->projectModel->findAll(), // Allow all projects on edit in case it's already 100%
            'employeeLoads' => WorkloadCalculator::getEmployeeSummaries(),
        ];
        return view('assignments/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'employee_id'       => 'required|numeric',
            'project_id'        => 'required|numeric',
            'tanggal_assign'    => 'required|valid_date',
            'tanggal_deadline'  => 'required|valid_date',
            'status_assignment' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newEmployeeId = $this->request->getPost('employee_id');
        $projectId     = $this->request->getPost('project_id');
        $tglAssign     = $this->request->getPost('tanggal_assign');
        $tglDeadline   = $this->request->getPost('tanggal_deadline');
        $status        = $this->request->getPost('status_assignment');

        // Validate deadline >= tanggal_assign
        if ($tglDeadline < $tglAssign) {
            return redirect()->back()->withInput()->with('errors', [
                'tanggal_deadline' => 'Tanggal deadline tidak boleh lebih awal dari tanggal mulai penugasan.'
            ]);
        }

        if (!in_array($status, ['aktif', 'batal'], true)) {
            return redirect()->back()->withInput()->with('errors', [
                'status_assignment' => 'Status penugasan tidak valid.'
            ]);
        }

        // Get old assignment to check if employee changed
        $oldAssignment = $this->assignmentModel->find($id);
        if (!$oldAssignment) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($oldAssignment['status_assignment'] === 'selesai') {
            return redirect()->to('/assignments/edit/' . $id)->with('error', 'Tugas selesai hanya dapat dibuka kembali melalui formulir khusus.');
        }

        $oldEmployeeId = $oldAssignment['employee_id'];

        // Check for duplicate active assignment (same employee + same project), excluding current
        if ($status === 'aktif') {
            $existing = $this->assignmentModel
                ->where('employee_id', $newEmployeeId)
                ->where('project_id', $projectId)
                ->where('status_assignment', 'aktif')
                ->where('id_assignment !=', $id)
                ->first();

            if ($existing) {
                return redirect()->back()->withInput()->with('errors', [
                    'employee_id' => 'Pekerja ini sudah memiliki assignment aktif pada project yang sama.'
                ]);
            }

            // Check workload cap with projection: if changing employee or reactivating
            $isChangingEmployee = ($oldEmployeeId != $newEmployeeId);
            $wasInactive = ($oldAssignment['status_assignment'] !== 'aktif');
            if ($isChangingEmployee || $wasInactive) {
                $newWorkload = WorkloadCalculator::calculateAssignmentWorkload($tglDeadline);
                $check = WorkloadCalculator::canAcceptWorkload((int) $newEmployeeId, $newWorkload);

                if (!$check['allowed']) {
                    return redirect()->back()->withInput()->with('errors', [
                        'employee_id' => 'Beban kerja pekerja ini saat ini ' . $check['current'] . '%. '
                            . 'Project ini memerlukan ' . $check['additional'] . '% beban, '
                            . 'sehingga total menjadi ' . $check['projected'] . '% dan melebihi batas 100%. '
                            . 'Sisa kapasitas pekerja hanya ' . $check['remaining'] . '%.'
                    ]);
                }
            }
        }

        // Update assignment (workload will be recalculated)
        $this->assignmentModel->update($id, [
            'employee_id'       => $newEmployeeId,
            'project_id'        => $projectId,
            'workload'          => $status === 'aktif'
                ? WorkloadCalculator::calculateAssignmentWorkload($tglDeadline)
                : 0,
            'tanggal_assign'    => $tglAssign,
            'tanggal_deadline'  => $tglDeadline,
            'status_assignment' => $status,
        ]);

        // Recalculate workload
        WorkloadCalculator::recalculateForEmployee((int) $newEmployeeId);

        // If employee changed, also recalculate old employee's workload
        if ($oldEmployeeId != $newEmployeeId) {
            WorkloadCalculator::recalculateForEmployee((int) $oldEmployeeId);
        }

        return redirect()->to('/assignments')->with('success', 'Alokasi pekerja berhasil diubah. Beban kerja dihitung ulang.');
    }

    /** Reopen a completed assignment and record the adjusted current progress. */
    public function reopen($id)
    {
        $assignment = $this->assignmentModel->find($id);
        if (!$assignment) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($assignment['status_assignment'] !== 'selesai') {
            return redirect()->to('/assignments')->with('error', 'Hanya penugasan selesai yang dapat dibuka kembali.');
        }

        $rules = [
            'persentase' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[99]',
            'alasan' => 'required|max_length[1000]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $progress = (int) $this->request->getPost('persentase');
        $alasan = $this->request->getPost('alasan');
        $this->assignmentModel->update($id, [
            'status_assignment' => 'aktif',
            'workload' => WorkloadCalculator::calculateAssignmentWorkload($assignment['tanggal_deadline']),
        ]);

        (new ProgressModel())->insert([
            'assignment_id' => $id,
            'persentase' => $progress,
            'keterangan' => 'Tugas dibuka kembali oleh admin. Alasan: ' . $alasan,
            'status_progress' => 'proses',
            'tanggal_progress' => date('Y-m-d'),
        ]);

        WorkloadCalculator::recalculateForEmployee((int) $assignment['employee_id']);

        return redirect()->to('/assignments')->with('success', 'Tugas dibuka kembali. Progress saat ini dicatat ' . $progress . '%.');
    }

    public function delete($id)
    {
        $assignment = $this->assignmentModel->find($id);
        if ($assignment) {
            $employeeId = $assignment['employee_id'];
            $this->assignmentModel->delete($id);

            // Recalculate workload for the affected employee
            WorkloadCalculator::recalculateForEmployee((int) $employeeId);
        }
        return redirect()->to('/assignments')->with('success', 'Alokasi pekerja berhasil dihapus. Beban kerja pekerja berkurang dan dihitung ulang.');
    }

    private function validateAssignmentRows(int $employeeId, array $rows, ?int $ignoreAssignmentId = null): array
    {
        $errors = [];
        $activeProjectsInRequest = [];

        if (empty($rows)) {
            return ['assignments' => 'Minimal satu proyek harus dipilih.'];
        }

        // First pass: basic field validation
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 1;
            $projectId = $row['project_id'] ?? null;
            $tanggalAssign = $row['tanggal_assign'] ?? null;
            $tanggalDeadline = $row['tanggal_deadline'] ?? null;
            $status = $row['status_assignment'] ?? null;

            if (empty($projectId)) {
                $errors["project_{$index}"] = "Baris {$rowNumber}: proyek wajib dipilih.";
            }

            if (empty($tanggalAssign)) {
                $errors["tanggal_assign_{$index}"] = "Baris {$rowNumber}: tanggal mulai wajib diisi.";
            }

            if (empty($tanggalDeadline)) {
                $errors["tanggal_deadline_{$index}"] = "Baris {$rowNumber}: deadline wajib diisi.";
            }

            if (!in_array($status, ['aktif', 'batal'], true)) {
                $errors["status_{$index}"] = "Baris {$rowNumber}: status penugasan tidak valid.";
            }

            if (!empty($tanggalAssign) && !empty($tanggalDeadline) && $tanggalDeadline < $tanggalAssign) {
                $errors["deadline_order_{$index}"] = "Baris {$rowNumber}: deadline tidak boleh lebih awal dari tanggal mulai.";
            }

            if ($status === 'aktif' && !empty($projectId)) {
                if (isset($activeProjectsInRequest[$projectId])) {
                    $errors["duplicate_request_{$index}"] = "Baris {$rowNumber}: proyek aktif yang sama tidak boleh dipilih lebih dari sekali.";
                    continue;
                }

                $activeProjectsInRequest[$projectId] = true;

                $existingQuery = $this->assignmentModel
                    ->where('employee_id', $employeeId)
                    ->where('project_id', $projectId)
                    ->where('status_assignment', 'aktif');

                if ($ignoreAssignmentId !== null) {
                    $existingQuery->where('id_assignment !=', $ignoreAssignmentId);
                }

                if ($existingQuery->first()) {
                    $errors["duplicate_existing_{$index}"] = "Baris {$rowNumber}: pekerja ini sudah aktif pada proyek tersebut.";
                }
            }
        }

        // If there are field-level errors, return early before workload projection
        if (!empty($errors)) {
            return $errors;
        }

        // Second pass: calculate projected total workload for all new active rows combined
        $totalNewWorkload = 0;
        foreach ($rows as $row) {
            if (($row['status_assignment'] ?? '') === 'aktif' && !empty($row['tanggal_deadline'])) {
                $totalNewWorkload += WorkloadCalculator::calculateAssignmentWorkload($row['tanggal_deadline']);
            }
        }

        if ($totalNewWorkload > 0) {
            $check = WorkloadCalculator::canAcceptWorkload($employeeId, $totalNewWorkload);

            if (!$check['allowed']) {
                $errors['workload_exceeded'] = 'Beban kerja pekerja ini saat ini ' . $check['current'] . '%. '
                    . 'Project baru memerlukan ' . $check['additional'] . '% beban, '
                    . 'sehingga total menjadi ' . $check['projected'] . '% dan melebihi batas 100%. '
                    . 'Sisa kapasitas pekerja hanya ' . $check['remaining'] . '%.';
            }
        }

        return $errors;
    }

    /**
     * Build a summary of which employees are assigned to each project.
     */
    private function buildProjectMemberSummary(): array
    {
        $assignments = $this->assignmentModel
            ->select('assignment.project_id, assignment.status_assignment, employee.nama as employee_name, employee.profesi_keahlian')
            ->join('employee', 'employee.id_employee = assignment.employee_id')
            ->where('assignment.status_assignment', 'aktif')
            ->orderBy('employee.nama', 'ASC')
            ->findAll();

        $summary = [];
        foreach ($assignments as $asgn) {
            $pid = $asgn['project_id'];
            if (!isset($summary[$pid])) {
                $summary[$pid] = [];
            }
            $summary[$pid][] = [
                'nama' => $asgn['employee_name'],
                'keahlian' => $asgn['profesi_keahlian'] ?? '',
            ];
        }

        return $summary;
    }
}

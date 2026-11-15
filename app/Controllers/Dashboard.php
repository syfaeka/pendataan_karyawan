<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\ProjectModel;
use App\Models\AssignmentModel;
use App\Models\ProgressModel;
use App\Libraries\WorkloadCalculator;

class Dashboard extends BaseController
{
    public function index()
    {
        $employeeModel   = new EmployeeModel();
        $projectModel    = new ProjectModel();
        $assignmentModel = new AssignmentModel();
        $progressModel   = new ProgressModel();
        WorkloadCalculator::recalculateAllActiveEmployees();

        $role = session()->get('role');

        if ($role === 'admin') {
            $totalEmployees  = $employeeModel->countAll();
            $totalProjects   = $projectModel->countAll();
            $allProjects = $projectModel->findAll();
            $projectProgress = $progressModel->getProjectProgressMap(array_column($allProjects, 'id_project'));
            $activeProjects = count(array_filter($projectProgress, static fn ($progress) => $progress < 100));
            $totalAssignment = $assignmentModel->where('status_assignment', 'aktif')->countAllResults(false);

            // Get unique clients
            $clients = $projectModel->select('client')->distinct()->where('client IS NOT NULL')->where('client !=', '')->findAll();
            $totalClients = count($clients);

            // Calculate utilization
            $assignedEmployees = $assignmentModel
                ->select('employee_id')
                ->where('status_assignment', 'aktif')
                ->distinct()
                ->findAll();
            $utilization = $totalEmployees > 0 ? round((count($assignedEmployees) / $totalEmployees) * 100) : 0;

            // Recent employees
            $recentEmployees = $employeeModel->orderBy('id_employee', 'DESC')->findAll(5);

            // Recent projects
            $recentProjects = $projectModel->orderBy('id_project', 'DESC')->findAll(5);
            foreach ($recentProjects as &$project) {
                $project['calculated_progress'] = $projectProgress[$project['id_project']] ?? 0;
            }
            unset($project);

            // Active assignments with employee & project names
            $activeAssignments = $assignmentModel
                ->select('assignment.*, employee.nama as employee_name, employee.profesi_keahlian, project.nama_project')
                ->join('employee', 'employee.id_employee = assignment.employee_id')
                ->join('project', 'project.id_project = assignment.project_id')
                ->where('assignment.status_assignment', 'aktif')
                ->orderBy('assignment.id_assignment', 'DESC')
                ->findAll(5);

            // Get active kendala alerts
            $kendalaList = $progressModel->getActiveKendala();

            $data = [
                'title'             => 'Dashboard',
                'totalEmployees'    => $totalEmployees,
                'totalProjects'     => $totalProjects,
                'activeProjects'    => $activeProjects,
                'totalClients'      => $totalClients,
                'utilization'       => $utilization,
                'recentEmployees'   => $recentEmployees,
                'recentProjects'    => $recentProjects,
                'activeAssignments' => $activeAssignments,
                'kendalaList'       => $kendalaList,
            ];

            return view('dashboard/admin', $data);
        }

        // Employee dashboard
        $userId = session()->get('id_user');
        $employee = $employeeModel->where('user_id', $userId)->first();

        $myAssignments = [];
        $myLoad = ['active_projects' => 0, 'total_workload' => 0, 'status' => WorkloadCalculator::getLoadStatus(0)];
        $nearestDeadline = null;
        $lastProgress = null;
        $activeKendala = [];

        if ($employee) {
            $myAssignments = $assignmentModel
                ->select('assignment.*, project.nama_project, project.client')
                ->join('project', 'project.id_project = assignment.project_id')
                ->where('assignment.employee_id', $employee['id_employee'])
                ->where('assignment.status_assignment', 'aktif')
                ->findAll();

            $employeeLoads = WorkloadCalculator::getEmployeeSummaries();
            $myLoad = $employeeLoads[$employee['id_employee']] ?? $myLoad;

            // Get nearest deadline
            $nearestDeadlineAssignment = $assignmentModel
                ->select('assignment.tanggal_deadline, project.nama_project')
                ->join('project', 'project.id_project = assignment.project_id')
                ->where('assignment.employee_id', $employee['id_employee'])
                ->where('assignment.status_assignment', 'aktif')
                ->where('assignment.tanggal_deadline IS NOT NULL')
                ->where('assignment.tanggal_deadline >=', date('Y-m-d'))
                ->orderBy('assignment.tanggal_deadline', 'ASC')
                ->first();
            $nearestDeadline = $nearestDeadlineAssignment;

            // Get latest progress across all my assignments
            $assignmentIds = array_column($myAssignments, 'id_assignment');
            $latestProgressMap = $progressModel->getLatestByAssignments($assignmentIds);

            $projectProgress = $progressModel->getProjectProgressMap(array_column($myAssignments, 'project_id'));
            foreach ($myAssignments as &$assignment) {
                $assignment['project_progress'] = $projectProgress[$assignment['project_id']] ?? 0;
            }
            unset($assignment);

            // Find the most recent one and any kendala
            foreach ($latestProgressMap as $prog) {
                if (!$lastProgress || $prog['tanggal_progress'] > $lastProgress['tanggal_progress']) {
                    $lastProgress = $prog;
                }
            }
            $activeKendala = $progressModel->getActiveKendalaByEmployee((int) $employee['id_employee']);
        }

        $data = [
            'title'           => 'Dashboard',
            'employee'        => $employee,
            'myAssignments'   => $myAssignments,
            'myLoad'          => $myLoad,
            'nearestDeadline' => $nearestDeadline,
            'lastProgress'    => $lastProgress,
            'activeKendala'   => $activeKendala,
        ];

        return view('dashboard/karyawan', $data);
    }

    /** Mark an employee issue handled so it no longer appears on either dashboard. */
    public function resolveKendala($progressId)
    {
        $progressModel = new ProgressModel();
        $issue = $progressModel->find((int) $progressId);

        if (!$issue || $issue['status_progress'] !== 'kendala' || $issue['status_kendala'] !== 'aktif') {
            return redirect()->to('/dashboard')->with('error', 'Kendala aktif tidak ditemukan.');
        }

        $rules = ['catatan_penanganan' => 'required|max_length[1000]'];
        if (!$this->validate($rules)) {
            return redirect()->to('/dashboard')->with('errors', $this->validator->getErrors());
        }

        $progressModel->update($issue['id_progress'], [
            'status_kendala' => 'selesai',
            'catatan_penanganan' => $this->request->getPost('catatan_penanganan'),
            'ditangani_pada' => date('Y-m-d H:i:s'),
            'ditangani_oleh' => session()->get('username'),
        ]);

        return redirect()->to('/dashboard')->with('success', 'Kendala telah ditandai selesai ditangani.');
    }
}

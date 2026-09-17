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
            $activeProjects  = $projectModel->where('persentase_pekerjaan <', 100)->countAllResults(false);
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
                ->select('assignment.*, project.nama_project, project.client, project.persentase_pekerjaan as project_progress')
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

            // Find the most recent one and any kendala
            foreach ($latestProgressMap as $prog) {
                if (!$lastProgress || $prog['tanggal_progress'] > $lastProgress['tanggal_progress']) {
                    $lastProgress = $prog;
                }
                if ($prog['status_progress'] === 'kendala') {
                    $activeKendala[] = $prog;
                }
            }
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
}


<?php

namespace App\Libraries;

use App\Models\AssignmentModel;
use DateTimeImmutable;
use DateTimeZone;

class WorkloadCalculator
{
    private const BASE_PROJECT_LOAD = 15;

    public static function calculateAssignmentWorkload(?string $deadline, ?string $todayDate = null): int
    {
        $daysLeft = self::daysUntilDeadline($deadline, $todayDate);

        if ($daysLeft < 0) {
            $deadlinePressure = 30;
        } elseif ($daysLeft <= 7) {
            $deadlinePressure = 25;
        } elseif ($daysLeft <= 14) {
            $deadlinePressure = 20;
        } elseif ($daysLeft <= 30) {
            $deadlinePressure = 15;
        } elseif ($daysLeft <= 60) {
            $deadlinePressure = 10;
        } else {
            $deadlinePressure = 5;
        }

        return self::BASE_PROJECT_LOAD + $deadlinePressure;
    }

    public static function daysUntilDeadline(?string $deadline, ?string $todayDate = null): int
    {
        if (empty($deadline)) {
            return 90;
        }

        $timezone = new DateTimeZone('Asia/Jakarta');
        $today = new DateTimeImmutable($todayDate ?? 'today', $timezone);
        $deadlineDate = new DateTimeImmutable($deadline, $timezone);

        return (int) $today->diff($deadlineDate)->format('%r%a');
    }

    public static function recalculateForEmployee(int $employeeId): void
    {
        $assignmentModel = new AssignmentModel();
        $assignments = $assignmentModel->where('employee_id', $employeeId)->findAll();

        foreach ($assignments as $assignment) {
            $workload = $assignment['status_assignment'] === 'aktif'
                ? self::calculateAssignmentWorkload($assignment['tanggal_deadline'] ?? null)
                : 0;

            if ((int) $assignment['workload'] !== $workload) {
                $assignmentModel->update($assignment['id_assignment'], ['workload' => $workload]);
            }
        }
    }

    public static function recalculateAllActiveEmployees(): void
    {
        $assignmentModel = new AssignmentModel();
        $employeeIds = $assignmentModel
            ->select('employee_id')
            ->distinct()
            ->findAll();

        foreach ($employeeIds as $row) {
            self::recalculateForEmployee((int) $row['employee_id']);
        }
    }

    public static function getEmployeeSummaries(): array
    {
        $assignmentModel = new AssignmentModel();
        $assignments = $assignmentModel
            ->where('status_assignment', 'aktif')
            ->findAll();

        $summaries = [];
        foreach ($assignments as $assignment) {
            $employeeId = (int) $assignment['employee_id'];

            if (!isset($summaries[$employeeId])) {
                $summaries[$employeeId] = [
                    'active_projects' => 0,
                    'total_workload'  => 0,
                    'status'          => self::getLoadStatus(0),
                ];
            }

            $summaries[$employeeId]['active_projects']++;
            $summaries[$employeeId]['total_workload'] += (int) $assignment['workload'];
        }

        foreach ($summaries as $employeeId => $summary) {
            $summaries[$employeeId]['status'] = self::getLoadStatus($summary['total_workload']);
        }

        return $summaries;
    }

    public static function getLoadStatus(int $totalWorkload): array
    {
        if ($totalWorkload > 100) {
            return [
                'label' => 'Overload',
                'class' => 'bg-red-50 text-red-700 border-red-200',
                'bar'   => 'bg-red-500',
            ];
        }

        if ($totalWorkload >= 76) {
            return [
                'label' => 'Berat',
                'class' => 'bg-orange-50 text-orange-700 border-orange-200',
                'bar'   => 'bg-orange-500',
            ];
        }

        if ($totalWorkload >= 51) {
            return [
                'label' => 'Padat',
                'class' => 'bg-amber-50 text-amber-700 border-amber-200',
                'bar'   => 'bg-amber-500',
            ];
        }

        return [
            'label' => 'Aman',
            'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'bar'   => 'bg-emerald-500',
        ];
    }
}

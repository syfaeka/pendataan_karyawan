<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentModel extends Model
{
    protected $table            = 'assignment';
    protected $primaryKey       = 'id_assignment';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'employee_id', 'project_id', 'workload', 'tanggal_assign', 'tanggal_deadline', 'status_assignment'
    ];

    protected $useTimestamps = false;
}

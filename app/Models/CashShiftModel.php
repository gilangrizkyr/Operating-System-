<?php

namespace App\Models;

use CodeIgniter\Model;

class CashShiftModel extends Model
{
    protected $table            = 'cash_shifts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'tenant_id',
        'outlet_id',
        'user_id',
        'start_time',
        'end_time',
        'cash_start',
        'cash_end_system',
        'cash_end_actual',
        'status'
    ];
}

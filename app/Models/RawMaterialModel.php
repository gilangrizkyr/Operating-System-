<?php

namespace App\Models;

use CodeIgniter\Model;

class RawMaterialModel extends Model
{
    protected $table            = 'raw_materials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'tenant_id',
        'name',
        'sku',
        'unit_id',
        'min_stock',
        'current_stock',
        'average_cost'
    ];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class TenantModel extends Model
{
    protected $table            = 'tenants';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'business_name',
        'business_type',
        'owner_name',
        'owner_phone',
        'subscription_status',
        'subscription_until'
    ];
}

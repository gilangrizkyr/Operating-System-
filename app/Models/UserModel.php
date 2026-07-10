<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'tenant_id',
        'username',
        'email',
        'password_hash',
        'full_name',
        'phone',
        'role',
        'is_active',
        'last_login'
    ];
}

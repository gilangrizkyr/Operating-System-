<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'tenant_id',
        'outlet_id',
        'shift_id',
        'customer_id',
        'invoice_number',
        'subtotal',
        'tax',
        'service_charge',
        'discount',
        'grand_total',
        'payment_method',
        'amount_paid',
        'status'
    ];
}

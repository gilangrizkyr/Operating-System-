<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateTenantsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'business_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'business_type' => [
                'type'       => 'ENUM',
                'constraint' => ['coffee_shop', 'retail', 'laundry', 'bengkel', 'salon', 'barbershop', 'restaurant', 'clinic', 'other'],
            ],
            'owner_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'owner_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'subscription_status' => [
                'type'       => 'ENUM',
                'constraint' => ['trial', 'active', 'expired', 'suspended'],
                'default'    => 'trial',
            ],
            'subscription_until' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('owner_phone');
        $this->forge->createTable('tenants');
    }

    public function down()
    {
        $this->forge->dropTable('tenants');
    }
}

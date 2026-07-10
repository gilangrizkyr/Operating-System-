<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddConversionFactorToRecipesTable extends Migration
{
    public function up()
    {
        $fields = [
            'conversion_factor' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 1.00,
                'after'      => 'quantity_required'
            ]
        ];
        $this->forge->addColumn('recipes', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('recipes', 'conversion_factor');
    }
}

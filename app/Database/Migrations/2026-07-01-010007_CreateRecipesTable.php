<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecipesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'product_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'raw_material_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 36,
            ],
            'quantity_required' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('raw_material_id', 'raw_materials', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('recipes');
    }

    public function down()
    {
        $this->forge->dropTable('recipes');
    }
}

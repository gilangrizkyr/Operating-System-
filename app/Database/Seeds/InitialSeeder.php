<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Seed Tenants
        $tenantData = [
            'id'                  => 'tenant-123456',
            'business_name'       => 'Kopi Usahain',
            'business_type'       => 'coffee_shop',
            'owner_name'          => 'Gilang Rizky',
            'owner_phone'         => '081234567890',
            'subscription_status' => 'active',
            'subscription_until'  => '2030-01-01 00:00:00'
        ];
        $db->table('tenants')->insert($tenantData);

        // 2. Seed Users
        $userData = [
            [
                'id'            => 'user-owner-1',
                'tenant_id'     => 'tenant-123456',
                'username'      => 'owner',
                'email'         => 'owner@usahain.com',
                'password_hash' => password_hash('owner123', PASSWORD_BCRYPT),
                'full_name'     => 'Gilang Rizky',
                'phone'         => '081234567890',
                'role'          => 'owner',
                'is_active'     => 1,
            ],
            [
                'id'            => 'user-cashier-1',
                'tenant_id'     => 'tenant-123456',
                'username'      => 'cashier',
                'email'         => 'cashier@usahain.com',
                'password_hash' => password_hash('cashier123', PASSWORD_BCRYPT),
                'full_name'     => 'Andi Kasir',
                'phone'         => '081234567891',
                'role'          => 'kasir',
                'is_active'     => 1,
            ]
        ];
        $db->table('users')->insertBatch($userData);

        // 3. Seed Outlets
        $outletData = [
            'id'                        => 'outlet-1',
            'tenant_id'                 => 'tenant-123456',
            'name'                      => 'Usahain Coffee - Bandung',
            'address'                   => 'Jl. Dago No. 100, Bandung',
            'phone'                     => '022-123456',
            'tax_percentage'            => 10.00,
            'service_charge_percentage' => 5.00,
        ];
        $db->table('outlets')->insert($outletData);

        // 4. Seed Units
        $unitData = [
            'id'           => 'unit-gr',
            'tenant_id'    => 'tenant-123456',
            'name'         => 'Gram',
            'abbreviation' => 'gr',
        ];
        $db->table('units')->insert($unitData);

        // 5. Seed Raw Materials
        $rawMaterials = [
            [
                'id'            => 'raw-coffee-beans',
                'tenant_id'     => 'tenant-123456',
                'name'          => 'Biji Kopi Arabika',
                'sku'           => 'RM-COF-001',
                'unit_id'       => 'unit-gr',
                'min_stock'     => 500.00,
                'current_stock' => 5000.00,
                'average_cost'  => 150.00,
            ],
            [
                'id'            => 'raw-fresh-milk',
                'tenant_id'     => 'tenant-123456',
                'name'          => 'Susu Segar UHT',
                'sku'           => 'RM-MILK-001',
                'unit_id'       => 'unit-gr',
                'min_stock'     => 1000.00,
                'current_stock' => 10000.00,
                'average_cost'  => 25.00,
            ]
        ];
        $db->table('raw_materials')->insertBatch($rawMaterials);

        // 6. Seed Products
        $productData = [
            [
                'id'             => 'prod-espresso',
                'tenant_id'      => 'tenant-123456',
                'name'           => 'Espresso Double',
                'sku'            => 'PROD-ESP-01',
                'barcode'        => '88012345',
                'category'       => 'Coffee',
                'price'          => 20000.00,
                'is_track_stock' => 0,
                'current_stock'  => 0,
            ],
            [
                'id'             => 'prod-latte',
                'tenant_id'      => 'tenant-123456',
                'name'           => 'Cafe Latte Warm',
                'sku'            => 'PROD-LAT-01',
                'barcode'        => '88012346',
                'category'       => 'Coffee',
                'price'          => 28000.00,
                'is_track_stock' => 0,
                'current_stock'  => 0,
            ]
        ];
        $db->table('products')->insertBatch($productData);

        // 7. Seed Recipes (BOM)
        $recipeData = [
            [
                'id'                => 'recipe-1',
                'product_id'        => 'prod-espresso',
                'raw_material_id'   => 'raw-coffee-beans',
                'quantity_required' => 18.00,
            ],
            [
                'id'                => 'recipe-2',
                'product_id'        => 'prod-latte',
                'raw_material_id'   => 'raw-coffee-beans',
                'quantity_required' => 18.00,
            ],
            [
                'id'                => 'recipe-3',
                'product_id'        => 'prod-latte',
                'raw_material_id'   => 'raw-fresh-milk',
                'quantity_required' => 150.00,
            ]
        ];
        $db->table('recipes')->insertBatch($recipeData);
    }
}

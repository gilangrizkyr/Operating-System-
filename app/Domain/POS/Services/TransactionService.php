<?php

namespace App\Domain\POS\Services;

use App\Models\TransactionModel;
use App\Models\TransactionItemModel;
use App\Models\ProductModel;
use App\Models\RawMaterialModel;
use App\Models\RecipeModel;
use App\Models\CustomerModel;
use App\Models\AuditLogModel;
use App\Helpers\WhatsappHelper;
use Exception;

class TransactionService
{
    public function processCheckout(array $data): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $productModel = new ProductModel();
            $recipeModel = new RecipeModel();
            $rawMaterialModel = new RawMaterialModel();

            $subtotal = 0;
            $itemsToInsert = [];
            $inventoryUpdates = []; // Keep track of stock updates to apply

            foreach ($data['items'] as $item) {
                $product = $productModel->where('tenant_id', $data['tenant_id'])
                                        ->find($item['product_id']);

                if (!$product) {
                    throw new Exception("Produk dengan ID " . $item['product_id'] . " tidak ditemukan.");
                }

                $qty = (int)$item['quantity'];
                $itemDiscount = (float)($item['discount'] ?? 0);
                $itemPrice = (float)$product['price'];
                $itemTotal = ($itemPrice - $itemDiscount) * $qty;

                $subtotal += $itemTotal;

                $itemsToInsert[] = [
                    'id'             => 'item-' . uniqid(),
                    'product_id'     => $product['id'],
                    'quantity'       => $qty,
                    'price'          => $itemPrice,
                    'discount'       => $itemDiscount,
                    'total_price'    => $itemTotal
                ];

                // Check BOM/Recipe and deduct raw materials
                $recipes = $recipeModel->where('product_id', $product['id'])->findAll();
                foreach ($recipes as $recipe) {
                    $rawMaterial = $rawMaterialModel->where('tenant_id', $data['tenant_id'])
                                                    ->find($recipe['raw_material_id']);

                    if (!$rawMaterial) {
                        throw new Exception("Bahan baku untuk produk " . $product['name'] . " tidak lengkap.");
                    }

                    // Apply Unit Conversion: quantity_required / conversion_factor
                    $conv = isset($recipe['conversion_factor']) && (float)$recipe['conversion_factor'] > 0 ? (float)$recipe['conversion_factor'] : 1.00;
                    $deductQty = ((float)$recipe['quantity_required'] / $conv) * $qty;

                    $newStock = $rawMaterial['current_stock'] - $deductQty;
                    $inventoryUpdates[] = [
                        'type' => 'raw_material',
                        'id' => $rawMaterial['id'],
                        'name' => $rawMaterial['name'],
                        'min_stock' => $rawMaterial['min_stock'],
                        'new_stock' => $newStock
                    ];
                }

                // If track stock for product directly
                if ($product['is_track_stock']) {
                    $inventoryUpdates[] = [
                        'type' => 'product',
                        'id' => $product['id'],
                        'new_stock' => $product['current_stock'] - $qty
                    ];
                }
            }

            // Calculations
            $taxPercentage = (float)($data['tax_percentage'] ?? 10.00);
            $serviceChargePercentage = (float)($data['service_charge_percentage'] ?? 0.00);
            $discount = (float)($data['discount'] ?? 0.00);

            $taxAmount = $subtotal * ($taxPercentage / 100);
            $serviceAmount = $subtotal * ($serviceChargePercentage / 100);
            $grandTotal = $subtotal + $taxAmount + $serviceAmount - $discount;

            $amountPaid = (float)$data['amount_paid'];
            if ($amountPaid < $grandTotal) {
                throw new Exception("Jumlah pembayaran kurang dari total tagihan.");
            }

            // 1. Process CRM Loyalty Points if customer_id exists
            $pointsEarned = 0;
            $customerName = '';
            $customerPhone = '';
            if (!empty($data['customer_id'])) {
                $customerModel = new CustomerModel();
                $customer = $customerModel->where('tenant_id', $data['tenant_id'])->find($data['customer_id']);
                if ($customer) {
                    $pointsEarned = floor($grandTotal / 10000); // 1 point per 10,000 IDR
                    if ($pointsEarned > 0) {
                        $newPoints = (int)$customer['points'] + $pointsEarned;
                        $customerModel->update($customer['id'], ['points' => $newPoints]);
                    }
                    $customerName = $customer['name'];
                    $customerPhone = $customer['phone'];
                }
            }

            // Create Transaction Header
            $transactionId = 'tx-' . uniqid();
            $transactionData = [
                'id'             => $transactionId,
                'tenant_id'      => $data['tenant_id'],
                'outlet_id'      => $data['outlet_id'],
                'shift_id'       => $data['shift_id'],
                'customer_id'    => $data['customer_id'] ?? null,
                'invoice_number' => 'INV-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -4)),
                'subtotal'       => $subtotal,
                'tax'            => $taxAmount,
                'service_charge' => $serviceAmount,
                'discount'       => $discount,
                'grand_total'    => $grandTotal,
                'payment_method' => $data['payment_method'],
                'amount_paid'    => $amountPaid,
                'status'         => 'completed'
            ];

            $transactionModel = new TransactionModel();
            $transactionModel->insert($transactionData);

            // Create Transaction Items
            $transactionItemModel = new TransactionItemModel();
            foreach ($itemsToInsert as $insItem) {
                $insItem['transaction_id'] = $transactionId;
                $transactionItemModel->insert($insItem);
            }

            // Process Stock Deductions & Alert Checking
            $auditLogModel = new AuditLogModel();
            foreach ($inventoryUpdates as $update) {
                if ($update['type'] === 'raw_material') {
                    $rawMaterialModel->update($update['id'], [
                        'current_stock' => $update['new_stock']
                    ]);

                    // Trigger Stock Warning alert via Log + WA simulation
                    if ($update['new_stock'] < $update['min_stock']) {
                        // Log to database
                        $auditLogModel->insert([
                            'tenant_id'   => $data['tenant_id'],
                            'user_id'     => $data['user_id'] ?? 'system',
                            'action'      => 'stock_warning',
                            'module'      => 'inventory',
                            'description' => "🚨 Peringatan Stok Kritis! Bahan baku {$update['name']} sisa {$update['new_stock']} (Batas minimal: {$update['min_stock']})",
                            'ip_address'  => '127.0.0.1',
                            'user_agent'  => 'System Job'
                        ]);

                        // Send WA alert to owner
                        WhatsappHelper::send(
                            $data['tenant_id'],
                            '08122334455', // Simulated Owner Phone
                            "🚨 [WARNING GUDANG] Stok bahan baku *{$update['name']}* menipis! Sisa saat ini: *{$update['new_stock']}*. Harap segera restock!"
                        );
                    }
                } elseif ($update['type'] === 'product') {
                    $productModel->update($update['id'], [
                        'current_stock' => $update['new_stock']
                    ]);
                }
            }

            // 2. Trigger WA Receipt for Customers
            if (!empty($customerPhone)) {
                $itemsText = "";
                foreach ($data['items'] as $item) {
                    $prod = $productModel->find($item['product_id']);
                    $itemsText .= "- " . ($prod ? $prod['name'] : 'Item') . " x " . $item['quantity'] . "\n";
                }
                
                $waMsg = "*[STRUK DIGITAL USAHAIN]* 🧾✨\n\n" .
                          "Terima kasih Kak *{$customerName}* telah berbelanja!\n" .
                          "No Invoice: *{$transactionData['invoice_number']}*\n" .
                          "Total Tagihan: *Rp " . number_format($grandTotal, 0, ',', '.') . "*\n" .
                          "Poin Diperoleh: *+{$pointsEarned} Poin*\n\n" .
                          "Detail Pembelian:\n" .
                          $itemsText . "\n" .
                          "Simpan struk ini sebagai bukti pembelian sah Anda. Sampai jumpa kembali! 👋";

                WhatsappHelper::send($data['tenant_id'], $customerPhone, $waMsg);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new Exception("Kesalahan transaksi basis data.");
            }

            return [
                'success'        => true,
                'transaction_id' => $transactionId,
                'invoice_number' => $transactionData['invoice_number'],
                'grand_total'    => $grandTotal,
                'change'         => $amountPaid - $grandTotal,
                'points_earned'  => $pointsEarned
            ];

        } catch (Exception $e) {
            $db->transRollback();
            throw $e;
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Asegurar empaques (packagings)
        if (DB::table('packagings')->count() === 0) {
            DB::table('packagings')->insert([
                ['name' => 'Caja', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Unidad', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Paquete', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
        $packagingIds = DB::table('packagings')->pluck('id')->all();

        // 2. Asegurar canales (channels)
        if (DB::table('channels')->count() === 0) {
            DB::table('channels')->insert([
                ['name' => 'Mostrador', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Facebook Marketplace', 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'WhatsApp', 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
        $channelIds = DB::table('channels')->pluck('id')->all();

        // 3. Asegurar productos (products) y precios por canal (channel_product)
        if (DB::table('products')->count() === 0) {
            for ($p = 1; $p <= 5; $p++) {
                $productId = DB::table('products')->insertGetId([
                    'name'         => "Producto {$p}",
                    'size'         => ['Pequeño', 'Mediano', 'Grande'][array_rand(['Pequeño', 'Mediano', 'Grande'])],
                    'packaging_id' => $packagingIds[array_rand($packagingIds)],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);

                foreach ($channelIds as $channelId) {
                    DB::table('channel_product')->insertOrIgnore([
                        'channel_id' => $channelId,
                        'product_id' => $productId,
                        'price'      => rand(20, 250),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
        $productIds = DB::table('products')->pluck('id')->all();

        // 4. Usar usuario existente (o el primero disponible en users)
        $userIds = DB::table('users')->pluck('id')->all();
        if (empty($userIds)) {
            $userIds = [1];
        }

        // 5. Insertar 100 registros en sales
        $sales = [];
        for ($i = 0; $i < 100; $i++) {
            $sales[] = [
                'user_id'    => $userIds[array_rand($userIds)],
                'channel_id' => $channelIds[array_rand($channelIds)],
                'product_id' => $productIds[array_rand($productIds)],
                'quantity'   => rand(1, 15),
                'sale_date'  => Carbon::now()->subDays(rand(0, 60))->format('Y-m-d'),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('sales')->insert($sales);
    }
}
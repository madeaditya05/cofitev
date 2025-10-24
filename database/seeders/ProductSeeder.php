<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product')->insert([
            ['name' => 'Espresso',                 'sku' => 'ESP-001', 'price' => 15000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Americano',                'sku' => 'AME-002', 'price' => 18000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Latte',                    'sku' => 'LAT-003', 'price' => 25000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Cappuccino',               'sku' => 'CAP-004', 'price' => 27000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Mochaccino',               'sku' => 'MOC-005', 'price' => 28000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Kopi Susu Gula Aren',      'sku' => 'KSG-006', 'price' => 25000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Vietnam Drip',             'sku' => 'VID-007', 'price' => 22000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Manual Brew V60',          'sku' => 'V60-008', 'price' => 25000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Matcha Latte',             'sku' => 'MAT-009', 'price' => 28000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Chocolate',                'sku' => 'CHO-010', 'price' => 24000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Caramel Latte',            'sku' => 'CAR-011', 'price' => 29000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Hazelnut Latte',           'sku' => 'HAZ-012', 'price' => 29000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Vanilla Latte',            'sku' => 'VAN-013', 'price' => 29000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Flat White',               'sku' => 'FLW-014', 'price' => 26000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Piccolo',                  'sku' => 'PIC-015', 'price' => 20000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Iced Tea',                 'sku' => 'ICT-016', 'price' => 12000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Lemon Tea',                'sku' => 'LET-017', 'price' => 15000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Croissant',                'sku' => 'CRS-018', 'price' => 18000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Cinnamon Roll',            'sku' => 'CIN-019', 'price' => 20000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
            ['name' => 'Brownies',                 'sku' => 'BRW-020', 'price' => 15000, 'is_active' => 1, 'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}

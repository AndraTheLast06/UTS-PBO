<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Komputer',
                'description' => 'Perangkat komputer dan laptop',
            ],
            [
                'category_name' => 'Jaringan',
                'description' => 'Perangkat jaringan komputer',
            ],
            [
                'category_name' => 'Elektronik',
                'description' => 'Peralatan elektronik kantor',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['category_name' => $category['category_name']],
                ['description' => $category['description']]
            );
        }

        $komputer = Category::where('category_name', 'Komputer')->first();
        $jaringan = Category::where('category_name', 'Jaringan')->first();
        $elektronik = Category::where('category_name', 'Elektronik')->first();

        $equipments = [
            ['category_id' => $komputer->id, 'code' => 'LAB-001', 'name' => 'Laptop Lenovo ThinkPad', 'brand' => 'Lenovo', 'condition' => 'baik'],
            ['category_id' => $komputer->id, 'code' => 'LAB-002', 'name' => 'PC Desktop', 'brand' => 'HP', 'condition' => 'baik'],
            ['category_id' => $komputer->id, 'code' => 'LAB-003', 'name' => 'Monitor 24 Inch', 'brand' => 'Samsung', 'condition' => 'baik'],
            ['category_id' => $komputer->id, 'code' => 'LAB-004', 'name' => 'Laptop ASUS VivoBook', 'brand' => 'ASUS', 'condition' => 'perlu servis'],
            ['category_id' => $komputer->id, 'code' => 'LAB-005', 'name' => 'Keyboard Mechanical', 'brand' => 'Logitech', 'condition' => 'baik'],
            ['category_id' => $jaringan->id, 'code' => 'LAB-006', 'name' => 'Router WiFi', 'brand' => 'TP-Link', 'condition' => 'baik'],
            ['category_id' => $jaringan->id, 'code' => 'LAB-007', 'name' => 'Switch 24 Port', 'brand' => 'Cisco', 'condition' => 'baik'],
            ['category_id' => $jaringan->id, 'code' => 'LAB-008', 'name' => 'Access Point', 'brand' => 'Ubiquiti', 'condition' => 'baik'],
            ['category_id' => $jaringan->id, 'code' => 'LAB-009', 'name' => 'Kabel LAN', 'brand' => 'AMP', 'condition' => 'baik'],
            ['category_id' => $jaringan->id, 'code' => 'LAB-010', 'name' => 'Modem Internet', 'brand' => 'Huawei', 'condition' => 'baik'],
            ['category_id' => $elektronik->id, 'code' => 'LAB-011', 'name' => 'Printer Laser', 'brand' => 'HP', 'condition' => 'baik'],
            ['category_id' => $elektronik->id, 'code' => 'LAB-012', 'name' => 'Scanner Dokumen', 'brand' => 'Canon', 'condition' => 'baik'],
            ['category_id' => $elektronik->id, 'code' => 'LAB-013', 'name' => 'Proyektor', 'brand' => 'Epson', 'condition' => 'rusak'],
            ['category_id' => $elektronik->id, 'code' => 'LAB-014', 'name' => 'Speaker Aktif', 'brand' => 'Polytron', 'condition' => 'baik'],
            ['category_id' => $elektronik->id, 'code' => 'LAB-015', 'name' => 'UPS', 'brand' => 'APC', 'condition' => 'perlu servis'],
        ];

        foreach ($equipments as $equipment) {
            Equipment::firstOrCreate(
                ['code' => $equipment['code']],
                $equipment
            );
        }
    }
}

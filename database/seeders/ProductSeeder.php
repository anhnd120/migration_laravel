<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Laptop
            ['code' => 'LAP001', 'name' => 'MacBook Air M4 13"', 'category' => 'LAPTOP', 'price' => 28990000],
            ['code' => 'LAP002', 'name' => 'MacBook Pro M4 14"', 'category' => 'LAPTOP', 'price' => 45990000],
            ['code' => 'LAP003', 'name' => 'Dell XPS 13', 'category' => 'LAPTOP', 'price' => 32990000],
            ['code' => 'LAP004', 'name' => 'ASUS ROG Strix G16', 'category' => 'LAPTOP', 'price' => 35990000],
            ['code' => 'LAP005', 'name' => 'Lenovo ThinkPad X1 Carbon', 'category' => 'LAPTOP', 'price' => 38990000],

            // Smartphone
            ['code' => 'SP001', 'name' => 'iPhone 16 128GB', 'category' => 'SMARTPHONE', 'price' => 22990000],
            ['code' => 'SP002', 'name' => 'iPhone 16 Pro 256GB', 'category' => 'SMARTPHONE', 'price' => 31990000],
            ['code' => 'SP003', 'name' => 'Samsung Galaxy S26', 'category' => 'SMARTPHONE', 'price' => 24990000],
            ['code' => 'SP004', 'name' => 'Samsung Galaxy Z Fold 8', 'category' => 'SMARTPHONE', 'price' => 42990000],
            ['code' => 'SP005', 'name' => 'Xiaomi 16 Pro', 'category' => 'SMARTPHONE', 'price' => 16990000],

            // Tablet
            ['code' => 'TAB001', 'name' => 'iPad Air M4', 'category' => 'TABLET', 'price' => 18990000],
            ['code' => 'TAB002', 'name' => 'iPad Pro M4 11"', 'category' => 'TABLET', 'price' => 28990000],
            ['code' => 'TAB003', 'name' => 'Samsung Galaxy Tab S11', 'category' => 'TABLET', 'price' => 21990000],

            // Monitor
            ['code' => 'MON001', 'name' => 'Dell UltraSharp U2724D', 'category' => 'MONITOR', 'price' => 9990000],
            ['code' => 'MON002', 'name' => 'LG UltraGear 27GP850', 'category' => 'MONITOR', 'price' => 8990000],
            ['code' => 'MON003', 'name' => 'ASUS ProArt PA278QV', 'category' => 'MONITOR', 'price' => 10990000],

            // Keyboard
            ['code' => 'KB001', 'name' => 'Keychron K8 Pro', 'category' => 'KEYBOARD', 'price' => 2590000],
            ['code' => 'KB002', 'name' => 'Akko 5075B Plus', 'category' => 'KEYBOARD', 'price' => 1990000],
            ['code' => 'KB003', 'name' => 'Logitech MX Keys S', 'category' => 'KEYBOARD', 'price' => 2990000],

            // Mouse
            ['code' => 'MOU001', 'name' => 'Logitech MX Master 3S', 'category' => 'MOUSE', 'price' => 2490000],
            ['code' => 'MOU002', 'name' => 'Logitech G Pro X Superlight 2', 'category' => 'MOUSE', 'price' => 3490000],
            ['code' => 'MOU003', 'name' => 'Razer DeathAdder V3', 'category' => 'MOUSE', 'price' => 2690000],

            // Headphone
            ['code' => 'HP001', 'name' => 'Sony WH-1000XM6', 'category' => 'HEADPHONE', 'price' => 9990000],
            ['code' => 'HP002', 'name' => 'AirPods Pro 3', 'category' => 'HEADPHONE', 'price' => 6990000],
            ['code' => 'HP003', 'name' => 'Sennheiser Momentum 5', 'category' => 'HEADPHONE', 'price' => 8990000],

            // Speaker
            ['code' => 'SPK001', 'name' => 'JBL Charge 6', 'category' => 'SPEAKER', 'price' => 4290000],
            ['code' => 'SPK002', 'name' => 'Marshall Emberton III', 'category' => 'SPEAKER', 'price' => 4990000],

            // SSD
            ['code' => 'SSD001', 'name' => 'Samsung 990 Pro 1TB', 'category' => 'SSD', 'price' => 3190000],
            ['code' => 'SSD002', 'name' => 'WD Black SN850X 1TB', 'category' => 'SSD', 'price' => 2990000],
            ['code' => 'SSD003', 'name' => 'Kingston KC3000 2TB', 'category' => 'SSD', 'price' => 4990000],

            // HDD
            ['code' => 'HDD001', 'name' => 'WD Blue 1TB', 'category' => 'HDD', 'price' => 1290000],
            ['code' => 'HDD002', 'name' => 'Seagate Barracuda 2TB', 'category' => 'HDD', 'price' => 1790000],

            // RAM
            ['code' => 'RAM001', 'name' => 'Kingston Fury 16GB DDR5', 'category' => 'RAM', 'price' => 1590000],
            ['code' => 'RAM002', 'name' => 'Corsair Vengeance 32GB DDR5', 'category' => 'RAM', 'price' => 3290000],

            // CPU
            ['code' => 'CPU001', 'name' => 'Intel Core Ultra 7 285K', 'category' => 'CPU', 'price' => 10990000],
            ['code' => 'CPU002', 'name' => 'AMD Ryzen 7 9800X3D', 'category' => 'CPU', 'price' => 11990000],

            // VGA
            ['code' => 'VGA001', 'name' => 'NVIDIA RTX 5070', 'category' => 'VGA', 'price' => 18990000],
            ['code' => 'VGA002', 'name' => 'NVIDIA RTX 5080', 'category' => 'VGA', 'price' => 31990000],
            ['code' => 'VGA003', 'name' => 'AMD Radeon RX 9800 XT', 'category' => 'VGA', 'price' => 21990000],

            // Smart Watch
            ['code' => 'SW001', 'name' => 'Apple Watch Series 12', 'category' => 'SMARTWATCH', 'price' => 11990000],
            ['code' => 'SW002', 'name' => 'Samsung Galaxy Watch 9', 'category' => 'SMARTWATCH', 'price' => 7990000],

            // Router
            ['code' => 'RT001', 'name' => 'TP-Link Archer AX73', 'category' => 'ROUTER', 'price' => 2890000],
            ['code' => 'RT002', 'name' => 'ASUS RT-AX88U', 'category' => 'ROUTER', 'price' => 6990000],

            // Printer
            ['code' => 'PR001', 'name' => 'HP LaserJet MFP M236dw', 'category' => 'PRINTER', 'price' => 4990000],
            ['code' => 'PR002', 'name' => 'Canon PIXMA G4010', 'category' => 'PRINTER', 'price' => 6490000],

            // Power Bank
            ['code' => 'PB001', 'name' => 'Anker PowerCore 20000mAh', 'category' => 'POWERBANK', 'price' => 1290000],
            ['code' => 'PB002', 'name' => 'Baseus Blade 100W', 'category' => 'POWERBANK', 'price' => 1790000],

            // Webcam
            ['code' => 'WC001', 'name' => 'Logitech Brio 4K', 'category' => 'WEBCAM', 'price' => 3990000],
            ['code' => 'WC002', 'name' => 'Razer Kiyo Pro', 'category' => 'WEBCAM', 'price' => 3490000],

            // Microphone
            ['code' => 'MIC001', 'name' => 'Blue Yeti X', 'category' => 'MICROPHONE', 'price' => 4290000],
            ['code' => 'MIC002', 'name' => 'HyperX QuadCast S', 'category' => 'MICROPHONE', 'price' => 3990000],

            // Accessories
            ['code' => 'ACC001', 'name' => 'USB-C Hub 7 in 1', 'category' => 'ACCESSORY', 'price' => 990000],
            ['code' => 'ACC002', 'name' => 'Giá đỡ Laptop Nhôm', 'category' => 'ACCESSORY', 'price' => 590000],
        ];

        foreach ($products as $item) {

            $category = Category::where('code', $item['category'])->first();

            if (!$category) {
                continue;
            }

            Product::updateOrCreate(
                [
                    'code' => $item['code']
                ],
                [
                    'name' => $item['name'],
                    'image' => null,
                    'category_id' => $category->id,
                    'price' => $item['price'],
                    'stock_quantity' => rand(10, 500),
                    'description' => $item['name'] . ' - Sản phẩm điện tử chất lượng cao.',
                    'status' => true,
                ]
            );
        }
    }
}

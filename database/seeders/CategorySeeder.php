<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['code' => 'LAPTOP', 'name' => 'Laptop', 'description' => 'Các dòng laptop văn phòng, gaming, đồ họa, chất lượng cao'],
            ['code' => 'DESKTOP', 'name' => 'Máy tính để bàn', 'description' => 'PC đồng bộ và PC lắp ráp'],
            ['code' => 'MONITOR', 'name' => 'Màn hình', 'description' => 'Màn hình văn phòng, gaming, đồ họa'],
            ['code' => 'KEYBOARD', 'name' => 'Bàn phím', 'description' => 'Bàn phím cơ và bàn phím văn phòng'],
            ['code' => 'MOUSE', 'name' => 'Chuột máy tính', 'description' => 'Chuột gaming và chuột văn phòng'],
            ['code' => 'HEADPHONE', 'name' => 'Tai nghe', 'description' => 'Tai nghe có dây và không dây'],
            ['code' => 'SPEAKER', 'name' => 'Loa', 'description' => 'Loa vi tính và loa Bluetooth'],
            ['code' => 'MICROPHONE', 'name' => 'Microphone', 'description' => 'Micro thu âm và livestream'],
            ['code' => 'WEBCAM', 'name' => 'Webcam', 'description' => 'Webcam học tập và hội họp'],
            ['code' => 'PRINTER', 'name' => 'Máy in', 'description' => 'Máy in laser và máy in phun'],

            ['code' => 'SCANNER', 'name' => 'Máy quét', 'description' => 'Máy scan tài liệu'],
            ['code' => 'PROJECTOR', 'name' => 'Máy chiếu', 'description' => 'Máy chiếu văn phòng và giáo dục'],
            ['code' => 'ROUTER', 'name' => 'Router Wifi', 'description' => 'Thiết bị phát Wifi'],
            ['code' => 'SWITCH', 'name' => 'Switch mạng', 'description' => 'Thiết bị chuyển mạch mạng'],
            ['code' => 'NAS', 'name' => 'Thiết bị lưu trữ NAS', 'description' => 'Lưu trữ dữ liệu tập trung'],
            ['code' => 'HDD', 'name' => 'Ổ cứng HDD', 'description' => 'Ổ cứng dung lượng lớn'],
            ['code' => 'SSD', 'name' => 'Ổ cứng SSD', 'description' => 'Ổ cứng tốc độ cao'],
            ['code' => 'RAM', 'name' => 'RAM', 'description' => 'Bộ nhớ trong máy tính'],
            ['code' => 'CPU', 'name' => 'Bộ vi xử lý', 'description' => 'CPU Intel và AMD'],
            ['code' => 'MAINBOARD', 'name' => 'Mainboard', 'description' => 'Bo mạch chủ máy tính'],

            ['code' => 'VGA', 'name' => 'Card đồ họa', 'description' => 'GPU phục vụ gaming và đồ họa'],
            ['code' => 'PSU', 'name' => 'Nguồn máy tính', 'description' => 'Bộ nguồn cho PC'],
            ['code' => 'CASE', 'name' => 'Vỏ máy tính', 'description' => 'Case máy tính các loại'],
            ['code' => 'COOLING', 'name' => 'Tản nhiệt', 'description' => 'Tản nhiệt khí và nước'],
            ['code' => 'SMARTPHONE', 'name' => 'Điện thoại thông minh', 'description' => 'Smartphone Android và iPhone'],
            ['code' => 'TABLET', 'name' => 'Máy tính bảng', 'description' => 'Tablet phục vụ học tập và làm việc'],
            ['code' => 'SMARTWATCH', 'name' => 'Đồng hồ thông minh', 'description' => 'Thiết bị đeo thông minh'],
            ['code' => 'POWERBANK', 'name' => 'Pin dự phòng', 'description' => 'Pin sạc dự phòng di động'],
            ['code' => 'CABLE', 'name' => 'Cáp kết nối', 'description' => 'Cáp USB, HDMI, LAN'],
            ['code' => 'ACCESSORY', 'name' => 'Phụ kiện điện tử', 'description' => 'Các phụ kiện điện tử khác'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                [
                    'code' => $category['code']
                ],
                [
                    'name' => $category['name'],
                    'image' => null,
                    'description' => $category['description'],
                    'status' => true,
                ]
            );
        }
        // foreach ($categories as $category) {
        //     Category::create($category);
        // }
    }
}

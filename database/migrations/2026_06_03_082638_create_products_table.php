<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Khóa chính
            $table->id();

            // Mã sản phẩm (duy nhất)
            // Ví dụ: SP001, IPHONE16, LAPTOP001
            $table->string('code', 50)->unique();

            // Tên sản phẩm
            $table->string('name');

            // Đường dẫn ảnh sản phẩm
            // Ví dụ: products/iphone16.jpg
            $table->string('image')->nullable();

            // Danh mục sản phẩm
            // Liên kết tới bảng categories
            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Giá bán sản phẩm
            // Sử dụng decimal để tránh sai số tiền tệ
            // Ví dụ: 15990000.00
            $table->decimal('price', 15, 2);

            // Số lượng tồn kho hiện tại
            // Mặc định = 0 khi mới tạo
            $table->integer('stock_quantity')
                ->default(0);

            // Mô tả chi tiết sản phẩm
            $table->text('description')
                ->nullable();

            // Trạng thái kinh doanh
            // true  = Đang kinh doanh
            // false = Ngừng kinh doanh
            $table->boolean('status')
                ->default(true);

            // created_at: thời gian tạo
            // updated_at: thời gian cập nhật gần nhất
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

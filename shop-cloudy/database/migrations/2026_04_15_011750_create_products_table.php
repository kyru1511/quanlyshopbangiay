<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Thuộc loại nào
        $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade'); // Thuộc hãng nào
        $table->string('name'); // Tên giày
        $table->string('slug')->unique();
        $table->decimal('price', 15, 2); // Giá tiền
        $table->string('image'); // Ảnh chính của sản phẩm
        $table->text('description')->nullable(); // Mô tả
        $table->tinyInteger('status')->default(1); // 1: Hiện, 0: Ẩn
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

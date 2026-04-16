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
    Schema::create('brands', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Tên thương hiệu (Nike, Adidas...)
        $table->string('slug')->unique();
        $table->string('logo')->nullable(); // Ảnh logo thương hiệu
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};

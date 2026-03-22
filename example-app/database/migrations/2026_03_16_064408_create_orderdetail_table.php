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
        // Bảng db_orderdetail [cite: 113, 114]
Schema::create('orderdetail', function (Blueprint $table) {
    $table->id();
    $table->unsignedInteger('order_id');
    $table->unsignedInteger('product_id');
    $table->float('price');
    $table->unsignedInteger('qty');
    $table->float('amount');
    // Lưu ý: Bảng này không có timestamps 
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orderdetail');
    }
};

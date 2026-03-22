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
       // Bảng db_order [cite: 111, 112]
Schema::create('order', function (Blueprint $table) {
    $table->id();
    $table->unsignedInteger('user_id');
    $table->string('name', 255);
    $table->string('phone', 255);
    $table->string('email', 255);
    $table->string('address', 255);
    $table->text('note')->nullable();
    $table->unsignedInteger('updated_by')->nullable();
    $table->unsignedTinyInteger('status')->default(2);
    $table->softDeletes('deleted_at');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};

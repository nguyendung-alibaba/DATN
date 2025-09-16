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
    Schema::create('reviews', function (Blueprint $table) {
        $table->id('review_id');
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('product_id');
        $table->unsignedBigInteger('order_id');
        $table->tinyInteger('rating'); // 1-5
        $table->text('comment')->nullable();
        $table->json('images')->nullable(); // lưu dạng JSON danh sách ảnh
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
        $table->timestamps();

        // Khóa ngoại
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('product_id')->references('product_id')->on('san_pham')->onDelete('cascade');
        $table->foreign('order_id')->references('id')->on('don_hang')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};

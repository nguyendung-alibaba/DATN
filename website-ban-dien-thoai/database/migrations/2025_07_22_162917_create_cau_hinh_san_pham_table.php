<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cau_hinh_san_pham', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('man_hinh')->nullable();
            $table->string('camera_sau')->nullable();
            $table->string('camera_truoc')->nullable();
            $table->string('chip')->nullable();
            $table->string('ram')->nullable();
            $table->string('rom')->nullable();
            $table->string('dung_luong_pin')->nullable();
            $table->string('he_dieu_hanh')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('product_id')->on('san_pham')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cau_hinh_san_pham');
    }
};
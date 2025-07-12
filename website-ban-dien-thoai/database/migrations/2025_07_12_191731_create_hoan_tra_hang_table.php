<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHoanTraHangTable extends Migration
{
    public function up()
    {
        Schema::create('hoan_tra_hang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('don_hang_id');
            $table->unsignedBigInteger('user_id');
            $table->text('ly_do')->nullable();
            $table->enum('trang_thai', ['cho_xu_ly', 'dang_tra', 'da_hoan_tra'])->default('cho_xu_ly');
            $table->string('phuong_thuc_hoan')->nullable();
            $table->string('stk_nguoi_nhan')->nullable();
            $table->timestamp('ngay_yeu_cau')->useCurrent();
            $table->timestamp('ngay_hoan_tra')->nullable();
            $table->timestamps();

            $table->foreign('don_hang_id')->references('id')->on('don_hang')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('hoan_tra_hang');
    }
}

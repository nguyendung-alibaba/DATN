<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHinhAnhBillToHoanTraDonHangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hoan_tra_hang', function (Blueprint $table) {
            $table->string('hinh_anh_bill')->nullable()->after('ten_chu_tai_khoan'); // Thêm cột mới
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hoan_tra_hang', function (Blueprint $table) {
            $table->dropColumn('hinh_anh_bill'); // Xóa cột khi rollback
        });
    }
}
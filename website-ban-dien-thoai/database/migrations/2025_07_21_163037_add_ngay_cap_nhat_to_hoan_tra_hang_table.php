<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNgayCapNhatToHoanTraHangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hoan_tra_hang', function (Blueprint $table) {
            // Thêm cột 'ngay_cap_nhat' sau cột 'ten_chu_tai_khoan' hoặc 'hinh_anh_minh_chung' tùy vị trí bạn muốn
            // Tôi giả định bạn muốn nó ở gần các cột ngày tháng khác.
            $table->timestamp('ngay_cap_nhat')->nullable()->after('ngay_yeu_cau');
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
            $table->dropColumn('ngay_cap_nhat');
        });
    }
}
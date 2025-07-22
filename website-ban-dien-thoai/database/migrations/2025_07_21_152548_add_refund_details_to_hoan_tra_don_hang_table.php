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
    Schema::table('hoan_tra_hang', function (Blueprint $table) {
        $table->string('loai_hoan_tien')->after('trang_thai')->nullable(); // ví dụ: 'wallet', 'bank', 'cash'
        $table->string('ten_chu_tai_khoan', 100)->after('stk_nguoi_nhan')->nullable();
        $table->text('hinh_anh_minh_chung')->after('ly_do')->nullable(); // Lưu mảng JSON của đường dẫn
    });
}

public function down()
{
    Schema::table('hoan_tra_hang', function (Blueprint $table) {
        $table->dropColumn(['loai_hoan_tien', 'ten_chu_tai_khoan', 'hinh_anh_minh_chung']);
    });
}
};

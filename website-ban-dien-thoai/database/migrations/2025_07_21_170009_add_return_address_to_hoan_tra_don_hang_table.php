<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReturnAddressToHoanTraDonHangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hoan_tra_hang', function (Blueprint $table) {
            // Thêm các cột cho địa chỉ hoàn tiền
            $table->string('so_nha_hoan_tra')->nullable()->after('hinh_anh_bill'); // hoặc sau cột nào đó phù hợp
            $table->unsignedBigInteger('tinh_id_hoan_tra')->nullable()->after('so_nha_hoan_tra');
            $table->unsignedBigInteger('quan_huyen_id_hoan_tra')->nullable()->after('tinh_id_hoan_tra');
            $table->unsignedBigInteger('phuong_xa_id_hoan_tra')->nullable()->after('quan_huyen_id_hoan_tra');

            // Thêm khóa ngoại nếu bạn có các bảng tinh_thanh, quan_huyen, phuong_xa
            // $table->foreign('tinh_id_hoan_tra')->references('id')->on('tinh_thanh')->onDelete('set null');
            // $table->foreign('quan_huyen_id_hoan_tra')->references('id')->on('quan_huyen')->onDelete('set null');
            // $table->foreign('phuong_xa_id_hoan_tra')->references('id')->on('phuong_xa')->onDelete('set null');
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
            // Xóa khóa ngoại trước khi xóa cột
            // $table->dropForeign(['tinh_id_hoan_tra']);
            // $table->dropForeign(['quan_huyen_id_hoan_tra']);
            // $table->dropForeign(['phuong_xa_id_hoan_tra']);

            $table->dropColumn(['so_nha_hoan_tra', 'tinh_id_hoan_tra', 'quan_huyen_id_hoan_tra', 'phuong_xa_id_hoan_tra']);
        });
    }
}
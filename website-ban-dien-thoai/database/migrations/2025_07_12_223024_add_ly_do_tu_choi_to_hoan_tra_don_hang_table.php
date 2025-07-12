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

            $table->text('ly_do_tu_choi')->nullable()->after('trang_thai');
        });
    }

    public function down()
    {
        Schema::table('hoan_tra_don_hang', function (Blueprint $table) {
            $table->dropColumn('ly_do_tu_choi');
        });
    }
};

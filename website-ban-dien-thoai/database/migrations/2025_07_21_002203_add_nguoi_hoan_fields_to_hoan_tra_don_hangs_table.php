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
            $table->unsignedBigInteger('nguoi_hoan_id')->nullable()->after('user_id');
            $table->foreign('nguoi_hoan_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('hoan_tra_hang', function (Blueprint $table) {
            $table->dropForeign(['nguoi_hoan_id']);
            $table->dropColumn('nguoi_hoan_id');
        });
    }
};

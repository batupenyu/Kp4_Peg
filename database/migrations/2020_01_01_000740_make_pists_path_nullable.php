<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakePistsPathNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pists', function (Blueprint $table) {
            $table->string('path_bukti_pengajuan')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pists', function (Blueprint $table) {
            $table->string('path_bukti_pengajuan')->nullable(false)->change();
        });
    }
}

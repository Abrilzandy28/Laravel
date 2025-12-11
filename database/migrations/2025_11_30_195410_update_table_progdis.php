<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('progdis', function (Blueprint $table) {
    $table->renameColumn('id', 'id_progdi');
});

        DB::statement('ALTER TABLE progdis CHANGE id id_progdi BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
    }

    public function down()
    {
        DB::statement('ALTER TABLE progdis CHANGE id_progdi id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
    }
};


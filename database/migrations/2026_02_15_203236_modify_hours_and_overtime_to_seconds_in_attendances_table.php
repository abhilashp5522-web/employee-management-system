<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert existing hours to seconds before changing type
        \DB::statement("UPDATE attendances SET hours_worked = hours_worked * 3600, overtime = overtime * 3600");

        Schema::table('attendances', function (Blueprint $table) {
            $table->bigInteger('hours_worked')->change();
            $table->bigInteger('overtime')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            //
        });
    }
};

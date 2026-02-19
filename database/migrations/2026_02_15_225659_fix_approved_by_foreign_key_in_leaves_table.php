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
        Schema::table('leaves', function (Blueprint $table) {
            // Check if the foreign key exists before dropping it (good practice, though hard to know the exact name without checking DB)
            // Assuming the standard naming convention based on the error message: leaves_approved_by_foreign
            $table->dropForeign(['approved_by']);

            // Now add the correct foreign key referencing user_id
            $table->foreign('approved_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leaves', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);

            // Reverting to the incorrect one is probably not what we want, but for strict rollback:
            // The previous migration likely didn't specify 'on' table, defaulting to 'leaves' id
            $table->foreign('approved_by')
                ->references('id')
                ->on('leaves')
                ->onDelete('set null');
        });
    }
};

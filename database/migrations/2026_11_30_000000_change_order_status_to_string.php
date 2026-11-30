<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Order statuses include values added after the original enum migration.
     * A string column lets callbacks and fulfillment use pending, completed,
     * failed, and delivered consistently on MySQL and SQLite.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 32)->default('pending')->change();
        });
    }

    public function down(): void
    {
        // Keep the expanded status values intact during rollback.
    }
};

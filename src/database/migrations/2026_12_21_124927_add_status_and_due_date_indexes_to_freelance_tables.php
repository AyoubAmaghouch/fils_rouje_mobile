<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->index(['user_id', 'status']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index(['user_id', 'status', 'due_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status', 'due_at']);
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
        });
    }
};

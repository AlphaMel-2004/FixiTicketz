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
        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('sla_response_due_at')->nullable();
            $table->timestamp('sla_resolution_due_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->boolean('is_overdue')->default(false);
            $table->boolean('is_escalated')->default(false);
            $table->timestamp('scheduled_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'sla_response_due_at',
                'sla_resolution_due_at',
                'resolved_at',
                'is_overdue',
                'is_escalated',
                'scheduled_at',
            ]);
        });
    }
};

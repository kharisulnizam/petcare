<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->foreignId('owner_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('approval_status', 20)->default('approved')->index()->after('owner_id');
            $table->text('adoption_reason')->nullable()->after('vaccination_info');
            $table->text('rejection_reason')->nullable()->after('adoption_reason');
        });
    }

    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropIndex(['approval_status']);
            $table->dropColumn(['owner_id', 'approval_status', 'adoption_reason', 'rejection_reason']);
        });
    }
};
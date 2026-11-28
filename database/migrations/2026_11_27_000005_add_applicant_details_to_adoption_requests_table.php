<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adoption_requests', function (Blueprint $table) {
            $table->string('full_name', 100)->nullable()->after('animal_id');
            $table->string('address', 500)->nullable()->after('phone');
            $table->string('housing_type', 30)->nullable()->after('address');
            $table->text('reason')->nullable()->after('housing_type');
        });
    }

    public function down(): void
    {
        Schema::table('adoption_requests', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'address', 'housing_type', 'reason']);
        });
    }
};
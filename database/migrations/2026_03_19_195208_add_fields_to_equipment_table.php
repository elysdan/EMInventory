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
        Schema::table('equipment', function (Blueprint $table) {
            $table->string('bien_nacional')->nullable()->after('serial_number');
            $table->string('status')->default('Inventario')->after('bien_nacional');
            $table->string('processor')->nullable()->after('status');
            $table->string('ram')->nullable()->after('processor');
            $table->string('hard_drive')->nullable()->after('ram');
            $table->string('mac_address')->nullable()->after('hard_drive');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null')->after('employee_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'bien_nacional',
                'status',
                'processor',
                'ram',
                'hard_drive',
                'mac_address',
                'department_id'
            ]);
        });
    }
};

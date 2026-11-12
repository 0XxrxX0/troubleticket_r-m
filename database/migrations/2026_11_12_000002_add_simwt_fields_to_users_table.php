<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik')->nullable()->unique()->after('id');
            $table->string('username')->nullable()->unique()->after('nik');
            $table->enum('role', ['operator', 'technician', 'admin'])->default('operator')->after('email');
            $table->foreignId('plant_id')->nullable()->after('role')->constrained('plants')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('plant_id')->constrained('departments')->nullOnDelete();
            $table->string('phone')->nullable()->after('department_id');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['plant_id']);
            $table->dropForeign(['department_id']);
            $table->dropColumn(['nik', 'username', 'role', 'plant_id', 'department_id', 'phone', 'is_active']);
        });
    }
};

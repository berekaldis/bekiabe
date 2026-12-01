<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('username', 50)->unique();
                $table->string('full_name')->nullable();
                $table->string('email')->nullable();
                $table->string('password_hash');
                $table->enum('role', ['admin', 'manager', 'staff'])->default('staff');
                $table->enum('department', ['management', 'sales', 'marketing', 'finance', 'supply_chain', 'warehouse'])->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_login')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_visits')) {
            Schema::create('site_visits', function (Blueprint $table) {
                $table->id();
                $table->string('path', 191)->index();
                $table->string('session_hash', 64)->index();
                $table->string('device_type', 20)->default('desktop');
                $table->string('referrer_host', 120)->nullable();
                $table->date('visit_date')->index();
                $table->timestamp('visited_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};

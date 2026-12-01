<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('company_info')) {
            Schema::create('company_info', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description');
                $table->string('established', 10);
                $table->string('location');
                $table->string('phone', 50);
                $table->string('email');
                $table->string('website');
                $table->string('logo')->nullable();
                $table->text('motto')->nullable();
                $table->text('vision')->nullable();
                $table->text('mission')->nullable();
                $table->string('hours')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('company_structure')) {
            Schema::create('company_structure', function (Blueprint $table) {
                $table->id();
                $table->string('position');
                $table->integer('level');
                $table->integer('parent_id')->nullable();
                $table->string('reports_to')->nullable();
                $table->integer('order_index')->default(0);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description');
                $table->string('icon', 100);
                $table->text('features')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description');
                $table->string('category', 100)->index();
                $table->decimal('price', 10, 2)->nullable();
                $table->string('unit', 50)->nullable();
                $table->string('image')->nullable();
                $table->integer('stock_quantity')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('partners')) {
            Schema::create('partners', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description');
                $table->string('logo')->nullable();
                $table->string('website')->nullable();
                $table->string('contact_person')->nullable();
                $table->string('email')->nullable();
                $table->string('phone', 50)->nullable();
                $table->text('address')->nullable();
                $table->enum('type', ['hotel', 'restaurant', 'cafe', 'bakery', 'manufacturer', 'supplier', 'distributor', 'logistics', 'consulting'])->index();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('contact_inquiries')) {
            Schema::create('contact_inquiries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('phone', 50)->nullable();
                $table->string('company')->nullable();
                $table->string('service')->nullable()->index();
                $table->text('message');
                $table->enum('status', ['pending', 'processing', 'completed'])->default('pending')->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number', 50)->unique();
                $table->string('customer_name');
                $table->string('customer_phone', 50)->nullable();
                $table->string('customer_email')->nullable();
                $table->enum('business_type', ['hotel', 'restaurant', 'cafe', 'bakery', 'manufacturer'])->nullable();
                $table->decimal('total_amount', 12, 2);
                $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending')->index();
                $table->enum('payment_status', ['pending', 'paid', 'partial'])->default('pending');
                $table->text('delivery_address')->nullable();
                $table->date('delivery_date')->nullable();
                $table->text('notes')->nullable();
                $table->integer('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products');
                $table->integer('quantity');
                $table->decimal('unit_price', 10, 2);
                $table->decimal('total_price', 10, 2);
            });
        }

        if (!Schema::hasTable('inventory_logs')) {
            Schema::create('inventory_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products');
                $table->integer('quantity_change');
                $table->integer('previous_quantity');
                $table->integer('new_quantity');
                $table->enum('reason', ['sale', 'restock', 'adjustment', 'damage']);
                $table->integer('reference_id')->nullable();
                $table->integer('created_by')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('contact_inquiries');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('products');
        Schema::dropIfExists('services');
        Schema::dropIfExists('company_structure');
        Schema::dropIfExists('company_info');
    }
};

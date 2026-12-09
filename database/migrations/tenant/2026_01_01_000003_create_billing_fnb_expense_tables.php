<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->uuid('client_uuid')->unique();
            $table->string('invoice_code')->unique();
            $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('rental_units')->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('rental_packages')->nullOnDelete();
            $table->enum('billing_type', ['package', 'open_billing'])->default('package');
            $table->enum('payment_mode', ['prepaid', 'postpaid'])->default('postpaid');
            $table->dateTime('prep_started_at')->nullable();
            $table->json('prep_checklist')->nullable();
            $table->string('customer_name')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('scheduled_end_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->dateTime('paused_at')->nullable();
            $table->unsignedInteger('paused_duration_minutes')->default(0);
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->decimal('rental_amount', 12, 2)->default(0);
            $table->decimal('fnb_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->enum('payment_method', ['cash', 'qris', 'transfer'])->nullable();
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('status', ['preparing', 'active', 'paused', 'completed', 'cancelled'])->default('active');
            $table->boolean('is_offline_synced')->default(false);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('session_unit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('rental_sessions')->cascadeOnDelete();
            $table->foreignId('from_unit_id')->constrained('rental_units')->cascadeOnDelete();
            $table->foreignId('to_unit_id')->constrained('rental_units')->cascadeOnDelete();
            $table->dateTime('moved_at');
            $table->decimal('rate_difference', 12, 2)->default(0);
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['food', 'beverage', 'accessory'])->default('food');
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->boolean('track_stock')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('session_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('rental_sessions')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedInteger('qty');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        Schema::create('fnb_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('rental_sessions')->nullOnDelete();
            $table->string('order_code')->unique();
            $table->decimal('total_amount', 12, 2);
            $table->enum('payment_method', ['cash', 'qris', 'transfer', 'bill_to_unit'])->default('cash');
            $table->decimal('paid_amount', 12, 2)->nullable();
            $table->decimal('change_amount', 12, 2)->nullable();
            $table->enum('payment_status', ['unpaid', 'paid'])->default('paid');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('operational_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('category', ['electricity', 'fnb_restock', 'maintenance', 'other'])->default('other');
            $table->enum('funding_source', ['cash_drawer', 'bank'])->default('cash_drawer');
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->timestamps();
        });

        Schema::create('branch_product_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('stock')->default(0);
            $table->timestamps();

            $table->unique(['branch_id', 'product_id']);
        });

        Schema::create('branch_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('transfer_code')->unique();
            $table->foreignId('from_branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('to_branch_id')->constrained('branches')->cascadeOnDelete();
            $table->enum('item_type', ['product', 'console_unit']);
            $table->unsignedBigInteger('item_id');
            $table->unsignedInteger('qty')->default(1);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_transfers');
        Schema::dropIfExists('branch_product_stocks');
        Schema::dropIfExists('operational_expenses');
        Schema::dropIfExists('fnb_orders');
        Schema::dropIfExists('session_items');
        Schema::dropIfExists('products');
        Schema::dropIfExists('session_unit_logs');
        Schema::dropIfExists('rental_sessions');
    }
};

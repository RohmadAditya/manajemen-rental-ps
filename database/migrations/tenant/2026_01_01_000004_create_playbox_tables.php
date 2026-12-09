<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playbox_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('unit_code');
            $table->string('name');
            $table->string('console_type');
            $table->decimal('daily_rate', 12, 2);
            $table->decimal('weekly_rate', 12, 2)->default(0);
            $table->decimal('late_fee_per_hour', 12, 2)->default(0);
            $table->enum('status', ['available', 'booked', 'rented', 'maintenance'])->default('available');
            $table->json('included_accessories')->nullable();
            $table->timestamps();

            $table->unique(['branch_id', 'unit_code']);
        });

        Schema::create('playbox_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('booking_code')->unique();
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
            $table->foreignId('playbox_unit_id')->constrained('playbox_units')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address')->nullable();
            $table->enum('identity_type', ['KTP', 'SIM', 'Pelajar'])->default('KTP');
            $table->string('identity_number');
            $table->string('identity_photo_path')->nullable();
            $table->enum('delivery_type', ['pickup', 'delivery'])->default('pickup');
            $table->text('delivery_address')->nullable();
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->dateTime('rent_start_at');
            $table->dateTime('rent_due_at');
            $table->dateTime('returned_at')->nullable();
            $table->json('checklist_out')->nullable();
            $table->json('checklist_in')->nullable();
            $table->decimal('base_amount', 12, 2)->default(0);
            $table->decimal('late_fee_amount', 12, 2)->default(0);
            $table->decimal('damage_fee_amount', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->enum('payment_method', ['cash', 'qris', 'transfer'])->nullable();
            $table->enum('payment_status', ['unpaid', 'dp', 'paid'])->default('unpaid');
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->enum('status', ['reserved', 'active', 'returned', 'overdue', 'cancelled'])->default('reserved');
            $table->text('condition_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playbox_bookings');
        Schema::dropIfExists('playbox_units');
    }
};

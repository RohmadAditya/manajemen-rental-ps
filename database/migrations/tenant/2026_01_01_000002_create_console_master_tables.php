<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('console_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('hourly_rate', 12, 2);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rental_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('console_categories')->cascadeOnDelete();
            $table->string('unit_code');
            $table->string('name');
            $table->enum('status', ['available', 'preparing', 'occupied', 'maintenance'])->default('available');
            $table->enum('control_type', ['none', 'android_tv_agent', 'windows_pc_agent', 'esp8266_ir', 'esp8266_relay'])->default('none');
            $table->string('device_id')->nullable()->index();
            $table->string('pairing_pin', 6)->nullable();
            $table->dateTime('pairing_expires_at')->nullable();
            $table->string('offline_secret_key')->nullable();
            $table->boolean('is_online')->default(false);
            $table->dateTime('last_seen_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['branch_id', 'unit_code']);
        });

        Schema::create('rental_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('console_categories')->cascadeOnDelete();
            $table->string('name');
            $table->enum('package_type', ['regular', 'night'])->default('regular');
            $table->unsignedInteger('duration_minutes');
            $table->decimal('price', 12, 2);
            $table->time('valid_from_time')->nullable();
            $table->time('valid_until_time')->nullable();
            $table->time('fixed_end_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_packages');
        Schema::dropIfExists('rental_units');
        Schema::dropIfExists('console_categories');
    }
};

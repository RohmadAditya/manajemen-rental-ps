<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('business_name');
            $table->string('owner_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->foreignId('plan_id')->constrained('plans');
            $table->enum('status', ['pending', 'active', 'suspended'])->default('pending');
            $table->boolean('has_cms')->default(false);
            $table->boolean('has_playbox')->default(false);
            $table->dateTime('subscription_ends_at')->nullable();
            $table->dateTime('grace_period_ends_at')->nullable();
            $table->timestamps();
            $table->json('data')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}

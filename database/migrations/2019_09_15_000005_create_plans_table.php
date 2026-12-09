<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->index();
            $table->enum('billing_cycle', ['monthly', 'yearly']);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('max_branches')->nullable();
            $table->unsignedInteger('max_units')->nullable();
            $table->unsignedInteger('max_operators')->nullable();
            $table->boolean('allow_custom_domain')->default(true);
            $table->boolean('allow_tv_control')->default(false);
            $table->boolean('include_addons')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['slug', 'billing_cycle']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};

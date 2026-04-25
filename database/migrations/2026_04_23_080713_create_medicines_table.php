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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->index();
            $table->foreignId('manufacturer_id')->constrained()->index();
            $table->string('name')->index();
            $table->string('generic_name')->index();
            $table->text('description')->nullable();
            $table->enum('dosage_form', ['tablet', 'capsule', 'syrup', 'injection', 'cream', 'drops']);
            $table->string('strength');
            $table->string('pack_size');
            $table->string('sku')->unique()->index();
            $table->string('image')->nullable();
            $table->boolean('requires_prescription')->default(false);
            $table->text('side_effects')->nullable();
            $table->text('usage_instructions')->nullable();
            $table->text('storage_conditions')->nullable();
            $table->enum('status', ['active', 'discontinued', 'banned'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};

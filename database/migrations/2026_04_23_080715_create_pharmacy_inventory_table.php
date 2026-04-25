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
        Schema::create('pharmacy_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained()->index();
            $table->foreignId('medicine_id')->constrained()->index();
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity')->index();
            $table->integer('reorder_level')->default(10);
            $table->date('expiry_date');
            $table->string('batch_number');
            $table->enum('availability_status', ['in_stock', 'out_of_stock', 'low_stock'])->default('in_stock');
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamps();

            $table->unique(['pharmacy_id', 'medicine_id', 'batch_number'], 'inventory_unique_batch');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacy_inventory');
    }
};

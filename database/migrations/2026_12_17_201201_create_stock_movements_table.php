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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 30); // in, out, adjustment_in, adjustment_out
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('before_stock')->default(0);
            $table->unsignedInteger('after_stock')->default(0);
            $table->string('idempotency_key', 100)->nullable()->unique();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['item_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

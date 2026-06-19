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
        Schema::create('sales_reports', function (Blueprint $table) {
            $table->id();

            // UUID untuk identifikasi unik
            $table->uuid('uuid')->unique()->nullable();

            // Relasi
            $table->foreignId('channel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('upload_history_id')->nullable()->constrained('upload_history')->onDelete('set null');

            // Data Order
            $table->string('order_id');
            $table->string('product_name');

            // Data Utama
            $table->integer('quantity')->default(1);
            $table->decimal('price_per_item', 15, 2); // Harga Jual
            $table->decimal('cogs_per_item', 15, 2);  // Modal per barang
            $table->decimal('discount', 15, 2)->default(0); // Potongan harga

            // Calculated fields untuk mempermudah query grafik
            $table->decimal('gross_revenue', 15, 2); // (price * qty) - discount
            $table->decimal('total_cogs', 15, 2);    // cogs * qty
            $table->decimal('profit', 15, 2);        // gross_revenue - total_cogs
            $table->decimal('profit_margin', 5, 2)->nullable(); // (profit / gross_revenue) * 100

            // Additional fields
            $table->date('order_date');

            // Verification fields
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');

            // Notes
            $table->text('notes')->nullable();

            // Soft Delete
            $table->softDeletes();

            // Timestamps
            $table->timestamps();

            // Indexes untuk optimasi query
            $table->index(['order_id', 'channel_id']);
            $table->index('order_date');
            $table->index('is_verified');
            $table->index('deleted_at');
            $table->index('upload_history_id');
            $table->index('created_at');
            $table->index('uuid');

            // Composite index untuk report queries
            $table->index(['channel_id', 'order_date']);
            $table->index(['channel_id', 'is_verified']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_reports');
    }
};

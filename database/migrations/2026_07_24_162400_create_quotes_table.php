<?php
// database/migrations/2026_07_24_000004_create_quotes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('quotes')) {
            Schema::create('quotes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->nullable()->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('supplier_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('product_name');
                $table->decimal('quantity', 15, 2)->default(1);
                $table->string('unit')->default('pcs');
                $table->decimal('unit_price', 15, 2)->nullable();
                $table->decimal('amount', 15, 2);
                $table->string('delivery_time')->nullable();
                $table->string('warranty')->nullable();
                $table->date('valid_until')->nullable();
                $table->enum('status', ['pending', 'received', 'accepted', 'rejected', 'expired', 'negotiating'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('quotes');
    }
};
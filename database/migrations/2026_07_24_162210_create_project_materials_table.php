<?php
// database/migrations/2026_07_24_000001_create_project_materials_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('project_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('category')->nullable();
            $table->decimal('quantity', 15, 2);
            $table->string('unit')->default('pcs');
            $table->decimal('purchased', 15, 2)->default(0);
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->decimal('total_price', 15, 2)->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('status')->default('pending');
            $table->date('ordered_at')->nullable();
            $table->date('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('project_materials');
    }
};
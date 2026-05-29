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
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->enum('category', ['ICT Equipment', 'Furniture', 'School Assets', 'Sports Equipment']);
            $table->integer('quantity')->unsigned()->default(0);
            $table->enum('condition', ['Good', 'Fair', 'Poor', 'Decommissioned'])->default('Good');
            $table->date('acquisition_date')->nullable();
            $table->string('location', 100)->nullable();
            $table->date('decommissioned_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};

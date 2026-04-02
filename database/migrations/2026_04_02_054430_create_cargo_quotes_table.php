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
        Schema::create('cargo_quotes', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 150)->nullable();
            $table->string('contact_name', 100);
            $table->string('phone', 20);
            $table->string('email', 150);
            $table->string('origin');
            $table->string('destination');
            $table->string('cargo_type', 100);
            $table->decimal('cargo_weight', 10, 2); // kg
            $table->decimal('cargo_volume', 10, 2)->nullable(); // cbm
            $table->date('shipment_date');
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargo_quotes');
    }
};

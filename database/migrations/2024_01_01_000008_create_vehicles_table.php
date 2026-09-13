<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('plate_number');
            $table->string('vin')->nullable();          // nr. de identificare (sasiu)
            $table->string('civ_series')->nullable();    // seria CIV
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->string('vehicle_type')->nullable();  // auto / moto / 4x4 / mixt (etichetă liberă)
            $table->string('fuel_type')->nullable();
            $table->string('engine_capacity')->nullable(); // cmc
            $table->timestamps();

            $table->index('plate_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

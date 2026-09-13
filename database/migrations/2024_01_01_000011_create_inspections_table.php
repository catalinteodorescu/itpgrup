<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('insurer_id')->nullable()->constrained()->nullOnDelete();
            $table->date('inspected_at')->nullable();
            $table->date('valid_until')->nullable();
            $table->unsignedInteger('odometer_km')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->boolean('is_paid')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('sitp_code')->nullable();
            $table->string('approval_number')->nullable();
            $table->string('engine_code')->nullable();
            $table->string('engine_serial')->nullable();
            $table->string('color')->nullable();
            $table->string('delegate_name')->nullable();
            $table->string('delegate_address')->nullable();
            $table->string('delegate_id_series')->nullable();
            $table->string('delegate_id_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('valid_until');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};

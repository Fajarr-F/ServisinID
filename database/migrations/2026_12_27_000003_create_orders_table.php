<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('address');
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->text('complaint')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status')->default('pending');
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('estimated_price')->default(0);
            $table->text('damage_report')->nullable();
            $table->string('estimated_duration')->nullable();
            $table->unsignedBigInteger('workshop_estimate_price')->nullable();
            $table->unsignedBigInteger('final_price')->nullable();
            $table->unsignedBigInteger('technician_fee')->nullable();
            $table->unsignedBigInteger('company_fee')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

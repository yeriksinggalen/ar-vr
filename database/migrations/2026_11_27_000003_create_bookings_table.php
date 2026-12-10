<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->string('booking_code')->unique();
            $table->string('visitor_name');
            $table->string('visitor_email');
            $table->string('visitor_phone');
            $table->enum('visitor_type', ['domestik', 'mancanegara'])->default('domestik');
            $table->date('visit_date');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('total_price')->default(0);
            $table->enum('experience_source', ['portal', 'vr_tour', 'ar_preview'])->default('portal');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'confirmed'])->default('confirmed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

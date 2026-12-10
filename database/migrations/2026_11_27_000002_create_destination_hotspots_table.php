<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destination_hotspots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', ['info', 'history', 'ticket', 'photo'])->default('info');
            $table->text('description');
            $table->float('position_x')->default(0);
            $table->float('position_y')->default(1.6);
            $table->float('position_z')->default(-4);
            $table->string('color')->default('#f59e0b');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_hotspots');
    }
};

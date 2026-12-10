<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['alam', 'budaya', 'museum', 'desa_wisata', 'resor']);
            $table->string('category_label');
            $table->string('province');
            $table->string('city');
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('tagline');
            $table->text('description');
            $table->text('history_notes')->nullable();
            $table->string('opening_hours');
            $table->unsignedInteger('ticket_domestic')->default(0);
            $table->unsignedInteger('ticket_foreign')->default(0);
            $table->string('ticket_notes')->nullable();
            $table->decimal('rating', 2, 1)->default(4.8);
            $table->string('unesco_status')->nullable();
            $table->string('official_source')->nullable();
            $table->json('highlights')->nullable();
            $table->string('vr_scene_type')->default('alam');
            $table->string('vr_sky_color')->default('#0f172a');
            $table->string('vr_ground_color')->default('#1e293b');
            $table->string('vr_accent_color')->default('#f59e0b');
            $table->string('ar_model_type')->default('monument');
            $table->string('thumbnail_gradient')->default('from-emerald-600 to-teal-900');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('vr_sessions_count')->default(0);
            $table->unsignedInteger('ar_sessions_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};

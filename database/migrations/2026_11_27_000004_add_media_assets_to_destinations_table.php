<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->string('panorama_image')->nullable()->after('vr_accent_color');
            $table->string('ar_glb_file')->nullable()->after('ar_model_type');
        });
    }

    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn(['panorama_image', 'ar_glb_file']);
        });
    }
};

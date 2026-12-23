<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The redesign: a Projects list for the Work page, and contact numbers that
 * can stay empty until the real numbers are ready. With no number saved, the
 * website hides its call and WhatsApp buttons instead of showing a fake one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('industry');
            $table->string('location')->nullable();
            $table->text('summary')->nullable();
            $table->string('url')->nullable();
            $table->string('image')->nullable();
            $table->string('image_phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('phone')->nullable()->default(null)->change();
            $table->string('whatsapp_number')->nullable()->after('phone');
        });

        // SEO, social media and apps are quoted, so they have no fixed price.
        Schema::table('services', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->nullable()->change();
            $table->string('period')->nullable()->default(null)->change();
        });

        DB::table('site_settings')->where('phone', '+1 202 555 0147')->update(['phone' => null]);
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('whatsapp_number');
        });
    }
};

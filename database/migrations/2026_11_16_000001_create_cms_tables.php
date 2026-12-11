<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 | The FAST WEBS content tables: site settings, one record per page, the
 | homepage lists, services, FAQs and the inquiries sent from the website.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('FAST WEBS');
            $table->string('logo')->nullable();
            $table->string('email')->default('info@fastwebs.us');
            $table->string('notification_email')->default('info@fastwebs.us');
            $table->string('phone')->default('+1 202 555 0147');
            $table->string('whatsapp_message')->nullable();
            $table->text('footer_text')->nullable();
            $table->string('site_url')->default('https://fastwebs.us');
            $table->string('default_og_image')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('hero_title')->nullable();
            $table->string('hero_accent')->nullable();
            $table->boolean('hero_accent_break')->default(false);
            $table->text('hero_lead')->nullable();
            $table->longText('body')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('body_class')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('home_contents', function (Blueprint $table) {
            $table->id();
            $table->json('offer_features')->nullable();
            $table->json('process_steps')->nullable();
            $table->string('founder_name')->nullable();
            $table->string('founder_role')->nullable();
            $table->string('founder_initials', 6)->nullable();
            $table->text('founder_quote')->nullable();
            $table->text('cta_lead')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('i-diamond');
            $table->decimal('price', 10, 2);
            $table->string('price_prefix')->nullable();
            $table->string('period')->default('month');
            $table->string('index_note')->nullable();
            $table->string('tagline')->nullable();
            $table->text('summary')->nullable();
            $table->json('highlights')->nullable();
            $table->string('detail_title')->nullable();
            $table->text('detail_lead')->nullable();
            $table->string('button_label')->default('Book a free call');
            $table->string('inquiry_key')->default('consult');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('page')->index();
            $table->string('anchor')->nullable();
            $table->string('question');
            $table->text('answer');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('form')->default('Website inquiry');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('business')->nullable();
            $table->string('service')->nullable();
            $table->string('best_time')->nullable();
            $table->text('message')->nullable();
            $table->longText('details')->nullable();
            $table->string('cta')->nullable();
            $table->string('page')->nullable();
            $table->string('time_zone')->nullable();
            $table->string('status')->default('new')->index();
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('services');
        Schema::dropIfExists('home_contents');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('site_settings');
    }
};

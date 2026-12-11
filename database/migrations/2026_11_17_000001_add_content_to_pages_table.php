<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 | Each page now keeps all of its section text (headings, accents, intros,
 | labels and lists) in one "content" field, edited on that page's
 | "Page Content" screen in the admin. The homepage lists move in from
 | the old home_contents table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->json('content')->nullable()->after('body');
        });

        if (Schema::hasTable('home_contents')) {
            $home = DB::table('home_contents')->where('id', 1)->first();
            if ($home) {
                $content = [
                    'offer_features' => json_decode($home->offer_features ?? '[]', true) ?: [],
                    'process_steps' => json_decode($home->process_steps ?? '[]', true) ?: [],
                    'founder_name' => $home->founder_name,
                    'founder_role' => $home->founder_role,
                    'founder_initials' => $home->founder_initials,
                    'founder_quote' => $home->founder_quote,
                    'cta_lead' => $home->cta_lead,
                ];
                DB::table('pages')->where('slug', 'home')->update(['content' => json_encode($content)]);
            }
            Schema::drop('home_contents');
        }
    }

    public function down(): void
    {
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

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('content');
        });
    }
};

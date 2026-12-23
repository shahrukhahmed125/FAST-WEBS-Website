<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Fills the CMS with the content of the current FAST WEBS website and
 * creates the admin account.
 *
 * Safe to run again: it only adds what's missing. Pages, services and FAQs
 * that already exist are left exactly as edited in the admin; a page only
 * gains content fields it doesn't have yet.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@mail.com'],
            ['name' => 'admin', 'password' => '123456789', 'email_verified_at' => now()]
        );

        SiteSetting::current();

        $content = $this->data('page-content');

        foreach ($this->data('pages') as $data) {
            $page = Page::firstOrCreate(['slug' => $data['slug']], $data);
            $defaults = $content[$data['slug']] ?? [];
            if ($defaults) {
                // Existing values win; only missing fields are added.
                $page->content = array_merge($defaults, $page->content ?? []);
                $page->save();
            }
        }

        foreach ($this->data('services') as $service) {
            Service::firstOrCreate(['slug' => $service['slug']], $service);
        }

        foreach ($this->data('projects') as $project) {
            Project::firstOrCreate(['name' => $project['name']], $project);
        }

        foreach ($this->data('faqs') as $faq) {
            Faq::firstOrCreate(
                ['page' => $faq['page'], 'question' => $faq['question']],
                $faq + ['is_active' => true]
            );
        }
    }

    private function data(string $name): array
    {
        return json_decode(file_get_contents(database_path("seeders/data/{$name}.json")), true);
    }
}

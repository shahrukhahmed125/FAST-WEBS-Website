<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the redesign's content over the existing records, so a site that was
 * seeded before the redesign gets the new copy. Run it once:
 *
 *     php artisan db:seed --class=ContentRefreshSeeder --force
 *
 * It replaces page text, section content, FAQs, services and projects with
 * the files in database/seeders/data. Inquiries, users and site settings
 * are left alone. Services that are no longer offered are hidden, not deleted.
 */
class ContentRefreshSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $content = $this->data('page-content');

            foreach ($this->data('pages') as $data) {
                $data['content'] = $content[$data['slug']] ?? [];
                Page::updateOrCreate(['slug' => $data['slug']], $data);
            }

            $slugs = [];
            foreach ($this->data('services') as $service) {
                Service::updateOrCreate(['slug' => $service['slug']], $service);
                $slugs[] = $service['slug'];
            }
            Service::whereNotIn('slug', $slugs)->update(['is_active' => false]);

            Faq::query()->delete();
            foreach ($this->data('faqs') as $faq) {
                Faq::create($faq + ['is_active' => true]);
            }

            foreach ($this->data('projects') as $project) {
                Project::updateOrCreate(['name' => $project['name']], $project);
            }
        });
    }

    private function data(string $name): array
    {
        return json_decode(file_get_contents(database_path("seeders/data/{$name}.json")), true);
    }
}

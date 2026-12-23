<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

/**
 * Serves every public page. Each page reads its own record (hero and SEO),
 * plus the FAQs, services or projects it shows.
 */
class PageController extends Controller
{
    public function home(): View
    {
        return $this->render('home', $this->serviceData() + ['projects' => Project::active()->get()]);
    }

    public function work(): View
    {
        return $this->render('work', ['projects' => Project::active()->get()]);
    }

    public function services(): View
    {
        return $this->render('services', $this->serviceData());
    }

    public function pricing(): View
    {
        return $this->render('pricing', $this->serviceData());
    }

    public function show(string $slug): View
    {
        return $this->render($slug);
    }

    public function sitemap(): Response
    {
        $pages = Page::whereNotIn('slug', ['thank-you', 'not-found'])->orderBy('sort_order')->get();

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    private function render(string $slug, array $data = []): View
    {
        return view('pages.' . $slug, $data + [
            'page' => Page::forSlug($slug),
            'faqs' => Faq::forPage($slug)->get(),
        ]);
    }

    private function serviceData(): array
    {
        $services = Service::active()->get();

        return ['services' => $services, 'servicesBySlug' => $services->keyBy('slug')];
    }
}

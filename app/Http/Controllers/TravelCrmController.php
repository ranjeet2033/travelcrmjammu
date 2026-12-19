<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TravelCrmController extends Controller
{
    public function index(): View
    {
        return view('crm.dashboard');
    }

    public function guide(): View
    {
        return view('crm.guide');
    }

    public function screen(string $screen): View
    {
        $slug = $this->normalizeSlug($screen);
        $viewName = 'crm.screens.'.$slug;

        if (! view()->exists($viewName)) {
            throw new NotFoundHttpException;
        }

        return view($viewName);
    }

    public function page(string $page): View|RedirectResponse
    {
        $slug = $this->normalizeSlug($page);

        if ($slug === 'index') {
            return view('crm.dashboard');
        }

        if ($slug === 'guide') {
            return view('crm.guide');
        }

        $legacyFile = resource_path('views/travelcrm/'.$slug.'.html');
        if (! is_file($legacyFile)) {
            throw new NotFoundHttpException;
        }

        $contents = file_get_contents($legacyFile);
        if ($contents !== false && preg_match('/http-equiv="refresh"\s+content="[^"]*url=screens\/([^"]+)"/i', $contents, $matches)) {
            return redirect(url('/screens/'.basename($matches[1])));
        }

        throw new NotFoundHttpException;
    }

    private function normalizeSlug(string $name): string
    {
        $slug = basename($name);

        if (str_ends_with(strtolower($slug), '.html')) {
            $slug = substr($slug, 0, -5);
        }

        if (! preg_match('/^[a-zA-Z0-9_-]+$/', $slug)) {
            throw new NotFoundHttpException;
        }

        return $slug;
    }
}

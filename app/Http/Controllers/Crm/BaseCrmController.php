<?php

namespace App\Http\Controllers\Crm;

use App\Http\Controllers\Controller;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

abstract class BaseCrmController extends Controller
{
    /**
     * Render a CRM Blade screen view, passing optional data to the template.
     */
    protected function renderScreen(string $screen, array $data = []): View
    {
        $slug = $this->normalizeSlug($screen);
        $viewName = 'crm.screens.'.$slug;

        if (! view()->exists($viewName)) {
            throw new NotFoundHttpException;
        }

        return view($viewName, $data);
    }

    /**
     * Safely query an Eloquent table when migrations have been run.
     * Falls back to an empty collection if the database/table is not ready yet.
     */
    protected function safeCollection(string $table, Closure $callback): Collection
    {
        try {
            if (! Schema::hasTable($table)) {
                return collect();
            }

            return $callback();
        } catch (Throwable) {
            return collect();
        }
    }

    protected function normalizeSlug(string $screen): string
    {
        $slug = basename($screen);

        if (str_ends_with(strtolower($slug), '.html')) {
            $slug = substr($slug, 0, -5);
        }

        if (! preg_match('/^[a-zA-Z0-9_-]+$/', $slug)) {
            throw new NotFoundHttpException;
        }

        return $slug;
    }
}

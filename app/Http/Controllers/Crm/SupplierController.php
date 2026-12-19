<?php

namespace App\Http\Controllers\Crm;

use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupplierController extends BaseCrmController
{
    public function tourPackage(Request $request): View
    {
        return $this->categoryView($request, 'tour_package', 'suppliers-tour-package', 'Tour Package Suppliers');
    }

    public function transport(Request $request): View
    {
        return $this->categoryView($request, 'transport', 'suppliers-transport', 'Transport Suppliers');
    }

    public function activity(Request $request): View
    {
        return $this->categoryView($request, 'activity', 'suppliers-activity', 'Activity Suppliers');
    }

    public function hotel(Request $request): View
    {
        return $this->categoryView($request, 'hotel', 'suppliers-hotel', 'Hotel Suppliers');
    }

    public function visa(Request $request): View
    {
        return $this->categoryView($request, 'visa', 'suppliers-visa', 'Visa Suppliers');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:tour_package,transport,activity,hotel,visa'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'gst_number' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Supplier::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'contact_person' => $validated['contact_person'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
            'gst_number' => $validated['gst_number'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Supplier created successfully.');
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:tour_package,transport,activity,hotel,visa'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'gst_number' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $supplier->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'contact_person' => $validated['contact_person'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
            'gst_number' => $validated['gst_number'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return back()->with('success', 'Supplier deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $category = (string) $request->query('category', '');
        $rows = Supplier::query()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('name')
            ->get();

        $filename = ($category ?: 'all').'-suppliers-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Category', 'Contact Person', 'Phone', 'Email', 'City', 'GST Number', 'Status']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->name,
                    $row->category,
                    $row->contact_person ?? '',
                    $row->phone ?? '',
                    $row->email ?? '',
                    $row->city ?? '',
                    $row->gst_number ?? '',
                    $row->is_active ? 'Active' : 'Inactive',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function show(Supplier $supplier): View
    {
        $supplier->load([
            'hotels' => fn ($q) => $q->with('destination')->orderBy('name'),
            'transportServices' => fn ($q) => $q->with('destination')->orderBy('title'),
            'travelActivities' => fn ($q) => $q->with('destination')->orderBy('title'),
            'visas' => fn ($q) => $q->orderBy('country'),
            'bookings' => fn ($q) => $q->with('trip')->latest()->take(15),
            'payments' => fn ($q) => $q->with('trip')->latest()->take(15),
        ]);

        return $this->renderScreen('suppliers-show', [
            'supplier' => $supplier,
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }

    private function categoryView(Request $request, string $category, string $screen, string $title): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $suppliers = $this->safeCollection('suppliers', function () use ($category, $search, $status) {
            $query = Supplier::where('category', $category)->orderBy('name');

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }

            return $query->get();
        });

        return $this->renderScreen($screen, [
            'suppliers' => $suppliers,
            'category' => $category,
            'pageTitle' => $title,
            'search' => $search,
            'status' => $status,
        ]);
    }
}

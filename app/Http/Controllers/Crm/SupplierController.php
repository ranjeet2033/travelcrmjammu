<?php

namespace App\Http\Controllers\Crm;

use App\Models\Supplier;
use Illuminate\Contracts\View\View;

class SupplierController extends BaseCrmController
{
    public function tourPackage(): View
    {
        return $this->renderScreen('suppliers-tour-package', [
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::where('category', 'tour_package')->orderBy('name')->get()),
        ]);
    }

    public function transport(): View
    {
        return $this->renderScreen('suppliers-transport', [
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::where('category', 'transport')->orderBy('name')->get()),
        ]);
    }

    public function activity(): View
    {
        return $this->renderScreen('suppliers-activity', [
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::where('category', 'activity')->orderBy('name')->get()),
        ]);
    }

    public function hotel(): View
    {
        return $this->renderScreen('suppliers-hotel', [
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::where('category', 'hotel')->orderBy('name')->get()),
        ]);
    }

    public function visa(): View
    {
        return $this->renderScreen('suppliers-visa', [
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::where('category', 'visa')->orderBy('name')->get()),
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}

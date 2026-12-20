<?php

namespace App\Http\Controllers\Crm;

use App\Models\CabType;
use App\Models\Currency;
use App\Models\Destination;
use App\Models\DocumentType;
use App\Models\Organization;
use App\Models\OrganizationItem;
use App\Models\Tag;
use App\Models\TaxType;
use App\Models\Team;
use App\Models\Template;
use App\Models\Trip;
use App\Models\TripSource;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class OrganizationController extends BaseCrmController
{
    private function currentOrganization(): ?Organization
    {
        return $this->safeCollection('organizations', fn () => Organization::query()->take(1)->get())->first();
    }

    private function moduleItems(string $module, string $search = ''): Collection
    {
        return $this->safeCollection('organization_items', function () use ($module, $search) {
            $query = OrganizationItem::where('module', $module)->orderBy('title');
            if ($search !== '') {
                $query->where(fn ($sub) => $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%"));
            }

            return $query->get();
        });
    }

    public function index(Request $request): View
    {
        return $this->destinations($request, 'org');
    }

    public function settings(): View
    {
        return redirect()->route('crm.settings.profile') instanceof RedirectResponse
            ? view('crm.screens.settings')
            : view('crm.screens.settings');
    }

    public function appearance(): View
    {
        return $this->renderScreen('settings-apperance');
    }

    private function uploadBrandMediaFile(Request $request, string $inputName): ?string
    {
        if (! $request->hasFile($inputName)) {
            return null;
        }

        $file = $request->file($inputName);
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $dir = public_path('uploads/brands');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'brand-'.uniqid('', true).'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/brands/'.$filename;
    }

    private function ensureDefaultBrands(): void
    {
        if (! Schema::hasTable('organization_items')) {
            return;
        }

        if (OrganizationItem::where('module', 'brands')->exists()) {
            return;
        }

        $defaults = [
            [
                'short_name' => 'Shiva Travel Agency',
                'official_name' => 'Shiva Travel Agency',
                'color_theme' => 'pink',
                'destinations' => null,
                'support_phone' => null,
                'auto_lock_days' => null,
                'prefix_code' => null,
                'min_markup' => null,
                'sembark_branding' => 'enabled',
            ],
            [
                'short_name' => 'Random Travel Company',
                'official_name' => 'Random Travel Company',
                'color_theme' => 'pink',
                'destinations' => 'Kerla -.',
                'support_phone' => null,
                'auto_lock_days' => null,
                'prefix_code' => null,
                'min_markup' => null,
                'sembark_branding' => 'enabled',
            ],
            [
                'short_name' => 'ABC Travel Company',
                'official_name' => 'ABC Travel Company',
                'color_theme' => 'fuchsia',
                'destinations' => 'Flight',
                'support_phone' => '+91-8870008890',
                'auto_lock_days' => null,
                'prefix_code' => 'ABC-',
                'min_markup' => null,
                'sembark_branding' => 'enabled',
            ],
        ];

        foreach ($defaults as $brand) {
            OrganizationItem::create([
                'module' => 'brands',
                'title' => $brand['short_name'],
                'code' => strtoupper(trim((string) ($brand['prefix_code'] ?? ''))),
                'description' => $brand['official_name'],
                'meta' => $brand,
                'created_by' => 'Company Admin',
            ]);
        }

        if (! OrganizationItem::where('module', 'brand-contact-addresses')->exists()) {
            OrganizationItem::create([
                'module' => 'brand-contact-addresses',
                'title' => 'HQs',
                'code' => 'default',
                'description' => 'Best DMC Software Across the World, Practical | Efficient | Trusted, Jaipur, Rajasthan, IN - 302021',
                'meta' => [
                    'brand_key' => 'default',
                    'phone' => '+91-1234567890',
                    'email' => 'test@test.com',
                    'destinations' => '-',
                    'is_primary' => true,
                ],
                'created_by' => 'Company Admin',
            ]);
        }

        if (! OrganizationItem::where('module', 'brand-billing-addresses')->exists()) {
            OrganizationItem::create([
                'module' => 'brand-billing-addresses',
                'title' => 'HQs - v2',
                'code' => 'default',
                'description' => 'Best DMC Software Across the World, Practical | Efficient | Trusted, Jaipur, Rajasthan, IN - 302021',
                'meta' => [
                    'brand_key' => 'default',
                    'phone' => '+91-1234567890',
                    'email' => 'test@test.com',
                    'billing_details' => 'PAN : ABCDE1234A | GST : 00AAAAA1111A1Z1',
                    'destinations' => '-',
                    'is_primary' => true,
                ],
                'created_by' => 'Company Admin',
            ]);
        }
    }

    public function profile(Request $request): View
    {
        $this->ensureDefaultBrands();
        $org = $this->currentOrganization();
        $brands = $this->moduleItems('brands');

        $selectedBrandId = (string) $request->query('brand', 'default');
        $activeBrand = ($selectedBrandId !== '' && $selectedBrandId !== 'default')
            ? $brands->firstWhere('id', (int) $selectedBrandId)
            : null;

        $brandKey = $activeBrand ? (string) $activeBrand->id : 'default';

        $contactAddresses = $this->moduleItems('brand-contact-addresses')
            ->filter(fn ($i) => ($i->meta['brand_key'] ?? 'default') === $brandKey)
            ->values();

        $billingAddresses = $this->moduleItems('brand-billing-addresses')
            ->filter(fn ($i) => ($i->meta['brand_key'] ?? 'default') === $brandKey)
            ->values();

        $bankAccounts = $this->moduleItems('brand-bank-accounts')
            ->filter(fn ($i) => ($i->meta['brand_key'] ?? 'default') === $brandKey)
            ->values();

        return $this->renderScreen('org-profile', [
            'organization' => $org,
            'brands' => $brands,
            'activeBrand' => $activeBrand,
            'brandKey' => $brandKey,
            'contactAddresses' => $contactAddresses,
            'billingAddresses' => $billingAddresses,
            'bankAccounts' => $bankAccounts,
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
        ]);
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'short_name' => ['required', 'string', 'max:120'],
            'official_name' => ['required', 'string', 'max:255'],
            'color_theme' => ['nullable', 'string', 'max:40'],
            'destinations' => ['nullable', 'string', 'max:500'],
            'destinations_list' => ['nullable', 'array'],
            'destinations_list.*' => ['string', 'max:120'],
            'phone_code' => ['nullable', 'string', 'max:20'],
            'support_phone' => ['nullable', 'string', 'max:40'],
            'extra_phones' => ['nullable', 'array'],
            'extra_phones.*' => ['nullable', 'string', 'max:40'],
            'helpline_remarks' => ['nullable', 'string', 'max:255'],
            'auto_lock_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'prefix_code' => ['nullable', 'string', 'max:30'],
            'min_markup' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sembark_branding' => ['nullable', 'in:enabled,disabled'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:1024'],
        ]);

        $phones = [];
        if (trim((string) ($validated['support_phone'] ?? '')) !== '') {
            $phones[] = trim(($validated['phone_code'] ?? '91-IN').' '.$validated['support_phone']);
        }
        foreach ($validated['extra_phones'] ?? [] as $extra) {
            if (trim((string) $extra) !== '') {
                $phones[] = trim((string) $extra);
            }
        }
        $phone = $phones !== [] ? implode(', ', $phones) : null;

        $destList = array_values(array_filter(array_map('trim', $validated['destinations_list'] ?? [])));
        $destinationsText = $destList !== []
            ? implode(', ', $destList)
            : (trim((string) ($validated['destinations'] ?? '')) ?: null);

        $logoPath = $this->uploadBrandMediaFile($request, 'logo');
        $meta = [
            'short_name' => $validated['short_name'],
            'official_name' => $validated['official_name'],
            'color_theme' => ($validated['color_theme'] ?? null) ?: 'teal',
            'destinations' => $destinationsText,
            'support_phone' => $phone,
            'helpline_remarks' => $validated['helpline_remarks'] ?? null,
            'auto_lock_days' => $validated['auto_lock_days'] ?? null,
            'prefix_code' => $validated['prefix_code'] ?? null,
            'min_markup' => $validated['min_markup'] ?? null,
            'sembark_branding' => $validated['sembark_branding'] ?? 'enabled',
        ];

        if ($logoPath !== null) {
            $meta['logo'] = [
                'path' => $logoPath,
                'uploaded_by' => $request->user()?->name ?? 'Company Admin',
                'uploaded_at' => now()->format('d M, Y'),
            ];
        }

        $brand = null;
        if (Schema::hasTable('organization_items')) {
            $brand = OrganizationItem::create([
                'module' => 'brands',
                'title' => $validated['short_name'],
                'code' => strtoupper(trim((string) ($validated['prefix_code'] ?? ''))),
                'description' => $validated['official_name'],
                'meta' => $meta,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.profile', $brand ? ['brand' => $brand->id] : [])
            ->with('status', 'Brand created successfully.');
    }

    public function updateBrand(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_key' => ['required', 'string', 'max:40'],
            'short_name' => ['required', 'string', 'max:120'],
            'official_name' => ['required', 'string', 'max:255'],
            'color_theme' => ['nullable', 'string', 'max:40'],
            'destinations' => ['nullable', 'string', 'max:1000'],
            'support_phone' => ['nullable', 'string', 'max:80'],
            'helpline_remarks' => ['nullable', 'string', 'max:255'],
            'auto_lock_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'prefix_code' => ['nullable', 'string', 'max:30'],
            'min_markup' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sembark_branding' => ['nullable', 'in:enabled,disabled'],
        ]);

        $brandKey = $validated['brand_key'];
        $brandMeta = [
            'short_name' => $validated['short_name'],
            'official_name' => $validated['official_name'],
            'color_theme' => ($validated['color_theme'] ?? null) ?: 'teal',
            'destinations' => $validated['destinations'] ?? null,
            'support_phone' => $validated['support_phone'] ?? null,
            'helpline_remarks' => $validated['helpline_remarks'] ?? null,
            'auto_lock_days' => $validated['auto_lock_days'] ?? null,
            'prefix_code' => $validated['prefix_code'] ?? null,
            'min_markup' => $validated['min_markup'] ?? null,
            'sembark_branding' => $validated['sembark_branding'] ?? 'enabled',
        ];

        if ($brandKey === 'default') {
            if (Schema::hasTable('organizations')) {
                $org = Organization::first() ?? Organization::create(['name' => $validated['short_name']]);
                $settings = is_array($org->settings) ? $org->settings : [];
                $existingProfile = is_array($settings['brand_profile'] ?? null) ? $settings['brand_profile'] : [];
                $settings['brand_profile'] = array_merge($existingProfile, $brandMeta);
                $org->update([
                    'name' => $validated['short_name'],
                    'legal_name' => $validated['official_name'],
                    'phone' => $validated['support_phone'] ?? $org->phone,
                    'settings' => $settings,
                ]);
            }

            return redirect()->route('crm.organization.profile')
                ->with('status', 'Brand details updated successfully.');
        }

        if (Schema::hasTable('organization_items')) {
            $brand = OrganizationItem::where('module', 'brands')->findOrFail((int) $brandKey);
            $existingMeta = is_array($brand->meta) ? $brand->meta : [];
            $brand->update([
                'title' => $validated['short_name'],
                'code' => strtoupper(trim((string) ($validated['prefix_code'] ?? ''))),
                'description' => $validated['official_name'],
                'meta' => array_merge($existingMeta, $brandMeta),
            ]);
        }

        return redirect()->route('crm.organization.profile', ['brand' => $brandKey])
            ->with('status', 'Brand details updated successfully.');
    }

    public function updateBrandMedia(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_key' => ['required', 'string', 'max:40'],
            'media_slot' => ['required', 'in:logo,header_banner,footer_banner,header_banner_non_branded,footer_banner_non_branded'],
            'media_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'remove_media' => ['nullable', 'boolean'],
        ]);

        $brandKey = $validated['brand_key'];
        $slot = $validated['media_slot'];
        $remove = $request->boolean('remove_media');
        $uploadedPath = $remove ? null : $this->uploadBrandMediaFile($request, 'media_file');

        $slotPayload = $uploadedPath !== null ? [
            'path' => $uploadedPath,
            'uploaded_by' => $request->user()?->name ?? 'Company Admin',
            'uploaded_at' => now()->format('d M, Y'),
        ] : null;

        if ($brandKey === 'default') {
            if (Schema::hasTable('organizations')) {
                $org = Organization::first() ?? Organization::create(['name' => 'Sembark']);
                $settings = is_array($org->settings) ? $org->settings : [];
                $profile = is_array($settings['brand_profile'] ?? null) ? $settings['brand_profile'] : [];
                if ($remove) {
                    unset($profile[$slot]);
                } elseif ($slotPayload !== null) {
                    $profile[$slot] = $slotPayload;
                }
                $settings['brand_profile'] = $profile;
                $org->update(['settings' => $settings]);
            }

            return redirect()->route('crm.organization.profile')
                ->with('status', $remove ? 'Image removed.' : 'Image updated successfully.');
        }

        if (Schema::hasTable('organization_items')) {
            $brand = OrganizationItem::where('module', 'brands')->findOrFail((int) $brandKey);
            $meta = is_array($brand->meta) ? $brand->meta : [];
            if ($remove) {
                unset($meta[$slot]);
            } elseif ($slotPayload !== null) {
                $meta[$slot] = $slotPayload;
            }
            $brand->update(['meta' => $meta]);
        }

        return redirect()->route('crm.organization.profile', ['brand' => $brandKey])
            ->with('status', $remove ? 'Image removed.' : 'Image updated successfully.');
    }

    public function storeBrandSubItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sub_module' => ['required', 'in:brand-contact-addresses,brand-billing-addresses,brand-bank-accounts'],
            'brand_key' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'billing_details' => ['nullable', 'string', 'max:500'],
            'destinations' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => $validated['sub_module'],
                'title' => $validated['title'],
                'code' => $validated['brand_key'],
                'description' => $validated['description'] ?? null,
                'meta' => [
                    'brand_key' => $validated['brand_key'],
                    'phone' => $validated['phone'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'billing_details' => $validated['billing_details'] ?? null,
                    'destinations' => $validated['destinations'] ?? null,
                    'is_primary' => $request->boolean('is_primary'),
                ],
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        $params = $validated['brand_key'] !== 'default' ? ['brand' => $validated['brand_key']] : [];

        return redirect()->route('crm.organization.profile', $params)
            ->with('status', 'Details added successfully.');
    }

    public function updateBrandSubItem(Request $request, OrganizationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'brand_key' => ['required', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'billing_details' => ['nullable', 'string', 'max:500'],
            'destinations' => ['nullable', 'string', 'max:255'],
            'is_primary' => ['nullable', 'boolean'],
        ]);

        $meta = is_array($item->meta) ? $item->meta : [];
        $item->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'meta' => array_merge($meta, [
                'brand_key' => $validated['brand_key'],
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'billing_details' => $validated['billing_details'] ?? null,
                'destinations' => $validated['destinations'] ?? null,
                'is_primary' => $request->boolean('is_primary'),
            ]),
        ]);

        $params = $validated['brand_key'] !== 'default' ? ['brand' => $validated['brand_key']] : [];

        return redirect()->route('crm.organization.profile', $params)
            ->with('status', 'Details updated successfully.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'legal_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'timezone' => ['nullable', 'string', 'max:100'],
            'default_currency' => ['nullable', 'string', 'max:10'],
        ]);

        if (Schema::hasTable('organizations')) {
            $org = Organization::first();
            if ($org) {
                $org->update($validated);
            } else {
                Organization::create($validated);
            }
        }

        return back()->with('status', 'Organization profile saved.');
    }

    public function users(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $users = $this->safeCollection('users', function () use ($q) {
            $query = User::orderBy('name');
            if ($q !== '') {
                $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
            }

            return $query->get();
        });

        return $this->renderScreen('org-users', [
            'organization' => $this->currentOrganization(),
            'users' => $users,
            'search' => $q,
        ]);
    }

    public function createUser(): View
    {
        return $this->renderScreen('org-users-new');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
            'phone_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:40'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'max:60'],
            'only_assigned_sources' => ['nullable', 'boolean'],
        ]);

        $roles = array_values(array_filter($validated['roles'] ?? []));
        $roleText = $roles !== [] ? implode(', ', $roles) : 'Admin';
        $fullPhone = trim((string) ($validated['phone'] ?? '')) !== ''
            ? trim(($validated['phone_code'] ?? '91-IN').' '.$validated['phone'])
            : null;

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make(($validated['password'] ?? '') !== '' ? $validated['password'] : 'Welcome@123'),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = $roleText;
            $payload['phone'] = $fullPhone;
            $payload['only_assigned_sources'] = $request->boolean('only_assigned_sources');
        }

        User::create($payload);

        return redirect()->route('crm.organization.users')
            ->with('status', 'Invitation sent and member added to organization.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->withErrors(['user' => 'You cannot delete your own active account.']);
        }

        $user->delete();

        return back()->with('status', 'User removed.');
    }

    public function teams(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $teams = $this->safeCollection('teams', function () use ($q) {
            $query = Team::orderBy('name');
            if ($q !== '') {
                $query->where('name', 'like', "%{$q}%");
            }

            return $query->get();
        });

        return $this->renderScreen('org-teams', [
            'organization' => $this->currentOrganization(),
            'teams' => $teams,
            'search' => $q,
        ]);
    }

    public function createTeam(): View
    {
        $users = $this->safeCollection('users', fn () => User::orderBy('name')->get(['id', 'name', 'email', 'role']));
        $destinations = $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name']));

        return $this->renderScreen('org-teams-new', [
            'organization' => $this->currentOrganization(),
            'users' => $users,
            'destinations' => $destinations,
        ]);
    }

    public function storeTeam(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer'],
            'managers' => ['nullable', 'array'],
            'managers.*' => ['integer'],
            'destinations' => ['nullable', 'array'],
            'destinations.*' => ['string', 'max:255'],
        ]);

        if (Schema::hasTable('teams')) {
            $orgId = Schema::hasTable('organizations') ? Organization::query()->value('id') : null;
            $payload = [
                'organization_id' => $orgId,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ];

            if (Schema::hasColumn('teams', 'members')) {
                $payload['members'] = array_values(array_unique(array_map('intval', $validated['members'] ?? [])));
            }
            if (Schema::hasColumn('teams', 'managers')) {
                $payload['managers'] = array_values(array_unique(array_map('intval', $validated['managers'] ?? [])));
            }
            if (Schema::hasColumn('teams', 'destinations')) {
                $payload['destinations'] = array_values(array_unique(array_filter(array_map('trim', $validated['destinations'] ?? []))));
            }

            Team::create($payload);
        }

        return redirect()->route('crm.organization.teams')->with('status', 'Team created.');
    }

    public function destroyTeam(Team $team): RedirectResponse
    {
        $team->delete();

        return back()->with('status', 'Team removed.');
    }

    public function destinations(Request $request, string $view = 'org-trip-destinations'): View
    {
        $q = trim((string) $request->query('q', ''));
        $destinations = $this->safeCollection('destinations', function () use ($q) {
            $query = Destination::orderBy('name');
            if ($q !== '') {
                $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('region', 'like', "%{$q}%"));
            }

            return $query->get();
        });

        $currencies = $this->safeCollection('currencies', fn () => Currency::orderBy('code')->pluck('code')->all());
        if ($currencies === []) {
            $currencies = ['INR', 'USD', 'EUR', 'AED', 'GBP', 'SGD', 'THB'];
        }

        return $this->renderScreen($view, [
            'organization' => $this->currentOrganization(),
            'destinations' => $destinations,
            'currencies' => $currencies,
            'search' => $q,
        ]);
    }

    public function createDestination(): View
    {
        $currencies = $this->safeCollection('currencies', fn () => Currency::orderBy('code')->get())
            ->pluck('code')
            ->all();

        if ($currencies === []) {
            $currencies = ['INR', 'USD', 'EUR', 'AED', 'GBP', 'SGD', 'THB'];
        }

        return $this->renderScreen('org-trip-destinations-new', [
            'currencies' => $currencies,
        ]);
    }

    public function storeDestination(Request $request): RedirectResponse
    {
        if ($request->has('destinations')) {
            $validated = $request->validate(
                [
                    'destinations' => ['required', 'array', 'min:1'],
                    'destinations.*.name' => ['required', 'string', 'max:255'],
                    'destinations.*.short_name' => ['nullable', 'string', 'max:30'],
                    'destinations.*.currency' => ['nullable', 'string', 'max:10'],
                ],
                [
                    'destinations.*.name.required' => 'Please provide a name for the destination',
                ]
            );

            $count = 0;
            if (Schema::hasTable('destinations')) {
                foreach ($validated['destinations'] as $row) {
                    $name = trim($row['name']);
                    $short = trim((string) ($row['short_name'] ?? ''));
                    Destination::create([
                        'name' => $name,
                        'short_name' => $short !== '' ? strtoupper($short) : strtoupper(substr(preg_replace('/\s+/', '', $name) ?? $name, 0, 6)),
                        'currency' => strtoupper(trim((string) ($row['currency'] ?? 'INR'))) ?: 'INR',
                        'country' => 'India',
                    ]);
                    $count++;
                }
            }

            return redirect()->route('crm.organization.destinations')
                ->with('status', $count === 1 ? 'Destination added.' : "{$count} destinations added.");
        }

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'short_name' => ['nullable', 'string', 'max:30'],
                'currency' => ['nullable', 'string', 'max:10'],
                'region' => ['nullable', 'string', 'max:255'],
                'country' => ['nullable', 'string', 'max:255'],
            ],
            [
                'name.required' => 'Please provide a name for the destination',
            ]
        );

        if (Schema::hasTable('destinations')) {
            $short = trim((string) ($validated['short_name'] ?? ''));
            Destination::create([
                'name' => $validated['name'],
                'short_name' => $short !== '' ? strtoupper($short) : strtoupper(substr($validated['name'], 0, 6)),
                'currency' => strtoupper(trim((string) ($validated['currency'] ?? 'INR'))) ?: 'INR',
                'region' => $validated['region'] ?? null,
                'country' => ($validated['country'] ?? null) ?: 'India',
            ]);
        }

        return redirect()->route('crm.organization.destinations')->with('status', 'Destination added.');
    }

    public function showDestination(Destination $destination): View
    {
        $currencies = $this->safeCollection('currencies', fn () => Currency::orderBy('code')->pluck('code')->all());
        if ($currencies === []) {
            $currencies = ['INR', 'USD', 'EUR', 'AED', 'GBP', 'SGD', 'THB'];
        }

        return $this->renderScreen('org-trip-destinations-show', [
            'organization' => $this->currentOrganization(),
            'destination' => $destination,
            'tripsCount' => Schema::hasTable('trips') ? $destination->trips()->count() : 0,
            'currencies' => $currencies,
        ]);
    }

    public function updateDestination(Request $request, Destination $destination): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'currency' => ['nullable', 'string', 'max:10'],
            'child_age_min' => ['nullable', 'integer', 'min:0', 'max:25'],
            'child_age_max' => ['nullable', 'integer', 'min:0', 'max:25'],
            'checkin_time' => ['nullable', 'string', 'max:30'],
            'checkout_time' => ['nullable', 'string', 'max:30'],
            'contact_numbers' => ['nullable', 'string', 'max:255'],
        ]);

        $short = trim((string) ($validated['short_name'] ?? ''));
        $payload = [
            'name' => $validated['name'],
            'short_name' => $short !== '' ? strtoupper($short) : $destination->short_name,
            'currency' => strtoupper(trim((string) ($validated['currency'] ?? $destination->currency ?? 'INR'))) ?: 'INR',
        ];

        if (Schema::hasColumn('destinations', 'description')) {
            $payload['description'] = $validated['description'] ?? null;
            $payload['child_age_min'] = $validated['child_age_min'] ?? ($destination->child_age_min ?? 6);
            $payload['child_age_max'] = $validated['child_age_max'] ?? ($destination->child_age_max ?? 18);
            $payload['checkin_time'] = ($validated['checkin_time'] ?? null) ?: ($destination->checkin_time ?? '12:00 PM');
            $payload['checkout_time'] = ($validated['checkout_time'] ?? null) ?: ($destination->checkout_time ?? '11:00 AM');
            $payload['contact_numbers'] = $validated['contact_numbers'] ?? $destination->contact_numbers;
        }

        $destination->update($payload);

        return back()->with('status', 'Destination details updated.');
    }

    public function updateDestinationMedia(Request $request, Destination $destination): RedirectResponse
    {
        $validated = $request->validate([
            'slot' => ['required', 'in:branding_image,non_branding_image,review_image,overlay_only'],
            'image_type' => ['nullable', 'string', 'max:60'],
            'overlay' => ['nullable', 'string', 'max:60'],
            'media_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'remove_media' => ['nullable', 'boolean'],
        ]);

        $meta = is_array($destination->meta) ? $destination->meta : [];
        $slot = $validated['slot'];

        if ($validated['image_type'] ?? null) {
            $meta['image_type'] = $validated['image_type'];
        }
        if ($validated['overlay'] ?? null) {
            $meta['overlay'] = $validated['overlay'];
        }

        if ($slot !== 'overlay_only') {
            if ($request->boolean('remove_media')) {
                unset($meta[$slot]);
            } elseif ($request->hasFile('media_file')) {
                $file = $request->file('media_file');
                if ($file && $file->isValid()) {
                    $dir = public_path('uploads/destinations');
                    if (! is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                    $filename = 'dest-'.$destination->id.'-'.uniqid('', true).'.'.$ext;
                    $file->move($dir, $filename);
                    $meta[$slot] = [
                        'path' => 'uploads/destinations/'.$filename,
                        'uploaded_by' => $request->user()?->name ?? 'Company Admin',
                        'uploaded_at' => now()->format('d M, Y'),
                    ];
                }
            }
        }

        if (Schema::hasColumn('destinations', 'meta')) {
            $destination->update(['meta' => $meta]);
        }

        return back()->with('status', 'Destination media updated.');
    }

    public function storeDestinationBank(Request $request, Destination $destination): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:150'],
            'account_details' => ['required', 'string', 'max:500'],
        ]);

        $meta = is_array($destination->meta) ? $destination->meta : [];
        $banks = is_array($meta['bank_accounts'] ?? null) ? $meta['bank_accounts'] : [];
        $banks[] = [
            'bank_name' => $validated['bank_name'],
            'account_details' => $validated['account_details'],
        ];
        $meta['bank_accounts'] = $banks;

        if (Schema::hasColumn('destinations', 'meta')) {
            $destination->update(['meta' => $meta]);
        }

        return back()->with('status', 'Bank account linked to destination.');
    }

    public function destroyDestinationBank(Destination $destination, int $index): RedirectResponse
    {
        $meta = is_array($destination->meta) ? $destination->meta : [];
        $banks = is_array($meta['bank_accounts'] ?? null) ? $meta['bank_accounts'] : [];
        unset($banks[$index]);
        $meta['bank_accounts'] = array_values($banks);

        if (Schema::hasColumn('destinations', 'meta')) {
            $destination->update(['meta' => $meta]);
        }

        return back()->with('status', 'Bank account removed from destination.');
    }

    public function destroyDestination(Destination $destination): RedirectResponse
    {
        $destination->delete();

        return back()->with('status', 'Destination removed.');
    }

    public function tripSources(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $sources = $this->safeCollection('trip_sources', function () use ($q) {
            $query = TripSource::orderBy('name');
            if ($q !== '') {
                $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('short_name', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%")
                    ->orWhere('contact_name', 'like', "%{$q}%"));
            }

            return $query->get();
        });

        $teams = $this->safeCollection('teams', fn () => Team::orderBy('name')->get());

        return $this->renderScreen('org-trip-sources', [
            'organization' => $this->currentOrganization(),
            'sources' => $sources,
            'teams' => $teams,
            'search' => $q,
        ]);
    }

    public function createTripSource(): View
    {
        return $this->renderScreen('org-trip-sources-new', [
            'teams' => $this->safeCollection('teams', fn () => Team::orderBy('name')->get()),
            'tags' => $this->safeCollection('tags', fn () => Tag::orderBy('name')->get()),
        ]);
    }

    public function storeTripSource(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'source_type' => ['nullable', 'in:b2b,direct'],
            'short_name' => ['nullable', 'string', 'max:50'],
            'channel' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'string', 'max:500'],
            'teams' => ['nullable', 'array'],
            'teams.*' => ['string', 'max:120'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone_code' => ['nullable', 'string', 'max:20'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'pin_code' => ['nullable', 'string', 'max:30'],
            'street_address' => ['nullable', 'string', 'max:255'],
            'locality' => ['nullable', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'billing_name' => ['nullable', 'string', 'max:255'],
            'billing_details' => ['nullable', 'string', 'max:2000'],
        ]);

        if (Schema::hasTable('trip_sources')) {
            $tagList = collect(explode(',', (string) ($validated['tags'] ?? '')))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->values()
                ->all();

            $sourceType = $validated['source_type'] ?? 'b2b';
            $shortName = trim((string) ($validated['short_name'] ?? ''));

            TripSource::create([
                'name' => $validated['name'],
                'source_type' => $sourceType,
                'short_name' => $shortName !== '' ? strtoupper($shortName) : strtoupper(substr(preg_replace('/\s+/', '', $validated['name']) ?? $validated['name'], 0, 6)),
                'channel' => $validated['channel'] ?? ($sourceType === 'b2b' ? 'B2B Agent' : 'Direct'),
                'tags' => $tagList,
                'teams' => array_values($validated['teams'] ?? []),
                'contact_name' => $validated['contact_name'] ?? null,
                'contact_email' => $validated['contact_email'] ?? null,
                'phone_code' => $validated['phone_code'] ?? '91-IN',
                'contact_phone' => $validated['contact_phone'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'country' => $validated['country'] ?? null,
                'pin_code' => $validated['pin_code'] ?? null,
                'street_address' => $validated['street_address'] ?? null,
                'locality' => $validated['locality'] ?? null,
                'landmark' => $validated['landmark'] ?? null,
                'billing_name' => $validated['billing_name'] ?? null,
                'billing_details' => $validated['billing_details'] ?? null,
            ]);
        }

        return redirect()->route('crm.organization.trip-sources')->with('status', 'Trip source added.');
    }

    public function updateTripSource(Request $request, TripSource $tripSource): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'source_type' => ['required', 'in:b2b,direct'],
            'short_name' => ['nullable', 'string', 'max:50'],
            'teams' => ['nullable', 'array'],
            'teams.*' => ['string', 'max:120'],
        ]);

        $shortName = trim((string) ($validated['short_name'] ?? ''));

        $tripSource->update([
            'name' => $validated['name'],
            'source_type' => $validated['source_type'],
            'short_name' => $shortName !== '' ? strtoupper($shortName) : $tripSource->short_name,
            'channel' => $validated['source_type'] === 'b2b' ? 'B2B Agent' : 'Direct',
            'teams' => array_values($validated['teams'] ?? []),
        ]);

        return back()->with('status', 'Trip source updated.');
    }

    public function tripSourceTags(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tags = $this->safeCollection('tags', function () use ($q) {
            $query = Tag::orderBy('name');
            if ($q !== '') {
                $query->where('name', 'like', "%{$q}%");
            }

            return $query->get();
        });

        $allSources = $this->safeCollection('trip_sources', fn () => TripSource::all());
        $counts = [];
        foreach ($allSources as $source) {
            foreach (($source->tags ?? []) as $tagName) {
                $counts[$tagName] = ($counts[$tagName] ?? 0) + 1;
            }
        }

        return $this->renderScreen('org-trip-sources-tags', [
            'tags' => $tags,
            'sourceCounts' => $counts,
            'search' => $q,
        ]);
    }

    public function mergeTripSourcesForm(): View
    {
        return $this->renderScreen('org-trip-sources-merge', [
            'sources' => $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get()),
        ]);
    }

    public function mergeTripSources(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'duplicate_ids' => ['required', 'array', 'min:1'],
            'duplicate_ids.*' => ['integer', 'exists:trip_sources,id'],
            'primary_id' => ['required', 'integer', 'exists:trip_sources,id'],
        ]);

        $primaryId = (int) $validated['primary_id'];
        $duplicateIds = array_values(array_diff(array_map('intval', $validated['duplicate_ids']), [$primaryId]));

        if ($duplicateIds !== [] && Schema::hasTable('trip_sources')) {
            if (Schema::hasTable('trips')) {
                Trip::whereIn('trip_source_id', $duplicateIds)->update(['trip_source_id' => $primaryId]);
            }
            TripSource::whereIn('id', $duplicateIds)->delete();
        }

        return redirect()->route('crm.organization.trip-sources')
            ->with('status', count($duplicateIds).' duplicate trip source(s) merged.');
    }

    public function bulkUploadTripSourcesForm(): View
    {
        return $this->renderScreen('org-trip-sources-upload', [
            'teams' => $this->safeCollection('teams', fn () => Team::orderBy('name')->get()),
        ]);
    }

    public function bulkUploadTripSources(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'teams' => ['nullable', 'array'],
            'teams.*' => ['string', 'max:120'],
        ]);

        $path = $validated['csv_file']->getRealPath();
        $handle = $path ? fopen($path, 'r') : false;
        $imported = 0;

        if ($handle !== false) {
            $headers = fgetcsv($handle) ?: [];
            $map = array_flip(array_map(fn ($h) => strtolower(trim((string) $h)), $headers));

            while (($row = fgetcsv($handle)) !== false) {
                $name = trim((string) ($row[$map['name'] ?? 0] ?? ''));
                if ($name === '') {
                    continue;
                }

                $short = trim((string) ($row[$map['short name'] ?? 1] ?? ''));
                $tagRaw = (string) ($row[$map['tag'] ?? 2] ?? '');
                $tags = collect(explode(',', $tagRaw))->map(fn ($t) => trim($t))->filter()->values()->all();

                TripSource::create([
                    'name' => $name,
                    'source_type' => 'b2b',
                    'short_name' => $short !== '' ? strtoupper($short) : strtoupper(substr(preg_replace('/\s+/', '', $name) ?? $name, 0, 6)),
                    'tags' => $tags,
                    'teams' => array_values($validated['teams'] ?? []),
                    'contact_name' => $row[$map['contact name'] ?? 3] ?? null,
                    'contact_email' => $row[$map['email'] ?? 4] ?? null,
                    'phone_code' => $row[$map['phone dial code'] ?? 5] ?? '91-IN',
                    'contact_phone' => $row[$map['phone number'] ?? 6] ?? null,
                    'street_address' => $row[$map['street address'] ?? 7] ?? null,
                    'locality' => $row[$map['locality'] ?? 8] ?? null,
                    'pin_code' => $row[$map['pin code'] ?? 9] ?? null,
                    'city' => $row[$map['city'] ?? 10] ?? null,
                    'state' => $row[$map['state'] ?? 11] ?? null,
                    'country' => $row[$map['country'] ?? 12] ?? null,
                    'billing_name' => $row[$map['billing address name'] ?? 13] ?? null,
                    'billing_details' => $row[$map['additional details'] ?? 14] ?? null,
                ]);
                $imported++;
            }
            fclose($handle);
        }

        return redirect()->route('crm.organization.trip-sources')
            ->with('status', "{$imported} trip source(s) imported from CSV.");
    }

    public function bulkTeamAssignForm(): View
    {
        return $this->renderScreen('org-trip-sources-bulk-assign', [
            'mode' => 'teams',
            'sources' => $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get()),
            'options' => $this->safeCollection('teams', fn () => Team::orderBy('name')->get())->pluck('name')->all(),
        ]);
    }

    public function bulkTeamAssign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_ids' => ['required', 'array', 'min:1'],
            'source_ids.*' => ['integer', 'exists:trip_sources,id'],
            'teams' => ['required', 'array', 'min:1'],
            'teams.*' => ['string', 'max:120'],
        ]);

        foreach (TripSource::whereIn('id', $validated['source_ids'])->get() as $source) {
            $merged = array_values(array_unique(array_merge($source->teams ?? [], $validated['teams'])));
            $source->update(['teams' => $merged]);
        }

        return redirect()->route('crm.organization.trip-sources')
            ->with('status', 'Teams assigned to '.count($validated['source_ids']).' trip source(s).');
    }

    public function bulkTagAssignForm(): View
    {
        return $this->renderScreen('org-trip-sources-bulk-assign', [
            'mode' => 'tags',
            'sources' => $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get()),
            'options' => $this->safeCollection('tags', fn () => Tag::orderBy('name')->get())->pluck('name')->all(),
        ]);
    }

    public function bulkTagAssign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'source_ids' => ['required', 'array', 'min:1'],
            'source_ids.*' => ['integer', 'exists:trip_sources,id'],
            'tags' => ['required', 'array', 'min:1'],
            'tags.*' => ['string', 'max:100'],
        ]);

        foreach (TripSource::whereIn('id', $validated['source_ids'])->get() as $source) {
            $merged = array_values(array_unique(array_merge($source->tags ?? [], $validated['tags'])));
            $source->update(['tags' => $merged]);
        }

        return redirect()->route('crm.organization.trip-sources')
            ->with('status', 'Tags assigned to '.count($validated['source_ids']).' trip source(s).');
    }

    public function exportTripSourcesCsv()
    {
        $sources = $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get());

        return response()->streamDownload(function () use ($sources): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Name', 'Short Name', 'Tag', 'Contact Name', 'Email',
                'Phone Dial Code', 'Phone Number', 'Street Address', 'Locality',
                'Pin Code', 'City', 'State', 'Country', 'Billing Address Name', 'Additional Details',
            ]);

            foreach ($sources as $s) {
                fputcsv($out, [
                    $s->name,
                    $s->short_name,
                    implode(', ', $s->tags ?? []),
                    $s->contact_name,
                    $s->contact_email,
                    $s->phone_code,
                    $s->contact_phone,
                    $s->street_address,
                    $s->locality,
                    $s->pin_code,
                    $s->city,
                    $s->state,
                    $s->country,
                    $s->billing_name,
                    $s->billing_details,
                ]);
            }
            fclose($out);
        }, 'trip-sources.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroyTripSource(TripSource $tripSource): RedirectResponse
    {
        $tripSource->delete();

        return back()->with('status', 'Trip source removed.');
    }

    private function currencyCatalog(): array
    {
        return [
            'INR' => ['name' => 'Indian Rupee', 'symbol' => '₹'],
            'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
            'EUR' => ['name' => 'Euro', 'symbol' => '€'],
            'THB' => ['name' => 'Thai Baht', 'symbol' => '฿'],
            'AED' => ['name' => 'UAE Dirham', 'symbol' => 'د.إ'],
            'GBP' => ['name' => 'British Pound', 'symbol' => '£'],
            'SGD' => ['name' => 'Singapore Dollar', 'symbol' => 'S$'],
            'AUD' => ['name' => 'Australian Dollar', 'symbol' => 'A$'],
            'CAD' => ['name' => 'Canadian Dollar', 'symbol' => 'C$'],
            'JPY' => ['name' => 'Japanese Yen', 'symbol' => '¥'],
        ];
    }

    private function ensureDefaultCurrenciesAndRates(): void
    {
        if (Schema::hasTable('currencies') && Currency::count() === 0) {
            $defaults = [
                ['code' => 'INR', 'name' => 'Indian Rupee', 'symbol' => '₹', 'exchange_rate' => 1, 'is_default' => true, 'rounding' => 10, 'format' => 'Indian Standard (1,00,00,000.00)'],
                ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'exchange_rate' => 97.6453, 'is_default' => false, 'rounding' => 1, 'format' => 'International Standard (10,000,000.00)'],
                ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'exchange_rate' => 102.5471, 'is_default' => false, 'rounding' => 1, 'format' => 'Indian Standard (1,00,00,000.00)'],
                ['code' => 'THB', 'name' => 'Thai Baht', 'symbol' => '฿', 'exchange_rate' => 2.4903, 'is_default' => false, 'rounding' => 1, 'format' => 'Indian Standard (1,00,00,000.00)'],
            ];

            foreach ($defaults as $row) {
                Currency::create([
                    'code' => $row['code'],
                    'name' => $row['name'],
                    'symbol' => $row['symbol'],
                    'exchange_rate' => $row['exchange_rate'],
                    'is_default' => $row['is_default'],
                ]);

                if (Schema::hasTable('organization_items')) {
                    OrganizationItem::updateOrCreate(
                        ['module' => 'currency-configs', 'code' => $row['code']],
                        [
                            'title' => $row['code'],
                            'description' => $row['format'],
                            'meta' => ['rounding' => $row['rounding'], 'format' => $row['format']],
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        if (Schema::hasTable('organization_items') && ! OrganizationItem::where('module', 'exchange-rates')->exists()) {
            $rates = [
                ['from' => 'EUR', 'to' => 'INR', 'global_rate' => '101.834304', 'markup' => '0.70', 'rate' => '102.547144128', 'is_fixed' => false, 'by' => 'kalpesh Sharma'],
                ['from' => 'INR', 'to' => 'EUR', 'global_rate' => '0.009819873681', 'markup' => null, 'rate' => '0.03', 'is_fixed' => true, 'by' => 'kalpesh Sharma'],
                ['from' => 'INR', 'to' => 'THB', 'global_rate' => '0.36505', 'markup' => '10.00', 'rate' => '0.401555', 'is_fixed' => false, 'by' => 'Sneha Email'],
                ['from' => 'THB', 'to' => 'USD', 'global_rate' => '0.029457', 'markup' => '0.40', 'rate' => '0.029574828', 'is_fixed' => false, 'by' => 'kalpesh Sharma'],
                ['from' => 'USD', 'to' => 'INR', 'global_rate' => '92.995504', 'markup' => '5.00', 'rate' => '97.6452792', 'is_fixed' => false, 'by' => 'Yash Parashar'],
            ];

            foreach ($rates as $r) {
                OrganizationItem::create([
                    'module' => 'exchange-rates',
                    'title' => $r['from'].' -> '.$r['to'],
                    'code' => $r['from'].'-'.$r['to'],
                    'description' => $r['rate'],
                    'meta' => [
                        'from' => $r['from'],
                        'to' => $r['to'],
                        'global_rate' => $r['global_rate'],
                        'markup' => $r['markup'],
                        'rate' => $r['rate'],
                        'is_fixed' => $r['is_fixed'],
                    ],
                    'is_active' => true,
                    'created_by' => $r['by'],
                ]);
            }
        }
    }

    public function currencies(Request $request): View
    {
        $this->ensureDefaultCurrenciesAndRates();
        $q = trim((string) $request->query('q', ''));
        $currencies = $this->safeCollection('currencies', fn () => Currency::orderBy('id')->get());
        $currencyConfigs = $this->moduleItems('currency-configs')->keyBy('code');
        $exchangeRates = $this->moduleItems('exchange-rates', $q);
        $org = $this->currentOrganization();
        $solidusEnabled = (bool) ($org?->settings['currency_solidus'] ?? true);

        return $this->renderScreen('org-currencies', [
            'organization' => $org,
            'currencies' => $currencies,
            'currencyConfigs' => $currencyConfigs,
            'exchangeRates' => $exchangeRates,
            'solidusEnabled' => $solidusEnabled,
            'currencyCatalog' => $this->currencyCatalog(),
            'search' => $q,
        ]);
    }

    public function storeCurrency(Request $request): RedirectResponse
    {
        if ($request->has('rows')) {
            $validated = $request->validate([
                'rows' => ['required', 'array', 'min:1'],
                'rows.*.code' => ['required', 'string', 'max:10'],
                'rows.*.rounding' => ['required', 'integer', 'in:1,10,50,100'],
                'rows.*.format' => ['required', 'string', 'max:120'],
            ]);

            $catalog = $this->currencyCatalog();
            foreach ($validated['rows'] as $row) {
                $code = strtoupper(trim($row['code']));
                $info = $catalog[$code] ?? ['name' => $code, 'symbol' => $code];
                if (Schema::hasTable('currencies')) {
                    Currency::updateOrCreate(
                        ['code' => $code],
                        ['name' => $info['name'], 'symbol' => $info['symbol']]
                    );
                }
                if (Schema::hasTable('organization_items')) {
                    OrganizationItem::updateOrCreate(
                        ['module' => 'currency-configs', 'code' => $code],
                        [
                            'title' => $code,
                            'description' => $row['format'],
                            'meta' => [
                                'rounding' => (int) $row['rounding'],
                                'format' => $row['format'],
                            ],
                            'is_active' => true,
                        ]
                    );
                }
            }

            return back()->with('status', 'Currencies and rounding saved.');
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10'],
            'name' => ['required', 'string', 'max:100'],
            'symbol' => ['nullable', 'string', 'max:10'],
            'exchange_rate' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (Schema::hasTable('currencies')) {
            Currency::updateOrCreate(
                ['code' => strtoupper($validated['code'])],
                [
                    'name' => $validated['name'],
                    'symbol' => ($validated['symbol'] ?? null) ?: '₹',
                    'exchange_rate' => $validated['exchange_rate'] ?? 1,
                ]
            );
        }

        return back()->with('status', 'Currency saved.');
    }

    public function toggleCurrencySolidus(): RedirectResponse
    {
        if (Schema::hasTable('organizations')) {
            $org = Organization::first() ?? Organization::create(['name' => 'Sembark']);
            $settings = is_array($org->settings) ? $org->settings : [];
            $current = (bool) ($settings['currency_solidus'] ?? true);
            $settings['currency_solidus'] = ! $current;
            $org->update(['settings' => $settings]);
        }

        return back()->with('status', 'Solidus setting updated.');
    }

    public function storeExchangeRate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from' => ['required', 'string', 'max:10'],
            'to' => ['required', 'string', 'max:10'],
            'global_rate' => ['required', 'numeric', 'min:0'],
            'markup' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'is_fixed' => ['nullable', 'boolean'],
        ]);

        $from = strtoupper(trim($validated['from']));
        $to = strtoupper(trim($validated['to']));
        $global = (float) $validated['global_rate'];
        $isFixed = $request->boolean('is_fixed');
        $markup = $isFixed ? null : ($validated['markup'] !== null ? number_format((float) $validated['markup'], 2, '.', '') : '0.00');
        $computedRate = $isFixed && $validated['rate'] !== null
            ? (string) $validated['rate']
            : (string) ($global * (1 + (((float) ($markup ?? 0)) / 100)));

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'exchange-rates',
                'title' => $from.' -> '.$to,
                'code' => $from.'-'.$to,
                'description' => $computedRate,
                'meta' => [
                    'from' => $from,
                    'to' => $to,
                    'global_rate' => (string) $validated['global_rate'],
                    'markup' => $markup,
                    'rate' => $computedRate,
                    'is_fixed' => $isFixed,
                ],
                'is_active' => true,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return back()->with('status', 'Exchange rate added.');
    }

    public function updateExchangeRate(Request $request, OrganizationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'from' => ['required', 'string', 'max:10'],
            'to' => ['required', 'string', 'max:10'],
            'global_rate' => ['required', 'numeric', 'min:0'],
            'markup' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'is_fixed' => ['nullable', 'boolean'],
        ]);

        $from = strtoupper(trim($validated['from']));
        $to = strtoupper(trim($validated['to']));
        $global = (float) $validated['global_rate'];
        $isFixed = $request->boolean('is_fixed');
        $markup = $isFixed ? null : ($validated['markup'] !== null ? number_format((float) $validated['markup'], 2, '.', '') : '0.00');
        $computedRate = $isFixed && $validated['rate'] !== null
            ? (string) $validated['rate']
            : (string) ($global * (1 + (((float) ($markup ?? 0)) / 100)));

        $item->update([
            'title' => $from.' -> '.$to,
            'code' => $from.'-'.$to,
            'description' => $computedRate,
            'meta' => [
                'from' => $from,
                'to' => $to,
                'global_rate' => (string) $validated['global_rate'],
                'markup' => $markup,
                'rate' => $computedRate,
                'is_fixed' => $isFixed,
            ],
            'created_by' => $request->user()?->name ?? $item->created_by,
        ]);

        return back()->with('status', 'Exchange rate updated.');
    }

    public function destroyCurrency(Currency $currency): RedirectResponse
    {
        $currency->delete();

        return back()->with('status', 'Currency removed.');
    }

    private function ensureDefaultTaxTypes(): void
    {
        if (! Schema::hasTable('tax_types') || TaxType::count() > 0) {
            return;
        }

        $defaults = [
            ['name' => 'GST', 'display_name' => 'GST', 'percentage' => 5, 'updated_by' => 'Rajesh Saini'],
            ['name' => 'GST + TCS', 'display_name' => '5% GST and 5% TCS', 'percentage' => 10.25, 'updated_by' => 'Company Admin'],
            ['name' => 'TCS', 'display_name' => 'TCS', 'percentage' => 2, 'updated_by' => 'Aditya Anand'],
            ['name' => 'Agent commission', 'display_name' => 'Agent Commission', 'percentage' => 5, 'updated_by' => 'Aalok Aashish'],
        ];

        $hasDisplay = Schema::hasColumn('tax_types', 'display_name');
        $hasUpdatedBy = Schema::hasColumn('tax_types', 'updated_by');

        foreach ($defaults as $row) {
            $payload = [
                'name' => $row['name'],
                'percentage' => $row['percentage'],
            ];
            if ($hasDisplay) {
                $payload['display_name'] = $row['display_name'];
            }
            if ($hasUpdatedBy) {
                $payload['updated_by'] = $row['updated_by'];
            }
            TaxType::create($payload);
        }
    }

    public function taxTypes(Request $request): View
    {
        $this->ensureDefaultTaxTypes();
        $q = trim((string) $request->query('q', ''));
        $taxTypes = $this->safeCollection('tax_types', function () use ($q) {
            $query = TaxType::orderBy('id');
            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%");
                    if (Schema::hasColumn('tax_types', 'display_name')) {
                        $sub->orWhere('display_name', 'like', "%{$q}%");
                    }
                });
            }

            return $query->get();
        });

        return $this->renderScreen('org-tax-types', [
            'organization' => $this->currentOrganization(),
            'taxTypes' => $taxTypes,
            'search' => $q,
        ]);
    }

    public function storeTaxType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'percentage' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        if (Schema::hasTable('tax_types')) {
            $payload = [
                'name' => $validated['name'],
                'percentage' => $validated['percentage'],
            ];
            if (Schema::hasColumn('tax_types', 'display_name')) {
                $payload['display_name'] = $validated['display_name'] ?? null;
            }
            if (Schema::hasColumn('tax_types', 'updated_by')) {
                $payload['updated_by'] = $request->user()?->name ?? 'Company Admin';
            }
            TaxType::create($payload);
        }

        return back()->with('status', 'Tax type added.');
    }

    public function updateTaxType(Request $request, TaxType $taxType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'display_name' => ['nullable', 'string', 'max:255'],
            'percentage' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'percentage' => $validated['percentage'],
        ];
        if (Schema::hasColumn('tax_types', 'display_name')) {
            $payload['display_name'] = $validated['display_name'] ?? null;
        }
        if (Schema::hasColumn('tax_types', 'updated_by')) {
            $payload['updated_by'] = $request->user()?->name ?? 'Company Admin';
        }

        $taxType->update($payload);

        return back()->with('status', 'Tax type updated.');
    }

    public function destroyTaxType(TaxType $taxType): RedirectResponse
    {
        $taxType->delete();

        return back()->with('status', 'Tax type removed.');
    }

    public function cabTypes(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $cabTypes = $this->safeCollection('cab_types', function () use ($q) {
            $query = CabType::orderBy('name');
            if ($q !== '') {
                $query->where('name', 'like', "%{$q}%");
            }

            return $query->get();
        });

        return $this->renderScreen('org-cab-types', [
            'organization' => $this->currentOrganization(),
            'cabTypes' => $cabTypes,
            'search' => $q,
        ]);
    }

    public function storeCabType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'seating_capacity' => ['nullable', 'integer', 'min:1', 'max:100'],
            'luggage_capacity' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        if (Schema::hasTable('cab_types')) {
            CabType::create([
                'name' => $validated['name'],
                'seating_capacity' => $validated['seating_capacity'] ?? 4,
                'luggage_capacity' => $validated['luggage_capacity'] ?? 2,
            ]);
        }

        return back()->with('status', 'Cab type added.');
    }

    public function destroyCabType(CabType $cabType): RedirectResponse
    {
        $cabType->delete();

        return back()->with('status', 'Cab type removed.');
    }

    public function tags(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tags = $this->safeCollection('tags', function () use ($q) {
            $query = Tag::orderBy('name');
            if ($q !== '') {
                $query->where('name', 'like', "%{$q}%");
            }

            return $query->get();
        });

        return $this->renderScreen('org-tags', [
            'organization' => $this->currentOrganization(),
            'tags' => $tags,
            'search' => $q,
        ]);
    }

    public function createTag(): View
    {
        return $this->renderScreen('org-tags-new');
    }

    public function storeTag(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if (Schema::hasTable('tags')) {
            $payload = ['color' => ($validated['color'] ?? null) ?: '#2563eb'];
            if (Schema::hasColumn('tags', 'description')) {
                $payload['description'] = $validated['description'] ?? null;
            }

            Tag::firstOrCreate(
                ['name' => $validated['name']],
                $payload
            );
        }

        return redirect()->route('crm.organization.tags')
            ->with('status', 'Tag added.');
    }

    public function destroyTag(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return back()->with('status', 'Tag removed.');
    }

    public function documentTypes(Request $request): View
    {
        $tab = $request->query('tab', 'types') === 'groups' ? 'groups' : 'types';
        $q = trim((string) $request->query('q', ''));

        $documentTypes = $this->safeCollection('document_types', function () use ($q) {
            $query = DocumentType::orderBy('name');
            if ($q !== '') {
                $query->where('name', 'like', "%{$q}%");
            }

            return $query->get();
        });

        $allDocumentTypes = $this->safeCollection('document_types', fn () => DocumentType::orderBy('name')->get());
        $documentGroups = $this->moduleItems('document-groups', $q);

        return $this->renderScreen('org-document-types', [
            'organization' => $this->currentOrganization(),
            'activeTab' => $tab,
            'documentTypes' => $documentTypes,
            'allDocumentTypes' => $allDocumentTypes,
            'documentGroups' => $documentGroups,
            'search' => $q,
        ]);
    }

    public function createDocumentType(): View
    {
        return $this->renderScreen('org-document-types-new', [
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
        ]);
    }

    public function storeDocumentType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'destinations' => ['nullable', 'array'],
            'destinations.*' => ['string', 'max:120'],
            'is_required' => ['nullable', 'boolean'],
        ]);

        if (Schema::hasTable('document_types')) {
            DocumentType::create([
                'name' => $validated['name'],
                'destinations' => array_values($validated['destinations'] ?? []),
                'is_required' => $request->boolean('is_required'),
            ]);
        }

        return redirect()->route('crm.organization.document-types')
            ->with('status', 'Document type added.');
    }

    public function storeDocumentGroup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*' => ['string', 'max:120'],
        ]);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'document-groups',
                'title' => $validated['title'],
                'description' => implode(', ', $validated['documents']),
                'meta' => [
                    'documents' => array_values($validated['documents']),
                ],
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.document-types', ['tab' => 'groups'])
            ->with('status', 'Document group created.');
    }

    public function destroyDocumentType(DocumentType $documentType): RedirectResponse
    {
        $documentType->delete();

        return back()->with('status', 'Document type removed.');
    }

    private function defaultTemplateConfigs(): array
    {
        return [
            'quote-email' => [
                'title' => 'Quote Email Template Configurations',
                'subtitle' => 'These configuration will be applied to Quote Emails only.',
                'font_family' => 'Georgia',
                'justified_text' => 'Justified',
                'subject' => '{{TRIP_BRANDED_ID}} | {{START_DATE}} | {{NIGHTS_DAYS}} | {{CUSTOMER_NAME}}',
                'greetings' => "Dear {{CUSTOMER_NAME}} , Greetings from {{BRAND_NAME}}!\n\n{{BRAND_NAME}} is delighted to plan a trip for you. We are the best company to provide customized tours. Let's confirm this package and we will ensure the best hospitality.\n\nPlease find your package details below-",
                'hotels_section_title' => 'Hotel Details',
                'package_price_location' => 'Package Price will be shown with optionwise hotels',
                'similar_word' => 'Enabled - Will show (Similar) word in Hotel Names - Example -> Taj Hotel / Similar',
                'transport_variant' => 'Short Itinerary',
                'transport_notes' => 'TTest',
                'section_bg' => '#0f766e',
                'section_align' => 'center',
                'sections' => ['Hotels / Accommodations', 'Day Wise Itinerary', 'Total Price', 'Flights', 'Transfer and Activity', 'Important Notes', 'Inclusions & Exclusions', 'Visas'],
                'day_wise_title' => 'Day Wise Itinerary',
                'travel_distance' => 'Always Show',
                'visa_title' => 'Visa',
                'important_notes_title' => 'Supplement Services',
                'terms_title' => 'Special Notes',
            ],
            'quote-pdf' => [
                'title' => 'Quote Pdf Template Configurations',
                'subtitle' => 'These configuration will be applied to Quote PDFs only.',
                'font_family' => 'DejaVu Sans',
                'heading_font_family' => 'DejaVu Serif',
                'justified_text' => 'Justified',
                'watermark_text' => '{{BRAND_NAME}} • Trip# {{TRIP_ID}} •',
                'hide_branding_b2b' => 'Yes',
                'hide_branding_b2c' => 'Yes',
                'header_banner' => 'Show',
                'footer_banner' => 'Show',
                'first_last_page_only' => 'No',
                'border_style' => 'solid • Top:4px • Right:4px • Bottom:4px • Left:4px • Opacity:60',
                'hotels_section_title' => 'Accommodation',
                'greetings' => "Dear {{CUSTOMER_NAME}},\nGreetings from {{BRAND_NAME}}.\nOur sales team has put up this Quote regarding your upcoming trip.",
                'whatsapp_greetings' => "Hi {{CUSTOMER_NAME}},\nGreetings from {{BRAND_NAME}}!\nThank you for your query with us. As per your requirements, following are the package details.",
                'sections' => ['Day Wise Itinerary', 'Hotels / Accommodations', 'Transfer and Activity', 'Total Price', 'Inclusions & Exclusions'],
                'sales_title' => 'Your Holiday Consultant',
            ],
            'proforma-invoice' => [
                'title' => 'Proforma Invoice Template Configurations',
                'subtitle' => 'These configuration will be applied to Proforma Invoice only.',
                'title_customization' => 'TAX Invoice',
                'show_place_of_supply' => 'Yes',
                'show_line_items' => 'Yes',
                'show_price_breakup' => 'Yes',
                'show_hsn_sac' => 'Yes',
                'default_hsn_sac' => '667788787',
                'show_payment_schedules' => 'No',
                'tnc_title' => 'Terms and Conditions',
                'tnc_section' => 'No Terms and Conditions selected',
            ],
            'trip-voucher' => [
                'title' => 'Trip Voucher Template Configurations',
                'subtitle' => 'These configuration will be applied to Trip voucher only.',
                'title_customization' => 'Booking Confirmation Voucher',
                'show_checkin_checkout_time' => 'Yes',
                'sections' => ['Day Wise Itinerary', 'Hotels / Accommodations', 'Transfer and Activity', 'Other special inclusions', 'Flights', 'Visa', 'Inclusions & Exclusions', 'Important Notes', 'Guest List', 'Terms and Conditions'],
            ],
            'hotel-enquiry-email' => [
                'title' => 'Hotel Booking Enquiry Email Template Configuration',
                'subtitle' => 'These configurations will be applied to Hotel Booking Enquiry Email/WhatsApp Template only.',
                'booking_subject' => 'Trip ID : {{TRIP_ID}} :: Booking request from {{BRAND_NAME}} to {{HOTEL_SUPPLIER_NAME}} {{CUSTOMER_NAME}}',
                'booking_greetings' => "Dear Sir/Madam,\nGreetings from {{BRAND_NAME}} !!!\nWe are pleased to share the below booking, Would request you to please BOOK & CONFIRM the same.",
                'holding_subject' => 'Hold Request for Reservation - {{HOTEL_NAME}} :: {{CHECK_IN_DATE}} to {{CHECK_OUT_DATE}}',
                'holding_greetings' => "Dear Sir/Madam,\nGreetings from {{BRAND_NAME}} !!!\nWe are pleased to share the booking details below. We kindly request you to place the following reservation On Hold.",
            ],
            'activity-voucher-email' => [
                'title' => 'Activity Voucher Template Configurations',
                'subtitle' => 'These configuration will be applied to Activity Voucher only.',
                'title_customization' => 'Activity Confirmation Voucher',
            ],
        ];
    }

    public function templates(Request $request): View
    {
        $defaults = $this->defaultTemplateConfigs();
        $tab = (string) $request->query('tab', 'quote-email');
        if (! array_key_exists($tab, $defaults)) {
            $tab = 'quote-email';
        }

        $config = $defaults[$tab];
        $saved = $this->safeCollection('templates', fn () => Template::where('type', 'config:'.$tab)->get())->first();
        if ($saved && $saved->body) {
            $decoded = json_decode($saved->body, true);
            if (is_array($decoded)) {
                $config = array_merge($config, $decoded);
            }
        }

        return $this->renderScreen('org-templates', [
            'organization' => $this->currentOrganization(),
            'activeTab' => $tab,
            'config' => $config,
            'templates' => $this->safeCollection('templates', fn () => Template::orderBy('name')->get()),
        ]);
    }

    public function updateTemplateConfig(Request $request, string $tab): RedirectResponse
    {
        $defaults = $this->defaultTemplateConfigs();
        if (! array_key_exists($tab, $defaults)) {
            abort(404);
        }

        $input = $request->except(['_token', '_method']);
        if (isset($input['sections']) && is_string($input['sections'])) {
            $input['sections'] = collect(explode("\n", $input['sections']))
                ->map(fn ($s) => trim($s))
                ->filter()
                ->values()
                ->all();
        }

        $merged = array_merge($defaults[$tab], $input);

        if (Schema::hasTable('templates')) {
            Template::updateOrCreate(
                ['type' => 'config:'.$tab],
                [
                    'name' => $defaults[$tab]['title'],
                    'subject' => $merged['subject'] ?? ($merged['title_customization'] ?? $defaults[$tab]['title']),
                    'body' => json_encode($merged),
                    'is_active' => true,
                ]
            );
        }

        return redirect()->route('crm.organization.templates', ['tab' => $tab])
            ->with('status', 'Template configuration updated.');
    }

    public function storeTemplate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
        ]);

        if (Schema::hasTable('templates')) {
            Template::create([
                'name' => $validated['name'],
                'type' => ($validated['type'] ?? null) ?: 'email',
                'subject' => $validated['subject'] ?? null,
                'body' => $validated['body'] ?? null,
            ]);
        }

        return back()->with('status', 'Template saved.');
    }

    public function destroyTemplate(Template $template): RedirectResponse
    {
        $template->delete();

        return back()->with('status', 'Template removed.');
    }

    private function automationTemplates(): array
    {
        return [
            ['slug' => 'trip-plan-request-welcome', 'category' => 'Trip Plan Request', 'title' => 'Trip Plan Request Welcome', 'description' => 'Welcome customers automatically when a new trip plan request is created.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'trip-plan-request-assigned', 'category' => 'Trip Plan Request', 'title' => 'Trip Plan Request Assigned', 'description' => 'Tell the customer who is handling their trip plan request when it is assigned, and give them that person\'s number to reply on.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'trip-plan-request-tagged', 'category' => 'Trip Plan Request', 'title' => 'Trip Plan Request Tagged', 'description' => 'Message the customer when a trip plan request is tagged. Name the tag under Conditions, on "Tag Just Added", so the message goes once when that tag is put on.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'whatsapp-form-to-trip-plan-request', 'category' => 'Trip Plan Request', 'title' => 'WhatsApp Form to Trip Plan Request', 'description' => 'When a customer submits a WhatsApp form, create a trip plan request from their answers and link the conversation to it. Name the fields in the Flow Builder after the trip plan request (destination, start_date, no_of_days, no_of_adults, no_of_children, comments); anything else is kept as an extra field.', 'channel' => 'whatsapp', 'has_schedule' => false],

            ['slug' => 'trip-created-confirmation', 'category' => 'Trip', 'title' => 'Trip Created Confirmation', 'description' => 'Confirm to the customer that their trip has been created.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'trip-converted-confirmation', 'category' => 'Trip', 'title' => 'Trip Converted Confirmation', 'description' => 'Send a confirmation message when a trip is converted.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'trip-tagged', 'category' => 'Trip', 'title' => 'Trip Tagged', 'description' => 'Message the customer when a trip is tagged. Name the tag under Conditions, on "Tag Just Added", so the message goes once when that tag is put on.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'trip-day-plan-to-customer', 'category' => 'Trip', 'title' => 'Trip Day Plan to Customer', 'description' => 'Offer the customer each day\'s plan of a converted trip: hotels, cabs, activities and the day\'s itinerary. Sent on each day or the day before it; the customer taps to see the plan.', 'channel' => 'whatsapp', 'has_schedule' => true, 'default_send_on' => 'Day before', 'default_send_time' => '19:00'],
            ['slug' => 'trip-start-follow-up', 'category' => 'Trip', 'title' => 'Trip Start Follow-up', 'description' => 'Share guidelines before a converted trip departs, or check in once it is under way.', 'channel' => 'whatsapp', 'has_schedule' => true, 'default_send_on' => 'Day before', 'default_send_time' => '10:00'],
            ['slug' => 'trip-end-follow-up', 'category' => 'Trip', 'title' => 'Trip End Follow-up', 'description' => 'Reach out after a converted trip ends — a thank you, a feedback request, or anything else.', 'channel' => 'whatsapp', 'has_schedule' => true, 'default_send_on' => 'On the day', 'default_send_time' => '18:00'],

            ['slug' => 'quotation-follow-up', 'category' => 'Trip Quotation', 'title' => 'Quotation Follow-up', 'description' => 'Send the quotation to the customer as soon as it is priced, and follow up after it. Nothing goes out for a quotation that a newer quotation replaces, or after the customer asks for a change.', 'channel' => 'whatsapp', 'has_schedule' => false],

            ['slug' => 'trip-instalment-payment-reminder', 'category' => 'Trip Instalment', 'title' => 'Trip Instalment Payment Reminder', 'description' => 'Send payment reminder messages before a trip instalment becomes due.', 'channel' => 'whatsapp', 'has_schedule' => true, 'default_send_on' => 'Day before', 'default_send_time' => '11:00'],
            ['slug' => 'trip-instalment-overdue-reminder', 'category' => 'Trip Instalment', 'title' => 'Trip Instalment Overdue Reminder', 'description' => 'Send overdue payment reminders after a trip instalment due date has passed.', 'channel' => 'whatsapp', 'has_schedule' => true, 'default_send_on' => 'On the day', 'default_send_time' => '11:00'],

            ['slug' => 'hotel-voucher', 'category' => 'Hotel Voucher', 'title' => 'Hotel Voucher', 'description' => 'Send the hotel voucher to the guest once it has been issued.', 'channel' => 'whatsapp', 'has_schedule' => false],

            ['slug' => 'whatsapp-conversation-welcome', 'category' => 'WhatsApp Conversation', 'title' => 'WhatsApp Conversation Welcome', 'description' => 'Greet customers automatically when they open a WhatsApp conversation from an ad, a link or by messaging first, and optionally turn every new conversation into a trip plan request.', 'channel' => 'whatsapp', 'has_schedule' => false],

            ['slug' => 'whatsapp-quick-reply-follow-up', 'category' => 'WhatsApp Reply', 'title' => 'WhatsApp Quick Reply Follow-up', 'description' => 'Reply automatically when a customer taps a quick reply on a template you sent. Add a condition on the button and pick the template it belonged to, so each choice gets its own answer.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'whatsapp-keyword-reply', 'category' => 'WhatsApp Reply', 'title' => 'WhatsApp Keyword Reply', 'description' => 'Reply automatically when a customer types a keyword, such as "hi" or "price". Keywords ignore case, punctuation and emoji, and a cooldown keeps a customer from getting the same reply twice in a row.', 'channel' => 'whatsapp', 'has_schedule' => false],
            ['slug' => 'link-quote-amendment-email', 'category' => 'WhatsApp Reply', 'title' => 'Link a Quote Amendment Email to Its Trip', 'description' => 'When the customer replies on the email conversation of a trip and asks for a change to the quotation, link the request to the trip. When the conversation is linked to more than one trip, a member links the request.', 'channel' => 'whatsapp', 'has_schedule' => false],
        ];
    }

    public function automations(Request $request): View
    {
        $tab = $request->query('tab', 'definitions');
        if (! in_array($tab, ['definitions', 'schedules', 'runs'], true)) {
            $tab = 'definitions';
        }

        $q = trim((string) $request->query('q', ''));
        $items = $this->moduleItems('automations', $q);
        $schedules = $items->filter(fn ($i) => ! empty($i->meta['send_on']) || ($i->meta['start_type'] ?? '') === 'Schedule')->values();
        $runs = $this->moduleItems('automation-runs');

        return $this->renderScreen('org-automations', [
            'organization' => $this->currentOrganization(),
            'tab' => $tab,
            'items' => $items,
            'schedules' => $schedules,
            'runs' => $runs,
            'search' => $q,
        ]);
    }

    public function createAutomation(Request $request): View
    {
        $templates = $this->automationTemplates();
        $slug = trim((string) $request->query('template', ''));
        $selectedTemplate = $slug === 'custom'
            ? ['slug' => 'custom', 'title' => 'Custom Automation', 'category' => 'Custom', 'description' => 'Build a custom automation with your own trigger, filters and ordered steps.', 'channel' => 'whatsapp', 'has_schedule' => false]
            : collect($templates)->firstWhere('slug', $slug);

        return $this->renderScreen('org-automations-new', [
            'organization' => $this->currentOrganization(),
            'templates' => $templates,
            'selectedTemplate' => $selectedTemplate,
            'editingItem' => null,
            'whatsappTemplates' => ['trip_welcome_msg', 'quotation_followup_v1', 'trip_day_plan_card', 'payment_reminder_v2', 'hotel_voucher_alert'],
            'senderPhones' => array_values(array_filter([
                $this->currentOrganization()?->phone,
                '+91-9828028586',
                '+91-8870008890',
            ])),
        ]);
    }

    public function editAutomation(OrganizationItem $item): View
    {
        $templates = $this->automationTemplates();
        $meta = is_array($item->meta) ? $item->meta : [];
        $slug = $meta['template_slug'] ?? 'custom';
        $selectedTemplate = $slug === 'custom'
            ? ['slug' => 'custom', 'title' => 'Custom Automation', 'category' => 'Custom', 'description' => 'Build a custom automation with your own trigger, filters and ordered steps.', 'channel' => 'whatsapp', 'has_schedule' => false]
            : (collect($templates)->firstWhere('slug', $slug) ?? ['slug' => $slug, 'title' => $item->title, 'category' => $meta['category'] ?? 'Automation', 'description' => $item->description, 'channel' => 'whatsapp', 'has_schedule' => ! empty($meta['send_on'])]);

        return $this->renderScreen('org-automations-new', [
            'organization' => $this->currentOrganization(),
            'templates' => $templates,
            'selectedTemplate' => $selectedTemplate,
            'editingItem' => $item,
            'whatsappTemplates' => ['trip_welcome_msg', 'quotation_followup_v1', 'trip_day_plan_card', 'payment_reminder_v2', 'hotel_voucher_alert'],
            'senderPhones' => array_values(array_filter([
                $this->currentOrganization()?->phone,
                '+91-9828028586',
                '+91-8870008890',
            ])),
        ]);
    }

    public function storeAutomation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'template_slug' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'match_mode' => ['nullable', 'string', 'max:40'],
            'send_on' => ['nullable', 'string', 'max:60'],
            'send_time' => ['nullable', 'string', 'max:20'],
            'sender_phone' => ['nullable', 'string', 'max:60'],
            'source_model' => ['nullable', 'string', 'max:80'],
            'start_type' => ['nullable', 'string', 'max:40'],
            'trigger_event' => ['nullable', 'string', 'max:80'],
            'rules_json' => ['nullable', 'string'],
            'messages_json' => ['nullable', 'string'],
            'steps_json' => ['nullable', 'string'],
        ]);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'automations',
                'title' => $validated['title'],
                'code' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $validated['template_slug']) ?: 'AUTO', 0, 8)),
                'description' => $validated['description'] ?? null,
                'meta' => [
                    'template_slug' => $validated['template_slug'],
                    'category' => $validated['category'] ?? 'Custom',
                    'match_mode' => $validated['match_mode'] ?? 'all',
                    'send_on' => $validated['send_on'] ?? null,
                    'send_time' => $validated['send_time'] ?? null,
                    'sender_phone' => $validated['sender_phone'] ?? null,
                    'source_model' => $validated['source_model'] ?? null,
                    'start_type' => $validated['start_type'] ?? 'Event',
                    'trigger_event' => $validated['trigger_event'] ?? null,
                    'rules' => json_decode((string) ($validated['rules_json'] ?? '[]'), true) ?: [],
                    'messages' => json_decode((string) ($validated['messages_json'] ?? '[]'), true) ?: [],
                    'steps' => json_decode((string) ($validated['steps_json'] ?? '[]'), true) ?: [],
                ],
                'is_active' => true,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.automations')
            ->with('status', 'Automation created successfully.');
    }

    public function updateAutomation(Request $request, OrganizationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'match_mode' => ['nullable', 'string', 'max:40'],
            'send_on' => ['nullable', 'string', 'max:60'],
            'send_time' => ['nullable', 'string', 'max:20'],
            'sender_phone' => ['nullable', 'string', 'max:60'],
            'source_model' => ['nullable', 'string', 'max:80'],
            'start_type' => ['nullable', 'string', 'max:40'],
            'trigger_event' => ['nullable', 'string', 'max:80'],
            'rules_json' => ['nullable', 'string'],
            'messages_json' => ['nullable', 'string'],
            'steps_json' => ['nullable', 'string'],
        ]);

        $meta = is_array($item->meta) ? $item->meta : [];
        $item->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? $item->description,
            'meta' => array_merge($meta, [
                'match_mode' => $validated['match_mode'] ?? ($meta['match_mode'] ?? 'all'),
                'send_on' => $validated['send_on'] ?? ($meta['send_on'] ?? null),
                'send_time' => $validated['send_time'] ?? ($meta['send_time'] ?? null),
                'sender_phone' => $validated['sender_phone'] ?? ($meta['sender_phone'] ?? null),
                'source_model' => $validated['source_model'] ?? ($meta['source_model'] ?? null),
                'start_type' => $validated['start_type'] ?? ($meta['start_type'] ?? 'Event'),
                'trigger_event' => $validated['trigger_event'] ?? ($meta['trigger_event'] ?? null),
                'rules' => json_decode((string) ($validated['rules_json'] ?? '[]'), true) ?: ($meta['rules'] ?? []),
                'messages' => json_decode((string) ($validated['messages_json'] ?? '[]'), true) ?: ($meta['messages'] ?? []),
                'steps' => json_decode((string) ($validated['steps_json'] ?? '[]'), true) ?: ($meta['steps'] ?? []),
            ]),
        ]);

        return redirect()->route('crm.organization.automations')
            ->with('status', 'Automation updated successfully.');
    }

    public function runAutomation(Request $request, OrganizationItem $item): RedirectResponse
    {
        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'automation-runs',
                'title' => $item->title,
                'code' => $item->code ?: 'RUN',
                'description' => 'Manual test execution completed successfully.',
                'meta' => [
                    'automation_id' => $item->id,
                    'trigger' => 'Manual Run',
                    'status' => $item->is_active ? 'Success' : 'Skipped (Paused)',
                ],
                'is_active' => $item->is_active,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.automations', ['tab' => 'runs'])
            ->with('status', 'Automation run recorded.');
    }

    private function ensureDefaultIntegrations(): void
    {
        if (! Schema::hasTable('organization_items')) {
            return;
        }

        if (OrganizationItem::where('module', 'integrations')->exists()) {
            return;
        }

        $defaults = [
            ['title' => 'Meta Ads', 'code' => 'META', 'description' => "Leads from Meta (Facebook / Instagram) Page's Ads", 'provider' => 'meta', 'created_by' => 'Smeet Ajudiya', 'is_active' => false],
            ['title' => 'Website Leads', 'code' => 'API', 'description' => 'Website Leads', 'provider' => 'api', 'created_by' => 'Company Owner', 'is_active' => true],
            ['title' => 'Sneha', 'code' => 'MAILBOX', 'description' => 'Mailbox integration for shared inboxes and team mailboxes', 'provider' => 'mailbox', 'created_by' => 'Sneha Email', 'is_active' => true],
            ['title' => 'Fowarding Testing', 'code' => 'MAILBOX', 'description' => 'Testing', 'provider' => 'mailbox', 'created_by' => 'Devesh', 'is_active' => true],
            ['title' => 'Email', 'code' => 'MAILBOX', 'description' => 'Mailbox integration for shared inboxes and team mailboxes', 'provider' => 'mailbox', 'created_by' => 'Company Admin', 'is_active' => true],
            ['title' => 'my integration', 'code' => 'API', 'description' => 't', 'provider' => 'api', 'created_by' => 'Aasish', 'is_active' => true],
            ['title' => 'test', 'code' => 'GADS', 'description' => 'Leads from Google Ads Leads Forms', 'provider' => 'google_ads', 'created_by' => 'Ashish', 'is_active' => false],
            ['title' => 'abcd', 'code' => 'API', 'description' => 'jbfkebj', 'provider' => 'api', 'created_by' => 'Kuldeep', 'is_active' => true],
            ['title' => 'Facebook/Instagram Ads', 'code' => 'META', 'description' => "Leads from Meta (Facebook / Instagram) Page's Ads", 'provider' => 'meta', 'created_by' => 'Himanshu Pundir', 'is_active' => true],
            ['title' => 'Test Int', 'code' => 'API', 'description' => 'Hello World', 'provider' => 'api', 'created_by' => 'Company Owner', 'is_active' => true],
            ['title' => 'Test Playground', 'code' => 'API', 'description' => 'NA', 'provider' => 'api', 'created_by' => 'Company Owner', 'is_active' => true],
        ];

        foreach ($defaults as $row) {
            OrganizationItem::create([
                'module' => 'integrations',
                'title' => $row['title'],
                'code' => $row['code'],
                'description' => $row['description'],
                'meta' => [
                    'provider' => $row['provider'],
                    'endpoint' => null,
                    'token' => null,
                ],
                'is_active' => $row['is_active'],
                'created_by' => $row['created_by'],
            ]);
        }
    }

    public function integrations(Request $request): View
    {
        $this->ensureDefaultIntegrations();
        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-integrations', [
            'organization' => $this->currentOrganization(),
            'items' => $this->moduleItems('integrations', $q),
            'search' => $q,
        ]);
    }

    public function createIntegration(): View
    {
        return $this->renderScreen('org-integrations-new', [
            'organization' => $this->currentOrganization(),
        ]);
    }

    public function storeIntegration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider' => ['required', 'in:google_ads,meta,api,mailbox'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'endpoint' => ['nullable', 'string', 'max:500'],
            'token' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $codeMap = [
            'google_ads' => 'GADS',
            'meta' => 'META',
            'api' => 'API',
            'mailbox' => 'MAILBOX',
        ];

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'integrations',
                'title' => $validated['title'],
                'code' => $codeMap[$validated['provider']] ?? 'API',
                'description' => $validated['description'] ?? null,
                'meta' => [
                    'provider' => $validated['provider'],
                    'endpoint' => $validated['endpoint'] ?? null,
                    'token' => $validated['token'] ?? null,
                ],
                'is_active' => $request->boolean('is_active', true),
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.integrations')
            ->with('status', 'Integration created successfully.');
    }

    public function updateIntegration(Request $request, OrganizationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'endpoint' => ['nullable', 'string', 'max:500'],
            'token' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $meta = is_array($item->meta) ? $item->meta : [];
        $item->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'meta' => array_merge($meta, [
                'endpoint' => $validated['endpoint'] ?? ($meta['endpoint'] ?? null),
                'token' => $validated['token'] ?? ($meta['token'] ?? null),
            ]),
            'is_active' => $request->boolean('is_active', $item->is_active),
        ]);

        return redirect()->route('crm.organization.integrations')
            ->with('status', 'Integration updated successfully.');
    }

    private function ensureDefaultMarkupRules(): void
    {
        if (! Schema::hasTable('organization_items') || OrganizationItem::where('module', 'markup-rules')->exists()) {
            return;
        }

        $defaults = [
            [
                'title' => 'Sneha',
                'destination' => 'Bhutan',
                'strategies' => ['Per-Component Per-Person'],
                'created_by' => 'Sneha Email',
            ],
            [
                'title' => 'Testing',
                'destination' => 'Goa',
                'strategies' => ['Overall', 'Per-Person'],
                'created_by' => 'Niharika',
            ],
            [
                'title' => 'Sembark Domestic Demo Travel Company',
                'destination' => 'Kashmir',
                'strategies' => ['Overall', 'Per-Person'],
                'created_by' => 'Sneha Email',
            ],
            [
                'title' => 'Sneha Sharma',
                'destination' => 'Andaman',
                'strategies' => ['Overall', 'Per-Person', 'Per-Component', 'Per-Component Per-Person'],
                'created_by' => 'Sneha Email',
            ],
        ];

        foreach ($defaults as $row) {
            OrganizationItem::create([
                'module' => 'markup-rules',
                'title' => $row['title'],
                'code' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $row['destination']) ?: 'MKP', 0, 8)),
                'description' => $row['destination'],
                'meta' => [
                    'destinations' => [$row['destination']],
                    'strategies' => $row['strategies'],
                    'overall' => ['type' => '% of Cost', 'percentage' => 10],
                    'per_person' => ['type' => '% of Cost', 'adult' => 10, 'child' => 10, 'separate_child' => false],
                    'per_component' => ['type' => '% of Cost', 'components' => ['Hotel' => 10, 'Transport' => 10, 'Activities' => 10, 'Extras' => 10, 'Visas' => 10]],
                    'per_component_per_person' => ['type' => '% of Cost', 'separate_child' => false, 'adult' => ['Hotel' => 10, 'Transport' => 10, 'Activities' => 10, 'Extras' => 10, 'Visas' => 10], 'child' => ['Hotel' => 10, 'Transport' => 10, 'Activities' => 10, 'Extras' => 10, 'Visas' => 10]],
                ],
                'is_active' => true,
                'created_by' => $row['created_by'],
            ]);
        }
    }

    public function markup(Request $request): View
    {
        $this->ensureDefaultMarkupRules();
        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-markup', [
            'organization' => $this->currentOrganization(),
            'rules' => $this->moduleItems('markup-rules', $q),
            'search' => $q,
        ]);
    }

    public function createMarkupRule(): View
    {
        return $this->renderScreen('org-markup-new', [
            'organization' => $this->currentOrganization(),
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name'])),
            'editingRule' => null,
        ]);
    }

    public function editMarkupRule(OrganizationItem $item): View
    {
        return $this->renderScreen('org-markup-new', [
            'organization' => $this->currentOrganization(),
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name'])),
            'editingRule' => $item,
        ]);
    }

    private function buildMarkupPayload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'destinations' => ['nullable', 'array'],
            'destinations.*' => ['string', 'max:120'],
            'destinations_text' => ['nullable', 'string', 'max:500'],
            'strategies' => ['nullable', 'array'],
            'strategies.*' => ['string', 'max:60'],
            'overall_type' => ['nullable', 'string', 'max:40'],
            'overall_percentage' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'per_person_type' => ['nullable', 'string', 'max:40'],
            'per_person_separate_child' => ['nullable', 'boolean'],
            'per_person_adult' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'per_person_child' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'per_component_type' => ['nullable', 'string', 'max:40'],
            'per_component' => ['nullable', 'array'],
            'per_component_per_person_type' => ['nullable', 'string', 'max:40'],
            'per_component_per_person_separate_child' => ['nullable', 'boolean'],
            'pcpp_adult' => ['nullable', 'array'],
            'pcpp_child' => ['nullable', 'array'],
        ]);

        $destList = array_values(array_filter(array_map('trim', $validated['destinations'] ?? [])));
        if ($destList === [] && trim((string) ($validated['destinations_text'] ?? '')) !== '') {
            $destList = array_values(array_filter(array_map('trim', explode(',', $validated['destinations_text']))));
        }

        $strategies = array_values(array_filter($validated['strategies'] ?? ['Overall', 'Per-Person', 'Per-Component', 'Per-Component Per-Person']));

        return [
            'title' => $validated['name'],
            'code' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $destList[0] ?? 'MKP') ?: 'MKP', 0, 8)),
            'description' => $destList !== [] ? implode(', ', $destList) : 'All Destinations',
            'meta' => [
                'destinations' => $destList,
                'strategies' => $strategies,
                'overall' => [
                    'type' => $validated['overall_type'] ?? '% of Cost',
                    'percentage' => $validated['overall_percentage'] ?? null,
                ],
                'per_person' => [
                    'type' => $validated['per_person_type'] ?? '% of Cost',
                    'separate_child' => $request->boolean('per_person_separate_child'),
                    'adult' => $validated['per_person_adult'] ?? null,
                    'child' => $validated['per_person_child'] ?? null,
                ],
                'per_component' => [
                    'type' => $validated['per_component_type'] ?? '% of Cost',
                    'components' => $validated['per_component'] ?? [],
                ],
                'per_component_per_person' => [
                    'type' => $validated['per_component_per_person_type'] ?? '% of Cost',
                    'separate_child' => $request->boolean('per_component_per_person_separate_child'),
                    'adult' => $validated['pcpp_adult'] ?? [],
                    'child' => $validated['pcpp_child'] ?? [],
                ],
            ],
        ];
    }

    public function storeMarkupRule(Request $request): RedirectResponse
    {
        $payload = $this->buildMarkupPayload($request);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create(array_merge($payload, [
                'module' => 'markup-rules',
                'is_active' => true,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]));
        }

        return redirect()->route('crm.organization.markup')
            ->with('status', 'Markup rule created.');
    }

    public function updateMarkupRule(Request $request, OrganizationItem $item): RedirectResponse
    {
        $payload = $this->buildMarkupPayload($request);
        $item->update(array_merge($payload, [
            'created_by' => $request->user()?->name ?? $item->created_by,
        ]));

        return redirect()->route('crm.organization.markup')
            ->with('status', 'Markup rule updated.');
    }

    public function updateMarkup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'markup_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        if (Schema::hasTable('organizations')) {
            $org = Organization::first();
            if ($org) {
                $org->update(['markup_percentage' => $validated['markup_percentage']]);
            } else {
                Organization::create([
                    'name' => 'Sembark',
                    'markup_percentage' => $validated['markup_percentage'],
                ]);
            }
        }

        return back()->with('status', 'Default markup updated.');
    }

    public function terms(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-terms-and-conditions', [
            'organization' => $this->currentOrganization(),
            'items' => $this->moduleItems('terms', $q),
            'search' => $q,
        ]);
    }

    public function createTerms(): View
    {
        return $this->renderScreen('org-terms-and-conditions-new');
    }

    public function storeTerms(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:20000'],
        ]);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'terms',
                'title' => $validated['title'],
                'code' => strtoupper(substr(preg_replace('/\s+/', '', $validated['title']) ?? $validated['title'], 0, 8)),
                'description' => $validated['description'],
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.terms')
            ->with('status', 'Terms and conditions saved.');
    }

    public function inclusionsExclusions(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-inclusion-exclusion-presets', [
            'organization' => $this->currentOrganization(),
            'items' => $this->moduleItems('inclusions-exclusions', $q),
            'search' => $q,
        ]);
    }

    public function createInclusionsExclusions(): View
    {
        return $this->renderScreen('org-inclusion-exclusion-presets-new', [
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
        ]);
    }

    public function storeInclusionsExclusions(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'destinations' => ['nullable', 'string', 'max:500'],
            'inclusions' => ['nullable', 'array'],
            'inclusions.*.category' => ['nullable', 'string', 'max:120'],
            'inclusions.*.description' => ['nullable', 'string', 'max:500'],
            'exclusions' => ['nullable', 'array'],
            'exclusions.*.category' => ['nullable', 'string', 'max:120'],
            'exclusions.*.description' => ['nullable', 'string', 'max:500'],
        ]);

        $inc = collect($validated['inclusions'] ?? [])
            ->filter(fn ($r) => trim((string) ($r['description'] ?? '')) !== '')
            ->values()
            ->all();

        $exc = collect($validated['exclusions'] ?? [])
            ->filter(fn ($r) => trim((string) ($r['description'] ?? '')) !== '')
            ->values()
            ->all();

        $destText = trim((string) ($validated['destinations'] ?? '')) ?: 'All Destinations';

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'inclusions-exclusions',
                'title' => $validated['title'],
                'code' => $destText,
                'description' => count($inc).' Inclusions, '.count($exc).' Exclusions',
                'meta' => [
                    'destinations' => $destText,
                    'inclusions' => $inc,
                    'exclusions' => $exc,
                ],
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.inclusions-exclusions')
            ->with('status', 'Inclusion/Exclusion preset saved.');
    }

    public function customerPaymentPreferences(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-customer-payment-preferences', [
            'organization' => $this->currentOrganization(),
            'items' => $this->moduleItems('customer-payment-preferences', $q),
            'search' => $q,
        ]);
    }

    public function createCustomerPaymentPreference(): View
    {
        return $this->renderScreen('org-customer-payment-preferences-new');
    }

    public function storeCustomerPaymentPreference(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rules' => ['required', 'array', 'min:1'],
            'rules.*.reference' => ['required', 'string', 'max:100'],
            'rules.*.offset' => ['required', 'integer', 'min:-365', 'max:365'],
            'rules.*.share' => ['required', 'numeric', 'min:1', 'max:100'],
            'condition_days_before' => ['nullable', 'boolean'],
            'days_before_value' => ['nullable', 'integer', 'min:0', 'max:365'],
            'condition_duration' => ['nullable', 'boolean'],
            'min_nights' => ['nullable', 'integer', 'min:1', 'max:365'],
            'condition_package_amount' => ['nullable', 'boolean'],
            'min_package_amount' => ['nullable', 'numeric', 'min:0'],
            'condition_date_ranges' => ['nullable', 'boolean'],
            'include_flight_cost' => ['nullable', 'boolean'],
            'include_min_first_instalment' => ['nullable', 'boolean'],
        ]);

        $parts = [];
        foreach ($validated['rules'] as $rule) {
            $share = rtrim(rtrim(number_format((float) $rule['share'], 2, '.', ''), '0'), '.');
            $offset = (int) $rule['offset'];
            $ref = $rule['reference'];

            if ($offset === 0) {
                $parts[] = "{$share}% on {$ref}";
            } elseif ($offset < 0) {
                $days = abs($offset);
                $unit = $days === 1 ? 'day' : 'days';
                $parts[] = "{$share}% {$days} {$unit} before {$ref}";
            } else {
                $unit = $offset === 1 ? 'day' : 'days';
                $parts[] = "{$share}% {$offset} {$unit} after {$ref}";
            }
        }

        $conditions = [];
        if ($request->boolean('condition_days_before')) {
            $conditions[] = 'Days before trip start >= '.(int) ($validated['days_before_value'] ?? 0);
        }
        if ($request->boolean('condition_duration')) {
            $conditions[] = 'Duration >= '.(int) ($validated['min_nights'] ?? 1).'N';
        }
        if ($request->boolean('condition_package_amount')) {
            $amt = number_format((float) ($validated['min_package_amount'] ?? 0), 2, '.', '');
            $conditions[] = "Package > INR {$amt}";
        }
        if ($request->boolean('condition_date_ranges')) {
            $conditions[] = 'Specific Trip Start Date Ranges';
        }

        $title = implode(' • ', $parts);
        $conditionSummary = $conditions !== [] ? implode(' • ', $conditions) : 'All Packages';

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'customer-payment-preferences',
                'title' => $title,
                'code' => $conditionSummary,
                'description' => $title,
                'meta' => [
                    'conditions' => $conditions,
                    'condition_summary' => $conditionSummary,
                    'include_flight_cost' => $request->boolean('include_flight_cost'),
                    'include_min_first_instalment' => $request->boolean('include_min_first_instalment'),
                    'rules' => $validated['rules'],
                    'used_in' => 0,
                ],
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.customer-payment-preferences')
            ->with('status', 'Customer payment preference saved.');
    }

    public function supplierPaymentPreferences(Request $request): View
    {
        $category = (string) $request->query('category', 'package');
        if (! in_array($category, ['package', 'hotel', 'activity', 'transport'], true)) {
            $category = 'package';
        }

        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-supplier-payment-preferences', [
            'organization' => $this->currentOrganization(),
            'category' => $category,
            'items' => $this->moduleItems('supplier-payment-preferences:'.$category, $q),
            'search' => $q,
        ]);
    }

    public function createSupplierPaymentPreference(Request $request): View
    {
        $category = (string) $request->query('category', 'package');
        if (! in_array($category, ['package', 'hotel', 'activity', 'transport'], true)) {
            $category = 'package';
        }

        return $this->renderScreen('org-supplier-payment-preferences-new', [
            'category' => $category,
        ]);
    }

    public function storeSupplierPaymentPreference(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:package,hotel,activity,transport'],
            'rules' => ['required', 'array', 'min:1'],
            'rules.*.reference' => ['required', 'string', 'max:100'],
            'rules.*.offset' => ['required', 'integer', 'min:-365', 'max:365'],
            'rules.*.share' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $parts = [];
        foreach ($validated['rules'] as $rule) {
            $share = rtrim(rtrim(number_format((float) $rule['share'], 2, '.', ''), '0'), '.');
            $offset = (int) $rule['offset'];
            $ref = $rule['reference'];

            if ($offset === 0) {
                $parts[] = "{$share}% on {$ref}";
            } elseif ($offset < 0) {
                $days = abs($offset);
                $unit = $days === 1 ? 'day' : 'days';
                $parts[] = "{$share}% {$days} {$unit} before {$ref}";
            } else {
                $unit = $offset === 1 ? 'day' : 'days';
                $parts[] = "{$share}% {$offset} {$unit} after {$ref}";
            }
        }

        $description = implode(', ', $parts);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'supplier-payment-preferences:'.$validated['category'],
                'title' => $description,
                'code' => strtoupper($validated['category']),
                'description' => $description,
                'meta' => [
                    'category' => $validated['category'],
                    'rules' => $validated['rules'],
                    'suppliers_count' => 0,
                ],
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.supplier-payment-preferences', ['category' => $validated['category']])
            ->with('status', 'Payment preference added.');
    }

    public function tourists(Request $request): View
    {
        $tab = $request->query('tab', 'all') === 'profiles' ? 'profiles' : 'all';
        $q = trim((string) $request->query('q', ''));

        $trips = $this->safeCollection('trips', function () use ($q) {
            $query = Trip::latest();
            if ($q !== '') {
                $query->where(fn ($sub) => $sub->where('guest_name', 'like', "%{$q}%")
                    ->orWhere('destination', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%"));
            }

            return $query->get();
        });

        return $this->renderScreen('org-tourists', [
            'organization' => $this->currentOrganization(),
            'activeTab' => $tab,
            'trips' => $trips,
            'items' => $this->moduleItems('tourists', $q),
            'search' => $q,
        ]);
    }

    public function createTouristProfile(): View
    {
        return $this->renderScreen('org-tourists-new');
    }

    public function storeTouristProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'salutation' => ['nullable', 'string', 'max:30'],
            'dob' => ['nullable', 'string', 'max:50'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'phone_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'origin_city' => ['nullable', 'string', 'max:120'],
            'meal_pref' => ['nullable', 'string', 'max:100'],
            'preferred_stay' => ['nullable', 'string', 'max:100'],
            'language_pref' => ['nullable', 'string', 'max:100'],
            'preferred_airport' => ['nullable', 'string', 'max:100'],
            'flight_class' => ['nullable', 'string', 'max:100'],
            'anniversary_date' => ['nullable', 'string', 'max:50'],
            'smoking' => ['nullable', 'string', 'max:50'],
            'tags' => ['nullable', 'string', 'max:255'],
            'passport_number' => ['nullable', 'string', 'max:80'],
            'passport_expiry' => ['nullable', 'string', 'max:50'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'tax_details' => ['nullable', 'string', 'max:120'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $displayName = trim(($validated['salutation'] ?? '').' '.$validated['name']);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => 'tourists',
                'title' => $displayName,
                'code' => ! empty($validated['phone']) ? trim(($validated['phone_code'] ?? '91-IN').' '.$validated['phone']) : null,
                'description' => $validated['origin_city'] ?? null,
                'meta' => $validated,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return redirect()->route('crm.organization.tourists', ['tab' => 'profiles'])
            ->with('status', 'Tourist profile saved.');
    }

    public function reportActivities(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return $this->renderScreen('org-report-activities', [
            'organization' => $this->currentOrganization(),
            'items' => $this->moduleItems('report-activities', $q),
            'search' => $q,
        ]);
    }

    public function storeItem(Request $request, string $module): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        if (Schema::hasTable('organization_items')) {
            OrganizationItem::create([
                'module' => $module,
                'title' => $validated['title'],
                'code' => $validated['code'] ?? null,
                'description' => $validated['description'] ?? null,
                'created_by' => $request->user()?->name ?? 'Company Admin',
            ]);
        }

        return back()->with('status', 'Record added successfully.');
    }

    public function toggleItem(OrganizationItem $item): RedirectResponse
    {
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('status', 'Status updated.');
    }

    public function destroyItem(OrganizationItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('status', 'Record removed.');
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .sup-shell { display: flex; min-height: calc(100vh - 56px); background: #f8fafc; }
  .sup-sidebar { width: 190px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2e8f0; padding: 14px 0; }
  .sup-sidebar-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 6px 16px; }
  .sup-tab { display: block; padding: 9px 16px; font-size: 13px; color: #475569; text-decoration: none; border-left: 3px solid transparent; transition: all .15s; }
  .sup-tab:hover { background: #f1f5f9; color: #0f172a; }
  .sup-tab.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
  .sup-main { flex: 1; min-width: 0; padding: 20px 24px; }
  .sup-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
  .sup-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .sup-toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .sup-search-box { display: flex; align-items: center; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; height: 36px; min-width: 240px; }
  .sup-search-box input { border: none; outline: none; font-size: 13px; width: 100%; background: transparent; color: #0f172a; }
  .sup-select { height: 36px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; font-size: 13px; background: #fff; color: #0f172a; white-space: nowrap; }
  .sup-subbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-size: 12px; color: #64748b; }
  .sup-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 2px rgba(15,23,42,.03); }
  .sup-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .sup-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .sup-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .sup-table tr:hover td { background: #f8fafc; }
  .sup-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
  .sup-btn-blue { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; }
  .sup-btn-blue:hover { background: #1d4ed8; }
  .sup-btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
  .sup-btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
  .sup-btn-danger { display: inline-flex; align-items: center; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; cursor: pointer; }
  .sup-badge-on { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .sup-badge-off { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .sup-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 16px; }
  .sup-modal-backdrop.open { display: flex; }
  .sup-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 560px; max-height: 92vh; overflow-y: auto; box-shadow: 0 20px 25px -5px rgba(0,0,0,.15); }
  .sup-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #e2e8f0; }
  .sup-modal-hd h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
  .sup-modal-bd { padding: 18px 20px; }
  .sup-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .sup-field { margin-bottom: 12px; }
  .sup-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .sup-field input, .sup-field select, .sup-field textarea { width: 100%; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #0f172a; box-sizing: border-box; }
</style>
@endpush

@php
  $category = $category ?? 'tour_package';
  $pageTitle = $pageTitle ?? 'Suppliers';
  $suppliers = $suppliers ?? collect();
  $search = $search ?? '';
  $status = $status ?? 'all';
  $navItems = [
    'tour_package' => ['route' => 'crm.suppliers.tour-package', 'label' => 'Tour Package'],
    'transport' => ['route' => 'crm.suppliers.transport', 'label' => 'Transport'],
    'activity' => ['route' => 'crm.suppliers.activity', 'label' => 'Activity'],
    'hotel' => ['route' => 'crm.suppliers.hotel', 'label' => 'Hotel'],
    'visa' => ['route' => 'crm.suppliers.visa', 'label' => 'Visa'],
  ];
  $currentRoute = $navItems[$category]['route'] ?? 'crm.suppliers.tour-package';
@endphp

<div class="sup-shell">
  <aside class="sup-sidebar">
    <div class="sup-sidebar-title">Suppliers</div>
    @foreach($navItems as $key => $item)
      <a href="{{ route($item['route']) }}" class="sup-tab {{ $category === $key ? 'active' : '' }}">{{ $item['label'] }}</a>
    @endforeach
  </aside>

  <main class="sup-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <div class="sup-header">
      <h1 class="sup-title">{{ $pageTitle }}</h1>
      <div class="sup-toolbar">
        <form method="GET" action="{{ route($currentRoute) }}" style="display:flex;gap:8px;align-items:center;">
          <div class="sup-search-box">
            <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search supplier, contact, city...">
          </div>
          <select name="status" class="sup-select" onchange="this.form.submit()">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
        </form>
        <a href="{{ route('crm.suppliers.export', ['category' => $category]) }}" class="sup-btn-outline">&#8681; Download</a>
        <button type="button" class="sup-btn-blue" onclick="document.getElementById('addSupplierModal').classList.add('open')">+ Add Supplier</button>
      </div>
    </div>

    <div class="sup-subbar">
      <div>Showing {{ $suppliers->count() ? '1 - ' . $suppliers->count() : '0' }} of {{ $suppliers->count() }} Items</div>
      <div>Category: <strong>{{ $navItems[$category]['label'] ?? ucfirst($category) }}</strong></div>
    </div>

    <div class="sup-card">
      <table class="sup-table">
        <thead>
          <tr>
            <th>Supplier Name</th>
            <th>Contact Person</th>
            <th>Phone &amp; Email</th>
            <th>City</th>
            <th>GST Number</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($suppliers as $sup)
            <tr>
              <td>
                <a href="{{ route('crm.suppliers.show', $sup) }}" style="font-weight:600;color:#0284c7;text-decoration:none;">{{ $sup->name }}</a>
                @if($sup->address)<div class="sup-sub">{{ Str::limit($sup->address, 45) }}</div>@endif
              </td>
              <td>{{ $sup->contact_person ?: '—' }}</td>
              <td>
                <div>{{ $sup->phone ?: '—' }}</div>
                @if($sup->email)<div class="sup-sub">{{ $sup->email }}</div>@endif
              </td>
              <td>{{ $sup->city ?: '—' }}</td>
              <td>{{ $sup->gst_number ?: '—' }}</td>
              <td><span class="{{ $sup->is_active ? 'sup-badge-on' : 'sup-badge-off' }}">{{ $sup->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.suppliers.update', $sup),
                    'name' => $sup->name,
                    'category' => $sup->category,
                    'contact_person' => $sup->contact_person ?? '',
                    'phone' => $sup->phone ?? '',
                    'email' => $sup->email ?? '',
                    'city' => $sup->city ?? '',
                    'gst_number' => $sup->gst_number ?? '',
                    'address' => $sup->address ?? '',
                    'is_active' => (bool) $sup->is_active,
                  ];
                @endphp
                <button type="button" class="sup-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditSupplier(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.suppliers.destroy', $sup) }}" style="display:inline;" onsubmit="return confirm('Delete this supplier?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="sup-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;padding:36px;color:#64748b;">
                No {{ strtolower($pageTitle) }} found. Click "+ Add Supplier" to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Add Supplier Modal -->
<div id="addSupplierModal" class="sup-modal-backdrop{{ request()->routeIs('travelcrm.create.*') && ! session('success') && ! $errors->any() ? ' open' : '' }}">
  <div class="sup-modal">
    <div class="sup-modal-hd">
      <h3>Add {{ $navItems[$category]['label'] ?? '' }} Supplier</h3>
      <button type="button" onclick="this.closest('.sup-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.suppliers.store') }}">
      @csrf
      <input type="hidden" name="category" value="{{ $category }}">
      <div class="sup-modal-bd">
        <div class="sup-form-grid">
          <div class="sup-field"><label>Supplier Name *</label><input type="text" name="name" required></div>
          <div class="sup-field"><label>Contact Person</label><input type="text" name="contact_person"></div>
          <div class="sup-field"><label>Phone</label><input type="text" name="phone"></div>
          <div class="sup-field"><label>Email</label><input type="email" name="email"></div>
          <div class="sup-field"><label>City</label><input type="text" name="city"></div>
          <div class="sup-field"><label>GST Number</label><input type="text" name="gst_number"></div>
        </div>
        <div class="sup-field"><label>Address</label><textarea name="address" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="sup-btn-blue">Save Supplier</button>
          <button type="button" class="sup-btn-outline" onclick="this.closest('.sup-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Edit Supplier Modal -->
<div id="editSupplierModal" class="sup-modal-backdrop">
  <div class="sup-modal">
    <div class="sup-modal-hd">
      <h3>Edit Supplier</h3>
      <button type="button" onclick="this.closest('.sup-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editSupplierForm" method="POST">
      @csrf
      @method('PUT')
      <div class="sup-modal-bd">
        <div class="sup-form-grid">
          <div class="sup-field"><label>Supplier Name *</label><input type="text" name="name" id="esName" required></div>
          <div class="sup-field">
            <label>Category *</label>
            <select name="category" id="esCategory" required>
              @foreach($navItems as $k => $it)
                <option value="{{ $k }}">{{ $it['label'] }}</option>
              @endforeach
            </select>
          </div>
          <div class="sup-field"><label>Contact Person</label><input type="text" name="contact_person" id="esContact"></div>
          <div class="sup-field"><label>Phone</label><input type="text" name="phone" id="esPhone"></div>
          <div class="sup-field"><label>Email</label><input type="email" name="email" id="esEmail"></div>
          <div class="sup-field"><label>City</label><input type="text" name="city" id="esCity"></div>
          <div class="sup-field"><label>GST Number</label><input type="text" name="gst_number" id="esGst"></div>
        </div>
        <div class="sup-field"><label>Address</label><textarea name="address" id="esAddress" rows="2"></textarea></div>
        <div class="sup-field"><label><input type="checkbox" name="is_active" value="1" id="esActive" style="width:auto;margin-right:6px;"> Active</label></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="sup-btn-blue">Update Supplier</button>
          <button type="button" class="sup-btn-outline" onclick="this.closest('.sup-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openEditSupplier(d) {
  document.getElementById('editSupplierForm').action = d.action;
  document.getElementById('esName').value = d.name;
  document.getElementById('esCategory').value = d.category;
  document.getElementById('esContact').value = d.contact_person;
  document.getElementById('esPhone').value = d.phone;
  document.getElementById('esEmail').value = d.email;
  document.getElementById('esCity').value = d.city;
  document.getElementById('esGst').value = d.gst_number;
  document.getElementById('esAddress').value = d.address;
  document.getElementById('esActive').checked = d.is_active;
  document.getElementById('editSupplierModal').classList.add('open');
}
</script>
@endpush

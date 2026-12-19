@php
    $records = $items ?? collect();
    $modalId = 'orgModal_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $moduleKey);
@endphp

<div class="org-toolbar">
    <h2 class="org-page-title">{{ $pageTitle }}</h2>
    <div class="org-toolbar-actions">
        <form method="GET" action="{{ $searchAction }}" style="margin:0;">
            <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
        </form>
        <button type="button" class="org-btn-primary" onclick="document.getElementById('{{ $modalId }}').style.display='flex'">
            {{ $buttonLabel }}
        </button>
    </div>
</div>

<div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
    Showing {{ $records->count() }} {{ $records->count() === 1 ? 'Item' : 'Items' }}
</div>

<div class="org-table-card">
    <table class="org-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Code / Key</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created By</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    <td><strong>{{ $record->title }}</strong></td>
                    <td>
                        @if ($record->code)
                            <code style="background:#f1f5f9;padding:2px 6px;border-radius:4px;font-size:12px;">{{ $record->code }}</code>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </td>
                    <td style="max-width:340px;">{{ $record->description ?: '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('crm.organization.items.toggle', $record) }}" style="margin:0;">
                            @csrf
                            <button type="submit" style="border:0;border-radius:999px;padding:2px 10px;font-size:11.5px;font-weight:600;cursor:pointer;{{ $record->is_active ? 'background:#ecfdf5;color:#065f46;' : 'background:#f1f5f9;color:#64748b;' }}">
                                {{ $record->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td>{{ $record->created_by ?: 'Company Admin' }}</td>
                    <td style="text-align:right;">
                        <form method="POST" action="{{ route('crm.organization.items.destroy', $record) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:28px;text-align:center;color:#64748b;">
                        No {{ strtolower($pageTitle) }} added yet. Click <strong>{{ $buttonLabel }}</strong> to create one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="{{ $modalId }}" class="org-modal-backdrop" role="dialog" aria-modal="true">
    <div class="org-modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 style="margin:0;font-size:16px;font-weight:700;">{{ $buttonLabel }}</h3>
            <button type="button" onclick="document.getElementById('{{ $modalId }}').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:16px;">×</button>
        </div>
        <form method="POST" action="{{ route('crm.organization.items.store', $moduleKey) }}">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Title</label>
                <input name="title" type="text" required placeholder="{{ $titlePlaceholder ?? 'Enter title...' }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Code / Short Label</label>
                <input name="code" type="text" placeholder="{{ $codePlaceholder ?? 'Optional short code' }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Description / Details</label>
                <textarea name="description" rows="3" placeholder="Optional details..." style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('{{ $modalId }}').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                <button type="submit" class="org-btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

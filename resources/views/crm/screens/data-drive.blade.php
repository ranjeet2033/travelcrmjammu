@extends('layouts.travelcrm')

@section('title', 'Data Drive')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $items = $items ?? collect();
  $search = $search ?? '';
  $folder = $folder ?? '';
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'data-drive'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Data Drive</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.data-drive') }}" style="display:flex;gap:8px;align-items:center;">
          <div class="srv-search-box">
            <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search files & folders...">
          </div>
          <select name="folder" class="srv-select" onchange="this.form.submit()">
            <option value="">All Folders</option>
            @foreach(['General', 'Brochures', 'Contracts', 'Itineraries', 'Policies'] as $f)
              <option value="{{ $f }}" {{ $folder === $f ? 'selected' : '' }}>{{ $f }}</option>
            @endforeach
          </select>
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addDriveModal').classList.add('open')">+ Upload Document</button>
      </div>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Document Title</th>
            <th>Folder</th>
            <th>File / Link</th>
            <th>Uploaded By</th>
            <th>Date</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $item)
            <tr>
              <td>
                <div style="font-weight:600;color:#0f172a;">{{ $item->title }}</div>
                @if($item->description)<div class="srv-sub">{{ $item->description }}</div>@endif
              </td>
              <td><span class="srv-badge-off">{{ $item->code ?: 'General' }}</span></td>
              <td>
                @if(!empty($item->meta['file_name']))
                  {{ $item->meta['file_name'] }}
                @elseif(!empty($item->meta['external_url']))
                  External Link
                @else
                  —
                @endif
              </td>
              <td>{{ $item->created_by ?: 'System' }}</td>
              <td>{{ $item->created_at?->format('d M, Y') }}</td>
              <td style="text-align:right;white-space:nowrap;">
                <a href="{{ route('crm.services.data-drive.download', $item) }}" class="srv-btn-outline">Open / Download</a>
                <form method="POST" action="{{ route('crm.services.data-drive.destroy', $item) }}" style="display:inline;" onsubmit="return confirm('Delete this document?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:36px;color:#64748b;">No documents in Data Drive yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addDriveModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Upload to Data Drive</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.data-drive.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-field"><label>Document Title *</label><input type="text" name="title" required></div>
        <div class="srv-field">
          <label>Folder</label>
          <select name="folder">
            <option value="General">General</option>
            <option value="Brochures">Brochures</option>
            <option value="Contracts">Contracts</option>
            <option value="Itineraries">Itineraries</option>
            <option value="Policies">Policies</option>
          </select>
        </div>
        <div class="srv-field"><label>Upload File (max 10MB)</label><input type="file" name="file"></div>
        <div class="srv-field"><label>Or External URL</label><input type="url" name="external_url" placeholder="https://..."></div>
        <div class="srv-field"><label>Description</label><textarea name="description" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Document</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

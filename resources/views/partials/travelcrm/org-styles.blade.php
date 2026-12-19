<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
    .org-wrap {
        background: #ffffff;
        min-height: calc(100vh - 96px);
    }
    .org-banner {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .org-banner-logo {
        width: 54px;
        height: 54px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fffbeb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }
    .org-banner-title {
        font-size: 19px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 3px;
    }
    .org-banner-title span {
        font-weight: 400;
        font-size: 14px;
        color: #64748b;
    }
    .org-banner-meta {
        font-size: 12.5px;
        color: #475569;
    }
    .org-top-tabs {
        display: flex;
        gap: 24px;
        padding: 0 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        list-style: none;
        margin: 0;
    }
    .org-top-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 12px 2px;
        font-size: 13.5px;
        font-weight: 500;
        color: #64748b;
        text-decoration: none;
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
    }
    .org-top-tab:hover {
        color: #0f172a;
    }
    .org-top-tab.is-active {
        color: #2563eb;
        font-weight: 600;
        border-bottom-color: #2563eb;
    }
    .org-body-grid {
        display: grid;
        grid-template-columns: 230px minmax(0, 1fr);
        min-height: calc(100vh - 210px);
    }
    @media (max-width: 820px) {
        .org-body-grid {
            grid-template-columns: 1fr;
        }
    }
    .org-sidebar {
        border-right: 1px solid #e2e8f0;
        background: #ffffff;
        padding: 14px 10px;
    }
    .org-side-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .org-side-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        border-left: 3px solid transparent;
    }
    .org-side-link:hover {
        background: #f8fafc;
        color: #0f172a;
    }
    .org-side-link.is-active {
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
        border-left-color: #2563eb;
    }
    .org-new-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 999px;
        background: #16a34a;
        color: #ffffff;
    }
    .org-main {
        padding: 22px 24px 36px;
        background: #ffffff;
        min-width: 0;
    }
    .org-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }
    .org-page-title {
        font-size: 19px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .org-toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .org-search-input {
        height: 36px;
        width: 240px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0 12px;
        font-size: 13px;
        color: #0f172a;
        background: #ffffff;
    }
    .org-btn-primary {
        display: inline-flex;
        align-items: center;
        height: 36px;
        padding: 0 16px;
        border: 0;
        border-radius: 6px;
        background: #3b66f5;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }
    .org-btn-primary:hover {
        background: #2f56dc;
    }
    .org-table-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow-x: auto;
        background: #ffffff;
    }
    .org-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .org-table th {
        text-align: left;
        padding: 11px 14px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #475569;
    }
    .org-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        vertical-align: middle;
    }
    .org-table tr:last-child td {
        border-bottom: 0;
    }
    .org-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, 0.55);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .org-modal {
        width: 100%;
        max-width: 460px;
        background: #ffffff;
        border-radius: 10px;
        padding: 22px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
    }
    html[data-theme="dark"] .org-wrap,
    html[data-theme="dark"] .org-banner,
    html[data-theme="dark"] .org-top-tabs,
    html[data-theme="dark"] .org-sidebar,
    html[data-theme="dark"] .org-main,
    html[data-theme="dark"] .org-table-card,
    html[data-theme="dark"] .org-modal {
        background: #111827 !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .org-banner-title,
    html[data-theme="dark"] .org-page-title {
        color: #f8fafc !important;
    }
    html[data-theme="dark"] .org-table th {
        background: #1e293b !important;
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }
    html[data-theme="dark"] .org-table td {
        color: #e2e8f0 !important;
        border-color: #1e293b !important;
    }
</style>

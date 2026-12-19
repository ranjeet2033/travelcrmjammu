<style>
    .crm-settings-shell {
        max-width: 1040px;
        margin: 0 auto;
        padding: 24px 20px 40px;
    }
    .crm-settings-header {
        margin-bottom: 18px;
    }
    .crm-settings-header h1 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 4px;
        color: #0f172a;
    }
    .crm-settings-header p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }
    .crm-settings-layout {
        display: grid;
        grid-template-columns: 250px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 768px) {
        .crm-settings-layout {
            grid-template-columns: 1fr;
        }
    }
    .crm-settings-sidebar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .crm-settings-tabs {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 0;
        margin: 0;
        list-style: none;
    }
    .crm-settings-tab {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 7px;
        font-size: 13.5px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        border-left: 3px solid transparent;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .crm-settings-tab:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .crm-settings-tab.is-active {
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
        border-left-color: #2563eb;
    }
    .crm-settings-content {
        min-width: 0;
    }
    .crm-beta-pill {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 2px 6px;
        border-radius: 999px;
        background: #fef3c7;
        color: #92400e;
    }
    .crm-settings-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        margin-bottom: 18px;
    }
    .crm-settings-card-title {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 4px;
    }
    .crm-settings-card-sub {
        font-size: 13px;
        color: #64748b;
        margin: 0 0 18px;
    }
    .crm-profile-banner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    .crm-profile-identity {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .crm-avatar-circle {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        font-size: 18px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .crm-role-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1e40af;
        margin-left: 6px;
    }
    .crm-business-box {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
    }
    .crm-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
    }
    .crm-field-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .crm-input {
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 0 12px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .crm-input:focus,
    .crm-textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .crm-textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 10px 12px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        resize: vertical;
    }
    .crm-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        padding: 0 18px;
        border: 0;
        border-radius: 7px;
        background: #2563eb;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }
    .crm-btn-primary:hover {
        background: #1d4ed8;
    }
    .crm-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 38px;
        padding: 0 16px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #ffffff;
        color: #334155;
        font-size: 13.5px;
        font-weight: 500;
        text-decoration: none;
    }
    .crm-btn-secondary:hover {
        background: #f8fafc;
    }
    .crm-theme-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 16px;
        margin-top: 8px;
    }
    .crm-theme-card {
        display: block;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        cursor: pointer;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .crm-theme-card:has(input:checked) {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .crm-theme-preview {
        height: 74px;
        border-radius: 7px;
        padding: 10px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .crm-theme-preview.is-light {
        background: #f8fafc;
    }
    .crm-theme-preview.is-dark {
        background: #0f172a;
        border-color: #334155;
    }
    .crm-alert-ok {
        margin-bottom: 16px;
        padding: 11px 14px;
        border-radius: 8px;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        font-size: 13px;
    }
    .crm-alert-err {
        margin-bottom: 16px;
        padding: 11px 14px;
        border-radius: 8px;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 13px;
    }
    html[data-theme="dark"] .crm-settings-header h1,
    html[data-theme="dark"] .crm-settings-card-title,
    html[data-theme="dark"] .crm-field-label {
        color: #f1f5f9 !important;
    }
    html[data-theme="dark"] .crm-settings-card,
    html[data-theme="dark"] .crm-settings-sidebar,
    html[data-theme="dark"] .crm-business-box,
    html[data-theme="dark"] .crm-btn-secondary {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    html[data-theme="dark"] .crm-settings-tab {
        color: #94a3b8;
    }
    html[data-theme="dark"] .crm-settings-tab.is-active {
        background: #1e3a8a;
        color: #dbeafe;
        border-left-color: #60a5fa;
    }
</style>

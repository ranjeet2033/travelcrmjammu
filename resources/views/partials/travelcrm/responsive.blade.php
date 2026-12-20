<style>
  /* Desktop/Laptop (>= 769px): hide mobile icon helpers so desktop UI is 100% unchanged */
  .mob-ico { display: none; align-items: center; justify-content: center; }

  /* Tablet & Mobile (<= 1023px) */
  @media (max-width: 1023px) {
    html, body {
      max-width: 100%;
      overflow-x: hidden;
    }

    /* Sidebar + Main Shells -> Horizontal Top Pill Bar + Full-width Content */
    .acc-shell,
    .cc-shell,
    .srv-shell,
    .sup-shell {
      flex-direction: column !important;
    }
    .acc-sidebar,
    .cc-sidebar,
    .srv-sidebar,
    .sup-sidebar {
      width: 100% !important;
      border-right: none !important;
      border-bottom: 1px solid #e2e8f0 !important;
      padding: 8px 10px !important;
      display: flex !important;
      flex-wrap: nowrap !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
      gap: 4px;
    }
    .acc-sidebar-title,
    .cc-sidebar-title,
    .srv-sidebar-title,
    .sup-sidebar-title,
    .acc-divider,
    .cc-divider {
      display: none !important;
    }
    .acc-tab,
    .cc-tab,
    .srv-tab,
    .sup-tab {
      flex: 0 0 auto;
      white-space: nowrap;
      border-left: none !important;
      border-bottom: 2px solid transparent;
      border-radius: 6px;
      padding: 7px 12px !important;
    }
    .acc-tab.active,
    .cc-tab.active,
    .srv-tab.active,
    .sup-tab.active {
      border-left: none !important;
      border-bottom-color: #2563eb;
    }

    .acc-main,
    .cc-main,
    .srv-main,
    .sup-main {
      padding: 14px 14px 28px !important;
    }

    /* Horizontal Table Scroll */
    .acc-card,
    .cc-card,
    .srv-card,
    .sup-card,
    .ts-card,
    .dt-card {
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
    }
    .acc-table,
    .cc-table,
    .srv-table,
    .sup-table,
    .ts-table,
    .dt-table {
      min-width: 620px;
    }
    .replica .ui-15,
    .replica .ui-21,
    .replica .ui-22 {
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
    }

    /* Stack Multi-Column Grids */
    .acc-kpi-grid,
    .acc-summary-grid,
    .acc-form-grid,
    .srv-form-grid,
    .sup-form-grid,
    .acc-split,
    .na-split,
    .dt-grid,
    .ts-grid {
      grid-template-columns: 1fr !important;
      gap: 12px !important;
    }
  }

  /* Compact Single-Row Mobile Appbar & Cards (<= 768px) */
  @media (max-width: 768px) {
    .appbar {
      display: flex !important;
      flex-wrap: nowrap !important;
      align-items: center !important;
      justify-content: space-between !important;
      height: 52px !important;
      padding: 0 10px !important;
      gap: 4px !important;
      overflow: visible !important;
    }
    .appbar .jg-brand-text,
    .appbar .desk-lbl,
    .appbar .tripsearch,
    .appbar .nav-hide-mob {
      display: none !important;
    }
    .appbar .mob-ico {
      display: inline-flex !important;
    }
    .appbar summary,
    .appbar > a {
      padding: 6px !important;
      font-size: 13px !important;
      white-space: nowrap;
    }
    .appbar .dropdown {
      position: fixed !important;
      left: 10px !important;
      right: 10px !important;
      top: 54px !important;
      width: auto !important;
      max-height: 70vh;
      overflow-y: auto;
      z-index: 9999 !important;
    }

    /* Dashboard & General Mobile Card Spacing */
    .dash-wrap,
    .replica > main,
    .ts-wrap,
    .dt-wrap,
    .na-wrap,
    .ma-wrap {
      padding-left: 12px !important;
      padding-right: 12px !important;
    }
    .dash-grid,
    .dash-row,
    .dash-cards {
      grid-template-columns: 1fr !important;
      gap: 12px !important;
    }

    .acc-header,
    .cc-header,
    .srv-header,
    .sup-header,
    .ts-topbar,
    .dt-topbar,
    .na-topbar,
    .ma-topbar {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 10px !important;
      padding-left: 14px !important;
      padding-right: 14px !important;
    }
    .acc-toolbar,
    .cc-toolbar,
    .srv-toolbar,
    .sup-toolbar {
      width: 100%;
    }
    .acc-search-box,
    .cc-search-box,
    .srv-search-box,
    .sup-search-box {
      min-width: 0 !important;
      width: 100% !important;
      flex: 1 1 100%;
    }
    .cc-kpi-row {
      gap: 14px 20px !important;
    }
    .acc-modal,
    .cc-modal,
    .srv-modal,
    .sup-modal {
      max-width: calc(100vw - 20px) !important;
      max-height: 84vh !important;
    }

    /* Trips & New Query mobile fixes */
    .trp-shell {
      grid-template-columns: minmax(0, 1fr) !important;
      width: 100% !important;
      max-width: 100% !important;
    }
    .trp-sidebar {
      min-width: 0 !important;
      max-width: 100% !important;
      display: flex !important;
      flex-wrap: nowrap !important;
      align-items: center !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
      gap: 6px;
      padding: 10px 12px !important;
      border-right: none !important;
      border-bottom: 1px solid #e2e8f0;
      box-sizing: border-box;
    }
    .trp-main {
      min-width: 0 !important;
      max-width: 100% !important;
      padding: 14px 12px 28px !important;
      box-sizing: border-box;
    }
    .trp-side-label { display: none !important; }
    .trp-side-link { flex: 0 0 auto; white-space: nowrap; margin-bottom: 0 !important; height: auto !important; }
    .trp-search { min-width: 0 !important; width: 100% !important; flex: 1 1 100%; box-sizing: border-box; }
    .trp-card { min-width: 0 !important; max-width: 100% !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch; }
    .trp-table { min-width: 680px; }
    .nq-wrap { padding: 0 12px !important; margin: 14px auto 32px !important; }
    .nq-section { padding: 16px 14px !important; gap: 14px !important; }
    .nq-grid-3,
    .nq-grid-2 {
      grid-template-columns: 1fr !important;
    }

    /* Settings mobile fixes */
    .replica {
      max-width: 100% !important;
      overflow-x: hidden !important;
    }
    .crm-settings-shell {
      padding: 14px 12px 28px !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box;
    }
    .crm-settings-layout {
      grid-template-columns: minmax(0, 1fr) !important;
      width: 100% !important;
      max-width: 100% !important;
    }
    .crm-settings-sidebar,
    .crm-settings-content {
      min-width: 0 !important;
      max-width: 100% !important;
      box-sizing: border-box;
    }
    .crm-settings-card {
      padding: 16px 14px !important;
      max-width: 100% !important;
      box-sizing: border-box;
      overflow: hidden;
    }
    .crm-settings-tabs {
      flex-direction: row !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch;
      padding-bottom: 4px;
      max-width: 100% !important;
    }
    .crm-settings-tab {
      flex: 0 0 auto;
      white-space: nowrap;
      border-left: none !important;
      border-bottom: 2px solid transparent;
    }
    .crm-settings-tab.is-active {
      border-left-color: transparent !important;
      border-bottom-color: #2563eb;
    }
    .crm-form-grid {
      grid-template-columns: 1fr !important;
    }
    .crm-input,
    .crm-textarea,
    .crm-business-box {
      max-width: 100% !important;
      box-sizing: border-box !important;
    }

    .basefoot {
      padding: 12px 14px !important;
      font-size: 11.5px !important;
      text-align: center;
      line-height: 1.5;
    }
  }
</style>

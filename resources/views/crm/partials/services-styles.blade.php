<style>
  .srv-shell { display: flex; min-height: calc(100vh - 56px); background: #f8fafc; }
  .srv-sidebar { width: 190px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2e8f0; padding: 14px 0; }
  .srv-sidebar-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 6px 16px; }
  .srv-tab { display: block; padding: 9px 16px; font-size: 13px; color: #475569; text-decoration: none; border-left: 3px solid transparent; transition: all .15s; }
  .srv-tab:hover { background: #f1f5f9; color: #0f172a; }
  .srv-tab.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
  .srv-main { flex: 1; min-width: 0; padding: 20px 24px; }
  .srv-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
  .srv-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .srv-toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .srv-search-box { display: flex; align-items: center; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; height: 36px; min-width: 240px; }
  .srv-search-box input { border: none; outline: none; font-size: 13px; width: 100%; background: transparent; color: #0f172a; }
  .srv-select { height: 36px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; font-size: 13px; background: #fff; color: #0f172a; white-space: nowrap; }
  .srv-subbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-size: 12px; color: #64748b; }
  .srv-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 2px rgba(15,23,42,.03); }
  .srv-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .srv-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .srv-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .srv-table tr:hover td { background: #f8fafc; }
  .srv-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
  .srv-btn-blue { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; }
  .srv-btn-blue:hover { background: #1d4ed8; }
  .srv-btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
  .srv-btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
  .srv-btn-danger { display: inline-flex; align-items: center; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; cursor: pointer; }
  .srv-badge-on { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .srv-badge-off { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .srv-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 16px; }
  .srv-modal-backdrop.open { display: flex; }
  .srv-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 580px; max-height: 92vh; overflow-y: auto; box-shadow: 0 20px 25px -5px rgba(0,0,0,.15); }
  .srv-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #e2e8f0; }
  .srv-modal-hd h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
  .srv-modal-bd { padding: 18px 20px; }
  .srv-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .srv-field { margin-bottom: 12px; }
  .srv-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .srv-field input, .srv-field select, .srv-field textarea { width: 100%; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #0f172a; box-sizing: border-box; }
</style>

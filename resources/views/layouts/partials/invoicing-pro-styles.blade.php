<style>
    :root {
        --ip-sidebar: 260px;
        --ip-primary: #1e2a4a;
        --ip-accent: #6c63ff;
        --ip-active-bg: #f0edff;
        --ip-table-head: #ebe6f7;
    }
    body { background: #f4f6f9; font-family: 'Segoe UI', system-ui, sans-serif; }
    .ip-wrapper { display: flex; min-height: 100vh; }
    .ip-sidebar {
        width: var(--ip-sidebar); background: #fff; border-right: 1px solid #e8ecf1;
        position: fixed; top: 0; left: 0; bottom: 0; overflow-y: auto; z-index: 100;
    }
    .ip-brand { padding: 1.25rem 1.5rem; font-weight: 700; font-size: 1.15rem; color: var(--ip-primary); display: flex; align-items: center; gap: .6rem; }
    .ip-brand-icon { width: 32px; height: 32px; display: grid; grid-template-columns: 1fr 1fr; gap: 2px; }
    .ip-brand-icon span { border-radius: 3px; }
    .ip-nav .nav-link {
        color: #5a6474; padding: .65rem 1.5rem; font-size: .92rem; border-right: 3px solid transparent;
        display: flex; align-items: center; gap: .6rem;
    }
    .ip-nav .nav-link:hover { color: var(--ip-primary); background: #f8f9fb; }
    .ip-nav .nav-link.active { color: var(--ip-primary); background: var(--ip-active-bg); border-right-color: var(--ip-accent); font-weight: 600; }
    .ip-nav .nav-link.sub { padding-left: 2.75rem; font-size: .88rem; }
    .ip-nav .nav-link.sub::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #c5c9d2; margin-right: .25rem; }
    .ip-nav .nav-link.sub.active::before { background: var(--ip-accent); }
    .ip-main { margin-left: var(--ip-sidebar); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
    .ip-topbar { background: #fff; border-bottom: 1px solid #e8ecf1; padding: .85rem 1.75rem; display: flex; justify-content: flex-end; align-items: center; gap: 1rem; }
    .ip-user-name { font-weight: 600; color: var(--ip-primary); font-size: .95rem; }
    .ip-content { padding: 1.5rem 1.75rem 3rem; flex: 1; }
    .ip-page-title { font-size: 1.35rem; font-weight: 700; color: var(--ip-primary); }
    .ip-card { background: #fff; border-radius: .75rem; border: 1px solid #e8ecf1; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
    .ip-card-header { padding: 1rem 1.25rem; border-bottom: 1px solid #eef1f5; font-weight: 600; color: var(--ip-primary); }
    .ip-card-body { padding: 1.25rem; }
    .ip-table thead th { background: var(--ip-table-head); color: var(--ip-primary); font-weight: 600; font-size: .85rem; border: none; white-space: nowrap; }
    .ip-table tbody td { font-size: .88rem; vertical-align: middle; }
    .btn-ip-primary { background: var(--ip-primary); color: #fff; border: none; }
    .btn-ip-primary:hover { background: #152038; color: #fff; }
    .stat-card-ip { border-radius: .75rem; border: 1px solid #e8ecf1; background: #fff; padding: 1.25rem; height: 100%; }
    .stat-card-ip .stat-num { font-size: 2.5rem; font-weight: 700; line-height: 1; }
    .stat-card-ip .stat-num.blue { color: #3b82f6; }
    .stat-card-ip .stat-num.green { color: #22c55e; }
    .stat-card-ip .stat-num.orange { color: #f59e0b; }
    .stat-card-ip .stat-num.red { color: #ef4444; }
    .ip-footer { text-align: center; padding: 1rem; color: #9ca3af; font-size: .85rem; }
    .ip-scroll-top { position: fixed; bottom: 1.5rem; right: 1.5rem; width: 42px; height: 42px; border-radius: 50%; background: var(--ip-accent); color: #fff; border: none; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(108,99,255,.35); }
    .menu-toggle { display: none; }
    @media (max-width: 991px) {
        .ip-sidebar { transform: translateX(-100%); transition: transform .3s; }
        .ip-sidebar.show { transform: translateX(0); }
        .ip-main { margin-left: 0; }
        .menu-toggle { display: inline-flex; }
    }
</style>

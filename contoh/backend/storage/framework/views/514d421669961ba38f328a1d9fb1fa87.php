<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Clinic Admin</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
               background: #f0f2f5; color: #333; display: flex; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            width: 240px; min-height: 100vh; background: #1e293b; color: #cbd5e1;
            display: flex; flex-direction: column; flex-shrink: 0; position: fixed; top: 0; left: 0; bottom: 0;
        }
        .sidebar-brand {
            padding: 20px 20px 16px; font-size: 17px; font-weight: 700;
            color: #fff; border-bottom: 1px solid #334155; display: flex; align-items: center; gap: 10px;
        }
        .sidebar-brand svg { flex-shrink: 0; }
        .sidebar-nav { flex: 1; padding: 12px 0; }
        .nav-label { font-size: 10px; font-weight: 600; text-transform: uppercase;
                     letter-spacing: .08em; color: #64748b; padding: 12px 20px 4px; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 20px;
                    color: #94a3b8; text-decoration: none; font-size: 14px; transition: all .15s; }
        .nav-item:hover { background: #334155; color: #fff; }
        .nav-item.active { background: #3b82f6; color: #fff; border-radius: 0; }
        .nav-item svg { flex-shrink: 0; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid #334155; font-size: 13px; }
        .sidebar-footer .admin-name { color: #fff; font-weight: 600; margin-bottom: 4px; }
        .sidebar-footer .admin-email { color: #64748b; font-size: 12px; margin-bottom: 10px; }
        .logout-btn { display: inline-flex; align-items: center; gap: 6px; background: #dc2626;
                      color: #fff; border: none; padding: 7px 14px; border-radius: 6px;
                      font-size: 13px; cursor: pointer; text-decoration: none; }
        .logout-btn:hover { background: #b91c1c; }

        /* ── Main ── */
        .main-wrap { margin-left: 240px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: 14px 28px;
                  display: flex; align-items: center; justify-content: space-between; }
        .topbar-title { font-size: 18px; font-weight: 600; color: #1e293b; }
        .topbar-sub { font-size: 13px; color: #64748b; margin-top: 2px; }
        .content { padding: 28px; flex: 1; }

        /* ── Cards ── */
        .card { background: #fff; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,.08);
                padding: 24px; margin-bottom: 24px; }
        .card-title { font-size: 15px; font-weight: 600; color: #1e293b; margin-bottom: 16px;
                      display: flex; align-items: center; gap: 8px; }

        /* ── Stats row ── */
        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 10px; padding: 20px;
                     box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .stat-label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: .05em; }
        .stat-value { font-size: 28px; font-weight: 700; color: #1e293b; margin-top: 4px; }
        .stat-sub { font-size: 12px; color: #94a3b8; margin-top: 2px; }

        /* ── Table ── */
        .tbl { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tbl th { background: #f8fafc; padding: 10px 12px; text-align: left;
                  border-bottom: 2px solid #e2e8f0; font-weight: 600; color: #475569; font-size: 12px; text-transform: uppercase; }
        .tbl td { padding: 11px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .tbl tr:last-child td { border-bottom: none; }
        .tbl tr:hover td { background: #f8fafc; }

        /* ── Badge ── */
        .badge { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pending   { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #d1fae5; color: #065f46; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }
        .badge-completed { background: #dbeafe; color: #1e40af; }

        /* ── Buttons ── */
        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px;
               border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;
               border: none; text-decoration: none; transition: opacity .15s; }
        .btn:hover { opacity: .85; }
        .btn-sm { padding: 4px 10px; font-size: 12px; }
        .btn-primary { background: #3b82f6; color: #fff; }
        .btn-success { background: #10b981; color: #fff; }
        .btn-danger  { background: #ef4444; color: #fff; }
        .btn-info    { background: #06b6d4; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #475569; }

        /* ── Form controls ── */
        .form-row { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 4px; }
        .form-group label { font-size: 12px; font-weight: 600; color: #475569; }
        .form-control { padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px;
                        font-size: 13px; background: #fff; color: #333; }
        .form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,.15); }

        /* ── Alert ── */
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        /* ── Pagination ── */
        .pagination { display: flex; gap: 4px; margin-top: 16px; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 5px 10px; border-radius: 5px; font-size: 13px;
            border: 1px solid #e2e8f0; text-decoration: none; color: #475569; }
        .pagination .active span { background: #3b82f6; color: #fff; border-color: #3b82f6; }
        .pagination a:hover { background: #f1f5f9; }

        /* ── Chat panel ── */
        .chat-wrap { display: flex; gap: 0; height: 560px; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; }
        .chat-sessions { width: 260px; border-right: 1px solid #e2e8f0; overflow-y: auto; background: #f8fafc; flex-shrink: 0; }
        .chat-sessions-header { padding: 14px 16px; font-weight: 600; font-size: 14px;
                                 border-bottom: 1px solid #e2e8f0; background: #fff; }
        .session-item { padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f1f5f9;
                        transition: background .1s; }
        .session-item:hover { background: #eff6ff; }
        .session-item.active { background: #dbeafe; }
        .session-name { font-weight: 500; font-size: 14px; }
        .session-time { font-size: 11px; color: #94a3b8; margin-top: 2px; }
        .chat-main { flex: 1; display: flex; flex-direction: column; }
        .chat-messages { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 8px; }
        .chat-empty { flex: 1; display: flex; align-items: center; justify-content: center;
                      color: #94a3b8; font-size: 14px; }
        .msg-bubble { max-width: 68%; padding: 8px 12px; border-radius: 12px; font-size: 14px; }
        .msg-bubble.me { align-self: flex-end; background: #3b82f6; color: #fff; border-bottom-right-radius: 3px; }
        .msg-bubble.other { align-self: flex-start; background: #f1f5f9; color: #333; border-bottom-left-radius: 3px; }
        .msg-meta { font-size: 10px; margin-top: 3px; opacity: .7; }
        .chat-input { padding: 12px 16px; border-top: 1px solid #e2e8f0; display: flex; gap: 8px; background: #fff; }
        .chat-input input { flex: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
        .chat-input input:focus { outline: none; border-color: #3b82f6; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .main-wrap { margin-left: 200px; }
        }
    </style>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body>


<aside class="sidebar">
    <div class="sidebar-brand">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M19 3H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2z"/>
            <path d="M12 8v8M8 12h8"/>
        </svg>
        Clinic Admin
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>"
           class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            Dashboard
        </a>
        <a href="<?php echo e(route('admin.appointments')); ?>"
           class="nav-item <?php echo e(request()->routeIs('admin.appointments') ? 'active' : ''); ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
            </svg>
            Appointment
        </a>
        <a href="<?php echo e(route('admin.doctors')); ?>"
           class="nav-item <?php echo e(request()->routeIs('admin.doctors') ? 'active' : ''); ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            Dokter
        </a>
        <a href="<?php echo e(route('admin.chat')); ?>"
           class="nav-item <?php echo e(request()->routeIs('admin.chat') ? 'active' : ''); ?>">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
            </svg>
            Chat Pasien
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-name"><?php echo e(session('admin_user.name', 'Admin')); ?></div>
        <div class="admin-email"><?php echo e(session('admin_user.email', '')); ?></div>
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>


<div class="main-wrap">
    <div class="topbar">
        <div>
            <div class="topbar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></div>
            <div class="topbar-sub"><?php echo $__env->yieldContent('subtitle', 'Clinic App Admin Panel'); ?></div>
        </div>
    </div>
    <div class="content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH C:\Users\BSI\Downloads\269022\269088\backend\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comfort - Ecommerce Control Center</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-border: #1e293b;
            --sidebar-hover: #1e293b;
            --sidebar-text: #94a3b8;
            --primary-orange: #ff6b00;
            --primary-orange-hover: #e05e00;
            --primary-orange-light: #fff7ed;
            --primary-orange-border: #ffedd5;
            --body-bg: #f8fafc;
            --card-bg: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        body { background: var(--body-bg); color: var(--text-dark); display: flex; min-height: 100vh; }

        /* Left Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 100;
            color: #fff;
        }
        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--sidebar-border);
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #ff6b00, #ff8c00);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff;
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3);
            animation: admin-brand-icon-in 650ms cubic-bezier(0.2, 0.8, 0.2, 1) both, admin-brand-icon-pulse 1s ease-in-out 650ms infinite;
            transition: transform 250ms ease, box-shadow 250ms ease;
        }
        .sidebar-brand:hover .brand-icon { transform: translateY(-2px) rotate(-4deg); box-shadow: 0 7px 18px rgba(255, 107, 0, 0.4); }
        .brand-text { animation: admin-brand-text-in 700ms 100ms cubic-bezier(0.2, 0.8, 0.2, 1) both; }
        .brand-text h2 { font-size: 16px; font-weight: 800; color: #fff; line-height: 1.2; letter-spacing: 0.055em; text-transform: uppercase; animation: admin-brand-title-lighting 7s steps(1, end) infinite; }
        .brand-text p { font-size: 11px; color: #64748b; font-weight: 500; }
        @keyframes admin-brand-icon-pulse {
            0%, 100% { transform: scale(1) rotate(0); box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3); }
            45%, 65% { transform: scale(1.16) rotate(8deg); box-shadow: 0 7px 22px rgba(255, 107, 0, 0.75); }
        }
        @keyframes admin-brand-title-lighting {
            0% { color: #ff3b30; text-shadow: 0 0 8px rgba(255, 59, 48, 0.85), 0 0 18px rgba(255, 59, 48, 0.55); }
            14.28% { color: #ff9500; text-shadow: 0 0 8px rgba(255, 149, 0, 0.85), 0 0 18px rgba(255, 149, 0, 0.55); }
            28.56% { color: #ffd60a; text-shadow: 0 0 8px rgba(255, 214, 10, 0.85), 0 0 18px rgba(255, 214, 10, 0.55); }
            42.84% { color: #34c759; text-shadow: 0 0 8px rgba(52, 199, 89, 0.85), 0 0 18px rgba(52, 199, 89, 0.55); }
            57.12% { color: #0a84ff; text-shadow: 0 0 8px rgba(10, 132, 255, 0.85), 0 0 18px rgba(10, 132, 255, 0.55); }
            71.4% { color: #5e5ce6; text-shadow: 0 0 8px rgba(94, 92, 230, 0.85), 0 0 18px rgba(94, 92, 230, 0.55); }
            85.68% { color: #bf5af2; text-shadow: 0 0 8px rgba(191, 90, 242, 0.85), 0 0 18px rgba(191, 90, 242, 0.55); }
            100% { color: #ff3b30; text-shadow: 0 0 8px rgba(255, 59, 48, 0.85), 0 0 18px rgba(255, 59, 48, 0.55); }
        }
        @keyframes admin-brand-icon-in {
            from { opacity: 0; transform: translateY(8px) scale(0.88); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes admin-brand-text-in {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .brand-icon, .brand-text { animation: none; transition: none; }
            .brand-text h2 { animation: admin-brand-title-lighting 7s steps(1, end) infinite; }
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex: 1;
            overflow-y: auto;
        }
        .menu-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #475569;
            padding: 0 12px 10px;
            text-transform: uppercase;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            margin-bottom: 4px;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .nav-item:hover {
            background: var(--sidebar-hover);
            color: #f8fafc;
        }
        .nav-item.active {
            background: var(--primary-orange);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(255, 107, 0, 0.35);
        }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-more { margin: 10px 8px 0; color: var(--sidebar-text); }
        .sidebar-more summary { padding: 10px 6px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .sidebar-more .nav-item { font-size: 13px; padding-left: 12px; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #090d16;
        }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 36px; height: 36px;
            background: #334155;
            color: #94a3b8;
            font-weight: 700;
            font-size: 13px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .user-details h4 { font-size: 13px; font-weight: 600; color: #f1f5f9; line-height: 1.2; }
        .user-details p { font-size: 11px; color: #64748b; }
        .logout-btn {
            background: transparent;
            border: 0; color: #64748b;
            cursor: pointer; padding: 6px;
            border-radius: 6px;
            display: flex; align-items: center;
        }
        .logout-btn:hover { color: #ef4444; background: #1e293b; }

        /* Main Content */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 64px;
            background: #fff;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky; top: 0; z-index: 90;
        }
        .breadcrumb { font-size: 13px; color: var(--text-muted); display: flex; gap: 6px; align-items: center; }
        .breadcrumb span { color: var(--text-dark); font-weight: 600; }
        .topbar-actions { display: flex; gap: 12px; }
        .admin-clock { margin-left: auto; margin-right: 16px; text-align: right; line-height: 1.35; white-space: nowrap; }
        .admin-clock-time { color: var(--text-dark); font-size: 14px; font-weight: 700; font-variant-numeric: tabular-nums; }
        .admin-clock-date { color: var(--text-muted); font-size: 11px; }
        .btn-topbar {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 16px;
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 13px; font-weight: 600;
            color: var(--text-dark);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-topbar:hover { background: #f8fafc; border-color: #cbd5e1; }

        .content-body { padding: 32px; max-width: 1400px; margin: 0 auto; width: 100%; }

        /* Header Banner */
        .page-header { margin-bottom: 28px; }
        .store-tag {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px;
            background: var(--primary-orange-light);
            color: var(--primary-orange);
            border-radius: 20px;
            font-size: 11px; font-weight: 700;
            letter-spacing: 0.05em;
            margin-bottom: 10px;
        }
        .page-header h1 { font-size: 26px; font-weight: 800; color: var(--text-dark); margin-bottom: 4px; animation: greeting-slide-in 700ms cubic-bezier(0.2, 0.8, 0.2, 1) both, greeting-highlight 2s ease-in-out 800ms infinite; transform-origin: left center; }
        .page-header p { font-size: 14px; color: var(--text-muted); }
        @keyframes greeting-slide-in {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes greeting-highlight {
            0%, 100% { color: var(--text-dark); text-shadow: 0 0 0 rgba(255, 107, 0, 0); }
            35%, 65% { color: var(--primary-orange); text-shadow: 0 4px 16px rgba(255, 107, 0, 0.25); }
        }
        @media (prefers-reduced-motion: reduce) {
            .page-header h1 { animation: none; }
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .stat-label { font-size: 12px; font-weight: 700; color: var(--text-muted); letter-spacing: 0.04em; text-transform: uppercase; margin-bottom: 8px; }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--text-dark); margin-bottom: 6px; }
        .stat-subtext { font-size: 12px; color: var(--text-muted); }
        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            background: #fff7ed;
            color: #ff6b00;
            display: flex; align-items: center; justify-content: justify; justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        /* Quick Action Shortcuts */
        .shortcuts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .shortcut-btn {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 14px 18px;
            display: flex; align-items: center; gap: 12px;
            font-size: 14px; font-weight: 600; color: var(--text-dark);
            text-decoration: none; cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .shortcut-btn:hover {
            border-color: var(--primary-orange);
            color: var(--primary-orange);
            background: #fff7ed;
            transform: translateY(-1px);
        }

        /* Dashboard Main Grid (Orders & Status) */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 24px;
            margin-bottom: 36px;
        }
        @media (max-width: 1100px) { .dashboard-grid { grid-template-columns: 1fr; } }

        .dashboard-card {
            background: #fff;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .card-header-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px;
        }
        .card-header-row h3 { font-size: 18px; font-weight: 700; color: var(--text-dark); }
        .card-header-row p { font-size: 13px; color: var(--text-muted); margin-top: 2px; }
        .view-all-link { color: var(--primary-orange); font-size: 13px; font-weight: 600; text-decoration: none; }
        .view-all-link:hover { text-decoration: underline; }

        /* Orders Table */
        .table-responsive { overflow-x: auto; }
        .custom-table { width: 100%; border-collapse: collapse; text-align: left; }
        .custom-table th { font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; padding: 12px 16px; border-bottom: 1px solid var(--border-color); background: #f8fafc; }
        .custom-table td { padding: 16px; font-size: 14px; border-bottom: 1px solid var(--border-color); color: var(--text-dark); vertical-align: middle; }
        .custom-table tr:last-child td { border-bottom: 0; }
        .custom-table tr:hover td { background: #f8fafc; }
        .product-table th:last-child, .product-table td:last-child { width: 104px; white-space: nowrap; }
        .product-actions { display: flex; flex-direction: column; gap: 6px; align-items: stretch; }
        .product-actions button { box-sizing: border-box; width: 100%; min-height: 36px; }
        .product-actions .btn-danger { border: 1px solid #fecaca; }

        .order-id { font-weight: 700; color: var(--text-dark); }
        .order-customer { font-weight: 600; }
        .order-date { font-size: 12px; color: var(--text-muted); }
        .price-tag { font-weight: 800; color: var(--text-dark); }

        /* Status Pills */
        .status-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 700; text-transform: capitalize;
        }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-processing { background: #ffedd5; color: #ea580c; }
        .status-shipped { background: #dbeafe; color: #2563eb; }
        .status-completed { background: #dcfce7; color: #16a34a; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }

        /* Order Status Pipeline */
        .pipeline-list { display: flex; flex-direction: column; gap: 18px; margin-top: 10px; }
        .pipeline-item { display: flex; flex-direction: column; gap: 6px; }
        .pipeline-info { display: flex; justify-content: space-between; font-size: 14px; font-weight: 600; }
        .pipeline-info span.count { font-weight: 800; }
        .progress-bar-bg { height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 4px; transition: width 0.4s ease; }
        .fill-pending { background: #f59e0b; }
        .fill-processing { background: #ff6b00; }
        .fill-shipped { background: #3b82f6; }
        .fill-completed { background: #10b981; }

        /* Section Tabs / Dynamic Cards */
        .section-pane { display: none; margin-bottom: 30px; }
        .section-pane.active { display: block; }

        /* Alert notifications */
        .alert { padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; display: none; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Forms & Cards inside sub-sections */
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 16px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: var(--text-dark); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.15s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--primary-orange); }
        
        .btn-primary {
            background: var(--primary-orange); color: #fff; border: 0; padding: 10px 20px; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; transition: background 0.15s;
        }
        .btn-primary:hover { background: var(--primary-orange-hover); }
        .btn-secondary {
            background: #fff; color: var(--text-dark); border: 1px solid var(--border-color); padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-secondary:hover { background: #f8fafc; }
        .btn-danger { color: #dc2626; border-color: #fecaca; background: #fff; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-danger:hover { background: #fee2e2; }

        .hint { color: var(--text-muted); font-size: 13px; margin-bottom: 16px; }
        .content-row { display: grid; grid-template-columns: 80px 1.4fr 1fr 1fr 70px auto auto; gap: 12px; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--border-color); }
        .content-thumb { width: 80px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); background: #f8fafc; }
        .add-box { margin-top: 20px; padding: 20px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; }
        .add-box h3 { font-size: 15px; font-weight: 700; margin-bottom: 14px; }

        /* Brands page */
        .brand-hero { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px; }
        .brand-hero h2 { font-size: 22px; font-weight: 800; color: var(--text-dark); letter-spacing: -0.01em; }
        .brand-hero p { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
        .brand-count { display: inline-flex; align-items: center; gap: 6px; background: #fff7ed; color: var(--primary-orange); border: 1px solid #fed7aa; font-size: 13px; font-weight: 800; padding: 6px 14px; border-radius: 999px; white-space: nowrap; }
        .brand-layout { display: grid; grid-template-columns: 340px 1fr; gap: 24px; align-items: start; }
        @media (max-width: 1000px) { .brand-layout { grid-template-columns: 1fr; } }
        .brand-form-card h3 { font-size: 17px; font-weight: 800; color: var(--text-dark); }
        .brand-form-card .brand-sub { font-size: 13px; color: var(--text-muted); margin: 4px 0 20px; }
        .brand-field { margin-bottom: 16px; }
        .brand-field label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: var(--text-dark); }
        .brand-field input[type="text"], .brand-field input[type="number"] {
            width: 100%; padding: 11px 12px; border: 1px solid var(--border-color); border-radius: 10px; font-size: 14px; outline: none; background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .brand-field input:focus { border-color: var(--primary-orange); box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.12); }
        .brand-switch { display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--text-dark); margin-bottom: 4px; }
        .brand-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
        .brand-switch .track { width: 40px; height: 22px; background: #cbd5e1; border-radius: 999px; position: relative; transition: background 0.2s; flex: none; }
        .brand-switch .track::after { content: ''; position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; background: #fff; border-radius: 50%; transition: transform 0.2s; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.25); }
        .brand-switch input:checked + .track { background: var(--primary-orange); }
        .brand-switch input:checked + .track::after { transform: translateX(18px); }
        .brand-switch input:focus-visible + .track { box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.25); }
        .brand-actions { display: flex; gap: 10px; margin-top: 20px; }
        .brand-actions .btn-primary { flex: 1; padding: 12px 20px; border-radius: 10px; }
        .brand-actions .btn-secondary { padding: 12px 18px; border-radius: 10px; }
        .brand-cell { display: flex; align-items: center; gap: 12px; }
        .brand-avatar { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg, #ff6b00, #ffb066); color: #fff; font-weight: 800; font-size: 16px; display: flex; align-items: center; justify-content: center; flex: none; }
        .brand-name { font-weight: 700; color: var(--text-dark); }
        .brand-slug { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
        .brand-chip { display: inline-block; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 999px; }
        .brand-empty { text-align: center; color: #94a3b8; padding: 36px 16px !important; }
        /* Admin Navbar Menu Product Selection */

.menu-product-list {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    max-height: 500px;
    overflow-y: auto;
    padding: 5px;
}

.menu-product-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    cursor: pointer;
    transition: border-color .2s, background .2s;
    min-width: 0;
}

.menu-product-option:hover {
    border-color: #64748b;
    background: #f8fafc;
}

.menu-product-option img,
.menu-product-placeholder {
    width: 58px;
    height: 58px;
    flex-shrink: 0;
    object-fit: contain;
    border-radius: 7px;
    border: 1px solid #e5e7eb;
    background: #fff;
}

.menu-product-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    color: #94a3b8;
}

.menu-product-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.menu-product-info strong {
    font-size: 13px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.menu-product-info small {
    color: #64748b;
    font-size: 12px;
}

@media (max-width: 900px) {
    .menu-product-list {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 550px) {
    .menu-product-list {
        grid-template-columns: 1fr;
    }
}
/* Main content layout correction */
.main-wrapper {
    min-width: 0;
    width: calc(100% - 260px);
}

.content-body {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    min-width: 0;
}

.section-pane {
    width: 100%;
    min-width: 0;
}

.section-pane.active {
    display: block;
}

.dashboard-card {
    width: 100%;
    min-width: 0;
    max-width: 100%;
}

.table-responsive {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.custom-table {
    width: 100%;
    min-width: 700px;
}

@media (max-width: 768px) {
    .main-wrapper {
        width: 100%;
    }

    .content-body {
        padding: 16px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-grid,
    .brand-layout {
        grid-template-columns: 1fr;
    }

    .menu-product-list {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>
<body>

    <!-- Left Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">🛍️</div>
            <div class="brand-text">
                <h2>COMFORT ADMIN</h2>
                <p>Ecommerce Control Center</p>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-label">Store management</div>
            
            <a href="<?php echo e(url('/admin?tab=dashboard-tab')); ?>" class="nav-item active" id="nav-dashboard">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            <details class="sidebar-more">
                <summary>Products</summary>
                <a href="<?php echo e(url('/admin?tab=products-tab')); ?>" class="nav-item" id="nav-products">Product catalog</a>
                <a href="<?php echo e(url('/admin?tab=categories-tab')); ?>" class="nav-item" id="nav-categories">Product categories</a>
                <a href="<?php echo e(url('/admin?tab=brands-tab')); ?>" class="nav-item">Brands</a>
            </details>

            <a href="<?php echo e(url('/admin?tab=orders-tab')); ?>" class="nav-item" id="nav-orders">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Orders
            </a>
          <a href="<?php echo e(route('admin.order-reports')); ?>"
   class="nav-item"
   id="nav-order-reports"
   data-no-tab="true">
    <span>📊</span>
    <span>Order Reports</span>
</a>
            

            <div class="menu-label">Website</div>

            <details class="sidebar-more">
                <summary>Hero slider</summary>
            <a href="<?php echo e(url('/admin?tab=hero-tab')); ?>" class="nav-item" id="nav-hero">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Homepage banners
            </a>
            </details>
            <details class="sidebar-more">
                <summary>Mega menu</summary>
                <a href="<?php echo e(url('/admin?tab=navbar-tab')); ?>" class="nav-item" id="nav-navbar">Mega menu categories</a>
                <a href="<?php echo e(url('/admin?tab=menu-tab')); ?>" class="nav-item">Mega menu product links</a>
            </details>
           <a href="<?php echo e(url('/admin/content?category=homepage')); ?>" class="nav-item">
    📝 Website Content
</a>
        </div>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">AD</div>
                <div class="user-details">
                    <h4><?php echo e(auth()->user()->name ?? 'Administrator'); ?></h4>
                    <p>Admin Account</p>
                </div>
            </div>
            <button onclick="handleLogout()" class="logout-btn" title="Logout">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </button>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-wrapper">
        
        <!-- Topbar -->
        <header class="topbar">
            <div class="breadcrumb">
                Admin / <span>Dashboard</span>
            </div>
            <div class="admin-clock" aria-label="Dhaka date and time">
                <div class="admin-clock-time" id="admin-clock-time"></div>
                <div class="admin-clock-date" id="admin-clock-date"></div>
            </div>
            <div class="topbar-actions">
                <form id="admin-view-storefront-form" action="<?php echo e(route('admin.storefront')); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                   <button type="submit" class="btn-topbar">
    <span>🛍️</span> View Store
</button>
                </form>
               <button onclick="adminPreserveSessionAndReload()" class="btn-topbar">
    <span>🔄 Refresh</span>
</button>
                <button type="button" onclick="toggleAdminAutoRefresh()" class="btn-topbar" id="admin-auto-refresh-toggle" aria-pressed="false">
                    Auto Refresh (1 min): Off
                </button>
            </div>
        </header>

        <div class="content-body">
            <div id="alert-box" class="alert"></div>

            <!-- Header Banner -->
            <div class="page-header">
    <div class="store-tag">🏬 STORE OVERVIEW</div>
    <h1>Good day, Administrator</h1>
    <p>Here is what is happening across your store.</p>
</div>

            <!-- Stats Overview Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div>
    <div class="stat-label">Total Sales</div>
    <div class="stat-value">৳<?php echo e(number_format($totalSales, 2)); ?></div>
    <div class="stat-subtext">From non-cancelled orders</div>
</div>
<div class="stat-icon">📊</div>
                </div>

               <div class="stat-card">
    <div>
        <div class="stat-label">Total Orders</div>
        <div class="stat-value"><?php echo e($totalOrders); ?></div>
        <div class="stat-subtext"><?php echo e($pendingOrdersCount); ?> currently pending</div>
    </div>
    <div class="stat-icon">📦</div>
</div>

               <div class="stat-card">
    <div>
        <div class="stat-label">Products</div>
        <div class="stat-value"><?php echo e($productsCount); ?></div>
        <div class="stat-subtext"><?php echo e($activeProductsCount); ?> active products</div>
    </div>
    <div class="stat-icon">📦</div>
</div>

               <div class="stat-card">
    <div>
        <div class="stat-label">Customers</div>
        <div class="stat-value"><?php echo e($customerCount); ?></div>
        <div class="stat-subtext">Unique customers in orders</div>
    </div>
    <div class="stat-icon">👥</div>
</div>
            </div>

            <!-- Quick Shortcuts Row -->
            <div class="shortcuts-grid">
                <button class="shortcut-btn" onclick="switchTab('products-tab', document.getElementById('nav-products'))">
      <span>🛍️</span> Manage Products
</button>
              <button class="shortcut-btn" onclick="switchTab('categories-tab', document.getElementById('nav-categories'))">
   <span>🗂️</span> Manage Categories
</button>
                <button class="shortcut-btn" onclick="switchTab('orders-tab', document.getElementById('nav-orders'))">
    <span>📋</span> Manage Orders
</button>
                <button class="shortcut-btn" onclick="switchTab('hero-tab', document.getElementById('nav-hero'))">
    <span>🖼️</span> Manage Banners
</button>
            </div>

            <!-- MAIN DASHBOARD TAB -->
            <div id="dashboard-tab" class="section-pane active">
                <div class="dashboard-grid">
                    
                    <!-- Recent Orders Card -->
                    <div class="dashboard-card">
                        <div class="card-header-row">
                            <div>
                                <h3>Recent Orders</h3>
                                <p>Latest customer activity</p>
                            </div>
                            <a class="view-all-link" onclick="switchTab('orders-tab', document.getElementById('nav-orders'))">
   View all →
</a>
                        </div>

                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $orders->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <div class="order-id">ORD-<?php echo e(str_pad($ord->id, 5, '0', STR_PAD_LEFT)); ?></div>
                                            <div class="order-date"><?php echo e($ord->created_at ? $ord->created_at->format('M d, Y') : 'N/A'); ?></div>
                                        </td>
                                        <td>
                                            <div class="order-customer"><?php echo e($ord->customer_name ?? 'Guest Customer'); ?></div>
                                            <div class="order-date"><?php echo e($ord->phone ?? $ord->email); ?></div>
                                        </td>
                                        <td>
                                            <?php $st = strtolower($ord->status ?? 'pending'); ?>
                                            <span class="status-pill status-<?php echo e($st); ?>"><?php echo e(ucfirst($st)); ?></span>
                                        </td>
                                       <td>
    <div class="price-tag">৳<?php echo e(number_format($ord->total, 0)); ?></div>
</td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; color: #94a3b8; padding: 24px;">No recent orders placed yet.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Order Status Breakdown Widget -->
                    <div class="dashboard-card">
                        <div class="card-header-row">
                            <div>
                                <h3>Order Status</h3>
                                <p>Current fulfillment pipeline</p>
                            </div>
                        </div>

                        <?php
                            $maxOrders = max(1, $totalOrders);
                            $pendingPct = round(($statusCounts['pending'] / $maxOrders) * 100);
                            $processingPct = round(($statusCounts['processing'] / $maxOrders) * 100);
                            $shippedPct = round(($statusCounts['shipped'] / $maxOrders) * 100);
                            $completedPct = round(($statusCounts['completed'] / $maxOrders) * 100);
                        ?>

                        <div class="pipeline-list">
                            <div class="pipeline-item">
                                <div class="pipeline-info">
                                    <span>Pending</span>
                                    <span class="count"><?php echo e($statusCounts['pending']); ?></span>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill fill-pending" style="width: <?php echo e($pendingPct); ?>%;"></div>
                                </div>
                            </div>

                            <div class="pipeline-item">
                                <div class="pipeline-info">
                                    <span>Processing</span>
                                    <span class="count"><?php echo e($statusCounts['processing']); ?></span>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill fill-processing" style="width: <?php echo e($processingPct); ?>%;"></div>
                                </div>
                            </div>

                            <div class="pipeline-item">
                                <div class="pipeline-info">
                                    <span>Shipped</span>
                                    <span class="count"><?php echo e($statusCounts['shipped']); ?></span>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill fill-shipped" style="width: <?php echo e($shippedPct); ?>%;"></div>
                                </div>
                            </div>

                            <div class="pipeline-item">
                                <div class="pipeline-info">
                                    <span>Delivered / Completed</span>
                                    <span class="count"><?php echo e($statusCounts['completed']); ?></span>
                                </div>
                                <div class="progress-bar-bg">
                                    <div class="progress-bar-fill fill-completed" style="width: <?php echo e($completedPct); ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- PRODUCTS TAB -->
            <div id="products-tab" class="section-pane">
                <div class="dashboard-card">
                    <div class="card-header-row">
                        <div>
                            <h3>Product Catalog Management (<?php echo e(count($products)); ?>)</h3>
                            <p>Manage existing items, pricing, inventory stock, and add new products.</p>
                        </div>
                    </div>

                    <!-- Add product form -->
                    
<div class="add-box">
    <h3>Create New Product</h3>

    <div class="form-grid">

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" id="p-new-name" placeholder="Super Comfort Mattress">
        </div>

        <div class="form-group">
            <label>Slug (URL key)</label>
            <input type="text" id="p-new-slug" placeholder="super-comfort-mattress">
        </div>

        <div class="form-group">
            <label>Price (৳)</label>
            <input type="number" id="p-new-price" step="0.01" placeholder="8500">
        </div>

        <!-- NEW DISCOUNT FIELD -->
        <div class="form-group">
            <label>Discount (%)</label>
            <input
                type="number"
                id="p-new-discount"
                min="0"
                max="100"
                step="0.01"
                value="0"
                placeholder="25"
            >
            <small style="color:#64748b;">
                Example: 25 = 25% discount
            </small>
        </div>

        <div class="form-group">
            <label>Stock</label>
            <input type="number" id="p-new-stock" value="10">
        </div>

                <div class="form-group">
            <label>Category</label>
            <select id="p-new-cat">
                <option value="">No Category</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

<div class="form-group"><label>Brand</label>
    <select id="p-new-brand">
        <option value="">No Brand</option>
        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($b->id); ?>"><?php echo e($b->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="form-group">
    <label>Variant Group</label>
    <select id="p-new-variant-group">
        <option value="">Main Product / No Variant</option>
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($vp->id); ?>"><?php echo e($vp->name); ?> (#<?php echo e($vp->id); ?>)</option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="form-group">
    <label>Variant Color</label>
    <input type="text" id="p-edit-variant-color" placeholder="Red, Blue, Green">
</div>

<div class="form-group">
    <label>Product image</label>

    <input
        type="file"
        id="p-new-img"
        accept="image/*"
        hidden
    >

    <button
        type="button"
        class="btn btn-primary"
        onclick="document.getElementById('p-new-img').click()"
    >
        Add Image
    </button>
    <div id="p-new-img-name" style="font-size:12px;margin-top:6px;color:#64748b"></div>
</div>
<div class="form-group">
    <label>Additional Product Images</label>
    <input type="file" id="p-new-gallery" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
    <div id="p-new-gallery-name" style="font-size:12px;margin-top:6px;color:#64748b">Select up to 20 extra product views for the detail-page thumbnail strip.</div>
</div>
                            <div class="form-group"><label>Sizes (comma separated)</label><input type="text" id="p-new-sizes" placeholder="Large, Double, Single"></div>
                            <div class="form-group"><label>Use to</label><input type="text" id="p-new-useto" placeholder="House, School, Hotel"><div style="display:flex;gap:20px;align-items:center;margin:12px 0;">
    <label style="display:flex;align-items:center;gap:8px;">
        <input type="checkbox" id="p-new-popular">
        Popular Mattress
    </label>

    <label style="display:flex;align-items:center;gap:8px;">
        <input type="checkbox" id="p-new-arrival">
        New Arrival
    </label>
</div></div>
                            <div class="form-group" style="grid-column:1/-1"><label>Description</label><textarea id="p-new-desc" rows="3" placeholder="Short description of the product" style="width:100%"></textarea></div>
                            <div class="form-group" style="grid-column:1/-1"><label>Benefits (one per line)</label><textarea id="p-new-benefits" rows="4" placeholder="Light weight&#10;Portable &amp; Easy Travel&#10;Washable" style="width:100%"></textarea></div>
                        </div>
                        <button type="button" class="btn-primary" onclick="createProduct()">+ Add Product</button>
                    </div>

                    <div style="margin-top: 24px;" class="table-responsive">
                        <table class="custom-table product-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name & Slug</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Category</th>
                                    <th>Brand</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr id="product-row-<?php echo e($p->id); ?>">
                                    <td>#<?php echo e($p->id); ?></td>
                                    <td>
                                        <img src="<?php echo e($p->image ? (str_starts_with($p->image, 'http') ? $p->image : asset($p->image)) : 'https://via.placeholder.com/60'); ?>" class="content-thumb" alt="">
                                    </td>
                                    <td>
                                        <strong><?php echo e($p->name); ?></strong>
                                        <div class="order-date"><?php echo e($p->slug); ?></div>
                                    </td>
                                  <td>
    <?php
        $discount = (float) ($p->discount_percentage ?? 0);
        $finalPrice = $p->price - ($p->price * $discount / 100);
    ?>

    <?php if($discount > 0): ?>
        <div style="display:flex;flex-direction:column;gap:4px;">
            <span style="color:#94a3b8;text-decoration:line-through;font-size:12px;">
                ৳<?php echo e(number_format($p->price, 2)); ?>

            </span>

            <strong style="color:#16a34a;">
                ৳<?php echo e(number_format($finalPrice, 2)); ?>

            </strong>

            <span style="background:#dc2626;color:white;padding:3px 6px;border-radius:4px;font-size:11px;width:max-content;">
                <?php echo e(rtrim(rtrim(number_format($discount, 2), '0'), '.')); ?>% OFF
            </span>
        </div>
    <?php else: ?>
        <strong class="price-tag">
            ৳<?php echo e(number_format($p->price, 2)); ?>

        </strong>
    <?php endif; ?>
</td>
                                   <td><?php echo e($p->stock); ?></td>
<td><?php echo e($p->category->name ?? 'None'); ?></td>
<td><?php echo e($p->brand->name ?? 'None'); ?></td>
<td>
    <button
        type="button"
        class="status-pill <?php echo e($p->is_active ? 'status-completed' : 'status-cancelled'); ?>"
        style="border:0;cursor:pointer;"
        onclick="toggleProductStatus(<?php echo e($p->id); ?>, <?php echo e($p->is_active ? 'true' : 'false'); ?>)"
        title="Click to change product visibility"
    >
        <?php echo e($p->is_active ? 'Active' : 'Hidden'); ?>

    </button>
</td>
                                    <td>
                                        <div class="product-actions">
                                            <button type="button" class="btn btn-primary" onclick="editProduct(<?php echo e($p->id); ?>)">
                                                Edit
                                            </button>
                                            <button type="button" class="btn-danger" onclick="deleteProduct(<?php echo e($p->id); ?>)">
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- CATEGORIES TAB -->
            <div id="categories-tab" class="section-pane">
                <div class="dashboard-card">
                    <div class="card-header-row">
                        <div>
                            <h3>Category Management (<?php echo e(count($categories)); ?>)</h3>
                            <p>Control the product sidebar categories without changing the storefront design.</p>
                        </div>
                    </div>

                    <div class="add-box">
                        <h3 id="category-form-title">Create Category</h3>
                        <div class="form-grid">
                            <div class="form-group"><label>Category Name</label><input type="text" id="cat-new-name" placeholder="Foam"></div>
                            <div class="form-group"><label>Slug</label><input type="text" id="cat-new-slug" placeholder="foam"></div>
                            
                            
                            <div class="form-group">
    <label>Category Image</label>

    <input
        type="file"
        id="cat-new-image"
        accept="image/*"
        hidden
    >

    <button
        type="button"
        class="btn btn-primary"
        onclick="document.getElementById('cat-new-image').click()"
    >
        Add Image
    </button>

    <div
        id="cat-new-image-name"
        style="font-size:12px;margin-top:6px;color:#64748b"
    ></div>

    <img
        id="cat-new-image-preview"
        style="display:none;width:80px;height:80px;object-fit:cover;margin-top:8px;border-radius:8px;"
        alt="Category preview"
    >
</div>
                           <div class="form-group">
    <label>Parent Category</label>

    <select id="cat-new-parent">
        <option value="">Top Level Category</option>

        <?php
            $renderCategoryOptions = function ($items, $prefix = '') use (&$renderCategoryOptions) {
                foreach ($items->sortBy([
                    ['sort_order', 'asc'],
                    ['name', 'asc']
                ]) as $category) {

                    echo '<option value="' . $category->id . '">'
                        . e($prefix . $category->name)
                        . '</option>';

                    $children = $category->children
                        ->sortBy([
                            ['sort_order', 'asc'],
                            ['name', 'asc']
                        ]);

                    if ($children->isNotEmpty()) {
                        $renderCategoryOptions(
                            $children,
                            $prefix .  'тАФ '
                        );
                    }
                }
            };

            $rootCategories = $categories->whereNull('parent_id');
        ?>

        <?php
            $renderCategoryOptions($rootCategories);
        ?>
    </select>
</div>
                            <div class="form-group"><label>Sort Order</label><input type="number" id="cat-new-order" value="0" min="0"></div>
                        </div>
                        <label style="display:flex;align-items:center;gap:8px;margin:10px 0 14px;">
                            <input type="checkbox" id="cat-new-active" checked> Active on storefront
                        </label>
                        <button type="button" class="btn-primary" id="category-save-btn" onclick="saveCategory()">+ Add Category</button>
                        <button type="button" class="btn-secondary" id="category-cancel-btn" onclick="resetCategoryForm()" style="display:none;margin-left:8px;">Cancel Edit</button>
                    </div>

                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
    <th>ID</th>
    <th>Image</th>
    <th>Category Name</th>
    <th>Parent</th>
    <th>Slug</th>
    <th>Products</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
                            </thead>
                           <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $categories->sortBy(['sort_order','name']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td>#<?php echo e($c->id); ?></td>

            <td>
                <?php if($c->image): ?>
                    <img
                        src="<?php echo e(str_starts_with($c->image, 'http') ? $c->image : asset($c->image)); ?>"
                        class="content-thumb"
                        alt="<?php echo e($c->name); ?>"
                        style="width:80px;height:50px;object-fit:cover;border-radius:6px;"
                    >
                <?php else: ?>
                    <span style="font-size:12px;color:#94a3b8;">
                        No Image
                    </span>
                <?php endif; ?>
            </td>

            <td>
                <strong><?php echo e($c->name); ?></strong>
            </td>

            <td>
                <?php echo e($c->parent->name ?? 'Top Level'); ?>

            </td>

            <td>
                <?php echo e($c->slug); ?>

            </td>

            <td>
                <?php echo e($c->products()->count()); ?>

            </td>

            <td>
                <button
                    type="button"
                    class="status-pill <?php echo e($c->is_active ? 'status-completed' : 'status-cancelled'); ?>"
                    onclick="toggleCategoryStatus(<?php echo e($c->id); ?>, this)"
                    style="border:none;cursor:pointer;"
                >
                    <?php echo e($c->is_active ? 'Active' : 'Hidden'); ?>

                </button>
            </td>

            <td style="white-space:nowrap;">
                <button
                    type="button"
                    class="btn-secondary"
                    onclick="editCategoryById(<?php echo e($c->id); ?>)"
                >
                    Edit
                </button>

                <button
                    type="button"
                    class="btn-danger"
                    onclick="deleteCategory(<?php echo e($c->id); ?>)"
                >
                    Delete
                </button>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td
                colspan="8"
                style="text-align:center;color:#94a3b8;padding:20px;"
            >
                No categories configured.
            </td>
        </tr>
    <?php endif; ?>
</tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- BRANDS TAB -->
            <div id="brands-tab" class="section-pane">
                <div class="brand-hero">
                    <div>
                        <h2>Brands</h2>
                        <p>Manage the brands shown in the All Products sidebar.</p>
                    </div>
                    <span class="brand-count"><?php echo e(count($brands)); ?> <?php echo e(\Illuminate\Support\Str::plural('brand', count($brands))); ?></span>
                </div>

                <div class="brand-layout">
                    <!-- Create / edit brand -->
                    <div class="dashboard-card brand-form-card">
                        <h3 id="brand-form-title">Create Brand</h3>
                        <p class="brand-sub">Add a brand to the All Products sidebar filter.</p>

                        <div class="brand-field">
                            <label for="brand-new-name">Brand Name</label>
                            <input type="text" id="brand-new-name" placeholder="e.g. Foam">
                        </div>

                        <div class="brand-field">
                            <label for="brand-new-slug">Slug</label>
                            <input type="text" id="brand-new-slug" placeholder="e.g. foam">
                        </div>

                        <div class="brand-field">
                            <label for="brand-new-order">Sort Order</label>
                            <input type="number" id="brand-new-order" value="0" min="0">
                        </div>

                        <label class="brand-switch">
                            <input type="checkbox" id="brand-new-active" checked>
                            <span class="track"></span>
                            Active on storefront
                        </label>

                        <div class="brand-actions">
                            <button type="button" id="brand-save-btn" class="btn-primary" onclick="saveBrand()">+ Add Brand</button>
                            <button type="button" id="brand-cancel-btn" class="btn-secondary" onclick="resetBrandForm()" style="display:none;">Cancel</button>
                        </div>
                    </div>

                    <!-- Brand list -->
                    <div class="dashboard-card">
                        <div class="card-header-row">
                            <div>
                                <h3>All Brands</h3>
                                <p>Click a status to show or hide a brand on the storefront.</p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>Brand</th>
                                        <th>Sort Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $brands->sortBy(['sort_order','name']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td>
                                                <div class="brand-cell">
                                                    <div class="brand-avatar"><?php echo e(mb_strtoupper(mb_substr($brand->name, 0, 1))); ?></div>
                                                    <div>
                                                        <div class="brand-name"><?php echo e($brand->name); ?></div>
                                                        <div class="brand-slug"><?php echo e($brand->slug); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="brand-chip"><?php echo e($brand->sort_order); ?></span></td>
                                            <td>
                                                <button
                                                    type="button"
                                                    class="status-pill <?php echo e($brand->is_active ? 'status-completed' : 'status-cancelled'); ?>"
                                                    onclick="toggleBrandStatus(<?php echo e($brand->id); ?>, this)"
                                                    style="border:none;cursor:pointer;"
                                                ><?php echo e($brand->is_active ? 'Active' : 'Hidden'); ?></button>
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <button type="button" class="btn-secondary" onclick="editBrandById(<?php echo e($brand->id); ?>)">Edit</button>
                                                <button type="button" class="btn-danger" onclick="deleteBrand(<?php echo e($brand->id); ?>)">Delete</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="4" class="brand-empty">No brands yet. Create your first brand on the left.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NAVBAR CATEGORIES TAB -->
            <div id="navbar-tab" class="section-pane">
                <?php
                    $navbarLimit = \App\Models\Category::NAVBAR_LIMIT;
                    $navbarMarked = $categories->where('show_in_navbar', true)->count();
                ?>
                <div class="dashboard-card">
                    <div class="card-header-row">
                        <div>
                            <h3>Navbar Categories</h3>
                            <p>Tick up to <?php echo e($navbarLimit); ?> categories to show in the storefront navbar. Each ticked category gets its own mega menu with its product cards.</p>
                        </div>
                        <span class="brand-count"><span id="navbar-mark-count"><?php echo e($navbarMarked); ?></span> / <?php echo e($navbarLimit); ?> selected</span>
                    </div>

                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Show</th>
                                    <th>Category Name</th>
                                    <th>Slug</th>
                                    <th>Products</th>
                                    <th>Navbar Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $categories->sortBy(['sort_order','name']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <input
                                                type="checkbox"
                                                class="navbar-mark-cb"
                                                title="Show in navbar"
                                                style="width:18px;height:18px;accent-color:var(--primary-orange);cursor:pointer;"
                                                <?php echo e($c->show_in_navbar ? 'checked' : ''); ?>

                                                <?php echo e((!$c->show_in_navbar && $navbarMarked >= $navbarLimit) ? 'disabled' : ''); ?>

                                                onchange="toggleNavbarMark(<?php echo e($c->id); ?>, this)"
                                            >
                                        </td>
                                        <td>
                                            <strong><?php echo e($c->name); ?></strong>
                                            <?php if(!$c->is_active): ?>
                                                <span style="font-size:11px;color:#94a3b8;margin-left:6px;">(hidden)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($c->slug); ?></td>
                                        <td><?php echo e($c->products()->count()); ?></td>
                                        <td>
                                            <input
                                                type="text"
                                                id="navbar-name-<?php echo e($c->id); ?>"
                                                value="<?php echo e($c->navbar_name); ?>"
                                                placeholder="<?php echo e($c->name); ?>"
                                                maxlength="255"
                                                style="width:100%;max-width:260px;padding:8px 10px;border:1px solid var(--border-color);border-radius:8px;font-size:14px;"
                                            >
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <button type="button" class="btn-secondary" onclick="saveNavbarName(<?php echo e($c->id); ?>, this)">Save</button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center;color:#94a3b8;padding:20px;">
                                            No categories configured.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ORDERS TAB -->
            <div id="orders-tab" class="section-pane">
                <div class="dashboard-card">
                    <div class="card-header-row">
                        <div>
                            <h3>All Store Orders (<?php echo e(count($orders)); ?>)</h3>
                            <p>Review customer purchases, addresses, and update fulfillment status.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer & Phone</th>
                                    <th>Address</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Change Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="order-id">ORD-<?php echo e(str_pad($ord->id, 5, '0', STR_PAD_LEFT)); ?></div>
                                        <div class="order-date"><?php echo e($ord->created_at ? $ord->created_at->format('Y-m-d H:i') : ''); ?></div>
                                    </td>
                                    <td>
                                        <div><strong><?php echo e($ord->customer_name); ?></strong></div>
                                        <div class="order-date"><?php echo e($ord->phone); ?></div>
                                        <div class="order-date"><?php echo e($ord->email); ?></div>
                                    </td>
                                    <td><small><?php echo e($ord->address); ?><?php if($ord->area || $ord->city || $ord->postal_code): ?><br><?php echo e(collect([$ord->area, $ord->city, $ord->postal_code])->filter()->implode(', ')); ?><?php endif; ?></small></td>
                                    <td>
                                        <ul style="padding-left: 14px; font-size: 13px;">
                                            <?php $__currentLoopData = $ord->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><?php echo e($it->product->name ?? 'Product #'.$it->product_id); ?> &times; <?php echo e($it->quantity); ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </td>
                                    <td>
    <strong class="price-tag">
    ৳<?php echo e(number_format($ord->total, 2)); ?>

</strong>
</td>
                                    <td><small><?php echo e($ord->payment_method ?? 'Cash on Delivery'); ?></small></td>
                                    <td>
                                        <?php $st = strtolower($ord->status ?? 'pending'); ?>
                                        <span class="status-pill status-<?php echo e($st); ?>"><?php echo e(ucfirst($st)); ?></span>
                                    </td>
                                    <td>
                                        <select class="btn-secondary" onchange="updateOrderStatus(<?php echo e($ord->id); ?>, this.value)">
                                            <option value="pending" <?php echo e($st === 'pending' ? 'selected' : ''); ?>>Pending</option>
                                            <option value="processing" <?php echo e($st === 'processing' ? 'selected' : ''); ?>>Processing</option>
                                            <option value="shipped" <?php echo e($st === 'shipped' ? 'selected' : ''); ?>>Shipped</option>
                                            <option value="completed" <?php echo e($st === 'completed' ? 'selected' : ''); ?>>Completed</option>
                                            <option value="cancelled" <?php echo e($st === 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- HERO SLIDES TAB -->
            <div id="hero-tab" class="section-pane">
                <div class="dashboard-card">
                    <div class="card-header-row">
                        <div>
                            <h3>Homepage banners (<?php echo e(count($heroSlides)); ?>)</h3>
হিরো ব্যানারের ছবি আপলোড করুন। Crop করে নিলে ভালো ফলাফল পাবেন। Recommended Size হলো 1650 × 500 px।
</div>
                    </div>
                    <!-- Existing Hero Slides List -->
                    <div id="hero-list"></div>
                    <!-- Add New Banner -->
                    <div class="add-box">
    <h3>Add a banner</h3>
     <div
                class="form-grid"
                style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:20px; align-items:start;"
            >
<!-- Left: Banner Name -->
                <div class="form-group">
                    <label for="hero-new-title">Banner Name</label>
                    <input
                        type="text"
                        id="hero-new-title"
                        name="title"
                        placeholder="Enter banner name"
                        autocomplete="off"
                        style="width:100%; box-sizing:border-box;"
                    >
                </div>


     <!-- Middle: Banner Image -->
                <div class="form-group">
                    <label>Banner Image</label>

                    <button
                        type="button"
                        class="btn-primary"
                        onclick="document.getElementById('hero-new-image-file').click()"
                    >
                        Add Image
                    </button>

                    <img
                        id="hero-new-image-preview"
                        alt="Hero image preview"
                        style="display:none; width:100%; max-width:264px; aspect-ratio:1650 / 500; object-fit:cover; margin-top:8px; border-radius:6px;"
                    >

                    <input
                        type="hidden"
                        id="hero-new-image"
                        value=""
                    >

                    <input
                        type="file"
                        id="hero-new-image-file"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                        hidden
                    >

                    <small style="display:block; margin-top:6px; color:#64748b;">
                        Supported formats: JPG, PNG, WEBP, or GIF  
Maximum file size: 8 MB  
Recommended image dimensions: 1650 X 500 px
                    </small>
                </div>

                <!-- Right: Display Order -->
                <div class="form-group">
                    <label for="hero-new-order">Display Order</label>
                    <input
                        type="number"
                        id="hero-new-order"
                        value="1"
                        min="0"
                        style="width:100%; box-sizing:border-box;"
                    >
                </div>

            </div>

            <!-- Add Banner Button -->
            <button
                type="button"
                class="btn-primary"
                onclick="addHero()"
                style="margin-top:20px;"
            >
                + Add Slide
            </button>

        </div>
    </div>
</div>

            <!-- NAVBAR MENU TAB -->
            <div id="menu-tab" class="section-pane">
            <?php if(request()->query('tab') === 'menu-tab'): ?>
<div class="add-box">
    <h3 id="menu-form-title">Add Products to Menu</h3>

    
    <div class="form-group" style="max-width:350px;margin-bottom:20px;">
        <label>Target Menu</label>
        <select id="menu-new-menu">
            <?php $__currentLoopData = $menuNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>"><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    
    <div id="menu-bulk-panel">

        <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:15px;">

            <input
                type="text"
                id="menu-product-search"
                placeholder="Search products..."
                oninput="filterMenuProducts()"
                style="max-width:350px;flex:1;min-width:200px;"
            >

            <span
                id="menu-selected-count"
                style="font-size:14px;font-weight:600;color:#475569;"
            >
                0 selected
            </span>

        </div>

        <div style="margin-bottom:15px;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                <input
                    type="checkbox"
                    id="menu-select-all"
                    onchange="toggleAllMenuProducts(this.checked)"
                    style="width:auto;"
                >
                <strong>Select All Visible Products</strong>
            </label>
        </div>

        
        <div
            id="menu-product-checkbox-list"
            class="menu-product-list"
        >

            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <label
                    class="menu-product-option"
                    data-menu-product-row
                    data-product-name="<?php echo e(strtolower($product->name)); ?>"
                >

                    <input
                        type="checkbox"
                        class="menu-product-checkbox"
                        value="<?php echo e($product->id); ?>"
                        onchange="updateMenuSelectionCount()"
                        style="width:17px;height:17px;flex-shrink:0;"
                    >

                    <?php if($product->image): ?>

                        <?php
                            $productImage = $product->image;

                            $productImageUrl = \Illuminate\Support\Str::startsWith(
                                $productImage,
                                ['http://', 'https://']
                            )
                                ? $productImage
                                : asset(ltrim($productImage, '/'));
                        ?>

                        <img
                            src="<?php echo e($productImageUrl); ?>"
                            alt="<?php echo e($product->name); ?>"
                            loading="lazy"
                        >

                    <?php else: ?>

                        <div class="menu-product-placeholder">
                            No Image
                        </div>

                    <?php endif; ?>

                    <div class="menu-product-info">
                        <strong><?php echo e($product->name); ?></strong>

                        <?php if(isset($product->price)): ?>
                            <small>
                                <?php echo e(number_format((float) $product->price, 2)); ?>

                            </small>
                        <?php endif; ?>
                    </div>

                </label>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

        <div style="margin-top:20px;">
            <button
                type="button"
                class="btn-primary"
                onclick="saveMultipleMenuItems()"
                id="menu-bulk-save-btn"
            >
                + Add Menu Items
            </button>
        </div>

    </div>


    
    <div id="menu-edit-panel" style="display:none;">

        <div class="form-grid">

            
            <div class="form-group">
                <label>Product</label>

                <select id="menu-new-product" onchange="fillMenuProduct()">
                    <option value="">-- Select Product --</option>

                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($product->id); ?>">
                            <?php echo e($product->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </select>
            </div>

            <div class="form-group">
                <label>Title</label>
                <input
                    type="text"
                    id="menu-new-title"
                    placeholder="Product title"
                >
            </div>

            <div class="form-group">
                <label>Product Image</label>

                <input type="hidden" id="menu-new-image">

                <input
                    type="file"
                    id="menu-new-image-file"
                    accept="image/jpeg,image/png,image/webp,image/gif"
                    style="display:none;"
                >

                <button
                    type="button"
                    class="btn-secondary"
                    onclick="document.getElementById('menu-new-image-file').click()"
                >
                    Add Image
                </button>

                <div
                    id="menu-new-image-name"
                    style="font-size:12px;margin-top:6px;color:#64748b;"
                ></div>

                <img
                    id="menu-new-image-preview"
                    src=""
                    alt=""
                    style="display:none;width:80px;height:60px;object-fit:contain;margin-top:8px;border:1px solid #ddd;padding:2px;"
                >
            </div>

            <div class="form-group">
                <label>Link URL</label>
                <input
                    type="text"
                    id="menu-new-link"
                    placeholder="product/product-slug"
                >
            </div>

            <div class="form-group">
                <label>Price</label>
                <input
                    type="number"
                    step="0.01"
                    id="menu-new-price"
                    placeholder="0.00"
                >
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input
                    type="number"
                    id="menu-new-order"
                    placeholder="Auto"
                >
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:10px;">
                <input
                    type="checkbox"
                    id="menu-new-active"
                    checked
                    style="width:auto;"
                >
                <label for="menu-new-active">Active</label>
            </div>

        </div>

        <div style="display:flex;gap:10px;margin-top:15px;">

            <button
                type="button"
                class="btn-primary"
                onclick="saveMenuItem()"
                id="menu-save-btn"
            >
                Save Changes
            </button>

            <button
                type="button"
                class="btn-secondary"
                onclick="resetMenuForm()"
                id="menu-cancel-btn"
            >
                Cancel
            </button>

        </div>

    </div>

</div>
<?php endif; ?>

        </div>
    </div>
    </div>

    <!-- JavaScript Actions & Dynamic API Handlers -->
    <script>
const BASE = "<?php echo e(url('/')); ?>";
const CSRF = "<?php echo e(csrf_token()); ?>";
const HERO_DATA = <?php echo json_encode($heroSlides, 15, 512) ?>;
const MENU_DATA = <?php echo json_encode($menuItems, 15, 512) ?>;
const MENU_NAMES = <?php echo json_encode($menuNames, 15, 512) ?>;
const PRODUCT_DATA = <?php echo json_encode($products->values(), 15, 512) ?>;

function showAlert(msg, isErr = false) {
    const b = document.getElementById('alert-box');

    b.className = 'alert ' + (isErr ? 'alert-error' : 'alert-success');
    b.textContent = msg;
    b.style.display = 'block';

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

    setTimeout(() => {
        b.style.display = 'none';
    }, 5000);
}

function switchTab(tabId, el) {
    document.querySelectorAll('.section-pane')
        .forEach(p => p.classList.remove('active'));

    document.querySelectorAll('.nav-item')
        .forEach(n => n.classList.remove('active'));

    const target = document.getElementById(tabId);

    if (target) {
        target.classList.add('active');
    }

    if (el) {
        el.classList.add('active');
        const parentDetails = el.closest('details');
        if (parentDetails) parentDetails.open = true;
    }

    // Remember the open tab so a page reload (after add/edit/delete) lands back on it.
    try { sessionStorage.setItem('adminActiveTab', tabId); } catch (_) {}
}

(function restoreActiveTab() {
    function restore() {
        let tabId = null;

        try {
            tabId = sessionStorage.getItem('adminActiveTab');
        } catch (_) {}

        // Separate Laravel pages should not restore dashboard tabs.
        if (document.getElementById('nav-order-reports') &&
            window.location.pathname.replace(/\/+$/, '').endsWith('/admin/order-reports')) {
            return;
        }

        const requestedTab = new URLSearchParams(window.location.search).get('tab');

        if (requestedTab && document.getElementById(requestedTab)) {
            tabId = requestedTab;
        }

        if (!tabId || !document.getElementById(tabId)) return;

        const navEl = Array.from(
            document.querySelectorAll('.nav-item:not([data-no-tab="true"])')
        ).find(n => {
            if ((n.getAttribute('onclick') || '').includes("'" + tabId + "'")) {
                return true;
            }

            if (!n.href) return false;

            try {
                return new URL(n.href, window.location.href)
                    .searchParams.get('tab') === tabId;
            } catch (_) {
                return false;
            }
        });

        switchTab(tabId, navEl || null);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restore);
    } else {
        restore();
    }
})();

const NAVBAR_LIMIT = <?php echo json_encode(\App\Models\Category::NAVBAR_LIMIT, 15, 512) ?>;

function refreshNavbarMarks() {
    const boxes = Array.from(document.querySelectorAll('.navbar-mark-cb'));
    const count = boxes.filter(b => b.checked).length;

    const label = document.getElementById('navbar-mark-count');
    if (label) label.textContent = count;

    // When all slots are used, the other boxes are locked until one is unticked.
    boxes.forEach(b => { b.disabled = !b.checked && count >= NAVBAR_LIMIT; });
}

async function toggleNavbarMark(categoryId, box) {
    const wanted = box.checked;
    box.disabled = true;

    try {
        const response = await fetch(BASE + '/admin/categories/' + categoryId + '/navbar-toggle', {
            method: 'PATCH',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ show_in_navbar: wanted })
        });

        let data = {};
        try { data = await response.json(); } catch (_) {}

        if (!response.ok) {
            throw new Error(data.message || 'Failed to update navbar');
        }

        showAlert(data.message || 'Navbar updated');
    } catch (error) {
        box.checked = !wanted;
        showAlert(error.message, true);
    } finally {
        box.disabled = false;
        refreshNavbarMarks();
    }
}

async function saveNavbarName(categoryId, btn) {
    const input = document.getElementById('navbar-name-' + categoryId);
    if (!input) return;

    btn.disabled = true;

    try {
        const response = await fetch(BASE + '/admin/categories/' + categoryId + '/navbar-name', {
            method: 'PATCH',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ navbar_name: input.value.trim() })
        });

        let data = {};
        try { data = await response.json(); } catch (_) {}

        if (!response.ok) {
            throw new Error(data.message || 'Failed to save navbar name');
        }

        showAlert('Navbar name saved');
    } catch (error) {
        showAlert(error.message, true);
    } finally {
        btn.disabled = false;
    }
}

async function handleLogout() {
    window.__adminPageNavigationExpected = true;
    try {
        await fetch(BASE + '/admin/logout', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json'
            }
        });

        window.location.href = BASE + '/admin/login';

    } catch (e) {
        adminPreserveSessionAndReload();
    }
}

async function updateOrderStatus(orderId, status) {
    try {
        const res = await fetch(
            BASE + '/admin/orders/' + orderId + '/status',
            {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },
                body: JSON.stringify({
                    status: status
                })
            }
        );

        if (!res.ok) {
            throw new Error('Status update failed');
        }

        showAlert('Order status updated successfully');

    } catch (e) {
        showAlert(e.message, true);
    }
}


/* Product image filename */
document.addEventListener('change', function (e) {

    if (e.target && (e.target.id === 'p-new-img' || e.target.id === 'p-new-gallery')) {

        const nameBox = document.getElementById(
            e.target.id === 'p-new-img' ? 'p-new-img-name' : 'p-new-gallery-name'
        );

        if (nameBox) {
            nameBox.textContent = e.target.id === 'p-new-img'
                ? (e.target.files[0] ? e.target.files[0].name : '')
                : (e.target.files.length
                    ? Array.from(e.target.files).map(file => file.name).join(', ')
                    : 'Select up to 20 extra product views for the detail-page thumbnail strip.');
        }
    }
});


/* Create Product */
async function createProduct() {

    try {

        let imagePath = null;

        const file =
            document.getElementById('p-new-img').files[0];
        const galleryFiles =
            Array.from(document.getElementById('p-new-gallery').files);

        if (galleryFiles.length > 20) {
            throw new Error('Please select no more than 20 additional product images.');
        }

        /* Upload image first */
        if (file) {

            const fd = new FormData();

            fd.append('image', file);

            const uploadResponse =
                await fetch(BASE + '/admin/upload', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: fd
                });

            if (!uploadResponse.ok) {
                throw new Error(
                    'Image upload failed (jpg, png, webp, max 8MB)'
                );
            }

            const uploadData =
                await uploadResponse.json();

            imagePath = uploadData.path;
        }

        const galleryImages = await Promise.all(
            galleryFiles.map(file => uploadHeroImage(file))
        );
        if (!imagePath && galleryImages.length) {
            imagePath = galleryImages.shift();
        }

        const val = id => {
            const element = document.getElementById(id);

            return element
                ? element.value.trim()
                : '';
        };


        const productName = val('p-new-name');
        const slugField = document.getElementById('p-new-slug');

        if (slugField && !slugField.value.trim() && productName) {
            slugField.value = productName
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        const data = {

    name: productName,

    slug: val('p-new-slug'),

    price: val('p-new-price'),
     discount_percentage: val('p-new-discount') || 0,

    stock: val('p-new-stock'),

    category_id:
        document.getElementById('p-new-cat').value || null,

    brand_id:
        document.getElementById('p-new-brand').value || null,

    variant_group_id:
        document.getElementById('p-new-variant-group').value || null,

    variant_color:
        val('p-new-variant-color') || null,

    image: imagePath,
    gallery_images: galleryImages,

    description:
        val('p-new-desc') || null,

    sizes:
        val('p-new-sizes') || null,

    benefits:
        val('p-new-benefits') || null,

    use_to:
        val('p-new-useto') || null
};

        const res = await fetch(
            BASE + '/admin/products',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },

                body: JSON.stringify(data)
            }
        );
        


        if (!res.ok) {

            let msg = 'Failed to create product';

            try {

                const json = await res.json();

                if (json.errors) {

                    msg =
                        Object.values(json.errors)
                            .flat()
                            .join(' ');
                }

            } catch (_) {}

            throw new Error(msg);
        }


        showAlert('Product created successfully');

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 800);


    } catch (e) {

        showAlert(e.message, true);
    }
}


/* Toggle Product Status */
async function toggleProductStatus(id, currentStatus) {

    const newStatus = !currentStatus;

    try {

        const res = await fetch(
            BASE + '/admin/products/' + id,
            {
                method: 'PUT',

                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },

                body: JSON.stringify({
                    is_active: newStatus
                })
            }
        );

        if (!res.ok) {
            const data = await res.json().catch(() => ({}));
            throw new Error(data.message || 'Failed to update product status');
        }

        showAlert(
            newStatus
                ? 'Product is now Active'
                : 'Product is now Hidden'
        );

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 500);

    } catch (e) {

        showAlert(e.message, true);
    }
}


/* Delete Product */
async function deleteProduct(id) {

    if (
        !confirm(
            'Are you sure you want to delete product #' + id + '?'
        )
    ) {
        return;
    }


    try {

        const res = await fetch(
            BASE + '/admin/products/' + id,
            {
                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                }
            }
        );


        if (!res.ok) {
            throw new Error('Failed to delete');
        }


        showAlert('Product deleted');


        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 600);


    } catch (e) {

        showAlert(e.message, true);
    }
}


/* Hero Slides */

async function uploadHeroImage(file) {

    if (!file) {
        return null;
    }

    const formData = new FormData();

    formData.append('image', file);

    const res = await fetch(
        BASE + '/admin/upload',
        {
            method: 'POST',

            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },

            body: formData
        }
    );

    if (!res.ok) {

        let message = 'Image upload failed';

        try {
            const errorData = await res.json();

            if (errorData.message) {
                message = errorData.message;
            }
        } catch (e) {}

        throw new Error(message);
    }

    const data = await res.json();

    if (!data.path) {
        throw new Error('Uploaded image path was not returned');
    }

    return data.path;
}


function heroImageUrl(image) {

    if (!image) {
        return '';
    }

    if (
        image.startsWith('http://') ||
        image.startsWith('https://') ||
        image.startsWith('/')
    ) {
        return image;
    }

    return BASE + '/' + image;
}

function previewHeroNewImage(image) {
    const preview = document.getElementById('hero-new-image-preview');
    if (!preview) return;
    preview.src = image ? heroImageUrl(image) : '';
    preview.style.display = image ? 'block' : 'none';
}

document.getElementById('hero-new-image-file')?.addEventListener('change', function () {
    const file = this.files && this.files[0];
    const preview = document.getElementById('hero-new-image-preview');
    if (!file || !preview) return;
    const reader = new FileReader();
    reader.onload = event => {
        preview.src = event.target.result;
        preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
});


/* Render Hero */

function renderHeroSlides() {

    const container =
        document.getElementById('hero-list');

    if (!container) {
        return;
    }

    container.innerHTML =
        HERO_DATA.map(slide => `

            <div class="content-row">

                <img
                    src="${heroImageUrl(slide.image)}"
                    class="content-thumb"
                    alt=""
                >

                <div>
                    <strong>
                        ${slide.title || 'Untitled Banner'}
                    </strong>
                </div>

                <div>
                    <small>
                        ${slide.link || 'No link'}
                    </small>
                </div>

                <div>
                    Order: ${slide.sort_order ?? 0}
                </div>

                <div>
                    ${
                        slide.is_active
                            ? '<span class="status-pill status-completed">Active</span>'
                            : '<span class="status-pill status-cancelled">Hidden</span>'
                    }
                </div>

                <button
                    type="button"
                    class="btn-primary"
                    onclick="editHero(${slide.id})"
                >
                    Edit
                </button>

                <button
                    type="button"
                    class="btn-danger"
                    onclick="deleteHero(${slide.id})"
                >
                    Delete
                </button>

            </div>

        `).join('') ||

        '<p style="color:#94a3b8;">No hero slides added yet.</p>';
}
document.addEventListener('DOMContentLoaded', function () {
    renderHeroSlides();
});

/* Add Hero */


async function addHero() {
    try {
        const fileInput = document.getElementById('hero-new-image-file');
        const imageInput = document.getElementById('hero-new-image');
        const titleInput = document.getElementById('hero-new-title');
        const linkInput = document.getElementById('hero-new-link');
        const orderInput = document.getElementById('hero-new-order');

        // Read image
        const file = fileInput?.files?.[0] || null;
        let imagePath = imageInput?.value?.trim() || '';

        // Upload image if selected
        if (file) {
            showAlert('Uploading image...');
            imagePath = await uploadHeroImage(file);
        }

        if (!imagePath) {
            throw new Error('Please provide or upload an image');
        }

        // Prepare slider data
        const data = {
            image: imagePath,
            title: titleInput?.value?.trim() || '',
            link: linkInput?.value?.trim() || '',
            sort_order: orderInput?.value || 0,
            is_active: true
        };

        // Send request
        const res = await fetch(BASE + '/admin/hero-slides', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify(data)
        });

        if (!res.ok) {
            let message = 'Failed to add slide';

            try {
                const errorData = await res.json();
                if (errorData.message) {
                    message = errorData.message;
                }
            } catch (e) {}

            throw new Error(message);
        }

        showAlert('Slide added');

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 600);

    } catch (e) {
        console.error('Add Hero Error:', e);
        showAlert(e.message || 'Something went wrong', true);
    }
}


/* Edit Hero */

function editHero(id) {
    const slide = HERO_DATA.find(item => String(item.id) === String(id));
    if (!slide) {
        showAlert('Hero slide not found', true);
        return;
    }

    document.getElementById('hero-edit-id').value = slide.id;
    document.getElementById('hero-edit-title').value = slide.title || '';
    document.getElementById('hero-edit-link').value = slide.link || '';
    document.getElementById('hero-edit-order').value = slide.sort_order ?? 0;
    document.getElementById('hero-edit-image').value = slide.image || '';
    document.getElementById('hero-edit-active').checked = !!slide.is_active;
    document.getElementById('hero-edit-preview').src = heroImageUrl(slide.image);
    document.getElementById('hero-edit-preview').style.display = slide.image ? 'block' : 'none';
    document.getElementById('hero-edit-image-file').value = '';
    document.getElementById('edit-hero-modal').style.display = 'block';
}

function closeEditHero() {
    document.getElementById('edit-hero-modal').style.display = 'none';
}

function previewHeroEditImage(image) {
    const preview = document.getElementById('hero-edit-preview');
    if (!preview) return;
    preview.src = image ? heroImageUrl(image) : '';
    preview.style.display = image ? 'block' : 'none';
}

async function uploadHeroEditImage(input) {
    if (!input.files || !input.files[0]) return;
    try {
        showAlert('Uploading image...');
        const path = await uploadHeroImage(input.files[0]);
        document.getElementById('hero-edit-image').value = path;
        document.getElementById('hero-edit-preview').src = heroImageUrl(path);
        document.getElementById('hero-edit-preview').style.display = 'block';
        showAlert('Image uploaded. Save the slide to apply it.');
    } catch (error) {
        showAlert(error.message, true);
    } finally {
        input.value = '';
    }
}

async function saveEditedHero() {
    const id = document.getElementById('hero-edit-id').value;
    const image = document.getElementById('hero-edit-image').value.trim();
    if (!image) {
        showAlert('Please provide or upload an image', true);
        return;
    }

    const data = {
        image,
        title: document.getElementById('hero-edit-title').value.trim(),
        link: document.getElementById('hero-edit-link').value.trim(),
        sort_order: Number(document.getElementById('hero-edit-order').value) || 0,
        is_active: document.getElementById('hero-edit-active').checked
    };

    try {
        const response = await fetch(BASE + '/admin/hero-slides/' + id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify(data)
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || 'Failed to update slide');
        showAlert('Slide updated');
        setTimeout(() => adminPreserveSessionAndReload(), 600);
    } catch (error) {
        showAlert(error.message, true);
    }
}


/* Delete Hero */

async function deleteHero(id) {

    if (!confirm('Delete this slide?')) {
        return;
    }


    try {

        const res = await fetch(
            BASE + '/admin/hero-slides/' + id,
            {
                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                }
            }
        );


        if (!res.ok) {
            throw new Error('Failed to delete slide');
        }


        adminPreserveSessionAndReload();


    } catch (e) {

        showAlert(e.message, true);
    }
}

/* Navbar Menu */

let editingMenuItemId = null;

function getMenuProduct(productId) {
    return PRODUCT_DATA.find(
        p => String(p.id) === String(productId)
    );
}

async function uploadMenuImage(file) {

    if (!file) {
        return null;
    }

    const formData = new FormData();

    formData.append('image', file);

    const res = await fetch(
        BASE + '/admin/upload',
        {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },
            body: formData
        }
    );

    if (!res.ok) {
        throw new Error('Menu image upload failed');
    }

    const data = await res.json();

    if (!data.path) {
        throw new Error('Uploaded image path was not returned');
    }

    return data.path;
}


function setupMenuImagePicker() {

    const fileInput =
        document.getElementById('menu-new-image-file');

    const nameBox =
        document.getElementById('menu-new-image-name');

    const preview =
        document.getElementById('menu-new-image-preview');

    if (!fileInput) {
        return;
    }

    fileInput.addEventListener('change', function () {

        const file = this.files && this.files[0];

        if (!file) {
            return;
        }

        nameBox.textContent = file.name;

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
}


if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupMenuImagePicker);
} else {
    setupMenuImagePicker();
}

function fillMenuProduct() {

    const productId =
        document.getElementById('menu-new-product').value;

    if (!productId) return;

    const product = getMenuProduct(productId);

    if (!product) return;

    document.getElementById('menu-new-title').value =
        product.name || '';

    document.getElementById('menu-new-image').value =
        product.image || '';

    document.getElementById('menu-new-link').value =
        product.slug
            ? 'product/' + product.slug
            : '';

    document.getElementById('menu-new-price').value =
        product.price ?? '';
}

function resetMenuForm() {

    editingMenuItemId = null;

    document.getElementById('menu-form-title').textContent =
        'Add Products to Menu';

    // Bulk Add panel тАУ ржПржХрж╕ржЩрзНржЧрзЗ ржПржХрж╛ржзрж┐ржХ ржкржгрзНржп ржпрзЛржЧ ржХрж░рж╛рж░ ржкрзНржпрж╛ржирзЗрж▓
    document.getElementById('menu-bulk-panel').style.display =
        'block';

    // Edit panel тАУ рж╕ржорзНржкрж╛ржжржирж╛ ржкрзНржпрж╛ржирзЗрж▓
    document.getElementById('menu-edit-panel').style.display =
        'none';

    // ржлрж░рзНржо рж░рж┐рж╕рзЗржЯ ржХрж░рзБржи (Edit form reset)
    document.getElementById('menu-new-product').value = '';
    document.getElementById('menu-new-title').value = '';
    document.getElementById('menu-new-image').value = '';
    document.getElementById('menu-new-image-file').value = '';
    document.getElementById('menu-new-image-name').textContent = '';

    document.getElementById('menu-new-image-preview').style.display =
        'none';

    document.getElementById('menu-new-image-preview').src = '';

    document.getElementById('menu-new-link').value = '';
    document.getElementById('menu-new-price').value = '';
    document.getElementById('menu-new-order').value = '';
    document.getElementById('menu-new-active').checked = true;

    // Bulk selection reset
    document.querySelectorAll('.menu-product-checkbox').forEach(
        checkbox => checkbox.checked = false
    );

    document.getElementById('menu-select-all').checked = false;
    document.getElementById('menu-product-search').value = '';

    document.querySelectorAll('[data-menu-product-row]').forEach(
        row => row.style.display = ''
    );

    updateMenuSelectionCount();
}


function editMenuItem(id) {

    const item = MENU_DATA.find(
        x => Number(x.id) === Number(id)
    );

    if (!item) {
        showAlert('Menu item not found', true);
        return;
    }

    editingMenuItemId = id;

    // Bulk Add 
    document.getElementById('menu-bulk-panel').style.display =
        'none';

    document.getElementById('menu-edit-panel').style.display =
        'block';

    document.getElementById('menu-form-title').textContent =
        'Edit Menu Product';

    document.getElementById('menu-save-btn').textContent =
        'Save Changes';

    document.getElementById('menu-cancel-btn').style.display =
        'inline-block';

    document.getElementById('menu-new-menu').value =
        item.menu || '';

    document.getElementById('menu-new-product').value =
        item.product_id || '';

    document.getElementById('menu-new-title').value =
        item.title || '';

    document.getElementById('menu-new-image').value =
        item.image || '';

    document.getElementById('menu-new-link').value =
        item.link || '';

    document.getElementById('menu-new-price').value =
        item.price ?? '';

    document.getElementById('menu-new-order').value =
        item.sort_order ?? '';

    document.getElementById('menu-new-active').checked =
        Boolean(item.is_active);

    // Existing image preview
    const preview =
        document.getElementById('menu-new-image-preview');

    if (item.image) {

        preview.src = item.image.startsWith('http')
            ? item.image
            : BASE + '/' + item.image.replace(/^\/+/, '');

        preview.style.display = 'block';

    } else {

        preview.src = '';
        preview.style.display = 'none';
    }

    document.getElementById('menu-tab').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}


// Product search
function filterMenuProducts() {

    const search =
        document.getElementById('menu-product-search')
            .value
            .trim()
            .toLowerCase();

    document.querySelectorAll('[data-menu-product-row]').forEach(
        row => {

            const productName =
                row.dataset.productName || '';

            row.style.display =
                productName.includes(search) ? '' : 'none';
        }
    );

    updateMenuSelectionCount();
}


// Select all visible products
function toggleAllMenuProducts(checked) {

    document.querySelectorAll('.menu-product-checkbox').forEach(
        checkbox => {

            const row =
                checkbox.closest('[data-menu-product-row]');

            if (row && row.style.display !== 'none') {
                checkbox.checked = checked;
            }
        }
    );

    updateMenuSelectionCount();
}


// Selected product count
function updateMenuSelectionCount() {

    const allCheckboxes =
        Array.from(
            document.querySelectorAll('.menu-product-checkbox')
        );

    const selectedCount =
        allCheckboxes.filter(checkbox => checkbox.checked).length;

    document.getElementById('menu-selected-count').textContent =
        selectedCount + ' selected';

    const visibleCheckboxes =
        allCheckboxes.filter(checkbox => {

            const row =
                checkbox.closest('[data-menu-product-row]');

            return row && row.style.display !== 'none';
        });

    const selectedVisible =
        visibleCheckboxes.filter(
            checkbox => checkbox.checked
        ).length;

    const selectAll =
        document.getElementById('menu-select-all');

    selectAll.checked =
        visibleCheckboxes.length > 0 &&
        selectedVisible === visibleCheckboxes.length;

    selectAll.indeterminate =
        selectedVisible > 0 &&
        selectedVisible < visibleCheckboxes.length;
}


// Bulk Add Menu Items
async function saveMultipleMenuItems() {

    const menu =
        document.getElementById('menu-new-menu').value;

    const products =
        Array.from(
            document.querySelectorAll('.menu-product-checkbox:checked')
        ).map(checkbox => Number(checkbox.value));

    if (!products.length) {
        showAlert('Please select at least one product', true);
        return;
    }

    if (!menu) {
        showAlert('Please select a target menu', true);
        return;
    }

    const button =
        document.getElementById('menu-bulk-save-btn');

    button.disabled = true;
    button.textContent = 'Adding Products...';

    try {

        const res = await fetch(
            BASE + '/admin/menu-items/bulk',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },

                body: JSON.stringify({
                    menu: menu,
                    products: products
                })
            }
        );

        let result = {};

        try {
            result = await res.json();
        } catch (_) {}

        if (!res.ok) {

            let message =
                result.message || 'Failed to add menu items';

            if (result.errors) {

                const firstError =
                    Object.values(result.errors)[0];

                if (Array.isArray(firstError)) {
                    message = firstError[0];
                }
            }

            throw new Error(message);
        }

        showAlert(
            result.message ||
            'Menu items added successfully'
        );

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 700);

    } catch (error) {

        showAlert(
            error.message || 'Something went wrong',
            true
        );

    } finally {

        button.disabled = false;
        button.textContent = '+ Add Menu Items';
    }
}


// Render existing menu items
function renderMenuItems() {

    const container =
        document.getElementById('menu-list');

    if (!container) return;

    if (!MENU_DATA.length) {

        container.innerHTML =
            '<p style="color:#94a3b8;">No menu items added yet.</p>';

        return;
    }

    container.innerHTML = MENU_DATA.map(item => {

        const product =
            getMenuProduct(item.product_id);

        const productName = product
            ? product.name
            : 'Legacy / Manual Item';

        const imageUrl =
            item.image &&
            item.image.startsWith('http')
                ? item.image
                : BASE + '/' + (item.image || '').replace(/^\/+/, '');

        return `
            <div class="content-row">

                <img
                    src="${imageUrl}"
                    class="content-thumb"
                    alt=""
                >

                <div>
                    <strong>${item.title || ''}</strong>
                    <br>
                    <small>
                        Product: ${productName}
                    </small>
                </div>

                <div>
                    <small>
                        ${MENU_NAMES[item.menu] || item.menu || ''}
                    </small>
                </div>

                <div>
                    <small>
                        ${item.link || ''}
                    </small>
                </div>

                <div>
                    <small>
                        ${item.is_active ? 'Active' : 'Inactive'}
                    </small>
                </div>

                <button
                    class="btn-primary"
                    type="button"
                    onclick="editMenuItem(${item.id})"
                >
                    Edit
                </button>

                <button
                    class="btn-danger"
                    type="button"
                    onclick="deleteMenuItem(${item.id})"
                >
                    Delete
                </button>

            </div>
        `;

    }).join('');
}


// Update existing menu item
async function saveMenuItem() {

    // Edit ржХрж░рж╛рж░ рж╕ржорзЯ ржПржЗ ржлрж╛ржВрж╢ржиржЯрж┐ ржмрзНржпржмрж╣рж╛рж░ ржХрж░рзБржи
    if (editingMenuItemId === null) {
        showAlert('Please use Add Menu Items for new products', true);
        return;
    }

    const productId =
        document.getElementById('menu-new-product').value;

    const title =
        document.getElementById('menu-new-title').value.trim();

    if (!title) {
        showAlert('Title is required', true);
        return;
    }

    const orderValue =
        document.getElementById('menu-new-order').value.trim();

    const imageFileInput =
        document.getElementById('menu-new-image-file');

    const imageFile =
        imageFileInput &&
        imageFileInput.files &&
        imageFileInput.files[0]
            ? imageFileInput.files[0]
            : null;

    let imagePath =
        document.getElementById('menu-new-image').value.trim();

    try {

        if (imageFile) {

            showAlert('Uploading image...');

            imagePath =
                await uploadMenuImage(imageFile);
        }

        if (!imagePath) {
            showAlert('Please add an image', true);
            return;
        }

        const data = {

            menu:
                document.getElementById('menu-new-menu').value,

            product_id:
                productId
                    ? Number(productId)
                    : null,

            title: title,

            image: imagePath,

            link:
                document.getElementById('menu-new-link').value.trim(),

            price:
                document.getElementById('menu-new-price').value.trim()
                    || null,

            sort_order:
                orderValue === ''
                    ? null
                    : Number(orderValue),

            is_active:
                document.getElementById('menu-new-active').checked
        };

        const url =
            BASE + '/admin/menu-items/' + editingMenuItemId;

        const res = await fetch(url, {

            method: 'PUT',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },

            body: JSON.stringify(data)
        });

        if (!res.ok) {

            let message = 'Failed to update menu item';

            try {

                const error = await res.json();

                if (error.message) {
                    message = error.message;
                }

                if (error.errors) {

                    const firstError =
                        Object.values(error.errors)[0];

                    if (Array.isArray(firstError)) {
                        message = firstError[0];
                    }
                }

            } catch (_) {}

            throw new Error(message);
        }

        showAlert('Menu item updated');

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 600);

    } catch (e) {

        showAlert(
            e.message || 'Something went wrong',
            true
        );
    }
}


// Delete menu item
async function deleteMenuItem(id) {

    if (!confirm('Delete this menu item?')) {
        return;
    }

    try {

        const res = await fetch(
            BASE + '/admin/menu-items/' + id,
            {
                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                }
            }
        );

        if (!res.ok) {
            throw new Error('Failed to delete menu item');
        }

        showAlert('Menu item deleted');

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 600);

    } catch (e) {

        showAlert(
            e.message || 'Something went wrong',
            true
        );
    }
}


// Initialize Navbar Menu
document.addEventListener('DOMContentLoaded', function () {

    resetMenuForm();

    renderMenuItems();

});
let editingCategoryId = null;

const CATEGORY_DATA = <?php echo json_encode($categories->values(), 15, 512) ?>;
function editCategoryById(categoryId) {
    const category = CATEGORY_DATA.find(
        c => Number(c.id) === Number(categoryId)
    );

    if (!category) {
        showAlert('Category not found', true);
        return;
    }

    editingCategoryId = category.id;

    document.getElementById('cat-new-name').value = category.name;
    document.getElementById('cat-new-slug').value = category.slug;
    document.getElementById('cat-new-parent').value = category.parent_id ?? '';
    document.getElementById('cat-new-order').value = category.sort_order ?? 0;
    document.getElementById('cat-new-active').checked = Boolean(category.is_active);

    document.getElementById('category-form-title').textContent = 'Edit Category';

    const saveButton = document.getElementById('category-save-btn');
    saveButton.textContent = 'Update Category';

    document.getElementById('category-cancel-btn').style.display = 'inline-block';

    document.getElementById('cat-new-name').focus();
}

function resetCategoryForm() {
    editingCategoryId = null;

    document.getElementById('cat-new-name').value = '';
    document.getElementById('cat-new-slug').value = '';
    document.getElementById('cat-new-parent').value = '';
    document.getElementById('cat-new-order').value = 0;
    document.getElementById('cat-new-active').checked = true;

    document.getElementById('category-form-title').textContent = 'Create Category';

    document.getElementById('category-save-btn').textContent = '+ Add Category';

    document.getElementById('category-cancel-btn').style.display = 'none';
}
async function saveCategory() {

    const name =
        document.getElementById('cat-new-name').value.trim();

    const slug =
        document.getElementById('cat-new-slug').value.trim();

    const parentValue =
        document.getElementById('cat-new-parent').value;

    const sortOrder =
        document.getElementById('cat-new-order').value;

    const isActive =
        document.getElementById('cat-new-active').checked;

    const imageInput =
        document.getElementById('cat-new-image');

    const imageFile =
        imageInput && imageInput.files.length > 0
            ? imageInput.files[0]
            : null;


    if (!name || !slug) {
        showAlert('Category name and slug are required', true);
        return;
    }


    const isEditing =
        editingCategoryId !== null;


    const url = isEditing
        ? BASE + '/admin/categories/' + editingCategoryId
        : BASE + '/admin/categories';


    try {

        const formData = new FormData();

        formData.append('name', name);
        formData.append('slug', slug);
        if (parentValue !== '') {
            formData.append('parent_id', parentValue);
        }

        formData.append(
            'sort_order',
            sortOrder === '' ? '0' : sortOrder
        );

        formData.append(
            'is_active',
            isActive ? '1' : '0'
        );


        /*
         * IMPORTANT:
         * Send the actual File object.
         */
        if (imageFile instanceof File) {

            formData.append(
                'image',
                imageFile,
                imageFile.name
            );
        }


        /*
         * Laravel method spoofing for update.
         */
        if (isEditing) {
            formData.append('_method', 'PUT');
        }


        /*
         * Debug before sending.
         */
        console.log('Category image:', imageFile);

        for (const [key, value] of formData.entries()) {
            console.log(
                key,
                value instanceof File
                    ? {
                        name: value.name,
                        type: value.type,
                        size: value.size
                    }
                    : value
            );
        }


        const response = await fetch(url, {
            method: 'POST',

            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },

            body: formData
        });


        let data = {};

        try {
            data = await response.json();
        } catch (_) {}


        if (!response.ok) {

            if (data.errors) {

                const firstError =
                    Object.values(data.errors)[0]?.[0];

                throw new Error(
                    firstError ||
                    data.message ||
                    'Failed to save category'
                );
            }

            throw new Error(
                data.message ||
                'Failed to save category'
            );
        }


        showAlert(
            isEditing
                ? 'Category updated successfully'
                : 'Category created successfully'
        );


        setTimeout(() => {
            window.adminPreserveSessionAndReload();
        }, 500);


    } catch (error) {

        console.error(
            'Category save error:',
            error
        );

        showAlert(
            error.message,
            true
        );
    }
}


async function deleteCategory(categoryId) {
    const category = CATEGORY_DATA.find(
        c => Number(c.id) === Number(categoryId)
    );

    const categoryName = category ? category.name : 'this category';

    if (!confirm('Delete "' + categoryName + '"?')) {
        return;
    }

    try {
        const response = await fetch(
            BASE + '/admin/categories/' + categoryId,
            {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data.message || 'Failed to delete category'
            );
        }

        showAlert('Category deleted successfully');

        setTimeout(() => {
            window.adminPreserveSessionAndReload();
        }, 500);

        } catch (error) {
        console.error(error);
        showAlert(error.message, true);
    }
}

let editingBrandId = null;

const BRAND_DATA = <?php echo json_encode($brands->values(), 15, 512) ?>;

function editBrandById(brandId) {
    const brand = BRAND_DATA.find(
        b => Number(b.id) === Number(brandId)
    );

    if (!brand) {
        showAlert('Brand not found', true);
        return;
    }

    editingBrandId = brand.id;

    document.getElementById('brand-new-name').value =
        brand.name || '';

    document.getElementById('brand-new-slug').value =
        brand.slug || '';

    document.getElementById('brand-new-order').value =
        brand.sort_order ?? 0;

    document.getElementById('brand-new-active').checked =
        Boolean(brand.is_active);

    document.getElementById('brand-form-title').textContent =
        'Edit Brand';

    document.getElementById('brand-save-btn').textContent =
        'Update Brand';

    document.getElementById('brand-cancel-btn').style.display =
        'inline-block';

    document.getElementById('brand-new-name').focus();
}


function resetBrandForm() {
    editingBrandId = null;

    document.getElementById('brand-new-name').value = '';
    document.getElementById('brand-new-slug').value = '';
    document.getElementById('brand-new-order').value = 0;
    document.getElementById('brand-new-active').checked = true;

    document.getElementById('brand-form-title').textContent =
        'Create Brand';

    document.getElementById('brand-save-btn').textContent =
        '+ Add Brand';

    document.getElementById('brand-cancel-btn').style.display =
        'none';
}


async function saveBrand() {

    const name = document
        .getElementById('brand-new-name')
        .value
        .trim();

    const slug = document
        .getElementById('brand-new-slug')
        .value
        .trim();

    const sortOrder = document
        .getElementById('brand-new-order')
        .value;

    const isActive = document
        .getElementById('brand-new-active')
        .checked;

    if (!name || !slug) {
        showAlert(
            'Brand name and slug are required',
            true
        );
        return;
    }

    const isEditing =
        editingBrandId !== null;

    const url = isEditing
        ? BASE + '/admin/brands/' + editingBrandId
        : BASE + '/admin/brands';

    try {

        const formData = new FormData();

        formData.append('name', name);
        formData.append('slug', slug);
        formData.append(
            'sort_order',
            sortOrder === '' ? '0' : sortOrder
        );

        formData.append(
            'is_active',
            isActive ? '1' : '0'
        );

        if (isEditing) {
            formData.append('_method', 'PUT');
        }

        const response = await fetch(url, {
            method: 'POST',

            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF
            },

            body: formData
        });

        let data = {};

        try {
            data = await response.json();
        } catch (_) {}

        if (!response.ok) {

            if (data.errors) {
                const firstError =
                    Object.values(data.errors)[0]?.[0];

                throw new Error(
                    firstError ||
                    data.message ||
                    'Failed to save brand'
                );
            }

            throw new Error(
                data.message ||
                'Failed to save brand'
            );
        }

        showAlert(
            isEditing
                ? 'Brand updated successfully'
                : 'Brand created successfully'
        );

        setTimeout(() => {
            window.adminPreserveSessionAndReload();
        }, 500);

    } catch (error) {

        console.error('Brand save error:', error);

        showAlert(
            error.message,
            true
        );
    }
}


async function deleteBrand(brandId) {

    const brand =
        BRAND_DATA.find(
            b => Number(b.id) === Number(brandId)
        );

    const brandName =
        brand ? brand.name : 'this brand';

    if (
        !confirm(
            'Delete "' + brandName + '"?'
        )
    ) {
        return;
    }

    try {

        const response = await fetch(
            BASE + '/admin/brands/' + brandId,
            {
                method: 'DELETE',

                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }
        );

        const data =
            await response.json();

        if (!response.ok) {
            throw new Error(
                data.message ||
                'Failed to delete brand'
            );
        }

        showAlert(
            'Brand deleted successfully'
        );

        setTimeout(() => {
            window.adminPreserveSessionAndReload();
        }, 500);

    } catch (error) {

        console.error(error);

        showAlert(
            error.message,
            true
        );
    }
}


async function toggleBrandStatus(
    brandId,
    button
) {

    try {

        const response = await fetch(
            BASE +
            '/admin/brands/' +
            brandId +
            '/toggle-status',
            {
                method: 'PATCH',

                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }
        );

        const data =
            await response.json();

        if (!response.ok) {
            throw new Error(
                data.message ||
                'Failed to update brand status'
            );
        }

        if (data.is_active) {

            button.textContent = 'Active';

            button.classList.remove(
                'status-cancelled'
            );

            button.classList.add(
                'status-completed'
            );

        } else {

            button.textContent = 'Hidden';

            button.classList.remove(
                'status-completed'
            );

            button.classList.add(
                'status-cancelled'
            );
        }

        showAlert(
            'Brand status updated successfully'
        );

    } catch (error) {

        console.error(error);

        showAlert(
            error.message,
            true
        );
    }
}


window.editBrandById = editBrandById;
window.resetBrandForm = resetBrandForm;
window.saveBrand = saveBrand;
window.deleteBrand = deleteBrand;
window.toggleBrandStatus = toggleBrandStatus;
window.editCategoryById = editCategoryById;
window.resetCategoryForm = resetCategoryForm;
window.saveCategory = saveCategory;
window.deleteCategory = deleteCategory;


/* FIXED: Category Status */
async function toggleCategoryStatus(categoryId, button) {
    try {
        const response = await fetch(
            BASE + '/admin/categories/' + categoryId + '/toggle-status',
            {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json'
                }
            }
        );

        if (!response.ok) {
            throw new Error('Failed to update category status');
        }

        const currentlyActive =
            button.classList.contains('status-completed');

        if (currentlyActive) {
            button.textContent = 'Hidden';

            button.classList.remove('status-completed');
            button.classList.add('status-cancelled');
        } else {
            button.textContent = 'Active';

            button.classList.remove('status-cancelled');
            button.classList.add('status-completed');
        }

        showAlert('Category status updated successfully');

    } catch (error) {
        console.error(error);
        showAlert(error.message, true);
    }
}
document.getElementById('cat-new-image')?.addEventListener('change', function () {
    const file = this.files[0];

    const name = document.getElementById('cat-new-image-name');
    const preview = document.getElementById('cat-new-image-preview');

    if (!file) {
        name.textContent = '';
        preview.style.display = 'none';
        preview.src = '';
        return;
    }

    name.textContent = file.name;

    const reader = new FileReader();

    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };

    reader.readAsDataURL(file);
});

</script>
<!-- Edit Hero Slide Modal -->
<div id="edit-hero-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:10000;overflow:auto;padding:40px 15px;">
    <div style="max-width:650px;margin:auto;background:#fff;border-radius:12px;padding:25px;box-shadow:0 10px 40px rgba(0,0,0,.25);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3 style="margin:0;">Edit Hero Slide</h3>
            <button type="button" onclick="closeEditHero()" style="border:0;background:none;font-size:24px;cursor:pointer;">&times;</button>
        </div>
        <input type="hidden" id="hero-edit-id">
        <div class="form-grid">
            <div class="form-group">
                <label>Banner name (optional)</label>
                <input type="text" id="hero-edit-title">
            </div>
            <div class="form-group">
                <label>Where should the banner go? (optional)</label>
                <input type="text" id="hero-edit-link">
            </div>
            <div class="form-group">
                <label>Display order (smaller number appears first)</label>
                <input type="number" min="0" id="hero-edit-order">
            </div>
            <div class="form-group">
                <label>Banner image</label>
                <button type="button" class="btn-primary" onclick="document.getElementById('hero-edit-image-file').click()">Add Image</button>
                <input type="file" id="hero-edit-image-file" accept="image/jpeg,image/png,image/webp,image/gif" hidden onchange="uploadHeroEditImage(this)">
                <small style="display:block;margin-top:6px;color:#64748b;">Recommended: 1650 ╤В╨д╨мтХи╨╖ 500 px. Other sizes are automatically cropped to fit.</small>
                <img id="hero-edit-preview" alt="Hero preview" style="display:none;width:264px;aspect-ratio:1650 / 500;object-fit:cover;margin-top:8px;border-radius:6px;">
                <input type="hidden" id="hero-edit-image" value="">
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" id="hero-edit-active"> Active
                </label>
            </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:20px;">
            <button type="button" class="btn btn-primary" onclick="saveEditedHero()">Save Changes</button>
            <button type="button" class="btn-danger" onclick="closeEditHero()">Cancel</button>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div
    id="edit-product-modal"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99999;overflow-y:auto;padding:20px 15px;"
>
    <div
       style="max-width:850px;margin:0 auto 20px;background:#fff;border-radius:12px;padding:25px;box-shadow:0 10px 40px rgba(0,0,0,.25);position:relative;"
    >
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3 style="margin:0;">Edit Product</h3>

            <button
                type="button"
                onclick="closeEditProduct()"
                style="border:0;background:none;font-size:24px;cursor:pointer;"
            >
                &times;
            </button>
        </div>

        <input type="hidden" id="p-edit-id">

        <div class="form-grid">

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" id="p-edit-name">
            </div>

            <div class="form-group">
                <label>Slug</label>
                <input type="text" id="p-edit-slug">
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" id="p-edit-price" step="0.01">
            </div>
            <div class="form-group">
    <label>Discount Percentage (%)</label>
    <input
        type="number"
        id="p-edit-discount"
        min="0"
        max="100"
        step="0.01"
        placeholder="0"
    >
</div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" id="p-edit-stock">
            </div>

            <div class="form-group">
                <label>Category</label>
                <select id="p-edit-cat">
                    <option value="">No Category</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

           <div class="form-group">
    <label>Brand</label>
    <select id="p-edit-brand">
        <option value="">No Brand</option>
        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($b->id); ?>"><?php echo e($b->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="form-group">
    <label>Variant Group</label>
    <select id="p-edit-variant-group">
        <option value="">Main Product / No Variant</option>
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($vp->id); ?>"><?php echo e($vp->name); ?> (#<?php echo e($vp->id); ?>)</option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="form-group">
    <label>Variant Color</label>
    <input type="text" id="p-edit-variant-color" placeholder="Red, Blue, Green">
</div>
            </div>

<!-- Product Images and Sizes Row -->
<div style="
    display:grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap:15px;
    width:100%;
    grid-column:1 / -1;
    align-items:start;
">

    <!-- Product Image -->
    <div class="form-group">
        <label>Product Image</label>

        <button type="button" class="btn-primary"
            onclick="document.getElementById('p-edit-image-file').click()">
            Add Image
        </button>

        <input type="hidden" id="p-edit-image">

        <input type="file" id="p-edit-image-file"
            accept="image/jpeg,image/png,image/webp,image/gif"
            hidden onchange="uploadProductEditImage(this)">

        <img id="p-edit-image-preview"
            alt="Product preview"
            style="display:none;width:80px;height:80px;object-fit:contain;margin-top:8px;border-radius:6px;">
    </div>

    <!-- Additional Product Images -->
    <div class="form-group">
        <label>Additional Product Images</label>

        <label for="p-edit-gallery-files"
            class="btn-primary"
            style="display:inline-block;cursor:pointer;">
            Add Images
        </label>

        <input type="hidden" id="p-edit-gallery-images" value="[]">

        <input type="file" id="p-edit-gallery-files"
            accept="image/jpeg,image/png,image/webp,image/gif"
            multiple hidden onchange="uploadProductGalleryImages(this)">

        <div id="p-edit-gallery-preview"
            style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
        </div>
    </div>

    <!-- Sizes -->
    <div class="form-group">
        <label>Sizes</label>
        <input type="text" id="p-edit-sizes"
            placeholder="Single, Double, King"
            style="width:100%;">
    </div>

</div>

            <div class="form-group">
                <label>Description</label>
                <textarea id="p-edit-desc" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Benefits</label>
                <textarea id="p-edit-benefits" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Use To</label>
                <textarea id="p-edit-useto" rows="3"></textarea>
            </div>

        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
            <button
                type="button"
                class="btn btn-primary"
                onclick="saveEditedProduct()"
            >
                Save Changes
            </button>

            <button
                type="button"
                class="btn-danger"
                onclick="closeEditProduct()"
            >
                Cancel
            </button>
        </div>
    </div>
</div>

<script>

/* Edit Product */
function editProduct(id) {

    const product = PRODUCT_DATA.find(
        p => Number(p.id) === Number(id)
    );

    if (!product) {
        showAlert('Product not found', true);
        return;
    }

    document.getElementById('p-edit-id').value =
        product.id ?? '';

    document.getElementById('p-edit-name').value =
        product.name ?? '';

    document.getElementById('p-edit-slug').value =
        product.slug ?? '';

    document.getElementById('p-edit-price').value =
        product.price ?? '';
        document.getElementById('p-edit-discount').value =
    product.discount_percentage ?? 0;

    document.getElementById('p-edit-stock').value =
        product.stock ?? '';

    document.getElementById('p-edit-cat').value =
        product.category_id ?? '';

    document.getElementById('p-edit-brand').value =
        product.brand_id ?? '';

    document.getElementById('p-edit-variant-group').value =
        product.variant_group_id ?? '';

    document.getElementById('p-edit-variant-color').value =
        product.variant_color ?? '';

    document.getElementById('p-edit-image').value =
        product.image ?? '';
    document.getElementById('p-edit-image-file').value = '';
    previewProductEditImage(product.image ?? '');
    document.getElementById('p-edit-gallery-files').value = '';
    document.getElementById('p-edit-gallery-images').value =
        JSON.stringify(Array.isArray(product.gallery_images) ? product.gallery_images : []);
    renderProductGalleryPreview();

    document.getElementById('p-edit-desc').value =
        product.description ?? '';

    document.getElementById('p-edit-sizes').value =
        product.sizes ?? '';

    document.getElementById('p-edit-benefits').value =
        product.benefits ?? '';

    document.getElementById('p-edit-useto').value =
        product.use_to ?? '';

    document.getElementById('edit-product-modal').style.display =
        'block';
}

function previewProductEditImage(image) {
    const preview = document.getElementById('p-edit-image-preview');
    if (!preview) return;
    preview.src = image ? heroImageUrl(image) : '';
    preview.style.display = image ? 'block' : 'none';
}

async function uploadProductEditImage(input) {
    if (!input.files || !input.files[0]) return;
    try {
        showAlert('Uploading image...');
        const path = await uploadHeroImage(input.files[0]);
        document.getElementById('p-edit-image').value = path;
        previewProductEditImage(path);
        showAlert('Image uploaded. Save the product to apply it.');
    } catch (error) {
        showAlert(error.message, true);
    } finally {
        input.value = '';
    }
}

function renderProductGalleryPreview() {
    const preview = document.getElementById('p-edit-gallery-preview');
    const galleryField = document.getElementById('p-edit-gallery-images');
    if (!preview || !galleryField) return;

    let images = [];
    try {
        images = JSON.parse(galleryField.value || '[]');
    } catch (error) {
        console.error('Could not read product gallery images:', error);
        showAlert('Could not read the product gallery. Please reload the product.', true);
        return;
    }

    preview.replaceChildren();
    images.forEach(function (path, index) {
        const item = document.createElement('div');
        item.style.cssText = 'position:relative;width:72px;height:72px;';

        const image = document.createElement('img');
        image.src = heroImageUrl(path);
        image.alt = 'Product gallery image ' + (index + 1);
        image.style.cssText = 'width:100%;height:100%;object-fit:contain;border:1px solid #ddd;border-radius:5px;';

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.textContent = '╤В╨д╨мтХи╨╖';
        remove.setAttribute('aria-label', 'Remove gallery image ' + (index + 1));
        remove.style.cssText = 'position:absolute;top:-7px;right:-7px;width:22px;height:22px;border:0;border-radius:50%;background:#dc3545;color:#fff;line-height:1;cursor:pointer;';
        remove.addEventListener('click', function () {
            images.splice(index, 1);
            galleryField.value = JSON.stringify(images);
            renderProductGalleryPreview();
        });

        item.append(image, remove);
        preview.appendChild(item);
    });
}

async function uploadProductGalleryImages(input) {
    const files = Array.from(input.files || []);
    if (!files.length) return;

    const galleryField = document.getElementById('p-edit-gallery-images');
    let images;
    try {
        images = JSON.parse(galleryField.value || '[]');
    } catch (error) {
        showAlert('Could not read the product gallery. Please reload the product.', true);
        input.value = '';
        return;
    }

    if (images.length + files.length > 20) {
        showAlert('A product can have up to 20 additional images.', true);
        input.value = '';
        return;
    }

    try {
        showAlert('Uploading product gallery images...');
        const paths = await Promise.all(files.map(file => uploadHeroImage(file)));
        galleryField.value = JSON.stringify(images.concat(paths));
        renderProductGalleryPreview();
        showAlert('Gallery images uploaded. Save the product to apply them.');
    } catch (error) {
        showAlert(error.message, true);
    } finally {
        input.value = '';
    }
}


/* Close Edit Product */
function closeEditProduct() {

    const modal =
        document.getElementById('edit-product-modal');

    if (modal) {
        modal.style.display = 'none';
    }
}


/* Save Edited Product */
async function saveEditedProduct() {

    const id =
        document.getElementById('p-edit-id').value;

    if (!id) {
        showAlert('Product ID is missing', true);
        return;
    }

    const data = {
        name:
            document.getElementById('p-edit-name').value.trim(),

        slug:
            document.getElementById('p-edit-slug').value.trim(),

        price:
    document.getElementById('p-edit-price').value,

discount_percentage:
    document.getElementById('p-edit-discount')?.value || 0,

        stock:
            document.getElementById('p-edit-stock').value,

        category_id:
            document.getElementById('p-edit-cat').value || null,

        brand_id:
            document.getElementById('p-edit-brand').value || null,

        variant_group_id:
            document.getElementById('p-edit-variant-group').value || null,

        variant_color:
            document.getElementById('p-edit-variant-color').value.trim() || null,

        image:
            document.getElementById('p-edit-image').value.trim() || null,

        gallery_images:
            JSON.parse(document.getElementById('p-edit-gallery-images').value || '[]'),

        description:
            document.getElementById('p-edit-desc').value.trim() || null,

        sizes:
            document.getElementById('p-edit-sizes').value.trim() || null,

        benefits:
            document.getElementById('p-edit-benefits').value.trim() || null,

        use_to:
            document.getElementById('p-edit-useto').value.trim() || null
    };

    try {

        const response = await fetch(
            BASE + '/admin/products/' + id,
            {
                method: 'PUT',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF
                },

                body: JSON.stringify(data)
            }
        );

        const result =
            await response.json().catch(() => ({}));

        if (!response.ok) {

            let message =
                result.message ||
                'Failed to update product';

            if (result.errors) {
                message =
                    Object.values(result.errors)
                        .flat()
                        .join(' ');
            }

            throw new Error(message);
        }

        closeEditProduct();

        showAlert('Product updated successfully');

        setTimeout(() => {
            adminPreserveSessionAndReload();
        }, 600);

    } catch (error) {

        console.error(error);

        showAlert(
            error.message,
            true
        );
    }
}

window.editProduct = editProduct;
window.closeEditProduct = closeEditProduct;
window.saveEditedProduct = saveEditedProduct;

</script>
<script>
    window.adminPreserveSessionAndReload = function () {
        window.__adminPageNavigationExpected = true;
        window.location.reload();
    };

    (function () {
        document.addEventListener('click', function (event) {
            const link = event.target.closest && event.target.closest('a[href]');
            if (!link || link.target === '_blank') return;
            const href = link.getAttribute('href') || '';
            if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0) return;
            try {
                if (new URL(link.href, window.location.href).origin === window.location.origin) {
                    window.__adminPageNavigationExpected = true;
                }
            } catch (error) {}
        }, true);

        const storefrontForm = document.getElementById('admin-view-storefront-form');
        if (storefrontForm) storefrontForm.addEventListener('submit', function () {
            window.__adminPageNavigationExpected = true;
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'F5' || ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'r')) {
                window.__adminPageNavigationExpected = true;
            }
        }, true);

    })();
</script>
<script>
    (function () {
        const time = document.getElementById('admin-clock-time');
        const date = document.getElementById('admin-clock-date');
        if (!time || !date) return;
        const timeFormat = new Intl.DateTimeFormat('en-BD', { timeZone: 'Asia/Dhaka', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
        const dateFormat = new Intl.DateTimeFormat('en-BD', { timeZone: 'Asia/Dhaka', weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        function updateAdminClock() {
            const now = new Date();
            time.textContent = timeFormat.format(now);
            date.textContent = dateFormat.format(now);
        }
        updateAdminClock();
        window.setInterval(updateAdminClock, 1000);
    })();
</script>
<script>
    (function () {
        const storageKey = 'admin-dashboard-auto-refresh';
        let refreshTimer = null;
        const button = document.getElementById('admin-auto-refresh-toggle');

        function setAutoRefresh(enabled) {
            try { localStorage.setItem(storageKey, enabled ? 'on' : 'off'); } catch (error) {}
            if (button) {
                button.textContent = enabled ? 'Auto Refresh (1 min): On' : 'Auto Refresh (1 min): Off';
                button.setAttribute('aria-pressed', enabled ? 'true' : 'false');
            }
            if (refreshTimer) window.clearInterval(refreshTimer);
            refreshTimer = enabled ? window.setInterval(function () { window.adminPreserveSessionAndReload(); }, 60000) : null;
        }

        window.toggleAdminAutoRefresh = function () {
            const enabled = button && button.getAttribute('aria-pressed') === 'true';
            setAutoRefresh(!enabled);
        };

        let isEnabled = false;
        try { isEnabled = localStorage.getItem(storageKey) === 'on'; } catch (error) {}
        setAutoRefresh(isEnabled);
    })();
</script>
</body>
</html>
<?php /**PATH /home/comfortfoam/newcomfort/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>
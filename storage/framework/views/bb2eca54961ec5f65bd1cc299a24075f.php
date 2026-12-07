<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comfort Admin - Site Content</title>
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
            display: flex; flex-direction: column;
            position: fixed; top: 0; bottom: 0; left: 0;
            z-index: 100; color: #fff;
        }
        .sidebar-brand {
            padding: 24px 20px;
            display: flex; align-items: center; gap: 12px;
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

        .sidebar-menu { padding: 20px 12px; flex: 1; overflow-y: auto; }
        .menu-label { font-size: 11px; font-weight: 700; letter-spacing: 0.08em; color: #475569; padding: 0 12px 10px; text-transform: uppercase; }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; color: var(--sidebar-text);
            text-decoration: none; font-size: 14px; font-weight: 600;
            border-radius: 10px; margin-bottom: 4px;
            transition: all 0.15s ease;
        }
        .nav-item:hover { background: var(--sidebar-hover); color: #f8fafc; }
        .nav-item.active { background: var(--primary-orange); color: #ffffff; box-shadow: 0 4px 14px rgba(255, 107, 0, 0.35); }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-more { margin: 10px 8px 0; color: var(--sidebar-text); }
        .sidebar-more summary { padding: 10px 6px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .sidebar-more .nav-item { font-size: 13px; padding-left: 12px; }

        .sidebar-footer {
            padding: 16px 20px; border-top: 1px solid var(--sidebar-border);
            display: flex; align-items: center; justify-content: space-between; background: #090d16;
        }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-avatar { width: 36px; height: 36px; background: #334155; color: #94a3b8; font-weight: 700; font-size: 13px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .user-details h4 { font-size: 13px; font-weight: 600; color: #f1f5f9; line-height: 1.2; }
        .user-details p { font-size: 11px; color: #64748b; }

        /* Main Content Wrapper */
        .main-wrapper { margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            height: 64px; background: #fff; border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 32px; position: sticky; top: 0; z-index: 90;
        }
        .breadcrumb { font-size: 13px; color: var(--text-muted); display: flex; gap: 6px; align-items: center; }
        .breadcrumb span { color: var(--text-dark); font-weight: 600; }
        .topbar-actions { display: flex; gap: 12px; }
        .admin-clock { margin-left: auto; margin-right: 16px; text-align: right; line-height: 1.35; white-space: nowrap; }
        .admin-clock-time { color: var(--text-dark); font-size: 14px; font-weight: 700; font-variant-numeric: tabular-nums; }
        .admin-clock-date { color: var(--text-muted); font-size: 11px; }
        .btn-topbar {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px;
            background: #fff; border: 1px solid var(--border-color); border-radius: 8px;
            font-size: 13px; font-weight: 600; color: var(--text-dark); text-decoration: none;
            cursor: pointer; transition: all 0.15s ease;
        }
        .btn-topbar:hover { background: #f8fafc; border-color: #cbd5e1; }

        .content-body { padding: 32px; max-width: 1400px; margin: 0 auto; width: 100%; }
        .card { background: #fff; border: 1px solid var(--border-color); border-radius: 14px; padding: 24px; margin-bottom: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .card h2 { margin-top: 0; font-size: 18px; font-weight: 700; border-bottom: 1px solid var(--border-color); padding-bottom: 14px; margin-bottom: 18px; }

        .btn-submit { background: var(--primary-orange); color: #fff; border: 0; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        .btn-submit:hover { background: var(--primary-orange-hover); }
        .content-categories { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 22px; }
        .content-category { border: 1px solid var(--border-color); background: #fff; color: var(--text-dark); border-radius: 999px; padding: 9px 15px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .content-category:hover, .content-category.active { background: var(--primary-orange); border-color: var(--primary-orange); color: #fff; }
        .admin-hidden { display: none !important; }
        .content-guide { border-left: 4px solid var(--primary-orange); background: #fff7ed; border-radius: 8px; padding: 14px 16px; color: #7c2d12; line-height: 1.6; margin-bottom: 18px; }
        .content-guide strong { display: block; color: #9a3412; margin-bottom: 3px; }
        .list-hint { display: block; margin: -8px 0 12px; color: var(--text-muted); font-size: 13px; }
        .btn-sm { padding: 4px 8px; font-size: 12px; border-radius: 4px; cursor: pointer; border: 1px solid var(--border-color); background: #fff; }
        .btn-danger { color: #dc2626; border-color: #fecaca; background: #fff; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-danger:hover { background: #fee2e2; }

        .alert { padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 20px; display: none; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .hint { color: var(--text-muted); font-size: 14px; margin-bottom: 20px; }
        .set-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; }
        .set-field label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: var(--text-dark); }
        .set-field input[type=text], .set-field input[type=number], .set-field textarea { width: 100%; padding: 8px 10px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; }
        .set-field small { color: var(--text-muted); display: block; margin-top: 4px; }
        .set-img { display: flex; gap: 10px; align-items: center; }
        .set-img img { width: 64px; height: 44px; object-fit: contain; border: 1px solid var(--border-color); border-radius: 6px; background: #f8fafc; }
        .set-group { margin: 22px 0 10px; font-size: 15px; font-weight: 700; background: #f8fafc; border: 1px solid var(--border-color); padding: 8px 12px; border-radius: 8px; }
        .item-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; align-items: end; padding: 12px 0; border-bottom: 1px solid var(--border-color); }
        .item-row label { display: block; font-size: 11px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px; }
        .item-row input[type=text], .item-row input[type=number], .item-row select, .item-row textarea { width: 100%; padding: 6px 8px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 13px; }
        .item-row textarea { min-height: 54px; }
        .item-img { display: flex; gap: 8px; align-items: center; }
        .item-img img { width: 54px; height: 40px; object-fit: contain; border: 1px solid var(--border-color); border-radius: 6px; background: #f8fafc; }
        .item-actions { display: flex; gap: 6px; align-items: center; }
        .add-box { margin-top: 18px; padding: 18px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; }
        .btn-upload { position: relative; overflow: hidden; display: inline-block; }
        .btn-upload input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .brand-products-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 260px;
    gap: 20px;
    align-items: start;
}
/* Popular Products Selection Manager */

.popular-manager-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(320px, 0.9fr);
    gap: 20px;
    align-items: start;
}

.popular-manager-left,
.popular-manager-right {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    min-width: 0;
}

.popular-manager-left h3,
.popular-manager-right h3 {
    font-size: 15px;
    margin-bottom: 12px;
}

.popular-manager-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 10px;
    max-height: 560px;
    overflow-y: auto;
}

.popular-manager-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px;
    border: 1px solid var(--border-color);
    border-radius: 9px;
    cursor: pointer;
    min-width: 0;
}

.popular-manager-option:hover {
    border-color: var(--primary-orange);
    background: var(--primary-orange-light);
}

.popular-manager-option input {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    accent-color: var(--primary-orange);
}

.popular-manager-option img {
    width: 48px;
    height: 48px;
    object-fit: contain;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    background: #f8fafc;
    flex-shrink: 0;
}

.popular-manager-product-name {
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.popular-manager-counter {
    color: var(--primary-orange);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 12px;
}

.popular-custom-item {
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 13px;
    margin-bottom: 12px;
}

.popular-custom-item h4 {
    font-size: 13px;
    margin-bottom: 12px;
}

.popular-custom-item label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin: 10px 0 5px;
}

.popular-custom-item input[type="text"] {
    width: 100%;
    padding: 9px;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    font-size: 13px;
}

.popular-custom-image {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.popular-custom-image img {
    width: 65px;
    height: 55px;
    object-fit: contain;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    background: #f8fafc;
}

.popular-manager-save {
    width: 100%;
    margin-top: 12px;
}

@media (max-width: 800px) {
    .popular-manager-layout {
        grid-template-columns: 1fr;
    }

    .popular-manager-list {
        grid-template-columns: 1fr;
        max-height: 420px;
    }
}

.brand-products-left,
.brand-products-right {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
}

.brand-products-left h3,
.brand-products-right h3 {
    font-size: 15px;
    margin-bottom: 12px;
}

.brand-products-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 10px;
    max-height: 520px;
    overflow-y: auto;
    padding: 2px;
}

.brand-product-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px;
    border: 1px solid var(--border-color);
    border-radius: 9px;
    cursor: pointer;
    min-width: 0;
}

.brand-product-option:hover {
    border-color: var(--primary-orange);
    background: var(--primary-orange-light);
}

.brand-product-option input {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    accent-color: var(--primary-orange);
}

.brand-product-option img {
    width: 48px;
    height: 48px;
    object-fit: contain;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    background: #f8fafc;
    flex-shrink: 0;
}

.brand-product-name {
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.brand-product-counter {
    font-size: 13px;
    font-weight: 700;
    color: var(--primary-orange);
    margin-bottom: 12px;
}

.brand-section-select {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: #fff;
    font-size: 13px;
}

.brand-products-save {
    width: 100%;
    margin-top: 18px;
}

@media (max-width: 700px) {
    .brand-products-layout {
        grid-template-columns: 1fr;
    }

    .brand-products-list {
        grid-template-columns: 1fr;
        max-height: 420px;
    }
}
    </style>
</head>
<body>

    <!-- Sidebar -->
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
            
            <a href="<?php echo e(url('/admin?tab=dashboard-tab')); ?>" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            <details class="sidebar-more">
                <summary>Products</summary>
                <a href="<?php echo e(url('/admin?tab=products-tab')); ?>" class="nav-item">Product catalog</a>
                <a href="<?php echo e(url('/admin?tab=categories-tab')); ?>" class="nav-item">Product categories</a>
                <a href="<?php echo e(url('/admin?tab=brands-tab')); ?>" class="nav-item">Brands</a>
            </details>

            <a href="<?php echo e(url('/admin?tab=orders-tab')); ?>" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Orders
            </a>

            <div class="menu-label">Website</div>
            <details class="sidebar-more">
                <summary>Hero slider</summary>
                <a href="<?php echo e(url('/admin?tab=hero-tab')); ?>" class="nav-item">Homepage banners</a>
            </details>
            <details class="sidebar-more">
                <summary>Mega menu</summary>
                <a href="<?php echo e(url('/admin?tab=navbar-tab')); ?>" class="nav-item">Mega menu categories</a>
                <a href="<?php echo e(url('/admin?tab=menu-tab')); ?>" class="nav-item">Mega menu product links</a>
            </details>
            <a href="<?php echo e(url('/admin/content?category=homepage')); ?>" class="nav-item active">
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
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="breadcrumb">
                Admin / <span>Site Content</span>
            </div>
            <div class="admin-clock" aria-label="Dhaka date and time">
                <div class="admin-clock-time" id="admin-clock-time"></div>
                <div class="admin-clock-date" id="admin-clock-date"></div>
            </div>
            <div class="topbar-actions">
                <a href="<?php echo e(url('/')); ?>" target="_blank" class="btn-topbar"><span>🏪</span> View Store</a>
            </div>
        </header>

        <div class="content-body">
            <div id="alert-box" class="alert"></div>
            <div class="content-guide">
               
<strong>এখান থেকে ওয়েবসাইটের লেখা, ছবি ও পণ্য তালিকা বদলান</strong>
আগে উপরের বিষয় বেছে নিন। ছবি যোগ করতে “Add Image” চাপুন, তারপর প্রতিটি আইটেমের পাশে “Save” দিন।

            </div>
            <div class="content-categories" id="content-categories" aria-label="Website content sections">
                <button type="button" class="content-category" data-category="homepage" onclick="showContentCategory('homepage', this)">Homepage / হোমপেজ</button>
                <button type="button" class="content-category" data-category="products" onclick="showContentCategory('products', this)">Products / পণ্যসমূহ</button>
                <button type="button" class="content-category" data-category="videos" onclick="showContentCategory('videos', this)">Videos / ভিডিওসমূহ</button>
                <button type="button" class="content-category" data-category="contact" onclick="showContentCategory('contact', this)">Header &amp; Contact / যোগাযোগ</button>
                <button type="button" class="content-category" data-category="footer" onclick="showContentCategory('footer', this)">Footer / ফুটার</button>
                <button type="button" class="content-category" data-category="about" onclick="showContentCategory('about', this)">About / আমাদের সম্পর্কে</button>
                <button type="button" class="content-category" data-category="all" onclick="showContentCategory('all', this)">All / সব</button>
            </div>

            <div class="card" id="settings-card">
                <h2>Website settings</h2>
                <div id="settings-box"></div>
                <button type="button" class="btn-submit" style="margin-top:18px;" onclick="saveSettings()">Save website text &amp; images</button>
            </div>

            <div id="lists-box"></div>
        </div>
    </div>

    <script>
        const BASE = <?php echo json_encode(rtrim(url('/'), '/'), 512) ?>;
        const settingDefs = <?php echo json_encode($settings, 15, 512) ?>;
        const listDefs = <?php echo json_encode($lists, 15, 512) ?>;
        const items = <?php echo json_encode($items, 15, 512) ?>;
        const productOptions = <?php echo json_encode($productOptions, 15, 512) ?>;

        function showAlert(msg, isError = false) {
            const el = document.getElementById('alert-box');
            el.textContent = msg;
            el.className = 'alert ' + (isError ? 'alert-error' : 'alert-success');
            el.style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => { el.style.display = 'none'; }, 4000);
        }
        const esc = v => String(v == null ? '' : v).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

        function renderSettings() {
            const box = document.getElementById('settings-box');
            let html = '<div class="set-grid">';
            for (const [key, meta] of Object.entries(settingDefs)) {
                const label = meta.label || key;
                const type = meta.type || 'text';
                const val = meta.value || '';
                const desc = meta.hint || '';
                const category = contentCategoryForSetting(meta.group);

                html += `<div class="set-field" data-admin-category="${category}"><label>${esc(label)}</label>`;
                if (type === 'image') {
                    const imgUrl = val ? (/^(https?:)?\/\//i.test(val) ? val : BASE + '/' + val.replace(/^\/+/, '')) : '';
                    html += `
                        <div class="set-img">
                            <img src="${esc(imgUrl)}" id="prev-${esc(key)}" onerror="this.src='https://via.placeholder.com/60?text=No+Img'">
                            <span class="btn-sm btn-upload">Add Image<input type="file" accept="image/*" onchange="uploadSettingImg(this, '${esc(key)}')"></span>
                            <input type="hidden" id="set-${esc(key)}" value="${esc(val)}">
                        </div>`;
                } else if (type === 'textarea') {
                    html += `<textarea id="set-${esc(key)}" rows="3">${esc(val)}</textarea>`;
                } else if (type === 'number') {
                    html += `<input type="number" id="set-${esc(key)}" value="${esc(val)}" min="1" max="24" step="1">`;
                } else {
                    html += `<input type="text" id="set-${esc(key)}" value="${esc(val)}">`;
                }
                if (desc) html += `<small>${esc(desc)}</small>`;
                html += `</div>`;
            }
            html += '</div>';
            box.innerHTML = html;
        }

        function contentCategoryForSetting(group) {
            if (group === 'Header & contact' || group === 'Contact page') return 'contact';
            if (group === 'Footer') return 'footer';
            if (group === 'All Products page') return 'products';
            return 'homepage';
        }

        function contentCategoryForList(key) {
    if (
        key === 'popular_mattresses' ||
        key === 'new_arrivals' ||
        key === 'brand_sections' ||
        key === 'brand_products'
    ) return 'products';

    if (key === 'videos' || key === 'all_videos') return 'videos';
    if (key === 'showrooms') return 'contact';
    if (key === 'about_page') return 'about';
    if (key.indexOf('footer_') === 0 || key.indexOf('social_') === 0) return 'footer';

    return 'homepage';
}

        function showContentCategory(category, button) {
            const categoryElements = document.querySelectorAll('[data-admin-category]');
            categoryElements.forEach(function (section) {
                section.classList.toggle('admin-hidden', category !== 'all' && section.dataset.adminCategory !== category);
            });
            const hasSettings = Array.from(document.querySelectorAll('.set-field[data-admin-category]')).some(function (field) {
                return category === 'all' || field.dataset.adminCategory === category;
            });
            document.getElementById('settings-card').classList.toggle('admin-hidden', !hasSettings);
            document.querySelectorAll('.content-category').forEach(function (tab) {
                tab.classList.toggle('active', tab === button);
                tab.setAttribute('aria-pressed', tab === button ? 'true' : 'false');
            });
        }

        async function uploadSettingImg(input, key) {
            if (!input.files || !input.files[0]) return;
            const fd = new FormData();
            fd.append('image', input.files[0]);
            try {
                const res = await fetch((BASE || '') + '/admin/upload', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: fd
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok || !json.path) throw new Error(json.message || 'Upload failed');
                document.getElementById('set-' + key).value = json.path;
                document.getElementById('prev-' + key).src =
    '/' + json.path.replace(/^\/+/, '');
                showAlert('Image uploaded. Remember to click Save below.');
            } catch (e) {
                showAlert('Upload failed: ' + e.message, true);
            } finally {
                input.value = '';
            }
        }

        
async function saveSettings() {
    const settings = {};

    for (const key of Object.keys(settingDefs)) {
        const el = document.getElementById('set-' + key);
        if (el) settings[key] = el.value;
    }

    try {
        const res = await fetch((BASE || '') + '/admin/settings', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ settings })
        });

        if (!res.ok) throw new Error('Save failed');

        showAlert('Saved all settings successfully.');

    } catch (e) {
        showAlert(e.message, true);
    }
}

       function getBrandSectionOptions() {
    const sectionSlugs = (items || [])
        .filter(function (item) {
            return item.list === 'brand_sections';
        })
        .map(function (item) {
            return String(item.link || '').trim();
        })
        .filter(Boolean);

    const usedSections = (items || [])
        .filter(function (item) {
            return item.list === 'brand_products';
        })
        .map(function (item) {
            return String(item.text || '').trim();
        })
        .filter(Boolean);

    return [...new Set([
        ...sectionSlugs,
        ...usedSections,
        'all'
    ])];
}
function brandProductImageUrl(path) {
    if (!path) return '';

    return /^(https?:)?\/\//i.test(path)
        ? path
        : BASE + '/' + String(path).replace(/^\/+/, '');
}

function renderBrandProductsManager(groupTitle, gItems) {

    const sectionOptions = getBrandSectionOptions();

    const defaultSection =
        gItems.length && gItems[0].text
            ? gItems[0].text
            : (sectionOptions[0] || 'all');

    let html = `
        <div class="card list-card"
             id="list-brand_products"
             data-admin-category="products">

            <h2>
                ${esc(groupTitle)}
                <small>(${gItems.length} saved products)</small>
            </h2>

            <div class="brand-products-layout">

                <div class="brand-products-left">
                    <h3>Select Products</h3>

                    <div class="brand-product-counter"
                         id="brand-product-counter">
                        0 / 8 selected
                    </div>

                    <div class="brand-products-list">
    `;

    const selectedSlugs = gItems
        .filter(item => String(item.text) === String(defaultSection))
        .map(item => String(item.link));

    productOptions.forEach(function (product) {

        const checked = selectedSlugs.includes(String(product.value))
            ? 'checked'
            : '';

        const imageUrl = brandProductImageUrl(product.image);

        html += `
            <label class="brand-product-option">

                <input
                    type="checkbox"
                    data-brand-product
                    value="${esc(product.value)}"
                    ${checked}
                    onchange="updateBrandProductCount()"
                >

                <img
                    src="${esc(imageUrl)}"
                    alt="${esc(product.label)}"
                    onerror="this.style.visibility='hidden'"
                >

                <span class="brand-product-name">
                    ${esc(product.label)}
                </span>

            </label>
        `;
    });

    html += `
                    </div>
                </div>

                <div class="brand-products-right">

                    <h3>Select Section</h3>

                    <select
                        id="brand-section-select"
                        class="brand-section-select"
                        onchange="loadBrandSectionProducts()"
                    >
    `;

    sectionOptions.forEach(function (section) {

        html += `
            <option value="${esc(section)}"
                ${section === defaultSection ? 'selected' : ''}>
                ${esc(section)}
            </option>
        `;
    });

    html += `
                    </select>

                    <p style="font-size:12px;color:#64748b;margin-top:10px;line-height:1.6;">
                        Select up to 8 products for this section.
                        Unchecked products will be removed when you save.
                    </p>

                    <button
                        type="button"
                        class="btn-submit brand-products-save"
                        onclick="saveBrandProducts()">
                        Save Products
                    </button>

                </div>

            </div>
        </div>
    `;

    return html;
}

function updateBrandProductCount() {

    const checkboxes = document.querySelectorAll('[data-brand-product]');

    const selected = Array.from(checkboxes)
        .filter(input => input.checked);

    const counter = document.getElementById('brand-product-counter');

    if (counter) {
        counter.textContent = selected.length + ' / 8 selected';
    }

    checkboxes.forEach(function (input) {
        input.disabled = selected.length >= 8 && !input.checked;
    });
}
function renderPopularProductsManager(groupTitle, gItems) {

    const savedItems = gItems || [];

    const selectedSlugs = savedItems.map(item => String(item.link));

    let html = `
        <div class="card list-card"
             id="list-popular"
             data-admin-category="homepage">

            <h2>
                ${esc(groupTitle)}
                <small>(${savedItems.length} selected products)</small>
            </h2>

            <div class="popular-manager-layout">

                <div class="popular-manager-left">

                    <h3>Select Products</h3>

                    <div class="popular-manager-counter"
                         id="popular-manager-counter">
                        ${selectedSlugs.length} selected
                    </div>

                    <div class="popular-manager-list">
    `;

    productOptions.forEach(function (product) {

        const slug = String(product.value);

        const checked = selectedSlugs.includes(slug)
            ? 'checked'
            : '';

        const imageUrl = brandProductImageUrl(product.image);

        html += `
            <label class="popular-manager-option">

                <input
                    type="checkbox"
                    data-popular-product
                    value="${esc(slug)}"
                    ${checked}
                    onchange="updatePopularSelectionUI()"
                >

                <img
                    src="${esc(imageUrl)}"
                    alt="${esc(product.label)}"
                    onerror="this.style.visibility='hidden'"
                >

                <span class="popular-manager-product-name">
                    ${esc(product.label)}
                </span>

            </label>
        `;
    });

    html += `
                    </div>
                </div>

                <div class="popular-manager-right">

                    <h3>Custom Title & Image</h3>

                    <p style="font-size:12px;color:#64748b;margin-bottom:12px;">
                        Select products on the left. Then edit each
                        product's homepage title and image here.
                    </p>

                    <div id="popular-custom-editors"></div>

                    <button
                        type="button"
                        class="btn-submit popular-manager-save"
                        onclick="savePopularProducts()">
                        Save Popular Products
                    </button>

                </div>

            </div>
        </div>
    `;

    return html;
}



function renderPopularCustomEditors(preservedValues = {}) {

    const container = document.getElementById('popular-custom-editors');

    if (!container) return;

    const selectedProducts = Array.from(
        document.querySelectorAll('[data-popular-product]:checked')
    );

    if (selectedProducts.length === 0) {
        container.innerHTML = `
            <p style="font-size:13px;color:#64748b;padding:12px 0;">
                No products selected. Select products from the left side.
            </p>
        `;
        return;
    }

    let html = '';

    selectedProducts.forEach(function (checkbox) {

        const slug = String(checkbox.value);

        const product = productOptions.find(
            item => String(item.value) === slug
        );

        const existing = items.find(
            item => item.list === 'popular' &&
                    String(item.link) === slug
        );

        const productName = product ? product.label : slug;

        const customTitle = Object.prototype.hasOwnProperty.call(preservedValues, slug)
            ? preservedValues[slug].title
            : (existing ? (existing.title || '') : productName);

        const customImage = Object.prototype.hasOwnProperty.call(preservedValues, slug)
            ? preservedValues[slug].image
            : (existing ? (existing.image || '') : (product ? product.image || '' : ''));

        const imageUrl = brandProductImageUrl(customImage);

        html += `
            <div class="popular-custom-item"
                 data-popular-editor="${esc(slug)}">

                <h4>${esc(productName)}</h4>

                <label>Custom Title</label>

                <input
                    type="text"
                    data-popular-title
                    value="${esc(customTitle)}"
                    placeholder="Enter homepage title"
                >

                <label>Custom Image</label>

                <div class="popular-custom-image">

                    <img
                        src="${esc(imageUrl)}"
                        alt=""
                        onerror="this.style.visibility='hidden'"
                    >

                    <input
                        type="hidden"
                        data-field="image"
                        data-popular-image
                        value="${esc(customImage)}"
                    >

                    <label class="btn-sm btn-upload">
                        Replace Image
                        <input
                            type="file"
                            accept="image/*"
                            onchange="uploadListImage(this)"
                        >
                    </label>

                </div>

            </div>
        `;
    });

    container.innerHTML = html;
}


function updatePopularSelectionUI() {

    const preservedValues = {};

    document.querySelectorAll('[data-popular-editor]').forEach(function (editor) {

        const slug = editor.dataset.popularEditor;

        preservedValues[slug] = {
            title: editor.querySelector('[data-popular-title]').value,
            image: editor.querySelector('[data-popular-image]').value
        };
    });

    const selectedCount = document.querySelectorAll(
        '[data-popular-product]:checked'
    ).length;

    const counter = document.getElementById('popular-manager-counter');

    if (counter) {
        counter.textContent = selectedCount + ' selected';
    }

    renderPopularCustomEditors(preservedValues);
}


async function savePopularProducts() {

    const selectedProducts = Array.from(
        document.querySelectorAll('[data-popular-product]:checked')
    );

    if (selectedProducts.length === 0) {
        if (!confirm('Remove all products from the Popular Products slider?')) {
            return;
        }
    }

    const selectedItems = [];

    for (const checkbox of selectedProducts) {

        const slug = String(checkbox.value);

        const editor = Array.from(
    document.querySelectorAll('[data-popular-editor]')
).find(function (element) {
    return element.dataset.popularEditor === slug;
});

        if (!editor) {
            showAlert('Could not find the custom fields for a selected product.', true);
            return;
        }

        selectedItems.push({
            product: slug,
            title: editor.querySelector('[data-popular-title]').value.trim(),
            image: editor.querySelector('[data-popular-image]').value.trim()
        });
    }

    try {

        const response = await fetch(BASE + '/admin/popular-products', {

            method: 'PUT',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            },

            body: JSON.stringify({
                items: selectedItems
            })
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(result.message || 'Could not save popular products.');
        }

        showAlert('Popular products saved successfully.');

        setTimeout(function () {
            location.reload();
        }, 700);

    } catch (error) {

        showAlert(error.message, true);
    }
}

function loadBrandSectionProducts() {

    const sectionSelect = document.getElementById('brand-section-select');

    if (!sectionSelect) return;

    const section = sectionSelect.value;

    const savedSlugs = items
        .filter(item =>
            item.list === 'brand_products' &&
            String(item.text) === String(section)
        )
        .map(item => String(item.link));

    document.querySelectorAll('[data-brand-product]').forEach(function (input) {
        input.checked = savedSlugs.includes(String(input.value));
    });

    updateBrandProductCount();
}

async function saveBrandProducts() {

    const section = document.getElementById('brand-section-select').value;

    const selectedProducts = Array.from(
        document.querySelectorAll('[data-brand-product]:checked')
    ).map(input => input.value);

    if (selectedProducts.length > 8) {
        showAlert('Maximum 8 products allowed.', true);
        return;
    }

    if (selectedProducts.length === 0) {
        if (!confirm('Remove all products from this section?')) return;
    }

    try {

        const response = await fetch(BASE + '/admin/brand-products', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                section: section,
                products: selectedProducts
            })
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(result.message || 'Could not save products.');
        }

        showAlert('Brand products saved successfully.');

        setTimeout(() => location.reload(), 700);

    } catch (error) {
        showAlert(error.message, true);
    }
}

        function renderLists() {
            const box = document.getElementById('lists-box');
            let html = '';

            const groupedItems = {};

            (items || []).forEach(function (item) {
                if (!groupedItems[item.list]) {
                    groupedItems[item.list] = [];
                }

                groupedItems[item.list].push(item);
            });

            (listDefs || []).forEach(function (gMeta) {

                const groupKey = gMeta.key;
                const groupTitle = gMeta.label || groupKey;
                const gItems = groupedItems[groupKey] || [];
                const fields = gMeta.fields || [];
                const hint = gMeta.hint || '';
                const category = contentCategoryForList(groupKey);
                if (groupKey === 'popular') {
    html += renderPopularProductsManager(groupTitle, gItems);
    return;
}
                if (groupKey === 'brand_products') {
    html += renderBrandProductsManager(groupTitle, gItems);
    return;
}

                html += `
                    <div class="card list-card" id="list-${esc(groupKey)}" data-admin-category="${category}">
                        <h2>
                            ${esc(groupTitle)}
                            <small>(${gItems.length} items)</small>
                        </h2>
                        ${hint ? `<small class="list-hint">${esc(hint)}</small>` : ''}
                `;

                gItems.forEach(function (it) {

                    html += `<div class="item-row">`;

                    fields.forEach(function (fMeta) {

                        const fieldName = fMeta.name;
                        const value = it[fieldName] || '';

                        html += `
                            <div>
                                <label>${esc(fMeta.label || fieldName)}</label>
                        `;

                        if (fMeta.type === 'product') {
                            html += `<select data-field="${esc(fieldName)}">`;
                            html += `<option value="">-- Select Product --</option>`;

                            (fMeta.options || []).forEach(function(opt) {
                                const selected = String(opt.value) === String(value) ? ' selected' : '';
                                html += `<option value="${esc(opt.value)}"${selected}>${esc(opt.label)}</option>`;
                            });

                            html += `</select>`;
                        } else if (fMeta.type === 'select') {

    const selectOptions =
        groupKey === 'brand_products' && fieldName === 'text'
            ? getBrandSectionOptions()
            : (fMeta.options || []);

    html += `<select data-field="${esc(fieldName)}">`;
    html += `<option value="">-- Select --</option>`;

    selectOptions.forEach(function(opt) {
        const selected = String(opt) === String(value) ? ' selected' : '';
        html += `<option value="${esc(opt)}"${selected}>${esc(opt)}</option>`;
    });

    html += `</select>`;
                        } else if (fMeta.type === 'textarea') {
                            html += `
                                <textarea data-field="${esc(fieldName)}">${esc(value)}</textarea>
                            `;
                        } else if (fMeta.type === 'image') {
                            const imageUrl = value
                                ? (/^(https?:)?\/\//i.test(value) ? value : BASE + '/' + value.replace(/^\/+/, ''))
                                : '';
                            html += `
                                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                    <img src="${esc(imageUrl)}" alt="" style="width:54px;height:40px;object-fit:contain;border:1px solid #e2e8f0;border-radius:6px;${imageUrl ? '' : 'visibility:hidden;'}" onerror="this.style.visibility='hidden'">
                                    <input type="hidden" data-field="${esc(fieldName)}" value="${esc(value)}">
                                    <label class="btn-sm btn-upload">Add Image<input type="file" accept="image/*" onchange="uploadListImage(this)"></label>
                                </div>
                            `;
                        } else if ((groupKey === 'videos' || groupKey === 'all_videos') && fieldName === 'link') {
                            const isExternalVideoLink = /^https?:\/\//i.test(String(value));
                            html += `
                                <div class="video-upload-control" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                    <input type="hidden" data-field="${esc(fieldName)}" value="${esc(value)}">
                                    <input type="url" data-youtube-url placeholder="YouTube video link" value="${isExternalVideoLink ? esc(value) : ''}" oninput="updateVideoLink(this)" style="flex:1;min-width:180px;padding:6px 8px;border:1px solid var(--border-color);border-radius:6px;font-size:13px;">
                                    <label class="btn-sm btn-upload">${value && !isExternalVideoLink ? 'Replace Video' : 'Upload Video'}<input type="file" accept="video/mp4,video/webm,video/ogg,.mp4,.webm,.ogg" onchange="uploadListVideo(this)"></label>
                                    <small data-video-status>${value ? (isExternalVideoLink ? 'YouTube link selected' : 'Uploaded video selected') : 'Add a YouTube link or upload a video'}</small>
                                </div>
                            `;
                        } else {
                            html += `
                                <input
                                    type="text"
                                    data-field="${esc(fieldName)}"
                                    value="${esc(value)}"
                                >
                            `;
                        }

                        html += `</div>`;
                    });

                    html += `
                        <div class="item-actions">
                            <button
                                type="button"
                                class="btn-sm"
                                onclick="saveItem(this, ${it.id})">
                                Save
                            </button>

                            <button
                                type="button"
                                class="btn-danger"
                                onclick="deleteItem(${it.id})">
                                Delete
                            </button>
                        </div>
                    </div>`;
                });

                html += `
                    <div class="add-box">
                        <h3>+ Add to ${esc(groupTitle)}</h3>

                        <div
                            class="item-row"
                            id="add-row-${esc(groupKey)}">
                `;

                fields.forEach(function (fMeta) {

                    const fieldName = fMeta.name;

                    html += `
                        <div>
                            <label>${esc(fMeta.label || fieldName)}</label>
                    `;

                    if (fMeta.type === 'product') {

                        html += `
                            <select data-field="${esc(fieldName)}">
                                <option value="">-- Select Product --</option>
                        `;

                        (fMeta.options || []).forEach(function (opt) {
                            html += `
                                <option value="${esc(opt.value)}">
                                    ${esc(opt.label)}
                                </option>
                            `;
                        });

                        html += `</select>`;

                    } else if (fMeta.type === 'select') {

    const selectOptions =
        groupKey === 'brand_products' && fieldName === 'text'
            ? getBrandSectionOptions()
            : (fMeta.options || []);

    html += `
        <select data-field="${esc(fieldName)}">
            <option value="">-- Select --</option>
    `;

    selectOptions.forEach(function (opt) {
        html += `
            <option value="${esc(opt)}">
                ${esc(opt)}
            </option>
        `;
    });

    html += `</select>`;

                    } else if (fMeta.type === 'image') {

                        html += `
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <img src="" alt="" style="width:54px;height:40px;object-fit:contain;border:1px solid #e2e8f0;border-radius:6px;visibility:hidden;">
                                <input type="hidden" data-field="${esc(fieldName)}" value="">
                                <label class="btn-sm btn-upload">Add Image<input type="file" accept="image/*" onchange="uploadListImage(this)"></label>
                            </div>
                        `;

                    } else if ((groupKey === 'videos' || groupKey === 'all_videos') && fieldName === 'link') {
                        html += `
                            <div class="video-upload-control" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                <input type="hidden" data-field="${esc(fieldName)}" value="">
                                <input type="url" data-youtube-url placeholder="YouTube video link" oninput="updateVideoLink(this)" style="flex:1;min-width:180px;padding:6px 8px;border:1px solid var(--border-color);border-radius:6px;font-size:13px;">
                                <label class="btn-sm btn-upload">Upload Video<input type="file" accept="video/mp4,video/webm,video/ogg,.mp4,.webm,.ogg" onchange="uploadListVideo(this)"></label>
                                <small data-video-status>Add a YouTube link or upload a video</small>
                            </div>
                        `;
                    } else {

                        html += `
                            <input
                                type="text"
                                data-field="${esc(fieldName)}"
                                placeholder="New value..."
                            >
                        `;
                    }

                    html += `
                        </div>
                    `;
                });

                html += `
                        <div>
                            <button
                                type="button"
                                class="btn-submit"
                                onclick="addItem('${esc(groupKey)}')">
                                Add Item
                            </button>
                        </div>

                        </div>
                    </div>
                    </div>
                `;
            });

           box.innerHTML = html;

updateBrandProductCount();
updatePopularSelectionUI();
        }

        async function uploadListImage(input) {
            if (!input.files || !input.files[0]) return;
            const imageField = input.closest('div').querySelector('[data-field]');
            const preview = imageField && imageField.previousElementSibling;
            const formData = new FormData();
            formData.append('image', input.files[0]);
            try {
                const response = await fetch((BASE || '') + '/admin/upload', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok || !result.path) {
                    throw new Error(result.message || 'Image upload failed');
                }
                imageField.value = result.path;
                if (preview) {
                    preview.src = BASE + '/' + result.path.replace(/^\/+/, '');
                    preview.style.visibility = 'visible';
                }
                showAlert('Image uploaded. Save the item to apply it.');
            } catch (error) {
                showAlert(error.message, true);
            } finally {
                input.value = '';
            }
        }

        async function uploadListVideo(input) {
            if (!input.files || !input.files[0]) return;
            const control = input.closest('.video-upload-control');
            const videoField = control && control.querySelector('[data-field="link"]');
            if (!videoField) return;
            const formData = new FormData();
            formData.append('video', input.files[0]);
            try {
                const response = await fetch((BASE || '') + '/admin/video-upload', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok || !result.path) throw new Error(result.message || 'Video upload failed');
                videoField.value = result.path;
                const youtubeInput = control.querySelector('[data-youtube-url]');
                if (youtubeInput) youtubeInput.value = '';
                const uploadLabel = input.closest('.btn-upload');
                if (uploadLabel) uploadLabel.firstChild.textContent = 'Replace Video';
                const status = control.querySelector('[data-video-status]');
                if (status) status.textContent = 'Video uploaded; save the item to apply it';
                showAlert('Video uploaded. Save the item to apply it.');
            } catch (error) {
                showAlert(error.message, true);
            } finally {
                input.value = '';
            }
        }

        function updateVideoLink(input) {
            const control = input.closest('.video-upload-control');
            if (!control) return;
            const videoField = control.querySelector('[data-field="link"]');
            const status = control.querySelector('[data-video-status]');
            const value = input.value.trim();
            let savedValue = value;
            try {
                const url = new URL(value);
                const host = url.hostname.toLowerCase().replace(/^www\./, '');
                let videoId = '';
                if (host === 'youtu.be') videoId = url.pathname.split('/').filter(Boolean)[0] || '';
                if (host === 'youtube.com' || host === 'm.youtube.com' || host === 'youtube-nocookie.com') {
                    videoId = url.searchParams.get('v') || (url.pathname.match(/^\/(?:embed|shorts|live)\/([^/?]+)/) || [])[1] || '';
                }
                if (/^[A-Za-z0-9_-]{11}$/.test(videoId)) savedValue = 'https://www.youtube.com/watch?v=' + videoId;
            } catch (error) { /* Keep the entered URL so it can still be reviewed and corrected. */ }
            if (videoField) videoField.value = savedValue;
            if (status) status.textContent = value ? 'YouTube link selected' : 'Add a YouTube link or upload a video';
        }


        async function saveItem(btn, id) {

            const row = btn.closest('.item-row');
            const data = {};

            row.querySelectorAll('[data-field]').forEach(function (el) {
                data[el.dataset.field] = el.value;
            });

            try {

                const res = await fetch(
                    (BASE || '') + '/admin/content-items/' + id,
                    {
                        method: 'PUT',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },

                        body: JSON.stringify(data)
                    }
                );

                const json = await res.json().catch(() => ({}));

                if (!res.ok) {
                    throw new Error(json.message || 'Save failed');
                }

                showAlert('Saved.');

            } catch (e) {

                showAlert(e.message, true);
            }
        }


        async function deleteItem(id) {

            if (!confirm('Delete item?')) {
                return;
            }

            try {

                const res = await fetch(
                    (BASE || '') + '/admin/content-items/' + id,
                    {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    }
                );

                if (!res.ok) {
                    throw new Error('Delete failed');
                }

                location.reload();

            } catch (e) {

                showAlert(e.message, true);
            }
        }


        async function addItem(groupKey) {

            const row = document.getElementById(
                'add-row-' + groupKey
            );

            if (!row) {
                showAlert('Add form not found.', true);
                return;
            }

            const data = {
                list: groupKey
            };

            let hasValue = false;

            row.querySelectorAll('[data-field]').forEach(function (el) {

                const value = String(el.value || '').trim();

                data[el.dataset.field] = value;

                if (value !== '') {
                    hasValue = true;
                }
            });

            if (!hasValue) {

                showAlert(
                    'Please enter at least one value before adding an item.',
                    true
                );

                return;
            }

            try {

                const res = await fetch(
                    (BASE || '') + '/admin/content-items',
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },

                        body: JSON.stringify(data)
                    }
                );

                const json = await res.json().catch(() => ({}));

                if (!res.ok) {
                    throw new Error(json.message || 'Add failed');
                }

                showAlert('Item added.');

                setTimeout(function () {
                    location.reload();
                }, 500);

            } catch (e) {

                showAlert(e.message, true);
            }
        }


        document.addEventListener('DOMContentLoaded', () => {
            renderSettings();
            renderLists();

            const params = new URLSearchParams(window.location.search);
            const requestedSection = params.get('section') || '';
            const sectionCategory = requestedSection === 'popular' ? 'homepage'
                : requestedSection === 'popular_mattresses' ? 'products'
                : requestedSection === 'videos' || requestedSection === 'all_videos' ? 'videos'
                : requestedSection === 'about_page' ? 'about'
                : requestedSection.indexOf('footer_') === 0 || requestedSection.indexOf('social_') === 0 ? 'footer'
                : null;
            const requestedCategory = params.get('category');
            const validCategories = ['homepage', 'products', 'videos', 'contact', 'footer', 'about', 'all'];
            const category = validCategories.includes(requestedCategory)
                ? requestedCategory
                : sectionCategory || 'homepage';
            const categoryButton = document.querySelector('.content-category[data-category="' + category + '"]');
            showContentCategory(category, categoryButton);
            document.querySelectorAll('.sidebar-menu .nav-item').forEach(function (link) {
                link.classList.remove('active');
                if (!link.href) return;

                const linkUrl = new URL(link.href, window.location.href);
                const isSamePage = linkUrl.pathname === window.location.pathname;
                const matchesSection = requestedSection && linkUrl.searchParams.get('section') === requestedSection;
                const matchesCategory = !requestedSection
                    && linkUrl.searchParams.get('category') === category;

                if (isSamePage && (matchesSection || matchesCategory)) {
                    link.classList.add('active');
                    const parentDetails = link.closest('details');
                    if (parentDetails) parentDetails.open = true;
                }
            });
            if (requestedSection) {
                const requestedList = document.getElementById('list-' + requestedSection);
                if (requestedList) requestedList.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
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
</body>
</html><?php /**PATH /home/comfortfoam/newcomfort/resources/views/admin/content.blade.php ENDPATH**/ ?>
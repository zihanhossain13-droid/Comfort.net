
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Order Reports - Comfort Admin</title>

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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background: var(--body-bg);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
        }

        /* =========================================
           DASHBOARD SIDEBAR - SAME DESIGN
        ========================================= */

        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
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
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ff6b00, #ff8c00);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3);
            animation:
                admin-brand-icon-in 650ms cubic-bezier(0.2, 0.8, 0.2, 1) both,
                admin-brand-icon-pulse 1s ease-in-out 650ms infinite;
            transition: transform 250ms ease, box-shadow 250ms ease;
            flex-shrink: 0;
        }

        .sidebar-brand:hover .brand-icon {
            transform: translateY(-2px) rotate(-4deg);
            box-shadow: 0 7px 18px rgba(255, 107, 0, 0.4);
        }

        .brand-text {
            animation: admin-brand-text-in 700ms 100ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }

        .brand-text h2 {
            font-size: 16px;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            letter-spacing: 0.055em;
            text-transform: uppercase;
            animation: admin-brand-title-lighting 7s steps(1, end) infinite;
        }

        .brand-text p {
            font-size: 11px;
            color: #64748b;
            font-weight: 500;
            margin-top: 3px;
        }

        @keyframes admin-brand-icon-pulse {
            0%, 100% {
                transform: scale(1) rotate(0);
                box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3);
            }
            45%, 65% {
                transform: scale(1.16) rotate(8deg);
                box-shadow: 0 7px 22px rgba(255, 107, 0, 0.75);
            }
        }

        @keyframes admin-brand-title-lighting {
            0% {
                color: #ff3b30;
                text-shadow: 0 0 8px rgba(255, 59, 48, 0.85), 0 0 18px rgba(255, 59, 48, 0.55);
            }
            14.28% {
                color: #ff9500;
                text-shadow: 0 0 8px rgba(255, 149, 0, 0.85), 0 0 18px rgba(255, 149, 0, 0.55);
            }
            28.56% {
                color: #ffd60a;
                text-shadow: 0 0 8px rgba(255, 214, 10, 0.85), 0 0 18px rgba(255, 214, 10, 0.55);
            }
            42.84% {
                color: #34c759;
                text-shadow: 0 0 8px rgba(52, 199, 89, 0.85), 0 0 18px rgba(52, 199, 89, 0.55);
            }
            57.12% {
                color: #0a84ff;
                text-shadow: 0 0 8px rgba(10, 132, 255, 0.85), 0 0 18px rgba(10, 132, 255, 0.55);
            }
            71.4% {
                color: #5e5ce6;
                text-shadow: 0 0 8px rgba(94, 92, 230, 0.85), 0 0 18px rgba(94, 92, 230, 0.55);
            }
            85.68% {
                color: #bf5af2;
                text-shadow: 0 0 8px rgba(191, 90, 242, 0.85), 0 0 18px rgba(191, 90, 242, 0.55);
            }
            100% {
                color: #ff3b30;
                text-shadow: 0 0 8px rgba(255, 59, 48, 0.85), 0 0 18px rgba(255, 59, 48, 0.55);
            }
        }

        @keyframes admin-brand-icon-in {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.88);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes admin-brand-text-in {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-icon,
            .brand-text {
                animation: none;
                transition: none;
            }

            .brand-text h2 {
                animation: admin-brand-title-lighting 7s steps(1, end) infinite;
            }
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

        .nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .sidebar-more {
            margin: 10px 8px 0;
            color: var(--sidebar-text);
        }

        .sidebar-more summary {
            padding: 10px 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .sidebar-more .nav-item {
            font-size: 13px;
            padding-left: 12px;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #090d16;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: #334155;
            color: #94a3b8;
            font-weight: 700;
            font-size: 13px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-details h4 {
            font-size: 13px;
            font-weight: 600;
            color: #f1f5f9;
            line-height: 1.2;
        }

        .user-details p {
            font-size: 11px;
            color: #64748b;
        }

        .logout-btn {
            background: transparent;
            border: 0;
            color: #64748b;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        .logout-btn:hover {
            color: #ef4444;
            background: #1e293b;
        }

        /* =========================================
           MAIN CONTENT
        ========================================= */

        .main {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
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
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .breadcrumb {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .breadcrumb span {
            color: var(--text-dark);
            font-weight: 600;
        }

        .topbar a {
            color: var(--text-dark);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .topbar a:hover {
            color: var(--primary-orange);
        }

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .page-header p {
            color: var(--text-muted);
            font-size: 13px;
            margin-top: 5px;
        }

        /* =========================================
           FILTERS
        ========================================= */

        .filters,
        .card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .filters h3,
        .card h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 14px;
            align-items: end;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: white;
            font-size: 13px;
            outline: none;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--primary-orange);
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 11px 16px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-orange {
            background: var(--primary-orange);
            color: white;
        }

        .btn-orange:hover {
            background: var(--primary-orange-hover);
        }

        .btn-light {
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .btn-light:hover {
            background: #f8fafc;
        }

        /* =========================================
           STATISTICS
        ========================================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 13px;
            padding: 20px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 800;
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            margin-top: 10px;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 5px;
        }

        /* =========================================
           TABLES
        ========================================= */

        .tables-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            padding: 13px;
            white-space: nowrap;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid var(--border-color);
            font-size: 12px;
            vertical-align: top;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .pending {
            background: #fef3c7;
            color: #d97706;
        }

        .processing {
            background: #ffedd5;
            color: #ea580c;
        }

        .shipped {
            background: #dbeafe;
            color: #2563eb;
        }

        .completed {
            background: #dcfce7;
            color: #16a34a;
        }

        .cancelled {
            background: #fee2e2;
            color: #dc2626;
        }

        .product-list {
            line-height: 1.9;
        }

        .money {
            font-weight: 800;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty {
            text-align: center;
            color: var(--text-muted);
            padding: 25px;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 1100px) {
            .content {
                padding: 22px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .topbar {
                padding: 0 16px;
            }

            .content {
                padding: 16px;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .filters,
            .card {
                padding: 16px;
            }
        }

        /* =========================================
           PRINT
        ========================================= */

        @media print {
            .sidebar,
            .topbar,
            .filters,
            .no-print {
                display: none !important;
            }

            .main {
                margin: 0;
                width: 100%;
            }

            .content {
                padding: 0;
                max-width: none;
            }

            body {
                background: white;
            }

            .stat,
            .card {
                break-inside: avoid;
            }

            table {
                min-width: 100%;
            }
        }
    
/* =========================================
   PROFESSIONAL PRINT DESIGN
========================================= */

.print-header {
    display: none;
}

@media print {

    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    .sidebar,
    .topbar,
    .filters,
    .no-print,
    .page-header {
        display: none !important;
    }

    body {
        position: relative;
        display: block !important;
        background: #ffffff !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* COMFORT WATERMARK */
    body::before {
        content: "COMFORT";
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 100px;
        font-weight: 900;
        color: rgba(15, 23, 42, 0.12);
        letter-spacing: 8px;
        white-space: nowrap;
        z-index: 9999;
        pointer-events: none;
    }

    .main {
        position: relative;
        margin: 0 !important;
        width: 100% !important;
        min-height: auto !important;
    }

    .content {
        position: relative;
        padding: 0 !important;
        margin: 0 !important;
        max-width: none !important;
    }

    /* Print Header */
    .print-header {
        display: block !important;
        position: relative;
        text-align: center;
        padding: 12px 0 20px;
        margin-bottom: 24px;
        border-bottom: 2px solid #0f172a;
        page-break-inside: avoid;
    }

    .print-brand {
        font-size: 38px;
        font-weight: 900;
        letter-spacing: 9px;
        color: #0f172a;
        line-height: 1.3;
    }

    .print-tagline {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 3px;
        color: #64748b;
        margin-top: 5px;
    }

    .print-heading-line {
        width: 75px;
        height: 4px;
        background: #ff6b00 !important;
        margin: 15px auto;
        border-radius: 5px;
    }

    .print-header h1 {
        font-size: 24px;
        font-weight: 900;
        letter-spacing: 2px;
        color: #0f172a;
        margin: 0;
    }

    .print-subtitle {
        font-size: 11px;
        color: #64748b;
        margin-top: 6px;
    }

    /* Report Information */
    .print-meta {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        text-align: left;
        padding: 14px;
        margin-top: 20px;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .print-meta-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .print-meta-item span {
        font-size: 9px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 1px;
    }

    .print-meta-item strong {
        font-size: 10px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Statistics */
    .stats {
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    }

    .stat,
    .card {
        break-inside: avoid;
        box-shadow: none !important;
    }

    /* Tables */
    .table-wrap {
        overflow: visible !important;
    }

    table {
        width: 100% !important;
        min-width: 100% !important;
    }

    th {
        background: #f1f5f9 !important;
    }

    .status {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .no-sales-message {
        break-inside: avoid;
    }
}

    /* Professional print heading */
    .print-header {
        display: block !important;
        position: relative;
        text-align: center;
        padding: 12px 0 20px;
        margin-bottom: 24px;
        border-bottom: 2px solid #0f172a;
        page-break-inside: avoid;
        z-index: 2;
    }

    .print-brand {
        font-size: 38px;
        font-weight: 900;
        letter-spacing: 9px;
        color: #0f172a;
        line-height: 1.3;
    }

    .print-tagline {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 3px;
        color: #64748b;
        margin-top: 5px;
    }

    .print-heading-line {
        width: 75px;
        height: 4px;
        background: #ff6b00 !important;
        margin: 15px auto;
        border-radius: 5px;
    }

    .print-header h1 {
        font-size: 24px;
        font-weight: 900;
        letter-spacing: 2px;
        color: #0f172a;
        margin: 0;
    }

    .print-subtitle {
        font-size: 11px;
        color: #64748b;
        margin-top: 6px;
    }

    /* Report information */
    .print-meta {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        text-align: left;
        padding: 14px;
        margin-top: 20px;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .print-meta-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .print-meta-item span {
        font-size: 9px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 1px;
    }

    .print-meta-item strong {
        font-size: 10px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Report statistics */
    .stats {
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    }

    .stat,
    .card {
        break-inside: avoid;
        box-shadow: none !important;
    }

    /* Print tables */
    .table-wrap {
        overflow: visible !important;
    }

    table {
        width: 100% !important;
        min-width: 100% !important;
    }

    th {
        background: #f1f5f9 !important;
    }

    .status {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
/* Center align all table headers */
table thead th {
    text-align: center !important;
    vertical-align: middle;
}
/* Keep Customer, Phone, Date and Product Name in single line */
table th:nth-child(2),
table td:nth-child(2),
table th:nth-child(3),
table td:nth-child(3),
table th:nth-child(4),
table td:nth-child(4),
table th:nth-child(5),
table td:nth-child(5) {
    white-space: nowrap !important;
}
.no-sales-message {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 65px 20px;
    text-align: center;
    margin-bottom: 22px;
}

.no-sales-icon {
    font-size: 45px;
    margin-bottom: 15px;
}

.no-sales-message h2 {
    font-size: 24px;
    font-weight: 800;
    color: #dc2626;
    margin-bottom: 10px;
}

.no-sales-message p {
    font-size: 13px;
    color: #64748b;
}

    </style>
</head>

<body>

    <!-- =========================================
         SAME DASHBOARD SIDEBAR
    ========================================= -->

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

            <a href="{{ url('/admin?tab=dashboard-tab') }}"
               class="nav-item"
               id="nav-dashboard">

                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>

                Dashboard
            </a>

            <details class="sidebar-more">
                <summary>Products</summary>

                <a href="{{ url('/admin?tab=products-tab') }}"
                   class="nav-item"
                   id="nav-products">
                    Product catalog
                </a>

                <a href="{{ url('/admin?tab=categories-tab') }}"
                   class="nav-item"
                   id="nav-categories">
                    Product categories
                </a>

                <a href="{{ url('/admin?tab=brands-tab') }}"
                   class="nav-item">
                    Brands
                </a>
            </details>

            <a href="{{ url('/admin?tab=orders-tab') }}"
               class="nav-item"
               id="nav-orders">

                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>

                Orders
            </a>

            <a href="{{ route('admin.order-reports') }}"
               class="nav-item active"
               id="nav-order-reports"
               data-no-tab="true">

                <span>📊</span>
                <span>Order Reports</span>
            </a>

            <div class="menu-label">Website</div>

            <details class="sidebar-more">
                <summary>Hero slider</summary>

                <a href="{{ url('/admin?tab=hero-tab') }}"
                   class="nav-item"
                   id="nav-hero">

                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>

                    Homepage banners
                </a>
            </details>

            <details class="sidebar-more">
                <summary>Mega menu</summary>

                <a href="{{ url('/admin?tab=navbar-tab') }}"
                   class="nav-item"
                   id="nav-navbar">
                    Mega menu categories
                </a>

                <a href="{{ url('/admin?tab=menu-tab') }}"
                   class="nav-item">
                    Mega menu product links
                </a>
            </details>

            <a href="{{ url('/admin/content?category=homepage') }}"
               class="nav-item">
                📝 Website Content
            </a>

        </div>

        <div class="sidebar-footer">

            <div class="user-info">
                <div class="user-avatar">AD</div>

                <div class="user-details">
                    <h4>{{ auth()->user()->name ?? 'Administrator' }}</h4>
                    <p>Admin Account</p>
                </div>
            </div>

            <button onclick="handleLogout()"
                    class="logout-btn"
                    title="Logout">

                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>

            </button>

        </div>

    </aside>


    <!-- =========================================
         ORDER REPORTS MAIN CONTENT
    ========================================= -->

    <main class="main">

        <header class="topbar">

            <div class="breadcrumb">
                Admin <span>/</span>
                <span>Order Reports</span>
            </div>

            <a href="{{ url('/admin?tab=dashboard-tab') }}">
                ← Back to Dashboard
            </a>

        </header>


       
<div class="content">

    <!-- PROFESSIONAL PRINT HEADER -->
    <div class="print-header">

        <div class="print-brand">COMFORT</div>

        <div class="print-tagline">
            COMFORT FOAM & BEDDING SOLUTIONS
        </div>

        <div class="print-heading-line"></div>

        <h1>ORDER REPORT</h1>

        <p class="print-subtitle">
            Official Sales & Order Summary
        </p>

        <div class="print-meta">

            <div class="print-meta-item">
                <span>REPORT PERIOD</span>
                <strong>{{ ucfirst($period ?? 'Monthly') }}</strong>
            </div>

            <div class="print-meta-item">
                <span>REPORT DATE</span>
                <strong>{{ $startDate }} — {{ $endDate }}</strong>
            </div>

            <div class="print-meta-item">
                <span>PRINTED DATE & TIME</span>
                <strong id="printDateTime">-</strong>
            </div>

        </div>

    </div>

    <!-- NORMAL WEB PAGE HEADING -->
    <div class="page-header">
        <h1>Order Reports</h1>
        <p>Analyze your store orders, sales and product performance.</p>
    </div>


            <!-- REPORT FILTERS -->

            <section class="filters">

                <h3>Report Filters</h3>

                <form method="GET" action="{{ route('admin.order-reports') }}">

                    <div class="filter-grid">

                        <div class="field">
                            <label>Report Period</label>

                            <select name="period"
                                    id="period"
                                    onchange="toggleCustomFields()">

                                <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>
                                    Daily
                                </option>

                                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>
                                    Weekly
                                </option>

                                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>
                                    Monthly
                                </option>

                                <option value="yearly" {{ $period === 'yearly' ? 'selected' : '' }}>
                                    Yearly
                                </option>

                                <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>
                                    Custom Date
                                </option>

                            </select>
                        </div>


                        <div class="field" id="date-field">
                            <label>Specific Date</label>

                            <input type="date"
                                   name="date"
                                   value="{{ request('date') }}">
                        </div>


                        <div class="field" id="month-field">
                            <label>Month</label>

                            <input type="number"
                                   name="month"
                                   min="1"
                                   max="12"
                                   placeholder="1-12"
                                   value="{{ request('month') }}">
                        </div>


                        <div class="field" id="year-field">
                            <label>Year</label>

                            <input type="number"
                                   name="year"
                                   min="2000"
                                   max="2100"
                                   placeholder="2026"
                                   value="{{ request('year') }}">
                        </div>


                        <div class="field" id="start-field">
                            <label>Start Date</label>

                            <input type="date"
                                   name="start_date"
                                   value="{{ request('start_date') }}">
                        </div>


                        <div class="field" id="end-field">
                            <label>End Date</label>

                            <input type="date"
                                   name="end_date"
                                   value="{{ request('end_date') }}">
                        </div>


                        <button class="btn btn-orange" type="submit">
                            Apply Filter
                        </button>

                    </div>

                </form>


                <div class="actions no-print" style="margin-top:16px;">

                   <a href="{{ route('admin.order-reports.export.csv', request()->query()) }}"
   class="btn btn-orange">
    Export CSV
</a>

<a href="{{ route('admin.order-reports.print', request()->query()) }}"
   target="_blank"
   class="btn btn-light">
    Print Report
</a>
                </div>


                <p style="font-size:12px;color:#64748b;margin-top:14px;">
                    Showing {{ $startDate }} to {{ $endDate }}
                </p>

            </section>


            <!-- STATISTICS CARDS -->
            @if($hasSales)

            <section class="stats">

                <div class="stat">
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value">{{ number_format($totalOrders) }}</div>
                    <div class="stat-note">All order statuses</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Total Sales</div>
                    <div class="stat-value">৳{{ number_format((float)$totalSales, 2) }}</div>
                    <div class="stat-note">Excluding cancelled orders</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Products Sold</div>
                    <div class="stat-value">{{ number_format($soldProducts) }}</div>
                    <div class="stat-note">Total item quantity</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Completed</div>
                    <div class="stat-value">{{ number_format($completedOrders) }}</div>
                    <div class="stat-note">Completed orders</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Pending</div>
                    <div class="stat-value">{{ number_format($pendingOrders) }}</div>
                    <div class="stat-note">Awaiting processing</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Processing</div>
                    <div class="stat-value">{{ number_format($processingOrders) }}</div>
                    <div class="stat-note">Being processed</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Shipped</div>
                    <div class="stat-value">{{ number_format($shippedOrders) }}</div>
                    <div class="stat-note">In delivery</div>
                </div>

                <div class="stat">
                    <div class="stat-label">Cancelled</div>
                    <div class="stat-value">{{ number_format($cancelledOrders) }}</div>
                    <div class="stat-note">Cancelled orders</div>
                </div>

            </section>


            <!-- PRODUCT-WISE SALES -->

            <div class="tables-grid">

                <section class="card">

                    <h3>Product-wise Sales</h3>

                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>Product ID</th>
                                    <th>Product Name</th>
                                    <th>Quantity Sold</th>
                                    <th>Sales Amount</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($productSales as $product)

                                    <tr>
                                        <td>#{{ $product->id }}</td>

                                        <td>
                                            <strong>{{ $product->name }}</strong>
                                        </td>

                                        <td>
                                            {{ $product->sold_quantity }}
                                        </td>

                                        <td class="money">
                                            ৳{{ number_format((float)$product->sales_total, 2) }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="empty">
                                            No product sales found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>


                <!-- ORDER DETAILS -->

                <section class="card">

                    <h3>Order Details ({{ count($orders) }})</h3>

                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Products</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>


                            <tbody>

                                @forelse($orders as $order)

                                    <tr>

                                        <td class="money">
                                            ORD-{{ str_pad($order['order_id'], 5, '0', STR_PAD_LEFT) }}
                                        </td>

                                        <td>
                                            <strong>{{ $order['customer_name'] }}</strong>
                                        </td>

                                        <td>
                                            {{ $order['phone'] }}
                                        </td>

                                        <td>
                                            {{ $order['order_date'] }}
                                        </td>

                                        <td>

                                            <div class="product-list">

                                                @foreach($order['products'] as $product)

                                                    {{ $product['product_name'] }}
                                                    × {{ $product['quantity'] }}

                                                    <br>

                                                @endforeach

                                            </div>

                                        </td>

                                        <td class="money">
                                            ৳{{ number_format((float)$order['amount'], 2) }}
                                        </td>

                                        <td>

                                            <span class="status {{ strtolower($order['status']) }}">
                                                {{ $order['status'] }}
                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="empty">
                                            No orders found for this period.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>

            </div>
            @else

    <div class="no-sales-message">
        <div class="no-sales-icon">📊</div>
        <h2>No Sales Found</h2>
        <p>
            No sales were found for
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
            @if($startDate !== $endDate)
                to {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            @endif
        </p>
    </div>

@endif

        </div>

    </main>


    <!-- =========================================
         JAVASCRIPT
    ========================================= -->

    <script>

        // Report filter fields

      function toggleCustomFields() {

    const period = document.getElementById('period').value;

    const fields = {
        'date-field': ['daily', 'weekly'].includes(period),
        'month-field': period === 'monthly',
        'year-field': ['monthly', 'yearly'].includes(period),
        'start-field': period === 'custom',
        'end-field': period === 'custom'
    };

    Object.entries(fields).forEach(([id, visible]) => {

        const element = document.getElementById(id);

        if (element) {
            element.style.display = visible ? 'block' : 'none';
        }

    });
}

toggleCustomFields();
        
        
        
        
        // Update print date and time using Bangladesh timezone
window.addEventListener('beforeprint', function () {

    const now = new Date();

    const date = new Intl.DateTimeFormat('en-GB', {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        timeZone: 'Asia/Dhaka'
    }).format(now);

    const time = new Intl.DateTimeFormat('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
        timeZone: 'Asia/Dhaka'
    }).format(now);

    const printDateTime = document.getElementById('printDateTime');

    if (printDateTime) {
        printDateTime.textContent = date + ' | ' + time + ' (BST)';
    }

});

    </script>

</body>
</html>

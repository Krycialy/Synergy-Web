<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Admin Dashboard - Synergy Business Solutions</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ADMIN DASHBOARD SPECIFIC STYLES */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background: #ffffff;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
            background: #ffffff;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 250px;
            background: #d32f2f;
            color: var(--white);
            padding: 15px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 500;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            border-right: 1px solid #c62828;
            pointer-events: auto;
        }

        .admin-sidebar.collapsed {
            width: 90px;
        }

        .admin-sidebar.collapsed .sidebar-menu a span,
        .admin-sidebar.collapsed .sidebar-logo span,
        .admin-sidebar.collapsed .sidebar-footer a span,
        .admin-sidebar.collapsed .sidebar-footer button span {
            display: none;
        }

        .admin-sidebar.collapsed .sidebar-menu a {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            justify-content: center;
            padding: 0;
            border-left: none;
        }

        .admin-sidebar.collapsed .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.3);
            border-left: none;
        }

        .admin-sidebar.collapsed .sidebar-logo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        .admin-sidebar.collapsed .sidebar-logo i {
            font-size: 1.45rem;
        }

        .admin-sidebar.collapsed .sidebar-footer a,
        .admin-sidebar.collapsed .sidebar-footer button {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            justify-content: center;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1.3rem;
            font-weight: 700;
            width: auto;
            height: auto;
            background: none;
            border-radius: 0;
            color: white;
            padding: 10px 15px;
        }

        .sidebar-logo span {
            display: inline;
        }

        .sidebar-logo i {
            font-size: 1.8rem;
            color: white;
        }

        .sidebar-menu {
            list-style: none;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .sidebar-menu li {
            margin-bottom: 0;
            width: 100%;
            display: flex;
            justify-content: flex-start;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            padding: 12px 15px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            width: 100%;
            height: auto;
            font-size: 0.95rem;
            background: rgba(255, 255, 255, 0.05);
            flex: 1;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a span {
            display: inline;
            font-size: 0.9rem;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-left: 4px solid rgba(255, 255, 255, 0.8);
            font-weight: 600;
        }

        .sidebar-menu i {
            font-size: 1.2rem;
            width: auto;
            flex-shrink: 0;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-footer a,
        .sidebar-footer button {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            padding: 12px 15px;
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
                border: none;
                border-radius: 8px;
                transition: all 0.3s ease;
        }

        .sidebar-footer button {
            cursor: pointer;
            font-weight: 600;
        }

        .sidebar-footer a span,
        .sidebar-footer button span {
            display: inline;
            font-size: 0.9rem;
        }

        .sidebar-footer a:hover,
        .sidebar-footer button:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
            background: #ffffff;
            min-width: 0;
        }

        .admin-sidebar.collapsed ~ .admin-main {
            margin-left: 90px;
        }

        /* Top Bar */
        .admin-topbar {
            background: var(--white);
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: flex-start;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1100;
            gap: 15px;
            pointer-events: auto;
            width: 100%;
            border-bottom: 2px solid #e0e0e0;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar-title-section {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: #d32f2f;
            cursor: pointer;
            padding: 5px 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: all 0.3s ease;
            min-width: 40px;
            min-height: 40px;
            pointer-events: auto !important;
            z-index: 1200 !important;
            position: relative;
            flex-shrink: 0;
        }

        .sidebar-toggle:hover {
            background: #f0f0f0;
        }

        .sidebar-toggle:active {
            background: #d32f2f;
            color: white;
        }

        .topbar-left h1 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin: 0;
        }

        .topbar-left p {
            color: var(--text-light);
            font-size: 0.85rem;
            margin: 0;
            white-space: normal;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-left: auto;
        }

        .admin-notifications {
            position: relative;
            cursor: pointer;
        }

        .admin-notifications i {
            font-size: 1.3rem;
            color: var(--text-dark);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: var(--white);
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .admin-user:hover {
            background: var(--light-gray);
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
        }

        .admin-info h4 {
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .admin-info p {
            font-size: 0.8rem;
            color: var(--text-light);
            margin: 0;
        }

        .logout-btn {
            padding: 8px 20px;
            background: #ef4444;
            color: var(--white);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        /* Content Area */
        .admin-content {
            padding: 30px;
            background:
                radial-gradient(circle at top right, rgba(211, 47, 47, 0.08), transparent 34%),
                radial-gradient(circle at bottom left, rgba(30, 64, 175, 0.08), transparent 30%),
                #f8fafc;
            overflow-x: hidden;
        }

        /* Dashboard Cards */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .dashboard-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .dashboard-toolbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dashboard-refresh-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            border-radius: 10px;
            padding: 9px 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .dashboard-refresh-btn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .dashboard-refresh-btn:disabled {
            cursor: not-allowed;
            opacity: 0.65;
        }

        .activity-filter-group {
            display: inline-flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .activity-filter-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .activity-filter-btn.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .dashboard-sync-status {
            color: #64748b;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .dashboard-panel {
            display: block;
        }

        .dashboard-utility-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }

        .card-surface {
            background: linear-gradient(165deg, #ffffff 0%, #f9fafb 100%);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
            padding: 22px;
            animation: cardRise 0.5s ease;
        }

        .dashboard-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            color: #0f172a;
            font-size: 1.1rem;
        }

        .dashboard-section-subtitle {
            color: #64748b;
            font-size: 0.88rem;
            margin-bottom: 14px;
        }

        .dashboard-quick-actions {
            position: relative;
            overflow: hidden;
        }

        .dashboard-quick-actions::before {
            content: '';
            position: absolute;
            inset: -25% auto auto -10%;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(211, 47, 47, 0.16), transparent 70%);
            pointer-events: none;
        }

        .quick-actions-grid {
            position: relative;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .quick-action-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            border-radius: 12px;
            padding: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .quick-action-btn i {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, #dc2626, #1d4ed8);
        }

        .quick-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 18px rgba(15, 23, 42, 0.12);
            border-color: #cbd5e1;
        }

        .dashboard-list {
            list-style: none;
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
        }

        .dashboard-list-item {
            padding: 10px 12px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            color: #1e293b;
            font-size: 0.9rem;
        }

        .dashboard-list-item-content {
            display: grid;
            gap: 6px;
        }

        .activity-type-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 4px 9px;
            font-size: 0.72rem;
            font-weight: 700;
            width: fit-content;
        }

        .activity-type-badge.quote {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .activity-type-badge.contact {
            color: #065f46;
            background: #d1fae5;
        }

        .activity-status {
            font-weight: 700;
        }

        .activity-status.pending {
            color: #b45309;
        }

        .activity-status.done {
            color: #047857;
        }

        .dashboard-list-item small {
            color: #64748b;
            white-space: nowrap;
            font-size: 0.78rem;
        }

        .dashboard-list-item.alert {
            border-color: #fecaca;
            background: #fff1f2;
        }

        .dashboard-list-item.neutral {
            background: #f8fafc;
        }

        .dashboard-activity {
            margin-bottom: 25px;
        }

        .dashboard-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        .chart-card {
            background: var(--white);
            padding: 20px 22px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 22px rgba(2, 6, 23, 0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .chart-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(2, 6, 23, 0.12);
        }

        .chart-card.span-all {
            grid-column: 1 / -1;
        }

        .chart-card.combined-wide {
            grid-column: span 2;
        }

        .admin-sidebar.collapsed ~ .admin-main .chart-card.combined-wide,
        .admin-sidebar.collapsed ~ .admin-main .chart-card.span-all {
            grid-column: auto;
        }

        .admin-sidebar.collapsed ~ .admin-main .dashboard-charts {
            grid-template-columns: repeat(2, minmax(360px, 1fr));
        }

        .scroll-reveal-target {
            opacity: 0;
            transform: translate3d(0, 20px, 0);
            transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.2, 0.65, 0.2, 1);
            transition-delay: calc(var(--reveal-delay, 0) * 70ms);
            will-change: opacity, transform;
        }

        .scroll-reveal-target.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .scroll-reveal-target {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        .chart-card h3 {
            font-size: 1.1rem;
            margin-bottom: 12px;
            color: var(--text-dark);
        }

        .chart-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .chart-card-head h3 {
            margin-bottom: 0;
        }

        .chart-card-tools {
            display: none;
        }

        .global-chart-controls {
            background: linear-gradient(165deg, #ffffff 0%, #f9fafb 100%);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 10px 22px rgba(2, 6, 23, 0.06);
            padding: 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .global-chart-controls-left {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .global-chart-controls-label {
            color: #334155;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .global-chart-control {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            height: 34px;
            padding: 0 10px;
            background: #fff;
            color: #334155;
            font-size: 0.82rem;
            font-weight: 600;
        }

        .global-chart-btn {
            height: 34px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            padding: 0 12px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .global-chart-btn:hover {
            background: #f8fafc;
        }

        .chart-filter-select {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            height: 32px;
            padding: 0 10px;
            background: #fff;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .chart-export {
            position: relative;
        }

        .chart-export-btn {
            height: 32px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f172a;
            border-radius: 8px;
            padding: 0 10px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .chart-export-btn:hover {
            background: #f8fafc;
        }

        .chart-export-menu {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            background: #fff;
            border: 1px solid #dbe1ea;
            border-radius: 10px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
            min-width: 150px;
            padding: 6px;
            display: none;
            z-index: 15;
        }

        .chart-export.open .chart-export-menu {
            display: block;
        }

        .chart-export-option {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            border-radius: 7px;
            padding: 8px 10px;
            color: #334155;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-export-option:hover {
            background: #eef2ff;
            color: #1e40af;
        }

        .chart-subtitle {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .chart-wrap {
            position: relative;
            height: 260px;
        }

        .chart-wrap.tall {
            height: 320px;
        }

        .stat-card {
            background: linear-gradient(160deg, #ffffff 0%, #f8fafc 100%);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--white);
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .stat-icon.ruby {
            background: linear-gradient(135deg, #dc2626, #be123c);
        }

        .stat-details h3 {
            font-size: 2rem;
            margin-bottom: 5px;
        }

        .stat-details p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0;
        }

        .stat-meta {
            margin-top: 5px;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 600;
        }

        @keyframes cardRise {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tabs */
        .admin-tabs {
            background: var(--white);
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .tab-buttons {
            display: flex;
            gap: 20px;
            border-bottom: 2px solid var(--light-gray);
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .tab-button {
            padding: 14px 28px;
            background: none;
            border: none;
            color: var(--text-light);
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .tab-button::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.3s ease;
        }

        .tab-button.active {
            color: var(--primary-color);
        }

        .tab-button.active::after {
            width: 100%;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
        }

        .data-table thead {
            background: var(--light-gray);
        }

        .data-table th,
        .data-table td {
            padding: 18px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
            font-size: 0.95rem;
        }

        .data-table th {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1rem;
        }

        .data-table td {
            color: var(--text-light);
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
        }

        .table-scroll-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .quote-table {
            table-layout: auto;
            width: max(100%, 1380px);
        }

        .quote-table th,
        .quote-table td {
            padding: 14px 10px;
            font-size: 0.9rem;
            vertical-align: top;
        }

        .quote-table th:nth-child(9),
        .quote-table td:nth-child(9) { min-width: 190px; }

        .quote-table td {
            word-break: break-word;
        }

        .quote-table th:nth-child(7),
        .quote-table td:nth-child(7) {
            white-space: nowrap;
            word-break: normal;
        }

        .quote-table .action-buttons {
            gap: 6px;
            margin-top: 0;
            padding-top: 0;
            border-top: none;
            flex-wrap: nowrap;
            width: auto;
            display: inline-flex;
        }

        .quote-table .btn-action {
            padding: 8px 10px;
            font-size: 0.82rem;
            min-width: 84px;
            white-space: nowrap;
            flex: 0 0 auto;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.unread {
            background: #dbeafe;
            color: #1e40af;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--light-gray);
        }

        .btn-action {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-view {
            background: var(--secondary-color);
            color: var(--white);
        }

        .btn-view:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
        }

        .btn-delete {
            background: #fee2e2;
            color: var(--error);
            border: 1px solid #fecaca;
        }

        .btn-delete:hover {
            background: #fecaca;
            color: #7f1d1d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            padding: 15px 0;
        }

        .pagination-btn {
            padding: 8px 16px;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .pagination-btn:hover:not(:disabled) {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .pagination-btn:disabled {
            background: var(--light-gray);
            color: var(--text-light);
            cursor: not-allowed;
            opacity: 0.5;
        }

        .pagination-info {
            font-weight: 600;
            color: var(--text-dark);
            min-width: 120px;
            text-align: center;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }

        .modal-header h3 {
            color: var(--text-dark);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-light);
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: var(--text-dark);
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .detail-row {
            margin-bottom: 20px;
        }

        .detail-row label {
            font-weight: 600;
            color: var(--text-dark);
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .detail-row p {
            color: var(--text-light);
            margin: 0;
            padding: 12px;
            background: var(--light-gray);
            border-radius: 6px;
            word-wrap: break-word;
            white-space: pre-wrap;
            line-height: 1.6;
        }

        .detail-row p a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .detail-row p a:hover {
            text-decoration: underline;
        }

        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }

        /* Content Management */
        .content-management-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--light-gray);
        }

        .content-management-header h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            font-size: 1.8rem;
            color: var(--text-dark);
        }

        .content-management-header h2 i {
            color: var(--secondary-color);
        }

        .content-management-header p {
            color: var(--text-light);
            margin: 0;
            font-size: 0.95rem;
        }

        /* Content Navigation Tabs */
        .content-nav-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--light-gray);
            flex-wrap: wrap;
        }

        .content-nav-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .content-nav-btn:hover {
            color: var(--secondary-color);
            background: rgba(220, 38, 38, 0.05);
        }

        .content-nav-btn.active {
            color: var(--secondary-color);
            border-bottom-color: var(--secondary-color);
        }

        .content-nav-btn i {
            font-size: 1.1rem;
        }

        .section-editor-tabs {
            margin-bottom: 20px;
        }

        .section-editor-panels {
            border: 1.5px solid var(--light-gray);
            border-radius: 12px;
            background: #fff;
            padding: 16px;
        }

        .section-editor-panel {
            animation: fadeIn 0.25s ease;
        }

        .section-entry-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .section-entry-actions .custom-data-remove-btn {
            margin-left: auto;
        }

        /* Content Section Panels */
        .content-section-panel {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Grid Layout */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        /* Premium Card Styling */
        .premium-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid var(--light-gray);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(30, 64, 175, 0.08);
            transition: all 0.3s ease;
        }

        .premium-card:hover {
            border-color: var(--primary-light);
            box-shadow: 0 8px 35px rgba(30, 64, 175, 0.15);
        }

        /* Card Header */
        .card-header {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--light-gray);
        }

        .card-header h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.4rem;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .card-header h3 i {
            color: var(--secondary-color);
            font-size: 1.3rem;
        }

        .card-subtitle {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Form Section */
        .form-section {
            margin-bottom: 25px;
            padding-bottom: 20px;
        }

        .form-section:last-of-type {
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-light);
            display: inline-block;
        }

        .about-title-red {
            color: #dc2626;
            border-bottom-color: #ef4444;
        }

        #missionVisionEditorPanel .form-section-title,
        #testimonialsEditorPanel .form-section-title,
        #faqEditorPanel .form-section-title {
            color: #dc2626;
            border-bottom-color: #ef4444;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font: inherit;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #ffffff;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: #ffffff;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
            line-height: 1.5;
        }

        .form-group select {
            cursor: pointer;
            appearance: none;
            background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22currentColor%22%3e%3cpath d=%22M6 9l6 6 6-6%22/%3e%3c/svg%3e');
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 20px;
            padding-right: 35px;
        }

        /* Custom Data Editor */
        .custom-data-editor {
            padding: 15px;
            margin-bottom: 20px;
            background: #f0f4ff;
            border: 2px dashed var(--primary-light);
            border-radius: 8px;
        }

        /* Content Actions */
        .content-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
        }

        .save-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .save-btn i {
            font-size: 0.95rem;
        }

        .product-services-cards-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .product-services-cards-toolbar .helper {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0;
        }

        .product-services-cards-list {
            display: grid;
            gap: 14px;
        }

        .product-services-card-editor {
            background: linear-gradient(145deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid #dbe6ff;
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 8px 18px rgba(30, 64, 175, 0.08);
        }

        .product-services-card-editor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            gap: 10px;
        }

        .product-services-card-index {
            font-size: 0.76rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #1e40af;
            font-weight: 800;
            background: #e0ecff;
            border: 1px solid #bfd3ff;
            padding: 5px 10px;
            border-radius: 999px;
        }

        .product-services-card-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .product-services-card-btn {
            border: 1px solid #c7d9ff;
            background: #fff;
            color: #1e40af;
            font-size: 0.82rem;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .product-services-card-btn:hover {
            background: #eff6ff;
        }

        .product-services-card-btn.delete {
            color: #b91c1c;
            border-color: #fecaca;
            background: #fff1f2;
        }

        .product-services-card-btn.delete:hover {
            background: #ffe4e6;
        }

        /* Keep content manager editors visible even when scroll reveal observer misses hidden tabs. */
        #contentTab .content-section-panel .premium-card,
        #contentTab .content-section-panel .content-card {
            opacity: 1 !important;
            transform: none !important;
        }

        /* Content Feedback */
        .content-feedback {
            margin-bottom: 20px;
            padding: 15px 18px;
            border-radius: 8px;
            font-size: 0.95rem;
            display: none;
            border-left: 4px solid transparent;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-feedback.success {
            display: block;
            background: #ecfdf5;
            color: #065f46;
            border-left-color: var(--success);
        }

        .content-feedback.error {
            display: block;
            background: #fef2f2;
            color: #991b1b;
            border-left-color: var(--error);
        }

        .managed-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-top: 15px;
        }

        .managed-product-item {
            border: 1.5px solid var(--light-gray);
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .managed-product-item:hover {
            border-color: var(--secondary-color);
            box-shadow: 0 4px 16px rgba(220, 38, 38, 0.1);
        }

        .managed-product-thumb {
            height: 140px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .managed-product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .managed-product-body {
            padding: 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .managed-product-body h4 {
            margin-bottom: 6px;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .managed-product-body p {
            margin: 0 0 auto;
            color: var(--text-light);
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .custom-data-editor-note {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 10px;
        }

        .custom-data-list {
            display: grid;
            gap: 16px;
            margin-bottom: 16px;
        }

        .custom-data-row {
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .custom-data-row[draggable="true"] {
            cursor: grab;
        }

        .custom-data-row[draggable="true"]:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }

        .custom-data-row.dragging {
            opacity: 0.6;
            border-color: #3b82f6;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
            background: #eff6ff;
        }

        .card-header-testimonial,
        .card-header-faq {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            background: linear-gradient(135deg, #f3f4f6 0%, #f9fafb 100%);
        }

        .drag-handle-icon {
            color: #9ca3af;
            cursor: grab;
            font-size: 1rem;
            display: flex;
            align-items: center;
        }

        .drag-handle-icon:active {
            cursor: grabbing;
        }

        .card-title-info {
            flex: 1;
            font-weight: 700;
            color: #374151;
            font-size: 0.95rem;
        }

        .card-content {
            padding: 16px;
        }

        .field-row-inline {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        .form-field-group {
            display: flex;
            flex-direction: column;
        }

        .form-field-group.full-width {
            grid-column: 1 / -1;
        }

        .field-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .field-label i {
            color: #3b82f6;
            font-size: 0.9rem;
        }

        .custom-data-row textarea,
        .custom-data-row input {
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            background: #fff;
            transition: all 0.2s ease;
        }

        .custom-data-row textarea:focus,
        .custom-data-row input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            background: #f0f9ff;
        }

        .custom-data-row textarea {
            resize: vertical;
            min-height: 80px;
        }

        .helper-text {
            font-size: 0.8rem;
            color: #9ca3af;
            margin-top: 4px;
        }

        .custom-data-add-btn {
            padding: 12px 20px;
            border: 2px solid #3b82f6;
            background: #3b82f6;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .custom-data-add-btn:hover {
            background: #2563eb;
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            transform: translateY(-1px);
        }

        .custom-data-add-btn:active {
            transform: translateY(0);
        }

        .custom-data-remove-btn {
            padding: 8px 12px;
            border: 1.5px solid #f87171;
            background: #fff5f5;
            color: #b91c1c;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .custom-data-remove-btn:hover {
            background: #fee2e2;
            border-color: #dc2626;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.15);
        }

        .custom-data-remove-btn i {
            font-size: 0.8rem;
        }

        .testimonial-card {
            border-left: 4px solid #fbbf24;
        }

        .testimonial-card:hover {
            border-left-color: #f59e0b;
        }

        .faq-card {
            border-left: 4px solid #60a5fa;
        }

        .faq-card:hover {
            border-left-color: #3b82f6;
        }

        .custom-image-dropzone {
            border: 2px dashed #a8b1cf;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            background: #fff;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 8px;
        }

        .custom-image-dropzone.drag-over {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .custom-image-dropzone img {
            width: 100%;
            max-height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .custom-image-dropzone span {
            font-size: 0.78rem;
            color: #4b5f87;
            font-weight: 600;
            display: block;
        }

        .custom-image-dropzone input[type="file"] {
            display: none;
        }

        .about-slider-editor-block {
            border: 1px solid #dbe6ff;
            border-radius: 12px;
            background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
            padding: 16px;
        }

        .about-stats-editor-hint {
            margin: 0 0 14px;
            padding: 10px 12px;
            border-radius: 10px;
            background: linear-gradient(135deg, #eef4ff 0%, #f5f9ff 100%);
            border: 1px solid #d8e5ff;
            color: #335183;
            font-size: 0.86rem;
        }

        .about-stats-editor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .about-stat-editor-card {
            border: 1px solid #dce5f8;
            border-radius: 12px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            padding: 12px;
            box-shadow: 0 4px 16px rgba(32, 68, 138, 0.08);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .about-stat-editor-card:hover {
            border-color: #9fb9ef;
            box-shadow: 0 8px 20px rgba(32, 68, 138, 0.14);
            transform: translateY(-1px);
        }

        .about-stat-editor-head {
            margin-bottom: 10px;
        }

        .about-stat-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 999px;
            padding: 5px 10px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #173f87;
            background: #eaf1ff;
            border: 1px solid #cfdefd;
        }

        .about-stat-chip i {
            color: #2a56b0;
            font-size: 0.8rem;
        }

        .about-stat-editor-fields {
            display: grid;
            gap: 8px;
        }

        .about-stat-editor-fields .field-label {
            margin-bottom: 5px;
            font-size: 0.82rem;
            color: #3f5580;
        }

        .about-stat-editor-fields .form-field-group input {
            border: 1px solid #cfdcf7;
            border-radius: 8px;
            padding: 9px 10px;
            background: #ffffff;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .about-stat-editor-fields .form-field-group input:focus {
            outline: none;
            border-color: #4f79d1;
            box-shadow: 0 0 0 3px rgba(79, 121, 209, 0.12);
        }

        .about-slider-upload-zone {
            border: 2px dashed #9db2df;
            border-radius: 12px;
            background: #f5f8ff;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 14px;
        }

        .about-slider-upload-zone i {
            font-size: 1.3rem;
            color: #1f4cb4;
        }

        .about-slider-upload-zone strong {
            display: block;
            font-size: 0.92rem;
            color: #12316d;
            margin-bottom: 4px;
        }

        .about-slider-upload-zone small {
            color: #51648d;
            font-size: 0.8rem;
        }

        .about-slider-upload-zone.drag-over,
        .about-slider-upload-zone:hover {
            border-color: #1f4cb4;
            background: #ebf2ff;
        }

        .about-slider-admin-preview {
            border: 1px solid #dce5f8;
            border-radius: 12px;
            background: #f7faff;
            padding: 12px;
            margin-bottom: 14px;
        }

        .about-slider-preview-empty {
            text-align: center;
            color: #7183aa;
            padding: 16px;
            font-size: 0.88rem;
        }

        .about-slider-preview-stage {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            min-height: 190px;
            background: #e6ecf9;
            margin-bottom: 10px;
        }

        .about-slider-preview-stage img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .about-slider-preview-caption {
            position: absolute;
            left: 10px;
            right: 10px;
            bottom: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            color: #fff;
            font-size: 0.8rem;
            background: rgba(15, 29, 61, 0.66);
        }

        .about-slider-preview-controls {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .about-slider-preview-controls button {
            border: 1px solid #cdd7ef;
            background: #fff;
            color: #1f3e84;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 0.8rem;
            cursor: pointer;
        }

        .about-slider-list-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .about-slider-list-head span {
            font-weight: 700;
            color: #213b79;
        }

        .about-slider-items-list {
            display: grid;
            gap: 10px;
        }

        .about-slider-item {
            border: 1px solid #d9e2f5;
            border-radius: 12px;
            background: #fff;
            display: grid;
            grid-template-columns: 72px 1fr auto;
            gap: 10px;
            padding: 10px;
            align-items: center;
            cursor: grab;
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .about-slider-item:hover {
            border-color: #7ea0e5;
            box-shadow: 0 4px 14px rgba(29, 66, 141, 0.12);
        }

        .about-slider-item.dragging {
            opacity: 0.6;
        }

        .about-slider-item-thumb {
            width: 72px;
            height: 58px;
            border-radius: 8px;
            overflow: hidden;
            background: #edf2fb;
        }

        .about-slider-item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-slider-item-meta {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .about-slider-item-meta input {
            border: 1px solid #cfd9ee;
            border-radius: 8px;
            padding: 7px 9px;
            font-size: 0.85rem;
        }

        .about-slider-item-meta small {
            color: #6a7ea8;
            font-size: 0.74rem;
        }

        .about-slider-item-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .about-slider-item-actions .drag-icon {
            color: #8798bd;
            font-size: 0.95rem;
        }

        .about-slider-item-actions button {
            border: 1px solid #f1b2b2;
            color: #b42525;
            background: #fff5f5;
            border-radius: 8px;
            width: 34px;
            height: 30px;
            cursor: pointer;
        }

        .about-slider-item-empty {
            border: 1px dashed #c4d3f2;
            border-radius: 10px;
            color: #5b74a8;
            padding: 14px;
            text-align: center;
            font-size: 0.85rem;
            background: #f8faff;
        }

        @media (max-width: 980px) {
            .about-stats-editor-grid {
                grid-template-columns: 1fr;
            }
        }

        .template-editor-hint {
            margin: 0 0 20px 0;
            padding: 12px 16px;
            font-size: 0.95rem;
            color: #8b5cf6;
            background: linear-gradient(135deg, #f3e8ff 0%, #fce7f3 100%);
            border: 1.5px solid #ddd6fe;
            border-radius: 8px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .template-editor-hint i {
            flex-shrink: 0;
            margin-top: 2px;
            color: #8b5cf6;
        }

        .service-template-editor {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(320px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .service-template-shell {
            border: 1.5px solid var(--light-gray);
            border-radius: 12px;
            background: #f4f5f9;
            padding: 18px;
        }

        .service-template-header {
            text-align: center;
            margin-bottom: 14px;
        }

        .service-template-header h2 {
            font-size: 2rem;
            color: #25126e;
            margin-bottom: 10px;
        }

        .service-template-header span {
            width: 44px;
            height: 3px;
            border-radius: 999px;
            margin: 0 auto;
            display: block;
            background: #d71920;
        }

        .service-template-tabs {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            border-bottom: 1px solid #c8ccda;
            padding: 0 4px 8px;
            margin-bottom: 12px;
        }

        .service-template-tab-btn {
            border: none;
            background: transparent;
            color: #25126e;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            padding: 4px 2px;
        }

        .service-template-tab-btn.active {
            color: #d71920;
        }

        .service-template-toolbar {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .template-btn {
            border: 1px solid #cfd3e2;
            background: #fff;
            color: #1f2d63;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
        }

        .template-btn.primary {
            border-color: #1e40af;
            background: #1e40af;
            color: #fff;
        }

        .template-btn.danger {
            border-color: #dc2626;
            background: #dc2626;
            color: #fff;
        }

        .template-btn[disabled] {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .service-template-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 10px;
        }

        .template-card {
            border: 1px solid #9aa0bf;
            border-radius: 6px;
            background: #fff;
            padding: 7px;
            cursor: pointer;
        }

        .template-card.dragging {
            opacity: 0.5;
        }

        .template-card.drag-over {
            border-color: #d71920;
            box-shadow: 0 0 0 2px rgba(215, 25, 32, 0.15);
        }

        .template-card.active {
            border-color: #1e40af;
            box-shadow: 0 0 0 2px rgba(30, 64, 175, 0.16);
        }

        .template-card-image {
            height: 72px;
            border-radius: 4px;
            overflow: hidden;
            background: #dde1f3;
            border: 1px solid #b8bfd8;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .template-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .template-card-title {
            background: #c50f0f;
            color: #fff;
            border-radius: 3px;
            text-align: center;
            font-size: 0.73rem;
            font-weight: 700;
            line-height: 1.15;
            min-height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
        }

        /* Service Template Editor - Solo Layout */
        .service-template-editor-solo {
            width: 100%;
        }

        .service-template-shell-full {
            border: 1.5px solid var(--light-gray);
            border-radius: 12px;
            background: var(--white);
            padding: 20px;
        }

        /* Service Template Modal */
        .service-template-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .service-template-modal-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: -1;
        }

        .service-template-modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
            border-radius: 12px;
            border: 1.5px solid var(--light-gray);
            width: 90%;
            max-width: 600px;
            height: min(90vh, 860px);
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .service-template-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1.5px solid var(--light-gray);
            flex-shrink: 0;
        }

        .service-template-modal-header h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.2rem;
            margin: 0;
            color: var(--text-dark);
        }

        .service-template-modal-header h3 i {
            color: var(--secondary-color);
        }

        .modal-close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-light);
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border-radius: 6px;
        }

        .modal-close-btn:hover {
            color: var(--secondary-color);
            background: rgba(220, 38, 38, 0.1);
        }

        .service-template-modal-body {
            overflow-y: auto;
            padding: 20px;
            flex: 1;
            scrollbar-gutter: stable;
        }

        .service-template-modal-body .form-section {
            margin-bottom: 22px;
        }

        .service-template-modal-body .form-group {
            margin-bottom: 16px;
        }

        .upload-dropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            background: #f8fafc;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 120px;
        }

        .upload-dropzone:hover {
            border-color: var(--primary-light);
            background: #eef2ff;
        }

        .upload-dropzone.drag-over {
            border-color: var(--secondary-color);
            background: #fee2e2;
            transform: scale(1.02);
        }

        .upload-dropzone img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .upload-dropzone .dropzone-text {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .upload-dropzone .dropzone-text i {
            color: var(--primary-light);
            font-size: 1.2rem;
        }

        .image-input-hidden {
            display: none;
        }

        .template-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--light-gray);
        }

        .template-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .template-btn.primary {
            background: var(--secondary-color);
            color: white;
        }

        .template-btn.primary:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .template-btn.danger {
            background: #fee2e2;
            color: var(--error);
        }

        .template-btn.danger:hover:not(:disabled) {
            background: #fecaca;
        }

        .template-btn:not(.primary):not(.danger) {
            background: var(--light-gray);
            color: var(--text-dark);
        }

        .template-btn:not(.primary):not(.danger):hover {
            background: #e2e8f0;
            transform: translateY(-2px);
        }

        .template-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .template-btn i {
            font-size: 0.95rem;
        }

        .template-grid-empty {
            grid-column: 1/-1;
            text-align: center;
            border: 2px dashed var(--primary-light);
            border-radius: 12px;
            padding: 40px 20px;
            color: var(--text-light);
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            font-size: 1rem;
        }

        /* Action Modal (Save/Delete Confirmations) */
        .admin-action-modal {
            position: fixed;
            inset: 0;
            z-index: 12000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .admin-action-modal.is-visible {
            display: flex;
        }

        .admin-action-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(3px);
        }

        .admin-action-modal-panel {
            position: relative;
            width: min(460px, 100%);
            border-radius: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: actionModalIn 0.2s ease;
        }

        @keyframes actionModalIn {
            from { opacity: 0; transform: translateY(12px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .admin-action-modal-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .admin-action-modal-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .admin-action-modal-icon.danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .admin-action-modal-icon.success {
            background: #dcfce7;
            color: #166534;
        }

        .admin-action-modal-icon.error {
            background: #fee2e2;
            color: #b91c1c;
        }

        .admin-action-modal-title {
            margin: 0;
            font-size: 1.12rem;
            color: #0f172a;
            font-weight: 700;
        }

        .admin-action-modal-body {
            padding: 18px 20px 8px;
            color: #334155;
            line-height: 1.55;
            font-size: 0.96rem;
        }

        .admin-action-modal-footer {
            padding: 16px 20px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .action-modal-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .action-modal-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(15, 23, 42, 0.1);
        }

        .action-modal-btn.confirm-danger {
            border-color: #dc2626;
            background: #dc2626;
            color: #fff;
        }

        .action-modal-btn.confirm-success {
            border-color: #16a34a;
            background: #16a34a;
            color: #fff;
        }

        /* Product Editor Styles */
        .product-editor-solo {
            width: 100%;
        }

        .product-editor-shell {
            border: 1.5px solid var(--light-gray);
            border-radius: 12px;
            background: var(--white);
            padding: 20px;
        }

        .product-editor-toolbar {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .products-editor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
        }

        .product-editor-card {
            border: 1.5px solid var(--light-gray);
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-editor-card:hover {
            border-color: var(--secondary-color);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.15);
            transform: translateY(-2px);
        }

        .product-editor-card.dragging {
            opacity: 0.6;
            transform: scale(0.95);
        }

        .product-editor-card.drag-over {
            border-color: var(--secondary-color);
            box-shadow: inset 0 0 0 2px var(--secondary-color);
        }

        .product-card-thumb {
            height: 140px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .product-card-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-card-thumb i {
            font-size: 3rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .product-card-body {
            padding: 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .product-card-body h4 {
            margin-bottom: 6px;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-card-body p {
            margin: 0;
            color: var(--text-light);
            font-size: 0.8rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-card-actions {
            display: flex;
            gap: 8px;
            padding:8px;
            border-top: 1px solid var(--light-gray);
            background: #f9fafb;
        }

        .product-card-action-btn {
            flex: 1;
            padding: 6px 8px;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .product-card-action-btn.edit {
            background: #dbeafe;
            color: var(--primary-color);
        }

        .product-card-action-btn.edit:hover {
            background: #bfdbfe;
        }

        .product-card-action-btn.delete {
            background: #fee2e2;
            color: var(--error);
        }

        .product-card-action-btn.delete:hover {
            background: #fecaca;
        }

        .product-card-action-btn i {
            font-size: 0.85rem;
        }

        .products-grid-empty {
            grid-column: 1/-1;
            text-align: center;
            border: 2px dashed var(--light-gray);
            border-radius: 12px;
            padding: 60px 20px;
            color: var(--text-light);
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            font-size: 1rem;
        }

        .products-grid-empty i {
            font-size: 3rem;
            color: var(--primary-light);
            margin-bottom: 12px;
            display: block;
        }

        .products-grid-empty p {
            margin: 0;
            font-size: 0.95rem;
        }

        .products-grid-empty .secondary-text {
            color: #9ca3af;
            font-size: 0.85rem;
            margin-top: 6px;
        }

        /* Settings Tab */
        .settings-title {
            margin-bottom: 24px;
            color: #1f1860;
            font-size: clamp(1.6rem, 2.6vw, 2.1rem);
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .settings-panel {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 22px;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            max-width: 1100px;
        }

        .admin-sidebar.collapsed ~ .admin-main .settings-grid {
            max-width: none;
            width: 100%;
        }

        .settings-card {
            background: #ffffff;
            border: 1px solid #dfe3ea;
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, 0.05);
        }

        .settings-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            color: #24186d;
        }

        .settings-card-header i {
            font-size: 1.02rem;
        }

        .settings-card-header h3 {
            margin: 0;
            font-size: 1.1rem;
            color: #24186d;
            font-weight: 800;
        }

        .settings-form {
            display: grid;
            gap: 10px;
        }

        .settings-field label {
            display: block;
            margin-bottom: 6px;
            color: #6b7280;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .settings-field input {
            width: 100%;
            height: 34px;
            border: 1px solid #d5dae1;
            border-radius: 4px;
            padding: 0 10px;
            font-size: 0.9rem;
            background: #ffffff;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .settings-field input:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .settings-field input[readonly] {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .settings-password-wrap {
            position: relative;
        }

        .settings-password-wrap input {
            padding-right: 38px;
        }

        .settings-password-toggle {
            position: absolute;
            top: 50%;
            right: 6px;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .settings-password-toggle:hover {
            background: #eef2ff;
            color: #334155;
        }

        .settings-submit-btn {
            margin-top: 4px;
            height: 34px;
            border: none;
            border-radius: 4px;
            background: #334f99;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .settings-submit-btn:hover {
            background: #253b74;
            transform: translateY(-1px);
        }

        .settings-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .settings-message {
            display: none;
            padding: 8px 10px;
            border-radius: 5px;
            font-size: 0.86rem;
            line-height: 1.4;
        }

        .settings-confirm-hint {
            display: none;
            font-size: 0.78rem;
            font-weight: 700;
            margin-top: 2px;
        }

        .settings-confirm-hint.match {
            color: #047857;
            display: block;
        }

        .settings-confirm-hint.mismatch {
            color: #b91c1c;
            display: block;
        }

        #confirmPassword.match-valid {
            border-color: #10b981;
        }

        #confirmPassword.match-invalid {
            border-color: #ef4444;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 80px;
                transform: translateX(-100%);
                z-index: 999;
            }

            .admin-sidebar.mobile-open {
                width: 80px;
                transform: translateX(0);
                z-index: 999;
            }

            .admin-sidebar.mobile-open .sidebar-menu a span,
            .admin-sidebar.mobile-open .sidebar-logo span,
            .admin-sidebar.mobile-open .sidebar-footer a span,
            .admin-sidebar.mobile-open .sidebar-footer button span {
                display: none;
            }

            .admin-sidebar.mobile-open .sidebar-menu a {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                justify-content: center;
                gap: 0;
                padding: 0;
                border-left: none;
            }

            .admin-sidebar.mobile-open .sidebar-menu a.active {
                background: rgba(255, 255, 255, 0.3);
                border-left: none;
            }

            .admin-sidebar.mobile-open .sidebar-logo {
                width: 50px;
                height: 50px;
                border-radius: 50%;
            }

            .admin-sidebar.mobile-open .sidebar-footer a,
            .admin-sidebar.mobile-open .sidebar-footer button {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                justify-content: center;
                gap: 0;
            }

            .admin-main {
                margin-left: 0;
            }

            .topbar-left h1 {
                font-size: 1.2rem;
            }

            .topbar-left p {
                font-size: 0.75rem;
            }

            .admin-info {
                display: none;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
            }

            .dashboard-utility-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .quick-actions-grid {
                grid-template-columns: 1fr;
            }

            .chart-card-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .global-chart-controls-left {
                width: 100%;
            }

            .global-chart-control,
            .global-chart-btn {
                width: 100%;
                justify-content: space-between;
            }

            .chart-card.combined-wide {
                grid-column: auto;
            }

            .data-table {
                font-size: 0.95rem;
            }

            .data-table th,
            .data-table td {
                padding: 14px;
            }

            .service-template-editor {
                grid-template-columns: 1fr;
            }

            .service-template-toolbar {
                flex-direction: column;
            }

            .service-template-modal-content {
                width: 95%;
                max-width: 100%;
                height: 92vh;
                max-height: 92vh;
            }

            .service-template-modal-body {
                max-height: none;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
            }

            .managed-products-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .content-nav-btn span {
                display: none;
            }

            .content-nav-btn {
                padding: 10px 16px;
                flex-direction: column;
                gap: 4px;
            }

            .content-nav-btn i {
                font-size: 1.2rem;
            }

            .premium-card {
                padding: 20px;
            }

            .content-management-header h2 {
                font-size: 1.4rem;
            }

            .settings-panel {
                padding: 14px;
            }

            .settings-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-layer-group" aria-hidden="true"></i>
                    <span>Synergy</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li><a href="#" class="active" data-tab="dashboard"><i class="fas fa-th-large"></i><span>Dashboard</span></a></li>
                <li><a href="#" data-tab="quotes"><i class="fas fa-file-invoice"></i><span>Quote Requests</span></a></li>
                <li><a href="#" data-tab="contacts"><i class="fas fa-envelope"></i><span>Contact Messages</span></a></li>
                <li><a href="#" data-tab="content"><i class="fas fa-edit"></i><span>Content Manager</span></a></li>
                <li><a href="#" data-tab="settings"><i class="fas fa-sliders-h"></i><span>Settings</span></a></li>
            </ul>

            <div class="sidebar-footer">
                <button type="button" id="logoutBtn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="topbar-left">
                    <div class="topbar-title-section">
                        <h1 id="pageTitle">Dashboard</h1>
                        <p id="pageSubtitle">Overview of your business metrics and activity</p>
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="admin-user">
                        <div class="admin-avatar">A</div>
                        <div class="admin-info">
                            <h4>Admin</h4>
                            <p>Administrator</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="admin-content">
                <!-- Dashboard Stats -->
                <div class="dashboard-stats" id="dashboardStats">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div class="stat-details">
                            <h3 id="totalQuotes">0</h3>
                            <p>Quote Requests</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-details">
                            <h3 id="totalMessages">0</h3>
                            <p>Contact Messages</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-details">
                            <h3 id="pendingItems">0</h3>
                            <p>Pending Items</p>
                        </div>
                    </div>
                </div>

                <div class="dashboard-panel" id="dashboardPanel">
                    <div class="dashboard-utility-grid">
                        <section class="dashboard-quick-actions card-surface">
                            <h3 class="dashboard-section-title"><i class="fas fa-bolt"></i> Quick Actions</h3>
                            <p class="dashboard-section-subtitle">Jump to your most-used admin tasks.</p>
                            <div class="quick-actions-grid">
                                <button type="button" class="quick-action-btn" data-go-tab="quotes"><i class="fas fa-file-invoice"></i> View Requests</button>
                                <button type="button" class="quick-action-btn" data-go-tab="contacts"><i class="fas fa-reply-all"></i> Respond to Messages</button>
                                <button type="button" class="quick-action-btn" data-go-tab="content"><i class="fas fa-layer-group"></i> Manage Products</button>
                                <button type="button" class="quick-action-btn" data-go-tab="settings"><i class="fas fa-gear"></i> Open Settings</button>
                            </div>
                        </section>

                        <section class="dashboard-alerts card-surface">
                            <h3 class="dashboard-section-title"><i class="fas fa-bell"></i> Urgent Alerts</h3>
                            <p class="dashboard-section-subtitle">Items that need immediate attention.</p>
                            <ul class="dashboard-list" id="urgentAlertsList">
                                <li class="dashboard-list-item neutral">No urgent alerts right now.</li>
                            </ul>
                        </section>
                    </div>

                    <section class="dashboard-activity card-surface">
                        <h3 class="dashboard-section-title"><i class="fas fa-wave-square"></i> Recent Activity</h3>
                        <p class="dashboard-section-subtitle">Latest quote requests and contact messages.</p>
                        <ul class="dashboard-list" id="recentActivityList">
                            <li class="dashboard-list-item neutral">Waiting for incoming activity.</li>
                        </ul>
                    </section>

                    <div class="global-chart-controls">
                        <div class="global-chart-controls-left">
                            <span class="global-chart-controls-label">Month</span>
                            <select id="globalChartMonthFilter" class="global-chart-control"></select>

                            <span class="global-chart-controls-label">From</span>
                            <input type="date" id="globalChartStartDate" class="global-chart-control">

                            <span class="global-chart-controls-label">To</span>
                            <input type="date" id="globalChartEndDate" class="global-chart-control">

                            <button type="button" id="applyGlobalChartFilterBtn" class="global-chart-btn">
                                <i class="fas fa-filter"></i> Filter All Cards
                            </button>
                            <button type="button" id="clearGlobalChartFilterBtn" class="global-chart-btn">
                                <i class="fas fa-rotate-left"></i> Reset
                            </button>
                        </div>

                        <div class="chart-export" id="globalExportMenuWrap">
                            <button type="button" class="global-chart-btn" id="globalExportToggleBtn">
                                <i class="fas fa-file-export"></i> Export All <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="chart-export-menu">
                                <button type="button" class="chart-export-option" data-global-export-format="csv"><i class="fas fa-file-csv"></i> Export All CSV</button>
                                <button type="button" class="chart-export-option" data-global-export-format="photo"><i class="fas fa-image"></i> Export All Photos</button>
                                <button type="button" class="chart-export-option" data-global-export-format="word"><i class="fas fa-file-word"></i> Export All Word</button>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-charts">
                        <div class="chart-card" data-chart-title="Quote Requests - Last 6 Months">
                            <div class="chart-card-head">
                                <h3>Quote Requests - Last 6 Months</h3>
                                <div class="chart-card-tools">
                                    <select class="chart-filter-select" data-chart-filter="quotesMonthly">
                                        <option value="all">All Months</option>
                                    </select>
                                    <div class="chart-export">
                                        <button type="button" class="chart-export-btn" data-export-toggle>
                                            <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="chart-export-menu">
                                            <button type="button" class="chart-export-option" data-chart-export="quotesMonthly" data-export-format="csv"><i class="fas fa-file-csv"></i> Export CSV</button>
                                            <button type="button" class="chart-export-option" data-chart-export="quotesMonthly" data-export-format="photo"><i class="fas fa-image"></i> Export Photo</button>
                                            <button type="button" class="chart-export-option" data-chart-export="quotesMonthly" data-export-format="word"><i class="fas fa-file-word"></i> Export Word</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="chart-subtitle">Monthly volume of incoming quote requests.</p>
                            <div class="chart-wrap">
                                <canvas id="quotesMonthlyChart" aria-label="Quote requests monthly chart" role="img"></canvas>
                            </div>
                        </div>
                        <div class="chart-card" data-chart-title="Contact Messages - Last 6 Months">
                            <div class="chart-card-head">
                                <h3>Contact Messages - Last 6 Months</h3>
                                <div class="chart-card-tools">
                                    <select class="chart-filter-select" data-chart-filter="contactsMonthly">
                                        <option value="all">All Months</option>
                                    </select>
                                    <div class="chart-export">
                                        <button type="button" class="chart-export-btn" data-export-toggle>
                                            <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="chart-export-menu">
                                            <button type="button" class="chart-export-option" data-chart-export="contactsMonthly" data-export-format="csv"><i class="fas fa-file-csv"></i> Export CSV</button>
                                            <button type="button" class="chart-export-option" data-chart-export="contactsMonthly" data-export-format="photo"><i class="fas fa-image"></i> Export Photo</button>
                                            <button type="button" class="chart-export-option" data-chart-export="contactsMonthly" data-export-format="word"><i class="fas fa-file-word"></i> Export Word</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="chart-subtitle">Monthly volume of contact messages received.</p>
                            <div class="chart-wrap">
                                <canvas id="contactsMonthlyChart" aria-label="Contact messages monthly chart" role="img"></canvas>
                            </div>
                        </div>
                        <div class="chart-card" data-chart-title="Quote Status Breakdown">
                            <div class="chart-card-head">
                                <h3>Quote Status Breakdown</h3>
                                <div class="chart-card-tools">
                                    <select class="chart-filter-select" data-chart-filter="quotesStatus">
                                        <option value="all">All Months</option>
                                    </select>
                                    <div class="chart-export">
                                        <button type="button" class="chart-export-btn" data-export-toggle>
                                            <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="chart-export-menu">
                                            <button type="button" class="chart-export-option" data-chart-export="quotesStatus" data-export-format="csv"><i class="fas fa-file-csv"></i> Export CSV</button>
                                            <button type="button" class="chart-export-option" data-chart-export="quotesStatus" data-export-format="photo"><i class="fas fa-image"></i> Export Photo</button>
                                            <button type="button" class="chart-export-option" data-chart-export="quotesStatus" data-export-format="word"><i class="fas fa-file-word"></i> Export Word</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="chart-subtitle">Pending vs completed quotes.</p>
                            <div class="chart-wrap">
                                <canvas id="quotesStatusChart" aria-label="Quote status chart" role="img"></canvas>
                            </div>
                        </div>
                        <div class="chart-card" data-chart-title="Contact Status Breakdown">
                            <div class="chart-card-head">
                                <h3>Contact Status Breakdown</h3>
                                <div class="chart-card-tools">
                                    <select class="chart-filter-select" data-chart-filter="contactsStatus">
                                        <option value="all">All Months</option>
                                    </select>
                                    <div class="chart-export">
                                        <button type="button" class="chart-export-btn" data-export-toggle>
                                            <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="chart-export-menu">
                                            <button type="button" class="chart-export-option" data-chart-export="contactsStatus" data-export-format="csv"><i class="fas fa-file-csv"></i> Export CSV</button>
                                            <button type="button" class="chart-export-option" data-chart-export="contactsStatus" data-export-format="photo"><i class="fas fa-image"></i> Export Photo</button>
                                            <button type="button" class="chart-export-option" data-chart-export="contactsStatus" data-export-format="word"><i class="fas fa-file-word"></i> Export Word</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="chart-subtitle">Unread vs replied contacts.</p>
                            <div class="chart-wrap">
                                <canvas id="contactsStatusChart" aria-label="Contact status chart" role="img"></canvas>
                            </div>
                        </div>
                        <div class="chart-card combined-wide" data-chart-title="Combined Inflow">
                            <div class="chart-card-head">
                                <h3>Combined Inflow</h3>
                                <div class="chart-card-tools">
                                    <select class="chart-filter-select" data-chart-filter="combinedInflow">
                                        <option value="all">All Months</option>
                                    </select>
                                    <div class="chart-export">
                                        <button type="button" class="chart-export-btn" data-export-toggle>
                                            <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="chart-export-menu">
                                            <button type="button" class="chart-export-option" data-chart-export="combinedInflow" data-export-format="csv"><i class="fas fa-file-csv"></i> Export CSV</button>
                                            <button type="button" class="chart-export-option" data-chart-export="combinedInflow" data-export-format="photo"><i class="fas fa-image"></i> Export Photo</button>
                                            <button type="button" class="chart-export-option" data-chart-export="combinedInflow" data-export-format="word"><i class="fas fa-file-word"></i> Export Word</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="chart-subtitle">Quotes and contacts compared month-by-month.</p>
                            <div class="chart-wrap tall">
                                <canvas id="combinedInflowChart" aria-label="Combined inflow chart" role="img"></canvas>
                            </div>
                        </div>
                        <div class="chart-card span-all" data-chart-title="Top Products/Services Requested">
                            <div class="chart-card-head">
                                <h3>Top Products/Services Requested</h3>
                                <div class="chart-card-tools">
                                    <select class="chart-filter-select" data-chart-filter="topServices">
                                        <option value="all">All Months</option>
                                    </select>
                                    <div class="chart-export">
                                        <button type="button" class="chart-export-btn" data-export-toggle>
                                            <i class="fas fa-file-export"></i> Export <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="chart-export-menu">
                                            <button type="button" class="chart-export-option" data-chart-export="topServices" data-export-format="csv"><i class="fas fa-file-csv"></i> Export CSV</button>
                                            <button type="button" class="chart-export-option" data-chart-export="topServices" data-export-format="photo"><i class="fas fa-image"></i> Export Photo</button>
                                            <button type="button" class="chart-export-option" data-chart-export="topServices" data-export-format="word"><i class="fas fa-file-word"></i> Export Word</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="chart-subtitle">Most requested service types from quote requests.</p>
                            <div class="chart-wrap tall">
                                <canvas id="topServicesChart" aria-label="Top services requested chart" role="img"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs Content -->
                <div class="admin-tabs" style="display: none;">
                    <!-- Tab Content: Quote Requests -->
                    <div class="tab-content active" id="quotesTab">
                        <h2 style="margin-bottom: 20px;">Quote Requests</h2>
                        <div id="quotesTableContainer"></div>
                    </div>

                    <!-- Tab Content: Contact Messages -->
                    <div class="tab-content" id="contactsTab">
                        <h2 style="margin-bottom: 20px;">Contact Messages</h2>
                        <div id="contactsTableContainer"></div>
                    </div>

                    <!-- Tab Content: Content Management -->
                    <div class="tab-content" id="contentTab">
                        <div class="content-management-header">
                            <h2><i class="fas fa-pen-fancy"></i> Content Management</h2>
                            <p>Manage your website content and organize services</p>
                        </div>
                        <div id="contentFeedback" class="content-feedback"></div>

                        <!-- Content Management Navigation -->
                        <div class="content-nav-tabs" id="contentManagerTopTabs">
                            <button type="button" class="content-nav-btn active" data-tab="sections" data-target="sectionsPanel" onclick="openContentManagerPanel('sectionsPanel','sections', this)">
                                <i class="fas fa-layer-group"></i>
                                <span>Page Sections</span>
                            </button>
                            <button type="button" class="content-nav-btn" data-tab="video" data-target="videoPanel" onclick="openContentManagerPanel('videoPanel','video', this)">
                                <i class="fas fa-film"></i>
                                <span>Video</span>
                            </button>
                            <button type="button" class="content-nav-btn" data-tab="productServices" data-target="productServicesPanel" onclick="openContentManagerPanel('productServicesPanel','productServices', this)">
                                <i class="fas fa-boxes-stacked"></i>
                                <span>Product and Services</span>
                            </button>
                            <button type="button" class="content-nav-btn" data-tab="services" data-target="servicesPanel" onclick="openContentManagerPanel('servicesPanel','services', this)">
                                <i class="fas fa-wrench"></i>
                                <span>Printing Services</span>
                            </button>
                        </div>

                        <!-- Sections Tab -->
                        <div class="content-section-panel" id="sectionsPanel">
                            <div class="content-card premium-card">
                                <div class="card-header">
                                    <h3><i class="fas fa-edit"></i> Page Sections Editor</h3>
                                    <p class="card-subtitle">Manage About, Mission & Vision, Testimonials, and FAQ content</p>
                                </div>

                                <div class="content-nav-tabs section-editor-tabs">
                                    <button type="button" class="content-nav-btn section-editor-btn active" data-section-editor="about">
                                        <i class="fas fa-circle-info"></i>
                                        <span>About</span>
                                    </button>
                                    <button type="button" class="content-nav-btn section-editor-btn" data-section-editor="mission-vision">
                                        <i class="fas fa-rocket"></i>
                                        <span>Mission and Vision</span>
                                    </button>
                                    <button type="button" class="content-nav-btn section-editor-btn" data-section-editor="testimonials">
                                        <i class="fas fa-star"></i>
                                        <span>Testimonials</span>
                                    </button>
                                    <button type="button" class="content-nav-btn section-editor-btn" data-section-editor="faq">
                                        <i class="fas fa-question-circle"></i>
                                        <span>FAQ</span>
                                    </button>
                                </div>

                                <div class="section-editor-panels">
                                    <div class="section-editor-panel" id="aboutEditorPanel">
                                        <form id="aboutSectionForm" class="section-editor-form" data-section-name="about">
                                            <div class="form-section">
                                                <h4 class="form-section-title about-title-red">About Content</h4>
                                                <div class="form-group">
                                                    <label for="aboutSectionTitleInput">Section Title</label>
                                                    <input type="text" id="aboutSectionTitleInput" name="section_title" placeholder="About Synergy Graphics Co.">
                                                </div>
                                                <div class="form-group">
                                                    <label for="aboutSectionSubtitleInput">Section Subtitle</label>
                                                    <input type="text" id="aboutSectionSubtitleInput" name="hero_subtitle" placeholder="Leading print innovation since 2024">
                                                </div>
                                                <div class="form-group">
                                                    <label for="aboutLeadTitleInput">Lead Title</label>
                                                    <input type="text" id="aboutLeadTitleInput" name="hero_title" placeholder="Your trusted partner in business growth">
                                                </div>
                                                <div class="form-group">
                                                    <label for="aboutLeadTextInput">Lead Paragraph</label>
                                                    <textarea id="aboutLeadTextInput" name="section_description" placeholder="Write the lead paragraph..."></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="aboutBodyTextInput">Body Paragraph</label>
                                                    <textarea id="aboutBodyTextInput" name="about_text" placeholder="Write additional about details..."></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="aboutDescriptionTagInput">Description Badge</label>
                                                    <input type="text" id="aboutDescriptionTagInput" placeholder="Why clients choose us">
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h4 class="form-section-title about-title-red">About Stats (Editable)</h4>
                                                <div class="about-stats-editor-grid">
                                                    <article class="about-stat-editor-card">
                                                        <div class="about-stat-editor-head">
                                                            <span class="about-stat-chip"><i class="fas fa-chart-line"></i> Stat Card 1</span>
                                                        </div>
                                                        <div class="about-stat-editor-fields">
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatValue1">Value</label>
                                                                <input type="text" id="aboutStatValue1" placeholder="500+">
                                                            </div>
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatLabel1">Label</label>
                                                                <input type="text" id="aboutStatLabel1" placeholder="Happy Clients">
                                                            </div>
                                                        </div>
                                                    </article>

                                                    <article class="about-stat-editor-card">
                                                        <div class="about-stat-editor-head">
                                                            <span class="about-stat-chip"><i class="fas fa-trophy"></i> Stat Card 2</span>
                                                        </div>
                                                        <div class="about-stat-editor-fields">
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatValue2">Value</label>
                                                                <input type="text" id="aboutStatValue2" placeholder="8+">
                                                            </div>
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatLabel2">Label</label>
                                                                <input type="text" id="aboutStatLabel2" placeholder="Years Experience">
                                                            </div>
                                                        </div>
                                                    </article>

                                                    <article class="about-stat-editor-card">
                                                        <div class="about-stat-editor-head">
                                                            <span class="about-stat-chip"><i class="fas fa-users"></i> Stat Card 3</span>
                                                        </div>
                                                        <div class="about-stat-editor-fields">
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatValue3">Value</label>
                                                                <input type="text" id="aboutStatValue3" placeholder="50+">
                                                            </div>
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatLabel3">Label</label>
                                                                <input type="text" id="aboutStatLabel3" placeholder="Team Members">
                                                            </div>
                                                        </div>
                                                    </article>

                                                    <article class="about-stat-editor-card">
                                                        <div class="about-stat-editor-head">
                                                            <span class="about-stat-chip"><i class="fas fa-medal"></i> Stat Card 4</span>
                                                        </div>
                                                        <div class="about-stat-editor-fields">
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatValue4">Value</label>
                                                                <input type="text" id="aboutStatValue4" placeholder="98%">
                                                            </div>
                                                            <div class="form-field-group">
                                                                <label class="field-label" for="aboutStatLabel4">Label</label>
                                                                <input type="text" id="aboutStatLabel4" placeholder="Success Rate">
                                                            </div>
                                                        </div>
                                                    </article>
                                                </div>
                                            </div>

                                            <div class="form-section about-slider-editor-block">
                                                <h4 class="form-section-title about-title-red">Slider Management</h4>
                                                <p class="custom-data-editor-note">Upload multiple images, add optional captions, drag to reorder, and preview the About carousel.</p>

                                                <div class="about-slider-upload-zone" id="aboutSliderUploadZone">
                                                    <i class="fas fa-images"></i>
                                                    <div>
                                                        <strong>Drop images here or click to upload</strong>
                                                        <small>Accepted formats: JPG, PNG, GIF, WebP (max 5MB each)</small>
                                                    </div>
                                                </div>
                                                <input type="file" id="aboutSliderImageInput" class="image-input-hidden" accept="image/*" multiple>

                                                <div class="about-slider-admin-preview" id="aboutSliderAdminPreview"></div>

                                                <div class="about-slider-list-head">
                                                    <span>Slider Images</span>
                                                    <button type="button" class="pagination-btn save-btn" id="saveAboutSliderOrderBtn">
                                                        <i class="fas fa-save"></i> Save Slider Order & Captions
                                                    </button>
                                                </div>
                                                <div id="aboutSliderItemsList" class="about-slider-items-list"></div>
                                            </div>

                                            <div class="content-actions">
                                                <button type="submit" class="pagination-btn save-btn"><i class="fas fa-save"></i> Save About</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="section-editor-panel" id="missionVisionEditorPanel" style="display:none;">
                                        <form id="missionVisionSectionForm" class="section-editor-form" data-section-name="mission-vision">
                                            <div class="form-section">
                                                <h4 class="form-section-title">Section Header</h4>
                                                <div class="form-group">
                                                    <label for="missionVisionSectionTitleInput">Section Title</label>
                                                    <input type="text" id="missionVisionSectionTitleInput" name="section_title" placeholder="Mission and Vision">
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h4 class="form-section-title">Mission Content</h4>
                                                <div class="form-group">
                                                    <label for="missionTitleInput">Mission Title</label>
                                                    <input type="text" id="missionTitleInput" data-custom-field="mission_title" placeholder="Our Mission">
                                                </div>
                                                <div class="form-group">
                                                    <label for="missionTextInput">Mission Description</label>
                                                    <textarea id="missionTextInput" data-custom-field="mission_text" placeholder="Mission statement..."></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="missionPointsInput">Mission Bullet Points (one per line)</label>
                                                    <textarea id="missionPointsInput" data-custom-field="mission_points" placeholder="Point 1&#10;Point 2&#10;Point 3"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h4 class="form-section-title">Vision Content</h4>
                                                <div class="form-group">
                                                    <label for="visionTitleInput">Vision Title</label>
                                                    <input type="text" id="visionTitleInput" data-custom-field="vision_title" placeholder="Our Vision">
                                                </div>
                                                <div class="form-group">
                                                    <label for="visionTextInput">Vision Description</label>
                                                    <textarea id="visionTextInput" data-custom-field="vision_text" placeholder="Vision statement..."></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <label for="visionPointsInput">Vision Bullet Points (one per line)</label>
                                                    <textarea id="visionPointsInput" data-custom-field="vision_points" placeholder="Point 1&#10;Point 2&#10;Point 3"></textarea>
                                                </div>
                                            </div>

                                            <input type="hidden" id="missionVisionCustomDataJson" name="custom_data">
                                            <div class="content-actions">
                                                <button type="submit" class="pagination-btn save-btn"><i class="fas fa-save"></i> Save Mission & Vision</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="section-editor-panel" id="testimonialsEditorPanel" style="display:none;">
                                        <form id="testimonialsSectionForm" class="section-editor-form" data-section-name="testimonials">
                                            <div class="form-section">
                                                <h4 class="form-section-title">Testimonials Header</h4>
                                                <div class="form-group">
                                                    <label for="testimonialsSectionTitleInput">Section Title</label>
                                                    <input type="text" id="testimonialsSectionTitleInput" name="section_title" placeholder="What They Think About Us">
                                                </div>
                                                <div class="form-group">
                                                    <label for="testimonialsSectionSubtitleInput">Section Subtitle</label>
                                                    <input type="text" id="testimonialsSectionSubtitleInput" name="hero_subtitle" placeholder="What our clients say">
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h4 class="form-section-title">Testimonial Entries</h4>
                                                <div id="customTestimonialsList" class="custom-data-list"></div>
                                                <button type="button" class="custom-data-add-btn" id="addTestimonialRowBtn">+ Add Testimonial</button>
                                            </div>

                                            <input type="hidden" id="testimonialsCustomDataJson" name="custom_data">
                                            <div class="content-actions">
                                                <button type="submit" class="pagination-btn save-btn"><i class="fas fa-save"></i> Save Testimonials</button>
                                            </div>
                                        </form>
                                    </div>

                                    <div class="section-editor-panel" id="faqEditorPanel" style="display:none;">
                                        <form id="faqSectionForm" class="section-editor-form" data-section-name="faq">
                                            <div class="form-section">
                                                <h4 class="form-section-title">FAQ Header</h4>
                                                <div class="form-group">
                                                    <label for="faqSectionTitleInput">Section Title</label>
                                                    <input type="text" id="faqSectionTitleInput" name="section_title" placeholder="Frequently Asked Questions">
                                                </div>
                                                <div class="form-group">
                                                    <label for="faqSectionSubtitleInput">Section Subtitle</label>
                                                    <input type="text" id="faqSectionSubtitleInput" name="hero_subtitle" placeholder="Answers to common concerns">
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h4 class="form-section-title">FAQ Entries</h4>
                                                <div id="customFaqList" class="custom-data-list"></div>
                                                <button type="button" class="custom-data-add-btn" id="addFaqRowBtn">+ Add FAQ</button>
                                            </div>

                                            <input type="hidden" id="faqCustomDataJson" name="custom_data">
                                            <div class="content-actions">
                                                <button type="submit" class="pagination-btn save-btn"><i class="fas fa-save"></i> Save FAQ</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Video Tab -->
                        <div class="content-section-panel" id="videoPanel" style="display: none;">
                            <div class="content-card premium-card">
                                <div class="card-header">
                                    <h3><i class="fas fa-film"></i> Homepage Video</h3>
                                    <p class="card-subtitle">Change the video shown in the scroll-triggered hero section</p>
                                </div>

                                <form id="videoSectionForm">
                                    <div class="form-section">
                                        <h4 class="form-section-title">Video Source</h4>
                                        <div class="form-group">
                                            <label for="homepageVideoFileInput">Upload Video File</label>
                                            <input type="file" id="homepageVideoFileInput" accept="video/*,.mp4,.webm,.ogg,.mov,.avi,.mkv,.m4v,.3gp,.wmv,.mpg,.mpeg">
                                            <p id="homepageVideoCurrentFile" class="custom-data-editor-note" style="margin-top:10px;">No video uploaded yet.</p>
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <h4 class="form-section-title">Preview</h4>
                                        <div class="video-admin-preview">
                                            <p class="custom-data-editor-note">Upload a video file and it will be saved and used on the homepage automatically.</p>
                                        </div>
                                    </div>

                                    <div class="content-actions">
                                        <span class="custom-data-editor-note">Uploading the file saves it automatically.</span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Product and Services Tab -->
                        <div class="content-section-panel" id="productServicesPanel" style="display: none;">
                            <div class="content-card premium-card">
                                <div class="card-header">
                                    <h3><i class="fas fa-th-large"></i> Product and Services Modal Content</h3>
                                    <p class="card-subtitle">Edit the list shown in the "Our Product and Services" popup cards</p>
                                </div>

                                <form id="productServicesModalForm">
                                    <div class="form-section">
                                        <h4 class="form-section-title">Modal Header</h4>
                                        <div class="form-group">
                                            <label for="productServicesModalTitleInput">Modal Title</label>
                                            <input type="text" id="productServicesModalTitleInput" placeholder="Our Product and Services">
                                        </div>
                                        <div class="form-group">
                                            <label for="productServicesModalActionLabelInput">Card Button Label</label>
                                            <input type="text" id="productServicesModalActionLabelInput" placeholder="View Details">
                                        </div>
                                    </div>

                                    <div class="form-section">
                                        <h4 class="form-section-title">Card Items</h4>
                                        <div class="product-services-cards-toolbar">
                                            <p class="helper">Each card has its own name and description.</p>
                                        </div>
                                        <div id="productServicesCardsList" class="product-services-cards-list"></div>
                                    </div>

                                    <div class="content-actions">
                                        <button type="button" class="pagination-btn" id="addProductServicesCardBtn"><i class="fas fa-plus"></i> Add Card</button>
                                        <button type="submit" class="pagination-btn save-btn"><i class="fas fa-save"></i> Save Product and Services</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Services Tab -->
                        <div class="content-section-panel" id="servicesPanel" style="display: none;">
                            <div class="content-card premium-card">
                                <div class="card-header">
                                    <h3><i class="fas fa-print"></i> Printing Services Template</h3>
                                    <p class="card-subtitle">Manage and customize your printing service cards</p>
                                </div>
                                <p class="template-editor-hint">
                                    <i class="fas fa-lightbulb"></i> 
                                    Edit cards exactly as they appear on your website. Click to edit, drag to reorder, and drop images to upload.
                                </p>

                                <div class="service-template-editor-solo">
                                    <div class="service-template-shell-full">
                                        <div class="service-template-header">
                                            <h2>Our Printing Services</h2>
                                            <span></span>
                                        </div>

                                        <div id="serviceTemplateTabs" class="service-template-tabs"></div>

                                        <div class="service-template-toolbar">
                                            <button type="button" id="addServiceTemplateItemBtn" class="template-btn primary">
                                                <i class="fas fa-plus"></i> Add Card
                                            </button>
                                            <button type="button" id="saveServiceOrderBtn" class="template-btn" disabled>
                                                <i class="fas fa-check"></i> Save Card Order
                                            </button>
                                        </div>

                                        <div id="serviceTemplateGrid" class="service-template-grid"></div>
                                    </div>
                                </div>

                                <!-- Service Template Modal -->
                                <div id="serviceTemplateModal" class="service-template-modal" style="display: none;">
                                    <div class="service-template-modal-backdrop"></div>
                                    <div class="service-template-modal-content">
                                        <div class="service-template-modal-header">
                                            <h3><i class="fas fa-sliders-h"></i> Card Editor</h3>
                                            <button type="button" id="closeServiceTemplateModal" class="modal-close-btn" aria-label="Close">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <div class="service-template-modal-body">
                                        <h4><i class="fas fa-sliders-h"></i> Card Editor</h4>
                                        <form id="serviceTemplateForm">
                                            <input type="hidden" id="templateItemId" value="">

                                            <div class="form-section">
                                                <h5 class="form-section-title">Basic Info</h5>
                                                <div class="form-group">
                                                    <label for="templateTabKey">Segment</label>
                                                    <select id="templateTabKey" name="tab_key" required>
                                                        <option value="stickers">🏷️ Stickers</option>
                                                        <option value="pms">🎨 PMS</option>
                                                        <option value="photopaper">📸 Photopaper & Blacklit</option>
                                                        <option value="tarpaulin">🖼️ Tarpaulin</option>
                                                        <option value="blockout">⬛ Blockout</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="templateItemName">Card Label</label>
                                                    <input type="text" id="templateItemName" name="item_name" required placeholder="e.g., Premium Stickers">
                                                </div>

                                                <div class="form-group">
                                                    <label for="templateItemVariant">Sub Label / Variant</label>
                                                    <input type="text" id="templateItemVariant" name="item_variant" placeholder="e.g., High Gloss">
                                                </div>

                                                <div class="form-group">
                                                    <label for="templateItemOrder">Display Order</label>
                                                    <input type="number" id="templateItemOrder" name="display_order" min="0" value="0">
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h5 class="form-section-title">Details</h5>
                                                <div class="form-group">
                                                    <label for="templateItemDescription">Description</label>
                                                    <textarea id="templateItemDescription" name="item_description" placeholder="Write a detailed description..."></textarea>
                                                </div>

                                                <div class="form-group">
                                                    <label for="templateItemFeatures">Features (one per line)</label>
                                                    <textarea id="templateItemFeatures" name="item_features" placeholder="Premium Quality&#10;Fast Turnaround&#10;Competitive Pricing"></textarea>
                                                </div>
                                            </div>

                                            <div class="form-section">
                                                <h5 class="form-section-title">Images</h5>
                                                <label>Main Image</label>
                                                <div class="upload-dropzone" data-dropzone-for="templateImagePath" data-file-input="templateImageFile" data-preview-id="templateImagePreview">
                                                    <img id="templateImagePreview" alt="Main preview" style="display:none;">
                                                    <span class="dropzone-text"><i class="fas fa-cloud-upload-alt"></i> Drop image or click to upload</span>
                                                </div>
                                                <input class="image-input-hidden" type="file" id="templateImageFile" accept="image/*">
                                                <input type="hidden" id="templateImagePath" name="item_image">

                                                <label style="margin-top: 15px;">Gallery Image 2</label>
                                                <div class="upload-dropzone" data-dropzone-for="templateImagePath2" data-file-input="templateImageFile2" data-preview-id="templateImagePreview2">
                                                    <img id="templateImagePreview2" alt="Gallery preview 2" style="display:none;">
                                                    <span class="dropzone-text"><i class="fas fa-cloud-upload-alt"></i> Drop image or click to upload</span>
                                                </div>
                                                <input class="image-input-hidden" type="file" id="templateImageFile2" accept="image/*">
                                                <input type="hidden" id="templateImagePath2" name="item_image_2">

                                                <label style="margin-top: 15px;">Gallery Image 3</label>
                                                <div class="upload-dropzone" data-dropzone-for="templateImagePath3" data-file-input="templateImageFile3" data-preview-id="templateImagePreview3">
                                                    <img id="templateImagePreview3" alt="Gallery preview 3" style="display:none;">
                                                    <span class="dropzone-text"><i class="fas fa-cloud-upload-alt"></i> Drop image or click to upload</span>
                                                </div>
                                                <input class="image-input-hidden" type="file" id="templateImageFile3" accept="image/*">
                                                <input type="hidden" id="templateImagePath3" name="item_image_3">
                                            </div>

                                            <div class="template-actions">
                                                <button type="submit" class="template-btn primary">
                                                    <i class="fas fa-save"></i> Save Card
                                                </button>
                                                <button type="button" id="templateDeleteBtn" class="template-btn danger" disabled>
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="managedServiceItemsGrid" class="managed-products-grid" style="display:none;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content: Settings -->
                    <div class="tab-content" id="settingsTab">
                        <h2 class="settings-title">Account Settings</h2>

                        <div class="settings-panel">
                        <div class="settings-grid">
                            <!-- Change Username Form -->
                            <div class="settings-card">
                                <div class="settings-card-header">
                                    <i class="fas fa-user"></i>
                                    <h3>Change Username</h3>
                                </div>
                                <form id="changeUsernameForm" class="settings-form">
                                    <div class="settings-field">
                                        <label>Current Username</label>
                                        <input type="text" id="currentUsername" readonly>
                                    </div>
                                    <div class="settings-field">
                                        <label>New Username</label>
                                        <input type="text" id="newUsername" required>
                                    </div>
                                    <div class="settings-field">
                                        <label>Current Password</label>
                                        <div class="settings-password-wrap">
                                            <input type="password" id="usernameCurrentPassword" required>
                                            <button type="button" class="settings-password-toggle" data-target="usernameCurrentPassword" aria-label="Show password" title="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" onclick="updateAdminUsername()" class="settings-submit-btn">
                                        Update Username
                                    </button>
                                    <div id="usernameMessage" class="settings-message"></div>
                                </form>
                            </div>

                            <!-- Change Email Form -->
                            <div class="settings-card">
                                <div class="settings-card-header">
                                    <i class="fas fa-envelope"></i>
                                    <h3>Change Email</h3>
                                </div>
                                <form id="changeEmailForm" class="settings-form">
                                    <div class="settings-field">
                                        <label>Current Email</label>
                                        <input type="email" id="currentEmail" readonly>
                                    </div>
                                    <div class="settings-field">
                                        <label>New Email</label>
                                        <input type="email" id="newEmail" required>
                                    </div>
                                    <button type="button" onclick="updateAdminEmail()" class="settings-submit-btn">
                                        Update Email
                                    </button>
                                    <div id="emailMessage" class="settings-message"></div>
                                </form>
                            </div>

                            <!-- Change Password Form -->
                            <div class="settings-card">
                                <div class="settings-card-header">
                                    <i class="fas fa-lock"></i>
                                    <h3>Change Password</h3>
                                </div>
                                <form id="changePasswordForm" class="settings-form">
                                    <div class="settings-field">
                                        <label>Current Password</label>
                                        <div class="settings-password-wrap">
                                            <input type="password" id="currentPassword" required>
                                            <button type="button" class="settings-password-toggle" data-target="currentPassword" aria-label="Show password" title="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="settings-field">
                                        <label>New Password</label>
                                        <div class="settings-password-wrap">
                                            <input type="password" id="newPassword" required>
                                            <button type="button" class="settings-password-toggle" data-target="newPassword" aria-label="Show password" title="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="settings-field">
                                        <label>Confirm Password</label>
                                        <div class="settings-password-wrap">
                                            <input type="password" id="confirmPassword" required>
                                            <button type="button" class="settings-password-toggle" data-target="confirmPassword" aria-label="Show password" title="Show password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <span id="confirmPasswordHint" class="settings-confirm-hint" aria-live="polite"></span>
                                    </div>
                                    <button type="button" onclick="updateAdminPassword()" class="settings-submit-btn">
                                        Update Password
                                    </button>
                                    <div id="passwordMessage" class="settings-message"></div>
                                </form>
                            </div>
                        </div>
                        </div>
                    </div>
    </div>

    <!-- Reusable Action Modal -->
    <div id="adminActionModal" class="admin-action-modal" aria-hidden="true">
        <div class="admin-action-modal-backdrop" data-action-modal-close></div>
        <div class="admin-action-modal-panel" role="dialog" aria-modal="true" aria-labelledby="adminActionModalTitle">
            <div class="admin-action-modal-header">
                <span id="adminActionModalIcon" class="admin-action-modal-icon danger"><i class="fas fa-trash"></i></span>
                <h3 id="adminActionModalTitle" class="admin-action-modal-title">Confirm Action</h3>
            </div>
            <div id="adminActionModalBody" class="admin-action-modal-body">Are you sure?</div>
            <div class="admin-action-modal-footer">
                <button type="button" id="adminActionModalCancel" class="action-modal-btn">Cancel</button>
                <button type="button" id="adminActionModalConfirm" class="action-modal-btn confirm-danger">Confirm</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function openContentManagerPanel(targetId, tabName, sourceBtn = null) {
            const tabsWrap = document.getElementById('contentManagerTopTabs');
            if (!tabsWrap) return;

            tabsWrap.querySelectorAll('.content-nav-btn[data-tab]').forEach(b => b.classList.remove('active'));
            if (sourceBtn) {
                sourceBtn.classList.add('active');
            } else {
                const fallbackBtn = tabsWrap.querySelector(`.content-nav-btn[data-target="${targetId}"]`) || tabsWrap.querySelector('.content-nav-btn[data-tab="sections"]');
                if (fallbackBtn) fallbackBtn.classList.add('active');
            }

            document.querySelectorAll('.content-section-panel').forEach(panel => {
                panel.style.display = 'none';
            });

            const targetPanel = document.getElementById(targetId);
            if (!targetPanel) {
                const fallbackPanel = document.getElementById('sectionsPanel');
                if (fallbackPanel) fallbackPanel.style.display = 'block';
                showContentFeedback('Unable to open that tab right now. Please refresh and try again.', true);
                return;
            }

            targetPanel.style.display = 'block';
            targetPanel.classList.add('is-visible');
            targetPanel.querySelectorAll('.scroll-reveal-target, .premium-card, .content-card').forEach(el => {
                el.classList.add('is-visible');
            });

            if (tabName === 'products') {
                loadManagedProducts();
            } else if (tabName === 'video') {
                loadVideoEditor();
            } else if (tabName === 'productServices') {
                loadProductServicesEditor();
            } else if (tabName === 'services') {
                loadManagedServiceItems();
            }
        }

        function syncContentManagerPanels() {
            const contentTab = document.getElementById('contentTab');
            if (!contentTab || !contentTab.classList.contains('active')) return;

            const tabsWrap = document.getElementById('contentManagerTopTabs');
            if (!tabsWrap) return;

            const activeBtn = tabsWrap.querySelector('.content-nav-btn.active[data-tab]')
                || tabsWrap.querySelector('.content-nav-btn[data-tab="sections"]');
            if (!activeBtn) return;

            const targetId = activeBtn.getAttribute('data-target') || 'sectionsPanel';
            const targetPanel = document.getElementById(targetId);
            if (!targetPanel) return;

            document.querySelectorAll('.content-section-panel').forEach(panel => {
                panel.style.display = panel.id === targetId ? 'block' : 'none';
            });

            targetPanel.classList.add('is-visible');
            targetPanel.querySelectorAll('.scroll-reveal-target, .premium-card, .content-card').forEach(el => {
                el.classList.add('is-visible');
            });
        }

        // Content Management Tab Navigation
        document.querySelectorAll('#contentManagerTopTabs .content-nav-btn[data-tab]').forEach(btn => {
            btn.addEventListener('click', function() {
                const tabName = this.dataset.tab;
                const targetId = this.dataset.target || (tabName + 'Panel');
                openContentManagerPanel(targetId, tabName, this);
            });
        });

        setInterval(syncContentManagerPanels, 600);

        // Check authentication
        const adminSession = localStorage.getItem('adminSession') || sessionStorage.getItem('adminSession');
        if (!adminSession) {
            window.location.href = 'admin-login.html';
        }

        let actionModalResolve = null;

        function openActionModal({ title, message, variant = 'danger', confirmText = 'Confirm', cancelText = 'Cancel', showCancel = true }) {
            const modal = document.getElementById('adminActionModal');
            const titleEl = document.getElementById('adminActionModalTitle');
            const bodyEl = document.getElementById('adminActionModalBody');
            const iconEl = document.getElementById('adminActionModalIcon');
            const confirmBtn = document.getElementById('adminActionModalConfirm');
            const cancelBtn = document.getElementById('adminActionModalCancel');

            if (!modal || !titleEl || !bodyEl || !iconEl || !confirmBtn || !cancelBtn) {
                return Promise.resolve(false);
            }

            const iconMap = {
                danger: 'fa-trash',
                success: 'fa-check-circle',
                error: 'fa-triangle-exclamation'
            };

            titleEl.textContent = title || 'Confirm Action';
            bodyEl.textContent = message || 'Are you sure you want to continue?';
            iconEl.className = `admin-action-modal-icon ${variant}`;
            iconEl.innerHTML = `<i class="fas ${iconMap[variant] || 'fa-circle-info'}"></i>`;

            confirmBtn.textContent = confirmText;
            confirmBtn.className = `action-modal-btn ${variant === 'danger' ? 'confirm-danger' : 'confirm-success'}`;
            cancelBtn.textContent = cancelText;
            cancelBtn.style.display = showCancel ? 'inline-flex' : 'none';

            modal.classList.add('is-visible');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';

            return new Promise(resolve => {
                actionModalResolve = resolve;
            });
        }

        function closeActionModal(result = false) {
            const modal = document.getElementById('adminActionModal');
            if (!modal) return;

            modal.classList.remove('is-visible');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            if (actionModalResolve) {
                actionModalResolve(result);
                actionModalResolve = null;
            }
        }

        function showActionStatusModal(message, isError = false) {
            openActionModal({
                title: isError ? 'Action Failed' : 'Action Completed',
                message,
                variant: isError ? 'error' : 'success',
                confirmText: 'OK',
                cancelText: 'Cancel',
                showCancel: false
            });
        }

        document.getElementById('adminActionModalConfirm')?.addEventListener('click', () => closeActionModal(true));
        document.getElementById('adminActionModalCancel')?.addEventListener('click', () => closeActionModal(false));
        document.querySelector('[data-action-modal-close]')?.addEventListener('click', () => closeActionModal(false));
        document.addEventListener('keydown', e => {
            const modal = document.getElementById('adminActionModal');
            if (!modal || !modal.classList.contains('is-visible')) return;
            if (e.key === 'Escape') closeActionModal(false);
        });

        // Logout functionality
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', async function() {
                const confirmed = await openActionModal({
                    title: 'Confirm Logout',
                    message: 'Are you sure you want to logout?',
                    variant: 'danger',
                    confirmText: 'Logout',
                    cancelText: 'Stay'
                });
                if (confirmed) {
                    localStorage.removeItem('adminSession');
                    sessionStorage.removeItem('adminSession');
                    window.location.href = 'admin-login.html';
                }
            });
        }

        // Sidebar toggle functionality
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const isMobile = window.innerWidth <= 768;
                
                if (isMobile) {
                    sidebar.classList.toggle('mobile-open');
                } else {
                    sidebar.classList.toggle('collapsed');
                }
            });
        }

        // Chart instances
        let quotesMonthlyChart;
        let contactsMonthlyChart;
        let quotesStatusChart;
        let contactsStatusChart;
        let combinedInflowChart;
        let topServicesChart;
        const dashboardState = {
            quotes: [],
            contacts: [],
            activityFilter: 'all',
            globalChartFilter: {
                month: 'all',
                startDate: '',
                endDate: ''
            }
        };

        const chartExportFilePrefix = 'synergy-dashboard';

        function setDashboardSyncStatus(label) {
            const statusEl = document.getElementById('dashboardLastSync');
            if (statusEl) {
                statusEl.textContent = label;
            }
        }

        function applyActivityFilter(filter) {
            dashboardState.activityFilter = filter;
            document.querySelectorAll('[data-activity-filter]').forEach(btn => {
                btn.classList.toggle('active', btn.getAttribute('data-activity-filter') === filter);
            });
            updateRecentActivity(dashboardState.quotes, dashboardState.contacts);
        }

        function initDashboardToolbar() {
            const refreshBtn = document.getElementById('dashboardRefreshBtn');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', () => {
                    refreshBtn.disabled = true;
                    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
                    loadData().finally(() => {
                        refreshBtn.disabled = false;
                        refreshBtn.innerHTML = '<i class="fas fa-rotate"></i> Refresh Dashboard';
                    });
                });
            }

            document.querySelectorAll('[data-activity-filter]').forEach(btn => {
                btn.addEventListener('click', () => {
                    applyActivityFilter(btn.getAttribute('data-activity-filter') || 'all');
                });
            });
        }

        function initScrollRevealAnimations() {
            const revealSelector = '.stat-card, .card-surface, .chart-card, .admin-tabs, .premium-card';
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const markVisible = root => {
                root.querySelectorAll(revealSelector).forEach(el => {
                    el.classList.add('is-visible');
                });
            };

            if (prefersReducedMotion) {
                markVisible(document);
                return;
            }

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, {
                threshold: 0.15,
                rootMargin: '0px 0px -8% 0px'
            });

            const registerTargets = root => {
                const targets = root.querySelectorAll(revealSelector);
                targets.forEach((el, index) => {
                    if (el.dataset.revealBound === 'true') return;
                    el.dataset.revealBound = 'true';
                    el.classList.add('scroll-reveal-target');
                    el.style.setProperty('--reveal-delay', String(index % 6));
                    observer.observe(el);
                });
            };

            registerTargets(document);

            const contentRoot = document.querySelector('.admin-content');
            if (contentRoot) {
                const mutationObserver = new MutationObserver(mutations => {
                    mutations.forEach(mutation => {
                        mutation.addedNodes.forEach(node => {
                            if (!(node instanceof HTMLElement)) return;
                            if (node.matches && node.matches(revealSelector)) {
                                registerTargets(node.parentElement || document);
                            } else {
                                registerTargets(node);
                            }
                        });
                    });
                });

                mutationObserver.observe(contentRoot, {
                    childList: true,
                    subtree: true
                });
            }
        }

        // Helper function to get admin session
        function getAdminSession() {
            let sessionStr = localStorage.getItem('adminSession');
            if (!sessionStr) {
                sessionStr = sessionStorage.getItem('adminSession');
            }
            if (sessionStr) {
                try {
                    const session = JSON.parse(sessionStr);
                    console.log('✓ Admin session found:', session);
                    return session;
                } catch (e) {
                    console.error('Failed to parse session:', e);
                }
            }
            console.warn('⚠ No admin session found in localStorage or sessionStorage');
            console.log('localStorage keys:', Object.keys(localStorage));
            console.log('sessionStorage keys:', Object.keys(sessionStorage));
            return null;
        }

        // Update Admin Email
        function updateAdminEmail() {
            const newEmail = document.getElementById('newEmail').value.trim();
            const emailMessage = document.getElementById('emailMessage');
            
            if (!newEmail) {
                emailMessage.textContent = 'Please enter a new email address';
                emailMessage.style.background = '#fee2e2';
                emailMessage.style.color = '#991b1b';
                emailMessage.style.display = 'block';
                return;
            }
            
            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(newEmail)) {
                emailMessage.textContent = 'Please enter a valid email address';
                emailMessage.style.background = '#fee2e2';
                emailMessage.style.color = '#991b1b';
                emailMessage.style.display = 'block';
                return;
            }
            
            console.log('📧 Attempting to update email...');
            const session = getAdminSession();
            console.log('Session retrieved:', session);
            
            if (!session || !session.admin_id) {
                console.error('❌ No session or admin_id found');
                emailMessage.textContent = 'Session error. Please login again.';
                emailMessage.style.background = '#fee2e2';
                emailMessage.style.color = '#991b1b';
                emailMessage.style.display = 'block';
                return;
            }
            
            console.log('✓ Admin ID found:', session.admin_id);
            const adminId = session.admin_id;
            const username = session.username;
            
            if (!adminId && !username) {
                emailMessage.textContent = 'Session error. Please login again.';
                emailMessage.style.background = '#fee2e2';
                emailMessage.style.color = '#991b1b';
                emailMessage.style.display = 'block';
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'update-email');
            formData.append('admin_id', adminId || '');
            formData.append('username', username || '');
            formData.append('email', newEmail);
            
            fetch('../src/handlers/admin-auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update session storage with new email
                    const session = getAdminSession();
                    if (session) {
                        session.email = newEmail;
                        if (localStorage.getItem('adminSession')) {
                            localStorage.setItem('adminSession', JSON.stringify(session));
                        } else {
                            sessionStorage.setItem('adminSession', JSON.stringify(session));
                        }
                    }

                    emailMessage.style.display = 'none';
                    document.getElementById('currentEmail').value = newEmail;
                    document.getElementById('newEmail').value = '';
                    showActionStatusModal('Email updated successfully!');
                } else {
                    emailMessage.textContent = data.message || 'Failed to update email';
                    emailMessage.style.background = '#fee2e2';
                    emailMessage.style.color = '#991b1b';
                    emailMessage.style.display = 'block';
                }
            })
            .catch(error => {
                emailMessage.textContent = 'Error: ' + error.message;
                emailMessage.style.background = '#fee2e2';
                emailMessage.style.color = '#991b1b';
                emailMessage.style.display = 'block';
            });
        }

        // Update Admin Password
        function updateAdminPassword() {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const passwordMessage = document.getElementById('passwordMessage');
            
            if (!currentPassword || !newPassword || !confirmPassword) {
                passwordMessage.textContent = 'All fields are required';
                passwordMessage.style.background = '#fee2e2';
                passwordMessage.style.color = '#991b1b';
                passwordMessage.style.display = 'block';
                return;
            }
            
            if (newPassword.length < 6) {
                passwordMessage.textContent = 'New password must be at least 6 characters';
                passwordMessage.style.background = '#fee2e2';
                passwordMessage.style.color = '#991b1b';
                passwordMessage.style.display = 'block';
                return;
            }
            
            if (newPassword !== confirmPassword) {
                passwordMessage.textContent = 'New passwords do not match';
                passwordMessage.style.background = '#fee2e2';
                passwordMessage.style.color = '#991b1b';
                passwordMessage.style.display = 'block';
                return;
            }
            
            const session = getAdminSession();
            if (!session || (!session.admin_id && !session.username)) {
                passwordMessage.textContent = 'Session error. Please login again.';
                passwordMessage.style.background = '#fee2e2';
                passwordMessage.style.color = '#991b1b';
                passwordMessage.style.display = 'block';
                return;
            }
            
            const adminId = session.admin_id;
            const username = session.username;
            
            const formData = new FormData();
            formData.append('action', 'update-password');
            formData.append('admin_id', adminId || '');
            formData.append('username', username || '');
            formData.append('current_password', currentPassword);
            formData.append('new_password', newPassword);
            formData.append('confirm_password', confirmPassword);
            
            fetch('../src/handlers/admin-auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    passwordMessage.style.display = 'none';
                    document.getElementById('currentPassword').value = '';
                    document.getElementById('newPassword').value = '';
                    document.getElementById('confirmPassword').value = '';
                    showActionStatusModal('Password updated successfully!');
                } else {
                    passwordMessage.textContent = data.message || 'Failed to update password';
                    passwordMessage.style.background = '#fee2e2';
                    passwordMessage.style.color = '#991b1b';
                    passwordMessage.style.display = 'block';
                }
            })
            .catch(error => {
                passwordMessage.textContent = 'Error: ' + error.message;
                passwordMessage.style.background = '#fee2e2';
                passwordMessage.style.color = '#991b1b';
                passwordMessage.style.display = 'block';
            });
        }

        // Update Admin Username
        function updateAdminUsername() {
            const newUsername = document.getElementById('newUsername').value.trim();
            const currentPassword = document.getElementById('usernameCurrentPassword').value;
            const usernameMessage = document.getElementById('usernameMessage');
            
            if (!newUsername || !currentPassword) {
                usernameMessage.textContent = 'Please enter both new username and current password';
                usernameMessage.style.background = '#fee2e2';
                usernameMessage.style.color = '#991b1b';
                usernameMessage.style.display = 'block';
                return;
            }
            
            // Validate username format
            if (newUsername.length < 3) {
                usernameMessage.textContent = 'Username must be at least 3 characters';
                usernameMessage.style.background = '#fee2e2';
                usernameMessage.style.color = '#991b1b';
                usernameMessage.style.display = 'block';
                return;
            }
            
            if (!/^[a-zA-Z0-9_-]+$/.test(newUsername)) {
                usernameMessage.textContent = 'Username can only contain letters, numbers, underscores, and hyphens';
                usernameMessage.style.background = '#fee2e2';
                usernameMessage.style.color = '#991b1b';
                usernameMessage.style.display = 'block';
                return;
            }
            
            const session = getAdminSession();
            if (!session || (!session.admin_id && !session.username)) {
                usernameMessage.textContent = 'Session error. Please login again.';
                usernameMessage.style.background = '#fee2e2';
                usernameMessage.style.color = '#991b1b';
                usernameMessage.style.display = 'block';
                return;
            }
            
            const adminId = session.admin_id;
            const username = session.username;
            
            const formData = new FormData();
            formData.append('action', 'update-username');
            formData.append('admin_id', adminId || '');
            formData.append('username', username || '');
            formData.append('new_username', newUsername);
            formData.append('current_password', currentPassword);
            
            fetch('../src/handlers/admin-auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    usernameMessage.style.display = 'none';
                    document.getElementById('newUsername').value = '';
                    document.getElementById('usernameCurrentPassword').value = '';

                    openActionModal({
                        title: 'Username Updated',
                        message: 'Username updated successfully. Please login again with your new username.',
                        variant: 'success',
                        confirmText: 'Login Again',
                        cancelText: 'Cancel',
                        showCancel: false
                    }).then(() => {
                        localStorage.removeItem('adminSession');
                        sessionStorage.removeItem('adminSession');
                        window.location.href = 'admin-login.html';
                    });
                } else {
                    usernameMessage.textContent = data.message || 'Failed to update username';
                    usernameMessage.style.background = '#fee2e2';
                    usernameMessage.style.color = '#991b1b';
                    usernameMessage.style.display = 'block';
                }
            })
            .catch(error => {
                usernameMessage.textContent = 'Error: ' + error.message;
                usernameMessage.style.background = '#fee2e2';
                usernameMessage.style.color = '#991b1b';
                usernameMessage.style.display = 'block';
            });
        }

        // Load admin email on page load
        function loadAdminSettings() {
            try {
                const currentEmailInput = document.getElementById('currentEmail');
                const currentUsernameInput = document.getElementById('currentUsername');
                
                if (!currentEmailInput && !currentUsernameInput) {
                    console.warn('Settings input elements not found');
                    return;
                }
                
                const session = getAdminSession();
                if (session) {
                    if (session.email && currentEmailInput) {
                        console.log('✓ Loading admin email:', session.email);
                        currentEmailInput.value = session.email;
                    }
                    if (session.username && currentUsernameInput) {
                        console.log('✓ Loading admin username:', session.username);
                        currentUsernameInput.value = session.username;
                    }
                } else {
                    console.warn('No session data found');
                }
            } catch (error) {
                console.error('Error in loadAdminSettings:', error);
            }
        }

        // Load data from database via PHP backend API
        function loadData() {
            // Fetch data from PHP backend API
            return fetch('../src/admin/admin-dashboard.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        dashboardState.quotes = Array.isArray(data.quotes) ? data.quotes : [];
                        dashboardState.contacts = Array.isArray(data.contacts) ? data.contacts : [];

                        // Update stats
                        document.getElementById('totalQuotes').textContent = data.quoteCount;
                        document.getElementById('totalMessages').textContent = data.contactCount;

                        updateDashboardSummaries(dashboardState.quotes, dashboardState.contacts);
                        updateCharts(dashboardState.quotes, dashboardState.contacts);
                        setDashboardSyncStatus(`Last sync: ${new Date().toLocaleString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })}`);

                        // Display tables
                        displayQuotesTable(dashboardState.quotes);
                        displayContactsTable(dashboardState.contacts);
                    } else {
                        setDashboardSyncStatus('Last sync failed. Please refresh.');
                    }
                })
                .catch(error => {
                    // Error loading data - suppress console output
                    setDashboardSyncStatus('Connection issue. Retry in a moment.');
                });
        }

        function updateDashboardSummaries(quotes, contacts) {
            const pendingQuotes = quotes.filter(q => (q.status || '').toLowerCase() !== 'completed').length;
            const completedQuotes = quotes.filter(q => (q.status || '').toLowerCase() === 'completed').length;
            const pendingContacts = contacts.filter(c => (c.status || '').toLowerCase() !== 'replied').length;
            const completedContacts = contacts.filter(c => (c.status || '').toLowerCase() === 'replied').length;
            const totalPending = pendingQuotes + pendingContacts;
            const topService = getTopRequestedService(quotes);

            document.getElementById('pendingItems').textContent = totalPending;

            const completedItemsEl = document.getElementById('completedItems');
            if (completedItemsEl) {
                completedItemsEl.textContent = completedQuotes + completedContacts;
            }

            const topServiceEl = document.getElementById('topServiceRequested');
            const topServiceCountEl = document.getElementById('topServiceCount');
            if (topServiceEl) {
                topServiceEl.textContent = topService.name;
            }
            if (topServiceCountEl) {
                topServiceCountEl.textContent = topService.count > 0
                    ? `${topService.count} request${topService.count === 1 ? '' : 's'}`
                    : 'No requests yet';
            }

            const notificationEl = document.getElementById('notificationCount');
            if (notificationEl) {
                notificationEl.textContent = totalPending > 99 ? '99+' : String(totalPending);
                notificationEl.style.display = totalPending > 0 ? 'flex' : 'none';
            }

            updateUrgentAlerts(pendingQuotes, pendingContacts, totalPending);
            updateRecentActivity(quotes, contacts);
        }

        function prettifyServiceName(value) {
            if (!value) return 'Unknown';
            return String(value)
                .replace(/[_-]+/g, ' ')
                .replace(/\s+/g, ' ')
                .trim()
                .replace(/\b\w/g, char => char.toUpperCase());
        }

        function isDashboardExcludedService(serviceName) {
            const normalized = String(serviceName || '')
                .trim()
                .toLowerCase()
                .replace(/\s+/g, ' ');
            return normalized === 'laminating services' || normalized === 'laminating';
        }

        function getTopRequestedService(quotes) {
            const counter = new Map();

            (quotes || []).forEach(quote => {
                const rawService = quote.service_type || quote.service || quote.product || 'Unknown';
                const serviceName = prettifyServiceName(rawService);
                if (isDashboardExcludedService(serviceName)) {
                    return;
                }
                counter.set(serviceName, (counter.get(serviceName) || 0) + 1);
            });

            let topName = 'None';
            let topCount = 0;
            counter.forEach((count, name) => {
                if (count > topCount) {
                    topCount = count;
                    topName = name;
                }
            });

            return { name: topName, count: topCount };
        }

        function updateRecentActivity(quotes, contacts) {
            const list = document.getElementById('recentActivityList');
            if (!list) return;

            const parseDashboardDate = (rawValue, rawTs) => {
                const tsNumber = Number(rawTs);
                if (Number.isFinite(tsNumber) && tsNumber > 0) {
                    return new Date(tsNumber * 1000);
                }

                if (!rawValue) return null;
                const value = String(rawValue).trim();
                if (!value) return null;

                const mysqlLike = value.match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})(?::(\d{2}))?$/);
                if (mysqlLike) {
                    const [, year, month, day, hour, minute, second = '00'] = mysqlLike;
                    return new Date(
                        Number(year),
                        Number(month) - 1,
                        Number(day),
                        Number(hour),
                        Number(minute),
                        Number(second)
                    );
                }

                const parsed = new Date(value);
                return Number.isNaN(parsed.getTime()) ? null : parsed;
            };

            const formatRelativeTime = date => {
                if (!date || Number.isNaN(date.getTime())) return 'Unknown time';

                const diffMs = Date.now() - date.getTime();
                if (!Number.isFinite(diffMs)) {
                    return date.toLocaleString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }

                if (diffMs < 0) {
                    return date.toLocaleString('en-US', {
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                }

                const minuteMs = 60 * 1000;
                const hourMs = 60 * minuteMs;
                const dayMs = 24 * hourMs;

                if (diffMs < minuteMs) return 'Just now';

                if (diffMs < hourMs) {
                    const mins = Math.floor(diffMs / minuteMs);
                    return `${mins} minute${mins === 1 ? '' : 's'} ago`;
                }

                if (diffMs < dayMs) {
                    const hours = Math.floor(diffMs / hourMs);
                    return `${hours} hour${hours === 1 ? '' : 's'} ago`;
                }

                const days = Math.floor(diffMs / dayMs);
                if (days <= 7) {
                    return `${days} day${days === 1 ? '' : 's'} ago`;
                }

                return date.toLocaleString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };

            const filter = dashboardState.activityFilter || 'all';

            const quoteItems = (quotes || []).map(quote => ({
                type: 'Quote',
                typeClass: 'quote',
                person: quote.full_name || 'Unknown',
                detail: prettifyServiceName(quote.service_type || ''),
                created_at: quote.created_at || '',
                created_at_ts: quote.created_at_ts || '',
                isPending: (quote.status || '').toLowerCase() !== 'completed',
                statusLabel: (quote.status || 'pending').toString()
            }));

            const contactItems = (contacts || []).map(contact => ({
                type: 'Contact',
                typeClass: 'contact',
                person: contact.full_name || 'Unknown',
                detail: contact.subject || 'General inquiry',
                created_at: contact.created_at || '',
                created_at_ts: contact.created_at_ts || '',
                isPending: (contact.status || '').toLowerCase() !== 'replied',
                statusLabel: (contact.status || 'unread').toString()
            }));

            let merged = [...quoteItems, ...contactItems];

            if (filter === 'quotes') {
                merged = merged.filter(item => item.type === 'Quote');
            } else if (filter === 'contacts') {
                merged = merged.filter(item => item.type === 'Contact');
            } else if (filter === 'pending') {
                merged = merged.filter(item => item.isPending);
            }

            merged = merged
                .sort((a, b) => {
                    const aDate = parseDashboardDate(a.created_at, a.created_at_ts);
                    const bDate = parseDashboardDate(b.created_at, b.created_at_ts);
                    const aTime = aDate && !Number.isNaN(aDate.getTime()) ? aDate.getTime() : 0;
                    const bTime = bDate && !Number.isNaN(bDate.getTime()) ? bDate.getTime() : 0;
                    return bTime - aTime;
                })
                .slice(0, 6);

            if (!merged.length) {
                const fallback = filter === 'pending'
                    ? 'No pending activity at the moment.'
                    : 'Waiting for incoming activity.';
                list.innerHTML = `<li class="dashboard-list-item neutral">${escapeHtml(fallback)}</li>`;
                return;
            }

            list.innerHTML = merged.map(item => {
                const date = parseDashboardDate(item.created_at, item.created_at_ts);
                const relativeLabel = formatRelativeTime(date);
                const exactLabel = date && !Number.isNaN(date.getTime())
                    ? date.toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' })
                    : 'Unknown time';
                const dateLabel = relativeLabel === exactLabel ? exactLabel : `${relativeLabel} (${exactLabel})`;

                return `
                    <li class="dashboard-list-item">
                        <div class="dashboard-list-item-content">
                            <span class="activity-type-badge ${escapeHtml(item.typeClass)}">${escapeHtml(item.type)}</span>
                            <div><strong>${escapeHtml(item.person)}</strong> • ${escapeHtml(item.detail)}</div>
                        </div>
                        <small><span class="activity-status ${item.isPending ? 'pending' : 'done'}">${escapeHtml(prettifyServiceName(item.statusLabel))}</span> • ${escapeHtml(dateLabel)}</small>
                    </li>
                `;
            }).join('');
        }

        function updateUrgentAlerts(pendingQuotes, pendingContacts, totalPending) {
            const list = document.getElementById('urgentAlertsList');
            if (!list) return;

            const alerts = [];
            if (pendingQuotes > 0) {
                alerts.push(`${pendingQuotes} pending quote request${pendingQuotes === 1 ? '' : 's'} require follow-up.`);
            }
            if (pendingContacts > 0) {
                alerts.push(`${pendingContacts} unread contact message${pendingContacts === 1 ? '' : 's'} need a response.`);
            }
            if (totalPending >= 10) {
                alerts.push('High pending volume detected. Prioritize responses to maintain SLA.');
            }

            if (!alerts.length) {
                list.innerHTML = '<li class="dashboard-list-item neutral">No urgent alerts right now.</li>';
                return;
            }

            list.innerHTML = alerts
                .slice(0, 4)
                .map(message => `<li class="dashboard-list-item alert">${escapeHtml(message)}</li>`)
                .join('');
        }

        function getLastSixMonths() {
            const now = new Date();
            const months = [];
            for (let i = 5; i >= 0; i--) {
                const date = new Date(now.getFullYear(), now.getMonth() - i, 1);
                months.push({
                    key: `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`,
                    label: date.toLocaleString('en-US', { month: 'short' })
                });
            }
            return months;
        }

        function countByMonth(items, dateKey) {
            const months = getLastSixMonths();
            const counts = new Array(months.length).fill(0);

            items.forEach(item => {
                const dateValue = item[dateKey];
                if (!dateValue) {
                    return;
                }
                const date = new Date(dateValue);
                if (Number.isNaN(date.getTime())) {
                    return;
                }
                const key = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
                const index = months.findIndex(m => m.key === key);
                if (index >= 0) {
                    counts[index] += 1;
                }
            });

            return {
                labels: months.map(m => m.label),
                counts
            };
        }

        function getSelectedMonthValue() {
            const value = dashboardState.globalChartFilter.month || 'all';
            if (value === 'all') return null;
            const monthNumber = parseInt(value, 10);
            return Number.isFinite(monthNumber) && monthNumber >= 1 && monthNumber <= 12
                ? monthNumber
                : null;
        }

        function filterItemsByGlobalCriteria(items, dateKey = 'created_at') {
            const monthNumber = getSelectedMonthValue();
            const startDateValue = dashboardState.globalChartFilter.startDate;
            const endDateValue = dashboardState.globalChartFilter.endDate;

            const startDate = startDateValue ? new Date(`${startDateValue}T00:00:00`) : null;
            const endDate = endDateValue ? new Date(`${endDateValue}T23:59:59`) : null;

            return (items || []).filter(item => {
                const value = item ? item[dateKey] : null;
                if (!value) return false;

                const parsed = new Date(value);
                if (Number.isNaN(parsed.getTime())) return false;

                if (monthNumber && parsed.getMonth() + 1 !== monthNumber) {
                    return false;
                }

                if (startDate && parsed < startDate) {
                    return false;
                }

                if (endDate && parsed > endDate) {
                    return false;
                }

                return true;
            });
        }

        function getMonthFilterOptionsMarkup() {
            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            const options = ['<option value="all">All Months</option>'];
            monthNames.forEach((name, index) => {
                options.push(`<option value="${index + 1}">${name}</option>`);
            });

            return options.join('');
        }

        function getChartByKey(chartKey) {
            switch (chartKey) {
                case 'quotesMonthly': return quotesMonthlyChart;
                case 'contactsMonthly': return contactsMonthlyChart;
                case 'quotesStatus': return quotesStatusChart;
                case 'contactsStatus': return contactsStatusChart;
                case 'combinedInflow': return combinedInflowChart;
                case 'topServices': return topServicesChart;
                default: return null;
            }
        }

        function getAllChartKeys() {
            return ['quotesMonthly', 'contactsMonthly', 'quotesStatus', 'contactsStatus', 'combinedInflow', 'topServices'];
        }

        function sanitizeFileName(value) {
            return String(value || 'chart')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '')
                .slice(0, 80) || 'chart';
        }

        function downloadBlob(content, type, fileName) {
            const blob = new Blob([content], { type });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = fileName;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }

        function getChartTitleByKey(chartKey) {
            const button = document.querySelector(`[data-chart-export="${chartKey}"]`);
            const card = button ? button.closest('.chart-card') : null;
            return card?.getAttribute('data-chart-title') || chartKey;
        }

        function exportChartCsv(chartKey) {
            const chart = getChartByKey(chartKey);
            if (!chart) return;

            const labels = Array.isArray(chart.data?.labels) ? chart.data.labels : [];
            const datasets = Array.isArray(chart.data?.datasets) ? chart.data.datasets : [];
            const header = ['Label', ...datasets.map(ds => ds.label || 'Value')];
            const rows = labels.map((label, index) => {
                const values = datasets.map(ds => {
                    const val = Array.isArray(ds.data) ? ds.data[index] : '';
                    return typeof val === 'number' ? val : (val ?? '');
                });
                return [label, ...values];
            });

            const csvLines = [header, ...rows].map(row => row
                .map(cell => `"${String(cell).replace(/"/g, '""')}"`)
                .join(','));

            const title = sanitizeFileName(getChartTitleByKey(chartKey));
            downloadBlob(csvLines.join('\n'), 'text/csv;charset=utf-8', `${chartExportFilePrefix}-${title}.csv`);
        }

        function exportChartPhoto(chartKey) {
            const chart = getChartByKey(chartKey);
            if (!chart) return;

            const url = chart.toBase64Image('image/png', 1);
            const title = sanitizeFileName(getChartTitleByKey(chartKey));
            const link = document.createElement('a');
            link.href = url;
            link.download = `${chartExportFilePrefix}-${title}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function exportChartWord(chartKey) {
            const chart = getChartByKey(chartKey);
            if (!chart) return;

            const title = getChartTitleByKey(chartKey);
            const safeTitle = sanitizeFileName(title);
            const labels = Array.isArray(chart.data?.labels) ? chart.data.labels : [];
            const datasets = Array.isArray(chart.data?.datasets) ? chart.data.datasets : [];
            const headerCells = ['Label', ...datasets.map(ds => ds.label || 'Value')]
                .map(value => `<th style="border:1px solid #ccc;padding:6px 8px;text-align:left;">${escapeHtml(String(value))}</th>`)
                .join('');

            const bodyRows = labels.map((label, index) => {
                const valueCells = datasets.map(ds => {
                    const val = Array.isArray(ds.data) ? ds.data[index] : '';
                    return `<td style="border:1px solid #ccc;padding:6px 8px;">${escapeHtml(String(val ?? ''))}</td>`;
                }).join('');

                return `<tr><td style="border:1px solid #ccc;padding:6px 8px;">${escapeHtml(String(label))}</td>${valueCells}</tr>`;
            }).join('');

            const imgData = chart.toBase64Image('image/png', 1);
            const html = `<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body>
  <h2>${escapeHtml(title)}</h2>
  <p>Generated: ${new Date().toLocaleString('en-US')}</p>
  <img src="${imgData}" alt="${escapeHtml(title)}" style="max-width:900px;width:100%;height:auto;display:block;margin:10px 0 18px;" />
  <table style="border-collapse:collapse;width:100%;"> 
    <thead><tr>${headerCells}</tr></thead>
    <tbody>${bodyRows}</tbody>
  </table>
</body>
</html>`;

            downloadBlob(html, 'application/msword', `${chartExportFilePrefix}-${safeTitle}.doc`);
        }

        function exportAllChartsCsv() {
            const sections = [];

            getAllChartKeys().forEach(chartKey => {
                const chart = getChartByKey(chartKey);
                if (!chart) return;

                const title = getChartTitleByKey(chartKey);
                const labels = Array.isArray(chart.data?.labels) ? chart.data.labels : [];
                const datasets = Array.isArray(chart.data?.datasets) ? chart.data.datasets : [];
                const header = ['Label', ...datasets.map(ds => ds.label || 'Value')];

                sections.push(`"${title.replace(/"/g, '""')}"`);
                sections.push(header.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(','));

                labels.forEach((label, index) => {
                    const values = datasets.map(ds => {
                        const val = Array.isArray(ds.data) ? ds.data[index] : '';
                        return val ?? '';
                    });

                    sections.push([label, ...values]
                        .map(cell => `"${String(cell).replace(/"/g, '""')}"`)
                        .join(','));
                });

                sections.push('');
            });

            downloadBlob(sections.join('\n'), 'text/csv;charset=utf-8', `${chartExportFilePrefix}-all-charts.csv`);
        }

        function exportAllChartsPhoto() {
            getAllChartKeys().forEach(chartKey => {
                exportChartPhoto(chartKey);
            });
        }

        function exportAllChartsWord() {
            const sections = getAllChartKeys().map(chartKey => {
                const chart = getChartByKey(chartKey);
                if (!chart) return '';

                const title = getChartTitleByKey(chartKey);
                const imgData = chart.toBase64Image('image/png', 1);

                return `
                    <h2 style="margin:0 0 10px;color:#1e3a8a;">${escapeHtml(title)}</h2>
                    <img src="${imgData}" alt="${escapeHtml(title)}" style="max-width:900px;width:100%;height:auto;display:block;margin:0 0 28px;" />
                `;
            }).join('');

            const html = `<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body>
  <h1 style="color:#1e3a8a;">Synergy Dashboard Charts</h1>
  <p>Generated: ${new Date().toLocaleString('en-US')}</p>
  ${sections}
</body>
</html>`;

            downloadBlob(html, 'application/msword', `${chartExportFilePrefix}-all-charts.doc`);
        }

        function closeExportMenus() {
            document.querySelectorAll('.chart-export').forEach(wrapper => wrapper.classList.remove('open'));
        }

        function initGlobalChartControls() {
            const monthSelect = document.getElementById('globalChartMonthFilter');
            const startDateInput = document.getElementById('globalChartStartDate');
            const endDateInput = document.getElementById('globalChartEndDate');
            const applyBtn = document.getElementById('applyGlobalChartFilterBtn');
            const clearBtn = document.getElementById('clearGlobalChartFilterBtn');
            const exportToggleBtn = document.getElementById('globalExportToggleBtn');
            const exportWrap = document.getElementById('globalExportMenuWrap');

            if (!monthSelect || !startDateInput || !endDateInput || !applyBtn || !clearBtn || !exportToggleBtn || !exportWrap) {
                return;
            }

            monthSelect.innerHTML = getMonthFilterOptionsMarkup();
            monthSelect.value = dashboardState.globalChartFilter.month || 'all';

            const syncDateBounds = () => {
                startDateInput.max = endDateInput.value || '';
                endDateInput.min = startDateInput.value || '';
            };

            const applyGlobalFilter = () => {
                dashboardState.globalChartFilter.month = monthSelect.value || 'all';
                dashboardState.globalChartFilter.startDate = startDateInput.value || '';
                dashboardState.globalChartFilter.endDate = endDateInput.value || '';
                updateCharts(dashboardState.quotes, dashboardState.contacts);
            };

            monthSelect.addEventListener('change', () => {
                const selectedMonth = parseInt(monthSelect.value, 10);
                if (!Number.isFinite(selectedMonth)) {
                    applyGlobalFilter();
                    return;
                }

                const year = new Date().getFullYear();
                const monthStart = new Date(year, selectedMonth - 1, 1);
                const monthEnd = new Date(year, selectedMonth, 0);

                const formatDate = value => value.toISOString().slice(0, 10);
                startDateInput.value = formatDate(monthStart);
                endDateInput.value = formatDate(monthEnd);
                syncDateBounds();
                applyGlobalFilter();
            });

            startDateInput.addEventListener('change', syncDateBounds);
            endDateInput.addEventListener('change', syncDateBounds);

            applyBtn.addEventListener('click', () => {
                syncDateBounds();
                applyGlobalFilter();
            });

            clearBtn.addEventListener('click', () => {
                monthSelect.value = 'all';
                startDateInput.value = '';
                endDateInput.value = '';
                syncDateBounds();
                applyGlobalFilter();
            });

            exportToggleBtn.addEventListener('click', event => {
                event.stopPropagation();
                const willOpen = !exportWrap.classList.contains('open');
                closeExportMenus();
                if (willOpen) {
                    exportWrap.classList.add('open');
                }
            });

            document.querySelectorAll('[data-global-export-format]').forEach(button => {
                button.addEventListener('click', event => {
                    event.stopPropagation();
                    const format = button.getAttribute('data-global-export-format');
                    if (format === 'csv') {
                        exportAllChartsCsv();
                    } else if (format === 'photo') {
                        exportAllChartsPhoto();
                    } else if (format === 'word') {
                        exportAllChartsWord();
                    }
                    closeExportMenus();
                });
            });

            document.addEventListener('click', closeExportMenus);
        }

        function ensureCharts() {
            if (quotesMonthlyChart) {
                return;
            }

            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            };

            quotesMonthlyChart = new Chart(document.getElementById('quotesMonthlyChart'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Quotes',
                        data: [],
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1
                    }]
                },
                options: chartOptions
            });

            contactsMonthlyChart = new Chart(document.getElementById('contactsMonthlyChart'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Contacts',
                        data: [],
                        backgroundColor: 'rgba(16, 185, 129, 0.7)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1
                    }]
                },
                options: chartOptions
            });

            quotesStatusChart = new Chart(document.getElementById('quotesStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Completed'],
                    datasets: [{
                        data: [0, 0],
                        backgroundColor: ['rgba(245, 158, 11, 0.8)', 'rgba(16, 185, 129, 0.8)'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            contactsStatusChart = new Chart(document.getElementById('contactsStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Unread', 'Replied'],
                    datasets: [{
                        data: [0, 0],
                        backgroundColor: ['rgba(59, 130, 246, 0.8)', 'rgba(14, 165, 233, 0.8)'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            combinedInflowChart = new Chart(document.getElementById('combinedInflowChart'), {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [
                        {
                            label: 'Quotes',
                            data: [],
                            borderColor: 'rgba(59, 130, 246, 1)',
                            backgroundColor: 'rgba(59, 130, 246, 0.15)',
                            fill: true,
                            tension: 0.35
                        },
                        {
                            label: 'Contacts',
                            data: [],
                            borderColor: 'rgba(16, 185, 129, 1)',
                            backgroundColor: 'rgba(16, 185, 129, 0.15)',
                            fill: true,
                            tension: 0.35
                        }
                    ]
                },
                options: chartOptions
            });

            topServicesChart = new Chart(document.getElementById('topServicesChart'), {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Requests',
                        data: [],
                        borderWidth: 0,
                        borderRadius: 8,
                        backgroundColor: [
                            'rgba(220, 38, 38, 0.85)',
                            'rgba(37, 99, 235, 0.85)',
                            'rgba(5, 150, 105, 0.85)',
                            'rgba(245, 158, 11, 0.85)',
                            'rgba(79, 70, 229, 0.85)',
                            'rgba(14, 116, 144, 0.85)'
                        ]
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }

        function updateCharts(quotes, contacts) {
            ensureCharts();

            const quotesForMonthly = filterItemsByGlobalCriteria(quotes);
            const contactsForMonthly = filterItemsByGlobalCriteria(contacts);
            const quotesForStatus = filterItemsByGlobalCriteria(quotes);
            const contactsForStatus = filterItemsByGlobalCriteria(contacts);
            const quotesForCombined = filterItemsByGlobalCriteria(quotes);
            const contactsForCombined = filterItemsByGlobalCriteria(contacts);
            const quotesForServices = filterItemsByGlobalCriteria(quotes);

            const quoteMonthly = countByMonth(quotesForMonthly, 'created_at');
            const contactMonthly = countByMonth(contactsForMonthly, 'created_at');
            const combinedQuoteMonthly = countByMonth(quotesForCombined, 'created_at');
            const combinedContactMonthly = countByMonth(contactsForCombined, 'created_at');

            quotesMonthlyChart.data.labels = quoteMonthly.labels;
            quotesMonthlyChart.data.datasets[0].data = quoteMonthly.counts;
            quotesMonthlyChart.update();

            contactsMonthlyChart.data.labels = contactMonthly.labels;
            contactsMonthlyChart.data.datasets[0].data = contactMonthly.counts;
            contactsMonthlyChart.update();

            const pendingQuotes = quotesForStatus.filter(q => (q.status || '').toLowerCase() !== 'completed').length;
            const completedQuotes = quotesForStatus.filter(q => (q.status || '').toLowerCase() === 'completed').length;
            quotesStatusChart.data.datasets[0].data = [pendingQuotes, completedQuotes];
            quotesStatusChart.update();

            const unreadContacts = contactsForStatus.filter(c => (c.status || '').toLowerCase() !== 'replied').length;
            const repliedContacts = contactsForStatus.filter(c => (c.status || '').toLowerCase() === 'replied').length;
            contactsStatusChart.data.datasets[0].data = [unreadContacts, repliedContacts];
            contactsStatusChart.update();

            combinedInflowChart.data.labels = combinedQuoteMonthly.labels;
            combinedInflowChart.data.datasets[0].data = combinedQuoteMonthly.counts;
            combinedInflowChart.data.datasets[1].data = combinedContactMonthly.counts;
            combinedInflowChart.update();

            const serviceCountMap = new Map();
            (quotesForServices || []).forEach(quote => {
                const key = prettifyServiceName(quote.service_type || quote.service || quote.product || 'Unknown');
                if (isDashboardExcludedService(key)) {
                    return;
                }
                serviceCountMap.set(key, (serviceCountMap.get(key) || 0) + 1);
            });

            const topServices = Array.from(serviceCountMap.entries())
                .sort((a, b) => b[1] - a[1])
                .slice(0, 6);

            topServicesChart.data.labels = topServices.length ? topServices.map(entry => entry[0]) : ['No Data'];
            topServicesChart.data.datasets[0].data = topServices.length ? topServices.map(entry => entry[1]) : [0];
            topServicesChart.update();
        }

        // Pagination variables
        let quotesCurrentPage = 1;
        let quotesPerPage = 10;
        let allQuotes = [];

        const contentApi = '../src/handlers/manage-content.php';
        let managedProducts = [];
        let managedServiceItems = [];
        const serviceTemplateTabs = [
            { key: 'stickers', label: 'Stickers' },
            { key: 'pms', label: 'PMS' },
            { key: 'photopaper', label: 'Photopaper & Blacklit' },
            { key: 'tarpaulin', label: 'Tarpaulin' },
            { key: 'blockout', label: 'Blockout' }
        ];
        let activeServiceTemplateTab = 'stickers';
        let selectedServiceTemplateId = null;
        let pendingTemplateOrderIds = [];
        let aboutSliderImages = [];
        let aboutSliderPreviewIndex = 0;
        let aboutSectionCustomData = {};
        let videoSectionState = null;
        const defaultVideoPoster = 'public/assets/images/synergy.png';
        const defaultVideoDescription = 'Behind the scenes video of Synergy printing services';
        let productServicesSectionState = null;
        let productServicesCardsState = [];
        const productServicesDefaultItemsText = [
            'Billboards | High-impact outdoor visuals for major roads and commercial spaces.',
            'Banners | Durable banners for events, retail promos, and outdoor marketing.',
            'Streamers | Long-format prints ideal for announcements, festivals, and promos.',
            'Front Lit Posters | Vibrant poster prints optimized for direct lighting conditions.',
            'Backlit Posters | Translucent prints designed for lightbox and illuminated display use.',
            'Stickers (Outdoor and Indoor) | Weather-resistant and indoor variants for labels, walls, and branding.',
            'Panaflex Signages | Flexible, durable signage material suited for storefront and roadside ads.',
            'Wall Murals | Large wall graphics for offices, retail spaces, and feature walls.',
            'Fleet Van Graphic | Mobile branding wraps and decals for delivery and company vehicles.',
            'Standees | Portable display units for product launches, events, and booths.',
            'Promo Booths | Custom booth graphics and components for exhibitions and activations.',
            'Display Modules and Banner Stands | Modular display systems for trade shows and in-store promotions.'
        ].join('\n');

        let contactsCurrentPage = 1;
        let contactsPerPage = 10;
        let allContacts = [];

        // Helper function to escape HTML (used in table rendering)
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Display quotes table
        function displayQuotesTable(quotes) {
            allQuotes = quotes;
            quotesCurrentPage = 1;
            renderQuotesTable();
        }

        function renderQuotesTable() {
            const container = document.getElementById('quotesTableContainer');

            if (allQuotes.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No Quote Requests</h3>
                        <p>Quote requests will appear here when customers submit them.</p>
                    </div>
                `;
                return;
            }

            // Calculate pagination
            const totalPages = Math.ceil(allQuotes.length / quotesPerPage);
            const startIndex = (quotesCurrentPage - 1) * quotesPerPage;
            const endIndex = startIndex + quotesPerPage;
            const paginatedQuotes = allQuotes.slice(startIndex, endIndex);

            let tableHTML = `
                <div class="table-scroll-wrap">
                <table class="data-table quote-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Service</th>
                            <th>Message</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            paginatedQuotes.forEach(quote => {
                const messagePreview = quote.message ? (quote.message.length > 50 ? quote.message.substring(0, 50) + '...' : quote.message) : 'N/A';
                const quoteDataJson = JSON.stringify({
                    id: quote.id,
                    full_name: quote.full_name,
                    email: quote.email,
                    company: quote.company,
                    service_type: quote.service_type,
                    phone: quote.phone,
                    message: quote.message,
                    created_at: quote.created_at
                }).replace(/'/g, '&#39;').replace(/"/g, '&quot;');
                
                tableHTML += `
                    <tr>
                        <td>${quote.full_name}</td>
                        <td>${quote.email}</td>
                        <td>${quote.company || 'N/A'}</td>
                        <td>${quote.service_type}</td>
                        <td title="${quote.message || ''}" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${messagePreview}</td>
                        <td>${quote.phone || 'N/A'}</td>
                        <td>${new Date(quote.created_at).toLocaleDateString()}</td>
                        <td><span class="status-badge ${quote.status}">${quote.status}</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-view" data-quote="${quoteDataJson}" onclick="viewQuoteFromData(event.currentTarget)">View</button>
                                ${quote.status !== 'completed' ? `<button class="btn-action btn-view" onclick="confirmQuoteCompletion(${quote.id})">✓ Done</button>` : ''}
                            </div>
                        </td>
                    </tr>
                `;
            });

            tableHTML += `
                    </tbody>
                </table>
                </div>
                <div class="pagination">
                    <button class="pagination-btn" onclick="goToQuotesPage(${quotesCurrentPage - 1})" ${quotesCurrentPage === 1 ? 'disabled' : ''}>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                    <span class="pagination-info">Page ${quotesCurrentPage} of ${totalPages}</span>
                    <button class="pagination-btn" onclick="goToQuotesPage(${quotesCurrentPage + 1})" ${quotesCurrentPage === totalPages ? 'disabled' : ''}>
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            `;

            container.innerHTML = tableHTML;
        }

        function goToQuotesPage(page) {
            const totalPages = Math.ceil(allQuotes.length / quotesPerPage);
            if (page >= 1 && page <= totalPages) {
                quotesCurrentPage = page;
                renderQuotesTable();
            }
        }

        // Display contacts table
        function displayContactsTable(contacts) {
            allContacts = contacts;
            contactsCurrentPage = 1;
            renderContactsTable();
        }

        function renderContactsTable() {
            const container = document.getElementById('contactsTableContainer');

            if (allContacts.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h3>No Contact Messages</h3>
                        <p>Contact messages will appear here when customers reach out.</p>
                    </div>
                `;
                return;
            }

            // Calculate pagination
            const totalPages = Math.ceil(allContacts.length / contactsPerPage);
            const startIndex = (contactsCurrentPage - 1) * contactsPerPage;
            const endIndex = startIndex + contactsPerPage;
            const paginatedContacts = allContacts.slice(startIndex, endIndex);

            let tableHTML = `
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            paginatedContacts.forEach(contact => {
                const msgPreview = contact.message.substring(0, 50) + (contact.message.length > 50 ? '...' : '');
                const contactDataJson = JSON.stringify({
                    id: contact.id,
                    name: contact.full_name,
                    email: contact.email,
                    subject: contact.subject,
                    message: contact.message
                }).replace(/'/g, '&#39;').replace(/"/g, '&quot;');
                
                tableHTML += `
                    <tr>
                        <td>${escapeHtml(contact.full_name)}</td>
                        <td>${escapeHtml(contact.email)}</td>
                        <td>${escapeHtml(contact.subject)}</td>
                        <td>${escapeHtml(msgPreview)}</td>
                        <td>${new Date(contact.created_at).toLocaleDateString()}</td>
                        <td><span class="status-badge ${contact.status}">${contact.status}</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-action btn-view" data-contact="${contactDataJson}" onclick="viewContactFromData(event.currentTarget)">View</button>
                                ${contact.status !== 'replied' ? `<button class="btn-action btn-view" onclick="confirmContactReplied(${contact.id})">✓ Replied</button>` : ''}
                            </div>
                        </td>
                    </tr>
                `;
            });

            tableHTML += `
                    </tbody>
                </table>
                <div class="pagination">
                    <button class="pagination-btn" onclick="goToContactsPage(${contactsCurrentPage - 1})" ${contactsCurrentPage === 1 ? 'disabled' : ''}>
                        <i class="fas fa-chevron-left"></i> Previous
                    </button>
                    <span class="pagination-info">Page ${contactsCurrentPage} of ${totalPages}</span>
                    <button class="pagination-btn" onclick="goToContactsPage(${contactsCurrentPage + 1})" ${contactsCurrentPage === totalPages ? 'disabled' : ''}>
                        Next <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            `;

            container.innerHTML = tableHTML;
        }

        function goToContactsPage(page) {
            const totalPages = Math.ceil(allContacts.length / contactsPerPage);
            if (page >= 1 && page <= totalPages) {
                contactsCurrentPage = page;
                renderContactsTable();
            }
        }

        // View quote details

        // View contact details
        function viewContact(id, name, email, subject, message) {
            try {
                // Set modal content
                document.getElementById('modalTitle').textContent = 'Contact Message Details';
                document.getElementById('modalBody').innerHTML = `
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-user"></i> Name</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;">${escapeHtml(name)}</p>
                    </div>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-envelope"></i> Email</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;"><a href="mailto:${escapeHtml(email)}" style="color: #1e40af; text-decoration: none;">${escapeHtml(email)}</a></p>
                    </div>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-tag"></i> Subject</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;">${escapeHtml(subject)}</p>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-message"></i> Message</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; white-space: pre-wrap; word-break: break-word; font-size: 1rem; max-height: 300px; overflow-y: auto;">${escapeHtml(message)}</p>
                    </div>
                `;
                
                // Show modal - simple display change
                document.getElementById('detailModal').style.display = 'flex';
                console.log('✓ Modal opened successfully');
                
            } catch (error) {
                console.error('ERROR in viewContact:', error);
                alert('Error: ' + error.message);
            }
        }

        // View contact from data attribute
        function viewContactFromData(button) {
            console.log('=== DEBUG: viewContactFromData called ===');
            console.log('button element:', button);
            
            // CHECK if modal exists
            const modal = document.getElementById('detailModal');
            if (!modal) {
                console.error('❌ CRITICAL: detailModal element NOT FOUND in DOM!');
                alert('CRITICAL ERROR: Modal element not found. Check console.');
                return;
            }
            console.log('✓ Modal element found in DOM');
            
            try {
                console.log('Getting data-contact attribute...');
                let contactDataStr = button.getAttribute('data-contact');
                console.log('Raw data-contact:', contactDataStr);
                
                // Decode HTML entities
                const textarea = document.createElement('textarea');
                textarea.innerHTML = contactDataStr;
                contactDataStr = textarea.value;
                console.log('Decoded data-contact:', contactDataStr);
                
                // Parse the JSON
                console.log('Parsing JSON...');
                const contactData = JSON.parse(contactDataStr);
                console.log('Parsed contact data:', contactData);
                
                console.log('Calling viewContact with:', contactData.id, contactData.name, contactData.email, contactData.subject, contactData.message);
                viewContact(contactData.id, contactData.name, contactData.email, contactData.subject, contactData.message);
            } catch (error) {
                console.error('=== ERROR in viewContactFromData ===');
                console.error('Error:', error);
                console.error('Stack:', error.stack);
                alert('Error loading contact details: ' + error.message);
            }
        }

        function viewQuote(id, full_name, email, company, service_type, phone, message) {
            try {
                // Set modal content
                document.getElementById('modalTitle').textContent = 'Quote Request Details';
                document.getElementById('modalBody').innerHTML = `
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-user"></i> Full Name</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;">${escapeHtml(full_name)}</p>
                    </div>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-envelope"></i> Email</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;"><a href="mailto:${escapeHtml(email)}" style="color: #1e40af; text-decoration: none;">${escapeHtml(email)}</a></p>
                    </div>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-phone"></i> Phone</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;">${escapeHtml(phone || 'N/A')}</p>
                    </div>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-building"></i> Company</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;">${escapeHtml(company || 'N/A')}</p>
                    </div>
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-service"></i> Service Type</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; font-size: 1rem;">${escapeHtml(service_type)}</p>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 700; color: #1e40af; margin-bottom: 10px; font-size: 1.1rem;"><i class="fas fa-message"></i> Message</label>
                        <p style="margin: 0; padding: 12px; background: #f0f4f8; border-radius: 6px; white-space: pre-wrap; word-break: break-word; font-size: 1rem; max-height: 300px; overflow-y: auto;">${escapeHtml(message)}</p>
                    </div>
                `;
                
                // Show modal
                document.getElementById('detailModal').style.display = 'flex';
            } catch (error) {
                console.error('ERROR in viewQuote:', error);
                alert('Error: ' + error.message);
            }
        }

        function viewQuoteFromData(button) {
            try {
                const modal = document.getElementById('detailModal');
                if (!modal) {
                    alert('CRITICAL ERROR: Modal element not found.');
                    return;
                }
                
                let quoteDataStr = button.getAttribute('data-quote');
                const textarea = document.createElement('textarea');
                textarea.innerHTML = quoteDataStr;
                quoteDataStr = textarea.value;
                
                const quoteData = JSON.parse(quoteDataStr);
                viewQuote(quoteData.id, quoteData.full_name, quoteData.email, quoteData.company, quoteData.service_type, quoteData.phone, quoteData.message);
            } catch (error) {
                console.error('ERROR in viewQuoteFromData:', error);
                alert('Error loading quote details: ' + error.message);
            }
        }

        // Update contact status via backend
        // Show confirmation for marking contact as replied
        async function confirmContactReplied(id) {
            const confirmed = await openActionModal({
                title: 'Mark as Replied',
                message: 'Are you sure you want to mark this contact message as replied?',
                variant: 'success',
                confirmText: 'Yes, Mark as Replied',
                cancelText: 'Cancel'
            });
            if (confirmed) {
                updateContactStatus(id, 'replied');
            }
        }

        // Show confirmation for marking quote as done
        async function confirmQuoteCompletion(id) {
            const confirmed = await openActionModal({
                title: 'Mark as Done',
                message: 'Are you sure you want to mark this quote request as completed?',
                variant: 'success',
                confirmText: 'Yes, Mark as Done',
                cancelText: 'Cancel'
            });
            if (confirmed) {
                updateQuoteStatus(id, 'completed');
            }
        }

        function updateContactStatus(id, status) {
            const formData = new FormData();
            formData.append('type', 'contact');
            formData.append('id', id);
            formData.append('status', status);

            fetch('../src/admin/admin-dashboard.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadData();
                }
            });
        }

        // Update quote status via backend
        function updateQuoteStatus(id, status) {
            const formData = new FormData();
            formData.append('type', 'quote');
            formData.append('id', id);
            formData.append('status', status);

            fetch('../src/admin/admin-dashboard.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadData();
                }
            });
        }

        function showContentFeedback(message, isError = false) {
            const feedback = document.getElementById('contentFeedback');
            if (!feedback) return;
            feedback.className = `content-feedback ${isError ? 'error' : 'success'}`;
            feedback.textContent = message;

            const saveDeletePattern = /(save|saved|saving|delete|deleted|deleting|update|updated|adding|added)/i;
            if (saveDeletePattern.test(message || '')) {
                showActionStatusModal(message, isError);
            }

            setTimeout(() => {
                feedback.className = 'content-feedback';
                feedback.textContent = '';
            }, 3000);
        }

        function loadManagedProducts() {
            // Load all products (including inactive) for admin view
            fetch(`${contentApi}?action=get-all-products`)
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to load products', true);
                        return;
                    }
                    managedProducts = data.data || [];
                    renderProductsEditorGrid();
                })
                .catch(() => {
                    showContentFeedback('Failed to load products', true);
                });
        }

        function renderProductsEditorGrid() {
            const container = document.getElementById('productsEditorGrid');
            if (!container) return;

            if (!managedProducts || managedProducts.length === 0) {
                container.innerHTML = `
                    <div class="products-grid-empty">
                        <i class="fas fa-inbox"></i>
                        <p>No products created yet</p>
                        <p class="secondary-text">Click "Add Product" to create your first product</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = managedProducts.map(product => `
                <div class="product-editor-card" draggable="true" data-product-id="${product.id}">
                    <div class="product-card-thumb">
                        ${product.product_image ? `<img src="../${product.product_image}" alt="${escapeHtml(product.product_name || 'Product')}">` : '<i class="fas fa-box"></i>'}
                    </div>
                    <div class="product-card-body">
                        <h4>${escapeHtml(product.product_name || 'Untitled')}</h4>
                        <p>${escapeHtml(product.product_description?.substring(0, 50) || 'No description')}</p>
                    </div>
                    <div class="product-card-actions">
                        <button type="button" class="product-card-action-btn edit" onclick="editProduct(${product.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" class="product-card-action-btn delete" onclick="showProductDeleteConfirm(${product.id})">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                    ${product.is_active === 0 ? '<div style="position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,0.6); color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700;">INACTIVE</div>' : ''}
                </div>
            `).join('');

            // Setup drag and drop
            setupProductCardDragDrop();
        }

        function renderManagedProducts() {
            // Legacy function used by old interface
            const container = document.getElementById('managedProductsGrid');
            if (!container) return;

            if (!managedProducts.length) {
                container.innerHTML = '<p style="color: var(--text-light);">No products yet.</p>';
                return;
            }

            container.innerHTML = managedProducts.map(product => `
                <article class="managed-product-item">
                    <div class="managed-product-thumb">
                        ${product.product_image ? `<img src="../${product.product_image}" alt="${escapeHtml(product.product_name || 'Product')}">` : '<i class="fas fa-image" style="color:#9ca3af;"></i>'}
                    </div>
                    <div class="managed-product-body">
                        <h4>${escapeHtml(product.product_name || 'Untitled')}</h4>
                        <p>${escapeHtml(product.product_description || '')}</p>
                        <div class="action-buttons">
                            <button class="btn-action btn-view" onclick="quickEditProduct(${product.id})">Edit</button>
                            <button class="btn-action btn-delete" onclick="removeManagedProduct(${product.id})">Delete</button>
                        </div>
                    </div>
                </article>
            `).join('');
        }

        function loadManagedServiceItems() {
            fetch(`${contentApi}?action=get-service-items`)
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to load service items', true);
                        return;
                    }
                    managedServiceItems = data.data || [];
                    renderManagedServiceItems();
                    renderServiceTemplateEditor();
                })
                .catch(() => showContentFeedback('Failed to load service items', true));
        }

        function renderManagedServiceItems() {
            const container = document.getElementById('managedServiceItemsGrid');
            if (!container) return;

            if (!managedServiceItems.length) {
                container.innerHTML = '<p style="color: var(--text-light);">No service cards yet.</p>';
                return;
            }

            container.innerHTML = managedServiceItems.map(item => `
                <article class="managed-product-item">
                    <div class="managed-product-thumb">
                        ${item.item_image ? `<img src="../${item.item_image}" alt="${escapeHtml(item.item_name || 'Service item')}">` : '<i class="fas fa-image" style="color:#9ca3af;"></i>'}
                    </div>
                    <div class="managed-product-body">
                        <h4>${escapeHtml(item.item_name || 'Untitled')}</h4>
                        <p>${escapeHtml(item.tab_key || '')} ${item.item_variant ? '- ' + escapeHtml(item.item_variant) : ''}</p>
                        <div class="action-buttons">
                            <button class="btn-action btn-view" onclick="quickEditServiceItem(${item.id})">Edit</button>
                            <button class="btn-action btn-delete" onclick="removeServiceItem(${item.id})">Delete</button>
                        </div>
                    </div>
                </article>
            `).join('');
        }

        function getServiceTemplateItems(tabKey = activeServiceTemplateTab) {
            return managedServiceItems
                .filter(item => (item.tab_key || '').toLowerCase() === tabKey)
                .sort((a, b) => Number(a.display_order || 0) - Number(b.display_order || 0));
        }

        function renderServiceTemplateTabs() {
            const tabsContainer = document.getElementById('serviceTemplateTabs');
            if (!tabsContainer) return;

            tabsContainer.innerHTML = serviceTemplateTabs.map(tab => `
                <button type="button" class="service-template-tab-btn ${tab.key === activeServiceTemplateTab ? 'active' : ''}" data-service-template-tab="${tab.key}">${tab.label}</button>
            `).join('');
        }

        function renderServiceTemplateGrid() {
            const grid = document.getElementById('serviceTemplateGrid');
            if (!grid) return;

            const items = getServiceTemplateItems();

            if (!items.length) {
                grid.innerHTML = '<div class="template-grid-empty">No cards yet in this segment. Click "Add Card" to create one.</div>';
                return;
            }

            grid.innerHTML = items.map(item => `
                <article class="template-card ${Number(item.id) === Number(selectedServiceTemplateId) ? 'active' : ''}" data-template-item-id="${item.id}" draggable="true">
                    <div class="template-card-image">
                        ${item.item_image ? `<img src="../${item.item_image}" alt="${escapeHtml(item.item_name || 'Service card')}" draggable="false">` : '<i class="fas fa-image" style="color:#8b93af;"></i>'}
                    </div>
                    <div class="template-card-title">${escapeHtml(item.item_name || 'Untitled')}</div>
                </article>
            `).join('');

            bindTemplateGridEvents();
        }

        function renderServiceTemplateEditor() {
            renderServiceTemplateTabs();
            renderServiceTemplateGrid();

            if (selectedServiceTemplateId) {
                const selected = managedServiceItems.find(item => Number(item.id) === Number(selectedServiceTemplateId));
                if (selected) {
                    const success = populateServiceTemplateForm(selected);
                    if (!success) {
                        showContentFeedback('Unable to load the form. Please try again.', true);
                        selectedServiceTemplateId = null;
                    }
                    return;
                }
            }

            prepareTemplateFormForNew(activeServiceTemplateTab, false);
        }

        function bindTemplateGridEvents() {
            const cards = document.querySelectorAll('.template-card');
            cards.forEach(card => {
                card.addEventListener('click', () => {
                    const id = Number(card.getAttribute('data-template-item-id'));
                    const item = managedServiceItems.find(entry => Number(entry.id) === id);
                    if (!item) {
                        showContentFeedback('Unable to find the card. Please try again.', true);
                        return;
                    }
                    selectedServiceTemplateId = id;
                    const success = populateServiceTemplateForm(item);
                    if (!success) {
                        showContentFeedback('Unable to load the form. Please try again.', true);
                        selectedServiceTemplateId = null;
                    }
                    renderServiceTemplateGrid();
                });

                card.addEventListener('dragstart', e => {
                    card.classList.add('dragging');
                    e.dataTransfer.setData('text/plain', card.getAttribute('data-template-item-id'));
                });

                card.addEventListener('dragend', () => {
                    card.classList.remove('dragging');
                    document.querySelectorAll('.template-card.drag-over').forEach(el => el.classList.remove('drag-over'));
                });

                card.addEventListener('dragover', e => {
                    e.preventDefault();
                    card.classList.add('drag-over');
                });

                card.addEventListener('dragleave', () => {
                    card.classList.remove('drag-over');
                });

                card.addEventListener('drop', e => {
                    e.preventDefault();
                    card.classList.remove('drag-over');

                    const draggedId = Number(e.dataTransfer.getData('text/plain'));
                    const targetId = Number(card.getAttribute('data-template-item-id'));
                    if (!draggedId || !targetId || draggedId === targetId) return;

                    reorderTemplateCards(draggedId, targetId);
                });
            });
        }

        function reorderTemplateCards(draggedId, targetId) {
            const tabItems = getServiceTemplateItems();
            const draggedIndex = tabItems.findIndex(item => Number(item.id) === draggedId);
            const targetIndex = tabItems.findIndex(item => Number(item.id) === targetId);
            if (draggedIndex === -1 || targetIndex === -1) return;

            const [draggedItem] = tabItems.splice(draggedIndex, 1);
            tabItems.splice(targetIndex, 0, draggedItem);

            pendingTemplateOrderIds = tabItems.map(item => Number(item.id));
            const orderBtn = document.getElementById('saveServiceOrderBtn');
            if (orderBtn) orderBtn.disabled = false;

            renderServiceTemplateGridFromItems(tabItems);
        }

        function renderServiceTemplateGridFromItems(items) {
            const grid = document.getElementById('serviceTemplateGrid');
            if (!grid) return;

            grid.innerHTML = items.map(item => `
                <article class="template-card ${Number(item.id) === Number(selectedServiceTemplateId) ? 'active' : ''}" data-template-item-id="${item.id}" draggable="true">
                    <div class="template-card-image">
                        ${item.item_image ? `<img src="../${item.item_image}" alt="${escapeHtml(item.item_name || 'Service card')}" draggable="false">` : '<i class="fas fa-image" style="color:#8b93af;"></i>'}
                    </div>
                    <div class="template-card-title">${escapeHtml(item.item_name || 'Untitled')}</div>
                </article>
            `).join('');

            bindTemplateGridEvents();
        }

        function prepareTemplateFormForNew(tabKey, shouldOpenModal = true) {
            selectedServiceTemplateId = null;
            const form = document.getElementById('serviceTemplateForm');
            const modal = document.getElementById('serviceTemplateModal');
            
            if (!form || !modal) {
                console.error('Service template form or modal not found');
                return false;
            }

            form.reset();
            document.getElementById('templateItemId').value = '';
            document.getElementById('templateTabKey').value = tabKey;
            document.getElementById('templateItemOrder').value = String(getServiceTemplateItems(tabKey).length);
            document.getElementById('templateImagePath').value = '';
            document.getElementById('templateImagePath2').value = '';
            document.getElementById('templateImagePath3').value = '';
            setDropzonePreview('templateImagePreview', '');
            setDropzonePreview('templateImagePreview2', '');
            setDropzonePreview('templateImagePreview3', '');

            const deleteBtn = document.getElementById('templateDeleteBtn');
            if (deleteBtn) deleteBtn.disabled = true;

            if (shouldOpenModal) {
                // Show the modal only when explicitly requested (e.g., Add Card)
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
            
            return true;
        }

        function populateServiceTemplateForm(item) {
            const form = document.getElementById('serviceTemplateForm');
            const modal = document.getElementById('serviceTemplateModal');
            
            if (!form || !modal) {
                console.error('Service template form or modal not found');
                return false;
            }

            document.getElementById('templateItemId').value = item.id || '';
            document.getElementById('templateTabKey').value = item.tab_key || activeServiceTemplateTab;
            document.getElementById('templateItemName').value = item.item_name || '';
            document.getElementById('templateItemVariant').value = item.item_variant || '';
            document.getElementById('templateItemDescription').value = item.item_description || '';
            document.getElementById('templateItemFeatures').value = item.item_features || '';
            document.getElementById('templateItemOrder').value = Number(item.display_order || 0);
            document.getElementById('templateImagePath').value = item.item_image || '';
            document.getElementById('templateImagePath2').value = item.item_image_2 || '';
            document.getElementById('templateImagePath3').value = item.item_image_3 || '';

            setDropzonePreview('templateImagePreview', item.item_image ? `../${item.item_image}` : '');
            setDropzonePreview('templateImagePreview2', item.item_image_2 ? `../${item.item_image_2}` : '');
            setDropzonePreview('templateImagePreview3', item.item_image_3 ? `../${item.item_image_3}` : '');

            const deleteBtn = document.getElementById('templateDeleteBtn');
            if (deleteBtn) deleteBtn.disabled = false;

            // Show the modal
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            return true;
        }

        function setDropzonePreview(previewId, src) {
            const preview = document.getElementById(previewId);
            if (!preview) return;
            if (src) {
                preview.src = src;
                preview.style.display = 'block';
            } else {
                preview.removeAttribute('src');
                preview.style.display = 'none';
            }
        }

        function uploadImageForTemplate(file, pathInputId, previewId) {
            if (!file) return Promise.resolve(null);

            const uploadData = new FormData();
            uploadData.append('action', 'upload-image');
            uploadData.append('image', file);

            return fetch(contentApi, { method: 'POST', body: uploadData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.message || 'Image upload failed');
                    }

                    const input = document.getElementById(pathInputId);
                    if (input) input.value = data.path || '';
                    setDropzonePreview(previewId, data.path ? `../${data.path}` : '');
                    showContentFeedback('Image uploaded');
                    return data.path || '';
                })
                .catch(error => {
                    showContentFeedback(error.message || 'Image upload failed', true);
                    return null;
                });
        }

        function persistTemplateOrder() {
            if (!pendingTemplateOrderIds.length) return;

            const orderedItems = pendingTemplateOrderIds
                .map(id => managedServiceItems.find(item => Number(item.id) === Number(id)))
                .filter(Boolean);

            const requests = orderedItems.map((item, index) => {
                const formData = new FormData();
                formData.append('action', 'update-service-item');
                formData.append('id', item.id);
                formData.append('tab_key', item.tab_key || activeServiceTemplateTab);
                formData.append('item_name', item.item_name || 'Untitled');
                formData.append('item_variant', item.item_variant || '');
                formData.append('item_description', item.item_description || '');
                formData.append('item_features', item.item_features || '');
                formData.append('item_image', item.item_image || '');
                formData.append('item_image_2', item.item_image_2 || '');
                formData.append('item_image_3', item.item_image_3 || '');
                formData.append('display_order', String(index));

                return fetch(contentApi, { method: 'POST', body: formData }).then(response => response.json());
            });

            Promise.all(requests)
                .then(results => {
                    const hasFailure = results.some(result => !result.success);
                    if (hasFailure) {
                        showContentFeedback('Some card order updates failed', true);
                        return;
                    }
                    showContentFeedback('Card order saved');
                    pendingTemplateOrderIds = [];
                    const orderBtn = document.getElementById('saveServiceOrderBtn');
                    if (orderBtn) orderBtn.disabled = true;
                    loadManagedServiceItems();
                })
                .catch(() => showContentFeedback('Failed to save card order', true));
        }

        function initializeServiceTemplateEditor() {
            renderServiceTemplateTabs();
            renderServiceTemplateGrid();

            const tabsContainer = document.getElementById('serviceTemplateTabs');
            if (tabsContainer) {
                tabsContainer.addEventListener('click', e => {
                    const target = e.target.closest('[data-service-template-tab]');
                    if (!target) return;
                    activeServiceTemplateTab = target.getAttribute('data-service-template-tab');
                    selectedServiceTemplateId = null;
                    pendingTemplateOrderIds = [];
                    const orderBtn = document.getElementById('saveServiceOrderBtn');
                    if (orderBtn) orderBtn.disabled = true;
                    
                    // Close modal when switching tabs
                    closeServiceTemplateModal();
                    
                    renderServiceTemplateEditor();
                });
            }

            const orderBtn = document.getElementById('saveServiceOrderBtn');
            if (orderBtn) {
                orderBtn.addEventListener('click', persistTemplateOrder);
            }

            const addBtn = document.getElementById('addServiceTemplateItemBtn');
            if (addBtn) {
                addBtn.addEventListener('click', () => {
                    const success = prepareTemplateFormForNew(activeServiceTemplateTab);
                    if (!success) {
                        showContentFeedback('Unable to load the form. Please try again.', true);
                    }
                });
            }

            const deleteBtn = document.getElementById('templateDeleteBtn');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', () => {
                    const id = Number(document.getElementById('templateItemId').value);
                    if (!id) return;
                    removeServiceItem(id);
                    closeServiceTemplateModal();
                    prepareTemplateFormForNew(activeServiceTemplateTab, false);
                });
            }

            const dropzones = document.querySelectorAll('.upload-dropzone');
            dropzones.forEach(dropzone => {
                const fileInputId = dropzone.getAttribute('data-file-input');
                const pathInputId = dropzone.getAttribute('data-dropzone-for');
                const previewId = dropzone.getAttribute('data-preview-id');
                const fileInput = document.getElementById(fileInputId);

                dropzone.addEventListener('click', () => {
                    if (fileInput) fileInput.click();
                });

                dropzone.addEventListener('dragover', e => {
                    e.preventDefault();
                    dropzone.classList.add('drag-over');
                });

                dropzone.addEventListener('dragleave', () => {
                    dropzone.classList.remove('drag-over');
                });

                dropzone.addEventListener('drop', e => {
                    e.preventDefault();
                    dropzone.classList.remove('drag-over');
                    const file = e.dataTransfer.files && e.dataTransfer.files[0];
                    if (!file) return;
                    uploadImageForTemplate(file, pathInputId, previewId);
                });

                if (fileInput) {
                    fileInput.addEventListener('change', e => {
                        const file = e.target.files && e.target.files[0];
                        if (!file) return;
                        uploadImageForTemplate(file, pathInputId, previewId);
                    });
                }
            });

            const templateForm = document.getElementById('serviceTemplateForm');
            if (templateForm) {
                templateForm.addEventListener('submit', e => {
                    e.preventDefault();

                    const itemId = document.getElementById('templateItemId').value;
                    const formData = new FormData();
                    formData.append('action', itemId ? 'update-service-item' : 'add-service-item');

                    if (itemId) formData.append('id', itemId);
                    formData.append('tab_key', document.getElementById('templateTabKey').value);
                    formData.append('item_name', document.getElementById('templateItemName').value.trim());
                    formData.append('item_variant', document.getElementById('templateItemVariant').value.trim());
                    formData.append('item_description', document.getElementById('templateItemDescription').value.trim());
                    formData.append('item_features', document.getElementById('templateItemFeatures').value.trim());
                    formData.append('item_image', document.getElementById('templateImagePath').value || '');
                    formData.append('item_image_2', document.getElementById('templateImagePath2').value || '');
                    formData.append('item_image_3', document.getElementById('templateImagePath3').value || '');
                    formData.append('display_order', document.getElementById('templateItemOrder').value || '0');

                    fetch(contentApi, { method: 'POST', body: formData })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                showContentFeedback(data.message || 'Failed to save service card', true);
                                return;
                            }
                            showContentFeedback(itemId ? 'Service card updated' : 'Service card added');
                            activeServiceTemplateTab = document.getElementById('templateTabKey').value;
                            selectedServiceTemplateId = null;
                            closeServiceTemplateModal();
                            prepareTemplateFormForNew(activeServiceTemplateTab, false);
                            loadManagedServiceItems();
                        })
                        .catch(() => showContentFeedback('Failed to save service card', true));
                });
            }

            // Modal close button handler
            const closeBtn = document.getElementById('closeServiceTemplateModal');
            if (closeBtn) {
                closeBtn.addEventListener('click', closeServiceTemplateModal);
            }

            // Close modal when clicking backdrop
            const modal = document.getElementById('serviceTemplateModal');
            const backdrop = document.querySelector('.service-template-modal-backdrop');
            if (backdrop) {
                backdrop.addEventListener('click', closeServiceTemplateModal);
            }

            // Close modal on ESC key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
                    closeServiceTemplateModal();
                }
            });
        }

        function closeServiceTemplateModal() {
            const modal = document.getElementById('serviceTemplateModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        function quickEditServiceItem(id) {
            const item = managedServiceItems.find(i => Number(i.id) === Number(id));
            if (!item) return;

            const newName = prompt('Service item name:', item.item_name || '');
            if (newName === null || !newName.trim()) return;

            const newVariant = prompt('Variant:', item.item_variant || '') ?? '';
            const newDescription = prompt('Description:', item.item_description || '') ?? '';
            const newFeatures = prompt('Features (use | as separator):', (item.item_features || '').replace(/\n/g, ' | ')) ?? '';

            const formData = new FormData();
            formData.append('action', 'update-service-item');
            formData.append('id', item.id);
            formData.append('tab_key', item.tab_key || 'stickers');
            formData.append('item_name', newName.trim());
            formData.append('item_variant', newVariant);
            formData.append('item_description', newDescription);
            formData.append('item_features', newFeatures.split('|').map(v => v.trim()).filter(Boolean).join('\n'));
            formData.append('item_image', item.item_image || '');
            formData.append('item_image_2', item.item_image_2 || '');
            formData.append('item_image_3', item.item_image_3 || '');
            formData.append('display_order', item.display_order || '0');

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to update service item', true);
                        return;
                    }
                    showContentFeedback('Service card updated');
                    loadManagedServiceItems();
                })
                .catch(() => showContentFeedback('Failed to update service item', true));
        }

        async function removeServiceItem(id) {
            const confirmed = await openActionModal({
                title: 'Delete Service Card',
                message: 'Delete this service card?',
                variant: 'danger',
                confirmText: 'Delete',
                cancelText: 'Cancel'
            });
            if (!confirmed) return;

            const formData = new FormData();
            formData.append('action', 'delete-service-item');
            formData.append('id', id);

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to delete service card', true);
                        return;
                    }
                    showContentFeedback('Service card deleted');
                    loadManagedServiceItems();
                })
                .catch(() => showContentFeedback('Failed to delete service card', true));
        }

        function quickEditProduct(id) {
            const item = managedProducts.find(p => Number(p.id) === Number(id));
            if (!item) return;

            const newName = prompt('Product name:', item.product_name || '');
            if (newName === null || !newName.trim()) return;

            const newDescription = prompt('Product description:', item.product_description || '') ?? '';

            const formData = new FormData();
            formData.append('action', 'update-product');
            formData.append('id', item.id);
            formData.append('product_name', newName.trim());
            formData.append('product_description', newDescription);
            formData.append('product_price', item.product_price || '0');
            formData.append('product_category', item.product_category || '');
            formData.append('product_image', item.product_image || '');
            formData.append('display_order', item.display_order || '0');

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to update product', true);
                        return;
                    }
                    showContentFeedback('Product updated');
                    loadManagedProducts();
                })
                .catch(() => showContentFeedback('Failed to update product', true));
        }

        async function removeManagedProduct(id) {
            const confirmed = await openActionModal({
                title: 'Delete Product',
                message: 'Delete this product?',
                variant: 'danger',
                confirmText: 'Delete',
                cancelText: 'Cancel'
            });
            if (!confirmed) return;

            const formData = new FormData();
            formData.append('action', 'delete-product');
            formData.append('id', id);

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to delete product', true);
                        return;
                    }
                    showContentFeedback('Product deleted');
                    loadManagedProducts();
                })
                .catch(() => showContentFeedback('Failed to delete product', true));
        }

        // ==========================================
        // NEW PRODUCT MANAGEMENT FUNCTIONS
        // ==========================================
        
        function openProductModal() {
            const modal = document.getElementById('productModal');
            if (modal) {
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeProductModal() {
            const modal = document.getElementById('productModal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
            resetProductForm();
        }

        function resetProductForm() {
            const form = document.getElementById('productForm');
            if (form) form.reset();
            document.getElementById('productId').value = '';
            document.getElementById('productImagePath').value = '';
            document.getElementById('productImagePreview').style.display = 'none';
            document.getElementById('deleteProductBtn').style.display = 'none';
        }

        function prepareNewProduct() {
            resetProductForm();
            document.getElementById('deleteProductBtn').style.display = 'none';
            openProductModal();
        }

        function editProduct(id) {
            const product = managedProducts.find(p => Number(p.id) === Number(id));
            if (!product) {
                showContentFeedback('Product not found', true);
                return;
            }

            // Populate form with product data
            document.getElementById('productId').value = product.id;
            document.getElementById('productName').value = product.product_name || '';
            document.getElementById('productCategory').value = product.product_category || '';
            document.getElementById('productPrice').value = product.product_price || '0';
            document.getElementById('productOrder').value = product.display_order || '0';
            document.getElementById('productDescription').value = product.product_description || '';
            document.getElementById('productImagePath').value = product.product_image || '';

            if (product.product_image) {
                const preview = document.getElementById('productImagePreview');
                preview.src = `../${product.product_image}`;
                preview.style.display = 'block';
            }

            document.getElementById('deleteProductBtn').style.display = 'inline-flex';
            openProductModal();
        }

        document.getElementById('addProductBtn')?.addEventListener('click', prepareNewProduct);

        document.getElementById('closeProductModal')?.addEventListener('click', closeProductModal);

        // Close modal when clicking outside
        document.getElementById('productModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeProductModal();
        });

        // Close modal on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('productModal');
                if (modal && modal.style.display === 'flex') {
                    closeProductModal();
                }
            }
        });

        document.getElementById('productForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const productId = document.getElementById('productId').value;
            const productName = document.getElementById('productName').value.trim();
            const productCategory = document.getElementById('productCategory').value.trim();
            const productPrice = document.getElementById('productPrice').value;
            const productOrder = document.getElementById('productOrder').value;
            const productDescription = document.getElementById('productDescription').value.trim();
            const productImage = document.getElementById('productImagePath').value;

            if (!productName) {
                showContentFeedback('Product name is required', true);
                return;
            }

            const formData = new FormData();
            formData.append('action', productId ? 'update-product' : 'add-product');
            if (productId) formData.append('id', productId);
            formData.append('product_name', productName);
            formData.append('product_category', productCategory);
            formData.append('product_price', productPrice || '0');
            formData.append('product_description', productDescription);
            formData.append('product_image', productImage);
            formData.append('display_order', productOrder || '0');

            try {
                const response = await fetch(contentApi, { method: 'POST', body: formData });
                const data = await response.json();

                if (!data.success) {
                    showContentFeedback(data.message || 'Failed to save product', true);
                    return;
                }

                showContentFeedback(productId ? 'Product updated successfully' : 'Product created successfully');
                closeProductModal();
                loadManagedProducts();
            } catch (error) {
                showContentFeedback('Error saving product', true);
                console.error(error);
            }
        });

        async function showProductDeleteConfirm(id) {
            const product = managedProducts.find(p => Number(p.id) === Number(id));
            if (!product) return;

            const confirmed = await openActionModal({
                title: 'Delete Product',
                message: `Delete product "${product.product_name}"?`,
                variant: 'danger',
                confirmText: 'Delete',
                cancelText: 'Cancel'
            });
            if (confirmed) {
                deleteProduct(id);
            }
        }

        document.getElementById('deleteProductBtn')?.addEventListener('click', async function() {
            const productId = document.getElementById('productId').value;
            if (!productId) return;

            const confirmed = await openActionModal({
                title: 'Delete Product',
                message: 'Are you sure you want to delete this product?',
                variant: 'danger',
                confirmText: 'Delete',
                cancelText: 'Cancel'
            });
            if (confirmed) {
                deleteProduct(productId);
            }
        });

        function deleteProduct(id) {
            const formData = new FormData();
            formData.append('action', 'delete-product');
            formData.append('id', id);

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to delete product', true);
                        return;
                    }
                    showContentFeedback('Product deleted successfully');
                    closeProductModal();
                    loadManagedProducts();
                })
                .catch(() => showContentFeedback('Failed to delete product', true));
        }

        let draggedProductCard = null;

        function setupProductCardDragDrop() {
            const cards = document.querySelectorAll('.product-editor-card');

            cards.forEach(card => {
                card.addEventListener('dragstart', (e) => {
                    draggedProductCard = card;
                    card.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                });

                card.addEventListener('dragend', () => {
                    draggedProductCard = null;
                    card.classList.remove('dragging');
                    document.querySelectorAll('.product-editor-card').forEach(c => c.classList.remove('drag-over'));
                });

                card.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    if (draggedProductCard && draggedProductCard !== card) {
                        card.classList.add('drag-over');
                    }
                });

                card.addEventListener('dragleave', () => {
                    card.classList.remove('drag-over');
                });

                card.addEventListener('drop', (e) => {
                    e.preventDefault();
                    if (draggedProductCard && draggedProductCard !== card) {
                        // Swap products in array
                        const draggedIndex = managedProducts.findIndex(p => p.id == draggedProductCard.dataset.productId);
                        const targetIndex = managedProducts.findIndex(p => p.id == card.dataset.productId);

                        if (draggedIndex !== -1 && targetIndex !== -1) {
                            [managedProducts[draggedIndex], managedProducts[targetIndex]] = [managedProducts[targetIndex], managedProducts[draggedIndex]];
                            renderProductsEditorGrid();
                            document.getElementById('saveProductOrderBtn').disabled = false;
                        }
                    }
                    card.classList.remove('drag-over');
                });
            });
        }

        document.getElementById('saveProductOrderBtn')?.addEventListener('click', function() {
            updateProductOrder();
        });

        function updateProductOrder() {
            const products = managedProducts.map((p, index) => ({
                id: p.id,
                display_order: index
            }));

            // Update each product's order
            const promises = products.map(p => {
                const formData = new FormData();
                formData.append('action', 'update-product');
                formData.append('id', p.id);
                formData.append('product_name', managedProducts.find(prod => prod.id == p.id).product_name);
                formData.append('product_description', managedProducts.find(prod => prod.id == p.id).product_description);
                formData.append('product_price', managedProducts.find(prod => prod.id == p.id).product_price);
                formData.append('product_category', managedProducts.find(prod => prod.id == p.id).product_category);
                formData.append('product_image', managedProducts.find(prod => prod.id == p.id).product_image);
                formData.append('display_order', p.display_order);

                return fetch(contentApi, { method: 'POST', body: formData }).then(r => r.json());
            });

            Promise.all(promises)
                .then(() => {
                    showContentFeedback('Product order updated successfully');
                    document.getElementById('saveProductOrderBtn').disabled = true;
                    loadManagedProducts();
                })
                .catch(() => showContentFeedback('Failed to update product order', true));
        }

        const productImageFile = document.getElementById('productImageFile');
        if (productImageFile) {
            productImageFile.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                const uploadData = new FormData();
                uploadData.append('action', 'upload-image');
                uploadData.append('image', file);

                fetch(contentApi, { method: 'POST', body: uploadData })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Image upload failed', true);
                            return;
                        }
                        document.getElementById('productImagePath').value = data.path || '';
                        showContentFeedback('Image uploaded');
                    })
                    .catch(() => showContentFeedback('Image upload failed', true));
            });
        }

        const serviceImageFile = document.getElementById('serviceImageFile');
        if (serviceImageFile) {
            serviceImageFile.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                const uploadData = new FormData();
                uploadData.append('action', 'upload-image');
                uploadData.append('image', file);

                fetch(contentApi, { method: 'POST', body: uploadData })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Service image upload failed', true);
                            return;
                        }
                        document.getElementById('serviceImagePath').value = data.path || '';
                        showContentFeedback('Service image uploaded');
                    })
                    .catch(() => showContentFeedback('Service image upload failed', true));
            });
        }

        const serviceImageFile2 = document.getElementById('serviceImageFile2');
        if (serviceImageFile2) {
            serviceImageFile2.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                const uploadData = new FormData();
                uploadData.append('action', 'upload-image');
                uploadData.append('image', file);

                fetch(contentApi, { method: 'POST', body: uploadData })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Service image 2 upload failed', true);
                            return;
                        }
                        document.getElementById('serviceImagePath2').value = data.path || '';
                        showContentFeedback('Service image 2 uploaded');
                    })
                    .catch(() => showContentFeedback('Service image 2 upload failed', true));
            });
        }

        const serviceImageFile3 = document.getElementById('serviceImageFile3');
        if (serviceImageFile3) {
            serviceImageFile3.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                const uploadData = new FormData();
                uploadData.append('action', 'upload-image');
                uploadData.append('image', file);

                fetch(contentApi, { method: 'POST', body: uploadData })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Service image 3 upload failed', true);
                            return;
                        }
                        document.getElementById('serviceImagePath3').value = data.path || '';
                        showContentFeedback('Service image 3 uploaded');
                    })
                    .catch(() => showContentFeedback('Service image 3 upload failed', true));
            });
        }

        function parseJsonSafe(value, fallback = {}) {
            if (!value) return fallback;
            try {
                return JSON.parse(value);
            } catch {
                return fallback;
            }
        }

        function stringifyItemsToPipeText(items = []) {
            if (!Array.isArray(items)) return '';
            return items
                .map(item => {
                    const name = (item && item.name ? String(item.name) : '').trim();
                    const detail = (item && item.detail ? String(item.detail) : '').trim();
                    if (!name || !detail) return '';
                    return `${name} | ${detail}`;
                })
                .filter(Boolean)
                .join('\n');
        }

        function defaultProductServiceCard() {
            return {
                name: '',
                detail: ''
            };
        }

        function renderProductServicesCardsEditor() {
            const list = document.getElementById('productServicesCardsList');
            if (!list) return;

            if (!productServicesCardsState.length) {
                list.innerHTML = `
                    <div class="product-services-card-editor">
                        <p class="helper" style="margin:0; color: var(--text-light);">No cards yet. Click <strong>Add Card</strong> to create your first product card.</p>
                    </div>
                `;
                return;
            }

            list.innerHTML = productServicesCardsState.map((card, index) => `
                <article class="product-services-card-editor" data-product-service-card-index="${index}">
                    <div class="product-services-card-editor-header">
                        <span class="product-services-card-index">ITEM ${(index + 1).toString().padStart(2, '0')}</span>
                        <div class="product-services-card-actions">
                            <button type="button" class="product-services-card-btn delete" data-card-remove>Remove</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Card Name</label>
                        <input type="text" data-card-field="name" value="${escapeHtml(card.name || '')}" placeholder="e.g., Billboards">
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label>Card Description</label>
                        <textarea data-card-field="detail" rows="3" placeholder="Describe this offering...">${escapeHtml(card.detail || '')}</textarea>
                    </div>
                </article>
            `).join('');
        }

        function parseItemsFromPipeText(value) {
            if (!value) return [];
            return String(value)
                .split(/\r?\n/)
                .map(line => line.trim())
                .filter(Boolean)
                .map(line => {
                    const parts = line.split('|').map(v => v.trim());
                    return {
                        name: parts[0] || '',
                        detail: parts.slice(1).join(' | ') || ''
                    };
                })
                .filter(item => item.name && item.detail);
        }

        function customEditorHeader(note) {
            return `<p class="custom-data-editor-note">${note}</p>`;
        }
        function renderCustomImageDropzone(field, label, path) {
            const preview = path ? `../${path}` : '';
            return `
                <div class="form-group">
                    <label>${label}</label>
                    <div class="custom-image-dropzone" data-image-dropzone>
                        <img src="${preview}" alt="${label}" style="${preview ? '' : 'display:none;'}">
                        <span>Drop image here or click to upload</span>
                        <input type="file" accept="image/*">
                        <input type="hidden" data-custom-field="${field}" value="${escapeHtml(path || '')}">
                    </div>
                </div>
            `;
        }

        function buildListRows(type, items = []) {
            return items.map((item, index) => {
                if (type === 'testimonials') {
                    return `
                        <div class="custom-data-row testimonial-card" data-list-row="testimonials" draggable="true">
                            <div class="card-header-testimonial">
                                <div class="drag-handle-icon" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></div>
                                <div class="card-title-info">Testimonial #${index + 1}</div>
                                <div class="section-entry-actions">
                                    <button type="button" class="custom-data-remove-btn" data-remove-row><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="field-row-inline">
                                    <div class="form-field-group">
                                        <label class="field-label"><i class="fas fa-user-circle"></i> Client Name</label>
                                        <input type="text" data-field="name" placeholder="e.g., Sarah Johnson" value="${escapeHtml(item.name || '')}">
                                    </div>
                                    <div class="form-field-group">
                                        <label class="field-label"><i class="fas fa-briefcase"></i> Role/Company</label>
                                        <input type="text" data-field="role" placeholder="e.g., CEO, TechStart Inc." value="${escapeHtml(item.role || '')}">
                                    </div>
                                </div>
                                <div class="form-field-group full-width">
                                    <label class="field-label"><i class="fas fa-image"></i> Profile Image (Optional)</label>
                                    <input type="text" data-field="image" placeholder="e.g., public/assets/images/client.jpg" value="${escapeHtml(item.image || '')}">
                                    <small class="helper-text">Leave empty for default avatar icon</small>
                                </div>
                                <div class="form-field-group full-width">
                                    <label class="field-label"><i class="fas fa-quote-left"></i> Testimonial Quote</label>
                                    <textarea data-field="quote" placeholder="What did your client say about your service?" rows="3">${escapeHtml(item.quote || '')}</textarea>
                                </div>
                            </div>
                        </div>
                    `;
                }
                if (type === 'faq') {
                    return `
                        <div class="custom-data-row faq-card" data-list-row="faq" draggable="true">
                            <div class="card-header-faq">
                                <div class="drag-handle-icon" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></div>
                                <div class="card-title-info">FAQ #${index + 1}</div>
                                <div class="section-entry-actions">
                                    <button type="button" class="custom-data-remove-btn" data-remove-row><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="form-field-group full-width">
                                    <label class="field-label"><i class="fas fa-question-circle"></i> Question</label>
                                    <input type="text" data-field="question" placeholder="Common question from customers..." value="${escapeHtml(item.question || '')}">
                                </div>
                                <div class="form-field-group full-width">
                                    <label class="field-label"><i class="fas fa-lightbulb"></i> Answer</label>
                                    <textarea data-field="answer" placeholder="Provide a clear and helpful answer..." rows="4">${escapeHtml(item.answer || '')}</textarea>
                                </div>
                            </div>
                        </div>
                    `;
                }
                return '';
            }).join('');
        }

        function renderSectionCustomDataEditor(sectionName, customData = {}) {
            const holder = document.getElementById('sectionCustomDataEditor');
            if (!holder) return;

            if (!sectionName) {
                holder.innerHTML = customEditorHeader('Select a section to edit additional template settings.');
                return;
            }

            if (sectionName === 'hero') {
                holder.innerHTML = `
                    ${customEditorHeader('Hero extras')}
                    <div class="form-group">
                        <label>Primary Button Text</label>
                        <input type="text" data-custom-field="primary_button_text" value="${escapeHtml(customData.primary_button_text || '')}">
                    </div>
                    <div class="form-group">
                        <label>Secondary Button Text</label>
                        <input type="text" data-custom-field="secondary_button_text" value="${escapeHtml(customData.secondary_button_text || '')}">
                    </div>
                    ${renderCustomImageDropzone('hero_logo', 'Hero Logo', customData.hero_logo || '')}
                `;
                return;
            }

            if (sectionName === 'mission-vision') {
                holder.innerHTML = `
                    ${customEditorHeader('Mission and vision card content')}
                    <div class="form-group"><label>Mission Title</label><input type="text" data-custom-field="mission_title" value="${escapeHtml(customData.mission_title || '')}"></div>
                    <div class="form-group"><label>Mission Description</label><textarea data-custom-field="mission_text">${escapeHtml(customData.mission_text || '')}</textarea></div>
                    <div class="form-group"><label>Mission Points (one per line)</label><textarea data-custom-field="mission_points">${escapeHtml((customData.mission_points || []).join('\n'))}</textarea></div>
                    <div class="form-group"><label>Vision Title</label><input type="text" data-custom-field="vision_title" value="${escapeHtml(customData.vision_title || '')}"></div>
                    <div class="form-group"><label>Vision Description</label><textarea data-custom-field="vision_text">${escapeHtml(customData.vision_text || '')}</textarea></div>
                    <div class="form-group"><label>Vision Points (one per line)</label><textarea data-custom-field="vision_points">${escapeHtml((customData.vision_points || []).join('\n'))}</textarea></div>
                `;
                return;
            }

            if (sectionName === 'testimonials') {
                const items = Array.isArray(customData.items) ? customData.items : [];
                holder.innerHTML = `
                    ${customEditorHeader('Manage testimonial cards')}
                    <div id="customTestimonialsList" class="custom-data-list">${buildListRows('testimonials', items)}</div>
                    <button type="button" class="custom-data-add-btn" data-add-row="testimonials">+ Add Testimonial</button>
                `;
                return;
            }

            if (sectionName === 'faq') {
                const items = Array.isArray(customData.items) ? customData.items : [];
                holder.innerHTML = `
                    ${customEditorHeader('Manage FAQ entries')}
                    <div id="customFaqList" class="custom-data-list">${buildListRows('faq', items)}</div>
                    <button type="button" class="custom-data-add-btn" data-add-row="faq">+ Add FAQ</button>
                `;
                return;
            }

            if (sectionName === 'cta') {
                holder.innerHTML = `
                    ${customEditorHeader('CTA controls')}
                    <div class="form-group"><label>Button Text</label><input type="text" data-custom-field="button_text" value="${escapeHtml(customData.button_text || '')}"></div>
                `;
                return;
            }

            if (sectionName === 'about') {
                holder.innerHTML = `
                    ${customEditorHeader('About section visual assets')}
                    ${renderCustomImageDropzone('about_image', 'About Main Image', customData.about_image || '')}
                `;
                return;
            }

            if (sectionName === 'branding') {
                holder.innerHTML = `
                    ${customEditorHeader('Global branding and logos across the website')}
                    <div class="form-group"><label>Site Brand Name</label><input type="text" data-custom-field="site_brand" value="${escapeHtml(customData.site_brand || '')}"></div>
                    ${renderCustomImageDropzone('nav_logo', 'Navbar Logo', customData.nav_logo || '')}
                    ${renderCustomImageDropzone('footer_logo', 'Footer Logo', customData.footer_logo || '')}
                    ${renderCustomImageDropzone('contact_logo', 'Contact Modal Logo', customData.contact_logo || '')}
                `;
                return;
            }

            if (sectionName === 'contact') {
                holder.innerHTML = `
                    ${customEditorHeader('Contact CTA controls')}
                    <div class="form-group"><label>Badge</label><input type="text" data-custom-field="badge" value="${escapeHtml(customData.badge || '')}"></div>
                    <div class="form-group"><label>Highlight Text</label><input type="text" data-custom-field="highlight" value="${escapeHtml(customData.highlight || '')}"></div>
                    <div class="form-group"><label>Button Text</label><input type="text" data-custom-field="button_text" value="${escapeHtml(customData.button_text || '')}"></div>
                    ${renderCustomImageDropzone('contact_logo', 'Contact Modal Logo', customData.contact_logo || '')}
                `;
                return;
            }

            if (sectionName === 'products') {
                holder.innerHTML = `
                    ${customEditorHeader('Division modal intros and list items. Use one line per item in format: Name | Detail')}
                    <div class="form-group"><label>Products Modal Intro</label><textarea data-custom-field="products_intro">${escapeHtml(customData.products_intro || '')}</textarea></div>
                    <div class="form-group"><label>Products Modal Items</label><textarea data-custom-field="products_items">${escapeHtml(customData.products_items || '')}</textarea></div>
                    <div class="form-group"><label>Services Modal Intro</label><textarea data-custom-field="services_intro">${escapeHtml(customData.services_intro || '')}</textarea></div>
                    <div class="form-group"><label>Services Modal Items</label><textarea data-custom-field="services_items">${escapeHtml(customData.services_items || '')}</textarea></div>
                `;
                return;
            }

            if (sectionName === 'footer') {
                holder.innerHTML = `
                    ${customEditorHeader('Footer identity and contact info')}
                    <div class="form-group"><label>Brand Name</label><input type="text" data-custom-field="brand_name" value="${escapeHtml(customData.brand_name || '')}"></div>
                    <div class="form-group"><label>Brand Description</label><textarea data-custom-field="brand_description">${escapeHtml(customData.brand_description || '')}</textarea></div>
                    <div class="form-group"><label>Address</label><input type="text" data-custom-field="address" value="${escapeHtml(customData.address || '')}"></div>
                    <div class="form-group"><label>Phone</label><input type="text" data-custom-field="phone" value="${escapeHtml(customData.phone || '')}"></div>
                    <div class="form-group"><label>Email</label><input type="text" data-custom-field="email" value="${escapeHtml(customData.email || '')}"></div>
                    <div class="form-group"><label>Copyright</label><input type="text" data-custom-field="copyright" value="${escapeHtml(customData.copyright || '')}"></div>
                    ${renderCustomImageDropzone('footer_logo', 'Footer Logo', customData.footer_logo || '')}
                `;
                return;
            }

            holder.innerHTML = customEditorHeader('No extra template fields for this section.');
        }

        function collectSectionCustomData(sectionName) {
            if (!sectionName) return {};

            if (sectionName === 'mission-vision') {
                return {
                    mission_title: (document.querySelector('[data-custom-field="mission_title"]')?.value || '').trim(),
                    mission_text: (document.querySelector('[data-custom-field="mission_text"]')?.value || '').trim(),
                    mission_points: (document.querySelector('[data-custom-field="mission_points"]')?.value || '').split(/\r?\n/).map(v => v.trim()).filter(Boolean),
                    vision_title: (document.querySelector('[data-custom-field="vision_title"]')?.value || '').trim(),
                    vision_text: (document.querySelector('[data-custom-field="vision_text"]')?.value || '').trim(),
                    vision_points: (document.querySelector('[data-custom-field="vision_points"]')?.value || '').split(/\r?\n/).map(v => v.trim()).filter(Boolean)
                };
            }

            if (sectionName === 'testimonials') {
                const rows = Array.from(document.querySelectorAll('[data-list-row="testimonials"]'));
                return {
                    items: rows.map(row => ({
                        name: (row.querySelector('[data-field="name"]')?.value || '').trim(),
                        role: (row.querySelector('[data-field="role"]')?.value || '').trim(),
                        quote: (row.querySelector('[data-field="quote"]')?.value || '').trim()
                    })).filter(item => item.quote)
                };
            }

            if (sectionName === 'faq') {
                const rows = Array.from(document.querySelectorAll('[data-list-row="faq"]'));
                return {
                    items: rows.map(row => ({
                        question: (row.querySelector('[data-field="question"]')?.value || '').trim(),
                        answer: (row.querySelector('[data-field="answer"]')?.value || '').trim()
                    })).filter(item => item.question && item.answer)
                };
            }

            const customData = {};
            document.querySelectorAll('[data-custom-field]').forEach(field => {
                const key = field.getAttribute('data-custom-field');
                customData[key] = (field.value || '').trim();
            });
            return customData;
        }
        function bindCustomEditorDropzones() {
            const dropzones = document.querySelectorAll('.custom-image-dropzone');
            dropzones.forEach(dropzone => {
                const fileInput = dropzone.querySelector('input[type="file"]');
                const hiddenInput = dropzone.querySelector('input[type="hidden"]');
                const preview = dropzone.querySelector('img');

                function handleUpload(file) {
                    if (!file || !hiddenInput) return;
                    const uploadData = new FormData();
                    uploadData.append('action', 'upload-image');
                    uploadData.append('image', file);

                    fetch(contentApi, { method: 'POST', body: uploadData })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                showContentFeedback(data.message || 'Image upload failed', true);
                                return;
                            }
                            hiddenInput.value = data.path || '';
                            if (preview && data.path) {
                                preview.src = `../${data.path}`;
                                preview.style.display = 'block';
                            }
                            showContentFeedback('Image uploaded');
                        })
                        .catch(() => showContentFeedback('Image upload failed', true));
                }

                dropzone.addEventListener('click', () => {
                    if (fileInput) fileInput.click();
                });

                if (fileInput) {
                    fileInput.addEventListener('change', e => {
                        const file = e.target.files && e.target.files[0];
                        handleUpload(file);
                    });
                }

                dropzone.addEventListener('dragover', e => {
                    e.preventDefault();
                    dropzone.classList.add('drag-over');
                });

                dropzone.addEventListener('dragleave', () => {
                    dropzone.classList.remove('drag-over');
                });

                dropzone.addEventListener('drop', e => {
                    e.preventDefault();
                    dropzone.classList.remove('drag-over');
                    const file = e.dataTransfer.files && e.dataTransfer.files[0];
                    handleUpload(file);
                });
            });
        }

        function bindCustomEditorRowDragging() {
            const editorHolder = document.getElementById('sectionCustomDataEditor');
            if (!editorHolder) return;

            let draggingRow = null;

            editorHolder.querySelectorAll('.custom-data-row[draggable="true"]').forEach(row => {
                row.addEventListener('dragstart', () => {
                    draggingRow = row;
                    row.classList.add('dragging');
                });

                row.addEventListener('dragend', () => {
                    row.classList.remove('dragging');
                    draggingRow = null;
                });

                row.addEventListener('dragover', e => {
                    e.preventDefault();
                });

                row.addEventListener('drop', e => {
                    e.preventDefault();
                    if (!draggingRow || draggingRow === row) return;

                    const parent = row.parentElement;
                    if (!parent || parent !== draggingRow.parentElement) return;

                    const rect = row.getBoundingClientRect();
                    const insertAfter = (e.clientY - rect.top) > rect.height / 2;
                    if (insertAfter) {
                        row.insertAdjacentElement('afterend', draggingRow);
                    } else {
                        row.insertAdjacentElement('beforebegin', draggingRow);
                    }
                });
            });
        }

        function bindSectionCustomEditorInteractions() {
            bindCustomEditorDropzones();
            bindCustomEditorRowDragging();
        }

        function setSectionEditorTab(tabKey) {
            document.querySelectorAll('.section-editor-btn').forEach(btn => {
                btn.classList.toggle('active', btn.getAttribute('data-section-editor') === tabKey);
            });

            const panelMap = {
                about: 'aboutEditorPanel',
                'mission-vision': 'missionVisionEditorPanel',
                testimonials: 'testimonialsEditorPanel',
                faq: 'faqEditorPanel'
            };

            Object.entries(panelMap).forEach(([key, panelId]) => {
                const panel = document.getElementById(panelId);
                if (panel) {
                    panel.style.display = key === tabKey ? 'block' : 'none';
                }
            });
        }

        function collectTestimonialsItems() {
            return Array.from(document.querySelectorAll('#customTestimonialsList [data-list-row="testimonials"]'))
                .map(row => ({
                    name: (row.querySelector('[data-field="name"]')?.value || '').trim(),
                    role: (row.querySelector('[data-field="role"]')?.value || '').trim(),
                    image: (row.querySelector('[data-field="image"]')?.value || '').trim(),
                    quote: (row.querySelector('[data-field="quote"]')?.value || '').trim()
                }))
                .filter(item => item.quote);
        }

        function collectFaqItems() {
            return Array.from(document.querySelectorAll('#customFaqList [data-list-row="faq"]'))
                .map(row => ({
                    question: (row.querySelector('[data-field="question"]')?.value || '').trim(),
                    answer: (row.querySelector('[data-field="answer"]')?.value || '').trim()
                }))
                .filter(item => item.question && item.answer);
        }

        function loadSectionEditorData(sectionName) {
            return fetch(`${contentApi}?action=get-content&section=${encodeURIComponent(sectionName)}`)
                .then(response => response.json())
                .then(data => (data && data.data) ? data.data : null)
                .catch(() => null);
        }

        function saveSectionEditorData(payload) {
            const formData = new FormData();
            formData.append('action', 'update-content');
            formData.append('section_name', payload.section_name || '');
            formData.append('section_title', payload.section_title || '');
            formData.append('section_description', payload.section_description || '');
            formData.append('hero_title', payload.hero_title || '');
            formData.append('hero_subtitle', payload.hero_subtitle || '');
            formData.append('about_text', payload.about_text || '');
            formData.append('custom_data', payload.custom_data || '{}');
            return fetch(contentApi, { method: 'POST', body: formData }).then(response => response.json());
        }

        function bindSectionEditorRows() {
            const setupListBindings = (listEl) => {
                if (!listEl || listEl.dataset.bound) return;
                listEl.dataset.bound = 'true';

                let draggingRow = null;

                listEl.addEventListener('click', e => {
                    const removeBtn = e.target.closest('[data-remove-row]');
                    if (!removeBtn) return;
                    const row = removeBtn.closest('.custom-data-row');
                    if (row) row.remove();
                });

                listEl.addEventListener('dragstart', e => {
                    const row = e.target.closest('.custom-data-row');
                    if (!row) return;
                    draggingRow = row;
                    row.classList.add('dragging');
                });

                listEl.addEventListener('dragend', e => {
                    const row = e.target.closest('.custom-data-row');
                    if (row) row.classList.remove('dragging');
                    draggingRow = null;
                });

                listEl.addEventListener('dragover', e => {
                    e.preventDefault();
                });

                listEl.addEventListener('drop', e => {
                    e.preventDefault();
                    const targetRow = e.target.closest('.custom-data-row');
                    if (!draggingRow || !targetRow || draggingRow === targetRow) return;

                    const rect = targetRow.getBoundingClientRect();
                    const insertAfter = (e.clientY - rect.top) > rect.height / 2;
                    if (insertAfter) {
                        targetRow.insertAdjacentElement('afterend', draggingRow);
                    } else {
                        targetRow.insertAdjacentElement('beforebegin', draggingRow);
                    }
                });
            };

            setupListBindings(document.getElementById('customTestimonialsList'));
            setupListBindings(document.getElementById('customFaqList'));
        }

        function renderAboutSliderPreview() {
            const preview = document.getElementById('aboutSliderAdminPreview');
            if (!preview) return;

            if (!aboutSliderImages.length) {
                preview.innerHTML = '<div class="about-slider-preview-empty">No slider images yet. Upload at least one image to preview the carousel.</div>';
                return;
            }

            if (aboutSliderPreviewIndex >= aboutSliderImages.length) {
                aboutSliderPreviewIndex = 0;
            }

            const activeItem = aboutSliderImages[aboutSliderPreviewIndex];
            const caption = escapeHtml(activeItem.image_caption || '');
            preview.innerHTML = `
                <div class="about-slider-preview-stage">
                    <img src="../${escapeHtml(activeItem.image_path || '')}" alt="About slider preview">
                    ${caption ? `<div class="about-slider-preview-caption">${caption}</div>` : ''}
                </div>
                <div class="about-slider-preview-controls">
                    <button type="button" data-preview-nav="prev"><i class="fas fa-chevron-left"></i> Prev</button>
                    <button type="button" data-preview-nav="next">Next <i class="fas fa-chevron-right"></i></button>
                </div>
            `;

            const prev = preview.querySelector('[data-preview-nav="prev"]');
            const next = preview.querySelector('[data-preview-nav="next"]');
            if (prev) {
                prev.onclick = () => {
                    aboutSliderPreviewIndex = (aboutSliderPreviewIndex - 1 + aboutSliderImages.length) % aboutSliderImages.length;
                    renderAboutSliderPreview();
                };
            }
            if (next) {
                next.onclick = () => {
                    aboutSliderPreviewIndex = (aboutSliderPreviewIndex + 1) % aboutSliderImages.length;
                    renderAboutSliderPreview();
                };
            }
        }

        function renderAboutSliderItems() {
            const list = document.getElementById('aboutSliderItemsList');
            if (!list) return;

            if (!aboutSliderImages.length) {
                list.innerHTML = '<div class="about-slider-item-empty">No images uploaded yet.</div>';
                renderAboutSliderPreview();
                return;
            }

            list.innerHTML = aboutSliderImages.map((item, index) => `
                <article class="about-slider-item" draggable="true" data-slider-id="${item.id}">
                    <div class="about-slider-item-thumb">
                        <img src="../${escapeHtml(item.image_path || '')}" alt="Slider image ${index + 1}">
                    </div>
                    <div class="about-slider-item-meta">
                        <input type="text" data-slider-caption placeholder="Image caption (optional)" value="${escapeHtml(item.image_caption || '')}">
                        <small>Position ${index + 1}</small>
                    </div>
                    <div class="about-slider-item-actions">
                        <span class="drag-icon" title="Drag to reorder"><i class="fas fa-grip-vertical"></i></span>
                        <button type="button" data-delete-slider-id="${item.id}" title="Delete image"><i class="fas fa-trash"></i></button>
                    </div>
                </article>
            `).join('');

            renderAboutSliderPreview();
        }

        function bindAboutSliderListEvents() {
            const list = document.getElementById('aboutSliderItemsList');
            if (!list || list.dataset.bound === 'true') return;
            list.dataset.bound = 'true';

            list.addEventListener('input', e => {
                const captionInput = e.target.closest('[data-slider-caption]');
                if (!captionInput) return;
                const row = captionInput.closest('[data-slider-id]');
                if (!row) return;

                const id = Number(row.getAttribute('data-slider-id') || 0);
                const item = aboutSliderImages.find(img => Number(img.id) === id);
                if (item) {
                    item.image_caption = captionInput.value;
                }
                if (aboutSliderImages[aboutSliderPreviewIndex] && Number(aboutSliderImages[aboutSliderPreviewIndex].id) === id) {
                    renderAboutSliderPreview();
                }
            });

            list.addEventListener('click', e => {
                const deleteBtn = e.target.closest('[data-delete-slider-id]');
                if (deleteBtn) {
                    const id = Number(deleteBtn.getAttribute('data-delete-slider-id') || 0);
                    if (id > 0) {
                        deleteAboutSliderImage(id);
                    }
                    return;
                }

                const row = e.target.closest('[data-slider-id]');
                if (!row) return;
                const id = Number(row.getAttribute('data-slider-id') || 0);
                const nextIndex = aboutSliderImages.findIndex(img => Number(img.id) === id);
                if (nextIndex >= 0) {
                    aboutSliderPreviewIndex = nextIndex;
                    renderAboutSliderPreview();
                }
            });

            list.addEventListener('dragstart', e => {
                const row = e.target.closest('[data-slider-id]');
                if (!row) return;
                row.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.getAttribute('data-slider-id') || '');
            });

            list.addEventListener('dragend', e => {
                const row = e.target.closest('[data-slider-id]');
                if (row) row.classList.remove('dragging');
            });

            list.addEventListener('dragover', e => {
                e.preventDefault();
            });

            list.addEventListener('drop', e => {
                e.preventDefault();
                const targetRow = e.target.closest('[data-slider-id]');
                if (!targetRow) return;

                const draggedId = Number(e.dataTransfer.getData('text/plain') || 0);
                const targetId = Number(targetRow.getAttribute('data-slider-id') || 0);
                if (!draggedId || !targetId || draggedId === targetId) return;

                const fromIndex = aboutSliderImages.findIndex(img => Number(img.id) === draggedId);
                const toIndex = aboutSliderImages.findIndex(img => Number(img.id) === targetId);
                if (fromIndex < 0 || toIndex < 0) return;

                const [moved] = aboutSliderImages.splice(fromIndex, 1);
                aboutSliderImages.splice(toIndex, 0, moved);
                aboutSliderPreviewIndex = Math.max(0, aboutSliderImages.findIndex(img => Number(img.id) === draggedId));
                renderAboutSliderItems();
            });
        }

        async function uploadAboutSliderImages(fileList) {
            const files = Array.from(fileList || []);
            if (!files.length) return;

            try {
                for (const file of files) {
                    const uploadData = new FormData();
                    uploadData.append('action', 'upload-image');
                    uploadData.append('image', file);

                    const uploadResponse = await fetch(contentApi, { method: 'POST', body: uploadData });
                    const uploadResult = await uploadResponse.json();
                    if (!uploadResult.success || !uploadResult.path) {
                        throw new Error(uploadResult.message || 'Image upload failed');
                    }

                    const sliderData = new FormData();
                    sliderData.append('action', 'add-about-slider-image');
                    sliderData.append('image_path', uploadResult.path);
                    sliderData.append('image_caption', (file.name || '').replace(/\.[^.]+$/, ''));

                    const createResponse = await fetch(contentApi, { method: 'POST', body: sliderData });
                    const createResult = await createResponse.json();
                    if (!createResult.success) {
                        throw new Error(createResult.message || 'Failed to save slider image');
                    }
                }

                showContentFeedback('Slider images uploaded');
                loadAboutSliderImagesAdmin();
            } catch (error) {
                showContentFeedback(error.message || 'Failed to upload slider images', true);
            }
        }

        function bindAboutSliderUploadZone() {
            const uploadZone = document.getElementById('aboutSliderUploadZone');
            const input = document.getElementById('aboutSliderImageInput');
            if (!uploadZone || !input || uploadZone.dataset.bound === 'true') return;

            uploadZone.dataset.bound = 'true';

            uploadZone.addEventListener('click', () => input.click());

            input.addEventListener('change', () => {
                uploadAboutSliderImages(input.files);
                input.value = '';
            });

            uploadZone.addEventListener('dragover', e => {
                e.preventDefault();
                uploadZone.classList.add('drag-over');
            });

            uploadZone.addEventListener('dragleave', () => {
                uploadZone.classList.remove('drag-over');
            });

            uploadZone.addEventListener('drop', e => {
                e.preventDefault();
                uploadZone.classList.remove('drag-over');
                uploadAboutSliderImages(e.dataTransfer.files || []);
            });
        }

        function loadAboutSliderImagesAdmin() {
            fetch(`${contentApi}?action=get-about-slider`)
                .then(response => response.json())
                .then(data => {
                    if (!data.success || !Array.isArray(data.data)) {
                        aboutSliderImages = [];
                    } else {
                        aboutSliderImages = data.data
                            .map(item => ({
                                id: Number(item.id || 0),
                                image_path: item.image_path || '',
                                image_caption: item.image_caption || '',
                                display_order: Number(item.display_order || 0)
                            }))
                            .filter(item => item.id > 0 && item.image_path)
                            .sort((a, b) => a.display_order - b.display_order);
                    }
                    aboutSliderPreviewIndex = 0;
                    renderAboutSliderItems();
                })
                .catch(() => {
                    aboutSliderImages = [];
                    renderAboutSliderItems();
                });
        }

        function saveAboutSliderOrderAndCaptions() {
            const payload = aboutSliderImages.map((item, index) => ({
                id: Number(item.id || 0),
                display_order: index,
                image_caption: (item.image_caption || '').trim()
            })).filter(item => item.id > 0);

            const formData = new FormData();
            formData.append('action', 'reorder-about-slider-images');
            formData.append('images', JSON.stringify(payload));

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to save slider order', true);
                        return;
                    }
                    showContentFeedback('About slider updated');
                    loadAboutSliderImagesAdmin();
                })
                .catch(() => showContentFeedback('Failed to save slider order', true));
        }

        function deleteAboutSliderImage(id) {
            if (!window.confirm('Delete this slider image?')) {
                return;
            }

            const formData = new FormData();
            formData.append('action', 'delete-about-slider-image');
            formData.append('id', String(id));

            fetch(contentApi, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to delete slider image', true);
                        return;
                    }
                    showContentFeedback('Slider image deleted');
                    loadAboutSliderImagesAdmin();
                })
                .catch(() => showContentFeedback('Failed to delete slider image', true));
        }

        function initSectionEditors() {
            document.querySelectorAll('.section-editor-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    setSectionEditorTab(btn.getAttribute('data-section-editor'));
                });
            });

            setSectionEditorTab('about');

            // About
            const aboutForm = document.getElementById('aboutSectionForm');
            if (aboutForm) {
                loadSectionEditorData('about').then(section => {
                    if (!section) return;
                    document.getElementById('aboutSectionTitleInput').value = section.section_title || '';
                    document.getElementById('aboutSectionSubtitleInput').value = section.hero_subtitle || '';
                    document.getElementById('aboutLeadTitleInput').value = section.hero_title || '';
                    document.getElementById('aboutLeadTextInput').value = section.section_description || '';
                    document.getElementById('aboutBodyTextInput').value = section.about_text || '';
                    aboutSectionCustomData = parseJsonSafe(section.custom_data, {});

                    const stats = Array.isArray(aboutSectionCustomData.about_stats) ? aboutSectionCustomData.about_stats : [];
                    const statDefaults = [
                        { value: '500+', label: 'Happy Clients' },
                        { value: '8+', label: 'Years Experience' },
                        { value: '50+', label: 'Team Members' },
                        { value: '98%', label: 'Success Rate' }
                    ];

                    const stat1 = stats[0] || statDefaults[0];
                    const stat2 = stats[1] || statDefaults[1];
                    const stat3 = stats[2] || statDefaults[2];
                    const stat4 = stats[3] || statDefaults[3];

                    document.getElementById('aboutDescriptionTagInput').value = aboutSectionCustomData.about_description_tag || 'Why clients choose us';
                    document.getElementById('aboutStatValue1').value = stat1.value || '';
                    document.getElementById('aboutStatLabel1').value = stat1.label || '';
                    document.getElementById('aboutStatValue2').value = stat2.value || '';
                    document.getElementById('aboutStatLabel2').value = stat2.label || '';
                    document.getElementById('aboutStatValue3').value = stat3.value || '';
                    document.getElementById('aboutStatLabel3').value = stat3.label || '';
                    document.getElementById('aboutStatValue4').value = stat4.value || '';
                    document.getElementById('aboutStatLabel4').value = stat4.label || '';
                });

                bindAboutSliderUploadZone();
                bindAboutSliderListEvents();
                loadAboutSliderImagesAdmin();

                const saveSliderButton = document.getElementById('saveAboutSliderOrderBtn');
                if (saveSliderButton && saveSliderButton.dataset.bound !== 'true') {
                    saveSliderButton.dataset.bound = 'true';
                    saveSliderButton.addEventListener('click', saveAboutSliderOrderAndCaptions);
                }

                aboutForm.addEventListener('submit', e => {
                    e.preventDefault();

                    const aboutStats = [
                        {
                            value: document.getElementById('aboutStatValue1').value.trim(),
                            label: document.getElementById('aboutStatLabel1').value.trim()
                        },
                        {
                            value: document.getElementById('aboutStatValue2').value.trim(),
                            label: document.getElementById('aboutStatLabel2').value.trim()
                        },
                        {
                            value: document.getElementById('aboutStatValue3').value.trim(),
                            label: document.getElementById('aboutStatLabel3').value.trim()
                        },
                        {
                            value: document.getElementById('aboutStatValue4').value.trim(),
                            label: document.getElementById('aboutStatLabel4').value.trim()
                        }
                    ].filter(item => item.value && item.label);

                    const aboutCustomDataPayload = {
                        ...(aboutSectionCustomData || {}),
                        about_description_tag: document.getElementById('aboutDescriptionTagInput').value.trim(),
                        about_stats: aboutStats
                    };

                    saveSectionEditorData({
                        section_name: 'about',
                        section_title: document.getElementById('aboutSectionTitleInput').value.trim(),
                        hero_subtitle: document.getElementById('aboutSectionSubtitleInput').value.trim(),
                        hero_title: document.getElementById('aboutLeadTitleInput').value.trim(),
                        section_description: document.getElementById('aboutLeadTextInput').value.trim(),
                        about_text: document.getElementById('aboutBodyTextInput').value.trim(),
                        custom_data: JSON.stringify(aboutCustomDataPayload)
                    }).then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Failed to save About section', true);
                            return;
                        }
                        aboutSectionCustomData = aboutCustomDataPayload;
                        showContentFeedback('About section saved');
                    }).catch(() => showContentFeedback('Failed to save About section', true));
                });
            }

            // Mission and Vision
            const missionForm = document.getElementById('missionVisionSectionForm');
            if (missionForm) {
                loadSectionEditorData('mission-vision').then(section => {
                    if (!section) return;
                    document.getElementById('missionVisionSectionTitleInput').value = section.section_title || '';
                    const customData = parseJsonSafe(section.custom_data, {});
                    document.getElementById('missionTitleInput').value = customData.mission_title || '';
                    document.getElementById('missionTextInput').value = customData.mission_text || '';
                    document.getElementById('missionPointsInput').value = (customData.mission_points || []).join('\n');
                    document.getElementById('visionTitleInput').value = customData.vision_title || '';
                    document.getElementById('visionTextInput').value = customData.vision_text || '';
                    document.getElementById('visionPointsInput').value = (customData.vision_points || []).join('\n');
                });

                missionForm.addEventListener('submit', e => {
                    e.preventDefault();
                    const customData = {
                        mission_title: document.getElementById('missionTitleInput').value.trim(),
                        mission_text: document.getElementById('missionTextInput').value.trim(),
                        mission_points: document.getElementById('missionPointsInput').value.split(/\r?\n/).map(v => v.trim()).filter(Boolean),
                        vision_title: document.getElementById('visionTitleInput').value.trim(),
                        vision_text: document.getElementById('visionTextInput').value.trim(),
                        vision_points: document.getElementById('visionPointsInput').value.split(/\r?\n/).map(v => v.trim()).filter(Boolean)
                    };

                    saveSectionEditorData({
                        section_name: 'mission-vision',
                        section_title: document.getElementById('missionVisionSectionTitleInput').value.trim(),
                        custom_data: JSON.stringify(customData)
                    }).then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Failed to save Mission & Vision', true);
                            return;
                        }
                        showContentFeedback('Mission & Vision saved');
                    }).catch(() => showContentFeedback('Failed to save Mission & Vision', true));
                });
            }

            // Testimonials
            const testimonialsForm = document.getElementById('testimonialsSectionForm');
            if (testimonialsForm) {
                const addTestimonialBtn = document.getElementById('addTestimonialRowBtn');
                if (addTestimonialBtn) {
                    addTestimonialBtn.addEventListener('click', () => {
                        const list = document.getElementById('customTestimonialsList');
                        if (!list) return;
                        list.insertAdjacentHTML('beforeend', buildListRows('testimonials', [{ name: '', role: '', image: '', quote: '' }]));
                        bindSectionEditorRows();
                    });
                }

                loadSectionEditorData('testimonials').then(section => {
                    if (!section) return;
                    document.getElementById('testimonialsSectionTitleInput').value = section.section_title || '';
                    document.getElementById('testimonialsSectionSubtitleInput').value = section.hero_subtitle || '';
                    const customData = parseJsonSafe(section.custom_data, {});
                    const list = document.getElementById('customTestimonialsList');
                    if (list) {
                        list.innerHTML = buildListRows('testimonials', Array.isArray(customData.items) ? customData.items : []);
                        bindSectionEditorRows();
                    }
                });

                testimonialsForm.addEventListener('submit', e => {
                    e.preventDefault();
                    const customData = { items: collectTestimonialsItems() };
                    saveSectionEditorData({
                        section_name: 'testimonials',
                        section_title: document.getElementById('testimonialsSectionTitleInput').value.trim(),
                        hero_subtitle: document.getElementById('testimonialsSectionSubtitleInput').value.trim(),
                        custom_data: JSON.stringify(customData)
                    }).then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Failed to save Testimonials', true);
                            return;
                        }
                        showContentFeedback('Testimonials saved');
                    }).catch(() => showContentFeedback('Failed to save Testimonials', true));
                });
            }

            // FAQ
            const faqForm = document.getElementById('faqSectionForm');
            if (faqForm) {
                const addFaqBtn = document.getElementById('addFaqRowBtn');
                if (addFaqBtn) {
                    addFaqBtn.addEventListener('click', () => {
                        const list = document.getElementById('customFaqList');
                        if (!list) return;
                        list.insertAdjacentHTML('beforeend', buildListRows('faq', [{ question: '', answer: '' }]));
                        bindSectionEditorRows();
                    });
                }

                loadSectionEditorData('faq').then(section => {
                    if (!section) return;
                    document.getElementById('faqSectionTitleInput').value = section.section_title || '';
                    document.getElementById('faqSectionSubtitleInput').value = section.hero_subtitle || '';
                    const customData = parseJsonSafe(section.custom_data, {});
                    const list = document.getElementById('customFaqList');
                    if (list) {
                        list.innerHTML = buildListRows('faq', Array.isArray(customData.items) ? customData.items : []);
                        bindSectionEditorRows();
                    }
                });

                faqForm.addEventListener('submit', e => {
                    e.preventDefault();
                    const customData = { items: collectFaqItems() };
                    saveSectionEditorData({
                        section_name: 'faq',
                        section_title: document.getElementById('faqSectionTitleInput').value.trim(),
                        hero_subtitle: document.getElementById('faqSectionSubtitleInput').value.trim(),
                        custom_data: JSON.stringify(customData)
                    }).then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Failed to save FAQ', true);
                            return;
                        }
                        showContentFeedback('FAQ saved');
                    }).catch(() => showContentFeedback('Failed to save FAQ', true));
                });
            }
        }

        function loadProductServicesEditor() {
            const form = document.getElementById('productServicesModalForm');
            if (!form) return;

            loadSectionEditorData('products').then(section => {
                productServicesSectionState = section || {
                    section_name: 'products',
                    section_title: '',
                    section_description: '',
                    hero_title: '',
                    hero_subtitle: '',
                    about_text: '',
                    custom_data: ''
                };

                const customData = parseJsonSafe(productServicesSectionState.custom_data, {});
                const items = parseItemsFromPipeText(customData.products_modal_items || customData.products_items || '');

                document.getElementById('productServicesModalTitleInput').value = customData.products_modal_title || 'Our Product and Services';
                document.getElementById('productServicesModalActionLabelInput').value = customData.products_modal_action_label || 'View Details';
                productServicesCardsState = items.length
                    ? items.map(item => ({ name: item.name || '', detail: item.detail || '' }))
                    : parseItemsFromPipeText(productServicesDefaultItemsText);

                renderProductServicesCardsEditor();
            });
        }

        function loadVideoEditor() {
            const form = document.getElementById('videoSectionForm');
            if (!form) return;

            loadSectionEditorData('video').then(section => {
                videoSectionState = section || {
                    section_name: 'video',
                    section_title: 'Homepage Video',
                    section_description: 'Homepage video reveal content',
                    hero_title: '',
                    hero_subtitle: '',
                    about_text: '',
                    custom_data: ''
                };

                const customData = parseJsonSafe(videoSectionState.custom_data, {});
                const fileInput = document.getElementById('homepageVideoFileInput');
                if (fileInput) fileInput.value = '';

                const currentFileLabel = document.getElementById('homepageVideoCurrentFile');
                if (currentFileLabel) {
                    const currentVideoPath = (customData.video_src || '').trim();
                    currentFileLabel.textContent = currentVideoPath
                        ? `Current uploaded file: ${currentVideoPath.split('/').pop()}`
                        : 'No video uploaded yet.';
                }
            });

            if (form.dataset.bound === 'true') return;
            form.dataset.bound = 'true';

            const fileInput = document.getElementById('homepageVideoFileInput');
            if (fileInput && fileInput.dataset.bound !== 'true') {
                fileInput.dataset.bound = 'true';
                fileInput.addEventListener('change', () => {
                    const file = fileInput.files && fileInput.files[0];
                    if (!file) return;

                    const uploadData = new FormData();
                    uploadData.append('action', 'upload-video');
                    uploadData.append('video', file);

                    fetch(contentApi, { method: 'POST', body: uploadData })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                showContentFeedback(data.message || 'Video upload failed', true);
                                fileInput.value = '';
                                return;
                            }

                            videoSectionState = videoSectionState || {
                                section_name: 'video',
                                section_title: 'Homepage Video',
                                section_description: 'Homepage video reveal content',
                                hero_title: '',
                                hero_subtitle: '',
                                about_text: '',
                                custom_data: ''
                            };
                            videoSectionState.custom_data = JSON.stringify({
                                video_src: data.path || '',
                                video_poster: defaultVideoPoster,
                                video_description: defaultVideoDescription
                            });

                            const currentFileLabel = document.getElementById('homepageVideoCurrentFile');
                            if (currentFileLabel) {
                                currentFileLabel.textContent = data.path
                                    ? `Current uploaded file: ${data.path.split('/').pop()}`
                                    : 'No video uploaded yet.';
                            }

                            showContentFeedback('Video uploaded and saved');
                        })
                        .catch(() => {
                            showContentFeedback('Video upload failed', true);
                            fileInput.value = '';
                        });
                });
            }

            form.addEventListener('submit', e => {
                e.preventDefault();
            });
        }

        function initProductServicesEditor() {
            const form = document.getElementById('productServicesModalForm');
            if (!form) return;

            const cardsList = document.getElementById('productServicesCardsList');
            const addCardBtn = document.getElementById('addProductServicesCardBtn');

            loadProductServicesEditor();

            if (addCardBtn && addCardBtn.dataset.bound !== 'true') {
                addCardBtn.dataset.bound = 'true';
                addCardBtn.addEventListener('click', () => {
                    productServicesCardsState.push(defaultProductServiceCard());
                    renderProductServicesCardsEditor();
                });
            }

            if (cardsList && cardsList.dataset.bound !== 'true') {
                cardsList.dataset.bound = 'true';

                cardsList.addEventListener('input', e => {
                    const field = e.target.closest('[data-card-field]');
                    if (!field) return;
                    const cardEl = field.closest('[data-product-service-card-index]');
                    if (!cardEl) return;

                    const index = Number(cardEl.getAttribute('data-product-service-card-index'));
                    const key = field.getAttribute('data-card-field');
                    if (Number.isNaN(index) || !productServicesCardsState[index] || !key) return;

                    productServicesCardsState[index][key] = field.value;
                });

                cardsList.addEventListener('click', e => {
                    const cardEl = e.target.closest('[data-product-service-card-index]');
                    if (!cardEl) return;
                    const index = Number(cardEl.getAttribute('data-product-service-card-index'));
                    if (Number.isNaN(index) || !productServicesCardsState[index]) return;

                    const removeBtn = e.target.closest('[data-card-remove]');
                    if (removeBtn) {
                        productServicesCardsState.splice(index, 1);
                        renderProductServicesCardsEditor();
                        return;
                    }
                });
            }

            form.addEventListener('submit', e => {
                e.preventDefault();

                const sectionState = productServicesSectionState || {
                    section_name: 'products',
                    section_title: '',
                    section_description: '',
                    hero_title: '',
                    hero_subtitle: '',
                    about_text: '',
                    custom_data: ''
                };

                const existingCustomData = parseJsonSafe(sectionState.custom_data, {});
                const modalTitle = document.getElementById('productServicesModalTitleInput').value.trim();
                const detailsLabel = document.getElementById('productServicesModalActionLabelInput').value.trim();
                const parsedItems = productServicesCardsState
                    .map(item => ({
                        name: (item?.name || '').trim(),
                        detail: (item?.detail || '').trim()
                    }))
                    .filter(item => item.name && item.detail);

                if (!parsedItems.length) {
                    showContentFeedback('Please add at least one card with name and description', true);
                    return;
                }

                const customDataPayload = {
                    ...existingCustomData,
                    products_modal_title: modalTitle || 'Our Product and Services',
                    products_modal_action_label: detailsLabel || 'View Details',
                    products_modal_items: stringifyItemsToPipeText(parsedItems),
                    products_items: stringifyItemsToPipeText(parsedItems)
                };

                saveSectionEditorData({
                    section_name: 'products',
                    section_title: sectionState.section_title || '',
                    section_description: sectionState.section_description || '',
                    hero_title: sectionState.hero_title || '',
                    hero_subtitle: sectionState.hero_subtitle || '',
                    about_text: sectionState.about_text || '',
                    custom_data: JSON.stringify(customDataPayload)
                }).then(data => {
                    if (!data.success) {
                        showContentFeedback(data.message || 'Failed to save Product and Services content', true);
                        return;
                    }

                    productServicesSectionState = {
                        ...sectionState,
                        custom_data: JSON.stringify(customDataPayload)
                    };
                    showContentFeedback('Product and Services content saved');
                }).catch(() => showContentFeedback('Failed to save Product and Services content', true));
            });
        }

        initSectionEditors();
        loadVideoEditor();
        initProductServicesEditor();

        const serviceItemForm = document.getElementById('serviceItemForm');
        if (serviceItemForm) {
            serviceItemForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(serviceItemForm);
                formData.append('action', 'add-service-item');

                fetch(contentApi, { method: 'POST', body: formData })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            showContentFeedback(data.message || 'Failed to save service card', true);
                            return;
                        }
                        showContentFeedback('Service card saved');
                        serviceItemForm.reset();
                        document.getElementById('serviceImagePath').value = '';
                        document.getElementById('serviceImagePath2').value = '';
                        document.getElementById('serviceImagePath3').value = '';
                        loadManagedServiceItems();
                    })
                    .catch(() => showContentFeedback('Failed to save service card', true));
            });
        }

        // Delete quote
        async function deleteQuote(id) {
            const confirmed = await openActionModal({
                title: 'Delete Quote Request',
                message: 'Are you sure you want to delete this quote request?',
                variant: 'danger',
                confirmText: 'Delete',
                cancelText: 'Cancel'
            });
            if (confirmed) {
                // Backend support for delete can be added later
            }
        }

        // Delete contact
        async function deleteContact(id) {
            const confirmed = await openActionModal({
                title: 'Delete Contact Message',
                message: 'Are you sure you want to delete this contact message?',
                variant: 'danger',
                confirmText: 'Delete',
                cancelText: 'Cancel'
            });
            if (confirmed) {
                // Backend support for delete can be added later
            }
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Format service type
        function formatServiceType(type) {
            return type.split('-').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }

        // Initialize modal close handlers (defer until modal exists)
        function initModalHandlers() {
            const closeBtn = document.getElementById('closeModal');
            const modal = document.getElementById('detailModal');
            
            if (closeBtn && modal) {
                closeBtn.addEventListener('click', function() {
                    modal.style.display = 'none';
                });

                modal.addEventListener('click', function(e) {
                    if (e.target.id === 'detailModal') {
                        this.style.display = 'none';
                    }
                });
                console.log('✓ Modal handlers initialized');
            } else {
                console.warn('Modal elements not found yet, retrying...');
                setTimeout(initModalHandlers, 100);
            }
        }
        
        // Initialize after short delay to ensure DOM is ready
        setTimeout(initModalHandlers, 200);

        function initDashboardQuickActions() {
            document.querySelectorAll('[data-go-tab]').forEach(button => {
                button.addEventListener('click', () => {
                    const tab = button.getAttribute('data-go-tab');
                    const menuLink = document.querySelector(`.sidebar-menu a[data-tab="${tab}"]`);
                    if (menuLink) {
                        menuLink.click();
                    }
                });
            });
        }

        function initializePasswordToggles() {
            document.querySelectorAll('.settings-password-toggle').forEach(button => {
                button.addEventListener('click', () => {
                    const targetId = button.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = button.querySelector('i');

                    if (!input || !icon) return;

                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    icon.classList.toggle('fa-eye', !show);
                    icon.classList.toggle('fa-eye-slash', show);
                    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    button.setAttribute('title', show ? 'Hide password' : 'Show password');
                });
            });
        }

        function initializeConfirmPasswordValidation() {
            const newPasswordInput = document.getElementById('newPassword');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const confirmPasswordHint = document.getElementById('confirmPasswordHint');
            const submitBtn = document.querySelector('#changePasswordForm .settings-submit-btn');

            if (!newPasswordInput || !confirmPasswordInput || !confirmPasswordHint) return;

            const updateConfirmState = () => {
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                confirmPasswordInput.classList.remove('match-valid', 'match-invalid');
                confirmPasswordHint.classList.remove('match', 'mismatch');
                confirmPasswordHint.textContent = '';

                if (submitBtn) {
                    submitBtn.disabled = false;
                }

                if (!confirmPassword || !newPassword) {
                    return;
                }

                if (newPassword === confirmPassword) {
                    confirmPasswordInput.classList.add('match-valid');
                    confirmPasswordHint.classList.add('match');
                    confirmPasswordHint.textContent = 'Passwords match';
                } else {
                    confirmPasswordInput.classList.add('match-invalid');
                    confirmPasswordHint.classList.add('mismatch');
                    confirmPasswordHint.textContent = 'Passwords do not match';
                    if (submitBtn) {
                        submitBtn.disabled = true;
                    }
                }
            };

            newPasswordInput.addEventListener('input', updateConfirmState);
            confirmPasswordInput.addEventListener('input', updateConfirmState);
        }

        // Sidebar navigation
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all links
                document.querySelectorAll('.sidebar-menu a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                // Get tab name
                const tabName = this.getAttribute('data-tab');

                // Update page title
                const titles = {
                    'dashboard': 'Dashboard',
                    'quotes': 'Quote Requests',
                    'contacts': 'Contact Messages',
                    'content': 'Content Management',
                    'settings': 'Settings'
                };

                const descriptions = {
                    'dashboard': 'Overview of your business metrics and activity',
                    'quotes': 'Manage and track all customer quote requests',
                    'contacts': 'View and respond to customer contact inquiries',
                    'content': 'Manage products, images, and section content',
                    'settings': 'Configure dashboard and system settings'
                };

                document.getElementById('pageTitle').textContent = titles[tabName] || 'Dashboard';
                document.getElementById('pageSubtitle').textContent = descriptions[tabName] || 'Overview of your business metrics and activity';

                // Show appropriate content
                if (tabName === 'dashboard') {
                    document.getElementById('dashboardStats').style.display = 'grid';
                    document.getElementById('dashboardPanel').style.display = 'block';
                    document.querySelector('.admin-tabs').style.display = 'none';
                } else {
                    document.getElementById('dashboardStats').style.display = 'none';
                    document.getElementById('dashboardPanel').style.display = 'none';
                    document.querySelector('.admin-tabs').style.display = 'block';

                    // Hide all tabs
                    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));

                    // Show selected tab
                    document.getElementById(tabName + 'Tab').classList.add('active');

                    if (tabName === 'content') {
                        loadManagedProducts();
                        loadManagedServiceItems();

                        const activeTopTab = document.querySelector('#contentManagerTopTabs .content-nav-btn.active')
                            || document.querySelector('#contentManagerTopTabs .content-nav-btn[data-tab="sections"]');
                        if (activeTopTab) {
                            const targetId = activeTopTab.getAttribute('data-target') || 'sectionsPanel';
                            const targetTab = activeTopTab.getAttribute('data-tab') || 'sections';
                            openContentManagerPanel(targetId, targetTab, activeTopTab);
                        }
                    }
                }
            });
        });

        // Initial load
        loadData();
        loadAdminSettings();
        initializeServiceTemplateEditor();
        initDashboardQuickActions();
        initGlobalChartControls();
        initializePasswordToggles();
        initializeConfirmPasswordValidation();
        initDashboardToolbar();
        initScrollRevealAnimations();

        // Debug function - call this in browser console to check session
        window.debugAdminSession = function() {
            console.log('=== ADMIN SESSION DEBUG ===');
            console.log('localStorage.adminSession:', localStorage.getItem('adminSession'));
            console.log('sessionStorage.adminSession:', sessionStorage.getItem('adminSession'));
            const session = getAdminSession();
            console.log('Parsed session object:', session);
            if (session) {
                console.log('admin_id:', session.admin_id);
                console.log('email:', session.email);
            }
        };

        // Refresh data every 30 seconds
        setInterval(loadData, 30000);
    </script>

    <!-- Modal for viewing details -->
    <div id="detailModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 99999; display: none; background: rgba(0, 0, 0, 0.7); align-items: center; justify-content: center; flex-direction: column; padding: 20px;">
        <div style="background: white; padding: 40px; border-radius: 12px; max-width: 700px; width: 100%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #e5e7eb;">
                <h3 id="modalTitle" style="margin: 0; font-size: 1.8rem; color: #1e40af; font-weight: 600;">Details</h3>
                <button id="closeModal" style="background: none; border: none; font-size: 2.5rem; cursor: pointer; color: #999; padding: 0; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; hover: color #333;">&times;</button>
            </div>
            <div id="modalBody" style="color: #333; line-height: 1.8; font-size: 1rem;"></div>
        </div>
    </div>
</body>
</html>

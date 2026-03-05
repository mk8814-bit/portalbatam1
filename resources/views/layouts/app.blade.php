<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Batam') - Sistem Informasi Pariwisata</title>
    <meta name="description" content="Portal Batam - Sistem informasi pariwisata untuk memudahkan wisatawan mencari destinasi wisata di Batam">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #8B6914;
            --primary-light: #C4A35A;
            --primary-lighter: #E8D5A3;
            --primary-lightest: #F5ECD7;
            --secondary: #FFFFFF;
            --bg-warm: #FFF8F0;
            --bg-cream: #FFFBF5;
            --text-dark: #2D1B00;
            --text-medium: #5C4A32;
            --text-light: #8B7355;
            --accent-gold: #D4A843;
            --accent-bronze: #CD7F32;
            --success: #2E7D32;
            --warning: #F57F17;
            --danger: #C62828;
            --info: #1565C0;
            --shadow-sm: 0 1px 3px rgba(139,105,20,0.08);
            --shadow-md: 0 4px 12px rgba(139,105,20,0.12);
            --shadow-lg: 0 8px 32px rgba(139,105,20,0.16);
            --shadow-xl: 0 16px 48px rgba(139,105,20,0.20);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-warm);
            color: var(--text-dark);
            min-height: 100vh;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
        }

        /* ======================== */
        /* SIDEBAR NAVIGATION */
        /* ======================== */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #2D1B00 0%, #4A3000 50%, #5C3D00 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            overflow-y: auto;
            transition: var(--transition);
            box-shadow: 4px 0 24px rgba(0,0,0,0.2);
        }

        .sidebar-brand {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-brand h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-gold);
            letter-spacing: 1px;
        }

        .sidebar-brand p {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.6);
            margin-top: 4px;
            font-family: 'Inter', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .sidebar-user {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-gold), var(--accent-bronze));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-user-info h4 {
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            color: white;
        }

        .sidebar-user-info span {
            font-size: 0.7rem;
            color: var(--accent-gold);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            padding: 16px 12px;
        }

        .sidebar-nav-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: rgba(255,255,255,0.4);
            padding: 12px 16px 8px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            font-size: 0.9rem;
            margin-bottom: 2px;
            font-family: 'Inter', sans-serif;
        }

        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(212,168,67,0.15);
            color: var(--accent-gold);
        }

        .sidebar-link.active {
            background: rgba(212,168,67,0.2);
            border-left: 3px solid var(--accent-gold);
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: auto;
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .sidebar-footer .logout-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: #ff7b7b;
            text-decoration: none;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            font-size: 0.9rem;
            background: none;
            border: none;
            cursor: pointer;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .sidebar-footer .logout-btn:hover {
            background: rgba(255,123,123,0.15);
        }

        /* ======================== */
        /* MAIN CONTENT */
        /* ======================== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            min-height: 100vh;
        }

        .topbar {
            padding: 20px 32px;
            background: white;
            border-bottom: 1px solid var(--primary-lightest);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            background: rgba(255,255,255,0.95);
        }

        .topbar h2 {
            font-size: 1.5rem;
            color: var(--text-dark);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar .notification-badge {
            position: relative;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--primary-lightest);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .topbar .notification-badge:hover {
            background: var(--primary-lighter);
            transform: scale(1.05);
        }

        .topbar .notification-badge .badge-count {
            position: absolute;
            top: -2px;
            right: -2px;
            background: var(--danger);
            color: white;
            font-size: 0.65rem;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
        }

        .content-area {
            padding: 32px;
        }

        /* ======================== */
        /* STAT CARDS */
        /* ======================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(139,105,20,0.06);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent-gold));
            opacity: 0;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 16px;
        }

        .stat-card .stat-icon.gold { background: rgba(212,168,67,0.12); color: var(--accent-gold); }
        .stat-card .stat-icon.green { background: rgba(46,125,50,0.12); color: var(--success); }
        .stat-card .stat-icon.blue { background: rgba(21,101,192,0.12); color: var(--info); }
        .stat-card .stat-icon.orange { background: rgba(245,127,23,0.12); color: var(--warning); }
        .stat-card .stat-icon.brown { background: rgba(139,105,20,0.12); color: var(--primary); }

        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
        }

        .stat-card .stat-label {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 4px;
        }

        /* ======================== */
        /* CARDS / PANELS */
        /* ======================== */
        .panel {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(139,105,20,0.06);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--primary-lightest);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-header h3 {
            font-size: 1.15rem;
            color: var(--text-dark);
        }

        .panel-body {
            padding: 24px;
        }

        /* ======================== */
        /* TABLES */
        /* ======================== */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead th {
            background: var(--bg-cream);
            padding: 14px 16px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-light);
            font-weight: 600;
            border-bottom: 2px solid var(--primary-lightest);
            font-family: 'Inter', sans-serif;
        }

        table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(139,105,20,0.06);
            font-size: 0.9rem;
            color: var(--text-medium);
        }

        table tbody tr {
            transition: var(--transition);
        }

        table tbody tr:hover {
            background: var(--bg-cream);
        }

        /* ======================== */
        /* BUTTONS */
        /* ======================== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #43A047);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46,125,50,0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning), #FF8F00);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #E53935);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(198,40,40,0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary-lighter);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-lightest);
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 0.8rem;
        }

        .btn-xs {
            padding: 4px 10px;
            font-size: 0.75rem;
        }

        .btn-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ======================== */
        /* BADGES */
        /* ======================== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        .badge-pending { background: #FFF3E0; color: #E65100; }
        .badge-reviewing { background: #E3F2FD; color: #1565C0; }
        .badge-approved { background: #E8F5E9; color: #2E7D32; }
        .badge-rejected { background: #FFEBEE; color: #C62828; }
        .badge-paid { background: #E8F5E9; color: #2E7D32; }
        .badge-active { background: #E8F5E9; color: #2E7D32; }
        .badge-inactive { background: #FFEBEE; color: #C62828; }
        .badge-role {
            background: linear-gradient(135deg, var(--primary-lightest), var(--primary-lighter));
            color: var(--primary);
        }

        /* ======================== */
        /* FORMS */
        /* ======================== */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-medium);
            margin-bottom: 6px;
            font-family: 'Inter', sans-serif;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--primary-lightest);
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            color: var(--text-dark);
            background: white;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(139,105,20,0.1);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%238B7355' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 20px;
            padding-right: 40px;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        /* ======================== */
        /* DESTINATION CARDS */
        /* ======================== */
        .dest-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .dest-card {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid rgba(139,105,20,0.06);
            transition: var(--transition);
        }

        .dest-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
        }

        .dest-card-img {
            height: 200px;
            background: linear-gradient(135deg, var(--primary-lighter), var(--primary-lightest));
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dest-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dest-card-img .placeholder-icon {
            font-size: 3rem;
            color: var(--primary-light);
            opacity: 0.5;
        }

        .dest-card-img .dest-category {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(45,27,0,0.7);
            backdrop-filter: blur(10px);
            color: var(--accent-gold);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
        }

        .dest-card-img .dest-favorite {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.9);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .dest-card-img .dest-favorite:hover {
            transform: scale(1.15);
        }

        .dest-card-img .dest-favorite.favorited {
            background: #C62828;
            color: white;
        }

        .dest-card-body {
            padding: 20px;
        }

        .dest-card-body h4 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .dest-card-body .dest-location {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .dest-card-body .dest-desc {
            font-size: 0.85rem;
            color: var(--text-medium);
            margin-bottom: 16px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .dest-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-top: 1px solid var(--primary-lightest);
            background: var(--bg-cream);
        }

        .dest-price {
            font-family: 'Inter', sans-serif;
        }

        .dest-price .price-label {
            font-size: 0.7rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .dest-price .price-value {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--primary);
        }

        .dest-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            color: var(--accent-gold);
            font-size: 0.85rem;
        }

        /* ======================== */
        /* SEARCH BAR */
        /* ======================== */
        .search-container {
            background: white;
            border-radius: var(--radius-xl);
            padding: 8px;
            box-shadow: var(--shadow-md);
            display: flex;
            gap: 8px;
            margin-bottom: 32px;
            border: 2px solid var(--primary-lightest);
        }

        .search-container input {
            flex: 1;
            border: none;
            padding: 14px 20px;
            font-size: 1rem;
            background: transparent;
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
        }

        .search-container input:focus {
            outline: none;
        }

        .search-container select {
            border: none;
            padding: 14px 16px;
            font-size: 0.9rem;
            background: var(--bg-cream);
            border-radius: var(--radius-md);
            color: var(--text-medium);
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .search-container select:focus {
            outline: none;
        }

        .search-container .search-btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }

        .search-container .search-btn:hover {
            transform: scale(1.02);
            box-shadow: var(--shadow-md);
        }

        /* ======================== */
        /* MODAL */
        /* ======================== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.2s ease;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: var(--radius-lg);
            max-width: 560px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: var(--shadow-xl);
            animation: slideUp 0.3s ease;
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--primary-lightest);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.2rem;
            color: var(--text-dark);
        }

        .modal-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg-cream);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .modal-close:hover {
            background: var(--primary-lightest);
            color: var(--text-dark);
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--primary-lightest);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* ======================== */
        /* NOTIFICATIONS */
        /* ======================== */
        .notif-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .notif-item {
            padding: 16px 20px;
            border-bottom: 1px solid var(--primary-lightest);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .notif-item:hover {
            background: var(--bg-cream);
        }

        .notif-item.unread {
            background: rgba(212,168,67,0.06);
            border-left: 3px solid var(--accent-gold);
        }

        .notif-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent-gold);
            flex-shrink: 0;
            margin-top: 6px;
        }

        .notif-content h5 {
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .notif-content p {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .notif-time {
            font-size: 0.7rem;
            color: var(--text-light);
            white-space: nowrap;
            margin-left: auto;
        }

        /* ======================== */
        /* ALERTS */
        /* ======================== */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background: #E8F5E9;
            color: #2E7D32;
            border-left: 4px solid #2E7D32;
        }

        .alert-error {
            background: #FFEBEE;
            color: #C62828;
            border-left: 4px solid #C62828;
        }

        .alert-warning {
            background: #FFF3E0;
            color: #E65100;
            border-left: 4px solid #E65100;
        }

        .alert-info {
            background: #E3F2FD;
            color: #1565C0;
            border-left: 4px solid #1565C0;
        }

        /* ======================== */
        /* RATING STARS  */
        /* ======================== */
        .stars {
            display: flex;
            gap: 4px;
        }

        .stars i {
            color: #DDD;
            cursor: pointer;
            font-size: 1.3rem;
            transition: var(--transition);
        }

        .stars i.active, .stars i:hover {
            color: var(--accent-gold);
            transform: scale(1.1);
        }

        /* ======================== */
        /* ANIMATIONS */
        /* ======================== */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* ======================== */
        /* UTILITIES */
        /* ======================== */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .mb-3 { margin-bottom: 24px; }
        .d-flex { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-1 { gap: 8px; }
        .gap-2 { gap: 16px; }
        .flex-wrap { flex-wrap: wrap; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.3;
        }

        .empty-state p {
            font-size: 1rem;
        }

        /* ======================== */
        /* RESPONSIVE */
        /* ======================== */
        @media (max-width: 1024px) {
            .sidebar {
                width: 240px;
            }
            .main-content {
                margin-left: 240px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .content-area {
                padding: 16px;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            .dest-grid {
                grid-template-columns: 1fr;
            }
            .search-container {
                flex-wrap: wrap;
            }
            .search-container input,
            .search-container select,
            .search-container .search-btn {
                width: 100%;
            }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-cream);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary-lighter);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-light);
        }

        /* Tab styles */
        .tabs {
            display: flex;
            gap: 4px;
            background: var(--bg-cream);
            padding: 4px;
            border-radius: var(--radius-md);
            margin-bottom: 24px;
        }

        .tab-btn {
            flex: 1;
            padding: 10px 20px;
            border: none;
            background: transparent;
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Inter', sans-serif;
            color: var(--text-light);
        }

        .tab-btn.active {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h1><i class="fas fa-compass"></i> Portal Batam</h1>
                <p>Pariwisata</p>
            </div>

            <div class="sidebar-user">
                <div class="sidebar-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="sidebar-user-info">
                    <h4>{{ Auth::user()->name }}</h4>
                    <span>{{ str_replace('_', ' ', Auth::user()->role) }}</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                @yield('sidebar-menu')
            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <div class="d-flex align-center gap-2">
                    <button class="notification-badge" id="menuToggle" style="display:none;" onclick="document.getElementById('sidebar').classList.toggle('open')">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2>@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="topbar-actions">
                    @yield('topbar-actions')
                </div>
            </div>

            <div class="content-area">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Auto-hide alerts
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });

        // Mobile menu toggle
        if (window.innerWidth <= 768) {
            document.getElementById('menuToggle').style.display = 'flex';
        }
        window.addEventListener('resize', () => {
            document.getElementById('menuToggle').style.display = window.innerWidth <= 768 ? 'flex' : 'none';
        });

        // Modal functions
        function openModal(id) {
            document.getElementById(id).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close modal on outside click
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

        // Tab switching
        function switchTab(tabGroup, tabName) {
            document.querySelectorAll(`[data-tab-group="${tabGroup}"] .tab-btn`).forEach(btn => {
                btn.classList.toggle('active', btn.dataset.tab === tabName);
            });
            document.querySelectorAll(`[data-tab-content-group="${tabGroup}"]`).forEach(content => {
                content.classList.toggle('active', content.dataset.tabContent === tabName);
            });
        }

        // Number formatting
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }
    </script>

    @yield('scripts')
</body>
</html>

<!doctype html>
@php $theme = auth()->check() ? auth()->user()->theme : 'light'; @endphp
<html lang="en" data-bs-theme="{{ $theme }}" data-theme="{{ $theme }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>

    <link rel="icon" href="{{ asset('favicon/favicon_jenius.ico') }}" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon_jenius_32x32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon/favicon_jenius_64x64.png') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('favicon/favicon_jenius_192x192.png') }}">

    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet">

    <style>
        :root {
            --primary-green: #10b981;
            --light-green: #d1fae5;
            --dark-green: #059669;
            --hover-green: #ecfdf5;
            --sidebar-width: 300px;
            --sidebar-collapsed-width: 80px;
            --topbar-height: 70px;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --border-color: #e2e8f0;

        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.08);
            border-right: 1px solid var(--border-color);
        }

        .sidebar-logo-img {
            height: 90px;
            /* sesuaikan ukurannya */
            width: auto;
            display: block;
        }

        /* Logo switching */
        .sidebar-logo-full {
            display: block;
        }

        .sidebar-logo-icon {
            display: none;
            height: 44px;
            width: auto;
        }

        .sidebar.collapsed .sidebar-logo-full {
            display: none;
        }

        .sidebar.collapsed .sidebar-logo-icon {
            display: block;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
            height: var(--topbar-height);
            background: #ffffff;
        }

        /* Nav icon center saat collapsed */
        .sidebar.collapsed .nav-item {
            margin: 4px 6px;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px 0;
            width: 100%;
        }

        .sidebar.collapsed .nav-link i {
            font-size: 20px;
            min-width: unset;
            margin: 0;
        }

        /* Footer saat collapsed */
        .sidebar.collapsed .sidebar-footer {
            padding: 12px 6px;
            display: flex;
            justify-content: center;
        }

        .sidebar.collapsed .user-profile {
            justify-content: center;
            padding: 8px 0;
            width: 100%;
            gap: 0;
        }

        /* Header saat collapsed */
        .sidebar.collapsed .sidebar-header {
            justify-content: left;
            padding: 0 20px;
            gap: 0;
            height: var(--topbar-height);
        }

        .sidebar.collapsed .sidebar-logo {
            justify-content: center;
            flex: 1;
        }

        .sidebar.collapsed .sidebar-toggle {
            display: flex;
            flex-shrink: 0;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 700;
            font-size: 20px;
            transition: all 0.3s;
        }

        .sidebar-logo i {
            font-size: 28px;
            color: var(--primary-green);
        }

        .sidebar.collapsed .sidebar-logo-text {
            display: none;
        }

        .sidebar-toggle {
            background: var(--hover-green);
            border: 1px solid var(--light-green);
            color: var(--primary-green);
            width: 36px;
            height: 36px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .sidebar-toggle:hover {
            background: var(--light-green);
            transform: scale(1.05);
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            padding: 20px 0;
            overflow-y: auto;
            height: calc(100vh - var(--topbar-height) - 80px);
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .nav-item {
            margin: 4px 12px;
            position: relative;
        }

        /* Tooltip for collapsed sidebar */
        .nav-item[data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--text-dark);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            z-index: 1001;
        }

        .sidebar.collapsed .nav-item[data-tooltip]:hover::after {
            opacity: 1;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--text-gray);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s;
            gap: 12px;
            font-weight: 500;
            font-size: 14px;
            position: relative;
            cursor: pointer;
        }

        .nav-link:hover {
            background: var(--hover-green);
            color: var(--primary-green);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .nav-link i {
            font-size: 18px;
            min-width: 20px;
            transition: transform 0.3s;
        }

        .nav-link:hover i {
            transform: scale(1.1);
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 12px;
        }

        /* Submenu Indicator */
        .submenu-indicator {
            margin-left: auto;
            font-size: 12px;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .nav-link.menu-open .submenu-indicator {
            transform: rotate(90deg);
        }

        .sidebar.collapsed .submenu-indicator {
            display: none;
        }

        /* Submenu Styles */
        .sidebar-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #f8fafc;
            border-radius: 8px;
            margin: 4px 0;
        }

        .sidebar-submenu.show {
            max-height: 70vh;
            overflow-y: auto;
        }

        .submenu-item {
            border-bottom: 1px solid #e2e8f0;
        }

        .submenu-item:last-child {
            border-bottom: none;
        }

        .submenu-item .nav-link {
            padding-left: 48px;
            font-size: 13px;
            font-weight: 500;
        }

        .submenu-item .nav-link:hover {
            background-color: var(--hover-green);
            color: var(--primary-green);
        }

        .submenu-item .nav-link.active {
            background: var(--light-green);
            color: var(--primary-green);
            box-shadow: none;
            font-weight: 600;
        }

        /* Nested Submenu */
        .submenu-item.has-nested-submenu .nav-link {
            position: relative;
        }

        .sidebar-nested-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #f1f5f9;
            border-radius: 6px;
            margin: 4px 0 4px 12px;
        }

        .sidebar-nested-submenu.show {
            max-height: 60vh;
            overflow-y: auto;
        }

        /* Custom scrollbar for sidebar submenus */
        .sidebar-submenu::-webkit-scrollbar,
        .sidebar-nested-submenu::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-submenu::-webkit-scrollbar-track,
        .sidebar-nested-submenu::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-submenu::-webkit-scrollbar-thumb,
        .sidebar-nested-submenu::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 2px;
        }
        .sidebar-submenu::-webkit-scrollbar-thumb:hover,
        .sidebar-nested-submenu::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .nested-submenu-item {
            border-bottom: 1px solid #e2e8f0;
        }

        .nested-submenu-item:last-child {
            border-bottom: none;
        }

        .nested-submenu-item .nav-link {
            padding-left: 64px;
            font-size: 12px;
        }

        .nested-submenu-item .nav-link:hover {
            background-color: #e0f2fe;
            color: var(--primary-green);
        }

        .nested-submenu-item .nav-link.active {
            background: #bae6fd;
            color: var(--primary-green);
        }

        .sidebar.collapsed .sidebar-submenu,
        .sidebar.collapsed .sidebar-nested-submenu {
            display: none;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 16px;
            border-top: 1px solid var(--border-color);
            background: #ffffff;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px;
            border-radius: 10px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .user-profile:hover {
            background: var(--hover-green);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
        }

        .sidebar.collapsed .user-info {
            display: none;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--text-dark);
        }

        .user-role {
            font-size: 12px;
            color: var(--text-gray);
        }

        /* Main Wrapper - FIXED */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
            width: calc(100% - var(--sidebar-width));
        }

        .main-wrapper.expanded {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        /* Topbar */
        .topbar {
            background: white;
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
            border-bottom: 1px solid var(--border-color);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-left h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .breadcrumb-custom {
            background: none;
            padding: 0;
            margin: 0;
            font-size: 13px;
        }

        .breadcrumb-custom .breadcrumb-item {
            color: var(--text-gray);
        }

        .breadcrumb-custom .breadcrumb-item.active {
            color: var(--primary-green);
        }

        .breadcrumb-custom a {
            color: var(--text-gray);
            text-decoration: none;
        }

        .breadcrumb-custom a:hover {
            color: var(--primary-green);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            border: 1px solid var(--border-color);
        }

        .topbar-icon:hover {
            background: var(--hover-green);
            color: var(--primary-green);
            border-color: var(--light-green);
        }

        .topbar-icon .badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 10px;
            font-weight: 600;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            margin-top: 8px;
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 10px 12px;
            transition: all 0.2s;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: var(--hover-green);
            color: var(--primary-green);
        }

        .content {
            padding: 30px;
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--hover-green);
            color: var(--primary-green);
            border: 1px solid var(--light-green);
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .mobile-menu-btn {
                display: flex !important;
            }

            .topbar-left h1 {
                font-size: 18px;
            }

            .content {
                padding: 20px;
            }
        }

        /* Additional Styles */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 20px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
        }

        .stats-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .stats-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stats-icon.green {
            background: var(--light-green);
            color: var(--primary-green);
        }

        .btn-success {
            background: var(--primary-green);
            border-color: var(--primary-green);
        }

        .btn-success:hover {
            background: var(--dark-green);
            border-color: var(--dark-green);
        }

        .text-gray-800 {
            color: var(--text-dark) !important;
        }

        /* PERBAIKAN: Table dan Card responsive terhadap sidebar */
        .table-responsive {
            transition: all 0.3s ease;
        }

        /* DataTables wrapper juga perlu smooth transition */
        .dataTables_wrapper {
            transition: all 0.3s ease;
        }

        .select2-container--bootstrap-5 .select2-selection {
            border-color: var(--border-color);
            border-radius: 6px;
            font-size: 14px;
            min-height: 38px;
        }

        .select2-container--bootstrap-5 .select2-selection--single {
            padding: 6px 12px;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
        }

        .select2-container--bootstrap-5 .select2-dropdown {
            border-color: var(--primary-green);
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: var(--primary-green) !important;
        }

        .select2-container--bootstrap-5 .select2-search__field:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.15rem rgba(16, 185, 129, 0.2);
        }

        /* Sesuaikan lebar agar mengikuti parent */
        .select2-container {
            width: 100% !important;
        }

        /* ========== DARK MODE VARIABLES ========== */
        [data-theme="dark"] {
            --primary-green: #10b981;
            --light-green: #064e3b;
            --dark-green: #059669;
            --hover-green: #022c22;
            --text-dark: #f1f5f9;
            --text-gray: #94a3b8;
            --border-color: #334155;
        }

        /* Layout */
        [data-theme="dark"] body {
            background-color: #0f172a;
        }

        [data-theme="dark"] .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border-right-color: #334155;
        }

        [data-theme="dark"] .sidebar-header {
            background: #1e293b;
            border-bottom-color: #334155;
        }

        [data-theme="dark"] .sidebar-footer {
            background: #1e293b;
            border-top-color: #334155;
        }

        [data-theme="dark"] .sidebar-logo {
            color: var(--primary-green);
        }

        [data-theme="dark"] .sidebar-toggle {
            background: #022c22;
            border-color: #064e3b;
            color: var(--primary-green);
        }

        [data-theme="dark"] .sidebar-toggle:hover {
            background: #064e3b;
        }

        /* Sidebar Nav */
        [data-theme="dark"] .nav-link {
            color: #94a3b8;
        }

        [data-theme="dark"] .nav-link:hover {
            background: #022c22;
            color: var(--primary-green);
        }

        [data-theme="dark"] .sidebar-submenu {
            background-color: #0f172a;
        }

        [data-theme="dark"] .sidebar-nested-submenu {
            background-color: #0c1423;
        }

        [data-theme="dark"] .submenu-item {
            border-bottom-color: #334155;
        }

        [data-theme="dark"] .nested-submenu-item {
            border-bottom-color: #334155;
        }

        [data-theme="dark"] .submenu-item .nav-link.active {
            background: #064e3b;
            color: #10b981;
        }

        [data-theme="dark"] .sidebar-nav::-webkit-scrollbar-track {
            background: #1e293b;
        }

        [data-theme="dark"] .sidebar-nav::-webkit-scrollbar-thumb {
            background: #475569;
        }

        /* Topbar */
        [data-theme="dark"] .topbar {
            background: #1e293b;
            border-bottom-color: #334155;
        }

        [data-theme="dark"] .topbar-left h1 {
            color: #f1f5f9;
        }

        [data-theme="dark"] .topbar-icon {
            background: #0f172a;
            border-color: #334155;
            color: #94a3b8;
        }

        [data-theme="dark"] .topbar-icon:hover {
            background: #022c22;
            color: var(--primary-green);
            border-color: #064e3b;
        }

        /* Dropdown */
        [data-theme="dark"] .dropdown-menu {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .dropdown-item {
            color: #cbd5e1;
        }

        [data-theme="dark"] .dropdown-item:hover {
            background: #022c22;
            color: var(--primary-green);
        }

        [data-theme="dark"] .dropdown-divider {
            border-color: #334155;
        }

        /* Cards */
        [data-theme="dark"] .card {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .card-header {
            background: #1e293b;
            border-bottom-color: #334155;
            color: #f1f5f9;
        }

        /* User profile */
        [data-theme="dark"] .user-profile:hover {
            background: #022c22;
        }

        [data-theme="dark"] .user-name {
            color: #f1f5f9;
        }

        [data-theme="dark"] .user-role {
            color: #94a3b8;
        }

        /* Tables */
        [data-theme="dark"] .table {
            color: #cbd5e1;
            border-color: #334155;
        }

        [data-theme="dark"] .table-bordered td,
        [data-theme="dark"] .table-bordered th {
            border-color: #334155;
        }

        [data-theme="dark"] .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: #162032;
        }

        [data-theme="dark"] .table-light {
            background-color: #162032;
            color: #94a3b8;
        }

        [data-theme="dark"] .table-light th {
            color: #94a3b8;
        }

        /* Sticky action column dark mode */
        [data-theme="dark"] #kasbonContractTable tbody tr td:last-child {
            background-color: #1e293b;
        }

        [data-theme="dark"] #kasbonContractTable.table-striped tbody tr:nth-of-type(odd) td:last-child {
            background-color: #162032;
        }

        /* Alerts */
        [data-theme="dark"] .alert-info {
            background: #0c2240;
            border-color: #1e4976;
            color: #93c5fd;
        }

        [data-theme="dark"] .alert-success {
            background: #052e16;
            border-color: #166534;
            color: #86efac;
        }

        [data-theme="dark"] .alert-danger {
            background: #2d0a0a;
            border-color: #7f1d1d;
            color: #fca5a5;
        }

        [data-theme="dark"] .alert-warning {
            background: #2d1a00;
            border-color: #78350f;
            color: #fcd34d;
        }

        /* Forms */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: #0f172a;
            border-color: var(--primary-green);
            color: #f1f5f9;
        }

        [data-theme="dark"] .modal-content {
            background: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .modal-header {
            border-bottom-color: #334155;
        }

        [data-theme="dark"] .modal-footer {
            border-top-color: #334155;
        }

        /* Breadcrumb */
        [data-theme="dark"] .breadcrumb-custom .breadcrumb-item {
            color: #94a3b8;
        }

        [data-theme="dark"] .breadcrumb-custom a {
            color: #94a3b8;
        }

        /* Select2 dark */
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-selection {
            background-color: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .select2-container--bootstrap-5 .select2-selection__rendered {
            color: #f1f5f9;
        }

        [data-theme="dark"] .select2-dropdown {
            background-color: #1e293b;
            border-color: #334155;
        }

        [data-theme="dark"] .select2-results__option {
            color: #cbd5e1;
        }

        [data-theme="dark"] .select2-search__field {
            background-color: #0f172a !important;
            color: #f1f5f9;
            border-color: #334155 !important;
        }

        /* Card header hijau kustom */
        [data-theme="dark"] .card-header[style*="d1fae5"] {
            background-color: #064e3b !important;
            color: #d1fae5 !important;
        }

        /* Card header kuning kustom (LPJ) */
        [data-theme="dark"] .card-header[style*="fef3c7"] {
            background-color: #78350f !important;
            color: #fef3c7 !important;
        }

        /* Transisi mulus */
        html,
        body,
        .sidebar,
        .topbar,
        .card,
        .modal-content,
        .nav-link,
        .dropdown-menu {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="" class="sidebar-logo">
                <img src="{{ asset('images/jenius-logo.png') }}" alt="Jenius"
                    class="sidebar-logo-img sidebar-logo-full">
            </a>
            <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <nav class="sidebar-nav">

            {{-- Dashboard --}}
            <div class="nav-item" data-tooltip="Dashboard">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            {{-- ADMINISTRATION --}}
            @php
                $adminGroupActive = request()->routeIs('user.*') || request()->routeIs('user-access.*') || request()->is('master/*') || request()->routeIs('company-profile.*');
            @endphp
            <div class="nav-item has-submenu" data-tooltip="Administration">
                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="groupAdministration">
                    <i class="fas fa-shield-alt"></i>
                    <span>Administration</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <div class="sidebar-submenu {{ $adminGroupActive ? 'show' : '' }}" id="groupAdministration">

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('user_management')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="userManagement">
                            <i class="fas fa-users"></i>
                            <span>User Management</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('user.*') || request()->routeIs('user-access.*') ? 'show' : '' }}" id="userManagement">
                            <div class="nested-submenu-item">
                                <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                                    <i class="fas fa-user-cog me-1"></i><span>Users</span>
                                </a>
                            </div>
                            <div class="nested-submenu-item">
                                <a href="" class="nav-link {{ request()->routeIs('user-access.*') ? 'active' : '' }}">
                                    <i class="fas fa-key me-1"></i><span>Access Control</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('customer') || auth()->user()->hasAccessToMenu('contract') || auth()->user()->hasAccessToMenu('area') || auth()->user()->hasAccessToMenu('item') || auth()->user()->hasAccessToMenu('vessel') || auth()->user()->hasAccessToMenu('port') || auth()->user()->hasAccessToMenu('other') || auth()->user()->hasAccessToMenu('departemen') || auth()->user()->hasAccessToMenu('branch') || auth()->user()->hasAccessToMenu('release_to') || auth()->user()->hasAccessToMenu('cost_type') || auth()->user()->hasAccessToMenu('pajak') || auth()->user()->hasAccessToMenu('parent_coa') || auth()->user()->hasAccessToMenu('chart_of_account') || auth()->user()->hasAccessToMenu('epda')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dataMaster">
                            <i class="fas fa-database"></i>
                            <span>Data Master</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->is('master/*') || request()->routeIs('company-profile.*') ? 'show' : '' }}" id="dataMaster">

                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('customer') || auth()->user()->hasAccessToMenu('contract'))
                            <div class="submenu-item has-nested-submenu">
                                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dmBusinessPartner">
                                    <i class="fas fa-handshake"></i>
                                    <span>Business Partner</span>
                                    <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                                </a>
                                <div class="sidebar-nested-submenu {{ request()->routeIs('customer.*') || request()->routeIs('contract.*') ? 'show' : '' }}" id="dmBusinessPartner">
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('customer'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('customer.*') ? 'active' : '' }}" href="{{ route('customer.index') }}"><i class="fas fa-user-circle"></i><span>Customer</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('contract'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('contract.*') ? 'active' : '' }}" href="{{ route('contract.index') }}"><i class="fas fa-building"></i><span>Contract</span></a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('branch') || auth()->user()->hasAccessToMenu('departemen') || auth()->user()->hasAccessToMenu('area') || auth()->user()->hasAccessToMenu('release_to'))
                            <div class="submenu-item has-nested-submenu">
                                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dmOrganization">
                                    <i class="fas fa-sitemap"></i>
                                    <span>Organization</span>
                                    <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                                </a>
                                <div class="sidebar-nested-submenu {{ request()->routeIs('branch.*') || request()->routeIs('departemen.*') || request()->routeIs('area.*') || request()->routeIs('release_to.*') ? 'show' : '' }}" id="dmOrganization">
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('branch'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('branch.*') ? 'active' : '' }}" href="{{ route('branch.index') }}"><i class="fas fa-code-branch"></i><span>Branch</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('departemen'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('departemen.*') ? 'active' : '' }}" href="{{ route('departemen.index') }}"><i class="fas fa-users-cog"></i><span>Departemen</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('area'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('area.*') ? 'active' : '' }}" href="{{ route('area.index') }}"><i class="fas fa-globe"></i><span>Area</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('release_to'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('release_to.*') ? 'active' : '' }}" href="{{ route('release_to.index') }}"><i class="fas fa-paper-plane"></i><span>Release To</span></a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('vessel') || auth()->user()->hasAccessToMenu('port'))
                            <div class="submenu-item has-nested-submenu">
                                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dmFleetPort">
                                    <i class="fas fa-ship"></i>
                                    <span>Fleet & Port</span>
                                    <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                                </a>
                                <div class="sidebar-nested-submenu {{ request()->routeIs('vessel.*') || request()->routeIs('port.*') ? 'show' : '' }}" id="dmFleetPort">
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('vessel'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('vessel.*') ? 'active' : '' }}" href="{{ route('vessel.index') }}"><i class="fas fa-ship"></i><span>Vessel</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('port'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('port.*') ? 'active' : '' }}" href="{{ route('port.index') }}"><i class="fas fa-anchor"></i><span>Port</span></a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('item') || auth()->user()->hasAccessToMenu('cost_type') || auth()->user()->hasAccessToMenu('other'))
                            <div class="submenu-item has-nested-submenu">
                                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dmItemTariff">
                                    <i class="fas fa-tags"></i>
                                    <span>Item & Tariff</span>
                                    <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                                </a>
                                <div class="sidebar-nested-submenu {{ request()->routeIs('invoice.*') || request()->routeIs('cost-type.*') || request()->routeIs('other.*') ? 'show' : '' }}" id="dmItemTariff">
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('item'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('invoice.*') ? 'active' : '' }}" href="{{ route('invoice.index') }}"><i class="fas fa-project-diagram"></i><span>Item List</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('cost_type'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('cost-type.*') ? 'active' : '' }}" href="{{ route('cost-type.index') }}"><i class="fas fa-tags"></i><span>Cost Type</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('other'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('other.*') ? 'active' : '' }}" href="{{ route('other.index') }}"><i class="fas fa-ellipsis-h"></i><span>Other</span></a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('epda'))
                            <div class="submenu-item has-nested-submenu">
                                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dmEpda">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                    <span>EPDA</span>
                                    <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                                </a>
                                <div class="sidebar-nested-submenu {{ request()->routeIs('port-epda.*') || request()->routeIs('epda-formula.*') ? 'show' : '' }}" id="dmEpda">
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('port-epda.*') ? 'active' : '' }}" href="{{ route('port-epda.index') }}"><i class="fas fa-file-invoice-dollar"></i><span>Port & Tarif EPDA</span></a>
                                    </div>
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('epda-formula.*') ? 'active' : '' }}" href="{{ route('epda-formula.index') }}"><i class="fas fa-calculator"></i><span>Formula Template EPDA</span></a>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('pajak') || auth()->user()->hasAccessToMenu('parent_coa') || auth()->user()->hasAccessToMenu('chart_of_account'))
                            <div class="submenu-item has-nested-submenu">
                                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="dmAccounting">
                                    <i class="fas fa-chart-bar"></i>
                                    <span>Accounting</span>
                                    <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                                </a>
                                <div class="sidebar-nested-submenu {{ request()->routeIs('pajak.*') || request()->routeIs('parent-coa.*') || request()->routeIs('chart-of-account.*') ? 'show' : '' }}" id="dmAccounting">
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('pajak'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('pajak.*') ? 'active' : '' }}" href="{{ route('pajak.index') }}"><i class="fas fa-percent"></i><span>Tax</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('parent_coa'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('parent-coa.*') ? 'active' : '' }}" href="{{ route('parent-coa.index') }}"><i class="fas fa-folder-open"></i><span>Parent COA</span></a>
                                    </div>
                                    @endif
                                    @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('chart_of_account'))
                                    <div class="nested-submenu-item">
                                        <a class="nav-link {{ request()->routeIs('chart-of-account.*') ? 'active' : '' }}" href="{{ route('chart-of-account.index') }}"><i class="fas fa-chart-bar"></i><span>Chart of Account</span></a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            @if (auth()->user()->is_admin)
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('company-profile.*') ? 'active' : '' }}" href="{{ route('company-profile.edit') }}"><i class="fas fa-building"></i><span>Company Profile</span></a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- OPERATIONS --}}
            @php
                $opsGroupActive = request()->routeIs('jo-contract.*') || request()->routeIs('jo-tramper.*') || request()->routeIs('jo-other.*')
                    || request()->routeIs('kasbon-contract.*') || request()->routeIs('kasbon-tramper.*') || request()->routeIs('kasbon-other.*') || request()->routeIs('kasbon-gen.*')
                    || request()->routeIs('lpj-contract.*') || request()->routeIs('lpj-tramper.*') || request()->routeIs('lpj-other.*') || request()->routeIs('lpj-gen.*')
                    || request()->routeIs('tracking-*')
                    || request()->routeIs('epda.*');
            @endphp
            <div class="nav-item has-submenu" data-tooltip="Operations">
                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="groupOperations">
                    <i class="fas fa-industry"></i>
                    <span>Operations</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <div class="sidebar-submenu {{ $opsGroupActive ? 'show' : '' }}" id="groupOperations">

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('epda')))
                    <div class="submenu-item">
                        <a class="nav-link {{ request()->routeIs('epda.*') ? 'active' : '' }}" href="{{ route('epda.index') }}">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>EPDA</span>
                        </a>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('jo_contract') || auth()->user()->hasAccessToMenu('jo_tramper') || auth()->user()->hasAccessToMenu('jo_other')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenData">
                            <i class="fas fa-briefcase"></i>
                            <span>Job Order</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('jo-contract.*') || request()->routeIs('jo-tramper.*') || request()->routeIs('jo-other.*') ? 'show' : '' }}" id="manajemenData">
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('jo_contract'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('jo-contract.*') ? 'active' : '' }}" href="{{ route('jo-contract.index') }}"><i class="fas fa-file-contract"></i><span>JO Contract</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('jo_tramper'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('jo-tramper.*') ? 'active' : '' }}" href="{{ route('jo-tramper.index') }}"><i class="fas fa-truck-moving"></i><span>JO Tramper</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('jo_other'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('jo-other.*') ? 'active' : '' }}" href="{{ route('jo-other.index') }}"><i class="fas fa-ellipsis-h"></i><span>JO Other</span></a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('ca_contract') || auth()->user()->hasAccessToMenu('ca_tramper') || auth()->user()->hasAccessToMenu('ca_other') || auth()->user()->hasAccessToMenu('ca_general')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenKasbon">
                            <i class="fas fa-cash-register"></i>
                            <span>Cash Advance</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('kasbon-contract.*') || request()->routeIs('kasbon-tramper.*') || request()->routeIs('kasbon-other.*') || request()->routeIs('kasbon-gen.*') ? 'show' : '' }}" id="manajemenKasbon">
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('ca_contract'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('kasbon-contract.*') ? 'active' : '' }}" href="{{ route('kasbon-contract.index') }}"><i class="fas fa-file-contract"></i><span>CA Contract</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('ca_tramper'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('kasbon-tramper.*') ? 'active' : '' }}" href="{{ route('kasbon-tramper.index') }}"><i class="fas fa-truck-moving"></i><span>CA Tramper</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('ca_other'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('kasbon-other.*') ? 'active' : '' }}" href="{{ route('kasbon-other.index') }}"><i class="fas fa-ellipsis-h"></i><span>CA Other</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('ca_general'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('kasbon-gen.*') ? 'active' : '' }}" href="{{ route('kasbon-gen.index') }}"><i class="fas fa-building"></i><span>CA General</span></a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('lpj_contract') || auth()->user()->hasAccessToMenu('lpj_tramper') || auth()->user()->hasAccessToMenu('lpj_other') || auth()->user()->hasAccessToMenu('lpj_general')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenLpj">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>LPJ</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('lpj-contract.*') || request()->routeIs('lpj-tramper.*') || request()->routeIs('lpj-other.*') || request()->routeIs('lpj-gen.*') ? 'show' : '' }}" id="manajemenLpj">
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('lpj_contract'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('lpj-contract.*') ? 'active' : '' }}" href="{{ route('lpj-contract.index') }}"><i class="fas fa-file-contract"></i><span>LPJ Contract</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('lpj_tramper'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('lpj-tramper.*') ? 'active' : '' }}" href="{{ route('lpj-tramper.index') }}"><i class="fas fa-truck-moving"></i><span>LPJ Tramper</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('lpj_other'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('lpj-other.*') ? 'active' : '' }}" href="{{ route('lpj-other.index') }}"><i class="fas fa-ellipsis-h"></i><span>LPJ Other</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('lpj_general'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('lpj-gen.*') ? 'active' : '' }}" href="{{ route('lpj-gen.index') }}"><i class="fas fa-building"></i><span>LPJ General</span></a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('tracking_jo')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenTracking">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Tracking</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('tracking-*') ? 'show' : '' }}" id="manajemenTracking">
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('tracking-jo*') ? 'active' : '' }}" href="{{ route('tracking-jo.index') }}"><i class="fas fa-search-location"></i><span>Tracking JO</span></a>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- FINANCE --}}
            @php
                $finGroupActive = request()->routeIs('mutasi-pembayaran.*') || request()->routeIs('mutasi-penerimaan.*')
                    || request()->routeIs('invoice-contract*') || request()->routeIs('invoice-tramper*') || request()->routeIs('invoice-other*')
                    || request()->routeIs('rekap-piutang-contract*') || request()->routeIs('rekap-piutang-tramper*') || request()->routeIs('rekap-piutang-other*')
                    || request()->routeIs('soa*')
                    || request()->routeIs('trial-balance.*');
            @endphp
            <div class="nav-item has-submenu" data-tooltip="Finance">
                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="groupFinance">
                    <i class="fas fa-coins"></i>
                    <span>Finance</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <div class="sidebar-submenu {{ $finGroupActive ? 'show' : '' }}" id="groupFinance">

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('mutasi_pembayaran') || auth()->user()->hasAccessToMenu('mutasi_penerimaan')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenMutasi">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Mutation</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('mutasi-pembayaran.*') || request()->routeIs('mutasi-penerimaan.*') ? 'show' : '' }}" id="manajemenMutasi">
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('mutasi_pembayaran'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('mutasi-pembayaran.*') ? 'active' : '' }}" href="{{ route('mutasi-pembayaran.index') }}"><i class="fas fa-money-bill-transfer"></i><span>Multi-Payment Transaction</span></a>
                            </div>
                            @endif
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('mutasi_penerimaan'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('mutasi-penerimaan.*') ? 'active' : '' }}" href="{{ route('mutasi-penerimaan.index') }}"><i class="fas fa-hand-holding-dollar"></i><span>Multi-Receipt Transaction</span></a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('rekap_piutang_contract')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenInvoiceList">
                            <i class="fas fa-file-invoice"></i>
                            <span>Invoice</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('invoice-contract*') || request()->routeIs('invoice-tramper*') || request()->routeIs('invoice-other*') ? 'show' : '' }}" id="manajemenInvoiceList">
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('invoice-contract*') ? 'active' : '' }}" href="{{ route('invoice-contract.index') }}"><i class="fas fa-file-contract"></i><span>Contract</span></a>
                            </div>
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('invoice-tramper*') ? 'active' : '' }}" href="{{ route('invoice-tramper.index') }}"><i class="fas fa-truck-moving"></i><span>Tramper</span></a>
                            </div>
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('invoice-other*') ? 'active' : '' }}" href="{{ route('invoice-other.index') }}"><i class="fas fa-ellipsis-h"></i><span>Other</span></a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('rekap_piutang_contract')))
                    <div class="submenu-item">
                        <a class="nav-link {{ request()->routeIs('soa*') ? 'active' : '' }}"
                           href="{{ route('soa.index') }}">
                            <i class="fas fa-address-card"></i>
                            <span>Statement of Account</span>
                        </a>
                    </div>
                    @endif

                    @if (auth()->check() && (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('rekap_piutang_contract')))
                    <div class="submenu-item has-nested-submenu">
                        <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="manajemenRekapPiutang">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Customer Receivables</span>
                            <i class="fas fa-chevron-right submenu-indicator ms-auto"></i>
                        </a>
                        <div class="sidebar-nested-submenu {{ request()->routeIs('rekap-piutang-contract*') || request()->routeIs('rekap-piutang-tramper*') || request()->routeIs('rekap-piutang-other*') ? 'show' : '' }}" id="manajemenRekapPiutang">
                            @if (auth()->user()->is_admin || auth()->user()->hasAccessToMenu('rekap_piutang_contract'))
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('rekap-piutang-contract*') ? 'active' : '' }}" href="{{ route('rekap-piutang-contract.index') }}"><i class="fas fa-file-contract"></i><span>Contract</span></a>
                            </div>
                            @endif
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('rekap-piutang-tramper*') ? 'active' : '' }}" href="{{ route('rekap-piutang-tramper.index') }}"><i class="fas fa-truck-moving"></i><span>Tramper</span></a>
                            </div>
                            <div class="nested-submenu-item">
                                <a class="nav-link {{ request()->routeIs('rekap-piutang-other*') ? 'active' : '' }}" href="{{ route('rekap-piutang-other.index') }}"><i class="fas fa-ellipsis-h"></i><span>Other</span></a>
                            </div>
                        </div>
                    </div>
                    @endif


                    <div class="submenu-item">
                        <a class="nav-link {{ request()->routeIs('trial-balance.*') ? 'active' : '' }}"
                           href="{{ route('trial-balance.index') }}">
                            <i class="fas fa-balance-scale"></i>
                            <span>Trial Balance</span>
                        </a>
                    </div>

                </div>
            </div>


            {{-- SETTINGS --}}
            @php
                $settingsGroupActive = request()->routeIs('activity-log.*');
            @endphp
            @if(auth()->check() && auth()->user()->is_admin)
            <div class="nav-item has-submenu" data-tooltip="Settings">
                <a class="nav-link menu-dropdown" href="javascript:void(0)" data-menu="groupSettings">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                    <i class="fas fa-chevron-right submenu-indicator"></i>
                </a>
                <div class="sidebar-submenu {{ $settingsGroupActive ? 'show' : '' }}" id="groupSettings">

                    <div class="submenu-item">
                        <a class="nav-link {{ request()->routeIs('activity-log.*') ? 'active' : '' }}"
                           href="{{ route('activity-log.index') }}">
                            <i class="fas fa-history"></i>
                            <span>Log Aktivitas</span>
                        </a>
                    </div>

                </div>
            </div>
            @endif

        </nav>

        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name ?? 'Admin User' }}</div>
                    <div class="user-role">{{ auth()->user()->is_admin ? 'Administrator' : 'Staff' }}</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-wrapper" id="mainWrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu-btn" id="mobileMenuBtn" onclick="openMobileSidebar()">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <div class="topbar-right">
                @auth
                    <button id="themeToggle" class="topbar-icon" title="Toggle Dark/Light Mode">
                        <i id="themeIcon"
                            class="{{ $theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-fill' }}"></i>
                    </button>
                @endauth
                <div class="dropdown">
                    <button class="topbar-icon dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i> Profile</a>
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                @csrf
                                <button type="submit" class="dropdown-item"
                                    style="border:none;background:none;width:100%;text-align:left;cursor:pointer;">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content">
            {{-- Flash Messages --}}
            {{-- Global Floating Badge Alert --}}
            <div id="globalFloatingAlert" class="global-floating-badge-alert">
                <i class="fas fa-circle-notch fa-spin" id="globalAlertIcon"></i>
                <div class="global-alert-text" id="globalAlertText">Processing...</div>
            </div>
            @if(session('success'))
                <div id="flashSuccess" data-message="{{ session('success') }}" style="display:none;"></div>
            @endif
            @if(session('error'))
                <div id="flashError" data-message="{{ session('error') }}" style="display:none;"></div>
            @endif
            @if(session('warning'))
                <div id="flashWarning" data-message="{{ session('warning') }}" style="display:none;"></div>
            @endif
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // ── Global Floating Badge Alert CSS ──
        (function(){
            var style = document.createElement('style');
            style.textContent = `
                .global-floating-badge-alert {
                    position: fixed; top: 80px; right: 30px; z-index: 99999;
                    min-width: 260px; padding: 15px 20px; border-radius: 12px;
                    box-shadow: 0 8px 25px rgba(0,0,0,0.2); display: none;
                    backdrop-filter: blur(10px);
                }
                .global-floating-badge-alert.show {
                    display: flex; align-items: center; gap: 12px;
                    animation: gfaSlideIn 0.4s ease-out;
                }
                .global-floating-badge-alert.hiding { animation: gfaSlideOut 0.4s ease-in; }
                .global-floating-badge-alert.gfa-success { background: linear-gradient(135deg,#10b981,#059669); color:#fff; }
                .global-floating-badge-alert.gfa-error   { background: linear-gradient(135deg,#ef4444,#dc2626); color:#fff; }
                .global-floating-badge-alert.gfa-warning { background: linear-gradient(135deg,#fbbf24,#f59e0b); color:#fff; }
                .global-floating-badge-alert i { font-size: 1.3rem; }
                .global-alert-text { flex:1; font-weight:600; font-size:0.95rem; }
                @keyframes gfaSlideIn { from{transform:translateX(400px);opacity:0} to{transform:translateX(0);opacity:1} }
                @keyframes gfaSlideOut { from{transform:translateX(0);opacity:1} to{transform:translateX(400px);opacity:0} }
            `;
            document.head.appendChild(style);
        })();

        // ── Global Flash Handler ──
        document.addEventListener('DOMContentLoaded', function () {
            function showGlobalAlert(type, message) {
                var el   = document.getElementById('globalFloatingAlert');
                var icon = document.getElementById('globalAlertIcon');
                var text = document.getElementById('globalAlertText');
                el.className = 'global-floating-badge-alert';
                if (type === 'success') { el.classList.add('gfa-success'); icon.className = 'fas fa-check-circle'; }
                if (type === 'error')   { el.classList.add('gfa-error');   icon.className = 'fas fa-exclamation-circle'; }
                if (type === 'warning') { el.classList.add('gfa-warning'); icon.className = 'fas fa-exclamation-triangle'; }
                text.textContent = message;
                el.classList.add('show');
                setTimeout(function(){
                    el.classList.add('hiding');
                    setTimeout(function(){ el.classList.remove('show','hiding'); }, 400);
                }, 3500);
            }
            var s = document.getElementById('flashSuccess');
            var e = document.getElementById('flashError');
            var w = document.getElementById('flashWarning');
            if (s) showGlobalAlert('success', s.dataset.message);
            if (e) showGlobalAlert('error',   e.dataset.message);
            if (w) showGlobalAlert('warning', w.dataset.message);
        });

        class SidebarManager {
            constructor() {
                this.sidebar = document.getElementById('sidebar');
                this.mainWrapper = document.getElementById('mainWrapper');
                this.overlay = document.getElementById('sidebarOverlay');
                this.isCollapsed = false;
                this.isMobile = window.innerWidth <= 768;
                this.init();
            }

            init() {
                this.loadState();
                this.setupEventListeners();
                this.checkScreenSize();
                this.initDropdowns();
                this.initActiveStates();
            }

            setupEventListeners() {
                window.addEventListener('resize', () => this.checkScreenSize());
            }

            initDropdowns() {
                document.querySelectorAll('.menu-dropdown').forEach(toggle => {
                    toggle.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();

                        if (this.isCollapsed && !this.isMobile) return;

                        const menuId = toggle.getAttribute('data-menu');
                        const submenu = document.getElementById(menuId);

                        if (submenu) {
                            const isOpen = submenu.classList.contains('show');

                            if (submenu.classList.contains('sidebar-nested-submenu')) {
                                const parent = submenu.parentElement
                                    ? submenu.parentElement.closest('.sidebar-submenu, .sidebar-nested-submenu')
                                    : null;
                                if (parent) {
                                    parent.querySelectorAll('.sidebar-nested-submenu.show').forEach(
                                        menu => {
                                            if (menu !== submenu) {
                                                menu.classList.remove('show');
                                                const otherToggle = document.querySelector(
                                                    `[data-menu="${menu.id}"]`);
                                                if (otherToggle) otherToggle.classList.remove(
                                                    'menu-open');
                                            }
                                        });
                                }
                            } else {
                                if (!submenu.classList.contains('sidebar-nested-submenu')) {
                                    // Close other top-level sidebar-submenu siblings
                                    document.querySelectorAll('.sidebar-submenu.show').forEach(sib => {
                                        if (sib !== submenu) {
                                            sib.classList.remove('show');
                                            const sibToggle = document.querySelector(`[data-menu="${sib.id}"]`);
                                            if (sibToggle) sibToggle.classList.remove('menu-open');
                                            sib.querySelectorAll('.sidebar-nested-submenu.show').forEach(nested => {
                                                nested.classList.remove('show');
                                                const nt = document.querySelector(`[data-menu="${nested.id}"]`);
                                                if (nt) nt.classList.remove('menu-open');
                                            });
                                        }
                                    });
                                }
                            }

                            if (isOpen) {
                                submenu.classList.remove('show');
                                toggle.classList.remove('menu-open');
                                submenu.querySelectorAll('.sidebar-nested-submenu.show').forEach(
                                    nested => {
                                        nested.classList.remove('show');
                                        const nestedToggle = document.querySelector(
                                            `[data-menu="${nested.id}"]`);
                                        if (nestedToggle) nestedToggle.classList.remove(
                                            'menu-open');
                                    });
                            } else {
                                submenu.classList.add('show');
                                toggle.classList.add('menu-open');
                            }
                        }
                    });
                });
            }

            initActiveStates() {
                document.querySelectorAll('.nav-link.active').forEach(activeLink => {
                    let parentSubmenu = activeLink.closest('.sidebar-submenu');
                    while (parentSubmenu) {
                        parentSubmenu.classList.add('show');
                        const toggle = document.querySelector(`[data-menu="${parentSubmenu.id}"]`);
                        if (toggle) toggle.classList.add('menu-open');
                        parentSubmenu = parentSubmenu.parentElement.closest('.sidebar-submenu');
                    }
                    let nestedSubmenu = activeLink.closest('.sidebar-nested-submenu');
                    while (nestedSubmenu) {
                        nestedSubmenu.classList.add('show');
                        const nestedToggle = document.querySelector(`[data-menu="${nestedSubmenu.id}"]`);
                        if (nestedToggle) nestedToggle.classList.add('menu-open');
                        nestedSubmenu = nestedSubmenu.parentElement.closest('.sidebar-nested-submenu');
                    }
                });
            }

            checkScreenSize() {
                const wasMobile = this.isMobile;
                this.isMobile = window.innerWidth <= 768;
                if (wasMobile !== this.isMobile) {
                    if (this.isMobile) {
                        this.sidebar.classList.remove('collapsed');
                        this.mainWrapper.classList.remove('expanded');
                        this.closeMobileSidebar();
                    } else {
                        this.sidebar.classList.remove('mobile-open');
                        this.overlay.classList.remove('show');
                        this.loadState();
                    }
                }
            }

            toggle() {
                if (this.isMobile) this.toggleMobile();
                else this.toggleDesktop();
            }

            toggleMobile() {
                if (this.sidebar.classList.contains('mobile-open')) this.closeMobileSidebar();
                else this.openMobileSidebar();
            }

            openMobileSidebar() {
                this.sidebar.classList.add('mobile-open');
                this.overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            closeMobileSidebar() {
                this.sidebar.classList.remove('mobile-open');
                this.overlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            toggleDesktop() {
                this.isCollapsed = !this.isCollapsed;
                if (this.isCollapsed) {
                    this.sidebar.classList.add('collapsed');
                    this.mainWrapper.classList.add('expanded');
                    document.querySelectorAll('.sidebar-submenu.show, .sidebar-nested-submenu.show').forEach(menu => {
                        menu.classList.remove('show');
                        const toggle = document.querySelector(`[data-menu="${menu.id}"]`);
                        if (toggle) toggle.classList.remove('menu-open');
                    });
                } else {
                    this.sidebar.classList.remove('collapsed');
                    this.mainWrapper.classList.remove('expanded');
                    this.initActiveStates();
                }
                this.saveState();
                this.adjustDataTable();
            }

            adjustDataTable() {
                setTimeout(() => {
                    if (typeof $.fn.DataTable !== 'undefined') {
                        $.fn.DataTable.tables({
                            visible: true,
                            api: true
                        }).columns.adjust();
                    }
                }, 350);
            }

            saveState() {
                if (!this.isMobile) localStorage.setItem('sidebarCollapsed', this.isCollapsed);
            }

            loadState() {
                if (!this.isMobile) {
                    const savedState = localStorage.getItem('sidebarCollapsed');
                    if (savedState !== null) {
                        this.isCollapsed = savedState === 'true';
                        if (this.isCollapsed) {
                            this.sidebar.classList.add('collapsed');
                            this.mainWrapper.classList.add('expanded');
                        } else {
                            this.sidebar.classList.remove('collapsed');
                            this.mainWrapper.classList.remove('expanded');
                        }
                    }
                }
            }
        }

        let sidebarManager;
        document.addEventListener('DOMContentLoaded', () => {
            sidebarManager = new SidebarManager();
        });

        function toggleSidebar() {
            sidebarManager?.toggle();
        }

        function openMobileSidebar() {
            sidebarManager?.openMobileSidebar();
        }

        function closeMobileSidebar() {
            sidebarManager?.closeMobileSidebar();
        }

        // ===== SELECT2 GLOBAL INIT =====
        $(document).ready(function() {
            initSelect2();
        });

        function initSelect2(context) {
            const scope = context || document;
            $(scope).find('select.select2').each(function() {
                const placeholder = $(this).data('placeholder') || 'Select an option';
                const allowClear = $(this).data('allow-clear') !== false;
                $(this).select2({
                    theme: 'bootstrap-5',
                    placeholder,
                    allowClear,
                    width: '100%'
                });
            });
        }

        // ========== THEME TOGGLE ==========
        (function() {
            const btn = document.getElementById('themeToggle');
            const icon = document.getElementById('themeIcon');
            if (!btn) return;

            btn.addEventListener('click', function() {
                const html = document.documentElement;
                const current = html.getAttribute('data-theme');
                const next = current === 'dark' ? 'light' : 'dark';

                html.setAttribute('data-theme', next);
                html.setAttribute('data-bs-theme', next);

                icon.className = next === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-fill';

                fetch('{{ route('user.theme.update') }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        theme: next
                    }),
                }).catch(err => console.error('Gagal simpan theme:', err));
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>

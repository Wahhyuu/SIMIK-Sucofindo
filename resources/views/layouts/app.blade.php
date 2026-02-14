<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMA Sucofindo - @yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #003d82;
            --primary-dark: #002852;
            --primary-light: #0056b3;
            --accent-color: #0066cc;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --border-color: #e2e8f0;
            --bg-light: #f8fafc;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            display: flex;
            flex-direction: row;
        }

        /* ==================== LOADING SCREEN ==================== */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        /* Logo Container */
        .loader-logo {
            margin-bottom: 30px;
            animation: logoFloat 2s ease-in-out infinite;
        }

        .loader-logo i {
            font-size: 70px;
            color: white;
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.3));
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        /* Spinner */
        .loader-spinner {
            position: relative;
            width: 100px;
            height: 100px;
        }

        .spinner-ring {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 3px solid transparent;
            border-radius: 50%;
            animation: spin 1.2s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        }

        .spinner-ring:nth-child(1) {
            border-top-color: #fff;
            animation-delay: 0s;
        }

        .spinner-ring:nth-child(2) {
            border-right-color: rgba(255, 255, 255, 0.7);
            animation-delay: 0.15s;
            width: 85%;
            height: 85%;
            top: 7.5%;
            left: 7.5%;
        }

        .spinner-ring:nth-child(3) {
            border-bottom-color: rgba(255, 255, 255, 0.4);
            animation-delay: 0.3s;
            width: 70%;
            height: 70%;
            top: 15%;
            left: 15%;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Loading Text */
        .loader-text {
            margin-top: 30px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .loader-text::after {
            content: '';
            animation: dots 1.5s steps(4, end) infinite;
        }

        @keyframes dots {
            0%, 20% {
                content: '';
            }
            40% {
                content: '.';
            }
            60% {
                content: '..';
            }
            80%, 100% {
                content: '...';
            }
        }

        /* Company Name */
        .loader-company {
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.95);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .loader-tagline {
            margin-top: 6px;
            color: rgba(255, 255, 255, 0.75);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            width: 270px;
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            flex-shrink: 0;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            transition: width 0.35s ease, transform 0.35s ease;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        /* Sidebar Header */
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 80px;
        }

        .sidebar-header-icon {
            font-size: 28px;
            min-width: 35px;
            flex-shrink: 0;
        }

        .sidebar-header-text {
            min-width: 0;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            visibility: visible;
            opacity: 1;
        }

        .sidebar.collapsed .sidebar-header-text {
            visibility: hidden;
            opacity: 0;
            width: 0;
        }

        .sidebar-header h4 {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            white-space: nowrap;
        }

        .sidebar-header p {
            font-size: 10px;
            opacity: 0.85;
            margin: 2px 0 0 0;
            font-weight: 500;
            white-space: nowrap;
        }

        /* Navigation */
        .sidebar-nav {
            padding: 20px 0;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.25s ease;
            margin: 4px 10px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 13px;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar a i {
            min-width: 24px;
            text-align: center;
            flex-shrink: 0;
            font-size: 16px;
        }

        .sidebar a span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: opacity 0.25s ease;
        }

        .sidebar.collapsed a span {
            opacity: 0;
            width: 0;
            display: none;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border-left: 3px solid white;
        }

        .sidebar hr {
            margin: 15px 10px;
            border-color: rgba(255, 255, 255, 0.15);
        }

        /* Logout Button */
        .sidebar .logout-btn {
            background-color: rgba(239, 68, 68, 0.12);
            color: rgba(255, 255, 255, 0.9);
            margin: 10px;
            border: 1px solid rgba(239, 68, 68, 0.25);
            border-radius: 8px;
            padding: 12px 16px;
            font-weight: 600;
            transition: all 0.25s ease;
            font-size: 13px;
            width: calc(100% - 20px);
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-start;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar .logout-btn i {
            min-width: 24px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar .logout-btn:hover {
            background-color: rgba(239, 68, 68, 0.2);
            color: white;
            border-color: rgba(239, 68, 68, 0.4);
        }

        .sidebar.collapsed .logout-btn {
            width: calc(100% - 20px);
            padding: 12px;
            justify-content: center;
        }

        .sidebar.collapsed .logout-btn span {
            display: none;
        }

        .sidebar.collapsed .logout-btn i {
            margin-right: 0;
        }

        /* Toggle Button */
        .toggle-btn {
            position: fixed;
            top: 20px;
            left: 252px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: 3px solid white;
            border-radius: 50%;
            color: white;
            width: 40px;
            height: 40px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            transition: all 0.35s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .toggle-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .toggle-btn:active {
            transform: scale(0.95);
        }

        .sidebar.collapsed ~ .toggle-btn {
            left: 62px;
        }

        .toggle-btn i {
            transition: transform 0.35s ease;
        }

        .sidebar.collapsed ~ .toggle-btn i {
            transform: rotate(180deg);
        }

        /* Overlay untuk mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        /* CONTENT */
        .content {
            flex: 1;
            margin-left: 270px;
            transition: margin-left 0.35s ease;
            overflow: auto;
            background-color: var(--bg-light);
            min-height: 100vh;
        }

        .sidebar.collapsed ~ .content {
            margin-left: 80px;
        }

        .content-inner {
            padding: 25px;
        }

        /* CARD STYLES */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent-color) 100%);
            color: white;
            border: none;
            padding: 18px 20px;
            font-weight: 700;
        }

        .card-header h5 {
            margin: 0;
            font-size: 1.1rem;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar {
                width: 250px;
            }

            .toggle-btn {
                left: 232px;
            }

            .content {
                margin-left: 250px;
            }

            .sidebar.collapsed {
                width: 70px;
            }

            .sidebar.collapsed ~ .toggle-btn {
                left: 52px;
            }

            .sidebar.collapsed ~ .content {
                margin-left: 70px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 270px;
                position: fixed;
                left: 0;
                top: 0;
                transform: translateX(-100%);
                transition: transform 0.35s ease;
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar.collapsed {
                width: 270px;
            }

            .sidebar.collapsed .sidebar-header-text,
            .sidebar.collapsed a span,
            .sidebar.collapsed .logout-btn span {
                visibility: visible;
                opacity: 1;
                width: auto;
                display: inline;
            }

            .toggle-btn {
                position: fixed;
                left: 15px;
                top: 15px;
                z-index: 1002;
            }

            .sidebar.mobile-open ~ .toggle-btn {
                left: 255px;
            }

            .sidebar.mobile-open ~ .toggle-btn i {
                transform: rotate(0deg);
            }

            .content {
                margin-left: 0;
                width: 100%;
            }

            .content-inner {
                padding: 70px 15px 20px 15px;
            }

            /* Loading - Mobile */
            .loader-logo i {
                font-size: 55px;
            }

            .loader-spinner {
                width: 80px;
                height: 80px;
            }

            .loader-text {
                font-size: 14px;
            }

            .loader-company {
                font-size: 18px;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-light);
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    @yield('styles')
</head>

<body>
    <!-- ==================== LOADING SCREEN ==================== -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-logo">
            <i class="fas fa-shield-alt"></i>
        </div>
        
        <div class="loader-spinner">
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
        </div>
        
        <div class="loader-text">Loading</div>
        
        <div class="loader-company">SIMIK</div>
        <div class="loader-tagline">Sucofindo</div>
    </div>

    <!-- Overlay untuk mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <!-- Sidebar Header -->
        <div class="sidebar-header">
            <div class="sidebar-header-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="sidebar-header-text">
                <h4>SIMIK</h4>
                <p>Sucofindo</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="fas fa-boxes-stacked"></i>
                <span>Barang</span>
            </a>
            <a href="{{ route('monitoring.index') }}" class="{{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span>Monitoring</span>
            </a>
            <a href="{{ route('lembaga.index') }}" class="{{ request()->routeIs('lembaga.*') ? 'active' : '' }}">
                <i class="fas fa-balance-scale"></i>
                <span>Lembaga Kalibrasi</span>
            </a>
            <a href="{{ route('unit.index') }}" class="{{ request()->routeIs('unit.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i>
                <span>Unit Kerja</span>
            </a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>User</span>
            </a>

            <hr>

            <!-- Logout Button -->
            <form action="{{ route('logout') }}" method="POST" style="margin: 0 10px;">
                @csrf
                <button type="submit" class="btn logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Toggle Button -->
    <button class="toggle-btn" id="toggleBtn" title="Toggle Sidebar">
        <i class="fas fa-chevron-left"></i>
    </button>

    <!-- Main Content -->
    <div class="content">
        <div class="content-inner">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
        // ==================== PAGE LOADER ====================
        window.addEventListener('load', function() {
            const loader = document.getElementById('pageLoader');
            
            // Hide loader immediately when page is fully loaded
            setTimeout(function() {
                loader.classList.add('hidden');
            }, 100); // Minimal delay hanya untuk smooth transition
        });

        // ==================== SIDEBAR FUNCTIONALITY ====================
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const overlay = document.getElementById('sidebarOverlay');
            
            // Fungsi untuk cek apakah mobile
            function isMobile() {
                return window.innerWidth <= 768;
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    if (isMobile()) {
                        // Mode mobile: toggle sidebar slide in/out
                        sidebar.classList.toggle('mobile-open');
                        overlay.classList.toggle('active');
                        
                        // Update icon
                        const icon = toggleBtn.querySelector('i');
                        if (sidebar.classList.contains('mobile-open')) {
                            icon.classList.remove('fa-bars');
                            icon.classList.add('fa-times');
                        } else {
                            icon.classList.remove('fa-times');
                            icon.classList.add('fa-bars');
                        }
                    } else {
                        // Mode desktop: toggle collapse
                        sidebar.classList.toggle('collapsed');
                        toggleBtn.classList.toggle('collapsed');
                    }
                });
            }

            // Tutup sidebar saat overlay diklik (mobile)
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                    
                    const icon = toggleBtn.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                });
            }

            // Tutup sidebar saat link diklik (mobile)
            const sidebarLinks = sidebar.querySelectorAll('a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (isMobile() && sidebar.classList.contains('mobile-open')) {
                        sidebar.classList.remove('mobile-open');
                        overlay.classList.remove('active');
                        
                        const icon = toggleBtn.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            });

            // Update icon toggle button untuk mobile saat pertama load
            function updateToggleIcon() {
                const icon = toggleBtn.querySelector('i');
                if (isMobile()) {
                    icon.classList.remove('fa-chevron-left');
                    icon.classList.add('fa-bars');
                    sidebar.classList.remove('collapsed');
                } else {
                    icon.classList.remove('fa-bars', 'fa-times');
                    icon.classList.add('fa-chevron-left');
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                }
            }

            // Jalankan saat load
            updateToggleIcon();

            // Update saat resize
            window.addEventListener('resize', function() {
                updateToggleIcon();
            });
        });
    </script>

    @yield('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings->site_name ?? 'TaskFlow Pro' }} | {{ $title ?? 'Dashboard' }}</title>
    <link rel="icon" href="{{ asset('storage/app/public/' . ($settings->favicon ?? '')) }}" type="image/png" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --header-height: 70px;
            --primary-color: #4f46e5;
            --primary-dark: #4338ca;
            --sidebar-bg: #1a1a2e;
            --text-light: #a8a8b8;
            --text-white: #ffffff;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: var(--text-white);
            z-index: 1050;
            transition: all 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .brand-icon {
            width: 42px;
            height: 42px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: white;
        }

        .sidebar-brand .brand-text {
            font-size: 20px;
            font-weight: 700;
            color: white;
            letter-spacing: -0.5px;
        }
        .sidebar-brand .brand-text span {
            color: var(--primary-color);
        }

        .sidebar-user {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-user .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
            color: white;
            flex-shrink: 0;
        }

        .sidebar-user .user-info {
            flex: 1;
            min-width: 0;
        }
        .sidebar-user .user-info .name {
            font-weight: 600;
            font-size: 14px;
            color: white;
            margin-bottom: 2px;
        }
        .sidebar-user .user-info .role {
            font-size: 12px;
            color: var(--text-light);
        }

        .sidebar-nav {
            padding: 16px 12px;
        }

        .sidebar-nav .nav-section {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--text-light);
            padding: 12px 12px 6px 12px;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .sidebar-nav .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 10px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 2px;
            cursor: pointer;
        }

        .sidebar-nav .nav-item:hover {
            background: rgba(255,255,255,0.06);
            color: white;
        }

        .sidebar-nav .nav-item.active {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .sidebar-nav .nav-item.active .nav-badge {
            background: white;
            color: var(--primary-color);
        }

        .sidebar-nav .nav-item i {
            width: 20px;
            font-size: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-item .nav-text {
            flex: 1;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-nav .nav-item .nav-badge {
            background: rgba(255,255,255,0.1);
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: white;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
            background: #f0f2f5;
            display: flex !important;
            flex-direction: column !important;
        }

        /* ===== HEADER / TOPBAR ===== */
        .header {
            height: var(--header-height);
            background: white !important;
            padding: 0 30px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            border-bottom: 2px solid #e5e7eb !important;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06) !important;
            width: 100% !important;
            flex-shrink: 0 !important;
            position: relative !important;
            top: 0 !important;
            z-index: 1040 !important;
            min-height: 70px !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: #374151;
            cursor: pointer;
            padding: 4px;
        }

        .header-toggle:hover {
            color: var(--primary-color);
        }

        .header-search {
            position: relative;
        }
        .header-search input {
            width: 280px;
            padding: 8px 16px 8px 40px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            background: #f9fafb;
            transition: all 0.2s ease;
        }
        .header-search input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .header-search .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-right .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: #f9fafb;
            color: #4b5563;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .header-right .icon-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        .header-right .icon-btn .badge-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid white;
        }

        .header-right .user-dropdown {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px 6px 6px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #f9fafb;
            border: 1px solid transparent;
        }

        .header-right .user-dropdown:hover {
            background: white;
            border-color: #e5e7eb;
        }

        .header-right .user-dropdown .avatar-sm {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            color: white;
        }

        .header-right .user-dropdown .user-name {
            font-size: 14px;
            font-weight: 500;
            color: #1f2937;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 24px 30px;
            flex: 1 !important;
            background: #f0f2f5;
        }

        /* ===== FOOTER ===== */
        .footer {
            padding: 16px 30px;
            border-top: 1px solid #e5e7eb;
            background: white;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            flex-shrink: 0 !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .header-toggle {
                display: block !important;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .header-search input {
                width: 160px;
            }

            .header-right .user-dropdown .user-name {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 0 16px !important;
            }
            .page-content {
                padding: 16px;
            }
            .header-search {
                display: none;
            }
        }

        /* ===== OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: 1045;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* ===== CARDS ===== */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }

        .stat-card .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-top: 8px;
        }

        .stat-card .stat-label {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
        }

        .stat-card .stat-change {
            font-size: 13px;
            font-weight: 600;
            margin-top: 6px;
        }

        /* ===== TABLE CARD ===== */
        .table-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border: 1px solid #f0f0f0;
        }

        .table-card .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .table-card .table-header h5 {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }

        /* ===== ALERTS ===== */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 14px 20px;
        }

        /* ===== HELPER ===== */
        .h-100 {
            height: 100% !important;
        }
        
        
        /* ===== STAT CARDS ===== */
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px 24px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
    transition: all 0.2s ease;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.stat-card .stat-value {
    font-size: 30px;
    font-weight: 700;
    color: #1f2937;
}

.stat-card .stat-label {
    font-size: 13px;
    color: #6b7280;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.stat-card .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
    flex-shrink: 0;
}

.stat-card small {
    font-size: 12px;
}

/* ===== TABLE CARD ===== */
.table-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    border: 1px solid #f0f0f0;
    height: 100%;
}

.table-card .table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    flex-wrap: wrap;
    gap: 10px;
}

.table-card .table-header h5 {
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

/* ===== ROW GAP ===== */
.g-4 {
    --bs-gutter-y: 1.5rem;
    --bs-gutter-x: 1.5rem;
}
    </style>

    @livewireStyles
    @stack('styles')
</head>
<body>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <!-- Brand -->
        <div class="sidebar-brand">
            <div class="brand-icon">T</div>
            <div class="brand-text">Task<span>Flow</span></div>
        </div>

        <!-- User -->
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(Auth('admin')->user()->firstName ?? Auth('admin')->user()->name ?? 'A', 0, 1)) }}</div>
            <div class="user-info">
                <div class="name">{{ Auth('admin')->user()->firstName ?? Auth('admin')->user()->name ?? 'Admin' }}</div>
                <div class="role">{{ Auth('admin')->user()->role ?? 'Administrator' }}</div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span class="nav-text">Dashboard</span>
            </a>

            <div class="nav-section">Projects</div>
            <a href="{{ route('admin.projects.index') }}" class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <i class="fas fa-folder-open"></i>
                <span class="nav-text">Projects</span>
                <span class="nav-badge">{{ \App\Models\Project::count() }}</span>
            </a>
            <a href="{{ route('admin.tasks.index') }}" class="nav-item {{ request()->routeIs('admin.tasks.*') ? 'active' : '' }}">
                <i class="fas fa-list-check"></i>
                <span class="nav-text">Tasks</span>
                <span class="nav-badge">{{ \App\Models\Task::where('status', 'pending')->count() }}</span>
            </a>

            <div class="nav-section">Team</div>
            <a href="{{ route('admin.manageusers') }}" class="nav-item {{ request()->routeIs('admin.manageusers*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span class="nav-text">Team Members</span>
                <span class="nav-badge">{{ \App\Models\User::count() }}</span>
            </a>
            <a href="{{ route('admin.departments.index') }}" class="nav-item {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i>
                <span class="nav-text">Departments</span>
            </a>

            <div class="nav-section">Analytics</div>
            <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span class="nav-text">Reports</span>
            </a>
            <a href="{{ route('admin.time-logs.index') }}" class="nav-item {{ request()->routeIs('admin.time-logs.*') ? 'active' : '' }}">
                <i class="fas fa-clock"></i>
                <span class="nav-text">Time Tracking</span>
            </a>

            <div class="nav-section">System</div>
            <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span class="nav-text">Settings</span>
            </a>
            <a href="{{ route('admin.frontpage') }}" class="nav-item {{ request()->routeIs('admin.frontpage*') ? 'active' : '' }}">
                <i class="fas fa-paint-brush"></i>
                <span class="nav-text">Frontend</span>
            </a>
            <a href="{{ route('adminlogout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-text">Logout</span>
            </a>
            <form id="logout-form" action="{{ route('adminlogout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </nav>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">

        <!-- ===== HEADER / TOPBAR ===== -->
        <header class="header">
            <div class="header-left">
                <button class="header-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="header-search">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="Search projects, tasks..." id="globalSearch">
                </div>
            </div>

            <div class="header-right">
                <button class="icon-btn" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="badge-dot"></span>
                </button>
                <button class="icon-btn" title="Messages">
                    <i class="fas fa-envelope"></i>
                </button>
                <div class="user-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-sm">{{ strtoupper(substr(Auth('admin')->user()->firstName ?? Auth('admin')->user()->name ?? 'A', 0, 1)) }}</div>
                    <span class="user-name">{{ Auth('admin')->user()->firstName ?? Auth('admin')->user()->name ?? 'Admin' }}</span>
                    <i class="fas fa-chevron-down" style="font-size: 12px; color: #9ca3af;"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end" style="border-radius: 12px; padding: 8px; min-width: 200px; box-shadow: 0 10px 40px rgba(0,0,0,0.12); border: none;">
                    <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="fas fa-cog me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="{{ route('adminlogout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </header>

        <!-- ===== PAGE CONTENT ===== -->
        <div class="page-content">

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> Please fix the following errors:
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- ===== FOOTER ===== -->
        <div class="footer">
            &copy; {{ date('Y') }} {{ $settings->site_name ?? 'TaskFlow Pro' }}. All Rights Reserved.
        </div>
    </div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Sidebar Toggle
            $('#sidebarToggle').on('click', function() {
                $('#sidebar').toggleClass('open');
                $('#sidebarOverlay').toggleClass('active');
            });

            $('#sidebarOverlay').on('click', function() {
                $('#sidebar').removeClass('open');
                $(this).removeClass('active');
            });

            // DataTables
            $('.datatable').each(function() {
                var table = $(this);
                if (table.find('thead tr').length > 0 && table.find('tbody tr').length > 0) {
                    var cols = table.find('thead tr').children().length;
                    table.find('tbody tr').each(function() {
                        if ($(this).children().length !== cols) {
                            var missing = cols - $(this).children().length;
                            for (var i = 0; i < missing; i++) {
                                $(this).append('<td></td>');
                            }
                        }
                    });
                    table.DataTable({
                        responsive: true,
                        pageLength: 25,
                        ordering: true
                    });
                }
            });

            // Select2
            $('.select2').select2({
                theme: 'bootstrap-5'
            });

            // Auto dismiss alerts
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
    </script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
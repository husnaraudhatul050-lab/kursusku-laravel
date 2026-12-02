<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KursusKu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #fdf8fb; min-height: 100vh; display: flex; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px; background: linear-gradient(180deg, #d63384 0%, #c2185b 100%);
            color: white; min-height: 100vh; position: fixed; left: 0; top: 0;
            padding: 24px 0; box-shadow: 4px 0 20px rgba(214, 51, 132, 0.15);
            z-index: 100;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 0 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 20px;
        }
        .sidebar-brand-icon {
            width: 40px; height: 40px; background: white; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #d63384; font-weight: 800; font-size: 20px;
        }
        .sidebar-brand-text { font-size: 20px; font-weight: 700; }
        .sidebar-menu { list-style: none; padding: 0 12px; }
        .sidebar-menu li { margin-bottom: 4px; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,0.85); text-decoration: none;
            padding: 12px 16px; border-radius: 10px; font-size: 14px;
            font-weight: 500; transition: all 0.2s;
        }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.15); color: white; }
        .sidebar-menu a.active {
            background: white; color: #d63384; font-weight: 600;
        }
        .sidebar-menu .menu-icon { font-size: 18px; width: 24px; text-align: center; }
        .sidebar-section-title {
            font-size: 11px; font-weight: 600; letter-spacing: 1.5px;
            color: rgba(255,255,255,0.5); padding: 16px 20px 8px; text-transform: uppercase;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content { margin-left: 260px; flex: 1; min-height: 100vh; }

        /* ===== TOPBAR ===== */
        .topbar {
            background: white; padding: 16px 32px;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid #f1d6e4;
        }
        .topbar-title { font-size: 14px; color: #6c757d; }
        .topbar-title strong { color: #212529; }
        .user-profile { display: flex; align-items: center; gap: 12px; }
        .user-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, #d63384, #e91e63);
            color: white; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 15px;
        }
        .user-info { text-align: right; }
        .user-name { font-size: 14px; font-weight: 600; color: #212529; }
        .user-role { font-size: 11px; color: #d63384; font-weight: 600; text-transform: uppercase; }
        .btn-logout {
            background: #fce4ec; color: #d63384; border: none;
            padding: 8px 14px; border-radius: 8px; font-weight: 600;
            font-size: 13px; cursor: pointer; transition: 0.2s;
        }
        .btn-logout:hover { background: #d63384; color: white; }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 32px; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar { width: 0; overflow: hidden; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">K</div>
            <div class="sidebar-brand-text">KursusKu</div>
        </div>

        @auth
            {{-- MENU UNTUK USER SUDAH LOGIN --}}
            <div class="sidebar-section-title">Menu Utama</div>
            <ul class="sidebar-menu">
                @if(Route::has('dashboard'))
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="menu-icon">🏠</span> Beranda
                    </a>
                </li>
                @endif

                @if(Route::has('courses.index'))
                <li>
                    <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                        <span class="menu-icon">📚</span> Course
                    </a>
                </li>
                @endif

                @if(Route::has('participants.index'))
                <li>
                    <a href="{{ route('participants.index') }}" class="{{ request()->routeIs('participants.*') ? 'active' : '' }}">
                        <span class="menu-icon">👥</span> Participant
                    </a>
                </li>
                @endif

                @if(Route::has('enrollments.index'))
                <li>
                    <a href="{{ route('enrollments.index') }}" class="{{ request()->routeIs('enrollments.*') ? 'active' : '' }}">
                        <span class="menu-icon">📝</span> Enrollment
                    </a>
                </li>
                @endif
            </ul>

            {{-- HANYA ADMIN yang bisa lihat menu ini --}}
            @if(auth()->user()->role === 'admin')
            <div class="sidebar-section-title">Administrasi</div>
            <ul class="sidebar-menu">
                @if(Route::has('users.index'))
                <li>
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span class="menu-icon">👤</span> Akun Staff
                    </a>
                </li>
                @endif

                @if(Route::has('public.register'))
                <li>
                    <a href="{{ route('public.register') }}" target="_blank">
                        <span class="menu-icon">🌐</span> Form Publik
                    </a>
                </li>
                @endif
            </ul>
            @endif

        @else
            {{-- MENU UNTUK GUEST (BELUM LOGIN) --}}
            <div class="sidebar-section-title">Menu Publik</div>
            <ul class="sidebar-menu">
                @if(Route::has('home'))
                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <span class="menu-icon">🏠</span> Beranda
                    </a>
                </li>
                @endif

                @if(Route::has('public.register'))
                <li>
                    <a href="{{ route('public.register') }}" class="{{ request()->routeIs('public.register') ? 'active' : '' }}">
                        <span class="menu-icon">📝</span> Daftar Course
                    </a>
                </li>
                @endif

                <li>
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
                        <span class="menu-icon">🔑</span> Login
                    </a>
                </li>
            </ul>
        @endauth
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            @auth
                <div class="topbar-title">
                    Selamat datang, <strong>{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</strong>
                </div>
                <div class="user-profile">
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</div>
                        <div class="user-role">{{ auth()->user()->role }}</div>
                    </div>
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->nama_lengkap ?? auth()->user()->name, 0, 1)) }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
            @else
                <div class="topbar-title">
                    Selamat datang di <strong>KursusKu</strong>
                </div>
                <div class="user-profile">
                    <a href="{{ route('login') }}" class="btn-logout" style="text-decoration:none;">Login</a>
                </div>
            @endauth
        </div>

        <!-- PAGE CONTENT -->
        <div class="page-content">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
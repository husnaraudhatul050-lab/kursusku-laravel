<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KursusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #fdf8fb; color: #333; }

        /* ===== NAVBAR ===== */
        .navbar-kursusku {
            background: white; border-bottom: 1px solid #f1d6e4;
            padding: 12px 0; box-shadow: 0 2px 8px rgba(214,51,132,0.05);
        }
        .navbar-brand-custom {
            display: flex; align-items: center; gap: 10px;
            font-weight: 700; font-size: 20px; color: #d63384; text-decoration: none;
        }
        .brand-icon {
            width: 36px; height: 36px; background: #d63384; border-radius: 8px;
            color: white; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 18px;
        }
        .nav-menu { display: flex; gap: 8px; align-items: center; }
        .nav-menu a {
            color: #6c757d; text-decoration: none; font-size: 14px;
            padding: 8px 14px; border-radius: 8px; transition: 0.2s; font-weight: 500;
        }
        .nav-menu a:hover { background: #fce4ec; color: #d63384; }
        .nav-menu a.active { background: #fce4ec; color: #d63384; font-weight: 600; }
        .user-profile { display: flex; align-items: center; gap: 10px; margin-left: auto; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%; background: #d63384;
            color: white; display: flex; align-items: center; justify-content: center;
            font-weight: 600; font-size: 14px;
        }
        .user-name { font-size: 14px; font-weight: 500; color: #212529; }
        .role-badge {
            display: inline-block; padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .role-admin { background: #d63384; color: white; }
        .role-operator { background: #e91e63; color: white; }

        /* ===== CONTAINER ===== */
        .dashboard-main { max-width: 1200px; margin: 0 auto; padding: 32px 20px; }
        .page-label {
            font-size: 11px; font-weight: 600; color: #d63384;
            letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;
        }
        .page-title { font-size: 26px; font-weight: 700; color: #212529; margin-bottom: 4px; }
        .page-subtitle { color: #6c757d; font-size: 14px; margin-bottom: 28px; }

        /* ===== STAT CARDS ===== */
        .stat-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px; margin-bottom: 32px;
        }
        .stat-card {
            background: white; border-radius: 14px; padding: 24px;
            border: 1px solid #f1d6e4; transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(214,51,132,0.1); }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 10px; background: #fce4ec; color: #d63384;
            display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 16px;
        }
        .stat-value { font-size: 32px; font-weight: 700; color: #212529; margin-bottom: 4px; }
        .stat-label { font-size: 13px; color: #6c757d; font-weight: 500; }

        /* ===== ADMIN ACTIONS ===== */
        .admin-actions {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px; margin-bottom: 32px;
        }
        .admin-action-card {
            background: linear-gradient(135deg, #d63384 0%, #e91e63 100%); color: white;
            border-radius: 14px; padding: 20px; text-decoration: none; transition: 0.3s;
            display: flex; align-items: center; gap: 12px;
        }
        .admin-action-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(214,51,132,0.3); color: white; }
        .admin-action-icon {
            width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .admin-action-text { font-size: 14px; font-weight: 600; }

        /* ===== BOTTOM GRID (RBAC + PROFIL) ===== */
        .bottom-grid {
            display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 32px;
        }
        @media (max-width: 900px) { .bottom-grid { grid-template-columns: 1fr; } }

        .pink-card {
            background: white; border-radius: 14px; padding: 24px; border: 1px solid #f1d6e4;
        }
        .pink-card-title {
            font-size: 12px; font-weight: 700; letter-spacing: 1.5px;
            color: #d63384; text-transform: uppercase; margin-bottom: 4px;
        }
        .pink-card-subtitle { font-size: 13px; color: #6c757d; margin-bottom: 20px; }

        /* ===== RBAC TABLE ===== */
        .rbac-table { width: 100%; border-collapse: collapse; }
        .rbac-table th {
            text-align: left; padding: 10px 12px; font-size: 11px; font-weight: 700;
            letter-spacing: 1px; color: #d63384; text-transform: uppercase;
            border-bottom: 2px solid #f1d6e4; background: #fdf2f7;
        }
        .rbac-table td {
            padding: 12px; font-size: 13px; color: #374151;
            border-bottom: 1px solid #f1d6e4;
        }
        .rbac-table tr:last-child td { border-bottom: none; }
        .rbac-yes { color: #16a34a; font-weight: 600; }
        .rbac-no  { color: #dc2626; font-weight: 600; }

        /* ===== PROFILE CARD ===== */
        .profile-header { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
        .profile-avatar {
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, #d63384, #e91e63);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 800; font-size: 22px;
        }
        .profile-name { font-size: 18px; font-weight: 700; color: #212529; }
        .profile-role {
            display: inline-block; background: #fce4ec; color: #d63384;
            padding: 2px 10px; border-radius: 10px; font-size: 11px; font-weight: 600; margin-top: 4px;
        }
        .profile-info {
            background: #fdf2f7; border: 1px solid #f1d6e4;
            border-radius: 10px; padding: 14px; margin-bottom: 14px;
        }
        .profile-info-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; }
        .profile-info-label { color: #6c757d; }
        .profile-info-value { color: #212529; font-weight: 500; }
        .btn-profile {
            display: block; width: 100%; text-align: center;
            background: transparent; border: 1px solid #d63384; color: #d63384;
            padding: 10px; border-radius: 10px; font-weight: 600; font-size: 14px;
            text-decoration: none; transition: 0.2s;
        }
        .btn-profile:hover { background: #d63384; color: white; }

        /* ===== ACTIVITY ===== */
        .activity-card { background: white; border-radius: 14px; padding: 24px; border: 1px solid #f1d6e4; }
        .activity-title { font-size: 16px; font-weight: 600; color: #212529; margin-bottom: 20px; }
        .activity-item {
            display: flex; align-items: center; gap: 14px; padding: 14px 16px;
            background: #fdf2f7; border-radius: 10px; margin-bottom: 10px;
        }
        .activity-item:last-child { margin-bottom: 0; }
        .activity-icon {
            width: 36px; height: 36px; border-radius: 50%; background: #d63384; color: white;
            display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;
        }
        .activity-text { flex: 1; font-size: 14px; color: #212529; }
        .activity-text strong { color: #d63384; }
        .activity-time { font-size: 12px; color: #adb5bd; margin-top: 2px; }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .page-title { font-size: 22px; }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar-kursusku">
        <div class="container" style="max-width:1200px;margin:0 auto;display:flex;align-items:center;">
            <a href="{{ route('dashboard') }}" class="navbar-brand-custom">
                <div class="brand-icon">K</div><span>KursusKu</span>
            </a>
            <div class="nav-menu">
                <a href="{{ route('dashboard') }}" class="active">Beranda</a>
                <a href="{{ route('courses.index') }}">Course</a>
                <a href="{{ route('participants.index') }}">Participant</a>
                <a href="{{ route('enrollments.index') }}">Enrollment</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('users.index') }}">Akun Staff</a>
                @endif
            </div>
            <div class="user-profile">
                <div>
                    <span class="role-badge {{ auth()->user()->role === 'admin' ? 'role-admin' : 'role-operator' }}">
                        {{ auth()->user()->role }}
                    </span>
                    <div class="user-name" style="margin-top:4px;">{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->nama_lengkap ?? auth()->user()->name, 0, 1)) }}</div>
                <form method="POST" action="{{ route('logout') }}" class="d-inline ms-2">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="color:#d63384;font-size:13px;">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN ===== -->
    <div class="dashboard-main">

        <div class="page-label">DASHBOARD</div>
        <h1 class="page-title">Selamat Datang, {{ auth()->user()->nama_lengkap ?? auth()->user()->name }} 👋</h1>
        <p class="page-subtitle">Ringkasan aktivitas pembelajaran Anda hari ini.</p>

        @if(auth()->user()->role === 'admin')
        <div class="admin-actions">
            <a href="{{ route('users.index') }}" class="admin-action-card">
                <div class="admin-action-icon">👤</div><div class="admin-action-text">Kelola User/Staff</div>
            </a>
            <a href="{{ route('public.register') }}" target="_blank" class="admin-action-card">
                <div class="admin-action-icon">🌐</div><div class="admin-action-text">Form Pendaftaran Publik</div>
            </a>
        </div>
        @endif

        <!-- Stat Cards -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon">📚</div>
                <div class="stat-value">{{ $totalCourses ?? 0 }}</div>
                <div class="stat-label">Total Course</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-value">{{ $totalParticipants ?? 0 }}</div>
                <div class="stat-label">Total Participant</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <div class="stat-value">{{ $totalEnrollments ?? 0 }}</div>
                <div class="stat-label">Enrollment Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-value">{{ $attendanceRate ?? 0 }}%</div>
                <div class="stat-label">Tingkat Kehadiran</div>
            </div>
        </div>

        <!-- ===== TABEL RBAC + INFO PROFIL (BARU) ===== -->
        <div class="bottom-grid">

            {{-- Tabel RBAC --}}
            <div class="pink-card">
                <div class="pink-card-title">Role Based Access Control</div>
                <div class="pink-card-subtitle">Hak akses {{ strtoupper(auth()->user()->role) }}</div>
                <table class="rbac-table">
                    <thead>
                        <tr><th>Fitur</th><th>Admin</th><th>Operator</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Lihat dashboard & data operasional</td><td class="rbac-yes">Ya</td><td class="rbac-yes">Ya</td></tr>
                        <tr><td>Tambah / edit Course & Participant</td><td class="rbac-yes">Ya</td><td class="rbac-yes">Ya</td></tr>
                        <tr><td>Tambah Enrollment</td><td class="rbac-yes">Ya</td><td class="rbac-yes">Ya</td></tr>
                        <tr><td>Delete Course & Participant</td><td class="rbac-yes">Ya</td><td class="rbac-no">Tidak</td></tr>
                        <tr><td>Kelola akun Admin / Operator</td><td class="rbac-yes">Ya</td><td class="rbac-no">Tidak</td></tr>
                        <tr><td>Edit profil & password sendiri</td><td class="rbac-yes">Ya</td><td class="rbac-yes">Ya</td></tr>
                    </tbody>
                </table>
            </div>

            {{-- Info Profil --}}
            <div class="pink-card">
                <div class="pink-card-title">Info Profil</div>
                <div class="profile-header">
                    <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <div class="profile-name">{{ auth()->user()->name }}</div>
                        <span class="profile-role">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                <div class="profile-info">
                    <div class="profile-info-row">
                        <span class="profile-info-label">Email</span>
                        <span class="profile-info-value">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="profile-info-row">
                        <span class="profile-info-label">Login Terakhir</span>
                        <span class="profile-info-value">{{ now()->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
                <a href="{{ route('profile') }}" class="btn-profile">Lihat Profil Saya</a>
            </div>

        </div>

        <!-- Aktivitas Terbaru -->
        <div class="activity-card">
            <div class="activity-title">Aktivitas Terbaru</div>
            @forelse($recentActivities ?? [] as $activity)
            <div class="activity-item">
                <div class="activity-icon">{{ $activity['icon'] ?? '📌' }}</div>
                <div class="activity-text">
                    <div>{!! $activity['text'] !!}</div>
                    <div class="activity-time">{{ $activity['time'] ?? 'Baru saja' }}</div>
                </div>
            </div>
            @empty
            <div class="activity-item">
                <div class="activity-icon">📌</div>
                <div class="activity-text"><div>Belum ada aktivitas.</div></div>
            </div>
            @endforelse
        </div>

    </div>

</body>
</html>
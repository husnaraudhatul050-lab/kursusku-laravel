<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PublicRegistrationController;

// ==========================================
// 1. ROUTE BERANDA (PUBLIK - TANPA LOGIN)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// ==========================================
// 2. ROUTE KHUSUS (WAJIB DI ATAS RESOURCE)
// ==========================================
Route::get('/courses/{course}/availability', function (int $course) {
    $availability = [
        1 => ['course' => 'Web Dasar',    'remaining' => 12],
        2 => ['course' => 'PHP Dasar',    'remaining' => 8],
        3 => ['course' => 'Laravel Dasar','remaining' => 4],
    ];
    abort_unless(isset($availability[$course]), 404);
    return response()->json($availability[$course]);
})->name('courses.availability');

// ==========================================
// 3. ROUTE PUBLIC REGISTRATION (VISITOR)
//    ✅ UAS Poin 2: Visitor bisa daftar tanpa login
// ==========================================
Route::get('/daftar', [PublicRegistrationController::class, 'create'])
    ->name('public.register');

Route::post('/daftar', [PublicRegistrationController::class, 'store'])
    ->name('public.register.store');

// ==========================================
// 4. ROUTE AUTH (GUEST ONLY - BELUM LOGIN)
// ==========================================
Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Username atau password salah.',
        ])->onlyInput('email');
    })->name('login.attempt');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => ['required', 'email']]);
        return back()->with('status', 'Link reset password telah dikirim ke email Anda.');
    })->name('password.email');
});

// ==========================================
// 5. ROUTE BUTUH LOGIN (AUTH)
//    ✅ Hanya staff (Admin & Operator) yang bisa akses
// ==========================================
Route::middleware('auth')->group(function () {

    // Dashboard - bisa diakses Admin & Operator
    Route::get('/dashboard', function () {
        $totalCourses      = \App\Models\Course::count();
        $openCourses       = \App\Models\Course::whereRaw('LOWER(status) = ?', ['open'])->count();
        $totalParticipants = \App\Models\Participant::count();
        $totalEnrollments  = \App\Models\Enrollment::count();
        $attendanceRate    = 98;

        $recentActivities = [
            ['icon' => '📚', 'text' => 'Course baru <strong>"Pemrograman Web"</strong> ditambahkan', 'time' => '2 jam yang lalu'],
            ['icon' => '👥', 'text' => '15 participant baru enrolled ke course <strong>"Basis Data"</strong>', 'time' => '5 jam yang lalu'],
            ['icon' => '📝', 'text' => 'Enrollment <strong>"kya@gmail.com"</strong> ke course MySQL Dasar', 'time' => '8 jam yang lalu'],
        ];

        return view('dashboard', compact(
            'totalCourses', 'openCourses', 'totalParticipants',
            'totalEnrollments', 'attendanceRate', 'recentActivities'
        ));
    })->name('dashboard');

    // Profile - bisa diakses Admin & Operator
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    // Participant - bisa diakses Admin & Operator (dengan search & filter)
    Route::get('/participants', function (Request $request) {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $participants = \App\Models\Participant::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($status !== '', function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search', 'status'));
    })->name('participants.index');

    // Course - Full CRUD untuk staff
    Route::resource('courses', CourseController::class);

    // Enrollment - Full CRUD untuk staff
    Route::resource('enrollments', EnrollmentController::class);

    // Logout
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

    // ==========================================
    // 6. ROUTE KHUSUS ADMIN (OPERATOR DITOLAK)
    //    ✅ UAS Poin 1: Perbedaan hak akses nyata
    // ==========================================
    Route::middleware('role:admin')->group(function () {

        // Kelola User/Staff - HANYA ADMIN
        Route::get('/users', function () {
            $users = \App\Models\User::all();
            return view('users.index', compact('users'));
        })->name('users.index');

        // Form Publik - HANYA ADMIN yang bisa lihat link-nya
        Route::get('/daftar-preview', function () {
            return redirect()->route('public.register');
        })->name('admin.daftar-preview');
    });
});
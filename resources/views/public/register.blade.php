<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - Kursusku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            background: #fdf8fb;
            min-height: 100vh;
        }

        /* ===== NAVBAR PINK ===== */
        .topnav {
            background: linear-gradient(90deg, #d63384 0%, #c2185b 100%);  /* ✅ Pink gradient */
            padding: 14px 0;
            box-shadow: 0 2px 12px rgba(214,51,132,0.3);  /* ✅ Shadow pink */
        }
        .topnav-inner {
            max-width: 1200px; margin: 0 auto; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topnav-brand {
            color: #fff; font-weight: 800; font-size: 20px;
            text-decoration: none; letter-spacing: -0.3px;
        }
        .topnav-links { display: flex; align-items: center; gap: 6px; }
        .topnav-links a {
            color: rgba(255,255,255,0.9); text-decoration: none; font-size: 14px;
            font-weight: 500; padding: 8px 14px; border-radius: 8px; transition: 0.2s;
        }
        .topnav-links a:hover { color: #fff; background: rgba(255,255,255,0.15); }
        .topnav-links a.active {
            color: #d63384;  /* ✅ Teks pink */
            background: #fff;  /* ✅ Background putih */
            font-weight: 600;
        }

        /* ===== FORM CONTAINER ===== */
        .form-container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* ===== BADGE PINK ===== */
        .badge-pub {
            display: inline-block;
            background: #d63384;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        /* ===== CARD ===== */
        .form-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(214,51,132,0.08);
            border: 1px solid #f1d6e4;
        }

        .form-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }
        .form-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 24px;
        }

        /* ===== FORM FIELDS ===== */
        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-label-custom .required {
            color: #d63384;
        }
        .form-control-custom,
        .form-select-custom {
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .form-control-custom:focus,
        .form-select-custom:focus {
            border-color: #d63384;
            box-shadow: 0 0 0 3px rgba(214,51,132,0.15);
            outline: none;
        }
        .form-hint {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }

        /* ===== BUTTON PINK ===== */
        .btn-daftar {
            background: linear-gradient(135deg, #d63384 0%, #e91e63 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            width: 100%;
            transition: 0.2s;
        }
        .btn-daftar:hover {
            background: linear-gradient(135deg, #c2185b 0%, #d81b60 100%);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(214,51,132,0.3);
        }

        /* ===== FOOTER ===== */
        .form-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #9ca3af;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== ALERT ===== */
        .alert-custom {
            border-radius: 10px;
            font-size: 14px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .topnav-links { display: none; }
            .form-card { padding: 24px 20px; }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR PINK ===== -->
    <nav class="topnav">
        <div class="topnav-inner">
            <a href="{{ route('home') }}" class="topnav-brand">Kursusku</a>
            <div class="topnav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('courses.index') }}">Daftar Kursus</a>
                <a href="{{ route('participants.index') }}">Participant</a>
                <a href="{{ route('enrollments.index') }}">Enrollment</a>
                <a href="{{ route('public.register') }}" class="active">Pendaftaran</a>
                <a href="{{ route('login') }}">Operator</a>
            </div>
        </div>
    </nav>

    <!-- ===== FORM CONTAINER ===== -->
    <div class="form-container">

        <div class="badge-pub">Pendaftaran Publik</div>
        <h1 class="form-title">Daftar Kursus</h1>
        <p class="form-subtitle">Isi form di bawah untuk mendaftar. Data Anda akan diverifikasi oleh tim kami.</p>

        <div class="form-card">

            {{-- Flash Message Success --}}
            @if(session('success'))
                <div class="alert alert-success alert-custom mb-3">
                    ✅ {{ session('success') }}
                </div>
            @endif

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="alert alert-danger alert-custom mb-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.register.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- Course --}}
                <div class="mb-3">
                    <label class="form-label-custom">Course <span class="required">*</span></label>
                    <select name="course_id" class="form-select form-select-custom" required>
                        <option value="">Pilih Course</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Nama & Email (2 kolom) --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-custom"
                               value="{{ old('nama') }}" placeholder="Nama sesuai identitas" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control form-control-custom"
                               value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </div>
                </div>

                {{-- No. HP & Foto (2 kolom) --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label-custom">No. HP <span class="required">*</span></label>
                        <input type="text" name="no_hp" class="form-control form-control-custom"
                               value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Foto Participant <span class="required">*</span></label>
                        <input type="file" name="foto" class="form-control form-control-custom"
                               accept=".jpg,.jpeg,.png,.webp" required>
                        <div class="form-hint">Pilih file JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    </div>
                </div>

                {{-- Tombol Daftar --}}
                <button type="submit" class="btn btn-daftar">Daftar</button>

            </form>
        </div>

        <div class="form-footer">
            Dengan mendaftar, Anda menyetujui bahwa data yang diberikan adalah benar dan dapat diverifikasi oleh tim kami.
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
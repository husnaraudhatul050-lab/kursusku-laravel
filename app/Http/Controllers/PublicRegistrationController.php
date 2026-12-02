<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;

class PublicRegistrationController extends Controller
{
    /**
     * Tampilkan Form Pendaftaran Publik
     * Route: GET /daftar
     */
    public function create()
    {
        // Case-insensitive: 'Open', 'open', 'OPEN' semua match
        $courses = Course::whereRaw('LOWER(status) = ?', ['open'])
            ->orderBy('name')
            ->get();
        
        return view('public.register', compact('courses'));
    }

    /**
     * Proses Pendaftaran Publik
     * Route: POST /daftar
     */
    public function store(Request $request)
    {
        // ========================================
        // 1. VALIDASI DI LUAR TRY (PENTING!)
        //    Agar pesan error validasi tampil per-field
        // ========================================
        $validated = $request->validate([
            'course_id' => [
                'required',
                'exists:courses,id',
                // ✅ PERBAIKAN: Case-insensitive check
                function ($attribute, $value, $fail) {
                    $course = Course::find($value);
                    if ($course && strtolower($course->status) !== 'open') {
                        $fail('Course yang dipilih tidak tersedia untuk pendaftaran.');
                    }
                },
            ],
            'nama'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ],
            'no_hp' => 'nullable|string|max:15',
            'foto'  => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.exists'   => 'Course yang dipilih tidak valid.',
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'nama.max'           => 'Nama maksimal 255 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.regex'        => 'Format email tidak valid.',
            'no_hp.max'          => 'Nomor HP maksimal 15 karakter.',
            'foto.required'      => 'Foto participant wajib diupload.',
            'foto.image'         => 'File yang diupload harus berupa gambar.',
            'foto.mimes'         => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max'           => 'Ukuran foto maksimal 2MB.',
        ]);

        // ========================================
        // 2. PROSES SIMPAN (dibungkus try-catch)
        // ========================================
        try {
            // Cek email sudah terdaftar
            $existingParticipant = Participant::where('email', $validated['email'])->first();

            if ($existingParticipant) {
                $alreadyEnrolled = Enrollment::where('participant_id', $existingParticipant->id)
                    ->where('course_id', $validated['course_id'])
                    ->exists();

                if ($alreadyEnrolled) {
                    return back()->withErrors([
                        'email' => 'Email ini sudah terdaftar dan sudah enrolled ke course tersebut. Silakan pilih course lain.'
                    ])->withInput();
                }

                Enrollment::create([
                    'participant_id' => $existingParticipant->id,
                    'course_id'      => $validated['course_id'],
                    'status'         => 'Aktif',
                ]);

                return back()->with('success', 'Pendaftaran berhasil! Email Anda sudah terdaftar, enrollment baru ke course ini telah dibuat.');
            }

            // Upload foto
            if (!$request->hasFile('foto') || !$request->file('foto')->isValid()) {
                return back()->withErrors([
                    'foto' => 'File foto tidak valid atau gagal diupload.'
                ])->withInput();
            }

            $fotoPath = $request->file('foto')->store('participant_fotos', 'public');

            if (!$fotoPath) {
                return back()->withErrors([
                    'foto' => 'Gagal mengupload foto. Silakan coba lagi.'
                ])->withInput();
            }

            // Simpan ke tabel participants
            $participant = Participant::create([
                'name'   => $validated['nama'],
                'email'  => $validated['email'],
                'phone'  => $validated['no_hp'] ?? null,
                'foto'   => $fotoPath,
                'status' => 'Aktif',
            ]);

            // Simpan ke tabel enrollments
            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id'      => $validated['course_id'],
                'status'         => 'Aktif',
            ]);

            return back()->with('success', 'Pendaftaran berhasil! Anda sudah terdaftar sebagai participant.');

        } catch (ValidationException $e) {
            // Safety net: jangan telan error validasi
            throw $e;
        } catch (\Exception $e) {
            Log::error('Gagal simpan pendaftaran', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return back()->withErrors([
                'general' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ])->withInput();
        }
    }
}
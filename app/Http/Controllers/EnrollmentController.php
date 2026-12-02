<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Participant;  // ✅ GANTI User jadi Participant

class EnrollmentController extends Controller
{
    /**
     * Daftar enrollment + search + filter + pagination
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['Aktif', 'Selesai', 'Dibatalkan'];

        $enrollments = Enrollment::query()
            ->with(['course', 'participant'])  // ✅ GANTI 'user' jadi 'participant'
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('course', function ($c) use ($search) {
                        $c->where('name', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%");
                    })->orWhereHas('participant', function ($p) use ($search) {  // ✅ GANTI 'user' jadi 'participant'
                        $p->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                });
            })
            ->when(in_array($status, $allowedStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('enrollments.index', compact('enrollments', 'search', 'status'));
    }

    /**
     * Form tambah enrollment
     */
    public function create()
    {
        $courses = Course::orderBy('name')->get();
        $participants = Participant::orderBy('name')->get();  // ✅ GANTI User jadi Participant

        return view('enrollments.create', compact('courses', 'participants'));  // ✅ GANTI 'users' jadi 'participants'
    }

    /**
     * Simpan enrollment baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'participant_id' => 'required|exists:participants,id',  // ✅ GANTI user_id jadi participant_id
            'status'         => 'required|in:Aktif,Selesai,Dibatalkan',
        ], [
            'participant_id.required' => 'Participant wajib dipilih.',
            'participant_id.exists'   => 'Participant tidak valid.',
        ]);

        // Cek duplikat: participant tidak boleh enroll course yang sama 2x
        $exists = Enrollment::where('course_id', $validated['course_id'])
            ->where('participant_id', $validated['participant_id'])  // ✅ GANTI user_id
            ->exists();

        if ($exists) {
            return back()->withErrors(['participant_id' => 'Participant ini sudah terdaftar di course tersebut.'])
                ->withInput();
        }

        Enrollment::create($validated);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil ditambahkan.');
    }

    /**
     * Detail enrollment
     */
    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['course', 'participant']);  // ✅ GANTI 'user' jadi 'participant'
        return view('enrollments.show', compact('enrollment'));
    }

    /**
     * Form edit enrollment
     */
    public function edit(Enrollment $enrollment)
    {
        $courses = Course::orderBy('name')->get();
        $participants = Participant::orderBy('name')->get();  // ✅ GANTI User jadi Participant

        return view('enrollments.edit', compact('enrollment', 'courses', 'participants'));  // ✅ GANTI 'users' jadi 'participants'
    }

    /**
     * Update enrollment
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'course_id'      => 'required|exists:courses,id',
            'participant_id' => 'required|exists:participants,id',  // ✅ GANTI user_id
            'status'         => 'required|in:Aktif,Selesai,Dibatalkan',
        ]);

        $enrollment->update($validated);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil diperbarui.');
    }

    /**
     * Hapus enrollment
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil dihapus.');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, tapi eksplisit lebih aman)
     */
    protected $table = 'enrollments';

    /**
     * Kolom yang boleh diisi massal
     * ⚠️ PENTING: 'participant_id' BUKAN 'user_id'
     */
    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    /**
     * Casting tipe data untuk memastikan konsistensi
     */
    protected $casts = [
        'participant_id' => 'integer',
        'course_id'      => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    /**
     * Status yang valid untuk enrollment
     */
    const STATUS_AKTIF      = 'Aktif';
    const STATUS_SELESAI    = 'Selesai';
    const STATUS_DIBATALKAN = 'Dibatalkan';

    /**
     * Get semua status yang valid
     */
    public static function getValidStatuses(): array
    {
        return [
            self::STATUS_AKTIF,
            self::STATUS_SELESAI,
            self::STATUS_DIBATALKAN,
        ];
    }

    /**
     * Scope: hanya enrollment yang aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /**
     * Scope: hanya enrollment yang selesai
     */
    public function scopeSelesai($query)
    {
        return $query->where('status', self::STATUS_SELESAI);
    }

    /**
     * Scope: hanya enrollment yang dibatalkan
     */
    public function scopeDibatalkan($query)
    {
        return $query->where('status', self::STATUS_DIBATALKAN);
    }

    /**
     * Relasi ke Course
     * Satu enrollment milik satu course
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Relasi ke Participant (BUKAN User)
     * Satu enrollment milik satu participant
     */
    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    /**
     * Helper: Cek apakah enrollment masih aktif
     */
    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /**
     * Helper: Cek apakah enrollment sudah selesai
     */
    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    /**
     * Helper: Cek apakah enrollment dibatalkan
     */
    public function isDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    /**
     * Helper: Dapatkan nama participant
     */
    public function getParticipantNameAttribute(): string
    {
        return $this->participant->name ?? 'Unknown';
    }

    /**
     * Helper: Dapatkan nama course
     */
    public function getCourseNameAttribute(): string
    {
        return $this->course->name ?? 'Unknown';
    }
}
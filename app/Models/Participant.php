<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Participant extends Model
{
    protected $table = 'participants';

    protected $fillable = [
        'name',     // ✅ sesuai kolom database
        'email',    // ✅ sesuai kolom database
        'phone',    // ✅ sesuai kolom database
        'foto',     // ✅ baru ditambahkan
        'status',   // ✅ baru ditambahkan
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'participant_id');
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'enrollments',
            'participant_id',
            'course_id'
        )
        ->withPivot('status')
        ->withTimestamps();
    }
}
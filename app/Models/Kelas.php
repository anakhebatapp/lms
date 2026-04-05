<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'dosen_id',
        'name',
        'description',
        'code',
        'order',
        'academic_year',
        'semester',
        'learning_hours',
        'cert_no_prefix',
        'cert_signature',
        'cover_image',
        'max_students',
    ];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'kelas_students', 'kelas_id', 'student_id')
            ->withTimestamps()
            ->withPivot('enrolled_at', 'status', 'approved_at');
    }

    /**
     * Get only approved students.
     */
    public function approvedStudents(): BelongsToMany
    {
        return $this->students()->wherePivot('status', 'approved');
    }

    /**
     * Get pending enrollment requests.
     */
    public function pendingStudents(): BelongsToMany
    {
        return $this->students()->wherePivot('status', 'pending');
    }

    /**
     * Check if class has space for more enrollments.
     */
    public function hasSpaceForEnrollment(): bool
    {
        if (is_null($this->max_students)) {
            return true; // unlimited
        }
        return $this->approvedStudents()->count() < $this->max_students;
    }

    /**
     * Get remaining capacity.
     */
    public function remainingCapacity(): ?int
    {
        if (is_null($this->max_students)) {
            return null; // unlimited
        }
        return max(0, $this->max_students - $this->approvedStudents()->count());
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}

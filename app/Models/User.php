<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nis',
        'email',
        'password',
        'role',
        'phone',
        'institution',
    ];

    public function kelasAsTeacher()
    {
        return $this->hasMany(Kelas::class, 'dosen_id');
    }

    // Alias for compatibility
    public function kelases()
    {
        return $this->kelasAsTeacher();
    }

    public function kelasAsStudent()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_students', 'student_id', 'kelas_id')
            ->withTimestamps()
            ->withPivot('enrolled_at', 'status', 'approved_at');
    }

    public function enrolledClasses()
    {
        return $this->kelasAsStudent()->wherePivot('status', 'approved');
    }

    public function pendingClasses()
    {
        return $this->kelasAsStudent()->wherePivot('status', 'pending');
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

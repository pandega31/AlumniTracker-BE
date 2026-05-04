<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function mahasiswaProfile(): HasOne
    {
        return $this->hasOne(MahasiswaProfile::class);
    }

    public function alumniProfile(): HasOne
    {
        return $this->hasOne(AlumniProfile::class);
    }

    public function mentoringSessionsHosted(): HasMany
    {
        return $this->hasMany(MentoringSession::class, 'mentor_id');
    }

    public function bookingsAsMahasiswa(): HasMany
    {
        return $this->hasMany(Booking::class, 'mahasiswa_id');
    }

    public function forumThreads(): HasMany
    {
        return $this->hasMany(ForumThread::class);
    }

    public function forumComments(): HasMany
    {
        return $this->hasMany(ForumComment::class);
    }

    public function webinarRegistrations(): HasMany
    {
        return $this->hasMany(WebinarRegistration::class);
    }

    public function webinarsCreated(): HasMany
    {
        return $this->hasMany(Webinar::class, 'created_by');
    }

    public function jobsPosted(): HasMany
    {
        return $this->hasMany(Job::class, 'alumni_id');
    }

    public function bookingsAsMentor(): HasManyThrough
    {
        return $this->hasManyThrough(
            Booking::class,
            MentoringSession::class,
            'mentor_id',
            'session_id',
            'id',
            'id'
        );
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function careerPaths(): HasMany
    {
        return $this->hasMany(CareerPath::class);
    }

    public function ratingsGiven(): HasMany
    {
        return $this->hasMany(Rating::class, 'mahasiswa_id');
    }

    public function ratingsReceived(): HasMany
    {
        return $this->hasMany(Rating::class, 'mentor_id');
    }

    public function sentChats(): HasMany
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }

    public function receivedChats(): HasMany
    {
        return $this->hasMany(Chat::class, 'receiver_id');
    }

    public function systemNotifications(): MorphMany
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function isMahasiswa(): bool
    {
        return $this->role === UserRole::Mahasiswa->value;
    }

    public function isAlumni(): bool
    {
        return $this->role === UserRole::Alumni->value;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin->value;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            UserRole::Alumni->value => 'alumni.dashboard',
            UserRole::Admin->value => 'admin.dashboard',
            default => 'mahasiswa.dashboard',
        };
    }
}

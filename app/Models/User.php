<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function studyGroups()
    {
        return $this->belongsToMany(StudyGroup::class)->withPivot('role', 'joined_at');
    }

    public function studySessions()
    {
        return $this->belongsToMany(StudySession::class)->withPivot('status');
    }

    public function availabilities()
    {
        return $this->hasMany(UserAvailability::class);
    }

    public function flashcards()
    {
        return $this->hasMany(Flashcard::class, 'created_by');
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function createdStudyGroups()
    {
        return $this->hasMany(StudyGroup::class, 'created_by');
    }
}

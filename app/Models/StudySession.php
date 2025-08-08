<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudySession extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_group_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'status',
        'meeting_link',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // Relationships
    public function studyGroup()
    {
        return $this->belongsTo(StudyGroup::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('status');
    }
}

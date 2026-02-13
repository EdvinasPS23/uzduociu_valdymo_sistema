<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'creator_id',
        'assignee_id',
        'status',
        'due_date',
        'priority',
        'completed_at',
    ];

    protected $casts = [
        'due_date'     => 'date',
        'completed_at' => 'datetime',
        'priority'     => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Default values
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($task) {
            if (!$task->status) {
                $task->status = 'todo';
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Kas sukūrė užduotį
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // Kam priskirta užduotis
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    // Komentarai (naujausi viršuje)
    public function comments()
    {
        return $this->hasMany(TaskComment::class)->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function isOverdue(): bool
    {
        return $this->due_date
            && $this->status !== 'done'
            && Carbon::parse($this->due_date)->isPast();
    }

    public function markAsDone(): void
    {
        $this->update([
            'status' => 'done',
            'completed_at' => now(),
        ]);
    }
}

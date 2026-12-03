<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphMany};

class Task extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'description', 'status', 'project_id', 'author_id', 'assigned_to', 'due_date'];
    protected $casts = ['due_date' => 'datetime'];
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        //'owner_id',
        'settings'
    ];

    protected $casts = [
        'settings' => 'array'
    ];

    // Relationship: Project belongs to a User (owner)
    // public function owner(): BelongsTo
    // {
    //     return $this->belongsTo(User::class, 'owner_id');
    // }

    // Scope: Get only active projects
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    // Scope: Search projects by name
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }
}

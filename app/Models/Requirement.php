<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Requirement extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_required',
        'submission_type',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
        ];
    }

    // A requirement can be used in multiple hiring announcements.
    public function jobPostings(): BelongsToMany
    {
        return $this->belongsToMany(
            JobPosting::class,
            'job_posting_requirements'
        )->withTimestamps();
    }
}

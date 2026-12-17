<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class JobPosting extends Model
{
    protected $fillable = [
        'position_id',
        'title',
        'description',
        'place_of_assignment',
        'employment_type',
        'number_of_vacancies',
        'application_deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function ($jobPosting) {
            $baseSlug = Str::slug($jobPosting->title);

            if (empty($baseSlug)) {
                $baseSlug = 'job-posting';
            }

            $slug = $baseSlug;
            $counter = 2;

            while (
                static::where('slug', $slug)
                    ->where('id', '!=', $jobPosting->id ?? 0)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $jobPosting->slug = $slug;
        });
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function qualifications(): BelongsToMany
    {
        return $this->belongsToMany(
            Qualification::class,
            'job_posting_qualifications'
        )->withTimestamps();
    }

    public function requirements(): BelongsToMany
    {
        return $this->belongsToMany(
            Requirement::class,
            'job_posting_requirements'
        )->withTimestamps();
    }
}

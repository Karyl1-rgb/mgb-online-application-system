<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    protected $fillable = [
        'job_posting_id',
        'tracking_number',
        'email',
        'first_name',
        'middle_name',
        'last_name',
        'birthday',
        'sex',
        'civil_status',
        'contact_number',
        'address',
        'degree_course',
        'year_graduated',
        'eligibility',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birthday' => 'date',
            'year_graduated' => 'integer',
        ];
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }
    public function messages(): HasMany
{
    return $this->hasMany(ApplicationMessage::class);
}

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }
    
}

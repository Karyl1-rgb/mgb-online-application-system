<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Qualification extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'status',
    ];

    // A qualification can be used in multiple hiring announcements.
    public function jobPostings(): BelongsToMany
    {
        return $this->belongsToMany(
            JobPosting::class,
            'job_posting_qualifications'
        )->withTimestamps();
    }
}

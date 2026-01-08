<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        'employer_id',
        'title',
        'description',
        'location',
        'job_type',
        'salary_min',
        'salary_max',
        'skills',
        'is_active',
    ];

    protected $casts = [
        'skills' => 'array',
    ];
    public function applications()
{
    return $this->hasMany(Application::class);
}

}

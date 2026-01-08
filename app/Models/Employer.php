<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'company_email',
        'is_verified',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

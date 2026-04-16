<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'user_id',
        'job_title',
        'company',
        'start_date',
        'end_date',
        'description',
        'is_current',
        'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $fillable = [
        'user_id',
        'degree',
        'institution',
        'start_date',
        'end_date',
        'grade',
        'is_current',
        'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

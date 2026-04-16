<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'user_id',
        'training_name',
        'institution',
        'start_date',
        'end_date',
        'certificate',
        'is_current',
        'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

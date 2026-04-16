<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donar extends Model
{
    use HasFactory;
    protected $table = 'donars';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'blood_group',
        'gender',
        'date_of_birth',
        'address',
        'city',
        'last_donation_date',
        'status',
        'donate_count',
        'profile_image',
    ];

    public function bloodInventories()
    {
        return $this->hasMany(BloodInventory::class, 'donar_id');
    }

}

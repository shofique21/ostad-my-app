<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;
    protected $table = 'recipients';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'blood_group',
        'hospital_name',
        'hospital_address',
        'doctor_name',
    ];

    public function bloodInventories()
    {
        return $this->hasMany(BloodInventory::class, 'recipient_id');
    }
}

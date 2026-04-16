<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodInventory extends Model
{
    use HasFactory;
    protected $table = 'blood_inventories';

    protected $fillable = [
        'donar_id',
        'recipient_id',
        'blood_group',
        'quantity',
        'required_date',
        'received_date',
    ];

    public function donar()
    {
        return $this->belongsTo(Donar::class, 'donar_id');
    }

    public function recipient()
    {
        return $this->belongsTo(Recipient::class, 'recipient_id');
    }
}

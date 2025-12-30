<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberProfile extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBenefitsAttribute()
    {
        if ($this->membership_level === 'Platinum') {
            return ['Free Breakfast', 'Priority Booking', 'Airport Transfer'];
        }
        if ($this->membership_level === 'Gold') {
            return ['Priority Booking'];
        }
        return [];
    }
}

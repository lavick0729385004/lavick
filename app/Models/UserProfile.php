<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'emergency_contact_name', 'emergency_contact_phone',
        'blood_group', 'medical_notes', 'bank_name', 'bank_account',
        'tax_id', 'social_security_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

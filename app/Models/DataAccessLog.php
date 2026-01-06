<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataAccessLog extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'patient_id', 'record_type', 'record_id',
        'access_type', 'access_reason', 'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('access_type', $type);
    }

    public function scopeByRecordType($query, $recordType)
    {
        return $query->where('record_type', $recordType);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SMSTemplate extends Model
{
    protected $fillable = [
        'name', 'slug', 'message', 'variables', 'is_active',
    ];

    protected $casts = [
        'variables' => 'json',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBySlug($query, $slug)
    {
        return $query->where('slug', $slug)->first();
    }

    public function render($data = [])
    {
        $message = $this->message;
        foreach ($data as $key => $value) {
            $message = str_replace("{{{{ $key }}}}", $value, $message);
        }
        return $message;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = [
        'name', 'slug', 'subject', 'body', 'variables', 'is_active',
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
        $body = $this->body;
        foreach ($data as $key => $value) {
            $body = str_replace("{{{{ $key }}}}", $value, $body);
        }
        return $body;
    }
}

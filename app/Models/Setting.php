<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    /**
     * Allow mass assignment for key/value pairs used by settings.
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Cast value to string by default.
     */
    protected $casts = [
        'value' => 'string',
    ];

    public function scopeValue($query, $key, $default = null)
    {
        $setting = $query->where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'perusahaan',
        'posisi',
        'periode',
        'logo',
        'detail',
    ];

    protected $casts = [
        'detail' => 'array',
    ];
}

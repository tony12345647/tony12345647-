<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemApiConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'source',
        'app_id',
        'aes_key',
        'sign_key',
        'enable_status',
    ];
}

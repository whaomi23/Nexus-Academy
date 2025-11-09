<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'terms_accepted',
        'promotional_messages_accepted',
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
        'promotional_messages_accepted' => 'boolean',
    ];
}


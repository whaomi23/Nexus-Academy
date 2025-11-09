<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Subscription extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'terms_accepted',
        'promotional_messages_accepted',
        'last_email_sent_at',
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
        'promotional_messages_accepted' => 'boolean',
        'last_email_sent_at' => 'datetime',
    ];

    /**
     * Route notifications for the mail channel.
     */
    public function routeNotificationForMail($notification)
    {
        return $this->email;
    }
}


<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];


    public function isClient()
{
    return $this->role === 'client';
}

public function isSupport()
{
    return $this->role === 'support';
}



    public function clientTickets()
    {
        return $this->hasMany(Ticket::class, 'client_id');
    }

    public function supportTickets()
    {
        return $this->hasMany(Ticket::class, 'support_id');
    }

    public function ticketReplies()
    {
        return $this->hasMany(TicketReply::class);
    }
}


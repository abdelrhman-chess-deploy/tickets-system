<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Ticket extends Model
{
    use HasFactory;
     use Notifiable;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'ticket_type',
        'ticket_attachments',
        'project_id',
        'client_id',
        'support_id'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function support()
    {
        return $this->belongsTo(User::class, 'support_id');
    }

    public function replies()
    {
        return $this->hasMany(TicketReply::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}

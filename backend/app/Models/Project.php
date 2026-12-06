<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'client_id',
        'support_id',
    ];


    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}


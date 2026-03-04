<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Task; // ✅ ADD THIS

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ✅ ADD THIS
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ✅ Relationship
    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }
}
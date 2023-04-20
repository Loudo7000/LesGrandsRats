<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
<<<<<<< Updated upstream
    use HasFactory;
=======
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable= [
        'nom_user',
        'email',
        'password',
        'droit'
    ];
    protected $hidden= [
        'password',
        'remember_token',
    ];
>>>>>>> Stashed changes
}

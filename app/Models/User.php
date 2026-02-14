<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'unit_id',
        'status',
    ];

    protected $hidden = ['password'];

    public function unit()
    {
        return $this->belongsTo(UnitKerjaPemilik::class, 'unit_id', 'unit_id');
    }
}
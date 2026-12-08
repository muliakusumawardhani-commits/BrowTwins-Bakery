<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

   protected $fillable = [
    'nama',
    'email',
    'password',
    'alamat',
    'role',
    'no_hp',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_user', 'id_user');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_name',
        'user_phone',
        'password',
        'user_role',
        'address_detail',
        'moo',
        'sub_district',
        'district',
        'province',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function animals()
    {
        return $this->hasMany(Animal::class, 'user_id');
    }

    // แก้ตรงนี้: เปลี่ยน Case เป็น CattleCase
    public function cases()
    {
        return $this->hasMany(CattleCase::class, 'user_id');
    }
}
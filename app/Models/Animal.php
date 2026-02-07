<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $primaryKey = 'animal_id';

    protected $fillable = [
        'user_id',
        'animal_name',
        'animal_ear_tag',
        'animal_species',
        'animal_image',
        'animal_status',
        'animal_image',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    // แก้ตรงนี้: เปลี่ยน Case เป็น CattleCase
    public function cases() 
    {
        return $this->hasMany(CattleCase::class, 'animal_id');
    }
}
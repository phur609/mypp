<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CattleCase extends Model
{
    use HasFactory;

    // สำคัญ: บอกว่า Model นี้ใช้ตาราง 'cases'
    protected $table = 'cases';
    protected $primaryKey = 'case_id';

    protected $fillable = [
        'user_id',
        'animal_id',
        'symptoms',
        'case_image',
        'latitude',
        'longitude',
        'status',
        'symptom_image'
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function animal()
    {
        return $this->belongsTo(Animal::class, 'animal_id', 'animal_id');
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'case_id');
    }
}
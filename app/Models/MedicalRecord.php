<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $primaryKey = 'record_id';

    // 👇 แก้กลับมาเป็นแบบนี้ครับ (ให้ตรงกับฐานข้อมูล)
    protected $fillable = [
        'case_id',
        'vet_id',
        'diagnosis_details', // ใช้ชื่อยาว
        'treatment_details', // ใช้ชื่อยาว
        'cost',
        'next_appointment',
    ];

    public function case()
    {
        return $this->belongsTo(CattleCase::class, 'case_id', 'case_id');
    }

    public function vet()
    {
        return $this->belongsTo(User::class, 'vet_id', 'user_id');
    }
}
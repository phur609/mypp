<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id('record_id');

            // FK 1: เชื่อมว่ารักษาวัวตัวไหน/เคสไหน
            $table->foreignId('case_id')->constrained('cases', 'case_id')->onDelete('cascade');

            // FK 2: เชื่อมว่าหมอคนไหนเป็นคนรักษา (Link ไปตาราง users)
            $table->foreignId('vet_id')->constrained('users', 'user_id');

            // รายละเอียดการรักษา
            $table->text('diagnosis_details'); // ผลการตรวจวินิจฉัย
            $table->text('treatment_details'); // วิธีการรักษา/ยาที่ฉีด
            
            // ค่าใช้จ่าย
            $table->decimal('cost', 10, 2)->default(0); // ราคาค่ารักษา (เช่น 500.00)

            // นัดดูอาการครั้งต่อไป (ถ้ามี)
            $table->date('next_appointment')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
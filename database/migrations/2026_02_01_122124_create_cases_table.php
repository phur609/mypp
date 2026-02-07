<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id('case_id');

            // FK: เชื่อมโยงเจ้าของ และ วัวตัวที่ป่วย
            $table->foreignId('user_id')->constrained('users', 'user_id');
            $table->foreignId('animal_id')->constrained('animals', 'animal_id');

            $table->text('symptoms'); // อาการเบื้องต้น
            $table->string('case_image')->nullable(); // รูปถ่ายอาการ

            // พิกัด GPS (สำคัญสำหรับ Google Maps)
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // สถานะงาน (รอรับเรื่อง -> กำลังไป -> รักษาเสร็จ -> ยกเลิก)
            $table->enum('status', ['Pending', 'In_Progress', 'Completed', 'Cancelled'])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
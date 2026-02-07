<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id('animal_id'); // PK

            // FK: เชื่อมโยงกับตาราง users (เจ้าของสัตว์)
            // constrained('users', 'user_id') แปลว่าให้ไปผูกกับคอลัมน์ user_id ของตาราง users
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');

            $table->string('animal_name');        // ชื่อสัตว์
            $table->string('animal_ear_tag');     // เบอร์หู
            $table->string('animal_species');     // สายพันธุ์
            $table->string('animal_image')->nullable(); // รูปถ่าย (ว่างได้)
            $table->string('animal_status')->default('Normal'); // สถานะสุขภาพ (Normal/Sick)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
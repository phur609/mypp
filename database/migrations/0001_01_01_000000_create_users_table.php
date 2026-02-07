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
        Schema::create('users', function (Blueprint $table) {
            // 1. รหัสสมาชิก (PK) เปลี่ยนชื่อเป็น user_id ตาม Data Dictionary
            $table->id('user_id');

            // 2. ข้อมูลล็อกอินและบทบาท
            $table->string('user_name'); // ชื่อ-สกุล
            $table->string('user_phone')->unique(); // ใช้เบอร์โทรเป็น ID ล็อกอิน
            $table->string('password'); // รหัสผ่าน
            $table->enum('user_role', ['Owner', 'Vet', 'Admin'])->default('Owner'); // สิทธิ์ผู้ใช้

            // 3. ข้อมูลที่อยู่ (สำหรับระบุพิกัดคร่าวๆ)
            $table->string('address_detail')->nullable(); // บ้านเลขที่
            $table->string('moo')->nullable();            // หมู่
            $table->string('sub_district')->nullable();   // ตำบล
            $table->string('district')->nullable();       // อำเภอ
            $table->string('province')->nullable();       // จังหวัด

            // 4. ข้อมูลระบบ (จำรหัสผ่าน, วันที่สมัคร)
            $table->rememberToken();
            $table->timestamps();
        });

        // ตารางสำหรับ Reset Password (มาตรฐาน Laravel)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // ตาราง Session (มาตรฐาน Laravel)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
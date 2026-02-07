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
        // 1. จัดการตาราง animals
        if (Schema::hasTable('animals')) {
            Schema::table('animals', function (Blueprint $table) {
                // เช็คว่าถ้ายัง 'ไม่มี' คอลัมน์ animal_image ค่อยสร้าง
                if (!Schema::hasColumn('animals', 'animal_image')) {
                    $table->string('animal_image')->nullable()->after('animal_species');
                }
            });
        }

        // 2. จัดการตาราง cases
        if (Schema::hasTable('cases')) {
            Schema::table('cases', function (Blueprint $table) {
                // เช็คว่าถ้ายัง 'ไม่มี' คอลัมน์ symptom_image ค่อยสร้าง
                if (!Schema::hasColumn('cases', 'symptom_image')) {
                    $table->string('symptom_image')->nullable()->after('symptoms');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            if (Schema::hasColumn('animals', 'animal_image')) {
                $table->dropColumn('animal_image');
            }
        });

        Schema::table('cases', function (Blueprint $table) {
            if (Schema::hasColumn('cases', 'symptom_image')) {
                $table->dropColumn('symptom_image');
            }
        });
    }
};
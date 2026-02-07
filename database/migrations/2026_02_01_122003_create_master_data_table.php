<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_data', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // เอาไว้แยกประเภท เช่น 'DISEASE' (โรค), 'MEDICINE' (ยา)
            $table->string('name'); // ชื่อโรค หรือ ชื่อยา
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_data');
    }
};
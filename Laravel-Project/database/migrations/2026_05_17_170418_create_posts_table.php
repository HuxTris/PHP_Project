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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Cột tiêu đề (varchar)
            $table->text('content'); // Cột nội dung (text)
            $table->integer('views')->default(0); // Cột lượt xem (số nguyên, mặc định là 0)
            $table->timestamps(); // Tự động tạo 2 cột: created_at và updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

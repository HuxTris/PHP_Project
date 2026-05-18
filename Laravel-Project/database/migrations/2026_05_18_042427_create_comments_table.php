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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            
            // Nội dung bình luận
            $table->text('noidung'); 
            
            // KHÓA NGOẠI: Liên kết bình luận này thuộc về bài viết nào
            // Bắt buộc phải viết đúng cú pháp: tenbangsoit_id
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};

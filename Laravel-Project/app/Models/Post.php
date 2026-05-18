<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory; // Kích hoạt tính năng Factory cho Model này

    // Cho phép Laravel tự động lưu các cột này khi dùng hàm ::create()
    protected $fillable = ['title', 'content', 'views'];
}

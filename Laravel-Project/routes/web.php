<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/trangchu',
    [HomeController::class, 'index']
);

Route::get('/thong_bao', function () {
    $test1 = app('ThongBaoHT');
    return $test1->__construct();
});

// Route::get('/cache-put', function () {
//     // luu gia tri vao cache theo cach truyen thong
//     $cache = app()->make('cache'); // lấy service từ container
//     $cache->put('name', 'Phan Huu Tri',60);

//     return 'Lưu giá trị thành công';
// });

// Route::get('/cache-get', function () {
//     // lay gia tri trong cache
//     $cache = app()->make('cache');
//     $value = $cache->get('name');

//     return 'Giá trị lấy từ cache: ' . $value .'';
// });


Route::get('/cache-put-fa', function () {
    Cache::put('name', "Trí nè con trai", 90);

    return "Đã lưu giá trị bằng Facades thành công";
});

Route::get("/cache-get-fa", function () {
    $value = Cache::get('name');

    return "Vừa mới lấy giá trị xong: $value";
});

// Group chung một Controller cho gọn gàng (Giống như đưa khách vào phòng ban để xử lý)
Route::controller(HomeController::class)->group(function () {
    // 1. Dùng GET để lấy trang web hiển thị form ra
    Route::get('/tintuc', 'hienThiForm');

    // 2. Dùng POST để hứng dữ liệu do người dùng ấn "Gửi"
    Route::post('/tintuc', 'xuLyForm')->name('postnews'); // name postnews sẽ được dùng cho file blade view gọi để chuyển hướng
});


// prefix
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', function () {
        return 'admin dashboard';
    })->name('dashboard');

    Route::get('users', function () {
        return 'admin users';
    })->name('users');
});

Route::get('/test', function () {
    return('bạn đủ tuổi rồi');
})->middleware('checkold');


Route::controller(DashboardController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
    Route::get('/xemsoluong/{soluong}','soluong')->name('soluong');
    Route::get('view-tintuc','tintuc')->name('viewtintuc');
}); 
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return 'Đây là trang admin dashboard';
    }

    public function soluong($soluong)
    {
        return 'Số lượng người dùng là: ' . $soluong;
    }

    public function tintuc() {
        return view('tin_tuc');
    }
}

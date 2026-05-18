<?php
namespace App\Http\Controllers;
class HomeController
{
    public function index()
    {
        return 'Controller Home Build';
    }

    // Hàm dùng cho Route GET: Hiển thị form để người dùng nhập
    public function hienThiForm()
    {
        return view('pot_tin_tuc');
    }

    // Hàm dùng cho Route POST: Xử lý dữ liệu sau khi bấm Gửi
    public function xuLyForm(\Illuminate\Http\Request $request)
    {
        // Nhận dữ liệu từ Request truyền vào
        $data = $request->input('fullname', 'Chưa nhập họ tên');

        // Gửi sang view tin_tuc
        return view('tin_tuc', compact('data'));
    }
}
?>
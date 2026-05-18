<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Xin chào tôi đang test trang tin tức</h1>
    
    <!-- Gọi component dạng mặc định (type = success) -->
    <x-alert>
        <strong>Thành công!</strong> Cập nhật dữ liệu hoàn tất.
    </x-alert>

    <!-- Gọi component dạng cảnh báo (truyền type = danger) -->
    <x-alert type="danger">
        <strong>Lỗi:</strong> Biến data được truyền vào là: {{ $data }}
    </x-alert>

</body>
</html>
<h1>Post tin tức</h1>

<form action="{{ route('postnews') }}" method="POST">
    @csrf
    <input type="text" name="fullname" placeholder="Họ tên">
    <button type="submit">Gửi</button>
</form>
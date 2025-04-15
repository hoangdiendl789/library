
@extends('layout.master')

@section('title')
Giỏ hàng
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/contact.css') }}">
@endsection



@section('content')
<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <div class="container">
        <h1>Xin cảm ơn!</h1>
        <p>Chúng tôi rất trân trọng việc bạn dành thời gian để gửi góp ý. Ý kiến của bạn giúp chúng tôi cải thiện và mang lại trải nghiệm tốt hơn cho mọi người.</p>
        <p>Nếu bạn có thêm ý kiến muốn chia sẻ, đừng ngần ngại liên hệ với chúng tôi bất cứ lúc nào.</p>
        <a href="{{ route('home') }}">Quay về trang chủ</a>
    </div>
</body>
@endsection


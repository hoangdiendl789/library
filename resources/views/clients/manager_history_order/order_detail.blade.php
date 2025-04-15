@extends('layout.master')

@section('title')
Chi tiết đơn hàng
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/history_order.css') }}">
@endsection

@section('content')
<body>
    <div class="page-container">
        <a  href="{{ route('history.order', Auth::id()) }}" class="back-link">← Quay lại</a>
        <h1 class="page-title">Chi tiết đơn hàng</h1>
        <table>
            <thead>
                <tr>
                    <th>Id hoá đơn</th>
                    <th>Id</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderDetail as $key => $value)
                <tr>
                    <td>{{ $value->order_id }}</td>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->book_name }}</td>
                    <td>{{ $value->price }}</td>
                    <td>{{ $value->quantity }}</td>
                    <td>{{ $value->total_price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
@endsection


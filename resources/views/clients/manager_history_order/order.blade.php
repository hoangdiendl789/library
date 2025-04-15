@extends('layout.master')

@section('title')
Lịch sử đặt hàng
@endsection

@section('head')
<link rel="stylesheet" type="text/css" href="{{ URL::asset('clients/css/history_order.css') }}">
@endsection

@section('content')
<body>
    <div class="page-container">
        <a href="{{ route('home') }}" class="back-link">← Quay lại</a>
        <h1 class="page-title">Lịch sử mua hàng</h1>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Người mua</th>
                    <th>Tên người nhận</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Ngày mua</th>
                    <th>Ghi chú</th>
                    <th>Thanh toán</th>
                    <th colspan="2">Action</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order as $key => $value)
                <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->user_name }}</td>
                    <td>{{ $value->guest_name }}</td>
                    <td>{{ $value->phone }}</td>
                    <td>{{ $value->address }}</td>
                    <td>{{ $value->date }}</td>
                    <td>{{ $value->note }}</td>
                    <td>{{ $value->payment }}</td>
                    @if($value->status == 0)
                    <td ><a href="{{ route('update.order',$value->id ) }}"><i title="update" class="bi bi-pen text-warning"></i></a></td>
                    @else
                    <td></td>
                    @endif
                    <td><a href="{{ route('order.detail',$value->id ) }}"><i title="Detail" class="bi bi-ticket-detailed-fill text-success"></i></a></td>
                    @switch($value->status)
                        @case(0)
                             <td> <span class="status-badge status-new">Mới 🟢</span>  </td>
                        @break
                        @case(1)
                             <td> <span class="status-badge status-in-progress">Đang giao 🟡</span>  </td>
                        @break
                        @case(2)
                             <td> <span class="status-badge status-delivered">Đã giao ✅</span>  </td>
                        @break
                        @case(3)
                             <td> <span class="status-badge status-canceled">Đã hủy ❌</span>  </td>
                        @break
                    @default
                             <td> <span class="status-badge status-canceled">Lỗi</span>  </td>
                    @endswitch
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
@endsection


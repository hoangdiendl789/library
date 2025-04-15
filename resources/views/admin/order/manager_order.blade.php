@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST ORDER</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Order</li>
</ol>
<table class="table table-bordered text-center">
    <h5>Quantity : {{ $orders->count() }}</h5>
    <thead>
        <tr>
            <th>Id</th>
            <th>Người mua</th>
            <th>Tên người nhận</th>
            <th>Số điện thoại</th>
            <th>Địa chỉ</th>
            <th>Ghi chú</th>
            <th>Thanh toán</th>
            <th>Trạng thái</th>
            <th>Cập nhật</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $key => $value)
        <tr>
            <td>{{ $value->id }}</td>
            <td>{{ $value->user_name }}</td>
            <td>{{ $value->guest_name }}</td>
            <td>{{ $value->phone }}</td>
            <td>{{ $value->address }}</td>
            <td>{{ $value->note }}</td>
            <td>{{ $value->payment }}</td>
           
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
            <td>
                <form action="{{ route('admin.update.order', $value->id) }}" method="POST" 
                    style="display: flex; align-items: center; gap: 10px; background: #f9f9f9; padding: 10px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
                  @method('put')
                  @csrf
                  <select name="status" id="" required
                          style="padding: 5px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">
                      <option selected>Trạng thái</option>
                      <option value="1">Đang giao</option>
                      <option value="2">Đã giao</option>
                      <option value="3">Hủy</option>
                  </select>
                  <button style="background-color: #007bff; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 7px;">
                      Cập nhật
                  </button>
              </form>
              
        </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="modal fade show" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class=" modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content w-50 mx-auto bg-info">
            <div class="modal-body text-center fw-bold text-danger">
                ....
            </div>
        </div>
    </div>
</div>
@endsection


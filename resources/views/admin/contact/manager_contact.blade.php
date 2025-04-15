@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST CONTACTS</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Contacts</li>
</ol>
<table class="table table-bordered text-center">
    <h5>Quantity : {{ $contacts->count() }}</h5>
    <thead>
        <tr>
            <th>Id</th>
            <th>Người gửi</th>
            <th>Nội dung</th>
            <th>Thời gian</th>
            <th>Trạng thái</th>
            <th>Cập nhật</th>
        </tr>
    </thead>
    <tbody>
        @foreach($contacts as $key => $value)
        <tr>
            <td>{{ $value->id }}</td>
            <td>{{ $value->user_name }}</td>
            <td>{{ $value->content }}</td>
            <td>{{ $value->created_at }}</td>
            @switch($value->status)
            @case(0)
            <td> <span class="status-badge status-new">Mới 🟢</span> </td>
            @break
            @case(1)
            <td> <span class="status-badge status-in-progress">Đã phản hồi ✅</span> </td>
            @break
            @default
            <td> <span class="status-badge status-canceled">Lỗi</span> </td>
            @endswitch
            @if($value->status == 0)
            <td>
                <form action="{{ route('update.contacts', $value->id) }}" method="POST" style="
                        display: flex; 
                        align-items: center; 
                        gap: 10px; 
                        background: linear-gradient(135deg, #f9f9f9, #ffffff); 
                        padding: 15px; 
                        border-radius: 10px; 
                        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
                        border: 1px solid #e0e0e0;
                    ">
                    @method('put')
                    @csrf

                    <input type="text" name="content" placeholder="Nhập nội dung phản hồi" style="
                    flex: 1; 
                    padding: 8px 12px; 
                    border: 1px solid #dcdcdc; 
                    border-radius: 6px; 
                    font-size: 14px; 
                    outline: none;
                    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
                    ">
                    <button style="
                        background-color: #007bff; 
                        color: white; 
                        padding: 8px 15px; 
                        border: none; 
                        border-radius: 6px; 
                        cursor: pointer; 
                        font-size: 14px; 
                        transition: background-color 0.3s ease;
                    " onmouseover="this.style.backgroundColor='#0056b3';" onmouseout="this.style.backgroundColor='#007bff';">
                        Phản hồi
                    </button>
                </form>


            </td>
            @else
            <td></td>
            @endif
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


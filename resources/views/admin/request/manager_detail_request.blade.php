@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST DETAIL REQUEST BORROW </h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.requests.index') }}">List Request Borrow</a></li>
    <li class="breadcrumb-item active">List Detail Request Borrow</li>
    <li class="breadcrumb-item active"> Request ID : {{ $requests_detail[0]->borrow_requests_id }} </li>
</ol>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Id Request</th>
                <th>Id</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>Act</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests_detail as $key => $request)
                <tr class="father {{ $request->id }}" id = {{ $request->id }}>
                    <td>{{ $request->borrow_requests_id }}</td>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->name }}</td>
                    <td>{{ $request->quantity }}</td>
                    <td>
                    <button class="badge bg-danger btn-delete">Từ chối</button>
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
<script>
    $(".btn-delete").click(function(){
        var id = $(this).closest(".father").attr("id")
        console.log(id)
        $.ajax({
            url : '/admin/borrow-return/request/detail/reject/' + id,
            type : 'DELETE',
            data : {
                _token : '{{ csrf_token() }}'
            },
            success: function(response, _, jqXHR ){
                console.log(response.message)
                if(jqXHR.status == 200){
                    $(`.${id}`).remove()
                }
                new  bootstrap.Modal("#exampleModal").show();
                $(".modal-body").text(response.message)
            },
            errors : function(){
                console.log('Đã xảy ra lỗi')
            }
        })
    })
    </script>

@endsection

@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST PENDING BORROW </h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Pending Borrow</li>
</ol>
    <table class="table table-bordered text-center">
        <h5>Quantity : {{ $borrow_return->count() }}</h5>
        <thead>
            <tr>
                <th>Id</th>
                <th>User Name</th>
                <th>Approver</th>
                <th>Borrowed Date</th>
                <th>Due Date</th>
                <th>Description</th>
                <th>Act</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrow_return as $key => $value)
                <tr class="father" id = {{ $value->id }}>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->name_user }}</td>
                    <td>{{ $value->name_approver }}</td>
                    <td>{{ $value->borrow_date }}</td>
                    <td>{{ $value->due_date }}</td>
                    <td>{{ $value->description }}</td>
                    <td>
                    <button class="badge bg-success complete-btn">
                        Complete
                    </button>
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
        $(".complete-btn").click(function(e){
            var id = $(this).closest(".father").attr('id')
            console.log(id)
            $.ajax({
                url : '/admin/borrow-return/complete-return/' + id,
                type:  'patch' ,
                data : {
                    _token : '{{ csrf_token() }}'
                },
                success: function(result, _, jqXHR){
                    if(jqXHR.status == 200){
                        $(`#${id}`).addClass('d-none')
                    }
                    new bootstrap.Modal("#exampleModal").show();
                    $(".modal-body").text(result.message)
                },
                error : function(){
                    console.log('Đã xảy ra lỗi')
                }
            })
    
        })
    </script>
@endsection

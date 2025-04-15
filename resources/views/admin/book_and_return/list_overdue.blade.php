@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST OVERDUE BORROW </h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Overdue Borrow</li>
</ol>
    <table class="table table-bordered text-center">
        <h5>Quantity : {{ count($array) }}</h5>
        <thead>
            <tr>
                <th>Id</th>
                <th>User Name</th>
                <th>Approver</th>
                <th>Borrowed Date</th>
                <th>Number Of Days Late</th>
                <th>Description</th>
                <th>Act</th>
            </tr>
        </thead>
        <tbody>
            @foreach($array as $key => $value)
                <tr class="father" id = {{ $value['id'] }}>
                    <td>{{ $value['id'] }}</td>
                    <td>{{ $value['user_name'] }}</td>
                    <td>{{ $value['approver_name'] }}</td>
                    <td>{{ $value['borrow_date'] }}</td>
                    <td>{{ $value['number_day_overdue'] }}</td>
                    <td>{{ $value['description'] }}</td>
                    <td>
                    <button class="badge bg-danger complete-btn complete-btn{{ $value['id']  }}">
                        Reminder
                    </button>
                    <button class="badge bg-danger btn-load{{ $value['id'] }} d-none"  disabled>
                        <span class="spinner-grow spinner-grow-sm"></span>
                        Reminder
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
                url : '/admin/borrow-return/reminder-overdue/' + id,
                type:  'get' ,
                data : {
                    _token : '{{ csrf_token() }}'
                },
                beforeSend : function(){
                    $(`.complete-btn${id}`).addClass('d-none');
                    $(`.btn-load${id}`).removeClass('d-none');
                },
                success: function(result, _, jqXHR){
                    $(`.complete-btn${id}`).removeClass('d-none');
                    $(`.btn-load${id}`).addClass('d-none');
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

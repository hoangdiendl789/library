@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST REQUEST BORROW</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Request Borrow</li>
</ol>
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Id</th>
                <th>User Name</th>
                <th>Borrowed Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Description</th>
                <th>Act</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $key => $request)
                <tr class="father" id = {{ $request->id_brq }}>
                    <td>{{ $request->id_brq }}</td>
                    <td>{{ $request->name }}</td>
                    <td>{{ $request->borrow_date }}</td>
                    <td>{{ $request->due_date }}</td>
                    <td>{{ $request->status }}</td>
                    <td><textarea name="description" id="description" cols="22" rows="1"></textarea></td>
                    <td>
                            <div class="d-flex gap-2 ">
                                <button class="badge bg-success approve-btn btn-approve{{ $request->id_brq }}">
                                    Duyệt
                                </button>
                                <button class="badge bg-success approve-btn-load{{ $request->id_brq }} d-none"  disabled>
                                    <span class="spinner-grow spinner-grow-sm"></span>
                                    Duyệt
                                </button>

                                <button class="badge bg-danger reject-btn">
                                    Từ chối
                                </button>
                                <a href="{{ route('admin.requests.detail',  $request->id_brq) }}">
                                    <button  class="badge bg-info detail-btn ">
                                        Chi Tiết
                                    </button>
                                </a>
                               
                            </div>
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
    {{-- huỷ --}}
    <script>
        $(".reject-btn").click(function(){
            var id = $(this).closest(".father").attr("id")
            var description = $(this).closest(".father").find("textarea#description").val()
            console.log(description)
            $.ajax({
                url : '/admin/borrow-return/requests/reject/' + id,
                type : 'delete',
                data : {
                    description : description,
                    _token : '{{ csrf_token() }}'
                },
               
                success: function(response, _, jqXHR ){
                    
                    if(jqXHR.status == 200){
                        $(`#${id}`).addClass('d-none')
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
    {{-- duyệt --}}
<script>
    $(".approve-btn").click(function(){
        var id = $(this).closest(".father").attr("id")
        var description = $(this).closest(".father").find("textarea#description").val()
        $.ajax({
            url : '/admin/borrow-return/requests/approve/' + id,
            type : 'POST',
            data : {
                description : description,
                _token : '{{ csrf_token() }}'
            },
            beforeSend : function(){
                $(`.btn-approve${id}`).addClass('d-none')
                $(`.approve-btn-load${ id }`).removeClass('d-none')
            },
            success: function(response, _, jqXHR ){
                $(`.btn-approve${id}`).removeClass('d-none')
                $(`.approve-btn-load${id}`).addClass('d-none')
                if(jqXHR.status == 200){
                    $(`#${id}`).addClass('d-none')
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

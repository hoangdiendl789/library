@extends('admin.layouts.master_admin')
@section('title', 'Quản lý đánh giá')
@section('content')
<h1 class="mt-4">LIST COMMENT</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Comment</li>
</ol>
    <table class="table table-bordered text-center">
        <h5>Quantity : {{ $feedback->count() }}</h5>
        <h5>Id Book : {{ $feedback[0]['id'] }}</h5>
        <h5 class="fw-bold">Name Book : <label class="text-info">{{ $feedback[0]['book_name'] }}</label></h5>
        <thead>
            <tr>
                <th>Id</th>
                <th>User Name</th>
                <th>Comment</th>
                <th>Rating</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($feedback as $key => $value)
                <tr class="father" id = {{ $value->id }}>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->user_name }}</td>
                    <td>{{ $value->comment }}</td>
                    <td>{{ $value->rating }}</td>
                    <td>{{ $value->created_at }}</td>
                    <td>
                    <button class="badge bg-danger comment-btn comment-btn-{{  $value->id }}">
                        Detele
                    </button>
                    <button class="badge bg-danger btn-load{{ $value->id }} d-none"  disabled>
                        <span class="spinner-grow spinner-grow-sm"></span>
                        Detele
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
        $(".comment-btn").click(function(e){
            var id = $(this).closest(".father").attr('id')
            console.log(id)
            $.ajax({
                url : '/admin/book/delete-comment/' + id,
                type:  'delete' ,
                data : {
                    _token : '{{ csrf_token() }}'
                },
                beforeSend : function(){
                    $(`.comment-btn-${id}`).addClass('d-none');
                    $(`.btn-load${id}`).removeClass('d-none');
                },
                success: function(result, _, jqXHR){
                    $(`.comment-btn-${id}`).removeClass('d-none');
                    $(`.btn-load${id}`).addClass('d-none');
                    $(`#${id}`).addClass('d-none');
                    new bootstrap.Modal("#exampleModal").show();
                    $(".modal-body").text(result.message)
                    console.log(result.message)
                },
                error : function(){
                    console.log('Đã xảy ra lỗi')
                }
            })
    
        })
    </script>
@endsection

@extends('admin.layouts.master_admin')
@section('manager_user')
<h1 class="mt-4">USER LIST</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Book List</li>
</ol>

    <section class="book-list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>name</th>
                    <th>birthday</th>
                    <th>user_name</th>
                    <th>phone</th>
                    <th>email</th>
                    <th>Deleted</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user as $key => $value)
                <tr id="father" class="{{ $value->id }}">
                    <td >{{ $value->id }}</td>
                    <td>{{ $value->name }} </td>
                    <td>{{ $value->birthday }}</td>
                    <td>{{ $value->user_name }}</td>
                    <td>{{ $value->phone }}</td>
                    <td>{{ $value->email }}</td>
                    <td class="deleted{{$value->id}}">{{ $value->deleted_at }}</td>
                    <td>
                        @if($value->deleted_at == null)
                            <form action="{{ route('delete-user', ['id' => $value->id]) }}" method="POST">
                                @csrf
                                @method('delete')
                                <button data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" class="btn-delete delete-{{ $value->id }}"><i class="bi bi-trash"></i></button>
                            </form>
                        @else
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Delete permanently" class="btn btn-warning text-danger"><i class="bi bi-trash"></i></button>
                        @endif
                        
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="modal fade show" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Notification</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  
                </div>
                <div class="modal-footer"> 
                  <button type="button" class="btn btn-danger "  data-bs-dismiss="modal">Close</button>
                  <button type="button"  class="btn btn-info btn-1">Save</button>
                </div>
              </div>
            </div>
          </div>
    </section>
<script>
    $(".btn-delete").click(function(e){
        e.preventDefault();
        var id = $(this).closest("#father").attr('class')
        $.ajax({
            url : '/admin/user/delete/' + id,
            type:  'DELETE' ,
            data : {
                _token : '{{ csrf_token() }}'
            },
            success: function(result){
                new bootstrap.Modal("#exampleModal").show();
                $(".modal-body").text(result.message)
                $(`.deleted${id}`).text(result.delete)
                $(`.delete-${id}`).removeClass("btn-delete")    
                $(`.delete-${id}`).addClass("btn btn-warning text-danger")
            },
            error : function(){
                console.log('Đã xảy ra lỗi')
            }
        })

    })
</script>

@endsection
 
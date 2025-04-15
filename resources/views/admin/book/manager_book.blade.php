@extends('admin.layouts.master_admin')
@section('manager_book')
<h1 class="mt-4">BOOK LIST</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Book List</li>
</ol>

    <section class="book-list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Origin</th>
                    <th>Quantity</th>
                    <th>Deleted</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($book as $key => $value)
                <tr id="father" class="{{ $value->id }}">
                    <td >{{ $value->id }}</td>
                    <td>
                        <img src="{{ asset('storage/images/' . $value->image) }}" style="
                            height: 89px;
                            width: 84px;
                            ">
                    </td>
                    <td>{{ $value->name }}</td>
                    <td>{{ $value->author }}</td>
                    <td>{{ $value->price }}</td>
                    <td>{{ $value->cateName }}</td>
                    <td>{{ $value->quantity }}</td>
                    <td class="deleted{{$value->id  }}">{{ $value->deleted_at }}</td>
                    <td>
                        <a class="text-decoration-none text-info" href="{{ route('list-feedback', ['id' => $value->id ]) }}">
                            <i class="bi bi-chat"></i> Detail
                        </a>
                    </td>
                    <td>
                        @if( $value->status == '1')
                        Đang bán
                        @else
                        chưa bán
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('edit-book', ['id' => $value->id]) }}">
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Edit" class="btn btn-primary"><i class="bi bi-brush"></i></button>
                        </a>
                    </td>
                    <td>
                        @if($value->deleted_at == null)
                            <form method="POST">
                                @csrf
                                @method('delete')
                                <button data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" class="btn-delete delete-{{ $value->id }}"><i class="bi bi-trash"></i></button>
                            </form>
                        @else
                            <button type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete permanently" class="btn btn-warning text-danger"><i class="bi bi-trash"></i></button>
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
            url : '/admin/book/delete/' + id,
            type:  'DELETE' ,
            data : {
                _token : '{{ csrf_token() }}'
            },
            success: function(result){
                new bootstrap.Modal("#exampleModal").show();
                $(".modal-body").text(result.message)
                $(`.deleted${id}`).text(result.deleted)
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
 
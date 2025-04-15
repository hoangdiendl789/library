@extends('admin.layouts.master_admin')
@section('manager_book')
<h1 class="mt-4">SLIDE LIST</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Slide List</li>
</ol>

    <section class="book-list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($slides as $key => $value)
                <tr id="father" class="{{ $value->id }}">
                    <td >{{ $value->id }}</td>
                    <td>
                        <img src="{{ asset('storage/images/' . $value->path) }}" style="
                            height: 89px;
                            width: 84px;
                            ">
                    </td>
                    <td>{{ $value->title }}</td>
                    <td>{{ $value->description }}</td>
                    <td>
                        <form action="{{ route('delete-slide', ['id' => $value->id]) }}" method="POST">
                            @csrf
                            @method('delete')
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" class="btn-delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('slide.edit', ['id' => $value->id]) }}">
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Edit" class="btn btn-primary"><i class="bi bi-brush"></i></button>
                        </a>
                    </td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

@endsection
 
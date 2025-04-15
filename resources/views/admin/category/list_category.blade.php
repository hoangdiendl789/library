@extends('admin.layouts.master_admin')
@section('manager_book')
<h1 class="mt-4">CATEGORIES LIST</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Categories List</li>
</ol>

    <section class="book-list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>name</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $key => $value)
                <tr id="father" class="{{ $value->id }}">
                    <td >{{ $value->id }}</td>
                    <td>{{ $value->name }}</td>
                    <td>
                        <form action="{{ route('delete.category', ['id' => $value->id]) }}" method="POST">
                            @csrf
                            @method('delete')
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" class="btn-delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('edit.category', ['id' => $value->id]) }}">
                            <button data-bs-toggle="tooltip" data-bs-placement="top" title="Edit" class="btn btn-primary"><i class="bi bi-brush"></i></button>
                        </a>
                    </td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

@endsection
 
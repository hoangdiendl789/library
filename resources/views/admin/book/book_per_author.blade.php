@extends('admin.layouts.master_admin')
@section('title', 'Quản lý tác giả')
@section('content')
<h1 class="mt-4">Author Statistics By Book</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Author</li>
</ol>
    <table class="table table-bordered text-center">
        <h5>Quantity : {{ $author->count() }}</h5>
        <thead>
            <tr>
                <th>Name</th>
                <th>Quantity Book</th>
            </tr>
        </thead>
        <tbody>
            @foreach($author as $key => $value)
                <tr class="father" >
                    <td>{{ $value->author }}</td>
                    <td>{{ $value->number }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

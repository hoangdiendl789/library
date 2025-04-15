@extends('admin.layouts.master_admin')
@section('title', 'Quản lý yêu cầu mượn')
@section('content')
<h1 class="mt-4">LIST RETURNTED COMPLETE</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="{{ route('home-admin') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">List Returnted Complete</li>
</ol>
<table class="table table-bordered text-center">
    <h5>Quantity : {{ $completes->count() }}</h5>
    <thead>
        <tr>
            <th>Id</th>
            <th>User Name</th>
            <th>Approver</th>
            <th>Borrowed Date</th>
            <th>Number Of Days Late</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        @foreach($completes as $key => $value)
        <tr class="father" id={{ $value->id }}>
            <td>{{ $value->id }}</td>
            <td>{{ $value->name_user }}</td>
            <td>{{ $value->name_approver }}</td>
            <td>{{ $value->borrow_date }}</td>
            <td>{{ $value->due_date }}</td>
            <td>{{ $value->description }}</td>
            <td>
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
@endsection


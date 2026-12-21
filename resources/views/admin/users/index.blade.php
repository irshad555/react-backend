@extends('admin.layouts.app', ['pagetitle' => 'Users'])

@section('title', 'Users')

@section('content')
<!-- Start Container Fluid -->
<div class="container-fluid">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb py-0">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Users</li>
        </ol>
    </nav>

    <!-- Start here.... -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div>
                        <div class="">
                            <table id="userTable" class="table table-bordered table-striped" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>SI.No</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>User name</th>
                                        <th>Email</th>
                                         <th>Role</th>
                                        <th>Created at</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('admin-assets/images/users/dummy-avatar.jpg') }}"
                                                alt="User Image"
                                                width="50"
                                                height="50"
                                                style="object-fit: cover; border-radius: 50%;">
                                        </td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role_names ?? '-' }}</td>
                                        <td>{{ optional($user->created_at)->format('d-m-Y') ?? '-' }}</td>
                                        <td>{{ $user->status_title ?? 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- End Container Fluid -->
@endsection

@push('styles')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<style>
    .head-style {
        margin-bottom: 35px;
    }

    .dataTables_filter {
        margin-bottom: 15px;
    }
</style>

@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>
    let table = $('#userTable').DataTable({
        pageLength: 10,
        processing: true,
        serverSide: false,
        destroy: true,
        order: [
            [0, "asc"]
        ],
        language: {
            emptyTable: "No records found"
        }
    });
</script>
@endpush
@extends('admin.layouts.app')

@push('libraries_top')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
@endpush
<style>
    table tbody tr td, table thead tr th {
        text-align: left !important;
    }
</style>
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{ trans('admin/main.reports') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a>{{ trans('admin/main.reports') }}</a></div>
                <div class="breadcrumb-item"><a href="#">{{ trans('admin/main.users_list') }}</a></div>
            </div>
        </div>
    </section>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-md font-14" id="example">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>File Name</th>
                            <th>Date Generated</th>
                            <th>File Size</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paginated as $file)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $file['name'] }}</td>
                                <td>{{ $file['lastModified'] }}</td>
                                <td>{{ $file['size'] }}</td>
                                <td>
                                    <a class="link link-primary" href="{{ route('admin.downloadStudentsExport', $file['name']) }}"><i class="fa fa-file-download"></i> </a> |
                                    <a class="link text-danger" onclick="return confirm('Are you sure you want to delete this file?')" href="{{ route('admin.deleteExport', $file['name']) }}"><i class="fa fa-trash"></i> </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
        });
    </script>
@endsection

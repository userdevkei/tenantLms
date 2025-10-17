@extends('admin.layouts.app')
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{ trans('admin/main.comments_reports') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ getAdminPanelUrl() }}">{{trans('admin/main.dashboard')}}</a>
                </div>
                <div class="breadcrumb-item">{{ trans('admin/main.comments_reports') }}</div>
            </div>
        </div>

        <div class="section-body">

            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-header row col-md-12">
                            <!-- Filter Form Section -->
                            <div>
                                <form method="POST" action="">
                                    @csrf
                                    <div class="row row-cols-4 g-2">
                                        <div class="">
                                            <label for="search">Search</label>
                                            <input name="search" value="{{ $search }}" id="search" class="form-control" type="text">
                                        </div>
                                        <div class="">
                                            <label for="fdate">From</label>
                                            <input name="fdate" value="{{$fdate}}" id="fdate" class="form-control" type="date">
                                        </div>
                                        <div class="">
                                            <label for="tdate">To</label>
                                            <input name="tdate" value="{{$tdate}}" id="tdate" class="form-control" type="date">
                                        </div>
                                        <div class="d-flex flex-column">
                                            <!-- Invisible label to maintain alignment -->
                                            <label class="invisible">Actions</label>
                                            <div>
                                                <!-- Hidden input to specify the action -->
                                                <input type="hidden" name="action" id="action" value="filter">
                                                <button class="btn btn-primary btn-sm me-2" type="submit" onclick="document.getElementById('action').value='filter'">Filter</button>
                                                @can('admin_users_export_excel')
                                                    <button class="btn btn-success btn-sm" type="submit" onclick="document.getElementById('action').value='export'">Export</button>
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example" class="table table-sm table-bordered table-striped font-14">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ trans('admin/main.user') }}</th>
                                        <th class="text-left">{{ trans('admin/main.post_or_webinar') }}</th>
                                        <th>{{ trans('site.message') }}</th>
                                        <th>{{ trans('public.date') }}</th>
                                        <th>{{ trans('admin/main.action') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($reports as $report)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $report->user->id .' - '.$report->user->full_name }}</td>
                                            <td class="text-left" width="20%">
                                                <a href="{{ $report->$itemRelation->getUrl() }}" target="_blank">
                                                    {{ $report->$itemRelation->title }}
                                                </a>
                                            </td>
                                            <td width="25%">{{ nl2br($report->message) }}</td>
                                            <td>{{ dateTimeFormat($report->created_at, 'Y M j | H:i') }}</td>

                                            <td width="150px">


                                                <a href="{{ getAdminPanelUrl() }}/comments/{{ $page }}/{{ $report->comment_id }}/edit" class="btn-transparent  text-primary" data-toggle="tooltip" data-placement="top" title="{{ trans('admin/main.show') }}">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                @include('admin.includes.delete_button',['url' => getAdminPanelUrl().'/comments/'. $page .'/reports/'.$report->id.'/delete','btnClass' => ''])

                                            </td>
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
    </section>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
        });
    </script>
@endsection


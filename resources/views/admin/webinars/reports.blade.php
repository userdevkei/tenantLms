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
            <h1>{{ $pageTitle }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ getAdminPanelUrl() }}">{{trans('admin/main.dashboard')}}</a>
                </div>
                <div class="breadcrumb-item">{{ $pageTitle }}</div>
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
                                <table class="table table-bordered table-sm table-striped font-14" id="example">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ trans('admin/main.user') }}</th>
                                            <th class="text-left">{{ trans('admin/main.class') }}</th>
                                            <th class="text-center">{{ trans('product.reason') }}</th>
                                            <th class="text-center">{{ trans('public.date') }}</th>
                                            <th>{{ trans('admin/main.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($reports as $report)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            @if (!empty($report->user->id))

                                            <td>{{ $report->user->id .' - '.$report->user->full_name }}</td>

                                            @else

                                            <td class="text-danger">Deleted User</td>


                                            @endif

                                            <td class="text-left" width="30%">
                                                <a href="{{ $report->webinar->getUrl() }}" target="_blank">
                                                    {{ $report->webinar->title }}
                                                </a>
                                            </td>

                                            <td class="text-center">
                                                <button type="button" class="js-show-description btn btn-sm btn-outline-primary">{{ trans('admin/main.show') }}</button>
                                                <input type="hidden" class="report-reason" value="{{ nl2br($report->reason) }}">
                                                <input type="hidden" class="report-description" value="{{ nl2br($report->message) }}">
                                            </td>

                                            <td class="text-center">{{ dateTimeFormat($report->created_at, 'j M Y | H:i') }}</td>

                                            <td width="150px" class="text-center">
                                                @can('admin_webinar_reports_delete')
                                                    @include('admin.includes.delete_button',['url' => getAdminPanelUrl().'/reports/webinars/'.$report->id.'/delete','btnClass' => 'btn-sm'])
                                                @endcan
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

    <!-- Modal -->
    <div class="modal fade" id="reportMessage" tabindex="-1" aria-labelledby="reportMessageLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportMessageLabel">{{ trans('panel.report') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="">
                        <h5 class="font-weight-bold js-reason">{{ trans('product.reason') }}: <span class="font-weight-light"></span></h5>

                        <div class="mt-2 js-description">
                            <h5 class="font-weight-bold js-reason">{{ trans('site.message') }} :</h5>
                            <p class="mt-2">

                            </p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('admin/main.close') }}</button>
                </div>
            </div>
        </div>
    </div>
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

@push('scripts_bottom')
    <script src="{{ asset('assets/default/js/admin/webinar_reports.min.js') }}"></script>
@endpush

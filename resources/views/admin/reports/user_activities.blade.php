@extends('admin.layouts.app')
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
@push('libraries_top')

@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{ __('User Activities') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">{{ __('Reports') }}</a></div>
                <div class="breadcrumb-item">{{ __('User Activities') }}</div>
            </div>
        </div>
    </section>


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
            <div class="table-responsive text-center">
                <table id="example" class="table table-striped table-sm table-bordered font-14">
                    <thead>
                    <tr>
                        <th>{{ __('#') }}</th>
                        <th>{{ __('User Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Role') }}</th>
                        <th>{{ __('Registered') }}</th>
                        <th>{{ __('Last Activity') }}</th>
                        <th>{{ __('Last Enrollment') }}</th>
                        <th>{{ __('Last Login Country') }}</th>
                        <th>{{ __('Last Login OS') }}</th>
                        <th>{{ __('Study Time') }}</th>
                        <th>{{ __('Total Time on Platform') }}</th>
                        <th>{{ __('Courses') }}</th>
                        <th>{{ __('Certificates') }}</th>

                    </tr>
                    </thead>

                    @foreach($activities as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->user_name }}</td>
                            <td>
                                <div class="media-body">
                                    <div class="text-primary mt-0 mb-1 font-weight-bold">{{ $item->email }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->role }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->registered_at }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->last_activity }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->last_enrollment }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->country }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->os }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->study_time }}</div>
                                </div>
                            </td>
                           <td>
                                <div class="media-body">
                                    <div >{{ $item->total_time }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div>{{ $item->courses }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="media-body">
                                    <div>{{ $item->certificates }}</div>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </table>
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

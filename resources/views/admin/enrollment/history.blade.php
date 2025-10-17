@extends('admin.layouts.app')
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
    }
</style>
@push('libraries_top')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
@endpush
@section('content')
<section class="section">
    <div class="section-header">
        <h1>{{ trans('update.enrollment_history') }}</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ getAdminPanelUrl() }}">{{trans('admin/main.dashboard')}}</a>
            </div>
            <div class="breadcrumb-item">{{ trans('update.enrollment_history') }}</div>
        </div>
    </div>

    <div class="section-body">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Enrollments</h4>
                        </div>
                        <div class="card-body">
                            {{ $totalEnrollments }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-calendar-alt"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Enrolled This Month</h4>
                        </div>
                        <div class="card-body">
                            {{ $thisMonthEnrollments }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-calendar-week"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Enrolled This Week</h4>
                        </div>
                        <div class="card-body">
                            {{ $thisWeekEnrollments }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-calendar-day"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Enrolled Today</h4>
                        </div>
                        <div class="card-body">
                            {{ $todayEnrollments }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        @can('admin_enrollment_export')
                            {{--<a href="{{ getAdminPanelUrl() }}/enrollments/export?{{ request()->getQueryString() }}" class="btn btn-primary">
                                {{ trans('admin/main.export_xls') }}
                            </a>--}}
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#reportFilter">
                                Filter Report
                            </button>

                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#fieldsFilter">
                                {{ trans('admin/main.export_xls') }}
                            </button>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped font-14" id="example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ trans('admin/main.student') }}</th>
                                        <th>Gender</th>
                                        <th>Email</th>
                                        <th>Affiliate Referrer</th>
                                        <th>Country</th>
                                        <th>State</th>
                                        <th>LGA</th>
                                        <th>{{ trans('admin/main.instructor') }}</th>
                                        <th>{{ trans('admin/main.item') }}</th>
                                        <th>{{ trans('admin/main.type') }}</th>
                                        <th>Date Enrolled</th>
{{--                                        <th>{{ trans('admin/main.date') }}</th>--}}
                                        <th>{{ trans('admin/main.status') }}</th>
                                        <th>{{ trans('admin/main.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                {{ $sale->student_name }}
                                                <div class="text-primary text-small font-600-bold">ID : {{ $sale->id }}</div>
                                            </td>
                                            <td>{{ ucfirst($sale->gender) }}</td>
                                            <td>{{ $sale->email }}</td>

                                            {{-- New: Affiliate Referrer --}}
                                            <td>
                                                @if($sale->affiliator_name)
                                                    {{ $sale->affiliator_name }}
                                                    <div class="text-small text-muted">Code: {{ $sale->code }}</div>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>

                                            <td>{{ $sale->country }}</td>
                                            <td>{{ $sale->state }}</td>
                                            <td>{{ $sale->lga }}</td>
                                            <td>
                                                {{ $sale->teacher_name }}
                                                <div class="text-primary text-small font-600-bold">ID : {{ $sale->teacher_id }}</div>
                                            </td>
                                            <td>
                                                {{ $sale->slug }}
                                                <div class="text-primary text-small font-600-bold">ID : {{ $sale->webinar_id }}</div>
                                            </td>
                                            <td>
                                                @if($sale->manual_added)
                                                    <span class="text-warning">{{ trans('public.manual') }}</span>
                                                @else
                                                    {{ trans('update.normal_purchased') }}
                                                @endif
                                            </td>
                                            <td>{{ Carbon\Carbon::parse($sale->updated_at)->format('Y-M-d') }}</td>
{{--                                            @php $timestamp = \App\Models\Sale::lastView($sale->buyer_id, $sale->webinar_id)->visited_at @endphp--}}
{{--                                            <td>{{ $timestamp == null ? 'No visit yet' : \Carbon\Carbon::createFromTimestamp($timestamp)->format('Y-M-d') }}</td>--}}
                                            <td>
                                                @if(!empty($sale->refund_at))
                                                    <span class="text-warning">{{ trans('admin/main.refund') }}</span>
                                                @elseif(!$sale->access_to_purchased_item)
                                                    <span class="text-danger">{{ trans('update.access_blocked') }}</span>
                                                @else
                                                    <span class="text-success">{{ trans('admin/main.success') }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @can('admin_sales_invoice')
                                                    @if($sale->webinar_id)
                                                        <a href="{{ getAdminPanelUrl() }}/financial/sales/{{ $sale->sale_id }}/invoice" target="_blank">
                                                            <i class="fa fa-print" title="{{ trans('admin/main.invoice') }}"></i>
                                                        </a>
                                                    @endif
                                                @endcan

                                                @if($sale->access_to_purchased_item)
                                                    @can('admin_enrollment_block_access')
                                                        @include('admin.includes.delete_button', [
                                                            'url' => getAdminPanelUrl().'/enrollments/'. $sale->sale_id .'/block-access',
                                                            'tooltip' => trans('update.block_access'),
                                                            'btnIcon' => 'fa-times-circle',
                                                        ])
                                                    @endcan
                                                @else
                                                    @can('admin_enrollment_enable_access')
                                                        @include('admin.includes.delete_button', [
                                                            'url' => getAdminPanelUrl().'/enrollments/'. $sale->sale_id .'/enable-access',
                                                            'tooltip' => trans('update.enable-student-access'),
                                                            'btnClass' => 'text-success ml-1',
                                                            'btnIcon' => 'fa-check',
                                                        ])
                                                    @endcan
                                                @endif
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

<div class="modal fade" id="reportFilter" tabindex="-1" role="dialog" aria-labelledby="reportFilter" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <h5 class="modal-title" id="fileUploadModalLabel">Filter Student Records</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">
                <form method="get" class="mb-0">

                    <div class="row">
                        {{-- ================== Existing Filters ================== --}}
                        <div class="col-12">
                            <h6 class="fw-bold mb-3">Existing Filters</h6>
                        </div>

                        <div class="col-md-4 col-sm-12 mb-3">
                            <label class="input-label">{{ trans('admin/main.search') }}</label>
                            <input type="text" class="form-control" name="item_title" value="{{ request()->get('item_title') }}">
                        </div>

                        <div class="col-md-4 col-sm-12 mb-3">
                            <label class="input-label">{{ trans('admin/main.email') }}</label>
                            <input name="email" type="text" class="form-control" value="{{ request()->get('email') }}">
                        </div>

                        <div class="col-md-4 col-sm-12 mb-3">
                            <label class="input-label">{{ trans('admin/main.course') }}</label>
                            <select name="webinar_ids[]" multiple class="form-control search-webinar-select2">
                                @if(!empty($webinars))
                                    @foreach($webinars as $webinar)
                                        <option value="{{ $webinar->id }}" selected>{{ $webinar->title }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-4 col-sm-12 mb-3">
                            <label class="input-label">{{ trans('admin/main.start_date') }}</label>
                            <input type="date" class="form-control" name="from" value="{{ request()->get('from') }}">
                        </div>

                        <div class="col-md-4 col-sm-12 mb-3">
                            <label class="input-label">{{ trans('admin/main.end_date') }}</label>
                            <input type="date" class="form-control" name="to" value="{{ request()->get('to') }}">
                        </div>

                        {{-- ================== Affiliate Filters ================== --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold mb-3">Affiliate Filters</h6>
                        </div>

                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="input-label">Referred?</label>
                            <select name="has_affiliate" class="form-control">
                                <option value="">All</option>
                                <option value="yes" {{ request()->get('has_affiliate') == 'yes' ? 'selected' : '' }}>Yes</option>
                                <option value="no" {{ request()->get('has_affiliate') == 'no' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="input-label">Affiliate Code</label>
                            <input type="text" name="affiliate_code" class="form-control" value="{{ request()->get('affiliate_code') }}">
                        </div>

                        {{-- ================== Location & Gender ================== --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold mb-3">Location & Gender</h6>
                        </div>

                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="input-label">Country</label>
                            <select name="country" class="form-control" data-plugin-selectTwo>
                                <option value="">All</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country }}" @if(request()->get('country') == $country) selected @endif>{{ $country }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="input-label">State</label>
                            <select name="state" class="form-control">
                                <option value="">All</option>
                                @foreach($states as $state)
                                    <option value="{{ $state }}" @if(request()->get('state') == $state) selected @endif>{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="input-label">LGA</label>
                            <select name="lga" class="form-control">
                                <option value="">All</option>
                                @foreach($lgas as $lga)
                                    <option value="{{ $lga }}" @if(request()->get('lga') == $lga) selected @endif>{{ $lga }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-sm-12 mb-3">
                            <label class="input-label">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">All</option>
                                <option value="male" @if(request()->get('gender') == 'male') selected @endif>Male</option>
                                <option value="female" @if(request()->get('gender') == 'female') selected @endif>Female</option>
                            </select>
                        </div>

                        {{-- ================== Instructor & Student ================== --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold mb-3">Instructor & Student</h6>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="input-label">{{ trans('admin/main.instructor') }}</label>
                            <select name="teacher_ids[]" multiple class="form-control search-user-select2" data-search-option="just_teacher_role">
                                @if(!empty($teachers))
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" selected>{{ $teacher->full_name }} {{ $teacher->middle_name }} {{ $teacher->last_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="input-label">{{ trans('admin/main.student') }}</label>
                            <select name="student_ids[]" multiple class="form-control search-user-select2" data-search-option="just_student_role">
                                @if(!empty($students))
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" selected>{{ $student->full_name }} {{ $student->middle_name }} {{ $student->last_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        {{-- ================== Actions ================== --}}
                        <div class="col-md-6 mt-4">
                            <input type="submit" class="btn btn-primary w-100" value="{{ trans('admin/main.show_results') }}">
                        </div>
                        <div class="col-md-6 mt-4">
                            <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                                Reset Filters
                            </a>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="fieldsFilter" tabindex="-1" role="dialog" aria-labelledby="reportFilter" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fileUploadModalLabel">Filter Fields</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <section class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ getAdminPanelUrl() }}/enrollments/export?{{ http_build_query(request()->all()) }}" class="mb-0 p-4 bg-white rounded-lg shadow space-y-4">
                            <h2 class="text-lg font-semibold" style="margin-bottom: 20px !important; font-size: 150% !important;">Select Fields to Export</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                {{-- Include current filters as a nested filters array --}}
                                @php
                                    $filters = request()->except('fields'); // all filters except fields[]
                                @endphp

                                @foreach($filters as $key => $value)
                                    @if(is_array($value))
                                        @foreach($value as $v)
                                            <input type="hidden" name="filters[{{ $key }}][]" value="{{ $v }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="filters[{{ $key }}]" value="{{ $value }}">
                                    @endif
                                @endforeach

                                @php
                                    $fields = [
                                        'learner_id' => 'Learner ID',
                                        'first_name' => 'First Name',
                                        'middle_name' => 'Middle Name',
                                        'last_name' => 'Last Name',
                                        'gender' => 'Gender',
                                        'email' => 'Email',
                                        'phone' => 'Phone Number',
                                        'affiliate_referer' => 'Affiliate Referer',
                                        'affiliated_code' => 'Affiliated Code',
                                        'country' => 'Country',
                                        'call_up_number' => 'Call-up Number',
                                        'state_code' => 'State Code',
                                        'state' => 'State',
                                        'lga' => 'LGA',
                                        'enrolled_on' => 'Enrolled On',
                                        'instructor_id' => 'Instructor ID',
                                        'instructor' => 'Instructor Name',
                                        'course_type' => 'Course Type',
                                        'course_name' => 'Course Name',
                                        'progress' => 'Progress',
                                        'status' => 'Account Status',
                                    ];
                                @endphp

                                @foreach($fields as $key => $label)
                                    <label class="flex items-center space-x-2 p-2 border rounded-lg hover:bg-gray-50">
                                        <input checked type="checkbox"  name="fields[]" value="{{ $key }}" class="rounded text-blue-600 focus:ring-0">
                                        <span class="text-sm">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="reset" class="btn btn-primary px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                                    Reset
                                </button>
                                <button type="submit" class="btn btn-success px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Export CSV
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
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


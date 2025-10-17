@extends('admin.layouts.app')

@push('libraries_top')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
@endpush
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
    }
    /* Dark tooltip */
    .tooltip-dark .tooltip-inner {
        background-color: #222;
        color: #fff;
        font-size: 0.85rem;
    }
    .tooltip-dark .tooltip-arrow::before {
        border-top-color: #222 !important;
    }
</style>

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{trans('admin/main.referral_history')}}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ getAdminPanelUrl() }}">{{trans('admin/main.dashboard')}}</a>
                </div>
                <div class="breadcrumb-item">{{trans('admin/main.referral_history')}}</div>
            </div>
        </div>

        <div class="section-body">

            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-people-arrows"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} {{ trans('admin/main.referred_users') }}</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($affiliatesCount, 0) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-user-tag"></i>
                        </div>

                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} {{ trans('admin/main.affiliate_users') }}</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($affiliateUsersCount, 0) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Number of Course Enrolled</h4>
                            </div>
                            <div class="card-body">
                                <i class="fa fa-info-circle ms-2"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="Count of unique courses different students have enrolled to"></i>
                                {{ number_format($coursesEnrolled, 0) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Number of Enrollments</h4>
                            </div>
                            <div class="card-body">
                                <i class="fa fa-info-circle ms-2"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="Counts every time a student enrolls in a course, even if the same student enrolls in multiple courses."></i>
                                {{ number_format($coursesEnrollments, 0) }}
                            </div>
                        </div>
                    </div>
                </div>
{{--            </div>--}}
{{--            <div class="row">--}}
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i></div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Unique Students Enrolled</h4>
                            </div>
                            <div class="card-body">
                                <i class="fa fa-info-circle ms-2"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="Each student is counted once, regardless of how many courses they enrolled in."></i>

                                {{ number_format($totalStudentsEnrolled, 0) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Number of Course Completions</h4>
                            </div>
                            <div class="card-body">
                                <i class="fa fa-info-circle ms-2"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="Counts every time a course is completed, even if a student completes multiple courses."></i>
                                {{ number_format($totalCoursesCompleted, 0) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-award"></i></div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>
                                    Unique Students Course Completion
                                </h4>
                            </div>
                            <div class="card-body">
                                <i class="fa fa-info-circle ms-2"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="Each student is counted once, regardless of how many courses they completed."></i>
                                {{ number_format($totalStudentsCompleted, 0) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-money-bill"></i></div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} {{ trans('admin/main.registeration_amount') }}</h4>
                            </div>
                            <div class="card-body">
                                {{ handlePrice($allAffiliateAmounts) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-money-bill-wave"></i></div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total_commission_amount')}}</h4>
                            </div>
                            <div class="card-body">
                                {{ handlePrice($allAffiliateCommissionAmounts) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                @can('admin_users_export_excel')
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#reportFilter">
                                        Filter Report
                                    </button>

                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#fieldsFilter">
                                        {{ trans('admin/main.export_xls') }} (Summary)
                                    </button>

                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#fieldsFilterDetailed">
                                        {{ trans('admin/main.export_xls') }} (Detailed)
                                    </button>
                                @endcan
                            </div>
                            {{--@can('admin_referrals_export')
                                <div class="text-right">
                                    <a href="{{ getAdminPanelUrl() }}/referrals/excel?type=history" class="btn btn-primary">{{ trans('admin/main.export_xls') }}</a>
                                </div>
                            @endcan--}}
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped font-14 " id="example">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Affiliate Code</th>
                                            <th>Affiliate User</th>
                                            <th>Affiliate Email</th>
                                            <th>Affiliates</th>
                                            <th>Registration Bonus</th>
                                            <th>Commission</th>
{{--                                            <th>User Bonus</th>--}}
                                            <th>Date Active</th>
                                            <th>Enrollments</th>
                                            <th>Students Enrolled in a Course</th>
                                            <th>Students Completed a Course</th>
                                            <th>Total Completed Courses</th>
                                            <th style="text-align: center !important;">Action</th>
                                            {{--<th>{{ trans('admin/main.affiliate_user') }}</th>
                                            <th>{{ trans('admin/main.referred_user') }}</th>
                                            <th>{{ trans('admin/main.affiliate_registration_amount') }}</th>
                                            <th>{{ trans('admin/main.affiliate_user_commission') }}</th>
                                            <th>{{ trans('admin/main.referred_user_amount') }}</th>
                                            <th>{{ trans('admin/main.date') }}</th>--}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($affiliates as $affiliate)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $affiliate->code }}</td>
                                            <td>{{ ucwords(strtolower($affiliate->affiliate_name)) }}</td>
                                            <td>{{ strtolower($affiliate->email) }}</td>
                                            <td>{{ number_format($affiliate->affiliate_count, 0) }}</td>
                                            <td>{{ handlePrice($affiliate->affiliate_amount) }}</td>
                                            <td>{{ handlePrice($affiliate->affiliate_commission) }}</td>
{{--                                            <td>{{ handlePrice($affiliate->registration_bonus) }}</td>--}}
                                            <td nowrap="">{{ $affiliate->date_created }}</td>
                                            <td>{{ number_format($affiliate->enrollments, 0) }}</td>
                                            <td>{{ number_format($affiliate->enrollment, 0) }}</td>
                                            <td>{{ number_format($affiliate->completed, 0) }}</td>
                                            <td>{{ number_format($affiliate->total_completed_courses, 0) }}</td>
                                            <td nowrap="">
                                                <a class="link link-primary" title="view all affiliated per affiliate code" href="{{ route('admin.viewAffiliateStudents', $affiliate->id) }}">students </a> |
                                                <a class="link link-warning" title="view all affiliated per affiliate code" href="{{ route('admin.viewAffiliateUser', $affiliate->id) }}">enrolled </a> |
                                                <a class="link link-secondary" title="export affiliate history" target="_blank" href="{{ route('admin.exportAffiliates', $affiliate->id) }}">export</a>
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

    <section class="card">
        <div class="card-body">
            <div class="section-title ml-0 mt-0 mb-3"><h5>{{trans('admin/main.hints')}}</h5></div>
            <div class="row">
                <div class="col-md-3">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.total_user_hint')}}</div>
                        <div class=" text-small font-600-bold">{{trans('admin/main.total_user_desc')}}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.total_affiliate_hint')}}</div>
                        <div class=" text-small font-600-bold">{{trans('admin/main.total_affiliate_desc')}}</div>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.total_aff_amount_hint')}}</div>
                        <div class="text-small font-600-bold">{{trans('admin/main.total_aff_amount_desc')}}</div>
                    </div>
                </div>

                  <div class="col-md-3">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.total_aff_commission_hint')}}</div>
                        <div class="text-small font-600-bold">{{trans('admin/main.total_aff_commission_desc')}}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="reportFilter" tabindex="-1" aria-labelledby="reportFilterLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportFilterLabel"><i class="fas fa-filter me-2"></i> Filter Student Records</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <section class="card">
                        <div class="card-body">
                            <form method="get" class="mb-0">
                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Search </label>
                                            <input name="full_name" type="text" class="form-control" value="{{ request()->get('full_name') }}">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Start Date</label>
                                            <div class="input-group">
                                                <input type="date" id="from" class="text-center form-control" name="from" value="{{ request()->get('from') }}" placeholder="Start Date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">End Date</label>
                                            <div class="input-group">
                                                <input type="date" id="to" class="text-center form-control" name="to" value="{{ request()->get('to') }}" placeholder="End Date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Referral Code</label>
                                            <select name="code" data-plugin-selectTwo class="form-control select2">
                                                <option value="" selected>Select Referral Code </option>
                                                @foreach($codes as $code)
                                                    <option value="{{ $code->code }}" @if(request()->get('code') === $code->code) selected @endif>{{ $code->code }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Organization</label>
                                            <select name="organization_id" data-plugin-selectTwo class="form-control select2">
                                                <option value="">Select Organization</option>
                                                @foreach($organizations as $organization)
                                                    <option value="{{ $organization->id }}" @if(request()->get('organization_id') == $organization->id) selected @endif>{{ $organization->full_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Users Group</label>
                                            <select name="group_id" data-plugin-selectTwo class="form-control select2">
                                                <option value="">Select Users Group</option>
                                                @foreach($userGroups as $userGroup)
                                                    <option value="{{ $userGroup->id }}" @if(request()->get('group_id') == $userGroup->id) selected @endif>{{ $userGroup->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Status (for comprehensive report)</label>
                                            <select name="status" data-plugin-selectTwo class="form-control select2">
                                                <option value="">All Status</option>
                                                <option value="course_completed" @if(request()->get('status') == 'course_completed') selected @endif>Course Completed</option>
                                                <option value="in_progress" @if(request()->get('status') == 'in_progress') selected @endif>In progress</option>
                                                <option value="not_started" @if(request()->get('status') == 'not_started') selected @endif>Not Started</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Country</label>
                                            <select name="country" data-plugin-selectTwo class="form-control select2">
                                                <option value="">All</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country }}" @if(request()->get('country') == $country) selected @endif>{{ $country }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">State</label>
                                            <select name="state" id="stateDropdown" data-plugin-selectTwo class="form-control select2">
                                                <option value="">Select State</option>
                                                @foreach($states as $state)
                                                    <option value="{{ $state }}" @if(request()->get('state') == $state) selected @endif>{{ $state }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">LGA</label>
                                            <select name="lga" id="lgaDropdown" data-plugin-selectTwo class="form-control select2">
                                                <option value="">Select LGA</option>
                                                @foreach($lgas as $lga)
                                                    <option value="{{ $lga }}" @if(request()->get('lga') == $lga) selected @endif>{{ $lga }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Gender</label>
                                            <select name="gender" data-plugin-selectTwo class="form-control select2">
                                                <option value="">All</option>
                                                <option value="male" @if(request()->get('gender') == 'male') selected @endif>Male</option>
                                                <option value="female" @if(request()->get('gender') == 'female') selected @endif>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label class="input-label invisible">Apply Filters</label>
                                            <input type="submit" class="btn btn-primary w-100" value="Show Results">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label class="input-label invisible">Reset Filters</label>
                                            <a href="{{ url()->current() }}" class="btn btn-warning w-100">
                                                Reset Filters
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </section>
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
                            <form method="GET" action="{{ getAdminPanelUrl() }}/referrals/excel?{{ http_build_query(request()->all()) }}" class="mb-0 p-4 bg-white rounded-lg shadow space-y-4">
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
                                            'user_id' => 'User ID',
                                            'first_name' => 'First Name',
                                            'middle_name' => 'Middle Name',
                                            'last_name' => 'Last Name',
                                            'gender' => 'Gender',
                                            'email' => 'Email',
                                            'phone' => 'Phone Number',
                                            'user_group' => 'User Group',
                                            'organization' => 'Organizations',
                                            'country' => 'Country',
                                            'state' => 'State',
                                            'lga' => 'LGA',
                                            'affiliate_code' => 'Affiliate Code',
                                            'registered_on' => 'Registered On',
                                            'total_affiliates' => 'Total Affiliates',
                                            'total_registration_amount' => 'Total Registration Amount',
                                            'total_affiliate_commission' => 'Total Affiliate Commission',
                                            'referred_user_bonus' => 'Referred User Bonus',
                                            'enrollments' => 'Enrollment',
                                            'enrollment' => 'Unique Student Enrolled Course',
                                            'total_enrollment' => 'Total Students',
                                            'completions' => 'Total Completed Courses',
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
                                    <button type="submit" class="btn btn-success px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700" formtarget="_blank">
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
    <div class="modal fade" id="fieldsFilterDetailed" tabindex="-1" role="dialog" aria-labelledby="fieldsFilterDetailed" aria-hidden="true">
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
                            <form method="GET" action="{{ getAdminPanelUrl() }}/referrals/detailedExcel?{{ http_build_query(request()->all()) }}" class="mb-0 p-4 bg-white rounded-lg shadow space-y-4">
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
                                            'user_id' => 'Learner ID',
                                            'first_name' => 'First Name',
                                            'middle_name' => 'Middle Name',
                                            'last_name' => 'Last Name',
                                            'gender' => 'Gender',
                                            'email' => 'Email',
                                            'phone' => 'Phone Number',
                                            'user_group' => 'User Group',
                                            'organization' => 'Organizations',
                                            'country' => 'Country',
                                            'state' => 'State',
                                            'lga' => 'LGA',
                                            'call_up_number' => 'Call-up Number',
                                            'state_code' => 'State Code',
                                            'affiliate_code' => 'Affiliate Code',
                                            'total_registration_amount' => 'Total Registration Amount',
                                            'total_affiliate_commission' => 'Total Affiliate Commission',
                                            'referred_user_bonus' => 'Referred User Bonus',
                                            'webinar_id' => 'Course ID',
                                            'slug' => 'Course Name',
                                            'registered_on' => 'Date Enrolled',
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
                                    <button type="submit" class="btn btn-success px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700" formtarget="_blank">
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

@endsection

@push('scripts_bottom')
    {{--    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>--}}
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
        });
    </script>
{{--    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>--}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                width: '100%',
                dropdownParent: $('#reportFilter')
            });

            // Reinitialize Select2 when modal is shown (to fix rendering issues)
            $('#reportFilter').on('shown.bs.modal', function () {
                $('.select2').select2({
                    width: '100%',
                    dropdownParent: $('#reportFilter')
                });
            });
        });
        document.addEventListener("DOMContentLoaded", function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    customClass: 'tooltip-dark'
                })
            })
        })
    </script>
@endpush

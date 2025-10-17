@extends('admin.layouts.app')
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
    }
     :root {
         --primary-color: #4361ee;
         --secondary-color: #3a0ca3;
         --light-color: #f8f9fa;
         --dark-color: #212529;
         --success-color: #4cc9f0;
         --warning-color: #f72585;
     }

    body {
        background-color: #f5f7fb;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;
    }

    .demo-container {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        padding: 25px;
    }

    h1 {
        color: var(--secondary-color);
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .btn-demo {
        background: var(--primary-color);
        border: none;
        padding: 12px 30px;
        font-size: 18px;
        border-radius: 8px;
        display: block;
        margin: 0 auto 30px;
        transition: all 0.3s;
    }

    .btn-demo:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .modal-header {
        background: linear-gradient(120deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 15px 20px;
    }

    .modal-title {
        font-weight: 600;
        font-size: 1.4rem;
    }

    .close {
        color: white;
        opacity: 0.9;
        text-shadow: none;
        transition: all 0.2s;
    }

    .close:hover {
        opacity: 1;
        transform: rotate(90deg);
    }

    .card {
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        border-radius: 10px;
    }

    .card-body {
        padding: 25px;
    }

    .input-label {
        font-weight: 500;
        margin-bottom: 8px;
        color: #495057;
        font-size: 0.95rem;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    .form-control {
        border-radius: 6px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
    }

    .btn-primary {
        background: var(--primary-color);
        border: none;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        background: var(--secondary-color);
        transform: translateY(-2px);
    }

    .btn-warning {
        background: #ff9e00;
        border: none;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-warning:hover {
        background: #ff9700;
        transform: translateY(-2px);
    }

    .select2-container .select2-selection--single {
        height: 42px;
        padding: 6px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }

    .filter-actions {
        display: flex;
        gap: 15px;
    }

    @media (max-width: 1200px) {
        .modal-xl {
            max-width: 95%;
            margin: 1.75rem auto;
        }
    }

    @media (max-width: 992px) {
        .modal-xl {
            max-width: 95%;
        }

        .filter-actions {
            flex-direction: column;
            gap: 10px;
        }
    }

    @media (max-width: 768px) {
        .modal-dialog {
            margin: 0.5rem;
        }

        .modal-header {
            padding: 12px 15px;
        }

        .modal-title {
            font-size: 1.2rem;
        }

        .card-body {
            padding: 15px;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .btn {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .modal-header {
            flex-direction: column;
            align-items: flex-start;
            padding: 15px;
        }

        .modal-header .close {
            align-self: flex-end;
            margin-top: -40px;
            margin-bottom: 5px;
            font-size: 1.5rem;
        }

        .col-md-3, .col-12 {
            padding-left: 8px;
            padding-right: 8px;
        }

        .btn {
            font-size: 0.9rem;
            padding: 8px 16px;
        }

        .input-label {
            font-size: 0.9rem;
        }
    }

    .feature-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 30px;
        justify-content: center;
    }

    .feature {
        flex: 1;
        min-width: 250px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        text-align: center;
    }

    .feature i {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 15px;
    }

    .feature h3 {
        color: var(--secondary-color);
        margin-bottom: 10px;
    }


</style>
{{--@push('libraries_top')--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
{{--@endpush--}}

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{ trans('admin/main.students') }} {{ trans('admin/main.list') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a>{{ trans('admin/main.students') }}</a></div>
                <div class="breadcrumb-item"><a href="#">{{ trans('admin/main.users_list') }}</a></div>
            </div>
        </div>
    </section>

    <div class="section-body">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>{{ trans('admin/main.total_students') }}</h4>
                        </div>
                        <div class="card-body">
                            {{ $totalStudents }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Active Students</h4>
                        </div>
                        <div class="card-body">
                            {{ $activeStudents }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Pending Students</h4>
                        </div>
                        <div class="card-body">
                            {{ $pendingStudents }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-briefcase"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>{{ trans('admin/main.organizations_students') }}</h4>
                        </div>
                        <div class="card-body">
                            {{ $totalOrganizationsStudents }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-info-circle"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>{{ trans('admin/main.inactive_students') }}</h4>
                        </div>
                        <div class="card-body">
                            {{ $inactiveStudents }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="fas fa-ban"></i></div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>{{ trans('admin/main.ban_students') }}</h4>
                        </div>
                        <div class="card-body">
                            {{ $banStudents }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('errors'))
            <div class="alert alert-danger">
                <ul>
                    @foreach(session('errors') as $error)
                        <li>Row {{ $error['row'] }}: {{ implode(', ', $error['errors']) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>


    <div class="card">
        <div class="card-header d-flex justify-content-between">
            @can('admin_users_export_excel')
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#fileUploadModal">
                    Upload Students
                </button>

                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#reportFilter">
                    Filter Report
                </button>

                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#fieldsFilter">
                    {{ trans('admin/main.export_xls') }}
                </button>
            @endcan
        </div>

        <div class="card-body">
            <div class="table-responsive text-left">
                <table class="table table-striped font-14" id="example">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th>Last Name</th>
                        <th>Affiliate Name</th>
                        <th>Affiliate Code</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Country</th>
                        <th>State</th>
                        <th>LGA</th>
                        <th>{{ trans('admin/main.classes') }}</th>
                        <th>{{ trans('admin/main.appointments') }}</th>
                        <th>{{ trans('admin/main.wallet_charge') }}</th>
                        <th>{{ trans('admin/main.income') }}</th>
                        <th>{{ trans('admin/main.user_group') }}</th>
                        <th>{{ trans('admin/main.register_date') }}</th>
                        <th>{{ trans('admin/main.status') }}</th>
                        <th>{{ trans('admin/main.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->full_name }}</td>
                            <td>{{ $user->middle_name }}</td>
                            <td>{{ $user->last_name }}</td>
                            <td>{{ optional(optional($user->referredBy)->affiliateUser)->full_name ?? 'N/A' }}</td>
                            <td>{{ optional(optional(optional($user->referredBy)->affiliateUser)->affiliateCode)->code ?? 'N/A' }}</td>
                            <td>{{ $user->mobile }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->gender }}</td>
                            <td>{{ $user->country }}</td>
                            <td>{{ $user->state }}</td>
                            <td>{{ $user->lga }}</td>
                            <td>
                                <div class="text-primary font-weight-bold">{{ $user->classesPurchasedsCount }}</div>
                                <div
                                    class="text-small font-600-bold">{{ handlePrice($user->classesPurchasedsSum) }}</div>
                            </td>
                            <td>
                                <div class="text-primary font-weight-bold">{{ $user->meetingsPurchasedsCount }}</div>
                                <div
                                    class="text-small font-600-bold">{{ handlePrice($user->meetingsPurchasedsSum) }}</div>
                            </td>
                            <td>{{ handlePrice($user->getAccountingBalance()) }}</td>
                            <td>{{ handlePrice($user->getIncome()) }}</td>
                            <td>{{ $user->userGroup->group->name ?? '' }}</td>
                            <td>{{ \Carbon\Carbon::parse($user->created_date)->format('Y-m-d') }}</td>
                            <td>
                                @if($user->ban and !empty($user->ban_end_at) and $user->ban_end_at > time())
                                    <div class="text-danger font-weight-bold">{{ trans('admin/main.ban') }}</div>
                                    <div class="text-small font-600-bold">
                                        Until {{ dateTimeFormat($user->ban_end_at, 'Y/m/j') }}</div>
                                @else
                                    <div
                                        class="font-weight-bold {{ $user->status == 'active' ? 'text-success' : 'text-warning' }}">
                                        {{ trans('admin/main.'.$user->status) }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center mb-2" width="120">
                                @can('admin_users_impersonate')
                                    <a href="{{ route('admin.impersonate', $user->id) }}" target="_blank"
                                       class="btn-transparent  text-primary" data-bs-toggle="tooltip" data-bs-placement="left"
                                       title="{{ trans('admin/main.login') }}">
                                        <i class="fa fa-user-shield"></i>
                                    </a>
                                @endcan

                                @can('admin_users_edit')
                                    <a href="{{ getAdminPanelUrl() }}/users/{{ $user->id }}/edit"
                                       class="btn-transparent text-warning" data-bs-toggle="tooltip" data-bs-placement="left"
                                       title="{{ trans('admin/main.edit') }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endcan

                                @can('admin_users_delete')
                                        @include('admin.includes.delete_button',['url' => getAdminPanelUrl().'/users/'.$user->id.'/delete' , 'btnClass' => '', 'deleteConfirmMsg' => trans('update.user_delete_confirm_msg')])

                                        {{--                                    @include('admin.includes.delete_button',['url' => getAdminPanelUrl().'/users/'.$user->id.'/delete' , 'btnClass' => '', 'deleteConfirmMsg' => trans('update.user_delete_confirm_msg')])--}}
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <section class="card">
        <div class="card-body">
            <div class="section-title ml-0 mt-0 mb-3"><h5>{{trans('admin/main.hints')}}</h5></div>
            <div class="row">
                <div class="col-md-4">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.students_hint_title_1')}}</div>
                        <div class=" text-small font-600-bold">{{trans('admin/main.students_hint_description_1')}}</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.students_hint_title_2')}}</div>
                        <div class=" text-small font-600-bold">{{trans('admin/main.students_hint_description_2')}}</div>
                    </div>
                </div>


                <div class="col-md-4">
                    <div class="media-body">
                        <div class="text-primary mt-0 mb-1 font-weight-bold">{{trans('admin/main.students_hint_title_3')}}</div>
                        <div class="text-small font-600-bold">{{trans('admin/main.students_hint_description_3')}}</div>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <!-- Modal -->
<div class="modal fade" id="fileUploadModal" tabindex="-1" role="dialog" aria-labelledby="fileUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fileUploadModalLabel">Upload Student Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <a download class="btn btn-outline-primary mb-3" href="{{ route('admin.downloadRegistrationTemplate') }}"><i class="fa fa-download"></i> Download Sample</a>
                <form id="fileUploadForm" action="{{ route('admin.studentbulkupload') }}" method="POST" enctype="multipart/form-data">
                    @csrf <!-- Include CSRF token for Laravel -->
                    <div class="form-group">
                        <label for="fileInput">Select File</label>
                        <input type="file" class="form-control" id="fileInput" name="file" required>
                    </div>
                    <div id="alertMessage" class="alert d-none" role="alert"></div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Modal -->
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
                                            <label class="input-label">Search</label>
                                            <input name="full_name" type="text" class="form-control" value="{{ request()->get('full_name') }}">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Referral Code</label>
                                            <input name="referralCode" type="text" class="form-control" value="{{ request()->get('referralCode') }}">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Filters</label>
                                            <select name="sort" data-plugin-selectTwo class="form-control select2">
                                                <option value="">Filter Type</option>
                                                <option value="purchased_classes_asc" @if(request()->get('sort') == 'purchased_classes_asc') selected @endif>Purchased Classes Ascending</option>
                                                <option value="purchased_classes_desc" @if(request()->get('sort') == 'purchased_classes_desc') selected @endif>Purchased Classes Descending</option>
                                                <option value="purchased_classes_amount_asc" @if(request()->get('sort') == 'purchased_classes_amount_asc') selected @endif>Purchased Classes Amount Ascending</option>
                                                <option value="purchased_classes_amount_desc" @if(request()->get('sort') == 'purchased_classes_amount_desc') selected @endif>Purchased Classes Amount Descending</option>
                                                <option value="purchased_appointments_asc" @if(request()->get('sort') == 'purchased_appointments_asc') selected @endif>Purchased Appointments Ascending</option>
                                                <option value="purchased_appointments_desc" @if(request()->get('sort') == 'purchased_appointments_desc') selected @endif>Purchased Appointments Descending</option>
                                                <option value="purchased_appointments_amount_asc" @if(request()->get('sort') == 'purchased_appointments_amount_asc') selected @endif>Purchased Appointments Amount Ascending</option>
                                                <option value="purchased_appointments_amount_desc" @if(request()->get('sort') == 'purchased_appointments_amount_desc') selected @endif>Purchased Appointments Amount Descending</option>
                                                <option value="register_asc" @if(request()->get('sort') == 'register_asc') selected @endif>Register Date Ascending</option>
                                                <option value="register_desc" @if(request()->get('sort') == 'register_desc') selected @endif>Register Date Descending</option>
                                            </select>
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
                                            <label class="input-label">Status</label>
                                            <select name="status" data-plugin-selectTwo class="form-control select2">
                                                <option value="">All Status</option>
                                                <option value="active_verified" @if(request()->get('status') == 'active_verified') selected @endif>Active & Verified</option>
                                                <option value="active_notVerified" @if(request()->get('status') == 'active_notVerified') selected @endif>Active & Not Verified</option>
                                                <option value="inactive" @if(request()->get('status') == 'inactive') selected @endif>Inactive</option>
                                                <option value="ban" @if(request()->get('status') == 'ban') selected @endif>Banned</option>
                                                <option value="pending" @if(request()->get('status') == 'pending') selected @endif>Pending</option>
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
                        <form method="GET" action="{{ getAdminPanelUrl() }}/students/excel?{{ http_build_query(request()->all()) }}" class="mb-0 p-4 bg-white rounded-lg shadow space-y-4">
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
                                        'user_group' => 'User Group',
                                        'affiliate_code' => 'Affiliate Code (User)',
                                        'affiliated_to' => 'Affiliated To',
                                        'country' => 'Country',
                                        'call_up_number' => 'Call-up Number',
                                        'state_code' => 'State Code',
                                        'state' => 'State',
                                        'lga' => 'LGA',
                                        'registered_on' => 'Registered On',
                                        'total_courses' => 'Total Courses',
                                        'courses' => 'Courses',
                                        'meetings' => 'Meetings',
                                        'balance' => 'Account Balance',
                                        'income' => 'Income',
                                        'organization_students' => 'Organization Students',
                                        'certificates_count' => 'Total Certificates',
                                        'certificates' => 'Certificates',
                                        'status' => 'Account Status',
                                    ];
                                @endphp

                                @foreach($fields as $key => $label)
                                    <label class="flex items-center space-x-2 p-2 border rounded-lg hover:bg-gray-50">
                                        <input @if($key === 'learner_id') readonly @endif @checked(in_array($key, ['learner_id', 'first_name', 'middle_name', 'last_name', 'email'])) type="checkbox"  name="fields[]" value="{{ $key }}" class="rounded text-blue-600 focus:ring-0">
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

@push('scripts_bottom')

{{--    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>--}}
{{--    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>--}}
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
        // Initialize tooltips globally
        document.addEventListener("DOMContentLoaded", function(){
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endpush

@endsection

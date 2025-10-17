@extends('admin.layouts.app')

@push('libraries_top')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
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
            <h1>{{ strtoupper($affiliate_code) }} - {{trans('admin/main.referral_history')}}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ getAdminPanelUrl() }}">{{trans('admin/main.dashboard')}}</a>
                </div>
                <div class="breadcrumb-item">{{trans('admin/main.referral_history')}}</div>
            </div>
        </div>

        <div class="section-body">

            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-user-tag"></i>
                        </div>

                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Enrollment </h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($affiliateUsersCount, 0) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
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

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Courses Enrolled</h4>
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Courses Completed</h4>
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

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i></div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>{{trans('admin/main.total')}} Students Enrolled To A Course</h4>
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

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-award"></i></div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Students Having Completed A course</h4>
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
            </div>
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped font-14 " id="example">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Affiliate User</th>
                                            <th>Course Name</th>
                                            <th>Registration Bonus</th>
                                            <th>Commission</th>
                                            <th>User Bonus</th>
                                            <th>Date Enrolled</th>
                                            <th>Completions</th>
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
                                            <td>{{ ucwords(strtolower($affiliate->affiliate_name)) }}</td>
                                            <td>{{ ucwords(strtolower(str_replace('-', ' ', $affiliate->slug))) }}</td>
                                            <td>{{ handlePrice($affiliate->affiliate_amount) }}</td>
                                            <td>{{ handlePrice($affiliate->affiliate_commission) }}</td>
                                            <td>{{ handlePrice($affiliate->registration_bonus) }}</td>
                                            <td>{{ $affiliate->date_created }}</td>
                                            <td>{{ $affiliate->progress_percentage }}%</td>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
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
@endsection

@push('scripts_bottom')

@endpush

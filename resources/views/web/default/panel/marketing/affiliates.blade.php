@extends(getTemplate() .'.panel.layouts.panel_layout')
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
        font-size: 14px !important;
    }
    </style>
{{--@push('libraries_top')--}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
{{--@endpush--}}

@section('content')
        <section class="">
            <h2 class="section-title mx-3">{{ trans('panel.affiliate_statistics') }}</h2>
            <div class="activities-container mt-25 p-20 p-lg-35">
                <div class="row py-4">

                {{-- Already existing ones --}}
                <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                    <div class="d-flex flex-column align-items-center text-center">
                        <img src="{{ asset('assets/default/img/activity/affiliate/26.svg') }}" width="64" height="64" alt="">
                        <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ number_format($affiliatesCount, 0) }}</strong>
                        <span class="font-16 text-gray font-weight-500">{{ trans('panel.referred_users') }}</span>
                    </div>
                </div>

                <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                    <div class="d-flex flex-column align-items-center text-center">
                        <img src="{{ asset('assets/default/img/activity/affiliate/27.svg') }}" width="64" height="64" alt="">
                        <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ number_format($totalEnrolments, 0) }}</strong>
                        <span class="font-16 text-gray font-weight-500">Total Enrollments</span>
                    </div>
                </div>

                    <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="{{ asset('assets/default/img/activity/affiliate/32.svg') }}" width="64" height="64" alt="">
                            <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ number_format($totalStudentsEnrolled, 0) }}</strong>
                            <span class="font-16 text-gray font-weight-500">Total Students Enrolled To A Course</span>
                        </div>
                    </div>

                <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                    <div class="d-flex flex-column align-items-center text-center">
                        <img src="{{ asset('assets/default/img/activity/affiliate/30.svg') }}" width="64" height="64" alt="">
                        <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ number_format($coursesEnrolled, 0) }}</strong>
                        <span class="font-16 text-gray font-weight-500">Total Courses Enrolled</span>
                    </div>
                </div>

                <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                    <div class="d-flex flex-column align-items-center text-center">
                        <img src="{{ asset('assets/default/img/activity/affiliate/31.svg') }}" width="64" height="64" alt="">
                        <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ number_format($totalCoursesCompleted, 0) }}</strong>
                        <span class="font-16 text-gray font-weight-500">Total Courses Completed</span>
                    </div>
                </div>

                <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                    <div class="d-flex flex-column align-items-center text-center">
                        <img src="{{ asset('assets/default/img/activity/affiliate/33.svg') }}" width="64" height="64" alt="">
                        <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ number_format($totalStudentsCompleted, 0) }}</strong>
                        <span class="font-16 text-gray font-weight-500">Students Having Completed A Course</span>
                    </div>
                </div>
                    @if (config('settings.hide_registration_bonus') != 'yes')
                    <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="{{ asset('assets/default/img/activity/affiliate/28.svg') }}" width="64" height="64" alt="">
                            <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ $allAffiliateAmounts }}</strong>
                            <span class="font-16 text-gray font-weight-500">{{ trans('panel.registration_bonus') }}</span>
                        </div>
                    </div>
                    @endif
                    @if (config('settings.hide_sales_commission') != 'yes')
                    <div class="col-3 d-flex align-items-center justify-content-center mb-2">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="{{ asset('assets/default/img/activity/affiliate/29.svg') }}" width="64" height="64" alt="">
                            <strong class="font-30 text-dark-blue font-weight-bold mt-5">{{ $allAffiliateCommissionAmounts }}</strong>
                            <span class="font-16 text-gray font-weight-500">{{ trans('panel.affiliate_bonus') }}</span>
                        </div>
                    </div>
                    @endif

            </div>
            </div>

        </section>

    <div class="card">
        <section class="mt-25 mx-3">
        <h2 class="section-title">{{ trans('panel.affiliate_summary') }}</h2>

        @if(!empty($referralSettings))
            <div class="mt-15 font-14 text-gray">
                @if (config('settings.hide_affiliate_summary') != 'yes')
                @if(!empty($referralSettings['affiliate_user_amount']))<p>- {{ trans('panel.user_registration_reward') }}: {{ handlePrice($referralSettings['affiliate_user_amount']) }}</p>@endif
                @if(!empty($referralSettings['referred_user_amount']))<p>- {{ trans('panel.referred_user_registration_reward') }}: {{ handlePrice($referralSettings['referred_user_amount']) }}</p>@endif
                @if(!empty($referralSettings['affiliate_user_commission']))<p>- {{ trans('panel.referred_user_purchase_commission') }}: {{ $referralSettings['affiliate_user_commission'] }}%</p>@endif
                @endif
                <p>- {{ trans('panel.your_affiliate_code') }}: {{ $affiliateCode->code ?? null }}</p>
                @if(!empty($referralSettings['referral_description']))<p>- {{ $referralSettings['referral_description'] }}</p>@endif
            </div>
        @endif

        <div class="row mt-15">
            <div class="col-12 col-lg-5">
                <h3 class="font-16 font-weight-500">{{ trans('panel.affiliate_url') }}</h3>

                <div class="form-group mt-5">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <button type="button" class="input-group-text js-copy" data-input="affiliate_url" data-toggle="tooltip" data-placement="top" title="{{ trans('public.copy') }}" data-copy-text="{{ trans('public.copy') }}" data-done-text="{{ trans('public.done') }}">
                                <i data-feather="copy" width="18" height="18" class="text-white"></i>
                            </button>
                        </div>
                        <input type="text" name="affiliate_url" readonly value="{{ $affiliateCode != null ? $affiliateCode->getAffiliateUrl() : null }}" class="form-control"/>
                    </div>
                </div>
            </div>
        </div>

    </section>
    </div>

    <div class="card">
        <section class="mt-25 mx-3">
        <h2 class="section-title">{{ trans('panel.earnings') }}</h2>
            <div class="d-flex justify-content-between mb-2 mt-3">
                @can('panel_marketing_affiliates')
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#reportFilter">
                        Filter Report
                    </button>

                    <a type="button" class="btn btn-primary btn-sm" href="{{ route('panel.exportReferrals') }}?{{ http_build_query(request()->all()) }}" target="_blank">
                        {{ trans('admin/main.export_xls') }}
                    </a>
                @endcan
            </div>
        <div class="panel-section-card py-20 px-25 mt-20">
            <div class="row">
                <div class="col-12 ">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped" id="example">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ trans('panel.user') }}</th>
{{--                                <th>Gender</th>--}}
{{--                                <th>Email</th>--}}
                                <th>Courses Enrolled</th>
                                <th>Courses Completed</th>
                                @if (config('settings.hide_registration_bonus') != 'yes')
                                <th class="text-center">{{ trans('panel.registration_bonus') }}</th>
                                @endif
                                @if (config('settings.hide_sales_commission') != 'yes')
                                <th class="text-center">{{ trans('panel.affiliate_bonus') }}</th>
                                @endif
                                <th class="text-center">{{ trans('panel.registration_date') }}</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($affiliates as $affiliate)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-left">
                                        {{ ucwords(strtolower($affiliate->affiliate_name)) }}
                                    </td>
{{--                                    <td>{{ $affiliate->gender }}</td>--}}
{{--                                    <td>{{ $affiliate->email }}</td>--}}
                                    <td>{{ $affiliate->enrollments }}</td>
                                    <td>{{ $affiliate->completed_courses }}</td>
                                    @if (config('settings.hide_registration_bonus') != 'yes')
                                    <td>{{ handlePrice($affiliate->registration_bonus) }}</td>
                                    @endif
                                    @if (config('settings.hide_sales_commission') != 'yes')
                                    <td>{{ handlePrice($affiliate->affiliate_commission) }}</td>
                                    @endif
                                    <td>{{ $affiliate->date_created }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

{{--                    <div class="my-30">--}}
{{--                        {{ $affiliates->appends(request()->input())->links('vendor.pagination.panel') }}--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>
    </section>
    </div>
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
                                                <label class="input-label">Course Name</label>
                                                <select name="webinar" data-plugin-selectTwo class="form-control select2">
                                                    <option value="" selected>Select Course Name </option>
                                                    @foreach($webinars as $webinar)
                                                        <option value="{{ $webinar->id }}" @if(request()->get('webinar') == $webinar->id) selected @endif>{{ ucwords(strtolower(str_replace('-', ' ', $webinar->slug))) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="form-group">
                                                <label class="input-label">Progress</label>
                                                <select name="status" data-plugin-selectTwo class="form-control select2">
                                                    <option value="">All</option>
                                                    <option value="complete" @if(request()->get('status') == 'complete') selected @endif>Complete</option>
                                                    <option value="pending" @if(request()->get('status') == 'pending') selected @endif>Pending</option>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
        });
    </script>
@endsection

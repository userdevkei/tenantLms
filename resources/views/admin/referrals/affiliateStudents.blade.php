@extends('admin.layouts.app')

@push('libraries_top')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.css">
@endpush
<style>
    table thead tr th, table tbody tr td {
        text-align: left !important;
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
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            @can('admin_referrals_export')
                                <div class="text-right">
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#reportFilter">
                                        Filter Report
                                    </button>
{{--                                    <a href="{{ getAdminPanelUrl() }}/referrals/excel?type=history" class="btn btn-primary">{{ trans('admin/main.export_xls') }}</a>--}}
                                </div>
                            @endcan
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped font-14 " id="example">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Learner ID</th>
                                            <th>Learner Name</th>
                                            <th>Gender</th>
                                            <th>Email Address</th>
                                            <th>Phone Number</th>
                                            <th>Date Registered</th>
                                            <th>Enrolled</th>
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
                                            <td>{{ $affiliate->id }}</td>
                                            <td>{{ ucwords(strtolower($affiliate->affiliate_name)) }}</td>
                                            <td>{{ $affiliate->gender }}</td>
                                            <td>{{ $affiliate->email }}</td>
                                            <td>{{ $affiliate->phone }}</td>
                                            <td>{{ $affiliate->registered_date }}</td>
                                            <td>{{ $affiliate->enrolled }}</td>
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

    <div class="modal fade" id="reportFilter" tabindex="-1" aria-labelledby="reportFilterLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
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
                            <form method="post" class="mb-0" action="{{ route('admin.affiliateReport') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="input-label">Status</label>
                                            <select name="status" data-plugin-selectTwo class="form-control select2">
                                                <option value="">All Status</option>
                                                <option value="enrolled" @if(request()->get('status') == 'enrolled') selected @endif>Enrolled</option>
                                                <option value="not_enrolled" @if(request()->get('status') == 'not_enrolled') selected @endif>Not Enrolled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" name="affiliateCode" value="{{ $affiliate_code }}">
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="input-label invisible">Export Excel</label>
                                            <input type="submit" class="btn btn-primary w-100" value="Show Results">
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
    {{--<section class="card">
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
    </section>--}}

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
        });
    </script>
@endsection

@push('scripts_bottom')

@endpush

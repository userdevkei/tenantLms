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
            <h1>{{ __('Course Certificates') }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">{{ __('Reports') }}</a></div>
                <div class="breadcrumb-item">{{ __('Course Certificates') }}</div>
            </div>
        </div>
    </section>


    <div class="card">

            <!-- Filter Form Section -->
           <div class="card-header d-flex justify-content-between">
                   @can('admin_users_export_excel')
                       <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#reportFilter">
                           Filter
                       </button>
                   @endcan

                   @can('admin_users_export_excel')
                       <a href="{{ route('admin.exportCertificates', request()->all()) }}" class="btn btn-primary"> {{ trans('admin/main.export_xls') }} </a>
                   @endcan
           </div>

        <div class="card-body">
            <div class="table-responsive text-center">
                <table id="example" class="table table-striped table-sm font-14">
                    <thead>
                    <tr>
                        <th>{{ __('#') }}</th>
                        <th>{{ __('Student ID') }}</th>
                        <th>{{ __('Student Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Course Name') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Avg Score') }}</th>
                        <th>{{ __('status') }}</th>
                        <th>{{ __('Action') }}</th>
                    </tr>
                    </thead>
                    @foreach($data as $key => $item)
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ $item->learner_id }}</td>
                            <td>{{ ucwords(strtolower($item->student_name)) }}</td>
                            <td>
                                <div class="media-body">
                                    <div class="text-primary mt-0 mb-1 font-weight-bold">{{ strtolower($item->email) }}</div>
                                </div>
                            </td>
                            <td>{{ ucwords(strtolower(str_replace('-', ' ', $item->course_name))) }}</td>
                            <td>{{ $item->type }}</td>
                            <td>
                                <div class="media-body">
                                    <div >{{ $item->grade }}</div>
                                </div>
                            </td>
                            <td>{{ $item->status }}</td>
                            <td>
                                <a class="link link-success" href="{{ route('admin.CertificatesDownload', $item->certificate_id) }}" target="_blank"><i class="fa fa-cloud-download-alt"></i> </a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="reportFilter" tabindex="-1" aria-labelledby="reportFilterLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reportFilterLabel"><i class="fas fa-filter me-2"></i> Filter Student Records</h5>
                    <button type="button" id="manualCloseBtn" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
{{--                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}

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
                                            <label class="input-label">Course/Bundle</label>
                                            <select name="course" data-plugin-selectTwo class="form-control select2">
                                                <option selected value="">-- select one --</option>
                                                @foreach($courses as $course)
                                                    <option @selected($course->id == request()->get('course')) value="{{ $course->id }}">{{ ucwords(strtolower(str_replace('-', ' ', $course->slug))) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Start Date (Completion)</label>
                                            <div class="input-group">
                                                <input type="date" id="from" class="text-center form-control" name="completionFrom" value="{{ request()->get('completionFrom') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">End Date (Completion)</label>
                                            <div class="input-group">
                                                <input type="date" id="to" class="text-center form-control" name="completionTo" value="{{ request()->get('completionTo') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Start Date (Enrollment)</label>
                                            <div class="input-group">
                                                <input type="date" id="from" class="text-center form-control" name="enrollmentFrom" value="{{ request()->get('enrollmentFrom') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">End Date (Enrollment)</label>
                                            <div class="input-group">
                                                <input type="date" id="to" class="text-center form-control" name="enrollmentTo" value="{{ request()->get('enrollmentTo') }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">Start Date (Registered)</label>
                                            <div class="input-group">
                                                <input type="date" id="from" class="text-center form-control" name="registeredFrom" value="{{ request()->get('registeredFrom') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label class="input-label">End Date (Registered)</label>
                                            <div class="input-group">
                                                <input type="date" id="to" class="text-center form-control" name="registeredTo" value="{{ request()->get('registeredTo') }}">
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
                                            <label class="input-label">Certification Type</label>
                                            <select name="certificate" data-plugin-selectTwo class="form-control select2">
                                                <option selected value="">All Certifications</option>
                                                <option value="course" @if(request()->get('certificate') == 'course') selected @endif>Course Certification</option>
                                                <option value="quiz" @if(request()->get('certificate') == 'quiz') selected @endif>Quiz Certification</option>
                                                <option value="bundle" @if(request()->get('certificate') == 'bundle') selected @endif>Bundle Certification</option>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        new DataTable('#example', {
            order: [[0, 'asc']],
            pageLength: 50,
        });
    </script>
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

            console.log(typeof bootstrap)
        });
        document.getElementById('manualCloseBtn').addEventListener('click', function () {
            let modal = bootstrap.Modal.getInstance(document.getElementById('reportFilter'));
            if (!modal) {
                // If modal instance not yet created, initialize it
                modal = new bootstrap.Modal(document.getElementById('reportFilter'));
            }
            modal.hide();
        });
    </script>
@endsection

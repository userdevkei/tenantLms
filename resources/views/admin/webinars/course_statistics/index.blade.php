@extends('admin.layouts.app')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">

<!-- Custom DataTables Styling -->
<style>
    #studentsTable_wrapper .dataTables_filter input {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px 10px;
        margin-left: 5px;
    }

    #studentsTable_wrapper .dataTables_length select {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px;
        margin: 0 5px;
    }

    #studentsTable_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.5rem 0.75rem;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 1rem;
    }

    .table.dataTable thead th {
        border-bottom: 2px solid #dee2e6;
    }

    .user-inline-avatar .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
    }

    .user-inline-avatar .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
@push('styles_top')
    <link rel="stylesheet" href="/assets/default/vendors/chartjs/chart.min.css"/>
@endpush

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>{{ $pageTitle }}</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ getAdminPanelUrl() }}">{{trans('admin/main.dashboard')}}</a></div>
                <div class="breadcrumb-item"><a href="{{ getAdminPanelUrl() }}/webinars">{{trans('admin/main.classes')}}</a></div>
                <div class="breadcrumb-item">{{ $pageTitle }}</div>
            </div>
        </div>
    </section>

    <div class="section-body">
        <section>
            <h2 class="section-title">{{ $webinar->title }}</h2>

            <div class="activities-container mt-3 p-3 p-lg-3">
                <div class="row">
                    <div class="col-6 col-md-3 d-flex align-items-center justify-content-center">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="/assets/default/img/activity/48.svg" width="64" height="64" alt="">
                            <strong class="font-30 font-weight-bold text-dark mt-1">{{ $studentsCount }}</strong>
                            <span class="font-16 text-gray font-weight-500">{{ trans('public.students') }}</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3 d-flex align-items-center justify-content-center">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="/assets/default/img/activity/125.svg" width="64" height="64" alt="">
                            <strong class="font-30 font-weight-bold text-dark mt-1">{{ $commentsCount }}</strong>
                            <span class="font-16 text-gray font-weight-500">{{ trans('panel.comments') }}</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3 d-flex align-items-center justify-content-center">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="/assets/default/img/activity/sales.svg" width="64" height="64" alt="">
                            <strong class="font-30 font-weight-bold text-dark mt-1">{{ $salesCount }}</strong>
                            <span class="font-16 text-gray font-weight-500">{{ trans('panel.sales') }}</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3 d-flex align-items-center justify-content-center">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="/assets/default/img/activity/33.png" width="64" height="64" alt="">
                            <strong class="font-30 font-weight-bold text-dark mt-1">{{ (!empty($salesAmount) and $salesAmount > 0) ? handlePrice($salesAmount) : 0 }}</strong>
                            <span class="font-16 text-gray font-weight-500">{{ trans('panel.sales_amount') }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="row">

            <div class="col-6 col-md-3 mt-3">
                <div class="dashboard-stats rounded-sm panel-shadow p-10 p-md-3 d-flex align-items-center">
                    <div class="stat-icon stat-icon-chapters">
                        <img src="/assets/default/img/icons/course-statistics/1.svg" alt="">
                    </div>
                    <div class="d-flex flex-column ml-2">
                        <span class="font-30 font-weight-bold text-dark">{{ $chaptersCount }}</span>
                        <span class="font-16 text-gray font-weight-500">{{ trans('public.chapters') }}</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 mt-3">
                <div class="dashboard-stats rounded-sm panel-shadow p-10 p-md-3 d-flex align-items-center">
                    <div class="stat-icon stat-icon-sessions">
                        <img src="/assets/default/img/icons/course-statistics/2.svg" alt="">
                    </div>
                    <div class="d-flex flex-column ml-2">
                        <span class="font-30 font-weight-bold text-dark">{{ $sessionsCount }}</span>
                        <span class="font-16 text-gray font-weight-500">{{ trans('public.sessions') }}</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 mt-3">
                <div class="dashboard-stats rounded-sm panel-shadow p-10 p-md-3 d-flex align-items-center">
                    <div class="stat-icon stat-icon-pending-quizzes">
                        <img src="/assets/default/img/icons/course-statistics/3.svg" alt="">
                    </div>
                    <div class="d-flex flex-column ml-2">
                        <span class="font-30 font-weight-bold text-dark">{{ $pendingQuizzesCount }}</span>
                        <span class="font-16 text-gray font-weight-500">{{ trans('update.pending_quizzes') }}</span>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 mt-3">
                <div class="dashboard-stats rounded-sm panel-shadow p-10 p-md-3 d-flex align-items-center">
                    <div class="stat-icon stat-icon-pending-assignments">
                        <img src="/assets/default/img/icons/course-statistics/4.svg" alt="">
                    </div>
                    <div class="d-flex flex-column ml-2">
                        <span class="font-30 font-weight-bold text-dark">{{ $pendingAssignmentsCount }}</span>
                        <span class="font-16 text-gray font-weight-500">{{ trans('update.pending_assignments') }}</span>
                    </div>
                </div>
            </div>

        </section>

        <section>
            <div class="row">
                <div class="col-12 col-md-3 mt-3">
                    <div class="course-statistic-cards-shadow py-3 px-2 py-md-3 px-md-3 rounded-sm bg-white">
                        <div class="d-flex align-items-center flex-column">
                            <img src="/assets/default/img/activity/33.png" width="64" height="64" alt="">

                            <span class="font-30 text-dark mt-3 font-weight-bold">{{ $courseRate }}</span>
                            @include('admin.webinars.includes.rate',['rate' => $courseRate, 'className' => 'mt-2', 'dontShowRate' => true, 'showRateStars' => true])
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top font-16 font-weight-500">
                            <span class="text-gray">{{ trans('update.total_rates') }}</span>
                            <span class="text-dark font-weight-bold">{{ $courseRateCount }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 mt-3">
                    <div class="course-statistic-cards-shadow py-3 px-2 py-md-3 px-md-3 rounded-sm bg-white">
                        <div class="d-flex align-items-center flex-column">
                            <img src="/assets/default/img/activity/88.svg" width="64" height="64" alt="">

                            <span class="font-30 text-dark mt-3 font-weight-bold">{{ $totalQuizzes }}</span>
                            <span class="mt-2 font-16 font-weight-500 text-gray">{{ trans('quiz.quizzes') }}</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top font-16 font-weight-500">
                            <span class="text-gray">{{ trans('quiz.average_grade') }}</span>
                            <span class="text-dark font-weight-bold">{{ round($quizzesAverageGrade, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 mt-3">
                    <div class="course-statistic-cards-shadow py-3 px-2 py-md-3 px-md-3 rounded-sm bg-white">
                        <div class="d-flex align-items-center flex-column">
                            <img src="/assets/default/img/activity/homework.svg" width="64" height="64" alt="">

                            <span class="font-30 text-dark mt-3 font-weight-bold">{{ $totalAssignments }}</span>
                            <span class="mt-2 font-16 font-weight-500 text-gray">{{ trans('update.assignments') }}</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top font-16 font-weight-500">
                            <span class="text-gray">{{ trans('quiz.average_grade') }}</span>
                            <span class="text-dark font-weight-bold">{{ round($assignmentsAverageGrade, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 mt-3">
                    <div class="course-statistic-cards-shadow py-3 px-2 py-md-3 px-md-3 rounded-sm bg-white">
                        <div class="d-flex align-items-center flex-column">
                            <img src="/assets/default/img/activity/39.svg" width="64" height="64" alt="">

                            <span class="font-30 text-dark mt-3 font-weight-bold">{{ $courseForumsMessagesCount }}</span>
                            <span class="mt-2 font-16 font-weight-500 text-gray">{{ trans('update.forum_messages') }}</span>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top font-16 font-weight-500">
                            <span class="text-gray">{{ trans('update.forum_students') }}</span>
                            <span class="text-dark font-weight-bold">{{ $courseForumsStudentsCount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="row">
                @include('admin.webinars.course_statistics.includes.pie_charts',[
                    'cardTitle' => trans('update.students_user_roles'),
                    'cardId' => 'studentsUserRolesChart',
                    'cardPrimaryLabel' => trans('public.students'),
                    'cardSecondaryLabel' => trans('public.instructors'),
                    'cardWarningLabel' => trans('home.organizations'),
                ])

                @include('admin.webinars.course_statistics.includes.pie_charts',[
                    'cardTitle' => trans('update.course_progress'),
                    'cardId' => 'courseProgressChart',
                    'cardPrimaryLabel' => trans('update.completed'),
                    'cardSecondaryLabel' => trans('webinars.in_progress'),
                    'cardWarningLabel' => trans('update.not_started'),
                ])

                @include('admin.webinars.course_statistics.includes.pie_charts',[
                    'cardTitle' => trans('quiz.quiz_status'),
                    'cardId' => 'quizStatusChart',
                    'cardPrimaryLabel' => trans('quiz.passed'),
                    'cardSecondaryLabel' => trans('public.pending'),
                    'cardWarningLabel' => trans('quiz.failed'),
                ])

                @include('admin.webinars.course_statistics.includes.pie_charts',[
                    'cardTitle' => trans('update.assignments_status'),
                    'cardId' => 'assignmentsStatusChart',
                    'cardPrimaryLabel' => trans('quiz.passed'),
                    'cardSecondaryLabel' => trans('public.pending'),
                    'cardWarningLabel' => trans('quiz.failed'),
                ])

            </div>
        </section>


        <section>
            <div class="row">
                <div class="col-12 col-md-6 mt-3">
                    <div class="course-statistic-cards-shadow monthly-sales-card pt-2 px-2 pb-3 rounded-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="font-16 text-dark font-weight-bold">{{ trans('panel.monthly_sales') }}</h3>

                            <span class="font-16 font-weight-500 text-gray">{{ dateTimeFormat(time(),'M Y') }}</span>
                        </div>

                        <div class="monthly-sales-chart mt-2">
                            <canvas id="monthlySalesChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 mt-3">
                    <div class="course-statistic-cards-shadow monthly-sales-card pt-2 px-2 pb-3 rounded-sm bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="font-16 text-dark font-weight-bold">{{ trans('update.course_progress') }} (%)</h3>
                        </div>

                        <div class="monthly-sales-chart mt-2">
                            <canvas id="courseProgressLineChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-5">
            <h2 class="section-title">{{ trans('panel.students_list') }}</h2>

            <div class="panel-section-card py-3 px-3 mt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="table">
                            <table id="studentsTable" class="table table-bordered table-striped table-sm custom-table text-center">
                                <thead>
                                <tr>
                                    <th class="text-left text-gray">{{ trans('quiz.student') }}</th>
                                    <th class="text-center text-gray">{{ trans('update.progress') }}</th>
                                    <th class="text-center text-gray">{{ trans('update.passed_quizzes') }}</th>
                                    <th class="text-center text-gray">{{ trans('update.unsent_assignments') }}</th>
                                    <th class="text-center text-gray">{{ trans('update.pending_assignments') }}</th>
                                    <th class="text-center text-gray">{{ trans('panel.purchase_date') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- DataTables will populate this -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{--<section class="mt-5">
            <h2 class="section-title">{{ trans('panel.students_list') }}</h2>

            @if(!empty($students) and !$students->isEmpty())
                <div class="panel-section-card py-3 px-3 mt-3">
                    <div class="row">
                        <div class="col-12 ">
                            <div class="table-responsive">
                                <table class="table custom-table text-center ">
                                    <thead>
                                    <tr>
                                        <th class="text-left text-gray">{{ trans('quiz.student') }}</th>
                                        <th class="text-center text-gray">{{ trans('update.progress') }}</th>
                                        <th class="text-center text-gray">{{ trans('update.passed_quizzes') }}</th>
                                        <th class="text-center text-gray">{{ trans('update.unsent_assignments') }}</th>
                                        <th class="text-center text-gray">{{ trans('update.pending_assignments') }}</th>
                                        <th class="text-center text-gray">{{ trans('panel.purchase_date') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @php
                                        $usersLists = new \Illuminate\Support\Collection($students->items());
                                        $usersLists = $usersLists->merge($unregisteredUsers);
                                    @endphp

                                    @foreach($usersLists as $user)

                                        <tr>
                                            <td class="text-left">
                                                <div class="user-inline-avatar d-flex align-items-center">
                                                    <div class="avatar bg-gray200">
                                                        <img src="{{ $user->getAvatar() }}" class="img-cover" alt="">
                                                    </div>
                                                    <div class=" ml-2">
                                                        <span class="d-block text-dark font-weight-500">{{ $user->full_name }}</span>
                                                        <span class="mt-2 d-block font-12 text-gray">{{ $user->email }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-dark font-weight-500">{{ $user->course_progress ?? 0 }}%</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-dark font-weight-500">{{ $user->passed_quizzes ?? 0 }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-dark font-weight-500">{{ $user->unsent_assignments ?? 0 }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="text-dark font-weight-500">{{ $user->pending_assignments ?? 0 }}</span>
                                            </td>
                                            <td class="align-middle">
                                                @if(empty($user->id))
                                                    <span class="text-warning">{{ trans('update.unregistered') }}</span>
                                                @else
                                                    <span class="text-dark font-weight-500">{{ dateTimeFormat($user->created_at,'j M Y | H:i') }}</span>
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

                <div class="my-3">
                    {{ $students->appends(request()->input())->links() }}
                </div>
            @else

                @include(getTemplate() . '.includes.no-result',[
                    'file_name' => 'studentt.png',
                    'title' => trans('update.course_statistic_students_no_result'),
                    'hint' =>  nl2br(trans('update.course_statistic_students_no_result_hint')),
                ])
            @endif

        </section>--}}
    </div>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@push('scripts_bottom')
    <!-- DataTables JS - Add before closing body tag -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap4.min.js"></script>

    <script src="/assets/default/vendors/chartjs/chart.min.js"></script>
    <script src="/assets/default/js/panel/course_statistics.min.js"></script>
    <script>
        let webinarId = {{ $webinar->id }}
    </script>

{{-- Remove the old inline script and replace with the AJAX version --}}
    <script>
        (function ($) {
            "use strict";

            // Chart instances storage
            let chartInstances = {};

            // Function to load chart data via AJAX
            function loadChartData(chartType, chartId, chartFunction) {
                if (!webinarId) {
                    console.error('Webinar ID is not defined');
                    return;
                }

                $.ajax({
                    url: '{{ route('webinars.chart-data', $webinar->id) }}',
                    method: 'GET',
                    data: { chart_type: chartType },
                    beforeSend: function() {
                        const $canvas = $(`#${chartId}`);
                        if ($canvas.length) {
                            $canvas.closest('.course-statistic-cards-shadow, .monthly-sales-card').addClass('chart-loading');
                        }
                    },
                    success: function(response) {
                        console.log('Response:', response);
                        console.log('Chart ID:', chartId);

                        const $canvas = $(`#${chartId}`);
                        if ($canvas.length) {
                            $canvas.closest('.course-statistic-cards-shadow, .monthly-sales-card').removeClass('chart-loading');
                        }

                        if (chartInstances[chartId]) {
                            updateChart(chartInstances[chartId], response.labels, response.data);
                        } else {
                            const chart = chartFunction(chartId, response.labels, response.data);
                            if (chart) {
                                chartInstances[chartId] = chart;
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(`Error loading ${chartType}:`, error);
                        const $canvas = $(`#${chartId}`);
                        if ($canvas.length) {
                            $canvas.closest('.course-statistic-cards-shadow, .monthly-sales-card').removeClass('chart-loading');
                        }
                    }
                });
            }

            function updateChart(chart, labels, data) {
                if (chart && chart.data) {
                    chart.data.labels = labels;
                    console.log('Updating labels:', labels);
                    if (chart.data.datasets && chart.data.datasets[0]) {
                        chart.data.datasets[0].data = data;
                        console.log('Updating data:', data);
                    }
                    chart.update('none');
                }
            }

            function handleCourseProgressChart(canvasId, labels, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) {
                    console.error('Canvas not found:', canvasId);
                    return null;
                }

                // Destroy existing chart if it exists
                if (chartInstances[canvasId]) {
                    chartInstances[canvasId].destroy();
                }

                // Calculate max value for better scaling
                const maxValue = Math.max(...data);
                const suggestedMax = maxValue > 0 ? Math.ceil(maxValue * 1.1) : 10;

                return new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Number of Students',
                            data: data,
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 2,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        return 'Students: ' + context.parsed.y;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                suggestedMax: suggestedMax,
                                ticks: {
                                    stepSize: Math.max(1, Math.ceil(suggestedMax / 10)),
                                    callback: function(value) {
                                        return Number.isInteger(value) ? value : '';
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Number of Students'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Progress Range'
                                },
                                ticks: {
                                    autoSkip: false,
                                    maxRotation: 45,
                                    minRotation: 0
                                }
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        }
                    }
                });
            }

            function handleMonthlySalesChart(canvasId, labels, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) {
                    console.error('Canvas not found:', canvasId);
                    return null;
                }

                // Destroy existing chart if it exists
                if (chartInstances[canvasId]) {
                    chartInstances[canvasId].destroy();
                }

                const maxValue = Math.max(...data);
                const suggestedMax = maxValue > 0 ? Math.ceil(maxValue * 1.1) : 10;

                return new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Sales',
                            data: data,
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 2,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        return 'Sales: ' + context.parsed.y;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                suggestedMax: suggestedMax,
                                ticks: {
                                    stepSize: Math.max(1, Math.ceil(suggestedMax / 10)),
                                    callback: function(value) {
                                        return Number.isInteger(value) ? value : '';
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Number of Sales'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Month'
                                },
                                ticks: {
                                    autoSkip: false,
                                    maxRotation: 45,
                                    minRotation: 0
                                }
                            }
                        }
                    }
                });
            }

            function makePieChart(canvasId, labels, data) {
                const ctx = document.getElementById(canvasId);
                if (!ctx) {
                    console.error('Canvas not found:', canvasId);
                    return null;
                }

                // Destroy existing chart if it exists
                if (chartInstances[canvasId]) {
                    chartInstances[canvasId].destroy();
                }

                const colors = [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)',
                    'rgba(201, 203, 207, 0.8)',
                    'rgba(255, 99, 71, 0.8)'
                ];

                return new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: data,
                            backgroundColor: colors.slice(0, data.length),
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function initializeCharts() {
                if ($('#studentsUserRolesChart').length) {
                    loadChartData('studentsUserRoles', 'studentsUserRolesChart', makePieChart);
                }

                if ($('#courseProgressChart').length) {
                    loadChartData('courseProgress', 'courseProgressChart', makePieChart);
                }

                if ($('#quizStatusChart').length) {
                    loadChartData('quizStatus', 'quizStatusChart', makePieChart);
                }

                if ($('#assignmentsStatusChart').length) {
                    loadChartData('assignmentsStatus', 'assignmentsStatusChart', makePieChart);
                }

                if ($('#monthlySalesChart').length) {
                    loadChartData('monthlySales', 'monthlySalesChart', handleMonthlySalesChart);
                }

                if ($('#courseProgressLineChart').length) {
                    loadChartData('courseProgressLine', 'courseProgressLineChart', handleCourseProgressChart);
                }
            }

            // Global functions for external access
            window.refreshChart = function(chartType, chartId, chartFunction) {
                loadChartData(chartType, chartId, chartFunction);
            };

            window.refreshAllCharts = function() {
                // Destroy all existing charts
                Object.keys(chartInstances).forEach(key => {
                    if (chartInstances[key]) {
                        chartInstances[key].destroy();
                    }
                });
                chartInstances = {};

                // Reinitialize
                initializeCharts();
            };

            // Initialize charts on page load
            $(document).ready(function() {
                initializeCharts();
            });

        })(jQuery);
    </script>

    <script>
        (function($) {
            "use strict";

            let studentsTable;

            function initializeStudentsTable() {
                if ($.fn.DataTable.isDataTable('#studentsTable')) {
                    $('#studentsTable').DataTable().destroy();
                }

                studentsTable = $('#studentsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('webinars.students-data', $webinar->id) }}',
                        type: 'GET',
                        data: function(d) {
                            console.log('Request data:', d);
                            return d;
                        },
                        dataSrc: function(json) {
                            console.log('Response data:', json);
                            console.log('Total:', json.recordsTotal);
                            console.log('Filtered:', json.recordsFiltered);
                            console.log('Data length:', json.data.length);
                            return json.data;
                        },
                        error: function(xhr, error, code) {
                            console.error('DataTables error:', error);
                            console.error('Response:', xhr.responseText);
                        }
                    },
                    columns: [
                        {
                            data: null,
                            orderable: true,
                            render: function(data, type, row) {
                                return `
                            <div class="user-inline-avatar d-flex align-items-center">
                                <div class="avatar bg-gray200">
                                    <img src="${row.avatar}" class="img-cover" alt="${row.full_name}">
                                </div>
                                <div class="ml-2">
                                    <span class="d-block text-dark font-weight-500">${row.full_name}</span>
                                    <span class="mt-2 d-block font-12 text-gray">${row.email}</span>
                                </div>
                            </div>
                        `;
                            }
                        },
                        {
                            data: 'course_progress',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}%</span>`;
                            }
                        },
                        {
                            data: 'passed_quizzes',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        },
                        {
                            data: 'unsent_assignments',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        },
                        {
                            data: 'pending_assignments',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        },
                        {
                            data: 'created_at_formatted',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        }
                    ],
                    order: [[5, 'desc']], // Order by purchase date descending (column index 5)
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                    language: {
                        processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                        '<"row"<"col-sm-12"tr>>' +
                        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    drawCallback: function(settings) {
                        $('.dataTables_paginate .pagination').addClass('justify-content-center');
                    }
                });
            }

            // Initialize on document ready
            $(document).ready(function() {
                if ($('#studentsTable').length) {
                    initializeStudentsTable();
                }
            });

            // Global function to refresh the table
            window.refreshStudentsTable = function() {
                if (studentsTable) {
                    studentsTable.ajax.reload(null, false);
                }
            };

        })(jQuery);
    </script>

    {{--<script>
        (function($) {
            "use strict";

            let studentsTable;

            function initializeStudentsTable() {
                if ($.fn.DataTable.isDataTable('#studentsTable')) {
                    $('#studentsTable').DataTable().destroy();
                }

                studentsTable = $('#studentsTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route('webinars.students-data', $webinar->id) }}',
                        type: 'GET',
                        error: function(xhr, error, code) {
                            console.error('DataTables error:', error);
                        }
                    },
                    columns: [
                        {
                            data: null,
                            orderable: true,
                            render: function(data, type, row) {
                                return `
                                <div class="user-inline-avatar d-flex align-items-center">
                                    <div class="avatar bg-gray200">
                                        <img src="${row.avatar}" class="img-cover" alt="${row.full_name}">
                                    </div>
                                    <div class="ml-2">
                                        <span class="d-block text-dark font-weight-500">${row.full_name}</span>
                                        <span class="mt-2 d-block font-12 text-gray">${row.email}</span>
                                    </div>
                                </div>
                            `;
                            }
                        },
                        {
                            data: 'course_progress',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}%</span>`;
                            }
                        },
                        {
                            data: 'passed_quizzes',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        },
                        {
                            data: 'unsent_assignments',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        },
                        {
                            data: 'pending_assignments',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        },
                        {
                            data: 'created_at_formatted',
                            orderable: true,
                            render: function(data, type, row) {
                                return `<span class="text-dark font-weight-500">${data}</span>`;
                            }
                        }
                    ],
                    order: [[1, 'desc']], // Order by purchase date descending
                    // pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100, "All"]],
                    language: {
                        processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                        '<"row"<"col-sm-12"tr>>' +
                        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    drawCallback: function(settings) {
                        // Add any custom styling after table is drawn
                        $('.dataTables_paginate .pagination').addClass('justify-content-center');
                    }
                });
            }

            // Initialize on document ready
            $(document).ready(function() {
                if ($('#studentsTable').length) {
                    initializeStudentsTable();
                }
            });

            // Global function to refresh the table
            window.refreshStudentsTable = function() {
                if (studentsTable) {
                    studentsTable.ajax.reload(null, false); // false = stay on current page
                }
            };

        })(jQuery);
    </script>--}}
@endpush

{{-- Optional: Add loading styles --}}
@push('styles_top')
    <style>
        .chart-loading {
            position: relative;
            opacity: 0.6;
            pointer-events: none;
        }

        .chart-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 10;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
    </style>
@endpush

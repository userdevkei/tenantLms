@php
    $percent = $course->getProgress(true);
@endphp
<style>
    @media (max-width: 991.98px) {
        .learning-page-navbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .learning-page-logo-card {
            width: 100%;
            margin-bottom: 10px;
        }

        .learning-page-progress-card {
            width: 100%;
        }

        .learning-page-navbar .btn {
            font-size: 13px;
            padding: 4px 10px;
        }

        .learning-page-navbar-title {
            font-size: 14px;
        }
    }

</style>
<div class="learning-page-navbar d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between px-15 px-lg-35 py-10">

    <!-- Left Side: Logo + Mobile Buttons -->
    <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center flex-grow-1 w-100">

        <!-- Logo -->
        <div class="learning-page-logo-card d-flex align-items-center justify-content-between justify-content-lg-start w-100">
            <a class="navbar-brand d-flex align-items-center justify-content-center mr-0" href="/">
                @if(!empty($generalSettings['logo']))
                    <img src="{{ $generalSettings['logo'] }}" class="img-cover" alt="site logo">
                @endif
            </a>

            <!-- Buttons (Mobile Only) -->
            <div class="d-flex align-items-center d-md-flex d-lg-none ml-10">
                <a href="{{ $course->getUrl() }}" class="btn learning-page-navbar-btn btn-sm border-gray200">{{ trans('update.course_page') }}</a>

                <a href="/panel/webinars/purchases" class="btn learning-page-navbar-btn btn-sm border-gray200 ml-10">{{ trans('update.my_courses') }}</a>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="learning-page-progress-card d-flex flex-column mt-10 mt-lg-0 w-100">
            <a href="{{ $course->getUrl() }}" class="learning-page-navbar-title text-truncate">
                <span class="font-weight-bold">{{ $course->title }}</span>
            </a>

            <div class="d-flex align-items-center mt-5">
                <div class="progress course-progress d-flex align-items-center flex-grow-1 bg-white border border-gray200 rounded-sm shadow-none">
                    <span id="courseProgressBar" class="progress-bar rounded-sm bg-warning" style="width: {{ $percent }}%"></span>
                </div>
                <span id="courseProgressText" class="ml-10 font-weight-500 font-14 text-gray">{{ $percent }}% {{ trans('update.learnt') }}</span>
            </div>
        </div>
    </div>

    <!-- Right Side: Action Buttons -->
    <div class="d-flex align-items-center mt-10 mt-lg-0 w-100 w-lg-auto justify-content-end">

        @if(!empty($course->noticeboards_count) and $course->noticeboards_count > 0)
            <a href="{{ $course->getNoticeboardsPageUrl() }}" target="_blank" class="btn learning-page-navbar-btn noticeboard-btn btn-sm border-gray200 mr-10">
                <i data-feather="bell" width="16" height="16"></i>
                <span class="noticeboard-btn-badge d-flex align-items-center justify-content-center text-white bg-danger rounded-circle font-12">{{ $course->noticeboards_count }}</span>
            </a>
        @endif

        @if($course->forum)
            <a href="{{ $course->getForumPageUrl() }}" class="btn learning-page-navbar-btn btn-sm border-gray200 mr-10">{{ trans('update.course_forum') }}</a>
        @endif

        <!-- Buttons (Desktop Only) -->
        <div class="d-none d-lg-flex align-items-center">
            <a href="{{ $course->getUrl() }}" class="btn learning-page-navbar-btn btn-sm border-gray200">{{ trans('update.course_page') }}</a>
            <a href="/panel/webinars/purchases" class="btn learning-page-navbar-btn btn-sm border-gray200 ml-10">{{ trans('update.my_courses') }}</a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button id="collapseBtn" type="button" class="btn-transparent ml-auto ml-lg-20">
            <i data-feather="menu" width="20" height="20"></i>
        </button>
    </div>
</div>

{{--
<div class="learning-page-navbar d-flex align-items-lg-center justify-content-between flex-column flex-lg-row px-15 px-lg-35 py-10">
    <div class="d-flex align-items-lg-center flex-column flex-lg-row flex-grow-1">

        <div class="learning-page-logo-card d-flex align-items-center justify-content-between justify-content-lg-start">
            <a class="navbar-brand d-flex align-items-center justify-content-center mr-0" href="/">
                @if(!empty($generalSettings['logo']))
                    <img src="{{ $generalSettings['logo'] }}" class="img-cover" alt="site logo">
                @endif
            </a>

            <div class="d-flex align-items-center d-lg-none ml-20">
                <a href="{{ $course->getUrl() }}" class="btn learning-page-navbar-btn btn-sm border-gray200 d-none d-md-block">{{ trans('update.course_page') }}</a>

                <a href="/panel/webinars/purchases" class="btn learning-page-navbar-btn btn-sm border-gray200 ml-0 ml-md-10">{{ trans('update.my_courses') }}</a>
            </div>
        </div>

        <div class="learning-page-progress-card d-flex flex-column">
            <a href="{{ $course->getUrl() }}" class="learning-page-navbar-title">
                <span class="font-weight-bold">{{ $course->title }}</span>
            </a>

            <div class="d-flex align-items-center">
                <div class="progress course-progress d-flex align-items-center flex-grow-1 bg-white border border-gray200 rounded-sm shadow-none mt-5">
                    <span id="courseProgressBar" class="progress-bar rounded-sm bg-warning" style="width: {{ $percent }}%"></span>

                </div>

                <span id="courseProgressText" class="ml-10 font-weight-500 font-14 text-gray">{{ $percent }}% {{ trans('update.learnt') }}</span>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center mt-5 mt-md-0">

        @if(!empty($course->noticeboards_count) and $course->noticeboards_count > 0)
            <a href="{{ $course->getNoticeboardsPageUrl() }}" target="_blank" class="btn learning-page-navbar-btn noticeboard-btn btn-sm border-gray200 mr-10">
                <i data-feather="bell" class="" width="16" height="16"></i>

                <span class="noticeboard-btn-badge d-flex align-items-center justify-content-center text-white bg-danger rounded-circle font-12">{{ $course->noticeboards_count }}</span>
            </a>
        @endif

        @if($course->forum)
            <a href="{{ $course->getForumPageUrl() }}" class="btn learning-page-navbar-btn btn-sm border-gray200 mr-10">{{ trans('update.course_forum') }}</a>
        @endif

        <div class="d-none align-items-center d-lg-flex">
            <a href="{{ $course->getUrl() }}" class="btn learning-page-navbar-btn btn-sm border-gray200">{{ trans('update.course_page') }}</a>

            <a href="/panel/webinars/purchases" class="btn learning-page-navbar-btn btn-sm border-gray200 ml-10">{{ trans('update.my_courses') }}</a>
        </div>

        <button id="collapseBtn" type="button" class="btn-transparent ml-auto ml-lg-20">
            <i data-feather="menu" width="20" height="20" class=""></i>
        </button>
    </div>
</div>
--}}

@push('scripts_bottom')
    <script src="{{ asset('assets/learning_page/liveProgressTracking.js') }}"></script>
@endpush

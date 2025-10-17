<div class="form-group">
{{--    <label class="input-label font-weight-500">--}}
{{--        {{ trans('site.captcha') }} <span style="color: red;">*</span>--}}
{{--    </label>--}}

    <div class="row">
        <!-- Captcha Input -->
{{--        <div class="col-6">--}}
{{--            <input type="text" name="captcha" id="captchaInput"--}}
{{--                   class="form-control @error('captcha') is-invalid @enderror"--}}
{{--                   placeholder="Enter the characters from the image">--}}

{{--            @error('captcha')--}}
{{--                <br>--}}
{{--                <div class="invalid-feedback d-block">--}}
{{--                    {{ $message }}--}}
{{--                </div>--}}
{{--            @enderror--}}
{{--        </div>--}}

        <!-- Captcha Image + Refresh Button -->
        <div class="col-12 mt-3">
            <div class="d-flex justify-content-start align-items-center" style="gap: 10px; flex-wrap: nowrap;">
                <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                {{--                <img id="captchaImageComment" class="captcha-image" src="" alt="Captcha Image" style="height: 40px;">--}}
{{--                <button type="button" id="refreshCaptcha" class="btn btn-outline btn-sm">--}}
{{--                    <i data-feather="refresh-ccw" width="18" height="18"></i>--}}
{{--                    <span class="d-none d-sm-inline">Refresh</span>--}}
{{--                </button>--}}
            </div>

{{--            <div class="mt-2">--}}
{{--                <span id="captchaTimer" class="text-muted small"></span>--}}
{{--            </div>--}}

{{--            <!-- Captcha expired notice -->--}}
{{--            <div id="captchaExpiredNote" class="text-danger small mt-1 d-none">--}}
{{--                Captcha expired. Click refresh to get a new one.--}}
{{--            </div>--}}
        </div>
    </div>
</div>




@push('scripts_bottom')
<script>
(function ($) {
    "use strict";

    const captchaDuration = 180; // 3 minutes
    let countdownInterval;

    function showCaptchaExpiredMessage() {
        $('#captchaInput')
            .val('')
            .prop('disabled', true)
            .attr('placeholder', 'Captcha expired. Click refresh below');
        $('#captchaExpiredNote').removeClass('d-none');
        $('#captchaTimer').addClass('text-danger').text("");
    }

    function hideCaptchaExpiredMessage() {
        $('#captchaInput')
            .prop('disabled', false)
            .attr('placeholder', 'Enter the characters from the image');
        $('#captchaExpiredNote').addClass('d-none');
        $('#captchaTimer').removeClass('text-danger');
    }

    function startCaptchaTimer(duration) {
        let timeRemaining = duration;
        const timerDisplay = document.getElementById('captchaTimer');

        clearInterval(countdownInterval);
        hideCaptchaExpiredMessage();

        countdownInterval = setInterval(() => {
            const minutes = Math.floor(timeRemaining / 60);
            const seconds = timeRemaining % 60;

            if (timerDisplay) {
                timerDisplay.textContent = `Captcha expires in ${minutes}m ${seconds}s`;
            }

            if (--timeRemaining < 0) {
                clearInterval(countdownInterval);
                showCaptchaExpiredMessage();
            }
        }, 1000);
    }

    window.captcha_src = function (callback) {
        $.ajax({
            url: '/captcha/create',
            type: 'post',
            cache: false,
            timeout: 30000,
            success: function (data) {
                if (data.status == 'success') {
                    if (callback) {
                        callback(data.captcha_src);
                    }
                } else {
                    callback(false);
                }
            }
        });
    };

    window.refreshCaptcha = function () {
        captcha_src(function (captcha_src) {
            if (captcha_src) {
                $('.captcha-image').attr('src', captcha_src);
                startCaptchaTimer(captchaDuration);
            } else {
                $('.captcha-image').closest('.form-group').find('.help-block').html('Oops!');
            }
        });
    };

    $(document).ready(function () {
        if ($('#captchaImageComment').attr("src") === '') {
            refreshCaptcha();
        } else {
            startCaptchaTimer(captchaDuration);
        }

        $('body').on('click', '#refreshCaptcha', function (e) {
            e.preventDefault();
            refreshCaptcha();
        });
    });

})(jQuery);
</script>
@endpush

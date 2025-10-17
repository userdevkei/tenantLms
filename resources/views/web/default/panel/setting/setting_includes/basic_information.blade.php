<section>
    <h2 class="section-title after-line">{{ trans('financial.account') }}</h2>

    <div class="row d-flex justify-content-center mt-20">
        <div class="col-12 col-lg-8"> <!-- Increased width for better spacing -->
            <!-- Personal Information Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="col-12 fs-sm-1 mt-2 mb-2">
                        <small class="form-text text-danger">Please enter your legal name as it appears on official documents.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Name fields grouped with clearer structure -->
                            <div class="form-group">
                                <label class="input-label">First Name <span class="text-danger">*</span></label>
                                <input name="full_name" type="text" value="{{ (!empty($user) and empty($new_user)) ? $user->full_name : old('full_name') }}" class="form-control @error('full_name') is-invalid @enderror" required placeholder="First name" aria-label="First name"/>
                                @error('full_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="input-label">Middle Name </label>
                                <input name="middle_name" type="text" value="{{ (!empty($user) and empty($new_user)) ? $user->middle_name : old('middle_name') }}" class="form-control @error('middle_name') is-invalid @enderror" placeholder="Middle name" aria-label="Middle name"/>
                                @error('middle_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label">Middle Name </label>
                                    <input name="last_name" type="text" value="{{ (!empty($user) and empty($new_user)) ? $user->last_name : old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror" required placeholder="Last name" aria-label="Last name"/>
                                    @error('last_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>

                        <div class="col-md-6">
                            <!-- Email - Moved to top as it's often the primary identifier -->
                            <div class="form-group">
                                <label class="input-label" for="email">{{ trans('public.email') }}</label>
                                <input type="email" name="email" id="email" value="{{ (!empty($user) and empty($new_user)) ? $user->email : old('email') }}" class="form-control @error('email')  is-invalid @enderror" placeholder="your@email.com" required />
                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                    <!-- Password fields grouped together -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="input-label" for="password">{{ trans('auth.password') }}</label>
                                <input type="password" name="password" id="password" value="{{ old('password') }}"
                                       class="form-control @error('password')  is-invalid @enderror"
                                       placeholder="Create a strong password" />
                                @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="input-label" for="password_confirmation">{{ trans('auth.password_repeat') }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       value="{{ old('password_confirmation') }}"
                                       class="form-control @error('password_confirmation')  is-invalid @enderror"
                                       placeholder="Confirm your password" />
                                @error('password_confirmation')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <small class="form-text text-danger fs-1 d-block mb-3">Use at least 8 characters with a mix of letters, numbers, and symbols.</small>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="input-label" for="mobile">{{ trans('public.mobile') }}</label>
                                <input type="tel" name="mobile" id="mobile"
                                       value="{{ (!empty($user) and empty($new_user)) ? $user->mobile : old('mobile') }}"
                                       class="form-control @error('mobile')  is-invalid @enderror"
                                       placeholder="+1 (555) 123-4567" />
                                @error('mobile')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                    <!-- Demographic information grouped -->
                        @if (config('settings.use_gender_field') == 'yes')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label" for="gender">Gender<span class="text-danger">*</span></label>
                                    <select name="gender" class="form-control select2 @error('gender') is-invalid @enderror" id="gender">
                                        <option value="" disabled {{ empty($user->gender) ? 'selected' : '' }}>Select your gender</option>
                                        <option value="male" {{ !empty($user) && $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ !empty($user) && $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    @error('gender')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (config('settings.use_age_field') == 'yes')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label" for="age">Age</label>
                                    <input type="text" name="age" id="age" min="13" max="120"
                                           value="{{ (!empty($user) and empty($new_user)) ? $user->age : old('age') }}"
                                           class="form-control @error('age')  is-invalid @enderror" placeholder="Your age" />
                                    @error('age')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Location information grouped -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="input-label" for="nationality">Nationality</label>
                                <input type="text" name="nationality" id="nationality"
                                       value="{{ (!empty($user) and empty($new_user)) ? $user->nationality : old('nationality') }}"
                                       class="form-control @error('nationality')  is-invalid @enderror"
                                       placeholder="Your nationality" />
                                @error('nationality')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        @if (config('settings.use_country_field') == 'yes')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label" for="country">Country of Residence<span class="text-danger">*</span></label>
                                    <select name="country" class="form-control select2 @error('country') is-invalid @enderror" id="country">
                                        <option value="" disabled {{ empty($user->country) ? 'selected' : '' }}>Select your country</option>
                                        @foreach (getListOfCountries() as $country)
                                            <option value="{{ $country }}"
                                                {{ !empty($user) && $user->country == $country ? 'selected' : '' }}>
                                                {{ $country }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if (config('settings.use_state_field') == 'yes')
                            <div class="form-group" id="state-wrapper">
                                <label class="input-label" for="state">State of Origin<span class="text-danger">*</span></label>
                                <select name="state" class="form-control select2 @error('state') is-invalid @enderror" id="state">
                                    <option value="" disabled selected>Select your state</option>
                                    @foreach (getListOfStates() as $state)
                                        <option value="{{ $state }}"
                                            {{ !empty($user) && $user->state === $state ? 'selected' : '' }}>
                                            {{ $state }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('state')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        @endif

                        @if (config('settings.use_lga_field') === 'yes')
                            <div class="form-group" id="lga-wrapper" style="display: none;">
                                <label class="input-label" for="lga">LGA<span class="text-danger">*</span></label>
                                <select name="lga" class="form-control select2 @error('lga') is-invalid @enderror" id="lga">
                                    <option value="" disabled selected>Select your LGA</option>
                                    @php
                                        $statesAndLgas = getNigeriaStatesAndLGAs();
                                    @endphp
                                    @foreach ($statesAndLgas as $state => $lgas)
                                        <optgroup label="{{ $state }}" style="display:none;">
                                            @foreach ($lgas as $lga)
                                                <option value="{{ $lga }}" {{ $user->lga == $lga ? 'selected' : '' }}>
                                                    {{ $lga }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('lga')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        @endif

                        @if (config('settings.use_msme_sector') == 'yes')
                            <div class="col-md-6">
                                <div class="form-group" id="msme-wrapper">
                                <label class="input-label" for="msme_sector">MSME Sector<span class="text-danger">*</span></label>
                                <select name="msme_sector" class="form-control select2 @error('msme_sector') is-invalid @enderror" id="msme_sector">
                                    <option value="" disabled selected>Select your sector</option>
                                    @foreach (getMsmeSector() as $sector)
                                        <option value="{{ $sector }}"
                                            {{ !empty($user) && $user->msme_sector == $sector ? 'selected' : '' }}>
                                            {{ $sector }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('msme_sector')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            </div>
                        @endif

                        <?php
                            $affiliate = auth()->user()->affiliatedCode;
                            $callUpNumber =
                                getGeneralOptionsSettings('call_up_number') &&
                                getGeneralOptionsSettings('show_state_code_call_up_number_on_profile') &&
                                in_array($affiliate->code, explode(',', getGeneralOptionsSettings('referral_code')));

                            $stateCode =
                                getGeneralOptionsSettings('state_code') &&
                                getGeneralOptionsSettings('show_state_code_call_up_number_on_profile') &&
                                in_array($affiliate->code, explode(',', getGeneralOptionsSettings('referral_code')));
                            ?>

                        @if($callUpNumber)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label" for="call_up_number">Call-up Number</label>
                                    <input type="text" name="call_up_number" id="call_up_number"
                                           value="{{ (!empty($user) and empty($new_user)) ? $user->call_up_number : old('call_up_number') }}"
                                           class="form-control @error('call_up_number')  is-invalid @enderror" placeholder="" required>
                                    @error('call_up_number')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if($stateCode)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label" for="state_code">State Code</label>
                                    <input type="text" name="state_code" id="state_code" value="{{ (!empty($user) and empty($new_user)) ? $user->state_code : old('state_code') }}" class="form-control @error('state_code')  is-invalid @enderror" placeholder="" required>
                                    @error('state_code')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Preferences Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Preferences</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if (!empty($userLanguages))
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="input-label" for="language">{{ trans('auth.language') }}</label>
                                    <select name="language" class="form-control select2" id="language">
                                        <option value="">{{ trans('auth.language') }}</option>
                                        @foreach ($userLanguages as $lang => $language)
                                            <option value="{{ $lang }}" @if (!empty($user) and mb_strtolower($user->language) == mb_strtolower($lang)) selected @endif>
                                                {{ $language }}</option>
                                        @endforeach
                                    </select>
                                    @error('language')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="input-label" for="timezone">{{ trans('update.timezone') }}</label>
                                <select name="timezone" class="form-control select2" id="timezone" data-allow-clear="false">
                                    <option value="" {{ empty($user->timezone) ? 'selected' : '' }} disabled>
                                        {{ trans('public.select') }}</option>
                                    @foreach (getListOfTimezones() as $timezone)
                                        <option value="{{ $timezone }}" @if (!empty($user) and $user->timezone == $timezone) selected @endif>
                                            {{ $timezone }}</option>
                                    @endforeach
                                </select>
                                @error('timezone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    @if (!empty($currencies) and count($currencies))
                        @php
                            $userCurrency = currency();
                        @endphp

                        <div class="form-group">
                            <label class="input-label" for="currency">{{ trans('update.currency') }}</label>
                            <select name="currency" class="form-control select2" id="currency" data-allow-clear="false">
                                @foreach ($currencies as $currencyItem)
                                    <option value="{{ $currencyItem->currency }}"
                                        {{ $userCurrency == $currencyItem->currency ? 'selected' : '' }}>
                                        {{ currenciesLists($currencyItem->currency) }}
                                        ({{ currencySign($currencyItem->currency) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('currency')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    @endif

                    <!-- Toggle switches with better visual grouping -->
                    <div class="form-group mt-4">
                        <div class="custom-control custom-switch mb-3">
                            <input type="checkbox" name="join_newsletter" class="custom-control-input" id="newsletterSwitch"
                                {{ (!empty($user) and $user->newsletter) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="newsletterSwitch">{{ trans('auth.join_newsletter') }}</label>
                        </div>

                        <div class="custom-control custom-switch">
                            <input type="checkbox" name="public_messages" class="custom-control-input"
                                   id="publicMessagesSwitch" {{ (!empty($user) and $user->public_message) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="publicMessagesSwitch">{{ trans('auth.public_messages') }}</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add JavaScript to handle the dynamic form fields (country, state, LGA) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize select2 if it's being used
            if ($.fn.select2) {
                $('.select2').select2();
            }

            const countrySelect = $("#country");
            const stateWrapper = $("#state-wrapper");
            const stateSelect = $("#state");
            const lgaWrapper = $("#lga-wrapper");
            const lgaSelect = $("#lga");

            const statesAndLgas = @json(getNigeriaStatesAndLGAs());
            const userLga = "{{ $user->lga ?? old('lga') }}";
            const userState = "{{ $user->state ?? old('state') }}";
            const userCountry = "{{ $user->country ?? old('country') }}";

            // Function to update location visibility and filtering
            function updateLocationVisibility() {
                if (countrySelect.val() === "Nigeria") {
                    stateWrapper.show();

                    if (stateSelect.val()) {
                        updateLGAOptions(stateSelect.val());
                    }
                } else {
                    stateWrapper.hide();
                    lgaWrapper.hide();
                    stateSelect.val("").trigger('change');
                    lgaSelect.val("").trigger('change');
                }
            }

            function updateLGAOptions(selectedState) {
                lgaSelect.empty().append('<option value="" disabled selected>Select an LGA</option>');

                const lgas = statesAndLgas[selectedState] || [];

                if (lgas.length > 0) {
                    lgas.forEach(function(lga) {
                        const isSelected = (lga === userLga) ? 'selected' : '';
                        lgaSelect.append(`<option value="${lga}" ${isSelected}>${lga}</option>`);
                    });

                    lgaWrapper.show();
                    lgaSelect.trigger('change');
                } else {
                    lgaWrapper.hide();
                }
            }

            // Events
            countrySelect.on("change", updateLocationVisibility);

            stateSelect.on("change", function() {
                const selectedState = $(this).val();
                if (selectedState) {
                    updateLGAOptions(selectedState);
                } else {
                    lgaWrapper.hide();
                    lgaSelect.find('option:not([disabled])').remove();
                }
            });

            // Initial setup (for edit forms)
            updateLocationVisibility();

            // Preselect state + LGA if editing user
            if (userCountry === "Nigeria" && userState) {
                stateSelect.val(userState).trigger('change');
                updateLGAOptions(userState);
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            let stateCodeInput = document.getElementById('state_code');
            let callUpInput = document.getElementById('call_up_number');

            if (callUpInput) callUpInput.setAttribute('required', 'required');
            if (stateCodeInput) stateCodeInput.setAttribute('required', 'required')
            // Regex formats
            const stateCodeRegex = /^[A-Z]{2}\/\d{2}[A-Z]\/\d{4,5}$/;
            const callUpRegex = /^NYSC\/[A-Z]{3}\/\d{4}\/\d{4,7}$/;

            // Validate State Code
            if (stateCodeInput) {
                stateCodeInput.addEventListener('input', function () {
                    this.value = this.value.toUpperCase(); // Auto uppercase

                    let errorDiv = this.nextElementSibling;
                    if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback';
                        this.parentNode.appendChild(errorDiv);
                    }

                    if (!stateCodeRegex.test(this.value)) {
                        this.classList.add('is-invalid');
                        this.classList.remove('is-valid');
                        errorDiv.textContent =
                            "Format example: FC/25A/1234 (2 letters / 2 digits + letter / 4-5 digits)";
                    } else {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                        errorDiv.textContent = "";
                    }
                });
            }

            // Validate Call-up Number
            if (callUpInput) {
                callUpInput.addEventListener('input', function () {
                    this.value = this.value.toUpperCase();

                    let errorDiv = this.nextElementSibling;
                    if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback';
                        this.parentNode.appendChild(errorDiv);
                    }

                    if (!callUpRegex.test(this.value)) {
                        this.classList.add('is-invalid');
                        this.classList.remove('is-valid');
                        errorDiv.textContent =
                            "Format example: NYSC/ALU/2025/123456 (NYSC/3 letters/year/4-7 digits)";
                    } else {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                        errorDiv.textContent = "";
                    }
                });
            }
        });
    </script>
</section>

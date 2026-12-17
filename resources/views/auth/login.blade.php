@extends('layouts.main')
@section('content')
<section class="login-section d-flex align-items-center py-5">
    <div class="login-shape-1"></div>
    <div class="login-shape-2"></div>

    <div class="container my-auto">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="login-card">
                    <div class="row g-0">

                        <!-- Left Column: Branding & Features -->
                        <div class="col-lg-5 login-banner d-none d-lg-flex">
                            <div class="z-1">
                                <div class="banner-badge mb-4">
                                    <i class="fa-solid fa-graduation-cap text-teal"></i>
                                    <span>{{ ($currentInstitute ?? null) ? $currentInstitute->name : 'Learnersmall Portal' }}</span>
                                </div>
                                <h2 class="fw-bold text-white mb-3 leading-tight fs-2">
                                    Master Accounts, Finance & Taxation
                                </h2>
                                <p class="text-white-50 fs-6">
                                    Access expert-led courses, real-world practical training, and industry certifications designed for career growth.
                                </p>
                            </div>

                            <div class="my-4 z-1">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="bg-teal text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-white fs-7">Instant OTP Sign-In</h6>
                                        <small class="text-white-50 fs-8">Secure 6-digit code sent straight to your phone</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-teal text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                        <i class="fa-solid fa-certificate"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-white fs-7">Verified Certifications</h6>
                                        <small class="text-white-50 fs-8">Boost your resume with industry recognized credentials</small>
                                    </div>
                                </div>
                            </div>

                            <div class="banner-testimonial z-1">
                                <div class="d-flex align-items-center gap-1 text-warning mb-2 fs-8">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <p class="mb-2 fs-8 italic text-white-75">
                                    "Quick OTP login makes accessing my lectures super convenient on mobile!"
                                </p>
                                <span class="fs-8 fw-semibold text-teal">— Verified Student</span>
                            </div>
                        </div>

                        <!-- Right Column: Mobile + 6-Digit OTP Login Form -->
                        <div class="col-lg-7">
                            <div class="login-form-wrapper">

                                <!-- Alert Messages -->
                                @if (session('status'))
                                    <div class="alert alert-success alert-dismissible fade show rounded-3 fs-7 mb-4" role="alert">
                                        <i class="fa-solid fa-circle-check me-2"></i> {{ session('status') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                @if (session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show rounded-3 fs-7 mb-4" role="alert">
                                        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show rounded-3 fs-7 mb-4" role="alert">
                                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                                        <strong>Please check the errors below:</strong>
                                        <ul class="mb-0 mt-1 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                <!-- STEP 1: MOBILE NUMBER ENTRY -->
                                <div id="mobile-step" class="{{ old('step', session('step')) == 'otp' ? 'd-none' : '' }}">
                                    <div class="mb-4">
                                        <h3 class="fw-bold text-primary-dark mb-1">Mobile Sign In 📱</h3>
                                        <p class="text-muted fs-7">Enter your registered mobile number to receive a 6-digit OTP code.</p>
                                    </div>

                                    <form method="POST" action="{{ Route::has('login.otp.send') ? route('login.otp.send') : (Route::has('login') ? route('login') : '#') }}" id="mobileForm">
                                        @csrf
                                        <input type="hidden" name="action_type" value="send_otp">

                                        <!-- Mobile Input -->
                                        <div class="mb-4">
                                            <label for="mobile" class="form-label fs-7 fw-medium text-dark">Mobile Number</label>
                                            <div class="input-group-custom">
                                                <input 
                                                    type="tel" 
                                                    class="form-control @error('mobile') is-invalid @enderror" 
                                                    id="mobile" 
                                                    name="mobile" 
                                                    value="{{ old('mobile') }}" 
                                                    placeholder="Enter 10-digit mobile number" 
                                                    maxlength="10"
                                                    minlength="10"
                                                    pattern="[0-9]{10}"
                                                    inputmode="numeric"
                                                    required 
                                                    autofocus
                                                >
                                                <i class="fa-solid fa-mobile-screen-button input-icon-left"></i>
                                            </div>
                                            @error('mobile')
                                                <div class="invalid-feedback d-block fs-8 mt-1">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                                                </div>
                                            @else
                                                <small class="text-muted fs-8">We will send a 6-digit verification code via SMS.</small>
                                            @enderror
                                        </div>

                                        <!-- Send OTP Submit Button -->
                                        <button type="submit" class="btn btn-login-submit w-100 d-flex align-items-center justify-content-center gap-2" id="sendOtpBtn">
                                            <span>Send 6-Digit OTP</span>
                                            <i class="fa-solid fa-paper-plane fs-7"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- STEP 2: 6-DIGIT OTP VERIFICATION -->
                                <div id="otp-step" class="{{ old('step', session('step')) == 'otp' ? '' : 'd-none' }}">
                                    <div class="mb-3">
                                        <h3 class="fw-bold text-primary-dark mb-1">Verify OTP 🔒</h3>
                                        <p class="text-muted fs-7 mb-2">
                                            Enter the 6-digit code sent to <strong id="display-mobile-num" class="text-dark">{{ old('mobile', 'your mobile number') }}</strong>.
                                        </p>
                                        <button type="button" class="btn btn-secondary-custom" id="backToMobileBtn">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> Change Mobile
                                        </button>
                                    </div>

                                    <form method="POST" action="{{ Route::has('login.otp.verify') ? route('login.otp.verify') : (Route::has('login') ? route('login') : '#') }}" id="otpForm">
                                        @csrf
                                        <input type="hidden" name="action_type" value="verify_otp">
                                        <input type="hidden" name="mobile" id="otp-hidden-mobile" value="{{ old('mobile') }}">
                                        
                                        <!-- Combined 6-digit hidden string value -->
                                        <input type="hidden" name="otp" id="full-otp-input" value="{{ old('otp') }}">

                                        <!-- 6-Digit Square Input Grid -->
                                        <div class="mb-3">
                                            <label class="form-label fs-7 fw-medium text-dark d-block text-center mb-1">Enter 6-Digit Code</label>
                                            
                                            <div class="otp-input-container">
                                                <input type="text" class="otp-field @error('otp') is-invalid @enderror" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" data-index="1">
                                                <input type="text" class="otp-field @error('otp') is-invalid @enderror" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" data-index="2">
                                                <input type="text" class="otp-field @error('otp') is-invalid @enderror" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" data-index="3">
                                                <input type="text" class="otp-field @error('otp') is-invalid @enderror" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" data-index="4">
                                                <input type="text" class="otp-field @error('otp') is-invalid @enderror" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" data-index="5">
                                                <input type="text" class="otp-field @error('otp') is-invalid @enderror" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" data-index="6">
                                            </div>

                                            @error('otp')
                                                <div class="invalid-feedback d-block text-center fs-8 mt-1">
                                                    <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Resend Timer & Link -->
                                        <div class="text-center mb-4">
                                            <span class="fs-8 text-muted">Didn't receive the code? </span>
                                            <button type="button" class="btn btn-link p-0 fs-8 resend-link" id="resendOtpBtn" disabled>
                                                Resend OTP (<span id="resend-counter">30</span>s)
                                            </button>
                                        </div>

                                        <!-- Verify OTP Submit Button -->
                                        <button type="submit" class="btn btn-login-submit w-100 d-flex align-items-center justify-content-center gap-2" id="verifyOtpBtn">
                                            <span>Verify & Sign In</span>
                                            <i class="fa-solid fa-circle-check fs-7"></i>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection



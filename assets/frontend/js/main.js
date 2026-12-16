/**
 * main.js - Custom JS scripts for Learnersmall
 */

$(document).ready(function() {
    // Smooth scrolling for navigation links
    $('a.nav-link').on('click', function(event) {
        if (this.hash !== "") {
            event.preventDefault();
            var hash = this.hash;
            
            if ($(hash).length) {
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 80 // offset for fixed header
                }, 800, function(){
                    window.location.hash = hash;
                });
            }
        }
    });

    // Add active class to current nav item
    $('.nav-link').on('click', function() {
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
    });
    
    // Header shadow on scroll
    $(window).scroll(function() {
        if ($(window).scrollTop() > 50) {
            $('.navbar').addClass('shadow-sm');
            $('.navbar').removeClass('py-3').addClass('py-2');
        } else {
            $('.navbar').removeClass('shadow-sm');
            $('.navbar').removeClass('py-2').addClass('py-3');
        }
    });

    // Simple interaction for Testimonial arrows
    $('.owl-next-custom').click(function() {
        const cards = $('.testimonials .col-md-4');
        cards.first().insertAfter(cards.last());
    });

    $('.owl-prev-custom').click(function() {
        const cards = $('.testimonials .col-md-4');
        cards.last().insertBefore(cards.first());
    });

    // Animate stats counter (Mockup logic)
    function animateCounters() {
        console.log("Counters visible - initialized");
    }

    let statsSection = $('.stats-section');
    if(statsSection.length) {
        let offset = statsSection.offset().top - window.innerHeight;
        let animated = false;
        
        $(window).scroll(function() {
            if(!animated && $(window).scrollTop() > offset) {
                animateCounters();
                animated = true;
            }
        });
    }

    // OTP Mobile Login Functionality
    initOtpLogin();

    // Dynamic State & City Dropdown Handler
    initStateCityDropdown();
});

function initOtpLogin() {
    const mobileStep = document.getElementById('mobile-step');
    const otpStep = document.getElementById('otp-step');
    const mobileForm = document.getElementById('mobileForm');
    const mobileInput = document.getElementById('mobile');
    const otpHiddenMobile = document.getElementById('otp-hidden-mobile');
    const displayMobileNum = document.getElementById('display-mobile-num');
    const backToMobileBtn = document.getElementById('backToMobileBtn');
    const otpFields = document.querySelectorAll('.otp-field');
    const fullOtpInput = document.getElementById('full-otp-input');
    const resendOtpBtn = document.getElementById('resendOtpBtn');
    const resendCounter = document.getElementById('resend-counter');

    if (!mobileInput) return; // Exit if not on login page

    let countdownTimer;

    // Mobile Number formatting: digits only
    mobileInput.addEventListener('input', function (e) {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
    });

    // 6-Digit OTP Box Logic: Auto Focus Next & Backspace Navigation
    otpFields.forEach((field, index) => {
        field.addEventListener('input', function (e) {
            this.value = this.value.replace(/[^0-9]/g, '');

            if (this.value.length === 1) {
                if (index < otpFields.length - 1) {
                    otpFields[index + 1].focus();
                }
            }
            updateFullOtpValue();
        });

        field.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && this.value === '' && index > 0) {
                otpFields[index - 1].focus();
            }
        });

        // Support pasting complete 6-digit OTP
        field.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasteData = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            if (pasteData) {
                pasteData.split('').forEach((char, i) => {
                    if (otpFields[i]) {
                        otpFields[i].value = char;
                    }
                });
                if (pasteData.length > 0) {
                    const targetIndex = Math.min(pasteData.length, otpFields.length - 1);
                    otpFields[targetIndex].focus();
                }
                updateFullOtpValue();
            }
        });
    });

    function updateFullOtpValue() {
        let combined = '';
        otpFields.forEach(field => {
            combined += field.value;
        });
        if (fullOtpInput) fullOtpInput.value = combined;
    }

    // Handle Change Mobile Button click
    if (backToMobileBtn) {
        backToMobileBtn.addEventListener('click', function () {
            if (otpStep) otpStep.classList.add('d-none');
            if (mobileStep) mobileStep.classList.remove('d-none');
            if (mobileInput) mobileInput.focus();
            clearInterval(countdownTimer);
        });
    }

    // Front-end step switcher logic
    if (mobileForm) {
        mobileForm.addEventListener('submit', function (e) {
            if (mobileInput.value.length === 10) {
                if (otpHiddenMobile) otpHiddenMobile.value = mobileInput.value;
                if (displayMobileNum) displayMobileNum.textContent = '+91 ' + mobileInput.value;
                
                if (mobileStep) mobileStep.classList.add('d-none');
                if (otpStep) otpStep.classList.remove('d-none');
                if (otpFields[0]) otpFields[0].focus();
                
                startResendTimer(30);
            }
        });
    }

    // Handle Resend OTP Click
    if (resendOtpBtn) {
        resendOtpBtn.addEventListener('click', function (e) {
            e.preventDefault();

            if (resendOtpBtn.disabled) return;

            const mobileVal = (mobileInput && mobileInput.value) ? mobileInput.value : (otpHiddenMobile ? otpHiddenMobile.value : '');

            if (!mobileVal || mobileVal.length !== 10) {
                alert('Please enter a valid 10-digit mobile number.');
                return;
            }

            resendOtpBtn.disabled = true;
            resendOtpBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Sending...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                              document.querySelector('input[name="_token"]')?.value;

            fetch('/login/otp/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ mobile: mobileVal })
            })
            .then(response => response.json())
            .then(data => {
                let alertContainer = document.getElementById('otp-alert-container');
                if (!alertContainer) {
                    alertContainer = document.createElement('div');
                    alertContainer.id = 'otp-alert-container';
                    const parent = otpStep || document.querySelector('.login-form-wrapper');
                    if (parent) parent.prepend(alertContainer);
                }

                if (data.success) {
                    alertContainer.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show rounded-3 fs-7 mb-4" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> ${data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;

                    // Clear current OTP inputs and focus box 1
                    otpFields.forEach(field => field.value = '');
                    if (fullOtpInput) fullOtpInput.value = '';
                    if (otpFields[0]) otpFields[0].focus();

                    // Restart 30s countdown timer
                    startResendTimer(30);
                } else {
                    alertContainer.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 fs-7 mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> ${data.message || 'Failed to resend OTP.'}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;

                    resendOtpBtn.disabled = false;
                    resendOtpBtn.innerHTML = 'Resend OTP';
                }
            })
            .catch(err => {
                console.error('Error resending OTP:', err);
                if (mobileForm) {
                    mobileForm.submit();
                } else {
                    resendOtpBtn.disabled = false;
                    resendOtpBtn.innerHTML = 'Resend OTP';
                }
            });
        });
    }

    function startResendTimer(seconds) {
        clearInterval(countdownTimer);
        let timeLeft = seconds;
        if (resendOtpBtn) resendOtpBtn.disabled = true;
        if (resendCounter) resendCounter.textContent = timeLeft;

        countdownTimer = setInterval(function () {
            timeLeft--;
            if (resendCounter) {
                resendCounter.textContent = timeLeft;
            }
            if (timeLeft <= 0) {
                clearInterval(countdownTimer);
                if (resendOtpBtn) {
                    resendOtpBtn.disabled = false;
                    resendOtpBtn.innerHTML = 'Resend OTP';
                }
            }
        }, 1000);
    }

    // Pre-fill OTP fields if old OTP exists
    if (fullOtpInput && fullOtpInput.value) {
        const digits = fullOtpInput.value.split('');
        digits.forEach((digit, i) => {
            if (otpFields[i]) otpFields[i].value = digit;
        });
    }
}

/**
 * Dynamic State & City Dropdown handler using jQuery
 */
function initStateCityDropdown() {
    const $stateSelect = $('#state');
    const $citySelect = $('#city');

    if (!$stateSelect.length || !$citySelect.length) {
        return;
    }

    const getCitiesUrl = $stateSelect.data('cities-url') || $('#get_cities_url').val();

    function loadCities(stateName, stateId, preselectCity) {
        if (!stateName && !stateId) {
            $citySelect.html('<option value="">Select City</option>');
            return;
        }

        $citySelect.html('<option value="">Loading cities...</option>');

        let params = {};
        if (stateId) {
            params.state_id = stateId;
        } else {
            params.state_name = stateName;
        }

        $.ajax({
            url: getCitiesUrl,
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(cities) {
                let options = '<option value="">Select City</option>';
                $.each(cities, function(index, city) {
                    const isSelected = (preselectCity && preselectCity === city.name) ? 'selected' : '';
                    options += `<option value="${city.name}" ${isSelected}>${city.name}</option>`;
                });
                $citySelect.html(options);
            },
            error: function(xhr, status, error) {
                console.error('Error loading cities:', error);
                $citySelect.html('<option value="">Select City</option>');
            }
        });
    }

    $stateSelect.off('change.stateCity').on('change.stateCity', function() {
        const $selectedOption = $(this).find('option:selected');
        const stateName = $(this).val();
        const stateId = $selectedOption.data('id');
        loadCities(stateName, stateId, '');
    });

    if ($stateSelect.val()) {
        const $selectedOption = $stateSelect.find('option:selected');
        const stateName = $stateSelect.val();
        const stateId = $selectedOption.data('id');
        const initialCity = $citySelect.data('selected') || '';
        loadCities(stateName, stateId, initialCity);
    }
}

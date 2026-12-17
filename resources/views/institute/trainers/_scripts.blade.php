<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('profile_preview');
                if (preview && e.target && typeof e.target.result === 'string') {
                    preview.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.getElementById('name')?.addEventListener('input', function () {
        const slugInput = document.getElementById('slug');
        if (slugInput && !slugInput.dataset.manuallyEdited) {
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    });

    document.getElementById('slug')?.addEventListener('input', function () {
        this.dataset.manuallyEdited = this.value.trim() !== '' ? 'true' : '';
    });

    function syncTrainerLoginFields() {
        const toggle = document.getElementById('enable_login');
        const credentialsBox = document.getElementById('login_credentials_fields');
        const emailInput = document.getElementById('email');
        const mobileInput = document.getElementById('mobile');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');

        if (!toggle || !credentialsBox) {
            return;
        }

        const isEnabled = toggle.checked;
        const hasLinkedUser = toggle.dataset.hasLinkedUser === '1';

        credentialsBox.classList.toggle('d-none', !isEnabled);

        document.querySelectorAll('.login-required-star').forEach(function (el) {
            el.classList.toggle('d-none', !isEnabled);
        });

        if (emailInput) {
            emailInput.required = isEnabled;
        }

        if (mobileInput) {
            mobileInput.required = isEnabled;
        }

        const passwordRequired = isEnabled && !hasLinkedUser;
        if (passwordInput) {
            passwordInput.required = passwordRequired;
        }
        if (confirmInput) {
            confirmInput.required = passwordRequired;
        }
    }

    const loginToggle = document.getElementById('enable_login');
    if (loginToggle) {
        loginToggle.addEventListener('change', syncTrainerLoginFields);
        loginToggle.closest('form')?.addEventListener('reset', function () {
            setTimeout(syncTrainerLoginFields, 0);
        });
        syncTrainerLoginFields();
    }
</script>

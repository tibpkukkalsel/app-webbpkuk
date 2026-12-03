/* =========================================================
   CUSTOM DEDICATED LOGIN JS - BALATKOP-UK PROV. KALSEL
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    // --- 1. STACKED INPUT ROW FOCUS & EMAIL VALIDATION BADGE ---
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const emailRow = document.getElementById('emailFieldRow');
    const passwordRow = document.getElementById('passwordFieldRow');
    const emailValidBadge = document.getElementById('emailValidBadge');

    function syncEmailValidState() {
        if (!emailInput || !emailValidBadge) return;
        const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim());
        emailValidBadge.classList.toggle('is-valid', isValid);
    }

    if (emailRow && emailInput) {
        emailRow.addEventListener('click', () => emailInput.focus());
        emailInput.addEventListener('focus', () => emailRow.classList.add('is-focused'));
        emailInput.addEventListener('blur', () => emailRow.classList.remove('is-focused'));
        emailInput.addEventListener('input', syncEmailValidState);
        syncEmailValidState();
    }

    if (passwordRow && passwordInput) {
        passwordRow.addEventListener('click', function (e) {
            if (!e.target.closest('#togglePasswordBtn')) {
                passwordInput.focus();
            }
        });
        passwordInput.addEventListener('focus', () => passwordRow.classList.add('is-focused'));
        passwordInput.addEventListener('blur', () => passwordRow.classList.remove('is-focused'));
    }

    // --- 2. PASSWORD SHOW / HIDE TOGGLE ---
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            togglePasswordIcon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    }

    // --- 3. CAPTCHA AUTO-FOCUS & 6-DIGIT PIN LOGIC ---
    const boxes = document.querySelectorAll('.captcha-pin-box');
    const loginForm = document.getElementById('adminLoginForm');

    if (boxes.length > 0) {
        boxes.forEach((box, index) => {
            box.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace') {
                    if (box.value === '' && index > 0) {
                        boxes[index - 1].focus();
                        boxes[index - 1].value = '';
                    } else {
                        box.value = '';
                    }
                    updateHiddenCaptchaValue();
                    e.preventDefault();
                }
            });

            box.addEventListener('input', function () {
                const val = box.value.replace(/[^0-9]/g, '');
                box.value = val.slice(0, 1);

                if (box.value !== '' && index < boxes.length - 1) {
                    boxes[index + 1].focus();
                }
                updateHiddenCaptchaValue();
            });

            box.addEventListener('paste', function (e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                if (pasted.length > 0) {
                    for (let i = 0; i < boxes.length; i++) {
                        if (pasted[i]) {
                            boxes[i].value = pasted[i];
                        }
                    }
                    const nextFocus = Math.min(pasted.length, boxes.length - 1);
                    boxes[nextFocus].focus();
                    updateHiddenCaptchaValue();
                }
            });
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', function () {
            updateHiddenCaptchaValue();
        });
    }
});

function refreshCaptchaImage() {
    const img = document.getElementById('captcha-img-element');
    if (img) {
        const baseSrc = img.src.split('?')[0];
        img.src = baseSrc + '?v=' + new Date().getTime();
    }
    document.querySelectorAll('.captcha-pin-box').forEach(box => box.value = '');
    updateHiddenCaptchaValue();
    const firstBox = document.querySelector('.captcha-pin-box[data-index="0"]');
    if (firstBox) firstBox.focus();
}

function updateHiddenCaptchaValue() {
    const boxes = document.querySelectorAll('.captcha-pin-box');
    let val = '';
    boxes.forEach(box => val += box.value.trim());
    const hiddenVal = document.getElementById('captcha-hidden-val');
    if (hiddenVal) {
        hiddenVal.value = val;
    }
}

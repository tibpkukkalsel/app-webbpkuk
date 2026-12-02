/* =========================================================
   CUSTOM DEDICATED LOGIN JS - BALATKOP KALSEL
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    // --- 1. HERO BACKGROUND SLIDER ANIMATION ---
    const slides = document.querySelectorAll('.login-hero-slide');
    const dots = document.querySelectorAll('.slide-dots-wrap .slide-dot');

    if (slides.length > 1) {
        let currentIndex = 0;
        const totalSlides = slides.length;
        const duration = 6500; // 6.5 seconds per slide

        setInterval(() => {
            const prevIndex = currentIndex;
            currentIndex = (currentIndex + 1) % totalSlides;

            slides[prevIndex].classList.remove('active');
            slides[prevIndex].classList.add('exiting');

            slides[currentIndex].classList.remove('exiting');
            slides[currentIndex].classList.add('active');

            // Update dots
            if (dots.length > 0) {
                dots.forEach((dot, idx) => {
                    if (idx === currentIndex) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }

            setTimeout(() => {
                slides[prevIndex].classList.remove('exiting');
            }, 1800);
        }, duration);
    }

    // --- 2. PASSWORD SHOW / HIDE TOGGLE ---
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            togglePasswordIcon.className = isPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        });
    }

    // --- 3. CAPTCHA AUTO-FOCUS & PIN LOGIC ---
    const boxes = document.querySelectorAll('.captcha-pin-box');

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

            box.addEventListener('input', function (e) {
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
});

function refreshCaptchaImage() {
    const img = document.getElementById('captcha-img-element');
    if (img) {
        // preserve base route URL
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

document.addEventListener('DOMContentLoaded', function () {
    var navToggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.nav');
    if (navToggle && nav) {
        navToggle.addEventListener('click', function () {
            nav.classList.toggle('open');
        });
    }

    var slider = document.querySelector('.slider');
    if (slider) {
        var slides = slider.querySelectorAll('.slide');
        var prev = slider.querySelector('.slider-prev');
        var next = slider.querySelector('.slider-next');
        var dotsWrap = slider.querySelector('.slider-dots');
        var current = 0;
        var timer = null;

        function renderDots() {
            if (!dotsWrap) return;
            dotsWrap.innerHTML = '';
            for (var i = 0; i < slides.length; i++) {
                var dot = document.createElement('span');
                dot.className = 'slider-dot' + (i === current ? ' active' : '');
                dotsWrap.appendChild(dot);
            }
        }

        function showSlide(index) {
            if (!slides.length) return;
            slides[current].classList.remove('active');
            current = (index + slides.length) % slides.length;
            slides[current].classList.add('active');
            renderDots();
        }

        function startTimer() {
            timer = setInterval(function () {
                showSlide(current + 1);
            }, 3000);
        }

        function restartTimer() {
            if (timer) clearInterval(timer);
            startTimer();
        }

        if (next) {
            next.addEventListener('click', function () {
                showSlide(current + 1);
                restartTimer();
            });
        }
        if (prev) {
            prev.addEventListener('click', function () {
                showSlide(current - 1);
                restartTimer();
            });
        }
        renderDots();
        startTimer();
    }

    var toast = document.querySelector('[data-toast]');
    if (toast) {
        setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
        }, 3500);
    }
});

// Banner Trang chủ: tự chạy, kéo bằng chuột hoặc vuốt để đổi ảnh, chạy vòng liên tục
(function () {
    var box = document.getElementById('hero-slider');
    if (!box) return;

    var DELAY = 4000;
    var track = box.querySelector('.hero-track');
    var slides = Array.prototype.slice.call(track.children);
    var dots = box.querySelectorAll('.hero-dots button');
    var total = slides.length;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var index = 1; // vị trí trong dải ảnh, tính cả ảnh nối ở hai đầu
    var timer = null;
    var drag = null;

    // Thêm bản sao ảnh cuối và ảnh đầu để chuyển vòng không bị giật
    [slides[0], slides[total - 1]].forEach(function (slide, i) {
        var clone = slide.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        track.insertBefore(clone, i === 0 ? null : slides[0]);
    });

    function place(offset, animate) {
        track.style.transition = animate && !reduceMotion ? '' : 'none';
        track.style.transform = 'translate3d(calc(' + -index * 100 + '% + ' + (offset || 0) + 'px), 0, 0)';
    }

    // Đang ở ảnh sao thì nhảy về ảnh thật tương ứng trước khi đi tiếp
    function normalize(offset) {
        if (index < 1) index += total;
        else if (index > total) index -= total;
        place(offset, false);
        track.getBoundingClientRect();
    }

    function go(step) {
        normalize(drag ? drag.dx : 0);
        index += step;
        place(0, true);
        var active = (index - 1 + total) % total;
        dots.forEach(function (dot, i) {
            if (i === active) dot.setAttribute('aria-current', 'true');
            else dot.removeAttribute('aria-current');
        });
        start();
    }

    function stop() {
        clearTimeout(timer);
    }

    function start() {
        stop();
        if (reduceMotion || document.hidden) return;
        timer = setTimeout(function () {
            go(1);
        }, DELAY);
    }

    box.querySelector('.hero-arrow-prev').addEventListener('click', function () {
        go(-1);
    });
    box.querySelector('.hero-arrow-next').addEventListener('click', function () {
        go(1);
    });
    dots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
            normalize(0);
            go(i + 1 - index);
        });
    });

    track.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        stop();
        normalize(0);
        drag = { id: e.pointerId, x: e.clientX, dx: 0 };
        track.setPointerCapture(e.pointerId);
        box.classList.add('is-dragging');
    });
    track.addEventListener('pointermove', function (e) {
        if (!drag || e.pointerId !== drag.id) return;
        drag.dx = e.clientX - drag.x;
        place(drag.dx, false);
    });

    function release(e) {
        if (!drag || e.pointerId !== drag.id) return;
        var limit = Math.min(80, box.clientWidth * 0.15);
        var step = drag.dx <= -limit ? 1 : drag.dx >= limit ? -1 : 0;
        box.classList.remove('is-dragging');
        go(step);
        drag = null;
    }
    track.addEventListener('pointerup', release);
    track.addEventListener('pointercancel', release);

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) stop();
        else start();
    });

    place(0, false);
    start();
})();

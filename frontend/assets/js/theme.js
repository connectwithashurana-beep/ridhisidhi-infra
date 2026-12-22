document.querySelectorAll('.rs-burger, .rs-drop > button').forEach(function (button) {
    button.addEventListener('click', function () {
        const target = button.classList.contains('rs-burger') ? document.getElementById('rsNav') : button.parentElement;
        button.setAttribute('aria-expanded', target.classList.toggle('is-open'));
    });
});
document.addEventListener('click', function (event) {
    document.querySelectorAll('.rs-drop.is-open').forEach(function (drop) {
        if (drop.contains(event.target)) return;
        drop.classList.remove('is-open');
        drop.querySelector('button').setAttribute('aria-expanded', 'false');
    });
});

if (document.querySelectorAll('.rs-hero-slides .swiper-slide').length > 1) {
    new Swiper('.rs-hero-slides', {
        effect: 'fade',
        loop: true,
        speed: 900,
        autoplay: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { delay: 4000, disableOnInteraction: false }
    });
}

// Property sliders on home: move by themselves, arrows work, the orange line shows time left before the next move
document.querySelectorAll('.rs-trend').forEach(function (box) {
    const line = box.querySelector('.rs-trend-time span');
    new Swiper(box.querySelector('.rs-trend-slider'), {
        spaceBetween: 24,
        rewind: true,
        keyboard: { enabled: true, onlyInViewport: true },
        autoplay: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { delay: 4000, disableOnInteraction: false, pauseOnMouseEnter: true },
        navigation: { prevEl: box.querySelector('.rs-trend-prev'), nextEl: box.querySelector('.rs-trend-next') },
        breakpoints: { 0: { slidesPerView: 1 }, 641: { slidesPerView: 2 }, 992: { slidesPerView: 3 } },
        on: { autoplayTimeLeft: function (s, time, progress) { line.style.width = (1 - progress) * 100 + '%'; } }
    });
});

const photoSlider = document.querySelector('.rs-photo-slider');
if (photoSlider && photoSlider.querySelectorAll('.swiper-slide').length > 1) {
    const thumbs = document.querySelectorAll('.rs-photo-thumbs button');
    const mark = function (slider) {
        thumbs.forEach(function (thumb, i) { thumb.classList.toggle('is-on', i === slider.activeIndex); });
    };
    const slider = new Swiper(photoSlider, {
        spaceBetween: 10,
        keyboard: { enabled: true },
        navigation: { prevEl: '.rs-photo-prev', nextEl: '.rs-photo-next' },
        pagination: { el: '.rs-photo-count', type: 'fraction' },
        on: { init: mark, slideChange: mark }
    });
    thumbs.forEach(function (thumb, i) { thumb.addEventListener('click', function () { slider.slideTo(i); }); });
}

function monthlyEmi(principal, yearlyRate, years) {
    const months = years * 12;
    const rate = yearlyRate / 1200;
    return rate === 0 ? principal / months : principal * rate / (1 - Math.pow(1 + rate, -months));
}

const emiForm = document.getElementById('rsEmi');
if (emiForm) {
    const showEmi = function () {
        const value = name => Number(emiForm.elements[name].value);
        const valid = emiForm.checkValidity() && value('amount') >= value('down');
        emiForm.querySelector('output').textContent = valid
            ? '₹' + Math.round(monthlyEmi(value('amount') - value('down'), value('rate'), value('years'))).toLocaleString('en-IN')
            : '—';
    };
    emiForm.addEventListener('input', showEmi);
    emiForm.addEventListener('reset', () => setTimeout(showEmi));
    showEmi();
}

const addForm = document.getElementById('rsAdd');
if (addForm) {
    const photos = addForm.elements['photos[]'];
    photos.addEventListener('change', function () {
        const files = Array.from(photos.files);
        photos.setCustomValidity(
            files.length > 10 ? 'Please choose up to 10 photos.'
                : files.some(file => file.size > 5 * 1024 * 1024) ? 'Each photo must be 5 MB or smaller.' : '');
        photos.reportValidity();
        addForm.querySelector('.rs-previews').replaceChildren(...files.slice(0, 10).map(function (file) {
            const image = new Image();
            image.src = URL.createObjectURL(file);
            image.alt = file.name;
            return image;
        }));
    });
    addForm.addEventListener('submit', function () {
        const button = addForm.querySelector('button[type=submit]');
        button.disabled = true;
        button.textContent = 'Uploading...';
    });
    // Back button restores the page with the button still disabled
    addEventListener('pageshow', function () {
        const button = addForm.querySelector('button[type=submit]');
        button.disabled = false;
        button.textContent = 'Add Property';
    });
}

document.addEventListener('click', async function (event) {
    const button = event.target.closest('[data-favourite]');
    if (!button) return;
    const data = new FormData();
    data.append('action', 'favourite');
    data.append('id', button.dataset.favourite);
    const response = await fetch(button.dataset.url + 'auth/account.php', { method: 'POST', body: data });
    if (response.status === 401) return location.assign(button.dataset.url + 'login');
    if (!response.ok) return;
    const saved = (await response.json()).saved;
    button.setAttribute('aria-pressed', saved);
    button.querySelector('i').className = 'fa-' + (saved ? 'solid' : 'regular') + ' fa-heart';
});
document.addEventListener('submit', function (event) {
    const text = event.target.dataset.confirm;
    if (text && !confirm(text)) event.preventDefault();
});

document.querySelectorAll('.rs-help-tabs').forEach(function (list) {
    const tabs = Array.from(list.children);
    const open = function (chosen) {
        tabs.forEach(function (tab) {
            tab.setAttribute('aria-selected', tab === chosen);
            tab.tabIndex = tab === chosen ? 0 : -1;
            document.getElementById(tab.getAttribute('aria-controls')).hidden = tab !== chosen;
        });
    };
    tabs.forEach(function (tab, i) {
        tab.addEventListener('click', function () { open(tab); });
        tab.addEventListener('keydown', function (event) {
            const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
            if (!step) return;
            const next = tabs[(i + step + tabs.length) % tabs.length];
            open(next);
            next.focus();
        });
    });
});

const topButton = document.querySelector('.rs-top');
if (topButton) {
    const ring = topButton.querySelector('circle');
    const update = function () {
        const length = document.documentElement.scrollHeight - innerHeight;
        ring.style.strokeDashoffset = 100 - (length > 0 ? Math.min(scrollY / length, 1) * 100 : 0);
        topButton.classList.toggle('is-on', scrollY > 150);
    };
    addEventListener('scroll', update, { passive: true });
    addEventListener('resize', update);
    topButton.addEventListener('click', function () {
        scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    });
    update();
}


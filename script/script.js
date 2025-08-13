// hamburger menu
document.addEventListener('DOMContentLoaded', function () {
    const hamburger = document.getElementById('hamburger');
    const navigation = document.querySelector('.navigation');
    const navItems = document.querySelectorAll('.navigation_item-right .navigation_item');

    hamburger.addEventListener('click', function () {
        navigation.classList.toggle('open');
    });

    // Close nav menu on item click (for mobile)
    navItems.forEach(function (item) {
        item.addEventListener('click', function () {
            if (window.innerWidth <= 970) {
                navigation.classList.remove('open');
            }
        });
    });

    // Scroll to section on nav click
    document.querySelectorAll('.navigation_item[href="#registration"], .navigation_item[href="#announcement"]').forEach(function (item) {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').replace('#', '');
            const section = document.getElementById(targetId);
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            if (window.innerWidth <= 970) {
                navigation.classList.remove('open');
            }
        });
    });
});

// smooth scroll to section
function smoothScrollTo(element, duration) {
    const targetPosition = element.getBoundingClientRect().top + window.pageYOffset;
    const startPosition = window.pageYOffset;
    const distance = targetPosition - startPosition;
    let startTime = null;

    function animation(currentTime) {
        if (startTime === null) startTime = currentTime;
        const timeElapsed = currentTime - startTime;
        const run = ease(timeElapsed, startPosition, distance, duration);
        window.scrollTo(0, run);
        if (timeElapsed < duration) requestAnimationFrame(animation);
    }

    function ease(t, b, c, d) {
        t /= d / 2;
        if (t < 1) return c / 2 * t * t + b;
        t--;
        return -c / 2 * (t * (t - 2) - 1) + b;
    }

    requestAnimationFrame(animation);
}

const headerButton = document.querySelector('.header_button');
const aboutSection = document.querySelector('.about');

if (headerButton && aboutSection) {
    headerButton.addEventListener('click', function () {
        smoothScrollTo(aboutSection, 400);
    });
}

// ✅ FIXED: redirect to internal form.php (bukan Google Form lagi)
function redirectToRegistration() {
    window.location.href = 'form.php';
}

function redirectToData() {
    window.location.href = 'tampil_data.php';
}

// Optional: redirect to pengumuman lokal
function redirectToAnnouncement() {
    window.location.href = 'pengumuman.php';
}

// redirect WhatsApp
function redirectToWhatsApp() {
    window.location.href = 'https://wa.me/62895640966000';
}

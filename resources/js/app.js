import './bootstrap';
import * as bootstrap from 'bootstrap';

// Mengambil semua elemen navbar
const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
const navbarBrand = document.querySelector('.navbar-brand');

// Mengambil semua section
const sections = document.querySelectorAll('section[id]');

// Fungsi mengubah menu aktif
function setActiveLink(id) {
    navLinks.forEach(link => {
        link.classList.toggle(
            'active',
            link.getAttribute('href') === `#${id}`
        );
    });
}

// Klik logo SQLearn
navbarBrand.addEventListener('click', function () {
    setActiveLink('beranda');
});

// Klik menu navbar
navLinks.forEach(link => {
    link.addEventListener('click', function () {
        const targetId = this.getAttribute('href').substring(1);
        setActiveLink(targetId);
    });
});

// Mendeteksi section yang sedang terlihat
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            setActiveLink(entry.target.id);
        }
    });
}, {
    root: null,
    threshold: 0,
    rootMargin: '-20% 0px -60% 0px'
});

// Mengamati setiap section
sections.forEach(section => {
    observer.observe(section);
});

// Ikon password login
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');

        togglePassword.setAttribute(
            'aria-label',
            isPassword ? 'Hide password' : 'Show password'
        );
    });
});

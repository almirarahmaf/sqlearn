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

// Ikon password login dan register
document.addEventListener('DOMContentLoaded', function () {

    // Password utama
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    // Confirm password
    const confirmPasswordInput = document.getElementById('password_confirmation');
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmEyeIcon = document.getElementById('confirmEyeIcon');


    // Fungsi toggle password
    function setupPasswordToggle(input, button, icon) {

        if (!input || !button || !icon) return;

        button.addEventListener('click', function () {

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');

            button.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

        });
    }


    // Aktifkan kedua tombol mata
    setupPasswordToggle(passwordInput, togglePassword, eyeIcon);

    setupPasswordToggle(
        confirmPasswordInput,
        toggleConfirmPassword,
        confirmEyeIcon
    );

});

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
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

 // Ikon password login, register, dan edit profile
document.addEventListener('DOMContentLoaded', function () {

    // Password saat ini (Edit Profile)
    const currentPasswordInput = document.getElementById('current_password');
    const toggleCurrentPassword = document.getElementById('toggleCurrentPassword');
    const currentEyeIcon = document.getElementById('currentEyeIcon');

    // Password utama (Login/Register/Edit Profile)
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    // Confirm password (Register/Edit Profile)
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


    // Aktifkan tombol mata
    setupPasswordToggle(
        currentPasswordInput,
        toggleCurrentPassword,
        currentEyeIcon
    );

    setupPasswordToggle(passwordInput, togglePassword, eyeIcon);

    setupPasswordToggle(
        confirmPasswordInput,
        toggleConfirmPassword,
        confirmEyeIcon
    );

});

// Memilih avatar di halaman edit profile
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen yang dibutuhkan
    const avatarPreview = document.getElementById('selected-avatar');
    const avatarIdInput = document.getElementById('avatar_id');
    const confirmButton = document.getElementById('confirm-avatar');

    const avatarOptions = document.querySelectorAll(
        'input[name="selected_avatar"]'
    );

    // Tombol Pilih Avatar
    confirmButton.addEventListener('click', function () {

        // Mencari avatar yang dipilih
        const selectedAvatar = document.querySelector(
            'input[name="selected_avatar"]:checked'
        );

        // Jika belum memilih avatar
        if (!selectedAvatar) {
            alert('Silakan pilih avatar terlebih dahulu.');
            return;
        }

        // Mengubah gambar preview
        avatarPreview.src = selectedAvatar.dataset.image;
        avatarPreview.alt = selectedAvatar.dataset.name;

        // Mengubah ID avatar yang akan dikirim ke server
        avatarIdInput.value = selectedAvatar.value;

        // Menutup modal Bootstrap
        const modalElement = document.getElementById('avatarModal');
        const modalInstance = bootstrap.Modal.getInstance(modalElement);

        modalInstance.hide();
    });

});

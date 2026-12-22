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
if (navbarBrand) {
    navbarBrand.addEventListener('click', function () {
        setActiveLink('beranda');
    });
}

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

// Fungsi toggle password
function setupPasswordToggle(inputId, buttonId, iconId) {

    const input = document.getElementById(inputId);
    const button = document.getElementById(buttonId);
    const icon = document.getElementById(iconId);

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


// Aktifkan ikon password
document.addEventListener('DOMContentLoaded', function () {

    // Login, Register, dan Edit Profile
    setupPasswordToggle('password', 'togglePassword', 'eyeIcon');

    setupPasswordToggle(
        'password_confirmation',
        'toggleConfirmPassword',
        'confirmEyeIcon'
    );

    setupPasswordToggle(
        'current_password',
        'toggleCurrentPassword',
        'currentEyeIcon'
    );

    // Reset Password
    setupPasswordToggle('password', 'toggleResetPassword', 'resetPasswordEyeIcon');

    setupPasswordToggle(
        'password_confirmation',
        'toggleConfirmResetPassword',
        'confirmResetPasswordEyeIcon'
    );

    setupPasswordToggle(
        'password',
        'toggleStudentPassword',
        'studentPasswordEyeIcon'
    );

    setupPasswordToggle(
        'password_confirmation',
        'toggleStudentConfirmPassword',
        'studentConfirmEyeIcon'
    );

});

// Ikon password halaman Reset Password
document.addEventListener('DOMContentLoaded', function () {

    const resetPasswordInput = document.getElementById('password');
    const toggleResetPassword = document.getElementById('toggleResetPassword');
    const resetPasswordEyeIcon = document.getElementById('resetPasswordEyeIcon');

    const confirmResetPasswordInput = document.getElementById('password_confirmation');
    const toggleConfirmResetPassword = document.getElementById('toggleConfirmResetPassword');
    const confirmResetPasswordEyeIcon = document.getElementById('confirmResetPasswordEyeIcon');

    setupPasswordToggle(
        resetPasswordInput,
        toggleResetPassword,
        resetPasswordEyeIcon
    );

    setupPasswordToggle(
        confirmResetPasswordInput,
        toggleConfirmResetPassword,
        confirmResetPasswordEyeIcon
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

// Guru Sidebar Toggle
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const guruSidebar = document.getElementById('guruSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && guruSidebar && sidebarOverlay) {

        sidebarToggle.addEventListener('click', function () {
            guruSidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');

            const isOpen = guruSidebar.classList.contains('show');
            sidebarToggle.setAttribute('aria-expanded', isOpen);
        });

        sidebarOverlay.addEventListener('click', function () {
            guruSidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            sidebarToggle.setAttribute('aria-expanded', 'false');
        });
    }
});

// Preview gambar pada halaman Tambah dan Edit Avatar
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('image');
    const previewImage = document.getElementById('previewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    if (!imageInput || !previewImage || !previewPlaceholder) return;

    let previewUrl = null;

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;
            previewImage.style.display = 'block';
            previewPlaceholder.style.display = 'none';
        } else {
            previewImage.style.display = 'none';
            previewImage.removeAttribute('src');
            previewPlaceholder.style.display = 'block';
        }
    });
});


// Preview gambar pada halaman Tambah dan Edit Badge
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('image');
    const previewImage = document.getElementById('previewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    if (!imageInput || !previewImage || !previewPlaceholder) return;

    let previewUrl = null;

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;
            previewImage.style.display = 'block';
            previewPlaceholder.style.display = 'none';
        } else {
            previewImage.style.display = 'none';
            previewImage.removeAttribute('src');
            previewPlaceholder.style.display = 'block';
        }
    });
});

// Preview gambar pada halaman Tambah Course
document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('thumbnail');
    const previewImage = document.getElementById('previewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    if (!imageInput || !previewImage || !previewPlaceholder) return;

    let previewUrl = null;

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;
            previewImage.style.display = 'block';
            previewPlaceholder.style.display = 'none';
        } else {
            previewImage.style.display = 'none';
            previewImage.removeAttribute('src');
            previewPlaceholder.style.display = 'block';
        }
    });
});
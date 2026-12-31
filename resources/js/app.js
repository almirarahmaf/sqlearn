import './bootstrap';
import * as bootstrap from 'bootstrap';


// Mengambil navbar khusus landing page
const landingNavbar = document.querySelector('.landing-navbar');

// JavaScript hanya berjalan di landing page
if (landingNavbar) {

    // Mengambil elemen navbar
    const navLinks = landingNavbar.querySelectorAll('.nav-link');
    const navbarBrand = landingNavbar.querySelector('.navbar-brand');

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
}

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

// Mengatur tambah dan hapus materi pembelajaran
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('missionContentsWrapper');
    const addButton = document.getElementById('btnAddContent');

    if (!wrapper || !addButton) return;

    function updateContentNumbers() {
        const items = wrapper.querySelectorAll('.mission-content-form-item');

        items.forEach((item, index) => {
            item.querySelector('.content-number').textContent = index + 1;

            item.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(
                    /contents\[\d+\]/g,
                    `contents[${index}]`
                );
            });

            const orderInput = item.querySelector('input[name$="[order]"]');

            if (orderInput) {
                orderInput.value = index + 1;
            }
        });
    }

    addButton.addEventListener('click', function () {
        const index = wrapper.querySelectorAll('.mission-content-form-item').length;

        const template = `
            <div class="mission-content-form-item">

                <div class="mission-form-item-header">
                    <h6>Materi <span class="content-number">${index + 1}</span></h6>

                    <button type="button" class="btn-remove-content">
                        <i class="bi bi-trash"></i>
                        Hapus
                    </button>
                </div>

                <input type="hidden" name="contents[${index}][order]" value="${index + 1}">

                <div class="mb-3">
                    <label class="form-label">
                        Judul Materi <span class="mission-required">*</span>
                    </label>
                    <input type="text"
                        name="contents[${index}][title]"
                        class="form-control"
                        placeholder="Contoh: Pengenalan Perintah INSERT"
                        required>

                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Isi Materi <span class="mission-required">*</span>
                    </label>
                    <textarea
                        name="contents[${index}][content]"
                        class="form-control"
                        rows="5"
                        placeholder="Tuliskan materi pembelajaran..."
                        required></textarea>

                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

                <div>
                    <label class="form-label">URL Video (Opsional)</label>
                    <input type="url"
                        name="contents[${index}][video_url]"
                        class="form-control"
                        placeholder="https://www.youtube.com/...">
                </div>

            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', template);
        updateContentNumbers();
    });

    wrapper.addEventListener('click', function (event) {
        const button = event.target.closest('.btn-remove-content');

        if (!button) return;

        const items = wrapper.querySelectorAll('.mission-content-form-item');

        if (items.length <= 1) {
            alert('Minimal harus ada satu materi.');
            return;
        }

        button.closest('.mission-content-form-item').remove();
        updateContentNumbers();
    });

    updateContentNumbers();
});

// Mengatur tambah dan hapus query SQL
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('missionQueriesWrapper');
    const addButton = document.getElementById('btnAddQuery');

    if (!wrapper || !addButton) return;

    function updateQueryNumbers() {
        const items = wrapper.querySelectorAll('.mission-query-form-item');

        items.forEach((item, index) => {
            item.querySelector('.query-number').textContent = index + 1;

            item.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(
                    /queries\[\d+\]/g,
                    `queries[${index}]`
                );
            });

            const orderInput = item.querySelector('input[name$="[order]"]');

            if (orderInput) {
                orderInput.value = index + 1;
            }

            const checkbox = item.querySelector('input[type="checkbox"]');
            const label = item.querySelector('.form-check-label');

            checkbox.id = `queryEditable${index}`;
            label.htmlFor = `queryEditable${index}`;
        });
    }

    addButton.addEventListener('click', function () {
        const index = wrapper.querySelectorAll('.mission-query-form-item').length;

        const template = `
            <div class="mission-query-form-item">

                <div class="mission-form-item-header">
                    <h6>Query <span class="query-number">${index + 1}</span></h6>

                    <button type="button" class="btn-remove-query">
                        <i class="bi bi-trash"></i>
                        Hapus
                    </button>
                </div>

                <input type="hidden" name="queries[${index}][order]" value="${index + 1}">

                <div class="mb-3">
                    <label class="form-label">Judul Query</label>
                    <input type="text"
                        name="queries[${index}][title]"
                        class="form-control"
                        placeholder="Contoh: Query INSERT INTO">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea
                        name="queries[${index}][description]"
                        class="form-control"
                        rows="2"
                        placeholder="Jelaskan fungsi query ini..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Query SQL <span class="text-danger">*</span>
                    </label>
                    <textarea
                        name="queries[${index}][query_content]"
                        class="form-control"
                        rows="5"
                        placeholder="Tuliskan query SQL..."
                        required></textarea>
                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

                <div>
                    <input type="hidden"
                        name="queries[${index}][is_editable]"
                        value="0">

                    <div class="form-check">
                        <input type="checkbox"
                            name="queries[${index}][is_editable]"
                            id="queryEditable${index}"
                            class="form-check-input"
                            value="1"
                            checked>

                        <label class="form-check-label"
                            for="queryEditable${index}">
                            Siswa dapat mengedit query
                        </label>
                    </div>
                </div>

            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', template);
        updateQueryNumbers();
    });

    wrapper.addEventListener('click', function (event) {
        const button = event.target.closest('.btn-remove-query');

        if (!button) return;

        const items = wrapper.querySelectorAll('.mission-query-form-item');

        if (items.length <= 1) {
            alert('Minimal harus ada satu query SQL.');
            return;
        }

        button.closest('.mission-query-form-item').remove();
        updateQueryNumbers();
    });

    updateQueryNumbers();
});

// Mengatur tambah dan hapus tantangan
document.addEventListener('DOMContentLoaded', function () {
    const wrapper = document.getElementById('missionChallengesWrapper');
    const addButton = document.getElementById('btnAddChallenge');

    if (!wrapper || !addButton) return;

    function updateChallengeNumbers() {
        const items = wrapper.querySelectorAll('.mission-challenge-form-item');

        items.forEach((item, index) => {
            item.querySelector('.challenge-number').textContent = index + 1;

            item.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(
                    /challenges\[\d+\]/g,
                    `challenges[${index}]`
                );
            });

            const orderInput = item.querySelector('input[name$="[order]"]');

            if (orderInput) {
                orderInput.value = index + 1;
            }
        });
    }

    addButton.addEventListener('click', function () {
        const index = wrapper.querySelectorAll('.mission-challenge-form-item').length;

        const template = `
            <div class="mission-challenge-form-item">

                <div class="mission-form-item-header">
                    <h6>Tantangan <span class="challenge-number">${index + 1}</span></h6>

                    <button type="button" class="btn-remove-challenge">
                        <i class="bi bi-trash"></i>
                        Hapus
                    </button>
                </div>

                <input type="hidden" name="challenges[${index}][order]" value="${index + 1}">

                <div class="mb-3">
                    <label class="form-label">
                        Judul Tantangan <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                        name="challenges[${index}][title]"
                        class="form-control"
                        placeholder="Contoh: Memahami Perintah INSERT"
                        required>
                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instruksi</label>
                    <textarea name="challenges[${index}][instruction]"
                        class="form-control"
                        rows="2"
                        placeholder="Berikan petunjuk pengerjaan..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Pertanyaan <span class="text-danger">*</span>
                    </label>
                    <textarea name="challenges[${index}][question]"
                        class="form-control"
                        rows="3"
                        placeholder="Tuliskan pertanyaan..."
                        required></textarea>
                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Jenis Pertanyaan <span class="text-danger">*</span>
                    </label>
                    <select name="challenges[${index}][question_type]"
                        class="form-select"
                        required>
                        <option value="text">Text</option>
                        <option value="boolean">Boolean</option>
                        <option value="single_choice">Single Choice</option>
                        <option value="multiple_choice">Multiple Choice</option>
                    </select>
                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilihan Jawaban</label>
                    <textarea name="challenges[${index}][options][]"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan setiap pilihan pada baris baru"></textarea>
                    <small class="form-text">
                        Satu pilihan pada setiap baris.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jawaban Benar</label>
                    <textarea name="challenges[${index}][correct_answer][]"
                        class="form-control"
                        rows="2"
                        placeholder="Masukkan jawaban benar"></textarea>
                    <small class="form-text">
                        Untuk Multiple Choice, masukkan setiap jawaban benar pada baris baru.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pembahasan</label>
                    <textarea name="challenges[${index}][explanation]"
                        class="form-control"
                        rows="3"
                        placeholder="Jelaskan jawaban dari tantangan ini..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Petunjuk (Hint)</label>
                    <textarea name="challenges[${index}][hint_content]"
                        class="form-control"
                        rows="2"
                        placeholder="Berikan petunjuk jika siswa mengalami kesulitan..."></textarea>
                </div>

                <div>
                    <label class="form-label">
                        XP Reward <span class="text-danger">*</span>
                    </label>
                    <input type="number"
                        name="challenges[${index}][xp_reward]"
                        class="form-control"
                        min="0"
                        value="0"
                        required>
                    <small class="mission-required-text">
                        Bagian ini wajib diisi.
                    </small>
                </div>

            </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', template);
        updateChallengeNumbers();
    });

    wrapper.addEventListener('click', function (event) {
        const button = event.target.closest('.btn-remove-challenge');

        if (!button) return;

        const items = wrapper.querySelectorAll('.mission-challenge-form-item');

        if (items.length <= 1) {
            alert('Minimal harus ada satu tantangan.');
            return;
        }

        button.closest('.mission-challenge-form-item').remove();
        updateChallengeNumbers();
    });

    updateChallengeNumbers();
});

// Validasi pilihan jawaban berdasarkan jenis pertanyaan
function validateChallengeOptions() {
    document.querySelectorAll('.mission-challenge-form-item').forEach((item) => {
        const questionType = item.querySelector('.challenge-question-type');
        const options = item.querySelector('.challenge-options');
        const correctAnswer = item.querySelector('.challenge-correct-answer');

        if (!questionType || !options || !correctAnswer) return;

        const type = questionType.value;

        // Bersihkan validasi sebelumnya
        options.setCustomValidity('');
        correctAnswer.setCustomValidity('');

        const optionList = options.value
            .split('\n')
            .map(value => value.trim())
            .filter(value => value !== '');

        const answerList = correctAnswer.value
            .split('\n')
            .map(value => value.trim())
            .filter(value => value !== '');

        // Boolean, Single Choice, dan Multiple Choice
        if (['boolean', 'single_choice', 'multiple_choice'].includes(type)) {
            if (optionList.length < 2) {
                options.setCustomValidity('Masukkan minimal dua pilihan jawaban.');
            }

            if (answerList.length < 1) {
                correctAnswer.setCustomValidity('Masukkan minimal satu jawaban benar.');
            }
        }

        // Single Choice hanya boleh memiliki satu jawaban benar
        if (type === 'single_choice' && answerList.length > 1) {
            correctAnswer.setCustomValidity(
                'Single Choice hanya boleh memiliki satu jawaban benar.'
            );
        }

        // Boolean harus memiliki tepat satu jawaban benar
        if (type === 'boolean' && answerList.length > 1) {
            correctAnswer.setCustomValidity(
                'Boolean hanya boleh memiliki satu jawaban benar.'
            );
        }

        // Jawaban benar harus sesuai dengan pilihan yang tersedia
        if (['boolean', 'single_choice', 'multiple_choice'].includes(type)) {
            const unmatchedAnswers = answerList.filter(answer =>
                !optionList.some(option =>
                    option.toLowerCase() === answer.toLowerCase()
                )
            );

            if (unmatchedAnswers.length > 0) {
                correctAnswer.setCustomValidity(
                    'Jawaban benar harus sesuai dengan pilihan jawaban yang tersedia.'
                );
            }
        }
    });
}

// Periksa validasi ketika jenis pertanyaan atau jawaban berubah
document.addEventListener('input', (event) => {
    if (
        event.target.matches('.challenge-options, .challenge-correct-answer')
    ) {
        validateChallengeOptions();
    }
});

document.addEventListener('change', (event) => {
    if (event.target.matches('.challenge-question-type')) {
        validateChallengeOptions();
    }
});

// Periksa sebelum form dikirim
document.addEventListener('submit', (event) => {
    if (event.target.matches('.mission-edit-form')) {
        validateChallengeOptions();
    }
});

// Jalankan validasi saat halaman pertama kali dimuat
document.addEventListener('DOMContentLoaded', () => {
    validateChallengeOptions();
});

// Learning Map - Garis Penghubung Level
document.querySelectorAll('.learning-map').forEach(map => {
    const svg = map.querySelector('.learning-map-line');
    const path = svg?.querySelector('path');

    if (!svg || !path) return;

    function drawLearningPath() {
        const nodes = map.querySelectorAll('.learning-map-node');

        if (nodes.length < 2) {
            path.setAttribute('d', '');
            return;
        }

        const mapRect = map.getBoundingClientRect();

        svg.setAttribute('viewBox', `0 0 ${map.clientWidth} ${map.clientHeight}`);

        const points = Array.from(nodes).map(node => {
            const rect = node.getBoundingClientRect();

            return {
                x: rect.left + rect.width / 2 - mapRect.left,
                y: rect.top + rect.height / 2 - mapRect.top
            };
        });

        let pathData = `M ${points[0].x} ${points[0].y}`;

        for (let i = 0; i < points.length - 1; i++) {
            const current = points[i];
            const next = points[i + 1];

            const middleY = (current.y + next.y) / 2;

            pathData += `
                C ${current.x} ${middleY},
                ${next.x} ${middleY},
                ${next.x} ${next.y}
            `;
        }

        path.setAttribute('d', pathData);
    }

    drawLearningPath();

    // Menggambar ulang ketika ukuran elemen berubah
    const resizeObserver = new ResizeObserver(drawLearningPath);
    resizeObserver.observe(map);

    map.querySelectorAll('.learning-map-node, .learning-map-info')
        .forEach(element => resizeObserver.observe(element));

    window.addEventListener('resize', drawLearningPath);
});

// Toggle dan dropdown siswa
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // SIDEBAR TOGGLE
    // =========================================

    const sidebarToggle = document.getElementById('learningSidebarToggle');
    const sidebar = document.querySelector('.learning-sidebar');
    const sidebarOverlay = document.getElementById('learningSidebarOverlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {

        function toggleSidebar() {
            const isOpen = sidebar.classList.toggle('show');

            sidebarOverlay.classList.toggle('show', isOpen);
            sidebarToggle.setAttribute('aria-expanded', isOpen);

            sidebarToggle.innerHTML = isOpen
                ? '<i class="bi bi-x-lg"></i>'
                : '<i class="bi bi-list"></i>';
        }

        sidebarToggle.addEventListener('click', toggleSidebar);

        sidebarOverlay.addEventListener('click', toggleSidebar);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sidebar.classList.contains('show')) {
                toggleSidebar();
            }
        });
    }


    // =========================================
    // MISSION DROPDOWN
    // =========================================

    const missionToggle = document.getElementById('learningMissionToggle');
    const missionList = document.getElementById('learningMissionList');

    if (missionToggle && missionList) {

        missionToggle.addEventListener('click', function () {

            const isOpen = missionToggle.getAttribute('aria-expanded') === 'true';

            missionToggle.setAttribute('aria-expanded', !isOpen);

            missionToggle.classList.toggle('collapsed', isOpen);
            missionList.classList.toggle('collapsed', isOpen);

        });
    }

});
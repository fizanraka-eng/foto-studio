/**
 * Lumière Foto Studio — Global Vanilla JavaScript
 * Tanpa ketergantungan framework frontend / build step.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Efek scroll pada navbar publik
    const navbar = document.querySelector('.navbar-studio');
    if (navbar) {
        const toggleNavbarScroll = () => {
            navbar.classList.toggle('is-scrolled', window.scrollY > 24);
        };
        toggleNavbarScroll();
        window.addEventListener('scroll', toggleNavbarScroll, { passive: true });
    }

    // 2. Toggle sidebar admin pada perangkat mobile
    const sidebar = document.getElementById('adminSidebar');
    const sidebarBackdrop = document.getElementById('adminBackdrop');
    const sidebarToggles = document.querySelectorAll('[data-toggle-sidebar]');
    if (sidebar && sidebarBackdrop) {
        const setSidebar = (open) => {
            sidebar.classList.toggle('is-open', open);
            sidebarBackdrop.classList.toggle('is-open', open);
        };
        sidebarToggles.forEach((btn) => {
            btn.addEventListener('click', () => {
                setSidebar(!sidebar.classList.contains('is-open'));
            });
        });
        sidebarBackdrop.addEventListener('click', () => setSidebar(false));
    }

    // 3. Auto-dismiss alert sukses setelah 5.5 detik
    document.querySelectorAll('.alert[data-auto-dismiss="true"]').forEach((alertEl) => {
        setTimeout(() => {
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(alertEl).close();
            } else {
                alertEl.remove();
            }
        }, 5500);
    });

    // 4. Konfirmasi aksi pada form dengan atribut data-confirm
    document.querySelectorAll('form[data-confirm]').forEach((formEl) => {
        formEl.addEventListener('submit', (e) => {
            const msg = formEl.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // 5. Preview gambar otomatis sebelum upload (digunakan pada CRUD Paket & Galeri)
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((inputEl) => {
        inputEl.addEventListener('change', () => {
            const targetSelector = inputEl.getAttribute('data-preview-target');
            const previewImg = document.querySelector(targetSelector);
            const placeholder = document.querySelector(inputEl.getAttribute('data-preview-placeholder') || '');
            if (!previewImg) return;

            const file = inputEl.files && inputEl.files[0];
            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                window.alert('Format gambar harus JPG, PNG, atau WEBP.');
                inputEl.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                window.alert('Ukuran gambar maksimal 2 MB.');
                inputEl.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('d-none');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    });

    // 6. Toggle tampil/sembunyikan kata sandi
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.getAttribute('data-toggle-password'));
            const icon = btn.querySelector('i');
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            if (icon) {
                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });

    // 7. Reveal halus saat elemen masuk ke viewport
    const revealEls = document.querySelectorAll('.reveal-item');
    if (revealEls.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 8. Format Rupiah global helper
    window.formatRupiah = (amount) => {
        const num = Number(amount) || 0;
        return 'Rp ' + num.toLocaleString('id-ID');
    };
});

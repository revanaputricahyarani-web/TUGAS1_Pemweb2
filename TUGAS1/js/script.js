// =============================================
// PORTFOLIO REVANA - script.js
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ── Active nav link highlight ──
    const currentPage = window.location.href;
    document.querySelectorAll('.navbar-custom .nav-link').forEach(link => {
        if (link.href === currentPage) {
            link.classList.add('active');
        }
    });

    // ── Sidebar active link highlight ──
    document.querySelectorAll('.sidebar .list-group-item').forEach(item => {
        if (item.href === currentPage) {
            item.classList.add('active-link');
        }
    });

    // ── Auto-dismiss alerts after 4s ──
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    // ── Confirm delete ──
    document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // ── Table row hover effect ──
    document.querySelectorAll('.table-custom tbody tr').forEach(row => {
        row.addEventListener('mouseenter', () => row.style.cursor = 'default');
    });

    // ── Preview foto upload ──
    const fotoInput = document.getElementById('foto_sekolah');
    if (fotoInput) {
        fotoInput.addEventListener('change', function () {
            const preview = document.getElementById('foto-preview');
            if (!preview) return;
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
                reader.readAsDataURL(file);
            }
        });
    }

    // ── Scroll to top smooth ──
    const scrollBtn = document.getElementById('scrollTop');
    if (scrollBtn) {
        window.addEventListener('scroll', () => {
            scrollBtn.style.display = window.scrollY > 300 ? 'block' : 'none';
        });
        scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // ── Tooltip init ──
    const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(el => new bootstrap.Tooltip(el));

});

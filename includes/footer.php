</div><!-- /.uf-main -->
</div><!-- /.uf-app -->

<!-- Modal konfirmasi hapus (dipakai bersama di semua halaman) -->
<div class="modal fade uf-modal" id="ufConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="uf-modal-icon"><i class="bi bi-trash3"></i></div>
                <h5 class="uf-modal-title">Hapus data ini?</h5>
                <p class="uf-modal-text" id="ufConfirmModalText">
                    Data yang dihapus tidak bisa dikembalikan.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn uf-btn-ghost" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="ufConfirmModalBtn" class="btn uf-btn-danger">
                    <i class="bi bi-trash3"></i> Ya, Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Toast container (dipakai bersama di semua halaman) -->
<div class="uf-toast-container" id="ufToastContainer"></div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ==========================================================
// Modal konfirmasi hapus — dipanggil dari tombol hapus di list
// ==========================================================
function ufConfirmDelete(el, message) {
    const modalEl = document.getElementById('ufConfirmModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    document.getElementById('ufConfirmModalText').textContent = message;
    document.getElementById('ufConfirmModalBtn').setAttribute('href', el.getAttribute('href'));
    modal.show();
    return false; // cegah navigasi langsung dari link aslinya
}

// ==========================================================
// Toast notification — otomatis muncul kalau ada ?status= di URL
// ==========================================================
function ufShowToast(type, text) {
    const container = document.getElementById('ufToastContainer');
    const icon = type === 'danger' ? 'bi-exclamation-circle' : 'bi-check-circle';

    const toast = document.createElement('div');
    toast.className = 'uf-toast uf-toast-' + type;
    toast.innerHTML = '<i class="bi ' + icon + '"></i><span>' + text + '</span>';
    container.appendChild(toast);

    requestAnimationFrame(() => toast.classList.add('uf-toast-show'));

    setTimeout(() => {
        toast.classList.remove('uf-toast-show');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// Tampilkan toast kalau ada pesan yang "dititip" dari halaman sebelumnya
if (window.ufPendingToast) {
    ufShowToast(window.ufPendingToast.type, window.ufPendingToast.text);
}
</script>
</body>
</html>
<?php
/**
 * Modal konfirmasi untuk semua form dengan kelas .form-hapus.
 * Teks konfirmasi diambil dari atribut data-pesan pada form.
 */
?>
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulModalHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content kartu-modal">
            <div class="modal-body p-4 text-center">
                <span class="ikon-auth text-danger"><i class="bi bi-trash"></i></span>
                <h2 class="h5 judul fw-bold" id="judulModalHapus">Yakin ingin menghapus?</h2>
                <p class="text-muted mb-4" id="teksModalHapus"></p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-garis" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger rounded-pill px-4" id="tombolYakinHapus">Ya, hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('modalHapus');
        const modal = new bootstrap.Modal(modalEl);
        let formAktif = null;

        document.querySelectorAll('.form-hapus').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.yakin === '1') return;
                e.preventDefault();
                formAktif = form;
                document.getElementById('teksModalHapus').textContent = form.dataset.pesan || '';
                modal.show();
            });
        });

        document.getElementById('tombolYakinHapus').addEventListener('click', () => {
            if (!formAktif) return;
            formAktif.dataset.yakin = '1';
            formAktif.requestSubmit();
        });
    });
</script>

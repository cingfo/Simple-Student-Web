document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('formModal');
    if (!modal) return;

    const modalTitle = document.getElementById('judulModal');
    const form = modal.querySelector('.dialog-body form');
    const submitBtn = modal.querySelector('.dialog-footer button[type="submit"]');
    const inputId = document.getElementById('id');
    const inputNama = document.getElementById('nama');
    const inputNim = document.getElementById('nim');
    const inputEmail = document.getElementById('email');
    const inputJurusan = document.getElementById('jurusan');

    const baseUrl = 'http://localhost/phpmvc/public';

    // Close buttons
    modal.querySelectorAll('[data-close-dialog]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            modal.close();
        });
    });

    // Click backdrop to close
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.close();
        }
    });

    // Tambah Data Mahasiswa
    const tambahBtn = document.querySelector('.tombolTambahData');
    if (tambahBtn) {
        tambahBtn.addEventListener('click', function () {
            modalTitle.textContent = 'Tambah Data Mahasiswa';
            submitBtn.textContent = 'Tambah Data';
            form.setAttribute('action', baseUrl + '/mahasiswa/tambah');
            inputId.value = '';
            inputNama.value = '';
            inputNim.value = '';
            inputEmail.value = '';
            inputJurusan.value = 'TI';
            modal.showModal();
        });
    }

    // Ubah Data Mahasiswa
    document.querySelectorAll('.tampilModalUbah').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            modalTitle.textContent = 'Ubah Data Mahasiswa';
            submitBtn.textContent = 'Ubah Data';
            form.setAttribute('action', baseUrl + '/mahasiswa/ubah');

            const id = this.dataset.id;

            fetch(baseUrl + '/mahasiswa/getubah', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + encodeURIComponent(id)
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    inputNama.value = data.nama;
                    inputNim.value = data.nim;
                    inputEmail.value = data.email;
                    inputJurusan.value = data.jurusan;
                    inputId.value = data.id;
                    modal.showModal();
                })
                .catch(function (err) {
                    console.error('Gagal mengambil data mahasiswa:', err);
                });
        });
    });
});

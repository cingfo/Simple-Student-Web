<div class="p-5 mt-3 bg-1 rounded-3">
    <div class="container-fluid py-5">
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="mb-1"><?= $data['mhs']['nama']; ?></h5>
                <h6 class="card-subtitle mb-2"><?= $data['mhs']['nim']; ?></h6>
                <p class="mb-1"><?= $data['mhs']['email']; ?></p>
                <p class="mb-3"><?= $data['mhs']['jurusan']; ?></p>
                <a href="<?= BASEURL; ?>/mahasiswa" class="btn btn-link p-0">Kembali</a>
            </div>
        </div>
    </div>
</div>

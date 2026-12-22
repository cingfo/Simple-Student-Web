<div class="p-5 mt-3 bg-1 rounded-3">
    <div class="container-fluid py-0">
        <div class="row mb-4">
            <div class="col-4">
                <button type="button" class="btn btn-solid theme-primary tombolTambahData">
                    Tambah Data Mahasiswa
                </button>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-4">
                <form action="<?= BASEURL; ?>/mahasiswa/cari" method="post">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Cari Mahasiswa.." name="keyword" id="keyword" autocomplete="off">
                        <button class="btn btn-solid theme-primary" type="submit" id="tombolCari">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <h3>Daftar Mahasiswa</h3>
                <ul class="list-group">
                    <?php foreach ($data['mhs'] as $mhs) : ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= $mhs['nama']; ?></span>
                            <span>
                                <a href="<?= BASEURL; ?>/mahasiswa/detail/<?= $mhs['id']; ?>" class="badge theme-primary">detail</a>
                                <a href="<?= BASEURL; ?>/mahasiswa/ubah/<?= $mhs['id']; ?>" class="badge theme-success ms-1 tampilModalUbah" data-id="<?= $mhs['id']; ?>">ubah</a>
                                <a href="<?= BASEURL; ?>/mahasiswa/hapus/<?= $mhs['id']; ?>" class="badge theme-danger ms-1" onclick="return confirm('yakin?');">hapus</a>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Dialog / Modal -->
<dialog class="dialog" id="formModal" aria-labelledby="judulModal">
    <div class="dialog-header">
        <h1 class="dialog-title fs-5" id="judulModal">Tambah Data Mahasiswa</h1>
        <button type="button" class="btn-close" data-close-dialog aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <form action="<?= BASEURL; ?>/mahasiswa/tambah" method="post">
            <input type="hidden" name="id" id="id">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="number" class="form-control" id="nim" name="nim" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="jurusan" class="form-label">Jurusan</label>
                <select class="form-control" style="appearance: none;" id="jurusan" name="jurusan" aria-label="Jurusan">
                    <option value="TI">TI</option>
                    <option value="SI">SI</option>
                </select>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn btn-solid theme-secondary" data-close-dialog>Close</button>
                <button type="submit" class="btn btn-solid theme-primary">Tambah Data</button>
            </div>
        </form>
    </div>
</dialog>

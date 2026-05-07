<div class="col-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-success">Data Obat</h6>
            <?php if($adminRole !== 'pembina') : ?>
                <a href="index.php?page=tambah_obat" class="btn btn-success btn-sm">Tambah Obat</a>
            <?php endif; ?>
        </div>

        <div class="card-body text-dark">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-success text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Obat</th>
                            <th>Stok</th>
                            <th>Tanggal Kadaluarsa</th>
                            <?php if($adminRole !== 'pembina') : ?>
                                <th class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        global $koneksi;
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM obat ORDER BY nama_obat ASC");
                        while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="font-weight-bold"><?= $data['nama_obat'] ?></td>
                            <td><?= $data['stok'] ?></td>
                            <td><?= date('d-m-Y', strtotime($data['tanggal_kadaluarsa'])) ?></td>
                            
                            <?php if($adminRole !== 'pembina') : ?>
                            <td class="text-center">
                                <a href="index.php?page=edit_obat&id=<?= $data['id_obat'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="index.php?page=hapus_obat&id=<?= $data['id_obat'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus obat?')"><i class="fas fa-trash"></i></a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
// Pastikan variabel $koneksi dan $adminRole sudah tersedia dari file pemanggil (index.php)

// Proteksi: Hanya Petugas atau Admin yang bisa modifikasi
$can_edit = ($adminRole === 'petugas' || $adminRole === 'admin');
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-arrow-circle-down me-2"></i>Riwayat Obat Masuk
                </h6>
                
                <?php if($can_edit): ?>
                <a href="index.php?page=tambah_obat_masuk" class="btn btn-success btn-sm btn-icon-split shadow-sm">
                    <span class="icon text-white-50">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span class="text">Tambah Data</span>
                </a>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="dataTableObatMasuk" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Obat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Masuk</th>
                                <th>Input Oleh</th>
                                <?php if($can_edit): ?>
                                <th width="12%" class="text-center">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Optimasi Query: Menambahkan Alias untuk kemudahan pembacaan
                            $sql = "SELECT om.id_obat_masuk, om.jumlah_masuk, om.tanggal_masuk, 
                                           o.nama_obat, u.username 
                                    FROM obat_masuk om
                                    JOIN obat o ON om.id_obat = o.id_obat 
                                    JOIN user u ON om.id_user = u.id_user
                                    ORDER BY om.tanggal_masuk DESC";
                            
                            $query = mysqli_query($koneksi, $sql);

                            if(mysqli_num_rows($query) > 0) {
                                while($data = mysqli_fetch_assoc($query)){
                            ?>
                            <tr>
                                <td class="align-middle"><?= $no++ ?></td>
                                <td class="align-middle font-weight-bold text-dark">
                                    <?= htmlspecialchars($data['nama_obat']) ?>
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-pill badge-info px-3">
                                        <?= number_format($data['jumlah_masuk'], 0, ',', '.') ?>
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <?= date('d/m/Y', strtotime($data['tanggal_masuk'])) ?>
                                </td>
                                <td class="align-middle text-muted">
                                    <small><i class="fas fa-user-edit me-1"></i> <?= htmlspecialchars($data['username']) ?></small>
                                </td>
                                
                                <?php if($can_edit): ?>
                                <td class="text-center align-middle">
                                    <div class="btn-group" role="group">
                                        <a href="index.php?page=edit_obat_masuk&id=<?= $data['id_obat_masuk'] ?>" 
                                           class="btn btn-outline-warning btn-sm" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?page=hapus_obat_masuk&id=<?= $data['id_obat_masuk'] ?>" 
                                           class="btn btn-outline-danger btn-sm" 
                                           onclick="return confirm('Peringatan: Menghapus data ini tidak akan mengembalikan stok obat secara otomatis. Lanjutkan?')"
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php 
                                } 
                            } else {
                                $total_cols = $can_edit ? 6 : 5;
                                echo "<tr><td colspan='$total_cols' class='text-center py-4 text-muted'>Belum ada data transaksi obat masuk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer small text-muted font-italic">
                * Menghapus data masuk secara manual dapat menyebabkan selisih pada laporan stok gudang.
            </div>
        </div>
    </div>
</div>
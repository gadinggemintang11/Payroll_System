<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Master Data Gaji</h1>
    <p class="mb-4">Menampilkan data dari tabel `salary_grades` sesuai struktur Anda.</p>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <td><a href="<?php echo site_url('master_gaji/tambah'); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Level Gaji</a></td>
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
            
                        <tr>
                            <th>ID</th>
                            <th>Jabatan</th>
                            <th>Upah Pokok</th>
                            <th>Insentif Prestasi</th>
                            <th>Total Pokok</th>
                            <th>Bonus Target</th>
                            <th>Potongan BPJS Kes</th>
                            <th>Potongan BPJS Naker</th>
                            <th>PPH 21</th>
                            <th>Jumlah THP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grades as $grade) : ?>
                        <tr>
                            <td><?php echo $grade->id; ?></td>
                            <td><?php echo $grade->Jabatan; ?></td>
                            <td>Rp <?php echo number_format($grade->upah_pokok, 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($grade->insentif_prestasi, 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($grade->total, 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($grade->bonus_target, 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($grade->bpjs_kesehatan, 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($grade->bpjs_naker, 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($grade->pph21, 0, ',', '.'); ?></td>
                            <td><strong>Rp <?php echo number_format($grade->jumlah_thp, 0, ',', '.'); ?></strong></td>
                            <td>
            
                                <a href="<?php echo site_url('master_gaji/edit/' . $grade->id); ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="<?php echo site_url('master_gaji/hapus/' . $grade->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
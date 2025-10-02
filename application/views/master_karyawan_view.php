<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Master Data Karyawan</h1>
    <p class="mb-4">Halaman ini menampilkan semua data karyawan yang terdaftar.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?php echo site_url('master_karyawan/tambah'); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Karyawan</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th>Tgl Masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp) : ?>
                        <tr>
                            <td><?php echo $emp->nik; ?></td>
                            <td><?php echo $emp->nama; ?></td>
                            <td><?php echo $emp->jabatan_karyawan; ?></td>
                            <td><?php echo $emp->departemen; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($emp->tanggal_masuk)); ?></td>
                            <td><?php echo $emp->status; ?></td>
                            <td>
                                <a href="<?php echo site_url('master_karyawan/edit/' . $emp->id); ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="<?php echo site_url('master_karyawan/hapus/' . $emp->id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Data Karyawan</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?php echo form_open('master_karyawan/simpan'); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>NIK</label>
                            <input type="text" name="nik" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                         <div class="form-group">
                            <label>Jabatan (Level Gaji)</label>
                            <select name="salary_grade_id" class="form-control" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php foreach ($salary_grades as $grade) : ?>
                                    <option value="<?php echo $grade->id; ?>">
                                        <?php echo $grade->Jabatan; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                         <div class="form-group">
                            <label>Departemen</label>
                            <input type="text" name="departemen" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Posisi</label>
                            <input type="text" name="posisi" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?php echo site_url('master_karyawan'); ?>" class="btn btn-secondary">Batal</a>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
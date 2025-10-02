<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data Karyawan</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <?php echo form_open('master_karyawan/update'); ?>
                <input type="hidden" name="id" value="<?php echo $employee->id; ?>">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>NIK</label>
                            <input type="text" name="nik" class="form-control" value="<?php echo $employee->nik; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $employee->nama; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Jabatan (Level Gaji)</label>
                            <select name="salary_grade_id" class="form-control" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php foreach ($salary_grades as $grade) : ?>
                                    <option value="<?php echo $grade->id; ?>" <?php echo ($grade->id == $employee->salary_grade_id) ? 'selected' : ''; ?>>
                                        <?php echo $grade->Jabatan; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Departemen</label>
                            <input type="text" name="departemen" class="form-control" value="<?php echo $employee->departemen; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Posisi</label>
                            <input type="text" name="posisi" class="form-control" value="<?php echo $employee->posisi; ?>">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" class="form-control" value="<?php echo $employee->tanggal_masuk; ?>">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Aktif" <?php echo ($employee->status == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Tidak Aktif" <?php echo ($employee->status == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?php echo site_url('master_karyawan'); ?>" class="btn btn-secondary">Batal</a>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
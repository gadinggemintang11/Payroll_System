<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Upload Absensi Harian</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?php echo form_open_multipart('absensi/proses_upload'); ?>
    <div class="form-group">
        <label>Pilih File Excel Absensi</label>
        <input type="file" name="file_excel" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Upload</button>
        <?php echo form_close(); ?>
        </div>
    </div>
</div>
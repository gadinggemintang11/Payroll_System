<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Data Master Gaji</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <?php echo form_open('master_gaji/update'); ?>
                <input type="hidden" name="id" value="<?php echo $grade->id; ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Jabatan</label>
                            <input type="text" name="Jabatan" class="form-control" value="<?php echo $grade->Jabatan; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Upah Pokok</label>
                            <input type="number" id="upah_pokok" name="upah_pokok" class="form-control kalkulasi" value="<?php echo $grade->upah_pokok; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Insentif Prestasi</label>
                            <input type="number" id="insentif_prestasi" name="insentif_prestasi" class="form-control kalkulasi" value="<?php echo $grade->insentif_prestasi; ?>">
                        </div>
                        <div class="form-group">
                            <label>Total Pokok</label>
                            <input type="number" id="total" name="total" class="form-control" value="<?php echo $grade->total; ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                         <div class="form-group">
                            <label>Bonus Target</label>
                            <input type="number" id="bonus_target" name="bonus_target" class="form-control kalkulasi" value="<?php echo $grade->bonus_target; ?>">
                        </div>
                        <div class="form-group">
                            <label>Potongan BPJS Kesehatan</label>
                            <input type="number" id="bpjs_kesehatan" name="bpjs_kesehatan" class="form-control kalkulasi" value="<?php echo $grade->bpjs_kesehatan; ?>">
                        </div>
                        <div class="form-group">
                            <label>Potongan BPJS Naker</label>
                            <input type="number" id="bpjs_naker" name="bpjs_naker" class="form-control kalkulasi" value="<?php echo $grade->bpjs_naker; ?>">
                        </div>
                        <div class="form-group">
                            <label>Potongan PPH 21</label>
                            <input type="number" id="pph21" name="pph21" class="form-control kalkulasi" value="<?php echo $grade->pph21; ?>">
                        </div>
                         <div class="form-group">
                            <label>Jumlah THP</label>
                            <input type="number" id="jumlah_thp" name="jumlah_thp" class="form-control" value="<?php echo $grade->jumlah_thp; ?>" readonly>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?php echo site_url('master_gaji'); ?>" class="btn btn-secondary">Batal</a>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    function hitungOtomatis(){
        let upah_pokok = parseFloat($('#upah_pokok').val()) || 0;
        let insentif_prestasi = parseFloat($('#insentif_prestasi').val()) || 0;
        let total = upah_pokok + insentif_prestasi;
        $('#total').val(total);
        let bonus_target = parseFloat($('#bonus_target').val()) || 0;
        let bpjs_kesehatan = parseFloat($('#bpjs_kesehatan').val()) || 0;
        let bpjs_naker = parseFloat($('#bpjs_naker').val()) || 0;
        let pph21 = parseFloat($('#pph21').val()) || 0;
        let jumlah_thp = total + bonus_target - bpjs_kesehatan - bpjs_naker - pph21;
        $('#jumlah_thp').val(jumlah_thp);
    }
    $('.kalkulasi').on('input', function(){ hitungOtomatis(); });
});
</script>
<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800"><?php echo $title; ?></h1>
    <p class="mb-4">Berikut adalah rincian detail hasil perhitungan gaji yang baru saja digenerate.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?php echo site_url('hitung_gaji'); ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Form</a>
            <a href="<?php echo site_url('hitung_gaji/export_excel/' . $periode); ?>" class="btn btn-success btn-sm"><i class="fas fa-file-excel"></i> Ekspor Excel</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center">
                            <th rowspan="2" class="align-middle">NIK</th>
                            <th rowspan="2" class="align-middle">Nama Karyawan</th>
                            <th colspan="5">Penerimaan (Earnings)</th>
                            <th colspan="4">Potongan (Deductions)</th>
                            <th rowspan="2" class="align-middle">Take Home Pay</th>
                            <th rowspan="2" class="align-middle">Aksi</th> </tr>
                        <tr class="text-center">
                            <th>Upah Pokok</th>
                            <th>Tunj. Masa Kerja</th>
                            <th>Upah Lembur</th>
                            <th>Insentif & Bonus</th>
                            <th><strong>Total Penerimaan</strong></th>
                            <th>BPJS Kesehatan</th>
                            <th>BPJS Naker</th>
                            <th>PPH 21</th>
                            <th><strong>Total Potongan</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil_gaji as $gaji) : ?>
                        <tr>
                            <td><?php echo $gaji->nik; ?></td>
                            <td><?php echo $gaji->nama; ?></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->upah_pokok, 0, ',', '.'); ?></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->tunjangan_masa_kerja, 0, ',', '.'); ?></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->upah_lembur, 0, ',', '.'); ?></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->insentif_prestasi + $gaji->bonus_target, 0, ',', '.'); ?></td>
                            <td class="text-right"><strong>Rp <?php echo number_format($gaji->total_penerimaan, 0, ',', '.'); ?></strong></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->potongan_bpjs_kesehatan, 0, ',', '.'); ?></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->potongan_bpjs_naker, 0, ',', '.'); ?></td>
                            <td class="text-right">Rp <?php echo number_format($gaji->potongan_pph21, 0, ',', '.'); ?></td>
                            <td class="text-right"><strong>Rp <?php echo number_format($gaji->total_potongan, 0, ',', '.'); ?></strong></td>
                            <td class="text-right"><strong>Rp <?php echo number_format($gaji->take_home_pay, 0, ',', '.'); ?></strong></td>
                            <td class="text-center">
                                <a href="<?php echo site_url('hitung_gaji/cetak_slip/' . $gaji->id); ?>" class="btn btn-primary btn-circle btn-sm" target="_blank" title="Cetak Slip">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
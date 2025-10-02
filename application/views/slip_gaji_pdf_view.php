<!DOCTYPE html>
<html>
<head>
    <title>Slip Gaji</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3, .header p { margin: 0; }
        .content { margin-top: 20px; }
        .details { width: 100%; margin-bottom: 20px; }
        .details td { padding: 5px; }
        .summary { width: 100%; border-collapse: collapse; }
        .summary th, .summary td { border: 1px solid #ddd; padding: 8px; }
        .summary th { background-color: #f2f2f2; text-align: left;}
        .summary .right { text-align: right; }
        .footer { text-align: center; margin-top: 40px; font-size: 10px; }
        .logo { max-width: 100px; max-height: 50px; float: left; margin-right: 20px;}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h3>PT. FOREVER ONE INTERNATIONAL</h3>
            <p>SLIP GAJI KARYAWAN</p>
            <p>Periode: <?php echo date('F Y', strtotime($payroll->payroll_period)); ?></p>
        </div>

        <table class="details">
            <tr>
                <td><strong>NIK</strong></td>
                <td>: <?php echo $employee->nik; ?></td>
                <td><strong>Nama</strong></td>
                <td>: <?php echo $employee->nama; ?></td>
            </tr>
            <tr>
                <td><strong>Jabatan</strong></td>
                <td>: <?php echo $employee->posisi; ?></td>
                <td><strong>Departemen</strong></td>
                <td>: <?php echo $employee->departemen; ?></td>
            </tr>
        </table>

        <table class="summary">
            <tr>
                <th colspan="2">PENERIMAAN</th>
                <th colspan="2">POTONGAN</th>
            </tr>
            <tr>
                <td>Upah Pokok (Prorata)</td>
                <td class="right">Rp <?php echo number_format($payroll->upah_pokok, 0, ',', '.'); ?></td>
                <td>Potongan BPJS Kesehatan</td>
                <td class="right">Rp <?php echo number_format($payroll->potongan_bpjs_kesehatan, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Tunjangan Masa Kerja</td>
                <td class="right">Rp <?php echo number_format($payroll->tunjangan_masa_kerja, 0, ',', '.'); ?></td>
                <td>Potongan BPJS Naker</td>
                <td class="right">Rp <?php echo number_format($payroll->potongan_bpjs_naker, 0, ',', '.'); ?></td>
            </tr>
             <tr>
                <td>Upah Lembur</td>
                <td class="right">Rp <?php echo number_format($payroll->upah_lembur, 0, ',', '.'); ?></td>
                <td>PPH 21</td>
                <td class="right">Rp <?php echo number_format($payroll->potongan_pph21, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Insentif & Bonus</td>
                <td class="right">Rp <?php echo number_format($payroll->insentif_prestasi + $payroll->bonus_target, 0, ',', '.'); ?></td>
                <th>Total Potongan</th>
                <th class="right">Rp <?php echo number_format($payroll->total_potongan, 0, ',', '.'); ?></th>
            </tr>
            <tr>
                <th>Total Penerimaan</th>
                <th class="right">Rp <?php echo number_format($payroll->total_penerimaan, 0, ',', '.'); ?></th>
                <td colspan="2"></td>
            </tr>
            <tr>
                <th colspan="3" class="right">GAJI BERSIH (TAKE HOME PAY)</th>
                <th class="right">Rp <?php echo number_format($payroll->take_home_pay, 0, ',', '.'); ?></th>
            </tr>
        </table>

        <div class="footer">
            Dokumen ini dibuat secara otomatis oleh sistem pada <?php echo date('d-m-Y H:i:s'); ?>
        </div>
    </div>
</body>
</html>
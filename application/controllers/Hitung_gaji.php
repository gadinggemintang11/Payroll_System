<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require 'vendor/autoload.php';

// Tambahkan use statement untuk library yang kita gunakan
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class Hitung_gaji extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model', 'employee_model');
    }

    public function index()
    {
        $data['title'] = 'Hitung Gaji Karyawan';
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('hitung_gaji_view', $data);
        $this->load->view('templates/footer');
    }

    public function proses()
    {
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');
        $periode = $tahun . '-' . $bulan;
        $hari_kerja_sebulan = 25;
        $employees = $this->employee_model->get_active_employees_with_salary();

        if (empty($employees)) {
            $this->session->set_flashdata('error', 'Tidak ada karyawan aktif yang ditemukan.');
            redirect('hitung_gaji');
        }

        foreach ($employees as $emp) {
            $this->db->select("COUNT(CASE WHEN status = 'Hadir' THEN 1 END) as total_hadir, SUM(overtime_hours) as total_overtime_hours");
            $this->db->where('employee_id', $emp->id);
            $this->db->where("DATE_FORMAT(date, '%Y-%m') = ", $periode);
            $attendance = $this->db->get('attendances')->row();

            $tglMasuk = new DateTime($emp->tanggal_masuk);
            $tglPeriode = new DateTime($periode);
            $selisih = $tglMasuk->diff($tglPeriode);
            $tunjangan_masa_kerja = ($selisih->y >= 1) ? 1000 : 0;
            
            $gaji_tetap_bulanan = $emp->upah_pokok + $tunjangan_masa_kerja + $emp->insentif_prestasi;
            $upah_harian = ($hari_kerja_sebulan > 0) ? $gaji_tetap_bulanan / $hari_kerja_sebulan : 0;
            $gaji_prorata = $upah_harian * $attendance->total_hadir;

            $rate_lembur_per_jam = ($emp->upah_pokok > 0) ? $emp->upah_pokok / 173 : 0;
            $upah_lembur = $attendance->total_overtime_hours * $rate_lembur_per_jam;

            $total_penerimaan = $gaji_prorata + $emp->bonus_target + $upah_lembur;
            $total_potongan = $emp->bpjs_kesehatan + $emp->bpjs_naker + $emp->pph21;
            $take_home_pay = $total_penerimaan - $total_potongan;
            
            $data_payroll = [
                'employee_id' => $emp->id, 'payroll_period' => $periode, 'total_hadir' => $attendance->total_hadir,
                'total_overtime_hours' => $attendance->total_overtime_hours, 'upah_pokok' => $gaji_prorata,
                'tunjangan_masa_kerja' => $tunjangan_masa_kerja, 'insentif_prestasi' => $emp->insentif_prestasi,
                'bonus_target' => $emp->bonus_target, 'upah_lembur' => $upah_lembur, 'total_penerimaan' => $total_penerimaan,
                'potongan_bpjs_kesehatan' => $emp->bpjs_kesehatan, 'potongan_bpjs_naker' => $emp->bpjs_naker,
                'potongan_pph21' => $emp->pph21, 'total_potongan' => $total_potongan, 'take_home_pay' => $take_home_pay
            ];

            $existing_payroll = $this->db->get_where('payrolls', ['employee_id' => $emp->id, 'payroll_period' => $periode])->row();
            if ($existing_payroll) {
                $this->db->where('id', $existing_payroll->id);
                $this->db->update('payrolls', $data_payroll);
            } else {
                $this->db->insert('payrolls', $data_payroll);
            }
        }

        $this->db->select('p.*, e.nik, e.nama');
        $this->db->from('payrolls p');
        $this->db->join('employees e', 'p.employee_id = e.id');
        $this->db->where('p.payroll_period', $periode);
        $hasil_gaji = $this->db->get()->result();

        $data['title'] = 'Hasil Perhitungan Gaji Periode ' . $periode;
        $data['hasil_gaji'] = $hasil_gaji;
        $data['periode'] = $periode;

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('hasil_gaji_view', $data);
        $this->load->view('templates/footer');
    }

    public function export_excel($periode)
    {
        $this->db->select('p.*, e.nik, e.nama');
        $this->db->from('payrolls p');
        $this->db->join('employees e', 'p.employee_id = e.id');
        $this->db->where('p.payroll_period', $periode);
        $hasil_gaji = $this->db->get()->result();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'LAPORAN GAJI KARYAWAN');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', 'PT. FOREVER ONE INTERNATIONAL');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A3:L3');
        $sheet->setCellValue('A3', 'PERIODE: ' . $periode);
        $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');

        $sheet->setCellValue('A5', 'NIK');
        // ... (sisa kode header excel) ...
        $sheet->getStyle('A5:L5')->getFont()->setBold(true);

        $row = 6;
        foreach ($hasil_gaji as $gaji) {
            // ... (sisa kode isi excel) ...
            $row++;
        }

        $last_row = $row - 1;
        $currency_format = '"Rp "#,##0.00';
        $sheet->getStyle('C6:L' . $last_row)->getNumberFormat()->setFormatCode($currency_format);
        foreach(range('A','L') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan_gaji_' . $periode . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
    }

    // === FUNGSI BARU UNTUK CETAK SLIP PDF ===
    public function cetak_slip($payroll_id)
    {
        // 1. Ambil data payroll spesifik
        $payroll = $this->db->get_where('payrolls', ['id' => $payroll_id])->row();
        if (!$payroll) {
            show_404();
        }

        // 2. Ambil data karyawan yang bersangkutan
        $employee = $this->db->get_where('employees', ['id' => $payroll->employee_id])->row();
        
        $data['payroll'] = $payroll;
        $data['employee'] = $employee;
        
        // 3. Muat view HTML dan masukkan ke variabel
        $html = $this->load->view('slip_gaji_pdf_view', $data, true);
        
        // 4. Konfigurasi dan generate PDF dengan Dompdf
        $pdf = new Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A5', 'portrait');
        $pdf->render();
        
        // 5. Tampilkan PDF di browser
        $pdf->stream('slip_gaji_' . $employee->nama . '_' . $payroll->payroll_period . '.pdf', array("Attachment" => false));
    }
}
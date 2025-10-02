<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;


class Absensi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model', 'employee_model');
    }

    public function index()
    {
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('upload_absensi_view');
        $this->load->view('templates/footer');
    }

    public function proses_upload()
    {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = '*'; // Kita tetap izinkan semua file untuk sementara
        $config['max_size']      = 2048;
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_excel')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('absensi');
        } else {
            $file_data = $this->upload->data();
            
            $extension = pathinfo($file_data['file_name'], PATHINFO_EXTENSION);
            if ($extension != 'xlsx' && $extension != 'xls') {
                unlink($file_data['full_path']);
                $this->session->set_flashdata('error', 'Tipe file yang diizinkan hanya .xlsx atau .xls');
                redirect('absensi');
            }

            $file_path = $file_data['full_path'];
            $spreadsheet = IOFactory::load($file_path);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            $sukses_import = 0;
            $gagal_import = 0;

            foreach ($rows as $key => $row) {
                if ($key == 0) continue;
                
                $excel_date_value = $row[0];
                if (empty($excel_date_value)) continue;

                // === LOGIKA BARU UNTUK KONVERSI TANGGAL ===
                $tanggal = '';
                if (is_numeric($excel_date_value)) {
                    // Jika formatnya sudah benar (angka dari Excel), konversi seperti biasa
                    $tanggal = Date::excelToDateTimeObject($excel_date_value)->format('Y-m-d');
                } else {
                    // Jika formatnya teks/string, coba konversi dengan cara berbeda
                    $timestamp = strtotime($excel_date_value);
                    if ($timestamp !== false) {
                        $tanggal = date('Y-m-d', $timestamp);
                    }
                }
                
                // Jika setelah 2 cara di atas tanggal tetap tidak valid, lewati baris ini
                if (empty($tanggal)) {
                    $gagal_import++;
                    continue;
                }
                // === LOGIKA TANGGAL SELESAI ===
                
                $nik = $row[1];
                $status_dari_excel = !empty($row[2]) ? $row[2] : null;
                $jam_masuk = !empty($row[3]) ? $row[3] : null;
                $jam_pulang = !empty($row[4]) ? $row[4] : null;
                $jam_lembur = 0;
                
                $status_final = '';
                if (!empty($jam_masuk)) {
                    $status_final = 'Hadir';
                } elseif (in_array($status_dari_excel, ['Sakit', 'Izin'])) {
                    $status_final = $status_dari_excel;
                } else {
                    $status_final = 'Alpa';
                }

                if ($status_final == 'Hadir' && !empty($jam_pulang)) {
                    $jamPulangStandar = strtotime('16:00:00');
                    $jamPulangKaryawan = strtotime($jam_pulang);

                    if ($jamPulangKaryawan > $jamPulangStandar) {
                        $selisihDetik = $jamPulangKaryawan - $jamPulangStandar;
                        $jam_lembur = floor($selisihDetik / 3600);
                    }
                }

                $employee = $this->db->get_where('employees', ['nik' => $nik])->row();

                if ($employee) {
                    $data = array(
                        'employee_id' => $employee->id,
                        'date' => $tanggal,
                        'jam_masuk' => $jam_masuk,
                        'jam_pulang' => $jam_pulang,
                        'status' => $status_final,
                        'overtime_hours' => $jam_lembur
                    );
                    $this->db->insert('attendances', $data);
                    $sukses_import++;
                } else {
                    $gagal_import++;
                }
            }

            unlink($file_path);
            $this->session->set_flashdata('success', $sukses_import . ' data berhasil diimpor, ' . $gagal_import . ' data gagal (NIK tidak ditemukan/Tgl Salah).');
            redirect('absensi');
        }
    }
}
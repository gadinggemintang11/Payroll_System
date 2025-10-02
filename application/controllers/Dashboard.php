<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function index()
    {
        // 1. Muat model yang kita butuhkan
        $this->load->model('Employee_model', 'employee_model');
        $this->load->model('Payroll_model', 'payroll_model'); // <-- Muat model baru

        // 2. Ambil data total karyawan aktif
        $data['total_karyawan_aktif'] = $this->employee_model->count_active_employees();

        // 3. Ambil data total gaji untuk bulan ini
        $periode_sekarang = date('Y-m'); // Mendapatkan periode saat ini, format: 2025-10
        $data['total_gaji_bulan_ini'] = $this->payroll_model->get_total_gaji_by_period($periode_sekarang);

        $data['title'] = 'Dashboard';

        // 4. Muat view dan kirim semua data
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('dashboard_view', $data);
        $this->load->view('templates/footer');
    }
}
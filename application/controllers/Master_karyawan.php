<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_karyawan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Employee_model', 'employee_model');
    }

    public function index()
    {
        $data['employees'] = $this->employee_model->get_all();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('master_karyawan_view', $data);
        $this->load->view('templates/footer');
    }
    public function tambah(){
    // Kita perlu memuat Salary_grade_model untuk mengambil data jabatan
    $this->load->model('Salary_grade_model', 'salary_model');
    $data['salary_grades'] = $this->salary_model->get_all();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('tambah_karyawan_view', $data); // Mengirim data jabatan ke view
    $this->load->view('templates/footer');
    }
    public function simpan(){
    $data = array(
        'nik' => $this->input->post('nik'),
        'nama' => $this->input->post('nama'),
        'departemen' => $this->input->post('departemen'),
        'posisi' => $this->input->post('posisi'),
        'tanggal_masuk' => $this->input->post('tanggal_masuk'),
        'salary_grade_id' => $this->input->post('salary_grade_id'),
        'status' => $this->input->post('status'),
    );

    $this->employee_model->insert($data);
    redirect('master_karyawan');    
    }
    public function hapus($id){
    $this->employee_model->delete($id);
    redirect('master_karyawan');
    }
    public function edit($id)
    {
    // Muat model salary grade lagi
    $this->load->model('Salary_grade_model', 'salary_model');

    // Ambil data karyawan spesifik
    $data['employee'] = $this->employee_model->get_by_id($id);
    // Ambil semua data jabatan untuk dropdown
    $data['salary_grades'] = $this->salary_model->get_all();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('edit_karyawan_view', $data);
    $this->load->view('templates/footer');  
    }
    public function update()
    {
    $id = $this->input->post('id');
    $data = array(
        'nik' => $this->input->post('nik'),
        'nama' => $this->input->post('nama'),
        'departemen' => $this->input->post('departemen'),
        'posisi' => $this->input->post('posisi'),
        'tanggal_masuk' => $this->input->post('tanggal_masuk'),
        'salary_grade_id' => $this->input->post('salary_grade_id'),
        'status' => $this->input->post('status'),
    );
    $this->employee_model->update($id, $data);
    redirect('master_karyawan');
    }
    
}
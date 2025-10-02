<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_gaji extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Memuat model agar bisa digunakan di semua fungsi dalam controller ini
        $this->load->model('Salary_grade_model', 'salary_model');
    }

    public function index()
    {
    // 1. Mengambil data dari model
        $data['grades'] = $this->salary_model->get_all();

    // ===========================================

    // 2. Memuat view dan mengirimkan data ke view
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('master_gaji_view', $data);
        $this->load->view('templates/footer');
    }
    public function tambah(){
    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('tambah_gaji_view'); // View baru untuk form
    $this->load->view('templates/footer');
    }
    public function simpan(){
    // 1. Ambil semua input dasar dari form
    $upah_pokok = (float) $this->input->post('upah_pokok');
    $insentif_prestasi = (float) $this->input->post('insentif_prestasi');
    $bonus_target = (float) $this->input->post('bonus_target');
    $bpjs_kesehatan = (float) $this->input->post('bpjs_kesehatan');
    $bpjs_naker = (float) $this->input->post('bpjs_naker');
    $pph21 = (float) $this->input->post('pph21');

    // 2. Lakukan perhitungan ulang di sisi server (PHP)
    // Rumus 1:
    $total = $upah_pokok + $insentif_prestasi;
    
    // Rumus 2:
    $jumlah_thp = $total + $bonus_target - $bpjs_kesehatan - $bpjs_naker - $pph21;

    // 3. Siapkan data yang akan disimpan ke database
    // Gunakan hasil perhitungan dari server, bukan dari form
    $data = array(
        'Jabatan' => $this->input->post('Jabatan'),
        'upah_pokok' => $upah_pokok,
        'insentif_prestasi' => $insentif_prestasi,
        'total' => $total, // <-- Gunakan variabel hasil hitung server
        'bonus_target' => $bonus_target,
        'bpjs_kesehatan' => $bpjs_kesehatan,
        'bpjs_naker' => $bpjs_naker,
        'pph21' => $pph21,
        'jumlah_thp' => $jumlah_thp // <-- Gunakan variabel hasil hitung server
    );

    // 4. Memanggil model untuk menyimpan data
    $this->salary_model->insert($data);

    // 5. Mengarahkan kembali ke halaman utama master gaji
    redirect('master_gaji');
    }
    public function edit($id){
    // 1. Mengambil satu baris data spesifik dari model berdasarkan ID
    $data['grade'] = $this->salary_model->get_by_id($id);

    // 2. Memuat view form edit dan mengirimkan data tersebut
    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('edit_gaji_view', $data); // View baru untuk form edit
    $this->load->view('templates/footer');
    }
    public function update(){
    $id = $this->input->post('id'); // Ambil ID dari hidden input

    // Ambil semua input dasar
    $upah_pokok = (float) $this->input->post('upah_pokok');
    $insentif_prestasi = (float) $this->input->post('insentif_prestasi');
    $bonus_target = (float) $this->input->post('bonus_target');
    $bpjs_kesehatan = (float) $this->input->post('bpjs_kesehatan');
    $bpjs_naker = (float) $this->input->post('bpjs_naker');
    $pph21 = (float) $this->input->post('pph21');

    // Lakukan perhitungan ulang di sisi server
    $total = $upah_pokok + $insentif_prestasi;
    $jumlah_thp = $total + $bonus_target - $bpjs_kesehatan - $bpjs_naker - $pph21;

    // Siapkan data untuk di-update
    $data = array(
        'Jabatan' => $this->input->post('Jabatan'),
        'upah_pokok' => $upah_pokok,
        'insentif_prestasi' => $insentif_prestasi,
        'total' => $total,
        'bonus_target' => $bonus_target,
        'bpjs_kesehatan' => $bpjs_kesehatan,
        'bpjs_naker' => $bpjs_naker,
        'pph21' => $pph21,
        'jumlah_thp' => $jumlah_thp
    );

    // Panggil model untuk update data
    $this->salary_model->update($id, $data);

    // Arahkan kembali ke halaman utama
    redirect('master_gaji');
    }
    public function hapus($id){
    // Memanggil model untuk menghapus data berdasarkan ID
    $this->salary_model->delete($id);

    // Mengarahkan kembali ke halaman utama
    redirect('master_gaji');
    }
}
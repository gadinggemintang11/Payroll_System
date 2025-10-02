<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Salary_grade_model extends CI_Model {

    public function get_all()
    {
        // Mengambil semua data dari tabel 'salary_grades'
        return $this->db->get('salary_grades')->result();
    }
    public function insert($data){
    return $this->db->insert('salary_grades', $data);
    }
    public function get_by_id($id)
    {
    return $this->db->get_where('salary_grades', ['id' => $id])->row();
    }

    public function update($id, $data){
    $this->db->where('id', $id);
    return $this->db->update('salary_grades', $data);
    }
    public function delete($id){
    $this->db->where('id', $id);
    return $this->db->delete('salary_grades');
    }

    // Nanti kita akan tambahkan fungsi simpan, update, dan hapus di sini
}
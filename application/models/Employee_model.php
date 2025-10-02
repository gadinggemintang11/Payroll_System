<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends CI_Model {

    public function get_all()
    {
        $this->db->select('employees.*, salary_grades.Jabatan as jabatan_karyawan');
        $this->db->from('employees');
        $this->db->join('salary_grades', 'employees.salary_grade_id = salary_grades.id', 'left');
        $query = $this->db->get();
        return $query->result();
    }
    public function insert($data){
    return $this->db->insert('employees', $data);
    }
    public function delete($id)
    {
    $this->db->where('id', $id);
    return $this->db->delete('employees');
    }
    public function get_by_id($id)
    {
    return $this->db->get_where('employees', ['id' => $id])->row();
    }

    public function update($id, $data)
    {
    $this->db->where('id', $id);
    return $this->db->update('employees', $data);
    }
    public function get_active_employees_with_salary()
    {
    $this->db->select('e.*, sg.Jabatan, sg.upah_pokok, sg.insentif_prestasi, sg.total, sg.bonus_target, sg.bpjs_kesehatan, sg.bpjs_naker, sg.pph21, sg.jumlah_thp');
    $this->db->from('employees e');
    $this->db->join('salary_grades sg', 'e.salary_grade_id = sg.id', 'left');
    $this->db->where('e.status', 'Aktif');
    return $this->db->get()->result();
    }
    public function count_active_employees()
    {
    $this->db->where('status', 'Aktif');
    return $this->db->count_all_results('employees');
    }

    // Fungsi lainnya (insert, update, delete) akan kita tambahkan di sini nanti
}
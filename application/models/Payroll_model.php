<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payroll_model extends CI_Model {

    public function get_total_gaji_by_period($periode)
    {
        $this->db->select_sum('take_home_pay');
        $this->db->where('payroll_period', $periode);
        $result = $this->db->get('payrolls')->row();

        // Jika tidak ada data, kembalikan 0
        return $result->take_home_pay ?? 0;
    }
}
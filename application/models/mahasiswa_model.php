<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    protected $table = 'tb_mahasiswa';

    public function get_all()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_nim($nim)
    {
        return $this->db->get_where($this->table, ['nim' => $nim])->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($nim, $data)
    {
        $this->db->where('nim', $nim);
        return $this->db->update($this->table, $data);
    }

    public function delete($nim)
    {
        return $this->db->delete($this->table, ['nim' => $nim]);
    }
}
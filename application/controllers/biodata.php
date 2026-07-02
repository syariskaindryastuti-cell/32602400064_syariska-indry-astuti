<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Biodata extends CI_Controller {

    public function index()
    {
        $this->load->view('form_biodata');
    }

    public function process()
    {
        $data = array(
            'nama'       => $this->input->post('nama'),
            'nim'        => $this->input->post('nim'),
            'kelas'      => $this->input->post('kelas'),
            'matakuliah' => $this->input->post('matakuliah'),
            'dosen'      => $this->input->post('dosen'),
            'asisten'    => $this->input->post('asisten'),
        );

        // sementara ditampilkan saja, nanti bisa disimpan ke database
        $this->load->view('hasil_biodata', $data);
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->helper('url');
    }

    // READ - tampilkan semua data
    public function index()
    {
        $data['all'] = $this->Mahasiswa_model->get_all();
        $this->load->view('templates/header');
        $this->load->view('CRUD/view', $data);
        $this->load->view('templates/footer');
    }

    // Tampilkan form tambah
    public function upload()
    {
        $this->load->view('templates/header');
        $this->load->view('CRUD/upload');
        $this->load->view('templates/footer');
    }

    // CREATE - proses tambah data
    public function tambah()
    {
        if ($this->input->method() === 'post') {
            $data = [
                'nim'             => $this->input->post('nim'),
                'nama'            => $this->input->post('nama'),
                'prodi'           => $this->input->post('prodi'),
                'universitas'     => $this->input->post('universitas'),
                'nomor_handphone' => $this->input->post('nomor_handphone'),
            ];

            $this->Mahasiswa_model->insert($data);
            $this->session->set_flashdata('message', 'Data berhasil ditambahkan!');
            redirect('crud');
        } else {
            $this->upload();
        }
    }

    // Tampilkan form edit
    public function edit($nim)
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_by_nim($nim);
        $this->load->view('templates/header');
        $this->load->view('CRUD/edit', $data);
        $this->load->view('templates/footer');
    }

    // UPDATE - proses update data
   public function update()
{
    $nim_lama = $this->input->post('nim_lama');
    $nim_baru = $this->input->post('nim_baru');

    $data = [
        'nim' => $nim_baru,
    ];

    $this->Mahasiswa_model->update($nim_lama, $data);
    $this->session->set_flashdata('message', 'NIM berhasil diupdate!');
    redirect('crud');
}

    // DELETE - hapus data
    public function hapus($nim)
    {
        $this->Mahasiswa_model->delete($nim);
        $this->session->set_flashdata('message', 'Data berhasil dihapus!');
        redirect('crud');
    }
}
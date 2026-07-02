<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Page extends CI_Controller
{
    public function profile()
    {
        $data['title']    = 'Profile';
        $data['name']     = 'Syariska Indry';
        $data['subtitle'] = 'Cyber Security Enthusiast';

        $this->load->view('templates/header', $data);
        $this->load->view('profile_content');
        $this->load->view('templates/footer');
    }

    public function skills()
    {
        $data['title']    = 'Skills & Experience';
        $data['name']     = 'Syariska Indry';
        $data['subtitle'] = 'Skill & Pengalaman yang saya miliki';

        $this->load->view('templates/header', $data);
        $this->load->view('skills_content');
        $this->load->view('templates/footer');
    }
}
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PublicWarga extends CI_Controller
{
    public function index() // Dashboard
    {
        $this->load->view('public_dashboard');
    }

    public function laporankas()
    {
        $this->load->model('m_kas');
        $data['kas'] = $this->m_kas->getKas();
        $data['masuk'] = $this->m_kas->getKasMasuk();
        $data['keluar'] = $this->m_kas->getKasKeluar();
        $this->load->view('public_laporankas', $data);
    }

    public function datawarga()
    {
        $this->load->model('m_kas');
        $data['warga'] = $this->m_kas->getWarga();
        $this->load->view('public_datawarga', $data);
    }
} 
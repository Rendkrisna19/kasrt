<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KasBayar extends CI_Controller
{
    public function index()
    {
        $this->load->model('M_kas');
        $data['judul'] = 'Warga Sudah Bayar Kas';
        $data['masuk'] = $this->M_kas->getKasMasuk();
        $data['warga'] = $this->M_kas->getWarga();
        $username = $this->session->userdata('username');
        $data['user'] = $this->db->get_where('users', ['username' => $username])->row_array();
        $this->load->view('include/header', $data);
        $this->load->view('admin/warga_bayar', $data);
        $this->load->view('include/footer');
    }

    public function add()
    {
        $data = [
            'idWarga' => $this->input->post('idWarga'),
            'keterangan' => 'Pembayaran kas warga',
            'tanggal' => $this->input->post('tanggal'),
            'jumlah' => $this->input->post('jumlah'),
            'jenis' => 'masuk',
        ];
        $this->load->model('M_kas');
        $this->M_kas->saveKas($data);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Data pembayaran berhasil ditambahkan!</div>');
        redirect('KasBayar');
    }

    public function edit()
    {
        $idKas = $this->input->post('idKas');
        $data = [
            'idWarga' => $this->input->post('idWarga'),
            'tanggal' => $this->input->post('tanggal'),
            'jumlah' => $this->input->post('jumlah'),
        ];
        $this->load->model('M_kas');
        $this->M_kas->updateKas($data, $idKas);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Data pembayaran berhasil diupdate!</div>');
        redirect('KasBayar');
    }

    public function delete($idKas)
    {
        $this->load->model('M_kas');
        $this->M_kas->delKas($idKas);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Data pembayaran berhasil dihapus!</div>');
        redirect('KasBayar');
    }
} 
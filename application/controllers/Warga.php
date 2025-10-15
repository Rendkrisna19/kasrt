<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Warga extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_kas', 'm_kas');
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    /** Guard sederhana */
    private function require_login()
    {
        $username = $this->session->userdata('username');
        if (!$username) {
            redirect('auth');
            exit;
        }
        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        if (!$user) {
            redirect('auth');
            exit;
        }
        return $user;
    }

    /** Builder alert HTML (Bootstrap-like) */
    private function make_alert($text, $type = 'success')
    {
        $type = in_array($type, ['success','danger','warning','info']) ? $type : 'success';
        return
            '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">'
            . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') .
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
             </button>
             </div>';
    }

    /** Flash spesifik halaman Warga (dikunci ke controller= Warga, method = index) */
    private function flash_here($html)
    {
        $this->session->set_flashdata('message_ctx', [
            'class'  => 'warga',
            'method' => 'index',
            'html'   => $html,
        ]);
    }

    public function index()
    {
        $user = $this->require_login();

        $data = [
            'menu'   => 'warga',
            'judul'  => 'Data Warga',
            'user'   => $user,
            'warga'  => $this->m_kas->getWarga(),
        ];

        // Render per role (view berbeda, header sama saja kalau bisa diseragamkan)
        if ((int)$user['role_id'] === 1) {
            $this->load->view('include/header', $data);
            $this->load->view('admin/warga', $data);
            $this->load->view('include/footer');
        } elseif ((int)$user['role_id'] === 3) {
            $this->load->view('include/header_1', $data);
            $this->load->view('bendahara/warga', $data);
            $this->load->view('include/footer');
        } elseif ((int)$user['role_id'] === 2) {
            $this->load->view('include/header_1', $data);
            $this->load->view('rt/warga', $data);
            $this->load->view('include/footer');
        } else {
            $this->load->view('include/header_warga', $data);
            $this->load->view('warga/warga', $data);
            $this->load->view('include/footer');
        }
    }

    public function addWarga()
    {
        $this->require_login();

        $data = [
            'nik'           => $this->input->post('nik', true),
            'nama'          => $this->input->post('nama', true),
            'jekel'         => $this->input->post('jekel', true),
            'tempat_lahir'  => $this->input->post('tempat_lahir', true),
            'tanggal_lahir' => $this->input->post('tanggal_lahir', true),
            'alamat'        => $this->input->post('alamat', true),
        ];

        // Validasi minimal
        if (empty($data['nik']) || empty($data['nama'])) {
            $this->flash_here($this->make_alert('NIK dan Nama wajib diisi.', 'danger'));
            return redirect(site_url('warga'));
        }

        $this->m_kas->saveWarga($data);
        $this->flash_here($this->make_alert('Data berhasil ditambahkan!', 'success'));
        return redirect(site_url('warga'));
    }

    public function editWarga()
    {
        $this->require_login();

        $idWarga = (int)$this->input->post('idWarga');
        if ($idWarga <= 0) {
            $this->flash_here($this->make_alert('ID tidak valid.', 'danger'));
            return redirect(site_url('warga'));
        }

        $data = [
            'nik'           => $this->input->post('nik', true),
            'nama'          => $this->input->post('nama', true),
            'jekel'         => $this->input->post('jekel', true),
            'tempat_lahir'  => $this->input->post('tempat_lahir', true),
            'tanggal_lahir' => $this->input->post('tanggal_lahir', true),
            'alamat'        => $this->input->post('alamat', true),
        ];

        $this->m_kas->updateWarga($data, $idWarga);
        $this->flash_here($this->make_alert('Data berhasil diupdate!', 'success'));
        return redirect(site_url('warga'));
    }

    public function delWarga($idWarga)
    {
        $this->require_login();

        $this->m_kas->delWarga((int)$idWarga);
        $this->flash_here($this->make_alert('Data berhasil dihapus!', 'success'));
        return redirect(site_url('warga'));
    }

    public function lapWarga()
    {
        $this->require_login();

        $data = [
            'judul'  => 'Laporan Data Warga',
            'query'  => $this->m_kas->getWarga(),
            'konten' => 'lap_warga',
        ];
        $this->load->view('laporan/lap_warga', $data);
    }
}

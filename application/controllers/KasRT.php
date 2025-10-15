<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KasRT extends CI_Controller
{
    public $m_kas;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_kas', 'm_kas');
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    /* ===========================
       Helpers
    ============================*/
    private function require_login()
    {
        $username = $this->session->userdata('username');
        if (!$username) redirect('auth');

        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        if (!$user) redirect('auth');

        return $user;
    }

    private function redirect_by_role_and_jenis($role_id, $jenis)
    {
        $isMasuk = (strtolower((string)$jenis) === 'masuk');
        if ($isMasuk) {
            redirect('KasRT');
        } else {
            redirect('KasRT/kasKeluar');
        }
    }

    /* ===========================
       Kas Masuk (default index)
    ============================*/
    public function index($idKas = null)
    {
        $user = $this->require_login();

        if ($idKas) {
            $data['kas'] = $this->m_kas->getKas($idKas);
            $this->load->view('kas_detail', $data);
            return;
        }

        $data['menu']  = 'Kas Masuk';
        $data['judul'] = 'Kas Masuk';
        $data['user']  = $user;

        $data['ttl']   = $this->m_kas->TotalMasuk();
        $data['masuk'] = $this->m_kas->getKasMasuk();

        if ((int)$user['role_id'] === 1) {
            $this->load->view('include/header', $data);
            $this->load->view('admin/kasMasuk', $data);
            $this->load->view('include/footer');
        } else if ((int)$user['role_id'] === 3) {
            $this->load->view('include/header_1', $data);
            $this->load->view('bendahara/kasMasuk', $data);
            $this->load->view('include/footer');
        } else {
            $this->load->view('include/header_1', $data);
            $this->load->view('rt/kasMasuk', $data);
            $this->load->view('include/footer');
        }
    }

    /* ===========================
       Kas Keluar
    ============================*/
    public function kasKeluar()
    {
        $user = $this->require_login();

        $data['menu']   = 'Kas Keluar';
        $data['judul']  = 'Kas Keluar';
        $data['user']   = $user;
        $data['ttl']    = $this->m_kas->TotalKeluar();
        $data['keluar'] = $this->m_kas->getKasKeluar();

        if ((int)$user['role_id'] === 1) {
            $this->load->view('include/header', $data);
            $this->load->view('admin/kasKeluar', $data);
            $this->load->view('include/footer');
        } else if ((int)$user['role_id'] === 3) {
            $this->load->view('include/header_1', $data);
            $this->load->view('bendahara/kasKeluar', $data);
            $this->load->view('include/footer');
        } else {
            $this->load->view('include/header_1', $data);
            $this->load->view('rt/kasKeluar', $data);
            $this->load->view('include/footer');
        }
    }

    /* ===========================
       Create (tanpa notifikasi)
    ============================*/
    public function addKas()
    {
        $user = $this->require_login();

        $data = [
            'keterangan' => $this->input->post('keterangan', true),
            'tanggal'    => $this->input->post('tanggal', true),
            'jumlah'     => (int)$this->input->post('jumlah', true),
            'jenis'      => $this->input->post('jenis', true), // 'masuk' / 'keluar'
        ];

        // Jika input tidak valid, tetap redirect tanpa alert
        if (!$data['keterangan'] || !$data['tanggal'] || $data['jumlah'] <= 0 || !$data['jenis']) {
            $this->redirect_by_role_and_jenis($user['role_id'], $data['jenis'] ?: 'masuk');
            return;
        }

        $this->m_kas->saveKas($data);

        $this->redirect_by_role_and_jenis($user['role_id'], $data['jenis']);
    }

    /* ===========================
       Update (tanpa notifikasi)
    ============================*/
    public function editKas()
    {
        $user  = $this->require_login();
        $idKas = (int)$this->input->post('idKas');

        if ($idKas <= 0) {
            redirect('KasRT');
            return;
        }

        $old = $this->m_kas->getKas($idKas);

        $jenisInput = $this->input->post('jenis', true);
        $jenisFinal = $jenisInput ? strtolower($jenisInput) : (isset($old->jenis) ? strtolower($old->jenis) : 'masuk');

        $data = [
            'keterangan' => $this->input->post('keterangan', true),
            'tanggal'    => $this->input->post('tanggal', true),
            'jumlah'     => (int)$this->input->post('jumlah', true),
            'jenis'      => $jenisFinal,
        ];

        $this->m_kas->updateKas($data, $idKas);

        $this->redirect_by_role_and_jenis($user['role_id'], $jenisFinal);
    }

    /* ===========================
       Delete (tanpa notifikasi)
    ============================*/
    public function delKas($idKas)
    {
        $user = $this->require_login();

        $row   = $this->m_kas->getKas($idKas);
        $jenis = $row && isset($row->jenis) ? strtolower($row->jenis) : 'masuk';

        $this->m_kas->delKas($idKas);

        $this->redirect_by_role_and_jenis($user['role_id'], $jenis);
    }

    /* ===========================
       Laporan
    ============================*/
    public function laporan()
    {
        $user = $this->require_login();

        $data['menu']   = 'Laporan';
        $data['judul']  = 'Laporan Kas RT';
        $data['user']   = $user;

        $data['kas']    = $this->m_kas->getKas();
        $data['masuk']  = $this->m_kas->TotalMasuk();
        $data['keluar'] = $this->m_kas->TotalKeluar();

        if ((int)$user['role_id'] === 1) {
            $this->load->view('include/header', $data);
            $this->load->view('admin/laporan', $data);
            $this->load->view('include/footer');
        } else if ((int)$user['role_id'] === 3) {
            $this->load->view('include/header_1', $data);
            $this->load->view('bendahara/laporan', $data);
            $this->load->view('include/footer');
        } else if ((int)$user['role_id'] === 2) {
            $this->load->view('include/header_1', $data);
            $this->load->view('rt/laporan', $data);
            $this->load->view('include/footer');
        } else {
            $this->load->view('include/header_warga', $data);
            $this->load->view('warga/laporan', $data);
            $this->load->view('include/footer');
        }
    }

    public function lapKas()
    {
        $this->require_login();

        $data['judul']  = 'Laporan Data Kas RT002';
        $data['kas']    = $this->m_kas->getKas();
        $data['kredit'] = $this->m_kas->kredit();
        $data['masuk']  = $this->m_kas->TotalMasuk();
        $data['keluar'] = $this->m_kas->TotalKeluar();
        $data['konten'] = 'lap_kas';

        $this->load->view('laporan/lap_kas', $data);
    }
}

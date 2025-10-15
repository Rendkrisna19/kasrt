<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public $m_auth;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth', 'm_auth');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
    }

    /* ===========================
       Helpers (alert & flash konteks)
    ============================*/
    private function make_alert($text, $type = 'success')
    {
        $type = in_array($type, ['success','danger','warning','info']) ? $type : 'success';
        return '<div class="alert alert-'.$type.' alert-dismissible fade show" role="alert">'
             . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') .
             '<button type="button" class="close" data-dismiss="alert" aria-label="Close">
                 <span aria-hidden="true">&times;</span>
              </button></div>';
    }

    private function flash_for($class, $method, $htmlAlert)
    {
        $this->session->set_flashdata('message_ctx', [
            'class'  => strtolower($class),
            'method' => strtolower($method),
            'html'   => $htmlAlert,
        ]);
    }

    /* ===========================
       Login page
    ============================*/
    public function index()
    {
        if ($this->session->userdata('username')) {
            return redirect('admin/user');
        }

        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $data['menu']  = 'login';
            $data['judul'] = 'Login Page';
            $this->load->view('login', $data);
        } else {
            $this->_cekLogin();
        }
    }

    private function _cekLogin()
    {
        $username = (string)$this->input->post('username');
        $pass     = (string)$this->input->post('password');

        $user = $this->db->get_where('users', ['username' => $username])->row_array();

        if ($user) {
            if ((int)$user['is_active'] === 1) {
                if (password_verify($pass, $user['password'])) {

                    // Batasi: hanya admin (role_id=1)
                    if ((int)$user['role_id'] !== 1) {
                        $this->flash_for('auth','index', $this->make_alert('Akses hanya untuk admin/pengurus RT!', 'danger'));
                        return redirect('auth');
                    }

                    $this->session->set_userdata([
                        'username' => $user['username'],
                        'role_id'  => (int)$user['role_id'],
                    ]);
                    return redirect('admin');

                } else {
                    $this->flash_for('auth','index', $this->make_alert('Wrong password!', 'danger'));
                    return redirect('auth');
                }
            } else {
                $this->flash_for('auth','index', $this->make_alert('Username is not activating!', 'danger'));
                return redirect('auth');
            }
        } else {
            $this->flash_for('auth','index', $this->make_alert('Username is not registered!', 'danger'));
            return redirect('auth');
        }
    }

    /* ===========================
       Logout (silent)
    ============================*/
    public function logout()
    {
        $this->session->unset_userdata(['username','role_id']);
        $this->session->sess_regenerate(TRUE);
        return redirect('auth');
    }

    /* ===========================
       CRUD User (admin/user)
    ============================*/
    public function addUser()
    {
        $this->form_validation->set_rules('user', 'Full Name', 'trim|required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[5]|matches[password1]');
        $this->form_validation->set_rules('password1','Password Confirmation','trim|required|min_length[5]|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->flash_for('admin','user', $this->make_alert('Username must be unique!', 'warning'));
            return redirect('admin/user');
        }

        $data = [
            'user'      => htmlspecialchars($this->input->post('user', TRUE)),
            'username'  => htmlspecialchars($this->input->post('username', TRUE)),
            'password'  => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'img'       => 'avatar.png',
            'role_id'   => 4,
            'is_active' => 1,
            'email'     => htmlspecialchars($this->input->post('email', TRUE) ?? ''),
        ];
        $this->m_auth->save($data);

        $this->flash_for('admin','user', $this->make_alert('Congratulation, account created successfully!', 'success'));
        return redirect('admin/user');
    }

    public function editUser()
    {
        $usernameSess = $this->session->userdata('username');
        if (!$usernameSess) return redirect('auth');

        $userLogin = $this->db->get_where('users', ['username' => $usernameSess])->row_array();

        $this->form_validation->set_rules('user', 'Full name', 'trim|required');
        if ($this->form_validation->run() == FALSE) {
            return redirect('admin/user');
        }

        // Upload foto (opsional)
        $upload_img = $_FILES['img']['name'] ?? '';
        if (!empty($upload_img)) {
            $config = [
                'upload_path'   => FCPATH.'assets/profil/',
                'allowed_types' => 'jpg|gif|png|jpeg|JPG|PNG',
                'max_size'      => 1024,
            ];
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('img')) {
                $def_img = $userLogin['img'] ?? 'avatar.png';
                if (!empty($def_img) && $def_img !== 'avatar.png' && file_exists(FCPATH.'assets/profil/'.$def_img)) {
                    @unlink(FCPATH.'assets/profil/'.$def_img);
                }
                $new_img = $this->upload->data('file_name');
                $this->db->set('img', $new_img);
            } else {
                $this->flash_for('admin','user', $this->make_alert($this->upload->display_errors('', ''), 'danger'));
                return redirect('admin/user');
            }
        }

        $data = [
            'user'      => htmlspecialchars($this->input->post('user', TRUE)),
            'username'  => htmlspecialchars($this->input->post('username', TRUE)),
            'role_id'   => (int) $this->input->post('role_id', TRUE),
            'is_active' => (int) $this->input->post('is_active', TRUE),
            'email'     => htmlspecialchars($this->input->post('email', TRUE) ?? ''),
        ];
        $id = (int)$this->input->post('user_id');
        $this->m_auth->update($data, $id);

        $this->flash_for('admin','user', $this->make_alert('User updated successfully!', 'success'));
        return redirect('admin/user');
    }

    public function delUser($id)
    {
        $this->m_auth->delete((int)$id);
        $this->flash_for('admin','user', $this->make_alert('User deleted successfully!', 'success'));
        return redirect('admin/user');
    }

    /* ===========================
       Change Password
    ============================*/
    public function changePassword()
    {
        $username = $this->session->userdata('username');
        if (!$username) return redirect('auth');

        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        if (!$user) return redirect('auth');

        $this->form_validation->set_rules('current_password', 'Current Password', 'trim|required');
        $this->form_validation->set_rules('new_password1',    'New Password',     'trim|required|min_length[5]|matches[new_password2]');
        $this->form_validation->set_rules('new_password2',    'Confirm Password', 'trim|required|matches[new_password1]');

        $role = (int)($user['role_id'] ?? 0);
        $redirectMap = [
            1 => 'admin',
            3 => 'users/bendahara',
            2 => 'users',
            4 => 'users/warga',
        ];
        $target = $redirectMap[$role] ?? 'admin';

        if ($this->form_validation->run() == FALSE) {
            return redirect($target);
        }

        $current_password = (string)$this->input->post('current_password');
        $new_password     = (string)$this->input->post('new_password1');

        if (!password_verify($current_password, $user['password'])) {
            $this->flash_for(explode('/', $target)[0], explode('/', $target)[1] ?? 'index', $this->make_alert('Wrong current password!', 'danger'));
            return redirect($target);
        }

        if ($current_password === $new_password) {
            $this->flash_for(explode('/', $target)[0], explode('/', $target)[1] ?? 'index', $this->make_alert('New password must be different from current password!', 'danger'));
            return redirect($target);
        }

        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $this->db->set('password', $password_hash)
                 ->where('username', $username)
                 ->update('users');

        $this->flash_for(explode('/', $target)[0], explode('/', $target)[1] ?? 'index', $this->make_alert('Password changed successfully', 'success'));
        return redirect($target);
    }

    /* ==========================================================
       FORGOT PASSWORD (MANUAL):
       Step 1: Masukkan username -> jika ada, tampilkan form set password
       Step 2: Submit password baru + konfirmasi -> update DB
    ===========================================================*/

    // STEP 1: Terima username dari modal login
    public function forgotPassword()
    {
        $username = trim((string)$this->input->post('username'));
        if ($username === '') {
            $this->flash_for('auth','index', $this->make_alert('Username wajib diisi!', 'danger'));
            return redirect('auth');
        }

        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        if (!$user) {
            // Username tidak ditemukan
            $this->flash_for('auth','index', $this->make_alert('Username tidak ditemukan!', 'danger'));
            return redirect('auth');
        }

        // Username valid -> tampilkan page form set password baru
        $data['username'] = $user['username'];
        $this->load->view('auth/reset_password_manual', $data);
    }

    // STEP 2: Terima password baru + konfirmasi, update DB
    public function setNewPassword()
    {
        $this->form_validation->set_rules('username',      'Username',       'trim|required');
        $this->form_validation->set_rules('new_password1', 'New Password',   'trim|required|min_length[5]|matches[new_password2]');
        $this->form_validation->set_rules('new_password2', 'Confirm Password','trim|required|matches[new_password1]');

        if ($this->form_validation->run() === FALSE) {
            // Kirim balik ke halaman form reset dengan error
            $data['username'] = $this->input->post('username');
            $data['errors']   = validation_errors();
            return $this->load->view('auth/reset_password_manual', $data);
        }

        $username    = (string)$this->input->post('username');
        $newPassword = (string)$this->input->post('new_password1');

        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        if (!$user) {
            $this->flash_for('auth','index', $this->make_alert('User tidak valid.', 'danger'));
            return redirect('auth');
        }

        // Update password
        $password_hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->set('password', $password_hash)
                 ->where('username', $username)
                 ->update('users');

        // Sukses
        $this->flash_for('auth','index', $this->make_alert('Password berhasil diubah. Silakan login dengan password baru.', 'success'));
        return redirect('auth');
    }
}

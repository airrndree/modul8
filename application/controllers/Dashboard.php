<?php
class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Donation_model');
    }

    public function index() {
        if (!$this->session->userdata('logged_in')) {
            $this->load->view('login_view');
        } else {
            $data['donations'] = $this->Donation_model->get_all();
            $this->load->view('dashboard_view', $data);
        }
    }

    public function login() {
    $user = $this->input->post('username');
    $pass = $this->input->post('password');

    // Pakai hash baru ini biar admin123 jalan
    if ($user == 'admin' && password_verify($pass, '$2y$10$Nu35w4pteLfc7BDCIkDPkecjw8wsH8Y2GMfIewUbXLT7zzW6WOxwq')) {
        $this->session->set_userdata('logged_in', true);
        redirect('dashboard');
    } else {
        // Biar Kak Rea sadar, kita kasih tanda error UX-nya
        echo "<script>alert('Username atau Password Salah!'); window.location.href='".base_url()."';</script>";
    }
}

    public function logout() {
        $this->session->sess_destroy();
        redirect('dashboard');
    }

    public function save() {
        $id = $this->input->post('id');
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $this->load->library('upload', $config);

        $data = [
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'target_dana' => $this->input->post('target_dana')
        ];

        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $data['gambar'] = $fileData['file_name'];
        }

        if ($id) {
            $this->Donation_model->update($id, $data);
        } else {
            $this->Donation_model->insert($data);
        }
        redirect('dashboard');
    }

    public function delete($id) {
        $this->Donation_model->delete($id);
        redirect('dashboard');
    }
}
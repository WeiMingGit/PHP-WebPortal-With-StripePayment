<?php

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('UserModel');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->helper('form');
    }

    public function login() {
        $this->load->view('login');
    }

    public function process() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $userResult = $this->UserModel->login($username, $password);

        if($userResult["status"]) {
            $user = $userResult["data"];

            $this->session->set_userdata([
                'user_id' => $user->id,
                'username' => $user->username,
                'display_name' => $user->display_name,
                'role' => $user->role,
                'logged_in' => true
            ]);
            redirect('auth/dashboard');
        } else {
            $data['error'] = $userResult['data'];
            $this->load->view('login', $data);
        }
    }

    public function dashboard() {
        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $data = [
            'user_id' => $this->session->userdata('user_id'),
            'username' => $this->session->userdata('username'),
            'display_name' => $this->session->userdata('display_name'),
        ];

        $this->load->view('dashboard', $data);

    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}

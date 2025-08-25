<?php

class Users extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('UserModel');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index() {
        $data['users'] = $this->UserModel->get_all();
        $data['content'] = $this->load->view('users/index', $data, true);
        $this->load->view('dashboard', $data);
    }

    public function add() {
        $this->form_validation->set_rules('username', 'Username', 'required|max_length[50]|callback_check_username_unique');
        $this->form_validation->set_rules('display_name', 'Display Name', 'required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[255]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('role', 'Role', 'required|max_length[50]');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('users/add', [], true);
            $this->load->view('dashboard', $data);
        } else {
            $insert_data = [
                'username' => $this->input->post('username'),
                'role' => $this->input->post('role'),
                'display_name' => $this->input->post('display_name'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->UserModel->insert($insert_data);
            $this->session->set_flashdata('success', 'User created successfully!');
            redirect('users');
        }
    }

    public function edit($id) {
        $user = $this->UserModel->get_by_id($id);
        if (!$user) {
            $this->session->set_flashdata('error', 'User not found!');
            redirect('users');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|max_length[50]|callback_check_username_unique['.$id.']');
        $this->form_validation->set_rules('display_name', 'Display Name', 'required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email|max_length[255]');
        $this->form_validation->set_rules('role', 'Role', 'required|max_length[50]');

        if ($this->form_validation->run() == FALSE) {
            $data['user'] = $user;
            $data['content'] = $this->load->view('users/edit', $data, true);
            $this->load->view('dashboard', $data);
        } else {
            $update_data = [
                'username' => $this->input->post('username'),
                'display_name' => $this->input->post('display_name'),
                'email' => $this->input->post('email')
            ];
            $password = $this->input->post('password');
            if (!empty($password)) {
                $update_data['password'] = password_hash($password, PASSWORD_BCRYPT);
            }
            $this->UserModel->update($id, $update_data);
            $this->session->set_flashdata('success', 'User updated successfully!');
            redirect('users');
        }
    }

    public function delete($id) {
        $this->UserModel->delete($id);
        $this->session->set_flashdata('success', 'User deleted successfully!');
        redirect('users');
    }

    public function check_username_unique($username, $id = null) {
        if (!$this->UserModel->is_username_unique($username, $id)) {
            $this->form_validation->set_message('check_username_unique', 'The {field} is already taken.');
            return FALSE;
        }
        return TRUE;
    }

}

<?php

class Products extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('ProductModel');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index() {
        $data['products'] = $this->ProductModel->get_all();
        $data['content'] = $this->load->view('products/index', $data, true);
        $this->load->view('dashboard', $data);
    }

    public function add() {
        $this->form_validation->set_rules('code', 'Code', 'required|callback_check_code_unique');
        $this->form_validation->set_rules('name', 'Name', 'required|max_length[100]');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');
        $this->form_validation->set_rules('uom', 'UOM', 'required|max_length[50]');
        $this->form_validation->set_rules('description', 'Description', 'max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $data['content'] = $this->load->view('products/add', [], true);
            $this->load->view('dashboard', $data);
        } else {
            $insert_data = [
                'code' => $this->input->post('code'),
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'uom' => $this->input->post('uom'),
                'description' => $this->input->post('description'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->ProductModel->insert($insert_data);
            $this->session->set_flashdata('success', 'Product created successfully!');
            redirect('products');
        }
    }

    public function edit($id) {
        $product = $this->ProductModel->get_by_id($id);
        if (!$product) {
            $this->session->set_flashdata('error', 'Product not found!');
            redirect('products');
        }

        $this->form_validation->set_rules('code', 'Code', 'required|callback_check_code_unique['.$id.']');
        $this->form_validation->set_rules('name', 'Name', 'required|max_length[100]');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');
        $this->form_validation->set_rules('uom', 'UOM', 'required|max_length[50]');
        $this->form_validation->set_rules('description', 'Description', 'max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $data['product'] = $product;
            $data['content'] = $this->load->view('products/edit', $data, true);
            $this->load->view('dashboard', $data);
        } else {
            $update_data = [
                'code' => $this->input->post('code'),
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'uom' => $this->input->post('uom'),
                'description' => $this->input->post('description')
            ];

            $this->ProductModel->update($id, $update_data);
            $this->session->set_flashdata('success', 'Product updated successfully!');
            redirect('products');
        }
    }

    public function delete($id) {
        $this->ProductModel->delete($id);
        $this->session->set_flashdata('success', 'Product deleted successfully!');
        redirect('products');
    }

    public function check_code_unique($code, $id = null) {
        if (!$this->ProductModel->is_code_unique($code, $id)) {
            $this->form_validation->set_message('check_code_unique', 'The {field} is already taken.');
            return FALSE;
        }
        return TRUE;
    }
}

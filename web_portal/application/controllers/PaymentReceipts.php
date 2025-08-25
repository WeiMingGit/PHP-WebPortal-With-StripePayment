<?php

class PaymentReceipts extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index()
    {
        $data['content'] = $this->load->view('payment_receipts/index', null, true);
        $this->load->view('dashboard', $data);
    }
}

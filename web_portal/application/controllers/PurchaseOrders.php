<?php

require_once FCPATH . 'vendor/autoload.php';

class PurchaseOrders extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('ProductModel');
        $this->load->model('PurchaseOrderModel');
        $this->load->model('PurchaseOrderDetailModel');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper('url');

        if(!$this->session->userdata('logged_in')) redirect('auth/login');
    }

    public function index() {
        $data['purchase_orders'] = $this->PurchaseOrderModel->get_all();
        $data['content'] = $this->load->view('purchase_orders/index', $data, true);
        $this->load->view('dashboard', $data);
    }

    public function add() {
        $this->load->model('PurchaseOrderModel');
        $this->load->model('PurchaseOrderDetailModel');

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $address = $this->input->post('address');
            $remarks = $this->input->post('remarks');
            $products = $this->input->post('products');
            
            $products = array_filter($products, function($p) {
                return isset($p['qty']) && $p['qty'] > 0;
            });

            if (empty($products)) {
                $data['error'] = 'Please enter quantity for at least one product.';
                $data['address'] = $address;
                $data['remarks'] = $remarks;
                $data['products'] = $this->ProductModel->get_all();
                $this->load->view('dashboard', [
                    'content' => $this->load->view('purchase_orders/add', $data, true)
                ]);
                return;
                
            } else {
                $grand_total = 0;
                $details = [];
                foreach ($products as $p) {
                    $sub_total = $p['price'] * $p['qty'];
                    $grand_total += $sub_total;

                    $details[] = [
                        'product_code' => $p['code'],
                        'product_name' => $p['name'],
                        'description'  => $p['description'],
                        'qty'          => $p['qty'],
                        'price'        => $p['price'],
                        'sub_total'    => $sub_total,
                    ];
                }

                $po_data = [
                    'code'       => 'PO-' . time(),
                    'user_id'    => $this->session->userdata('user_id'),
                    'address'    => $address,
                    'remarks'    => $remarks,
                    'grand_total'=> $grand_total,
                    'payment_status'     => 'Not Paid'
                ];
                $this->PurchaseOrderModel->insert($po_data);
                $purchase_order_id = $this->db->insert_id();

                foreach ($details as &$d) {
                    $d['purchase_order_id'] = $purchase_order_id;
                }
                $this->PurchaseOrderDetailModel->insert_batch($details);

                $this->session->set_flashdata('new_po_id', $purchase_order_id);
                redirect('purchase_orders');
            }
        }

        $this->load->model('ProductModel');
        $data['products'] = $this->ProductModel->get_all();
        $data['content'] = $this->load->view('purchase_orders/add', $data, true);
        $this->load->view('dashboard', $data);
    }

    public function get_summary_ajax($po_id)
    {
        $summary = $this->PurchaseOrderModel->get_summary($po_id);
        echo json_encode($summary);

    }

    


}

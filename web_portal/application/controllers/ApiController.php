<?php

require_once FCPATH . 'vendor/autoload.php';

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Charge;

class ApiController extends CI_Controller {

    private $stripeSecret;

    public function __construct() {
        parent::__construct();

        $this->load->database();
        $this->load->model('UserModel');
        $this->load->model('PurchaseOrderModel');

        $stripeSecret = $this->config->item('stripe_secret_key');
        Stripe::setApiKey($stripeSecret);
    }

    private function authenticate() {
        $username = $this->input->get_post('username', TRUE);
        $password = $this->input->get_post('password', TRUE);

        if (!$username || !$password) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['error' => 'Username and password required']))
                ->_display();
        }

        $userResult = $this->UserModel->login($username, $password);

        if (!$userResult["status"]) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(401)
                ->set_output(json_encode(['error' => 'Invalid credentials']))
                ->_display();
        }
        else{
            return $userResult["data"];
        }

    }

    public function get_receipt() {
        $user = $this->authenticate();

        if($user){

            $poData = $this->PurchaseOrderModel->get_all_stripe_payment_id();
            $receipts = [];

            foreach ($poData as $po) {
                $intent_id = $po['stripe_payment_intent_id'];
                $purchase_order_no = $po['code'];

                try {
                
                    $paymentIntent = PaymentIntent::retrieve($intent_id);
                    if (!empty($paymentIntent)) {
                        $latestChargeId = $paymentIntent->latest_charge;
                        $charge = Charge::retrieve($latestChargeId);
                        $receipts[] = [
                            'intent_id'   => $intent_id,
                            'purchase_order_no'   => $purchase_order_no,
                            'amount'      => number_format($charge->amount / 100, 2),
                            'currency'    => strtoupper($charge->currency),
                            'status'      => $charge->status,
                            'receipt_url' => $charge->receipt_url ?? '',
                            'created'     => date('Y-m-d H:i:s', $charge->created)
                        ];
                    }
                } catch (\Exception $e) {
                    log_message('error', 'intent id === ' . print_r($e, true));
                }
            }
    
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['data' => $receipts]));
        }
        
    }

    public function get_invoice() {
        $user = $this->authenticate();

        if($user){
            $data['purchase_orders'] = $this->PurchaseOrderModel->get_all();
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['data' => $data['purchase_orders']]));
        }

       
    }
}

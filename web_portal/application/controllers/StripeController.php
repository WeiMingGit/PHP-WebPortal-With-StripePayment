<?php
require_once FCPATH . 'vendor/autoload.php';

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Charge;
use Stripe\Webhook;
use Dompdf\Dompdf;

class StripeController extends CI_Controller {

    private $stripeSecret;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('PurchaseOrderModel');
        $stripeSecret = $this->config->item('stripe_secret_key');
        Stripe::setApiKey($stripeSecret);
    }

    public function checkout($po_id)
    {
        $po = $this->PurchaseOrderModel->get_by_id($po_id);
        if (!$po) {
            show_error('Purchase Order not found', 404);
        }

        $data['po'] = $po;
        $this->load->view('stripe/checkout', $data);
    }

    public function create_payment_intent()
    {
        $po_id = $this->input->post('po_id');
        $po = $this->PurchaseOrderModel->get_by_id($po_id);

        if (!$po) {
            echo json_encode(['error' => 'Purchase order not found']);
            return;
        }

        try {
            $amount_cents = intval($po->grand_total * 100); 

            $paymentIntent = PaymentIntent::create([
                'amount' => $amount_cents,
                'currency' => 'usd',
            ]);

            $this->PurchaseOrderModel->update($po_id, [
                'stripe_payment_intent_id' => $paymentIntent->id,
                'payment_status' => 'Paid'
            ]);

            echo json_encode(['client_secret' => $paymentIntent->client_secret]);

        } catch (\Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function view_receipt($po_id)
    {

        $po = $this->PurchaseOrderModel->get_by_id($po_id);

        if (!$po || empty($po->stripe_payment_intent_id)) {
            show_error('No receipt found for this order.');
            return;
        }

        try {
            $paymentIntent = PaymentIntent::retrieve($po->stripe_payment_intent_id);
            $latestChargeId = $paymentIntent->latest_charge;

            $charge = Charge::retrieve($latestChargeId);

            echo json_encode([
                'status'         => 'success',
                'po_number'      => $po->code,
                'amount'         => number_format($paymentIntent->amount / 100, 2),
                'currency'       => strtoupper($paymentIntent->currency),
                'payment_status' => ucfirst($paymentIntent->status),
                'card_brand'     => $charge ? $charge->payment_method_details->card->brand : 'N/A',
                'card_last4'     => $charge ? $charge->payment_method_details->card->last4 : 'N/A',
                'receipt_url'    => $charge && !empty($charge->receipt_url) ? $charge->receipt_url : ''
            ]);

        } catch (ApiErrorException $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Stripe error: ' . $e->getMessage()
            ]);
        }
    }


    public function webhook()
    {
        $this->load->library('email');

        $headers = getallheaders();

        $input = @file_get_contents("php://input");

        $sig_header = null;

        if (isset($_SERVER['HTTP_STRIPE_SIGNATURE'])) {
            $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
        } elseif (function_exists('getallheaders')) {
            $headers = getallheaders();
            if (isset($headers['Stripe-Signature'])) {
                $sig_header = $headers['Stripe-Signature'];
            }
        }

        if (!$sig_header) {
            http_response_code(400);
            exit();
        }

        $endpoint_secret = 'whsec_EJuZHx9ZfLpQYEk61Z6e8TyBVRkUu7Du';

        try {
            $event = Webhook::constructEvent(
                $input,
                $sig_header,
                $endpoint_secret
            );
        } catch (\Exception $e) {
            http_response_code(400);
            exit('Invalid payload '. $e->getMessage());
        }

        if ($event->type === 'payment_intent.succeeded') {
            $paymentIntent = $event->data->object;

            $latestChargeId = $paymentIntent->latest_charge;

            $charge = Charge::retrieve($latestChargeId);

            $receipt_url = $charge->receipt_url ?? '';

            if ($receipt_url) {
                $html = file_get_contents($receipt_url);
                $html = preg_replace('/<img[^>]*alt="Visa"[^>]*>/i', '<span>Visa</span>', $html);
                
                $dompdf = new Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $pdf_content = $dompdf->output();
            }

            $paymentIntent = $event->data->object;

            $smtp_user = $this->config->item('smtp_user');
            $recipient_email = $this->PurchaseOrderModel->get_purchase_order_email_by_stripe_payment_id($paymentIntent->id);
            $this->email->from($smtp_user, 'Web Portal');
            $this->email->to($recipient_email);
            $this->email->subject('Payment Successful');

            $message = "
                Hello,<br><br>
                Your payment of <b>" . number_format($paymentIntent->amount / 100, 2) . " " . strtoupper($paymentIntent->currency) . "</b> was successful.<br>
                Please find your receipt attached.<br><br>
                Thank you!
            ";

            $this->email->message($message);

            if ($pdf_content) {
                $this->email->attach($pdf_content, 'attachment', 'receipt.pdf', 'application/pdf');
            }

            if ($this->email->send()) {
                log_message('info', 'Payment success email sent.');
            } else {
                log_message('error', $this->email->print_debugger());
            }
        }

        http_response_code(200);
        echo json_encode(['status' => 'success']);
    }

    public function get_all_receipts()
    {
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

        echo json_encode(['data' => $receipts]);
    }
}

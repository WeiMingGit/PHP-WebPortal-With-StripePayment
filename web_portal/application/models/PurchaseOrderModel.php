<?php

class PurchaseOrderModel extends CI_Model {

    protected $table = 'purchase_orders';

    public function get_all() {
        $this->db->select('po.*, 
            u.display_name AS user, 
            COUNT(pod.id) AS no_of_items, 
            SUM(pod.qty * pod.price) AS grand_total
        ');
        $this->db->from('purchase_orders po');
        $this->db->join('users u', 'u.id = po.user_id', 'left');
        $this->db->join('purchase_order_details pod', 'pod.purchase_order_id = po.id', 'left');
        $this->db->group_by('po.id');
        $this->db->order_by('po.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function get_summary($po_id)
    {
        $this->db->select('purchase_orders.id, purchase_orders.code, purchase_orders.address, purchase_orders.payment_status, purchase_orders.remarks, purchase_orders.grand_total, COUNT(purchase_order_details.id) as no_of_items');
        $this->db->from('purchase_orders');
        $this->db->join('purchase_order_details', 'purchase_order_details.purchase_order_id = purchase_orders.id', 'left');
        $this->db->where('purchase_orders.id', $po_id);
        $this->db->group_by('purchase_orders.id');
        $summary = $this->db->get()->row_array();

        $this->db->select('product_code, product_name, description, qty, price, sub_total');
        $this->db->from('purchase_order_details');
        $this->db->where('purchase_order_id', $po_id);
        $items = $this->db->get()->result_array();

        $summary['items'] = $items;

        return $summary;
    }

    public function get_all_stripe_payment_id() {
        $this->db->select('stripe_payment_intent_id, code');
        $this->db->from('purchase_orders');
        $this->db->where('stripe_payment_intent_id IS NOT NULL', NULL, FALSE);

        return $this->db->get()->result_array();
    }

    public function get_purchase_order_email_by_stripe_payment_id($stripe_payment_id) {
        $this->db->select('users.email');
        $this->db->from('purchase_orders');
        $this->db->join('users', 'purchase_orders.user_id = users.id', 'left');
        $this->db->where('purchase_orders.stripe_payment_intent_id', $stripe_payment_id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->email;
        }
        return null; 
    }

}
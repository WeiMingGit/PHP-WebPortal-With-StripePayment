<?php

class PurchaseOrderDetailModel extends CI_Model
{
    protected $table = 'purchase_order_details';

    public function get_by_purchase_order_id($purchase_order_id)
    {
        return $this->db->get_where($this->table, ['purchase_order_id' => $purchase_order_id])->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function insert_batch($data)
    {
        return $this->db->insert_batch($this->table, $data);
    }
    
}

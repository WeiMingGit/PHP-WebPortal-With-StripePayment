<?php

class UserModel extends CI_Model {

    protected $table = 'users';

    public function get_all() {
        return $this->db->get($this->table)->result();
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

    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }

    public function is_username_unique($username, $exclude_id = null) {
        $this->db->where('username', $username);
        if ($exclude_id) $this->db->where('id !=', $exclude_id);
        return $this->db->get($this->table)->num_rows() === 0;
    }

    public function login($username, $password){
        $query = $this->db->get_where(
            'users', [ 'username' => $username ]
        );
        $user = $query->row();

        if($user && password_verify($password, $user->password)){
            return ["status" => true, "data" => $user];
        } else{
            return ["status" => false, "data" => "Invalid User"];
        }
    }
}
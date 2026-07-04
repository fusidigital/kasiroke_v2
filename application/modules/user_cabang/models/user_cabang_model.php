<?php
class User_cabang_model extends CI_Model {

 public function get_by_id($user_id)
    {
        return $this->db->get_where('msuserid', [
            'UsrANo' => $user_id
        ])->row();
    }

    public function get_by_user($user_id)
    {
        return $this->db->get_where('user_cabang', [
            'user_id' => $user_id
        ])->result();
    }

    public function insert($data)
    {
        return $this->db->insert('user_cabang', $data);
    }

    public function delete_by_user($user_id)
    {
        return $this->db->delete('user_cabang', ['user_id' => $user_id]);
    }

    public function delete($id)
    {
        return $this->db->delete('user_cabang', ['id' => $id]);
    }
}

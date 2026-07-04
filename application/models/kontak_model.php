<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Kontak_model extends CI_Model
{


    function __construct()
    {
        parent::__construct();
    }

    // get all
    function get_all()
    {
        $this->db->order_by('id_kontak', 'asc');
        return $this->db->get('kontak')->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('id_kontak', $id);
        return $this->db->get('kontak')->row();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('id_kontak', $q);
	$this->db->or_like('nama', $q);
	$this->db->or_like('email', $q);
	$this->db->or_like('hp', $q);
	$this->db->or_like('alamat', $q);
	$this->db->from('kontak');
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by('id_kontak', 'asc');
        $this->db->like('id_kontak', $q);
	$this->db->or_like('nama', $q);
	$this->db->or_like('email', $q);
	$this->db->or_like('hp', $q);
	$this->db->or_like('alamat', $q);
	$this->db->limit($limit, $start);
        return $this->db->get('kontak')->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('kontak', $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where('id_kontak', $id);
        $this->db->update('kontak', $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where('id_kontak', $id);
        $this->db->delete('kontak');
    }

}

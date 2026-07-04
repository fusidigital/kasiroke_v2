<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mssetjuoto_model extends CI_Model
{


    function __construct()
    {
        parent::__construct();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('a.SJoTrans', $id);
        $this->db->join('msaccper b','a.AcPKd=b.AcPKd','left');
        return $this->db->get('mssetjuoto a')->row();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('SJoTrans', $q);
	$this->db->or_like('AcPKd', $q);
	$this->db->from('mssetjuoto');
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by('SJoTrans', 'asc');
        $this->db->like('SJoTrans', $q);
	$this->db->or_like('AcPKd', $q);
	$this->db->limit($limit, $start);
        return $this->db->get('mssetjuoto')->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('mssetjuoto', $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where('SJoTrans', $id);
        $this->db->update('mssetjuoto', $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where('SJoTrans', $id);
        $this->db->delete('mssetjuoto');
    }

}

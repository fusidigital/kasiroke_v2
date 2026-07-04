<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pencarian_giro_model extends CI_Model
{


    function __construct()
    {
        parent::__construct();
    }

    // get all
    function get_all()
    {
        $this->db->order_by('GiNo', 'asc');
        return $this->db->get('trgiro')->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('GiNo', $id);
        return $this->db->get('trgiro')->row();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('GiNo', $q);
	$this->db->or_like('GiJns', $q);
	$this->db->or_like('GiNmBank', $q);
	$this->db->or_like('BnANo', $q);
	$this->db->or_like('GiTglTrans', $q);
	$this->db->or_like('GiTglTmpo', $q);
	$this->db->or_like('GiTglCair', $q);
	$this->db->or_like('GiKet', $q);
	$this->db->or_like('GiRp', $q);
	$this->db->or_like('GiUsed', $q);
	$this->db->or_like('GiCekInt', $q);
	$this->db->or_like('GiLock', $q);
	$this->db->or_like('GiLsUpd', $q);
	$this->db->or_like('GiLsUsr', $q);
	$this->db->or_like('GiPrint', $q);
	$this->db->from('trgiro');
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by('GiNo', 'asc');
        $this->db->like('GiNo', $q);
	$this->db->or_like('GiJns', $q);
	$this->db->or_like('GiNmBank', $q);
	$this->db->or_like('BnANo', $q);
	$this->db->or_like('GiTglTrans', $q);
	$this->db->or_like('GiTglTmpo', $q);
	$this->db->or_like('GiTglCair', $q);
	$this->db->or_like('GiKet', $q);
	$this->db->or_like('GiRp', $q);
	$this->db->or_like('GiUsed', $q);
	$this->db->or_like('GiCekInt', $q);
	$this->db->or_like('GiLock', $q);
	$this->db->or_like('GiLsUpd', $q);
	$this->db->or_like('GiLsUsr', $q);
	$this->db->or_like('GiPrint', $q);
	$this->db->limit($limit, $start);
        return $this->db->get('trgiro')->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('trgiro', $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where('GiNo', $id);
        $this->db->update('trgiro', $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where('GiNo', $id);
        $this->db->delete('trgiro');
    }

}

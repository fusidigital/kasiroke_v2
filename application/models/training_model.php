<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class training_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('tnano', $id);
        return $this->db->get('trtraining')->row();
    }
    
    // get total rows
    function total_rows($key = NULL, $param=NULL) {
        $this->db->select('*')
                  ->from('trtraining');
	if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
	return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by('tnano', 'asc');
        $this->db->like('tnano', $q);
	$this->db->or_like('tntgl', $q);
	$this->db->or_like('materi', $q);
	$this->db->or_like('hasil', $q);
	$this->db->limit($limit, $start);
        return $this->db->get('trtraining')->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('trtraining', $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where('tnano', $id);
        $this->db->update('trtraining', $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where('tnano', $id);
        $this->db->delete('trtraining');
    }
    function nourut()
    {
        $no = $this->db->query("select MAX(tnano) as tnano from trtraining limit 1");
        $autoId = (int) $no->row()->tnano;
        $autoId++;
        $NewID = sprintf("%08s",$autoId);
        return $NewID;
    }

}

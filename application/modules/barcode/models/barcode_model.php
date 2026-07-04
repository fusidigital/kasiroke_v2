<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class barcode_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->where('a.id', $id);
        $this->db->join('detbarcode b','a.id=b.id', 'left');
        $this->db->join('msprod c','b.PdANo=c.PdANo', 'left');
        $this->db->join('msmerk d','c.MrANo=d.MrANo', 'left');
        return $this->db->get('trbarcode a')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
                  ->from('trbarcode');
	if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
	return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
                  ->from('trbarcode')
                  ->join('msuserid','trbarcode.lastuser=msuserid.UsrANo','LEFT')
                  ->limit($limit, $start)
                  ->order_by($param['kolom'] ,$order);
	if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
	return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('trbarcode', $data);
    }

    function update($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('trbarcode', $data);
    }

    function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('trbarcode');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(id,3)) as id from trbarcode limit 1");
        $autoId = (int) $no->row()->id;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

}

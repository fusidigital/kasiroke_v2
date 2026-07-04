<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class rekening_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->where('b.BnANo', $id);
        $this->db->join("msaccper a","a.AcPKd=b.AcPKd","left");

        return $this->db->get('msbank b')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('msbank');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('msbank')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order);
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('msbank', $data);
    }

    function update($id, $data)
    {
        $this->db->where('BnANo', $id);
        $this->db->update('msbank', $data);
    }

    function delete($id)
    {
        $this->db->where('BnANo', $id);
        $this->db->delete('msbank');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(BnANo,3)) as BnANo from msbank limit 1");
        $autoId = (int) $no->row()->BnANo;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

}

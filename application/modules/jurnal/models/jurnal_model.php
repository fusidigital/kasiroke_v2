<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class jurnal_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id,$periode)
    {
        $this->db->where('AcPKd', $id);
        $this->db->where('periode', $periode);
        return $this->db->get('posaccper')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('posaccper');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('posaccper')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order);
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('posaccper', $data);
    }

    function update($id, $data)
    {
        $this->db->where('AcPKd', $id);
        $this->db->update('posaccper', $data);
    }

    function delete($id)
    {
        $this->db->where('AcPKd', $id);
        $this->db->delete('posaccper');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(AcPKd,3)) as AcPKd from posaccper limit 1");
        $autoId = (int) $no->row()->AcPKd;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

}

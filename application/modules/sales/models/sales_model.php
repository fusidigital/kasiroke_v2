<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class sales_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->select('a.*, b.UsrAno, b.UsrNm');
        $this->db->join('msuserid b','a.SaLsUsr=b.usrano', 'left');
        $this->db->where('a.SaANo', $id);
        return $this->db->get('mssales a')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('mssales');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('mssales')
        ->limit($limit, $start);
        
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if(!empty($param['kolom_order'])) {
            $q->order_by($param['kolom_order'], $order);
        }
        $q->order_by($param['kolom'], $order);

        return $this->db->get()->result();
    }

    function get_filter_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('mssales')
        ->limit($limit, $start)
        ->order_by('SaANo' ,$order);

        $q = $q->where("(SaNm LIKE '%".$key."%')",NULL,FALSE);
        return $this->db->get()->result();
    }

    function insert($data)
    {
        $this->db->insert('mssales', $data);
    }

    function update($id, $data)
    {
        $this->db->where('SaANo', $id);
        $this->db->update('mssales', $data);
    }

    function delete($id)
    {
        $this->db->where('SaANo', $id);
        $this->db->delete('mssales');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(SaANo,3)) as SaANo from mssales limit 1");
        $autoId = (int) $no->row()->SaANo;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("SaANo",$id)
        ->get("mssales")->row();
        if ($cek->SaLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
          'SaLock'  => $l,
          'SaLsUpd' => date('ymdhi'),
          'SaLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("mssales",$data, array('SaANo' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}

}

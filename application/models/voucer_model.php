<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class voucer_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }
    function get_by_id($id)
    {
        $this->db->where('VoNo', $id);
        return $this->db->get('trvoucher')->row();
    }
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('trvoucher');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }
    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('trvoucher')
        ->limit($limit, $start)
        ->order_by('VoLsUpd','desc')
        ->order_by($param['kolom'] ,$order);

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->get()->result();
    }
    function insert($data)
    {
        $this->db->insert('trvoucher', $data);
    }
    function update($id, $data)
    {
        $this->db->where('VoNo', $id);
        $this->db->update('trvoucher', $data);
    }

    function delete($id)
    {
        $this->db->where('VoNo', $id);
        $this->db->delete('trvoucher');
    }
    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(VoNo,3)) as VoNo from trvoucher limit 1");
        $autoId = (int) $no->row()->VoNo;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("VoNo",$id)
        ->get("trvoucher")->row();
        if ($cek->VoLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
          'VoLock'  => $l,
          'VoLsUpd' => date('ymdhi'),
          'VoLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("trvoucher",$data, array('VoNo' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}

}

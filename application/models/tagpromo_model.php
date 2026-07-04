<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tagpromo_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->where('TgANo', $id);
        return $this->db->get('mssotagpromo')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
                  ->from('mssotagpromo');
	if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
	return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
                  ->from('mssotagpromo')
                  ->limit($limit, $start)
                  ->order_by($param['kolom'] ,$order);
	if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
	return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('mssotagpromo', $data);
    }

    function update($id, $data)
    {
        $this->db->where('TgANo', $id);
        $this->db->update('mssotagpromo', $data);
    }

    function delete($id)
    {
        $this->db->where('TgANo', $id);
        $this->db->delete('mssotagpromo');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(TgANo,3)) as TgANo from mssotagpromo limit 1");
        $autoId = (int) $no->row()->TgANo;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("TgANo",$id)
        ->get("mssotagpromo")->row();
        if ($cek->TgLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
          'TgLock'  => $l,
          'TgLsUpd' => date('ymdhi'),
          'TgLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("mssotagpromo",$data, array('TgANo' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}

}

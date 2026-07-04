<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class jenis_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  function get_by_id($id)
  {
    $this->db->where('j.JnsANo', $id);
    $this->db->join('msktgprod k','k.KtgANo=j.KtgANo');
    return $this->db->get('msjnsprod j')->row();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('msjnsprod');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  function get_filter_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('msjnsprod a')
    ->limit($limit, $start)
    ->order_by($param ,$order);
    if (isset($param) && $param!="") {
      $q = $q->where("(".$param." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }


  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('msjnsprod')
    ->limit($limit, $start)
    ->order_by($param['kolom'] ,$order);
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }


  function insert($data)
  {
    $this->db->insert('msjnsprod', $data);
  }

  function update($id, $data)
  {
    $this->db->where('JnsANo', $id);
    $this->db->update('msjnsprod', $data);
  }

  function delete($id)
  {
    $this->db->where('JnsANo', $id);
    $this->db->delete('msjnsprod');
  }

  function nourut()
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk");
    $no = $this->db->query("select MAX(RIGHT(JnsANo,3)) as JnsANo from msjnsprod limit 1");
    $autoId = (int) $no->row()->JnsANo;
    $autoId++;
    $NewID = $pre."".sprintf("%04s",$autoId);
    return $NewID;
  }

  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("JnsANo",$id)
      ->get("msjnsprod")->row();
      if ($cek->JnsLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'JnsLock'  => $l,
        'JnsLsUpd' => date('ymdhi'),
        'JnsLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("msjnsprod",$data, array('JnsANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }


}

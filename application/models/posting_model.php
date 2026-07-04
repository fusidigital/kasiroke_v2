<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Posting_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
  }

  function get_setting($kode)
  {
    $this->db->where('SJoTrans', $kode);
    return $this->db->get('mssetjuoto')->row();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('msktgprod');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('msktgprod')
    ->limit($limit, $start)
    ->order_by($param['kolom'] ,$order);
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }


  function insert($data)
  {
    $this->db->insert('msktgprod', $data);
  }

  function update($id, $data)
  {
    $this->db->where('KtgANo', $id);
    $this->db->update('msktgprod', $data);
  }

  function delete($id)
  {
    $this->db->where('KtgANo', $id);
    $this->db->delete('msktgprod');
  }

  function nourut()
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk");
    $no = $this->db->query("select MAX(RIGHT(KtgANo,3)) as KtgANo from msktgprod limit 1");
    $autoId = (int) $no->row()->KtgANo;
    $autoId++;
    $NewID = $pre."".sprintf("%03s",$autoId);
    return $NewID;
  }

  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("KtgANo",$id)
      ->get("msktgprod")->row();
      if ($cek->KtgLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'KtgLock'  => $l,
        'KtgLsUpd' => date('ymdhi'),
        'KtgLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("msktgprod",$data, array('KtgANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }

}

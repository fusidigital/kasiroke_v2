<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Gudang_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }
  function get_by_id($id)
  {
    $this->db->where('GdANo', $id);
    return $this->db->get('msgud')->row();
  }
  function get_filter_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('msgud a')
    ->limit($limit, $start)
    ->order_by($param ,$order);
    if (isset($param) && $param!="") {
      $q = $q->where("(".$param." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('msgud');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('msgud')
    ->limit($limit, $start)
    ->order_by($param['kolom'] ,$order);
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }


  function insert($data)
  {
    $this->db->insert('msgud', $data);
  }

  function update($id, $data)
  {
    $this->db->where('GdANo', $id);
    $this->db->update('msgud', $data);
  }

  function delete($id)
  {
    $this->db->where('GdANo', $id);
    $this->db->delete('msgud');
  }

  function nourut()
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk");
    $no = $this->db->query("select MAX(RIGHT(GdANo,2)) as GdANo from msgud limit 1");
    $autoId = (int) $no->row()->GdANo;
    $autoId++;
    $NewID = $pre."".sprintf("%02s",$autoId);
    return $NewID;
  }

        //Cari data (ajax-autocomplite)
  function get_cari($keyword = null){
    $q = $this->db->select('a.GdANo, a.GdKd, a.GdNm, a.GdAlmt')
    ->from('msgud a')
    ->where('a.GdLock','N')
    ->where("(a.GdANo LIKE '%$keyword%' OR a.GdKd LIKE '%$keyword%' OR a.GdNm LIKE '%$keyword%')",'',false)
    ->get('')
    ->result();
    return $q;
  }

  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("GdANo",$id)
      ->get("msgud")->row();
      if ($cek->GdLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'GdLock'  => $l,
        'GdLsUpd' => date('ymdhi'),
        'GdLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("msgud",$data, array('GdANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }


}

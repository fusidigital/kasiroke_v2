<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class pembayaran_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  function get_by_id($id)
  {
    $q = $this->db->join('msaccper p','p.AcPKd=t.AcPKd','left')
    ->where('t.TBANo', $id)
    ->get('mstpbyr t');
    return $q->row();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('mstpbyr');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }
  function get_filter_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('mstpbyr a')
    ->limit($limit, $start)
    ->order_by('a.TBANo' ,$order);

    if (isset($param) && $param!="") {
      $q = $q->where("(a.TBANo LIKE '%".$key."%' or a.TbKd LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('mstpbyr')
    ->limit($limit, $start)
    ->order_by($param['kolom'] ,$order);
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }


  function insert($data)
  {
    $this->db->insert('mstpbyr', $data);
  }

  function update($id, $data)
  {
    $this->db->where('TBANo', $id);
    $this->db->update('mstpbyr', $data);
  }

  function delete($id)
  {
    $this->db->where('TBANo', $id);
    $this->db->delete('mstpbyr');
  }

  function nourut()
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk");
    $no = $this->db->query("select MAX(RIGHT(TBANo,2)) as TBANo from mstpbyr limit 1");
    $autoId = (int) $no->row()->TBANo;
    $autoId++;
    $NewID = $pre."".sprintf("%02s",$autoId);
    return $NewID;
  }

  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("TBANo",$id)
      ->get("mstpbyr")->row();
      if ($cek->TBLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'TBLock'  => $l,
        'TBLsUpd' => date('ymdhi'),
        'TBLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("mstpbyr",$data, array('TBANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }

}

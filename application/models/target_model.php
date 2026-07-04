<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Target_model extends CI_Model {
  function __construct() {
    parent::__construct();
  }

  // get data by id
  function get_by_id($id) {
    $this->db->_protect_identifiers=false;
    $detail = [];
    if(!empty($id)) {
      $q = $this->db->select("a.*, c.UsrNm TgLsUsrNm, SUM(b.`DTgTarget`) total")
      ->from("trtarget a")
      ->join("dettarget b", "a.TgId=b.`TgId`", "LEFT")
      ->join("msuserid c","c.UsrANo=a.TgLsUsr","LEFT")
      ->where("a.TgId", $id);

      $d = $this->db->get()->result();
      if(sizeof($d)>0) {
        $d = $d[0];
      } else {
        $d = [];
      }
      for ($i=1; $i < 13; $i++) { 
        $q = $this->db->select("a.`KtgANo`, a.`KtgNm`, IFNULL(b.`DTgTarget`, 0) target")
        ->from("mskategori a ")
        ->join("dettarget b", "a.`KtgANo`=b.`KtgANo` AND b.`TgId`=$id AND b.`DTgBulan`=$i", "LEFT")
        ->where("a.`KtgLevel`", 0)->where("a.`KtgLock`", 'N')
        ->where("a.`KtgANo` <>", 1693)->where("a.`KtgANo` <>", 1752);
        $detail[$i] = $this->db->get()->result();
      }
      $d->detail = $detail;
      return $d;

    } else {
      $d = new \stdClass();
      for ($i=1; $i < 13; $i++) { 
        $q = $this->db->select("a.`KtgANo`, a.`KtgNm`, 0 AS target")
        ->from("mskategori a ")
        ->where("a.`KtgLevel`", 0)->where("a.`KtgLock`", 'N')
        ->where("a.`KtgANo` <>", 1693)->where("a.`KtgANo` <>", 1752);
        $detail[$i] = $this->db->get()->result();
      }
      $d->detail = $detail;
      return $d;
    } 
  }

  function total_rows($q, $param=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, SUM(b.`DTgTarget`) total")
    ->from("trtarget a")
    ->join("dettarget b", "a.TgId=b.`TgId`", "LEFT")
    ->group_by("a.TgId");

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    return $q->get()->num_rows();
  }

  function get_limit_data($limit, $start=0, $key=NULL, $param=null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, SUM(b.`DTgTarget`) total")
    ->from("trtarget a")
    ->join("dettarget b", "a.TgId=b.`TgId`", "LEFT")
    ->group_by("a.TgId");

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if(!empty($param['kolom_order'])) { 
      $q->order_by($param['kolom_order'], $order);
    }

    // $q->get()->result(); var_dump($this->db->last_query());die;
    return $q->get()->result();
  }

  function insert($data, $detail) {
    $this->db->insert('trtarget', $data);
    $id = $this->db->insert_id();
    $this->db->query("DELETE FROM dettarget WHERE TgId=$id");
    foreach ($detail as $k => $v) {
      foreach ($v as $a => $b) {
        $b = (int) filter_var($b, FILTER_SANITIZE_NUMBER_INT); 
        $this->db->insert('dettarget', ['TgId'=>$id, 'KtgANo'=>$a, 'DTgBulan'=>$k, 'DTgTarget'=>$b]);
      }
    }
    return $id;
  }

  function update($id, $data, $detail) {
    $this->db->where('TgId', $id);
    $this->db->update('trtarget', $data);
    $this->db->query("DELETE FROM dettarget WHERE TgId=$id");
    foreach ($detail as $k => $v) {
      foreach ($v as $a => $b) {
        $b = (int) filter_var($b, FILTER_SANITIZE_NUMBER_INT); 
        $this->db->insert('dettarget', ['TgId'=>$id, 'KtgANo'=>$a, 'DTgBulan'=>$k, 'DTgTarget'=>$b]);
      }
    }
  }

  function delete($id = "") {
    if ($id!="") {
      $this->db->where("TgId", $id);
      $this->db->delete("trtarget");
      $this->db->where("TgId", $id);
      $this->db->delete("dettarget");
    }
  }    

  function update_user($id) {
    $data = array(
      'RPLsUpd' => date('ymdHi'),
      'RPLsUsr' => $this->session->userdata('user_id')
    );
    $this->db->where("RPANo", $id);
    $this->db->update("trrp",$data);
  }

}

<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Ebudget_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }
    // get all
  function get_all()
  {
    $this->db->order_by('bgano', 'DESC');
    return $this->db->get('trbudget')->result();
  }
    // get data by id
  function get_by_id($id)
  {
    $this->db->select('a.*, SUM(b.dbgvalue) as bgtotal, SUM(b.dbgused) as bgused')
            ->join('detbudget b','a.bgano=b.bgano','LEFT');
    $this->db->where('a.bgano', $id);
    return $this->db->get('trbudget a')->row();
  }
    // get total rows
  function total_rows($key = NULL,$param=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*')->from('trbudget a');

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    return $this->db->count_all_results();
  }
    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="desc") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('a.*, SUM(b.dbgvalue) as bgtotal, SUM(b.dbgused) as bgused')
    ->from('trbudget a')
    ->join('detbudget b','a.bgano=b.bgano','LEFT')
    ->order_by($param['kolom'], $order)
    ->group_by('a.bgano')
    ->limit($limit, $start);
    
    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    return $this->db->get()->result();
  }

  function get_produk($bgano = '')
  {
    return $this->db->query("SELECT * FROM trbudget d
      LEFT JOIN detbudget a on a.bgano=d.bgano
      LEFT JOIN msaccper b on a.acpkd=b.acpkd
      LEFT JOIN msaccgrp c on c.acgkd=LEFT(a.acpkd,2)
      LEFT JOIN msaccsub e on e.acskd=LEFT(a.acpkd,5)
      WHERE a.bgano='$bgano'")->result();
  }

  function nourut($p = "BG", $tgl = null)
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
    }
    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(bgano,6),'/','') AS signed)),1000)+1 new_id 
      FROM trbudget a WHERE SUBSTR(bgano,6,4) = '$tgl'")->row();
    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
    if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
    } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
    }
    return $new_id;
  }

  function isexist_ID($id){
    $q = $this->db->where("bgano",$id)
    ->get("trbudget")
    ->num_rows();
    return ($q>0);
  }

  function insert($data)
  {
    $this->db->insert('trbudget', $data);
  }
    // update data
  function update($id, $data)
  {
    $this->db->where('bgano', $id);
    $this->db->update('trbudget', $data);
  }

    // delete data
  function delete($id)
  {
    if ($id!="") {
      $this->db->where('bgano', $id);
      $this->db->delete('detbudget');
      $this->db->where('bgano', $id);
      $this->db->delete('trbudget');
    }

  }


}

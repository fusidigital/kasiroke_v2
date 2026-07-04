<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Penyesuaian_point_model extends CI_Model
{

  public $table = 'trpoin';
  public $id = 'PnANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }
  function get_all()
  {
    $this->db->order_by($this->id, $this->order);
    return $this->db->get($this->table)->result();
  }
  function get_by_id($id)
  {
    $q = $this->db->select()
    ->join('mscust b','a.CsANo=b.CsANo')
    ->where('PnANo', $id)
    ->get('trpoin a');
    return $q->row();
  }

    // get total rows
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trpoin a")
    ->join("mscust b","a.CsANo=b.CsANo","LEFT")
    ->order_by($param['kolom'], $order);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->where("a.PnJns",$param['bm']);
    } 
    return $q->get()->num_rows();
  }

    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trpoin a")
    ->join("mscust b","a.CsANo=b.CsANo","LEFT")
    ->order_by($param['kolom'], $order)
    ->order_by("a.PnANo","desc")
    ->limit($limit,$start);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->where("a.PnJns",$param['bm']);
    } 

    return $q->get()->result();
  }


    // insert data
  function insert($data)
  {
    $this->db->insert($this->table, $data);
  }

    // update data
  function update($id, $data)
  {
    $this->db->where($this->id, $id);
    $this->db->update($this->table, $data);
  }

    // delete data
  function delete($id)
  {
    $this->db->where($this->id, $id);
    $this->db->delete($this->table);
  }
  function nourut($p = "P")
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    $no = $this->db->query("select MAX(RIGHT(PnANo,6)) as PnANo from trpoin limit 1");
    $autoId = (int) $no->row()->PnANo;
    $autoId++;
    $NewID = $pre."".sprintf("%06s",$autoId);
    return $NewID;
  }
}

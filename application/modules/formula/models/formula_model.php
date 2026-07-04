<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Formula_model extends CI_Model
{
  function __construct()
  {
    parent::__construct();
  }

    // get data by id
  function get_by_id($id)
  {
    $q = $this->db->select("p.*,m.MrNm")
    ->from("msprod p")
    ->join('msmerk m','p.MrANo=m.MrANo','left')
    ->where('p.PdANo', $id);

    return $q->get()->row();
  }

    // get total rows
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("p.*,j.JnsNm,m.MrNm")
    ->from("msprod p")
    ->join('msmerk m','p.MrANo=m.MrANo','left')
    ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
    ->join('mssupp s','s.SpANo=p.SpANo','left');

    if ($key=='') {

    } else {
      $q = $q->where("".$param['kolom']." LIKE '%".$key."%'",NULL,FALSE);
    }

    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("s.SpNm like '%".$param['kode']."%'");
    }

    if (isset($param['f']) && $param['f']!="") {
      $q = $q->where("p.PdJasa = '".$param['f']."'");
    }

    if (isset($param['lunas']) && $param['lunas']!="") {
     $q = $q->where("p.PdFormula = '".$param['lunas']."'");
   }

   if (isset($param['kirim']) && $param['kirim']!="") {
    $q = $q->where("p.PdLock = '".$param['kirim']."'");

  }

  if (isset($param['tipe']) && $param['tipe']!="") {
    $q = $q->where("p.PdKonsy = '".$param['tipe']."'");
  }

  return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="asc") {
  $this->db->_protect_identifiers=false;
  $q = $this->db->select("p.*,j.JnsNm,m.MrNm")
  ->from("msprod p")
  ->join('msmerk m','p.MrANo=m.MrANo','left')
  ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
  ->join('mssupp s','s.SpANo=p.SpANo','left')
  ->order_by('p.pdano', $order)
  ->limit($limit,$start);

  if ($key!='') {
    $q = $q->where("".$param['kolom']." LIKE '%".$key."%'",NULL,FALSE);
  }
  if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("s.SpNm like '%".$param['kode']."%'");
  }
  if (isset($param['input1']) && $param['input1']!="") {
    $q = $q->join('mspdformula a','p.PdANo=a.PdANo','left');
    $q = $q->where("a.DetPdANo like '%".$param['input1']."%'");
  }
  if (isset($param['f']) && $param['f']!="") {
    $q = $q->where("p.PdJasa = '".$param['f']."'");
  }
  if (isset($param['lunas']) && $param['lunas']!="") {
   $q = $q->where("p.PdFormula = '".$param['lunas']."'");
 }
 if (isset($param['kirim']) && $param['kirim']!="") {
  $q = $q->where("p.PdLock = '".$param['kirim']."'");
}
if (isset($param['tipe']) && $param['tipe']!="") {
  $q = $q->where("p.PdKonsy = '".$param['tipe']."'");
}

return $q->get()->result();
}

    // insert data
function insert($data)
{
  $this->db->insert('mspdformula', $data);
}

    // update data
function update($id, $data)
{
  $this->db->where('PdANo', $id);
  $this->db->update('mspdformula', $data);
}

function update_detail($id, $data)
{
  $this->db->where('PdANo', $id);
  $this->db->update('mspdformula', $data);
}
    // delete data
function delete($id)
{
  $this->db->where('PdANo', $id);
  $this->db->delete('mspdformula');
}

function tampil_produk($no=null) {
  $q = $this->db->select("p.*,d.*,m.MrNm")
  ->from("mspdformula d")
  ->join('msprod p','p.PdANo=d.DetPdANo')
  ->join('msmerk m','m.MrANo=p.MrANo')
  ->where("d.PdANo",$no)
  ->order_by("d.DetPdANo","ASC")
  ->get();
  return $q->result();
}
    //insert detail PO
function insert_detbo()
{
  $q = $this->db->select("*")
  ->from("mspdformula a")
  ->where("a.DetPdANo",$this->input->post("DetPdANo"))
  ->where("a.PdANo",$this->input->post("PdANo"))
  ->get();

  if ($q->num_rows()==0) {    

    $data=array(
      'PdANo'    => $this->input->post('PdANo'),
      'DetQty'    => $this->input->post('qty'),
      'DetPdANo'    => $this->input->post('DetPdANo')        
    );
    $this->db->insert("mspdformula",$data);
  } else {
    $this->db->where("DetPdANo",$this->input->post("DetPdANo"))
    ->where("PdANo",$this->input->post("PdANo"));
    $data=array(
      'PdANo'    => $this->input->post('PdANo'),
      'DetQty'    => $this->input->post('qty'),
      'DetPdANo'    => $this->input->post('DetPdANo')          
    );      
    $this->db->where("DetPdANo",$this->input->post("DetPdANo"))
    ->where("PdANo",$this->input->post("PdANo"));
    $this->db->update('mspdformula', $data);
  }
  return true;
}

function delete_detbo($kondisi){
  $this->db->where($kondisi);
  $this->db->delete("mspdformula");
}
function nourut()
{
  $no = $this->db->query("select MAX(PdANo) as PdANo from mspdformula limit 1");
  $autoId = (int) $no->row()->PdANo;
  $autoId++;
  $NewID = sprintf("%08s",$autoId);
  return $NewID;
}
}

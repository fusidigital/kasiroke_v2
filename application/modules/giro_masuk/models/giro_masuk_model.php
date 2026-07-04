<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Giro_masuk_model extends CI_Model
{


  function __construct()
  {
    parent::__construct();
  }

// get all
  function get_all()
  {
    $this->db->order_by('GiNo', 'asc');
    return $this->db->get('trgiro')->result();
  }

// get data by id
  function get_by_id($id)
  {
    $q = $this->db->select("b.BnNm,t.*")
    ->where('t.GiNo', $id)
    ->where("t.GiJns", 'M')
    ->join('msuserid u','u.UsrANo=t.GiLsUsr','left')
    ->join('msbank b','b.BnANo=t.BnANo','left');
    return $q->get('trgiro t')->row();
  }

  function get_giro($id)
  {
    $this->db->where('GiNo', $id);
    return $this->db->get('trgiro')->row();
  }

// get total rows
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trgiro t")
    ->join('msbank b','b.BnANo=t.BnANo',"left")
    ->where('t.GiJns', 'M');

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['select1']) && $param['select1']!="") {
      if ($param['select1']=="belum") {
        $q = $q->where("t.GiTglCair = ''");
      }else{
        $q = $q->where("t.GiTglCair <> ''");
      }
    }

    return $this->db->count_all_results();
  }

// get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trgiro t")
    ->join('msbank b','b.BnANo=t.BnANo',"left")
    ->where('t.GiJns', 'M')
    ->limit($limit, $start)
    ->order_by($param['kolom'], $order);

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->having("IF(t.GiTglCair='', 'belum','sudah') = '".$param['select1']."'");
    }

    if (isset($param['select2']) && $param['select2']!="") {
      $q = $q->having("IF((t.GiRp - t.GiUsed) > 0, '>0','=0') = '".$param['select2']."'");
    }

    return $this->db->get()->result();
  }

// insert data
  function insert($data)
  {
    $this->db->insert('trgiro', $data);
  }

// update data
  function update($id, $data)
  {
    $this->db->where('GiNo', $id);
    $this->db->update('trgiro', $data);
  }

// delete data
  function delete($id)
  {
    $this->db->where('GiNo', $id);
    $this->db->delete('trgiro');
  }
// ajax

  function isexist_M_no($ID){
    $q = $this->db->where("GiNo",$ID)
    ->get("trgiro")
    ->num_rows();
    return ($q>0);
  }

  function insert_M_bo($id = null)
  {
    $user = $this->session->userdata('user_id');
    $q = $this->db->select("*")
    ->from("trgiro")
    ->where("GiNo", $id)
    ->where("JmLsUsr", $user)
    ->get();

    if ($q->num_rows()==0) { 
      $data = array('GiNo'   => $id,
        'JmLsUsr' => $user,
        'GiJns' => 'M',
      );
      $this->db->insert('trgiro',$data);
      return true;
    } else {
      return false;
    }
  }
//insert detail M cair

  function ambil_giro($no=null) {
    $q = $this->db->query("SELECT * FROM trgiro g
      JOIN byrso b ON g.GiNo=b.BSORefNo
      JOIN trso so ON SUBSTR(b.BSOANo,1,15)=so.SOANo 
      where b.TBANo='$no'");
    return $q->result();
  }
//mendapatkan nomor giro baru
function nourut($p = "M") //PO atau PK [Konsinyasi]
{
  $jmID = "";
  $pre = getconfig("pre");
  $pre = ($pre!=""?$pre:"yk").".".$p;
  $user = $this->session->userdata('user_id');
  $q = $this->db->select("t.GiNo")
  ->join("detjuman d","t.GiNo=d.GiNo","LEFT")
  ->where("t.JmLsUsr",$user)
  ->like("t.GiNo",$pre,"after")
  ->where("(d.GiNo IS NULL OR t.JmTgl='')",'',FALSE)
  ->order_by("t.GiNo","ASC")
  ->get("trgiro t");
  if ($q->num_rows()==0) {
    $q = $this->db->where("GiNo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
    ->get('trgiro',10);
    if ($q->num_rows()==0) {
      $jmID = $pre.date('ymd').'/001';   
    } else {
      $q = $this->db->select("MAX(CAST(RIGHT(a.GiNo,3) AS SIGNED))+1 AS newid",FALSE)
      ->from('trgiro a')
      ->where("a.GiNo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
      ->get()->row();
      $jmID = $pre.date('ymd').'/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);
    }
  } else {
    $jmID = $q->row()->GiNo;
    $this->db->where("GiNo", $jmID);
    $this->db->delete("detjuman");
  }
  return $jmID;
}

function lock($id = "")
{
  if ($id!="") {
    $cek = $this->db->where("GiNo",$id)
    ->get("trgiro")->row();
    if ($cek->GiLock=="Y") {
      $l = "N";
    } else {
      $l = "Y";
    }
    $data = array(
      'GiLock'  => $l,
      'GiLsUpd' => date('ymdhi'),
      'GiLsUsr' => $this->session->userdata('user_id')
    );
    $this->db->update("trgiro",$data, array('GiNo' => $id));
    return ($l=="N"?"unlock":"lock");
  }
}

}

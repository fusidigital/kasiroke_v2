<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Rj_tanparef_model extends CI_Model
{
  public $table = 'detrjtr';
  public $id = 'RJANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }
  //get data by id
  function get_id($id)
  {
    $q=$this->db->where('t.RJANo', $id)
    ->join('detrjtr d','t.RJANo=d.RJANo','left');
    return $q->get('trrjtr t')->row();
  }

  function get_detsj($id)
  {
    $q = $this->db->where('t.RJANo', $id);
    return $q->get('detrjtr t')->result();
  }

  function get_by_id($id)
  {
    $q=$this->db->select("t.*,s.SaNm,f.GdANo,f.GdKd,f.GdNm,u.UsrNm")
    ->from('trrjtr t')
    ->join('detrjtr d','t.RJANo=d.RJANo','left')
    ->join('msuserid u','u.UsrANo=t.RJLsUsr','left')
    ->join("msgud f","t.GdANo=f.GdANo",'left')
    ->join("mssales s","s.SaANo=t.SaANo","left")
    ->where('t.RJANo', $id);
    return $q->get()->row();
  }

  function get_rj($id)
  {
    $q = $this->db->select("*")
    ->from("trrjtr t")
    ->join('trso so','so.SOANo=SUBSTR(t.RJANo,0,15)')
    ->join("msgud f","t.GdANo=f.GdKd")
    ->join("mssales s","s.SaANo=so.SOSales")
    ->where('t.RJANo', $id);
    return $q->get()->row();
  }
    // get total rows
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trrjtr t")
    ->join("msgud f","t.GdANo=f.GdKd","LEFT")
    >join("mssales s","s.SaANo=t.SaANo","LEFT");

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    } else {

    }

    if (isset($param['row']) && $param['row']!="" && $key!='') {
      if ($param['row']=="SUM(e.DRJHrgSatNet)") {
        $q = $q->having("$param[row] LIKE '%".$key."%'",NULL,FALSE);
      }else{
       $q = $q->where("".$param['row']." like '%".$key."%'");
     }
   }

   if (isset($param['sales']) && $param['sales']!="") {
    $q = $q->where("so.SOSales like '%".$param['sales']."%' or (s.SaNm LIKE '%".$param['sales']."%')");
  }

  if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("e.PdANo like '%".$param['kode']."%'");
  }

  if (isset($param['status']) && $param['status']!="") {
        //
    if ($param['status']==0) {
      $q = $q->where("IF(t.RJTglBM='','0','4')='".$param['status']."'");
    }
    if ($param['status']==1) {
      $q = $q->where("t.RJRefBSO","");
      $q = $q->where("t.RJTglBM!=''",'',FALSE);
    }
    if($param['status']==2){
      $q = $q->where("t.RJRefBSO!=''",'',FALSE);
      $q = $q->where("t.RJTglBM!=''",'',FALSE);
    }
  }
  return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null , $order = null) {
  $this->db->_protect_identifiers=false;

  $q = $this->db->select("*,f.GdNm,f.GdKd,SUM(e.DRJHrgSatNet*e.DRJQty) AS total")
  ->from("trrjtr t")
  ->join("msgud f","t.GdANo=f.GdANo","LEFT")
  ->join("mssales s","s.SaANo=t.SaANo","LEFT")
  ->join("detrjtr e","t.RJANo=e.RJANo","left")
  ->limit($limit,$start)
  ->order_by("".$param['kolom']."", $order)
  ->group_by("t.RJANo");

  if ($key!='') {
    $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
  } else {

  }
  if (isset($param['row']) && $param['row']!="" && $key!='') {
    if ($param['row']=="SUM(e.DRJHrgSatNet)") {
      $q = $q->having("$param[row] LIKE '%".$key."%'",NULL,FALSE);
    }else{
     $q = $q->where("".$param['row']." like '%".$key."%'");
   }
 }

 if (isset($param['sales']) && $param['sales']!="") {
  $q = $q->where("so.SOSales like '%".$param['sales']."%' or (s.SaNm LIKE '%".$param['sales']."%')");
}

if (isset($param['kode']) && $param['kode']!="") {
  $q = $q->where("e.PdANo like '%".$param['kode']."%'");
}

if (isset($param['status']) && $param['status']!="") {
        //
  if ($param['status']==0) {
    $q = $q->where("IF(t.RJTglBM='','0','4')='".$param['status']."'");
  }
  if ($param['status']==1) {
    $q = $q->where("t.RJRefBSO","");
    $q = $q->where("t.RJTglBM!=''",'',FALSE);
  }
  if($param['status']==2){
    $q = $q->where("t.RJRefBSO!=''",'',FALSE);
    $q = $q->where("t.RJTglBM!=''",'',FALSE);
  }
}
return $q->get()->result();
}

// insert data
function insert($data)
{
  $this->db->insert('trrjtr', $data);
}

    // update data
function update($id, $data)
{
  $this->db->where($this->id, $id);
  $this->db->update('trrjtr', $data);
}

    // delete data
function delete($id)
{
  if ($id!="" && $id!=null) {
   $this->db->where('RJANo', $id);
   $this->db->delete('detrjtr');

   $this->db->where('RJANo', $id);
   $this->db->delete('trrjtr');
 }
}

function delete_det($id)
{
  $this->db->where('RJANo', $id);
  $this->db->delete('detrjtr');
}

function get_new_rjid($p = "RT", $tgl = null)
{
  $pre = getconfig("pre");
  $pre = ($pre!=""?$pre:"yk").".".$p;
  if ($tgl==null) {
    $tgl = date('ym');
  }

  $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(RJANo,6),'/','') AS signed)),1000)+1 new_id 
    FROM trrjtr a WHERE SUBSTR(RJANo,6,4) = '$tgl'")->row();
  $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
  if (substr($new_id, 2, 3)=="000") {
    $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
  } else {
    $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
  }
  return $new_id;
}
function update_print($id){
  $this->db->query("UPDATE trrjtr SET RJPrint=RJPrint+1 WHERE RJANo='".$id."'");
}
function get_detrj($RJANo='')
{
  if ($RJANo!='') {
    $q = $this->db->select("a.GdANo, b.*,c.*,m.MrNm")
    ->from("trrjtr a")
    ->join("detrjtr b","a.RJANo=b.RJANo")
    ->join("msprod c","b.PdANo=c.PdANo")
    ->join("msmerk m","m.MrANo=c.MrANo")
    ->where("a.RJANo",$RJANo)
    ->get();
    return $q->result();
  }
}
function insert_trstok($data)
{
  $this->db->insert('trstok', $data);
}

}
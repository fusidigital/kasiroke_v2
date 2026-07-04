<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Pp_model extends CI_Model
{

  public $table = 'detpengajuanpromo';
  public $id = 'PPANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  private function _select()
  {
    return $this->db->select("a.*, b.SaNm", FALSE)
    ->from("trpengajuanpromo a")
    ->join("mssales b","a.PPUser=b.SaANo","LEFT");
  }

    // get data by id
  function get_by_id($id)
  {
    $q = $this->_select()->where("a.PPANo", $id);
    return $this->db->get()->row();
  }
  
    // get total rows
  function total_rows($key = NULL, $param = null) {
    $q = $this->_select()
    ->group_by("a.PPANo");
    
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->join("detpengajuanpromo e","a.PPANo=e.PPANo","LEFT")
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
        ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
      }
    }

    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 

    return $q->get()->num_rows();
  }

    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
    $q = $this->_select()
    ->group_by("a.PPANo");
    
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->join("detpengajuanpromo e","a.PPANo=e.PPANo","LEFT")
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
        ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
      }
    }
    
    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 

    return $q->get()->result();
  }

  function isexist_pp_no($poID){
    $q = $this->db->where("PPANo",$poID)
    ->get("trpengajuanpromo")
    ->num_rows();
    return ($q>0);
  }

  function get_new_ppID($p = "PP", $tgl = null)
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(PPANo,6),'/','') AS signed)),1000)+1 new_id 
      FROM trpengajuanpromo a WHERE SUBSTR(PPANo,6,4) = '$tgl'")->row();
    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
    if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
    } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
    }

    return $new_id;
  }

    //get data produk PO
  function get_produk_pp($PPANo = null){
    $q = $this->_select()
    ->join('msprod c','b.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
    ->where("a.PPANo",$PPANo)
    ->order_by("b.DPPSeq","ASC");
    return $q->get()->result();
  }
    // insert data
  function insert($data)
  {
    $this->db->insert('trpengajuanpromo', $data);
  }
    // update data
  function update($id, $data)
  {
    $this->db->where('PPANo', $id);
    $this->db->update('trpengajuanpromo', $data);
  }
    //update det pp
  function update_detpengajuanpromo($data, $kondisi)
  {
    $this->db->update("detpengajuanpromo",$data,$kondisi);
  }

    // delete data
  function delete($id = "")
  {
    if ($id!="") {
      $this->db->where("PPANo", $id);
      $this->db->delete("detpengajuanpromo");
      $this->db->where("PPANo", $id);
      $this->db->delete("trpengajuanpromo");
    }
  }    

    // lock data
  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("PPANo",$id)
      ->get("trpengajuanpromo")->row();
      if ($cek->POLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'PPLock'  => $l,
        'PPLsUpd' => date('ymdHi'),
        'PPLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("trpengajuanpromo",$data, array('PPANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }

  function approve($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("PPANo",$id)->get("trpengajuanpromo")->row();
      if ($cek->PPAppUsr=="") {
        $l = $this->session->userdata('user_id');
        $w = date('ymdHi');
      } else {
        $l = "";
        $w = "";
      }
      $data = array(
        'PPAppUsr'  => $l,
        'PPAppTime' => $w,
      );
      $this->db->update("trpengajuanpromo",$data, array('PPANo' => $id));
      $data = array(
        'status'    => ($l==""?"batal approve":"approve"),
        'PPAppUsr'  => $l!=""?$this->session->userdata('nama'):"",
        'PPAppTime' => $w!=""?last_tgl($w):"Pending",
      );
      return $data;
    }
  }

  function update_print($id){
    $this->db->query("UPDATE trpengajuanpromo SET PPPrint=PPPrint+1 WHERE PPANo='".$id."'");
  }

}

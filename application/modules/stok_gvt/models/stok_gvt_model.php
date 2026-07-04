<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Stok_gvt_model extends CI_Model
{
  public $table = 'trstok';
  public $id = 'PdANo';
  public $order = 'DESC';
  function __construct()
  {
    parent::__construct();
  }
  function get_by_id($id)
  {
    $this->db->where($this->id, $id);
    return $this->db->get($this->table)->row();
  }
  function count_allstok_store($q = '', $param = NULL)
  {
    $kondisi = "";
    if ($param!=NULL) {
      if (isset($q) && $q!="") {
        $kondisi = "AND z.PdANo = '".$q."'";
      }
    }
    return $this->db->query("SELECT z.PdANo,p.PdNm,z.GdANo,z.PdSeri,z.gvt,z.qty from trstok s
      INNER JOIN 
      (select a.*,(a.QtyAwal+a.QtyUpdate) gvt,sum(b.DSOQty-b.DSOQtyKrm) qty from detso b
        INNER JOIN trstok a on a.PdANo=b.PdANo and a.PdSeri=b.PdSeri and a.GdANo='GVT'
        WHERE b.DSOQty > b.DSOQtyKrm
        and a.GdANo='GVT'
        GROUP BY a.PdANo,a.PdSeri) z on s.PdANo=z.PdANo and s.PdSeri=z.PdSeri and s.GdANo='GVT'
      INNER JOIN msprod p on z.PdANo=p.PdANo
      WHERE z.gvt <> z.qty
      $kondisi")->num_rows();
  }

  function limit_allstok_store($limit, $start = 0, $key = '', $param = NULL){
    $kondisi = "";
    if (isset($key) && $key!="") {
      $kondisi = "AND z.PdANo = '".$key."'";
    }
    return $this->db->query("SELECT z.PdANo,p.PdNm,z.GdANo,z.PdSeri,z.gvt,z.qty from trstok s
      INNER JOIN 
      (select a.*,(a.QtyAwal+a.QtyUpdate) gvt,sum(b.DSOQty-b.DSOQtyKrm) qty from detso b
        INNER JOIN trstok a on a.PdANo=b.PdANo and a.PdSeri=b.PdSeri and a.GdANo='GVT'
        WHERE b.DSOQty > b.DSOQtyKrm
        and a.GdANo='GVT'
        GROUP BY a.PdANo,a.PdSeri) z on s.PdANo=z.PdANo and s.PdSeri=z.PdSeri and s.GdANo='GVT'
      INNER JOIN msprod p on z.PdANo=p.PdANo
      WHERE z.gvt <> z.qty
      $kondisi
      LIMIT $start, $limit")->result();
  }
  
}
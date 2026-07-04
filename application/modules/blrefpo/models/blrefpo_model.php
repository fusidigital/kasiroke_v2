<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Blrefpo_model extends CI_Model
{

    public $table = 'trbl';
    public $id = 'BLANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    // get data by id
    function get_by_id($id)
    {
        $q = $this->db->select("a.*,d.SpPKP,c.SpANo, d.SpNm, d.SpAlmt, d.SpTelp, d.SpFax, d.SpKota, c.PSANo, c.POTgl, c.POKet, c.POKonsy, IF(k.KBANo IS NULL,'', k.KBANo) sts_kb")
        ->from("trbl a")
        ->join("trporefso c","c.PSANo=a.BLANo","LEFT")
        ->join("mssupp d","c.SpANo=d.SpANo","LEFT")
        ->join("detkb k","k.DKBRefNo=a.BLANo","LEFT")
        ->where("a.BLJnsRef", "p")
        ->where('a.BLANo', $id);
        return $q->get()->row();
    }
    
    function get_data_ps($limit, $start = 0, $key = NULL ,$param=NULL) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("d.*, a.*, b.SpNm, c.SaANo, c.SaNm, e.UsrKd, e.UsrANo, e.UsrNm")
        ->from("trporefso a")
        ->join("detporefso f","a.PSANo=f.PSANo","INNER")
        ->join("msprod g","f.PdANo=g.PdANo","LEFT")
        ->join("msmerk h","h.MrANo=g.MrANo","LEFT")
        ->join("mssupp b","a.SpANo=b.SpANo")
        ->join("trso d","LEFT(a.PSANo,15) = d.SOANo","INNER",FALSE)
        ->join("mssales c","d.SOSales=c.SaANo","LEFT")
        ->join("msuserid e","a.POLsUsr=e.UsrANo","LEFT")
        ->order_by("a.POTgl","DESC")
        ->limit($limit,$start);

        if ($key!='') {
          $q = $q->where("(a.PSANo LIKE '%".$key."%')",NULL,FALSE);
      }

      if (isset($param['bl']) && $param['bl']!='') {
          $q = $q->join("trbl i","a.PSANo=i.BLANo","LEFT")
          ->where("IF(i.BLANo IS NULL,'BELUM BL','SUDAH BL')='".$param['bl']."'");
      }
      if (isset($param['kode']) && $param['kode']!='') {
          $q = $q->where("(g.PdNm like '%".$param['kode']."%') or (g.PdANo like '%".$param['kode']."%'))");
      }
      return $q->get()->result();
  }


  function get_dataposo($id){
    $q = $this->db->select("c.SpANo, d.SpNm, d.SpAlmt, d.SpTelp, d.SpFax, d.SpKota, c.PSANo, c.POTgl, c.POKet, c.POKonsy")
    ->FROM("trporefso c")
    ->join("mssupp d","c.SpANo=d.SpANo","LEFT")
    ->where('c.PSANo', $id);
    return $q->get()->row();
}

    // get total rows
function total_rows($q = NULL, $ref = "B") {
    $q = $this->db->select("a.*,SUM(b.DBLTotNet) BLTotal,c.SpANo, d.SpNm, d.SpAlmt, d.SpTelp, d.SpFax, d.SpKota, c.PSANo, c.POTgl, c.POKet, c.POKonsy")
    ->from("trbl a")
    ->join("detbl b","a.BLANo=b.BLANo","LEFT")
    ->join("trporefso c","c.PSANo=a.BLANo","LEFT")
    ->join("mssupp d","c.SpANo=d.SpANo","LEFT")
    ->join("detkb k","k.DKBRefNo=a.BLANo","LEFT")
    ->where("a.BLJnsRef", "p");

    if (isset($param['kolom']) && $param['kolom']!="") {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input2']) && $param['input2']!="") {
        $q = $q->where("b.PdANo like '%".$param['input2']."%'");
    }
    if (isset($param['input1']) && $param['input1']!="") {
        $q = $q->where("(d.SpANo like '%".$param['input1']."%' or d.spnm like '%".$param['input1']."%')", null,false);
    }
    if (isset($param['bl']) && $param['bl']!="") {
        $q = $q->where("IF(k.KBANo IS NULL,'BELUM KB','SUDAH KB') = '".$param['bl']."'",NULL,false);
    }
    return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select("a.*,SUM(b.DBLTotNet) BLTotal,c.SpANo, d.SpNm, d.SpAlmt, d.SpTelp, d.SpFax, d.SpKota, c.PSANo, c.POTgl, c.POKet, c.POKonsy")
    ->from("trbl a")
    ->join("detbl b","a.BLANo=b.BLANo","LEFT")
    ->join("trporefso c","c.PSANo=a.BLANo")
    ->join("mssupp d","c.SpANo=d.SpANo","LEFT")
    ->where("a.BLJnsRef", "p")
    ->limit($limit, $start)
    ->group_by("a.BLANo")
    ->order_by("a.BLTgl", $order)
    ->order_by($param['kolom'], $order);

    if (isset($param['kolom']) && $param['kolom']!="") {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input2']) && $param['input2']!="") {
        $q = $q->where("b.PdANo like '%".$param['input2']."%'");
    }
    if (isset($param['input1']) && $param['input1']!="") {
        $q = $q->where("(d.SpANo like '%".$param['input1']."%' or d.spnm like '%".$param['input1']."%')", null,false);
    }
    if (isset($param['bl']) && $param['bl']!="") {
        $q = $q->join("detkb k","k.DKBRefNo=a.BLANo and k.DKBJnsRef='P'","LEFT");
        $q = $q->where("IF(k.KBANo IS NULL,'BELUM KB','SUDAH KB') = '".$param['bl']."'",NULL,false);
    }
    return $q->get()->result();
}

function cari_ref_bm($key = "")
{
    $q = $this->db->select("a.BMANo, a.BMTgl, b.POANo, b.POTgl, b.POKonsy, c.GdANo, c.GdKd, c.GdNm, d.SpANo, d.SpNm")
    ->from("trbmrefpo a")
    ->join("trpo b","LEFT(a.BMANo,15)=b.POANo","LEFT")
    ->join("msgud c","c.GdANo=a.GdANo","LEFT")
    ->join("mssupp d","d.SpANo=b.SpANo","LEFT")
    ->join("trbl e","e.BLANo=a.BMANo","LEFT")
    ->where("e.BLANo",NULL,FALSE)
    ->where("(a.BMANo LIKE '%$key%' OR c.GdKd LIKE '%$key%' OR c.GdNm LIKE '%$key%')",NULL,FALSE)
    ->order_by("a.BMANo","DESC")
    ->get("",20);
    return $q;
}

function cari_ref_po($key = "")
{
    $q = $this->db->select("a.*, b.SpNm, c.BLANo")
    ->from("trporefso a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("trbl c","a.PSANo=c.BLANo","LEFT")
    ->where("c.BLANo",NULL,FALSE)
    ->where("(a.PSANo LIKE '%$key%' OR b.SpANo LIKE '%$key%' OR b.SpNm LIKE '%$key%')",NULL,FALSE)
    ->order_by("a.PSANo","DESC")
    ->get("",20);
    return $q;
}

function get_detbl($bm = NULL)
{
    $q = $this->db->select("b.PdANo, b.DPOPs1, b.DPOPs2, b.DPOPs3, 
        b.DPORp, b.DPOQty, c.PdANo, c.PdNm, b.PdSeri, b.DPSSeq, c.PdSat, 
        c.PdKw, d.MrNm, b.DPOQty AS DBMQty, b.DPOHrgSatNet, b.DPODPP,
        f.DBLTotNet, f.DBLQty, f.DBLTotAdj, f.DBLFaktur,
        ROUND(100/(100-b.DPOPs1)*(100/(100-b.DPOPs2)*(100/(100-b.DPOPs3)*(b.DPOHrgSatNet+b.DPORp)))) hrg_asli, 
        (b.DPOHrgSatNet*b.DPOQty)+IFNULL(f.DBLTotAdj, 0) totnet")
    ->from("trporefso a")
    ->join("detporefso b","a.PSANo=b.PSANo","LEFT")
    ->join("msprod c","c.PdANo=b.PdANo","LEFT")
    ->join("msmerk d","d.MrANo=c.MrANo","LEFT")
    ->join("mspdhrg e","e.PdANo=c.PdANo","LEFT")
    ->join("detbl f","f.BLANo=a.PSANo and f.PdANo=b.PdANo and b.DPSSeq=f.DBLSeq","LEFT")
    ->where("a.PSANo",$bm)
    ->get();
    return $q->result();
}

function update_print($id){
    $this->db->query("UPDATE trbl SET BLPrint=BLPrint+1 WHERE BLANo='".$id."'");
}

}
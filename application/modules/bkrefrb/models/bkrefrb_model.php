<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bkrefrb_model extends CI_Model
{

    public $table = 'detbkrefrb';
    public $id = 'BKANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    private function get_select()
    {
        return $this->db->select("a.*,c.*,b.RBANo, b.RBKonsy, b.RBKet, b.RBTgl, c.SpANo, c.SpNm, d.GdANo, d.GdKd, d.GdNm  , SUM(e.DRBHrgSatNet*IFNULL(f.DBKQty,0)) total")
        ->select("d.GdAlmt, d.GdTelp, d.GdFax, d.GdKota, d.GdCP, IF(g.DKBRefNo IS NULL,'BELUM KB','SUDAH KB') kb, g.KBANo")
        ->from("trbkrefrb a")
        ->join("trretb b","LEFT(a.BKANo,15)=b.RBANo","LEFT")
        ->join("mssupp c","b.SpANo=c.SpANo","LEFT")
        ->join("msgud d","d.GdANo=a.GdANo","LEFT")
        ->join("detretb e","e.RBANo=b.RBANo","LEFT")
        ->join("detbkrefrb f","f.BKANo=a.BKANo AND f.PdANo=e.PdANo","LEFT")
        ->join('detkb g','g.DKBRefNo=a.BKANo AND g.DKBJnsRef="R"','LEFT')
        ->group_by("a.BKANo");
    }

    private function get_q($key = '')
    {
        return $this->get_select()
        ->where("(a.BKANo LIKE '%".$key."%'
            OR b.RBKonsy LIKE '%".$key."%'
            OR c.SpANo LIKE '%".$key."%'
            OR c.SpNm LIKE '%".$key."%'
            OR d.GdANo LIKE '%".$key."%'
            OR d.GdKd LIKE '%".$key."%'
            OR d.GdNm LIKE '%".$key."%'
            OR b.RBTgl LIKE '%".$key."%'
            OR b.RBKet LIKE '%".$key."%')");
    }

    // get data by id
    function get_by_id($id,$param=NULL)
    {
        return $this->get_select()
        ->where("a.BKANo",$id)
        ->get()->row();
    }
    
    // get total rows
    function total_rows($key = NULL,$param=NULL) {
        $q = $this->get_q($key);
        if (isset($param['kb']) && $param['kb']!="") {
            $q = $q->where("IF(g.DKBRefNo IS NULL,'BELUM KB','SUDAH KB')='".$param['kb']."'");
        }
        return $q->get()->num_rows();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order="DESC") {
       $q = $this->db->select("a.*,c.*,b.RBANo, b.RBKonsy, b.RBKet, b.RBTgl, c.SpANo, c.SpNm, d.GdANo, d.GdKd, d.GdNm  , SUM(e.DRBHrgSatNet*IFNULL(f.DBKQty,0)) total")
       ->select("d.GdAlmt, d.GdTelp, d.GdFax, d.GdKota, d.GdCP, IF(g.DKBRefNo IS NULL,'BELUM KB','SUDAH KB') kb, g.KBANo")
       ->from("trbkrefrb a")
       ->join("trretb b","LEFT(a.BKANo,15)=b.RBANo","LEFT")
       ->join("mssupp c","b.SpANo=c.SpANo","LEFT")
       ->join("msgud d","d.GdANo=a.GdANo","LEFT")
       ->join("detretb e","e.RBANo=b.RBANo","LEFT")
       ->join("detbkrefrb f","f.BKANo=a.BKANo AND f.PdANo=e.PdANo","LEFT")
       ->join('detkb g','g.DKBRefNo=a.BKANo AND g.DKBJnsRef="R"','LEFT')
       ->order_by("a.BKTgl", $order)
       ->order_by($param['kolom'], $order)
       ->group_by("a.BKANo")
       ->limit($limit,$start);

       if ($key!='') {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }
    if (isset($param['kb']) && $param['kb']!="") {
        $q = $q->where("IF(g.DKBRefNo IS NULL,'BELUM KB','SUDAH KB')='".$param['kb']."'");
    }
    return $q->get()->result();
}

function get_limit_data_rb($limit, $start = 0, $key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.SaANo, c.SaNm")
    ->from("trretb a")
    ->join("detretb d ","d.RBANo=a.RBANo")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("mssales c","a.RBUsr=c.SaANo","LEFT")
    ->limit($limit,$start)
    ->order_by("".$param['kolom_rb']."", "DESC")
    ->order_by("a.RBTgl","DESC");

    if ($key!='') {
      $q = $q->where("".$param['kolom_rb']." like '%".$key."%'");
  }
  if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("IF((b.SpKonsy)='Y','Y','N')='".$param['select1']."'");
  }
  if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("a.SpANo like '%".$param['input1']."%' or (b.SpNm LIKE '%".$param['input1']."%')");
  }
    // produk
  if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("d.PdANo like '%".$param['input2']."%'");
  }

  if (isset($param['status']) && $param['status']!="") {
      $q = $q->where("IF((d.DRBQtyBK-d.DRBQty)='0','1','0')='".$param['status']."'");
  }

  return $q->get()->result();
}

    //cari ref RB
function cari_ref_rb($key = NULL)
{
    $q = $this->db->select("a.*, b.SpNm")
    ->from("trretb a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("detretb c","a.RBANo=c.RBANo")
    ->like("a.RBANo",$key)
    ->or_like("b.SpANo",$key)
    ->or_like("b.SpNm",$key)
    ->order_by("a.RBTgl","DESC")
    ->group_by("a.RBANo")
    ->having("SUM(c.DRBQty) > SUM(c.DRBQtyBK)",FALSE);
    return $q->get('',20);
}

    //get new id
function get_new_bkrefrb_id($rb)
{
    if ($rb!='') {
        $usr = $this->session->userdata("user_id");
        $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.BKANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
        ->from("trbkrefrb a")
        ->where("LEFT(a.BKANo,15) = '$rb'",NULL,FALSE)
        ->get()->row();
        $user = $this->session->userdata("user_id");
        $id = $rb."-BK".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
        return $id;
    }
}

function get_detbk($rb=NULL,$bk=NULL)
{
    $q = $this->db->select("d.*, a.RBANo, b.BKANo, e.*, f.MrNm, c.DRBQty, c.DRBQtyBK,c.DRBSeq, 
        SUM(IFNULL(d.DBKQty, 0)) sdh_bk, c.DRBQty-SUM(IFNULL(d.DBKQty, 0)) blm_bk") 
    ->from("trretb a")
    ->join("detretb c","a.RBANo=c.RBANo","LEFT")
    ->join("trbkrefrb b","a.RBANo=LEFT(b.BKANo,15)","LEFT")
    ->join("detbkrefrb d","d.BKANo=b.BKANo AND d.PdANo=c.PdANo and c.DRBSeq=d.DBKSeq","LEFT")
    ->join("msprod e","e.PdANo=c.PdANo","LEFT")
    ->join("msmerk f","f.MrANo=e.MrANo","LEFT")
    ->where("a.RBANo",$rb)
    ->where("b.BKANo",$bk)
    ->group_by("c.PdANo")
    ->group_by("c.DRBSeq")
    ->order_by("c.DRBSeq ASC")
    ->order_by("c.PdANo ASC ");
    return $q->get()->result();
}

function get_datarb($rb=NULL)
{
    $q = $this->db->select("*")
    ->from("trretb a")
    ->join("detretb c","a.RBANo=c.RBANo","LEFT")
    ->join("mssupp s","s.SpANo=a.SpANo","LEFT")
    ->where("a.RBANo",$rb);
    return $q->get()->row();
}


function get_rb($rb=NULL)
{
    $q = $this->db->select("*")
    ->from("trretb a")
    ->join("detretb c","a.RBANo=c.RBANo","LEFT")
    ->join("mssupp s","s.SpANo=a.SpANo","LEFT")
    ->join("msprod e","e.PdANo=c.PdANo","LEFT")
    ->join("msmerk f","f.MrANo=e.MrANo","LEFT")
    ->where("a.RBANo",$rb)
    ->order_by("c.DRBSeq ASC")
    ->order_by("c.PdANo ASC");
    return $q->get()->result();
}

function get_produk($bk=NULL)
{
    $q = $this->db->select("a.*, b.*, c.*, d.MrANo, d.MrNm")
    ->from("trbkrefrb a")
    ->join("detbkrefrb b","a.BKANo=b.BKANo","LEFT")
    ->join("msprod c","c.PdANo=b.PdANo","LEFT")
    ->join("msmerk d","c.MrANo=d.MrANo","LEFT")
    ->where("a.BKANo",$bk)
    ->order_by("b.PdANo ASC ");
    return $q->get()->result();
}

    // insert data
function insert($data)
{
    $this->db->insert("trbkrefrb", $data);
}

    // update data
function update($id, $data)
{
    $this->db->where("BKANo", $id);
    $this->db->update("trbkrefrb", $data);
}

    // delete data
function delete($id)
{
    $this->db->where("BKANo", $id);
    $this->db->delete("trbkrefrb");
    $this->db->where("BKANo", $id);
    $this->db->delete("detbkrefrb");
}

function clearTmp()
{
    $user = $this->session->userdata("user_id");
    $data = array(
        'BKTgl'     => "",
        'BKLsUsr'   => $user,
    );
    $this->db->where($data);
    $this->db->delete("trbkrefrb");
    $this->db->query("DELETE a FROM detbkrefrb a
        LEFT JOIN trbkrefrb b ON a.BKANo=b.BKANo
        WHERE ISNULL(b.BKANo)");
}

function update_print($id) {
    $this->db->query("UPDATE trbkrefrb SET BKPrint=BKPrint+1 WHERE BKANo='".$id."'");
}
}
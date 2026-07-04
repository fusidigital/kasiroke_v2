<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bmrefpo_model extends CI_Model
{

    public $table = 'trbmrefpo';
    public $id = 'BMANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    private function get_select()
    {
        $q = $this->db->select("a.*,b.GdKd, b.GdNm, d.*,c.POANo, c.POKet, c.POTgl, c.POKonsy, IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') sts")
        ->from("trbmrefpo a")
        ->join("detbmrefpo t","t.BMANo=a.BMANo","LEFT")
        ->join("msgud b","a.GdANo=b.GdANo","LEFT")
        ->join("trpo c","LEFT(a.BMANo,15)=c.POANo","LEFT")
        ->join("mssupp d","d.SpANo=c.SpANo","LEFT")
        ->join("trbl e","a.BMANo=e.BLANo","LEFT");
        return $q;
    }

    function get_by_id($id){
        return $this->get_select()
        ->where("a.BMANo",$id)
        ->get()->row();
    }
    
    // get total rows
    function total_rows($key = NULL, $param=NULL) {        
        $q = $this->db->select("a.*,b.GdKd, b.GdNm, d.*,c.POANo, c.POKet, c.POTgl, IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') sts")
        ->from("trbmrefpo a")
        ->join("msgud b","a.GdANo=b.GdANo","LEFT")
        ->join("trpo c","LEFT(a.BMANo,15)=c.POANo","LEFT")
        ->join("mssupp d","d.SpANo=c.SpANo","LEFT")
        ->join("trbl e","a.BMANo=e.BLANo","LEFT")
        ->where("a.id_cabang", $this->session->userdata('id_cabang'))
        ->where('a.BMTgl != ""');

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['konsy']) && $param['konsy']!="") {
            $q = $q->where("c.POKonsy",$param['konsy']);
        }
        if (isset($param['input2']) && $param['input2']!="") {
            $q = $q->join("detbmrefpo t","t.BMANo=a.BMANo","LEFT")
            ->where("t.PdANo LIKE '%".$param['input2']."%'",NULL,FALSE)
            ->group_by("a.BMANo");
        }
        if (isset($param['bl']) && $param['bl']!="") {
            $q = $q->where("IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') = '".$param['bl']."'",NULL,false);
        }

        return $q->get()->num_rows();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order="DESC") {
        $q = $this->db->select("a.*,b.GdKd, b.GdNm, d.*,c.POANo, c.POKet, c.POTgl, IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') sts")
        ->from("trbmrefpo a")
        ->join("detbmrefpo t","t.BMANo=a.BMANo","LEFT")
        ->join("msgud b","a.GdANo=b.GdANo","LEFT")
        ->join("trpo c","LEFT(a.BMANo,15)=c.POANo","LEFT")
        ->join("mssupp d","d.SpANo=c.SpANo","LEFT")
        ->join("trbl e","a.BMANo=e.BLANo","LEFT")
        ->order_by("a.BMTgl",$order)
        ->where('a.BMTgl != ""')
        ->where("a.id_cabang", $this->session->userdata('id_cabang'))
        ->group_by("a.BMANo")
        ->limit($limit,$start);

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['konsy']) && $param['konsy']!="") {
            $q = $q->where("c.POKonsy",$param['konsy']);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
          if (isset($param['input2']) && $param['input2']!="") {
            $q = $q->join("msprod f","f.PdANo=t.PdANo","LEFT")
            ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
            ->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
        }
    }

    if (isset($param['bl']) && $param['bl']!="") {
        $q = $q->where("IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') = '".$param['bl']."'",NULL,false);
    }

    return $q->get()->result();
}

    // insert data
function insert($data)
{
    $this->db->insert('trbmrefpo', $data);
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
    if ($id!='0' && $id!='') {
        $this->db->where("BMANo", $id);
        $this->db->delete("trbmrefpo");
        $this->db->where("BMANo", $id);
        $this->db->delete("detbmrefpo");
    }
}

function cari_ref_po($key='')
{
    $q = $this->db->select("a.*, b.SpNm,b.SpKonsy, c.GdKd, c.GdNm")
    ->from("trpo a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("detpo e","a.POANo=e.POANo")
    ->where("(a.POANo LIKE '%$key%' OR b.SpANo 
        LIKE '%$key%' OR b.SpNm LIKE '%$key%' )
        AND e.DPOQty>e.DPOQtyBM")
    ->group_by("a.POANo")
    ->order_by("a.POANo","DESC");
    return $q->get('',20);
}

    //get new code bm ref po
function get_new_bmrefpo_id($po = ''){
    if ($po!='') {
        $usr = $this->session->userdata("user_id");
        $q = $this->db->query("SELECT * FROM trbmrefpo a WHERE a.BMANo LIKE '$po%' 
           AND (ISNULL(a.BMTgl) OR a.BMTgl='') AND BMLsUsr='$usr'");
        if ($q->num_rows()==0) {
            $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.BMANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
            ->from("trbmrefpo a")
            ->where("LEFT(a.BMANo,15) = '$po'",NULL,FALSE)
            ->get()->row();
            $user = $this->session->userdata("user_id");
            $id = $po."-BM".str_pad($q->newid, 2, '0', STR_PAD_LEFT);

            return $id;
        } else {
            return $q->row()->BMANo;
        }
    }
}

function cari_produk_po($po='',$key='')
{
    if ($po!='') {
        $q = $this->db->select("b.DPOQty, c.*, d.MrNm")
        ->from("trpo a")
        ->join("detpo b","a.POANo=b.POANo","LEFT")
        ->join("msprod c","b.PdANo=c.PdANo","LEFT")
        ->join("msmerk d","c.MrANo=d.MrANo","LEFT")
        ->where("a.POANo",$po)
        ->where("(c.PdANo LIKE '%".$key."%' OR c.PdNm LIKE '%".$key."%')");
        return $q->get();
    }
}

function get_detbm($po=NULL,$bm=NULL){
    $q = $this->db->select("g.*, a.POANo, b.BMANo, e.*, f.MrNm, c.DPOSeq, c.DPOQty, c.DPOQtyCek, ifnull(g.PdSeri,c.PdSeri) PdSeri")
    ->select("c.DPOQtyBM, c.DPOQtyBM sdh_bm, c.DPOQty-c.DPOQtyBM blm_bm,c.DPODPP,DPOHrgSatNet")
    ->from("trpo a")
    ->join("trbmrefpo b","LEFT(b.BMANo,15)=a.POANo","LEFT")
    ->join("detpo c","c.POANo=a.POANo","LEFT")
    ->join("msprod e","c.PdANo=e.PdANo","LEFT")
    ->join("msmerk f","e.MrANo=f.MrANo","LEFT")
    ->join("detbmrefpo g","g.BMANo='".$bm."' AND g.PdANo=c.PdANo AND c.DPOSeq=g.DBMSeq","LEFT")
    ->where("a.POANo",$po)
    ->group_by("c.PdANo, c.DPOSeq")
    ->order_by("c.DPOSeq","ASC");
    return $q->get()->result();
}

function get_produk_bm($bm=NULL){
    $q = $this->db->select("*")
    ->from("trbmrefpo a")
    ->join("detbmrefpo b","a.BMANo=b.BMANo","LEFT")
    ->join("msprod e","e.PdANo=b.PdANo","LEFT")
    ->join("msmerk f","e.MrANo=f.MrANo","LEFT")
    ->where("a.BMANo",$bm)
    ->order_by("e.PdANo","ASC");
    return $q->get()->result();
}

function is_exist_pd($bm='',$pd='')
{
    $q = $this->db->where("BMANo",$bm)
    ->where("PdANo",$pd)
    ->get("detbmrefpo")
    ->num_rows();
    return $q>0;
}

function insert_detbm()
{
    $bm = $this->input->post("BMANo");
    $pd = $this->input->post("PdANo");
    $data = array(
        'BMANo'     => $bm, 
        'DBMSeq'    => $this->input->post("DBMSeq"), 
        'PdANo'     => $pd, 
        'PdSeri'    => $this->input->post("PdSeri"), 
        'DBMQty'    => $this->input->post("DBMQty"),  
    );
    if ($this->is_exist_pd($bm,$pd)) {
        $data = array(
            'BMANo'     => $bm, 
            'PdANo'     => $pd, 
            'PdSeri'    => $this->input->post("PdSeri"), 
            'DBMQty'    => $this->input->post("DBMQty"),  
        );
        $kondisi = array(
            'BMANo' => $bm, 
            'PdANo' => $pd, 
        );
        $this->db->where($kondisi);
        $this->db->update("detbmrefpo",$data);
    } else {
        $this->db->insert("detbmrefpo",$data);
    }
}

function clearTmp()
{
        // $user = $this->session->userdata("user_id");
        // $data = array(
        //             'BMTgl'     => "",
        //             'BMLsUsr'   => $user,
        //         );
        // $this->db->where($data);
        // $this->db->delete("trbmrefpo");
        // $this->db->query("DELETE a FROM detbmrefpo a
        //     LEFT JOIN trbmrefpo b ON a.BMANo=b.BMANo
        //     WHERE ISNULL(b.BMANo)");
}

function update_print($id){
    $this->db->query("UPDATE trbmrefpo SET BMPrint=BMPrint+1 WHERE BMANo='".$id."'");
}

function get_status_bl($id) 
{
  $this->db->_protect_identifiers=false;
  $q = $this->db->select("a.BMANo, IF(b.BLANo IS NULL,'BELUM BL','SUDAH BL') sts") 
  ->from("trbmrefpo a")
  ->join("trbl b","a.BMANo=b.BLANo","LEFT")
  ->where("a.BMANo", $id)
  ->get()->row();
  return $q->sts;
}
}
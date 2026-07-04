<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Giro_keluar_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }
    function get_by_id($id)
    {
        $this->db->where('GiNo', $id);
        return $this->db->get('trgiro')->row();
    }
    function get_giro_cetak($id)
    {
        $this->db->where("GiNo LIKE '%".$key."%' ",null,false);
        return $this->db->get('trgiro')->row();
    }
    function get_giro($id)
    {
        $this->db->where('GiNo', $id);
        return $this->db->get('trgiro')->row();
    }
// get total rows
    function total_rows($key = NULL, $param=NULL) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("g.*")
        ->from("trgiro g")
        ->join("msbank b","b.BnANo=g.BnANo","left")
        ->where("g.GiJns","K");

        if ($key!='') {
            $q = $q->where("('".$param['kolom']."' LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['status']) && $param['status']!="") {
          $q = $q->select("IF(g.GiTglCair, '1','0') = '".$param['status']."'");
      }
      if (isset($param['select2']) && $param['select2']!="") {
        $q = $q->where("g.GiLock='".$param['select2']."'",null,false);
    }
    if (isset($param['select1']) && $param['select1']!="") {
        $q = $q->where("IF((g.GiRp-g.GiUsed)=0, '0','1') = '".$param['select1']."'");
    }

    return $this->db->count_all_results();
}

// get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("g.*")
    ->from("trgiro g")
    ->join("msbank b","b.BnANo=g.BnANo","left")
    ->where("g.GiJns","K")
    ->order_by($param['kolom'], $order)
    ->limit($limit,$start);

    if ($key!='') {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['status']) && $param['status']!="") {
      $q = $q->having("IF(g.GiTglCair, '1','0') = '".$param['status']."'");
  }
  if (isset($param['select2']) && $param['select2']!="") {
    $q = $q->where("g.GiLock='".$param['select2']."'",null,false);
}
if (isset($param['select1']) && $param['select1']!="") {
    $q = $q->where("IF((g.GiRp-g.GiUsed)=0, '0','1') = '".$param['select1']."'");
}

return $q->get()->result();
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
    if ($id!="") {
        $this->db->where('GiNo', $id);
        $this->db->delete('trgiro');
    }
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
          'GiJns' => 'K',
      );
        $this->db->insert('trgiro',$data);
        return true;
    } else {
        return false;
    }
}
//insert detail M
function insert_bukugiro()
{
    $user = $this->session->userdata("user_id");
    $data=array(
        'nomor' => $this->input->post('nomor').''.$this->input->post('GiNo'),    
        'user' => $user,   
    );
    $this->db->insert("setgiro",$data);
}

//cair giro
function cair_giro($no=null)
{
    $data=array(
        'GiTglCair' => $this->input->post('tgl'),     
    );

    $this->db->where('GiNo', $no);
    $this->db->update("trgiro" ,$data);
}

function insert_bukugiroAll()
{
    $user = $this->session->userdata("user_id");
    $data = $this->db->query("select * from setgiro where user='$user'");
    foreach($data->result() as $row){
        $data=array(
            'GiNo' => $row->nomor,    
            'GiJns' => 'K', 
            'GiNmBank' => $this->input->post('GiNmBank'), 
            'BnANo' => $this->input->post('BnANo'), 
            'GiTglTrans' =>  '',
            'GiUsed' => '0', 
            'GiRp' => '0', 
            'GiLsUsr' => $user,
            'GiLock' => 'N',
            'GiLsUpd' => date('ymd'), 
        );
        $q = $this->db->query("select * from trgiro where GiNo='".$row->nomor."'");
        if ($q->num_rows()==0) {
           $this->db->insert("trgiro",$data);
       }
   }
}

function insert_detail()
{
    $q = $this->db->select("*")
    ->from("detjuman a")
    ->where("a.GiNo",$this->input->post("GiNo"))
    ->where("a.AcPKd",$this->input->post("AcPKd"))
    ->get();

    if ($q->num_rows()==0) {    
        $data=array(
            'GiNo' => $this->input->post('GiNo'),
            'AcPKd'    => $this->input->post('AcPKd'),
            'DpKd'    => $this->input->post('DpKd'),
            'DJmSaldoD'    => convert_rupiah($this->input->post('d')),
            'DJmSaldoK'    => convert_rupiah($this->input->post('k')),
            'DJmKet'    => $this->input->post('DJmKet')        
        );
        $this->db->insert("detjuman",$data);
    } else {
        $data=array(
            'GiNo' => $this->input->post('GiNo'),
            'AcPKd'    => $this->input->post('AcPKd'),
            'DpKd'    => $this->input->post('DpKd'),
            'DJmSaldoD'    => convert_rupiah($this->input->post('d')),
            'DJmSaldoK'    => convert_rupiah($this->input->post('k')),
            'DJmKet'    => $this->input->post('DJmKet')         
        );      
        $this->db->where("GiNo",$this->input->post("GiNo"))
        ->where("AcPKd",$this->input->post("AcPKd"));
        $this->db->update('detjuman', $data);
    }
    return true;
}

function delete_detail($kondisi){
    $this->db->where($kondisi);
    $this->db->delete("detjuman");
}

function ambil_giro($no=null) {
    $q = $this->db->query("SELECT * FROM trgiro g
        JOIN byrso b ON g.GiNo=b.BSORefNo
        JOIN trso so ON SUBSTR(b.BSOANo,1,15)=so.SOANo 
        where b.TBANo='$no'");
    return $q->result();
}
//mendapatkan nomor giro baru
function nourut($p = "K") //PO atau PK [Konsinyasi]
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

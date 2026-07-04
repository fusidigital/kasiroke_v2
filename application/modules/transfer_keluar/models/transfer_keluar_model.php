<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Transfer_keluar_model extends CI_Model
{


    function __construct()
    {
        parent::__construct();
    }

    function update_print($id){
        $this->db->query("UPDATE trtransfer SET TfPrint=TfPrint+1 WHERE TfANo='".$id."'");
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('t.TfANo', $id)
        ->join('msbank b','b.BnANo=t.BnANo','left');
        return $this->db->get('trtransfer t')->row();
    }
    
    // get total rows
    function total_rows($key = NULL, $param = null) {
     $this->db->_protect_identifiers=false;
     $q = $this->db->select("*")
     ->from("trtransfer t")
     ->join('msbank b','b.BnANo=t.BnANo','left')
     ->where('t.TfJns', 'K');

     if ($key!='') {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['select1']) && $param['select1']!="") {
        $q = $q->where("IF((t.TfRp - t.TfUsed) > 0, '>0','=0') = '".$param['select1']."'");
    }

    if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->where("b.BnNm like '%".$param['kode']."%' or t.BnANo like '%".$param['kode']."%'");
    }

    return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order = null) {
 $this->db->_protect_identifiers=false;
 $q = $this->db->select("*")
 ->from("trtransfer t")
 ->join('msbank b','b.BnANo=t.BnANo','left')
 ->where('t.TfJns', 'K')
 ->limit($limit, $start)
 ->order_by($param['kolom'], $order);

 if ($key!='') {
    $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
}else{

}
if (isset($param['select1']) && $param['select1']!="") {
    $q = $q->where("IF((t.TfRp - t.TfUsed) > 0, '>0','=0') = '".$param['select1']."'");
}

if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("b.BnNm like '%".$param['kode']."%' or t.BnANo like '%".$param['kode']."%'");
}

return $this->db->get()->result();
}

    // insert data
function insert($data)
{
    return $this->db->insert('trtransfer', $data);
}

    // update data
function update($id, $data)
{
    $this->db->where('TfANo', $id);
    return $this->db->update('trtransfer', $data);
}

    // delete data
function delete($id)
{
    if ($id!="") {
     $this->db->where('TfANo', $id);
     $this->db->delete('trtransfer');
 }
}
    //ajax

function isexist_tf_no($ID){
    $q = $this->db->where("TfANo",$ID)
    ->get("trtransfer")
    ->num_rows();
    return ($q>0);
}

function insert_no_tf($id = null)
{
    $user = $this->session->userdata('user_id');
    $q = $this->db->select("*")
    ->from("trtransfer")
    ->where("TfANo", $id)
    ->where("TfLsUsr", $user)
    ->get();

    if ($q->num_rows()==0) { 
        $data = array('TfANo'   => $id,
          'TfLsUsr' => $user,
          'TfJns' => 'K',
      );
        $this->db->insert('trtransfer',$data);
        return true;
    } else {
        return false;
    }
}
//insert detail M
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

function nourut($p = "TK", $tgl = null)
{
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
  }

  $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(tfano,6),'/','') AS signed)),1000)+1 new_id 
      FROM trtransfer a WHERE TfJns='K' AND SUBSTR(TfANo,6,4) = '$tgl'")->row();
  $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
  if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
  } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
  }

  return $new_id;
}


function lock($id = "")
{
  if ($id!="") {
    $cek = $this->db->where("TfANo",$id)
    ->get("trtransfer")->row();

    if ($cek->TfLock=="Y") {
      $l = "N";
  } else {
      $l = "Y";
  }
  $data = array(
      'TfLock'  => $l,
      'TfLsUpd' => date('ymdhi'),
      'TfLsUsr' => $this->session->userdata('user_id')
  );
  $this->db->update("trtransfer",$data, array('TfANo' => $id));
  return ($l=="N"?"unlock":"lock");
}
}


}

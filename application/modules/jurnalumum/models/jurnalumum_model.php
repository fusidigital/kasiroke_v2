<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Jurnalumum_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
  }
// get data by id
  function get_by_id($id)
  {
    $this->db->select('a.*, b.UsrKd');
    $this->db->join('msuserid b', 'a.JmApprUsr=b.UsrANo', 'left');
    $this->db->where('JmANo', $id);
    $this->db->where("JmJns", 'JU');
    return $this->db->get('trjuman a')->row();
  }

  function cek_voucer($id,$JmANo = "")
  {
    return $this->db->query("SELECT *
      FROM (trjuman)
      WHERE `JmVouc` =  '$id'
      AND `JmJns` =  'JU'
      AND JmANo!='$JmANo'")->row();
  }
  function get_giro($id)
  {
    $this->db->where('GiNo', $id);
    return $this->db->get('trgiro')->row();
  }

// get total rows
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('t.JmANo') 
    ->from('trjuman t')
    ->where("JmJns = 'JU'")
    ->join('detjuman d','d.JmANo=t.JmANo','LEFT')
    ->join('msaccper p','p.AcPKd=d.AcPKd','LEFT')
    ->where("t.id_cabang", $this->session->userdata('id_cabang'))
    ->group_by('t.JmANo');

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("(p.AcPKd like '%".$param['input1']."%' or p.AcpNm like '%".$param['input1']."%')");
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("t.JmTgl like '%".$param['input2']."%'");
    }
    if(isset($param['status']) && $param['status']!="") {
      if($param['status']=="Y") {
        $q = $q->where("t.JmApprTgl != '00000000'");
      } else {
        $q = $q->where("t.JmApprTgl = '00000000'");
      }
    }
    return $this->db->get()->num_rows();
  }

// get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('t.*, sum(d.DJmSaldoD) DJmSaldoD, sum(d.DJmSaldoK) DJmSaldoK, b.UsrNm') 
    ->from('trjuman t')
    ->where("t.JmJns = 'JU'")
    ->join('msuserid b', 't.JmApprUsr=b.UsrANo', 'left')
    ->join('detjuman d','d.JmANo=t.JmANo','LEFT')
    ->join('msaccper p','p.AcPKd=d.AcPKd','LEFT')
    ->order_by("t.JmLsUpd", $order)
    ->order_by($param['kolom'], $order)
    ->where("t.id_cabang", $this->session->userdata('id_cabang'))
    ->group_by('t.JmANo')
    ->limit($limit,$start);
    
    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("(p.AcPKd like '%".$param['input1']."%' or p.AcpNm like '%".$param['input1']."%')");
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("t.JmTgl like '%".$param['input2']."%'");
    }
    if(isset($param['status']) && $param['status']!="") {
      if($param['status']=="Y") {
        $q = $q->where("t.JmApprTgl != '00000000'");
      } else {
        $q = $q->where("t.JmApprTgl = '00000000'");
      }
    }
    return $q->get()->result();
  }

// insert data
  function insert($data)
  {
    $this->db->insert('trjuman', $data);
  }

// update data
  function update($id, $data)
  {
    $this->db->where('JmANo', $id);
    $this->db->update('trjuman', $data);
  }

  function updateVendor($id,$data)
  {
    $this->db->where('JmANo',$id);
    $this->db->update('detjuman',$data);
  }

// delete data
  function delete($id)
  {
    if ($id!="") {
      $this->db->where("JmANo", $id);
      $this->db->delete("detjuman");
      $this->db->where("JmANo", $id);
      $this->db->delete("trjuman");
    }
  }
// ajax

  function isexist_gm_no($ID){
    $q = $this->db->where("JmANo",$ID)
    ->get("trjuman")
    ->num_rows();
    return ($q>0);
  }

  function insert_gm_bo($id = null)
  {
    $user = $this->session->userdata('user_id');
    $q = $this->db->select("*")
    ->from("trjuman")
    ->where("JmANo", $id)
    ->where("JmLsUsr", $user)
    ->get();

    if ($q->num_rows()==0) { 
      $data = array('JmANo'   => $id,
        'JmLsUsr' => $user,
        'JmJns' => 'JU',
      );
      $this->db->insert('trjuman',$data);
      return true;
    } else {
      return false;
    }
  }
//insert detail GM
  function insert_detail()
  {
    $cek = $this->db->select("*")
    ->from("detjuman a")
    ->where("a.JmANo",$this->input->post("JmANo"))
    ->where("a.AcPKd",$this->input->post("acp"))
    ->get();

    $JmANo=$this->input->post('JmANo');
    $data=array(
      'JmANo' => $JmANo,
      'AcPKd'    => $this->input->post('AcPKd'),
      'DpKd'    => $this->input->post('DpKd'),
      'DJmSaldoD'    => convert_rupiah($this->input->post('d')),
      'DJmSaldoK'    => convert_rupiah($this->input->post('k')),
      'DJmKet'    => $this->input->post('DJmKet'),
      'DJmSeq' => ''
    );
    $datas=array(
      'JmANo' => $this->input->post('JmANo'),
      'AcPKd'    => $this->input->post('acp'),
      'DpKd'    => $this->input->post('dep'),
      'DJmSaldoD'    => convert_rupiah($this->input->post('k')),
      'DJmSaldoK'    => '0',
      'DJmKet'    => $this->input->post('DJmKet'),
      'DJmSeq' => ''
    );

    $this->db->insert("detjuman",$data);
    $this->db->insert("detjuman",$datas);
    return true;
  }

  function update_detail($kondisi)
  {
    $JmANo=$this->input->post('JmANo');
    $data=array(
      'JmANo' => $JmANo,
      'AcPKd'    => $this->input->post('AcPKd'),
      'DpKd'    => $this->input->post('DpKd'),
      'DJmSaldoD'    => convert_rupiah($this->input->post('d')),
      'DJmSaldoK'    => convert_rupiah($this->input->post('k')),
      'DJmKet'    => $this->input->post('DJmKet'),
    );
    $this->db->where($kondisi);
    $this->db->update("detjuman",$data);

    return true;
  }

  function tampil_gm($no=null, $acc=null, $btn="Simpan") {

    $q = $this->db->select("*")
    ->from("detjuman d")
    ->join('trjuman t','t.JmANo=d.JmANo')
    ->join('msaccper a','a.AcPKd=d.AcPKd')
    ->join('msdept dp','dp.DpKd=d.DpKd')
    ->where("t.JmJns", 'JU')
    ->where("t.JmANo", $no)
    ->order_by("d.DJmSeq","ASC");
    if ($btn!="Simpan") {
      $q = $q->where("d.AcPKd <> '$acc'");
    }
    return $q->get()->result();
  }
//mendapatkan nomor giro baru
  function nourut($p = "JU", $tgl = null)
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(JmANo,6),'/','') AS signed)),1000)+1 new_id 
      FROM trjuman a WHERE a.JmJns='JU' and SUBSTR(JmANo,6,4) = '$tgl'")->row();
    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
    if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
    } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
    }

    return $new_id;
  }

}

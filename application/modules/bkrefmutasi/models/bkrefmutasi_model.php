<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Bkrefmutasi_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

    // get all
  function get_all()
  {
    $this->db->order_by('MuANo', 'DESC');
    return $this->db->get('trmutasibk')->result();
  }

    // get data by id
  function get_by_id($id)
  {
    $this->db->select('a.*,mk.*, e.GdKd, e.GdNm, b.GdKd GdKd1, b.GdNm GdNm1, b.GdAlmt GdAlmt1, b.GdKota GdKota1, b.GdTelp GdTelp1, b.GdFax GdFax1,
      c.GdKd GdKd2, c.GdNm GdNm2, c.GdAlmt GdAlmt2, c.GdKota GdKota2, c.GdTelp GdTelp2, c.GdFax GdFax2, d.UsrKd, d.UsrNm');
    $this->db->join('trmutasi a','a.MuANo=mk.MuANo','left');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->join('msgud e','mk.GdANo=e.GdANo','left');
    $this->db->join('msuserid d','mk.MKLsUsr=d.UsrANo','left');
    $this->db->where('mk.MKANo', $id);
    return $this->db->get('trmutasibk mk')->row();
  }

    // get total rows
  function total_rows($q = NULL) {
    $this->db->join('trmutasi a','a.MuANo=mk.MuANo','left');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->join('msgud e','mk.GdANo=e.GdANo','left');
    $this->db->join('msuserid d','mk.MKLsUsr=d.UsrANo','left');
    $this->db->where("a.MuTgl!=''
     AND (mk.MKANo LIKE '%$q%' 
     OR mk.MKTgl LIKE '%$q%' 
     OR mk.MKKet LIKE '%$q%' 
     OR a.GdANo1 LIKE '%$q%' 
     OR b.GdKd LIKE '%$q%' 
     OR b.GdNm LIKE '%$q%' 
     OR a.GdANo2 LIKE '%$q%' 
     OR c.GdKd LIKE '%$q%' 
     OR c.GdNm LIKE '%$q%' 
     OR mk.MKLsUsr LIKE '%$q%' 
     OR d.UsrKd LIKE '%$q%' 
     OR d.UsrNm LIKE '%$q%')",null,false);
    $this->db->where("mk.MKTgl!=''",null,false);
    $this->db->from('trmutasibk mk');
    return $this->db->count_all_results();
  }

    // get data with limit and search
  function get_limit_data($limit, $start = 0, $q = NULL) {
    $this->db->select('a.*, mk.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm');
    $this->db->join('trmutasi a','a.MuANo=mk.MuANo','left');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->join('msgud e','mk.GdANo=e.GdANo','left');
    $this->db->join('msuserid d','mk.MKLsUsr=d.UsrANo','left');
    $this->db->where("a.MuTgl!=''
     AND (mk.MKANo LIKE '%$q%' 
     OR mk.MKTgl LIKE '%$q%' 
     OR mk.MKKet LIKE '%$q%' 
     OR a.GdANo1 LIKE '%$q%' 
     OR b.GdKd LIKE '%$q%' 
     OR b.GdNm LIKE '%$q%' 
     OR a.GdANo2 LIKE '%$q%' 
     OR c.GdKd LIKE '%$q%' 
     OR c.GdNm LIKE '%$q%' 
     OR mk.MKLsUsr LIKE '%$q%' 
     OR d.UsrKd LIKE '%$q%' 
     OR d.UsrNm LIKE '%$q%')",null,false);
    $this->db->where("mk.MKTgl!=''",null,false);
    $this->db->limit($limit, $start);
    return $this->db->get('trmutasibk mk')->result();
  }

  function cari_ref($gd, $q = NULL)
  {
    $this->db->select('a.*,b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->where('a.GdANo1',$gd);
    $this->db->where("a.MuTgl!=''
     AND (a.MuANo LIKE '%$q%'  
     OR b.GdKd LIKE '%$q%' 
     OR b.GdNm LIKE '%$q%'  
     OR c.GdKd LIKE '%$q%' 
     OR c.GdNm LIKE '%$q%')",NULL,false);
    $this->db->limit(20);
    $this->db->order_by("a.MuANo","DESC");
    return $this->db->get('trmutasi a');
  }

  //get new id
  function get_new_id($muano = '')
  {
    if ($muano!='') {
      $usr = $this->session->userdata("user_id");
      $q = $this->db->query("SELECT * FROM trmutasibk a WHERE a.MuANo = '$muano' 
       AND (ISNULL(a.MKTgl) OR a.MKTgl='') AND MKLsUsr='$usr'");
      if ($q->num_rows()==0) {
        $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.MKANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
        ->from("trmutasibk a")
        ->where("a.MuANo = '$muano'",NULL,FALSE)
        ->get()->row();
        $user = $this->session->userdata("user_id");
        $id = $muano."-BK".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
        $data = array(
          'MKANo'     => $id,
          'MuANo'     => $muano,
          'MKPrint'   => 0,
          'MKLsUpd'   => idate("U"),
          'MKLsUsr'   => $user
          );
        $this->insert($data);
        return $id;
      } else {
        return $q->row()->MKANo;
      }
    }
  }

  function get_produk($MuANo = '')
  {
    return $this->db->query("SELECT * FROM detmutasibk a
      left JOIN msprod b ON b.PdANo=a.PdANo
      left JOIN msmerk c ON c.MrANo=b.MrANo
      WHERE a.MuANo='$MuANo'")->result();

  }

  function get_detail($mkano = '')
  {
    return $this->db->query("SELECT c.PdANo, c.PdSeri, e.PdNm, e.PdSat, e.PdUkrn, e.PdWarna, f.MrNm, c.DMuQty, d.QtyMutasi, d.QtyKeluar,
      c.DMuQtyKirim, c.DMuQtyTerima
      FROM trmutasi a 
      LEFT JOIN trmutasibk b ON a.MuANo=b.MuANo
      LEFT JOIN detmutasi c ON a.MuANo=c.MuANo
      LEFT JOIN detmutasibk d ON b.MKANo=d.MKANo AND c.PdANo=d.PdANo
      LEFT JOIN msprod e ON e.PdANo=c.PdANo
      LEFT JOIN msmerk f ON f.MrANo=e.MrANo
      WHERE b.MKANo='$mkano'")->result();
  }

  function isexist_ID($id){
    $q = $this->db->where("MuANo",$id)
    ->get("trmutasibk")
    ->num_rows();
    return ($q>0);
  }

        // insert Nomor PO
  function insert_ID($id = null)
  {
    if ($id!=null) {
      $user = $this->session->userdata('user_id');
      $data = array('MuANo'   => $id,
        'MuLsUsr' => $user,
        'MuLsUpd' => date('ymdhi'));
      $this->db->insert('trmutasibk',$data);
      return true;
    } else {
      return false;
    }
  }

  function insert_det($ket=NULL)
  {
    $q = $this->db->select("*")
    ->from("detmutasibk a")
    ->where("a.MuANo",$this->input->post("MuANo"))
    ->where("a.PdANo",$this->input->post("PdANo"))
    ->get();
    if ($q->num_rows()==0) {
      $data = array('MuANo' => $this->input->post("MuANo"),
       'DMuSeq' => $this->input->post("DMuSeq"),
       'PdANo'  => $this->input->post("PdANo"),
       'PdSeri' => $this->input->post("PdSeri"),
       'DMuQty' => $this->input->post("DMuQty"),
       );
      $this->db->insert("detmutasibk",$data);
    } else {
      $qty_lama = $q->row()->DMuQty;
      if ($ket=="edit") {
        $qty_lama = 0;
      }
      $seq_lama = $q->row()->DMuSeq;
      $this->db->where("MuANo",$this->input->post("MuANo"))
      ->where("PdANo",$this->input->post("PdANo"));
      $this->db->delete("detmutasibk");
      $data = array('MuANo'       => $this->input->post("MuANo"),
       'DMuSeq'       => $seq_lama,
       'PdANo'        => $this->input->post("PdANo"),
       'PdSeri'       => $this->input->post("PdSeri"),
       'DMuQty'       => $qty_lama + $this->input->post("DMuQty"),
       );
      $this->db->insert("detmutasibk",$data);
    }
    return true;
  }



    // insert data
  function insert($data)
  {
    $this->db->insert('trmutasibk', $data);
  }

    // update data
  function update($id, $data)
  {
    $this->db->where('MKANo', $id);
    $this->db->update('trmutasibk', $data);
  }

    // delete data
  function delete($id)
  {
    $this->db->where('MKANo', $id);
    $this->db->delete('detmutasibk');
    $this->db->where('MKANo', $id);
    $this->db->delete('trmutasibk');
  }

  function delete_det($kondisi){
    $q = $this->db->where($kondisi)
    ->get("detmutasibk")->row();
    $seq = $q->DMuSeq;
    $this->db->where($kondisi);
    $this->db->delete("detmutasibk");
    $this->db->query("UPDATE detmutasibk SET DMuSeq=DMuSeq-1 WHERE DMuSeq>$seq AND MuANo='".$kondisi['MuANo']."'");
  }

  function update_print($id){
    $this->db->query("UPDATE trmutasibk SET MuPrint=MuPrint+1 WHERE MuANo='".$id."'");
  }

  function clearTmp()
  {
    $user = $this->session->userdata("user_id");
    $data = array(
      'MKTgl'     => NULL,
      'MKLsUsr'   => $user,
      );
    $this->db->where($data);
    $this->db->delete("trmutasibk");
    $this->db->query("DELETE a FROM detmutasibk a
      LEFT JOIN trmutasibk b ON a.MKANo=b.MKANo
      WHERE ISNULL(b.MKANo)");
  }

}

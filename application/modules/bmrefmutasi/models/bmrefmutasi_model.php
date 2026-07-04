<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Bmrefmutasi_model extends CI_Model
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
    return $this->db->get('trmutasibm')->result();
  }

    // get data by id
  function get_by_id($id)
  {
    $this->db->select('a.*,MM.*, e.GdKd, e.GdNm, b.GdKd GdKd1, b.GdNm GdNm1, b.GdAlmt GdAlmt1, b.GdKota GdKota1, b.GdTelp GdTelp1, b.GdFax GdFax1,
      c.GdKd GdKd2, c.GdNm GdNm2, c.GdAlmt GdAlmt2, c.GdKota GdKota2, c.GdTelp GdTelp2, c.GdFax GdFax2, d.UsrKd, d.UsrNm');
    $this->db->join('trmutasibk MK','MK.MKANo=MM.MKANo','left');
    $this->db->join('trmutasi a','a.MuANo=MK.MuANo','left');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->join('msgud e','MM.GdANo=e.GdANo','left');
    $this->db->join('msuserid d','MM.MMLsUsr=d.UsrANo','left');
    $this->db->where('MM.MMANo', $id);
    return $this->db->get('trmutasibm MM')->row();
  }

    // get total rows
  function total_rows($q = NULL) {
    $this->db->join('trmutasibk mk','MM.MKANo=mk.MKANo','left');
    $this->db->join('trmutasi a','a.MuANo=mk.MuANo','left');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->join('msgud e','MM.GdANo=e.GdANo','left');
    $this->db->join('msuserid d','MM.MMLsUsr=d.UsrANo','left');
    $this->db->where("a.MuTgl!=''
     AND (MM.MMANo LIKE '%$q%' 
     OR MM.MMTgl LIKE '%$q%' 
     OR MM.MMKet LIKE '%$q%' 
     OR a.GdANo1 LIKE '%$q%' 
     OR b.GdKd LIKE '%$q%' 
     OR b.GdNm LIKE '%$q%' 
     OR a.GdANo2 LIKE '%$q%' 
     OR c.GdKd LIKE '%$q%' 
     OR c.GdNm LIKE '%$q%' 
     OR MM.MMLsUsr LIKE '%$q%' 
     OR d.UsrKd LIKE '%$q%' 
     OR d.UsrNm LIKE '%$q%')",null,false);
    $this->db->where("MM.MMTgl!=''",null,false);
    $this->db->from('trmutasibm MM');
    return $this->db->count_all_results();
  }

    // get data with limit and search
  function get_limit_data($limit, $start = 0, $q = NULL) {
    $this->db->select('a.*, MM.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm');
    $this->db->join('trmutasibk mk','MM.MKANo=mk.MKANo','left');
    $this->db->join('trmutasi a','a.MuANo=mk.MuANo','left');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->join('msgud e','MM.GdANo=e.GdANo','left');
    $this->db->join('msuserid d','MM.MMLsUsr=d.UsrANo','left');
    $this->db->where("a.MuTgl!=''
     AND (MM.MMANo LIKE '%$q%' 
     OR MM.MMTgl LIKE '%$q%' 
     OR MM.MMKet LIKE '%$q%' 
     OR a.GdANo1 LIKE '%$q%' 
     OR b.GdKd LIKE '%$q%' 
     OR b.GdNm LIKE '%$q%' 
     OR a.GdANo2 LIKE '%$q%' 
     OR c.GdKd LIKE '%$q%' 
     OR c.GdNm LIKE '%$q%' 
     OR MM.MMLsUsr LIKE '%$q%' 
     OR d.UsrKd LIKE '%$q%' 
     OR d.UsrNm LIKE '%$q%')",null,false);
    $this->db->where("MM.MMTgl!=''",null,false);
    $this->db->limit($limit, $start);
    return $this->db->get('trmutasibm MM')->result();
  }

  function cari_ref($gd, $q = NULL)
  {
    $this->db->select('a.*,e.MuANo,b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2');
    $this->db->join("trmutasi e","a.MuANo=e.MuANo","LEFT");
    $this->db->join('msgud b','e.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','e.GdANo2=c.GdANo','left');
    $this->db->where('e.GdANo2',$gd);
    $this->db->where("a.MKTgl!=''
     AND (a.MKANo LIKE '%$q%'  
     OR b.GdKd LIKE '%$q%' 
     OR b.GdNm LIKE '%$q%'  
     OR c.GdKd LIKE '%$q%' 
     OR c.GdNm LIKE '%$q%')",NULL,false);
    $this->db->limit(20);
    $this->db->order_by("a.MKANo","DESC");
    return $this->db->get('trmutasibk a');
  }

  //get new id
  function get_new_id($muano = '', $mkano = '')
  {
    if ($muano!='') {
      $usr = $this->session->userdata("user_id");
      $q = $this->db->query("SELECT * FROM trmutasibm a WHERE left(a.MKANo,15) = left('$mkano',15) 
       AND (ISNULL(a.MMTgl) OR a.MMTgl='') AND MMLsUsr='$usr'");
        
      $user = $this->session->userdata("user_id");
      if ($q->num_rows()==0) {
        $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.MMANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
        ->from("trmutasibm a")
        ->where("LEFT(a.MKANo,15) = LEFT('$mkano',15)",NULL,FALSE)
        ->get()->row();
        $id = $muano."-BM".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
        $data = array(
          'MMANo'     => $id,
          'MKANo'     => $mkano,
          'MMPrint'   => 0,
          'MMLsUpd'   => date("ymdhi"),
          'MMLsUsr'   => $user
          );
        $this->insert($data);
        return $id;
      } else {
        $id = $q->row()->MMANo;
        $data = array(
          'MMANo'     => $id,
          'MKANo'     => $mkano,
          'MMPrint'   => 0,
          'MMLsUpd'   => date("ymdhi"),
          'MMLsUsr'   => $user
          );
        $this->update($id,$data);
        return $q->row()->MMANo;
      }
    }
  }

  function get_produk($MuANo = '')
  {
    return $this->db->query("SELECT * FROM detmutasibm a
      left JOIN msprod b ON b.PdANo=a.PdANo
      left JOIN msmerk c ON c.MrANo=b.MrANo
      WHERE a.MuANo='$MuANo'")->result();

  }

  function get_detail($MMano = '')
  {
    return $this->db->query("SELECT c.PdANo, c.PdSeri, e.PdNm, e.PdSat, e.PdUkrn, e.PdWarna, f.MrNm, g.DMuQty, d.QtyMutasi, d.QtyMasuk,
      g.DMuQtyKirim, g.DMuQtyTerima, c.QtyKeluar
      FROM trmutasibk a 
      LEFT JOIN trmutasibm b ON a.MKANo=b.MKANo
      LEFT JOIN detmutasibk c ON a.MKANo=c.MKANo 
      LEFT JOIN detmutasibm d ON b.MMANo=d.MMANo AND c.PdANo=d.PdANo
      LEFT JOIN detmutasi g ON a.MuANo=g.MuANo AND c.PdANo=g.PdANo
      LEFT JOIN msprod e ON e.PdANo=c.PdANo
      LEFT JOIN msmerk f ON f.MrANo=e.MrANo
      WHERE b.MMANo='$MMano'")->result();
  }

  function isexist_ID($id){
    $q = $this->db->where("MuANo",$id)
    ->get("trmutasibm")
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
      $this->db->insert('trmutasibm',$data);
      return true;
    } else {
      return false;
    }
  }

  function insert_det($ket=NULL)
  {
    $q = $this->db->select("*")
    ->from("detmutasibm a")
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
      $this->db->insert("detmutasibm",$data);
    } else {
      $qty_lama = $q->row()->DMuQty;
      if ($ket=="edit") {
        $qty_lama = 0;
      }
      $seq_lama = $q->row()->DMuSeq;
      $this->db->where("MuANo",$this->input->post("MuANo"))
      ->where("PdANo",$this->input->post("PdANo"));
      $this->db->delete("detmutasibm");
      $data = array('MuANo'       => $this->input->post("MuANo"),
       'DMuSeq'       => $seq_lama,
       'PdANo'        => $this->input->post("PdANo"),
       'PdSeri'       => $this->input->post("PdSeri"),
       'DMuQty'       => $qty_lama + $this->input->post("DMuQty"),
       );
      $this->db->insert("detmutasibm",$data);
    }
    return true;
  }



    // insert data
  function insert($data)
  {
    $this->db->insert('trmutasibm', $data);
  }

    // update data
  function update($id, $data)
  {
    $this->db->where('MMANo', $id);
    $this->db->update('trmutasibm', $data);
  }

    // delete data
  function delete($id)
  {
    $this->db->where('MMANo', $id);
    $this->db->delete('detmutasibm');
    $this->db->where('MMANo', $id);
    $this->db->delete('trmutasibm');
  }

  function delete_det($kondisi){
    $q = $this->db->where($kondisi)
    ->get("detmutasibm")->row();
    $seq = $q->DMuSeq;
    $this->db->where($kondisi);
    $this->db->delete("detmutasibm");
    $this->db->query("UPDATE detmutasibm SET DMuSeq=DMuSeq-1 WHERE DMuSeq>$seq AND MuANo='".$kondisi['MuANo']."'");
  }

  function update_print($id){
    $this->db->query("UPDATE trmutasibm SET MuPrint=MuPrint+1 WHERE MuANo='".$id."'");
  }

  function clearTmp()
  {
    $user = $this->session->userdata("user_id");
    $data = array(
      'MMTgl'     => NULL,
      'MMLsUsr'   => $user,
      );
    $this->db->where($data);
    $this->db->delete("trmutasibm");
    $this->db->query("DELETE a FROM detmutasibm a
      LEFT JOIN trmutasibm b ON a.MMANo=b.MMANo
      WHERE ISNULL(b.MMANo)");
  }

}

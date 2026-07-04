<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Porefsokonsi_model extends CI_Model
{

  public $table = 'detporefso';
  public $id = 'PSANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }

  function get_id_poso($id)
  {
    $q = $this->db->select("a.*,s.SaNm")
    ->from("trso a")
    ->join("mssales s","s.SaANo=a.SOSales","left")
    ->where("a.SOANo", $id)
    ->group_by("a.SOANo");
    return $this->db->get()->row();
  }

  function get_detailpo($id)
  {   
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("detporefso a")
    ->where("a.PSANo", $id);
    return $this->db->get()->result();
  }
    // get data by id
  function get_by_id($id)
  {        
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*,b.*, c.*, d.*, e.*, IF(f.BLANo IS NULL,'BELUM BL','SUDAH BL') sts")
    ->from("trporefso a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("trso d","LEFT(a.PSANo,15) = d.SOANo","LEFT")
    ->join("mssales c","d.SOSales=c.SaANo","LEFT")
    ->join("mscust e","d.CsANo=e.CsANo","LEFT")
    ->join("trbl f","a.PSANo=f.BLANo","LEFT")
    ->where("a.PSANo", $id);
    return $this->db->get()->row();
  }

    // get total rows
  function total_rows($key = NULL,$konsi = "Y",$param=NULL) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("d.*, a.*, b.SpNm, c.SaANo, c.SaNm, e.UsrKd, e.UsrANo, e.UsrNm")
    ->from("trporefso a")
    ->join("detporefso f","a.PSANo=f.PSANo","LEFT")
    ->join('msprod p','f.PdANo=p.PdANo','LEFT')
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("trso d","LEFT(a.PSANo,15) = d.SOANo","LEFT",FALSE)
    ->join("mssales c","d.SOSales=c.SaANo","LEFT")
    ->join("msuserid e","a.POLsUsr=e.UsrANo","LEFT")
    ->group_by("a.PSANo")
    ->where("a.POKonsy", $konsi);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['bl']) && $param['bl']!='') {
      $q = $q->join("trbl i","a.PSANo=i.BLANo","LEFT")
      ->where("IF(i.BLANo IS NULL,'BELUM BL','SUDAH BL')='".$param['bl']."'");
    }
    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("(p.PdANo LIKE '%".$param['kode']."%' or p.PdNm like '%".$param['kode']."%')",NULL,FALSE);
    }
    return $q->count_all_results();
  }

    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $konsi = "Y",$param=NULL, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("d.*, a.*, b.SpNm, c.SaANo, c.SaNm, e.UsrKd, e.UsrANo, e.UsrNm")
    ->from("trporefso a")
    ->join("detporefso f","a.PSANo=f.PSANo","LEFT")
    ->join('msprod p','f.PdANo=p.PdANo','LEFT')
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("trso d","LEFT(a.PSANo,15) = d.SOANo","LEFT",FALSE)
    ->join("mssales c","d.SOSales=c.SaANo","LEFT")
    ->join("msuserid e","a.POLsUsr=e.UsrANo","LEFT")
    ->where("a.POKonsy", $konsi)
    ->order_by("a.POTgl", $order)
    ->order_by("a.PSANo", $order)
    ->group_by("a.PSANo")
    ->limit($limit,$start);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['bl']) && $param['bl']!='') {
      $q = $q->join("trbl i","a.PSANo=i.BLANo","LEFT")
      ->where("IF(i.BLANo IS NULL,'BELUM BL','SUDAH BL')='".$param['bl']."'");
    }
    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("(p.PdANo LIKE '%".$param['kode']."%' or p.PdNm like '%".$param['kode']."%')",NULL,FALSE);
    }
    return $q->get()->result();
  }

    //get data produk PO
  function get_produk_po($PSANo = null){
      //if ($PSANo!=NULL) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("s.SpANo,s.SpKonsy,f.*,h.*,c.PdFormula, c.PdKw, c.PdNm, c.PdSat, d.MrNm,f.PdSeri, f.DSOQty, f.DSOQtyKrm, f.DSOQtyRJ")
    ->from("trso a")
    ->join("detso f","a.SOANo=f.SOANo","LEFT")
    ->join('msprod c','f.PdANo=c.PdANo','LEFT')
    ->join('mssupp s','s.SpANo=c.SpANo','LEFT')
    ->join('mspdhrg h','h.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->where("f.SOANo", $PSANo)
    ->order_by("f.SOANo","ASC")
    ->get();
    return $q->result();
      //}
  }

  function get_produk_poso($PSANo = null){
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("detporefso a")
    ->join('msprod c','a.PdANo=c.PdANo','LEFT')
    ->join('mspdhrg h','h.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->where("a.PSANo", $PSANo)
    ->order_by("a.DPSSeq","ASC")
    ->get();
    return $q->result();
  }

  function get_produk_po_read($so=null, $PSANo = null){
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*,d.DSOHrgSatNet,d.DSOQty,d.DSOQtyRJ,d.DSOQtyKrm,c.pdano as kode,c.PdNm,c.PdSat,m.MrNm,h.PdHrgPL,s.SpANo,s.SpNm,s.SpKonsy")
    ->from("trso t")
    ->join("detso d","t.SOANo=d.SOANo","LEFT")
    ->join("detporefso a","a.PSANo='".$PSANo."' and a.PdANo=d.PdANo and a.DPSSeq=d.DSOSeq","LEFT")
    ->join('msprod c','d.PdANo=c.PdANo','LEFT')
    ->join('mspdhrg h','h.PdANo=c.PdANo','LEFT')
    ->join('mssupp s','s.SpANo=c.SpANo','LEFT')
    ->join('msmerk m','m.MrANo=c.MrANo','LEFT')
    ->where("t.SOANo",$so)
    ->order_by("d.DSOSeq", "ASC")
    ->get();
    return $q->result();
  }

    //cari referensi so
  function cari_ref_so($key = NULL, $konsy = "N"){
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, d.SaNm")
    ->from("trso a")
    ->join("detso b","a.SOANo=b.SOANo","LEFT")
    ->join("msprod c","c.PdANo=b.PdANo","LEFT")
    ->join("mssales d","d.SaANo=a.SOSales","LEFT")
    ->where("c.PdKonsy",$konsy)
                //->join("trporefso c","LEFT(c.PSANo,15)=a.SOANo OR LEFT(c.PSANo,16)=a.SOANo","LEFT")
                //->where("(ISNULL(c.PSANo) OR c.POTgl='' OR ISNULL(c.POTgl))",NULL,FALSE)
    ->like("a.SOANo",$key)
    ->group_by("a.SOANo")
    ->order_by("a.SOANo",'DESC');
    return $q->get('',20);
  }

    //get new code po ref so
  function get_new_porefsokonsi_id($so = NULL){
    if ($so!=NULL) {
      $q = $this->db->query("SELECT * FROM trporefso a WHERE a.PSANo LIKE '".$so."%' AND (ISNULL(a.POTgl) OR a.POTgl='')");
      if ($q->num_rows()==0) {
        $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.PSANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
        ->from("trporefso a")
        ->where("LEFT(a.PSANo,15) = '$so'",NULL,FALSE)
        ->get()->row();
        return $so."-PO".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
      } else {
        return $q->row()->PSANo;
      }
    }
  }

  function isexist_ps_no($poID){
    $q = $this->db->where("PSANo",$poID)
    ->get("trporefso")
    ->num_rows();
    return ($q>0);
  }

    // update data
  function update($id, $data)
  {
    $this->db->where('PSANo', $id);
    $this->db->update('trporefso', $data);
  }

    // insert data
  function insert($data)
  {
    $this->db->insert('trporefso', $data);
  }

    // update last user
  function update_user($id)
  {
    $data = array(
      'POLsUpd' => idate("U"),
      'POLsUsr' => $this->session->userdata('user_id')
    );
    $this->db->where("PSANo", $id);
    $this->db->update("trporefso",$data);
  }

    // delete data
  function delete($id)
  {
    $this->db->where("PSANo", $id);
    $this->db->delete("detporefso");

    $this->db->where("PSANo", $id);
    $this->db->delete("trporefso");
  }  

    //insert detail PO
  function insert_detpo($ket=NULL)
  {
    $q = $this->db->select("*")
    ->from("detporefso a")
    ->where("a.PSANo",$this->input->post("PSANo"))
    ->where("a.PdANo",$this->input->post("PdANo"))
    ->where("a.PdSeri",$this->input->post("PdSeri"))
    ->get();
    if ($q->num_rows()==0) {
      $data = array('PSANo'       => $this->input->post("PSANo"),
       'DPSSeq'       => $this->input->post("DPSSeq"),
       'PdANo'        => $this->input->post("PdANo"),
       'PdSeri'       => $this->input->post("PdSeri"),
       'DPOPs1'       => $this->input->post("dis1"),
       'DPOPs2'       => $this->input->post("dis2"),
       'DPOPs3'       => $this->input->post("dis3"),
       'DPORp'        => $this->input->post("disrp"),
       'DPOHrgSatNet' => str_replace(',', '', $this->input->post("PdHarga")),
       'DPOQty'       => $this->input->post("DPOQty"),
     );
      $this->db->insert("detporefso",$data);
    } else {
      $seq_lama = $q->row()->DPSSeq;
      $this->db->where("PSANo",$this->input->post("PSANo"))
      ->where("PdANo",$this->input->post("PdANo"))
      ->where("PdSeri",$this->input->post("PdSeri"));
      $this->db->delete("detporefso");
      $data = array('PSANo'       => $this->input->post("PSANo"),
       'DPSSeq'       => $seq_lama,
       'PdANo'        => $this->input->post("PdANo"),
       'PdSeri'       => $this->input->post("PdSeri"),
       'DPOPs1'       => $this->input->post("dis1"),
       'DPOPs2'       => $this->input->post("dis2"),
       'DPOPs3'       => $this->input->post("dis3"),
       'DPORp'        => $this->input->post("disrp"),
       'DPOHrgSatNet' => str_replace(',', '', $this->input->post("PdHarga")),
       'DPOQty'       => $this->input->post("DPOQty"),
     );
      $this->db->insert("detporefso",$data);
    }
    return true;
  }

    //update det po
  function update_detpo($data, $kondisi)
  {
    $this->db->update("detpo",$data,$kondisi);
  }

    //hapus produk dalam po ref so
  function delete_detpo($kondisi){
    $q = $this->db->where($kondisi)
    ->get("detporefso")->row();
    $seq = $q->DPSSeq;
    $this->db->where($kondisi);
    $this->db->delete("detporefso");
    $this->db->query("UPDATE detporefso SET DPSSeq=DPSSeq-1 WHERE DPSSeq>$seq AND PSANo='".$kondisi['PSANo']."'");
  }

  function clearTmp()
  {
    $user = $this->session->userdata("user_id");
    $data = array(
      'POTgl'     => "",
      'POLsUsr'   => $user,
    );
    $this->db->where($data);
    $this->db->delete("trporefso");
    $this->db->query("DELETE a FROM detporefso a
      LEFT JOIN trporefso b ON a.PSANo=b.PSANo
      WHERE ISNULL(b.PSANo)");
  }

  function update_print($id){
    $this->db->query("UPDATE trporefso SET POPrint=POPrint+1 WHERE PSANo='".$id."'");
  }

  function get_status_bl($id) 
  {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.PSANo, IF(b.BLANo IS NULL,'BELUM BL','SUDAH BL') sts") 
    ->from("trporefso a")
    ->join("trbl b","a.PSANo=b.BLANo","LEFT")
    ->where("a.PSANo", $id)
    ->get()->row();
    return $q->sts;
  }

}

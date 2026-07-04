<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Bl_konsi_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
  }

  function get_by_id($id) {
    $this->db->select("t.*,s.*,IF(k.DKBRefNo IS NULL,'BELUM KB','SUDAH KB') stts_kb,k.KBANo kb")
    ->from("trblkonsy t")
    ->join("mssupp s","t.SpANo=s.SpANo","left")
    ->where('t.BiANo', $id)
    ->join("detkb k","t.BiANo=k.DKBRefNo","left");
    return $this->db->get()->row();
  }

    // get total rows
  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select("*")
    ->from("trblkonsy a")
    ->join("detblkonsy b","a.BiANo=b.BiANo","LEFT")
    ->join("mssupp c","a.SpANo=c.SpANo","LEFT")
    ->join("msprod d","b.PdANo=d.PdANo","LEFT")
    ->join("msmerk e","d.MrANo=e.MrANo","LEFT");

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['konsy']) && $param['konsy']!="") {
      $q = $q->where("c.POKonsy",$param['konsy']);
    }
    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("(c.SpANo like '%".$param['input1']."%' or c.SpNm like '%".$param['input1']."%')", null,false);
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order="ASC") {
    $q = $this->db->select("*,sum(b.DBiTotNet) tot")
    ->from("trblkonsy a")
    ->join("detblkonsy b","a.BiANo=b.BiANo","LEFT")
    ->join("mssupp c","a.SpANo=c.SpANo","LEFT")
    ->join("msprod d","b.PdANo=d.PdANo","LEFT")
    ->join("msmerk e","d.MrANo=e.MrANo","LEFT")
    ->order_by($param['kolom'], $order)
    ->group_by("a.BiANo")
    ->limit($limit,$start);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['konsy']) && $param['konsy']!="") {
      $q = $q->where("c.POKonsy",$param['konsy']);
    }
    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("(c.SpANo like '%".$param['input1']."%' or c.SpNm like '%".$param['input1']."%')", null,false);
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
    }
    if (isset($param['bk']) && $param['bk']!="") {
      $q = $q->join("detkb e","e.DKBRefNo=a.BiANo and e.DKBJnsRef='K'","left");
      $q = $q->where("IF(e.DKBRefNo IS NULL,'BELUM KB','SUDAH KB')='".$param['bk']."'",NULL,false);
    }

    return $q->get()->result();
  }

    // insert data
  function insert($data)
  {
    $this->db->insert('trblkonsy', $data);
  }

    // update data
  function update($id, $data)
  {
    $this->db->where('BiANo', $id);
    $this->db->update('trblkonsy', $data);
  }

    // update faktur
  function update_faktur($seq, $biano, $ref, $pdano, $faktur) {
    $this->db->where('DRefSeq', $seq);
    $this->db->where('BiANo', $biano);
    $this->db->where('RefANo', $ref);
    $this->db->where('PdANo', $pdano);
    $this->db->update('detblkonsy', array('DBiFaktur'=>$faktur));
  }

  function update_faktur_copy($biano, $faktur) {
    $this->db->where('BiANo', $biano);
    $this->db->update('detblkonsy', array('DBiFaktur'=>$faktur));
  }

    // delete data
  function delete($id)
  {
    if ($id!="") {
      $this->db->where('BiANo', $id);
      $this->db->delete('detblkonsy');

      $this->db->where('BiANo', $id);
      $this->db->delete('trblkonsy');
    }

  }

  function isexist_bl_no($BiANo){
    $q = $this->db->where("BiANo",$BiANo)
    ->get("trblkonsy")
    ->num_rows();
    return ($q>0);
  }

    //mendapatkan nomor PO baru
  function get_new_blID($p = "BL", $tgl = null)
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(BiANo,6),'/','') AS signed)),1000)+1 new_id 
      FROM trblkonsy a WHERE SUBSTR(BiANo,6,4) = '$tgl'")->row();
    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
    if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
    } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
    }

    return $new_id;
  }
    // ajax
        //Cari data (ajax-autocomplite)
  function tampil_detail($id){
    $q = $this->db->select('*')
    ->from('trblkonsy t')
    ->join('detblkonsy d','t.BiANo=d.BiANo','left')
    ->join('msprod p','p.PdANo=d.PdANo')
    ->where('t.BiANo', $id);
    return $q->get()->result();
  }
  function get_detbl_konsi($id = NULL)
  {
    $q = $this->db->select('*')
    ->from('trblkonsy t')
    ->join('detblkonsy d','t.BiANo=d.BiANo','left')
    ->join('msprod p','p.PdANo=d.PdANo')
    ->join('msmerk m','p.MrANo=m.MrANo')
    ->join('mspdhrg h','p.PdANo=h.PdANo')
    ->where('t.BiANo', $id)
    ->order_by('d.PdANo');
    return $q->get()->result();
  }
  function get_cari($keyword = null,$spkonsi = "Y"){
    $q = $this->db->select('a.SpANo, a.SpNm, a.SpKonsy')
    ->from($this->table.' a')
    ->where('a.SpLock','N')
    ->where("a.SpANo LIKE '%$keyword%' OR a.SpNm LIKE '%$keyword%'")
    ->where('a.SpKonsy','Y');
    return $q->get()->result();
  }

  function get_retur(){
    $q= $this->db->query("SELECT r.RJTglBM,r.RJRefBSO,d.*,h.*,p.SpANo,p.PdNm,d.DRJQty*-1 AS qty FROM trretj r 
      LEFT JOIN detretj d ON r.RJANo=d.RJANo
      LEFT JOIN msprod p ON p.PdANo=d.PdANo
      LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
      WHERE p.SpANo='".$this->input->post('idsup')."'
      and r.RJTglBM between '".tgl_convert($this->input->post('tgl1'))."' and '".tgl_convert($this->input->post('tgl2'))."'");
    return  $q->result();
  }

  function get_so(){
    $q= $this->db->query("SELECT p.*,so.SOANo,so.DSOHrgSatNet,so.DSOQty,ts.SOTglFnlz,h.* FROM detso so 
      LEFT JOIN trso ts ON ts.SOANo=so.SOANo
      LEFT JOIN msprod p ON so.PdANo=p.PdANo
      LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
      WHERE ts.SOPOS='Y' 
      and p.SpANo='".$this->input->post('idsup')."'
      and ts.SOTglFnlz between '".tgl_convert($this->input->post('tgl1'))."' and '".tgl_convert($this->input->post('tgl2'))."' order by so.SOANo");
    return  $q->result();
  }

    // do
  function get_do(){
    $q= $this->db->query("SELECT * FROM trdo t 
      LEFT JOIN detdo d ON t.DOANo=d.DOANo
      LEFT JOIN msprod p ON d.PdANo=p.PdANo
      LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
      WHERE p.SpANo='".$this->input->post('idsup')."'
      and t.DOTglBK between '".tgl_convert($this->input->post('tgl1'))."' and '".tgl_convert($this->input->post('tgl2'))."' 
      order by t.DOANo");
    return  $q->result();
  }

}

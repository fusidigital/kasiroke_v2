<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Konsumen_model extends CI_Model
{
  function __construct()
  {
    parent::__construct();
  }
    // get all
  function get_all()
  {
    $this->db->order_by('CsANo', 'asc');
    return $this->db->get('mscust')->result();
  }
  function cek_member($member,$CsANo="")
  {
    return $this->db->query("SELECT *
      FROM (mscust)
      WHERE CsMbNo='$member'
      AND CsANo!='$CsANo'")->row();
  }
    function cek_csano($CsANo="")
  {
    return $this->db->query("SELECT *
      FROM mscust
      WHERE CsANo='$CsANo'")->row();
  }
  function cek_nik($nik,$CsANo=""){
    return $this->db->query("SELECT *
      FROM (mscust)
      WHERE CsNIK='$nik'
      AND CsANo!='$CsANo'")->row();
  }
  function get_by_id($id)
  {
    $this->db->_protect_identifiers=false;
    $this->db->select("a.*, (SUM(IFNULL(b.SOValue,0))-SUM(IFNULL(b.SOTotByr,0))) CsSisaLimit");
    $this->db->join("trso b","a.CsANo=b.CsANo","left");
    $this->db->where('a.CsANo', $id);
    $d = $this->db->get('mscust a')->result();
        // var_dump($d);die;
    return sizeof($d)>0 ? $d[0] : false;
  }
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('mscust');
    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("CsLock = '".$param['select1']."'");
    }
    return $this->db->count_all_results();
  }
  function get_limit_cari($limit, $start = 0, $q = NULL, $lock = "") {
    $this->db->order_by("CsANo", "DESC");
    $this->db->where("(CsANo like '%$q%' OR CsNm like '%$q%' OR CsAlmt like '%$q%')", null, false);
    $this->db->limit($limit, $start);
    if ($lock!='') {
      $this->db->where('CsLock',$lock);
    }
    return $this->db->get("mscust")->result();
  }
  // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('c.*,s.SaNm sales')
    ->join('mssales s','s.SaANo=c.sales_id','LEFT')
    ->from('mscust c')
    ->limit($limit, $start);
    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }else{
    }
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("CsLock = '".$param['select1']."'");
    }
    if (isset($param['select2']) && $param['select2']!="") {
      $q = $q->where("CsMbJenis = '".$param['select2']."'");
    }
    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    }
    $q->order_by($param['kolom'], $order);
    return $this->db->get()->result();
  }
    // insert data
  function insert($data)
  {
    $this->db->insert('mscust', $data);
  }
    // update data
  function update($id, $data)
  {
    $this->db->where('CsANo', $id);
    $this->db->update('mscust', $data);
  }
    // delete data
  function delete($id)
  {
    $this->db->where('CsANo', $id);
    $this->db->delete('mscust');
  }
function nourut()
{
    $pre = getconfig('pre') == '' ? 'JT' : getconfig('pre');
    $prefixLen = strlen($pre);

    // Ambil nomor terakhir sesuai prefix
    $no = $this->db->query("SELECT MAX(CsANo) as CsANo FROM mscust WHERE CsANo LIKE '".$pre."%'");

    if ($no->row()->CsANo) {
        $lastNo = $no->row()->CsANo;
        // Ambil bagian angka setelah prefix
        $autoId = (int) substr($lastNo, $prefixLen);
    } else {
        $autoId = 0;
    }

    $autoId++;
    // Format angka dengan padding 5 digit
    $NewID = sprintf("%05s", $autoId);

    return $pre.$NewID;
}
  
  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("CsANo",$id)
      ->get("mscust")->row();
      if ($cek->CsLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'CsLock'  => $l,
        'CsLsUpd' => date('ymdhi'),
        'CsLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("mscust",$data, array('CsANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }
}
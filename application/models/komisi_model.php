<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class komisi_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  function get_by_id($id)
  {
    $this->db->where('BnKd', $id);
    return $this->db->get('trkomisi')->row();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('trkomisi');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('trkomisi')
    ->limit($limit, $start)
    ->order_by($param['kolom'] ,$order);
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }

  function mdl_so_lunasbk($limit, $start = 0, $key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trso a")
    ->join("detso e","a.SOANo=e.SOANo")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("mssales s","s.SaANo=a.SOSales","LEFT")
    ->join("mscust c","c.CsANo=a.CsANo","LEFT")
    ->where('a.SOTgl != ""')
    ->limit($limit,$start)
    ->group_by("a.SOANo");

    //if ($key!="") {
    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("(".$param['kolom_so']." LIKE '%".$key."%')",NULL,FALSE)
      ->order_by($param['kolom_so'], "DESC");
    } else {
      $q = $q->where("(".$param['kolom_so']." LIKE '%".$key."%')",NULL,FALSE)
      ->order_by($param['kolom_so'], "DESC");
    }
    //}

    if (isset($param['f']) && $param['f']!="") {
      $q = $q->where("IF((a.SOTglFnlz)='', '0','1') ='".$param['f']."'");
    }

    $detso = false;
    if (isset($param['lunas']) && $param['lunas']!="") {
      $detso = true;
      $q = $q->where("IF(a.SOValue <= a.SOTotByr, 'L','B') = '".$param['lunas']."'");
    }

    if (isset($param['kirim']) && $param['kirim']!="") {
      if ($key=='') {
        $q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");
      }$q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");

    }
    if (isset($param['pos']) && $param['pos']!="") {
      $q = $q->where("a.SOPOS", $param['pos']);
    }

    if (isset($param['tipe']) && $param['tipe']!="") {
      $q = $q->where("a.SOTipe", $param['tipe']);
    }
    if (isset($param['kode']) && $param['kode']!="" ) {
      $q = $q->where("(e.PdANo LIKE '%".$param['kode']."%' OR f.PdNm LIKE '%".$param['kode']."')", null,  false);
      
    }
    return $q->order_by("a.SOANo", "DESC")->get()->result();
  }

  function insert($data)
  {
    $this->db->insert('trkomisi', $data);
  }

  function update($id, $data)
  {
    $this->db->where('BnKd', $id);
    $this->db->update('trkomisi', $data);
  }

  function delete($id)
  {
    $this->db->where('BnKd', $id);
    $this->db->delete('trkomisi');
  }

  function nourut()
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk");
    $no = $this->db->query("select MAX(RIGHT(BnKd,3)) as BnKd from trkomisi limit 1");
    $autoId = (int) $no->row()->BnKd;
    $autoId++;
    $NewID = $pre."".sprintf("%03s",$autoId);
    return $NewID;
  }

  function tampil_produk($so=null) {
    $q = $this->db->select("*")
    ->from("trso a")
    ->join("detso b","b.SOANo=a.SOANo","LEFT")
    ->join("msprod d","d.PdANo=b.PdANo","LEFT")
    ->join("msmerk e","e.MrANo=d.MrANo","LEFT")
    ->join("mssupp f","f.SpANo=d.SpANo","LEFT")
    ->where("a.SOANo",$so)->get();
    return $q->result();
  }
}

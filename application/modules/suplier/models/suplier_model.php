<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Suplier_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  function get_by_id($id)
  {
    $this->db->where('SpANo', $id);
    return $this->db->get('mssupp')->row();
  }

  function get_filter_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('mssupp a')
    ->limit($limit, $start)
    ->order_by($param ,$order);

    if (isset($param) && $param!="") {
      $q = $q->where("(".$param." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('mssupp');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('mssupp')
    ->limit($limit, $start);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['tipe']) && $param['tipe']!="") {
      if($param['tipe']=='y') {
        $q = $q->where("(SpPass > '')",NULL,FALSE);
      } elseif ($param['tipe']=='n') {
        $q = $q->where("(SpPass = '')",NULL,FALSE);
      }
    }

    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    }
    $q->order_by($param['kolom'], $order);

    return $this->db->get()->result();
  }


  function insert($data)
  {
    $this->db->insert('mssupp', $data);
  }

  function update($id, $data)
  {
    $this->db->where('SpANo', $id);
    $this->db->update('mssupp', $data);
  }

  function delete($id)
  {
    $this->db->where('SpANo', $id);
    $this->db->delete('mssupp');
  }

  function nourut()
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk");
    $no = $this->db->query("select MAX(RIGHT(SpANo,3)) as SpANo from mssupp limit 1");
    $autoId = (int) $no->row()->SpANo;
    $autoId++;
    $NewID = $pre."".sprintf("%03s",$autoId);
    return $NewID;
  }

    //Cari data (ajax-autocomplite)
  function get_cari($keyword = null,$spkonsi = "N"){
    $q = $this->db->select('a.SpANo, a.SpNm, a.SpKonsy, a.SpPKP')
    ->from('mssupp a')
    ->where('a.SpLock','N')
    ->where("(a.SpANo LIKE '%$keyword%' OR a.SpNm LIKE '%$keyword%')",'',false);
    if (strtoupper($spkonsi)!="ALL") {
      $q = $q->where('a.SpKonsy',$spkonsi);
    }
    return $q->get('',20)->result();
  }

    //Validasi SpANo-konsy
  function valdSpKonsy($spano=null) {
    $q = $this->db->select('SpANo')
    ->from('mssupp')
    ->where('SpLock', 'N')
    ->where('SpANo', $spano)
    ->where('SpKonsy', 'Y');

    return sizeof($q->get('')->result());
  }

    //Cari data (ajax-autocomplite)
  function get_cari_refso($keyword = null,$spkonsi = "N",$so=NULL){
    $q = $this->db->select('e.SpANo, e.SpNm, e.SpKonsy')
    ->from("trso a")
    ->join('mssales b','a.SOSales=b.SaANo','LEFT')
    ->join('detso c','c.SOANo=a.SOANo','LEFT')
    ->join('msprod d','d.PdANo=c.PdANo','LEFT')
    ->join('mssupp e','e.SpANo=d.SpANo','LEFT')
    ->where('a.SOANo',$so)
    ->where('e.SpLock','N')
    ->where('e.SpKonsy',$spkonsi)
    ->where("(e.SpANo LIKE '%$keyword%' OR e.SpNm LIKE '%$keyword%')",'',false)
    ->group_by('e.SpANo')
    ->get('',20)
    ->result();
    return $q;
  }

  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("SpANo",$id)
      ->get("mssupp")->row();
      if ($cek->SpLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'SpLock'  => $l,
        'SpLsUpd' => date('ymdhi'),
        'SpLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("mssupp",$data, array('SpANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }

}

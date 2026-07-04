<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class aprovesj_model extends CI_Model
{
  public $table = 'trsj';
  public $id = 'SJANo';
  public $order = 'DESC';
  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  function get_by_id($id)
  {
    $this->db->select('d.*,t.*,u.UsrNm as AppUsr'); 
    $this->db->from('trsj t'); 
    $this->db->join('detsj d','d.SJANo=t.SJANo','left'); 
    $this->db->join('msuserid u','t.SJAppUsr=u.UsrANo','left');   
    $this->db->order_by('t.SJANo', $this->order);
    $this->db->group_by('t.SJANo');
    $this->db->where('t.SJANo', $id);
    return $this->db->get()->row();
  }

  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('trsj t')
    ->where("t.SJTgl !=''");

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }

    if (isset($param['sales']) && $param['sales']!="") {
      $q = $q->join('detsj d','d.SJANo=t.SJANo')
      ->join('msprod p','d.PdANo=d.PdANo')
      ->where("(d.PdANo LIKE '%".$param['sales']."%') or (p.PdNm LIKE '%".$param['sales']."%')");
    }

    if (isset($param['kode']) && $param['kode']!="") {
      if ($param['f']=="DO") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","DO")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="PS") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","PS")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="SO") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","SO")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="POS") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","POS")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");
      }
    }
    if (isset($param['select2']) && $param['select2']!="") {
      if ($param['select2']=="Y") {
        $q = $q->where("t.SJAppUsr = ''");
      }else{
        $q = $q->where("t.SJAppUsr != ''");
      }
    }
    return $this->db->count_all_results();
  }
    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('trsj t')
    ->join('msuserid a','t.SJAppUsr=a.UsrANo','LEFT')
    ->where("t.SJTgl !=''")
    ->order_by("t.SJTgl","DESC")
    ->order_by($param['kolom'], $order)
    ->limit($limit, $start);

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }

    if (isset($param['sales']) && $param['sales']!="") {
      $q = $q->join('detsj d','d.SJANo=t.SJANo')
      ->join('msprod p','d.PdANo=d.PdANo')
      ->where("(d.PdANo LIKE '%".$param['sales']."%') or (p.PdNm LIKE '%".$param['sales']."%')");
    }

    if (isset($param['kode']) && $param['kode']!="") {
      if ($param['f']=="DO") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","DO")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="PS") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","PS")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="SO") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","SO")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="POS") {
        $q = $q->join('detsj d','d.SJANo=t.SJANo')
        ->where("d.DSJRefJns","POS")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");
      }
    }
    if (isset($param['select2']) && $param['select2']!="") {
      if ($param['select2']=="Y") {
        $q = $q->where("t.SJAppUsr = ''");
      }else{
        $q = $q->where("t.SJAppUsr != ''");
      }
    }

    return $this->db->get()->result();
  }

  function cek_final_sj($sj = null){
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("s.SOTglFnlz")
    ->from("trsj a")
    ->join('detsj b','a.SJANo=b.SJANo','INNER')
    ->join('trso s','s.SOANo=LEFT(b.DSJRefNo,15)')
    ->join('msprod c','b.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
    ->where("a.SJANo",$sj)
    ->where("b.DSJQty!=0",null,false)
    ->order_by("b.DSJRefNo","ASC")
    ->get();
    return $q->row();
  }

  public function get_produk($id = NULL)
  {
    return $this->db->query("SELECT d.MrNm,c.PdNm,c.PdSat,b.*,sl.SaNm,IF(s.SOTotByr>=s.SOValue,'lunas','belum') lunas 
      FROM trsj a
      INNER JOIN detsj b ON a.SJANo=b.SJANo 
      LEFT JOIN trso s ON s.SOANo=LEFT(b.DSJRefNo,15)
      LEFT JOIN mssales sl on sl.SaANo=s.SOSales 
      LEFT JOIN msprod c ON c.PdANo=b.PdANo
      LEFT JOIN msmerk d ON d.MrANo=c.MrANo
      WHERE a.SJANo='$id'
      order by b.DSJRefNo asc")->result();
  }

}

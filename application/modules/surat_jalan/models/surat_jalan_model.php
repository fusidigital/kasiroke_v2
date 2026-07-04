<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Surat_jalan_model extends CI_Model
{

  public $table = 'trsj';
  public $id = 'SJANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }
    // get all
  function get_all()
  {
    $this->db->order_by("SJANo", $this->order);
    return $this->db->get("trsj")->result();
  }
    // get data by id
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
  function sum_detref($id)
  {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from('detsj b','a.SJANo=b.SJANo')
    ->where("b.SJANo",$id)
    ->group_by("b.DSJRefNo")
    ->get();
    return $q->result();
  }
  
        //get data produk PO
  function get_produk_sj($sj = null){
    $this->db->_protect_identifiers=false;
    // $q = $this->db->select("*,IF(IFNULL(t.TgANo,'')<>'yk012',IF(s.SOTotByr>=s.SOValue,'LNS','BLM'),'') lunas")
    $q = $this->db->select("*, IF(s.SOTotByr>=s.SOValue,'LNS','') lunas,s.inv,sl.SaNm")
    ->from("trsj a")
    ->join('detsj b','a.SJANo=b.SJANo','INNER')
    ->join('trso s','s.SOANo=LEFT(b.DSJRefNo,15)',"INNER")
    ->join('detso ds','s.SOANo=ds.SOANo','LEFT')
    ->join('mssales sl','ds.DSOSales=sl.SaANo','LEFT')
    ->join('msprod c','b.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
    ->where("a.SJANo",$sj)
    ->where("b.DSJQty>0",null,false)
    ->order_by("b.DSJRefNo","ASC")
    ->group_by("b.SJANo, b.PdANo, b.PdSeri, b.DSJRefNo")
    ->get();
    return $q->result();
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

  function update_print($id){
    $this->db->query("UPDATE trsj SET SJPrint=SJPrint+1 WHERE SJANo='".$id."'");
  }

  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('t.sjano') 
    ->from('trsj t')
    ->join('detsj d','d.SJANo=t.SJANo')
    ->join("trso s","LEFT(d.DSJRefNo,15)=s.SOANo", 'left')
    ->where("t.SJTgl !=''")
    ->where("t.id_cabang", $this->session->userdata('id_cabang'))
    ->group_by('t.sjano');

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['lunas']) && $param['lunas']!="") {
      $q = $q->where("IF(s.SOValue <= s.SOTotByr, 'Sudah','Belum')='".$param['lunas']."'");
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
    return $this->db->get()->num_rows();
  }
    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*, IF(s.SOValue <= s.SOTotByr, 'Sudah','Belum') as status_lunas") 
    ->from('trsj t')
    ->join('detsj d','d.SJANo=t.SJANo')
    ->join("trso s","LEFT(d.DSJRefNo,15)=s.SOANo", 'left')
    ->where("t.SJTgl !=''")
    ->where("t.id_cabang", $this->session->userdata('id_cabang'))
    ->group_by('t.sjano')
    ->limit($limit, $start);

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['sales']) && $param['sales']!="") {
      $q = $q->join('msprod p','d.PdANo=d.PdANo')
      ->where("(d.PdANo LIKE '%".$param['sales']."%') or (p.PdNm LIKE '%".$param['sales']."%')");
    }

    if (isset($param['lunas']) && $param['lunas']!="") {
      $q = $q->where("IF(s.SOValue <= s.SOTotByr, 'Sudah','Belum')='".$param['lunas']."'");
    }

    if (isset($param['kode']) && $param['kode']!="") {
      if ($param['f']=="DO") {
        $q = $q->where("d.DSJRefJns","DO")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="PS") {
        $q = $q->where("d.DSJRefJns","PS")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="SO") {
        $q = $q->where("d.DSJRefJns","SO")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");

      }else if ($param['f']=="POS") {
        $q = $q->where("d.DSJRefJns","POS")
        ->where("d.DSJRefNo like '%".$param['kode']."%'");
      }
    }

    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    } else {
      $q->order_by("t.SJTgl","DESC");
    }
    $q->order_by($param['kolom'], $order);

    return $this->db->get()->result();
  }

  function get_data_ps($limit, $start = 0, $key = NULL ,$param=NULL) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("d.*, a.*, b.SpNm, c.SaANo, c.SaNm, e.UsrKd, e.UsrANo, e.UsrNm")
    ->from("trporefso a")
    ->join("mssupp b","a.SpANo=b.SpANo")
    ->join("trso d","LEFT(a.PSANo,15) = d.SOANo","LEFT",FALSE)
    ->join("mssales c","d.SOSales=c.SaANo","LEFT")
    ->join("msuserid e","a.POLsUsr=e.UsrANo","LEFT")
    ->order_by("a.POTgl","DESC")
    ->limit($limit,$start);

    if ($key!='') {
      $q = $q->join("detporefso f","a.PSANo=f.PSANo","INNER")
      ->join("msprod g","f.PdANo=g.PdANo","LEFT")
      ->join("msmerk h","h.MrANo=g.MrANo","LEFT")
      ->where("(a.PSANo LIKE '%".$key."%' 
        OR a.SpANo LIKE '%".$key."%' 
        OR b.SpNm LIKE '%".$key."%' 
        OR d.SOANo LIKE '%".$key."%' 
        OR c.SaNm LIKE '%".$key."%' 
        OR f.PdANo LIKE '%".$key."%' 
        OR g.PdNm LIKE '%".$key."%'
        OR h.MrNm LIKE '%".$key."%'  
      )",NULL,FALSE);
    } else {
      $q = $q->where("(a.PSANo LIKE '%".$key."%' 
        OR a.SpANo LIKE '%".$key."%' 
        OR b.SpNm LIKE '%".$key."%' 
        OR d.SOANo LIKE '%".$key."%' 
        OR c.SaNm LIKE '%".$key."%' 
        OR c.SaANo LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['bl']) && $param['bl']!='') {
      $q = $q->join("trbl i","a.PSANo=i.BLANo","LEFT")
      ->where("IF(i.BLANo IS NULL,'BELUM BL','SUDAH BL')='".$param['bl']."'");
    }
    if (isset($param['kode']) && $param['kode']!='') {
      $q = $q->where("(g.PdNm like '%".$param['kode']."%') or (g.PdANo like '%".$param['kode']."%'))");
    }
    return $q->get()->result();
  }


  function total_rowsso($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.SOANo")
    ->from("trso a")
    ->where('a.SOTgl != ""')
    ->group_by("a.SOANo");

    if ($key!='') {
      $q = $q->where("(a.SOANo LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['f']) && $param['f']!="") {
      $q = $q->where("IF((a.SOTglFnlz)='', '0','1') ='".$param['f']."'");
    }

    $detso = false;
    if (isset($param['lunas']) && $param['lunas']!="") {
      $q = $q->where("IF((a.SOValue - a.SOTotByr) = 0, 'L','B') = '".$param['lunas']."'");
    }

    if (isset($param['kirim']) && $param['kirim']!="") {
      $detso = true;
      $q = $q->join("detso e","a.SOANo=e.SOANo");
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
    if (isset($param['kode']) && $param['kode']!="") {
      if ($detso == false) {
        $q = $q->join("detso e","a.SOANo=e.SOANo");
      }
      $q = $q->like("e.PdANo", $param['kode']);
    }

    return $q->get()->num_rows();
  }

    // get data with limit and search
  function get_limit_dataso($limit, $start = 0, $key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trso a")
    ->join("detso e","a.SOANo=e.SOANo")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("mssales s","s.SaANo=a.SOSales")
    ->join("mscust c","c.CsANo=a.CsANo")
    ->where('a.SOTgl != ""')
    ->limit($limit,$start)
    ->order_by("a.SOANo", "desc")
    ->group_by("a.SOANo");

    if ($key!='') {
      $q = $q->where("(a.SOANo LIKE '%".$key."%')",NULL,FALSE);
    }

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
    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->like("e.PdANo", $param['kode']);
    }
    return $q->get()->result();
  }


    // insert data
  function insert($data)
  {
    $this->db->insert("trsj", $data);
  }

    // update data
  function update($id, $data)
  {
    $this->db->where("SJANo", $id);
    $this->db->update("trsj", $data);
  }

    // delete data
  function delete($id)
  {
    if ($id!="" && $id!="0") {
     $this->db->delete("trsj", array('SJANo' => $id));

     $this->db->delete("detsj", array('SJANo' => $id));
   }

 }

 function isexist_id($SJANo){
  $q = $this->db->where("SJANo",$SJANo)
  ->get("trsj")
  ->num_rows();
  return ($q>0);
}

    //mendapatkan nomor baru
function get_new_ID($p = "SJ")
{
  $soID = "";
  $pre = getconfig("pre");
  $pre = ($pre!=""?$pre:"yk").".".$p;

  $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.SJANo,3) AS SIGNED)),0)+1 AS newid",FALSE)
  ->from('trsj a')
  ->where("a.SJANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
  ->get()->row();
  $soID = $pre.date('ymd').'/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);
  
  return $soID;
}

    // insert Nomor PO
function insert_id($id = null)
{
  if ($id!=null) {
    $user = $this->session->userdata('user_id');
    $data = array('SJANo'   => $id,
      'SJLsUsr' => $user,
      'SJLsUpd' => date('ymdhi'));
    $this->db->insert('trsj',$data);
    return true;
  } else {
    return false;
  }
}

function insert_det($ket=NULL)
{
  $jns = $this->input->post("DSJRefJns");
  $ref = $this->input->post("DSJRefNo");
  $sjano = $this->input->post("SJANo");


  if ($jns=="DO") {
    $ex = explode("-", $ref);
    $refb = $ex[0];
    $q = $this->db->query("SELECT *, doano as id, DDOQty as qty, DDOSeq as seq FROM detdo WHERE DOANo='$refb'");
  } else if ($jns=="SO") {
    $q = $this->db->query("SELECT *, soano as id, DSOQty as qty, DSOSeq as seq FROM detso WHERE soano='$ref'");
  } else if ($jns=="PO") {
    $q = $this->db->query("SELECT *, poano as id, DPOQty as qty, DPOSeq as seq FROM detpo WHERE poano='$ref'");
  } else if ($jns=="PS") {
    $q = $this->db->query("SELECT *, psano as id, DPOQty as qty, DPSSeq as seq FROM detporefso WHERE psano='$ref'");
  }

  $q = $q->result();
  foreach ($q as $row) {
    $data = array(
     'SJANo'       => $this->input->post("SJANo"),
     'DSJRefNo'     => $row->id,
     'DSJRefJns'    => $jns,
     'DSJDRefSeq'   => $row->seq,
     'PdANo'        => $row->PdANo,
     'PdSeri'       => $row->PdSeri,
     'DSJQty'       => $row->qty,
   );
    $this->db->insert("detsj",$data);
  }

  return true;
}

public function get_produk($id = NULL)
{
  return $this->db->query("SELECT d.MrNm,c.PdNm,c.PdSat,b.*,sl.SaNm,IF(s.SOTotByr>=s.SOValue,'lunas','belum') lunas,s.inv
    FROM trsj a
    INNER JOIN detsj b ON a.SJANo=b.SJANo 
    LEFT JOIN trso s ON s.SOANo=LEFT(b.DSJRefNo,15)
    LEFT JOIN mssales sl on sl.SaANo=s.SOSales 
    LEFT JOIN msprod c ON c.PdANo=b.PdANo
    LEFT JOIN msmerk d ON d.MrANo=c.MrANo
    WHERE a.SJANo='$id'
    order by b.DSJRefNo asc")->result();
}

function delete_det($kondisi){
  $q = $this->db->where($kondisi)
  ->get("detsj")->row();
  $seq = $q->DSJSeq;
  $this->db->where($kondisi);
  $this->db->delete("detsj");
  $this->db->query("UPDATE detsj SET DSJSeq=DSJSeq-1 WHERE DSJSeq>$seq AND SJANo='".$kondisi['SJANo']."'");
}

}

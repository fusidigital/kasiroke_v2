<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Kontrabon_model extends CI_Model
{

  public $table = 'trkb';
  public $id = 'KBANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }

  function get_qref($sup='', $key = '', $ref='', $limit, $start = 0, $count = FALSE)
  {
    $q = null;
    if ($ref=='B') {
      $q = $this->db->select("a.BLANo AS id, BLTgl as tgl, SUM(DBLTotNet) total, a.BLANo as tot_retur")
      ->from("trbl a")
      ->join("trpo b","LEFT(a.BLANo,15)=b.POANo","LEFT",FALSE)
      ->join("detbl c","a.BLANo=c.BLANo","LEFT")
      ->join("detkb d","a.BLANo=d.DKBRefNo","LEFT")
      ->where("b.SpANo",$sup)
      ->where("BLJnsRef",$ref)
      ->where("d.DKBRefNo",NULL)
      ->like("a.BLANo",$key)
      ->group_by("a.BLANo");
    } elseif ($ref=='P') {
      $q = $this->db->select("a.BLANo AS id, BLTgl as tgl, SUM(c.DBLTotNet) total, a.BLANo as tot_retur")
      ->from("trbl a")
      ->join("trporefso b","a.BLANo=b.PSANo","LEFT")
      ->join("detbl c","a.BLANo=c.BLANo","LEFT")
      ->join("detkb d","a.BLANo=d.DKBRefNo","LEFT")
      ->where("BLJnsRef",$ref)
      ->where("b.SpANo",$sup)
      ->where("d.DKBRefNo",NULL)
      ->like("a.BLANo",$key)
      ->group_by("a.BLANo");
    } elseif ($ref=='K') {
      $q = $this->db->select("a.BiANo AS id, BiTgl as tgl, SUM(c.DBiTotNet) total, a.BiANo as tot_retur")
      ->from("trblkonsy a")
      ->join("detkb d","a.BiANo=d.DKBRefNo","LEFT")
      ->join("detblkonsy c","a.BiANo=c.BiANo","LEFT")
      ->where("a.SpANo",$sup)
      ->where("d.DKBRefNo",NULL)
      ->like("a.BiANo",$key)
      ->group_by("a.BiANo");
    } elseif ($ref=='R') {
      $q = $this->db->select("a.BKANo AS id, BKTgl as tgl, SUM(e.DRBHrgSatNet*b.DBKQty) total, (-1 * SUM(e.DRBHrgSatNet*b.DBKQty)) as tot_retur")
      ->from("trbkrefrb a")
      ->join("detbkrefrb b","a.BKANo=b.BKANo","LEFT")
      ->join("trretb f","left(b.BKANo,15)=f.RBANo","LEFT")
      ->join("detretb e","f.RBANo=e.RBANo and b.PdANo=e.PdANo and e.DRBSeq=b.DBKSeq")
      ->join("detkb d","a.BKANo=d.DKBRefNo","LEFT")
      ->where("f.SpANo",$sup)
      ->where("d.DKBRefNo",NULL)
      ->like("a.BKANo",$key)
      ->group_by("a.BKANo");
    }
    if ($q!=null) {
      if ($count) {
        return $q->get()->num_rows();
      } else {
        return $q->limit($limit,$start)->get()->result();
      }
    } else {
      return null;
    }
  }

    // get data by id
  function get_by_id($id)
  {
    $this->db->join('mssupp s', 's.SpANo=t.SpANo','left');
    $this->db->where('t.KBANo', $id);
    return $this->db->get('trkb t')->row();
  }

    // get total rows
  function total_rows($q = NULL, $param=null, $key=NULL) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*, SUM(DKBHrgNet) AS total, 
      ROUND(SUM(d.DKBHrgNet)-
      IFNULL((SELECT SUM(BKBRp-BKBKbl+BKBBiaya) FROM byrkb WHERE LEFT(BKBANo, 15)=t.KBANo),0), 2) as sisa")
    ->from('trkb t')
    ->join('detkb d', 'd.KBANo=t.KBANo')
    ->join('mssupp s', 's.SpANo=t.SpANo');
    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input1']) && $param['input1']!="") {
     $q = $q->where("(t.SpANo LIKE '%".$param['input1']."%') or (s.SpNm LIKE '%".$param['input1']."%')");
   }
   if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("(d.DKBRefNo LIKE '%".$param['kode']."%')");
  }
  if (isset($param['select1']) && $param['select1']!="") {
    if ($param['select1']=="L") {
      $q = $q->having("sisa<=0");
    } elseif ($param['select1']=="B") {
      $q = $q->having("sisa>0");
    }

  }
  return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="desc") {
  $this->db->_protect_identifiers = false;

  $q = $this->db
    ->select("t.*, s.SpNm, ROUND(t.KBTotal - t.KBBayar, 2) AS sisa")
    ->from('trkb t')
    ->join('mssupp s', 's.SpANo = t.SpANo');

  // Filter keyword umum
  if ($key != '') {
    $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE);
  }

  // Filter input1 (nomor supplier atau nama)
  if (!empty($param['input1'])) {
    $q = $q->where("(t.SpANo LIKE '%".$param['input1']."%' OR s.SpNm LIKE '%".$param['input1']."%')", NULL, FALSE);
  }

  // Filter kode referensi
  if (!empty($param['kode'])) {
    $q = $q->join('detkb d', 'd.KBANo = t.KBANo');
    $q = $q->where("d.DKBRefNo LIKE '%".$param['kode']."%'");
  }

  // Filter status lunas / belum lunas
  if (!empty($param['select1'])) {
    if ($param['select1'] == "L") {
      $q = $q->where("ROUND(t.KBTotal - t.KBBayar, 2) <= 0");
    } elseif ($param['select1'] == "B") {
      $q = $q->where("ROUND(t.KBTotal - t.KBBayar, 2) > 0");
    }
  }

  // Urutan dan paginasi
  if (!empty($param['kolom'])) {
    $q = $q->order_by($param['kolom'], $order);
  }

  $q = $q->limit($limit, $start);

  return $q->get()->result();
}


function total_rows_sup($key = NULL, $param=NULL) {
  $q = $this->db->select('*')
  ->from('mssupp');
  if (isset($param['kolom_sup']) && $param['kolom_sup']!="") {
    $q = $q->where("(".$param['kolom_sup']." LIKE '%".$key."%')",NULL,FALSE);
  }
  return $this->db->count_all_results();
}

function get_limit_data_sup($limit, $start = 0, $key = NULL, $param=NULL, $order = "ASC") {
  $q = $this->db->select('*')
  ->from('mssupp')
  ->limit($limit, $start)
  ->order_by('SpANo', $order);

  if (isset($param['kolom_sup']) && $param['kolom_sup']!="") {
    $q = $q->where("(".$param['kolom_sup']." LIKE '%".$key."%')",NULL,FALSE);
  }
  return $this->db->get()->result();
}

function get_limit_data_giro($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
  $this->db->_protect_identifiers=false;
  $q = $this->db->select("g.*")
  ->from("trgiro g")
  ->join("msbank b","b.BnANo=g.BnANo","left")
  ->where("g.GiJns","K")
  ->order_by("g.GiTglTrans", $order)
  ->limit($limit,$start);

  if (isset($param['kolom_giro']) && $param['kolom_giro']!="") {
    $q = $q->where("(".$param['kolom_giro']." LIKE '%".$key."%')",NULL,FALSE);
  }

  if (isset($param['status']) && $param['status']!="") {
    $q = $q->having("IF(g.GiTglCair, '1','0') = '".$param['status']."'");
  }

  return $q->get()->result();
}

function get_limit_data_tk($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
  $this->db->_protect_identifiers=false;
  $q = $this->db->select("g.*, b.BnNm, b.BnKd")
  ->from("trtransfer g")
  ->join("msbank b","b.BnANo=g.BnANo","left")
  ->where("g.TfJns","K")
  ->order_by("g.TfTgl", $order)
  ->limit($limit,$start);

  if (isset($param['kolom_tk']) && $param['kolom_tk']!="") {
    $q = $q->where("(".$param['kolom_tk']." LIKE '%".$key."%')",NULL,FALSE);
  }

  // if (isset($param['status']) && $param['status']!="") {
  //   $q = $q->having("IF(g.GiTglCair, '1','0') = '".$param['status']."'");
  // }

  return $q->get()->result();
}

    // insert data
function insert($data)
{
  $this->db->insert($this->table, $data);
}

    // update data
function update($id, $data)
{
    //$this->db->where("KBANo", $id);
  $this->db->update("trkb", $data, array('KBANo' => $id));
}
function update_bayar_kb($kondisi, $data)
{
  $this->db->where($kondisi);
  $this->db->update("byrkb", $data);
}
    // delete data
function delete($id)
{
  if ($id!="") {
    $this->db->where('KBANo', $id);
    $this->db->delete('trkb');

    $this->db->where('KBANo', $id);
    $this->db->delete('detkb');
  }

}

    // ajax
function nourut($p = "KB", $tgl = null)
{
  $pre = getconfig("pre");
  $pre = ($pre!=""?$pre:"yk").".".$p;
  if ($tgl==null) {
    $tgl = date('ym');
  }

  $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(KBANo,6),'/','') AS signed)),1000)+1 new_id 
    FROM trkb a WHERE SUBSTR(KBANo,6,4) = '$tgl'")->row();
  $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
  if (substr($new_id, 2, 3)=="000") {
    $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
  } else {
    $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
  }

  return $new_id;
}
     //mendapatkan nomor PO baru
    function get_new_id($p = "KB") //PO atau PK [Konsinyasi]
    {
      $poID = "";
      $pre = getconfig("pre");
      $pre = ($pre!=""?$pre:"yk").".".$p;
      $user = $this->session->userdata('user_id');
      $q = $this->db->select("trkb.KBANo")
      ->join("detkb","trkb.KBANo=detkb.KBANo","LEFT")
      ->where("trkb.KBLsUsr",$user)
      ->like("trkb.KBANo",$pre,"after")
      ->where("(detkb.KBANo IS NULL OR trkb.KBTgl='')",'',FALSE)
      ->order_by("trkb.KBANo","ASC")
      ->get("trkb");
      if ($q->num_rows()==0) {
        $q = $this->db->where("KBANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m01'),'%')",'',FALSE)
        ->get('trkb',10);
        if ($q->num_rows()==0) {
          $poID = $pre.date('ym01').'/001';   
        } else {
          $q = $this->db->select("MAX(CAST(RIGHT(a.KBANo,3) AS SIGNED))+1 AS newid",FALSE)
          ->from('trkb a')
          ->where("a.KBANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m01'),'%')",'',FALSE)
          ->get()->row();
          $poID = $pre.date('ym').'01/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);
        }
      }
      return $poID;
    }

    function get_byr_id($kb = ''){
      if ($kb!='') {
        $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.BKBANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
        ->from("byrkb a")
        ->where("LEFT(a.BKBANo,15) = '$kb'",NULL,FALSE)
        ->get()->row();
        $id = $kb."-BY".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
        return $id;
      }
    }

    function tampil_det_update($KBANo = null){
      return $this->db->select("*")
      ->from("trkb a")
      ->join("detkb e","a.KBANo=e.KBANo","LEFT")
      ->where("a.KBANo", $KBANo)
      ->get()->result();
    }

    function get_detail($KBANo = null){
      return $this->db->select("a.*, IF(b.BMTgl IS NOT NULL,b.BMTgl,IF(c.POTgl IS NOT NULL,c.POTgl,IF(d.BiTgl IS NOT NULL, d.BiTgl,IF(e.RBTgl IS NOT NULL,e.RBTgl,NULL)))) tgl")
      ->from("detkb a")
      ->join("trbmrefpo b","a.DKBRefNo=b.BMANo","LEFT")
      ->join("trporefso c","a.DKBRefNo=c.PSANo","LEFT")
      ->join("trblkonsy d","a.DKBRefNo=d.BiANo","LEFT")
      ->join("trretb e","a.DKBRefNo=e.RBANo","LEFT")
      ->where("a.KBANo",$KBANo)
      ->get()->result();
    }

    function get_detbayar($KBANo = null){
      return $this->db->select("a.*,b.TBKd, b.TBKet, b.AcPKd, c.GiTglTmpo")
      ->from("byrkb a")
      ->join("mstpbyr b","a.TBANo=b.TBANo","LEFT")
      ->join("trgiro c","a.BKBRefNo=c.GiNo","LEFT")
      ->where("LEFT(a.BKBANo,15)='".$KBANo."'",NULL,FALSE)
      ->get()->result();
    }


    function insert_det($ket=NULL)
    {
      $q = $this->db->select("*")
      ->from("detkb a")
      ->where("a.KBANo",$this->input->post("KBANo"))
      ->where("a.DKBRefNo",$this->input->post("id_ref"))
      ->get();
      if ($q->num_rows()==0) {
        $data = array('KBANo'       => $this->input->post("KBANo"),
         'DKBSeq'         => $this->input->post("dkbseq"),
         'DKBRefNo'        => $this->input->post("id_ref"),
         'DKBJnsRef'       => $this->input->post("ref"),
         'DKBHrgAdj'       => convert_rupiah($this->input->post("penyesuaian")),
         'DKBHrgNet'       => convert_rupiah($this->input->post("total")),
       );
        $this->db->insert("detkb",$data);
      } else {
        $seq_lama = $q->row()->DKBSeq;
        $this->db->where("KBANo",$this->input->post("KBANo"))
        ->where("DKBRefNo",$this->input->post("id_ref"));
        $this->db->delete("detkb");
        $data = array('KBANo'       => $this->input->post("KBANo"),
         'DKBSeq'       => $seq_lama,
         'DKBRefNo'        => $this->input->post("id_ref"),
         'DKBJnsRef'       => $this->input->post("ref"),
         'DKBHrgAdj'       => convert_rupiah($this->input->post("penyesuaian")),
         'DKBHrgNet'       => convert_rupiah($this->input->post("total")),
       );
        $this->db->insert("detkb",$data);
      }
      return true;
    }


    function insert_byr()
    {
      $q = $this->db->select("*")
      ->from("byrkb a")
      ->where("a.BKBANo",$this->input->post("BKBANo"))
      ->get();
      if ($q->num_rows()>0) {
        $this->db->where("BKBANo",$this->input->post("BKBANo"));
        $this->db->delete("byrkb");
      }
      $data = array(
        'BKBANo'    => $this->input->post('BKBANo'), 
        'BKBTgl'    => tgl_convert($this->input->post('BKBTgl')), 
        'TBANo'     => $this->input->post('TBANo'), 
        'BKBRefNo'  => $this->input->post('BKBRefNo'), 
        'BKBBank'   => $this->input->post('BKBBank'), 
        'BKBKet'    => $this->input->post('BKBKet'), 
        'BKBRp'     => convert_rupiah($this->input->post('BKBRp')), 
        'BKBKbl'    => convert_rupiah($this->input->post('BKBKbl')), 
        'BKBBiaya'  => convert_rupiah($this->input->post('BKBBiaya')), 
        'BKBLsUpd'  => date('ymdhi'),
        'BKBLsUsr'  => $this->session->userdata('user_id'),
      );
      $this->db->insert("byrkb",$data);
      return true;
    }

    function delete_det($kondisi){
      $q = $this->db->where($kondisi)
      ->get("detkb")->row();
      $seq = $q->DKBSeq;
      $this->db->where($kondisi);
      $this->db->delete("detkb");
      $this->db->query("UPDATE detkb SET DKBSeq=DKBSeq-1 WHERE DKBSeq>$seq AND KBANo='".$kondisi['KBANo']."'");
    }

    function delete_byr($kondisi){
      $this->db->where($kondisi);
      $this->db->delete("byrkb");
    }


    function update_print($id){
      $this->db->query("UPDATE trkb SET KBPrint=KBPrint+1 WHERE KBANo='".$id."'");
    }

  }

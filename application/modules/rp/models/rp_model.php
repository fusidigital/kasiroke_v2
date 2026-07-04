<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Rp_model extends CI_Model {

  public $table = 'detrp';
  public $id    = 'RPANo';
  public $order = 'DESC';

  function __construct() {
    parent::__construct();
  }

// get data by id
  function get_by_id($id) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.*, c.*, d.*, f.UsrNm RPLsUsrNm, IFNULL(g.UsrNm,a.RPAppUsr) RPAppUsrNm", FALSE)
    ->from("trrp a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("mssales d","a.RPUsr=d.SaANo","LEFT")
    ->join("msuserid f","f.UsrANo=a.RPLsUsr","LEFT")
    ->join("msuserid g","g.UsrANo=a.RPAppUsr","LEFT")
    ->where("a.RPANo", $id);
    $d = $this->db->get()->result();
    if(sizeof($d)>0) {
      return $d[0];
    } else if(trim($id)=='') {
      return '';
    } else {
      return 'false';
    }
  }

  function get_status_bm($id) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("SUM(e.DRPQty) po, SUM(e.DRPQtyBM) bm",FALSE)
    ->from("trrp a")
    ->join("detrp e","a.RPANo=e.RPANo","LEFT")
    ->where("a.RPANo", $id)
    ->get()->row();
    return $q->po."|".$q->bm;
  }

// get total rows
  function total_rows($key = NULL,$konsi = "N", $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm")
    ->from("trrp a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.RPLsUsr=d.UsrANo","LEFT")
    ->join("detrp e","a.RPANo=e.RPANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
    ->join("mssales s","s.SaANo=a.RPUsr","LEFT")
    ->where("a.RPKonsy",$konsi)
    // ->where("f.SpANo <>",'')->where("f.KtgANo",0)
    ->group_by("a.RPANo");

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    $detrp = false;
    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
      }
    }
    if (isset($param['select2']) && $param['select2']!="") {
      switch ($param['select2']) {
        case 'R': $q = $q->where("SUBSTR(a.RPAppTime,1,1)='0'",NULL,FALSE); break;
        case 'P': $q = $q->where("a.RefPO=''",NULL,FALSE)->where("a.RPAppTime=''",NULL,FALSE); break;
        case 'A': $q = $q->where("a.RefPO=''",NULL,FALSE)->where("SUBSTR(a.RPAppTime,1,1)='1'",NULL,FALSE); break;
        case 'S': $q = $q->where("a.RefPO=''",NULL,FALSE)->where("SUBSTR(a.RPAppTime,1,1)='2'",NULL,FALSE); break;
        case 'O': $q = $q->where("a.RefPO<>''",NULL,FALSE); break;
      }
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $so = $param['input2'];
      $q = $q->where("(a.RPKetRefSO LIKE '%".$so."%' OR a.RPKetRefSO1 LIKE '%".$so."%' 
        OR a.RPKetRefSO2 LIKE '%".$so."%' OR a.RPKetRefSO3 LIKE '%".$so."%')", NULL,FALSE);
    }
    return $q->get()->num_rows();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $konsi = "N", $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm, SUM(e.DRPQty) po, SUM(e.DRPQtyBM) bm, s.SaNm")
    ->from("trrp a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.RPLsUsr=d.UsrANo","LEFT")
    ->join("detrp e","a.RPANo=e.RPANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
    ->join("mssales s","s.SaANo=a.RPUsr","LEFT")
    ->group_by("a.RPANo")
    ->where("a.RPKonsy",$konsi)
    // ->where("f.SpANo <>",'')->where("f.KtgANo",0)
    ->limit($limit,$start);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
      }
    }
    if (isset($param['select2']) && $param['select2']!="") {
      switch ($param['select2']) {
        case 'R': $q = $q->where("SUBSTR(a.RPAppTime,1,1)='0'",NULL,FALSE); break;
        case 'P': $q = $q->where("a.RefPO=''",NULL,FALSE)->where("a.RPAppTime=''",NULL,FALSE); break;
        case 'A': $q = $q->where("a.RefPO=''",NULL,FALSE)->where("SUBSTR(a.RPAppTime,1,1)='1'",NULL,FALSE); break;
        case 'S': $q = $q->where("a.RefPO=''",NULL,FALSE)->where("SUBSTR(a.RPAppTime,1,1)='2'",NULL,FALSE); break;
        case 'O': $q = $q->where("a.RefPO<>''",NULL,FALSE); break;
        case 'AA': $q = $q->where("a.RPAppTime=''",NULL,FALSE)->where("SUBSTR(a.AppTimeAts,1,1)='1'",NULL,FALSE); break;
      }
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $so = $param['input2'];
      $q = $q->where("(a.RPKetRefSO LIKE '%".$so."%' OR a.RPKetRefSO1 LIKE '%".$so."%' 
        OR a.RPKetRefSO2 LIKE '%".$so."%' OR a.RPKetRefSO3 LIKE '%".$so."%')", NULL,FALSE);
    }
    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    }
    $q->order_by($param['kolom'], $order);

    // $q->get()->result(); var_dump($this->db->last_query());die;
    return $q->get()->result();
  }

  function mdl_total_rows($key = NULL,$konsi = "N", $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm")
    ->from("trrp a")
    ->join("detrp e","a.RPANo=e.RPANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.RPLsUsr=d.UsrANo","LEFT")
//->where("a.POKonsy",$konsi)
    ->group_by("a.RPANo");

    if (isset($param['kolom_po']) && $param['kolom_po']!="") {
      $q = $q->where("(".$param['kolom_po']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("f.PdANo LIKE '%".$param['input2']."%'",NULL,FALSE);
    }
    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 
    // if (isset($param['select1']) && $param['select1']!="") {
    //   $q = $q->where("a.POKonsy",$param['select1']);
    // }
    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->having("IF((SUM(e.DRPQty) - SUM(e.DRPQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");
    }

    return $q->get()->num_rows();
  }

  function mdl_get_limit_data($limit, $start = 0, $key = NULL, $konsi = "N", $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm")
    ->from("trrp a")
    ->join("detrp e","a.RPANo=e.RPANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.RPLsUsr=d.UsrANo","LEFT")
    //->where("a.POKonsy",$konsi)
    ->order_by($param['kolom_po'], $order)
    ->group_by("a.RPANo")
    ->limit($limit,$start);

    if (isset($param['kolom_po']) && $param['kolom_po']!="") {
      $q = $q->where("(".$param['kolom_po']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("f.PdANo LIKE '%".$param['input2']."%'",NULL,FALSE);
    }
    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 
    // if (isset($param['select1']) && $param['select1']!="") {
    //   $q = $q->where("a.POKonsy",$param['select1']);
    // } 
    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->having("IF((SUM(e.DRPQty) - SUM(e.DRPQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");
    }

    return $q->get()->result();
  }

  function isexist_po_no($poID){
    $q = $this->db->where("RPANo",$poID)
    ->get("trrp")
    ->num_rows();
    return ($q>0);
  }

  function get_new_rpID($p = "RP", $tgl = null)
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(RPANo,6),'/','') AS signed)),1000)+1 new_id 
      FROM trrp a WHERE SUBSTR(RPANo,6,4) = '$tgl'")->row();
    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
    if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
    } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
    }

    return $new_id;
  }

//get data produk PO
  function get_produk_rp($RPANo=null, $from_po=false){
    $q = $this->db->select("b.*, c.PdPPN, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet")
    ->from("trrp a")
    ->join('detrp b','a.RPANo=b.RPANo','INNER')
    ->join('msprod c','b.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
    ->where("a.RPANo",$RPANo)
    ->order_by("b.DRPSeq","ASC");
    if($from_po) {
      $q->where("b.DRPApp <>", "0");
    }
    return $q->get()->result();
  }
// insert data
  function insert($data)
  {
    $this->db->insert('trrp', $data);
  }
// update data
  function update($id, $data)
  {
    $this->db->where('RPANo', $id);
    $this->db->update('trrp', $data);
  }
//update det po
  function update_detrp($data, $kondisi)
  {
    $this->db->update("detrp",$data,$kondisi);
  }

// delete data
  function delete($id = "")
  {
    if ($id!="") {
      $this->db->where("RPANo", $id);
      $this->db->delete("detrp");
      $this->db->where("RPANo", $id);
      $this->db->delete("trrp");
    }
  }    

// lock data
  function lock($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("RPANo",$id)
      ->get("trrp")->row();
      if ($cek->POLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'POLock'  => $l,
        'RPLsUpd' => date('ymdHi'),
        'RPLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("trrp",$data, array('RPANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }

  function approveats($id="", $apv, $alsn, $det){
    if ($id!="") {
      $this->db->trans_start();
      $cek = $this->db->where("RPANo",$id)->get("trrp")->row();
      if($apv!="x") {
        $l = $this->session->userdata('user_id');
        $w = $apv.'-'.date('ymdHi');
        $a = $alsn;
        $log = 'Set '; 
        switch ($apv) {
          case '0': $log .= 'Reject Atasan'; break;
          case '1': $log .= 'Approve Atasan'; break;
          case '2':
          $log .= 'Approve Atasan Sebagian'; 
          $this->db->where('RPANo', $id)->update('detrp', ['DRPApp'=>'1']);
          foreach ($det as $k => $v) {
            $this->db->where('RPANo', $id)->where('DRPSeq', $v)->update('detrp', ['DRPApp'=>'0']);
          }
          break;
        }
        if($apv!='2') {
          $this->db->where('RPANo', $id)->update('detrp', ['DRPApp'=>'1']);
        }

      } else {
        $l = $w = "";
        $a = $alsn;
        $log = 'Set Pending';
      }
      $data = [
        'AppUsrAts'  => $l,
        'AppTimeAts' => $w,
        'RPAppAlsn' => $a,
      ];
      $this->db->update("trrp", $data, array('RPANo' => $id));
      $data = [
        'status'    => 'ok',
        'log'       => $log,
        'AppUsrAts'  => $l!=""?$this->session->userdata('nama'):"",
        'AppTimeAts' => $w!=""?last_tgl($w):"Pending",
      ];
      $this->db->trans_start();
      return $data;
    }
  }

  function approve($id="", $apv, $alsn, $det) {
    if ($id!="") {
      $this->db->trans_start();
      $cek = $this->db->where("RPANo",$id)->get("trrp")->row();
      if($apv!="x") {
        $l = $this->session->userdata('user_id');
        $w = $apv.'-'.date('ymdHi');
        $a = $alsn;
        $log = 'Set '; 
        switch ($apv) {
          case '0': $log .= 'Reject'; break;
          case '1': $log .= 'Approve'; break;
          case '2':
            $log .= 'Approve Sebagian'; 
            $this->db->where('RPANo', $id)->update('detrp', ['DRPApp'=>'1']);
            foreach ($det as $k => $v) {
              $this->db->where('RPANo', $id)->where('DRPSeq', $v)->update('detrp', ['DRPApp'=>'0']);
            }
          break;
        }
        if($apv!='2') {
          $this->db->where('RPANo', $id)->update('detrp', ['DRPApp'=>'1']);
        }

      } else {
        $l = $w = "";
        $a = $alsn;
        $log = 'Set Pending';
      }
      $data = [
        'RPAppUsr'  => $l,
        'RPAppTime' => $w,
        'RPAppAlsn' => $a,
      ];
      $this->db->update("trrp", $data, array('RPANo' => $id));
      $data = [
        'status'    => 'ok',
        'log'       => $log,
        'RPAppUsr'  => $l!=""?$this->session->userdata('nama'):"",
        'RPAppTime' => $w!=""?last_tgl($w):"Pending",
      ];
      $this->db->trans_start();
      return $data;
    }
  }

  function approve_old($id = "")
  {
    if ($id!="") {
      $cek = $this->db->where("RPANo",$id)
      ->get("trrp")->row();
      if ($cek->RPAppUsr=="") {
        $l = $this->session->userdata('user_id');
        $w = date('ymdHi');
      } else {
        $l = "";
        $w = "";
      }
      $data = array(
        'RPAppUsr'  => $l,
        'RPAppTime' => $w,
      );
      $this->db->update("trrp", $data, array('RPANo' => $id));
      $data = array(
        'status'    => ($l==""?"batal approve":"approve"),
        'RPAppUsr'  => $l!=""?$this->session->userdata('nama'):"",
        'RPAppTime' => $w!=""?last_tgl($w):"Pending",
      );
      return $data;
    }
  }

// update last user
  function update_user($id)
  {
    $data = array(
      'RPLsUpd' => date('ymdHi'),
      'RPLsUsr' => $this->session->userdata('user_id')
    );
    $this->db->where("RPANo", $id);
    $this->db->update("trrp",$data);
  }

  function delete_detrp($kondisi){
    $q = $this->db->where($kondisi)
    ->get("detrp")->row();
    $seq = $q->DRPSeq;
    $this->db->where($kondisi);
    $this->db->delete("detrp");
    $this->db->query("UPDATE detrp SET DRPSeq=DRPSeq-1 WHERE DRPSeq>$seq AND RPANo='".$kondisi['RPANo']."'");
  }

  function update_print($id){
    $this->db->query("UPDATE trrp SET POPrint=POPrint+1 WHERE RPANo='".$id."'");
  }

  function get_stok($pdano) {
    $q = $this->db->select('IFNULL(SUM(QtyUpdate)+SUM(QtyAwal), 0) total')->where('PdANo', $pdano)
    ->where('GdANo <>', '0000')->get('trstok')->result();
    return $q[0]->total;
  }

  function get_produk_sosupp($so=null, $supp=null) {
    return $this->db->select("d.*, p.PdNm, p.PdSat, m.MrNm")
    ->from("detso d")
    ->join('trso t','t.`SOANo`=d.`SOANo`','LEFT')
    ->join('msprod p','p.`PdANo`=d.`PdANo`','LEFT')
    ->join('msmerk m','m.`MrANo`=p.`MrANo`','LEFT')
    ->where("t.`SOANo`", $so)->where("p.`SpANo`", $supp)
    ->get()->result();
  }

  function so_availability($so, $supp) {
    $n = $this->db->select('count(*) c')->where("SpANo", $supp)
    ->where("(RPKetRefSO1='".$so."' OR RPKetRefSO2='".$so."' OR RPKetRefSO3='".$so."')")
    ->get('trrp')->result();
    // var_dump($this->db->last_query());die;
    return $n[0]->c;
  }

  function count_pending($konsi='N') {
    $x = $this->db->select('COUNT(*) c')
    ->where('RPKonsy', $konsi)
    ->where('RefPO', '')->where('RPAppTime', '')
    ->get('trrp')->result();

    return $x[0]->c;
  }

  function get_hrgbelinet($pdano) {
    $n = $this->db->select('PdHrgBeliNet')->where("PdANo", $pdano)
    ->get('mspdhrg')->result();
    // var_dump($this->db->last_query());die;
    return sizeof($n)>0 ? $n[0]->PdHrgBeliNet : 0;
  }

  function cek_apvAtasan($id){
    $cek = $this->db->where("RPANo",$id)->get("trrp")->row();
    return $cek;
  }
}

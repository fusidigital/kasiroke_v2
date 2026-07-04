<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Po_model extends CI_Model
{

  public $table = 'detpo';
  public $id = 'POANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }

    // get data by id
  function get_by_id($id)
  {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.*, c.*, d.*,IF(ISNULL(e.BMANo),'BELUM BM','SUDAH BM') AS status_bm, 
      f.UsrNm POLsUsrNm, IFNULL(g.UsrNm,a.POAppUsr) POAppUsrNm, IFNULL(h.UsrNm,a.POUsrCrt) POdiBuat, 
      IFNULL(h.UsrANo,a.POUsrCrt) ttPOdiBuat, IFNULL(i.UsrANo,a.POAppUsrStore) ttPOstore,IFNULL(g.UsrANo,a.POAppUsr) ttPOAppMDUsr,IFNULL(j.UsrANo,a.POAppDirUsr) ttPOAppDirUsr,IFNULL(k.UsrANo,a.POAppUsrMp) ttPOAppUsrMp,
      IFNULL(i.UsrNm,a.POAppUsrStore) POstore, IFNULL(j.UsrNm,a.POAppDirUsr) POdirUsrNm, IFNULL(k.UsrNm,a.POAppUsrMp) POAppUsrMp", FALSE)
    ->from("trpo a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("mssales d","a.PoUsr=d.SaANo","LEFT")
    ->join("trbmrefpo e","a.POANo=LEFT(e.BMANo,15)","LEFT")
    ->join("msuserid f","f.UsrANo=a.POLsUsr","LEFT")
    ->join("msuserid g","g.UsrANo=a.POAppUsr","LEFT")
    ->join("msuserid h","h.UsrANo=a.POUsrCrt","LEFT")
    ->join("msuserid i","i.UsrANo=a.POAppUsrStore","LEFT")
    ->join("msuserid j","j.UsrANo=a.POAppDirUsr","LEFT")
    ->join("msuserid k","k.UsrANo=a.POAppUsrMp","LEFT")
    ->where("a.POANo", $id);
    return $this->db->get()->row();
  }

  function get_status_bm($id) 
  {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("SUM(e.DPOQty) po, SUM(e.DPOQtyBM) bm",FALSE)
    ->from("trpo a")
    ->join("detpo e","a.POANo=e.POANo","LEFT")
    ->where("a.POANo", $id)
    ->get()->row();
    return $q->po."|".$q->bm;
  }
  
    // get total rows
  function total_rows($key = NULL,$konsi = "N", $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm")
    ->from("trpo a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")
    ->where("a.POKonsy",$konsi)
    ->where("a.id_cabang", $this->session->userdata('id_cabang'))
    ->group_by("a.POANo");
    
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    $detpo = false;
    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->join("detpo e","a.POANo=e.POANo","LEFT")
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
        ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
        $detpo = true;
      }
    }
    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("a.POKonsy",$param['select1']);
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("a.POSopir",$param['input2']);
    } 
    if(isset($param['stapv'])){
      if($param['stapv']=='MD'){
        $q = $q->where("a.POAppUsr !=", '')
        ->where("a.POAppUsrStore is null")
        ->where("a.POAppUsrMP is null", null, true)
        ->where("a.POAppDirUsr =", '');
      }elseif($param['stapv']=='Store'){
        $q = $q->where("a.POAppUsrStore is not null", null,false)
        ->where("a.POAppUsrStore !=", '')
        ->where("a.POAppUsrMP is null", null, true)
        ->where("a.POAppDirUsr =", '');
      }elseif($param['stapv']=='MP'){
        $q = $q->where("a.POAppUsrMP is not null", null,false);
        $q = $q->where("a.POAppUsrMP !=", '')
        ->where("a.POAppDirUsr =", '');
        $q->order_by('a.POAppDirUsr', 'asc');
      }elseif($param['stapv']=='DIR'){
        $q = $q->where("a.POAppDirUsr !=", '');
      }
    }
    if (isset($param['bm']) && $param['bm']!="") {
      if (!$detpo) {
        $q = $q->join("detpo e","a.POANo=e.POANo","LEFT");
      }
      $q = $q->having("(CASE
        WHEN SUM(e.DPOQty) > SUM(e.DPOQtyBM) && SUM(e.DPOQtyBM)>0 THEN 'Sudah BM, belum lengkap'
        WHEN SUM(e.DPOQty) = SUM(e.DPOQtyBM) THEN 'Sudah BM, lengkap'
        WHEN trim(a.POAppUsr)='' THEN 'PO Masih Pending'
        WHEN trim(a.POAppDirUsr)='BLM' THEN 'PO Masih Pending' 
        WHEN SUM(e.DPOQtyBM)=0 THEN 'Belum ada BM'
        ELSE ''
        END)='".$param['bm']."'");
    }

    return $q->get()->num_rows();
  }

    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $konsi = "N", $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm, SUM(e.DPOQty) po, SUM(e.DPOQtyBM) bm")
    ->from("trpo a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")
    ->join("detpo e","a.POANo=e.POANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
    ->where("a.id_cabang", $this->session->userdata('id_cabang'))
    ->where("a.POKonsy",$konsi)
    ->group_by("a.POANo")
    ->limit($limit,$start);

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
      }
    }
    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("a.POKonsy",$param['select1']);
    } 
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("a.POSopir like '%".$param['input2']."%'",null,false);
    }

    if(isset($param['stapv'])){
      if($param['stapv']=='MD'){
        $q = $q->where("a.POAppUsr !=", '')
        ->where("a.POAppUsrStore is null")
        ->where("a.POAppUsrMP is null", null, true)
        ->where("a.POAppDirUsr =", '');
      }elseif($param['stapv']=='Store'){
        $q = $q->where("a.POAppUsrStore is not null", null,false)
        ->where("a.POAppUsrStore !=", '')
        ->where("a.POAppUsrMP is null", null, true)
        ->where("a.POAppDirUsr =", '');
      }elseif($param['stapv']=='MP'){
        $q = $q->where("a.POAppUsrMP is not null", null,false);
        $q = $q->where("a.POAppUsrMP !=", '')
        ->where("a.POAppDirUsr =", '');
        $q->order_by('a.POAppDirUsr', 'asc');
      }elseif($param['stapv']=='DIR'){
        $q = $q->where("a.POAppDirUsr !=", '');
      }
    }

    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->having("(CASE
        WHEN SUM(e.DPOQty) > SUM(e.DPOQtyBM) && SUM(e.DPOQtyBM)>0 THEN 'Sudah BM, belum lengkap'
        WHEN SUM(e.DPOQty) = SUM(e.DPOQtyBM) THEN 'Sudah BM, lengkap'
        WHEN trim(a.POAppUsr)='' THEN 'PO Masih Pending'
        WHEN trim(a.POAppDirUsr)='BLM' THEN 'PO Masih Pending' 
        WHEN SUM(e.DPOQtyBM)=0 THEN 'Belum ada BM'
        ELSE ''
        END)='".$param['bm']."'");
    }
    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    }
    $q->order_by($param['kolom'], $order);

    return $q->get()->result();
  }

  function total_rows_pending($key = NULL,$konsi = "N", $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.POANo")
    ->from("trpo a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")
    ->join("msuserid e","a.POAppUsr=e.UsrANo","LEFT")
    ->join("detpo f","a.POANo=f.POANo","LEFT")
    ->where("a.POKonsy",$konsi)
    ->group_by("a.POANo");

    if (isset($param['kolom1']) && $param['kolom1']!="") {
      $q = $q->like($param['kolom1'],$key);
    }

    if (isset($param['status']) && $param['status']!="") {
      $q = $q->where("IF(TRIM(a.POAppUsr)='','N','Y') = '".$param['status']."'");
    }

    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("CONCAT(d.UsrKd,' ',d.UsrNm) = '".$param['input1']."'");
    }

    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("IFNULL(e.UsrNm, a.POAppUsr) = '".$param['input2']."'");
    }

    return $q->get()->num_rows();
  }

  function get_limit_data_pending($limit, $start = 0, $key = NULL, $konsi = "N", $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("IF(TRIM(a.POAppDirUsr)='','N','Y') sts, IFNULL(e.UsrNm, a.POAppDirUsr) POAppUsrNm, IFNULL(j.UsrNm, a.POAppDirUsr) POAppDirUsrNm,a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm, SUM(f.DPOQty*f.DPOHrgSatNet) POTotal")
    ->from("trpo a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")
    ->join("msuserid e","a.POAppDirUsr=e.UsrANo","LEFT")
    ->join("msuserid j","j.UsrANo=a.POAppDirUsr","LEFT")
    ->join("detpo f","a.POANo=f.POANo","LEFT")
    ->where("a.POKonsy",$konsi)
    ->group_by("a.POANo")
    ->limit($limit,$start);

    if (isset($param['kolom1']) && $param['kolom1']!="") {
      $q = $q->like($param['kolom1'],$key);
    }

    if (isset($param['status']) && $param['status']!="") {
      $q = $q->where("IF(TRIM(a.POAppUsr)='','N','Y') = '".$param['status']."'");
    }

    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("CONCAT(d.UsrKd,' ',d.UsrNm) = '".$param['input1']."'");
    }

    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("IFNULL(e.UsrNm, a.POAppUsr) = '".$param['input2']."'");
    }

    if(isset($param['lockedPending'])){
      $q = $q->where("a.POLock",$param['lockedPending']);
    }
    

    $q->order_by($param['kolom1'], $order);

    return $q->get()->result();
  }

  function mdl_total_rows($key = NULL,$konsi = "N", $param = null,$hal='') {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm")
    ->from("trpo a")
    ->join("detpo e","a.POANo=e.POANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")
    ->group_by("a.POANo");
    
    if (isset($param['kolom_po']) && $param['kolom_po']!="") {
      $q = $q->where("(".$param['kolom_po']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("f.PdANo LIKE '%".$param['input2']."%'",NULL,FALSE);
    }
    if (isset($param['locked']) && $param['locked']!="") {
      $q = $q->where("a.POLock",$param['locked']);
    } 
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("a.POKonsy",$param['select1']);
    }
    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->having("IF((SUM(e.DPOQty) - SUM(e.DPOQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");
    }

    return $q->get()->num_rows();
  }

  function mdl_get_limit_data($limit, $start = 0, $key = NULL, $konsi = "N", $param = null, $order="DESC", $hal='') {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm")
    ->from("trpo a")
    ->join("detpo e","a.POANo=e.POANo","LEFT")
    ->join("msprod f","e.PdANo=f.PdANo","LEFT")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")
    ->order_by($param['kolom_po'], $order)
    ->group_by("a.POANo")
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
    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("a.POKonsy",$param['select1']);
    } 
    if (isset($param['bm']) && $param['bm']!="") {
      $q = $q->having("IF((SUM(e.DPOQty) - SUM(e.DPOQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");
    }
    if($hal=='bmrefpo'){
      $q = $q->where("a.POAppDirUsr !=",'');
    }

    return $q->get()->result();
  }

  function isexist_po_no($poID){
    $q = $this->db->where("POANo",$poID)
    ->get("trpo")
    ->num_rows();
    return ($q>0);
  }

  function get_new_poID($p = "PO", $tgl = null)
  {
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(POANo,6),'/','') AS signed)),1000)+1 new_id 
      FROM trpo a WHERE SUBSTR(POANo,6,4) = '$tgl' and POKonsy='N'")->row();
    $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
    if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
    } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
    }

    return $new_id;
  }

    //get data produk PO
  function get_produk_po($POANo = null){
    $q = $this->db->select("b.*, c.PdPPN, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet")
    ->from("trpo a")
    ->join('detpo b','a.POANo=b.POANo','INNER')
    ->join('msprod c','b.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
    ->where("a.POANo",$POANo)
    ->order_by("b.DPOSeq","ASC")
    ->get();
    return $q->result();
  }
    // insert data
  function insert($data)
  {
    $this->db->insert('trpo', $data);
  }
    // update data
  function update($id, $data)
  {
    $this->db->where('POANo', $id);
    $this->db->update('trpo', $data);
  }
    //update det po
  function update_detpo($data, $kondisi)
  {
    $this->db->update("detpo",$data,$kondisi);
  }

    // delete data
  function delete($id = "")
  {
    if ($id!="") {
      $this->db->where("POANo", $id);
      $this->db->delete("detpo");
      $this->db->where("POANo", $id);
      $this->db->delete("trpo");
    }
  }    

    // lock data
  function lock($id = "", $alsn="")
  {
    if ($id!="") {
      $cek = $this->db->where("POANo",$id)
      ->get("trpo")->row();
      if ($cek->POLock=="Y") {
        $l = "N";
      } else {
        $l = "Y";
      }
      $data = array(
        'POLock'  => $l,
        'POLsUpd' => date('ymdHi'),
        'POAlsnLU' => $alsn,
        'POLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("trpo",$data, array('POANo' => $id));
      return ($l=="N"?"unlock":"lock");
    }
  }

  function approve($id = "", $lvAprov="")
  {
    if ($id!="") {
      $cek = $this->db->where("POANo",$id)->get("trpo")->row();

      if($lvAprov==""){
        if ($cek->POAppUsr=="") {
          $l = $this->session->userdata('user_id');
          $w = date('ymdHi');
        } else {
          $l = "";
          $w = "";
        }
        $data = array(
          'POAppUsr'  => $l,
          'POAppTime' => $w,
        );
        $this->db->update("trpo",$data, array('POANo' => $id));
        $data = array(
          'status'    => ($l==""?"batal approve":"approve"),
          'POAppUsr'  => $l!=""?$this->session->userdata('nama'):"",
          'POAppTime' => $w!=""?last_tgl($w):"Pending",
        );
        
      }else if($lvAprov=='apvstr'){
        //Approved store
        if ($cek->POAppUsrStore=="" or is_null($cek->POAppUsrStore)) {
          $l = $this->session->userdata('user_id');
          $w = date('ymdHi');
        } else {
          $l = "";
          $w = "";
        }
        $data = array(
          'POAppUsrStore'  => $l,
          'POAppTimeStore' => $w,
        );
        $this->db->update("trpo",$data, array('POANo' => $id));
        $data = array(
          'status'    => ($l==""?"batal approve":"approve"),
          'POAppUsrStore'  => $l!=""?$this->session->userdata('nama'):"",
          'POAppTimeStore' => $w!=""?last_tgl($w):"Pending",
        );
      }else if($lvAprov=='apvmp'){
        //Approved MP
        if ($cek->POAppUsrMp=="" or is_null($cek->POAppUsrMp)) {
          $l = $this->session->userdata('user_id');
          $w = date('ymdHi');
        } else {
          $l = "";
          $w = "";
        }
        $data = array(
          'POAppUsrMp'  => $l,
          'POAppTimeMp' => $w,
        );
        $this->db->update("trpo",$data, array('POANo' => $id));
        $data = array(
          'status'    => ($l==""?"batal approve":"approve"),
          'POAppUsrMp'  => $l!=""?$this->session->userdata('nama'):"",
          'POAppTimeMp' => $w!=""?last_tgl($w):"Pending",
        );
      }else if($lvAprov=='apvdir'){
        //Approved Direktur
        if ($cek->POAppDirUsr=="" or is_null($cek->POAppDirUsr)) {
          $l = $this->session->userdata('user_id');
          $w = date('ymdHi');
        } else {
          $l = "";
          $w = "";
        }
        $data = array(
          'POAppDirUsr'  => $l,
          'POAppDirTime' => $w,
        );
        $this->db->update("trpo",$data, array('POANo' => $id));
        $data = array(
          'status'    => ($l==""?"batal approve":"approve"),
          'POAppDirUsr'  => $l!=""?$this->session->userdata('nama'):"",
          'POAppDirTime' => $w!=""?last_tgl($w):"Pending",
        );
      }
      return $data;
    }
  }

    // update last user
  function update_user($id)
  {
    $data = array(
      'POLsUpd' => date('ymdHi'),
      'POLsUsr' => $this->session->userdata('user_id')
    );
    $this->db->where("POANo", $id);
    $this->db->update("trpo",$data);
  }

  function delete_detpo($kondisi){
    $q = $this->db->where($kondisi)
    ->get("detpo")->row();
    $seq = $q->DPOSeq;
    $this->db->where($kondisi);
    $this->db->delete("detpo");
    $this->db->query("UPDATE detpo SET DPOSeq=DPOSeq-1 WHERE DPOSeq>$seq AND POANo='".$kondisi['POANo']."'");
  }

  function update_print($id){
    $this->db->query("UPDATE trpo SET POPrint=POPrint+1 WHERE POANo='".$id."'");
  }

  function five_data_po_belum_lengkap($limit = null,$konsy = null){
    $this->db->select('a.POANo, SUM(a.DPOQty) as dpoqty , SUM(a.DPOQtyBM) as dpoqtym, SUM(a.DPOHrgSatNet * a.DPOQty) as total', FALSE);
    $this->db->join('detpo a','b.POANo = a.POANo', 'LEFT');
    $this->db->having('a.POANo LIKE', $konsy);
    $this->db->having('SUM(a.DPOQty) > SUM(a.DPOQtyBM)');
    $this->db->having('SUM(a.DPOQtyBM) > 0');
    $this->db->group_by("a.POANo");
    $this->db->limit($limit);
    $this->db->order_by("b.POTgl","DESC");
    $q = $this->db->get('trpo b');
    return $q;
  }

  function five_data_po_tunggu_exc($limit = null, $konsy = null){
    $this->db->select('a.POANo, SUM(b.DPOHrgSatNet * b.DPOQty) as total, a.POAppUsr, a.POAppUsrStore, a.POAppUsrMP, a.POAppDirUsr', FALSE);
    $this->db->join('detpo b','a.POANo = b.POANo','LEFT');
    $this->db->where('a.POANo LIKE', $konsy);
    $this->db->where("a.POAppUsrStore <> '' ");
    $this->db->where("a.POAppUsrMP <> ''");
    $this->db->where("a.POAppDirUsr = '' ");
    $this->db->group_by("b.POANo");
    $this->db->limit($limit);
    $this->db->order_by("a.POTgl","DESC");
    $q = $this->db->get('trpo a');
    return $q;
  }

  function five_data_rp_pending($limit = null, $konsy = null){
    $this->db->select('a.*, b.SpNm', FALSE);
    $this->db->join('mssupp b','a.SpANo = b.SpANo','LEFT');
    $this->db->where('a.RPKonsy = ',$konsy);
    $this->db->where("a.RefPO=''",NULL,FALSE)->where("a.RPAppTime=''",NULL,FALSE);
    $this->db->limit($limit);
    $this->db->order_by("a.RPTgl","DESC");
    $q = $this->db->get('trrp a');
    return $q;
  }

  function five_data_performa_model($limit = null){
    $this->db->select('left(a.PSANo,15) as PSANo, SUM(b.DPOHrgSatNet * b.DPOQty) as total', FALSE);
    $this->db->join('detporefso b','LEFT(a.PSANo,15) = LEFT(b.PSANo,15)','INNER');
    $this->db->group_by("LEFT(b.PSANo,15)");
    $this->db->limit($limit);
    $this->db->order_by("a.POTgl","DESC");
    $q = $this->db->get('trporefso a');
    return $q;
  }

}

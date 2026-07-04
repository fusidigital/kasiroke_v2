<?php



if (!defined('BASEPATH'))

  exit('No direct script access allowed');



class Pokonsi_model extends CI_Model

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

  /* function total_rows($key = NULL, $param = null) {

    $this->db->_protect_identifiers=false;

    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm")

    ->from("trpo a")

    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")

    ->join("msgud c","a.GdANo=c.GdANo","LEFT")

    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT");

    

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

    if (isset($param['bm']) && $param['bm']!="") {

      if (!$detpo) {

        $q = $q->join("detpo e","a.POANo=e.POANo","LEFT");

      }

      //$q = $q->having("IF((SUM(e.DPOQty) - SUM(e.DPOQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");

      $q = $q->having("(CASE

              WHEN SUM(e.DPOQty) > SUM(e.DPOQtyBM) && SUM(e.DPOQtyBM)>0 THEN 'SUDAH BMBL'

              WHEN SUM(e.DPOQty) = SUM(e.DPOQtyBM) THEN 'SUDAH BM'

              WHEN trim(a.POAppUsr)='' THEN 'PO Masih Pending'

              WHEN trim(a.POAppDirUsr)='BLM' THEN 'PO Masih Pending' 

              WHEN SUM(e.DPOQtyBM)=0 THEN 'BELUM BM'

              ELSE ''

          END)='".$param['bm']."'");

    }

    return $q->get()->num_rows();

  } */



  function total_rows($key = NULL, $param = null) {

    $this->db->_protect_identifiers=false;

    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm, SUM(e.DPOQty) po, SUM(e.DPOQtyBM) bm")

    ->from("trpo a")

    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")

    ->join("detpo e","a.POANo=e.POANo","LEFT")

    ->join("msgud c","a.GdANo=c.GdANo","LEFT")

    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")

    ->group_by("a.POANo");



    if (isset($param['kolom']) && $param['kolom']!="") {

      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);

    }



    $detpo = false;

    if (isset($param['kode_field']) && $param['kode_field']!="") {

      if (isset($param['kode']) && $param['kode']!="") {

        $q = $q->join("msprod f","e.PdANo=f.PdANo","LEFT")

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

    if(isset($param['stapv'])){

      if($param['stapv']=='MD'){

        $q = $q->where("a.POAppUsr !=", '');

      }elseif($param['stapv']=='Store'){

        $q = $q->where("a.POAppUsrStore is not null", null,false);

      }elseif($param['stapv']=='MP'){

        $q = $q->where("a.POAppUsrMP is not null", null,false);

        $q = $q->where("a.POAppUsrMP !=", '');
        $q->order_by('a.POAppDirUsr', 'asc');

      }elseif($param['stapv']=='DIR'){

        $q = $q->where("a.POAppDirUsr !=", '');

      }

      

    }

    if (isset($param['bm']) && $param['bm']!="") {

      // if (!$detpo) {

      //   $q = $q->join("detpo e","a.POANo=e.POANo","LEFT");

      // }

     // $q = $q->having("IF((SUM(e.DPOQty) - SUM(e.DPOQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");

     $q = $q->having("(CASE

      WHEN SUM(e.DPOQty) > SUM(e.DPOQtyBM) && SUM(e.DPOQtyBM)>0 THEN 'SUDAH BMBL'

      WHEN SUM(e.DPOQty) = SUM(e.DPOQtyBM) THEN 'SUDAH BM'

      WHEN trim(a.POAppUsr)='' THEN 'PO Masih Pending'

			WHEN trim(a.POAppDirUsr)='BLM' THEN 'PO Masih Pending' 

      WHEN SUM(e.DPOQtyBM)=0 THEN 'BELUM BM'

      ELSE ''

  END)='".$param['bm']."'");

    }





    return $q->get()->num_rows();

  }



    // get data with limit and search

  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {

    $this->db->_protect_identifiers=false;

    $q = $this->db->select("a.*, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm, SUM(e.DPOQty) po, SUM(e.DPOQtyBM) bm")

    ->from("trpo a")

    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")

    ->join("detpo e","a.POANo=e.POANo","LEFT")

    ->join("msgud c","a.GdANo=c.GdANo","LEFT")

    ->join("msuserid d","a.POLsUsr=d.UsrANo","LEFT")

    ->where("a.POKonsy","Y")

    ->group_by("a.POANo")

    ->limit($limit,$start);



    if (isset($param['kolom']) && $param['kolom']!="") {

      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);

    }



    $detpo = false;

    if (isset($param['kode_field']) && $param['kode_field']!="") {

      if (isset($param['kode']) && $param['kode']!="") {

        $q = $q->join("msprod f","e.PdANo=f.PdANo","LEFT")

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

    // if(isset($param['stapv'])){

    //   if($param['stapv']=='MD'){
    //     $q = $q->where("a.POAppUsr !=", '')->where("a.POAppDirUsr",'')->where("a.POAppUsrStore",'')->where("a.POAppUsrMp is null");

    //   }elseif($param['stapv']=='Store'){
    //     $q = $q->where('a.POAppDirUsr','')->where("a.POAppUsrStore !=", '')->where('a.POAppUsrMp is null');

    //   }elseif($param['stapv']=='MP'){
    //     $q = $q->where("a.POAppDirUsr",'')->where("a.POAppUsrMP is not null", null,false)->where('a.POAppUsrMP !=','');
    //   }elseif($param['stapv']=='DIR'){
    //     $q = $q->where("a.POAppUsr !=",'')->where("a.POAppDirUsr !=", '')->where("a.POAppUsrStore !=",'')->where("a.POAppUsrMp !=",'');

    //   }

      

    // }

    if(isset($param['stapv'])){
      if($param['stapv']=='MD'){
        $q = $q->where("a.POAppUsr !=", '')
        ->where("a.POAppUsrStore is null")
        ->where("a.POAppUsrMP is null", null, true);
      }elseif($param['stapv']=='Store'){
        $q = $q->where("a.POAppUsrStore is not null", null,false)
        ->where("a.POAppUsrMP is null", null, true);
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

      // if (!$detpo) {

      //   $q = $q->join("detpo e","a.POANo=e.POANo","LEFT");

      // }

     // $q = $q->having("IF((SUM(e.DPOQty) - SUM(e.DPOQtyBM)) > 0, 'BELUM BM','SUDAH BM') = '".$param['bm']."'");

     $q = $q->having("(CASE

      WHEN SUM(e.DPOQty) > SUM(e.DPOQtyBM) && SUM(e.DPOQtyBM)>0 THEN 'SUDAH BMBL'

      WHEN SUM(e.DPOQty) = SUM(e.DPOQtyBM) THEN 'SUDAH BM'

      WHEN trim(a.POAppUsr)='' THEN 'PO Masih Pending'

			WHEN trim(a.POAppDirUsr)='BLM' THEN 'PO Masih Pending' 

      WHEN SUM(e.DPOQtyBM)=0 THEN 'BELUM BM'

      ELSE ''

  END)='".$param['bm']."'");

    }

    if(!empty($param['kolom_order'])) {

      $q->order_by($param['kolom_order'], $order);

    } else {

      $q->order_by('a.POTgl', $order);

    }

    $q->order_by('a.POANo', $order);



    return $q->get()->result();

  }



  function isexist_po_no($poID){

    $q = $this->db->where("POANo",$poID)

    ->get("trpo")

    ->num_rows();

    return ($q>0);

  }



  function get_new_poID($p = "PK", $tgl = null)

  {

    $pre = getconfig("pre");

    $pre = ($pre!=""?$pre:"yk").".".$p;

    if ($tgl==null) {

      $tgl = date('ym');

    }

    $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(POANo,6),'/','') AS signed)),1000)+1 new_id 

      FROM trpo a WHERE SUBSTR(POANo,6,4) = '$tgl' and POKonsy='Y'")->row();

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

    $q = $this->db->select("b.*, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet")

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

        'POLsUpd' => date('ymdhi'),

'POAlsnLU' => $alsn,

        'POLsUsr' => $this->session->userdata('user_id')

      );

      $this->db->update("trpo",$data, array('POANo' => $id));

      return ($l=="N"?"unlock":"lock");

    }

  }



    // update last user

  function update_user($id)

  {

    $data = array(

      'POLsUpd' => date('ymdhi'),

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



}


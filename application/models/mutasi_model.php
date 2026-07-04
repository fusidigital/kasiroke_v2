<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Mutasi_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }
    // get all
  function get_all()
  {
    $this->db->order_by('MuANo', 'DESC');
    return $this->db->get('trmutasi')->result();
  }
    // get data by id
  function get_by_id($id)
  {
    $this->db->select('a.*,b.GdKd GdKd1,b.GdANo GdANo1,b.GdNm GdNm1,c.GdKd GdKd2,c.GdANo GdANo2,c.GdNm GdNm2');
    $this->db->join('msgud b','a.GdANo1=b.GdANo','left');
    $this->db->join('msgud c','a.GdANo2=c.GdANo','left');
    $this->db->where('a.MuANo', $id);
    return $this->db->get('trmutasi a')->row();
  }
    // get total rows
  function total_rows($key = NULL,$param=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('a.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm')
    ->from('trmutasi a')
    ->join('msgud b','a.GdANo1=b.GdANo','left')
    ->join('msgud c','a.GdANo2=c.GdANo','left')
    ->join('msuserid d','a.MuLsUsr=d.UsrANo','left')
    ->where("a.MuTgl != ''");

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    
    if (isset($param['select2']) && $param['select2']!='') {
      $q = $q->where("IF(a.MuKonfTgl='' OR a.MuKonfTgl IS NULL, 'Belum','Sudah')  = '".$param['select2']."'");
    }
    if (isset($param['gd1']) && $param['gd1']!='') {
      $q = $q->where("a.GdANo1",$param['gd1']);
    }

    if (isset($param['gd2']) && $param['gd2']!='') {
      $q = $q->where("a.GdANo2",$param['gd2']);
    }

    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['input2']) && $param['input2']!="") {
        $q = $q->join("detmutasi e","a.MuANo=e.MuANo","LEFT")
        ->join("msprod f","f.PdANo=e.PdANo","LEFT")
        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
        ->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
      }
    }

    return $this->db->count_all_results();
  }
    // get data with limit and search
  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="desc") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('a.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm')
    ->from('trmutasi a')
    ->join('msgud b','a.GdANo1=b.GdANo','left')
    ->join('msgud c','a.GdANo2=c.GdANo','left')
    ->join('msuserid d','a.MuLsUsr=d.UsrANo','left')
    ->where("a.MuTgl != ''")
    ->group_by("a.MuANo")
    ->limit($limit, $start);
    
    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    if (isset($param['select2']) && $param['select2']!='') {
      $q = $q->having("IF(a.MuKonfTgl='' OR a.MuKonfTgl IS NULL, 'Belum','Sudah')  = '".$param['select2']."'");
    }
    if (isset($param['gd1']) && $param['gd1']!='') {
      $q = $q->where("a.GdANo1",$param['gd1']);
    }

    if (isset($param['gd2']) && $param['gd2']!='') {
      $q = $q->where("a.GdANo2",$param['gd2']);
    }

    if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['input2']) && $param['input2']!="") {
        $q = $q->join("detmutasi e","a.MuANo=e.MuANo","LEFT")
        ->join("msprod f","f.PdANo=e.PdANo","LEFT")
        ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
        ->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
      }
    }

    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    }
    $q->order_by($param['kolom'], $order);

    return $this->db->get()->result();
  }

  function get_produk($MuANo = '')
  {
    return $this->db->query("SELECT * FROM trmutasi d
      left join detmutasi a on a.MuANo=d.MuANo
      left JOIN msprod b ON b.PdANo=a.PdANo
      left JOIN msmerk c ON c.MrANo=b.MrANo
      WHERE a.MuANo='$MuANo'")->result();
  }

  function nourut($p = "MU") {
    $MuANo = "";
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    $user = $this->session->userdata('user_id');
    $q = $this->db->where("MuANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
    ->get('trmutasi',9);
    if ($q->num_rows()==0) {
      $MuANo = $pre.date('ymd').'/001';   
    } else {
      $q = $this->db->select("MAX(CAST(RIGHT(a.MuANo,3) AS SIGNED)) AS newid",FALSE)
      ->from('trmutasi a')
      ->where("a.MuANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
      ->get()->row();

      if ($q->newid>=999) {
        $nextd = date('d')+33;
        $ceknextid = $this->db->where("MuANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m$nextd'),'%')",'',FALSE)->get('trmutasi',9);
        if ($ceknextid->num_rows()==0) {
          $id = '001';   
        } else {
          $qnext = $this->db->select("MAX(CAST(RIGHT(a.MuANo,3) AS SIGNED)+1) AS newid",FALSE)
          ->from('trmutasi a')
          ->where("a.MuANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m$nextd'),'%')",'',FALSE)
          ->get()->row();
          $id = $qnext->newid;
        }
        $MuANo = $pre.date('ym').$nextd.'/'.str_pad($id, 3, '0', STR_PAD_LEFT);
      }else{
        $q = $this->db->select("MAX(CAST(RIGHT(a.MuANo,3) AS SIGNED)+1) AS newid",FALSE)
        ->from('trmutasi a')
        ->where("a.MuANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
        ->get()->row();
        $MuANo = $pre.date('ymd').'/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);
      }
    }
    return $MuANo;
  }

  // function nourut($p = "MU", $tgl = null)
  // {
  //   $pre = getconfig("pre");
  //   $pre = ($pre!=""?$pre:"yk").".".$p;
  //   if ($tgl==null) {
  //     $tgl = date('ym');
  //   }
  //   $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(MuANo,6),'/','') AS signed)),1000)+1 new_id 
  //     FROM trmutasi a WHERE SUBSTR(MuANo,6,4) = '$tgl'")->row();
  //   $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
  //   if (substr($new_id, 2, 3)=="000") {
  //     $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
  //   } else {
  //     $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
  //   }
  //   return $new_id;
  // }

  function isexist_ID($id){
    $q = $this->db->where("MuANo",$id)
    ->get("trmutasi")
    ->num_rows();
    return ($q>0);
  }

        // insert Nomor PO
  function insert_ID($id = null)
  {
    if ($id!=null) {
      $user = $this->session->userdata('user_id');
      $data = array('MuANo'   => $id,
        'MuLsUsr' => $user,
        'MuLsUpd' => date('ymdhi'));
      $this->db->insert('trmutasi',$data);
      return true;
    } else {
      return false;
    }
  }
    // insert data
  function insert($data)
  {
    $this->db->insert('trmutasi', $data);
  }
    // update data
  function update($id, $data)
  {
    $this->db->where('MuANo', $id);
    $this->db->update('trmutasi', $data);
  }

    // delete data
  function delete($id)
  {
    if ($id!="") {
      $this->db->where('MuANo', $id);
      $this->db->delete('detmutasi');
      $this->db->where('MuANo', $id);
      $this->db->delete('trmutasi');
    }

  }

  function update_print($id){
    $this->db->query("UPDATE trmutasi SET MuPrint=MuPrint+1 WHERE MuANo='".$id."'");
  }


}

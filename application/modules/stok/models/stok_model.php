<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Stok_model extends CI_Model
{

  public $table = 'trstok';
  public $id = 'PdANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }
    // get data by id
  function get_by_id($id)
  {
    $this->db->where($this->id, $id);
    return $this->db->get($this->table)->row();
  }

  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $kondisi = " WHERE ";
    if (isset($param['kolom']) && $param['kolom']!="") {
      $kondisi .= "(".$param['kolom']." LIKE '%".$key."%') AND ";
    }
    if (isset($param['select1']) && $param['select1']!="") {
      $kondisi .= "a.PdLock='".$param['select1']."' AND ";
    }
    if (isset($param['select2']) && $param['select2']!="") {
      $kondisi .= "a.PdKonsy='".$param['select2']."' AND ";
    }

        //akses produk onliner
    if (cek_akses('pol')==0) {
      $kondisi .= "a.PdOL='N' AND ";
    }

    $kondisi .= " TRUE ";

    $having = "";
    if ($param['ckstok']=="true") {
      $having = "HAVING total > 0";
    }

    if (cek_akses('aksgh')) {
      $where = "";
    }else{
      $where = "AND msgud.GdHide='N' ";
    }

    $gd = $this->db->query("select * from msgud")->result();
    $query = "SELECT total-booking total_real, a.* FROM (
    SELECT a.PdANo, a.PdNm, b.MrNm,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok 
    INNER JOIN msgud ON trstok.GdANo=msgud.GdANo
    WHERE trstok.PdANo=a.PdANo AND trstok.GdANo<>'0000' $where) total,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo) booking,";

    foreach ($gd as $row) {
      $query .= "(SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='$row->GdANo' AND PdANo=a.PdANo) AS $row->GdKd,";
    }

    $query .= "0 as tmp FROM msprod a
    LEFT JOIN msmerk b ON a.MrANo=b.MrANo
    $kondisi) a $having 
    ORDER BY ".$param['kolom1']."";
    
    $q = $this->db->query($query);
    return $q->num_rows();
  }








  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $kondisi = " WHERE ";
    if (isset($param['kolom']) && $param['kolom']!="") {
      $kondisi .= "(".$param['kolom']." LIKE '%".$key."%') AND ";
    }
    if (isset($param['select1']) && $param['select1']!="") {
      $kondisi .= "a.PdLock='".$param['select1']."' AND ";
    }
    if (isset($param['select2']) && $param['select2']!="") {
      $kondisi .= "a.PdKonsy='".$param['select2']."' AND ";
    }

        //akses produk onliner
    if (cek_akses('pol')==0) {
      $kondisi .= "a.PdOL='N' AND ";
    }

    $kondisi .= " TRUE ";

    $having = "";
    if ($param['ckstok']=="true") {
      $having = "HAVING total > 0";
    }

    if (cek_akses('aksgh')) {
      $where = "";
    }else{
      $where = "AND msgud.GdHide='N' ";
    }

    $gd = $this->db->query("select * from msgud")->result();
    $query = "SELECT total-booking total_real, a.* FROM (
    SELECT a.PdANo, a.PdNm, b.MrNm,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok 
    INNER JOIN msgud ON trstok.GdANo=msgud.GdANo
    WHERE trstok.PdANo=a.PdANo AND trstok.GdANo<>'0000' $where) total,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo) booking,";

    foreach ($gd as $row) {
      $query .= "(SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='$row->GdANo' AND PdANo=a.PdANo) AS $row->GdKd,";
    }

    $query .= "0 as tmp FROM msprod a
    LEFT JOIN msmerk b ON a.MrANo=b.MrANo
    $kondisi) a $having 
    ORDER BY ".$param['kolom1']." $order 
    limit $start,$limit";
    $q = $this->db->query($query);
    return $q->result_array();
  }

  function datastok($idd){
    $gd = $this->db->query("select * from msgud")->result();
    if (cek_akses('aksgh')) {
      $where = "";
    }else{
      $where = "AND msgud.GdHide='N' ";
    }
    $query = "SELECT total-booking total_real, a.* FROM (
    SELECT a.PdANo, a.PdSeri,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok 
    INNER JOIN msgud ON trstok.GdANo=msgud.GdANo WHERE trstok.PdANo=a.PdANo AND trstok.PdSeri=a.PdSeri AND trstok.GdANo<>'0000' $where) total,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo  AND PdSeri=a.PdSeri) booking,";
    foreach ($gd as $row) {
      $query .= "(SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='$row->GdANo' AND PdANo=a.PdANo  AND PdSeri=a.PdSeri) $row->GdKd, ";
    }
    $query .= " 0 as tmp  FROM trstok a
    WHERE a.PdANo='$idd'
    GROUP BY a.PdSeri) a
    ORDER by total_real DESC";

    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    $query = $this->db->query($query);
    return $query->result_array();
  }
  function stok($idd)
  {
    $this->db->select('trstok.*,msgud.GdANo,msgud.GdKd,sum(trstok.QtyUpdate)+sum(trstok.QtyAwal) as QtyUpdate');
    $this->db->from('trstok');
    $this->db->join('msgud', 'msgud.GdANo=trstok.GdANo');
    $this->db->group_by('msgud.GdANo');
    $this->db->where('PdANo', $idd); 
    return $this->db->get()->result_array();
  }
  function totalstok($idd){
    $query = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$idd'),0) AS totalstok
      FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000'");
    return $query->row();
  }
  function promo($idd){
    $query = $this->db->query("SELECT * FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000'");
    return $query->result();
  }
  function ambil_brg($idd){
    $sql="SELECT h.*,p.*,m.MrNm,j.JnsNm,k.KtgNm,s.SpNm FROM msprod p 
    LEFT JOIN msmerk m ON m.MrANo=p.MrANo
    LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
    LEFT JOIN msktgprod k ON k.KtgANo=j.KtgANo
    LEFT JOIN mssupp s ON s.SpANo=p.SpANo
    LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
    where p.PdANo='$idd'";
    $query = $this->db->query($sql);
    return $query->row();
  }
    // get total rows

    // insert data
  function insert($data){
    $this->db->insert($this->table, $data);
  }

    // update data
  function update($id, $data){
    $this->db->where($this->id, $id);
    $this->db->update($this->table, $data);
  }

    // delete data
  function delete($id){
    $this->db->where($this->id, $id);
    $this->db->delete($this->table);
  }

  function count_allstok_store($q = '', $param = NULL)
  {
    $kondisi = "";
    if ($param!=NULL) {
      if (isset($param['status']) && $param['status']!="") {
        $kondisi = "AND IF(a.PdMinStk>=(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo AND e.gdano='yk06'),0)),'LIMIT','CUKUP') = '".$param['status']."'";
      }
    }
    return $this->db->query("SELECT a.PdANo
      FROM msprod a
      LEFT JOIN msmerk b ON a.MrANo=b.MrANo
      LEFT JOIN msjnsprod f ON a.JnsANo=f.JnsANo
      WHERE a.PdLock!='Y' $kondisi
      AND (a.PdANo LIKE '%$q%' 
      OR a.PdNm LIKE '%$q%'
      OR a.PdSat LIKE '%$q%'
      OR b.MrNm LIKE '%$q%'
      OR f.JnsNm like '%$q%')")->num_rows();
  }

  function count_allstok_harga($q = '', $param = NULL)
  {
    $kondisi = "";
    if ($param!=NULL) {
      if (isset($param['status']) && $param['status']!="") {
        $kondisi = "AND IF(a.PdMinStk>=(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo),0)),'LIMIT','CUKUP') = '".$param['status']."'";
      }
    }
    return $this->db->query("SELECT a.PdANo
      FROM msprod a
      LEFT JOIN msmerk b ON a.MrANo=b.MrANo
      LEFT JOIN msjnsprod f ON a.JnsANo=f.JnsANo
      WHERE a.PdLock!='Y' $kondisi
      AND (a.PdANo LIKE '%$q%' 
      OR a.PdNm LIKE '%$q%'
      OR a.PdSat LIKE '%$q%'
      OR b.MrNm LIKE '%$q%'
      OR f.JnsNm like '%$q%')")->num_rows();
  }


  function limit_allstok_store($limit, $start = 0, $q = '', $param = NULL){
    $kondisi = "";
    if ($param!=NULL) {
      if (isset($param['status']) && $param['status']!="") {
        $kondisi = "AND IF(a.PdMinStk>=(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo AND e.gdano='yk06'),0)),'LIMIT','CUKUP') = '".$param['status']."'";
      }
    }
    return $this->db->query("SELECT a.PdANo, a.PdNm, a.PdSat, b.MrNm, a.PdMinStk,a.PdKw, a.PdIsi, a.PdUkrn, f.JnsANo, f.JnsNm,
      IFNULL((SELECT SUM(c.QtyAwal+c.qtyupdate) FROM trstok c WHERE c.pdano=a.PdANo AND c.gdano='yk06'),0) G131,
      IFNULL((SELECT SUM(d.QtyAwal+d.qtyupdate) FROM trstok d WHERE d.pdano=a.PdANo AND d.gdano='0000'),0) booking,
      IF(a.PdMinStk>=(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo AND e.gdano='yk06'),0)),'LIMIT','CUKUP') AS status
      FROM msprod a
      LEFT JOIN msmerk b ON a.MrANo=b.MrANo
      LEFT JOIN msjnsprod f ON a.JnsANo=f.JnsANo
      WHERE a.PdLock!='Y' $kondisi
      AND (a.PdANo LIKE '%$q%' 
      OR a.PdNm LIKE '%$q%'
      OR a.PdSat LIKE '%$q%'
      OR b.MrNm LIKE '%$q%'
      OR f.JnsNm like '%$q%')
      LIMIT $start, $limit")->result();
  }

  function limit_allstok_harga($limit, $start = 0, $q = '', $param = NULL){
    $kondisi = "";
    if ($param!=NULL) {
      if (isset($param['status']) && $param['status']!="") {
        $kondisi = "AND IF(0>=(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo),0)),'0','1') = '".$param['status']."'";
      }
    }
    return $this->db->query("SELECT a.PdANo, a.PdNm, a.PdSat, b.MrNm, a.PdMinStk,a.PdKw, a.PdIsi, a.PdUkrn, f.JnsANo, f.JnsNm, c.PdHrgJKNet harga, c.PdHrgJKMinNet harga_min,
      IFNULL((SELECT SUM(c.QtyAwal+c.qtyupdate) FROM trstok c WHERE c.pdano=a.PdANo),0) total,
      IFNULL((SELECT SUM(d.QtyAwal+d.qtyupdate) FROM trstok d WHERE d.pdano=a.PdANo AND d.gdano='0000'),0) booking,
      IF(a.PdMinStk>=(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo),0)),'LIMIT','CUKUP') AS status
      FROM msprod a
      LEFT JOIN msmerk b ON a.MrANo=b.MrANo
      LEFT JOIN msjnsprod f ON a.JnsANo=f.JnsANo
      LEFT JOIN mspdhrg c ON c.PdANo=a.PdANo
      WHERE a.PdLock!='Y' $kondisi
      AND (a.PdANo LIKE '%$q%' 
      OR a.PdNm LIKE '%$q%'
      OR a.PdSat LIKE '%$q%'
      OR b.MrNm LIKE '%$q%'
      OR f.JnsNm like '%$q%')
      ORDER BY a.PdLsUpd DESC
      LIMIT $start, $limit")->result();
  }

  function stok_opname($p) {
    // var_dump($p);die;
    $kond = 'WHERE true ';
    if(isset($p['lock']) && !empty($p['lock'])) {
      $kond .= "AND a.PdLock='".$p['lock']."'";
    }
    if(isset($p['konsy']) && !empty($p['konsy'])) {
      $kond .= "AND a.PdKonsy='".$p['konsy']."'";
    }
    if(isset($p['keywor']) && !empty($p['keywor'])) {
      $kond .= "AND ".$p['src_by']."='".$p['keywor']."'";
    }

    $desc = $p['desc']=='true' ? 'DESC' : 'ASC';
    $q = $this->db->query("SELECT total - booking total_real, a.*,
      '' fisik_a, '' fisik_b, '' fisik_c, '' user_a, '' user_b, '' user_c
      FROM
      (SELECT a.PdANo, a.PdNm, MrNm,
      (SELECT IFNULL(SUM(QtyAwal + QtyUpdate), 0) 
      FROM trstok 
      INNER JOIN msgud ON trstok.GdANo = msgud.GdANo 
      WHERE trstok.PdANo = a.PdANo 
      AND msgud.GdKd = '".$p['GdKd']."') total,
      (SELECT IFNULL(SUM(QtyAwal + QtyUpdate), 0) 
      FROM trstok 
      WHERE GdANo = '0000' AND PdANo = a.PdANo) booking
      FROM msprod a 
      LEFT JOIN msmerk b ON a.MrANo = b.MrANo
      $kond
      ) a 
      HAVING total > 0 
      ORDER BY ".$p['ord_by']." ".$desc);
    $d = $q->result();

    foreach ($d as $k => $v) {
      $fisik = $v->total_real;
      for ($i=1; $i < 4; $i++) {
        $a = $this->db->query("
          SELECT SUM(QtyFisik) fisik, c.UsrNm FROM trstokopn a
          INNER JOIN msgud b ON a.GdANo=b.GdANo 
          LEFT JOIN msuserid c ON a.UsrANo=c.UsrANo
          WHERE a.PdANo = '".$v->PdANo."'
          AND b.GdKd = '".$p['GdKd']."'
          AND a.`Shift`='".$i."'");
        $b = $a->result();

        // var_dump($b);
        if(!is_null($b[0]->fisik)) {
          switch ($i) {
            case 1:
            $v->fisik_a = $b[0]->fisik;
            $v->user_a = $b[0]->UsrNm;
            $fisik = $b[0]->fisik;
            break;
            
            case 2:
            $v->fisik_b = $b[0]->fisik;
            $v->user_b = $b[0]->UsrNm;
            $fisik = $b[0]->fisik;
            break;
            
            case 3:
            $v->fisik_c = $b[0]->fisik;
            $v->user_c = $b[0]->UsrNm;
            $fisik = $b[0]->fisik;
            break;
          }
        }
      }
      // die;
      $dif = $fisik-$v->total_real;
      $v->selisih = $dif>=1 ? '+'.$dif : $dif;
    }

    // foreach ($d as $k => $v) {
    //   $a = $this->db->query("
    //     SELECT SUM(QtyFisik) fisik, c.`UsrNm`
    //     FROM trstokopn a
    //     INNER JOIN msgud b ON a.GdANo=b.GdANo 
    //     LEFT JOIN msuserid c ON a.`UsrANo`=c.`UsrANo`
    //     WHERE a.PdANo = '".$v->PdANo."'
    //     AND b.GdKd = '".$p['GdKd']."'
    //     GROUP BY a.UsrANo ORDER BY a.Waktu DESC LIMIT 3");
    //   $b = array_reverse($a->result());

    //   $fisik = $v->total_real;
    //   $v->fisik_a = $v->fisik_b = $v->fisik_c = 
    //   $v->user_a = $v->user_b = $v->user_c = '-';
    //   if(isset($b[0])) {
    //     $v->fisik_a = $b[0]->fisik;
    //     $v->user_a = $b[0]->UsrNm;
    //     $fisik = $b[0]->fisik;
    //   }
    //   if(isset($b[1])) {
    //     $v->fisik_b = $b[1]->fisik;
    //     $v->user_b = $b[1]->UsrNm;
    //     $fisik = $b[1]->fisik;
    //   }
    //   if(isset($b[2])) {
    //     $v->fisik_c = $b[2]->fisik;
    //     $v->user_c = $b[2]->UsrNm;
    //     $fisik = $b[2]->fisik;
    //   }

    //   $dif = $fisik-$v->total_real;
    //   $v->selisih = $dif>=1 ? '+'.$dif : $dif;
    // }

    return $d;
  }
}

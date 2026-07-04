<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Produk_grade_model extends CI_Model
{
  public $table = 'trstok';
  public $id = 'PdANo';
  public $order = 'DESC';
  function __construct()
  {
    parent::__construct();
  }
  function count_allstok_store($q = '', $param = NULL)
  {
    $having = "";

    if ($param!=NULL) {
      if (isset($param['status']) && $param['status']!="") {
        $having = "having category='".$param['status']."'";
      }

      $kondisi = " AND ";
      if(isset($param['input3']) && $param['input3']!="") {
        $kondisi .= "(p.PdNm like '%".$param['input3']."%' or p.PdANo like '%".$param['input3']."%') and ";
      }

      if(isset($param['kode']) && $param['kode']!="") {
        $kondisi .= "(m.MrANo like '%".$param['kode']."%' or m.MrNm like '%".$param['kode']."%') and ";
      }
      $kondisi .= " TRUE ";
    }
    return $this->db->query("SELECT 
      CONCAT('20',left(s.PdHrgLsUpd,6)) tgl,
      p.PdNm,
      p.PdANo,
      m.MrNm,
      m.MrANo,
      m.MrBnsRp,
      h.PdHrgJKNet AS hjk,
      h.PdHrgBeliNet AS hpp,
      (h.PdHrgJKNet - h.PdHrgBeliNet) AS margin_rp,
      ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 2) AS margin_percent,
      20 AS target_margin_percent,
      ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 2) / 20) * 100, 2) AS percent_of_target_margin,
      CASE 
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) < 0 THEN 'Silver'
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) BETWEEN 0 AND 65 THEN 'Silver'
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) BETWEEN 66 AND 90 THEN 'Gold'
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) > 90 THEN 'Platinum'
      END AS category
      FROM msprod p
      INNER JOIN mspdhrg h ON p.PdANo = h.PdANo
      LEFT JOIN mshispdhrg s ON s.PdANo = p.PdANo
      INNER JOIN msjnsprod jn ON jn.JnsAno = p.JnsAno
      INNER JOIN msktgprod k ON k.KtgANo = jn.KtgANo
      INNER JOIN msmerk m ON m.MrANo = p.MrANo
      WHERE p.PdLock='N'
      $kondisi
      $having")->num_rows();
  }

  function limit_allstok_store($limit, $start = 0, $q = '', $param = NULL){
    $having = [];

    if ($param!=NULL) {

      if (isset($param['status']) && $param['status']!="") {
        $having[] = "category = '".$param['status']."'";
      }

      if ($param['kirim'] == 'positif') {
        $having[] = "stok > 1";
      } elseif ($param['kirim'] == 'negatif') {
        $having[] = "stok <= 1";
      }

      $havingSql = '';
      if (count($having) > 0) {
        $havingSql = 'HAVING ' . implode(' AND ', $having);
      }


      $kondisi = " AND ";
      if(isset($param['input3']) && $param['input3']!="") {
        $kondisi .= "(p.PdNm like '%".$param['input3']."%' or p.PdANo like '%".$param['input3']."%') and ";
      }

      if(isset($param['kode']) && $param['kode']!="") {
        $kondisi .= "(m.MrANo like '%".$param['kode']."%' or m.MrNm like '%".$param['kode']."%') and ";
      }
      if(isset($param['sales']) && $param['sales']!="") {
        $kondisi .= "(k.KtgANo like '%".$param['sales']."%' or k.KtgNm like '%".$param['sales']."%') and ";
      }
      $kondisi .= " TRUE ";
    }

    return $this->db->query("SELECT 
      (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE PdANo=p.PdANo) -
      (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=p.PdANo) stok,
      CONCAT('20',left(s.PdHrgLsUpd,6)) tgl,
      p.PdNm,
      p.PdANo,
      m.MrNm,
      m.MrANo,
      k.Bonus,
      k.KtgNm,
      m.MrBnsRp,
      h.PdHrgJKNet AS hjk,
      h.PdHrgBeliNet AS hpp,
      (h.PdHrgJKNet - h.PdHrgBeliNet) AS margin_rp,
      ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) AS margin_percent,
      COALESCE(k.Bonus, 1) AS target_margin_percent,
      ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) AS percent_of_target_margin,
      CASE 
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) < 0 THEN 'Silver'
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) BETWEEN 0 AND 65 THEN 'Silver'
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) BETWEEN 66 AND 90 THEN 'Gold'
      WHEN ROUND((ROUND(((h.PdHrgJKNet - h.PdHrgBeliNet) / h.PdHrgJKNet) * 100, 0) / COALESCE(k.Bonus, 1)) * 100, 0) > 90 THEN 'Platinum'
      END AS category
      FROM msprod p
      INNER JOIN mspdhrg h ON p.PdANo = h.PdANo
      LEFT JOIN mshispdhrg s ON s.PdANo = p.PdANo
      INNER JOIN msjnsprod jn ON jn.JnsAno = p.JnsAno
      INNER JOIN msktgprod k ON k.KtgANo = jn.KtgANo
      INNER JOIN msmerk m ON m.MrANo = p.MrANo
      WHERE p.PdLock='N'
      $kondisi
      $havingSql
      order by p.PdANo desc
      limit $start, $limit ")->result();
  }
}
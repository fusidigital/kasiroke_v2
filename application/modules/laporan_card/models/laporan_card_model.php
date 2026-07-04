<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Laporan_card_model extends CI_Model
{
  public $table = 'trbmrefpo';
  public $id = 'BMANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }
  //laporan kas keluar
  function getmerk()
  {
    $q = $this->db->select("*")
      ->from("msmerk")
      ->get();
    return $q->result();
  }
  function lap_jurnal_kk($no = null)
  {
    $q = $this->db->select("*")
      ->from("detjuman d")
      ->join('msaccper a', 'a.AcPKd=d.AcPKd')
      ->where("d.JmANo", $no)
      ->order_by("d.DJmSeq", "asc")
      ->get();
    return $q->result();
  }
  function sum_kk($no = null)
  {
    $q = $this->db->query("SELECT SUM(d.DJmSaldoD) AS d,SUM(d.DJmSaldoK) AS k FROM detjuman d 
      where d.JmANo='$no' group by d.JmANo");
    return $q->row();
  }

  function group_bayar_sopos()
  {
    // $cekuser=$this->input->get("cekuser");
    // $user=$this->input->get("user");
    $ceksales = $this->input->get("ceksales");
    $sales = $this->input->get("saano");
    $cekcust = $this->input->get("cekcust");
    $csano = $this->input->get("csano");
    $this->db->_protect_identifiers = false;
    $q = $this->db->select("b.*,s.SOTipe,t.TBKd,t.TBKet")
      ->from('byrso b')
      ->join('mstpbyr t', 'b.TBANo=t.TBANo')
      ->join('trso s', 'LEFT(b.BSOANo,15)=s.SOANo', 'inner', false)
      ->group_by("b.TBANo")
      ->order_by("b.TBANo")
      ->where("b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' 
      AND '" . tgl_convert($this->input->get("tgl2")) . "'");
    if ($ceksales == "false") {
      $q = $q->where("s.SOSales", $sales);
    }
    if ($cekcust == "false") {
      $q = $q->where("s.CsANo", $csano);
    }
    return $q->get()->result();
  }

  function data_bayar_sopos($no = null)
  {
    $ceksales = $this->input->get("ceksales");
    $sales = $this->input->get("saano");
    $cekcust = $this->input->get("cekcust");
    $csano = $this->input->get("csano");
    $kondisi = "";
    if ($ceksales == "false") {
      $kondisi .= " AND s.SOSales='" . $sales . "'";
    }
    if ($cekcust == "false") {
      $kondisi .= " AND s.CsANo='" . $csano . "'";
    }
    $q = $this->db->query("SELECT b.*,t.TBKd,s.SOSales,s.SOTipe
      FROM byrso b LEFT JOIN trso s ON SUBSTR(b.BSOANo,1,15)=s.SOANo
      LEFT JOIN mstpbyr t ON b.TBANo=t.TBANo 
      where  b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
      AND '" . tgl_convert($this->input->get("tgl2")) . "' AND t.TBANo='$no' " . $kondisi);
    return $q->result();
  }

  function sum_bayar_sopos($tb = null)
  {
    $ceksales = $this->input->get("ceksales");
    $sales = $this->input->get("saano");
    $cekcust = $this->input->get("cekcust");
    $csano = $this->input->get("csano");
    $kondisi = "";
    if ($ceksales == "false") {
      $kondisi .= " AND s.SOSales='" . $sales . "'";
    }
    if ($cekcust == "false") {
      $kondisi .= " AND s.CsANo='" . $csano . "' ";
    }
    if ($kondisi == "0") {
      $kondisi = "";
    }
    $q = $this->db->query("SELECT SUM(b.BSORp) jml,SUM(b.BSOKbl) kembali,SUM(b.BSOBiaya) biaya,sum(b.BSORp-b.BSOKbl) as net
      FROM byrso b inner JOIN trso s ON SUBSTR(b.BSOANo,1,15)=s.SOANo
      where b.TBANo='$tb' AND b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
      AND '" . tgl_convert($this->input->get("tgl2")) . "' " . $kondisi);
    return $q->row();
  }

  function sum_bayar_all_sopos()
  {
    $ceksales = $this->input->get("ceksales");
    $sales = $this->input->get("saano");
    $cekcust = $this->input->get("cekcust");
    $csano = $this->input->get("csano");
    $kondisi = "";
    if ($ceksales == "false") {
      $kondisi .= " AND s.SOSales='" . $sales . "'";
    }
    if ($cekcust == "false") {
      $kondisi .= " AND s.CsANo='" . $csano . "' ";
    }
    if ($kondisi == "0") {
      $kondisi = "";
    }
    $q = $this->db->query("SELECT SUM(b.BSORp) as jml,SUM(b.BSOKbl) as kembali,SUM(b.BSOBiaya) as biaya,sum(b.BSORp-b.BSOKbl) as net
      FROM byrso b inner JOIN trso s ON SUBSTR(b.BSOANo,1,15)=s.SOANo
      where  b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
      AND '" . tgl_convert($this->input->get("tgl2")) . "' " . $kondisi);
    return $q->row();
  }

  function group_bayar()
  {
    $cekuser = $this->input->get("cekuser");
    $user = $this->input->get("user");
    $ceksales = $this->input->get("ceksales");
    $sales = $this->input->get("saano");
    $this->db->_protect_identifiers = false;
    $q = $this->db->select("b.*,s.SOTipe,t.TBKd,t.TBKet")
      ->from('byrso b')
      ->join('mstpbyr t', 'b.TBANo=t.TBANo')
      ->join('trso s', 'LEFT(b.BSOANo,15)=s.SOANo', 'inner', false)
      ->order_by("b.TBANo")
      ->order_by("b.BSOTgl")
      ->order_by("b.BSOANo")
      ->where("b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' 
      AND '" . tgl_convert($this->input->get("tgl2")) . "'");
    if ($cekuser == "false") {
      $q = $q->where("b.BSOLsUsr", $user);
    }
    if ($ceksales == "false") {
      $q = $q->where("s.SOSales", $sales);
    }
    return $q->get()->result();
  }

  //data_status_pembayaranso_customer
  function status_pembayaranso_customer()
  {
    $q = $this->db->query("SELECT c.CsANo,c.CsNm,t.SOANo FROM mscust c 
    LEFT JOIN trso t ON t.CsANo=c.CsANo
    WHERE t.SOTgl 
    BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' 
    AND '" . tgl_convert($this->input->get("tgl2")) . "'
    GROUP BY c.CsANo");
    return $q->result();
  }

  function data_status_pembayaranso_customer($no = null)
  {
    $user = $this->input->post("user");
    $q = $this->db->select("t.*,d.*")
      ->from('trso t')
      ->join('detso d', 't.SOANo=d.SOANo')
      ->where("t.CsANo", $no);
    return $q->get()->result();
  }
  //data_status_pembayaranso_customer

  function data_bayar($no = null)
  {
    $q = $this->db->query("SELECT b.*,t.TBKd,s.SOSales,s.SOTipe
    FROM byrso b LEFT JOIN trso s ON SUBSTR(b.BSOANo,1,15)=s.SOANo
    LEFT JOIN mstpbyr t ON b.TBANo=t.TBANo 
    where  b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
    AND '" . tgl_convert($this->input->get("tgl2")) . "' and t.TBANo='$no'");
    return $q->result();
  }

  function sum_bayar_all()
  {
    $q = $this->db->query("SELECT SUM(b.BSORp) as jml,SUM(b.BSOKbl) as kembali,SUM(b.BSOBiaya) as biaya,sum(b.BSORp-b.BSOKbl) as net
    FROM byrso b
    where  b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
    AND '" . tgl_convert($this->input->get("tgl2")) . "'");
    return $q->row();
  }

  function sum_bayar($tb = null)
  {
    $q = $this->db->query("SELECT SUM(b.BSORp) jml,SUM(b.BSOKbl) kembali,SUM(b.BSOBiaya) biaya,sum(b.BSORp-b.BSOKbl) as net
    FROM byrso b
    where b.TBANo='$tb' AND b.BSOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
    AND '" . tgl_convert($this->input->get("tgl2")) . "'");
    return $q->row();
  }

  function lap_jurnal_kk_group()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("user");
    $q = $this->db->select("*")
      ->from('trjuman t')
      ->join('detjuman a', 'a.JmANo=t.JmANo', 'inner')
      ->where("t.JmTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' 
    AND '" . tgl_convert($this->input->get("tgl2")) . "'")
      ->where("t.JmJns", 'KK')
      ->group_by("t.JmANo")
      ->order_by("t.JmTgl", "asc")
      ->order_by("t.JmANo", "asc");
    if ($cek != "true") {
      $q = $q->where("JmLsUsr", $user);
    }
    return $q->get()->result();
  }
  //laporan kas masuk
  function lap_jurnal_km($no = null)
  {
    $q = $this->db->select("*")
      ->from("detjuman d")
      ->join('msaccper a', 'a.AcPKd=d.AcPKd')
      ->where("d.JmANo", $no)
      ->order_by("d.DJmSeq", "asc");
    return $q->get()->result();
  }
  function sum_all()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("user");
    $kondisi = "";
    if ($cek == "false") {
      $kondisi = " AND JmLsUsr = '" . $user . "'";
    }

    $q = $this->db->query("SELECT SUM(d.DJmSaldoD) AS d,SUM(d.DJmSaldoK) AS k FROM detjuman d 
    left join trjuman t on t.JmANo=d.JmANo
    where t.JmTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
    AND '" . tgl_convert($this->input->get("tgl2")) . "' and t.JmJns='KK' " . $kondisi);
    return $q->row();
  }
  function sum_allKm()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("user");
    $kondisi = "";
    if ($cek == "false") {
      $kondisi = " AND t.JmLsUsr = '" . $user . "'";
    }

    $q = $this->db->query("SELECT SUM(d.DJmSaldoD) AS d,SUM(d.DJmSaldoK) AS k FROM detjuman d 
    left join trjuman t on t.JmANo=d.JmANo
    where t.JmTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "'
    AND '" . tgl_convert($this->input->get("tgl2")) . "' and t.JmJns='KM' " . $kondisi);
    return $q->row();
  }
  function lap_jurnal_km_group()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("user");
    $q = $this->db->select("*")
      ->from('trjuman t')
      ->join('detjuman a', 'a.JmANo=t.JmANo', 'inner')
      ->where("t.JmTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' 
    AND '" . tgl_convert($this->input->get("tgl2")) . "'")
      ->where("t.JmJns", 'KM')
      ->group_by("t.JmANo")
      ->order_by("t.JmANo", "asc");
    if ($cek != "true") {
      $q = $q->where("t.JmLsUsr", $user);
    }
    return $q->get()->result();
  }

  // get all
  function get_all()
  {
    $this->db->order_by($this->id, $this->order);
    return $this->db->get($this->table)->result();
  }

  // get data by id
  function get_by_id($id)
  {
    $this->db->where($this->id, $id);
    return $this->db->get($this->table)->row();
  }

  // get total rows
  function total_rows($q = NULL)
  {
    $this->db->like('BMANo', $q);
    $this->db->or_like('BMTgl', $q);
    $this->db->or_like('BMKet', $q);
    $this->db->or_like('GdANo', $q);
    $this->db->or_like('BMSJSupp', $q);
    $this->db->or_like('BMCekInt', $q);
    $this->db->or_like('BMPrint', $q);
    $this->db->or_like('BMLsUpd', $q);
    $this->db->or_like('BMLsUsr', $q);
    $this->db->from($this->table);
    return $this->db->count_all_results();
  }

  // get data with limit and search
  function get_limit_data($limit, $start = 0, $q = NULL)
  {
    $this->db->order_by($this->id, $this->order);
    $this->db->like('BMANo', $q);
    $this->db->or_like('BMTgl', $q);
    $this->db->or_like('BMKet', $q);
    $this->db->or_like('GdANo', $q);
    $this->db->or_like('BMSJSupp', $q);
    $this->db->or_like('BMCekInt', $q);
    $this->db->or_like('BMPrint', $q);
    $this->db->or_like('BMLsUpd', $q);
    $this->db->or_like('BMLsUsr', $q);
    $this->db->limit($limit, $start);
    return $this->db->get($this->table)->result();
  }

  // insert data
  function insert($data)
  {
    $this->db->insert($this->table, $data);
  }

  // update data
  function update($id, $data)
  {
    $this->db->where($this->id, $id);
    $this->db->update($this->table, $data);
  }

  // delete data
  function delete($id)
  {
    $this->db->where($this->id, $id);
    $this->db->delete($this->table);
  }

  function get_neraca($kd = 'D', $thn_bln)
  //D=ACTIVA K=PASIVA
  {
    return
      $this->db->query("SELECT c.AcGKd,b.AcSKd, b.AcSLock, c.AcGNm, b.AcSNm,c.AcGDK, SUM(a.saldoD) d, SUM(a.saldoK) k,round(SUM(IFNULL(a.saldoD,0))-SUM(IFNULL(a.saldoK,0)),2) total 
    from posaccper a
    LEFT JOIN posaccsub b on left(a.AcPKd,5)=b.AcSKd AND b.periode='" . $thn_bln . "'
    LEFT JOIN posaccgrp c on LEFT(b.AcSKd,2)=c.AcGKd AND c.periode='" . $thn_bln . "'
    WHERE c.AcGDK='" . $kd . "'
    AND c.AcGNL='N'
    AND a.periode<=" . $thn_bln . "
    GROUP BY b.AcSKd
    ORDER BY c.AcGKd ASC, b.AcSKd ASC")->result();

    // SELECT a.AcGKd, a.AcGNm, b.AcSNm,a.AcGDK, (SUM(D)) d, (SUM(K)) k, (SUM(IFNULL(D,0)))-(SUM(IFNULL(K,0))) total FROM msaccgrp a 
    // LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
    // LEFT JOIN
    // (SELECT b.AcSKd, a.AcGNm, b.AcSNm, (SUM(c.DJmSaldoD)) D, (SUM(c.DJmSaldoK)) K FROM msaccgrp a
    // LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
    // LEFT JOIN detjuman c ON b.AcSKd=LEFT(c.AcPKd,5)
    // LEFT JOIN trjuman d ON d.JmANo=c.JmANo
    // WHERE a.AcGDK='".$kd."' AND a.AcGNL='N'
    // AND LEFT(d.JmTgl,6)<=".$thn_bln."
    // GROUP BY b.AcSKd
    // UNION ALL
    // SELECT b.AcSKd, a.AcGNm, b.AcSNm, (SUM(c.DJoSaldoD)) D, (SUM(c.DJoSaldoK)) K FROM msaccgrp a
    // LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
    // LEFT JOIN detjuoto c ON b.AcSKd=LEFT(c.AcPKd,5)
    // LEFT JOIN trjuoto d ON d.JoANo=c.JoANo
    // WHERE a.AcGDK='".$kd."' AND a.AcGNL='N' 
    // AND LEFT(d.JoTgl,6)<=".$thn_bln."
    // GROUP BY b.AcSKd) c ON b.AcSKd=c.AcSKd

    // WHERE a.AcGDK='".$kd."' AND a.AcGNL='N'
    // GROUP BY b.AcSKd
    // ORDER BY a.AcGKd ASC, b.AcSKd ASC
  }

  function get_limit_tpbayar($limit, $start = 0, $q = NULL, $lock = "")
  {
    $this->db->order_by("TBANo", "DESC");
    $this->db->where("(TBANo like '%$q%' OR TBKet like '%$q%' OR TBKd like '%$q%')", null, false);
    $this->db->limit($limit, $start);
    if ($lock != '') {
      $this->db->where('TBLock', $lock);
    }
    return $this->db->get("mstpbyr")->result();
  }

  function data_team_gudang()
  {
    $this->db->select('distinct status_group_gudang as team ');
    $this->db->where('status_group_gudang !=', '');
    $this->db->order_by('status_group_gudang asc');
    return $this->db->get("detsq")->result_array();
  }

  function data_gudang()
  {
    $this->db->select('GdKd,GdNm');
    $this->db->where(array('GdLock' => 'N', 'GdHide' => 'N'));
    $this->db->order_by('GdKd asc');
    return $this->db->get("msgud")->result_array();
  }
}

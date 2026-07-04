<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Piutangkaryawan_model extends CI_Model{

  public $id = 'JoANo';
  var $column_order = array(null, 'JoANo','JoKet','tgl_tempo'); //set column field database for datatable orderable
  var $column_search = array('JoANo','JoKet','JoTgl'); //set column field database for datatable searchable 
  var $order = array('JoTgl' => 'asc');
 
  function __construct(){
    parent::__construct();
  }

  private function _get_datatables_query($stBulan,$stTahun){
    $q="
      SELECT tanggal,keterangan,AcPNm,rekening,sum(kredit) as kredit,sum(debet) as debet FROM (
        SELECT e.AcGKd,b.JoANo,b.JoTgl as tanggal,b.JoKet as keterangan,a.AcPKd as rekening,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJoSaldoD as debet, a.DJoSaldoK as kredit FROM detjuoto a
        LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
        LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
        LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
        LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
        WHERE f.StKr='1' and b.JoTgl like '".$stTahun."".$stBulan."%'
      UNION ALL
        SELECT e.AcGKd,b.JmVouc,b.JmTgl as tanggal,a.DJmKet as keterangan,a.AcPKd as rekening,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJmSaldoD as debet, a.DJmSaldoK as kredit FROM detjuman a
        LEFT JOIN trjuman b ON a.JmANo=b.JmANo
        LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
        LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
        LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
        WHERE f.StKr='1' and b.JmTgl like '".$stTahun."".$stBulan."%'
        ) a group by rekening
        ORDER BY AcPNm,tanggal asc";
    $dtPiutang=$this->db->query($q)->result();
    // saldo awal
    $que_saldo = "
      SELECT * FROM (
        SELECT a.AcPKd as rekening,f.AcPNm, sum(a.DJoSaldoD)-sum(a.DJoSaldoK) as saldo FROM detjuoto a
        LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
        LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
        LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
        LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
        WHERE f.StKr='1' and b.JoTgl<='".$stTahun."".$stBulan."31' group by rekening
      UNION ALL
        SELECT a.AcPKd as rekening,f.AcPNm, sum(a.DJmSaldoD)-sum(a.DJmSaldoK) as saldo FROM detjuman a
        LEFT JOIN trjuman b ON a.JmANo=b.JmANo
        LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
        LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
        LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
        WHERE f.StKr='1' and b.JmTgl<='".$stTahun."".$stBulan."31' group by rekening
        ) a";
    $dtSaldo=$this->db->query($que_saldo)->result();
    //echo $this->db->last_query();
    $saldoRekening=array();
    foreach ($dtSaldo as $keySaldo => $valSaldo) {
      $saldoRekening[$valSaldo->rekening] = $valSaldo->saldo;
    }
 //   print_r($saldoRekening);die();
    foreach ($dtPiutang as $key => $valdtPerbulan) {
      if(isset($saldoRekening[$valdtPerbulan->rekening])){
        $dtPiutang[$key]->saldo=$saldoRekening[$valdtPerbulan->rekening];
      }else{
        $dtPiutang[$key]->saldo=0;
      }
      
    }
    //print_r($dtPiutang);die();
    return $dtPiutang;

  }

  function get_datatables($stBulan,$stTahun)
    {
        $data= $this->_get_datatables_query($stBulan,$stTahun);
        // if($_POST['length'] != -1)
        // $this->db->limit($_POST['length'], $_POST['start']);
       // $query = $this->db->get();
        return $data;
    }

    function count_filtered($stBulan,$stTahun)
    {
        $query = $this->_get_datatables_query($stBulan,$stTahun);
        return count($query);
    }
 
    public function count_all($stBulan,$stTahun)
    {
        $query = $this->_get_datatables_query($stBulan,$stTahun);
        return count($query);
    }

  function get_by_id($id) {
        $m = $this->db->select('a.*, b.SpNm, b.SpTOP, c.TTNM tta, d.TTNM ttb, e.TTNM ttc, f.TTNM ttd')
        ->where('a.NFANo', $id)
        ->join('mssupp b', 'a.SpANo=b.SpANo', 'left')
        ->join('msnftt c', 'a.NFTTA=c.TTANo', 'left')
        ->join('msnftt d', 'a.NFTTB=d.TTANo', 'left')
        ->join('msnftt e', 'a.NFTTC=e.TTANo', 'left')
        ->join('msnftt f', 'a.NFTTD=f.TTANo', 'left')
        ->get('trnf a')->result();

        if(sizeof($m)>0) {
            $m   = $m[0];
            $m->det = $this->db->where('NFANo', $id)->where('DNFCek', 1)
            ->order_by('DNFSeq', 'asc')->get('detnf')->result();
            return $m;
        } else {
            return false;
        }
    }
    
    function total_rows($key=NULL, $param=NULL) {
        $q = $this->db->select('*')->from('trnf o');
        if(isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if(isset($param['select2']) && $param['select2']!="") {
            $q = $q->where("o.NFVia", $param['select2']);
        }

        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start=0, $key=NULL, $param=NULL, $order="DESC") {
        $que = "SELECT * FROM (SELECT e.AcGKd,b.JoANo,b.JoTgl,b.JoKet,a.AcPKd,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJoSaldoD, a.DJoSaldoK FROM detjuoto a
                  LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
                  LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
                  LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
                  LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
                  WHERE b.JoTgl BETWEEN $tgl1 AND $tgl2
                  $filter
                  UNION ALL
                  SELECT e.AcGKd,b.JmVouc,b.JmTgl,a.DJmKet,a.AcPKd,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJmSaldoD, a.DJmSaldoK FROM detjuman a
                  LEFT JOIN trjuman b ON a.JmANo=b.JmANo
                  LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
                  LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
                  LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
                  WHERE b.JmTgl BETWEEN $tgl1 AND $tgl2
                  $filter
                  ) a
                  ORDER BY AcGKd asc, AcSKd asc, AcPKd asc, JoTgl asc, JoANo asc";
                
                  $data = $this->db->query($que)->result();


        return $this->db->get()->result();
    }
  
}

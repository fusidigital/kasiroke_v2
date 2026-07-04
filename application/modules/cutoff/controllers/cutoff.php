<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Cutoff extends MX_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model(array('cutoff_model','Log_model'));
		$this->load->library('form_validation');
		cek_session();
	}

	public function index() {
		$dbold = $this->load->database('old', TRUE);

		$qjml = $dbold->query("SELECT count(b.BMANo) jml from trbmrefpo a
			INNER JOIN detbmrefpo b on a.BMANo=b.BMANo
			where a.BMTgl>=20240401
			and b.sync_ref IS NULL")->row();
		
		$keluar = $dbold->query("SELECT count(b.DOANo) jml from trdo a
			INNER JOIN detdo b on a.DOANo=b.DOANo
			where a.DOTglBk>=20240401
			and b.sync_ref IS NULL")->row();

		$keluar_retur = $dbold->query("SELECT count(b.BKANo) jml from trbkrefrb a
			INNER JOIN detbkrefrb b on a.BKANo=b.BKANo
			where a.BKTgl>=20240401
			and b.syn_ref IS NULL")->row();

		$keluar_rj = $dbold->query("SELECT count(b.RJANo) jml from trretj a
			INNER JOIN detretj b on a.RJANo=b.RJANo
			where a.RJTglBM>=20240401
			and b.sync_ref IS NULL")->row();



		$data = array(
			'total' => @$qjml->jml,
			'keluar' => @$keluar->jml,
			'keluar_retur' => @$keluar_retur->jml,
			'keluar_rj' => @$keluar_rj->jml,
		);
		$this->load->view('template');
		$this->load->view('cutoff/transaksi', $data);
		$this->load->view('footer');
	}


	function in_hisstok($jnstr = "",$data)
	{
		if ($data['in']!=0 || $data['out']!=0) {
			$data['jnstr'] = $jnstr;
			$this->db->replace("hisstok_sync",$data);
		}
	}

	function in_hisstok_bk($jnstr = "",$data)
	{
		if ($data['in']!=0 || $data['out']!=0) {
			$data['jnstr'] = $jnstr;
			$this->db->replace("hisstok_bk",$data);
		}
	}

	function load_bm() 
	{
		$dbold = $this->load->database('old', TRUE);
		$bm = $dbold->query("SELECT b.BMANo,a.GdANo,a.BMTgl,b.PdANo,b.PdSeri,b.DBMQty,b.DBMSeq from trbmrefpo a
			INNER JOIN detbmrefpo b on a.BMANo=b.BMANo
			where a.BMTgl>=20240401
			and b.sync_ref IS NULL
			GROUP BY a.BMANo,b.PdANo,b.DBMSeq,b.PdSeri")->result();

		foreach ($bm as $key) {
			$dthisstok = array(
				'noref' => $key->BMANo,
				'PdANo' => $key->PdANo,
				'PdSeri' => $key->PdSeri,
				'GdANo' =>$key->GdANo,
				'seq' => $key->DBMSeq,
				'in' => $key->DBMQty,
				'out' => 0,
				'tanggal' => $key->BMTgl, 
				'lastupdate' => date('Y-m-d-H:i'),
				'lastuser' => $this->session->userdata("user_id"),
				'ket' => "BM",
			);
			$jnstr = "BM SISTEM LAMA";
			$this->in_hisstok($jnstr,$dthisstok);
			$dbold->query("UPDATE detbmrefpo SET sync_ref='".$key->BMANo."' where BMANo='".$key->BMANo."'");
			
		}
	}

	function load_bk() 
	{
		// bk
		$dbold = $this->load->database('old', TRUE);
		$bk = $dbold->query("SELECT b.DOANo,a.GdANo,a.DOTglBk,b.PdANo,b.PdSeri,b.DDOQty,b.DDOSeq from trdo a
			INNER JOIN detdo b on a.DOANo=b.DOANo
			where a.DOTglBk>=20240401
			and b.sync_ref IS NULL
			GROUP BY a.DOANo,b.PdANo,b.DDOSeq,b.PdSeri")->result();

		foreach ($bk as $key) {
			$dthisstok = array(
				'noref' => $key->DOANo,
				'PdANo' => $key->PdANo,
				'PdSeri' => $key->PdSeri,
				'GdANo' =>$key->GdANo,
				'seq' => $key->DDOSeq,
				'in' => 0,
				'out' => $key->DDOQty,
				'tanggal' => $key->DOTglBk, 
				'lastupdate' => date('Y-m-d H:i'),
				'lastuser' => $this->session->userdata("user_id"),
				'ket' => "BK",
			);
			$jnstr = "BK SISTEM LAMA";
			$this->in_hisstok_bk($jnstr,$dthisstok);
			$dbold->query("UPDATE detdo SET sync_ref='".$key->DOANo."'  where DOANo='".$key->DOANo."' ");
			
		}
	}
	function load_bm_retur() 
	{
		$dbold = $this->load->database('old', TRUE);
		$bk = $dbold->query("SELECT b.RJANo,a.GdANo,a.RJTglBM,b.PdANo,b.PdSeri,b.DRJQty,b.DRJSeq from trretj a
			INNER JOIN detretj b on a.RJANo=b.RJANo
			where a.RJTglBM>=20240401
			and b.sync_ref IS NULL
			GROUP BY a.RJANo,b.PdANo,b.DRJSeq,b.PdSeri")->result();

		foreach ($bk as $key) {
			$dthisstok = array(
				'noref' => $key->RJANo,
				'PdANo' => $key->PdANo,
				'PdSeri' => $key->PdSeri,
				'GdANo' =>$key->GdANo,
				'seq' => $key->DRJSeq,
				'in' => 0,
				'out' => $key->DRJQty,
				'tanggal' => $key->RJTglBM, 
				'lastupdate' => date('Y-m-d H:i'),
				'lastuser' => $this->session->userdata("user_id"),
				'ket' => "BM",
			);
			$jnstr = "BM REF RETUR JUAL SISTEM LAMA";
			$this->in_hisstok($jnstr,$dthisstok);
			$dbold->query("UPDATE detretj SET sync_ref='".$key->RJANo."'  where RJANo='".$key->RJANo."' ");
		}
	}

	function load_bk_retur() 
	{
		$dbold = $this->load->database('old', TRUE);
		$bk = $dbold->query("SELECT b.BKANo,a.GdANo,a.BKTgl,b.PdANo,b.PdSeri,b.DBKQty,b.DBKSeq from trbkrefrb a
			INNER JOIN detbkrefrb b on a.BKANo=b.BKANo
			where a.BKTgl>=20240401
			and b.syn_ref IS NULL
			GROUP BY a.BKANo,b.PdANo,b.DBKSeq,b.PdSeri")->result();

		foreach ($bk as $key) {
			$dthisstok = array(
				'noref' => $key->BKANo,
				'PdANo' => $key->PdANo,
				'PdSeri' => $key->PdSeri,
				'GdANo' =>$key->GdANo,
				'seq' => $key->DBKSeq,
				'in' => 0,
				'out' => $key->DBKQty,
				'tanggal' => $key->BKTgl, 
				'lastupdate' => date('Y-m-d H:i'),
				'lastuser' => $this->session->userdata("user_id"),
				'ket' => "BK ref RB",
			);
			$jnstr = "BK REF RETUR BELI SISTEM LAMA";
			$this->in_hisstok_bk($jnstr,$dthisstok);
			$dbold->query("UPDATE detbkrefrb SET syn_ref='".$key->BKANo."'  where BKANo='".$key->BKANo."' ");
			
		}
	}
	function load_akun() 
	{
		$dbold = $this->load->database('old', TRUE);

		// L_R_BERJALAN
		// $det = $dbold->query("SELECT * from detjuoto
		// 	WHERE JoANo like '%L_R_BERJALAN24%'")->result();
		// foreach ($det as $key) {
		// 	$data = array(
		// 		'JoANo' => $key->JoANo, 
		// 		'DJoSeq' => $key->DJoSeq,
		// 		'AcPKd' => $key->AcPKd,
		// 		'DJoSaldoD' => $key->DJoSaldoD,
		// 		'DJoSaldoK' => $key->DJoSaldoK,
		// 	);
		// 	$this->db->replace("detjuoto",$data);
		// }

		// $tr = $dbold->query("SELECT * from trjuoto
		// 	WHERE JoANo like '%L_R_BERJALAN24%'")->result();
		// foreach ($tr as $key) {
		// 	$data = array(
		// 		'JoANo' => $key->JoANo,
		// 		'JoTgl' => $key->JoTgl,
		// 		'JoKet' => $key->JoKet,
		// 	);
		// 	$this->db->replace("trjuoto",$data);
		// }
		// membuat jurnal ke juoto sebagai saldo awal DEBET
		// $det_awal = $dbold->query("SELECT * from
		// 	(SELECT 'SALDO_AWAL_20240331' joano,a.AcPSeq, a.AcPKd,
		// 		IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<202403),0)+a.saldoD-a.saldoK d, '0' k
		// 		FROM posaccper a
		// 		LEFT JOIN posaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) AND c.periode=202403
		// 		LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(a.AcPKd,2) and d.periode=202403
		// 		where a.periode=202403
		// 		and c.AcSDK='D') a
		// 	where d > 0")->result();

		// $no=1;
		// foreach ($det_awal as $key) {
		// 	$data = array(
		// 		'JoANo' => "SALDO_AWAL_20240331", 
		// 		'DJoSeq' => $no++,
		// 		'AcPKd' => $key->AcPKd,
		// 		'DJoSaldoD' => $key->d,
		// 		'DJoSaldoK' => $key->k,
		// 	);
		// 	$this->db->replace("detjuoto",$data);
		// }
		// $det_awal_kredit = $dbold->query("SELECT 'SALDO_AWAL_20240331' joano,a.AcPSeq, a.AcPKd, '0' d,
		// 	IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<202403),0)+a.saldoD-a.saldoK k
		// 	FROM posaccper a
		// 	LEFT JOIN posaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) AND c.periode=202403
		// 	LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(a.AcPKd,2) and d.periode=202403
		// 	where a.periode=202403
		// 	and c.AcSDK='K'")->result();

		// $nok=1;
		// foreach ($det_awal_kredit as $key) {
		// 	$data_k = array(
		// 		'JoANo' => "SALDO_AWAL_20240331", 
		// 		'DJoSeq' => $nok++,
		// 		'AcPKd' => $key->AcPKd,
		// 		'DJoSaldoD' => $key->d,
		// 		'DJoSaldoK' => $key->k,
		// 	);
		// 	$this->db->replace("detjuoto",$data_k);
		// }

		// posaccper saldo awal D
		$posacp = $dbold->query("SELECT * from (SELECT a.AcPKd, a.AcPNm,a.AcPSeq,a.AcPLock,
			IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<202403),0)+a.saldoD-a.saldoK d,'0' k,a.periode
			FROM posaccper a
			LEFT JOIN posaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) AND c.periode=202403
			LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(a.AcPKd,2) and d.periode=202403
			where a.periode=202403
			and c.AcSDK='D') a
		where d<>0")->result();

		foreach ($posacp as $key) {
			$data_posacc = array(
				'AcPKd' => $key->AcPKd,
				'AcPNm' => $key->AcPNm,
				'AcPSeq' => $key->AcPSeq,
				'AcPLock' => $key->AcPLock,
				'saldoD' => $key->d,
				'saldoK' => $key->k,
				'periode' => $key->periode,
			);
			$this->db->replace("posaccper",$data_posacc);
		}
		// saldo awal K
		$posac_k = $dbold->query("SELECT * from (SELECT a.AcPKd, a.AcPNm,a.AcPSeq,a.AcPLock,'0' d,
			IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<202403),0)+a.saldoD-a.saldoK k,a.periode
			FROM posaccper a
			LEFT JOIN posaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) AND c.periode=202403
			LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(a.AcPKd,2) and d.periode=202403
			where a.periode=202403
			and c.AcSDK='K') a
		where k<>0")->result();

		foreach ($posac_k as $key) {
			$data_k = array(
				'AcPKd' => $key->AcPKd,
				'AcPNm' => $key->AcPNm,
				'AcPSeq' => $key->AcPSeq,
				'AcPLock' => $key->AcPLock,
				'saldoD' => $key->d,
				'saldoK' => $key->k,
				'periode' => $key->periode,
			);
			$this->db->replace("posaccper",$data_k);
		}
	}


}


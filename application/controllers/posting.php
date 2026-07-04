<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Posting extends CI_Controller
{
	var $seq = 0;

	function __construct()
	{
		parent::__construct();
		$this->load->model(array('Posting_model','Log_model'));
		cek_session();
	}
	function index()
	{
		if(cek_akses('pjmo')!='1'){ redirect('home','refresh'); };
		$data['lock_periode'] = getconfig("lock");
		$this->load->view('template');
		$this->load->view('posting/posting', $data);
		$this->load->view('footer');
	}
	private function insert_detjuoto($JoANo = NULL, $AcPKd = NULL, $d = 0, $k=0){
		if ($JoANo!=NULL) {
			$kondisi = array(
				'JoANo' => $JoANo, 
				'AcPKd' => $AcPKd 
			);
			$q = $this->db->get_where("detjuoto",$kondisi);

			if ($q->num_rows() > 0) {
				$q = $q->row();
				$d = $q->DJoSaldoD + $d;
				$k = $q->DJoSaldoK + $k;
				$data = array(
					'JoANo' => $JoANo, 
					'AcPKd' => $AcPKd, 
					'DJoSaldoD' => $d, 
					'DJoSaldoK' => $k
				);
				$this->db->update("detjuoto",$data,$kondisi);
			} else {
				$this->seq++;
				$data = array(
					'JoANo' => $JoANo, 
					'DJoSeq' => $this->seq, 
					'AcPKd' => $AcPKd, 
					'DJoSaldoD' => $d, 
					'DJoSaldoK' => $k
				);
				$this->db->insert("detjuoto",$data);
			}
		}
	}

	function persiapan_data(){
		$bln = $this->input->post("tgl");
		$thn = $this->input->post("thn");
		$tgl = $thn.$bln;

		$cek = $this->db->query("SELECT a.*, b.PdANo FROM 
			(SELECT a.SOANo, count(*) seq, a.DSOSeq FROM detso a
				LEFT JOIN trso b ON a.SOANo=b.SOANo
				GROUP BY a.SOANo, a.DSOSeq
				having seq>1) a
			LEFT JOIN detso b ON a.SOANo=b.SOANo AND a.DSOSeq=b.DSOSeq
			ORDER BY a.SOANo, a.DSOSeq");

		$tmp = ""; $i=0;
		foreach ($cek->result() as $row) {
			if ($tmp!=$row->DSOSeq) {
				$i=0;
				$tmp = $row->DSOSeq;
			}
			$i++;
			if ($i>1) {
				$qmax = "SELECT IFNULL(MAX(DSOSeq),0)+1 seq FROM detso WHERE SOANo='".$row->SOANo."'";
				$rmax = $this->db->query($qmax)->row();
				$upseq = "UPDATE detso SET DSOSeq='".$rmax->seq."' 
				WHERE SOANo='".$row->SOANo."' 
				AND PdANo='".$row->PdANo."'
				AND DSOSeq='".$row->DSOSeq."'";
				$this->db->query($upseq);
				$updo = "UPDATE detdo SET DDOSeq='".$rmax->seq."' 
				WHERE LEFT(DOANo,15)='".$row->SOANo."' 
				AND PdANo='".$row->PdANo."'
				AND DDOSeq='".$row->DSOSeq."'";
				$this->db->query($updo);
				$upposo = "UPDATE detporefso SET DPSSeq='".$rmax->seq."' 
				WHERE LEFT(PSANo,15)='".$row->SOANo."' 
				AND PdANo='".$row->PdANo."'
				AND DPSSeq='".$row->DSOSeq."'";
				$this->db->query($upposo);
			}
		}

		//cek seq SJ
		$cek = $this->db->query("SELECT a.*, b.PdANo FROM 
			(SELECT a.*, count(*) seq FROM detsj a
				LEFT JOIN trsj b ON a.SJANo=b.SJANo
				GROUP BY a.SJANo, a.DSJSeq
				having seq>1) a
			LEFT JOIN detsj b ON a.SJANo=b.SJANo AND a.DSJSeq=b.DSJSeq
			ORDER BY a.SJANo, a.DSJSeq");

		$tmp = ""; $i=0;
		foreach ($cek->result() as $row) {
			if ($tmp!=$row->DSJSeq) {
				$i=0;
				$tmp = $row->DSJSeq;
			}
			$i++;
			if ($i>1) {
				$qmax = "SELECT IFNULL(MAX(DSJSeq),0)+1 seq FROM detsj WHERE SJANo='".$row->SJANo."'";
				$rmax = $this->db->query($qmax)->row();
				$upseq = "UPDATE detsj SET DSJSeq='".$rmax->seq."' 
				WHERE SJANo='".$row->SJANo."' 
				AND PdANo='".$row->PdANo."'
				AND DSJRefNo='".$row->DSJRefNo."'
				AND DSJSeq='".$row->DSJSeq."'";
				$this->db->query($upseq);
			}
		}

		if($tgl != "" && $tgl != 0 ){
			//delete postingan hpp periode tersebut :
			$this->db->query("DELETE FROM hishpp WHERE periode='".substr($tgl,2,4)."'");
			//delete postingan juoto periode tersebut :
			$this->db->query("DELETE FROM trjuoto WHERE LEFT(JoTgl,6)='$tgl'");
			//delete detjuoto yang trnya sudah hilang
			$this->db->query("DELETE a FROM detjuoto a
				LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
				WHERE b.JoANo is NULL");
		}
	}

	function posting_hpp() {
		$bln = $this->input->post("tgl");
		$thn = $this->input->post("thn");
		$tgl = $thn.$bln;

		if($tgl != "" && $tgl != 0 ){
			//copy tabel hishpp dari master produk
			$this->db->query("INSERT INTO hishpp (SELECT '".substr($tgl,2,4)."', a.pdano, 0, IF(b.PdJasa='Y',0,a.pdhrgbelinet) pdhrgbelinet
				FROM mspdhrg a
				LEFT JOIN msprod b ON a.PdANo=b.PdANo)");
			//replace hpp dari perhitungan hpp average bl
			$this->db->query("REPLACE INTO hishpp
				(SELECT '".substr($tgl,2,4)."', a.PdANo, ifnull(SUM(DBLQty),0) qty, 
					ROUND(IFNULL(SUM(DBLTotNet)/SUM(DBLQty), b.PdHrgBeliNet),2) hpp_ave
					FROM msprod a 
					LEFT JOIN mspdhrg b ON a.PdANo=b.PdANo
					INNER JOIN (
					SELECT d.PdANo, d.DBLQty, d.DBLTotAdj, d.DBLTotNet FROM trbl c 
					LEFT JOIN detbl d on c.BLANo=d.BLANo 
					WHERE LEFT(c.BLTgl,6) <= '$tgl'
					UNION ALL
					SELECT g.PdANo, g.DBiQty, g.DBiTotAdj, g.DBiTotNet FROM trblkonsy f 
					LEFT JOIN detblkonsy g on f.BiANo=g.BiANo 
					WHERE LEFT(f.BiTgl,6) <= '$tgl'
					) e ON a.PdANo=e.PdANo
					WHERE a.PdJasa='N'
					GROUP BY a.PdANo)");
				echo "ok";
			} else {
				echo "gagal";
			}
		}

	//Posting POS Kode Juoto (A)
		function posting_pos(){
			$bln = $this->input->post("tgl");
			$thn = $this->input->post("thn");
			$tgl = $thn.$bln;
			$ppn='1.11';

		//insert trjuoto POS
			$this->db->query("INSERT INTO trjuoto (JoANo, JoTgl, JoKet)
				SELECT CONCAT(a.SOANo) joano, a.SOTgl jotgl, CONCAT('POS : ',a.SOANo) joket FROM trso a
				LEFT JOIN byrso b ON a.SOANo=LEFT(b.bsoano,15)
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.SOTgl ASC, b.BSOANo ASC");

		//insert acp tipe pembayaran (D)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 1 djoseq, c.AcPKd, SUM(b.BSORp-b.BSOKbl) djosaldod, 0 djosaldok FROM trso a
				LEFT JOIN byrso b ON a.SOANo=LEFT(b.bsoano,15)
				LEFT JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY joano, AcPKd
				ORDER BY a.SOTgl ASC, b.BSOANo ASC)");

		//insert acp biaya pembayaran (charge of card) (D)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 2 djoseq, '".get_accjuoto("AD1")."' AcPKd, SUM(b.BSOBiaya) djosaldod, 0 djosaldok FROM trso a
				LEFT JOIN byrso b ON a.SOANo=LEFT(b.bsoano,15)
				LEFT JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl' AND b.BSOBiaya!=0
				GROUP BY joano
				ORDER BY a.SOTgl ASC, b.BSOANo ASC)");

		//insert acp pengiriman (DPP) (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 3 djoseq, 
				'".get_accjuoto("AK1")."' AcPKd, 0 djosaldod, ROUND(SUM((b.DSOHrgSatNet*b.DSOQty)/IF(c.PdPPN='Y',1,".$ppn.")),2) djosaldok FROM trso a
				INNER JOIN detso b ON a.SOANo=b.SOANo
				LEFT JOIN msprod c ON c.PdANo=b.PdANo
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

		//ppn keluaran POS
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 4 djoseq, 
				'".get_accjuoto("AK4")."' AcPKd, 0 djosaldod, 
				ROUND(SUM((b.DSOHrgSatNet*b.DSOQty))-ROUND(SUM((b.DSOHrgSatNet*b.DSOQty)/IF(c.PdPPN='Y',1,".$ppn.")),2),2) djosaldok FROM trso a
				INNER JOIN detso b ON a.SOANo=b.SOANo
				LEFT JOIN msprod c ON c.PdANo=b.PdANo
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

		//insert acp biaya pembayaran (charge of card) (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 5 djoseq, '".get_accjuoto("AK2")."' AcPKd, 0 djosaldod, SUM(b.BSOBiaya) djosaldok FROM trso a
				LEFT JOIN byrso b ON a.SOANo=LEFT(b.bsoano,15)
				LEFT JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE a.SOPOS='Y' AND LEFT(b.BSOTgl,6) = '$tgl' AND b.BSOBiaya!=0
				GROUP BY joano
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC)");

		//insert acp hpp (D)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 6 djoseq, '".get_accjuoto("AD2")."' AcPKd, ROUND(SUM(b.DSOHPP*b.DSOQty/1.11),2) DJoSaldoD, 0 DJoSaldoK  FROM trso a
				LEFT JOIN detso b ON b.SOANo=a.SOANo
				LEFT JOIN msprod c ON c.PdANo=b.PdANo	
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

		//insert acp hpp (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 7 djoseq, '".get_accjuoto("AK3")."' AcPKd, 0 DJoSaldoD, ROUND(SUM(b.DSOHPP*b.DSOQty/IF(c.PdPPN='Y',1,".$ppn.")),2) DJoSaldoK  FROM trso a
				LEFT JOIN detso b ON b.SOANo=a.SOANo
				LEFT JOIN msprod c ON c.PdANo=b.PdANo	
				WHERE a.SOPOS='Y' AND LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

			$this->posting_retpos();
		}

	//Posting Retur POS Kode Juoto (B)
		function posting_retpos(){
			$bln = $this->input->post("tgl");
			$thn = $this->input->post("thn");
			$tgl = $thn.$bln;
			if($tgl<202204){
				$ppn='1.1';
			}else{
				$ppn='1.11';
			}

		//insert trjuoto
			$this->db->query("INSERT INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, RJTglBM jotgl, CONCAT('Retur POS : ',a.RJANo) joket FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				WHERE b.SOPOS='Y' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC");

		//insert acp retur jual (D) DPP
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 1 djoseq,
				'".get_accjuoto("BD1")."' AcPKd, ROUND(SUM(c.DRJHrgSatNet*c.DRJQty/IF(e.PdPPN='Y',1,".$ppn.")),2) djosaldod, 0 djosaldok FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod e ON e.PdANo=c.PdANo
				WHERE b.SOPOS='Y' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp retur jual (D) PPN
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 2 djoseq, '".get_accjuoto("BD3")."' AcPKd, ROUND(SUM(c.DRJHrgSatNet*c.DRJQty) - ROUND(SUM(c.DRJHrgSatNet*c.DRJQty/IF(e.PdPPN='Y',1,".$ppn.")),2),2) djosaldod, 0 djosaldok FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod e ON e.PdANo=c.PdANo
				WHERE b.SOPOS='Y' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp retur jual (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 3 djoseq, '".get_accjuoto("BK1")."' AcPKd, 0 djosaldod, SUM(c.DRJHrgSatNet*c.DRJQty) djosaldok FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				WHERE b.SOPOS='Y' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp hpp rj (D)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 4 djoseq, '".get_accjuoto("BD2")."' AcPKd, ROUND(SUM(d.HPPAve*c.DRJQty/IF(e.PdPPN='Y',1,".$ppn.")),2) djosaldod, 0 djosaldok FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod e ON e.PdANo=c.PdANo
				WHERE b.SOPOS='Y' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp hpp rj (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 5 djoseq, '".get_accjuoto("BK2")."' AcPKd, 0 djosaldod, ROUND(SUM(d.HPPAve*c.DRJQty/IF(e.PdPPN='Y',1,".$ppn.")),2) djosaldok FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod e ON e.PdANo=c.PdANo
				WHERE b.SOPOS='Y' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");
		}

	//Posting Pembayaran, Pengiriman, Finalize dan Retur SO-K
		function posting_sok() {
			$bln = $this->input->post("tgl");
			$thn = $this->input->post("thn");
			$tgl = $thn.$bln;
			$ppn='1.11';

		//Posting Pembayaran Uang Muka / Hutang SO Kode Juoto (C)
		//insert trjuoto
			$this->db->query("REPLACE INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(a.SOANo) joano,a.SOTgl jotgl, CONCAT(a.SOANo, 'SO-Konsumen') joket
				FROM trso a
				WHERE LEFT(a.SOTgl,6) = '$tgl'
				AND a.SOPOS='N' 
				GROUP BY a.SOANo
				ORDER BY a.SOTgl ASC, a.SOANo ASC");

   		//insert detjuoto sesuai tipe pembayaran (D)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo) joano, RIGHT(b.BSOANo,2) djoseq, c.AcPKd, (b.BSORp-b.BSOKbl) djosaldod, 0 djosaldok
				FROM trso a
				INNER JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15)
				INNER JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE LEFT(b.BSOTgl,6) = '$tgl'
				AND a.SOPOS='N' 
				and LEFT(a.SOTgl,6) = '$tgl'
				GROUP BY b.BSOANo, c.AcPKd
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC)");

        //insert acp piutang dagang (D)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 100 djoseq, '".get_accjuoto("EK1")."' AcPKd, 
				ROUND(IFNULL(a.SOValue-IFNULL(sum(b.BSORp-b.BSOKbl),0), 0),2) djosaldod, 0 djosaldok FROM trso a
				left JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15) and LEFT(b.BSOTgl,6)<='$tgl'
				WHERE LEFT(a.SOTgl,6) = '$tgl'
				AND a.SOPOS='N' 
				and a.SOValue<>0
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

		// pembayran/pelunasan piutang so konsumen
			//insert trjuoto
			$this->db->query("REPLACE INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(b.BSOANo,'-BYR') joano,b.BSOTgl jotgl, CONCAT(b.BSOANo, ' Pembayaran SO-Konsumen') joket
				FROM trso a
				INNER JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15)
				WHERE LEFT(b.BSOTgl,6) = '$tgl'
				and LEFT(b.BSOTgl,6) > LEFT(a.SOTgl,6)
				AND a.SOPOS='N' 
				AND b.BSODP='N'
				GROUP BY b.BSOANo
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC");

			// insert detjuoto debet sesuai tipe bayar
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(b.BSOANo,'-BYR') joano, 300 djoseq, c.AcPKd, (b.BSORp-b.BSOKbl) djosaldod, 0 djosaldok
				FROM trso a
				INNER JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15)
				INNER JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE LEFT(b.BSOTgl,6) = '$tgl'
				and LEFT(b.BSOTgl,6) > LEFT(a.SOTgl,6)
				AND a.SOPOS='N' 
				GROUP BY b.BSOANo, c.AcPKd
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC)");
			// end pembayran/pelunasan piutang so konsumen

			// insert detjuoto kredit
			$this->db->query("insert INTO detjuoto (SELECT CONCAT(b.BSOANo,'-BYR') joano, RIGHT(b.BSOANo,2) djoseq, '".get_accjuoto("CK3")."', 0 djosaldod,(b.BSORp-b.BSOKbl) djosaldok
				FROM trso a
				INNER JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15)
				INNER JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE LEFT(b.BSOTgl,6) = '$tgl'
				and LEFT(b.BSOTgl,6) > LEFT(a.SOTgl,6)
				AND a.SOPOS='N' 
				GROUP BY b.BSOANo, c.AcPKd
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC)");
		// end pembayran/pelunasan piutang so konsumen


        //insert acp Penjualan (K) DPP SOK PENJUALAN SUPERMARKET
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 101 djoseq, '".get_accjuoto("AK1")."' AcPKd, 0 djosaldod, 
				ROUND((a.SOValue)/1.11,2) djosaldok FROM trso a
				inner JOIN detso d ON a.SOANo = d.SOANo
				WHERE LEFT(a.SOTgl,6) = '$tgl'
				AND a.SOPOS='N' 
				and a.SOValue<>0
				and d.PdANo<>'00088507'
				GROUP BY a.SOANo
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

        //ppn keluaran (K)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 102 djoseq, '".get_accjuoto("AK4")."' AcPKd, 0 djosaldod, 
				ROUND((a.SOValue)-ROUND(a.SOValue,2)/1.11,2) djosaldok FROM trso a
				inner JOIN detso d ON a.SOANo = d.SOANo
				WHERE LEFT(a.SOTgl,6) = '$tgl'
				AND a.SOPOS='N' 
				and a.SOValue<>0
				and d.PdANo<>'00088507'
				GROUP BY a.SOANo
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

        //insert acp biaya pembayaran (charge of card) (D)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo,'BYR') joano, 103 djoseq, 
				(SELECT AcPKd FROM mssetjuoto WHERE sjotrans=IF(IFNULL(a.SOTglFnlz,'')='' OR b.BSOTgl<a.SOTglFnlz,'CD1','CD2')) AcPKd, 
				SUM(b.BSOBiaya) djosaldod, 0 djosaldok
				FROM trso a
				LEFT JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15)
				LEFT JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE LEFT(a.SOTgl,6) = '$tgl'
				AND a.SOPOS='N'  AND b.BSOBiaya!=0
				GROUP BY joano
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC)");
        //insert acp biaya pembayaran (charge of card) (K)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo,'BYR') joano, 104 djoseq, 
				(SELECT AcPKd FROM mssetjuoto WHERE sjotrans=IF(IFNULL(a.SOTglFnlz,'')='' OR b.BSOTgl<a.SOTglFnlz,'CK2','CK4')) AcPKd, 
				0 djosaldod, SUM(b.BSOBiaya) djosaldok
				FROM trso a
				LEFT JOIN byrso b ON a.SOANo=LEFT(b.BSOANo,15)
				LEFT JOIN mstpbyr c ON b.TBANo=c.TBANo
				WHERE LEFT(a.SOTgl,6) = '$tgl'
				AND a.SOPOS='N'  AND b.BSOBiaya!=0
				GROUP BY joano
				ORDER BY b.BSOTgl ASC, b.BSOANo ASC)");
     // hppp persediaan
        //insert acp hpp (D)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 105 djoseq, '7010000100' AcPKd,
				ROUND(SUM(b.DSOHPP*b.DSOQty)/1.11,2) DJoSaldoD, 0 DJoSaldoK  FROM trso a
				LEFT JOIN detso b ON b.SOANo=a.SOANo
				LEFT JOIN msprod c ON c.PdANo=b.PdANo
				WHERE a.SOPOS='N' 
				AND LEFT(a.SOTgl,6) = '$tgl'
				and a.SOValue<>0
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

        //insert acp hpp (K)
			$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.SOANo) joano, 106 djoseq, '1080000100' AcPKd, 0 DJoSaldoD,
				ROUND(SUM(b.DSOHPP*b.DSOQty)/1.11,2) DJoSaldoK  FROM trso a
				LEFT JOIN detso b ON b.SOANo=a.SOANo
				LEFT JOIN msprod c ON c.PdANo=b.PdANo
				WHERE a.SOPOS='N'
				
				AND LEFT(a.SOTgl,6) = '$tgl'
				and a.SOValue<>0
				GROUP BY joano
				ORDER BY a.SOTgl ASC, a.SOANo ASC)");

		//Retur SO Kode Juoto (J)
		//trjuoto
			$this->db->query("INSERT INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, a.RJTglBM jotgl, CONCAT('SO-K, Retur : ',a.RJANo) joket FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				WHERE b.SOPOS='N' AND b.SOTipe='K' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC");

		//insert acp retur jual (D) DPP
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 1 djoseq, '".get_accjuoto("JD1")."' acpkd, ROUND(SUM(c.DRJHrgSatNet*c.DRJQty)/1.11,2) djosaldod, 0 djosaldok  FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN msprod d ON d.PdANo=c.PdANo
				WHERE b.SOPOS='N' AND b.SOTipe='K' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp retur jual (D) PPN 
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 2 djoseq, '".get_accjuoto("JD3")."' acpkd, ROUND(SUM(c.DRJHrgSatNet*c.DRJQty) - ROUND(SUM(c.DRJHrgSatNet*c.DRJQty)/1.11,2),2) djosaldod, 0 djosaldok  FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN msprod d ON d.PdANo=c.PdANo
				WHERE b.SOPOS='N' AND b.SOTipe='K' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp retur jual (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 3 djoseq, '".get_accjuoto("JK1")."' acpkd, 0 djosaldod, SUM(c.DRJHrgSatNet*c.DRJQty) djosaldok  FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				WHERE b.SOPOS='N' AND b.SOTipe='K' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp hpp rj (D)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 4 djoseq, '".get_accjuoto("JD2")."' acpkd, ROUND(SUM(c.DRJHPP*c.DRJQty)/1.11,2) djosaldod, 0 djosaldok  FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod e ON e.PdANo=c.PdANo
				WHERE b.SOPOS='N' AND b.SOTipe='K' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");
		//insert acp hpp rj (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 5 djoseq, '".get_accjuoto("JK2")."' acpkd, 0 djosaldod, ROUND(SUM(c.DRJHPP*c.DRJQty)/1.11,2) djosaldok  FROM trretj a 
				LEFT JOIN trso b ON LEFT(a.RJANo,15)=b.SOANo
				LEFT JOIN detretj c ON a.RJANo=c.RJANo
				LEFT JOIN hishpp d ON d.PdANo=c.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod e ON e.PdANo=c.PdANo
				WHERE b.SOPOS='N' AND b.SOTipe='K' AND LEFT(a.RJTglBM,6) = '$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");
		}

	//Posting Pembayaran, Pengiriman, Finalize dan Retur SO-D
		function posting_sod() {
			
		}

	//Posting Pembayaran, Pengiriman, Finalize dan Retur SO-C
		function posting_soc() {
			
		}


	//Posting Retur Jual Tanpa Referensi Kode Juoto (O)
		function posting_rjtr(){
			$bln = $this->input->post("tgl");
			$thn = $this->input->post("thn");
			$tgl = $thn.$bln;
			$ppn='1.11';

		//Retur Jual Tanpa Referensi
		//trjuoto
			$this->db->query("INSERT INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, a.RJTglBM jotgl, CONCAT('Retur Tanpa Ref. : ',a.RJANo) joket FROM trrjtr a
				WHERE LEFT(a.RJTglBM,6)='$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC");

		//insert acp retur jual TR (D) DPP
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 1 sjoseq, '".get_accjuoto("OD1")."' acpkd, ROUND(SUM(b.DRJHrgSatNet*b.DRJQty)/1.11,2) djosaldod, 0 djosaldok  FROM trrjtr a
				LEFT JOIN detrjtr b ON a.RJANo=b.RJANo
				LEFT JOIN msprod f ON f.PdANo=b.PdANo
				WHERE LEFT(a.RJTglBM,6)='$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp retur jual TR (D) PPN
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 2 sjoseq, '".get_accjuoto("OD3")."' acpkd, ROUND(SUM(b.DRJHrgSatNet*b.DRJQty) - ROUND(SUM(b.DRJHrgSatNet*b.DRJQty/1.11),2),2) djosaldod, 0 djosaldok  FROM trrjtr a
				LEFT JOIN detrjtr b ON a.RJANo=b.RJANo
				LEFT JOIN msprod f ON f.PdANo=b.PdANo
				WHERE LEFT(a.RJTglBM,6)='$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp retur jual TR (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 3 sjoseq, '".get_accjuoto("OK1")."' acpkd, 0 djosaldod, SUM(b.DRJHrgSatNet*b.DRJQty) djosaldok  FROM trrjtr a
				LEFT JOIN detrjtr b ON a.RJANo=b.RJANo
				WHERE LEFT(a.RJTglBM,6)='$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");

		//insert acp hpp rj TR (D)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 4 sjoseq, '".get_accjuoto("OD2")."' acpkd, ROUND(SUM(b.DRJQty*b.DRJHPP/1.11),2) djosaldod, 0 djosaldok FROM trrjtr a
				LEFT JOIN detrjtr b ON a.RJANo=b.RJANo
				LEFT JOIN hishpp d ON d.PdANo=b.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod f ON f.PdANo=b.PdANo
				WHERE LEFT(a.RJTglBM,6)='$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");
		//insert acp hpp rj TR (K)
			$this->db->query("INSERT INTO detjuoto (SELECT CONCAT(substr(a.RJTglBM,3,6),a.RJANo) joano, 5 sjoseq, '".get_accjuoto("OK2")."' acpkd, 0 djosaldod, ROUND(SUM(b.DRJQty*b.DRJHPP/1.11),2) djosaldok FROM trrjtr a
				LEFT JOIN detrjtr b ON a.RJANo=b.RJANo
				LEFT JOIN hishpp d ON d.PdANo=b.PdANo AND d.Periode='".substr($tgl,2,4)."'
				LEFT JOIN msprod f ON f.PdANo=b.PdANo
				WHERE LEFT(a.RJTglBM,6)='$tgl'
				GROUP BY joano
				ORDER BY a.RJTglBM ASC, a.RJANo ASC)");
		}

		function posting_pembelian()
		{
			$this->posting_blputus();
			$this->posting_blkonsy();
			$this->posting_rb();
		}

	//Posting BL Putus Kode Juoto (P)
		function posting_blputus(){
			$bln = $this->input->post("tgl");
			$thn = $this->input->post("thn");
			$tgl = $thn.$bln;
			$ppn='1.11';
		//bl putus
		//trjuoto
			$this->db->query("INSERT INTO trjuoto (JoANo, JoTgl, JoKet) SELECT REPLACE(REPLACE(CONCAT(SUBSTR(a.BLTgl,3,6),a.BLANo),'-BM','-BL'),'-PO','-PO') joano, a.BLTgl jotgl, CONCAT('PO Putus : ',a.BLANo) joket FROM trbl a 
				INNER JOIN detbl b ON a.BLANo=b.BLANo
				LEFT JOIN mssupp c on a.SpANo=c.SpANo
				WHERE LEFT(a.BLTgl,6)='$tgl'
				and c.SpKonsy='N'
				GROUP BY joano
				ORDER BY a.BLANo ASC, a.BLTgl ASC");
		// ppn masukan

		//insert acp bl putus (D)
			$this->db->query("INSERT INTO detjuoto (SELECT REPLACE(REPLACE(CONCAT(SUBSTR(a.BLTgl,3,6),a.BLANo),'-BM','-BL'),'-PO','-BL') joano,
				1 djoseq, '".get_accjuoto("PD1")."' accpkd, IF(d.SpPKP='Y', SUM(b.DBLQty*c.HPPAve)/IF(f.PdPPN='Y',1,".$ppn."), SUM(b.DBLQty*c.HPPAve)) djosaldod, 0 djosaldok FROM trbl a 
				INNER JOIN detbl b ON a.BLANo=b.BLANo
				INNER JOIN hishpp c ON c.PdANo=b.PdANo AND c.Periode='".substr($tgl,2,4)."'
				INNER JOIN mssupp d ON a.SpANo=d.SpANo
				INNER JOIN msprod f ON f.PdANo=b.PdANo
				WHERE LEFT(a.BLTgl,6)='$tgl'
				and d.SpKonsy='N'
				GROUP BY joano
				ORDER BY a.BLANo ASC, a.BLTgl ASC)");
		//insert acp bl putus PPN MASUKAN (D)
			$this->db->query("INSERT INTO detjuoto (SELECT REPLACE(REPLACE(CONCAT(SUBSTR(a.BLTgl,3,6),a.BLANo),'-BM','-BL'),'-PO','-BL') joano,
				2 djoseq, '".get_accjuoto("PD3")."' accpkd, SUM(b.DBLQty*c.HPPAve)-(SUM(b.DBLQty*c.HPPAve)/IF(f.PdPPN='Y',1,".$ppn.")) djosaldod, 0 djosaldok FROM trbl a 
				INNER JOIN detbl b ON a.BLANo=b.BLANo
				INNER JOIN hishpp c ON c.PdANo=b.PdANo AND c.Periode='".substr($tgl,2,4)."'
				INNER JOIN mssupp d ON a.SpANo=d.SpANo
				INNER JOIN msprod f ON f.PdANo=b.PdANo
				WHERE LEFT(a.BLTgl,6)='$tgl' AND d.SpPKP='Y'
				and d.SpKonsy='N'
				GROUP BY joano
				ORDER BY a.BLANo ASC, a.BLTgl ASC)");
		//insert acp bl putus (K)
			$this->db->query("INSERT INTO detjuoto (SELECT REPLACE(REPLACE(CONCAT(SUBSTR(a.BLTgl,3,6),a.BLANo),'-BM','-BL'),'-PO','-BL') joano,
				3 djoseq, '".get_accjuoto("PK1")."' accpkd, 0 djosaldod, SUM(b.DBLTotNet) djosaldok FROM trbl a 
				INNER JOIN detbl b ON a.BLANo=b.BLANo
				INNER JOIN hishpp c ON c.PdANo=b.PdANo AND c.Periode='".substr($tgl,2,4)."'
				LEFT JOIN mssupp d on a.SpANo=d.SpANo
				WHERE LEFT(a.BLTgl,6)='$tgl'
				and d.SpKonsy='N'
				GROUP BY joano
				ORDER BY a.BLANo ASC, a.BLTgl ASC)");
		//insert acp selisih hpp (D)
			$this->db->query("INSERT INTO detjuoto (SELECT REPLACE(REPLACE(CONCAT(SUBSTR(a.BLTgl,3,6),a.BLANo),'-BM','-BL'),'-PO','-BL') joano,
				4 djoseq, '".get_accjuoto("PD2")."' accpkd, SUM(b.DBLTotNet)-SUM(b.DBLQty*c.HPPAve) djosaldod, 0 djosaldok FROM trbl a 
				INNER JOIN detbl b ON a.BLANo=b.BLANo
				INNER JOIN hishpp c ON c.PdANo=b.PdANo AND c.Periode='".substr($tgl,2,4)."'
				LEFT JOIN mssupp d on a.SpANo=d.SpANo
				WHERE LEFT(a.BLTgl,6)='$tgl'
				and d.SpKonsy='N'
				GROUP BY joano
				HAVING djosaldod>0
				ORDER BY a.BLANo ASC, a.BLTgl ASC)");
		//insert acp selisih hpp (K)
			$this->db->query("INSERT INTO detjuoto (SELECT REPLACE(REPLACE(CONCAT(SUBSTR(a.BLTgl,3,6),a.BLANo),'-BM','-BL'),'-PO','-BL') joano,
				5 djoseq, '".get_accjuoto("PK2")."' accpkd, 0 djosaldod, -1*(SUM(b.DBLTotNet)-SUM(b.DBLQty*c.HPPAve)) djosaldok FROM trbl a 
				INNER JOIN detbl b ON a.BLANo=b.BLANo
				INNER JOIN hishpp c ON c.PdANo=b.PdANo AND c.Periode='".substr($tgl,2,4)."'
				LEFT JOIN mssupp d on a.SpANo=d.SpANo
				WHERE LEFT(a.BLTgl,6)='$tgl'
				and d.SpKonsy='N'
				GROUP BY joano
				HAVING djosaldok>0
				ORDER BY a.BLANo ASC, a.BLTgl ASC)");
		}

	//Posting BL Konsy Kode Juoto (Q)
		function posting_blkonsy(){
			$bln = $this->input->post("tgl");
			$thn = $this->input->post("thn");
			$tgl = $thn.$bln;
			if($tgl<202204){
				$ppn='1.1';
			}else{
				$ppn='1.11';
			}

	//Retur Jual Tanpa Referensi
			$q = $this->db->query("SELECT a.BiTgl, a.BiANo, a.BiInvoice, SUM(b.DBiQty*c.HPPAve) tothpp, 
				ROUND(SUM(b.DBiQty*c.HPPAve/IF(f.PdPPN='Y',1,".$ppn.")),2) totdpp, 
					ROUND(SUM(b.DBiQty*c.HPPAve) - ROUND(SUM(b.DBiQty*c.HPPAve/IF(f.PdPPN='Y',1,".$ppn.")),2),2) totppn, d.SpPKP,
					SUM(b.DBiTotNet) tot, SUM(b.DBiTotNet)-SUM(b.DBiQty*c.HPPAve) selisih FROM trblkonsy a 
					LEFT JOIN detblkonsy b ON a.BiANo=b.BiANo
					LEFT JOIN mssupp d ON d.SpANo=a.SpANo
					LEFT JOIN hishpp c ON c.PdANo=b.PdANo AND c.Periode='".substr($tgl,2,4)."'
					LEFT JOIN msprod f ON f.PdANo=b.PdANo
					WHERE LEFT(a.BiTgl,6)='$tgl'
					GROUP BY a.BiANo
					ORDER BY a.BiANo ASC, a.BiTgl ASC
					")->result();

				foreach ($q as $row) {
					$this->seq = 0;
					$JoANo = substr($row->BiTgl,2,6).$row->BiANo;
					$JoANo = str_replace("-BM", "-BL", $JoANo);
					$JoANo = str_replace("-PO", "-BL", $JoANo);
			//insert trjuoto
					$data = array(
						'JoANo' => $JoANo, 
						'JoTgl' => $row->BiTgl, 
						'JoKet' => "BL Konsy : ".$row->BiANo
					);
					$this->db->insert("trjuoto",$data);
			//insert acp bl putus (D)
					if ($row->SpPKP=='Y') {
						$this->insert_detjuoto($JoANo,get_accjuoto("QD1"),$row->totdpp,0);
						$this->insert_detjuoto($JoANo,get_accjuoto("QD3"),$row->totppn,0);
					} else {
						$this->insert_detjuoto($JoANo,get_accjuoto("QD1"),$row->tothpp,0);
					}
			//insert acp bl putus (K)
					$this->insert_detjuoto($JoANo,get_accjuoto("QK1"),0,$row->tot);
					if ($row->selisih>0) {
				//insert acp selisih hpp (D)
						$this->insert_detjuoto($JoANo,get_accjuoto("QD2"),abs($row->selisih),0);
					} elseif ($row->selisih<0){
				//insert acp selisih hpp (K)
						$this->insert_detjuoto($JoANo,get_accjuoto("QK2"),0,abs($row->selisih));
					}
				}
			}

	//Posting Retur Beli Kode Juoto (R)
			function posting_rb(){
				$bln = $this->input->post("tgl");
				$thn = $this->input->post("thn");
				$tgl = $thn.$bln;
				if($tgl<202204){
					$ppn='1.1';
				}else{
					$ppn='1.11';
				}

		//Retur Jual Tanpa Referensi
				$q = $this->db->query("SELECT a.BKANo, b.RBKonsy, a.BKTgl, c.PdANo, f.SpPKP,
					SUM(c.DBKQty*e.HPPAve) tothpp, 
					SUM(c.DBKQty*d.DRBHrgSatNet) tot, 
					ROUND(SUM(c.DBKQty*d.DRBHrgSatNet/IF(g.PdPPN='Y',1,".$ppn.")),2) totdpp, 
						ROUND(SUM(c.DBKQty*d.DRBHrgSatNet) - ROUND(SUM(c.DBKQty*d.DRBHrgSatNet/IF(g.PdPPN='Y',1,".$ppn.")),2),2) totppn,
						(SUM(c.DBKQty*d.DRBHrgSatNet)-SUM(c.DBKQty*e.HPPAve)) selisih 
						FROM trbkrefrb a
						LEFT JOIN trretb b ON LEFT(a.BKANo,15)=b.RBANo
						LEFT JOIN detbkrefrb c ON a.BKANo=c.BKANo
						LEFT JOIN detretb d ON b.RBANo=d.RBANo AND c.DBKSeq=d.DRBSeq
						LEFT JOIN mssupp f ON f.SpANo=b.SpANo
						LEFT JOIN hishpp e ON e.PdANo=d.PdANo AND e.Periode='".substr($tgl,2,4)."'
						LEFT JOIN msprod g ON g.PdANo=c.PdANo
						WHERE LEFT(a.BKTgl,6)='$tgl'
						AND b.RBKonsy='N'
						GROUP by a.BKANo
						ORDER BY a.BKANo ASC, a.BKTgl ASC
						")->result();

					foreach ($q as $row) {
						$this->seq = 0;
						$JoANo = substr($row->BKTgl,2,6).$row->BKANo;
			//insert trjuoto
						$data = array(
							'JoANo' => $JoANo, 
							'JoTgl' => $row->BKTgl, 
							'JoKet' => "Retur Beli : ".$row->BKANo
						);
						$this->db->insert("trjuoto",$data);
			//insert acp retur beli (D)
						$this->insert_detjuoto($JoANo,get_accjuoto("RD1"),$row->tothpp,0);
			//insert acp retur beli (K)
						if ($row->SpPKP=='Y') {
							$this->insert_detjuoto($JoANo,get_accjuoto("RK1"),0,$row->totdpp);
							$this->insert_detjuoto($JoANo,get_accjuoto("RK3"),0,$row->totppn);
						} else {
							$this->insert_detjuoto($JoANo,get_accjuoto("RK1"),0,$row->tot);
						}
						if ($row->selisih>0) {
				//insert acp selisih hpp (D)
							$this->insert_detjuoto($JoANo,get_accjuoto("RD2"),abs($row->selisih),0);
						} elseif ($row->selisih<0){
				//insert acp selisih hpp (K)
							$this->insert_detjuoto($JoANo,get_accjuoto("RK2"),0,abs($row->selisih));
						}
					}
				}


	//Posting Pembayaran KB Kode Juoto (R)
				function posting_kb()
				{
					$bln = $this->input->post("tgl");
					$thn = $this->input->post("thn");
					$tgl = $thn.$bln;

		//Pembayaran Konta Bon
					$q = $this->db->query("SELECT c.KBANo, a.BKBANo, a.BKBTgl, b.AcPKd, (a.BKBRp-a.BKBKbl) byr, a.BKBBiaya FROM byrkb a
						LEFT JOIN mstpbyr b ON a.TBANo=b.TBANo
						LEFT JOIN trkb c ON LEFT(a.BKBANo,15)=c.KBANo
						WHERE LEFT(a.BKBTgl,6) = '$tgl'
						ORDER BY a.BKBANo ASC
						")->result();

					$tmp = "";
					foreach ($q as $row) {
						$JoANo = substr($row->BKBTgl,2,6).$row->KBANo."BYR";
			//insert trjuoto
						if ($tmp!=$JoANo) {
							$this->seq = 0;
							$data = array(
								'JoANo' => $JoANo, 
								'JoTgl' => $row->BKBTgl, 
								'JoKet' => "Bayar Kontrabon : ".$row->KBANo
							);												
							$this->db->insert("trjuoto",$data);
							$tmp = $JoANo;
						}
			//insert acp KB (D)
						$this->insert_detjuoto($JoANo,get_accjuoto("SD1"),$row->byr,0);
			//insert acp KB (K)
						$this->insert_detjuoto($JoANo,$row->AcPKd,0,$row->byr);
						if ($row->BKBBiaya>0) {
				//insert acp biaya (D)
							$this->insert_detjuoto($JoANo,get_accjuoto("SD2"),$row->BKBBiaya,0);
						} elseif ($row->BKBBiaya<0){
				//insert acp biaya (K)
							$this->insert_detjuoto($JoANo,get_accjuoto("SK1"),0,$row->BKBBiaya);
						}
					}

		//Posting Pengurangan harga pembelian (T) && Penambahan harga pembelian (T)
		//Posting Pengurangan harga Retur Beli (T) && Penambahan harga Retur Beli (T)
					$q = $this->db->query("SELECT a.KBANo, a.KBTgl, b.dkbjnsref, b.DKBHrgAdj FROM trkb a
						LEFT JOIN detkb b ON a.KBANo=b.KBANo
						WHERE LEFT(a.KBTgl,6)='$tgl'
						ORDER BY a.KBANo ASC, a.KBTgl ASC
						")->result();

					$tmp = "";
					foreach ($q as $row) {
						$ket = ""; $joket = ""; $accd = ""; $acck ="";
						if ($row->dkbjnsref=="B") {
							if ($row->DKBHrgAdj<0) {
								$ket = "SUBBL";
								$joket = "KB (Pengurangan Nilai Pembelian) : ";
								$accd = "TD1"; $acck = "TK1";
							} elseif ($row->DKBHrgAdj>0) {
								$ket = "ADDBL";
								$joket = "KB (Penambahan Nilai Pembelian) : ";
								$accd = "TD2"; $acck = "TK2";
							}
						} elseif ($row->dkbjnsref=="R") {
							if ($row->DKBHrgAdj<0) {
								$ket = "SUBRB";
								$joket = "KB (Pengurangan Nilai Retur Pembelian) : ";
								$accd = "TD3"; $acck = "TK3";
							} elseif ($row->DKBHrgAdj>0) {
								$ket = "ADDRB";
								$joket = "KB (Penambahan Nilai Retur Pembelian) : ";
								$accd = "TD4"; $acck = "TK4";
							}
						}
						if ($ket!="") {
							$JoANo = substr($row->KBTgl,2,6).$row->KBANo.$ket;
				//insert trjuoto

							if ($tmp!=$JoANo) {
								$this->seq = 0; 
								$data = array(
									'JoANo' => $JoANo, 
									'JoTgl' => $row->KBTgl, 
									'JoKet' => $joket.$row->KBANo
								);
								$this->db->insert("trjuoto",$data);
								$tmp = $JoANo;
							}
				//insert acp (D)
							$this->insert_detjuoto($JoANo,get_accjuoto($accd),abs($row->DKBHrgAdj),0);
				//insert acp (K)
							$this->insert_detjuoto($JoANo,get_accjuoto($acck),0,abs($row->DKBHrgAdj));
						}
					}
				}

	//Posting Penyesuaian Stok (U)
				function posting_pystok()
				{
					$bln = $this->input->post("tgl");
					$thn = $this->input->post("thn");
					$tgl = $thn.$bln;

		//Penyesuaian Stok
		//trjuoto
					$this->db->query("INSERT INTO trjuoto (JoANo, JoTgl, JoKet) SELECT joano, PyTgl, joket FROM 
						(SELECT CONCAT(SUBSTR(a.PyTgl,3,6),a.PyANo,IF((b.DPyQty*c.HPPAve)>0,'ADD','SUB')) joano, a.PyTgl,
							CONCAT(IF((b.DPyQty*c.HPPAve)>0,'Peny.Stok (Bertambah) : ','Peny.Stok (Berkurang) : '),a.PyANo) joket,
							((b.DPyQty*c.HPPAve)) saldo
							FROM trpenystok a
							LEFT JOIN detpenystok b ON a.PyANo=b.PyANo
							LEFT JOIN hishpp c ON b.PdANo=c.PdANo AND c.Periode='".substr($tgl,2,4)."'
							WHERE LEFT(a.PyTgl,6)='$tgl') a
							GROUP BY a.joano
							HAVING ABS(SUM(saldo))>0
							ORDER BY a.joano ASC"); 

		//insert acp (D)
						$this->db->query("INSERT INTO detjuoto (SELECT joano, djoseq, (SELECT acpkd FROM mssetjuoto WHERE SJoTrans=kd) accpkd, ABS(SUM(djosaldod)) djosaldod, 0 djosaldok FROM 
							(SELECT IF((b.DPyQty*c.HPPAve)>0,'UD1','UD2') kd, 
								CONCAT(SUBSTR(a.PyTgl,3,6),a.PyANo,IF((b.DPyQty*c.HPPAve)>0,'ADD','SUB')) joano, 1 djoseq, 
								((b.DPyQty*c.HPPAve)) djosaldod
								FROM trpenystok a
								LEFT JOIN detpenystok b ON a.PyANo=b.PyANo
								LEFT JOIN hishpp c ON b.PdANo=c.PdANo AND c.Periode='".substr($tgl,2,4)."'
								WHERE LEFT(a.PyTgl,6)='$tgl') a
								GROUP BY a.joano
								HAVING djosaldod>0
								ORDER BY a.joano ASC)");

		//insert acp (K)
							$this->db->query("INSERT INTO detjuoto (SELECT joano, djoseq, (SELECT acpkd FROM mssetjuoto WHERE SJoTrans=kd) accpkd, 0 djosaldod, ABS(SUM(djosaldok)) djosaldok FROM 
								(SELECT IF((b.DPyQty*c.HPPAve)>0,'UK1','UK2') kd, 
									CONCAT(SUBSTR(a.PyTgl,3,6),a.PyANo,IF((b.DPyQty*c.HPPAve)>0,'ADD','SUB')) joano, 2 djoseq, 
									((b.DPyQty*c.HPPAve)) djosaldok
									FROM trpenystok a
									LEFT JOIN detpenystok b ON a.PyANo=b.PyANo
									LEFT JOIN hishpp c ON b.PdANo=c.PdANo AND c.Periode='".substr($tgl,2,4)."'
									WHERE LEFT(a.PyTgl,6)='$tgl') a
									GROUP BY a.joano
									HAVING djosaldok>0
									ORDER BY a.joano ASC)");
							}

							function posting_trfgir(){
								$bln = $this->input->post("tgl");
								$thn = $this->input->post("thn");
								$tgl = $thn.$bln;
//insert trjuoto GIRO KELUAR
								$this->db->query("REPLACE INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(a.GiNo) joano,a.GiTglCair jotgl, CONCAT(a.GiNo, 'Cair Giro Keluar') joket from trgiro a
									INNER JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'
									and a.GiJns='K'");

//insert trjuoto GIRO MASUK
								$this->db->query("REPLACE INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(a.GiNo) joano,a.GiTglCair jotgl, CONCAT(a.GiNo, 'Cair Giro Masuk') joket from trgiro a
									INNER JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'
									and a.GiJns='M'");
// masuk debet
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.GiNo) joano,1 seq, b.AcPKd, a.GiRp djosaldod, 0 djosaldok from trgiro a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'
									and a.GiJns='M'
									GROUP BY a.GiNo
									ORDER BY a.GiTglCair,a.GiNo)");

// masuk Kredit
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.GiNo) joano,1 seq, '".get_accjuoto("VK1")."', 0 djosaldod, a.GiRp djosaldok from trgiro a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'
									and a.GiJns='M'
									GROUP BY a.GiNo
									ORDER BY a.GiTglCair,a.GiNo)");

// keluar debet
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.GiNo) joano,1 seq, '".get_accjuoto("VD1")."', a.GiRp djosaldod, 0 djosaldok from trgiro a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'
									and a.GiJns='K'
									GROUP BY a.GiNo
									ORDER BY a.GiTglCair,a.GiNo)");

// keluar Kredit
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.GiNo) joano,1 seq, b.AcPKd ,0 djosaldod, a.GiRp djosaldok from trgiro a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'
									and a.GiJns='K'
									GROUP BY a.GiNo
									ORDER BY a.GiTglCair,a.GiNo)");

	// transfer

	//insert trjuoto transfer Masuk
								$this->db->query("REPLACE INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(a.TfANo) joano,a.TfTgl jotgl, CONCAT(a.TfANo, ' Cair Transfer Masuk') joket from trtransfer a
									INNER JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'
									and TfJns='M'");

	//insert trjuoto transfer keluar
								$this->db->query("REPLACE INTO trjuoto (JoANo, JoTgl, JoKet) SELECT CONCAT(a.TfANo) joano,a.TfTgl jotgl, CONCAT(a.TfANo, ' Cair Transfer Keluar') joket from trtransfer a
									INNER JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'
									and TfJns='K'");

	// masuk debet
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.TfANo) joano,1 seq, b.AcPKd, a.TfRp djosaldod, 0 djosaldok from trtransfer a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'
									and a.TfJns='M'
									GROUP BY a.TfANo
									ORDER BY a.TfTgl,a.TfANo)");

// masuk Kredit
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.TfANo) joano,1 seq, '".get_accjuoto("VK2")."',0 djosaldod, a.TfRp djosaldok from trtransfer a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'
									and a.TfJns='M'
									GROUP BY a.TfANo
									ORDER BY a.TfTgl,a.TfANo)");

// keluar debet
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.TfANo) joano,1 seq, '".get_accjuoto("VD2")."', a.TfRp djosaldod, 0 djosaldok from trtransfer a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'
									and a.TfJns='K'
									GROUP BY a.TfANo
									ORDER BY a.TfTgl,a.TfANo)");

// keluar Kredit
								$this->db->query("REPLACE INTO detjuoto (SELECT CONCAT(a.TfANo) joano,1 seq, b.AcPKd ,0 djosaldod, a.TfRp djosaldok from trtransfer a
									left JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'
									and a.TfJns='K'
									GROUP BY a.TfANo
									ORDER BY a.TfTgl,a.TfANo)");
							}

							function posting_trfgir__()
							{
								$bln = $this->input->post("tgl");
								$thn = $this->input->post("thn");
								$tgl = $thn.$bln;
		//Pencairan Giro Masuk/Keluar
								$q = $this->db->query("SELECT a.GiNo, a.GiJns, a.GiTglCair, a.GiRp, a.GiUsed, b.AcPKd from TrGiro a
									INNER JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.GiTglCair,6)='$tgl'")->result();
		//Pencairan Giro Masuk/Keluar
								foreach ($q as $row) {
									$this->seq = 0;
									$JoANo = substr($row->GiTglCair,2,6).$row->GiNo;
									$jns = ""; $accd = ""; $acck="";
									if ($row->GiJns=="M") {
										$jns = "Masuk";
										$accd = $row->AcPKd; 
										$acck = get_accjuoto("VK1");
									} elseif ($row->GiJns=="K") {
										$jns = "Keluar";
										$accd = get_accjuoto("VD1"); 
										$acck = $row->AcPKd;
									}
			//insert trjuoto
									$data = array(
										'JoANo' => $JoANo, 
										'JoTgl' => $row->GiTglCair, 
										'JoKet' => "Cair Giro $jns : ".$row->GiNo
									);
									$this->db->insert("trjuoto",$data);
			//insert acp (D)
									$this->insert_detjuoto($JoANo,$accd,$row->GiUsed,0);
			//insert acp (K)
									$this->insert_detjuoto($JoANo,$acck,0,$row->GiUsed);
								}

		//Pencairan Transfer Masuk/Keluar
								$q = $this->db->query("SELECT a.TfANo, a.TfJns, a.TfTgl, a.TfRp, a.TfUsed, b.AcPKd from trtransfer a
									INNER JOIN msbank b ON a.BnANo=b.BnANo
									WHERE LEFT(a.TfTgl,6)='$tgl'")->result();
		//Pencairan Transfer Masuk/Keluar
								foreach ($q as $row) {
									$this->seq = 0;
									$JoANo = substr($row->TfTgl,2,6).$row->TfANo;
									$jns = ""; $accd = ""; $acck="";
									if ($row->TfJns=="M") {
										$jns = "Masuk";
										$accd = $row->AcPKd; 
										$acck = get_accjuoto("VK2");
									} elseif ($row->TfJns=="K") {
										$jns = "Keluar";
										$accd = get_accjuoto("VD2"); 
										$acck = $row->AcPKd;
									}
			//insert trjuoto
									$data = array(
										'JoANo' => $JoANo, 
										'JoTgl' => $row->TfTgl, 
										'JoKet' => "Cair Transfer $jns : ".$row->TfANo
									);
									$this->db->insert("trjuoto",$data);
			//insert acp (D)
									$this->insert_detjuoto($JoANo,$accd,$row->TfRp,0);
			//insert acp (K)
									$this->insert_detjuoto($JoANo,$acck,0,$row->TfRp);
								}
							}

							function posting_laba_rugi()
							{
								$bln = $this->input->post("tgl");
								$thn = $this->input->post("thn");
								$tgl = $thn.$bln;
								$thn_sblm = $thn-1;
								$thn_sblm1=$thn_sblm."01";
								$thn_sblm2=$thn_sblm."12";

								

								$tahunan = $this->db->query("select sum(total) total FROM (
									SELECT sum(b.DJoSaldoK)-sum(b.DJoSaldoD) total 
									from trjuoto a
									left join detjuoto b on a.JoANo=b.JoANo
									where b.AcPKd='5210000100'
									and LEFT(a.JoTgl,6) between '$thn_sblm1' and '$thn_sblm2'
									union all 
									SELECT sum(b.DJmSaldoK)-sum(b.DJmSaldoD) total
									from trjuman a
									left join detjuman b on a.JmANo=b.JmANo
									where b.AcPKd='5210000100'
									and LEFT(a.JmTgl,6) between '$thn_sblm1' and '$thn_sblm2'
									union all
									SELECT total from (SELECT sum(a.DJoSaldoK)-sum(a.DJoSaldoD) total, CONCAT('20',RIGHT(JoANo,4)) periode
									from laba_berjalan a) z
									where periode between '$thn_sblm1' and '$thn_sblm2') a")->row();

		// laba berjalan
								$row = $this->db->query("SELECT 'LR' lr, IFNULL(SUM(K),0)-IFNULL(SUM(D),0) total FROM (
									SELECT a.AcPKd, a.AcPNm, b.AcSNm, SUM(d.DJmSaldoD) D, SUM(d.DJmSaldoK) K FROM msaccper a
									LEFT JOIN msaccsub b ON LEFT(a.AcPKd,5)=b.AcSKd
									LEFT JOIN msaccgrp c ON LEFT(b.AcSKd,2)=c.AcGKd
									LEFT JOIN detjuman d ON d.AcPKd=a.AcPKd
									LEFT JOIN trjuman e ON e.JmANo=d.JmANo 
									WHERE LEFT(e.JmTgl,6)='$tgl'
									GROUP BY a.AcPKd
									UNION ALL
									SELECT a.AcPKd, a.AcPNm, b.AcSNm, SUM(e.DJoSaldoD) D, SUM(e.DJoSaldoK) K FROM msaccper a
									LEFT JOIN msaccsub b ON LEFT(a.AcPKd,5)=b.AcSKd
									LEFT JOIN msaccgrp c ON LEFT(b.AcSKd,2)=c.AcGKd
									LEFT JOIN detjuoto e ON e.AcPKd=a.AcPKd
									LEFT JOIN trjuoto f ON f.JoANo=e.JoANo 
									WHERE LEFT(f.JoTgl,6)='$tgl'
									GROUP BY a.AcPKd) a 
								RIGHT JOIN mssetlr b ON LEFT(a.AcPKd,5)=b.AcSKd 
								LEFT JOIN msaccsub c ON b.AcSKd=c.AcSKd
								LEFT JOIN msaccgrp d ON d.AcGKd=LEFT(b.AcSKd,2)")->row();

								$lr = $row->total;
		//insert tr laba berjalan
								$data = array(
									'JoANo' => "L_R_BERJALAN".substr($tgl,2,4),
									'JoTgl' => $tgl."01",
									'JoKet' => "Laba/Rugi Berjalan",
								);
								$this->db->insert("trjuoto",$data);
								if (substr(strval($lr), 0, 1) == "-") {
									if ($bln=="01") {
										$this->insert_detjuoto("L_R_BERJALAN".substr($tgl,2,4),get_accjuoto("LRJ"),abs($lr),0);
										$this->insert_detjuoto("L_R_BERJALAN".substr($tgl,2,4),get_accjuoto("LRJ"),abs($tahunan->total),0);
									} else {
										$this->insert_detjuoto("L_R_BERJALAN".substr($tgl,2,4),get_accjuoto("LRJ"),abs($lr),0);
									}
								}else{
									if ($bln=="01") {
										$this->insert_detjuoto("L_R_BERJALAN".substr($tgl,2,4),get_accjuoto("LRJ"),abs($tahunan->total),abs($lr));
									}else{
										$this->insert_detjuoto("L_R_BERJALAN".substr($tgl,2,4),get_accjuoto("LRJ"),0,abs($lr));
									}
								}
		// laba tahunan
								if ($bln=="01") {
									$data = array(
										'JoANo' => "L_R_TAHUNAN".substr($tgl,2,4),
										'JoTgl' => $tgl."01",
										'JoKet' => "Laba/Rugi Tahunan",
									);
									$this->db->insert("trjuoto",$data);
									$this->insert_detjuoto("L_R_TAHUNAN".substr($tgl,2,4),get_accjuoto("LRT"),0,abs($tahunan->total));
								}
								
							}

							function hitung_saldo(){
								$bln = $this->input->post("tgl");
								$thn = $this->input->post("thn");
								$tgl = $thn.$bln;
								$this->db->query("DELETE from posaccper where periode='$tgl'");
								$this->db->query("DELETE from posaccgrp where periode='$tgl'");
								$this->db->query("DELETE from posaccsub where periode='$tgl'");

								$this->db->query("INSERT INTO posaccper (SELECT a.AcPKd,a.AcPNm,b.DJoSeq,'N',IFNULL(SUM(d),0) d,IFNULL(SUM(k),0) k, '$tgl' periode FROM msaccper a
									left join
									(SELECT a.AcPKd,a.DJoSeq,f.AcPNm, a.DJoSaldoD d, a.DJoSaldoK k FROM detjuoto a
										LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
										LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
										LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
										LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
										WHERE left(b.JoTgl,6)='$tgl'
										UNION ALL
										SELECT a.AcPKd,a.DJmSeq,f.AcPNm, a.DJmSaldoD, a.DJmSaldoK FROM detjuman a
										LEFT JOIN trjuman b ON a.JmANo=b.JmANo
										LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
										LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
										LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
										WHERE left(b.JmTgl,6)='$tgl'
										) b on a.AcPKd=b.AcPKd
									GROUP BY a.AcPKd)");

								$this->db->query("INSERT INTO posaccgrp (
									SELECT AcGKd, AcGNm, AcGSeq, AcGNL, AcGDK, AcGLock, '$tgl' periode FROM msaccgrp)");

								$this->db->query("INSERT INTO posaccsub (
									SELECT AcSKd, AcSNm, AcSSeq, AcSDK, AcSLock, '$tgl' periode FROM msaccsub)");

							}

							function cek_neraca_old() {
								$bln = $this->input->post("tgl");
								$thn = $this->input->post("thn");
								$tgl = $thn.$bln;

								$d = $this->db->query("SELECT ROUND((SUM(IFNULL(D,0))-SUM(IFNULL(K,0)))) k
									FROM msaccgrp a 
									LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
									LEFT JOIN
									(SELECT b.AcSKd, a.AcGNm, b.AcSNm, SUM(c.DJmSaldoD) D, SUM(c.DJmSaldoK) K FROM msaccgrp a
										LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
										LEFT JOIN detjuman c ON b.AcSKd=LEFT(c.AcPKd,5)
										LEFT JOIN trjuman d ON d.JmANo=c.JmANo
										WHERE a.AcGDK='D' AND a.AcGNL='N'
										AND LEFT(d.JmTgl,6)<='$tgl'
										GROUP BY b.AcSKd
										UNION ALL
										SELECT b.AcSKd, a.AcGNm, b.AcSNm, SUM(c.DJoSaldoD) D, SUM(c.DJoSaldoK) K FROM msaccgrp a
										LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
										LEFT JOIN detjuoto c ON b.AcSKd=LEFT(c.AcPKd,5)
										LEFT JOIN trjuoto d ON d.JoANo=c.JoANo
										WHERE a.AcGDK='D' AND a.AcGNL='N' 
										AND LEFT(d.JoTgl,6)<='$tgl'
										GROUP BY b.AcSKd) c ON b.AcSKd=c.AcSKd
									WHERE a.AcGDK='D' AND a.AcGNL='N'")->row();

								$k = $this->db->query("SELECT ROUND((SUM(IFNULL(D,0))-SUM(IFNULL(K,0)))) k
									FROM msaccgrp a 
									LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
									LEFT JOIN
									(SELECT b.AcSKd, a.AcGNm, b.AcSNm, SUM(c.DJmSaldoD) D, SUM(c.DJmSaldoK) K FROM msaccgrp a
										LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
										LEFT JOIN detjuman c ON b.AcSKd=LEFT(c.AcPKd,5)
										LEFT JOIN trjuman d ON d.JmANo=c.JmANo
										WHERE a.AcGDK='K' AND a.AcGNL='N'
										AND LEFT(d.JmTgl,6)<='$tgl'
										GROUP BY b.AcSKd
										UNION ALL
										SELECT b.AcSKd, a.AcGNm, b.AcSNm, SUM(c.DJoSaldoD) D, SUM(c.DJoSaldoK) K FROM msaccgrp a
										LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
										LEFT JOIN detjuoto c ON b.AcSKd=LEFT(c.AcPKd,5)
										LEFT JOIN trjuoto d ON d.JoANo=c.JoANo
										WHERE a.AcGDK='K' AND a.AcGNL='N' 
										AND LEFT(d.JoTgl,6)<='$tgl'
										GROUP BY b.AcSKd) c ON b.AcSKd=c.AcSKd
									WHERE a.AcGDK='K' AND a.AcGNL='N'")->row();
								if (abs($d->k)-abs($k->k) > 1) {
									$data = array(
										'status' => "no", 
										'D' => $d->k, 
										'K' => $k->k,
										'ket' => $this->cek_neraca_balance(), 
									);
								}else{
									$data = array(
										'status' => "ok", 
										'D' => $d->k, 
										'K' => $k->k, 
										'ket' => "",
									);
								}
								echo json_encode($data);
							}

							function cek_neraca() {
								$bln = $this->input->post("tgl");
								$thn = $this->input->post("thn");
								$tgl = $thn.$bln;

								$d = $this->db->query("SELECT round(SUM(IFNULL(a.saldoD,0))-SUM(IFNULL(a.saldoK,0))) total 
									from posaccper a
									LEFT JOIN posaccsub b on left(a.AcPKd,5)=b.AcSKd AND b.periode='$tgl'
									LEFT JOIN posaccgrp c on LEFT(b.AcSKd,2)=c.AcGKd AND c.periode='$tgl'
									WHERE c.AcGDK='D'
									AND c.AcGNL='N'
									AND a.periode<=$tgl")->row();

								$k = $this->db->query("SELECT round(SUM(IFNULL(a.saldoD,0))-SUM(IFNULL(a.saldoK,0))) total 
									from posaccper a
									LEFT JOIN posaccsub b on left(a.AcPKd,5)=b.AcSKd AND b.periode='$tgl'
									LEFT JOIN posaccgrp c on LEFT(b.AcSKd,2)=c.AcGKd AND c.periode='$tgl'
									WHERE c.AcGDK='K'
									AND c.AcGNL='N'
									AND a.periode<=$tgl")->row();
								if (abs($d->total)-abs($k->total) > 1) {
									$data = array(
										'status' => "no", 
										'D' => $d->total, 
										'K' => $k->total,
										'ket' => $this->cek_neraca_balance(), 
									);
								}else{
									$data = array(
										'status' => "ok", 
										'D' => $d->total, 
										'K' => $k->total, 
										'ket' => "",
									);
								}
								echo json_encode($data);
							}

							function show_in_db() {
								$time = $this->input->post('time');
								if($time!='000000') {
									$data = [
										'setano' =>	'pos_db',
										'setchar'=>	$time
									];
									$q = $this->db->where('setano', 'pos_db')->get('mssetprog')->result();
									if(sizeof($q)>0) {
										$this->db->where('setano', 'pos_db')->update('mssetprog', $data);
									} else {
										$this->db->insert('mssetprog', $data);
									}
								}
							}

							private function cek_neraca_balance()
							{
								$ket = "";
								$cek = $this->db->query("SELECT * FROM (
									SELECT a.JmANo, ROUND(SUM(a.DJmSaldoD),2) D, ROUND(SUM(a.DJmSaldoK),2) K, 
									ROUND(SUM(a.DJmSaldoD),2)-ROUND(SUM(a.DJmSaldoK),2) sts 
									FROM detjuman a
									GROUP BY a.JmANo
									HAVING ROUND(D)!=ROUND(K)
									UNION ALL
									SELECT a.JoANo, ROUND(SUM(a.DJoSaldoD),2) D, ROUND(SUM(a.DJoSaldoK),2) K, 
									ROUND(SUM(a.DJoSaldoD),2)-ROUND(SUM(a.DJoSaldoK),2) sts 
									FROM detjuoto a
									GROUP BY a.JoANo
									HAVING (D)!=(K)) a
								WHERE jmano NOT LIKE 'L_R_BERJALAN%' 
								AND jmano NOT LIKE 'L_R_TAHUNAN%' 
								AND abs(ROUND(sts))!=0")->result();
								if (count($cek)>0) {
									$ket .= "Neraca tidak balance, cek manual jurnal dibawah ini : <br>";
									foreach ($cek as $row) {
										$ket .= "<strong>".$row->JmANo."</strong> Selisih ".rp($row->sts)."<br>";
									}
								} 
								return $ket;
							}

							function kunci_periode()
							{
								if (!$this->input->is_ajax_request()) {
									exit('No direct script access allowed');
								}
								$cklock = $this->input->post("cklock");
								$thn_lock = $this->input->post("thn_lock");
								$bln_lock = $this->input->post("bln_lock");

								if ($cklock=="Y") {
									$cek = $this->db->query("UPDATE mssetprog SET setchar='".$thn_lock.$bln_lock."' WHERE setano='lock'");
									if ($cek) {
										$this->Log_model->log("LOCK PERIODE $bln_lock $thn_lock");
										echo "ok";
									} else {
										echo "500";
									}
								} else {
									echo "N";
								}
							}

							function is_close_lock($value='')
							{
								if (!$this->input->is_ajax_request()) {
									exit('No direct script access allowed');
								}

								$thn = $this->input->post("thn");
								$bln = $this->input->post("bln");
								if ($thn.$bln<=getconfig('lock')) {
									echo "Periode $thn/$bln sudah dikunci";
								} elseif ($thn.$bln<=getconfig('close')) {
									echo "Periode $thn/$bln sudah diclosing";
								} else {
									echo "ok";
								}
							}

							function close_periode()
							{
								if (!$this->input->is_ajax_request()) {
									exit('No direct script access allowed');
								}
								$thn_close = $this->input->post("thn_close");
								$bln_close = $this->input->post("bln_close");

								$cek = $this->db->query("UPDATE mssetprog SET setchar='".$thn_close.$bln_close."' WHERE setano='close'");
								if ($cek) {
									$this->Log_model->log("CLOSE PERIODE $bln_close $thn_close");
									echo "ok";
								} else {
									echo "500";
								}
							}

						}

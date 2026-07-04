<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Home extends CI_Controller {
	function __construct()

	{

		parent::__construct();
		$this->load->model(['login_m', 'home_model']);
		cek_session();
	}
	public function index() {
				//cek last kontrabon
		$this->db->select('*');
		$this->db->from('mssetprog');
		$this->db->where('setano','last_kontrabon');
		$confKontrabon=$this->db->get()->row();
		$tglcek=date('Ymd')-1;
		
		// if($confKontrabon->setchar!=date('Ymd')){
		// 	$url = 'http://supplier.qhomemart.com/apisupplier/datatagihan/'.(string)$tglcek;
		// 	$curl = curl_init();
		// 	curl_setopt_array($curl, array(
		// 		CURLOPT_URL => $url,
		// 		CURLOPT_RETURNTRANSFER => true,
		// 		CURLOPT_ENCODING => '',
		// 		CURLOPT_MAXREDIRS => 10,
		// 		CURLOPT_TIMEOUT => 0,
		// 		CURLOPT_FOLLOWLOCATION => true,
		// 		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		// 		CURLOPT_CUSTOMREQUEST => 'GET',
		// 	));
		// 	$response = curl_exec($curl);
		// 	curl_close($curl);
			
		// 	$dtTagihanSuplier=json_decode($response);
		// 	if(isset($dtTagihanSuplier->status)){
		// 		foreach ($dtTagihanSuplier->data as $keyTagihan => $valTagihan) {
		// 			$this->db->select('*');
		// 			$this->db->from('trtagihan');
		// 			$this->db->where(array('POANo'=>$valTagihan->POANo));
		// 			if($this->db->count_all_results()==0){
		// 				unset($valTagihan->TtStatus);
		// 				$this->db->insert('trtagihan',$valTagihan);
		// 			}
		// 		}
		// 		$this->db->where('setano','last_kontrabon');
		// 		$this->db->update('mssetprog',array('setchar'=>date('Ymd')));
		// 	}
			
		$this->_hitung_ulang_booking();
		// }
		$a = $this->db->query("SELECT COUNT(*) jml FROM trso WHERE SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')")->row();
		$b = $this->db->query("SELECT IFNULL(SUM(BSORp-BSOKbl),0) jmlhrini FROM byrso WHERE BSOTgl=DATE_FORMAT(NOW(),'%Y%m%d')")->row();
		$c = $this->db->query("SELECT IFNULL(SUM(BSORp-BSOKbl),0) jmlkmrin FROM byrso WHERE BSOTgl=DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 DAY),'%Y%m%d')")->row();
		$d = $this->db->query("SELECT c.PdNm,COUNT(b.PdANo) jml FROM trso a
			LEFT JOIN detso b on a.SOANo=b.SOANo
			LEFT JOIN msprod c on c.PdANo=b.PdANo
			WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')
			and c.PdJasa='N'
			GROUP BY a.SOANo
			ORDER BY jml DESC
			LIMIT 1")->row();
		$e = $this->db->query("SELECT c.PdNm,COUNT(b.PdANo) jml FROM trso a
			LEFT JOIN detso b on a.SOANo=b.SOANo
			LEFT JOIN msprod c on c.PdANo=b.PdANo
			WHERE a.SOTgl=DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 DAY),'%Y%m%d')
			and c.PdJasa='N'
			GROUP BY a.SOANo
			ORDER BY jml DESC
			LIMIT 1")->row();
		$f = $this->db->query("SELECT a.SOANo,COUNT(a.CsANo) jml FROM trso a
			WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')
			AND a.CsANo!='0000437'")->row();
		$g = $this->db->query("SELECT a.SOANo,COUNT(a.CsANo) jml FROM trso a
			WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')
			AND a.CsANo='0000437'")->row();
		$h = $this->db->query("SELECT COUNT(*) jml FROM mscust WHERE CsTglJoinMb = DATE_FORMAT(NOW(),'%Y%m%d')")->row();
		$data = array(
			'title' => "HOME - QHOMEMART",
			'totbyr_kemarin' => isset($c->jmlkmrin)? $c->jmlkmrin:"", 
			'totbyr_hariini' => isset($b->jmlhrini)? $b->jmlhrini:"", 
			'jmltr' 		 => isset($a->jml)? $a->jml:"", 
			'larisjml'		 => isset($d->jml)? $d->jml:"", 
			'laris'		 	 => isset($d->PdNm)? $d->PdNm:"", 
			'larisjmlkmrn'	 => isset($e->jml)? $e->jml:"", 
			'lariskmrn'		 => isset($e->PdNm)? $e->PdNm:"", 
			'umum'			 => isset($g->jml)? $g->jml:"", 
			'member'		 => isset($f->jml)? $f->jml:"", 
			'newmember'		 => isset($h->jml)? $h->jml:"", 
			'ktg'			 => $this->db->query("SELECT KtgANo, KtgNm FROM msktgprod WHERE KtgLock!='Y' ORDER BY KtgANo ASC")->result()
		);
		//$this->curlPostRequest($data);
		$this->load->view('template', $data);
		$this->load->view('konten', $data);
		$this->load->view('footer');
	}
		//put data api to deploy on mobile dashboard_qhomepro apps
	// public function curlPostRequest($loadData)
	// {
	// 	$curl = curl_init();
	// 	curl_setopt_array(
	// 		$curl,
	// 		array(
	// 			CURLOPT_URL => 'https://supplier.qhomemart.com/apisupplier/update_data_dashboard/1',
	// 			CURLOPT_RETURNTRANSFER => true,
	// 			CURLOPT_ENCODING => '',
	// 			CURLOPT_MAXREDIRS => 10,
	// 			CURLOPT_TIMEOUT => 0,
	// 			CURLOPT_FOLLOWLOCATION => true,
	// 			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	// 			CURLOPT_CUSTOMREQUEST => 'POST',
	// 			CURLOPT_POSTFIELDS => json_encode($loadData),
	// 			CURLOPT_HTTPHEADER => array(
	// 				'Content-Type: application/json'
	// 			),
	// 		)
	// 	);
	// 	curl_exec($curl);
	// 	sleep(5);
	// 	curl_exec($curl);
	// 	curl_close($curl);
	// 	        //echo $response;
	// }
	public function setconses(){
		$session_data	= array 
		(
			$this->input->post('key') => $this->input->post('val'),
		);
		$this->session->set_userdata($session_data);
	}
	public function data_ktg($init=0) {
				// $tgl = '20190807';
		$tgl = date('Ymd');
		$ktg = $this->input->post("ktg");
		$chart_data = $this->omzet_query($tgl, $ktg, $init);
		echo json_encode($chart_data);
	}
	private function omzet_query($tgl, $ktg, $init=0) {
		$ktgnm = [];
		$daterange = 7;	$r = $daterange-1;
		$tglstart = date('Ymd', strtotime("-$r days", strtotime($tgl)));
		$kondisi = "";
		if($init!=1) {
			$kondisi .= "WHERE (";
			foreach ($ktg as $row) {
				$kondisi .= "b.KtgANo='".$row."' OR ";
			}
			$kondisi .= "FALSE)";
		}
		$q = "SELECT b.ktgano, b.ktgnm, a.SOTgl tgl, IFNULL(ROUND(SUM(a.DSOQty*a.DSOHrgSatNet),2), 0) id
		FROM (
			SELECT k.ktgano,t.SOCsNm, 'DO' jns,dd.DDOSeq,dd.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,td.DOTglBK AS SOTgl,td.DOANo AS SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet, dd.NoFaktur
			FROM trdo td
			LEFT JOIN detdo dd ON td.DOANo=dd.DOANo
			LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo
			LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
			LEFT JOIN detso d ON LEFT(td.DOANo,15)=d.SOANo AND d.PdANo=dd.PdANo AND d.DSOSeq=dd.DDOSeq
			LEFT JOIN msprod p ON p.PdANo=dd.PdANo
			LEFT JOIN mspdhrg hr ON hr.PdANo=p.PdANo
			LEFT JOIN mssupp s ON s.SpANo=p.SpANo
			LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno
			LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo
			LEFT JOIN msmerk m ON m.MrANo=p.MrANo
			WHERE td.DOTglBK<>''
			AND td.DOTglBK BETWEEN '$tglstart' AND '$tgl'
			AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
			UNION ALL
			SELECT k.ktgano,t.SOCsNm, 'POS' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,'' AS NoFaktur
			FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo
			LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
			LEFT JOIN msprod p ON p.PdANo=d.PdANo
			LEFT JOIN mspdhrg hr ON hr.PdANo=p.PdANo
			LEFT JOIN mssupp s ON s.SpANo=p.SpANo
			LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno
			LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo
			LEFT JOIN msmerk m ON m.MrANo=p.MrANo
			WHERE t.SOPOS='Y'
			AND t.SOTgl BETWEEN '$tglstart' AND '$tgl'
			UNION ALL
			SELECT k.ktgano,t.SOCsNm, 'RJ' jns,j.DRJSeq,j.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet, '' AS NoFaktur
			FROM trretj r 
			LEFT JOIN detretj j ON r.RJANo=j.RJANo
			LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
			LEFT JOIN msprod p ON p.PdANo=j.PdANo
			LEFT JOIN mspdhrg hr ON hr.PdANo=p.PdANo
			LEFT JOIN mssupp s ON s.SpANo=p.SpANo
			LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno
			LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo
			LEFT JOIN msmerk m ON m.MrANo=p.MrANo
			WHERE (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
			AND r.RJTglBM BETWEEN '$tglstart' AND '$tgl' 
			AND r.RJTglBM<>''
			UNION ALL
			SELECT k.ktgano,r.RJCsNm, 'RJTR' jns,j.DRJSeq,j.PdANo,p.PdNm,0,'',0,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,'' AS NoFaktur
			FROM trrjtr r 
			LEFT JOIN detrjtr j ON r.RJANo=j.RJANo
			LEFT JOIN msprod p ON p.PdANo=j.PdANo
			LEFT JOIN mspdhrg hr ON hr.PdANo=p.PdANo
			LEFT JOIN mssupp s ON s.SpANo=p.SpANo
			LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno
			LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo
			LEFT JOIN msmerk m ON m.MrANo=p.MrANo
			WHERE r.RJTglBM BETWEEN '$tglstart' AND '$tgl' 
			AND r.RJTglBM<>''
			UNION ALL
			SELECT k.ktgano,t.SOCsNm,'PO' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,'' AS NoFaktur
			FROM trporefso a
			LEFT JOIN detporefso b ON a.PSANo=b.PSANo
			LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo
			LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo AND d.DSOSeq=b.DPSSeq
			LEFT JOIN msprod p ON p.PdANo=b.PdANo
			LEFT JOIN mspdhrg hr ON hr.PdANo=p.PdANo
			LEFT JOIN mssupp s ON s.SpANo=p.SpANo
			LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno
			LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo
			LEFT JOIN msmerk m ON m.MrANo=p.MrANo
			LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'
			WHERE a.POTgl<>''
			AND a.POTgl BETWEEN '$tglstart' AND '$tgl'
			AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
			) a
		RIGHT JOIN msktgprod b ON a.ktgano=b.ktgano
		$kondisi
		GROUP BY a.ktgano, a.SOTgl ORDER BY a.SOTgl ASC, b.ktgano ASC";
		if($init==1) {
			$q = "SELECT ktgano, ktgnm, SUM(id) total FROM ($q) ok GROUP BY ktgano ORDER BY total DESC LIMIT 3";
			$data = $this->db->query($q)->result();
			foreach ($data as $k => $v) {
				$ktgnm[] = $v->ktgnm;
				$ktg[] = $v->ktgano;
			}
			$data = $this->omzet_query($tgl, $ktg, 2);
		} else {
			$data = $this->db->query($q)->result();
		}
		$chart_data = []; $ktgc = count($ktg);
		for ($i=0; $i < $daterange; $i++) {
			$c[] = tgl($tglstart); 
			$isi=1;
			foreach ($ktg as $a => $b) {
				$isi++;
				foreach ($data as $k => $v) {
					if($v->ktgano==$b && $v->tgl==$tglstart) {
						$c[] = intval($v->id);
					}
				}
				if(count($c)<$isi) { $c[] = 0; }
			}
			$tglstart = date('Ymd', strtotime('+1 days', strtotime($tglstart)));
			$chart_data[] = $c;
			$c = null;
		}
		return $init==2 ? $data : ['ktgano'=>$ktg, 'ktgnm'=>$ktgnm, 'data'=>$chart_data];
	}
	private function upload_foto()
	{
		$this->load->library('upload');
		$config = array(
			'upload_path' => "./kotak_saran/",
			'allowed_types' => "jpg|png|jpeg",
			'overwrite' => TRUE,
		);
		$new_name = $this->session->userdata('user_id')."_".time().$_FILES["userfiles"]['name'];
		$config['file_name'] = $new_name;
		$this->upload->initialize($config);
		$src_file = null;
		if($this->upload->do_upload('foto')){
			$upload_data = $this->upload->data();
			$file_name = $upload_data['file_name'];
			$src_file = "kotak_saran/".$file_name;
			return $src_file;
		}
		else{
			return "ERROR|".$this->upload->display_errors();
		}
	}
	public function feedback()
	{
		$data = array(
			'waktu' 	=> date('Y/m/d H:i:s'),
			'userid'	=> $this->input->post('userid'),
			'nama'		=> $this->input->post('nama'),
			'link'		=> $this->input->post('link'),
			'ip'		=> $this->input->post('ip'),
			'&nbsp;'		=> $this->input->post('&nbsp;'),
			'jenis'		=> $this->input->post('jenis'),
			'pesan'		=> $this->input->post('pesan'),
			'status'	=> 'N'
		);
		$foto = $this->upload_foto();
		$ex = explode("|", $foto);
		if($ex[0]!="ERROR"){
			$data['foto'] = $foto;
		}
		$this->db->insert('qapp_sr.kotak_saran',$data);
		$this->session->set_userdata('ks_msg','Terimakasih, Saran anda telah terkirim');
		redirect($data['link']);
	}
	public function saran_saya()
	{
		$usr = $this->session->userdata('user_id');
		$q = $this->db->get_where('qapp_sr.kotak_saran',array('userid' => $usr))->result();
		$data['saran'] = $q;
		$data['total_rows'] = count($q);
		$this->load->view('template');
		$this->load->view('feedback/feedback_list',$data);
		$this->load->view('footer');
	}
	public function kotak_saran()
	{
				// $usr = $this->session->userdata('user_id');
				// if ($usr=='001') {
		$q = $this->db->order_by('waktu','DESC')->get_where('qapp_sr.kotak_saran')->result();
		$data['saran'] = $q;
		$data['total_rows'] = count($q);
		$this->load->view('template');
		$this->load->view('feedback/feedback_admin_list',$data);
		$this->load->view('footer');
				// } else {
				// 	redirect(base_url());
				// }
	}
	public function balas_feedback()
	{
		$data = array(
			'ket'		=> $this->input->post('ket'),
			'status'	=> 'N'
		);
		if ($this->input->post('status')=='Y') {
			$data['status'] = 'Y';
		}
		$this->db->update('qapp_sr.kotak_saran',$data, array('id' => $this->input->post('id')));
		$this->session->set_userdata('ks_msg','Terimakasih, Balasan anda telah terkirim');
		redirect('home/kotak_saran');
	}
	function tomyisam() {
		$sql = "SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES
		WHERE TABLE_SCHEMA = 'admin_test' ";
		$rs = $this->db->query($sql)->result();
		foreach ($rs as $row) {
			$tbl = $row->TABLE_NAME;
			$sql = "ALTER TABLE admin_test.$tbl ENGINE=MyISAM";
			echo $sql."<br>";
			        //$this->db->query($sql);
		}
	}
	public function set_kodeaproval() {
		$usr = $this->session->userdata('user_id');
		$tr = array(
			'UsrANo' => $usr,
			'tanggal' => date('Ymd'),
			'kode' => acak(5),
		);
		$q = $this->db->query("select * from traprove where UsrANo='".$usr."' and tanggal='".date('Ymd')."'");
		if ($q->num_rows()==0) {
			$this->db->insert('traprove', $tr);
			echo $tr['kode'];
		}else{
			echo $q->row()->kode;
		}
	}
	public function get_top_five() {
		
		$r = [['a'=>'&nbsp;', 'b'=>''], ['a'=>'&nbsp;', 'b'=>''], ['a'=>'&nbsp;', 'b'=>''], ['a'=>'&nbsp;', 'b'=>''], ['a'=>'&nbsp;', 'b'=>'']];

		$tipe = $this->input->post('type');

		$kode = $this->input->post('kode');

		switch($kode) {

			case 'md':

			switch($tipe) {

				case 'title':

				$r = ['Produk Terlaris Hari ini', 'Slow Moving', 'PO yg belum Approve (Pending)', 'Supplier dengan Orderan Terbesar Per-Hari Ini', 'Hutang Suplier Terbesar (Berdasarkan BL)', 'TOP 10 Pembelian Supplier Bulan Ini','TOP 10 Penjualan Supplier Bulan Ini'];

				$d = ['home/detail/md1', 'home/detail/md2', 'po?det=y', 'home/detail/md4', 'home/detail/md5', 'rp?det=y', 'rptitik?det=y'];

				$r = [$r, $d];

				break;

				case '1': $r = $this->home_model->prod_terlaris(); break;

				case '2': $r = $this->home_model->slow_moving(); break;

				case '3': $r = $this->home_model->po_pending(); break;

				case '4': $r = $this->home_model->supp_order(); break;

				case '5': $r = $this->home_model->hutang_supp(); break;

				case '6': $r = $this->home_model->rp_pending(); break;

				case '7': $r = $this->home_model->rpkonsi_pending(); break;

				case '8': $r = $this->home_model->top_supp_beli(10); break;

				case '9': $r = $this->home_model->top_supp_jual(10); break;

			}

			break;

			case 'fin':

			switch($tipe) {

				case 'title':

				$r = ['Pendapatan Per-Kasir Hari Ini', 'Pembayaran Masuk Hari Ini', 'Pembayaran Masuk Kemarin', 'Supplier yang Belum Dibayar (KB yang Belum Dibayar)', 'SO dengan Kode Cust yk06730', 'PO dengan CBD'];

				$d = ['home/detail/fin1', 'home/detail/fin2', 'home/detail/fin3', 'home/detail/fin4', 'home/detail/fin5', 'home/detail/fin6'];

				$r = [$r, $d];

				break;

				case '1': $r = $this->home_model->kasir_today(); break;

				case '2': $r = $this->home_model->masuk_today(); break;

				case '3': $r = $this->home_model->masuk_yesterday(); break;

				case '4': $r = $this->home_model->supp_blm_dibayar(); break;

				case '5': $r = $this->home_model->so_dgn_cust(); break;

				case '6': $r = $this->home_model->po_cbd(); break;

			}

			break;

			case 'ar':

			switch($tipe) {

				case 'title':

				$r = ['Piutang Customer', '&nbsp;', '&nbsp;', '&nbsp;', '&nbsp;'];

				$d = ['home/detail/ar1', '', '', '', ''];

				$r = [$r, $d];

				break;

				case '1': $r = $this->home_model->piutang_cust(); break;

				// case '2': $r = $this->home_model->slow_moving(); break;

				// case '3': $r = $this->home_model->stok_minimal(); break;

				// case '4': $r = $this->home_model->supp_order(); break;

				// case '5': $r = $this->home_model->hutang_supp(); break;

			}

			break;

			case 'acc':

			switch($tipe) {

				case 'title':

				$r = ['Omzet Hari Ini', 'Penggunaan Budget (Rp)', 'BL yang Belum KB lebih dari 30 hari', 'JM Kas Masuk', 'JM Kas Keluar', 'JM Giro Masuk', 

				'JM Giro Keluar', 'JM Transfer Masuk', 'JM Transfer Keluar', 'Omzet Merk', 'Omzet Department', 'Divisi - Harian/Akm/Target'];

				$d = ['home/detail/acc1', 'home/detail/acc2', 'home/detail/acc3', 'jurnalmanual_masuk?det=y', 'jurnalmanual_keluar?det=y', 'jm_giro_masuk?det=y',

				'jm_giro_keluar?det=y', 'jm_transfer_masuk?det=y', 'jm_transfer_keluar?det=y', 'home/detail/acc10', 'home/detail/acc11', 'home/detail/acc12'];

				$r = [$r, $d];

				break;

				case '1': $r = $this->home_model->omzet(); break;

				case '2': $r = $this->home_model->budget(); break;

				case '3': $r = $this->home_model->bl_blm_kb(); break;

				case '4': $r = $this->home_model->jm('KM'); break;

				case '5': $r = $this->home_model->jm('KK'); break;

				case '6': $r = $this->home_model->jm('GM'); break;

				case '7': $r = $this->home_model->jm('GK'); break;

				case '8': $r = $this->home_model->jm('FM'); break;

				case '9': $r = $this->home_model->jm('FK'); break;

				case '10': $r = $this->home_model->omzet_merk(); break;

				case '11': $r = $this->home_model->omzet_dept(); break;

				case '12': $r = $this->home_model->acc_target(); break;

			}

			break;

			case 'tax':

			switch($tipe) {

				case 'title':

				$r = ['Daftar Retur Beli', 'Daftar Retur Jual', 'Jumlah SO minta Faktur Pajak', 'Jumlah Supplier belum menagih Faktur Pajak', '&nbsp;'];

				$d = ['home/detail/tax1', 'home/detail/tax2', '', '', ''];

				$r = [$r, $d];

				break;

				case '1': $r = $this->home_model->daftar_rb(); break;

				case '2': $r = $this->home_model->daftar_rj(); break;

				case '3': $r = $this->home_model->so_minta_fp(); break;

				case '4': $r = $this->home_model->supp_blm_tagih_fp(); break;

				// case '5': $r = $this->home_model->hutang_supp(); break;

			}

			break;

			

			default:

			break;

		}
		echo json_encode($r);

	}
	public function mini_report() {

		$ret 	= "x";

		$prd 	= $this->get_periode();

		if($prd['db'] == $prd['y'].$prd['mn']) {

			$akses 	= $this->input->post('akses');

			switch($akses) {

				case 'owner1':

				$ret = "laporan/laba_rugi?bulan=".$prd['m']."&tahun=".$prd['y']."&namauser=&tipe=LABA+RUGI";

				break;

				case 'owner2':

				$ret = "laporan/neraca?bulan=".$prd['m']."&tahun=".$prd['y']."&namauser=&tipe=NERACA";

				break;

			}

		}

		echo $ret;

	}
	public function ongkir() {

		$akses 	= $this->input->post('akses');

		switch($akses) {

			case 'sales3':

			$x   = $this->home_model->get_ongkir();

			$ret = [];

			foreach ($x as $k => $v) {

				if(!array_key_exists($v->OgNm, $ret)) {

					$ret[$v->OgNm] = [];

				}

				$v->nama = strlen($v->OnANo)==5 ? str_ireplace("Kab. ", "", str_ireplace("Kota ", "", $v->nama)) : $v->nama;

				array_push($ret[$v->OgNm], ['wil'=>$v->nama, 'hrg'=>$v->OnHrg]);

			}

			break;

		}

		echo json_encode($ret);

	}
	public function get_saldo_iframe() {

		$p = $this->get_periode();

		$x = $this->home_model->get_saldo($p['y'].$p['mn']);

		$d = []; $gt = 0;
		echo '<style type="text/css">html{padding:10px}body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}.bg-red{background:#ff6b6b6b}.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}td{padding:3px;}</style>

		<center>

		<h2 class="span1"><strong>LAPORAN SALDO</strong></h2>

		<h3 class="span1"><strong style="text-transform: uppercase;">PERIODE: '.$p['m'].' '.$p['y'].'</strong></h2>

		<br>

		<table style="width:100%; font-size:14px;">

		<tr><td colspan="3" style="border-top: 1px solid #000;">&nbsp;</td></tr>';

		foreach ($x as $k => $v) {

			$t  = round($v->total);

			$gt = $gt+$t;

			if($t!=0) {

				echo '<tr>

				<td width="10"></td>

				<td style="font-size:14px;">'.$v->AcPKd.' '.$v->AcPNm.'</td>

				<td style="text-align:right; font-size:14px;">'.rp($t).'</td>';

			}

		}

		echo '<tr>

		<th style="text-align:left;font-size:14px;" colspan="2">TOTAL</th>

		<th style="text-align:right; font-size:14px; border-top: 1px solid #000;">'.rp(round($gt)).'</th>

		</table>

		</center>

		';

	}
	public function get_hutang_iframe() {

		$p = $this->get_periode();

		$x = $this->home_model->get_hutang($p['y'].$p['mn']);

		$d = []; $gt = 0;
		echo '<style type="text/css">html{padding:10px}body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}.bg-red{background:#ff6b6b6b}.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}td{padding:3px;}</style>

		<center>

		<h2 class="span1"><strong>PERKIRAAN HUTANG BANK</strong></h2>

		<h3 class="span1"><strong style="text-transform: uppercase;">PERIODE: '.$p['m'].' '.$p['y'].'</strong></h2>

		<br>

		<table style="width:100%; font-size:14px;">

		<tr><td colspan="3" style="border-top: 1px solid #000;">&nbsp;</td></tr>';

		foreach ($x as $k => $v) {

			$t  = round($v->total);

			$gt = $gt+$t;

			if($t!=0) {

				echo '<tr>

				<td width="10"></td>

				<td style="font-size:14px;">'.$v->AcPKd.' '.$v->AcPNm.'</td>

				<td style="text-align:right; font-size:14px;">'.rp($t).'</td>';

			}

		}

		echo '<tr>

		<th style="text-align:left;font-size:14px;" colspan="2">TOTAL</th>

		<th style="text-align:right; font-size:14px; border-top: 1px solid #000;">'.rp(round($gt)).'</th>

		</table>

		</center>

		';

	}
	public function detail($akses) {

		$this->load->view('dashboard/detail', ['akses'=>$akses]);

	}
	public function detail_data($akses) {

		echo '<style>body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}.bg-red{background:#ff6b6b6b}.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}td{padding:3px;}.middle { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); }</style>';

		if(cek_akses('db'.$akses)) {

			switch($akses) {

				case 'md1':

				$d['data'] = $this->home_model->prod_terlaris(false);

				$this->load->view('dashboard/det_md1', $d);

				break;

				case 'md2':

				$d = [];

				// $d['data'] = $this->home_model->slow_moving(false);

				// $this->load->view('dashboard/det_md2', $d);

				$q = "SELECT KtgANo, KtgNm FROM mskategori WHERE KtgLevel=0 AND KtgLock='N'";

				$d['div'] = $this->db->query($q)->result_array();

				$this->load->view('dashboard/det_md2_new', $d);

				break;

				case 'md3':

				$d['data'] = $this->home_model->stok_minimal(false);

				$this->load->view('dashboard/det_md3', $d);

				break;

				case 'md4':

				$d['data'] = $this->home_model->supp_order(false);

				$this->load->view('dashboard/det_md4', $d);

				break;

				case 'md5':

				$d['data'] = $this->home_model->hutang_supp(false);

				$this->load->view('dashboard/det_md5', $d);

				break;

				case 'fin1':

				$d['data'] = $this->home_model->kasir_today(false);

				$this->load->view('dashboard/det_fin1', $d);

				break;

				case 'fin2':

				$d['data'] = $this->home_model->masuk_today(false);

				$this->load->view('dashboard/det_fin2', $d);

				break;

				case 'fin3':

				$d['data'] = $this->home_model->masuk_yesterday(false);

				$this->load->view('dashboard/det_fin3', $d);

				break;

				case 'fin4':

				$d['data'] = $this->home_model->supp_blm_dibayar(false);

				$this->load->view('dashboard/det_fin4', $d);

				break;

				case 'fin5':

				$d['data'] = $this->home_model->so_dgn_cust(false);

				$this->load->view('dashboard/det_fin5', $d);

				break;

				case 'fin6':

				$d['data'] = $this->home_model->po_cbd(false);

				$this->load->view('dashboard/det_fin6', $d);

				break;

				case 'acc1':

				$d['data'] = $this->home_model->omzet_perhari();

				$this->load->view('dashboard/det_acc1', $d);

				break;

				case 'acc10':

				$d['data'] = $this->home_model->omzet_merk_perhari();

				$this->load->view('dashboard/det_omzet_merk', $d);

				break;

				case 'acc11':

				$d['data'] = $this->home_model->omzet_perhari_dept();

				$this->load->view('dashboard/det_acc11', $d);

				break;

				case 'acc2':

				$d['data'] = $this->home_model->budget(false);

				$this->load->view('dashboard/det_acc2', $d);

				break;

				case 'acc3':

				$d['data'] = $this->home_model->bl_blm_kb(false);

				$this->load->view('dashboard/det_acc3', $d);

				break;

				case 'acc12':

				$d['data'] = $this->home_model->acc_target_detail('base');

				// echo"<pre>";var_dump($d['data']);die;

				$this->load->view('dashboard/det_acc12', $d);

				break;

				case 'ar1':

				$d['data'] = $this->home_model->piutang_cust(false);

				$this->load->view('dashboard/det_ar1', $d);

				break;

				case 'tax1':

				$d['data'] = $this->home_model->daftar_rb(false);

				$this->load->view('dashboard/det_tax1', $d);

				break;

				case 'tax2':

				$d['data'] = $this->home_model->daftar_rj(false);

				$this->load->view('dashboard/det_tax2', $d);

				break;

				case 'tax3':

				$d['data'] = $this->home_model->so_minta_fp(false);

				$this->load->view('dashboard/det_tax3', $d);

				break;

				case 'tax4':

				$d['data'] = $this->home_model->supp_blm_tagih_fp(false);

				$this->load->view('dashboard/det_tax4', $d);

				break;
				default:

				echo '<font class="middle">Modul belum tersedia</font>';

				break;

			}

		} else {

			echo '<font class="middle">Anda tidak punya akses</font>';

		}

	}
	public function get_penc($tgl) {

		$r = $this->home_model->acc_target($tgl);

		echo json_encode($r);

	}
	public function get_budget()

	{

		$per = $this->input->post('periode');

		$q = "";

		if ($per == "thn") {

			$q = "SELECT a.acpkd, b.AcPNm, a.dbgvalue budget, IFNULL(c.used,0) used, (IFNULL(c.used,0)/a.dbgvalue) per

			FROM `detbudget` a

			INNER JOIN msaccper b ON a.acpkd=b.AcPKd

			INNER JOIN trbudget d ON d.bgano=a.bgano

			LEFT JOIN (

				SELECT AcPKd, thn, SUM(dbt-krd) used FROM (

					SELECT a.AcPKd, left(b.JmTgl,4) thn, SUM(a.DJmSaldoD) dbt, SUM(a.DJmSaldoK) krd FROM detjuman a 

					INNER JOIN trjuman b ON a.JmANo=b.JmANo

					WHERE left(b.JmTgl,4)=YEAR(NOW())

					GROUP BY a.AcPKd, left(b.JmTgl,4)

					UNION ALL

					SELECT a.AcPKd,left(b.JoTgl,4) thn, SUM(a.DJoSaldoD) dbt, SUM(a.DJoSaldoK) krd FROM detjuoto a 

					INNER JOIN trjuoto b ON a.JoANo=b.JoANo 

					WHERE left(b.JoTgl,4) = YEAR(NOW())

					GROUP BY a.AcPKd, left(b.JoTgl,4)) c GROUP BY AcPKd, thn) c

			ON a.AcPKd=c.acpkd AND d.bgperiode=c.thn

			WHERE d.bgperiode=YEAR(NOW())

			ORDER BY per DESC";

		} else if ($per == "bln") {

			$q = "SELECT a.acpkd, b.AcPNm, a.dbgvalue/12 budget, IFNULL(c.used,0) used, (IFNULL(c.used,0)/(a.dbgvalue/12)) per

			FROM `detbudget` a

			INNER JOIN msaccper b ON a.acpkd=b.AcPKd

			INNER JOIN trbudget d ON d.bgano=a.bgano

			LEFT JOIN (

				SELECT AcPKd, thn, SUM(dbt-krd) used FROM (

					SELECT a.AcPKd, left(b.JmTgl,4) thn, SUM(a.DJmSaldoD) dbt, SUM(a.DJmSaldoK) krd FROM detjuman a 

					INNER JOIN trjuman b ON a.JmANo=b.JmANo

					WHERE left(b.JmTgl,6) = DATE_FORMAT(NOW(),'%Y%m')

					GROUP BY a.AcPKd, left(b.JmTgl,6)

					UNION ALL

					SELECT a.AcPKd,left(b.JoTgl,6) thn, SUM(a.DJoSaldoD) dbt, SUM(a.DJoSaldoK) krd FROM detjuoto a 

					INNER JOIN trjuoto b ON a.JoANo=b.JoANo 

					WHERE left(b.JoTgl,6) = DATE_FORMAT(NOW(),'%Y%m')

					GROUP BY a.AcPKd, left(b.JoTgl,6)) c GROUP BY AcPKd, thn) c

			ON a.AcPKd=c.acpkd AND d.bgperiode=c.thn

			WHERE d.bgperiode=YEAR(NOW())

			ORDER BY per DESC";

		} else if ($per == "hari") {

			$q = "SELECT a.acpkd, b.AcPNm, a.dbgvalue/365 budget, IFNULL(c.used,0) used, (IFNULL(c.used,0)/a.dbgvalue/365) per

			FROM `detbudget` a

			INNER JOIN msaccper b ON a.acpkd=b.AcPKd

			INNER JOIN trbudget d ON d.bgano=a.bgano

			LEFT JOIN (

				SELECT AcPKd, thn, SUM(dbt-krd) used FROM (

					SELECT a.AcPKd, left(b.JmTgl,6) thn, SUM(a.DJmSaldoD) dbt, SUM(a.DJmSaldoK) krd FROM detjuman a 

					INNER JOIN trjuman b ON a.JmANo=b.JmANo

					WHERE (b.JmTgl) = DATE_FORMAT(NOW(),'%Y%m%d')

					GROUP BY a.AcPKd, left(b.JmTgl,6)

					UNION ALL

					SELECT a.AcPKd,left(b.JoTgl,6) thn, SUM(a.DJoSaldoD) dbt, SUM(a.DJoSaldoK) krd FROM detjuoto a 

					INNER JOIN trjuoto b ON a.JoANo=b.JoANo 

					WHERE (b.JoTgl) = DATE_FORMAT(NOW(),'%Y%m%d')

					GROUP BY a.AcPKd, left(b.JoTgl,6)) c GROUP BY AcPKd, thn) c

			ON a.AcPKd=c.acpkd AND d.bgperiode=c.thn

			WHERE d.bgperiode=YEAR(NOW())

			ORDER BY per DESC";

		}
		$data = $this->db->query($q)->result_array();

		foreach ($data as $k => $v) {

			echo '<tr>

			<td>'.$v['AcPNm'].'</td>

			<td class="right" nowrap="">'.rp($v['used']).'</td>

			<td class="right" nowrap="">'.rp($v['budget']).'</td>

			<td class="right" nowrap="">'.rp($v['per']*100).'%</td>

			</tr>';

		}

	}
	public function get_slowmo() {

		$data = $this->home_model->slow_moving(false, $this->input->post('division'));

		foreach ($data as $k => $v) {

			echo '<tr>

			<td>'.$v['a'].'</td>

			<td class="right" nowrap="" style="text-transform: uppercase;">'.$v['b'].'</td>

			<td class="right">'.$v['d'].'</td>

			<td class="right">'.$v['c'].'</td>

			</tr>

			';

		}

	}
	public function po_cbd_check() {

		if(cek_akses('cbdc')) {

			$id = $this->input->post('id');

			$this->db->where('POANo', $id)->where('POCBD', 'Y')->update('trpo', ['POCBDCheck'=>'Y']);

			return json_encode($this->home_model->po_cbd()); 

		} else {

			return "noakses";

		}

	}
	private function get_periode() {

		$q = $this->db->query("SELECT MAX(periode) p FROM posaccper");

		if($q->num_rows()>0) {

			$d = $this->db->query("SELECT setchar d FROM mssetprog WHERE setano='pos_db'");

			$d = $d->num_rows()>0 ? $d->row()->d : false;

			$p = $q->row()->p;

			return ['m'=>$this->nama_bulan(substr($p, -2)), 'mn'=>substr($p, -2), 'y'=>substr($p, 0, 4), 'db'=>$d];

		}else{

			return ['m'=>$this->nama_bulan(date('m')), 'mn'=>date('m'), 'y'=>date('Y'), 'db'=>false];

		}

	}
	private function nama_bulan($m) {

		switch($m) {

			case '01': $m = 'Januari'; break;

			case '02': $m = 'Februari'; break;

			case '03': $m = 'Maret'; break;

			case '04': $m = 'April'; break;

			case '05': $m = 'Mei'; break;

			case '06': $m = 'Juni'; break;

			case '07': $m = 'Juli'; break;

			case '08': $m = 'Agustus'; break;

			case '09': $m = 'September'; break;

			case '10': $m = 'Oktober'; break;

			case '11': $m = 'November'; break;

			case '12': $m = 'Desember'; break;

		}

		return $m;

	}
	private function convert_array($lbl,$max=null,$colom='id')

	{

		$albl = array();

		foreach($lbl as $row){

			if ($max<>null) {

				$albl[] = $row[$colom]>$max?$max:($row[$colom]==null?0:$row[$colom]);

			} else {

				$albl[] = ($row[$colom]==null?0:$row[$colom]);

			}

		}

		return $albl;

	}
	public function random_color($jml=1)

	{

		$color = array(

			'#3366cc',

			'#dc3912',

			'#ff9900',

			'#109618',

			'#990099',

			'#0099c6',

			'#dd4477',

			'#66aa00',

			'#b82e2e',

			'#316395',

			'#994499',

			'#22aa99',

			'#aaaa11',

			'#6633cc',

			'#e67300',

			'#8b0707',

			'#651067',

			'#329262',

			'#5574a6',

			'#3b3eac',

			'#b77322',

			'#16d620',

			'#b91383',

			'#f4359e',

			'#9c5935',

			'#a9c413',

			'#2a778d',

			'#668d1c',

			'#bea413',

			'#0c5922',

			'#743411',

		);
		        // $randIndex = array_rand($color,$jml);

		$return = array();

		for ($x=0; $x<$jml; $x++) {

			$return[] = $color[$x];

		}

		return $return;

	}
	function get_omzet_harian_perdept()

	{

		if (!$this->input->is_ajax_request()) {

			exit('no direct script allowed');

		} 

		$now = "'2020/05/05'";

		$now = "NOW()";

		$datasets = array();

		$qdept = $this->db->query("SELECT * FROM mskategori a WHERE a.KtgLevel=0")->result();

		$clr = $this->random_color(count($qdept));

		$i=0;

		foreach ($qdept as $row) {

			$qdata = $this->db->query("

				SELECT * from (

					SELECT DATE_FORMAT(tgl,'%Y%m%d') tgl from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

					where MONTH(tgl) = MONTH(NOW()) AND YEAR(tgl) = YEAR(NOW()) AND tgl<=DATE(NOW())) a LEFT JOIN (

					SELECT SOTgl, SUM(IFNULL(DSOHrgSatNet*DSOQty, 0)) id 

					FROM (

						SELECT p.ktgano_new, td.DOTglBK SOTgl, dd.DDOQty DSOQty,d.DSOHrgSatNet

						FROM trdo td

						LEFT join detdo dd ON td.DOANo=dd.DOANo

						LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

						LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

						LEFT JOIN msprod p ON p.PdANo=dd.PdANo

						where td.DOTglBK <= DATE_FORMAT(NOW(),'%Y%m%d') AND LEFT(td.DOTglBK,6) = DATE_FORMAT(NOW(),'%Y%m') 

						UNION ALL

						SELECT p.ktgano_new, t.SOTgl, d.DSOQty,d.DSOHrgSatNet

						FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

						LEFT JOIN msprod p ON p.PdANo=d.PdANo

						WHERE t.SOPOS='Y' and t.SOTgl <= DATE_FORMAT(NOW(),'%Y%m%d') AND LEFT(t.SOTgl,6) = DATE_FORMAT(NOW(),'%Y%m') 

						UNION ALL

						SELECT p.ktgano_new, r.RJTglBM, (-1*j.DRJQty),j.DRJHrgSatNet

						FROM trretj r 

						LEFT JOIN detretj j ON r.RJANo=j.RJANo

						LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

						LEFT JOIN msprod p ON p.PdANo=j.PdANo

						WHERE r.RJTglBM <= DATE_FORMAT(NOW(),'%Y%m%d') AND LEFT(r.RJTglBM,6) = DATE_FORMAT(NOW(),'%Y%m') 

						UNION ALL

						SELECT p.ktgano_new, r.RJTglBM, (-1*j.DRJQty),j.DRJHrgSatNet

						FROM trrjtr r 

						LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

						LEFT JOIN msprod p ON p.PdANo=j.PdANo

						WHERE r.RJTglBM <= DATE_FORMAT(NOW(),'%Y%m%d') AND LEFT(r.RJTglBM,6) = DATE_FORMAT(NOW(),'%Y%m')

						UNION ALL

						SELECT p.ktgano_new, a.POTgl, b.DPOQty,d.DSOHrgSatNet

						FROM trporefso a

						LEFT JOIN detporefso b ON a.PSANo=b.PSANo

						LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

						LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

						LEFT JOIN msprod p ON p.PdANo=b.PdANo

						LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

						WHERE a.POTgl <= DATE_FORMAT(NOW(),'%Y%m%d') AND LEFT(a.POTgl,6) = DATE_FORMAT(NOW(),'%Y%m')

						) a

					LEFT JOIN mskategori d ON a.ktgano_new=d.KtgANo

					LEFT JOIN mskategori e ON d.KtgParent=e.KtgANo

					LEFT JOIN mskategori f ON e.KtgParent=f.KtgANo

					LEFT JOIN mskategori g ON f.KtgParent=g.KtgANo

					where g.KtgANo=".$row->KtgANo."

					GROUP BY a.SOTgl) b ON a.tgl=b.SOTgl")->result_array();

					$datasets[] = array(

						'label' => $row->KtgNm,

						'backgroundColor' => $clr[$i],

						'borderColor' => $clr[$i],

						'fill' => false,

						'data' => $this->convert_array($qdata)

					);

					$i++;

				}
				$qlabel = $this->db->query("SELECT DATE_FORMAT(tgl,'%d/%m/%Y') id from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

					where MONTH(tgl) = MONTH($now) AND YEAR(tgl) = YEAR($now) AND tgl<=DATE($now)")->result_array();

				$data = array(

					'labels' => $this->convert_array($qlabel),

					'datasets' => $datasets,

				);

				echo json_encode($data);

			}
			function get_omzet_harian_permerk()

			{

				if (!$this->input->is_ajax_request()) {

					exit('no direct script allowed');

				} 

				$now = "'2020/05/05'";

				$now = "NOW()";

				$datasets = array();

				$qdept = $this->db->query("SELECT MONTH(b.`SOTgl`) bln,YEAR(b.`SOTgl`) thn, d.MrANo, d.`MrNm`, SUM(IFNULL(DSOHrgSatNet*DSOQtyKrm, 0)) jml 

					FROM detso a 

					LEFT JOIN trso b ON a.`SOANo`=b.`SOANo`

					LEFT JOIN msprod c ON a.`PdANo`=c.`PdANo`

					LEFT JOIN msmerk d ON c.MrANo=d.`MrANo`

					WHERE b.`SOTgl`<=DATE_FORMAT(NOW(),'%Y%m%d') AND MONTH(b.`SOTgl`) = MONTH(NOW()) AND YEAR(b.`SOTgl`) = YEAR(NOW())

					GROUP BY d.`MrANo`

					ORDER BY jml DESC limit 0,10")->result();

				$clr = $this->random_color(count($qdept));

				$i=0;

				foreach ($qdept as $row) {

					$qdata = $this->db->query("

						SELECT * from (

							SELECT DATE_FORMAT(tgl,'%Y%m%d') tgl from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

							where MONTH(tgl) = MONTH($now) AND YEAR(tgl) = YEAR($now) AND tgl<=DATE($now)) a LEFT JOIN (

							SELECT b.SOTgl, SUM(IFNULL(DSOHrgSatNet*DSOQtyKrm, 0)) id 

							FROM detso a 

							LEFT JOIN trso b ON a.SOANo=b.SOANo

							LEFT JOIN msprod c ON a.PdANo=c.PdANo

							LEFT JOIN msmerk d ON c.MrANo=d.MrANo

							WHERE d.MrANo = '".$row->MrANo."'

							AND b.SOTgl <= DATE_FORMAT($now,'%Y%m%d') 

							AND LEFT(b.SOTgl,6) = DATE_FORMAT($now,'%Y%m') 

							GROUP BY b.SOTgl) b ON a.tgl=b.SOTgl")->result_array();

							$datasets[] = array(

								'label' => $row->MrNm,

								'backgroundColor' => $clr[$i],

								'borderColor' => $clr[$i],

								'fill' => false,

								'data' => $this->convert_array($qdata)

							);

							$i++;

						}
						$qlabel = $this->db->query("SELECT DATE_FORMAT(tgl,'%d/%m/%Y') id from (select adddate('1970-01-01',t4.i*10000 + t3.i*1000 + t2.i*100 + t1.i*10 + t0.i) tgl from(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3,(select 0 i union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v

							where MONTH(tgl) = MONTH($now) AND YEAR(tgl) = YEAR($now) AND tgl<=DATE($now)")->result_array();

						$data = array(

							'labels' => $this->convert_array($qlabel),

							'datasets' => $datasets,

						);

						echo json_encode($data);

					}
					public function dash_table() {

						$this->db->trans_start();

						$p = $this->input->post();

						$d = [

							'dashTgl' => date("Ymd"),

							'dashTeks' => $p['teks'],

							'dashTeks2' => isset($p['rp']) ? convert_rupiah($p['rp']) : 0,

						];

						$this->db->where('dashTgl', $d['dashTgl'])

						->where('dashTeks', $d['dashTeks'])->delete('dashboard');
						$this->db->insert('dashboard', $d);

						$this->db->trans_complete();
						echo json_encode(['status'=>1]);

					}

					public function _hitung_ulang_booking() {
						$this->db->query("UPDATE trbook z SET z.BoStsExp='[AUTO EXPIRED BY SYSTEM] ".date('Ymd')."'
							WHERE z.BoTglExp<DATE_FORMAT(NOW(),'%Y%m%d')
							AND z.BoStsExp not like '%AUTO EXPIRED%'");

						$this->db->query("UPDATE detbook z
							INNER JOIN 
							(
								SELECT DATE_FORMAT(NOW(),'%Y%m%d') aa, b.* FROM trbook a
								LEFT JOIN detbook b ON a.BoANo=b.BoANo
								WHERE a.BoTglExp<DATE_FORMAT(NOW(),'%Y%m%d')
								AND b.DBoQty!=b.DBoQtyLepas
								) x
							ON z.BoAno=x.BoAno AND z.DBoSeq=x.DBoSeq
							SET z.DBoQtyLepas=x.DBoQty ");

						$this->db->query("UPDATE trstok s
							INNER JOIN 
							(SELECT  b.PdANo, b.PdSeri, '0000' GdANo, 0 QtyAwal, SUM(b.DBoQty-b.DBoQtyLepas) QtyUpdate, c.QtyUpdate stok FROM trbook a
								LEFT JOIN detbook b ON a.BoANo=b.BoANo
								LEFT JOIN trstok c ON c.PdANo=b.PdANo AND c.PdSeri=b.PdSeri AND c.GdANo='0000'
								GROUP BY b.PdANo, b.PdSeri
								HAVING QtyUpdate!=stok) a
							ON s.PdANo=a.PdANo AND s.PdSeri=a.PdSeri AND s.GdANo='0000'
							SET s.QtyUpdate=a.QtyUpdate");

					}

					public function member_baru(){
						$query = $this->db->query("SELECT * FROM mscust WHERE CsTglJoinMb = DATE_FORMAT(NOW(), '%Y%m%d')")->result();
						$i = 1;
						if(empty($query)){
							echo "memberkosong";
						}else{
							foreach($query as $row)
							{

								echo "<tr>";
								echo "<td>".$i."</td>";
								echo "<td>".$row->CsANo."</td>";
								echo "<td>".$row->CsNm."</td>";
								echo "<td>".$row->CsKota."</td>";
								echo "</tr>";
								$i++;
							}
						}

					}

					public function pmbyr_masuk_kmrn(){
						$query = $this->db->query("SELECT DISTINCT a.*, b.*, c.*, (b.DSOHrgSatNet * b.DSOQty) totpem  FROM trso a JOIN detso b ON b.SOANo=a.SOANo JOIN msprod c ON c.PdANo = b.PDANo WHERE a.SOTgl=  SUBDATE(CURDATE(), 1) LIMIT 10")->result();
						$i = 1;
						foreach($query as $row)
						{

							echo "<tr>";
					//   echo "<td>".$i."</td>";
							echo "<td>".$row->SOANo."</td>";
							echo "<td>".$row->SOCsNm."</td>";
							echo "<td>".rp($row->totpem)."</td>";
							echo "</tr>";
							$i++;
						}

					}

					public function order_baru_hr(){
						$limit = $this->input->get('limit');
						$klimit = "";
						if($this->input->get('ceklmt')!=""){
							$klimit = "LIMIT 10";
						}else{
							$klimit = "";
						}
		//sebelum dinaikin ubah wherenya.
						$data = $this->db->query("SELECT DISTINCT a.SOANo, b.PdANo, c.PdNm FROM trso a JOIN detso b ON b.SOANo=a.SOANo JOIN msprod c ON c.PdANo = b.PDANo WHERE a.SOTgl= DATE_FORMAT(NOW(), '%Y%m%d') ORDER BY a.SOTgl ASC $klimit")->result();
						$i= 1;
						foreach($data as $row)
						{
							echo "<tr>";
							echo "<td>".$i."</td>";
							echo "<td>".$row->PdNm."</td>";
							echo "</tr>";

							$i++;
						}
					}



					public function pmbyr_masuk_hr(){
						$query = $this->db->query("SELECT DISTINCT a.*, b.*, c.*, (b.DSOHrgSatNet * b.DSOQty) totpem  FROM trso a JOIN detso b ON b.SOANo=a.SOANo JOIN msprod c ON c.PdANo = b.PDANo WHERE a.SOTgl= DATE_FORMAT(NOW(), '%Y%m%d') GROUP BY a.SOANo HAVING a.SOCsNm != '' LIMIT 10")->result();
						$i = 1;
						foreach($query as $row)
						{
							$nama  = explode(" ", $row->SOCsNm);
							echo "<tr>";
					//   echo "<td>".$i."</td>";
							echo "<td>".$row->SOANo."</td>";
							echo "<td>".$nama[0]."</td>";
							echo "<td>".rp($row->totpem)."</td>";
							echo "</tr>";
							$i++;
						}

					}

				}
			?>
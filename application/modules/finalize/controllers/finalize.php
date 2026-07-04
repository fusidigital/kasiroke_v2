<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Finalize extends CI_Controller {

	function __construct()
	{
		parent::__construct();
		$this->load->model(array('final_model','Log_model'));
		$this->load->library('form_validation');
	}

	public function index() {
		if(cek_akses('fnl')!='1'){ redirect('home','refresh'); };
		$this->load->library('Ajax_pagination');
		$config['target']      = '#tbl_data';
		$config['base_url']    = base_url().'finalize/search';
		$this->ajax_pagination->initialize($config);
		$data = array(
			'final_data' => NULL,
			'q'         => NULL,
			'pagination'=> $this->ajax_pagination->create_script(),
			'total_rows'=> NULL,
			'start'     => NULL,
		);

		$this->load->view('template');
		$this->load->view('finalize/final_home', $data);
		$this->load->view('footer');
	}

	public function search($pg=0)
	{
		$this->load->library('Ajax_pagination');
		$this->perPage = 20;
		$page = $this->input->post('page');

		if(!$page){
			$start = $pg;
		}else{
			$start = $page;
		}
		$q = $this->input->post('keyword');
		$field = $this->input->post('name');
		$value = $this->input->post('value');
		$param = array($field[0] => $value[0]);
		for ($i=0; $i < count($field); $i++) { 
			$param[$field[$i]] = $value[$i];
		}


		$totalRec = $this->final_model->total_record($q, $param);
		
		$order = 'ASC';
		if ($this->input->post('desc')=='true') {
			$order = 'DESC';
		}
		$dat = $this->final_model->get_limit_data($this->perPage, $start, $q, $param, $order);

		$config['target']      = '#tbl_data';
		$config['keyword']     = '#keyword';
		$config['num_links']   = 3;
		$config['base_url']    = base_url().'finalize/search';
		$config['total_rows']  = $totalRec;
		$config['per_page']    = $this->perPage;
		$this->ajax_pagination->initialize($config);

		$data = array(
			'final_data' => $dat,
			'q' => $q,
			'pagination' => $this->ajax_pagination->create_links(),
			'total_rows' => $config['total_rows'],
			'start' => $start,
		);

		$this->load->view('finalize/ajax', $data, FALSE);
	}
	public function insert_tempo()
	{
		$user = $this->session->userdata("user_id");
		$ip = $this->input->ip_address();
		$SOTgl = $this->input->post('input1');
		$SOTgl2 = $this->input->post('input2');
		$sts_sj = $this->input->post('select2');
		$jns = $this->input->post('select1');
		$date  = date('Ymd');

		$kondisi = " AND ";
		if(isset($SOTgl) && $SOTgl!="") {
			$kondisi .= "a.SOTgl <= '".tgl_convert($SOTgl2)."' AND ";;
		}
		if(isset($jns) && $jns!="") {
			$kondisi .= "a.SOTipe='".$jns."' AND ";
		}
		$sj="";
		if(isset($sts_sj) && $sts_sj!="") {
			if ($sts_sj=="YA") {
				$sj = "and sj!='BLM ADA SJ'";
			}else{
				$sj = "and sj='BLM ADA SJ'";
			}
		}
		$kondisi .= " TRUE ";
		// $this->db->query("DELETE from trfinal where ip='$ip' and user='$user'");

		$q = $this->db->query("INSERT INTO trfinal (SELECT a.SOANo,a.CsANo,a.SOCsNm,a.SOValue,a.SOTotByr,'$user','$ip','$date'
			FROM (SELECT a.*, MAX(b.bsotgl) tgllns FROM (
				SELECT a.SOValue,a.SOTotByr,a.SOTipe,a.SOANo,a.SOTgl,a.CsANo,a.SOCsNm, SUM(b.DSOQty) soqty, SUM(DSOQtyKrm) qtykrm, SUM(DDOQty) qtydo, MIN(e.DOTglBK) tglbk, IF(d.so_sj IS NULL,'BLM ADA SJ',d.sjano) sj
				FROM trso a
				LEFT JOIN detso b ON a.SOANo=b.SOANo
				LEFT JOIN mssales s ON s.SaANo=a.SOSales
				LEFT JOIN mscust c ON c.CsANo=a.CsANo
				LEFT JOIN (SELECT LEFT(a.DSJRefNo,15) so_sj, GROUP_CONCAT(DISTINCT CONCAT('<a target=\"_blank\" href=\"','".site_url('surat_jalan?q=')."',a.SJANo,'\">',a.SJANo,'</a>')) sjano
					FROM detsj a
					GROUP BY LEFT(a.DSJRefNo,15)) d ON d.so_sj=a.SOANo
					INNER JOIN trdo e ON a.SOANo=LEFT(e.DOANo,15) AND e.DOTglBK!='' AND e.DOTglBK between '".tgl_convert($SOTgl)."' and '".tgl_convert($SOTgl2)."'
					INNER JOIN detdo f ON e.DOANo=f.DOANo AND b.DSOSeq=f.DDOSeq
					WHERE a.sotglfnlz='' AND a.SOValue<=a.SOTotByr
					$kondisi
					GROUP BY a.SOANo
					HAVING qtydo>=soqty) a
					INNER JOIN byrso b ON LEFT(b.bsoano,15)=a.soano
					GROUP BY a.SOANo
					HAVING tgllns<=tglbk
					$sj) a)");
				if ($q) {
					echo "ok";
				}
			}
			public function ready_final()
			{
				$user = $this->session->userdata("user_id");
				$ip = $this->input->ip_address();
				$row = $this->db->query("SELECT * from trfinal where ip='$ip' and user='$user'");

				$data = array(
					'final_data' => $row->result(), 
				);
				$this->load->view('template');
				$this->load->view('finalize/tempo_data', $data);
				$this->load->view('footer');
			}
			function set_final()
			{
				if (!$this->input->is_ajax_request()) {
					exit('No direct script access allowed');
				} else {
					$this->db->trans_start();
					$user = $this->session->userdata("user_id");
					$ip = $this->input->ip_address();
					$tgl = tgl_convert($this->input->post("tgl"));
					$tgl_fnzl = $this->input->post("tgl");
					$last = date('YmdHi');

			//update point member di trso
					$this->db->query("UPDATE trso 
						INNER JOIN (
							SELECT a.SOANo, a.`Value`, a.TotByr, 
							FLOOR(SUM(IF(b.DSOHrgSatNet>b.DSOHjkMin,b.DSOQty*b.DSOHrgSatNet,0))/100000) point
							FROM trfinal a
							LEFT JOIN detso b ON a.SOANo=b.SOANo
							WHERE a.`user`='$user'
							AND a.ip='$ip'
							GROUP BY a.SOANo) a ON trso.SOANo=a.SOANo
						SET trso.SOCsPoin=a.point,
						trso.SOKetFnlz='[FINALIZE OTOMATIS] $tgl_fnzl',
						trso.SOTglFnlz='$tgl'");

			//update point customer
					$this->db->query("UPDATE mscust 
						INNER JOIN 
						(SELECT a.CsANo, SUM(a.point) point FROM (
							SELECT c.CsANo, a.SOANo, a.`Value`, a.TotByr, 
							FLOOR(SUM(IF(b.DSOHrgSatNet>b.DSOHjkMin,b.DSOQty*b.DSOHrgSatNet,0))/100000) point
							FROM trfinal a
							LEFT JOIN trso c ON a.SOANo=c.SOANo
							LEFT JOIN detso b ON a.SOANo=b.SOANo
							LEFT JOIN mscust d ON d.CsANo=c.CsANo
							WHERE a.`user`='$user'
							AND a.ip='$ip' AND d.CsMbNo<>''
							GROUP BY a.SOANo) a
						GROUP BY a.CsANo) a ON a.csano=mscust.csano
						SET mscust.CsPoinAwal = mscust.CsPoinAwal + a.point");

					$this->db->query("REPLACE INTO hisfinal 
						SELECT SOANo,'$tgl',Value,'$user','$last' from trfinal where ip='$ip' and user='$user'");

					$this->Log_model->log("FINALIZE OTOMATIS ".$tgl." USER : ".$user." ");
					$this->db->query("DELETE from trfinal where ip='$ip' and user='$user'");

					$this->db->trans_complete();
					if ($this->db->trans_status() === FALSE)
					{
						echo "ERROR: ".$this->db->_error_message();
					} else {
						echo "OK";
					}
				}
			}

		}


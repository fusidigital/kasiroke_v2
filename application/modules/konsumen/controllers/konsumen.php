<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Konsumen extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Konsumen_model');
		$this->load->model('Log_model');
		$this->load->library('form_validation');
	}
	public function index($act = "", $id = "")
	{
		if(cek_akses('mc')!='1'){ redirect('home','refresh'); };
		$this->load->library('Ajax_pagination');
        //pagination configuration
		$config['target']      = '#tbl_data';
		$config['base_url']    = base_url().'konsumen/search';
		$this->ajax_pagination->initialize($config);
        //get the posts data
		$data = array(
			'act'       => $act,
			'id_sct'    => $id, 
			'konsumen_data' => NULL,
			'q'         => NULL,
			'pagination'=> $this->ajax_pagination->create_script(),
			'total_rows'=> NULL,
			'start'     => NULL,
		);
		$this->load->view('template');
		$this->load->view('konsumen/mscust_list', $data);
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
		for ($i=0; $i < count($field); $i++) { 
			$param[$field[$i]] = $value[$i];
		}
        //total rows count
		$totalRec = 20;
		if ($this->input->post('limit')=="true") {
			$start = 0;
			if ($totalRec > $this->perPage) {
				$totalRec = $this->perPage;
			}
		} else {
			$totalRec = $this->Konsumen_model->total_rows($q, $param);
		}
		$order = "ASC";
		if ($this->input->post('desc')=="true") {
			$order = "DESC";
		}
		$m = $this->Konsumen_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
		$config['target']      = '#tbl_data';
		$config['keyword']     = '#keyword';
		$config['num_links']   = 3;
		$config['base_url']    = base_url().'konsumen/search';
		$config['total_rows']  = $totalRec;
		$config['per_page']    = $this->perPage;
		$this->ajax_pagination->initialize($config);
        //get the posts data
		$data = array(
			'konsumen_data' => $m,
			'q' => $q,
			'pagination' => $this->ajax_pagination->create_links(),
			'total_rows' => $config['total_rows'],
			'start' => $start,
		);
        //load the view
		$this->load->view('konsumen/ajax_list', $data, FALSE);
	}
	public function read($id = null) {
		if (!$this->input->is_ajax_request()) {
			if ($id!=null) {
				$this->index("read",$id);
			} else {
				exit('No direct script access allowed');
			}
		} else {
			$id = $this->input->post("CsANo");
			$row = $this->Konsumen_model->get_by_id($id);
			$data = array(
				'CsANo'       => isset($row->CsANo)?$row->CsANo:"",
				'CsKtg'       => isset($row->CsKtg)?$row->CsKtg:"",
				'CsNIK'       => isset($row->CsNIK)?$row->CsNIK:"",
				'CsNm'        => isset($row->CsNm)?$row->CsNm:"",
				'CsStatus'        => isset($row->CsStatus)?$row->CsStatus:"",
				'CsAlmt'      => isset($row->CsAlmt)?$row->CsAlmt:"",
				'CsKota'      => isset($row->CsKota)?$row->CsKota:"",
				'CsTelp'      => isset($row->CsTelp)?$row->CsTelp:"",
				'CsFax'       => isset($row->CsFax)?$row->CsFax:"",
				'CsCP'        => isset($row->CsCP)?$row->CsCP:"",
				'CsCPDua'     => isset($row->CsCPDua)?$row->CsCPDua:"",
				'CsEmail'     => isset($row->CsEmail)?$row->CsEmail:"",
				'CsBank'      => isset($row->CsBank)? $row->CsBank:"",
				'CsKet'       => isset($row->CsKet)?$row->CsKet:"",
				'CsPekerjaan' => isset($row->CsPekerjaan)?$row->CsPekerjaan:"",
				'CsProfesi' => isset($row->CsProfesi)?$row->CsProfesi:"",
				'CsNPWP'      => isset($row->CsNPWP)?$row->CsNPWP:"",
				'CsLock'      => isset($row->CsLock)?$row->CsLock:"",
				'CsLimit'     => isset($row->CsLimit)?$row->CsLimit:0,
				'CsSisaLimit' => isset($row->CsSisaLimit)?$row->CsSisaLimit:0,
				'CsMbNo'      => isset($row->CsMbNo)?$row->CsMbNo:"",
				'CsMbNm'      => isset($row->CsMbNm)?$row->CsMbNm:"",
				'CsMbExp'     => isset($row->CsMbExp)? tgl($row->CsMbExp):"",
				'CsPtgAwal'   => isset($row->CsPtgAwal)?$row->CsPtgAwal:"",
				'CsPoinAwal'  => isset($row->CsPoinAwal)?$row->CsPoinAwal:"",
				'CsTglLhr'    => isset($row->CsTglLhr)? tgl($row->CsTglLhr):"",
				'CsAgama'     => isset($row->CsAgama)?$row->CsAgama:"",
				'CsTempo'     => isset($row->CsTempo)?$row->CsTempo:"",
				'user'        => isset($row->CsLsUsr) ? $this->Log_model->akses_terakhir($row->CsLsUsr) : "",
				'tgl'         => isset($row->CsLsUpd)? last_tgl($row->CsLsUpd):"",
				'CsMbJenis'   => isset($row->CsMbJenis)? strtoupper($row->CsMbJenis):"",
			);
			// echo"<pre>";var_dump($data);die;
			$this->load->view('konsumen/mscust_read', $data);
		}
	}
	public function create() 
	{
		$CsLimit = set_value('CsLimit')!='' ? set_value('CsLimit') : 0;
		$data = array(
			'button'      => 'Simpan',
			'action'      => site_url('konsumen/create_action'),
			'CsANo'       => $this->Konsumen_model->nourut(),
			'CsKtg'       => set_value('CsKtg'),
			'CsNIK'       => set_value('CsNIK'),
			'CsNm'        => set_value('CsNm'),
			'CsStatus'        => set_value('CsStatus'),
			'CsAlmt'      => set_value('CsAlmt'),
			'CsKota'      => set_value('CsKota'),
			'CsTelp'      => set_value('CsTelp'),
			'CsFax'       => set_value('CsFax'),
			'CsCP'        => set_value('CsCP'),
			'CsCPDua'     =>  set_value('CsCPDua'),
			'CsEmail'     => set_value('CsEmail'),
			'CsBank'      => set_value('CsBank'),
			'CsKet'       => set_value('CsKet'),
			'CsPekerjaan' => set_value('CsPekerjaan'),
			'CsProfesi' => set_value('CsProfesi'),
			'CsNPWP'      => set_value('CsNPWP'),
			'CsLock'      => 'N',
			'CsLsUpd'     => set_value('CsLsUpd'),
			'CsLsUsr'     => set_value('CsLsUsr'),
			'CsLimit'     => $CsLimit,
			'CsMbNo'      => set_value('CsMbNo'),
			'CsMbNm'      => set_value('CsMbNm'),
			'CsMbExp'     => set_value('CsMbExp'),
			'CsPtgAwal'   => set_value('CsPtgAwal'),
			'CsCekInt'    => set_value('CsCekInt'),
			'CsPoinAwal'  => set_value('CsPoinAwal'),
			'CsTglLhr'    => set_value('CsTglLhr'),
			'CsAgama'     => set_value('CsAgama'),
			'CsSisaLimit' => 0,
			'CsTempo'     => set_value('CsTempo'),
			'CsMbJenis'   => set_value('CsMbJenis'),
			'tgl'   => set_value('tgl'),
			'user'   => set_value('user'),
		);
		$this->load->view('konsumen/mscust_form', $data);
	}
	public function create_action() 
	{
		$id = $this->input->post('CsANo');
		$ket = "i";
		if ($id=="" || $id==null) {
			$id = $this->Konsumen_model->nourut();
			$ket = "i";
			$tglJoin = date('Ymd');	
		} else {
			$ket = "u";
			$tglJoin = $this->Konsumen_model->get_by_id($id)->CsTglJoinMb;
		}
		$mem = $this->Konsumen_model->cek_member($this->input->post('CsMbNo'), $id);
		$cekmem = $this->Konsumen_model->cek_csano($id);

		$nk = $this->Konsumen_model->cek_nik($this->input->post('CsNIK'), $id);
		if (count((array)$mem)>0 && $this->input->post('CsMbNo')!="") {
			echo "sama";
		}elseif(count((array)$cekmem)>0 && $this->input->post('CsANo')!="" && $this->input->post("btn")=="Simpan"){
			echo "sama";
		}elseif(count((array)$nk)>0 && $this->input->post('CsNIK')!=""){
			echo "samanik";
		}else{
			$data = array(
				'CsANo'       => $id,
				'CsKtg'       => $this->input->post('CsKtg',TRUE),
				'CsNIK'        => $this->input->post('CsNIK',TRUE),
				'CsNm'        => $this->input->post('CsNm',TRUE),
				'CsStatus'        => $this->input->post('csstatus'),
				'CsAlmt'      => $this->input->post('CsAlmt',TRUE),
				'CsKota'      => $this->input->post('CsKota',TRUE),
				'CsTelp'      => $this->input->post('CsTelp',TRUE),
				'CsFax'       => $this->input->post('CsFax',TRUE),
				'CsCP'        => $this->input->post('CsCP',TRUE),
				'CsCPDua'     => $this->input->post('CsCPDua',TRUE),
				'CsEmail'     => $this->input->post('CsEmail',TRUE),
				'CsBank'      => $this->input->post('CsBank',TRUE),
				'CsKet'       => $this->input->post('CsKet',TRUE),
				'CsPekerjaan' => $this->input->post('CsPekerjaan',TRUE),
				'CsProfesi' => $this->input->post('CsProfesi',TRUE),
				'CsNPWP'      => $this->input->post('CsNPWP',TRUE),
				'CsLock'      => $this->input->post('CsLock'),
				'CsLsUpd'     => date('ymdHi'),
				'CsTglJoinMb'     => $tglJoin,
				'CsLsUsr'     => $this->session->userdata("user_id"),
				'CsLimit'     => convert_rupiah($this->input->post('CsLimit')),
				'CsMbNo'      => $this->input->post('CsMbNo',TRUE),
				'CsMbNm'      => $this->input->post('CsMbNm',TRUE),
				'CsMbExp'     => tgl_convert($this->input->post('CsMbExp')),
				'CsPtgAwal'   => $this->input->post('CsPtgAwal',TRUE),
				'CsCekInt'    => $this->input->post('CsCekInt',TRUE),
				'CsPoinAwal'  => "0",
				'CsTglLhr'    => tgl_convert($this->input->post('CsTglLhr')),
				'CsAgama'     => $this->input->post('CsAgama',TRUE),
				'CsTempo'     => $this->input->post('CsTempo',TRUE),
				'CsMbJenis'     => $this->input->post('CsMbJenis',TRUE),
			);
			if ($this->input->post("btn")=="Simpan") {
				$this->Konsumen_model->insert($data);
				$this->Log_model->log("CREATE CUSTOMER NO. ".$id." ");
				echo "simpan|".$id;
			} elseif ($this->input->post("btn")=="Update") {
				$this->Konsumen_model->update($id, $data);
				$this->Log_model->log("EDIT CUSTOMER NO. ".$id." ");
				echo "edit|".$id;
			}
		}
	}
	public function update() {
		$id = $this->input->post("CsANo");
		// var_dump($id);die;
		$row = $this->Konsumen_model->get_by_id($id);
		$data = array(
			'button'      => 'Update',
			'action'      => site_url('konsumen/update_action'),
			'CsANo'       => $row->CsANo,
			'CsKtg'       => $row->CsKtg,
			'CsNIK'        => $row->CsNIK,
			'CsNm'        => $row->CsNm,
			'CsStatus'        => $row->CsStatus,
			'CsAlmt'      => $row->CsAlmt,
			'CsKota'      => $row->CsKota,
			'CsTelp'      => $row->CsTelp,
			'CsFax'       => $row->CsFax,
			'CsCP'        => $row->CsCP,
			'CsCPDua'     => $row->CsCPDua,
			'CsEmail'     => $row->CsEmail,
			'CsBank'      => $row->CsBank,
			'CsKet'       => $row->CsKet,
			'CsPekerjaan' => $row->CsPekerjaan,
			'CsProfesi' => $row->CsProfesi,
			'CsNPWP'      => $row->CsNPWP,
			'CsLock'      => $row->CsLock,
			'CsLimit'     => $row->CsLimit,
			'CsSisaLimit' => $row->CsSisaLimit,
			'CsMbNo'      => $row->CsMbNo,
			'CsMbNm'      => $row->CsMbNm,
			'CsMbExp'     => tgl($row->CsMbExp),
			'CsPtgAwal'   => $row->CsPtgAwal,
			'CsPoinAwal'  => $row->CsPoinAwal,
			'CsTglLhr'    => tgl($row->CsTglLhr),
			'CsAgama'     => $row->CsAgama,
			'CsTempo'     => $row->CsTempo,
			'user'        => isset($row->CsLsUsr) ? $this->Log_model->akses_terakhir($row->CsLsUsr) : "",
			'tgl'         => isset($row->CsLsUpd)? last_tgl($row->CsLsUpd):"",
			'CsMbJenis'   => isset($row->CsMbJenis)? strtoupper($row->CsMbJenis):"",
		);
		$this->load->view('konsumen/mscust_form', $data);
	}
	public function delete() 
	{
		$id = $this->input->post("CsANo");
		$row = $this->Konsumen_model->get_by_id($id);
		if (count($row)>0) {
			$this->Konsumen_model->delete($id);
			echo "OK";
		} else {
			echo "notfound";
		}
	}
	public function _rules() 
	{
		$this->form_validation->set_rules('CsNIK', 'Nik', 'trim|required');
		$this->form_validation->set_rules('CsNm', 'Nama', 'trim|required');
		$this->form_validation->set_rules('CsTelp', 'Telpon', 'trim|required');
		$this->form_validation->set_rules('CsEmail', 'Email', 'trim|required');
		$this->form_validation->set_rules('CsTglLhr', 'Tanggal Lahir', 'trim|required');
		$this->form_validation->set_rules('CsAgama', 'agama', 'trim|required');
		$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
	}
	function lncari_customer()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$q = $this->input->post('q');
			$lock = $this->input->post('lock');
			$konsumen_data = $this->Konsumen_model->get_limit_cari(15, 0, $q, $lock);
			foreach ($konsumen_data as $row)
			{
				echo '
				<tr ondblclick="lnpilih_customer($(this))">
				<td class="text-center">'.$row->CsANo.'</td>
				<td>'.$row->CsNm.'</td>
				<td>'.$row->CsAlmt.'</td>
				<td class="text-center">'.
				($row->CsLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
					'<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
				</tr>
				';
			}
		}
	}
	function stcari_customer()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$q = $this->input->post('q');
			$lock = $this->input->post('lock');
			$konsumen_data = $this->Konsumen_model->get_limit_cari(15, 0, $q, $lock);
			foreach ($konsumen_data as $row)
			{
				echo '
				<tr ondblclick="stpilih_customer($(this))">
				<td class="text-center">'.$row->CsANo.'</td>
				<td>'.$row->CsNm.'</td>
				<td>'.$row->CsAlmt.'</td>
				<td class="text-center">'.
				($row->CsLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
					'<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
				</tr>
				';
			}
		}
	}
	function cari_customer()
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$q = $this->input->post('q');
			$lock = $this->input->post('lock');
			$konsumen_data = $this->Konsumen_model->get_limit_cari(15, 0, $q, $lock);
			foreach ($konsumen_data as $row)
			{
				echo '
				<tr ondblclick="pilih_customer($(this))">
				<td class="text-center">'.$row->CsANo.'</td>
				<td>'.$row->CsNm.'</td>
				<td>'.$row->CsAlmt.'</td>
				<td class="text-center">'.
				($row->CsLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
					'<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
				</tr>
				';
			}
		}
	}
	public function lock() 
	{
		if ($_POST) {
			$id = $this->input->post("CsANo");
			$row = $this->Konsumen_model->get_by_id($id);
			if ($row) {
				$lock = $this->Konsumen_model->lock($id);          
				$this->Log_model->log(strtoupper($lock)." CUSTOMER ".$id);
				echo $lock;
			} else {
				echo "notfound";
			}
		} else {
			echo "notfound";
		}
	}
}
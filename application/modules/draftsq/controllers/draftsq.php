<?php 
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Draftsq_ extends CI_Controller {
	function __construct() {
		parent::__construct(); 
		$this->load->model(array('draftsq_model')); 
		cek_session();
	}

	public function index() {
		$this->load->library('Ajax_pagination');
		$config['target']      = '#tbl_data';
		$config['base_url']    = base_url().'draftsq/search';
		$this->ajax_pagination->initialize($config);

		$data = [];

		$this->load->view('template');
		$this->load->view('draftsq/draftsq_home', $data);
		$this->load->view('footer');
		$this->session->unset_userdata('message');
	}

	public function search($pg=0) {
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$this->load->library('Ajax_pagination');
			$this->perPage = 20;
			$page = $this->input->post('page');
			$start = !$page ? $pg : $page;

			$q = $this->input->post('keyword');
			$field = $this->input->post('name');
			$value = $this->input->post('value');
			// $param = array($field[0] => $value[0]);
			// for ($i=0; $i < count($field); $i++) { 
			// 	$param[$field[$i]] = $value[$i];
			// }
			$param = [
				"user" => $this->session->userdata("user_id"),
				"ip"	=> $this->input->ip_address()
			];
			$totalRec = 20;
			if ($this->input->post('limit')=="true") {
				$start = 0;
				if ($totalRec > $this->perPage) {
					$totalRec = $this->perPage;
				}
			}else{
				$totalRec = $this->draftsq_model->total_rows($q, $param);
			}
			$order = "ASC";
			if ($this->input->post('desc')=="true") {
				$order = "DESC";
			}
			$so = $this->draftsq_model->get_limit_data($this->perPage, $start, $q, $param);
            //pagination configuration
			$config['target']      = '#tbl_data';
			$config['keyword']     = '#keyword';
			$config['num_links']   = 10;
			$config['base_url']    = base_url().'draftsq/search';
			$config['total_rows']  = $totalRec;
			$config['per_page']    = $this->perPage;
			$this->ajax_pagination->initialize($config);
            //get the posts data
			$data = array(
				'dsq_data' 	 => $so,
				'q' 		 => $q,
				'pagination' => $this->ajax_pagination->create_links(),
				'total_rows' => $config['total_rows'],
				'start' 	 => $start
			);
			$this->load->view('draftsq/ajax_list', $data, FALSE);
		}
	}

	public function create($reset=0) {
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			if($reset==1) {
				$user  = $this->session->userdata("user_id");
				$ip    = $this->input->ip_address();
				$where = ['ip' => $ip, 'user' => $user, 'trseq' => 0];
				$this->db->where($where)->delete("detdraftsq");
			}

			$this->load->view('draftsq/draftsq_form');
		}
	}

	public function read($seq=0) {
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$user = $this->session->userdata("user_id");
			$ip   = $this->input->ip_address();
			$where = ['ip' => $ip, 'user' => $user, 'trseq' => $seq];

			$ons  = $this->draftsq_model->already($user, $ip, $seq);
			if($ons!==0) {
				$data['ons'] = $ons->status;
				$data['drd'] = $ons;
			} else {
				$data['ons'] = 0;
				$data['drd'] = array();
			}
			$data['all_rdy'] = 1;
			// var_dump($data['drd']);die;

			$q = $this->db->get_where("detdraftsq", $where);
			$i = 1; $seq=0; $data['prod']='';
			foreach ($q->result() as $row) {
				$stat = $row->status==0 ? '<span class="label label-danger">TIDAK SIAP</span>' : '<span class="label label-success">SIAP</span>';
				$grp = json_decode($row->pdsat, true);
				$data['prod'] .= '<tr onclick="edit_pd($(this), '.$row->seq.')">
				<td class="text-center">'.$i++.'</td>
				<td class="text-center onsyes">
				<a href="javascript:void(0);" title="Hapus Produk " onclick="hapus_produk($(this), '.$row->seq.')" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
				</td>
				<td class="text-center">'.$row->pdano.'</td>
				<td>'.$row->pdnm.'</td>
				<td>'.$row->merk.'</td>
				<td class="text-center">'.$grp['satn'].'</td>
				<td>'.$row->seri.'</td>
				<td class="text-center onsno">'.$row->dis1.'</td>
				<td class="text-center onsno">'.$row->dis2.'</td>
				<td class="text-center onsno">'.$row->dis3.'</td>
				<td class="text-center onsno">'.$row->disrp.'</td>
				<td class="text-right onsno">
				<span style="display:none" class="hjk">'.$row->hjk.'</span>
				<span style="display:none" class="hjkmin">'.$row->hjkmin.'</span>
				<span class="hpp" style="display:none">'.$row->hpp.'</span>
				<span class="total" style="display:none">'.$row->total.'</span>
				<span class="nett">'.$grp['nett'].'</span>
				<span class="hjknet">'.$grp['hjknet'].'</span>
				</td>
				<td class="text-right">'.$row->qty.'</span></td>
				<td class="text-right text-bold onsno">'.$row->total.'</td>
				<td class="onsno" style="font-size:10px">'.$grp['kirim'].'</td>
				<td class="text-center kolinfo">'.$stat.'</span></td>
				<td class="text-center kolinfo">'.$row->ket.'</span></td>
				</tr>';
				if($row->status==0) {
					$data['all_rdy'] = 0;
				}
			}
			echo json_encode($data);
		}
	}

	public function insert_detail() {
		$this->db->trans_start();

		$btn = $this->input->post('btn');
		$grp = array(
			'satn'  	=> $this->input->post('pdsat'),
			'fml'   	=> $this->input->post('pdfml'),
			'nett'   	=> $this->input->post('nett'),
			'hjknet'   	=> $this->input->post('hjknet'),
			'hpl'   	=> $this->input->post('hpl'),
			'qtykirim'	=> $this->input->post('qtykirim'),
			'qtyrj'   	=> $this->input->post('qtyrj'),
			'promo'   	=> $this->input->post('promo'),
			'GdANo'   	=> $this->input->post('GdANo'),
			'GdNm'   	=> $this->input->post('GdNm'),
			'kirim'   	=> $this->input->post('kirim')
		);
		$det = array(
			'pdano' => $this->input->post('pdano'),
			'pdnm'  => $this->input->post('pdnm'),
			'merk'  => $this->input->post('merk'),
			'pdsat' => json_encode($grp),
			'seri'  => $this->input->post('seri'),
			'dis1'  => $this->input->post('dis1'),
			'dis2'  => $this->input->post('dis2'),
			'dis3'  => $this->input->post('dis3'),
			'disrp' => $this->input->post('disrp'),
			'hjk'   => convert_rupiah($this->input->post('hjk')),
			'hjkmin'=> convert_rupiah($this->input->post('hjkmin')),
			'hpp'   => convert_rupiah($this->input->post('hpp')),
			'qty'   => $this->input->post('qty'),
			'indent'=> 'K',
			'pb'    => '',
			'gudang'=> $this->input->post('gudang'),
			'total' => $this->input->post('total'),
			'ip'    => $this->input->ip_address(),
			'user'  => $this->session->userdata("user_id"),
			'tgl'   => date('Ymd'),
			'trseq' => $this->input->post('trseq')
		);

		if ($btn=="i") {
			$this->db->insert("detdraftsq",$det);
			echo "simpan";
		}else{
			$this->db->where("PdANo", $this->input->post('pdano'))
			->where("ip", $this->input->ip_address())
			->where("user", $this->session->userdata("user_id"))
			->where("seq", $btn)
			->update("detdraftsq", $det);
			echo "edit";
		}
		$this->db->trans_complete();
	}

	public function delete_detail() {
		$this->db->trans_start();
		$btn = $this->input->post('seq');
		$this->db->where("ip", $this->input->ip_address())
		->where("user", $this->session->userdata("user_id"))
		->where("seq", $btn)
		->delete("detdraftsq");
		echo "delete";
		$this->db->trans_complete();
	}

	public function delete() {
		$seq = $this->input->post('seq');
		$this->db->trans_start();
		$this->db->where("ip", $this->input->ip_address())
		->where("SOUsr", $this->session->userdata("user_id"))
		->where('seq', $seq)
		->delete("trdraftsq");

		$this->db->where("ip", $this->input->ip_address())
		->where("user", $this->session->userdata("user_id"))
		->where('trseq', $seq)
		->delete("detdraftsq");
		$this->db->trans_complete();
	}

	public function kirim() {
		$user = $this->session->userdata("user_id");
		$ip   = $this->input->ip_address();
		$seq  = $this->input->post('seq');
		$ons  = $this->draftsq_model->already($user, $ip, $seq);
		$act  = $this->input->post('action');

		$det = array(
			'SOUsr' 	=> $user, 'ip' => $ip,
			'SOSales'	=> $this->input->post('SOSales'),
			'CsANo'		=> $this->input->post('CsANo'),
			'SOCsNm'	=> $this->input->post('SOCsNm'),
			'SOAlmt'	=> $this->input->post('SOAlmt'),
			'SOKet'		=> $this->input->post('SOKet'),
			'CsMbNo'	=> $this->input->post('CsMbNo'),
			'CsMbNm'	=> $this->input->post('CsMbNm'),
			'status'	=> $act=='send' ? 1 : $this->input->post('status')
		);

		$this->db->trans_start();
		if($ons===0) {
			$det['tgl'] = date('Y-m-d H:i:s');
			$this->db->insert("trdraftsq", $det);
			$seq = $this->db->insert_id();

			$id = $this->db->insert_id();
			$this->db->where("user", $user)
			->where("ip", $ip)->where('trseq', 0)
			->update("detdraftsq", array('trseq'=>$id));
		} else {
			$this->db->where("SOUsr", $user)
			->where("ip", $ip)->where('seq', $seq)
			->update("trdraftsq", $det);
		}
		$this->db->trans_complete();

		$tele_nm = $this->draftsq_model->get_tele_nm();
		echo json_encode(array('tele_nm'=> $tele_nm, 'sales'=> $this->input->post('SOSales'), 'seq'=> $seq));
	}

	public function proses() {
		$ip 	= $this->input->ip_address();
		$user 	= $this->session->userdata("user_id");
		$seq  	= $this->input->post('seq');
		$this->db->trans_start();

		$this->db->where('ip', $ip)->where('user', $user)->delete("tempo");

		$det = $this->db->where('ip', $ip)->where('user', $user)
		->where('trseq', $seq)->get("detdraftsq")->result();

		foreach($det as $k => $v) {
			$v = (array) $v; 
			$v['status'] = 'inssq';
			unset($v['trseq']); unset($v['seq']); unset($v['ket']);
			$this->db->insert("tempo", $v);
		}

		// $this->db->where('ip', $ip)->where('user', $user)
		// ->where('trseq', $seq)->delete("detdraftsq");

		$this->db->trans_complete();

		$seq = strtr(base64_encode($seq), '+/', '-_');
		echo rtrim($seq, '=');
	}
}

?>
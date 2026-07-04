<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Retur_mutasi extends CI_Controller {
	function __construct() {
		parent::__construct();
		$this->load->model('Retur_mutasi_model');
		$this->load->model('gudang/Gudang_model');
		$this->load->model('Log_model');
		$this->load->library('form_validation');
		cek_session();
	}
	public function index($act = "", $id = "") {
		if(cek_akses('rmts')!='1'){ redirect('home','refresh'); };
		$this->load->library('Ajax_pagination');
		$config['target']      = '#tbl_data';
		$config['base_url']    = base_url().'retur_mutasi/search';
		$this->ajax_pagination->initialize($config);
		$data = array(
			'act'       => $act,
			'id_sct'    => $id, 
			'data'      => NULL,
			'q'         => NULL,
			'pagination'=> $this->ajax_pagination->create_script(),
			'total_rows'=> NULL,
			'start'     => NULL,
			'gudang'    => $this->Gudang_model->get_cari(""),
		);
		$this->load->view('template');
		$this->load->view('retur_mutasi/ret_mutasi_list', $data);
		$this->load->view('footer');
		$this->session->unset_userdata('message');
	}
	public function search($pg=0) {
		$this->load->library('Ajax_pagination');
		$this->perPage = 10;
		$page = $this->input->post('page');
		if(!$page){
			$start = $pg;
		}else{
			$start = $page;
		}
		$q = $this->input->post('keyword');
		$field = $this->input->post('name');
		$value = $this->input->post('value');
		$param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
		for ($i=0; $i < count($field); $i++) { 
			$param[$field[$i]] = $value[$i];
		}
		$totalRec = 20;
		if ($this->input->post('limit')=="true") {
			$start = 0;
			if ($totalRec > $this->perPage) {
				$totalRec = $this->perPage;
			}
		} else {
			$totalRec = $this->Retur_mutasi_model->total_rows($q,$param);
		}
		$order = "ASC";
		if ($this->input->post('desc')=="true") {
			$order = "DESC";
		}
		$po = $this->Retur_mutasi_model->get_limit_data($this->perPage, $start, $q, $param, $order);
		$config['target']      = '#tbl_data';
		$config['keyword']     = '#keyword';
		$config['num_links']   = 3;
		$config['base_url']    = base_url().'retur_mutasi/search';
		$config['total_rows']  = $totalRec;
		$config['per_page']    = $this->perPage;
		$this->ajax_pagination->initialize($config);
		$data = array(
			'data' => $po,
			'q' => $q,
			'pagination' => $this->ajax_pagination->create_links(),
			'total_rows' => $config['total_rows'],
			'start' => $start,
		);
		$this->load->view('retur_mutasi/ret_mutasi_list_ajax', $data, FALSE);
	}
	public function read() {
		$id   = $this->input->post('RtMuANo');
		$row  = $this->Retur_mutasi_model->get_by_id($id);
		if(!$row && !empty($id)) {
			echo "notfound";
		} else {	
			$data = [
				'button'       => 'read',
				'RtMuANo'      => isset($row->RtMuANo) ? $row->RtMuANo : "",
				'MuANo'        => isset($row->RtMuANo) ? substr($row->RtMuANo, 0, 15) : "",
				'RtMuTgl'      => isset($row->RtMuTgl) ? tgl($row->RtMuTgl) : "",
				'RtMuKet'      => isset($row->RtMuKet) ? $row->RtMuKet : "",
				'GdANo1'       => isset($row->GdANo1) ? $row->GdANo1 : "",
				'GdKd1'        => isset($row->GdKd1) ? $row->GdKd1 : "",
				'GdNm1'        => isset($row->GdNm1) ? $row->GdNm1 : "",
				'GdANo2'       => isset($row->GdANo2) ? $row->GdANo2 : "",
				'GdKd2'        => isset($row->GdKd2) ? $row->GdKd2 : "",
				'GdNm2'        => isset($row->GdNm2) ? $row->GdNm2 : "",
				'RtMuLsUsr'    => isset($row->RtMuLsUsr) ? $row->RtMuLsUsr : "",
				'RtMuKonfTgl'  => (isset($row->RtMuKonfTgl) || @$row->RtMuKonfTgl=="") ? tgl(@$row->RtMuKonfTgl) : "BELUM KONFIRMASI",
				'RtMuKonfUsr' => 'Oleh User : '.$this->Log_model->lastuser("trretmutasi","RtMuKonfUsr","RtMuANo",(isset($row->RtMuANo) ? $row->RtMuANo : "")),
				'MuTgl'        => isset($row->MuTgl) ? tgl($row->MuTgl) : "",
				'MuKet'        => isset($row->MuKet) ? $row->MuKet : "",
				'SaNm'         => isset($row->SaNm) ? $row->SaNm : "",
				'MuSopir'      => isset($row->MuSopir) ? $row->MuSopir : "",
				'user'         => $this->Log_model->lastuser("trretmutasi","RtMuLsUsr","RtMuANo",(isset($row->RtMuANo) ? $row->RtMuANo : "")),
				'tgl'          => isset($row->MuLsUpd) ? $row->MuLsUpd : "",
				'RtMuSopir'    => isset($row->RtMuSopir) ? $row->RtMuSopir : ""
			];
			$this->load->view('retur_mutasi/ret_mutasi_form', $data);
		}
	}
	public function update() {
		$id  = $this->input->post('RtMuANo');
		$row = $this->Retur_mutasi_model->get_by_id($id);
		if(!$row) {
			echo "notfound";
		} else {
			$data = [
				'button'      => 'upd_ret_mts',
				'RtMuANo'     => $row->RtMuANo,
				'MuANo'       => substr($row->RtMuANo, 0, 15),
				'RtMuTgl'     => tgl($row->RtMuTgl),
				'RtMuKet'     => $row->RtMuKet,
				'GdANo1'      => $row->GdANo1,
				'GdKd1'       => $row->GdKd1,
				'GdNm1'       => $row->GdNm1,
				'GdANo2'      => $row->GdANo2,
				'GdKd2'       => $row->GdKd2,
				'GdNm2'       => $row->GdNm2,
				'RtMuLsUsr'   => $row->RtMuLsUsr,
				'RtMuKonfTgl' => (isset($row->RtMuKonfTgl) || @$row->RtMuKonfTgl=="") ? tgl(@$row->MuKonfTgl) : "",
				'RtMuKonfUsr' => (isset($row->RtMuKonfUsr) || @$row->RtMuKonfUsr=="") ? tgl(@$row->RtMuKonfUsr) : "",
				'MuTgl'       => isset($row->MuTgl) ? tgl($row->MuTgl) : "",
				'MuKet'       => isset($row->MuKet) ? $row->MuKet : "",
				'SaNm'        => isset($row->SaNm) ? $row->SaNm : "",
				'MuSopir'     => isset($row->MuSopir) ? $row->MuSopir : "",
				'user'        => $this->Log_model->lastuser("trmutasi","MuLsUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
				'tgl'         => isset($row->MuLsUpd) ? $row->MuLsUpd : "",
				'RtMuSopir'   => isset($row->RtMuSopir) ? $row->RtMuSopir : "",
			];
			$this->load->view('retur_mutasi/ret_mutasi_form', $data);
		}
	}
	public function create() {
		$data = array(
			'button'      => 'new_ret_mts',
			'RtMuANo'     => null,
			'MuANo'       => null,
			'RtMuTgl'     => date('d/m/Y'),
			'RtMuKet'     => NULL,
			'GdANo1'      => NULL,
			'GdKd1'       => NULL,
			'GdNm1'       => NULL,
			'GdANo2'      => NULL,
			'GdKd2'       => NULL,
			'GdNm2'       => NULL,
			'RtMuLsUsr'   => NULL,
			'LsUpd'       => date("ymdHi"),
			'user'        => null,
			'tgl'         => null,
			'RtMuKonfTgl' => null,
			'RtMuKonfUsr' => null,
			'SaNm'        => null,
			'RtMuSopir'   => null,
		);
		$this->load->view('retur_mutasi/ret_mutasi_form', $data);
	}
	public function create_action() {
		// var_dump($this->input->post());die;
		$this->db->trans_start();
		$action   = $this->input->post('btn');
		$RtMuANo  = $this->input->post('RtMuANo');
		$MuANo    = $this->input->post('MuANo');
		$qtyretur = $this->input->post('qtyretur');
		$user     = $this->session->userdata("user_id");
		$ip       = $this->input->ip_address();
		$ket      = "i";
		if($RtMuANo=="" || $RtMuANo==null) {
			$RtMuANo = $this->Retur_mutasi_model->get_new_rmid($MuANo);
		} else {
			$ket = "u";
			$this->db->query("DELETE FROM detretmutasi WHERE RtMuANo='$RtMuANo'");
		}
		$tempo = $this->db->query("SELECT * from tempo WHERE user='$user' and ip='$ip' and status='$action'");
		foreach ($tempo->result() as $row) {
			if(!empty(trim($qtyretur[$row->hpp])) || (int)$qtyretur[$row->hpp] > 0) {
				$det = [
					'RtMuANo'       => $RtMuANo,
					'DRtMuSeq'      => $row->hpp,
					'PdANo'         => $row->pdano,
					'PdSeri'        => $row->seri,
					'DRtMuQtyRetur' => $qtyretur[$row->hpp]
				];
				$this->db->insert("detretmutasi", $det);
			}
		}
		$tr = array(
			'RtMuANo'   => $RtMuANo,
			'RtMuTgl'   => tgl_convert($this->input->post('RtMuTgl')),
			'RtMuKet'   => strtoupper($this->input->post('RtMuKet')),
			'GdANo1'    => $this->input->post('GdANo1'),
			'GdANo2'    => $this->input->post('GdANo2'),
			'RtMuLsUpd' => date("ymdHi"),
			'RtMuLsUsr' => $user,
			'RtMuSopir' => strtoupper($this->input->post('RtMuSopir'))
		);
		if ($ket=="i") {
			$this->Retur_mutasi_model->insert($tr);
			$this->Log_model->log("CREATE RETUR MUTASI ".$RtMuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
			echo "simpan|".$RtMuANo;
		} elseif ($ket=="u") {
			$this->Retur_mutasi_model->update($RtMuANo, $tr);
			$this->Log_model->log("EDIT RETUR MUTASI ".$RtMuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
			echo "edit|".$RtMuANo;
		}
		$this->db->query("DELETE FROM tempo WHERE user='$user' and ip='$ip' and status='$action'");
		$this->db->trans_complete();
	}
	function get_produk_tempo($akses=NULL) {
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$where = array(
				'ip'     => $this->input->ip_address(),
				'user'   => $this->session->userdata("user_id"),
				'status' => $akses,
			);
			$q = $this->db->get_where("tempo", $where);
			$i = 0;
			foreach ($q->result() as $row) {
				$i++;
				echo '<tr>
				<td class="text-center">'.$i.'</td>
				<td class="text-center">'.$row->pdano.'</td>
				<td>'.$row->pdnm.'</td>
				<td>'.$row->merk.'</td>
				<td class="text-center">'.$row->pdsat.'</td>
				<td>'.$row->seri.'</td>
				<td class="text-right">'.$row->qty.'</td>
				<td class="text-right">
				<input type="number" name="qtyretur['.$row->hpp.']" seq="'.$row->hpp.'" min="0" max="'.$row->qty.'" value="'.$row->hjk.'" class="form-control input-sm qtyretur" />
				<input type="hidden" id="qrmax-'.$row->hpp.'" value="'.$row->qty.'" />
				</td>
				</tr>';
			}
		}
	}
	function get_produk($akses=NULL)
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$id =  $this->input->post("RtMuANo");
			$q = $this->db->select('a.*, b.PdNm, b.PdANo, b.PdSat, c.MrNm, d.PdSeri, d.DMuQty')
			->join("msprod b","a.PdANo=b.PdANo")
			->join("msmerk c","b.MrANo=c.MrANo")
			->join("detmutasi d","SUBSTR(a.RtMuANo,1,15)=d.MuANo AND a.DRtMuSeq=d.DMuSeq")
			->get_where("detretmutasi a", ['a.RtMuANo' => $id]);
			$i = 1;
			foreach ($q->result() as $row) {
				echo '<tr onclick="edit_pd($(this),'.$row->DRtMuSeq.')">
				<td class="text-center">'.$i++.'</td>
				<td class="text-center"><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdANo.'</a></td>
				<td><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdNm.'</a></td>
				<td>'.$row->MrNm.'</td>
				<td class="text-center">'.$row->PdSat.'</td>
				<td>'.$row->PdSeri.'</td>
				<td class="text-right">'.$row->DMuQty.'</td>
				<td class="text-right">'.$row->DRtMuQtyRetur.'</td>
				</tr>';
			}
		}
	}
	public function delete() {
		$id  = $this->input->post("RtMuANo");
		$row = $this->Retur_mutasi_model->get_by_id($id);
		if(!$row) {
			echo "notfound";
		} else {
			$this->Retur_mutasi_model->delete($id);
			$this->Log_model->log("HAPUS RETUR MUTASI ".$id." DARI GUDANG ".$row->GdKd1." KE ".$row->GdKd2);
			echo "OK";
		}
	}
	function pdf($id = NULL,$tipe = 'html',$ket = 'setengah') {
		if($id!=NULL) {
			$data = array(
				'data' => $this->Retur_mutasi_model->get_by_id(str_replace("_","/",$id)),
				'pd'   => $this->Retur_mutasi_model->get_produk(str_replace("_","/",$id)),
				'ket'  => $ket
			);
			if($ket=='pdf') {
				$this->Retur_mutasi_model->update_print(str_replace("_","/",$id));
				$html = $this->load->view('retur_mutasi/ret_mutasi_pdf', $data, TRUE);
				$this->load->library('pdf');
				$pdf = $this->pdf->load();
				$pdf->WriteHTML($html);
				$pdf->Output();
			} else {
				$this->load->view('retur_mutasi/ret_mutasi_pdf', $data);
			}
		} else {
			redirect(site_url('retur_mutasi'));
		}
	}
	public function konfirmasi() {
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$RtMuANo = $this->input->post("RtMuANo");
			$tgl     = $this->input->post("tgl");
			$trrt    = $this->Retur_mutasi_model->get_by_id($RtMuANo);
			$user    = $this->session->userdata("user_id");
			if($trrt!=false) {
				$this->db->trans_start();
				$ex  = explode('/', $tgl);
				$tgl = $ex['2'].$ex['1'].$ex['0'];
				if ($trrt->RtMuKonfTgl=="" OR $trrt->RtMuKonfTgl==NULL) {
					$data       = $this->Retur_mutasi_model->get_produk($RtMuANo);
					$valid_stok = true;
					foreach ($data as $row) {
						$cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate) stok, b.PdJasa, a.PdSeri
							FROM trstok a
							left join msprod b on a.PdANo=b.PdANo
							WHERE b.PdJasa='N' and a.GdANo='".$trrt->GdANo1."' 
							AND a.PdANo='".$row->PdANo."' AND a.PdSeri='".$row->PdSeri."'")->row();
						$stok = isset($cek_stok->stok)?$cek_stok->stok:0;
						if ($stok < $row->DRtMuQtyRetur && $row->PdJasa=="N") {
							$valid_stok = false;
							echo "Produk : ".$row->PdANo." ".$row->PdNm;
							echo "<br> Seri : ".$row->PdSeri;
							echo "<br> Quantity produk tidak mencukupi";
							echo "<br> Akan di Retur : ".$row->DRtMuQtyRetur;
							echo "<br> QTY Gudang : ".$stok;
							$stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
								WHERE PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
							$stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
							echo "<br> Stok Total : ".$stok_total;
							$stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
								WHERE GdANo='0000' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
							$stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
							echo "<br> Booking : ".$stok_booking;
							echo "<br> QTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking)."<hr>";
						}
					}
					if($valid_stok) {
						foreach ($data as $row) {
              //kurangi trstok g1
							$kondisi = array(
								'GdANo'  => $trrt->GdANo1,
								'PdANo'  => $row->PdANo, 
								'PdSeri' => $row->PdSeri, 
							);
							$q = $this->db->where($kondisi)->get("trstok");
							if ($q->num_rows()<1) {
								$kondisi['QtyAwal']   = (-1*$row->DRtMuQtyRetur);
								$kondisi['QtyUpdate'] = 0;
								$this->db->insert("trstok", $kondisi);
							} else {
								$this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$row->DRtMuQtyRetur.") 
									WHERE GdANo='".$trrt->GdANo1."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
							}
              // menambah stok g2
							$kondisi = array(
								'GdANo'     => $trrt->GdANo2,
								'PdANo'     => $row->PdANo, 
								'PdSeri'    => $row->PdSeri, 
							);
							$q = $this->db->where($kondisi)->get("trstok");
							if ($q->num_rows()<1) {
								$kondisi['QtyAwal']   = $row->DRtMuQtyRetur;
								$kondisi['QtyUpdate'] = 0;
								$this->db->insert("trstok", $kondisi);
							} else {
								$this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$row->DRtMuQtyRetur.") 
									WHERE GdANo='".$trrt->GdANo2."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
							}
							$this->Log_model->log("KONFIRMASI RETUR MUTASI ".$trrt->RtMuANo."-".$row->PdANo."-".$trrt->GdANo2."-".$row->DRtMuQtyRetur);
						}
						$this->db->query("UPDATE trretmutasi SET RtMuKonfTgl='$tgl', RtMuKonfUsr='$user' WHERE RtMuANo='$RtMuANo'");
            echo "OK"; //Sukses
          }
        } else {
          //BATAL KONFIRMASI
        	$data       = $this->Retur_mutasi_model->get_produk($RtMuANo);
        	$valid_stok = true;
        	foreach ($data as $row) {
        		$cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate) stok,b.PdJasa FROM trstok a
        			left join msprod b on a.PdANo=b.PdANo
        			WHERE b.PdJasa='N' and a.GdANo='".$row->GdANo2."' 
        			AND a.PdANo='".$row->PdANo."' AND a.PdSeri='".$row->PdSeri."'")->row();
        		$stok = isset($cek_stok->stok)?$cek_stok->stok:0;
        		if ($stok < $row->DRtMuQtyRetur && $row->PdJasa=="N") {
        			$valid_stok = false;
        			echo "Produk : ".$row->PdANo." ".$row->PdNm;
        			echo "\nSeri : ".$row->PdSeri;
        			echo "\nQuantity produk tidak mencukupi";
        			echo "\nAkan di Retur : ".$row->DRtMuQtyRetur;
        			echo "\nQTY Gudang : ".$stok;
        			$stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
        				WHERE PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
        			$stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
        			echo "\nStok Total : ".$stok_total;
        			$stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
        				WHERE GdANo='0000' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
        			$stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
        			echo "\nBooking : ".$stok_booking;
        			echo "\nQTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking);
        			break;
        		}
        	}
        	if($valid_stok) {
        		foreach ($data as $row) {
              //tambah trstok g1
        			$kondisi = array(
        				'GdANo'  => $trrt->GdANo1,
        				'PdANo'  => $row->PdANo, 
        				'PdSeri' => $row->PdSeri, 
        			);
        			$q = $this->db->where($kondisi)->get("trstok");
        			if ($q->num_rows()==0) {
        				$kondisi['QtyAwal']   = ($row->DRtMuQtyRetur);
        				$kondisi['QtyUpdate'] = 0;
        				$this->db->insert("trstok", $kondisi);
        			} else {
        				$this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$row->DRtMuQtyRetur.") 
        					WHERE GdANo='".$trrt->GdANo1."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
        			}
	            // kurangi stok g2
        			$kondisi = array(
        				'GdANo'     => $trrt->GdANo2,
        				'PdANo'     => $row->PdANo, 
        				'PdSeri'    => $row->PdSeri, 
        			);
        			$q = $this->db->where($kondisi)->get("trstok");
        			if ($q->num_rows()==0) {
        				$kondisi['QtyAwal'] = (-1*$row->DRtMuQtyRetur);
        				$kondisi['QtyUpdate'] = 0;
        				$this->db->insert("trstok",$kondisi);
        			} else {
        				$this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$row->DRtMuQtyRetur.") 
        					WHERE GdANo='".$trrt->GdANo2."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
        			}
        			$this->Log_model->log("BATAL KONFIRMASI RETUR MUTASI ".$trrt->RtMuANo."-".$row->PdANo."-".$trrt->GdANo2."-".$row->DRtMuQtyRetur);
        		}
        		$this->db->query("UPDATE trretmutasi SET RtMuKonfTgl='', RtMuKonfUsr='' WHERE RtMuANo='$RtMuANo'");
            echo "BATAL"; //Sukses
          }
        }
        $this->db->trans_complete();
      } else {
        echo "NF"; //Not Found
      }
    }
  }
  function cari_mu() {
  	if(!$this->input->is_ajax_request()) {
  		exit('No direct script access allowed');
  	} else {
  		$keyword = $this->input->get("query",TRUE);
  		$data = $this->db->query("SELECT t.*, ga.GdANo GdANoa, ga.GdKd GdKda, ga.GdNm GdNma, 
  			gb.GdANo GdANob, gb.GdKd GdKdb, gb.GdNm GdNmb 
  			FROM trmutasi t 
  			left join msgud ga on t.GdANo1=ga.GdAno
  			left join msgud gb on t.GdANo2=gb.GdAno
  			where t.MuANo like '%".$keyword."%' and t.MuKonfTgl<>''
  			order by t.MuANo desc limit 20 ");
  		$arr['query'] = $keyword;
  		if($data->num_rows()>0) {
  			foreach($data->result() as $row){
  				$arr['suggestions'][] = array(
  					'value'   => $row->MuANo,
  					'id'      => $row->MuANo,
  					'MuTgl'   => tgl($row->MuTgl),
  					'MuKet'   => $row->MuKet,
  					'GdKd1'   => $row->GdKda,
  					'GdANoa'  => $row->GdANoa,
  					'GdNma'   => $row->GdNma,
  					'GdANob'  => $row->GdANob,
  					'GdKd2'   => $row->GdKdb,
  					'GdNmb'   => $row->GdNmb,
  					'SaNm'    => $row->SaNm,
  					'MuSopir' => $row->MuSopir
  				);
  			}
  			echo json_encode($arr);
  		} else {
  			$arr['suggestions'][] = array(
  				'value'   => "Mutasi tidak ditemukan",
  				'id'      => "",
  				'MuTgl'   => "",
  				'MuKet'   => "",
  				'GdANoa'  => '',
  				'GdNma'   => "",
  				'GdKd1'   => "",
  				'GdANob'  => '',
  				'GdNmb'   => "",
  				'GdKd2'   => "",
  				'SaNm'    => "",
  				'MuSopir' => ""
  			);
  			echo json_encode($arr);
  		}
  	}
  }
  function dm_to_tmp($act) {
  	$id = $this->input->post('id');
  	$w = [
  		'ip'    => $this->input->ip_address(),
  		'user'  => $this->session->userdata("user_id"),
  		'status'=> $act
  	];
  	$this->db->where($w)->delete('tempo');
  	if($act=='upd_ret_mts') {
  		$p = $this->db->select('d.PdSeri, d.DMuSeq, p.PdNm, IFNULL(a.DRtMuQtyRetur, 0) DRtMuQtyRetur,
  			d.PdANo, d.DMuQty, p.PdSat, m.MrNm')->where('d.MuANo', substr($id, 0, 15))
  		->join('msprod p', 'p.PdANo=d.PdANo')->join('msmerk m', 'p.MrANo=m.MrANo')
  		->join("detretmutasi a", "a.RtMuANo='$id' AND a.DRtMuSeq=d.DMuSeq", 'LEFT')
  		->get('detmutasi d')->result();
  	} else {
  		$p = $this->db->select('d.*, p.PdNm, p.PdSat, m.MrNm, 0 DRtMuQtyRetur')
  		->where('MuANo', $id)
  		->join('msprod p', 'p.PdANo=d.PdANo')->join('msmerk m', 'p.MrANo=m.MrANo')
  		->get('detmutasi d')->result();
  	}
  	foreach($p as $k => $v) {
  		$id = substr($id, 0, 15);
  		$jr = $this->db->select('IFNULL(SUM(DRtMuQtyRetur), 0) retur')
  		->where('RtMuANo LIKE', $id.'%')->where('DRtMuSeq', $v->DMuSeq)
  		->get('detretmutasi')->result();
  		$max = $v->DMuQty - $jr[0]->retur + $v->DRtMuQtyRetur;
  		if($max>0) {
  			$det = [
  				'pdano' => $v->PdANo,
  				'pdnm'  => $v->PdNm,
  				'merk'  => $v->MrNm,
  				'pdsat' => $v->PdSat,
  				'seri'  => $v->PdSeri,
  				'qty'   => $max,
  				'hjk'   => $v->DRtMuQtyRetur,
  				'hpp'   => $v->DMuSeq,
  				'ip'    => $this->input->ip_address(),
  				'user'  => $this->session->userdata("user_id"),
  				'tgl'   => date('Ymd'),
  				'status'=> $act
  			];
  			$this->db->insert("tempo", $det);
  		}
  	}
  }
}
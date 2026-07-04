<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class fakturpajak_model extends CI_Model{
	function __construct()
	{
		parent::__construct();
	}

	function data_lawan($field='',$key='',$order=''){
		$this->db->select('*');
		$this->db->from('mslawanpajak');
		if($key!=''){
				$this->db->like($field,$key);
		}
		if($order!=''){
				$this->db->order_by($order);
		}else{
				$this->db->order_by('nama asc');
		}
		$query=$this->db->get()->result();
		return $query;
	}

	function total_rows($key=NULL, $param=NULL) {
		$q = $this->db->select('*')->from('trfaktur_pajak');
		if(isset($param['kolom']) && $param['kolom']!="") {
				$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
		}
		if(isset($param['select2']) && $param['select2']!="") {
				$q = $q->where("o.NFVia", $param['select2']);
		}

		return $this->db->count_all_results();
	}

	function get_limit_data($limit, $start=0, $key=NULL, $param=NULL, $order="ASC") {
		$q = $this->db->select('tp.*,mp.nama')
		->from('trfaktur_pajak tp')
		->join('mslawanpajak mp', 'tp.npwp_lawan=mp.npwp')
		->order_by('tp.create_at desc')
		->limit($limit, $start);

		$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
		

		if(isset($param['select1']) && $param['select1']!="") {
			$q = $q->where("tp.masa", $param['select1']);
		}
		if(isset($param['select2']) && $param['select2']!="") {
				$q = $q->where("tp.tahun", $param['select2']);
		}

		if(isset($param['kolom_order']) && !empty($param['kolom_order'])) {
				$q = $q->order_by($param['kolom_order'], $order);
				
		} else {
				$q = $q->order_by('tp.no_faktur', $order);    
		}


		return $this->db->get()->result();
	}

	function get_by_id($id) {
		$m = $this->db->select('tp.*,mp.*')
		->where('tp.id_fakturpajak', $id)
		->join('mslawanpajak mp', 'tp.npwp_lawan=mp.npwp')
		->get('trfaktur_pajak tp')->result();
 
		// if(sizeof($m)>0) {
		// 		$m   = $m[0];
		// 		$m->det = $this->db->select('s.*,p.PdNm')->join('msprod p','s.PdANo=p.PdANo')->where('SOANo', $m->referensi)->get('detso s')->result();
		
		// 		return $m;
		// } else {
		// 		return false;
		// }

		if(sizeof($m)>0) {
			$m   = $m[0];
			$m->det = $this->db->select('s.*,p.PdNm')->join('msprod p','s.PdANo=p.PdANo')->where('SOANo', $m->referensi)->get('detso s')->result();
	
					return $m;
			} else {
					return false;
			}
		}


		function insert($data) {
			$this->db->insert('mslawanpajak',$data);
		}
		
		function insertTrfaktur($dataTrfaktur){
			$this->db->insert('trfaktur_pajak', $dataTrfaktur);
		}

		function update($id, $data){
			$this->db->where('id_fakturpajak', $id)->update('trfaktur_pajak', $data);
		}

		function updateLawanPajak($id, $dataLawanPajak){
			$this->db->where('npwp', $id)->update('mslawanpajak', $dataLawanPajak);
		}

		

		function delete($id) {
			$this->db->where('id_fakturpajak', $id)->delete('trfaktur_pajak');
		// 	$this->db->where('npwp', $npwp)->delete('mslawanpajak');
		}

		function deleteLawan($npwp){
			$this->db->where('npwp', $npwp)->delete('mslawanpajak');
		}

		

		
	

		


}

?>
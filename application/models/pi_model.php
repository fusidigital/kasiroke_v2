<?php

if(!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pi_model extends CI_Model {
	function __construct() {
		parent::__construct();
	}

	function total_rows($key=NULL, $param=null) {
		$this->db->_protect_identifiers=false;
		$q = $this->db->select("a.*, e.SpNm")
		->from("trpi a")
		->join("mssupp e","a.SpANo=e.SpANo");

		if (isset($param['kode']) && $param['kode']!="") {
			$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE);
		} else {
			$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE);
		}

		if ($param['kolom']!="a.PIANo") {
			$q = $q->order_by("a.PIANo", "DESC");
		}

		if (isset($param['f']) && $param['f']!="") {
			$q = $q->where("IF((a.PITglFnlz)='', '0','1') ='".$param['f']."'");
		}

		return $q->get()->num_rows();
	}

	function get_limit_data($limit, $start=0, $key=NULL, $param=null, $order="DESC") {
		$this->db->_protect_identifiers=false;
		$q = $this->db->select("a.*, e.SpNm")
		->from("trpi a")
		->join("mssupp e","a.SpANo=e.SpANo")
		->limit($limit, $start);

		if (isset($param['kode']) && $param['kode']!="") {
			$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE)
			->order_by($param['kolom_order'], $order);
		} else {
			$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE)
			->order_by('a.PILsUpd', $order);
		}

		if ($param['kolom']!="a.PIANo") {
			$q = $q->order_by("a.PIANo", "DESC");
		}
		if (isset($param['f']) && $param['f']!="") {
			$q = $q->where("IF((a.PITglFnlz)='', '0','1') ='".$param['f']."'");
		}

		// if (isset($param['kode_field']) && $param['kode_field']!="" ) {
		// 	$q = $q->where($param['kode_field']." LIKE '%".$param['kode']."%'", null,  false);
		// }
		// $q->get()->result();
		// var_dump($this->db->last_query());die;

		return $q->get()->result();
	}


	function get_by_id($id) {
		$this->db->_protect_identifiers=false;
		return $this->db->select("a.*, b.*")
		->join("mssupp b","a.SpANo=b.SpANo","LEFT")
		->where("a.PIANo", $id)
		->get("trpi a")->result();
	}

	function tambah_tempo($d, $s=0) {
		$this->db->trans_start();
		$d['user'] = $this->session->userdata('user_id');
		$d['ip']   = $this->input->ip_address();
		if($s==0) {
			$this->db->insert('tempo', $d);
		} else {
			$this->db->where('seq', $s)->update('tempo', $d);
		}
		$this->db->trans_complete();
		return $this->db->trans_status()===FALSE ? "ERROR: ".$this->db->_error_message() : '1';
	}

	function clear_tempo($tipe) {
		$this->db->where('status', $tipe)
		->where('user', $this->session->userdata('user_id'))
		->where('ip', $this->input->ip_address())
		->delete('tempo');
	}

	function get_new_piID($p="PI", $tgl=null) {
		$pre = getconfig("pre");
		$pre = ($pre!=""?$pre:"yk").".".$p;
		if($tgl==null) { $tgl = date('ym'); }

		$q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(PIANo,6),'/','') AS signed)),1000)+1 new_id 
			FROM trpi a WHERE SUBSTR(PIANo,6,4) = '$tgl'")->row();
		$new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
		if(substr($new_id, 2, 3)=="000") {
			$new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
		} else {
			$new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
		}
		return $new_id;
	}
}
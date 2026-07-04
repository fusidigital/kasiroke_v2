<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class draftsq_model extends CI_Model {
	function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers=false;
	}

	function already($user, $ip, $seq) {
		$d = $this->db->select('d.*, c.CsNm, s.SaNm')
		->join('mscust c', 'd.CsANo=c.CsANo')
		->join('mssales s', 'd.SOSales=s.SaANo')
		->where('SOUsr', $user)
		->where('ip', $ip)
		->where('seq', $seq)
		->get('trdraftsq d')->result();

		return count($d)>0 ? $d[0] : 0;
	}

	function total_rows($key = NULL, $param = null) {
		$this->db->_protect_identifiers=false;
		$q = $this->db->select()
		->from("trdraftsq a")
	    ->where('a.SOUsr', $param['user'])
	    ->where('a.ip', $param['ip'])
	    ->where('tgl like', date('Y-m-d%'));

		if ($key!="") {
			if (isset($param['kode']) && $param['kode']!="") {
				$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
			} else {
				$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
			}
		}

		if (isset($param['f']) && $param['f']!="") {
			$q = $q->where("IF((a.SOTglFnlz)='', '0','1') ='".$param['f']."'");
		}

		return $q->get()->num_rows();
	}

	function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order = "asc") {
		$this->db->_protect_identifiers=false;
		$q = $this->db->select("a.*, s.SaNm")
		->from("trdraftsq a")
		->join("mssales s","s.SaANo=a.SOSales","LEFT")
	    ->where('a.SOUsr', $param['user'])
	    ->where('a.ip', $param['ip'])
	    ->where('tgl like', date('Y-m-d%'))
	    ->order_by('a.tgl', $order)
		->limit($limit,$start);

		if (isset($param['kode_field']) && $param['kode_field']!="" ) {
			$q = $q->where($param['kode_field']." LIKE '%".$param['kode']."%'", null,  false);
		}
		return $q->get()->result();
	}

	function get_tele_nm() {
		$d = $this->db->select('UsrNm')
		->where('UsrANo', $this->session->userdata("user_id"))
		->get('msuserid')->result();

		return count($d)>0 ? $d[0]->UsrNm : "invalid UsrANo";
	}
}

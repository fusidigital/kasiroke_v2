<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Retur_mutasi_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->db->_protect_identifiers=false;
	}

	function get_all()
	{
		$this->db->order_by('RtMuANo', 'DESC');
		return $this->db->get('trretmutasi')->result();
	}

	function get_by_id($id)
	{
		$this->db->select('a.*,b.GdKd GdKd1,b.GdANo GdANo1,b.GdNm GdNm1,c.GdKd GdKd2,c.GdANo GdANo2,c.GdNm GdNm2,
			m.MuTgl, m.MuKet, m.SaNm, m.MuSopir')
		->join('msgud b','a.GdANo1=b.GdANo','left')
		->join('msgud c','a.GdANo2=c.GdANo','left')
		->join('trmutasi m', 'SUBSTR(a.RtMuANo,0,15)=m.MuANo', 'left')
		->where('a.RtMuANo', $id);
		$x = $this->db->get('trretmutasi a')->result();
		return sizeof($x)>0 ? $x[0] : false;
	}

	function total_rows($key = NULL,$param=null) {
		$this->db->_protect_identifiers=false;
		$q = $this->db->select('a.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm')
		->from('trretmutasi a')
		->join('msgud b','a.GdANo1=b.GdANo','left')
		->join('msgud c','a.GdANo2=c.GdANo','left')
		->join('msuserid d','a.RtMuLsUsr=d.UsrANo','left')
		->where("a.RtMuTgl != ''");

		if ($key!='') {
			$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
		}

		if (isset($param['select2']) && $param['select2']!='') {
			$q = $q->where("IF(a.RtMuKonfTgl='' OR a.RtMuKonfTgl IS NULL, 'Belum','Sudah')  = '".$param['select2']."'");
		}
		if (isset($param['gd1']) && $param['gd1']!='') {
			$q = $q->where("a.GdANo1",$param['gd1']);
		}

		if (isset($param['gd2']) && $param['gd2']!='') {
			$q = $q->where("a.GdANo2",$param['gd2']);
		}

		if (isset($param['kode_field']) && $param['kode_field']!="") {
			if (isset($param['input2']) && $param['input2']!="") {
				$q = $q->join("detretmutasi e","a.RtMuANo=e.RtMuANo","LEFT")
				->join("msprod f","f.PdANo=e.PdANo","LEFT")
				->join("msmerk g","f.MrANo=g.MrANo","LEFT")
				->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
			}
		}

		return $this->db->count_all_results();
	}

	function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="desc") {
		$this->db->_protect_identifiers=false;
		$q = $this->db->select('a.*, b.GdKd GdKd1, b.GdNm GdNm1, c.GdKd GdKd2, c.GdNm GdNm2, d.UsrKd, d.UsrNm')
		->from('trretmutasi a')
		->join('msgud b','a.GdANo1=b.GdANo','left')
		->join('msgud c','a.GdANo2=c.GdANo','left')
		->join('msuserid d','a.RtMuLsUsr=d.UsrANo','left')
		->where("a.RtMuTgl != ''")
		->group_by("a.RtMuANo")
		->limit($limit, $start);

		if ($key!='') {
			$q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
		}
		if (isset($param['select2']) && $param['select2']!='') {
			$q = $q->having("IF(a.RtMuKonfTgl='' OR a.RtMuKonfTgl IS NULL, 'Belum','Sudah')  = '".$param['select2']."'");
		}
		if (isset($param['gd1']) && $param['gd1']!='') {
			$q = $q->where("a.GdANo1",$param['gd1']);
		}

		if (isset($param['gd2']) && $param['gd2']!='') {
			$q = $q->where("a.GdANo2",$param['gd2']);
		}

		if (isset($param['kode_field']) && $param['kode_field']!="") {
			if (isset($param['input2']) && $param['input2']!="") {
				$q = $q->join("detretmutasi e","a.RtMuANo=e.RtMuANo","LEFT")
				->join("msprod f","f.PdANo=e.PdANo","LEFT")
				->join("msmerk g","f.MrANo=g.MrANo","LEFT")
				->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
			}
		}

		if(!empty($param['kolom_order'])) {
			$q->order_by($param['kolom_order'], $order);
		} else {
			$q->order_by('a.RtMuLsUpd', $order);
		}

		return $this->db->get()->result();
	}

	function get_produk($RtMuANo = '') {
		return $this->db->query("SELECT *, e.PdSeri FROM trretmutasi d
			left join detretmutasi a on a.RtMuANo=d.RtMuANo
			left JOIN msprod b ON b.PdANo=a.PdANo
			left JOIN msmerk c ON c.MrANo=b.MrANo
			left JOIN detmutasi e ON b.PdANo=e.PdANo AND e.MuANo=SUBSTR(a.RtMuANo, 1, 15)
			WHERE a.RtMuANo='$RtMuANo'")->result();
	}

	function get_new_rmid($mu='') {
		if(!empty($mu)) {
			$q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.RtMuANo,2) AS SIGNED)),0)+1 AS newid", FALSE)
			->where("LEFT(a.RtMuANo,15)='$mu'", NULL, FALSE)
			->get("trretmutasi a")->result();

			if(sizeof($q)>0) {
				return $mu."-RM".str_pad($q[0]->newid, 2, '0', STR_PAD_LEFT);
			} else {
				return $mu."-RM01";
			}
		}
	}

	function isexist_ID($id) {
		$q = $this->db->where("RtMuANo",$id)
		->get("trretmutasi")
		->num_rows();
		return ($q>0);
	}

	function insert_ID($id = null) {
		if ($id!=null) {
			$user = $this->session->userdata('user_id');
			$data = [
				'RtMuANo'   => $id,
				'RtMuLsUsr' => $user,
				'MuLsUpd'   => date('ymdhi')
			];
			$this->db->insert('trretmutasi',$data);
			return true;
		} else {
			return false;
		}
	}

	function insert($data) {
		$this->db->insert('trretmutasi', $data);
	}

	function update($id, $data) {
		$this->db->where('RtMuANo', $id);
		$this->db->update('trretmutasi', $data);
	}

	function delete($id) {
		if ($id!="") {
			$this->db->where('RtMuANo', $id);
			$this->db->delete('detretmutasi');
			$this->db->where('RtMuANo', $id);
			$this->db->delete('trretmutasi');
		}
	}

	function update_print($id) {
		$this->db->query("UPDATE trretmutasi SET RtMuPrint=RtMuPrint+1 WHERE RtMuANo='".$id."'");
	}
}

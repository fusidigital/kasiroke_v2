<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Filter_laporan extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		cek_session();
	}

	function cari_acp(){
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$keyword = $this->input->get("query",TRUE);
			$data = $this->db->query("SELECT * from msaccper where acplock='N' and concat(acpkd,' - ',acpnm) like '%$keyword%'  limit 20");
			$arr['query'] = $keyword;
			foreach($data->result() as $row){
				$arr['suggestions'][] = array(
					'value'     => $row->AcPKd.' - '.$row->AcPNm,
					'id'        => $row->AcPKd,
					'nama'      => $row->AcPNm,
					);
			}
			if ($data->num_rows()>0) {
				echo json_encode($arr);
			} else {
				$arr['suggestions'][] = array(
					'value'     => "Akun Perkiraan tidak ditemukan",
					'id'        => "",
					'nama'      => "",
					);
				echo json_encode($arr);
			}
		}
	}

	function cari_acs(){
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$keyword = $this->input->get("query",TRUE);
			$data = $this->db->query("SELECT * from msaccsub where acslock='N' and concat(acskd,' - ',acsnm) like '%$keyword%'  limit 20");
			$arr['query'] = $keyword;
			foreach($data->result() as $row){
				$arr['suggestions'][] = array(
					'value'     => $row->AcSKd.' - '.$row->AcSNm,
					'id'        => $row->AcSKd,
					'nama'      => $row->AcSNm,
					);
			}
			if ($data->num_rows()>0) {
				echo json_encode($arr);
			} else {
				$arr['suggestions'][] = array(
					'value'     => "Sub Akun Perkiraan tidak ditemukan",
					'id'        => "",
					'nama'      => "",
					);
				echo json_encode($arr);
			}
		}
	}

	function cari_acg(){
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$keyword = $this->input->get("query",TRUE);
			$data = $this->db->query("SELECT * from msaccgrp where acglock='N' and concat(acgkd,' - ',acgnm) like '%$keyword%'  limit 20");
			$arr['query'] = $keyword;
			foreach($data->result() as $row){
				$arr['suggestions'][] = array(
					'value'     => $row->AcGKd.' - '.$row->AcGNm,
					'id'        => $row->AcGKd,
					'nama'      => $row->AcGNm,
					);
			}
			if ($data->num_rows()>0) {
				echo json_encode($arr);
			} else {
				$arr['suggestions'][] = array(
					'value'     => "Grup Akun Perkiraan tidak ditemukan",
					'id'        => "",
					'nama'      => "",
					);
				echo json_encode($arr);
			}
		}
	}

}
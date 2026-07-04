<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class subperkiraan_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->select('*')
        ->from('msaccsub s')
        ->join('msaccgrp g','g.AcGKd=left(s.AcSKd,2)','left')
        ->where('s.AcSKd', $id);

        return $this->db->get()->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('msaccsub s')
        ->join('msaccgrp g','g.AcGKd=left(s.AcSKd,2)','left');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "ASC") {
        $q = $this->db->select('*')
        ->from('msaccsub s')
        ->join('msaccgrp g','g.AcGKd=left(s.AcSKd,2)','left')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order);

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }

        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('msaccsub', $data);
    }

    function update($id, $data)
    {
        $this->db->where('AcSKd', $id);
        $this->db->update('msaccsub', $data);
    }

    function delete($id)
    {
        $this->db->where('AcSKd', $id);
        $this->db->delete('msaccsub');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(AcSKd,3)) as AcSKd from msaccsub limit 1");
        $autoId = (int) $no->row()->AcSKd;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("AcSKd",$id)
        ->get("msaccsub")->row();
        if ($cek->AcSLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
          'AcSLock'  => $l,
          'AcSLsUpd' => date('ymdhi'),
          'AcSLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("msaccsub",$data, array('AcSKd' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}

}

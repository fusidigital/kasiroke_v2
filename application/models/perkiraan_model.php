<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class perkiraan_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $q = $this->db->select()
        ->join("msaccsub b","left(a.AcPKd,5)=b.AcSKd")
        ->where("a.AcPKd", $id)->get("msaccper a");

        return $q->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('msaccper');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('msaccper a')
        ->join('msaccsub b','LEFT(a.AcPKd,5)=b.AcSKd')
        ->join('msaccgrp c','LEFT(a.AcPKd,2)=c.AcGKd')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order);
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('msaccper', $data);
    }

    function update($id, $data)
    {
        $this->db->where('AcPKd', $id);
        $this->db->update('msaccper', $data);
    }

    function delete($id)
    {
        $this->db->where('AcPKd', $id);
        $this->db->delete('msaccper');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(AcPKd,3)) as AcPKd from msaccper limit 1");
        $autoId = (int) $no->row()->AcPKd;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("AcPKd",$id)
        ->get("msaccper")->row();
        if ($cek->AcPLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
        'AcPLock'  => $l,
        'AcPLsUpd' => date('ymdhi'),
        'AcPLsUsr' => $this->session->userdata('user_id')
    );
      $this->db->update("msaccper",$data, array('AcPKd' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}

}

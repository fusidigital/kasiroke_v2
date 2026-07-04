<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class group_akun_perkiraan_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->where('AcGKd', $id);
        return $this->db->get('msaccgrp')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('msaccgrp');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('msaccgrp')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order);
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('msaccgrp', $data);
    }

    function update($id, $data)
    {
        $this->db->where('AcGKd', $id);
        $this->db->update('msaccgrp', $data);
    }

    function delete($id)
    {
        $this->db->where('AcGKd', $id);
        $this->db->delete('msaccgrp');
    }

    function nourut()
    {

    }

    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("AcGKd",$id)
        ->get("msaccgrp")->row();
        if ($cek->AcGLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
          'AcGLock'  => $l,
          'AcGLsUpd' => date('ymdhi'),
          'AcGLsUsr' => $this->session->userdata('user_id')
      );
      $this->db->update("msaccgrp",$data, array('AcGKd' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}

}

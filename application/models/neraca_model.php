<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Neraca_model extends CI_Model
{

  function __construct()
  {
    parent::__construct();
    $this->db->_protect_identifiers=false;
  }
  function get_by_id($id)
  {
    $this->db->where('JmANo', $id);
    return $this->db->get('trjuman')->row();
  }

  function total_rows($key = NULL, $param=NULL) {
    $q = $this->db->select('*')
    ->from('trjuman');
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->count_all_results();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
    $q = $this->db->select('*')
    ->from('trjuman')
    ->limit($limit, $start)
    ->order_by($param['kolom'] ,$order);
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }
    return $this->db->get()->result();
  }


  function insert($data)
  {
    $this->db->insert('trjuman', $data);
  }

  function update($id, $data)
  {
    $this->db->where('JmANo', $id);
    $this->db->update('trjuman', $data);
  }

  function delete($id)
  {
    $this->db->where('JmANo', $id);
    $this->db->delete('trjuman');
  }

}

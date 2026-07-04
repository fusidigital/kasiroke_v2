<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Merek_model extends CI_Model
{

  public $table = 'msmerk';
  public $id = 'MrANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }

    // get data by id
  function get_by_id($id)
  {
    $this->db->where('m.MrANo', $id);
    $this->db->join("msuserid u","u.UsrANo=m.MrLsUsr","left");

    return $this->db->get('msmerk m')->row();
  }

  function get_filter_data($limit, $start = 0, $key = NULL, $param = null, $order=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('msmerk a')
    ->order_by($param, $order)
    ->limit($limit, $start);

    if ($key!='') {
      $q = $q->where("(".$param." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }

    return $this->db->get()->result();
  }
    // get total rows
  function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('msmerk');

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }

    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("MrLock = '".$param['select1']."'");
    }
    return $this->db->count_all_results();
  }

  function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('msmerk')
    ->limit($limit, $start);

    if ($key!='') {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("MrLock = '".$param['select1']."'");
    }

    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    }
    $q->order_by($param['kolom'], $order);

    return $this->db->get()->result();
  }

  function total_rows_modal($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('msmerk');

    if ($key!='') {
      $q = $q->where("(".$param['kolom_po']." LIKE '%".$key."%')",NULL,FALSE);
    }else{

    }

    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("MrLock = '".$param['select1']."'");
    }
    return $this->db->count_all_results();
  }

  function get_merk_modal($limit, $start = 0, $key = NULL, $param = null, $order=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('*') 
    ->from('msmerk')
    ->order_by($param['kolom_po'], $order)
    ->limit($limit, $start);

    if ($key!='') {
      $q = $q->where("(".$param['kolom_po']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("MrLock = '".$param['select1']."'");
    }

    return $this->db->get()->result();
  }

  public function nourut()   {
    $this->db->select('RIGHT(MrANo,4) as kode', FALSE)->order_by('MrANo','DESC')->limit(1);    
    $query = $this->db->get('msmerk');   
    if($query->num_rows() <> 0){        
     $data = $query->row();      
     $kode = intval($data->kode) + 1;    
   }else {          
     $kode = 1;    
   }
          $kodemax = str_pad($kode, 4, "0", STR_PAD_LEFT); // angka 4 menunjukkan jumlah digit angka 0
          $kodejadi = "yk".$kodemax;    // hasilnya ODJ-9921-0001 dst.
          return $kodejadi;  
        }

        function lock($id = "")
        {
          if ($id!="") {
            $cek = $this->db->where("MrANo",$id)
            ->get("msmerk")->row();
            if ($cek->MrLock=="Y") {
              $l = "N";
            } else {
              $l = "Y";
            }
            $data = array(
              'MrLock'  => $l,
              'MrLsUpd' => date('ymdhi'),
              'MrLsUsr' => $this->session->userdata('user_id')
            );
            $this->db->update("msmerk",$data, array('MrANo' => $id));
            return ($l=="N"?"unlock":"lock");
          }
        }


    // insert data
        function insert($data)
        {
          $this->db->insert($this->table, $data);
        }

    // update data
        function update($id, $data)
        {
          $this->db->where($this->id, $id);
          $this->db->update($this->table, $data);
        }

    // delete data
        function delete($id)
        {
          $this->db->where($this->id, $id);
          $this->db->delete($this->table);
        }

      }

<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class rencanabayarsuplier_model extends CI_Model
{
  public $table = 'trrencanabayar';
  public $id = 'KBANo';
  var $column_order = array(null, 'KBANo','SpNm','nominal','tgl_tempo'); //set column field database for datatable orderable
  var $column_search = array('KBANo','SpNm','tgl_tempo'); //set column field database for datatable searchable 
  var $order = array('tgl_tempo' => 'asc');



  function __construct()
  {
      parent::__construct();
      $this->db->_protect_identifiers=false;
  }

  function insert($data)
  {
    $this->db->insert($this->table, $data);
  }

  function update($id, $data)
  {
    $this->db->update($this->table, $data, array('id_rencanabyr' => $id));
  }

  private function _get_datatables_query()
  {
    $this->db->from($this->table);
    $i = 0;
    
    foreach ($this->column_search as $item){
      if($_POST['search']['value']) {
          if($i===0){
             // $this->db->group_start();
              
              $this->db->like($item, $_POST['search']['value']);
          }else{
            if($item=='tgl_tempo'){
              $this->db->or_like($item, str_replace("/","-",$_POST['search']['value']) );
            }else{
              $this->db->or_like($item, $_POST['search']['value']);
            }
              
          }
         // if(count($this->column_search) - 1 == $i) 
         // $this->db->group_end(); 
      }
      $i++;
    }
        
    if(isset($_POST['order'])) {
        $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
    }else if(isset($this->order)){
        $order = $this->order;
        $this->db->order_by(key($order), $order[key($order)]);
    }
  }

  function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
 
    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
 
    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

  function dataslide($tglStart,$tglEnd){
    $q = $this->db->select('*')
          ->from($this->table)
          ->where("(tgl_create BETWEEN '$tglStart' AND '$tglEnd')")
          ->order_by('tgl_create desc');
    return $q->get()->result_array();
  }

  function delete($id){
    $this->db->where('id_rencanabyr', $id);
    $this->db->delete($this->table);
  }
}
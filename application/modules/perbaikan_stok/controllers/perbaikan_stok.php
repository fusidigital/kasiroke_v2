<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Perbaikan_stok extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Perbaikan_stok_model', 'Log_model'));
    $this->load->library(array('form_validation'));
    cek_session();
  }

  public function index($act=null, $id=null)
  {
  //  if(cek_akses('do')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'perbaikan_stok/search';
    $this->ajax_pagination->initialize($config);

      //get the posts data
    $data = array(
      'act'       => $act,
      'id_sct'    => $id,
      'data'      => NULL,
      'q'         => NULL,
      'pagination'=> $this->ajax_pagination->create_script(),
      'total_rows'=> NULL,
      'start'     => NULL,
    );
    $this->load->view('template');
    $this->load->view('perbaikan_stok/trdo_list', $data);
    $this->load->view('footer');
  }

  function search($pg = 0)
  {   
    $this->load->library('Ajax_pagination');
    $this->perPage = 20;
    $page = $this->input->post('page');

    if(!$page){
      $start = $pg;
    }else{
      $start = $page;
    }
    $q = $this->input->post('keyword');
    $field = $this->input->post('name');
    $value = $this->input->post('value');
    $param = array($field[0] => $value[0]);

    for ($i=0; $i < count($field); $i++) { 
      $param[$field[$i]] = $value[$i];
    }

    //total rows count
    $totalRec = 20;
    if ($this->input->post('limit')=="true") {
      $start = 0;
      if ($totalRec>$this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Perbaikan_stok_model->total_rows($q, $param);
    }
    $order = "ASC";
    if ($this->input->post('desc')=="true") {
      $order = "DESC";
    }
    $delivery = $this->Perbaikan_stok_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    //pagination configuration
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['base_url']    = base_url().'delivery/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    //get the posts data
    $data = array(
      'data' => $delivery,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );

    //load the view
    $this->load->view('perbaikan_stok/trdo_list_ajax', $data, FALSE);
  }

  public function perbaiki() 
  {
    $DOANo = $this->input->post("DOANo");
    $GdANo = $this->input->post("GdANo");
    $gdkd = $this->input->post("gdkd");
    if ($DOANo!="") {
      $this->db->query("UPDATE trdo SET GdANo='".$GdANo."' where DOANo='".$DOANo."'");
      $this->Log_model->log("PERBAIKAN DO GANTI GUDANG DARI ".$gdkd." KE GUDANG ".$GdANo." DO:".$DOANo);
      echo "OK";
    } else {
      echo "notfound";
    }
  }
}
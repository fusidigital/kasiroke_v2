<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Stok extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('Stok_model');
    $this->load->library('form_validation');
    cek_session();
  }

  public function index(){
    if(cek_akses('is')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    //pagination configuration
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'stok/search';
    $this->ajax_pagination->initialize($config);

    //get the posts data
    $data = array(
      'stok'=> NULL,
      'q'         => NULL,
      'pagination'=> NULL,
      'total_rows'=> NULL,
      'start'     => NULL,
    );
    $this->load->view('template');
    $this->load->view('stok/trstok_list', $data);
  }

  public function search($pg=0)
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
    $param['ckstok'] = $this->input->post('stok');
    //total rows count
    $totalRec = 20;
    if ($this->input->post('limit')=="true") {
      $start = 0;
      if ($totalRec > $this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Stok_model->total_rows($q, $param);
    }
    $order = "ASC";
    if ($this->input->post('desc')=="true") {
      $order = "DESC";
    }
    $stok = $this->Stok_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    //pagination configuration
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'stok/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    //get the posts data
    $data = array(
      'stok' => $stok,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );

    //load the view
    $this->load->view('stok/ajax_list', $data, FALSE);
  }

  public function infostok()
  {
    $id = $this->input->post('PdANo');
    $row = $this->Stok_model->ambil_brg($id);
    $totalstk=$this->Stok_model->totalstok($id);

    $data = array(
      'stok' => $this->Stok_model->datastok($id),
      'totalstok' => $totalstk->totalstok,
      'merk' => $row->MrNm,
      'PdANo' => $row->PdANo,
      'PdNm' => $row->PdNm,
    );
    $this->load->view('stok/trstok_read', $data);
  }

  public function listopname($export=0) {
    $par = $this->input->post();
    $data['opn'] = $this->Stok_model->stok_opname($par);
    $this->load->view('stok/ajax_list_opname', $data);
  }

}

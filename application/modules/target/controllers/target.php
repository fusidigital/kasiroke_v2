<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Target extends CI_Controller {
  function __construct() {
    parent::__construct();
    $this->load->model(['Target_model', 'Log_model']);
    cek_session();
  }

  public function index($act = null, $id = null) {
    if(cek_akses('mt')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['link_func']   = 'getData';
    $config['keyword']     = '#keyword';
    $config['base_url']    = base_url().'target/search';
    $this->ajax_pagination->initialize($config);
    $target_script = $this->ajax_pagination->create_script();

    $data = array(
      'act'               => $act,
      'id_sct'            => $id,
      'rp_data'           => NULL,
      'q'                 => NULL,
      'pagination'        => NULL,
      'total_rows'        => NULL,
      'start'             => NULL,
      'rp_script'         => $target_script
    );

    $this->load->view('template');
    $this->load->view('target/target_list', $data);
    $this->load->view('footer');
    $this->session->unset_userdata('message');
  }

  public function search($pg=0) {
    $this->load->library('Ajax_pagination');
    $this->perPage = 20;
    $page = $this->input->post('page');

    if (!$page) {
      $start = $pg;
    } else {
      $start = $page;
    }
    $q     = $this->input->post('keyword');
    $field = $this->input->post('name');
    $value = $this->input->post('value');
    $param = array($field[0] => $value[0], $field[1] => $value[1]);

    for ($i = 0; $i < count($field); $i++) {
      $param[$field[$i]] = $value[$i];
    }

    $totalRec = 20;
    if ($this->input->post('limit') == "true") {
      $start = 0;
      if ($totalRec > $this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Target_model->total_rows($q, $param);
    }
    $order = "ASC";
    if ($this->input->post('desc') == "true") {
      $order = "DESC";
    }
    $data = $this->Target_model->get_limit_data($this->perPage, $start, $q, $param, $order);
    // echo "<pre>";var_dump($po);die;

    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'target/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    $data = array(
      'data'       => $data,
      'q'          => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start'      => $start,
    );

    $this->load->view('target/target_list_ajax', $data, FALSE);
  }

  public function read($btn='Read') {
    $id = null !== $this->input->post("id") ? $this->input->post("id") : 0;
    $row = $this->Target_model->get_by_id($id);
    $data = [
      'button'    => $btn,
      'action'    => "",
      'TgId'      => isset($row->TgId) ? $row->TgId : "",
      'TgPeriode' => isset($row->TgPeriode) ? $row->TgPeriode : "",
      'TgStart'   => isset($row->TgStart) ? $row->TgStart : "",
      'TgEnd'     => isset($row->TgEnd) ? $row->TgEnd : "",
      'TgLsUsrNm' => isset($row->TgLsUsrNm) ? $row->TgLsUsrNm : "",
      'TgLsUpd'   => isset($row->TgLsUpd) ? $row->TgLsUpd : "",
      'detail'    => isset($row->detail) ? $row->detail : []
    ];    
    $this->load->view('target/target_form', $data);
  }

  public function create() {
    $id = null !== $this->input->post("id") ? $this->input->post("id") : 0;
    $row = $this->Target_model->get_by_id($id);
    $data = [
      'button'    => 'Create',
      'action'    => "",
      'TgId'      => isset($row->TgId) ? $row->TgId : "",
      'TgPeriode' => isset($row->TgPeriode) ? $row->TgPeriode : date("Y"),
      'TgStart'   => isset($row->TgStart) ? $row->TgStart : "",
      'TgEnd'     => isset($row->TgEnd) ? $row->TgEnd : "",
      'TgLsUsrNm' => isset($row->TgLsUsrNm) ? $row->TgLsUsrNm : "",
      'TgLsUpd'   => isset($row->TgLsUpd) ? $row->TgLsUpd : "",
      'detail'    => isset($row->detail) ? $row->detail : []
    ];
    $this->load->view('target/target_form', $data);
  }

  public function create_action() {
    $p = $this->input->post();

    $this->db->trans_start();
    $TgPeriode = $p['TgPeriode'];
    $id        = isset($p['TgId']) ? $p['TgId'] : '';
    $detail    = $p['detail'];

    $dat = array(
      'TgPeriode' => $TgPeriode,
      'TgStart'   => $TgPeriode.'0101',
      'TgEnd'     => $TgPeriode.'1231',
      'TgLsUsr'   => $this->session->userdata('user_id'),
      'TgLsUpd'   => date('ymdhi'),
    );

    $ket = ($id!="" && $id!=null) ? 'u' : 'i';
    if ($ket == "i") {
      $id = $this->Target_model->insert($dat, $detail);
      $this->Log_model->log("CREATE Target ".$id." PERIODE: ".$p['TgPeriode']);
      echo "simpan|".$id;
    } elseif ($ket == "u") {
      $this->Target_model->update($id, $dat, $detail);
      $this->Log_model->log("EDIT Target ".$id." PERIODE: ".$p['TgPeriode']);
      echo "edit|".$id;
    }
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      echo "ERROR: ".$this->db->_error_message();
    }
  }

  public function delete() {
    if($_POST) {
      $id  = $this->input->post("id");
      $row = $this->Target_model->get_by_id($id);
      if ($row) {
        $this->Target_model->delete($id);
        $this->Log_model->log("HAPUS Target ".$id." PERIODE: ".$row->TgPeriode);
        echo "OK";
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    }
  }

  public function get_aktif() {
    $q = "SELECT TgId FROM trtarget WHERE '".date('Ymd')."' BETWEEN TgStart AND TgEnd ORDER BY TgLsUpd DESC LIMIT 1";
    $q = $this->db->query($q)->result();
    echo sizeof($q)>0 ? $q[0]->TgId : 0;
  }
}

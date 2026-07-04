<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Gudang extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Gudang_model','Log_model'));
    $this->load->library('form_validation');
  }
  public function index($act ='', $id ='') {
    if(cek_akses('mg')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'gudang/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
      'act'       => $act,
      'id_sct'    => $id, 
      'gudang_data' => NULL,
      'q'         => NULL,
      'pagination'=> $this->ajax_pagination->create_script(),
      'total_rows'=> NULL,
      'start'     => NULL,
    );
    $this->load->view('template');
    $this->load->view('gudang/gudang_home', $data);
    $this->load->view('footer');
    $this->session->unset_userdata('message');
  }
  public function search($pg=0)
  {
    $this->load->library('Ajax_pagination');
    $this->perPage = 10;
    $page = $this->input->post('page');
    if(!$page){
      $start = $pg;
    }else{
      $start = $page;
    }
    $q = $this->input->post('keyword');
    $field = $this->input->post('name');
    $value = $this->input->post('value');
    // $param = array($field[0] => $value[0]);
    for ($i=0; $i < count($field); $i++) { 
      $param[$field[$i]] = $value[$i];
    }
        // var_dump($param);die;
    $totalRec = 20;
    if ($this->input->post('limit')=='true') {
      $start = 0;
      if ($totalRec > $this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Gudang_model->total_rows($q, $param);
    }
    $order = 'ASC';
    if ($this->input->post('desc')=='true') {
      $order = 'DESC';
    }
    $dat = $this->Gudang_model->get_limit_data($this->perPage, $start, $q, $param, $order);
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'gudang/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
    $data = array(
      'gudang_data' => $dat,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );
    $this->load->view('gudang/ajax', $data, FALSE);
  }
  public function read($id=NULL) 
  {
    if (!$this->input->is_ajax_request()) {
      if ($id!=null) {
        $this->index("read",$id);
      } else {
        exit('No direct script access allowed');
      }
    } else {
      $id = $this->input->post("GdANo");
      $row = $this->Gudang_model->get_by_id($id);
      $data = array(
        'button' => '',
        'action' => '',
        'GdANo' => isset($row->GdANo) ? $row->GdANo : "",
        'GdKd' => isset($row->GdKd) ? $row->GdKd : "",
        'GdNm' => isset($row->GdNm) ? $row->GdNm : "",
        'GdAlmt' => isset($row->GdAlmt) ? $row->GdAlmt : "",
        'GdKota' => isset($row->GdKota) ? $row->GdKota : "",
        'GdTelp' => isset($row->GdTelp) ? $row->GdTelp : "",
        'GdFax' => isset($row->GdFax) ? $row->GdFax : "",
        'GdCP' => isset($row->GdCP) ? $row->GdCP : "",
        'GdLock' => isset($row->GdLock) ? $row->GdLock : "",
        'GdLsUpd' => isset($row->GdLsUpd) ? $row->GdLsUpd : "",
        'GdLsUsr' => isset($row->GdLsUsr) ? $row->GdLsUsr : "",
        'GdHide' => isset($row->GdHide) ? $row->GdHide : "",
        'GdBS' => isset($row->GdBS) ? $row->GdBS : "",
      );
      $this->load->view('gudang/gudang_read', $data);
    }
  }
  public function create() 
  {
    $data = array(
      'button' => 'Simpan',
      'action' => 'create_action',
      'GdANo'    => $this->Gudang_model->nourut(),
      'GdKd' => set_value('GdKd'),
      'GdNm' => set_value('GdNm'),
      'GdAlmt' => set_value('GdAlmt'),
      'GdKota' => set_value('GdKota'),
      'GdTelp' => set_value('GdTelp'),
      'GdFax' => set_value('GdFax'),
      'GdCP' => set_value('GdCP'),
      'GdLock' => set_value('GdLock'),
      'GdLsUpd' => set_value('GdLsUpd'),
      'GdLsUsr' => set_value('GdLsUsr'),
      'GdHide' => set_value('GdHide'),
      'GdBS' => set_value('GdBS'),
    );
    $this->load->view('gudang/gudang_form', $data);
  }
  public function create_action() {
    $data = array(
      "GdANo" => $this->input->post("GdANo"),
      'GdKd' => $this->input->post('GdKd',TRUE),
      'GdNm' => $this->input->post('GdNm',TRUE),
      'GdAlmt' => $this->input->post('GdAlmt',TRUE),
      'GdKota' => $this->input->post('GdKota',TRUE),
      'GdTelp' => $this->input->post('GdTelp',TRUE),
      'GdFax' => '',
      'GdCP' => $this->input->post('GdCP',TRUE),
      'GdBS' => 'N',
      'GdLock' => 'N',
      'GdLsUpd' => date('ymdHi'),
      'GdLsUsr' => $this->session->userdata('user_id'),
      'GdHide' => 'N',
    );
    if ($this->input->post("btn")=="Simpan") {
      $this->Gudang_model->insert($data);
      $this->Log_model->log("CREATE Gudang No. ".$this->input->post('GdANo',TRUE)." ");
      echo "simpan";
    } else {
      $this->Gudang_model->update($this->input->post('GdANo', TRUE), $data);
      $this->Log_model->log("EDIT Gudang No. ".$this->input->post('GdANo',TRUE)." ");
      echo "edit";
    }
  }
  public function update() 
  {
    $id = $this->input->post("GdANo");
    $row = $this->Gudang_model->get_by_id($id);
    $data = array(
      'button' => 'Update',
      'action' => 'update_action',
      'GdANo' => set_value('GdANo', $row->GdANo),
      'GdKd' => set_value('GdKd', $row->GdKd),
      'GdNm' => set_value('GdNm', $row->GdNm),
      'GdAlmt' => set_value('GdAlmt', $row->GdAlmt),
      'GdKota' => set_value('GdKota', $row->GdKota),
      'GdTelp' => set_value('GdTelp', $row->GdTelp),
      'GdFax' => set_value('GdFax', $row->GdFax),
      'GdCP' => set_value('GdCP', $row->GdCP),
      'GdLock' => set_value('GdLock', $row->GdLock),
      'GdLsUpd' => set_value('GdLsUpd', $row->GdLsUpd),
      'GdLsUsr' => set_value('GdLsUsr', $row->GdLsUsr),
      'GdHide' => set_value('GdHide', $row->GdHide),
      'GdBS' => set_value('GdBS', $row->GdBS),
    );
    $this->load->view('gudang/gudang_form', $data);
  }
    //ajax autocomplite cari data gudang
  public function cari()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query",TRUE);
      $data = $this->Gudang_model->get_cari($keyword);
      $arr['query'] = $keyword;
      foreach ($data as $row) {
        $arr['suggestions'][] = array(
          'value'     => $row->GdKd.' - '.$row->GdNm,
          'id'        => $row->GdANo,
          'kode'      => $row->GdKd,
          'nama'      => $row->GdNm,
          'alamat'    => $row->GdAlmt
        );
      }
      if (count($data)>0) {
        echo json_encode($arr);
      } else {
        $arr['suggestions'][] = array(
          'value' => 'Gudang tidak ditemukan',
          'id'    => '',
          'kode'  => '',
          'nama'  => '',
          'alamat'=> ''
        );
        echo json_encode($arr);
      }
    }
  }
  public function update_action() 
  {
    $data = array(
      'GdKd' => $this->input->post('GdKd',TRUE),
      'GdNm' => $this->input->post('GdNm',TRUE),
      'GdAlmt' => $this->input->post('GdAlmt',TRUE),
      'GdKota' => $this->input->post('GdKota',TRUE),
      'GdTelp' => $this->input->post('GdTelp',TRUE),
      'GdFax' => $this->input->post('GdFax',TRUE),
      'GdCP' => $this->input->post('GdCP',TRUE),
      'GdLsUpd' => date('ymdHi'),
      'GdLsUsr' => $this->session->userdata('user_id'),
      'GdHide' => $this->input->post('GdHide',TRUE),
      'GdBS' => $this->input->post('GdBS',TRUE),
    );
    $this->Gudang_model->update($this->input->post('GdANo', TRUE), $data);
    $this->Log_model->log("EDIT Gudang No. ".$this->input->post('GdANo',TRUE)." ");
    echo "edit";
  }
  public function delete() 
  {
    $id = $this->input->post("GdANo");
    $row = $this->Gudang_model->get_by_id($id);
    if (count($row)>0) {
      $this->Gudang_model->delete($id);
      echo "OK";
    } else {
      echo "notfound";
    }
  }
  public function lock() 
  {
    if ($_POST) {
      $id = $this->input->post("GdANo");
      $row = $this->Gudang_model->get_by_id($id);
      if ($row) {
        $lock = $this->Gudang_model->lock($id);          
        $this->Log_model->log(strtoupper($lock)." GUDANG ".$id);
        echo $lock;
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    }
  }
  function cari_gudang1()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->input->post('q');
      $kolom = $this->input->post('kolom');
      $data = $this->Gudang_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
      foreach ($data as $row)
      {
        echo '
        <tr ondblclick="pilih_gudang1($(this))">
        <td class="text-center">'.$row->GdKd.'</td>
        <td>'.$row->GdNm.'</td>
        <td class="text-center">
        <span class="gdid" style="display:none">'.$row->GdANo.'</span>
        '.($row->GdLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        </tr>';
      }
    }
  }
  function cari_gudang2()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->input->post('q');
      $kolom = $this->input->post('kolom');
      $data = $this->Gudang_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
      foreach ($data as $row)
      {
        echo '
        <tr ondblclick="pilih_gudang2($(this))">
        <td class="text-center">'.$row->GdKd.'</td>
        <td>'.$row->GdNm.'</td>
        <td class="text-center">
        <span class="gdid" style="display:none">'.$row->GdANo.'</span>
        '.($row->GdLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        </tr>';
      }
    }
  }
  function cari_gudang()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->input->post('q');
      $kolom = $this->input->post('kolom');
      $data = $this->Gudang_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
      foreach ($data as $row)
      {
        echo '
        <tr ondblclick="pilih_gudang($(this))">
        <td class="text-center">'.$row->GdKd.'</td>
        <td>'.$row->GdNm.'</td>
        <td class="text-center">
        <span class="gdid" style="display:none">'.$row->GdANo.'</span>
        '.($row->GdLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        </tr>';
      }
    }
  }
}
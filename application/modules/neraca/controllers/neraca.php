<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Neraca extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Neraca_model','Log_model','jurnalumum/Jurnalumum_model'));
    $this->load->library('form_validation');
  }

  public function index($act ='', $id ='') {
    if(cek_akses('jnrc')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'neraca/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
      'act'       => $act,
      'id_sct'    => $id, 
      'neraca_data' => NULL,
      'q'         => NULL,
      'pagination'=> $this->ajax_pagination->create_script(),
      'total_rows'=> NULL,
      'start'     => NULL,
    );

    $this->load->view('template');
    $this->load->view('neraca/neraca_home', $data);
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
    $param = array($field[0] => $value[0]);
    for ($i=0; $i < count($field); $i++) { 
      $param[$field[$i]] = $value[$i];
    }

    $totalRec = 20;
    if ($this->input->post('limit')=='true') {
      $start = 0;
      if ($totalRec > $this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Neraca_model->total_rows($q, $param);
    }
    $order = 'ASC';
    if ($this->input->post('desc')=='true') {
      $order = 'DESC';
    }
    $dat = $this->Neraca_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'neraca/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    $data = array(
      'neraca_data' => $dat,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );

    $this->load->view('neraca/ajax', $data, FALSE);
  }

  public function read($id=NULL) 
  {
    $qactiva = $this->db->query("SELECT a.AcPKd, a.AcPNm, b.AcSKd, b.AcSNm, b.AcSDK, c.AcGKd, c.AcGNm, c.AcGDK FROM msaccper a
      INNER JOIN msaccsub b ON b.AcSKd=LEFT(a.AcPKd,5)
      INNER JOIN msaccgrp c ON c.AcGKd=LEFT(a.AcPKd,2)
      WHERE c.AcGNL='N' AND b.AcSDK='D' AND a.AcPLock='N' AND b.AcSLock='N' AND c.AcGLock='N'
      ORDER BY AcPKd ASC");

    $qpasiva = $this->db->query("SELECT a.AcPKd, a.AcPNm, b.AcSKd, b.AcSNm, b.AcSDK, c.AcGKd, c.AcGNm, c.AcGDK FROM msaccper a
      INNER JOIN msaccsub b ON b.AcSKd=LEFT(a.AcPKd,5)
      INNER JOIN msaccgrp c ON c.AcGKd=LEFT(a.AcPKd,2)
      WHERE c.AcGNL='N' AND b.AcSDK='K' AND a.AcPLock='N' AND b.AcSLock='N' AND c.AcGLock='N'
      ORDER BY AcPKd ASC");

    $data['activa'] = $qactiva->result();
    $data['pasiva'] = $qpasiva->result();
    $data['button'] = "read";
    $data['action'] = "";
    $this->load->view('neraca/neraca_read', $data);
  }

  public function create() 
  {
    $qactiva = $this->db->query("SELECT a.AcPKd, a.AcPNm, b.AcSKd, b.AcSNm, b.AcSDK, c.AcGKd, c.AcGNm, c.AcGDK FROM msaccper a
      INNER JOIN msaccsub b ON b.AcSKd=LEFT(a.AcPKd,5)
      INNER JOIN msaccgrp c ON c.AcGKd=LEFT(a.AcPKd,2)
      WHERE c.AcGNL='N' AND b.AcSDK='D' AND a.AcPLock='N' AND b.AcSLock='N' AND c.AcGLock='N'
      ORDER BY AcPKd ASC");

    $qpasiva = $this->db->query("SELECT a.AcPKd, a.AcPNm, b.AcSKd, b.AcSNm, b.AcSDK, c.AcGKd, c.AcGNm, c.AcGDK FROM msaccper a
      INNER JOIN msaccsub b ON b.AcSKd=LEFT(a.AcPKd,5)
      INNER JOIN msaccgrp c ON c.AcGKd=LEFT(a.AcPKd,2)
      WHERE c.AcGNL='N' AND b.AcSDK='K' AND a.AcPLock='N' AND b.AcSLock='N' AND c.AcGLock='N'
      ORDER BY AcPKd ASC");

    $data['activa'] = $qactiva->result();
    $data['pasiva'] = $qpasiva->result();
    $data['button'] = "create";
    $data['action'] = "create_action";
    $this->load->view('neraca/neraca_form', $data);
  }

  public function create_action() {
    $usr = $this->session->userdata("user_id");
    $tgl = substr(tgl_convert($this->input->post('jmtgl')),2,4);
    $jmano = $this->Jurnalumum_model->nourut("JU",$tgl);

    $data = array(
      'jmano'   => $jmano,
      'jmtgl'   => tgl_convert($this->input->post('jmtgl',TRUE)),
      'jmket'   => $this->input->post('jmket',TRUE),
      'jmjns'   => 'JU',
      'jmlsupd' => date('ymdHi'),
      'jmlsusr' => $usr,
    );

    // insert detail jurnal
    if ($jmano!="" && $jmano!="0" && strlen($jmano)==15) {
      $this->db->query("DELETE FROM detjuman WHERE JmANo='$jmano'");
    }
    $acpkd_a = $this->input->post('acpkd_a');
    $acpkd_p = $this->input->post('acpkd_p');
    $acpkdval_a = $this->input->post('acpkdval_a');
    $acpkdval_p = $this->input->post('acpkdval_p');
    $seq = 1;
    for ($i=0; $i < count($acpkd_a); $i++) { 
      if ($acpkdval_a[$i]<>0) {
        $dta = array(
          'jmano'     => $jmano, 
          'djmseq'    => $seq, 
          'acpkd'     => $acpkd_a[$i],
          'dpkd'      => 'ACC',
          'djmsaldod' => convert_rupiah($acpkdval_a[$i]),
          'djmsaldok' => 0,
          'djmket'    => '',
        );
        $this->db->insert('detjuman',$dta);
        $seq++;
      }
    }

    for ($i=0; $i < count($acpkd_p); $i++) { 
      if ($acpkdval_p[$i]<>0) {
        $dta = array(
          'jmano'     => $jmano, 
          'djmseq'    => $seq, 
          'acpkd'     => $acpkd_p[$i],
          'dpkd'      => 'ACC',
          'djmsaldod' => 0,
          'djmsaldok' => convert_rupiah($acpkdval_p[$i]),
          'djmket'    => '',
        );
        $this->db->insert('detjuman',$dta);
        $seq++;
      }
    }

    if ($this->input->post("btn")=="Simpan") {
      $this->Neraca_model->insert($data);
      $this->Log_model->log("CREATE NERACA JURNAL ".$jmano." ");
      echo "simpan|".$jmano;
    } else {
      $this->Neraca_model->update($jmano, $data);
      $this->Log_model->log("EDIT NERACA JURNAL ".$jmano." ");
      echo "edit|".$jmano;
    }
  }

  public function update() 
  {
    $id = $this->input->post("GdANo");
    $row = $this->Neraca_model->get_by_id($id);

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
    );
    $this->load->view('neraca/neraca_form', $data);
  }
    //ajax autocomplite cari data gudang
  public function cari()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query",TRUE);
      $data = $this->Neraca_model->get_cari($keyword);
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
    );

    $this->Neraca_model->update($this->input->post('GdANo', TRUE), $data);
    $this->Log_model->log("EDIT Gudang No. ".$this->input->post('GdANo',TRUE)." ");
    echo "edit";
  }

  public function delete() 
  {
    $id = $this->input->post("GdANo");
    $row = $this->Neraca_model->get_by_id($id);
    if (count($row)>0) {
      $this->Neraca_model->delete($id);
      echo "OK";
    } else {
      echo "notfound";
    }
  }

  public function lock() 
  {
    if ($_POST) {
      $id = $this->input->post("GdANo");
      $row = $this->Neraca_model->get_by_id($id);
      if ($row) {
        $lock = $this->Neraca_model->lock($id);          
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
      $data = $this->Neraca_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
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
      $data = $this->Neraca_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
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
      $data = $this->Neraca_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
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


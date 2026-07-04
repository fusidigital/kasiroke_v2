<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Suplier extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Suplier_model','Log_model'));
    $this->load->library('form_validation');

  }

  public function index($act ='', $id ='') {
     if(cek_akses('ms')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'suplier/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
      'act'       => $act,
      'id_sct'    => $id, 
      'suplier_data' => NULL,
      'q'         => NULL,
      'pagination'=> $this->ajax_pagination->create_script(),
      'total_rows'=> NULL,
      'start'     => NULL,
    );

    $this->load->view('template');
    $this->load->view('suplier/suplier_home', $data);
    $this->load->view('footer');
    $this->session->unset_userdata('message');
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
        // $param = array($field[0] => $value[0]);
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
      $totalRec = $this->Suplier_model->total_rows($q, $param);
    }
    $order = 'ASC';
    if ($this->input->post('desc')=='true') {
      $order = 'DESC';
    }
    $dat = $this->Suplier_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'suplier/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    $data = array(
      'suplier_data' => $dat,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );

    $this->load->view('suplier/ajax', $data, FALSE);
  }

  public function read() 
  {
    $id = $this->input->post("SpANo");
    $row = $this->Suplier_model->get_by_id($id);

    $data = array(
      'button' => '',
      'action' => '',
      'SpANo' => isset($row->SpANo) ? $row->SpANo : "",
      'SpNm' => isset($row->SpNm) ? $row->SpNm : "",
      'SpAlmt' => isset($row->SpAlmt) ? $row->SpAlmt : "",
      'SpKota' => isset($row->SpKota) ? $row->SpKota : "",
      'SpTelp' => isset($row->SpTelp) ? $row->SpTelp : "",
      'SpFax' => isset($row->SpFax) ? $row->SpFax : "",
      'SpCP' => isset($row->SpCP) ? $row->SpCP : "",
      'SpEmail' => isset($row->SpEmail) ? $row->SpEmail : "",
      'SpBank' => isset($row->SpBank) ? $row->SpBank : "",
      'SpKet' => isset($row->SpKet) ? $row->SpKet : "",
      'SpNPWP' => isset($row->SpNPWP) ? $row->SpNPWP : "",
      'SpLock' => isset($row->SpLock) ? $row->SpLock : "",
      'SpLsUpd' => isset($row->SpLsUpd) ? $row->SpLsUpd : "",
      'SpLsUsr' => isset($row->SpLsUsr) ? $row->SpLsUsr : "",
      'SpKonsy' => isset($row->SpKonsy) ? $row->SpKonsy : "",
      'SpPKP' => isset($row->SpPKP) ? $row->SpPKP : "",
      'SpTOP' => isset($row->SpTOP) ? $row->SpTOP : "",
      'SpPass' => isset($row->SpPass) ? $row->SpPass : "",
      'SpCabang' => isset($row->SpCabang) ? $row->SpCabang : "",
      'SpLimitPOBulanan' => isset($row->SpLimitPOBulanan) ? $row->SpLimitPOBulanan : "",
    );
    $this->load->view('suplier/suplier_read', $data);
  }

  public function create() 
  {
    $data = array(
      'button' => 'Simpan',
      'action' => 'create_action',
      'SpANo'    => null,
      'SpNm' => set_value('SpNm'),
      'SpAlmt' => set_value('SpAlmt'),
      'SpKota' => set_value('SpKota'),
      'SpTelp' => set_value('SpTelp'),
      'SpFax' => set_value('SpFax'),
      'SpCP' => set_value('SpCP'),
      'SpEmail' => set_value('SpEmail'),
      'SpBank' => set_value('SpBank'),
      'SpKet' => set_value('SpKet'),
      'SpNPWP' => set_value('SpNPWP'),
      'SpLock' => set_value('SpLock'),
      'SpLsUpd' => set_value('SpLsUpd'),
      'SpLsUsr' => set_value('SpLsUsr'),
      'SpKonsy' => set_value('SpKonsy'),
      'SpPKP' => set_value('SpPKP'),
      'SpTOP' => set_value('SpTOP'),
      'SpPass' => set_value('SpPass'),
      'SpCabang' => set_value('SpCabang'),
      'SpLimitPOBulanan' => 0,
    );

    $this->load->view('suplier/suplier_form', $data);
  }

  public function create_action() {
    $id = $this->input->post('SpANo');
    $ket = "i";
    if ($id=="" || $id==null) {
      $id = $this->Suplier_model->nourut();
      $ket = "i";
    } else {
      $ket = "u";
    }

    $data = array(
      "SpANo" => $id,
      'SpNm' => $this->input->post('SpNm'),
      'SpAlmt' => $this->input->post('SpAlmt'),
      'SpKota' => $this->input->post('SpKota'),
      'SpTelp' => $this->input->post('SpTelp'),
      'SpFax' => $this->input->post('SpFax'),
      'SpCP' => $this->input->post('SpCP'),
      'SpEmail' => $this->input->post('SpEmail'),
      'SpBank' => $this->input->post('SpBank'),
      'SpKet' => $this->input->post('SpKet'),
      'SpNPWP' => $this->input->post('SpNPWP'),
      'SpLock' => 'N',
      'SpLsUpd' => date('ymdHi'),
      'SpLsUsr' => $this->session->userdata('user_id'),
      'SpKonsy' => $this->input->post('SpKonsy'),
      'SpPKP' => $this->input->post('SpPKP'),
      'SpTOP' => $this->input->post('SpTOP'),
      'SpPass' => $this->input->post('SpPass'),
      'SpLimitPOBulanan' => $this->input->post('SpLimitPOBulanan'),
      'SpCabang' => 'N',
    );

    if ($ket=="i") {
      $this->Suplier_model->insert($data);
      $this->Log_model->log("CREATE Suplier NO. ".$id." ");
      echo "simpan|".$id;
    } elseif ($ket=="u") {
      $this->Suplier_model->update($id, $data);
      $this->Log_model->log("EDIT Suplier NO. ".$id." ");
      echo "edit|".$id;
    }

  }

  public function update() 
  {
    $id = $this->input->post("SpANo");
    $row = $this->Suplier_model->get_by_id($id);

    $data = array(
      'button' => 'Update',
      'action' => 'update_action',
      'SpANo' => set_value('SpANo', $row->SpANo),
      'SpNm' => set_value('SpNm', $row->SpNm),
      'SpAlmt' => set_value('SpAlmt', $row->SpAlmt),
      'SpKota' => set_value('SpKota', $row->SpKota),
      'SpTelp' => set_value('SpTelp', $row->SpTelp),
      'SpFax' => set_value('SpFax', $row->SpFax),
      'SpCP' => set_value('SpCP', $row->SpCP),
      'SpEmail' => set_value('SpEmail', $row->SpEmail),
      'SpBank' => set_value('SpBank', $row->SpBank),
      'SpKet' => set_value('SpKet', $row->SpKet),
      'SpNPWP' => set_value('SpNPWP', $row->SpNPWP),
      'SpLock' => set_value('SpLock', $row->SpLock),
      'SpLsUpd' => set_value('SpLsUpd', $row->SpLsUpd),
      'SpLsUsr' => set_value('SpLsUsr', $row->SpLsUsr),
      'SpKonsy' => set_value('SpKonsy', $row->SpKonsy),
      'SpPKP' => set_value('SpPKP', $row->SpPKP),
      'SpTOP' => set_value('SpTOP', $row->SpTOP),
      'SpPass' => set_value('SpPass', $row->SpPass),
      'SpCabang' => set_value('SpCabang', $row->SpCabang),
      'SpLimitPOBulanan' => set_value('SpLimitPOBulanan', $row->SpLimitPOBulanan),
    );
    $this->load->view('suplier/suplier_form', $data);
  }

  public function update_action() 
  {
    $data = array(
      'SpNm' => $this->input->post('SpNm',TRUE),
      'SpAlmt' => $this->input->post('SpAlmt',TRUE),
      'SpKota' => $this->input->post('SpKota',TRUE),
      'SpTelp' => $this->input->post('SpTelp',TRUE),
      'SpFax' => $this->input->post('SpFax',TRUE),
      'SpCP' => $this->input->post('SpCP',TRUE),
      'SpEmail' => $this->input->post('SpEmail',TRUE),
      'SpBank' => $this->input->post('SpBank',TRUE),
      'SpKet' => $this->input->post('SpKet',TRUE),
      'SpNPWP' => $this->input->post('SpNPWP',TRUE),
      'SpLock' => 'N',
      'SpLsUpd' => date('ymdHi'),
      'SpLsUsr' => $this->session->userdata('user_id'),
      'SpKonsy' => $this->input->post('SpKonsy',TRUE),
      'SpPKP' => $this->input->post('SpPKP',TRUE),
      'SpTOP' => $this->input->post('SpTOP',TRUE),
      'SpPass' => $this->input->post('SpPass',TRUE),
      'SpCabang' => $this->input->post('SpCabang',TRUE),
      'SpLimitPOBulanan' => $this->input->post('SpLimitPOBulanan',TRUE),
    );

    $this->Suplier_model->update($this->input->post('SpANo', TRUE), $data);
    $this->Log_model->log("EDIT Suplier No. ".$this->input->post('SpANo',TRUE)." ");
    //update harga ke bbmi
      $db_bbmi = $this->load->database('bbmi', TRUE);
      $db_bbmi->where('SpANo',$this->input->post('SpANo', TRUE));
      $db_bbmi->update('mssupp', $data);
    echo "edit";
  }

  public function delete() 
  {
    $id = $this->input->post("SpANo");
    $row = $this->Suplier_model->get_by_id($id);
    if (count($row)>0) {
      $this->Suplier_model->delete($id);
      echo "OK";
    } else {
      echo "notfound";
    }
  }

            //ajax autocomplite cari data supplie
  public function cari($konsi)
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query",TRUE);
      $spkonsi = ($konsi=="konsinyasi"?"Y":"N");
      $spkonsi = ($konsi=="all"?$konsi:$spkonsi);
      $data = $this->Suplier_model->get_cari($keyword,$spkonsi);
      $arr['query'] = $keyword;
      foreach ($data as $row) {
        $arr['suggestions'][] = array(
          'value' => $row->SpANo.' - '.$row->SpNm,
          'id'    => $row->SpANo,
          'nama'  => $row->SpNm,
          'konsy' => $row->SpKonsy,
          'SpPKP' => $row->SpPKP,
        );
      }
      if (count($data)>0) {
        echo json_encode($arr);
      } else {
        $arr['suggestions'][] = array(
          'value' => 'Suplier tidak ditemukan',
          'id'    => '',
          'nama'  => '',
          'konsy' => '',
          'SpPKP' => '',
        );
        echo json_encode($arr);
      }
    }
  }

    //ajax autocomplite cari data supplie
  public function cari_refso($konsi="non-konsinyasi")
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $so = $this->input->post("so");
      if ($so!=NULL) {
        $spkonsi = ($konsi=="konsinyasi"?"Y":"N");
        $data = $this->Suplier_model->get_cari_refso('',$spkonsi, $so);
        echo '<option value="">- Pilih Supplier -</option>';
        foreach ($data as $row) {
          echo "<option value='".$row->SpANo."'>".$row->SpANo." - ".$row->SpNm."</option>";
        }
      } else {
        echo "";
      }
    }
  }
  public function lock() 
  {
    if ($_POST) {
      $id = $this->input->post("SpANo");
      $row = $this->Suplier_model->get_by_id($id);
      if ($row) {
        $lock = $this->Suplier_model->lock($id);          
        $this->Log_model->log(strtoupper($lock)." SUPLLIER ".$id);
        echo $lock;
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    }
  }
  function stcari_supplier()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->input->post('q');
      $kolom = $this->input->post('kolom');
      $data = $this->Suplier_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
      foreach ($data as $row)
      {
        echo '
        <tr ondblclick="stpilih_supplier($(this))">
        <td class="text-center">'.$row->SpANo.'</td>
        <td>'.$row->SpNm.'</td>
        <td>
        '.($row->SpKonsy=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'
        </td>
        <td>'.substr($row->SpAlmt,0,25).'</td>
        <td class="text-center">
        '.($row->SpLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        </tr>';
      }
    }
  }
  function cari_supplier($mn='')
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->input->post('q');
      $kolom = $this->input->post('kolom');
      $data = $this->Suplier_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
      foreach ($data as $row)
      {
        echo '
        <tr ondblclick="pilih_supplier($(this))">
        <td class="text-center">'.$row->SpANo.'</td>
        <td>'.$row->SpNm.'</td>
        <td>'.($row->SpKonsy=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        <td>'.substr($row->SpAlmt,0,25).'</td>
        <td class="text-center">
        '.($row->SpLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        </tr>';
      }
      if($mn=='lainlain'){
         echo "
            <script type=\"text/javascript\">
               function pilih_supplier(a) {
                $('#ll_spnm').val($($(a).find('td')[1]).text());
                $('#ll_supplierid').val($($(a).find('td')[0]).text());
                $('#ll_supplier_hanya').prop('checked',true);
                $('#ll_supplier_hanya').val($($(a).find('td')[1]).text());
                lnclose_supplier();
              }
            </script>";
      }else{
        echo "
            <script type=\"text/javascript\">
               function pilih_supplier(a) {
                $('#pm_spnm').val($($(a).find('td')[1]).text());
                $('#pm_supplierid').val($($(a).find('td')[0]).text());
                $('#pm_supplier_hanya').prop('checked',true);
                $('#pm_supplier_hanya').val($($(a).find('td')[1]).text());
                close_supplier();
              }
            </script>";
      }
      
    }
  }
  public function set_pajangan() 
  {
    $this->db->query("update msprod set PdPajak='Y' where SpANo='".$this->input->post('SpANo')."'");
    echo "ok";
  }
  public function set_notpajangan() 
  {
    $this->db->query("update msprod set PdPajak='N' where SpANo='".$this->input->post('SpANo')."'");
    echo "ok";
  }
  public function set_limit() 
  {
    $this->db->query("update mssupp set SpLimitPOBulanan='".$this->input->post('limit')."' where SpANo='".$this->input->post('SpANo')."'");
    echo "ok";
  }
  public function total_pobulanan() 
  {
    $tgl = $this->input->post('thn').$this->input->post('bln');
    $SpANo  = $this->input->post('SpANo');
    $row = $this->db->query("select ROUND(SUM(b.DPOHrgSatNet*b.DPOQty),2) tot from trpo a left join detpo b on a.POANo=b.POANo
      where a.SpANo='".$SpANo."' and left(a.POTgl,6)='".$tgl."'")->row();
    echo $row->tot;
  }

}


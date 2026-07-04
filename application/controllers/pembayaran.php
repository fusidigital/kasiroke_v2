<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pembayaran extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('pembayaran_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('at')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'pembayaran/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'pembayaran_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('pembayaran/pembayaran_home', $data);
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
            $totalRec = $this->pembayaran_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->pembayaran_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'pembayaran/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'pembayaran_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('pembayaran/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("TBANo");
        $row = $this->pembayaran_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'TBANo' => isset($row->TBANo) ? $row->TBANo : "",
            'TBKd' => isset($row->TBKd) ? $row->TBKd : "",
            'TBKet' => isset($row->TBKet) ? $row->TBKet : "",
            'AcPKd' => isset($row->AcPKd) ? $row->AcPKd : "",
            'AcPNm' => isset($row->AcPNm) ? $row->AcPNm : "",
            'TBTrans' => isset($row->TBTrans) ? $row->TBTrans : "",
            'TBJenis' => isset($row->TBJenis) ? $row->TBJenis : "",
            'TBLock' => isset($row->TBLock) ? $row->TBLock : "",
            'TBLsUpd' => isset($row->TBLsUpd) ? $row->TBLsUpd : "",
            'TBLsUsr' => isset($row->TBLsUsr) ? $row->TBLsUsr : "",
            'TBMaks' => isset($row->TBMaks) ? $row->TBMaks : "",
            'TBPj' => isset($row->TBPj) ? $row->TBPj : "",
        );
        $this->load->view('pembayaran/pembayaran_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'TBANo'    => $this->pembayaran_model->nourut(),
            'TBKd' => set_value('TBKd'),
            'TBKet' => set_value('TBKet'),
            'AcPKd' => set_value('AcPKd'),
            'TBTrans' => set_value('TBTrans'),
            'TBJenis' => set_value('TBJenis'),
            'TBLock' => set_value('TBLock'),
            'TBLsUpd' => set_value('TBLsUpd'),
            'TBLsUsr' => set_value('TBLsUsr'),
            'TBMaks' => set_value('TBMaks'),
            'TBPj' => set_value('TBPj'),
            'AcPNm' => null,
        );

        $this->load->view('pembayaran/pembayaran_form', $data);
    }

    public function create_action() {

        $data = array(
            "TBANo" => $this->input->post("TBANo"),
            'TBKd' => $this->input->post('TBKd',TRUE),
            'TBKet' => $this->input->post('TBKet',TRUE),
            'AcPKd' => $this->input->post('AcPKd',TRUE),
            'TBTrans' => $this->input->post('TBTrans',TRUE),
            'TBJenis' => $this->input->post('TBJenis',TRUE),
            'TBLock' => "N",
            'TBLsUpd' => date('ymdHi'),
            'TBLsUsr' => $this->session->userdata('user_id'),
            'TBMaks' => $this->input->post('TBMaks',TRUE),
            'TBPj' => $this->input->post('TBPj',TRUE),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->pembayaran_model->insert($data);
            $this->Log_model->log("CREATE Pembayaran No. ".$this->input->post('TBANo',TRUE)." ");
            echo "simpan";
        } else {
            $this->pembayaran_model->update($this->input->post('TBANo', TRUE), $data);
            $this->Log_model->log("EDIT Pembayaran No. ".$this->input->post('TBANo',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("TBANo");
        $row = $this->pembayaran_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'TBANo' => set_value('TBANo', $row->TBANo),
            'TBKd' => set_value('TBKd', $row->TBKd),
            'TBKet' => set_value('TBKet', $row->TBKet),
            'AcPKd' => set_value('AcPKd', $row->AcPKd),
            'TBTrans' => set_value('TBTrans', $row->TBTrans),
            'TBJenis' => set_value('TBJenis', $row->TBJenis),
            'TBLock' => set_value('TBLock', $row->TBLock),
            'TBMaks' => set_value('TBMaks', $row->TBMaks),
            'TBPj' => set_value('TBPj', $row->TBPj),
            'AcPNm' => set_value('AcPNm', $row->AcPNm),
        );
        $this->load->view('pembayaran/pembayaran_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'TBKd' => $this->input->post('TBKd',TRUE),
            'TBKet' => $this->input->post('TBKet',TRUE),
            'AcPKd' => $this->input->post('AcPKd',TRUE),
            'TBTrans' => $this->input->post('TBTrans',TRUE),
            'TBJenis' => $this->input->post('TBJenis',TRUE),
            'TBLsUpd' => date('ymdHi'),
            'TBLsUsr' => $this->session->userdata('user_id'),
            'TBMaks' => $this->input->post('TBMaks',TRUE),
            'TBPj' => $this->input->post('TBPj',TRUE),
        );

        $this->pembayaran_model->update($this->input->post('TBANo', TRUE), $data);
        $this->Log_model->log("EDIT Pembayaran No. ".$this->input->post('TBANo',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("TBANo");
        $row = $this->pembayaran_model->get_by_id($id);
        if (count($row)>0) {
            $this->pembayaran_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("TBANo");
            $row = $this->pembayaran_model->get_by_id($id);
            if ($row) {
                $lock = $this->pembayaran_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." TIPE PEMBAYARAN ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }
    function pmcari_filter_tipe()
    {
        if (!$this->input->is_ajax_request()) {
          exit('No direct script access allowed');
      } else {
          $q = $this->input->post('q');
          $data = $this->pembayaran_model->get_filter_data(15, 0, $q, 'DESC');
          foreach ($data as $row)
          {
            echo '
            <tr ondblclick="pmpilih_tipe($(this))">
            <td class="text-center">'.$row->TBANo.'</td>
            <td>'.$row->TBKd.'</td>
            <td>'.substr($row->TBKet,0,25).'</td>
            <td class="text-center">
            '.($row->TBLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
              '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>';
        }
    }
}
function cari_filter_tipe()
{
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
  } else {
      $q = $this->input->post('q');
      $data = $this->pembayaran_model->get_filter_data(15, 0, $q, 'DESC');
      foreach ($data as $row)
      {
        echo '
        <tr ondblclick="pilih_tipe($(this))">
        <td class="text-center">'.$row->TBANo.'</td>
        <td>'.$row->TBKd.'</td>
        <td>'.substr($row->TBKet,0,25).'</td>
        <td class="text-center">
        '.($row->TBLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
          '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
        </tr>';
    }
}
}
}


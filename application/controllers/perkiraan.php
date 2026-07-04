<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Perkiraan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('perkiraan_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('ap')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'perkiraan/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'perkiraan_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('perkiraan/perkiraan_home', $data);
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
            $totalRec = $this->perkiraan_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->perkiraan_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'perkiraan/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'perkiraan_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('perkiraan/ajax', $data, FALSE);
    }
    public function create() 
    {
        $data = array(
            'AcPSeq' => '',
            'button' => 'Simpan',
            'action' => 'create_action',
            'AcPKd'    => set_value('AcPNm'),
            'AcPNm' => set_value('AcPNm'),
            'AcSKd' => set_value('AcSKd'),
            'AcGKd' => set_value('AcGKd'),
            'AcPLock' => set_value('AcPLock'),
            'AcSNm' =>  null,
            'StKr'  => ''
        );
        $this->load->view('perkiraan/perkiraan_form', $data);
    }
    public function create_action() {
        $acskd =  $this->input->post("AcPKd1");
        $acpkd =  $this->input->post("AcPKd");
        $stKr = $this->input->post("stkr");
        $kode = $acskd.$acpkd;
        $data = array(
            "AcPKd" =>   $kode,
            'AcPNm' => $this->input->post('AcPNm'),
            'AcPLock' => 'N',
            'AcPLsUpd' => date('ymdHi'),
            'AcPLsUsr' => $this->session->userdata('user_id'),
            'StKr'  => $stKr
        );
        if ($this->input->post("btn")=="Simpan") {
            $this->perkiraan_model->insert($data);
            $this->Log_model->log("CREATE AKUN PERKIRAAN NO. ".$kode." ");
            echo "simpan|".$kode;
        } else {
            $this->perkiraan_model->update($kode, $data);
            $this->Log_model->log("EDIT AKUN PERKIRAAN NO. ".$kode." ");
            echo "edit|".$kode;
        }

    }
    public function read() 
    {
        $id = $this->input->post("AcPKd");
        $row = $this->perkiraan_model->get_by_id($id);
        $data = array(
            'button' => '',
            'action' => '',
            'AcPSeq' => isset($row->AcPSeq) ? $row->AcPSeq : "",
            'AcPKd' => isset($row->AcPKd) ? substr($row->AcPKd, 5,10) : "",
            'AcPNm' => isset($row->AcPNm) ? $row->AcPNm : "",
            'AcPSeq' => isset($row->AcPSeq) ? $row->AcPSeq : "",
            'AcPLock' => isset($row->AcPLock) ? $row->AcPLock : "",
            'AcPLsUpd' => isset($row->AcPLsUpd) ? $row->AcPLsUpd : "",
            'AcPLsUsr' => isset($row->AcPLsUsr) ? $row->AcPLsUsr : "",
            'AcSKd'  => isset($row->AcPKd) ? substr($row->AcPKd, 0,5) : "",
            'AcSNm' => isset($row->AcSNm) ? $row->AcSNm : "",
            'AcGKd'  => isset($row->AcPKd) ? substr($row->AcPKd, 0,2) : "",
            'StKr' =>($row->StKr=="0")? "" : "checked"
        );
        $this->load->view('perkiraan/perkiraan_read', $data);
    }
    public function update() 
    {
        $id = $this->input->post("AcPKd");
        $row = $this->perkiraan_model->get_by_id($id);
        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'AcPKd' => substr($row->AcPKd, 5,10),
            'AcSKd' =>substr($row->AcPKd, 0,5),
            'AcGKd' => substr($row->AcPKd, 0,2),
            'AcPNm' => $row->AcPNm,
            'AcPLsUpd' => date('ymdHi'),
            'AcSNm' => $row->AcSNm,
            'AcPSeq' => $row->AcPSeq,
            'AcPLsUsr' => $this->session->userdata('user_id'),
            'StKr' =>($row->StKr=="0")? "" : "checked"
        );
        $this->load->view('perkiraan/perkiraan_form', $data);
    }

    public function update_action() {
       
        $data = array(
            'AcPNm' => $this->input->post('AcPNm',TRUE),
            'AcPSeq' => $this->input->post('AcPSeq',TRUE),
            'AcPLock' => $this->input->post('AcPLock',TRUE),
            'AcPLsUpd' => $this->input->post('AcPLsUpd',TRUE),
            'AcPLsUsr' => $this->input->post('AcPLsUsr',TRUE),
        );

        $this->perkiraan_model->update($this->input->post('AcPKd', TRUE), $data);
        $this->Log_model->log("EDIT Perkiraan No. ".$this->input->post('AcPKd',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("AcPKd");
        $row = $this->perkiraan_model->get_by_id($id);
        if (count($row)>0) {
            $this->perkiraan_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
// ajax
    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("AcPKd");
            $row = $this->perkiraan_model->get_by_id($id);
            if ($row) {
                $lock = $this->perkiraan_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." AKUN PERKIRAAN ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }
}


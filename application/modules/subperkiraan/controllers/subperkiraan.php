<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Subperkiraan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('subperkiraan_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('as')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'subperkiraan/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'subperkiraan_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('subperkiraan/subperkiraan_home', $data);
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
            $totalRec = $this->subperkiraan_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->subperkiraan_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'subperkiraan/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'subperkiraan_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('subperkiraan/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("AcSKd");
        $row = $this->subperkiraan_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'AcSKd' => isset($row->AcSKd) ? $row->AcSKd : "",
            'AcSKd2' => isset($row->AcSKd) ? substr($row->AcSKd,2,5) : "",
            'AcSNm' => isset($row->AcSNm) ? $row->AcSNm : "",
            'AcSSeq' => isset($row->AcSSeq) ? $row->AcSSeq : "",
            'AcSDK' => isset($row->AcSDK) ? $row->AcSDK : "",
            'AcSLock' => isset($row->AcSLock) ? $row->AcSLock : "",
            'AcSLsUpd' => isset($row->AcSLsUpd) ? $row->AcSLsUpd : "",
            'AcSLsUsr' => isset($row->AcSLsUsr) ? $row->AcSLsUsr : "",
            'AcGKd' => isset($row->AcGKd) ? $row->AcGKd : "",
            'AcGNm' => isset($row->AcGNm) ? $row->AcGNm : "",
        );
        $this->load->view('subperkiraan/subperkiraan_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'AcSKd'    => null,
            'AcSKd2' => null,
            'AcSNm' => set_value('AcSNm'),
            'AcSSeq' => set_value('AcSSeq'),
            'AcSDK' => set_value('AcSDK'),
            'AcSLock' => set_value('AcSLock'),
            'AcSLsUpd' => set_value('AcSLsUpd'),
            'AcSLsUsr' => set_value('AcSLsUsr'),
            'AcGKd' => null,
            'AcGNm' => null,
        );

        $this->load->view('subperkiraan/subperkiraan_form', $data);
    }

    public function create_action() {

        $data = array(
            "AcSKd" => $this->input->post("AcSKd1").$this->input->post("AcSKd2"),
            'AcSNm' => $this->input->post('AcSNm'),
            'AcSDK' => $this->input->post('AcSDK'),
            'AcSLock' => 'N',
            'AcSLsUpd' => date('ymdHi'),
            'AcSLsUsr' => $this->session->userdata('user_id'),
        );

        $id = $this->input->post("AcSKd");
        $row = $this->subperkiraan_model->get_by_id($id);
        if ($this->input->post("btn")=="Simpan") {
            if (empty($row)) {
                $this->subperkiraan_model->insert($data);
                $this->Log_model->log("CREATE Sub Perkiraan No. ".$this->input->post('AcSKd',TRUE)." ");
                echo "simpan";
            }else{
                echo "sama";
            }
        } else {
            $this->subperkiraan_model->update($this->input->post('AcSKd', TRUE), $data);
            $this->Log_model->log("EDIT Sub Perkiraan No. ".$this->input->post('AcSKd',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("AcSKd");
        $row = $this->subperkiraan_model->get_by_id($id);


        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'AcSKd2' => substr($row->AcSKd, 0,3),
            'AcSKd' =>  $row->AcSKd,
            'AcSNm' =>  $row->AcSNm,
            'AcSSeq' =>   $row->AcSSeq,
            'AcSDK'   => $row->AcSDK,
            'AcSLock' =>  $row->AcSLock,
            'AcSLsUpd' =>   $row->AcSLsUpd,
            'AcSLsUsr' => $row->AcSLsUsr,
            'AcGKd' =>   $row->AcGKd,
            'AcGNm' =>   $row->AcGNm,
        );
        $this->load->view('subperkiraan/subperkiraan_form', $data);

    }

    public function update_action() 
    {
        $data = array(
            "AcSKd" => $this->input->post("AcSKd1").$this->input->post("AcSKd2"),
            'AcSSeq' => $this->input->post('AcSSeq',TRUE),
            'AcSDK' => $this->input->post('AcSDK',TRUE),
            'AcSLock' => $this->input->post('AcSLock',TRUE),
            'AcSLsUpd' => $this->input->post('AcSLsUpd',TRUE),
            'AcSLsUsr' => $this->input->post('AcSLsUsr',TRUE),
        );
        $kode = $this->input->post('AcSKd1').$this->input->post('AcSKd2');

        $this->subperkiraan_model->update($kode, $data);
        $this->Log_model->log("EDIT Subperkiraan No. ".$this->input->post('AcSKd',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("AcSKd");
        $row = $this->subperkiraan_model->get_by_id($id);
        if (count($row)>0) {
            $this->subperkiraan_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("AcSKd");
            $row = $this->subperkiraan_model->get_by_id($id);
            if ($row) {
                $lock = $this->subperkiraan_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." SUBPERKIRAAN ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }



}


<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Jurnal extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('jurnal_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('juto')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'jurnal/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'jurnal_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('jurnal/jurnal_home', $data);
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
            $totalRec = $this->jurnal_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->jurnal_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'jurnal/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'jurnal_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('jurnal/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("AcPKd");
        $periode  = $this->input->post("periode");
        $row = $this->jurnal_model->get_by_id($id,$periode);
        $data = array(
            'button' => '',
            'action' => '',
            'AcPKd' => isset($row->AcPKd) ? $row->AcPKd : "",
            'AcPNm' => isset($row->AcPNm) ? $row->AcPNm : "",
            'saldoD' => isset($row->saldoD) ? rp($row->saldoD) : "",
            'saldoK' => isset($row->saldoK) ? rp($row->saldoK) : "",
            'periode' => isset($row->periode) ? $row->periode : "",
        );
        $this->load->view('jurnal/jurnal_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'AcPKd'    => $this->jurnal_model->nourut(),
            'AcPNm' => set_value('AcPNm'),
            'AcPLock' => set_value('AcPLock'),
            'saldoD' => set_value('saldoD'),
            'saldoK' => set_value('saldoK'),
        );

        $this->load->view('jurnal/jurnal_form', $data);
    }

    public function create_action() {

        $data = array(
            "AcPKd" => $this->input->post("AcPKd"),
            'AcPNm' => $this->input->post('AcPNm',TRUE),
            'AcPLock' => 'N',
            'saldoD' => $this->input->post('saldoD',TRUE),
            'saldoK' => $this->input->post('saldoK',TRUE),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->jurnal_model->insert($data);
            $this->Log_model->log("CREATE Jurnal No. ".$this->input->post('AcPKd',TRUE)." ");
            echo "simpan";
        } else {
            $this->jurnal_model->update($this->input->post('AcPKd', TRUE), $data);
            $this->Log_model->log("EDIT Jurnal No. ".$this->input->post('AcPKd',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("AcPKd");
        $periode  = $this->input->post("periode");
        $row = $this->jurnal_model->get_by_id($id,$periode);
        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'AcPKd' => set_value('AcPKd', $row->AcPKd),
            'AcPNm' => set_value('AcPNm', $row->AcPNm),
            'AcPSeq' => set_value('AcPSeq', $row->AcPSeq),
            'AcPLock' => set_value('AcPLock', $row->AcPLock),
            'saldoD' => set_value('saldoD', rp($row->saldoD)),
            'saldoK' => set_value('saldoK', rp($row->saldoK)),
            'periode' => set_value('periode', $row->periode),
        );
        $this->load->view('jurnal/jurnal_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'AcPNm' => $this->input->post('AcPNm',TRUE),
            'AcPLock' => $this->input->post('AcPLock',TRUE),
            'saldoD' => $this->input->post('saldoD',TRUE),
            'saldoK' => $this->input->post('saldoK',TRUE),
        );

        $this->jurnal_model->update($this->input->post('AcPKd', TRUE), $data);
        $this->Log_model->log("EDIT Jurnal No. ".$this->input->post('AcPKd',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("AcPKd");
        $row = $this->jurnal_model->get_by_id($id);
        if (count($row)>0) {
            $this->jurnal_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


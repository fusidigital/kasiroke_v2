<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Log extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('log_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'log/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'log_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('log/log_home', $data);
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
            $totalRec = $this->log_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->log_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'log/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'log_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('log/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("LogSeq");
        $row = $this->log_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'LogSeq' => isset($row->LogSeq) ? $row->LogSeq : "",
            'LogLsUpd' => isset($row->LogLsUpd) ? $row->LogLsUpd : "",
            'LogLsUsr' => isset($row->LogLsUsr) ? $row->LogLsUsr : "",
            'LogKet' => isset($row->LogKet) ? $row->LogKet : "",
        );
        $this->load->view('log/log_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'LogSeq'    => $this->log_model->nourut(),
            'LogLsUsr' => set_value('LogLsUsr'),
            'LogKet' => set_value('LogKet'),
        );

        $this->load->view('log/log_form', $data);
    }

    public function create_action() {

        $data = array(
            "LogSeq" => $this->input->post("LogSeq"),
            'LogLsUsr' => $this->input->post('LogLsUsr',TRUE),
            'LogKet' => $this->input->post('LogKet',TRUE),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->log_model->insert($data);
            $this->Log_model->log("CREATE Log No. ".$this->input->post('LogSeq',TRUE)." ");
            echo "simpan";
        } else {
            $this->log_model->update($this->input->post('LogSeq', TRUE), $data);
            $this->Log_model->log("EDIT Log No. ".$this->input->post('LogSeq',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("LogSeq");
        $row = $this->log_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'LogSeq' => set_value('LogSeq', $row->LogSeq),
            'LogLsUpd' => set_value('LogLsUpd', $row->LogLsUpd),
            'LogLsUsr' => set_value('LogLsUsr', $row->LogLsUsr),
            'LogKet' => set_value('LogKet', $row->LogKet),
        );
        $this->load->view('log/log_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'LogLsUsr' => $this->input->post('LogLsUsr',TRUE),
            'LogKet' => $this->input->post('LogKet',TRUE),
        );

        $this->log_model->update($this->input->post('LogSeq', TRUE), $data);
        $this->Log_model->log("EDIT Log No. ".$this->input->post('LogSeq',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("LogSeq");
        $row = $this->log_model->get_by_id($id);
        if (count($row)>0) {
            $this->log_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


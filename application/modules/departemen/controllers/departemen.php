<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Departemen extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('departemen_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('ad')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'departemen/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'departemen_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('departemen/departemen_home', $data);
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
            $totalRec = $this->departemen_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->departemen_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'departemen/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'departemen_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('departemen/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("DpKd");
        $row = $this->departemen_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'DpKd' => isset($row->DpKd) ? $row->DpKd : "",
            'DpNm' => isset($row->DpNm) ? $row->DpNm : "",
            'DpLock' => isset($row->DpLock) ? $row->DpLock : "",
            'DpLsUpd' => isset($row->DpLsUpd) ? $row->DpLsUpd : "",
            'DpLsUsr' => isset($row->DpLsUsr) ? $row->DpLsUsr : "",
        );
        $this->load->view('departemen/departemen_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'DpKd'    => null,
            'DpNm' => set_value('DpNm'),
            'DpLock' => set_value('DpLock'),
            'DpLsUpd' => set_value('DpLsUpd'),
            'DpLsUsr' => set_value('DpLsUsr'),
        );

        $this->load->view('departemen/departemen_form', $data);
    }

    public function create_action() {

        $data = array(
            "DpKd" => $this->input->post("DpKd"),
            'DpNm' => $this->input->post('DpNm',TRUE),
            'DpLock' => 'N',
            'DpLsUpd' => date("ymdhi"),
            'DpLsUsr' => $this->session->userdata("user_id"),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->departemen_model->insert($data);
            $this->Log_model->log("CREATE Departemen No. ".$this->input->post('DpKd',TRUE)." ");
            echo "simpan";
        } else {
            $this->departemen_model->update($this->input->post('DpKd', TRUE), $data);
            $this->Log_model->log("EDIT Departemen No. ".$this->input->post('DpKd',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("DpKd");
        $row = $this->departemen_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'DpKd' => set_value('DpKd', $row->DpKd),
            'DpNm' => set_value('DpNm', $row->DpNm),
            'DpLock' => set_value('DpLock', $row->DpLock),
            'DpLsUpd' => set_value('DpLsUpd', $row->DpLsUpd),
            'DpLsUsr' => set_value('DpLsUsr', $row->DpLsUsr),
        );
        $this->load->view('departemen/departemen_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'DpNm' => $this->input->post('DpNm',TRUE),
            'DpLock' => $this->input->post('DpLock',TRUE),
            'DpLsUpd' => $this->input->post('DpLsUpd',TRUE),
            'DpLsUsr' => $this->input->post('DpLsUsr',TRUE),
        );

        $this->departemen_model->update($this->input->post('DpKd', TRUE), $data);
        $this->Log_model->log("EDIT Departemen No. ".$this->input->post('DpKd',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("DpKd");
        $row = $this->departemen_model->get_by_id($id);
        if (count($row)>0) {
            $this->departemen_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


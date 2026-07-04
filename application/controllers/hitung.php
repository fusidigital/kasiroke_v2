<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Hitung extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('hitung_model','Log_model'));
        $this->load->library('form_validation');
    }

public function index($act ='', $id ='') {
            $this->load->library('Ajax_pagination');
            $config['target']      = '#tbl_data';
            $config['base_url']    = base_url().'hitung/search';
            $this->ajax_pagination->initialize($config);
            $data = array(
                'act'       => $act,
                'id_sct'    => $id, 
                'hitung_data' => NULL,
                'q'         => NULL,
                'pagination'=> $this->ajax_pagination->create_script(),
                'total_rows'=> NULL,
                'start'     => NULL,
            );

            $this->load->view('template');
            $this->load->view('hitung/hitung_home', $data);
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
            $totalRec = $this->hitung_model->total_rows($q, $param);
        }
            $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->hitung_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'hitung/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'hitung_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );

        $this->load->view('hitung/ajax', $data, FALSE);
    }

public function read() 
    {
        $id = $this->input->post("GiNo");
        $row = $this->hitung_model->get_by_id($id);

        $data = array(
                'button' => '',
                'action' => '',
				'GiNo' => isset($row->GiNo) ? $row->GiNo : "",
				'GiJns' => isset($row->GiJns) ? $row->GiJns : "",
				'GiNmBank' => isset($row->GiNmBank) ? $row->GiNmBank : "",
				'BnANo' => isset($row->BnANo) ? $row->BnANo : "",
				'GiTglTrans' => isset($row->GiTglTrans) ? $row->GiTglTrans : "",
				'GiTglTmpo' => isset($row->GiTglTmpo) ? $row->GiTglTmpo : "",
				'GiTglCair' => isset($row->GiTglCair) ? $row->GiTglCair : "",
				'GiKet' => isset($row->GiKet) ? $row->GiKet : "",
				'GiRp' => isset($row->GiRp) ? $row->GiRp : "",
				'GiUsed' => isset($row->GiUsed) ? $row->GiUsed : "",
				'GiCekInt' => isset($row->GiCekInt) ? $row->GiCekInt : "",
				'GiLock' => isset($row->GiLock) ? $row->GiLock : "",
				'GiLsUpd' => isset($row->GiLsUpd) ? $row->GiLsUpd : "",
				'GiLsUsr' => isset($row->GiLsUsr) ? $row->GiLsUsr : "",
				'GiPrint' => isset($row->GiPrint) ? $row->GiPrint : "",
	    );
        $this->load->view('hitung/hitung_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'GiNo'    => $this->hitung_model->nourut(),
			'GiJns' => set_value('GiJns'),
			'GiNmBank' => set_value('GiNmBank'),
			'BnANo' => set_value('BnANo'),
			'GiTglTrans' => set_value('GiTglTrans'),
			'GiTglTmpo' => set_value('GiTglTmpo'),
			'GiTglCair' => set_value('GiTglCair'),
			'GiKet' => set_value('GiKet'),
			'GiRp' => set_value('GiRp'),
			'GiUsed' => set_value('GiUsed'),
			'GiCekInt' => set_value('GiCekInt'),
			'GiLock' => set_value('GiLock'),
			'GiLsUpd' => set_value('GiLsUpd'),
			'GiLsUsr' => set_value('GiLsUsr'),
			'GiPrint' => set_value('GiPrint'),
	);

            $this->load->view('hitung/hitung_form', $data);
        }

    public function create_action() {

        $data = array(
        "GiNo" => $this->input->post("GiNo"),
				'GiJns' => $this->input->post('GiJns',TRUE),
				'GiNmBank' => $this->input->post('GiNmBank',TRUE),
				'BnANo' => $this->input->post('BnANo',TRUE),
				'GiTglTrans' => $this->input->post('GiTglTrans',TRUE),
				'GiTglTmpo' => $this->input->post('GiTglTmpo',TRUE),
				'GiTglCair' => $this->input->post('GiTglCair',TRUE),
				'GiKet' => $this->input->post('GiKet',TRUE),
				'GiRp' => $this->input->post('GiRp',TRUE),
				'GiUsed' => $this->input->post('GiUsed',TRUE),
				'GiCekInt' => $this->input->post('GiCekInt',TRUE),
				'GiLock' => $this->input->post('GiLock',TRUE),
				'GiLsUpd' => $this->input->post('GiLsUpd',TRUE),
				'GiLsUsr' => $this->input->post('GiLsUsr',TRUE),
				'GiPrint' => $this->input->post('GiPrint',TRUE),
	    );

        if ($this->input->post("btn")=="Simpan") {
            $this->hitung_model->insert($data);
            $this->Log_model->log("CREATE Hitung No. ".$this->input->post('GiNo',TRUE)." ");
            echo "simpan";
        } else {
            $this->hitung_model->update($this->input->post('GiNo', TRUE), $data);
            $this->Log_model->log("EDIT Hitung No. ".$this->input->post('GiNo',TRUE)." ");
            echo "edit";
        }

        }

        public function update() 
        {
            $id = $this->input->post("GiNo");
            $row = $this->hitung_model->get_by_id($id);

            $data = array(
                'button' => 'Update',
                'action' => 'update_action',
				'GiNo' => set_value('GiNo', $row->GiNo),
				'GiJns' => set_value('GiJns', $row->GiJns),
				'GiNmBank' => set_value('GiNmBank', $row->GiNmBank),
				'BnANo' => set_value('BnANo', $row->BnANo),
				'GiTglTrans' => set_value('GiTglTrans', $row->GiTglTrans),
				'GiTglTmpo' => set_value('GiTglTmpo', $row->GiTglTmpo),
				'GiTglCair' => set_value('GiTglCair', $row->GiTglCair),
				'GiKet' => set_value('GiKet', $row->GiKet),
				'GiRp' => set_value('GiRp', $row->GiRp),
				'GiUsed' => set_value('GiUsed', $row->GiUsed),
				'GiCekInt' => set_value('GiCekInt', $row->GiCekInt),
				'GiLock' => set_value('GiLock', $row->GiLock),
				'GiLsUpd' => set_value('GiLsUpd', $row->GiLsUpd),
				'GiLsUsr' => set_value('GiLsUsr', $row->GiLsUsr),
				'GiPrint' => set_value('GiPrint', $row->GiPrint),
	    );
            $this->load->view('hitung/hitung_form', $data);
            }

            public function update_action() 
            {
                $data = array(
				'GiJns' => $this->input->post('GiJns',TRUE),
				'GiNmBank' => $this->input->post('GiNmBank',TRUE),
				'BnANo' => $this->input->post('BnANo',TRUE),
				'GiTglTrans' => $this->input->post('GiTglTrans',TRUE),
				'GiTglTmpo' => $this->input->post('GiTglTmpo',TRUE),
				'GiTglCair' => $this->input->post('GiTglCair',TRUE),
				'GiKet' => $this->input->post('GiKet',TRUE),
				'GiRp' => $this->input->post('GiRp',TRUE),
				'GiUsed' => $this->input->post('GiUsed',TRUE),
				'GiCekInt' => $this->input->post('GiCekInt',TRUE),
				'GiLock' => $this->input->post('GiLock',TRUE),
				'GiLsUpd' => $this->input->post('GiLsUpd',TRUE),
				'GiLsUsr' => $this->input->post('GiLsUsr',TRUE),
				'GiPrint' => $this->input->post('GiPrint',TRUE),
	    );

                $this->hitung_model->update($this->input->post('GiNo', TRUE), $data);
                $this->Log_model->log("EDIT Hitung No. ".$this->input->post('GiNo',TRUE)." ");
                echo "edit";
            }

            public function delete() 
            {
                $id = $this->input->post("GiNo");
                $row = $this->hitung_model->get_by_id($id);
                if (count($row)>0) {
                    $this->hitung_model->delete($id);
                    echo "OK";
                } else {
                    echo "notfound";
                }
            }

}


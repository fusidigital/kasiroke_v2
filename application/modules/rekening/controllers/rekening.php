<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Rekening extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('rekening_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('ar')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'rekening/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'rekening_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('rekening/rekening_home', $data);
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
            $totalRec = $this->rekening_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->rekening_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'rekening/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'rekening_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('rekening/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("BnANo");
        $row = $this->rekening_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'BnANo' => isset($row->BnANo) ? $row->BnANo : "",
            'BnKd' => isset($row->BnKd) ? $row->BnKd : "",
            'BnNm' => isset($row->BnNm) ? $row->BnNm : "",
            'BnRek' => isset($row->BnRek) ? $row->BnRek : "",
            'AcPKd' => isset($row->AcPKd) ? $row->AcPKd : "",
            'BnKet' => isset($row->BnKet) ? $row->BnKet : "",
            'BnLock' => isset($row->BnLock) ? $row->BnLock : "",
            'BnLsUpd' => isset($row->BnLsUpd) ? $row->BnLsUpd : "",
            'BnLsUsr' => isset($row->BnLsUsr) ? $row->BnLsUsr : "",
        );
        $this->load->view('rekening/rekening_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'BnANo'    => $this->rekening_model->nourut(),
            'BnKd' => set_value('BnKd'),
            'BnNm' => set_value('BnNm'),
            'BnRek' => set_value('BnRek'),
            'AcPKd' => set_value('AcPKd'),
            'BnKet' => set_value('BnKet'),
            'BnLock' => set_value('BnLock'),
            'BnLsUpd' => set_value('BnLsUpd'),
            'BnLsUsr' => set_value('BnLsUsr'),
        );

        $this->load->view('rekening/rekening_form', $data);
    }

    public function create_action() {
        $data = array(
            "BnANo" => $this->input->post("BnANo"),
            'BnKd' => $this->input->post('kode'),
            'BnNm' => $this->input->post('BnNm'),
            'BnRek' => $this->input->post('BnRek'),
            'AcPKd' => $this->input->post('AcPKd'),
            'BnKet' => $this->input->post('BnKet'),
            'BnLsUpd' => date('ymdHi'),
            'BnLsUsr' => $this->session->userdata('user_id'),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->rekening_model->insert($data);
            $this->Log_model->log("CREATE Rekening No. ".$this->input->post('BnANo')." ");
            echo "simpan";
        } else {
            $this->rekening_model->update($this->input->post('BnANo'), $data);
            $this->Log_model->log("EDIT Rekening No. ".$this->input->post('BnANo')." ");
            echo "edit";
        }
    }

    public function update() 
    {
        $id = $this->input->post("BnANo");
        $row = $this->rekening_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'BnANo' => set_value('BnANo', $row->BnANo),
            'BnKd' => set_value('BnKd', $row->BnKd),
            'BnNm' => set_value('BnNm', $row->BnNm),
            'BnRek' => set_value('BnRek', $row->BnRek),
            'AcPKd' => set_value('AcPKd', $row->AcPKd),
            'AcPNm' => set_value('AcPNm', $row->AcPNm),
            'BnKet' => set_value('BnKet', $row->BnKet),
            'BnLock' => set_value('BnLock', $row->BnLock),
            'BnLsUpd' => set_value('BnLsUpd', $row->BnLsUpd),
            'BnLsUsr' => set_value('BnLsUsr', $row->BnLsUsr),
        );
        $this->load->view('rekening/rekening_form', $data);
    }

    public function delete() 
    {
        $id = $this->input->post("BnANo");
        $row = $this->rekening_model->get_by_id($id);
        if (count($row)>0) {
            $this->rekening_model->delete($id);
            $this->Log_model->log("HAPUS Rekening ".$id." ");
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


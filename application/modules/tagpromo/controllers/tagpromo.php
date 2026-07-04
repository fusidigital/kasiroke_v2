<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tagpromo extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Tagpromo_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('tp')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'tagpromo/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'tagpromo_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('tagpromo/tagpromo_home', $data);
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
            $totalRec = $this->Tagpromo_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->Tagpromo_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'tagpromo/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'tagpromo_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('tagpromo/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("TgANo");
        $row = $this->Tagpromo_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'TgANo' => isset($row->TgANo) ? $row->TgANo : "",
            'TgNm' => isset($row->TgNm) ? $row->TgNm : "",
            'TgKet' => isset($row->TgKet) ? $row->TgKet : "",
            'TgLock' => isset($row->TgLock) ? $row->TgLock : "",
            'TgLsUpd' => isset($row->TgLsUpd) ? $row->TgLsUpd : "",
            'TgLsUsr' => isset($row->TgLsUsr) ? $row->TgLsUsr : "",
        );
        $this->load->view('tagpromo/tagpromo_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'TgANo'    => $this->Tagpromo_model->nourut(),
            'TgNm' => set_value('TgNm'),
            'TgKet' => set_value('TgKet'),
            'TgLock' => set_value('TgLock'),
            'TgLsUpd' => set_value('TgLsUpd'),
            'TgLsUsr' => set_value('TgLsUsr'),
        );

        $this->load->view('tagpromo/tagpromo_form', $data);
    }

    public function create_action() {

        $data = array(
            "TgANo" => $this->input->post("TgANo"),
            'TgNm' => $this->input->post('TgNm',TRUE),
            'TgKet' => $this->input->post('TgKet',TRUE),
            'TgLock' => 'N',
            'TgLsUpd' => date('ymdHi'),
            'TgLsUsr' => $this->session->userdata('user_id'),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->Tagpromo_model->insert($data);
            $this->Log_model->log("CREATE Tagpromo No. ".$this->input->post('TgANo',TRUE)." ");
            echo "simpan";
        } else {
            $this->Tagpromo_model->update($this->input->post('TgANo', TRUE), $data);
            $this->Log_model->log("EDIT Tagpromo No. ".$this->input->post('TgANo',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("TgANo");
        $row = $this->Tagpromo_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'TgANo' => set_value('TgANo', $row->TgANo),
            'TgNm' => set_value('TgNm', $row->TgNm),
            'TgKet' => set_value('TgKet', $row->TgKet),
            'TgLock' => set_value('TgLock', $row->TgLock),
            'TgLsUpd' => set_value('TgLsUpd', $row->TgLsUpd),
            'TgLsUsr' => set_value('TgLsUsr', $row->TgLsUsr),
        );
        $this->load->view('tagpromo/tagpromo_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'TgNm' => $this->input->post('TgNm',TRUE),
            'TgKet' => $this->input->post('TgKet',TRUE),
            'TgLock' => 'N',
            'TgLsUpd' => date('ymdHi'),
            'TgLsUsr' => $this->session->userdata('user_id'),
        );

        $this->Tagpromo_model->update($this->input->post('TgANo', TRUE), $data);
        $this->Log_model->log("EDIT Tagpromo No. ".$this->input->post('TgANo',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("TgANo");
        $row = $this->Tagpromo_model->get_by_id($id);
        if (count($row)>0) {
            $this->Tagpromo_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("TgANo");
            $row = $this->Tagpromo_model->get_by_id($id);
            if ($row) {
                $lock = $this->Tagpromo_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." TAG PROMO ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }

}


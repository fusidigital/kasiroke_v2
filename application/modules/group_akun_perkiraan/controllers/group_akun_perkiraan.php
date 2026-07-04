<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Group_akun_perkiraan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('group_akun_perkiraan_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('fp')!='1' or cek_akses('ag')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'group_akun_perkiraan/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'group_akun_perkiraan_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('group_akun_perkiraan/group_akun_perkiraan_home', $data);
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
            $totalRec = $this->group_akun_perkiraan_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->group_akun_perkiraan_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'group_akun_perkiraan/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'group_akun_perkiraan_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('group_akun_perkiraan/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("AcGKd");
        $row = $this->group_akun_perkiraan_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'AcGKd' => isset($row->AcGKd) ? $row->AcGKd : "",
            'AcGNm' => isset($row->AcGNm) ? $row->AcGNm : "",
            'AcGSeq' => isset($row->AcGSeq) ? $row->AcGSeq : "",
            'AcGNL' => isset($row->AcGNL) ? $row->AcGNL : "",
            'AcGDK' => isset($row->AcGDK) ? $row->AcGDK : "",
            'AcGLock' => isset($row->AcGLock) ? $row->AcGLock : "",
            'AcGLsUpd' => isset($row->AcGLsUpd) ? $row->AcGLsUpd : "",
            'AcGLsUsr' => isset($row->AcGLsUsr) ? $row->AcGLsUsr : "",
        );
        $this->load->view('group_akun_perkiraan/group_akun_perkiraan_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'AcGKd'    => $this->group_akun_perkiraan_model->nourut(),
            'AcGNm' => set_value('AcGNm'),
            'AcGNL' => set_value('AcGNL'),
            'AcGDK' => set_value('AcGDK'),
            'AcGLock' => set_value('AcGLock'),
            'AcGLsUpd' => set_value('AcGLsUpd'),
            'AcGLsUsr' => set_value('AcGLsUsr'),
        );

        $this->load->view('group_akun_perkiraan/group_akun_perkiraan_form', $data);
    }

    public function create_action() {
        $data = array(
            "AcGKd" => $this->input->post("AcGKd"),
            'AcGNm' => $this->input->post('AcGNm',TRUE),
            'AcGNL' => $this->input->post('AcGNL',TRUE),
            'AcGDK' => $this->input->post('AcGDK',TRUE),
            'AcGLock' => 'N',
            'AcGLsUpd' => date('ymdHi'),
            'AcGLsUsr' => $this->session->userdata("user_id"),
        );

        $id = $this->input->post("AcGKd");
        $row = $this->group_akun_perkiraan_model->get_by_id($id);
        if ($this->input->post("btn")=="Simpan") {
            if (empty($row)) {
                $this->group_akun_perkiraan_model->insert($data);
                $this->Log_model->log("Tambah Group akun perkiraan No. ".$this->input->post('AcGKd',TRUE)." ");
                echo "simpan";
            }else{
                echo "sama";
            }
        } else {
            $this->group_akun_perkiraan_model->update($this->input->post('AcGKd', TRUE), $data);
            $this->Log_model->log("EDIT Group akun perkiraan No. ".$this->input->post('AcGKd',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("AcGKd");
        $row = $this->group_akun_perkiraan_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'AcGKd' => set_value('AcGKd', $row->AcGKd),
            'AcGNm' => set_value('AcGNm', $row->AcGNm),
            'AcGNL' => set_value('AcGNL', $row->AcGNL),
            'AcGDK' => set_value('AcGDK', $row->AcGDK),
            'AcGLock' => set_value('AcGLock', $row->AcGLock),
            'AcGLsUpd' => set_value('AcGLsUpd', $row->AcGLsUpd),
            'AcGLsUsr' => set_value('AcGLsUsr', $row->AcGLsUsr),
        );
        $this->load->view('group_akun_perkiraan/group_akun_perkiraan_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'AcGNm' => $this->input->post('AcGNm',TRUE),
            'AcGNL' => $this->input->post('AcGNL',TRUE),
            'AcGDK' => $this->input->post('AcGDK',TRUE),
            'AcGLsUpd' => date('ymdHi'),
            'AcGLsUsr' => $this->session->userdata("user_id"),
        );

        $this->group_akun_perkiraan_model->update($this->input->post('AcGKd', TRUE), $data);
        $this->Log_model->log("EDIT Group_akun_perkiraan No. ".$this->input->post('AcGKd',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("AcGKd");
        $row = $this->group_akun_perkiraan_model->get_by_id($id);
        if (count($row)>0) {
            $this->group_akun_perkiraan_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("AcGKd");
            $row = $this->group_akun_perkiraan_model->get_by_id($id);
            if ($row) {
                $lock = $this->group_akun_perkiraan_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." GROUP AKUN PERKIRAAN ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }

}


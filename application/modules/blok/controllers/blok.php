<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Blok extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('blok_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act ='', $id ='') {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'blok/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'blok_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('blok/home', $data);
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
            $totalRec = $this->blok_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->blok_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'blok/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'blok_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('blok/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("blano");
        $row = $this->blok_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'blano' => isset($row->blano) ? $row->blano : "",
            'blok' => isset($row->blok) ? $row->blok : "",
            'gudang' => isset($row->gudang) ? $row->gudang : "",
            'gdano' => isset($row->gdano) ? $row->gdano : "",
        );
        $this->load->view('blok/read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'blano'    => $this->blok_model->nourut(),
            'blok' => set_value('blok'),
            'gudang' => set_value('gudang'),
            'gdano' => set_value('gdano'),
        );

        $this->load->view('blok/insert', $data);
    }

    public function create_action() {

        $data = array(
            "blano" => $this->input->post("blano"),
            'blok' => $this->input->post('blok',TRUE),
            'gudang' => $this->input->post('gudang',TRUE),
            'gdano' => $this->input->post('gdano',TRUE),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->blok_model->insert($data);
            $this->Log_model->log("CREATE Blok No. ".$this->input->post('blano',TRUE)." ");
            echo "simpan";
        } else {
            $this->blok_model->update($this->input->post('blano', TRUE), $data);
            $this->Log_model->log("EDIT Blok No. ".$this->input->post('blano',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("blano");
        $row = $this->blok_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'blano' => set_value('blano', $row->blano),
            'blok' => set_value('blok', $row->blok),
            'gudang' => set_value('gudang', $row->gudang),
            'gdano' => set_value('gdano', $row->gdano),
        );
        $this->load->view('blok/insert', $data);
    }

    public function update_action() 
    {
        $data = array(
            'blok' => $this->input->post('blok',TRUE),
            'gudang' => $this->input->post('gudang',TRUE),
            'gdano' => $this->input->post('gdano',TRUE),
        );

        $this->blok_model->update($this->input->post('blano', TRUE), $data);
        $this->Log_model->log("EDIT Blok No. ".$this->input->post('blano',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("blano");
        $row = $this->blok_model->get_by_id($id);
        if (count($row)>0) {
            $this->blok_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


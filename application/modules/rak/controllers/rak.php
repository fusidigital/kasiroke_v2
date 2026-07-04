<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Rak extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('rak_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

public function index($act ='', $id ='') {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'rak/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'rak_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('rak/home', $data);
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
            $totalRec = $this->rak_model->total_rows($q, $param);
        }
            $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->rak_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'rak/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'rak_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );

        $this->load->view('rak/ajax', $data, FALSE);
    }

public function read() 
    {
        $id = $this->input->post("kdrak");
        $row = $this->rak_model->get_by_id($id);

        $data = array(
                'button' => '',
                'action' => '',
				'kdrak' => isset($row->kdrak) ? $row->kdrak : "",
				'gdano' => isset($row->gdano) ? $row->gdano : "",
				'gudang' => isset($row->gudang) ? $row->gudang : "",
				'blok' => isset($row->blok) ? $row->blok : "",
				'rak' => isset($row->rak) ? $row->rak : "",
	    );
        $this->load->view('rak/read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'kdrak'    => $this->rak_model->nourut(),
			'gdano' => set_value('gdano'),
			'gudang' => set_value('gudang'),
			'blok' => set_value('blok'),
			'rak' => set_value('rak'),
	);

            $this->load->view('rak/insert', $data);
        }

    public function create_action() {

        $data = array(
        "kdrak" => $this->input->post("kdrak"),
				'gdano' => $this->input->post('gdano',TRUE),
				'gudang' => $this->input->post('gudang',TRUE),
				'blok' => $this->input->post('blok',TRUE),
				'rak' => $this->input->post('rak',TRUE),
	    );

        if ($this->input->post("btn")=="Simpan") {
            $this->rak_model->insert($data);
            $this->Log_model->log("CREATE Rak No. ".$this->input->post('kdrak',TRUE)." ");
            echo "simpan";
        } else {
            $this->rak_model->update($this->input->post('kdrak', TRUE), $data);
            $this->Log_model->log("EDIT Rak No. ".$this->input->post('kdrak',TRUE)." ");
            echo "edit";
        }

        }

        public function update() 
        {
            $id = $this->input->post("kdrak");
            $row = $this->rak_model->get_by_id($id);

            $data = array(
                'button' => 'Update',
                'action' => 'update_action',
				'kdrak' => set_value('kdrak', $row->kdrak),
				'gdano' => set_value('gdano', $row->gdano),
				'gudang' => set_value('gudang', $row->gudang),
				'blok' => set_value('blok', $row->blok),
				'rak' => set_value('rak', $row->rak),
	    );
            $this->load->view('rak/insert', $data);
            }

            public function update_action() 
            {
                $data = array(
				'gdano' => $this->input->post('gdano',TRUE),
				'gudang' => $this->input->post('gudang',TRUE),
				'blok' => $this->input->post('blok',TRUE),
				'rak' => $this->input->post('rak',TRUE),
	    );

                $this->rak_model->update($this->input->post('kdrak', TRUE), $data);
                $this->Log_model->log("EDIT Rak No. ".$this->input->post('kdrak',TRUE)." ");
                echo "edit";
            }

            public function delete() 
            {
                $id = $this->input->post("kdrak");
                $row = $this->rak_model->get_by_id($id);
                if (count($row)>0) {
                    $this->rak_model->delete($id);
                    echo "OK";
                } else {
                    echo "notfound";
                }
            }

}


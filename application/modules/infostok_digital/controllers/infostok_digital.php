<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Infostok_digital extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('infostok_digital_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

public function index($act ='', $id ='') {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'infostok_digital/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'infostok_digital_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('infostok_digital/home', $data);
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
            $totalRec = $this->infostok_digital_model->total_rows($q, $param);
        }
            $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->infostok_digital_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'infostok_digital/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'infostok_digital_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );

        $this->load->view('infostok_digital/ajax', $data, FALSE);
    }

public function read() 
    {
        $id = $this->input->post("PdANo");
        $row = $this->infostok_digital_model->get_by_id($id);

        $data = array(
                'button' => '',
                'action' => '',
				'PdANo' => isset($row->PdANo) ? $row->PdANo : "",
				'PdSeri' => isset($row->PdSeri) ? $row->PdSeri : "",
				'GdANo' => isset($row->GdANo) ? $row->GdANo : "",
				'Qty' => isset($row->Qty) ? $row->Qty : "",
				'Rak' => isset($row->Rak) ? $row->Rak : "",
				'Blok' => isset($row->Blok) ? $row->Blok : "",
	    );
        $this->load->view('infostok_digital/read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'PdANo'    => $this->infostok_digital_model->nourut(),
			'Qty' => set_value('Qty'),
			'Rak' => set_value('Rak'),
			'Blok' => set_value('Blok'),
	);

            $this->load->view('infostok_digital/insert', $data);
        }

    public function create_action() {

        $data = array(
        "PdANo" => $this->input->post("PdANo"),
				'Qty' => $this->input->post('Qty',TRUE),
				'Rak' => $this->input->post('Rak',TRUE),
				'Blok' => $this->input->post('Blok',TRUE),
	    );

        if ($this->input->post("btn")=="Simpan") {
            $this->infostok_digital_model->insert($data);
            $this->Log_model->log("CREATE Infostok_digital No. ".$this->input->post('PdANo',TRUE)." ");
            echo "simpan";
        } else {
            $this->infostok_digital_model->update($this->input->post('PdANo', TRUE), $data);
            $this->Log_model->log("EDIT Infostok_digital No. ".$this->input->post('PdANo',TRUE)." ");
            echo "edit";
        }

        }

        public function update() 
        {
            $id = $this->input->post("PdANo");
            $row = $this->infostok_digital_model->get_by_id($id);

            $data = array(
                'button' => 'Update',
                'action' => 'update_action',
				'PdANo' => set_value('PdANo', $row->PdANo),
				'PdSeri' => set_value('PdSeri', $row->PdSeri),
				'GdANo' => set_value('GdANo', $row->GdANo),
				'Qty' => set_value('Qty', $row->Qty),
				'Rak' => set_value('Rak', $row->Rak),
				'Blok' => set_value('Blok', $row->Blok),
	    );
            $this->load->view('infostok_digital/insert', $data);
            }

            public function update_action() 
            {
                $data = array(
				'Qty' => $this->input->post('Qty',TRUE),
				'Rak' => $this->input->post('Rak',TRUE),
				'Blok' => $this->input->post('Blok',TRUE),
	    );

                $this->infostok_digital_model->update($this->input->post('PdANo', TRUE), $data);
                $this->Log_model->log("EDIT Infostok_digital No. ".$this->input->post('PdANo',TRUE)." ");
                echo "edit";
            }

            public function delete() 
            {
                $id = $this->input->post("PdANo");
                $row = $this->infostok_digital_model->get_by_id($id);
                if (count($row)>0) {
                    $this->infostok_digital_model->delete($id);
                    echo "OK";
                } else {
                    echo "notfound";
                }
            }

}


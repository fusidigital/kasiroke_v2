<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sopir extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('sopir_model','Log_model'));
        $this->load->library('form_validation');
    }

public function index($act ='', $id ='') {
    if(cek_akses('msp')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'sopir/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
        'act'       => $act,
        'id_sct'    => $id, 
        'sopir_data' => NULL,
        'q'         => NULL,
        'pagination'=> $this->ajax_pagination->create_script(),
        'total_rows'=> NULL,
        'start'     => NULL,
    );

    $this->load->view('template');
    $this->load->view('sopir/sopir_home', $data);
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
            $totalRec = $this->sopir_model->total_rows($q, $param);
        }
            $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->sopir_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'sopir/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'sopir_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );

        $this->load->view('sopir/ajax', $data, FALSE);
    }

public function read() 
    {
        $id = $this->input->post("sopkd");
        $row = $this->sopir_model->get_by_id($id);

        $data = array(
                'button' => '',
                'action' => '',
				'sopkd' => isset($row->sopkd) ? $row->sopkd : "",
				'sopnm' => isset($row->sopnm) ? $row->sopnm : "",
				'sophp' => isset($row->sophp) ? $row->sophp : "",
				'sopalmt' => isset($row->sopalmt) ? $row->sopalmt : "",
				'soplstupdt' => isset($row->soplstupdt) ? $row->soplstupdt : "",
				'sopusr' => isset($row->sopusr) ? $row->sopusr : "",
				'sopasswd' => isset($row->sopasswd) ? $row->sopasswd : "",
	    );
        $this->load->view('sopir/sopir_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'sopkd'    => $this->sopir_model->nourut(),
			'sopnm' => set_value('sopnm'),
			'sophp' => set_value('sophp'),
			'sopalmt' => set_value('sopalmt'),
			'soplstupdt' => set_value('soplstupdt'),
			'sopusr' => set_value('sopusr'),
			'sopasswd' => set_value('sopasswd'),
	);

            $this->load->view('sopir/sopir_form', $data);
        }

    public function create_action() {

        $data = array(
        "sopkd" => $this->input->post("sopkd"),
				'sopnm' => $this->input->post('sopnm',TRUE),
				'sophp' => $this->input->post('sophp',TRUE),
				'sopalmt' => $this->input->post('sopalmt',TRUE),
				'soplstupdt' => $this->input->post('soplstupdt',TRUE),
				'sopusr' => $this->input->post('sopusr',TRUE),
				'sopasswd' => $this->input->post('sopasswd',TRUE),
	    );

        if ($this->input->post("btn")=="Simpan") {
            $this->sopir_model->insert($data);
            $this->Log_model->log("CREATE Sopir No. ".$this->input->post('sopkd',TRUE)." ");
            echo "simpan";
        } else {
            $this->sopir_model->update($this->input->post('sopkd', TRUE), $data);
            $this->Log_model->log("EDIT Sopir No. ".$this->input->post('sopkd',TRUE)." ");
            echo "edit";
        }

        }

        public function update() 
        {
            $id = $this->input->post("sopkd");
            $row = $this->sopir_model->get_by_id($id);

            $data = array(
                'button' => 'Update',
                'action' => 'update_action',
				'sopkd' => set_value('sopkd', $row->sopkd),
				'sopnm' => set_value('sopnm', $row->sopnm),
				'sophp' => set_value('sophp', $row->sophp),
				'sopalmt' => set_value('sopalmt', $row->sopalmt),
				'soplstupdt' => set_value('soplstupdt', $row->soplstupdt),
				'sopusr' => set_value('sopusr', $row->sopusr),
				'sopasswd' => set_value('sopasswd', $row->sopasswd),
	    );
            $this->load->view('sopir/sopir_form', $data);
            }

            public function update_action() 
            {
                $data = array(
				'sopnm' => $this->input->post('sopnm',TRUE),
				'sophp' => $this->input->post('sophp',TRUE),
				'sopalmt' => $this->input->post('sopalmt',TRUE),
				'soplstupdt' => $this->input->post('soplstupdt',TRUE),
				'sopusr' => $this->input->post('sopusr',TRUE),
				'sopasswd' => $this->input->post('sopasswd',TRUE),
	    );

                $this->sopir_model->update($this->input->post('sopkd', TRUE), $data);
                $this->Log_model->log("EDIT Sopir No. ".$this->input->post('sopkd',TRUE)." ");
                echo "edit";
            }

            public function delete() 
            {
                $id = $this->input->post("sopkd");
                $row = $this->sopir_model->get_by_id($id);
                if (count($row)>0) {
                    $this->sopir_model->delete($id);
                    echo "OK";
                } else {
                    echo "notfound";
                }
            }

}


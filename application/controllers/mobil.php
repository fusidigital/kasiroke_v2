<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mobil extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('mobil_model','Log_model'));
        $this->load->library('form_validation');
    }

public function index($act ='', $id ='') {
    if(cek_akses('mb')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'mobil/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
        'act'       => $act,
        'id_sct'    => $id, 
        'mobil_data' => NULL,
        'q'         => NULL,
        'pagination'=> $this->ajax_pagination->create_script(),
        'total_rows'=> NULL,
        'start'     => NULL,
    );

    $this->load->view('template');
    $this->load->view('mobil/mobil_home', $data);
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
            $totalRec = $this->mobil_model->total_rows($q, $param);
        }
            $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->mobil_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'mobil/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'mobil_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );

        $this->load->view('mobil/ajax', $data, FALSE);
    }

public function read() 
    {
        $id = $this->input->post("mbkd");
        $row = $this->mobil_model->get_by_id($id);

        $data = array(
                'button' => '',
                'action' => '',
				'mbkd' => isset($row->mbkd) ? $row->mbkd : "",
				'mbnm' => isset($row->mbnm) ? $row->mbnm : "",
				'mbnopol' => isset($row->mbnopol) ? $row->mbnopol : "",
				'mbket' => isset($row->mbket) ? $row->mbket : "",
	    );
        $this->load->view('mobil/mobil_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'mbkd'    => $this->mobil_model->nourut(),
			'mbnm' => set_value('mbnm'),
			'mbnopol' => set_value('mbnopol'),
			'mbket' => set_value('mbket'),
	);

            $this->load->view('mobil/mobil_form', $data);
        }

    public function create_action() {

        $data = array(
        "mbkd" => $this->input->post("mbkd"),
				'mbnm' => $this->input->post('mbnm',TRUE),
				'mbnopol' => $this->input->post('mbnopol',TRUE),
				'mbket' => $this->input->post('mbket',TRUE),
	    );

        if ($this->input->post("btn")=="Simpan") {
            $this->mobil_model->insert($data);
            $this->Log_model->log("CREATE Mobil No. ".$this->input->post('mbkd',TRUE)." ");
            echo "simpan";
        } else {
            $this->mobil_model->update($this->input->post('mbkd', TRUE), $data);
            $this->Log_model->log("EDIT Mobil No. ".$this->input->post('mbkd',TRUE)." ");
            echo "edit";
        }

        }

        public function update() 
        {
            $id = $this->input->post("mbkd");
            $row = $this->mobil_model->get_by_id($id);

            $data = array(
                'button' => 'Update',
                'action' => 'update_action',
				'mbkd' => set_value('mbkd', $row->mbkd),
				'mbnm' => set_value('mbnm', $row->mbnm),
				'mbnopol' => set_value('mbnopol', $row->mbnopol),
				'mbket' => set_value('mbket', $row->mbket),
	    );
            $this->load->view('mobil/mobil_form', $data);
            }

            public function update_action() 
            {
                $data = array(
				'mbnm' => $this->input->post('mbnm',TRUE),
				'mbnopol' => $this->input->post('mbnopol',TRUE),
				'mbket' => $this->input->post('mbket',TRUE),
	    );

                $this->mobil_model->update($this->input->post('mbkd', TRUE), $data);
                $this->Log_model->log("EDIT Mobil No. ".$this->input->post('mbkd',TRUE)." ");
                echo "edit";
            }

            public function delete() 
            {
                $id = $this->input->post("mbkd");
                $row = $this->mobil_model->get_by_id($id);
                if (count($row)>0) {
                    $this->mobil_model->delete($id);
                    echo "OK";
                } else {
                    echo "notfound";
                }
            }

}


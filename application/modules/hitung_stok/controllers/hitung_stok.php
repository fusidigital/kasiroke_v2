<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class hitung_stok extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('hitung_stok_model','Log_model'));
        cek_session();
    }

    function index()
    {
        if(cek_akses('lhu')!='1'){ redirect('home','refresh'); };
         $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'hitung_stok/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => NULL,
            'total_rows'    => NULL,
        );
        $this->load->view('template');
        $this->load->view('hitung_stok/hitung_stok', $data);
        $this->load->view('footer');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 500;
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
        //total rows count
        $totalRec = 500;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } 
        $data = $this->hitung_stok_model->get_limit_data($this->perPage, $start, $q, $param);
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'hitung_stok/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $data,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('hitung_stok/ajax_hitung', $data, FALSE);
    }

}


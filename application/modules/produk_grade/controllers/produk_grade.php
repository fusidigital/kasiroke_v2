<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Produk_grade extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_grade_model');

        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        if(cek_akses('grdp')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'produk_grade/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('produk_grade/_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        if(!$page){
            $start = $pg;
        }else{
            $start = $page;
        }
       $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        for ($i=0; $i < count($field); $i++) {
            $param[$field[$i]] = $value[$i];
        }
        //total rows count
        $totalRec = $this->Produk_grade_model->count_allstok_store($q,$param);
        $stok = $this->Produk_grade_model->limit_allstok_store($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'produk_grade/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $stok,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('produk_grade/list_ajax', $data, FALSE);
    }

}


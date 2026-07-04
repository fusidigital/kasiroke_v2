<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stok_gvt extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Stok_gvt_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        if(cek_akses('iss')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'stok_gvt/search';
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
        $this->load->view('stok_gvt/stok_list', $data);
        $this->load->view('footer');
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2], $field[3] => $value[3]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }

        
        //total rows count
        $totalRec = $this->Stok_gvt_model->count_allstok_store($q,$param);
        $stok = $this->Stok_gvt_model->limit_allstok_store($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'stok_gvt/search';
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
        $this->load->view('stok_gvt/stok_list_ajax', $data, FALSE);
    }
    public function action_perbaikan() 
    {
        $pdano = $this->input->post("pdano");
        $pdseri = $this->input->post("pdseri");
        $jmlgvt = $this->input->post("jmlgvt");
        $jmlso = $this->input->post("jmlso");

        $cek = $this->db->query("UPDATE trstok set QtyUpdate='".$jmlso."' where PdANo='".$pdano."' and PdSeri='".$pdseri."' and GdANo='GVT'");

        if ($cek) {
            $this->Log_model->log("PERBAIKAN STOK GVT BARCODE ".$pdano." GVT ".$jmlgvt." JUMLAH SO ".$jmlso."");
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


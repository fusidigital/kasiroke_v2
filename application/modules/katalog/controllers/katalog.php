<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Katalog extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Katalog_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        if(cek_akses('mp')!='1'){ redirect('home','refresh'); };
        //get the posts data
        $data = array(
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'data_ktg'  => $this->Katalog_model->get_kategori(),
            'data_merk'  => $this->Katalog_model->get_merk(),
        );
        $this->load->view('template');
        $this->load->view('katalog/katalog_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search()
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 60;
        $page = $this->input->post('page');

        if(!$page){
            $start = 0;
        }else{
            $start = $page;
        }
        $q = $this->input->post('keyword');
        $param = $_POST;

        //total rows count
        $totalRec = $this->Katalog_model->count_allstok($q,$param);
        $stok = $this->Katalog_model->limit_allstok($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['num_links']   = 3;
        $config['link_func']   = 'search_result';
        $config['base_url']    = base_url().'katalog/search';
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
            'data_ktg'  => $this->Katalog_model->get_kategori(),
            'data_merk'  => $this->Katalog_model->get_merk(),
        );

        //load the view
        $result['html'] = $this->load->view('katalog/katalog_list_ajax_new', $data, TRUE);
        $result['total_result'] = $totalRec;
        echo json_encode($result);
    }

    function export_pdf($test)
    {
        $pdano = $this->input->get("expd");
        $ids = join("','",$pdano);

        $q = $this->db->query("SELECT c.*,a.PdANo, a.PdNm, b.MrANo, b.MrNm, d.PdHrgJKNet, d.PdHrgPL, e.PdNmAlias, e.PdDeskripsi, f.spnm, f.spano, g.jnsnm, h.ktgnm FROM msprod a
            LEFT JOIN msmerk b ON a.MrANo=b.MrANo
            LEFT JOIN msfoto_kat c ON c.PdANo=a.PdANo
            LEFT JOIN mspdhrg d ON d.PdANo=a.PdANo
            LEFT JOIN msproddet e ON e.PdANo=a.PdANo
            LEFT JOIN mssupp f ON a.SPAno=f.SPAno
            LEFT JOIN msjnsprod g ON g.jnsano=a.jnsano
            LEFT JOIN msktgprod h ON h.ktgano=g.ktgano
            WHERE a.pdano IN ('$ids')
            GROUP BY a.pdano");   

        $data['data'] = $q->result();
        if ($test=="test") {
            $this->load->view('katalog/katalog_export',$data);
        } else {
            $html = $this->load->view('katalog/katalog_export',$data,TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load('"en-GB-x","A4","","",0,0,0,0,0,0');

            // $pdf->SetJS('alert("test");');
            $pdf->WriteHTML($html);
            $pdf->Output();
        }
    }

}


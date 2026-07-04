<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ebudget extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Ebudget_model');
        $this->load->model('Log_model');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('ebg')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'ebudget/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('ebudget/trbudget_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Ebudget_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Ebudget_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'ebudget/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $po,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('ebudget/trbudget_list_ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post('bgano');
        $row = $this->Ebudget_model->get_by_id($id);
        $data = array(
            'button' => 'Read',
            'bgano' => isset($row->bgano) ? $row->bgano : "",
            'bgtgl' => isset($row->bgtgl) ? tgl($row->bgtgl) : "",
            'bgket' => isset($row->bgket) ? $row->bgket : "",
            'bgperiode' => isset($row->bgperiode) ? $row->bgperiode : "",
            'bglsusr' => isset($row->bglsusr) ? $row->bglsusr : "",
            'bglsupd' => isset($row->bglsupd) ? ($row->bglsupd) : "",
            'bgtotal' => isset($row->bgtotal) ? ($row->bgtotal) : "",
            'bgused' => isset($row->bgused) ? ($row->bgused) : "",
            'data_acp' => $this->Ebudget_model->get_produk($id),
            'user' => $row->bglsusr,
            'tgl' => $row->bglsupd,
        );
        $this->load->view('ebudget/trbudget_read', $data);
    }

    public function update() 
    {
        $id = $this->input->post('bgano');
        $row = $this->Ebudget_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => site_url('budget/create_action'),
            'bgano' => $row->bgano,
            'bgtgl' => tgl($row->bgtgl),
            'bgket' => $row->bgket,
            'bgperiode' => $row->bgperiode,
            'bglsusr' => isset($row->bglsusr) ? $row->bglsusr : "",
            'bglsupd' => isset($row->bglsupd) ? ($row->bglsupd) : "",
            'bgtotal' => isset($row->bgtotal) ? ($row->bgtotal) : "",
            'bgused' => isset($row->bgused) ? ($row->bgused) : "",
            'data_acp' => $this->Ebudget_model->get_produk($id),
            'user' => $row->bglsusr,
            'tgl' => $row->bglsupd,
        );
        $this->load->view('ebudget/trbudget_form', $data);
    }

    public function create() 
    {
        $q = $this->db->query("SELECT *, 0 dbgvalue FROM msaccper a 
            INNER JOIN msaccgrp b ON b.AcGKd=LEFT(a.AcPKd,2) 
            INNER JOIN msaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) WHERE b.AcGNL='L' ORDER BY a.AcPKd ASC")->result();
        $user = $this->session->userdata("user_id");
        $data = array(
            'button' => 'Create',
            'action' => site_url('budget/create_action'),
            'bgano' => null,
            'bgtgl' => date('d/m/Y'),
            'bgket' => NULL,
            'bgperiode' => date('Y'),
            'bglsusr' => NULL,
            'bglsupd' => date("ymdHi"),
            'bgtotal' => null,
            'bgused' => null,
            'user' => $user,
            'tgl' => null,
            'data_acp' => $q,
        );
        $this->load->view('ebudget/trbudget_form', $data);
    }
    public function create_action() 
    {
        $action = $this->input->post('btn');
        $tgl = substr(tgl_convert($this->input->post('bgtgl')),2,4);
        $bgano = $this->input->post('bgano');
        $user = $this->session->userdata("user_id");
        $ip = $this->input->ip_address();
        $ket = "i";
        if ($bgano=="" || $bgano==null) {
            $bgano = $this->Ebudget_model->nourut("BG",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }
        if ($bgano!="") {
            $this->db->query("DELETE FROM detbudget WHERE bgano='$bgano'");
        }
        $budget = $this->input->post("budget");
        $acpkd = $this->input->post("acpkd");
        for ($i=0; $i < count($budget); $i++) { 
            $data = array(
                'bgano' => $bgano, 
                'acpkd' => $acpkd[$i], 
                'dbgvalue' => convert_rupiah($budget[$i]), 
                'dbgused' => 0,
            );
            $this->db->insert('detbudget',$data);
        }
        $tr = array(
            'bgano' => $bgano,
            'bgtgl' => tgl_convert($this->input->post('bgtgl')),
            'bgket' => $this->input->post('bgket'),
            'bgperiode' => $this->input->post('bgperiode'),
            'bglsupd' => date("ymdHi"),
            'bglsusr' => $user,
        );
        if ($ket=="i") {
            $this->Ebudget_model->insert($tr);
            $this->Log_model->log("CREATE BUDGET ".$bgano." PERIODE: ".$this->input->post('bgperiode'));
            echo "simpan|".$bgano;
        } elseif ($ket=="u") {
            $this->Ebudget_model->update($bgano, $tr);
            $this->Log_model->log("EDIT BUDGET ".$bgano." PERIODE: ".$this->input->post('bgperiode'));
            echo "edit|".$bgano;
        }
    }

    public function delete() 
    {
        if ($_POST) {
            $id = $this->input->post("hapus");
            $row = $this->Ebudget_model->get_by_id($id);
            if (count($row)>0) {
                $this->Ebudget_model->delete($id);
                $this->Log_model->log("HAPUS MUTASI ".$id." DARI GUDANG ".$row->GdKd1." KE ".$row->GdKd2);
                echo "OK";
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }

    function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
    {
        if ($id!=NULL) {
            if ($ket=='pdf') {
                $this->Ebudget_model->update_print(str_replace("_","/",$id));
                $data = array(
                    'data' => $this->Ebudget_model->get_by_id(str_replace("_","/",$id)),
                    'pd'  => $this->Ebudget_model->get_produk(str_replace("_","/",$id)),
                    'ket'    => $ket
                );
                $html = $this->load->view('ebudget/trbudget_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();

            } else {
                $data = array(
                    'data' => $this->Ebudget_model->get_by_id(str_replace("_","/",$id)),
                    'pd'  => $this->Ebudget_model->get_produk(str_replace("_","/",$id)),
                    'ket'    => $ket
                );
                $this->load->view('ebudget/trbudget_pdf', $data);
            }
        } else {
            redirect(site_url('ebudget'));
        }
    }
    
}


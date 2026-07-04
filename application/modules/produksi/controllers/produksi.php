<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Produksi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('antriansq_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index() {
        $produk = $this->db->limit(100)->get("msprod")->result();

        $data = array(
            'produk'       => $produk,
        );
        $data['bahan_baku'] = $this->db->get('bahan_baku')->result();
        $this->load->view('template');
        $this->load->view('produksi/home', $data);
        $this->load->view('footer');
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
            $totalRec = $this->antriansq_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->antriansq_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'antriansq/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'antriansq_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('produksi/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("SOANo");
        $row = $this->antriansq_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'SOANo' => isset($row->SOANo) ? $row->SOANo : "",
            'DSOSeq' => isset($row->DSOSeq) ? $row->DSOSeq : "",
            'PdANo' => isset($row->PdANo) ? $row->PdANo : "",
            'PdSeri' => isset($row->PdSeri) ? $row->PdSeri : "",
            'DSOPs1' => isset($row->DSOPs1) ? $row->DSOPs1 : "",
            'DSOPs2' => isset($row->DSOPs2) ? $row->DSOPs2 : "",
            'DSOPs3' => isset($row->DSOPs3) ? $row->DSOPs3 : "",
            'DSORp' => isset($row->DSORp) ? $row->DSORp : "",
            'DSOHrgSatNet' => isset($row->DSOHrgSatNet) ? $row->DSOHrgSatNet : "",
            'DSOHjkMin' => isset($row->DSOHjkMin) ? $row->DSOHjkMin : "",
            'DSOQty' => isset($row->DSOQty) ? $row->DSOQty : "",
            'DSOQtyKrm' => isset($row->DSOQtyKrm) ? $row->DSOQtyKrm : "",
            'DSOQtyRJ' => isset($row->DSOQtyRJ) ? $row->DSOQtyRJ : "",
            'DSOHPP' => isset($row->DSOHPP) ? $row->DSOHPP : "",
            'DSOstBL' => isset($row->DSOstBL) ? $row->DSOstBL : "",
            'DSOstPromo' => isset($row->DSOstPromo) ? $row->DSOstPromo : "",
            'DSOSales' => isset($row->DSOSales) ? $row->DSOSales : "",
            'DSOGdg' => isset($row->DSOGdg) ? $row->DSOGdg : "",
        );
        $this->load->view('produksi/read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'SOANo'    => $this->antriansq_model->nourut(),
            'PdANo' => set_value('PdANo'),
            'PdSeri' => set_value('PdSeri'),
            'DSOPs1' => set_value('DSOPs1'),
            'DSOPs2' => set_value('DSOPs2'),
            'DSOPs3' => set_value('DSOPs3'),
            'DSORp' => set_value('DSORp'),
            'DSOHrgSatNet' => set_value('DSOHrgSatNet'),
            'DSOHjkMin' => set_value('DSOHjkMin'),
            'DSOQty' => set_value('DSOQty'),
            'DSOQtyKrm' => set_value('DSOQtyKrm'),
            'DSOQtyRJ' => set_value('DSOQtyRJ'),
            'DSOHPP' => set_value('DSOHPP'),
            'DSOstBL' => set_value('DSOstBL'),
            'DSOstPromo' => set_value('DSOstPromo'),
            'DSOSales' => set_value('DSOSales'),
            'DSOGdg' => set_value('DSOGdg'),
        );

        $this->load->view('produksi/form', $data);
    }

    public function create_action() {

        $data = array(
            "SOANo" => $this->input->post("SOANo"),
            'PdANo' => $this->input->post('PdANo',TRUE),
            'PdSeri' => $this->input->post('PdSeri',TRUE),
            'DSOPs1' => $this->input->post('DSOPs1',TRUE),
            'DSOPs2' => $this->input->post('DSOPs2',TRUE),
            'DSOPs3' => $this->input->post('DSOPs3',TRUE),
            'DSORp' => $this->input->post('DSORp',TRUE),
            'DSOHrgSatNet' => $this->input->post('DSOHrgSatNet',TRUE),
            'DSOHjkMin' => $this->input->post('DSOHjkMin',TRUE),
            'DSOQty' => $this->input->post('DSOQty',TRUE),
            'DSOQtyKrm' => $this->input->post('DSOQtyKrm',TRUE),
            'DSOQtyRJ' => $this->input->post('DSOQtyRJ',TRUE),
            'DSOHPP' => $this->input->post('DSOHPP',TRUE),
            'DSOstBL' => $this->input->post('DSOstBL',TRUE),
            'DSOstPromo' => $this->input->post('DSOstPromo',TRUE),
            'DSOSales' => $this->input->post('DSOSales',TRUE),
            'DSOGdg' => $this->input->post('DSOGdg',TRUE),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->antriansq_model->insert($data);
            $this->Log_model->log("CREATE Antriansq No. ".$this->input->post('SOANo',TRUE)." ");
            echo "simpan";
        } else {
            $this->antriansq_model->update($this->input->post('SOANo', TRUE), $data);
            $this->Log_model->log("EDIT Antriansq No. ".$this->input->post('SOANo',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("SOANo");
        $row = $this->antriansq_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'SOANo' => set_value('SOANo', $row->SOANo),
            'DSOSeq' => set_value('DSOSeq', $row->DSOSeq),
            'PdANo' => set_value('PdANo', $row->PdANo),
            'PdSeri' => set_value('PdSeri', $row->PdSeri),
            'DSOPs1' => set_value('DSOPs1', $row->DSOPs1),
            'DSOPs2' => set_value('DSOPs2', $row->DSOPs2),
            'DSOPs3' => set_value('DSOPs3', $row->DSOPs3),
            'DSORp' => set_value('DSORp', $row->DSORp),
            'DSOHrgSatNet' => set_value('DSOHrgSatNet', $row->DSOHrgSatNet),
            'DSOHjkMin' => set_value('DSOHjkMin', $row->DSOHjkMin),
            'DSOQty' => set_value('DSOQty', $row->DSOQty),
            'DSOQtyKrm' => set_value('DSOQtyKrm', $row->DSOQtyKrm),
            'DSOQtyRJ' => set_value('DSOQtyRJ', $row->DSOQtyRJ),
            'DSOHPP' => set_value('DSOHPP', $row->DSOHPP),
            'DSOstBL' => set_value('DSOstBL', $row->DSOstBL),
            'DSOstPromo' => set_value('DSOstPromo', $row->DSOstPromo),
            'DSOSales' => set_value('DSOSales', $row->DSOSales),
            'DSOGdg' => set_value('DSOGdg', $row->DSOGdg),
        );
        $this->load->view('produksi/form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'PdANo' => $this->input->post('PdANo',TRUE),
            'PdSeri' => $this->input->post('PdSeri',TRUE),
            'DSOPs1' => $this->input->post('DSOPs1',TRUE),
            'DSOPs2' => $this->input->post('DSOPs2',TRUE),
            'DSOPs3' => $this->input->post('DSOPs3',TRUE),
            'DSORp' => $this->input->post('DSORp',TRUE),
            'DSOHrgSatNet' => $this->input->post('DSOHrgSatNet',TRUE),
            'DSOHjkMin' => $this->input->post('DSOHjkMin',TRUE),
            'DSOQty' => $this->input->post('DSOQty',TRUE),
            'DSOQtyKrm' => $this->input->post('DSOQtyKrm',TRUE),
            'DSOQtyRJ' => $this->input->post('DSOQtyRJ',TRUE),
            'DSOHPP' => $this->input->post('DSOHPP',TRUE),
            'DSOstBL' => $this->input->post('DSOstBL',TRUE),
            'DSOstPromo' => $this->input->post('DSOstPromo',TRUE),
            'DSOSales' => $this->input->post('DSOSales',TRUE),
            'DSOGdg' => $this->input->post('DSOGdg',TRUE),
        );

        $this->antriansq_model->update($this->input->post('SOANo', TRUE), $data);
        $this->Log_model->log("EDIT Antriansq No. ".$this->input->post('SOANo',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("SOANo");
        $row = $this->antriansq_model->get_by_id($id);
        if (count($row)>0) {
            $this->antriansq_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

}


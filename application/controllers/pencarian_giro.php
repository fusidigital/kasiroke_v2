<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pencarian_giro extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Pencarian_giro_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'pencarian_giro/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'pencarian_giro/?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'pencarian_giro/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'pencarian_giro/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['total_rows'] = $this->Pencarian_giro_model->total_rows($q);
        $pencarian_giro = $this->Pencarian_giro_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'pencarian_giro_data' => $pencarian_giro,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('pencarian_giro/trgiro_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function read($id) 
    {
        $row = $this->Pencarian_giro_model->get_by_id($id);
        if ($row) {
            $data = array(
		'GiNo' => $row->GiNo,
		'GiJns' => $row->GiJns,
		'GiNmBank' => $row->GiNmBank,
		'BnANo' => $row->BnANo,
		'GiTglTrans' => $row->GiTglTrans,
		'GiTglTmpo' => $row->GiTglTmpo,
		'GiTglCair' => $row->GiTglCair,
		'GiKet' => $row->GiKet,
		'GiRp' => $row->GiRp,
		'GiUsed' => $row->GiUsed,
		'GiCekInt' => $row->GiCekInt,
		'GiLock' => $row->GiLock,
		'GiLsUpd' => $row->GiLsUpd,
		'GiLsUsr' => $row->GiLsUsr,
		'GiPrint' => $row->GiPrint,
	    );
            
        $this->load->view('template');
        $this->load->view('pencarian_giro/trgiro_read', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('pencarian_giro'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('pencarian_giro/create_action'),
	    'GiNo' => set_value('GiNo'),
	    'GiJns' => set_value('GiJns'),
	    'GiNmBank' => set_value('GiNmBank'),
	    'BnANo' => set_value('BnANo'),
	    'GiTglTrans' => set_value('GiTglTrans'),
	    'GiTglTmpo' => set_value('GiTglTmpo'),
	    'GiTglCair' => set_value('GiTglCair'),
	    'GiKet' => set_value('GiKet'),
	    'GiRp' => set_value('GiRp'),
	    'GiUsed' => set_value('GiUsed'),
	    'GiCekInt' => set_value('GiCekInt'),
	    'GiLock' => set_value('GiLock'),
	    'GiLsUpd' => set_value('GiLsUpd'),
	    'GiLsUsr' => set_value('GiLsUsr'),
	    'GiPrint' => set_value('GiPrint'),
	);

        $this->load->view('template');
        $this->load->view('pencarian_giro/trgiro_form', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'GiJns' => $this->input->post('GiJns',TRUE),
		'GiNmBank' => $this->input->post('GiNmBank',TRUE),
		'BnANo' => $this->input->post('BnANo',TRUE),
		'GiTglTrans' => $this->input->post('GiTglTrans',TRUE),
		'GiTglTmpo' => $this->input->post('GiTglTmpo',TRUE),
		'GiTglCair' => $this->input->post('GiTglCair',TRUE),
		'GiKet' => $this->input->post('GiKet',TRUE),
		'GiRp' => $this->input->post('GiRp',TRUE),
		'GiUsed' => $this->input->post('GiUsed',TRUE),
		'GiCekInt' => $this->input->post('GiCekInt',TRUE),
		'GiLock' => $this->input->post('GiLock',TRUE),
		'GiLsUpd' => $this->input->post('GiLsUpd',TRUE),
		'GiLsUsr' => $this->input->post('GiLsUsr',TRUE),
		'GiPrint' => $this->input->post('GiPrint',TRUE),
	    );

            $this->Pencarian_giro_model->insert($data);
            $this->session->set_userdata('message', 'Create Record Success');
            redirect(site_url('pencarian_giro'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Pencarian_giro_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('pencarian_giro/update_action'),
		'GiNo' => set_value('GiNo', $row->GiNo),
		'GiJns' => set_value('GiJns', $row->GiJns),
		'GiNmBank' => set_value('GiNmBank', $row->GiNmBank),
		'BnANo' => set_value('BnANo', $row->BnANo),
		'GiTglTrans' => set_value('GiTglTrans', $row->GiTglTrans),
		'GiTglTmpo' => set_value('GiTglTmpo', $row->GiTglTmpo),
		'GiTglCair' => set_value('GiTglCair', $row->GiTglCair),
		'GiKet' => set_value('GiKet', $row->GiKet),
		'GiRp' => set_value('GiRp', $row->GiRp),
		'GiUsed' => set_value('GiUsed', $row->GiUsed),
		'GiCekInt' => set_value('GiCekInt', $row->GiCekInt),
		'GiLock' => set_value('GiLock', $row->GiLock),
		'GiLsUpd' => set_value('GiLsUpd', $row->GiLsUpd),
		'GiLsUsr' => set_value('GiLsUsr', $row->GiLsUsr),
		'GiPrint' => set_value('GiPrint', $row->GiPrint),
	    );
            
        $this->load->view('template');
        $this->load->view('pencarian_giro/trgiro_form', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('pencarian_giro'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('GiNo', TRUE));
        } else {
            $data = array(
		'GiJns' => $this->input->post('GiJns',TRUE),
		'GiNmBank' => $this->input->post('GiNmBank',TRUE),
		'BnANo' => $this->input->post('BnANo',TRUE),
		'GiTglTrans' => $this->input->post('GiTglTrans',TRUE),
		'GiTglTmpo' => $this->input->post('GiTglTmpo',TRUE),
		'GiTglCair' => $this->input->post('GiTglCair',TRUE),
		'GiKet' => $this->input->post('GiKet',TRUE),
		'GiRp' => $this->input->post('GiRp',TRUE),
		'GiUsed' => $this->input->post('GiUsed',TRUE),
		'GiCekInt' => $this->input->post('GiCekInt',TRUE),
		'GiLock' => $this->input->post('GiLock',TRUE),
		'GiLsUpd' => $this->input->post('GiLsUpd',TRUE),
		'GiLsUsr' => $this->input->post('GiLsUsr',TRUE),
		'GiPrint' => $this->input->post('GiPrint',TRUE),
	    );

            $this->Pencarian_giro_model->update($this->input->post('GiNo', TRUE), $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('pencarian_giro'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Pencarian_giro_model->get_by_id($id);

        if ($row) {
            $this->Pencarian_giro_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('pencarian_giro'));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('pencarian_giro'));
        }
    }

    public function _rules() 
    {

	$this->form_validation->set_rules('GiNo', 'GiNo', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

// cari giro
    public function cari_bank(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msbank
            where BnANo like '%".$keyword."%' or BnNm like '%".$keyword."%'order by BnNm limit 10");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->BnANo.'-'.$row->BnNm,
                'id' =>$row->BnANo,
                'nama' =>$row->BnNm,
                );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Bank tidak ditemukan",
                'id' =>"",
                'nama' => "",
                );
            echo json_encode($arr);
        }
    }

}


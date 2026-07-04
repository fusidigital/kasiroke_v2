<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lap_bank extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Lap_bank_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'lap_bank/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'lap_bank/?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'lap_bank/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'lap_bank/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['total_rows'] = $this->Lap_bank_model->total_rows($q);
        $lap_bank = $this->Lap_bank_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'lap_bank_data' => $lap_bank,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('lap_bank/msbank_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function read($id) 
    {
        $row = $this->Lap_bank_model->get_by_id($id);
        if ($row) {
            $data = array(
		'BnANo' => $row->BnANo,
		'BnKd' => $row->BnKd,
		'BnNm' => $row->BnNm,
		'BnRek' => $row->BnRek,
		'AcPKd' => $row->AcPKd,
		'BnKet' => $row->BnKet,
		'BnLock' => $row->BnLock,
		'BnLsUpd' => $row->BnLsUpd,
		'BnLsUsr' => $row->BnLsUsr,
	    );
            
        $this->load->view('template');
        $this->load->view('lap_bank/', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('lap_bank'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('lap_bank/create_action'),
	    'BnANo' => set_value('BnANo'),
	    'BnKd' => set_value('BnKd'),
	    'BnNm' => set_value('BnNm'),
	    'BnRek' => set_value('BnRek'),
	    'AcPKd' => set_value('AcPKd'),
	    'BnKet' => set_value('BnKet'),
	    'BnLock' => set_value('BnLock'),
	    'BnLsUpd' => set_value('BnLsUpd'),
	    'BnLsUsr' => set_value('BnLsUsr'),
	);

        $this->load->view('template');
        $this->load->view('lap_bank/', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'BnKd' => $this->input->post('BnKd',TRUE),
		'BnNm' => $this->input->post('BnNm',TRUE),
		'BnRek' => $this->input->post('BnRek',TRUE),
		'AcPKd' => $this->input->post('AcPKd',TRUE),
		'BnKet' => $this->input->post('BnKet',TRUE),
		'BnLock' => $this->input->post('BnLock',TRUE),
		'BnLsUpd' => $this->input->post('BnLsUpd',TRUE),
		'BnLsUsr' => $this->input->post('BnLsUsr',TRUE),
	    );

            $this->Lap_bank_model->insert($data);
            $this->session->set_userdata('message', 'Create Record Success');
            redirect(site_url('lap_bank'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Lap_bank_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('lap_bank/update_action'),
		'BnANo' => set_value('BnANo', $row->BnANo),
		'BnKd' => set_value('BnKd', $row->BnKd),
		'BnNm' => set_value('BnNm', $row->BnNm),
		'BnRek' => set_value('BnRek', $row->BnRek),
		'AcPKd' => set_value('AcPKd', $row->AcPKd),
		'BnKet' => set_value('BnKet', $row->BnKet),
		'BnLock' => set_value('BnLock', $row->BnLock),
		'BnLsUpd' => set_value('BnLsUpd', $row->BnLsUpd),
		'BnLsUsr' => set_value('BnLsUsr', $row->BnLsUsr),
	    );
            
        $this->load->view('template');
        $this->load->view('lap_bank/', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('lap_bank'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('BnANo', TRUE));
        } else {
            $data = array(
		'BnKd' => $this->input->post('BnKd',TRUE),
		'BnNm' => $this->input->post('BnNm',TRUE),
		'BnRek' => $this->input->post('BnRek',TRUE),
		'AcPKd' => $this->input->post('AcPKd',TRUE),
		'BnKet' => $this->input->post('BnKet',TRUE),
		'BnLock' => $this->input->post('BnLock',TRUE),
		'BnLsUpd' => $this->input->post('BnLsUpd',TRUE),
		'BnLsUsr' => $this->input->post('BnLsUsr',TRUE),
	    );

            $this->Lap_bank_model->update($this->input->post('BnANo', TRUE), $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('lap_bank'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Lap_bank_model->get_by_id($id);

        if ($row) {
            $this->Lap_bank_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('lap_bank'));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('lap_bank'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('BnKd', 'bnkd', 'trim|required');
	$this->form_validation->set_rules('BnNm', 'bnnm', 'trim|required');
	$this->form_validation->set_rules('BnRek', 'bnrek', 'trim|required');
	$this->form_validation->set_rules('AcPKd', 'acpkd', 'trim|required');
	$this->form_validation->set_rules('BnKet', 'bnket', 'trim|required');
	$this->form_validation->set_rules('BnLock', 'bnlock', 'trim|required');
	$this->form_validation->set_rules('BnLsUpd', 'bnlsupd', 'trim|required');
	$this->form_validation->set_rules('BnLsUsr', 'bnlsusr', 'trim|required');

	$this->form_validation->set_rules('BnANo', 'BnANo', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}


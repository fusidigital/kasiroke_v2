<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mssupp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Suplier_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'mssupp/index?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'mssupp/index?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'mssupp/index/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'mssupp/index/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['total_rows'] = $this->Suplier_model->total_rows($q);
        $mssupp = $this->Suplier_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'mssupp_data' => $mssupp,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('mssupp/mssupp_list', $data);
        $this->load->view('footer');
    }

    public function read($id) 
    {
        $row = $this->Suplier_model->get_by_id($id);
        if ($row) {
            $data = array(
		'SpANo' => $row->SpANo,
		'SpNm' => $row->SpNm,
		'SpAlmt' => $row->SpAlmt,
		'SpKota' => $row->SpKota,
		'SpTelp' => $row->SpTelp,
		'SpFax' => $row->SpFax,
		'SpCP' => $row->SpCP,
		'SpEmail' => $row->SpEmail,
		'SpBank' => $row->SpBank,
		'SpKet' => $row->SpKet,
		'SpNPWP' => $row->SpNPWP,
		'SpLock' => $row->SpLock,
		'SpLsUpd' => $row->SpLsUpd,
		'SpLsUsr' => $row->SpLsUsr,
		'SpKonsy' => $row->SpKonsy,
		'SpPKP' => $row->SpPKP,
		'SpTOP' => $row->SpTOP,
		'SpCabang' => $row->SpCabang,
	    );
            
        $this->load->view('template');
        $this->load->view('mssupp/mssupp_read', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('mssupp'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('mssupp/create_action'),
	    'SpANo' => set_value('SpANo'),
	    'SpNm' => set_value('SpNm'),
	    'SpAlmt' => set_value('SpAlmt'),
	    'SpKota' => set_value('SpKota'),
	    'SpTelp' => set_value('SpTelp'),
	    'SpFax' => set_value('SpFax'),
	    'SpCP' => set_value('SpCP'),
	    'SpEmail' => set_value('SpEmail'),
	    'SpBank' => set_value('SpBank'),
	    'SpKet' => set_value('SpKet'),
	    'SpNPWP' => set_value('SpNPWP'),
	    'SpLock' => set_value('SpLock'),
	    'SpLsUpd' => set_value('SpLsUpd'),
	    'SpLsUsr' => set_value('SpLsUsr'),
	    'SpKonsy' => set_value('SpKonsy'),
	    'SpPKP' => set_value('SpPKP'),
	    'SpTOP' => set_value('SpTOP'),
	    'SpCabang' => set_value('SpCabang'),
	);

        $this->load->view('template');
        $this->load->view('mssupp/mssupp_form', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'SpNm' => $this->input->post('SpNm',TRUE),
		'SpAlmt' => $this->input->post('SpAlmt',TRUE),
		'SpKota' => $this->input->post('SpKota',TRUE),
		'SpTelp' => $this->input->post('SpTelp',TRUE),
		'SpFax' => $this->input->post('SpFax',TRUE),
		'SpCP' => $this->input->post('SpCP',TRUE),
		'SpEmail' => $this->input->post('SpEmail',TRUE),
		'SpBank' => $this->input->post('SpBank',TRUE),
		'SpKet' => $this->input->post('SpKet',TRUE),
		'SpNPWP' => $this->input->post('SpNPWP',TRUE),
		'SpLock' => $this->input->post('SpLock',TRUE),
		'SpLsUpd' => $this->input->post('SpLsUpd',TRUE),
		'SpLsUsr' => $this->input->post('SpLsUsr',TRUE),
		'SpKonsy' => $this->input->post('SpKonsy',TRUE),
		'SpPKP' => $this->input->post('SpPKP',TRUE),
		'SpTOP' => $this->input->post('SpTOP',TRUE),
		'SpCabang' => $this->input->post('SpCabang',TRUE),
	    );

            $this->Suplier_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success');
            redirect(site_url('mssupp'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Suplier_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('mssupp/update_action'),
		'SpANo' => set_value('SpANo', $row->SpANo),
		'SpNm' => set_value('SpNm', $row->SpNm),
		'SpAlmt' => set_value('SpAlmt', $row->SpAlmt),
		'SpKota' => set_value('SpKota', $row->SpKota),
		'SpTelp' => set_value('SpTelp', $row->SpTelp),
		'SpFax' => set_value('SpFax', $row->SpFax),
		'SpCP' => set_value('SpCP', $row->SpCP),
		'SpEmail' => set_value('SpEmail', $row->SpEmail),
		'SpBank' => set_value('SpBank', $row->SpBank),
		'SpKet' => set_value('SpKet', $row->SpKet),
		'SpNPWP' => set_value('SpNPWP', $row->SpNPWP),
		'SpLock' => set_value('SpLock', $row->SpLock),
		'SpLsUpd' => set_value('SpLsUpd', $row->SpLsUpd),
		'SpLsUsr' => set_value('SpLsUsr', $row->SpLsUsr),
		'SpKonsy' => set_value('SpKonsy', $row->SpKonsy),
		'SpPKP' => set_value('SpPKP', $row->SpPKP),
		'SpTOP' => set_value('SpTOP', $row->SpTOP),
		'SpCabang' => set_value('SpCabang', $row->SpCabang),
	    );
            
        $this->load->view('template');
        $this->load->view('mssupp/mssupp_form', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('mssupp'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('SpANo', TRUE));
        } else {
            $data = array(
		'SpNm' => $this->input->post('SpNm',TRUE),
		'SpAlmt' => $this->input->post('SpAlmt',TRUE),
		'SpKota' => $this->input->post('SpKota',TRUE),
		'SpTelp' => $this->input->post('SpTelp',TRUE),
		'SpFax' => $this->input->post('SpFax',TRUE),
		'SpCP' => $this->input->post('SpCP',TRUE),
		'SpEmail' => $this->input->post('SpEmail',TRUE),
		'SpBank' => $this->input->post('SpBank',TRUE),
		'SpKet' => $this->input->post('SpKet',TRUE),
		'SpNPWP' => $this->input->post('SpNPWP',TRUE),
		'SpLock' => $this->input->post('SpLock',TRUE),
		'SpLsUpd' => $this->input->post('SpLsUpd',TRUE),
		'SpLsUsr' => $this->input->post('SpLsUsr',TRUE),
		'SpKonsy' => $this->input->post('SpKonsy',TRUE),
		'SpPKP' => $this->input->post('SpPKP',TRUE),
		'SpTOP' => $this->input->post('SpTOP',TRUE),
		'SpCabang' => $this->input->post('SpCabang',TRUE),
	    );

            $this->Suplier_model->update($this->input->post('SpANo', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('mssupp'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Suplier_model->get_by_id($id);

        if ($row) {
            $this->Suplier_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('mssupp'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('mssupp'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('SpNm', 'spnm', 'trim|required');
	$this->form_validation->set_rules('SpAlmt', 'spalmt', 'trim|required');
	$this->form_validation->set_rules('SpKota', 'spkota', 'trim|required');
	$this->form_validation->set_rules('SpTelp', 'sptelp', 'trim|required');
	$this->form_validation->set_rules('SpFax', 'spfax', 'trim|required');
	$this->form_validation->set_rules('SpCP', 'spcp', 'trim|required');
	$this->form_validation->set_rules('SpEmail', 'spemail', 'trim|required');
	$this->form_validation->set_rules('SpBank', 'spbank', 'trim|required');
	$this->form_validation->set_rules('SpKet', 'spket', 'trim|required');
	$this->form_validation->set_rules('SpNPWP', 'spnpwp', 'trim|required');
	$this->form_validation->set_rules('SpLock', 'splock', 'trim|required');
	$this->form_validation->set_rules('SpLsUpd', 'splsupd', 'trim|required');
	$this->form_validation->set_rules('SpLsUsr', 'splsusr', 'trim|required');
	$this->form_validation->set_rules('SpKonsy', 'spkonsy', 'trim|required');
	$this->form_validation->set_rules('SpPKP', 'sppkp', 'trim|required');
	$this->form_validation->set_rules('SpTOP', 'sptop', 'trim|required');
	$this->form_validation->set_rules('SpCabang', 'spcabang', 'trim|required');

	$this->form_validation->set_rules('SpANo', 'SpANo', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}


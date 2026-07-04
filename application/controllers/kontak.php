<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Kontak extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Kontak_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if(cek_akses('ccc')!='1'){ redirect('home','refresh'); };
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'kontak/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'kontak/?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'kontak/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'kontak/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['total_rows'] = $this->Kontak_model->total_rows($q);
        $config['full_tag_close'] = '<li class="active"><a>Total Record : '.$config['total_rows'].'</a></li></ul>';
        $kontak = $this->Kontak_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'kontak_data' => $kontak,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('kontak/kontak_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function read($id) 
    {
        $row = $this->Kontak_model->get_by_id($id);
        if ($row) {
            $data = array(
		'id_kontak' => $row->id_kontak,
		'nama' => $row->nama,
		'email' => $row->email,
		'hp' => $row->hp,
		'alamat' => $row->alamat,
	    );
            
        $this->load->view('template');
        $this->load->view('kontak/kontak_read', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('kontak'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('kontak/create_action'),
	    'id_kontak' => set_value('id_kontak'),
	    'nama' => set_value('nama'),
	    'email' => set_value('email'),
	    'hp' => set_value('hp'),
	    'alamat' => set_value('alamat'),
	);

        $this->load->view('template');
        $this->load->view('kontak/kontak_form', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'nama' => $this->input->post('nama',TRUE),
		'email' => $this->input->post('email',TRUE),
		'hp' => $this->input->post('hp',TRUE),
		'alamat' => $this->input->post('alamat',TRUE),
	    );

            $this->Kontak_model->insert($data);
            $this->session->set_userdata('message', 'Create Record Success');
            redirect(site_url('kontak'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Kontak_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('kontak/update_action'),
		'id_kontak' => set_value('id_kontak', $row->id_kontak),
		'nama' => set_value('nama', $row->nama),
		'email' => set_value('email', $row->email),
		'hp' => set_value('hp', $row->hp),
		'alamat' => set_value('alamat', $row->alamat),
	    );
            
        $this->load->view('template');
        $this->load->view('kontak/kontak_form', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('kontak'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_kontak', TRUE));
        } else {
            $data = array(
		'nama' => $this->input->post('nama',TRUE),
		'email' => $this->input->post('email',TRUE),
		'hp' => $this->input->post('hp',TRUE),
		'alamat' => $this->input->post('alamat',TRUE),
	    );

            $this->Kontak_model->update($this->input->post('id_kontak', TRUE), $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('kontak'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Kontak_model->get_by_id($id);

        if ($row) {
            $this->Kontak_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('kontak'));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('kontak'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('nama', 'nama', 'trim|required');
	$this->form_validation->set_rules('email', 'email', 'trim|required');
	$this->form_validation->set_rules('hp', 'hp', 'trim|required');

	$this->form_validation->set_rules('id_kontak', 'id_kontak', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

}


<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Aksess extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Akses_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'akses/index?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'akses/index?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'akses/index/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'akses/index/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['total_rows'] = $this->Akses_model->total_rows($q);
        $akses = $this->Akses_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'akses_data' => $akses,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('akses/akses_list', $data);
        $this->load->view('footer');
    }

    public function read($id) 
    {
        $row = $this->Akses_model->get_by_id($id);
        if ($row) {
            $data = array(
              'id' => $row->id,
              'menu' => $row->menu,
              'user' => $row->user,
              'akses' => $row->akses,
          );
            
            $this->load->view('template');
            $this->load->view('akses/akses_read', $data);
            $this->load->view('footer');
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('akses'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('akses/create_action'),
            'id' => set_value('id'),
            'menu' => set_value('menu'),
            'user' => set_value('user'),
            'akses' => set_value('akses'),

            'dropdownuser' => $this->Akses_model->dropdownuser(),
            'dropdownmenu' => $this->Akses_model->dropdownmenu(),
            'submenu' => $this->Akses_model->submenu(),
        );

        $this->load->view('template');
        $this->load->view('akses/akses_form', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
              'menu' => $this->input->post('menu'),
              'user' => $this->input->post('user',TRUE),
              'akses' => $this->input->post('akses',TRUE),
          );

            $this->Akses_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success');
            redirect(site_url('akses'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Akses_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('akses/update_action'),
                'id' => set_value('id', $row->id),
                'menu' => set_value('menu', $row->menu),
                'user' => set_value('user', $row->user),
                'akses' => set_value('akses', $row->akses),
                'dropdownuser' => $this->Akses_model->dropdownuser(),
                'dropdownmenu' => $this->Akses_model->dropdownmenu(),
                'submenu' => $this->Akses_model->submenu(),
            );
            
            $this->load->view('template');
            $this->load->view('akses/akses_form', $data);
            $this->load->view('footer');

        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('akses'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id', TRUE));
        } else {
            $data = array(
              'menu'  => $this->input->post('menu',TRUE),
              'user'  => $this->input->post('user',TRUE),
              'akses' => $this->input->post('akses',TRUE),
          );

            $this->Akses_model->update($this->input->post('id', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('akses'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Akses_model->get_by_id($id);

        if ($row) {
            $this->Akses_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('akses'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('akses'));
        }
    }

    public function _rules() 
    {
     $this->form_validation->set_rules('menu', 'menu', 'trim|required');
     $this->form_validation->set_rules('user', 'user', 'trim|required');
     $this->form_validation->set_rules('akses', 'akses', 'trim|required');

     $this->form_validation->set_rules('id', 'id', 'trim');
     $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
 }

}


<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lap_byr_so extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Lap_byr_so_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'lap_byr_so/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'lap_byr_so/?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'lap_byr_so/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'lap_byr_so/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['total_rows'] = $this->Lap_byr_so_model->total_rows($q);
        $lap_byr_so = $this->Lap_byr_so_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'lap_byr_so_data' => $lap_byr_so,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('lap_byr_so/byrso_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function read($id) 
    {
        $row = $this->Lap_byr_so_model->get_by_id($id);
        if ($row) {
            $data = array(
		'BSOANo' => $row->BSOANo,
		'BSOTgl' => $row->BSOTgl,
		'TBANo' => $row->TBANo,
		'BSORefNo' => $row->BSORefNo,
		'BSOBank' => $row->BSOBank,
		'BSOKet' => $row->BSOKet,
		'BSORp' => $row->BSORp,
		'BSOKbl' => $row->BSOKbl,
		'BSOBiaya' => $row->BSOBiaya,
		'BSOLsUpd' => $row->BSOLsUpd,
		'BSOLsUsr' => $row->BSOLsUsr,
	    );
            
        $this->load->view('template');
        $this->load->view('lap_byr_so/', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('lap_byr_so'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('lap_byr_so/create_action'),
	    'BSOANo' => set_value('BSOANo'),
	    'BSOTgl' => set_value('BSOTgl'),
	    'TBANo' => set_value('TBANo'),
	    'BSORefNo' => set_value('BSORefNo'),
	    'BSOBank' => set_value('BSOBank'),
	    'BSOKet' => set_value('BSOKet'),
	    'BSORp' => set_value('BSORp'),
	    'BSOKbl' => set_value('BSOKbl'),
	    'BSOBiaya' => set_value('BSOBiaya'),
	    'BSOLsUpd' => set_value('BSOLsUpd'),
	    'BSOLsUsr' => set_value('BSOLsUsr'),
	);

        $this->load->view('template');
        $this->load->view('lap_byr_so/', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'BSOTgl' => $this->input->post('BSOTgl',TRUE),
		'TBANo' => $this->input->post('TBANo',TRUE),
		'BSORefNo' => $this->input->post('BSORefNo',TRUE),
		'BSOBank' => $this->input->post('BSOBank',TRUE),
		'BSOKet' => $this->input->post('BSOKet',TRUE),
		'BSORp' => $this->input->post('BSORp',TRUE),
		'BSOKbl' => $this->input->post('BSOKbl',TRUE),
		'BSOBiaya' => $this->input->post('BSOBiaya',TRUE),
		'BSOLsUpd' => $this->input->post('BSOLsUpd',TRUE),
		'BSOLsUsr' => $this->input->post('BSOLsUsr',TRUE),
	    );

            $this->Lap_byr_so_model->insert($data);
            $this->session->set_userdata('message', 'Create Record Success');
            redirect(site_url('lap_byr_so'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Lap_byr_so_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('lap_byr_so/update_action'),
		'BSOANo' => set_value('BSOANo', $row->BSOANo),
		'BSOTgl' => set_value('BSOTgl', $row->BSOTgl),
		'TBANo' => set_value('TBANo', $row->TBANo),
		'BSORefNo' => set_value('BSORefNo', $row->BSORefNo),
		'BSOBank' => set_value('BSOBank', $row->BSOBank),
		'BSOKet' => set_value('BSOKet', $row->BSOKet),
		'BSORp' => set_value('BSORp', $row->BSORp),
		'BSOKbl' => set_value('BSOKbl', $row->BSOKbl),
		'BSOBiaya' => set_value('BSOBiaya', $row->BSOBiaya),
		'BSOLsUpd' => set_value('BSOLsUpd', $row->BSOLsUpd),
		'BSOLsUsr' => set_value('BSOLsUsr', $row->BSOLsUsr),
	    );
            
        $this->load->view('template');
        $this->load->view('lap_byr_so/', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('lap_byr_so'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('BSOANo', TRUE));
        } else {
            $data = array(
		'BSOTgl' => $this->input->post('BSOTgl',TRUE),
		'TBANo' => $this->input->post('TBANo',TRUE),
		'BSORefNo' => $this->input->post('BSORefNo',TRUE),
		'BSOBank' => $this->input->post('BSOBank',TRUE),
		'BSOKet' => $this->input->post('BSOKet',TRUE),
		'BSORp' => $this->input->post('BSORp',TRUE),
		'BSOKbl' => $this->input->post('BSOKbl',TRUE),
		'BSOBiaya' => $this->input->post('BSOBiaya',TRUE),
		'BSOLsUpd' => $this->input->post('BSOLsUpd',TRUE),
		'BSOLsUsr' => $this->input->post('BSOLsUsr',TRUE),
	    );

            $this->Lap_byr_so_model->update($this->input->post('BSOANo', TRUE), $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('lap_byr_so'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Lap_byr_so_model->get_by_id($id);

        if ($row) {
            $this->Lap_byr_so_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('lap_byr_so'));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('lap_byr_so'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('BSOTgl', 'bsotgl', 'trim|required');
	$this->form_validation->set_rules('TBANo', 'tbano', 'trim|required');
	$this->form_validation->set_rules('BSORefNo', 'bsorefno', 'trim|required');
	$this->form_validation->set_rules('BSOBank', 'bsobank', 'trim|required');
	$this->form_validation->set_rules('BSOKet', 'bsoket', 'trim|required');
	$this->form_validation->set_rules('BSORp', 'bsorp', 'trim|required|numeric');
	$this->form_validation->set_rules('BSOKbl', 'bsokbl', 'trim|required|numeric');
	$this->form_validation->set_rules('BSOBiaya', 'bsobiaya', 'trim|required|numeric');
	$this->form_validation->set_rules('BSOLsUpd', 'bsolsupd', 'trim|required');
	$this->form_validation->set_rules('BSOLsUsr', 'bsolsusr', 'trim|required');

	$this->form_validation->set_rules('BSOANo', 'BSOANo', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel');
        $namaFile = "byrso.xls";
        $judul = "byrso";
        $tablehead = 0;
        $tablebody = 1;
        $nourut = 1;
        //penulisan template
        template("Pragma: public");
        template("Expires: 0");
        template("Cache-Control: must-revalidate, post-check=0,pre-check=0");
        template("Content-Type: application/force-download");
        template("Content-Type: application/octet-stream");
        template("Content-Type: application/download");
        template("Content-Disposition: attachment;filename=" . $namaFile . "");
        template("Content-Transfer-Encoding: binary ");

        xlsBOF();

        $kolomhead = 0;
        xlsWriteLabel($tablehead, $kolomhead++, "No");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOTgl");
	xlsWriteLabel($tablehead, $kolomhead++, "TBANo");
	xlsWriteLabel($tablehead, $kolomhead++, "BSORefNo");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOBank");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOKet");
	xlsWriteLabel($tablehead, $kolomhead++, "BSORp");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOKbl");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOBiaya");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOLsUpd");
	xlsWriteLabel($tablehead, $kolomhead++, "BSOLsUsr");

	foreach ($this->Lap_byr_so_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
	    xlsWriteLabel($tablebody, $kolombody++, $data->BSOTgl);
	    xlsWriteLabel($tablebody, $kolombody++, $data->TBANo);
	    xlsWriteLabel($tablebody, $kolombody++, $data->BSORefNo);
	    xlsWriteLabel($tablebody, $kolombody++, $data->BSOBank);
	    xlsWriteLabel($tablebody, $kolombody++, $data->BSOKet);
	    xlsWriteNumber($tablebody, $kolombody++, $data->BSORp);
	    xlsWriteNumber($tablebody, $kolombody++, $data->BSOKbl);
	    xlsWriteNumber($tablebody, $kolombody++, $data->BSOBiaya);
	    xlsWriteLabel($tablebody, $kolombody++, $data->BSOLsUpd);
	    xlsWriteLabel($tablebody, $kolombody++, $data->BSOLsUsr);

	    $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }

    function pdf()
    {
        $data = array(
            'byrso_data' => $this->Lap_byr_so_model->get_all(),
            'start' => 0
        );
        
        ini_set('memory_limit', '62M');
        $html = $this->load->view('lap_byr_so/byrso_pdf', $data, true);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output('byrso.pdf', 'D'); 
    }

}


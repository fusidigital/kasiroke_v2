<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lap_merk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Trdo_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'lap_merk/index?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'lap_merk/index?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'lap_merk/index/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'lap_merk/index/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['total_rows'] = $this->Trdo_model->total_rows($q);
        $lap_merk = $this->Trdo_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'lap_merk_data' => $lap_merk,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('lap_merk/trdo_list', $data);
        $this->load->view('footer');
    }

    public function read($id) 
    {
        $row = $this->Trdo_model->get_by_id($id);
        if ($row) {
            $data = array(
		'DOANo' => $row->DOANo,
		'DOTgl' => $row->DOTgl,
		'DOTglBK' => $row->DOTglBK,
		'DOKet' => $row->DOKet,
		'GdANo' => $row->GdANo,
		'DOCekInt' => $row->DOCekInt,
		'DOPrint' => $row->DOPrint,
		'DONmSopir' => $row->DONmSopir,
		'DOBookTgl' => $row->DOBookTgl,
		'DOLsUpd' => $row->DOLsUpd,
		'DOLsUsr' => $row->DOLsUsr,
	    );
            
        $this->load->view('template');
        $this->load->view('lap_merk/trdo_read', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('lap_merk'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('lap_merk/create_action'),
	    'DOANo' => set_value('DOANo'),
	    'DOTgl' => set_value('DOTgl'),
	    'DOTglBK' => set_value('DOTglBK'),
	    'DOKet' => set_value('DOKet'),
	    'GdANo' => set_value('GdANo'),
	    'DOCekInt' => set_value('DOCekInt'),
	    'DOPrint' => set_value('DOPrint'),
	    'DONmSopir' => set_value('DONmSopir'),
	    'DOBookTgl' => set_value('DOBookTgl'),
	    'DOLsUpd' => set_value('DOLsUpd'),
	    'DOLsUsr' => set_value('DOLsUsr'),
	);

        $this->load->view('template');
        $this->load->view('lap_merk/trdo_form', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'DOTgl' => $this->input->post('DOTgl',TRUE),
		'DOTglBK' => $this->input->post('DOTglBK',TRUE),
		'DOKet' => $this->input->post('DOKet',TRUE),
		'GdANo' => $this->input->post('GdANo',TRUE),
		'DOCekInt' => $this->input->post('DOCekInt',TRUE),
		'DOPrint' => $this->input->post('DOPrint',TRUE),
		'DONmSopir' => $this->input->post('DONmSopir',TRUE),
		'DOBookTgl' => $this->input->post('DOBookTgl',TRUE),
		'DOLsUpd' => $this->input->post('DOLsUpd',TRUE),
		'DOLsUsr' => $this->input->post('DOLsUsr',TRUE),
	    );

            $this->Trdo_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success');
            redirect(site_url('lap_merk'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Trdo_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('lap_merk/update_action'),
		'DOANo' => set_value('DOANo', $row->DOANo),
		'DOTgl' => set_value('DOTgl', $row->DOTgl),
		'DOTglBK' => set_value('DOTglBK', $row->DOTglBK),
		'DOKet' => set_value('DOKet', $row->DOKet),
		'GdANo' => set_value('GdANo', $row->GdANo),
		'DOCekInt' => set_value('DOCekInt', $row->DOCekInt),
		'DOPrint' => set_value('DOPrint', $row->DOPrint),
		'DONmSopir' => set_value('DONmSopir', $row->DONmSopir),
		'DOBookTgl' => set_value('DOBookTgl', $row->DOBookTgl),
		'DOLsUpd' => set_value('DOLsUpd', $row->DOLsUpd),
		'DOLsUsr' => set_value('DOLsUsr', $row->DOLsUsr),
	    );
            
        $this->load->view('template');
        $this->load->view('lap_merk/trdo_form', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('lap_merk'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('DOANo', TRUE));
        } else {
            $data = array(
		'DOTgl' => $this->input->post('DOTgl',TRUE),
		'DOTglBK' => $this->input->post('DOTglBK',TRUE),
		'DOKet' => $this->input->post('DOKet',TRUE),
		'GdANo' => $this->input->post('GdANo',TRUE),
		'DOCekInt' => $this->input->post('DOCekInt',TRUE),
		'DOPrint' => $this->input->post('DOPrint',TRUE),
		'DONmSopir' => $this->input->post('DONmSopir',TRUE),
		'DOBookTgl' => $this->input->post('DOBookTgl',TRUE),
		'DOLsUpd' => $this->input->post('DOLsUpd',TRUE),
		'DOLsUsr' => $this->input->post('DOLsUsr',TRUE),
	    );

            $this->Trdo_model->update($this->input->post('DOANo', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('lap_merk'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Trdo_model->get_by_id($id);

        if ($row) {
            $this->Trdo_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('lap_merk'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('lap_merk'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('DOTgl', 'dotgl', 'trim|required');
	$this->form_validation->set_rules('DOTglBK', 'dotglbk', 'trim|required');
	$this->form_validation->set_rules('DOKet', 'doket', 'trim|required');
	$this->form_validation->set_rules('GdANo', 'gdano', 'trim|required');
	$this->form_validation->set_rules('DOCekInt', 'docekint', 'trim|required');
	$this->form_validation->set_rules('DOPrint', 'doprint', 'trim|required');
	$this->form_validation->set_rules('DONmSopir', 'donmsopir', 'trim|required');
	$this->form_validation->set_rules('DOBookTgl', 'dobooktgl', 'trim|required');
	$this->form_validation->set_rules('DOLsUpd', 'dolsupd', 'trim|required');
	$this->form_validation->set_rules('DOLsUsr', 'dolsusr', 'trim|required');

	$this->form_validation->set_rules('DOANo', 'DOANo', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel_helper');
        $namaFile = "do.xls";
        $judul = "trdo";
        $tablehead = 0;
        $tablebody = 1;
        $nourut = 1;
        //penulisan header
        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0,pre-check=0");
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");
        header("Content-Disposition: attachment;filename=" . $namaFile . "");
        header("Content-Transfer-Encoding: binary ");

        xlsBOF();

        $kolomhead = 0;
    xlsWriteLabel($tablehead, $kolomhead++, "No");
	xlsWriteLabel($tablehead, $kolomhead++, "DOTgl");
	xlsWriteLabel($tablehead, $kolomhead++, "DOTglBK");
	xlsWriteLabel($tablehead, $kolomhead++, "DOKet");
	xlsWriteLabel($tablehead, $kolomhead++, "GdANo");
	xlsWriteLabel($tablehead, $kolomhead++, "DOCekInt");
	xlsWriteLabel($tablehead, $kolomhead++, "DOPrint");
	xlsWriteLabel($tablehead, $kolomhead++, "DONmSopir");
	xlsWriteLabel($tablehead, $kolomhead++, "DOBookTgl");
	xlsWriteLabel($tablehead, $kolomhead++, "DOLsUpd");
	xlsWriteLabel($tablehead, $kolomhead++, "DOLsUsr");

	foreach ($this->Trdo_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DOTgl);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DOTglBK);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DOKet);
	    xlsWriteLabel($tablebody, $kolombody++, $data->GdANo);
	    xlsWriteNumber($tablebody, $kolombody++, $data->DOCekInt);
	    xlsWriteNumber($tablebody, $kolombody++, $data->DOPrint);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DONmSopir);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DOBookTgl);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DOLsUpd);
	    xlsWriteLabel($tablebody, $kolombody++, $data->DOLsUsr);

	    $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }

    function pdf()
    {
        $data = array(
            'trdo_data' => $this->Trdo_model->get_all(),
            'start' => 11110
        );
        
        ini_set('memory_limit', '134217728M');
        $html = $this->load->view('lap_merk/trdo_pdf', $data, true);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output('trdo.pdf', 'D');
    }

}


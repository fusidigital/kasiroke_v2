<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Hishpp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Hishpp_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'hishpp/index?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'hishpp/index?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'hishpp/index/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'hishpp/index/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['total_rows'] = $this->Hishpp_model->total_rows($q);
        $hishpp = $this->Hishpp_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'hishpp_data' => $hishpp,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('template');
        $this->load->view('hishpp/hishpp_list', $data);
        $this->load->view('footer');
    }

    public function read($id) 
    {
        $row = $this->Hishpp_model->get_by_id($id);
        if ($row) {
            $data = array(
		'Periode' => $row->Periode,
		'PdANo' => $row->PdANo,
		'QtyAkhir' => $row->QtyAkhir,
		'HPPAve' => $row->HPPAve,
	    );
            
        $this->load->view('template');
        $this->load->view('hishpp/hishpp_read', $data);
        $this->load->view('footer');
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('hishpp'));
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('hishpp/create_action'),
	    'Periode' => set_value('Periode'),
	    'PdANo' => set_value('PdANo'),
	    'QtyAkhir' => set_value('QtyAkhir'),
	    'HPPAve' => set_value('HPPAve'),
	);

        $this->load->view('template');
        $this->load->view('hishpp/hishpp_form', $data);
        $this->load->view('footer');
        
    }
    
    public function create_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'QtyAkhir' => $this->input->post('QtyAkhir',TRUE),
		'HPPAve' => $this->input->post('HPPAve',TRUE),
	    );

            $this->Hishpp_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success');
            redirect(site_url('hishpp'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Hishpp_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('hishpp/update_action'),
		'Periode' => set_value('Periode', $row->Periode),
		'PdANo' => set_value('PdANo', $row->PdANo),
		'QtyAkhir' => set_value('QtyAkhir', $row->QtyAkhir),
		'HPPAve' => set_value('HPPAve', $row->HPPAve),
	    );
            
        $this->load->view('template');
        $this->load->view('hishpp/hishpp_form', $data);
        $this->load->view('footer');

        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('hishpp'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('Periode', TRUE));
        } else {
            $data = array(
		'QtyAkhir' => $this->input->post('QtyAkhir',TRUE),
		'HPPAve' => $this->input->post('HPPAve',TRUE),
	    );

            $this->Hishpp_model->update($this->input->post('Periode', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('hishpp'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Hishpp_model->get_by_id($id);

        if ($row) {
            $this->Hishpp_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('hishpp'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('hishpp'));
        }
    }

    public function _rules() 
    {
	$this->form_validation->set_rules('QtyAkhir', 'qtyakhir', 'trim|required|numeric');
	$this->form_validation->set_rules('HPPAve', 'hppave', 'trim|required|numeric');

	$this->form_validation->set_rules('Periode', 'Periode', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel');
        $namaFile = "hishpp.xls";
        $judul = "hishpp";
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
	xlsWriteLabel($tablehead, $kolomhead++, "QtyAkhir");
	xlsWriteLabel($tablehead, $kolomhead++, "HPPAve");

	foreach ($this->Hishpp_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
	    xlsWriteNumber($tablebody, $kolombody++, $data->QtyAkhir);
	    xlsWriteNumber($tablebody, $kolombody++, $data->HPPAve);

	    $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }

    public function word()
    {
        header("Content-type: application/vnd.ms-word");
        header("Content-Disposition: attachment;Filename=hishpp.doc");

        $data = array(
            'hishpp_data' => $this->Hishpp_model->get_all(),
            'start' => 0
        );
        
        $this->load->view('hishpp/hishpp_doc',$data);
    }

    function pdf()
    {
        $data = array(
            'hishpp_data' => $this->Hishpp_model->get_all(),
            'start' => 0
        );
        
        ini_set('memory_limit', '620M');
        $html = $this->load->view('hishpp/hishpp_pdf', $data, true);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output('hishpp.pdf', 'D'); 
    }

}


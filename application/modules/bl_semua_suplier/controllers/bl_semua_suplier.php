<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bl_semua_suplier extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Bl_semua_suplier_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'bl_konsi/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'bl_data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => NULL,
            'total_rows'    => NULL,
        );
        $this->load->view('template');
        $this->load->view('bl_konsi/trblkonsy_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2], $field[3] => $value[3]);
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
            $totalRec = $this->Bl_semua_suplier_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $sj = $this->Bl_semua_suplier_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'bl_konsi/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'bl_data' => $sj,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('bl_konsi/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post('BiANo');
        $row = $this->Bl_semua_suplier_model->get_by_id($id);
        $data = array(
          'BiANo' => isset($row->BiANo) ? $row->BiANo : "",
          'BiTgl' => isset($row->BiTgl) ? $row->BiTgl : "",
          'spano' => isset($row->SpANo) ? $row->SpANo : "",
          'spnm' => isset($row->SpNm) ? $row->SpNm : "",
          'BiKet' => isset($row->BiKet) ? $row->BiKet : "",
          'BiCekInt' => isset($row->BiCekInt) ? $row->BiCekInt : "",
          'BiPrint' => isset($row->BiPrint) ? $row->BiPrint : "",
          'BiLsUpd' => isset($row->BiLsUpd) ? $row->BiLsUpd : "",
          'BiLsUsr' => isset($row->BiLsUsr) ? $row->BiLsUsr : "",
          'BiInvoice' => isset($row->BiInvoice) ? $row->BiInvoice : "",
          'sts_kb'  =>null,
      );
        $this->load->view('bl_konsi/trblkonsy_read', $data);
    }

// po ref so
    private function modal_cari_bm($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_bm';
        $config['keyword']     = '#keyword_bm';
        $config['link_func']   = 'getData_bm';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_bm($pg=0)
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
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        //total rows count
        $totalRec = 10;
        $bm = $this->Blrefbm_model->get_databm($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_bm';
        $config['keyword']     = '#keyword_bm';
        $config['link_func']   = 'getData_bm';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'bl_konsi/cari_bm';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $bm,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_bm', $data, FALSE);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action'    => null,
            'BiANo'     =>  null,
            'BiTgl'     => null,
            'SpANo'     => null,
            'BiKet'     => null,
            'BiCekInt'  => null,
            'BiPrint'   => null,
            'BiLsUpd'   => null,
            'sts_kb'    => null,
            'BiInvoice' => null,
            'spano'     => null,
            'spnm'      => null,
        );
        $this->load->view('bl_konsi/trblkonsy_form', $data);
    }
    
    public function create_action() 
    {


        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
              'BiTgl' => $this->input->post('BiTgl',TRUE),
              'SpANo' => $this->input->post('SpANo',TRUE),
              'BiKet' => $this->input->post('BiKet',TRUE),
              'BiCekInt' => $this->input->post('BiCekInt',TRUE),
              'BiPrint' => $this->input->post('BiPrint',TRUE),
              'BiLsUpd' => $this->input->post('BiLsUpd',TRUE),
              'BiLsUsr' => $this->input->post('BiLsUsr',TRUE),
              'BiInvoice' => $this->input->post('BiInvoice',TRUE),
          );

            $this->Bl_semua_suplier_model->insert($data);
            $this->session->set_userdata('message', 'Create Record Success');
            redirect(site_url('bl_konsi'));
        }
    }
    
    public function update($id) 
    {
        $row = $this->Bl_semua_suplier_model->get_by_id(str_replace("_","/",$id));

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('bl_konsi/update_action'),
                'BiANo' => set_value('BiANo', $row->BiANo),
                'BiTgl' => set_value('BiTgl', $row->BiTgl),
                'SpANo' => set_value('SpANo', $row->SpANo),
                'BiKet' => set_value('BiKet', $row->BiKet),
                'BiCekInt' => set_value('BiCekInt', $row->BiCekInt),
                'BiPrint' => set_value('BiPrint', $row->BiPrint),
                'BiLsUpd' => set_value('BiLsUpd', $row->BiLsUpd),
                'sts_kb' => set_value('DKBRefNo', $row->DKBRefNo),
                'BiInvoice' => set_value('BiInvoice', $row->BiInvoice),
                'spano' => set_value('SpANo', $row->SpANo),
                'spnm' => set_value('SpNm', $row->SpNm),
            );
            
            $this->load->view('template');
            $this->load->view('bl_konsi/trblkonsy_form', $data);
            $this->load->view('footer');

        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bl_konsi'));
        }
    }
    
    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('BiANo', TRUE));
        } else {
            $data = array(
              'BiTgl' => $this->input->post('BiTgl',TRUE),
              'SpANo' => $this->input->post('SpANo',TRUE),
              'BiKet' => $this->input->post('BiKet',TRUE),
              'BiCekInt' => $this->input->post('BiCekInt',TRUE),
              'BiPrint' => $this->input->post('BiPrint',TRUE),
              'BiLsUpd' => $this->input->post('BiLsUpd',TRUE),
              'BiLsUsr' => $this->input->post('BiLsUsr',TRUE),
              'BiInvoice' => $this->input->post('BiInvoice',TRUE),
          );

            $this->Bl_semua_suplier_model->update($this->input->post('BiANo', TRUE), $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('bl_konsi'));
        }
    }
    
    public function delete($id) 
    {
        $row = $this->Bl_semua_suplier_model->get_by_id($id);

        if ($row) {
            $this->Bl_semua_suplier_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('bl_konsi'));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bl_konsi'));
        }
    }

    public function _rules() 
    {
       $this->form_validation->set_rules('BiTgl', 'bitgl', 'trim|required');
       $this->form_validation->set_rules('BiANo', 'BiANo', 'trim');
       $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
   }
// ajax

   public function cari()
   {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->Bl_semua_suplier_model->get_cari();
        $arr['query'] = $keyword;
        foreach ($data as $row) {
            $arr['suggestions'][] = array(
                'value' => $row->SpANo.' - '.$row->SpNm,
                'id'    => $row->SpANo,
                'nama'  => $row->SpNm,
            );
        }
        if (count($data)>0) {
            echo json_encode($arr);
        } else {
            $arr['suggestions'][] = array(
                'value' => 'Suplier tidak ditemukan',
                'id'    => '',
                'nama'  => '',
            );
            echo json_encode($arr);
        }
    }
}

function tampil_detail($ket="read"){
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $id = $this->input->post('BiANo');
    $q = $this->Bl_semua_suplier_model->tampil_detail($id);
    foreach ($q as $row) {
        $hrg = "@ <strong>".rp($row->hrg_asli)."</strong>";
        if ($row->DPOPs1!=0) {
            $hrg .= " - ".$row->DPOPs1;
        }
        if ($row->DPOPs2!=0) {
            $hrg .= "-".$row->DPOPs2;
        }
        if ($row->DPOPs3!=0) {
            $hrg .= "-".$row->DPOPs3;
        }
        if ($row->DPOPs1!=0 || $row->DPOPs2!=0 || $row->DPOPs3!=0) {
            $hrg .= "%";
        }
        if ($row->DPORp!=0) {
            $hrg .= " - Rp ".rp($row->DPORp);
        }
        echo '<tr>
        <td class="text-center">'.$row->DBiJnsRef.'</td>
        <td>'.$row->RefANo.'</td>
        <td>'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td class="text-center">'.$row->DBiQty.'</td>
        <td class="text-center">'.$row->DBiTotNet.'</td>
        <td class="text-center">'.$row->DBiTotNet.'</td>
        <td class="text-right tot"><strong>'.rp($row->DBiTotNet).'</strong></td>
        <td class="text-right tot"><strong>'.rp($row->DBiTotNet).'</strong></td>
        </tr>';
            //NB : Sdh Kirim BLM
    }
}
}

function get_retur(){
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {

    $q = $this->Bl_semua_suplier_model->get_retur();
    foreach ($q as $row) {
        echo '<tr>
        <td class="text-center">DO</td>
        <td>'.$row->DOANo.'</td>
        <td>'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td class="text-center">'.$row->qty.'</td>
        <td class="text-center">'.$row->PdHrgBeliNet.'</td>
        <td class="text-right">'.number_format($row->qty*$row->PdHrgBeliNet,2,'.',',').'</td>
        <td>
        <input type="text" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right" name="peny[]" value="0">
        </td>
        <td class="text-right tot"><strong>'.number_format($row->qty*$row->PdHrgBeliNet,2,'.',',').'</strong></td>
        </tr>';
            //NB : Sdh Kirim BLM
    }
}
}

function get_do(){
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {

    $q = $this->Bl_semua_suplier_model->get_do();
    foreach ($q as $row) {
        echo '<tr>
        <td class="text-center">DO</td>
        <td>'.$row->DOANo.'</td>
        <td>'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td class="text-center">'.$row->DDOQty.'</td>
        <td class="text-center">'.$row->PdHrgBeliNet.'</td>
        <td class="text-right">'.number_format($row->DDOQty*$row->PdHrgBeliNet,2,'.',',').'</td>
        <td>
        <input type="text" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right" name="peny[]" value="0">
        </td>
        <td class="text-right tot"><strong>'.number_format($row->DDOQty*$row->PdHrgBeliNet,2,'.',',').'</strong></td>
        </tr>';
            //NB : Sdh Kirim BLM
    }
}
}
function get_so(){

    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
// so pos konsi bwl
    $q = $this->Bl_semua_suplier_model->get_so();
    foreach ($q as $row) {
        echo '<tr>
        <td class="text-center">POS</td>
        <td>'.$row->SOANo.'</td>
        <td>'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td class="text-center">'.$row->DSOQty.'</td>
        <td class="text-center">'.$row->PdHrgBeliNet.'</td>
        <td class="text-right">'.number_format($row->DSOQty*$row->PdHrgBeliNet,2,'.',',').'</td>
        <td>
        <input type="text" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right" name="peny[]" value="0">
        </td>
        <td class="text-right tot"><strong>'.number_format($row->DSOQty*$row->PdHrgBeliNet,2,'.',',').'</strong></td>
        </tr>';
    }
    $this->get_do();
    $this->get_retur();


}
}

}


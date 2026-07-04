<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Formula extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Formula_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act ='', $id ='') {
        if(cek_akses('sf')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'formula/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'formula_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('formula/mspdformula_list', $data);
        $this->load->view('footer');
    }

    public function search($pg=0)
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

        $totalRec = 20;
        if ($this->input->post('limit')=='true') {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Formula_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->Formula_model->get_limit_data($this->perPage, $start, $q, $param, $order);

        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'formula/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);

        $data = array(
            'formula_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('formula/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("PdANo");
        $row = $this->Formula_model->get_by_id($id);
        $data = array(
            'button' => 'read',
            'action' => null,
            'PdANo' => $id,
            'PdNm' =>  isset($row->PdNm) ? $row->PdNm : "",
            'PdNoAlter' =>  isset($row->PdNoAlter) ? $row->PdNoAlter : "",
            'PdSat' =>  isset($row->PdSat) ? $row->PdSat : "",
            'MrNm' =>  isset($row->MrNm) ? $row->MrNm : "",


        );
        $this->load->view('formula/mspdformula_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('formula/create_action'),
            'PdANo' => '',//$this->Formula_model->nourut(),
            'PdNm' => set_value('PdNm'),
            'PdNoAlter' => set_value('PdNoAlter'),
        );

        $this->load->view('template');
        $this->load->view('formula/mspdformula_form', $data);
        $this->load->view('footer');

    }

    public function create_action() 
    {
        $PdANo    = $this->input->post('PdANo');
        $DetPdANo = $this->input->post('DetPdANo');
        $qty      = $this->input->post('detqty');
        $db_bbmi = $this->load->database('bbmi', TRUE);
        if ($PdANo!="" && $PdANo!="0" && strlen($PdANo)==8) {
            $this->db->query("DELETE FROM mspdformula WHERE PdANo='$PdANo'");
            $db_bbmi->query("DELETE FROM mspdformula WHERE PdANo='$PdANo'");
        }
        for ($i=1; $i <= count($DetPdANo); $i++) {
            $det = array(
                'PdANo'     => $PdANo,
                'DetPdANo'  => $DetPdANo[$i],
                'DetQty'    => $qty[$i],
            );
            $this->db->insert("mspdformula",$det);
            $db_bbmi->insert("mspdformula",$det);
        }
        $this->Log_model->log("CREATE FORMULA ".$PdANo." ");
        echo "simpan|".$PdANo;
    }

    public function update() 
    {
        $id = $this->input->post("PdANo");
        $row = $this->Formula_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => site_url('formula/update_action'),
            'PdANo' => set_value('PdANo', $row->PdANo),
            'PdNm' => set_value('PdNm', $row->PdNm),
            'PdNoAlter' => set_value('PdNoAlter', $row->PdNoAlter),
        );
        $this->load->view('formula/mspdformula_form', $data);
    }

    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('PdANo', TRUE));
        } else {
            $data = array(
              'DetQty' => $this->input->post('DetQty',TRUE),
          );

            $this->Formula_model->update($this->input->post('PdANo', TRUE), $data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->where('PdANo',$this->input->post('PdANo', TRUE));
            $db_bbmi->update('mspdformula', $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('formula'));
        }
    }

    public function delete($id) 
    {
        $row = $this->Formula_model->get_by_id($id);

        if ($row) {
            $this->Formula_model->delete($id);
            $this->session->set_userdata('message', 'Delete Record Success');
            redirect(site_url('formula'));
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('formula'));
        }
    }

    public function _rules() 
    {
     $this->form_validation->set_rules('PdANo', 'PdANo', 'trim');
     $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
 }

#ajax
 function tambah_produk()
 {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $PdANo = $this->input->post('PdANo');
        $DetPdANo = $this->input->post('DetPdANo');
        $qty = $this->input->post('detqty');
        $data = array(
            'PdANo'     => $PdANo,
            'DetPdANo'    => $DetPdANo, 
            'DetQty'     => $qty,
        );
        $ket = $this->input->post('btn');
        if ($ket=="baru") {
            $this->db->insert("mspdformula",$data);
        } else if($ket =="edit"){
            $this->db->update("mspdformula",$data);
            $kondisi = array(
                'PdANo'     => $PdANo,
                'DetPdANo'    => $DetPdANo, 
            );
            $this->db->where($kondisi);
        }
    }
}

function get_fml($kode)
{
 $fml = $this->db->query("SELECT f.*,p.PdNm FROM mspdformula f
    LEFT JOIN msprod p ON p.PdANo=f.PdANo
    where f.DetPdANo ='".$kode."'");
 $fm=$fml->result();

 if (isset($fm[0]->PdNm)){

    echo 'Produk Sudah Ada Dalam Formula :'.$fm[0]->PdNm;
}else{
   echo "";
}

}

public function cari(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msprod p
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
        where p.PdFormula='N'
        and p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%'order by p.PdNm limit 20");

    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->PdANo.'-'.$row->PdNm,
            'id' =>$row->PdANo,
            'nama' =>$row->PdNm,
            'satuan' =>$row->PdSat,
            'merk' =>$row->MrNm,
        );
    }

    if ($data->num_rows()>0) {
        echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Produk tidak ditemukan",
                'id' =>"",
                'nama' =>"",
                'satuan' =>"",
                'merk' =>"",
            );
            echo json_encode($arr);
        }
    }

    public function cari_formula(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msprod p
            LEFT JOIN msmerk m ON m.MrANo=p.MrANo
            LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
            where p.PdFormula='Y' and p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%'order by p.PdNm limit 20");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->PdANo.'-'.$row->PdNm,
                'id' =>$row->PdANo,
                'PdNm' =>$row->PdNm,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Produk tidak ditemukan",
            );
            echo json_encode($arr);
        }
    }

    function get_produk($akses=null)
    {  
      if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $q = $this->Formula_model->tampil_produk($this->input->post("PdANo"));
    $i = 0; 
    foreach ($q as $row) {
        $i++;
        echo '<tr onclick="edit_pdpo($(this),'.$row->DetPdANo.')">
        <td width="20px">'.$i.'</td>';
        if ($akses!='read') {
            echo'<td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="delete_detail($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>
            </td>';
        }
        echo '<td><a href="'.site_url('produk?q='.$row->DetPdANo).'" target="_blank">'.$row->DetPdANo.'</a></td>
        <td><a href="'.site_url('produk?q='.$row->DetPdANo).'" target="_blank">'.$row->PdNm.'</a></td>
        <td>'.$row->MrNm.'</td>
        <td>'.$row->PdSat.'
        <input type="hidden" class="DetQty" name="DetPdANo['.$i.']" value="'.$row->DetPdANo.'">
        <input type="hidden" class="DetQty" name="detqty['.$i.']" value="'.$row->DetQty.'">
        </td>
        <td class="text-center">'.$row->DetQty.'</span></td>
        </tr>';
    }
}
}
//Hapus detail po (detpo)
function hapus_bo()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $kondisi = array(
            'DetPdANo' => $this->input->post("DetPdANo"),
            'PdANo' => $this->input->post("PdANo")
        );
        $this->Formula_model->delete_detbo($kondisi);
    }
}


}


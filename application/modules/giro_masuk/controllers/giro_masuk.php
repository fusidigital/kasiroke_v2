<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Giro_masuk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Giro_masuk_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('gm')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'giro_masuk/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
           'act'             => $act,
           'id_sct'          => $id, 
           'giro_masuk_data' => NULL,
           'q'               => NULL,
           'pagination'      => $this->ajax_pagination->create_script(),
           'total_rows'      => NULL,
           'start'           => NULL,
       );
        $this->load->view('template');
        $this->load->view('giro_masuk/trgiro_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Giro_masuk_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $tm = $this->Giro_masuk_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'giro_masuk/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'giro_masuk_data' => $tm,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('giro_masuk/list_ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("GiNo");
        $row = $this->Giro_masuk_model->get_by_id($id);
        $data = array(
            'GiNo' => isset($row->GiNo) ? $row->GiNo : "",
            'GiTglTrans' => isset($row->GiTglTrans) ? tgl($row->GiTglTrans) : "",
            'GiJns' => isset($row->GiJns) ? $row->GiJns : "",
            'GiTglTmpo' => isset($row->GiTglTmpo) ? tgl($row->GiTglTmpo) : "",
            'GiTglCair' => isset($row->GiTglCair) ? tgl($row->GiTglCair) : "",
            'GiKet' => isset($row->GiKet) ? $row->GiKet : "",
            'GiRp' => isset($row->GiRp) ? rp($row->GiRp) : "",
            'GiUsed' => isset($row->GiUsed) ? rp($row->GiUsed) : "",
            'GiNmBank' => isset($row->GiNmBank) ? $row->GiNmBank : "",
            'BnANo' => isset($row->BnANo) ? $row->BnANo : "",
            'BnNm' => isset($row->BnNm) ? $row->BnNm : "",
            'user' => isset($row->UsrNm) ? $row->UsrNm : "",
            'lastgl' => isset($row->GiLsUpd) ? last_tgl($row->GiLsUpd) : "",
            'GiLock' => isset($row->GiLock) ? $row->GiLock : "",
        );
        $this->load->view('giro_masuk/trgiro_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'GiNo' => set_value('GiNo'),
            'GiTglTrans' => set_value('GiTglTrans'),
            'GiJns' => set_value('GiJns'),
            'BnANo' => set_value('BnANo'),
            'GiTglTmpo' => set_value('GiTglTmpo'),
            'GiTglCair' => set_value('GiTglCair'),
            'GiKet' => set_value('GiKet'),
            'JmTipe' => set_value('JmTipe'),
            'GiRp' => set_value('GiRp'),
            'GiUsed' => set_value('GiUsed'),
            'GiNmBank' => set_value('GiNmBank'),
            'BnANo' => set_value('BnANo'),
            'user' => '',
            'lastgl' => '',
            'BnNm'  => '',
            'GiLock' => 'N',
        );
        $this->load->view('giro_masuk/trgiro_form', $data);
        
    }

    public function create_action() 
    {
        $data = array(
            'GiNo' => $this->input->post('GiNo'),
            'GiTglTrans' => tgl_convert($this->input->post('GiTglTrans')),
            'GiTglTmpo' => tgl_convert($this->input->post('GiTglTmpo')),
            'GiKet' => $this->input->post('ket'),
            'GiNmBank' => $this->input->post('GiNmBank'),
            'GiLsUpd' => date('ymdHi'),
            'GiJns' => 'M',
            'GiLock' => 'N',
            'GiLsUsr' => $this->session->userdata("user_id"),
            'GiRp' => $this->input->post('GiRp'),
        );

        $row = $this->db->query("select * from trgiro where GiNo='".$this->input->post('GiNo')."'")->row();
        if ($this->input->post("btn")=="Simpan") {
            if (count($row)>0) {
                echo "sama";
            }else{
                $this->Giro_masuk_model->insert($data);
                $this->Log_model->log("CREATE GIRO MASUK No. ".$this->input->post('GiNo')." ");
                echo "simpan";
            }
        } else if($this->input->post("btn")=="Update"){
            $this->Giro_masuk_model->update($this->input->post('GiNo'), $data);
            $this->Log_model->log("EDIT GIRO MASUK No. ".$this->input->post('GiNo')." ");
            echo "edit";
        }
    }


    public function update() 
    {
        $id = $this->input->post("GiNo");
        $row = $this->Giro_masuk_model->get_by_id(str_replace("_","#",$id));

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'GiNo' => set_value('GiNo', $row->GiNo),
            'GiTglTrans' => tgl($row->GiTglTrans),
            'GiJns' => set_value('GiJns', $row->GiJns),
            'GiTglTmpo' => tgl($row->GiTglTmpo),
            'GiTglCair' => tgl($row->GiTglCair),
            'GiKet' => set_value('GiKet', $row->GiKet),
            'GiRp' => set_value('GiRp', rp($row->GiRp)),
            'GiUsed' => set_value('GiUsed', rp($row->GiUsed)),
            'GiNmBank' => set_value('GiNmBank', $row->GiNmBank),
            'BnANo' => set_value('BnANo', $row->BnANo),
            'BnNm' => isset($row->BnNm) ? $row->BnNm : "",
            'user' => isset($row->UsrNm) ? $row->UsrNm : "",
            'lastgl' => isset($row->GiLsUpd) ? last_tgl($row->GiLsUpd) : "",
        );

        $this->load->view('giro_masuk/trgiro_form', $data);
    }

    public function update_action() 
    {
        $user = $this->session->userdata("user_id");
        $data = array(
            'GiTglTrans' => tgl_convert($this->input->post('GiTglTrans',TRUE)),
            'GiRp' => convert_rupiah($this->input->post('GiRp',TRUE)),
            'GiUsed' => convert_rupiah($this->input->post('GiUsed',TRUE)),
            'GiNmBank' => $this->input->post('GiNmBank',TRUE),
            'BnANo' => $this->input->post('bank',TRUE),
            'GiTglTmpo' => tgl_convert($this->input->post('GiTglTmpo',TRUE)),
            'GiKet' => $this->input->post('ket',TRUE),
            'GiCekInt' => '0',
            'GiPrint' => '0',
            'GiJns' => 'M',
            'GiLsUpd' => date('ymdHi'),
            'GiLsUsr' => $user,
        );
        $aksi = $this->Giro_masuk_model->update($this->input->post('GiNo', TRUE), $data);
        if ($aksi) {
         echo "edit";
     }else{
        echo "edit";
    }
}


public function delete() 
{
    $id = $this->input->post("GiNo");
    if ($this->Giro_masuk_model->delete($id)) {
     echo "ok";
 } else {
    echo "ok";
}
}

public function _rules() 
{

    $this->form_validation->set_rules('GiNo', 'GiNo', 'trim');
    $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
}
    // ajax
public function cari_bank_byr(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT BSOBank FROM byrso 
        where BSOBank like '%".$keyword."%' GROUP BY BSOBank order by BSOBank asc limit 30");

    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->BSOBank,
            'id' =>$row->BSOBank,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Bank tidak ditemukan",
                'id' =>"",
            );
            echo json_encode($arr);
        }
    }

    public function cari_bank(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msbank
            where BnLock='N' and BnANo like '".$keyword."%' or BnKd like '%".$keyword."%' 
            or BnNm like '%".$keyword."%'
            order by BnKd limit 30");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->BnANo.'-'.$row->BnNm.' Rek. '.$row->BnRek,
                'id' =>$row->BnANo,
                'nama' =>$row->BnKd,
                'BnNm' =>$row->BnNm,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Akun tidak ditemukan",
                'id' =>"",
                'nama' =>"",
                'BnNm' => "",
            );
            echo json_encode($arr);
        }
    }
    // cari giro
    public function cari_giro(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM trgiro
            where GiNo like '%".$keyword."%' or GiNmBank like '%".$keyword."%'order by GiNo limit 10");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->GiNo.'-'.$row->GiNmBank,
                'id' =>$row->GiNo,
                'ket' => 'Tgl '.tgl($row->GiTglTrans).'. Jatuh Tempo : '.tgl($row->GiTglTmpo).'-'.$row->GiNmBank.' - Rp.'.rp($row->GiRp),
                'nominal' =>$row->GiRp,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Giro tidak ditemukan",
                'id' =>"",
                'ket' => "",
                'nominal' => "",
            );
            echo json_encode($arr);
        }
    }


    function cair()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $kondisi = array(
                'GiTglCair' => tgl_convert($this->input->post("cair")), 
                'BnANo' => $this->input->post("bank"),
                'GiNmBank' => $this->input->post("namabank"),
                'GiUsed' => convert_rupiah($this->input->post("used")),
            );
            $this->Giro_masuk_model->update($this->input->post("GiNo") ,$kondisi);
            $this->Log_model->log("CAIR GIRO MASUK ".$this->input->post('GiNo')." ".$this->input->post("bank")." Rp.".$this->input->post("used"));
        }
    }

//Hapus detail gM (detpo)
    function batal_cair()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $kondisi = array(
                'GiTglCair' => '',
                'GiKet' => '',
                'GiUsed' => '0',
            );
            $this->Giro_masuk_model->update($this->input->post("GiNo") ,$kondisi);
        }
    }


    function ambil_bayar_giro() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->db->query("SELECT g.*,b.*,SUBSTR(so.SOANo,4,2) AS tipe,so.`CsANo`,so.`SOCsNm` FROM byrso b LEFT JOIN trgiro g ON b.`BSORefNo`=g.`GiNo`
                LEFT JOIN trso so ON SUBSTR(b.BSOANo,1,15)=so.`SOANo`
                WHERE b.`TBANo`='0006'
                and g.GiNo='".$this->input->post("GiNo")."'")->result();
            foreach ($q as $row) {
                echo '<tr>
                <td>'.$row->tipe.'</td>
                <td>'.tgl($row->BSOTgl).'</td>
                <td>'.$row->BSOANo.'</td>
                <td>'.$row->CsANo.'</td>
                <td>'.$row->SOCsNm.'</td>
                <td>'.rp($row->BSORp).'</td>
                <td>
                <a target="_blank" href="'.base_url('so?q=').str_replace("/","_",substr($row->BSOANo,0,15)).'" title="Link SO" class="btn btn-sm btn-danger"><i class="fa fa-link"></i> </a>
                </td>
                </tr>';
            }
                // jurnal manual
            $g = $this->db->query("SELECT b.*,SUM(a.DJmSaldoD) total FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                LEFT JOIN trgiro g ON b.JmRef=g.GiNo
                WHERE g.GiNo='".$this->input->post("GiNo")."'
                group by a.JmANo")->result();

            if (count($g)>0) {
                foreach ($g as $row1) {
                    echo '<tr>
                    <td>GM</td>
                    <td>'.tgl($row1->JmTgl).'</td>
                    <td><a href="'.base_url('jm_giro_masuk?q=').$row1->JmANo.'" target="_blank">'.$row1->JmANo.'</a></td>
                    <td>-</td>
                    <td>-</td>
                    <td>'.rp($row1->total).'</td>
                    <td>
                    <a target="_blank" href="'.base_url('jm_giro_masuk?q=').str_replace("/","_",substr($row1->JmANo,0,15)).'" title="Link giro" class="btn btn-sm btn-danger"><i class="fa fa-link"></i> </a>
                    </td>
                    </tr>';
                }
            }
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        $kode = str_replace("%20"," ",$id);
        if ($id!=NULL) {
            $q = $this->db->query("SELECT g.*,b.*,SUBSTR(so.SOANo,4,2) AS tipe,so.`CsANo`,so.`SOCsNm` FROM byrso b 
                LEFT JOIN trgiro g ON b.`BSORefNo`=g.`GiNo`
                LEFT JOIN trso so ON SUBSTR(b.BSOANo,1,15)=so.`SOANo`
                where g.GiNo like '%$kode%'")->result();
            // jurnal manual
            $jm = $this->db->query("SELECT b.*,SUM(a.DJmSaldoD) total FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                LEFT JOIN trgiro g ON b.JmRef=g.GiNo
                WHERE g.GiNo like '%".$kode."%'
                group by a.JmANo")->result();
            if ($ket=='cek') {
                $data = array(
                    'data' => $this->Giro_masuk_model->get_by_id($kode),
                    'det'   => $q,
                    'jm'    => $jm,
                    'ket'    => $ket
                );
                $this->load->view('giro_masuk/trgiro_pdf', $data);
            } else {
            //$this->Giro_masuk_model->update_print($id);
                $data = array(
                    'data' => $this->Giro_masuk_model->get_by_id($kode),
                    'det'   => $q,
                    'jm'    => $jm,
                    'ket'    => $ket
                );
                $html = $this->load->view('giro_masuk/trgiro_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            redirect(site_url('giro_masuk'));
        }
    }

    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("GiNo");
            $row = $this->Giro_masuk_model->get_by_id($id);
            if ($row) {
                $lock = $this->Giro_masuk_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." GIRO MASUK ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }


}


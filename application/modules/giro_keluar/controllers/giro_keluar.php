<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Giro_keluar extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Giro_keluar_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('gk')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'giro_keluar/search';
        $this->ajax_pagination->initialize($config);

       //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'giro_keluar_data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('giro_keluar/trgiro_list', $data);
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
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) {
            $param[$field[$i]] = $value[$i];
        }
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=='true') {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Giro_keluar_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $gk = $this->Giro_keluar_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'giro_keluar/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'giro_keluar_data' => $gk,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('giro_keluar/giro_keluar_list_ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("GiNo");
        $row = $this->Giro_keluar_model->get_by_id($id);

        $data = array(
            'GiNo' => isset($row->GiNo) ? $row->GiNo : "",
            'GiTglTrans' => isset($row->GiTglTrans) ? $row->GiTglTrans: "",
            'GiJns' => isset($row->GiJns) ? $row->GiJns: "",
            'GiTglTmpo' => isset($row->GiTglTmpo) ? $row->GiTglTmpo: "",
            'GiTglCair' => isset($row->GiTglCair) ? tgl($row->GiTglCair): "",
            'GiKet' => isset($row->GiKet) ? $row->GiKet: "",
            'GiRp' => isset($row->GiRp) ? rp($row->GiRp): "",
            'GiUsed' => isset($row->GiUsed) ? rp($row->GiUsed): "",
            'GiNmBank' => isset($row->GiNmBank) ? $row->GiNmBank : "",
            'BnANo' => isset($row->BnANo) ? $row->BnANo: "",
            'GiLock' => isset($row->GiLock) ? $row->GiLock: "",
        );
        $this->load->view('giro_keluar/trgiro_read', $data);

    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('giro_keluar/create_action'),
            'GiNo' => set_value('GiNo'),
            'GiTglTrans' => set_value('GiTglTrans'),
            'GiJns' => set_value('GiJns'),
            'BnANo' => set_value('BnANo'),
            'GiTglTmpo' => set_value('GiTglTmpo'),
            'GiTglCair' => set_value('GiTglCair'),
            'ket' => set_value('GiKet'),
            'JmTipe' => set_value('JmTipe'),
            'GiRp' => set_value('GiRp'),
            'GiUsed' => set_value('GiUsed'),
            'GiNmBank' => set_value('GiNmBank'),
            'BnANo' => set_value('BnANo'),
        );
        $this->load->view('giro_keluar/trgiro_form', $data);
    }

    public function bukugiro() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('giro_keluar/create_action'),
        );
        $this->load->view('template');
        $this->load->view('giro_keluar/bukugiro', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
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
            $this->Giro_keluar_model->update($this->input->post("GiNo") ,$kondisi);
            $this->Log_model->log("BATAL CAIR GIRO KELUAR ".$this->input->post('GiNo')." ".$this->input->post("bank")." Rp.".$this->input->post("used"));

        }
    }
    function cair() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $tgl = $this->Giro_keluar_model->get_by_id($this->input->post('GiNo'));
            $data=array(
                'GiTglCair' => tgl_convert($this->input->post('tgl')),   
                'GiTglTmpo' => tgl_convert($this->input->post('tgl')),  
            );
            $this->Giro_keluar_model->update($this->input->post('GiNo'), $data);
            $this->Log_model->log("CAIR GIRO KELUAR ".$this->input->post('GiNo')." ".$this->input->post("bank")." Rp.".$this->input->post("used"));
        }
    }

    function create_bukugiro() { 
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->Giro_keluar_model->insert_bukugiroAll();
        }
    }

    function simpan_bukugiro() {     
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
           $in = $this->Giro_keluar_model->insert_bukugiro();
           $this->ambil_bukugiro();
       }
   }

   function hapus_bukugiro() {  
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
       $user = $this->session->userdata("user_id");
       $this->db->query("delete from setgiro where user='$user'");
   }
}

function ambil_bukugiro() {  
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $user = $this->session->userdata("user_id");
    $data = $this->db->query("select * from setgiro where user='$user' order by nomor");
    $no=0;
    foreach($data->result() as $row){
        $no++;
        echo '<tr>
        <td style="background: #f39c12;">'.$no.'</td>
        <td>'.$row->nomor.'</td>
        </tr>';
    }
}
}

public function create_action() 
{
    $user = $this->session->userdata("user_id");
    $data = array(
        'GiTglTrans' => tgl_convert($this->input->post('GiTglTrans')),
        'GiTglTmpo' => tgl_convert($this->input->post('GiTglTmpo')),
        'GiKet' => $this->input->post('ket'),
        'GiLsUpd' => date('ymdHi'),
        'GiLsUsr' => $user,
        'GiJns' => 'K',
    );
    $this->Giro_keluar_model->update($this->input->post('GiNo'),$data);
    echo "edit";
}

public function update()
{
    $id = $this->input->post("GiNo");
    $row = $this->Giro_keluar_model->get_by_id(str_replace("_","/",$id));

    if ($row) {
        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'GiNo' => set_value('GiNo', $row->GiNo),
            'GiTglTrans' => set_value('GiTglTrans', $row->GiTglTrans),
            'GiJns' => set_value('GiJns', $row->GiJns),
            'GiTglTmpo' => set_value('GiTglTmpo', $row->GiTglTmpo),
            'GiTglCair' => set_value('GiTglCair', $row->GiTglCair),
            'ket' => set_value('GiKet', $row->GiKet),
            'GiRp' => set_value('GiRp', rp($row->GiRp)),
            'GiUsed' => set_value('GiUsed', rp($row->GiUsed)),
            'GiNmBank' => set_value('GiNmBank', $row->GiNmBank),
            'BnANo' => set_value('BnANo', $row->BnANo),
        );
        $this->load->view('giro_keluar/trgiro_form', $data);

    } else {
        echo "notfound";
    }
}

public function update_action() 
{
    $user = $this->session->userdata("user_id");
    $data = array(
        'GiTglTrans' => date('Ymd'),
        'GiRp' => convert_rupiah($this->input->post('GiRp',TRUE)),
        'GiUsed' => convert_rupiah($this->input->post('GiUsed',TRUE)),
        'BnANo' => $this->input->post('bank',TRUE),
        'GiNmBank' => $this->input->post('GiNmBank',TRUE),
        'GiTglTmpo' => tgl_convert($this->input->post('GiTglTmpo',TRUE)),
        'GiTglCair' => tgl_convert($this->input->post('GiTglCair',TRUE)),
        'GiKet' => $this->input->post('ket',TRUE),
        'GiCekInt' => '0',
        'GiPrint' => '0',
        'GiLsUpd' => date('ymdHi'),
        'GiLsUsr' => $user,
    );

    $this->Giro_keluar_model->update($this->input->post('GiNo', TRUE), $data);
    $this->session->set_userdata('message', 'Berhasil Mengubah Data');
    redirect(site_url('giro_keluar'));
}


public function delete() 
{
    $id = $this->input->post("GiNo");
    $row = $this->Giro_keluar_model->get_by_id(str_replace("_","/",$id));

    if ($row) {
        $this->Giro_keluar_model->delete($id);
        echo "ok";
    } else {
        echo "notfound";
    }
}

public function _rules() 
{
    $this->form_validation->set_rules('GiNo', 'GiNo', 'trim');
    $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
}
    // ajax
public function cari_bank(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msbank
        where BnANo like '%".$keyword."%' or BnKd like '%".$keyword."%' 
        or BnNm like '%".$keyword."%'
        order by BnKd limit 30");

    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->BnANo.'-'.$row->BnNm,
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


    function tambah_detail()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
           $in = $this->Giro_keluar_model->insert_detail();
           $this->get_produk();
       }
   }

//Hapus detail gM (detpo)
   function hapus_detail()
   {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $kondisi = array(
            'GiNo' => $this->input->post("GiNo"),
            'AcPKd' => $this->input->post("AcPKd")
        );
        $this->Giro_keluar_model->delete_detail($kondisi);
        $this->get_produk();
    }
}


function ambil_bayar_giro() {  
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
} else {
    $q = $this->db->query("SELECT g.*,b.*,s.*,SUBSTR(k.KBANo,4,2) AS tipe FROM byrkb b
        LEFT JOIN trkb k ON LEFT(b.BKBANo,15)=k.KBANo
        LEFT JOIN trgiro g ON b.BKBRefNo=g.GiNo
        LEFT JOIN mssupp s ON s.SpANo=k.SpANo
        WHERE g.GiNo='".$this->input->post("GiNo")."'")->result();

    foreach ($q as $row) {
        echo '<tr>
        <td>'.$row->tipe.'</td>
        <td>'.tgl($row->BKBTgl).'</td>
        <td><a href="'.base_url('kontrabon?q=').substr($row->BKBANo,0,15).'" target="_blank">'.$row->BKBANo.'</a></td>
        <td>'.$row->SpANo.'</td>
        <td>'.$row->SpNm.'</td>
        <td>'.rp($row->BKBRp).'</td>
        </tr>';
    }
    // jurnal manual
    $g = $this->db->query("SELECT b.*,SUM(a.DJmSaldoD) total FROM trjuman b
        LEFT JOIN detjuman a ON a.JmANo=b.JmANo
        LEFT JOIN trgiro g ON b.JmRef=g.GiNo
        WHERE b.JmRef='".$this->input->post("GiNo")."'
        group by a.JmANo")->result();

    if (count($g)>0) {
        foreach ($g as $row1) {
            echo '<tr>
            <td>GK</td>
            <td>'.tgl($row1->JmTgl).'</td>
            <td><a href="'.base_url('jm_giro_keluar?q=').$row1->JmANo.'" target="_blank">'.$row1->JmANo.'</a></td>
            <td>-</td>
            <td>-</td>
            <td>'.rp($row1->total).'</td>
            </tr>';
        }
    }
}
}

function pdf($id = NULL,$ket = NULL)
{
    $kode = str_replace("%20"," ",$id);
    if ($id!=NULL) {
        $kb = $this->db->query("SELECT g.*,b.*,s.*,SUBSTR(k.KBANo,4,2) AS tipe FROM byrkb b
            LEFT JOIN trkb k ON LEFT(b.BKBANo,15)=k.KBANo
            LEFT JOIN trgiro g ON b.BKBRefNo=g.GiNo
            LEFT JOIN mssupp s ON s.SpANo=k.SpANo
            WHERE g.GiNo like '%$kode%' ");
            // jurnal manual
        $jm = $this->db->query("SELECT b.*,SUM(a.DJmSaldoD) total FROM trjuman b 
            LEFT JOIN detjuman a ON a.JmANo=b.JmANo
            LEFT JOIN trgiro g ON b.JmRef=g.GiNo
            WHERE g.GiNo like '%".$kode."%'
            group by a.JmANo")->result();

        if ($ket=='cek') {
            $data = array(
                'data' => $this->Giro_keluar_model->get_by_id($kode),
                'det'   => $kb,
                'jm'    => $jm,
                'ket'    => $ket
            );
            $this->load->view('giro_keluar/trgiro_pdf', $data);
        } else {
            //$this->Giro_masuk_model->update_print($id);
            $data = array(
                'data' => $this->Giro_keluar_model->get_by_id($kode),
                'det'   => $q,
                'jm'    => $jm,
                'ket'    => $ket
            );
            $html = $this->load->view('giro_keluar/trgiro_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
        }
    } else {
     echo "notfound";
 }
}
public function lock() 
{
    if ($_POST) {
        $id = $this->input->post("GiNo");
        $row = $this->Giro_keluar_model->get_by_id($id);
        if ($row) {
            $lock = $this->Giro_keluar_model->lock($id);          
            $this->Log_model->log(strtoupper($lock)." GIRO KELUAR ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}



}


<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Jurnalmanual_keluar extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model(array('Jurnalmanual_keluar_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }
    public function index($act = "", $id = "")
    {
        if(cek_akses('jmk')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'jurnalmanual_keluar/search';
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'kkdata'    => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('jurnalmanual_keluar/trjuman_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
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
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Jurnalmanual_keluar_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $kk = $this->Jurnalmanual_keluar_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'jurnalmanual_keluar/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'kkdata' => $kk,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        //load the view
        $this->load->view('jurnalmanual_keluar/list_ajax', $data, FALSE);
    }
    public function read() {
        $id = $this->input->post('JmANo');
        $row = $this->Jurnalmanual_keluar_model->get_by_id($id);
        $data = array(
            'JmANo' => isset($row->JmANo) ? $row->JmANo : "",
            'JmTgl' => isset($row->JmTgl) ? $row->JmTgl : "",
            'JmJns' => isset($row->JmJns) ? $row->JmJns : "",
            'JmRef' => isset($row->JmRef) ? $row->JmRef : "",
            'JmVouc' => isset($row->JmVouc) ? $row->JmVouc : "",
            'JmTag' => isset($row->JmTag) ? $row->JmTag : "",
            'JmKet' => isset($row->JmKet) ? $row->JmKet : "",
            'JmPOANo' => isset($row->JmPOANo) ? $row->JmPOANo : "",
            // 'JmVendor' => isset($row->JmVendor) ? $row->JmVendor : "",
            // 'JmTotProd' => rp_dua(isset($row->JmTotProd) ? $row->JmTotProd : ""),
            'd' => isset($row->JmLsUsr) ? $row->JmLsUsr : "",
            'k' => isset($row->JmTipe) ? $row->JmTipe : "",
            'JmApprTgl' => isset($row->JmApprTgl)&&$row->JmApprTgl!='00000000' ? last_tgl($row->JmApprTgl) : "BELUM APPROVE",
            'JmApprUsr' => 'Oleh user: '.(isset($row->JmApprUsr) ? $row->UsrKd : "")
        );
        $this->load->view('jurnalmanual_keluar/trjuman_read', $data);
    }
    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'update_action',
            'JmANo' => null,
            'JmTgl' => set_value('JmTgl'),
            'JmJns' => set_value('JmJns'),
            'JmRef' => set_value('JmRef'),
            'JmVouc' => set_value('JmVouc'),
            'JmTag' => set_value('JmTag'),
            'JmKet' => set_value('JmKet'),
            'DJmKet' => set_value('DJmKet'),
            'JmTipe' => set_value('JmTipe'),
           //  'JmVendor' => set_value('JmVendor'),
           // 'JmTotProd' => rp_dua(set_value('JmTotProd')),
            'JmPOANo' => '',
            'd' => set_value('d'),
            'k' => set_value('k'),
        );
        $this->load->view('jurnalmanual_keluar/trjuman_form', $data);
    }
    public function create_action()
    {
        $tgl = substr(tgl_convert($this->input->post('JmTgl')),2,4);
        $JmANo = $this->input->post('JmANo');
        $user = $this->session->userdata("user_id");
        $ket = "i";
        if ($JmANo=="" || $JmANo==null) {
            $JmANo = $this->Jurnalmanual_keluar_model->nourut("KK",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }
        $vou = $this->Jurnalmanual_keluar_model->cek_voucer($this->input->post('JmVouc'),$JmANo);
        if (count($vou)>0) {
            echo "sama";
        }else{
            $AcPKd    = $this->input->post('AcPKd');
            $DpKd    = $this->input->post('DpKd');
            $DJmSaldoD  = $this->input->post('DJmSaldoD');
            $DJmKet  = $this->input->post('ket');
            $DJmSeq  = $this->input->post('DJmSeq');
            if ($JmANo!="" && $JmANo!="0" && strlen($JmANo)==15) {
                $this->db->query("DELETE FROM detjuman WHERE JmANo='$JmANo'");
            }
            for ($i=1; $i <= count($AcPKd); $i++) {
                if ($DJmSaldoD[$i]>0) {
                    $det = array(
                        'JmANo' => $JmANo,
                        'AcPKd'    => $AcPKd[$i],
                        'DpKd'    => $DpKd[$i],
                        'DJmSaldoD'    => convert_rupiah($DJmSaldoD[$i]),
                        'DJmSaldoK'    => '0',
                        'DJmKet'    => $DJmKet[$i],
                        'DJmSeq' => $DJmSeq[$i],
                    );
                    $this->db->insert("detjuman",$det);
                }
                $datas = array(
                  'JmANo' => $JmANo,
                  'AcPKd'   => $this->input->post('skodeakun'),
                  'DpKd'    => $this->input->post('sdep'),
                  'DJmSaldoD'  => '0',
                  'DJmSaldoK'  => convert_rupiah($this->input->post('totdebet')),
                  'DJmKet'  => $this->input->post('JmKet'),
                  'DJmSeq' => '100',
              );
            }
            $this->db->insert("detjuman",$datas);

            $this->db->query("update mssetjuman set AcPKd='".$this->input->post('skodeakun')."', DpANo='".$this->input->post('sdep')."' where JmJns='KK'");
            $tr = array(
                'JmANo' => $JmANo,
                'JmTgl' => tgl_convert($this->input->post('JmTgl')),
                'JmRef' => $this->input->post('JmRef'),
                'JmVouc' => $this->input->post('JmVouc'),
                'JmTag' => $this->input->post('JmTag'),
                'JmKet' => $this->input->post('JmKet'),
                'JmCekInt' => '0',
                'JmPrint' => '0',
                'JmJns'  => 'KK',
                'JmTipe' => 'N',
                'JmRef'  => '',
                'JmLsUpd' => date('ymdHi'),
                'JmPOANo' => $this->input->post('poapi'),
                'JmLsUsr' => $user,
            );
            if ($ket=="i") {
                $this->Jurnalmanual_keluar_model->insert($tr);
                $this->Log_model->log("CREATE JURNAL MANUAL KAS KELUAR ".$JmANo." VOUCHER: ".$this->input->post('JmVouc')." ");
                echo "simpan|".$JmANo;
            } elseif ($ket=="u") {
                // log edit
                $ip = $this->input->ip_address();
                $lsupdt= date("YmdHis");
                $this->db->query("INSERT into jurnal_hapus select *,'DI EDIT OLEH : $user','$ip','$lsupdt' from detjuman where JmANo='$JmANo'");
                $this->Jurnalmanual_keluar_model->update($JmANo, $tr);
                $this->Log_model->log("EDIT JURNAL MANUAL KAS KELUAR ".$JmANo." VOUCHER: ".$this->input->post('JmVouc')." ");
                echo "edit|".$JmANo;
            }
        }
    }
    public function update() 
    {
        $id = $this->input->post('JmANo');
        $row = $this->Jurnalmanual_keluar_model->get_by_id(str_replace("_","/",$id));
        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'JmANo' => set_value('JmANo', $row->JmANo),
            'JmTgl' => set_value('JmTgl', tgl($row->JmTgl)),
            'JmJns' => set_value('JmJns', $row->JmJns),
            'JmRef' => set_value('JmRef', $row->JmRef),
            'JmVouc' => set_value('JmVouc', $row->JmVouc),
            'JmTag' => set_value('JmTag', $row->JmTag),
            'JmKet' => set_value('JmKet', $row->JmKet),
            // 'JmVendor' => set_value('JmVendor', $row->JmVendor),
            'JmPOANo' => set_value('JmPOANo', $row->JmPOANo),
            // 'JmTotProd' => rp_dua(set_value('JmTotProd', $row->JmTotProd)),
            'd' => set_value('JmLsUsr', $row->JmLsUsr),
            'k' => set_value('JmTipe', $row->JmTipe),
        );
        $this->load->view('jurnalmanual_keluar/trjuman_form', $data);
    }
    public function update_action()
    {
        $id = $this->input->post('JmANo');
        $user = $this->session->userdata("user_id");
        $data = array(
            'JmANo' => $this->input->post('JmANo'),
            'JmTgl' => tgl_convert($this->input->post('JmTgl')),
            'JmRef' => $this->input->post('JmRef'),
            'JmVouc' => $this->input->post('JmVouc'),
            'JmTag' => $this->input->post('JmTag'),
            'JmKet' => $this->input->post('JmKet'),
            'JmCekInt' => '0',
            'JmPrint' => '0',
            'JmTipe' => 'N',
            'JmLsUpd' => date('ymdHi'),
            'JmLsUsr' => $user,
        );
        $aksi = $this->Jurnalmanual_keluar_model->update($id, $data);
        if ($aksi=true) {
            echo "edit|".$id;
        } else{
            echo "jurnal manual masuk ".$id." gagal diedit";
        }
    }
    public function delete()
    {
        if ($_POST) {
            $JmVouc = $this->input->post("JmANo");
            $id = $this->input->post("JmANo");
            $user = $this->session->userdata("user_id");
            $ip = $this->input->ip_address();
            $tgl= date("YmdHis");
            $row = $this->Jurnalmanual_keluar_model->get_by_id($id);
            if ($row) {
                $api_url = "http://192.168.50.5/api/updateNoJurnal";
                $sendapi = array(
                    'POANo' => $row->JmPOANo,
                    'NoJurnal' => ""
                );
                $client = curl_init($api_url);
                curl_setopt($client, CURLOPT_POST, true);
                curl_setopt($client, CURLOPT_POSTFIELDS,$sendapi);
                curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($client);
                curl_close($client);
                $this->db->query("INSERT into jurnal_hapus select *,'DI HAPUS OLEH : $user','$ip','$tgl' from detjuman where JmANo='$id'");
                $this->Jurnalmanual_keluar_model->delete($id);
                $this->Log_model->log("HAPUS JURNAL MANUAL KAS KELUAR ".$id." ".$JmVouc);
                echo "OK";
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }
    public function _rules() 
    {
        $this->form_validation->set_rules('JmANo', 'JmANo', 'trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }
    // ajax
    public function cari(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msaccper
            where AcPLock='N' and (AcPKd like '".$keyword."%' or AcPNm like '%".$keyword."%') order by AcPKd limit 30");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value' =>$row->AcPKd.'-'.$row->AcPNm,
                    'id' =>$row->AcPKd,
                    'nama' =>$row->AcPNm,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Akun tidak ditemukan",
                'id' =>"",
                'nama' =>"",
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
    public function cari_dep(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msdept
            where DpKd like '".$keyword."%' or DpNm like '%".$keyword."%'order by DpNm limit 30");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->DpKd.'-'.$row->DpNm,
                'id' =>$row->DpKd,
                'nama' =>$row->DpNm,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Departemen tidak ditemukan",
                'id' =>"",
                'nama' =>"",
            );
            echo json_encode($arr);
        }
    }
//from api search
    function cari_po_api(){
        $inp = $this->input->get("query",TRUE);
        $api_url = "http://192.168.50.5/api/getPO";
        $keyword = array(
            'keyword' => $inp
        );
        $client = curl_init($api_url);
        curl_setopt($client, CURLOPT_POST, true);
        curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($client);
        curl_close($client);
        $json = json_decode($response);
        if($json->data==""){
            $arr['query'] = $keyword;
            $arr['suggestions'][] = array(
                'value' => $json->message, 
                'POANo' => "",
                'SpANo' => "",
                'totHrg' => ""
            );
        }else{
            $arr['query'] = $keyword;
            foreach($json->data as $row){
                $arr['suggestions'][] = array(
                    'value' => $row->POANo.'-'.$row->SpNm, 
                    'POANo' => $row->POANo,
                    'SpANo' => $row->SpANo
                );
            }
        }
        echo json_encode($arr);
        die();
    }
    function totHrgProd(){
        $inp = $this->input->post("keyword",TRUE);
        $api_url = "http://192.168.50.5/api/getPO";
        $keyword = array(
            'keyword' => $inp
        );
        $client = curl_init($api_url);
        curl_setopt($client, CURLOPT_POST, true);
        curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($client);
        curl_close($client);
        $json = json_decode($response);
        if($json->data==""){
            $arr['query'] = $keyword;
            $arr['suggestions'][] = array(
                'value' => $json->message, 
                'POANo' => "",
                'SpANo' => "",
                'totHrg' => "0"
            );
        }else{
            $arr['query'] = $keyword;
            foreach($json->data as $row){
                $arr['suggestions'][] = array(
                    'value' => $row->POANo.'-'.$row->SpNm, 
                    'POANo' => $row->POANo,
                    'SpANo' => $row->SpANo,
                    'totHrg' => rp_dua($row->totHrg)
                );
            }
        }
        echo json_encode($arr);
        die();
    }
    function rem_po(){
        $p = $this->input->post('porem');
        $api_url = "http://192.168.50.5/api/getPO";
        $keyword = array(
            'POANo' => $p
        );
        $client = curl_init($api_url);
        curl_setopt($client, CURLOPT_POST, true);
        curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($client);
        curl_close($client);
        $json = json_decode($response);
        foreach($json as $row){
            $dapi = array(
                'POANo' => $row->POANo
            );
        }
        if($p!=$dapi){
            $arr = array(
                'POANo' => "",
                'SpANo' =>"",
                'totHrg' => ""
            );
        }
        echo json_encode($arr);
        die();
    }
    function tambah_detail()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->Jurnalmanual_keluar_model->insert_detail();
        }
    }
    function update_detail()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $kondisi = array(
                'JmANo' => $this->input->post("JmANo"),
                'AcPKd' => $this->input->post("AcPKd")
            );
            $this->Jurnalmanual_keluar_model->update_detail($kondisi);
            $kondisi = array(
                'JmANo' => $this->input->post("JmANo"),
                'AcPKd' => $this->input->post("AcPKd")
            );
            $this->db->query("update detjuman set DJmKet='".$this->input->post('DJmKet')."' where JmANo='".$this->input->post("JmANo")."' 
                and AcPKd='".$this->input->post("SAcPKd")."' ");
        }
    }
//Hapus detail gM (detpo)
    function get_giro() { 
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
       } else {
        $row = $this->Jurnalmanual_keluar_model->get_giro($this->input->post("giro"));
        $data = array(
            'ket' =>  $row->GiKet.''.$row->GiTglTrans ,
            'nominal' =>  $row->GiUsed ,
        );
        echo json_encode($data);
    }
}
function get_setting() { 
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $row = $this->db->query("SELECT s.*,d.DpNm,a.AcPNm FROM mssetjuman s 
        LEFT JOIN msaccper a ON s.AcPKd=a.AcPKd
        LEFT JOIN msdept d ON s.DpANo=d.DpKd where s.JmJns='KK'")->row();
    $data = array(
        'AcPKd' =>  $row->AcPKd,
        'AcPNm' =>  $row->AcPNm,
        'DpANo' =>  $row->DpANo,
        'DpNm' =>  $row->DpNm,
    );
    echo json_encode($data);
}
}
function get_produk($akses=null) {  
  if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $jm = $this->input->post("JmANo");
    $btn = $this->input->post("btn");
    $q = $this->Jurnalmanual_keluar_model->tampil_gm($jm,$btn);
    $no = 0;
    foreach ($q as $row) {
        $no++; $i=$no;
        echo'<tr onclick="edit_detjm($(this),'.$row->DJmSeq.')">
        <td>'.$no.'</td>';
        if ($akses!="read") {
            echo '<td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>
            </td>';
        }
        echo '
        <td>'.$row->AcPKd.'</td>
        <td>'.$row->AcPNm.'</td>
        <td>'.$row->DpKd.'</td>
        <td>'.$row->DpNm.'</td>
        <td class="text-right">'.rp($row->DJmSaldoD).'</td>
        <td class="text-right">'.rp($row->DJmSaldoK).'</span></td>
        <td>
        <span class="dket">'.$row->DJmKet.'</span>
        <input type="hidden" class="inDJmSeq" name="DJmSeq['.$i.']" value="'.$i.'">
        <input type="hidden" class="inAcPKd" name="AcPKd['.$i.']" value="'.$row->AcPKd.'">
        <input type="hidden" class="inDpKd" name="DpKd['.$i.']" value="'.$row->DpKd.'">
        <input type="hidden" class="inDJmSaldoD" name="DJmSaldoD['.$i.']" value="'.rp($row->DJmSaldoD).'">
        <input type="hidden" class="inket" name="ket['.$i.']" value="'.$row->DJmKet.'">
        </td>
        </tr>';
    }
}
}
function pdf($id = NULL,$ket = NULL)
{
    if ($id!=NULL) {
        $q = $this->db->query("SELECT * FROM trjuman t left join detjuman d on t.JmANo=d.JmANo
            left join msaccper p on p.AcPKd=d.AcPKd
            WHERE t.JmANo='".str_replace("-","/",$id)."'")->result();
        if ($ket=='cek') {
            $data = array(
                'data' => $this->Jurnalmanual_keluar_model->get_by_id(str_replace("-","/",$id)),
                'det'   => $q,
                'ket'    => $ket
            );
            $this->load->view('jurnalmanual_keluar/trjuman_pdf', $data);
        } else {
            //$this->Giro_masuk_model->update_print($id);
            $data = array(
                'data' => $this->Jurnalmanual_keluar_model->get_by_id($id),
                'det'   => $q,
                'ket'    => $ket
            );
            $html = $this->load->view('jurnalmanual_keluar/trjuman_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
        }
    } else {
        redirect(site_url('jurnalmanual_keluar'));
    }
}
function approve() {
    $jmano = $this->input->post('JmANo');
    $tgl = tgl_convert($this->input->post('tgl'));
    $j = $this->db->where('JmANo', $jmano)->get("trjuman")->result();
    if(sizeof($j)>0) {
        $j = $j[0];
        if($j->JmApprTgl=='00000000') {
            $d = ['JmApprTgl'=>$tgl, 'JmApprUsr'=>$this->session->userdata("user_id")];
            echo "OK";
        } else {
            $d = ['JmApprTgl'=>'00000000', 'JmApprUsr'=>'00000'];
            echo "BATAL";
        }
        $this->db->where('JmANo', $jmano)->update('trjuman', $d);
    } else {
        echo "Jurnal ".$jmano." tidak ditemukan";
    }
}
function cek_approve() {
        // 0=blm approve, 1=sudah
    $jmano = $this->input->post('JmANo');
    $j = $this->db->where('JmANo', $jmano)->get("trjuman")->result();
    if(sizeof($j)>0) {
        if($j[0]->JmApprTgl=='00000000') { echo 0; die; }
    }
    echo 1;
}
}
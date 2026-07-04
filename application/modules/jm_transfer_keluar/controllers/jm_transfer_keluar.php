<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Jm_transfer_keluar extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Jm_transfer_keluar_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('jmtk')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'jm_transfer_keluar/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'kkdata' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('jm_transfer_keluar/trjuman_list', $data);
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
            $totalRec = $this->Jm_transfer_keluar_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $kk = $this->Jm_transfer_keluar_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'jm_transfer_keluar/search';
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
        $this->load->view('jm_transfer_keluar/list_ajax', $data, FALSE);
    }

    public function read() {
        $id = $this->input->post('JmANo');
        $row = $this->Jm_transfer_keluar_model->get_by_id(str_replace("_","/",$id));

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
            'nominal' => isset($row->GiRp) ? rp($row->GiRp-$row->GiUsed) : "",
            'ket' => isset($row->GiTglTmpo) ? $row->GiTglTmpo.''.$row->GiNmBank : "",
            'sisa' => isset($row->TfUsed) ? rp($row->TfRp-$row->TfUsed) : "",
            'ket' => isset($row->TfTgl) ? $row->TfKet.' '.$row->TfNmBank : "",
            'used' => null,
            'JmApprTgl' => isset($row->JmApprTgl)&&$row->JmApprTgl!='00000000' ? last_tgl($row->JmApprTgl) : "BELUM APPROVE",
            'JmApprUsr' => 'Oleh user: '.(isset($row->JmApprUsr) ? $row->UsrKd : "")
        );

        $this->load->view('jm_transfer_keluar/trjuman_read', $data);
    }

    public function create() 
    {
        $q = $this->db->select('setchar') 
            ->from('mssetprog')
            ->where('setano','header_jurnal_transfer_keluar')
            ->get()->result();
        $dtAcc= json_decode($q[0]->setchar);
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
            // 'JmVendor' => set_value('JmVendor'),
            // 'JmTotProd' => rp_dua(set_value('JmTotProd')),
            'JmPOANo' => '',
            'd' => set_value('d'),
            'k' => set_value('k'),
            'sisa' => null,
            'ket' => null,
            'used' => null,
            'AccPerkiraan' => $dtAcc->accperkiraan,
            'AccDepartemen' => $dtAcc->departemen,
        );
        $this->load->view('jm_transfer_keluar/trjuman_form', $data);
    }
    
    public function create_action()
    {
        $this->db->trans_start();
        $tgl = substr(tgl_convert($this->input->post('JmTgl')),2,4);
        $JmANo = $this->input->post('JmANo');
        $user = $this->session->userdata("user_id");
        $ket = "i";
        $poban = $this->input->post('poapi');
        $poval=$this->input->post('poapi');

        $api_url = "http://192.168.50.5/api/cekpo";

        $keyword = array(
            'POANo' => $poval
        );

        $client = curl_init($api_url);
        curl_setopt($client, CURLOPT_POST, true);
        curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($client);
        curl_close($client);
        $json = json_decode($response);

        if($json->data==""){
                $arr = array (
                    'POANo' => "null"
                );
        }else{
            foreach($json->data as $row){
                $arr = array(
                    'POANo' => $row->POANo
                );
            }
        }
        if ($JmANo=="" || $JmANo==null) {
            $JmANo = $this->Jm_transfer_keluar_model->nourut("FK",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }
        $vou = $this->Jm_transfer_keluar_model->cek_voucer($this->input->post('JmVouc'),$JmANo);
        if (count($vou)>0) {
            echo "sama";
        }elseif($poban=="" || $poban==$arr['POANo']){

            $AcPKd    = $this->input->post('AcPKd');
            $DpKd    = $this->input->post('DpKd');
            $DJmSaldoK    = $this->input->post('kredit');
            $DJmKet  = $this->input->post('ket');
            $DJmSeq  = $this->input->post('DJmSeq');
            if ($JmANo!="" && $JmANo!="0" && strlen($JmANo)==15) {
                $this->db->query("DELETE FROM detjuman WHERE JmANo='$JmANo'");
            }
            for ($i=1; $i <= count($AcPKd); $i++) {
                $det = array(
                    'JmANo' => $JmANo,
                    'AcPKd'    => $AcPKd[$i],
                    'DpKd'    => $DpKd[$i],
                    'DJmSaldoD'    => convert_rupiah($DJmSaldoK[$i]),
                    'DJmSaldoK'    => '0',
                    'DJmKet'    => $DJmKet[$i],
                    'DJmSeq' => $DJmSeq[$i],
                );
                $this->db->insert("detjuman",$det);
                $datas = array(
                  'JmANo' => $JmANo,
                  'AcPKd'   => $this->input->post('skodeakun'),
                  'DpKd'    => $this->input->post('sdep'),
                  'DJmSaldoD'  => '0',
                  'DJmSaldoK'  => convert_rupiah($this->input->post('totdebet')),
                  'DJmKet'  => $this->input->post('JmKet'),
                  'DJmSeq' => $DJmSeq[$i]+1,
              );
            }
            $this->db->insert("detjuman",$datas);
            $tf  = $this->input->post('tf');
            $used  = convert_rupiah($this->input->post('totdebet'));
            $used_lama  = convert_rupiah($this->input->post('totdebet_lama'));

            $tr = array(
                'JmANo' => $JmANo,
                'JmTgl' => tgl_convert($this->input->post('JmTgl')),
                'JmRef' => $this->input->post('tf'),
                'JmVouc' => $this->input->post('JmVouc'),
                'JmTag' => $this->input->post('JmTag'),
                'JmKet' => $this->input->post('JmKet'),
                'JmCekInt' => '0',
                'JmPrint' => '0',
                'JmJns'  => 'FK',
                'JmTipe' => 'N',
                'JmLsUpd' => date('ymdHi'),
                'JmPOANo' => $this->input->post('poapi'),
                // 'JmVendor' => $this->input->post('vendorapi'),
                // 'JmTotProd' => convert_rupiah($this->input->post('totHrg')),
                'JmLsUsr' => $user,
            );
            $jmv = array(
                'JmVendor' => $this->input->post('vendorapi')

            );
            if ($ket=="i") {
                $this->Jm_transfer_keluar_model->insert($tr);
                $this->db->query("UPDATE trtransfer set TfUsed=TfUsed+'$used' where TfJns='K' and TfANo='".trim($tf)."'");
                $this->Log_model->log("CREATE JURNAL MANUAL TRANSFER KELUAR ".$JmANo." VOUCHER: ".$this->input->post('JmVouc')." ");
                $api_url = "http://192.168.50.5/api/updateNoJurnal";
                $sendapi = array(
                    'POANo' => $this->input->post('poapi'),
                    'NoJurnal' => $JmANo
                );
                $client = curl_init($api_url);
                curl_setopt($client, CURLOPT_POST, true);
                curl_setopt($client, CURLOPT_POSTFIELDS,$sendapi);
                curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($client);
                curl_close($client);
                $this->Jm_transfer_keluar_model->updateVendor($JmANo,$jmv);
                echo "simpan|".$JmANo;
            } elseif ($ket=="u") {
                $id = $this->input->post('JmANo');
                $row = $this->Jm_transfer_keluar_model->get_by_id(str_replace("_","/",$id));
                if($this->input->post('vendorapi')==""){
                    $sendapi = array(
                        'POANo' => $row->JmPOANo,
                        'NoJurnal' => ''
                    );
                    $api_url = "http://192.168.50.5/api/updateNoJurnal";
                    $client = curl_init($api_url);
                    curl_setopt($client, CURLOPT_POST, true);
                    curl_setopt($client, CURLOPT_POSTFIELDS,$sendapi);
                    curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($client);
                    curl_close($client);
                    $this->Jm_transfer_keluar_model->update($JmANo, $tr);
                    $this->Jm_transfer_keluar_model->updateVendor($JmANo,['JmVendor' => '']);
                    $this->db->query("UPDATE trtransfer set TfUsed=TfUsed-($used_lama) where TfJns='K'and TfANo='".trim($tf)."'");
                    $this->db->query("UPDATE trtransfer set TfUsed=TfUsed+($used) where TfJns='K'and TfANo='".trim($tf)."'");
                    $this->Log_model->log("EDIT JURNAL MANUAL TRANSFER KELUAR ".$JmANo." VOUCHER: ".$this->input->post('JmVouc')." ");
                    echo "edit|".$JmANo;
                }else{
                    $sendapi = array(
                        'POANo' => $this->input->post('poapi'),
                        'NoJurnal' => $JmANo
                    );
                    $api_url = "http://192.168.50.5/api/updateNoJurnal";
                    $client = curl_init($api_url);
                    curl_setopt($client, CURLOPT_POST, true);
                    curl_setopt($client, CURLOPT_POSTFIELDS,$sendapi);
                    curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
                    $response = curl_exec($client);
                    curl_close($client);
                    $this->Jm_transfer_keluar_model->update($JmANo, $tr);
                    $this->Jm_transfer_keluar_model->updateVendor($JmANo,$jmv);
                    $this->db->query("UPDATE trtransfer set TfUsed=TfUsed-($used_lama) where TfJns='K'and TfANo='".trim($tf)."'");
                    $this->db->query("UPDATE trtransfer set TfUsed=TfUsed+($used) where TfJns='K'and TfANo='".trim($tf)."'");
                    $this->Log_model->log("EDIT JURNAL MANUAL TRANSFER KELUAR ".$JmANo." VOUCHER: ".$this->input->post('JmVouc')." ");
                    echo "edit|".$JmANo;
                }
                
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === FALSE)
            {
                echo "ERROR: ".$this->db->_error_message();
            }
        }elseif($arr['POANo']=="null"){
            echo "PO tidak valid | ".$poban;
        }
    }

    public function update() 
    {
        $id = $this->input->post('JmANo');
        $row = $this->Jm_transfer_keluar_model->get_by_id(str_replace("_","/",$id));
        $jm  = $this->db->query("select sum(DJmSaldoD) k from detjuman where JmANo='$id'")->row();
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
            'sisa' => rp($row->TfUsed-$jm->k),
            'used' => ($row->TfUsed),
            'ket' => $row->TfKet.''.$row->TfNmBank,
        );

        $this->load->view('jm_transfer_keluar/trjuman_form', $data);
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

        $aksi = $this->Jm_transfer_keluar_model->update($id, $data);
        if ($aksi=true) {
            echo "edit|".$id;
        } else{
            echo "jurnal manual transfer keluar ".$id." gagal diedit";
        }
    }


    public function delete()
    {
        if ($_POST) {
            $id = $this->input->post("JmANo");
            $used = $this->input->post("used");
            $tf = $this->input->post("tf");
            $row = $this->Jm_transfer_keluar_model->get_by_id($id);
            if (count($row)>0) {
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
                $this->Jm_transfer_keluar_model->delete($id);
                                // update used transfer
                $this->db->query("UPDATE trtransfer set TfUsed=TfUsed-($used) where TfJns='K' and TfANo='".trim($tf)."'");
                $this->Log_model->log("HAPUS JURNAL MANUAL TRANSFER KELUAR ".$id." , Used : $used, tf: $tf");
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
    public function cari_transfer(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM trtransfer g
            LEFT JOIN msbank b ON g.BnANo=b.BnANo
            WHERE g.TfLock='N' 
            AND g.TfJns='K'
            and g.TfANo like '%".$keyword."%' or b.BnKd like '%".$keyword."%'order by TfANo limit 10");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $nom = rp($row->TfRp - $row->TfUsed);
            $arr['suggestions'][] = array(
                'value' => $row->TfANo.'-'.$row->BnKet.'('.$row->BnRek.')',
                'kode' =>$row->TfANo,
                'ket' => 'Tgl '.tgl($row->TfTgl).'. '.$row->TfKet.','.$row->BnRek.' - Rp.'.rp($row->TfRp),
                'nominal' => ($nom),
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Transfer tidak ditemukan",
                'kode' =>"",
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
                'SpANo' => $row->SpANo,
                'totHrg' => $row->totHrg
            );
        }

    }
        echo json_encode($arr);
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
    }

    function tambah_detail()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->Jm_transfer_keluar_model->insert_detail();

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
            $this->Jm_transfer_keluar_model->update_detail($kondisi);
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
        $row = $this->Jm_transfer_keluar_model->get_giro($this->input->post("giro"));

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
        LEFT JOIN msdept d ON s.DpANo=d.DpKd where s.JmJns='FK'")->row();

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
    $acc = $this->input->post("acc");
    $jm = $this->input->post("JmANo");
    $btn = $this->input->post("btn");
    $q = $this->Jm_transfer_keluar_model->tampil_gm($jm,$acc,$btn);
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
        <span class="seq" style="display:none">'.$i.'</span>
        <input type="hidden" class="inDJmSeq" name="DJmSeq['.$i.']" value="'.$i.'">
        <input type="hidden" class="inAcPKd" name="AcPKd['.$i.']" value="'.$row->AcPKd.'">
        <input type="hidden" class="inDpKd" name="DpKd['.$i.']" value="'.$row->DpKd.'">
        <input type="hidden" class="inkredit" name="kredit['.$i.']" value="'.rp($row->DJmSaldoD).'">
        <input type="hidden" name="debit" value="'.rp($row->DJmSaldoK).'">
        <input type="hidden" name="ketdet" value="'.$row->DJmKet.'">
        <input type="hidden" name="seqdet" value="'.$i.'">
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
                'data' => $this->Jm_transfer_keluar_model->get_by_id(str_replace("-","/",$id)),
                'det'   => $q,
                'ket'    => $ket
            );
            $this->load->view('jm_transfer_keluar/trjuman_pdf', $data);
        } else {
            //$this->Giro_masuk_model->update_print($id);
            $data = array(
                'data' => $this->Jm_transfer_keluar_model->get_by_id($id),
                'det'   => $q,
                'ket'    => $ket
            );
            $html = $this->load->view('jm_transfer_keluar/trjuman_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
        }
    } else {
        redirect(site_url('Jm_transfer_keluar'));
    }
}



}


<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Mutasi_req extends CI_Controller {
    var $tmp_create;
    var $tmp_edit;
    function __construct() {
        parent::__construct();
        $this->load->model('Mutasi_req_model');
        $this->load->model('gudang/Gudang_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');
        cek_session();
        $this->tmp_create = 'mtsr_i';
        $this->tmp_edit   = 'mtsr_e';
    }
    public function index($act = "", $id = "") {
        if(cek_akses('mtsr')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'mutasi_req/search';
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
            'gudang'    => $this->Gudang_model->get_cari(""),
        );
        $this->load->view('template');
        $this->load->view('mutasi_req/trmutasi_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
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
            $totalRec = $this->Mutasi_req_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Mutasi_req_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'mutasi_req/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'data' => $po,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        //load the view
        $this->load->view('mutasi_req/trmutasi_list_ajax', $data, FALSE);
    }
    public function read() {
        $id = $this->input->post('MuANo');
        $row = $this->Mutasi_req_model->get_by_id($id);
        if(sizeof($row)>0 || empty($id)) {
            $row = sizeof($row)>0 ? $row[0] : $row;
            $data = array(
                'button' => 'Read',
                'RMuANo' => isset($row->RMuANo) ? $row->RMuANo : "",
                'RMuTgl' => isset($row->RMuTgl) ? tgl($row->RMuTgl) : "",
                'RMuKet' => isset($row->RMuKet) ? $row->RMuKet : "",
                'GdANo1' => isset($row->GdANo1) ? $row->GdANo1 : "",
                'GdKd1' => isset($row->GdKd1) ? $row->GdKd1 : "",
                'GdNm1' => isset($row->GdNm1) ? $row->GdNm1 : "",
                'GdANo2' => isset($row->GdANo2) ? $row->GdANo2 : "",
                'GdKd2' => isset($row->GdKd2) ? $row->GdKd2 : "",
                'GdNm2' => isset($row->GdNm2) ? $row->GdNm2 : "",
                'RMuLsUsr' => isset($row->RMuLsUsr) ? $row->RMuLsUsr : "",
                'user'  => $this->Log_model->lastuser("trreqmutasi","RMuLsUsr","RMuANo",(isset($row->RMuANo) ? $row->RMuANo : "")),
                'tgl'   =>    isset($row->MuLsUpd) ? $row->MuLsUpd : "",
                'SaNm'  => isset($row->SaNm) ? $row->SaNm : "",
                'RefMu' => isset($row->RefMu) ? $row->RefMu : "",
                'RMDibuatOleh' => isset($row->RMDibuatOleh) ? $row->RMDibuatOleh : "",
                'RMApprvSatu' => isset($row->RMApprvSatu) ? $row->RMApprvSatu : "",
                'RMApprvDua' => isset($row->RMApprvDua) ? $row->RMApprvDua : "",
                'RMApprvTiga' => isset($row->RMApprvTiga) ? $row->RMApprvTiga : "",
                'StsReq' => isset($row->StsReq) ? $row->StsReq : ""
            );
            // echo"<pre>";var_dump($data);die;
            $this->load->view('mutasi_req/trmutasi_read', $data);
        } else {
            echo "notfound";
        }
    }
    public function update() {
        $id = $this->input->post('RMuANo');
        $row = $this->Mutasi_req_model->get_by_id($id);
        if(sizeof($row)>0) {
            $row = $row[0];          
            $data = array(
                'button' => 'Update',
                'action' => site_url('mutasi_req/create_action'),
                'RMuANo' => $row->RMuANo,
                'RMuTgl' => tgl($row->RMuTgl),
                'RMuKet' => $row->RMuKet,
                'GdANo1' => $row->GdANo1,
                'GdKd1' => $row->GdKd1,
                'GdNm1' => $row->GdNm1,
                'GdANo2' => $row->GdANo2,
                'GdKd2' => $row->GdKd2,
                'GdNm2' => $row->GdNm2,
                'RMuLsUsr' => $row->RMuLsUsr,
                'user'     => $this->Log_model->lastuser("trreqmutasi","RMuLsUsr","RMuANo",(isset($row->RMuANo) ? $row->RMuANo : "")),
                'tgl'  =>    isset($row->RMuLsUpd) ? $row->RMuLsUpd : "",
                'SaNm' => $row->SaNm,
                'RefMu' => $row->RefMu
            );
            $w = [
                'ip'    => $this->input->ip_address(),
                'user'  => $this->session->userdata("user_id"),
                'status'=> $this->tmp_edit
            ];
            $this->db->where($w)->delete('tempo');
            $p = $this->db->select('d.*, p.PdNm, p.PdSat, m.MrNm')->where('RMuANo', $row->RMuANo)
            ->join('msprod p', 'p.PdANo=d.PdANo')->join('msmerk m', 'p.MrANo=m.MrANo')
            ->get('detreqmutasi d')->result();
            foreach($p as $k => $v) {
                $det = array(
                    'pdano' => $v->PdANo,
                    'pdnm'  => $v->PdNm,
                    'merk'  => $v->MrNm,
                    'pdsat' => $v->PdSat,
                    'seri'  => $v->PdSeri,
                    'qty'   => $v->DRMuQty,
                    'ip'    => $this->input->ip_address(),
                    'user'  => $this->session->userdata("user_id"),
                    'tgl'   => date('Ymd'),
                    'status' => $this->tmp_edit
                );
                $this->db->insert("tempo", $det);
            }
            $this->load->view('mutasi_req/trmutasi_form', $data);
        } else {
            echo "notfound";
        }
    }
    public function create() {
        $data = array(
            'button' => 'i',
            'action' => site_url('mutasi_req/create_action'),
            'RMuANo' => null,
            'RMuTgl' => date('d/m/Y'),
            'RMuKet' => NULL,
            'GdANo1' => NULL,
            'GdKd1' => NULL,
            'GdNm1' => NULL,
            'GdANo2' => NULL,
            'GdKd2' => NULL,
            'GdNm2' => NULL,
            'RMuLsUsr' => NULL,
            'LsUpd' => date("ymdHi"),
            'user' => null,
            'tgl' =>    null,
            'RMuKonfTgl' => null,
            'RMuKonfUsr' => null,
            'SaNm' => null,
            'RefMu' => null,
        );
        $this->load->view('mutasi_req/trmutasi_form', $data);
    }
    public function create_action() {
        $this->db->trans_start();
        $tgl = substr(tgl_convert($this->input->post('MuTgl')),2,4);
        $MuANo = $this->input->post('RMuANo');
        $user = $this->session->userdata("user_id");
        $ip = $this->input->ip_address();
        $ket = "i";
        if(empty($MuANo) || $MuANo==null) {
            $MuANo = $this->Mutasi_req_model->nourut("PM", $tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }
        $action = $ket=='i' ? $this->tmp_create : $this->tmp_edit;
        if($MuANo!="" && $MuANo!="0" && strlen($MuANo)==15) {
            $this->db->query("DELETE FROM detreqmutasi WHERE RMuANo='$MuANo'");
        }
        $tempo = $this->db->query("SELECT * from tempo WHERE user='$user' and ip='$ip' and status='$action'");
        $seq=1;
        foreach($tempo->result() as $row) {
            $det = array(
                'RMuANo'    => $MuANo,
                'DRMuSeq'   => $seq++,
                'PdANo'     => $row->pdano,
                'PdSeri'    => $row->seri,
                'DRMuQty'   => $row->qty,
            );
            $this->db->insert("detreqmutasi", $det);
        }
        if($ket=="i"){
            $rmtgl = date("YmdHi");
            $rmuser = $user;
            $rmdibuat = date("YmdHi").'-'.$user;
        }else{
            $am_up = $this->db->query("SELECT RMuLsUpd, RMuLsUsr, RMDibuatOleh FROM trreqmutasi WHERE RMuANo = '$MuANo'")->result();
            $rmtgl = $am_up[0]->RMuLsUpd;
            $rmuser = $am_up[0]->RMuLsUsr;
            $rmdibuat = $am_up[0]->RMDibuatOleh;
        }
        $tr = array(
            'RMuANo' => $MuANo,
            'RMuTgl' => tgl_convert($this->input->post('RMuTgl')),
            'GdANo1' => $this->input->post('GdANo1'),
            'GdANo2' => $this->input->post('GdANo2'),
            'StsReq' => $this->input->post('StsReq'),
            'RMuLsUpd' => date("ymdHi"),
            'RMuLsUsr' => $user,
            'RMuKet' => strtoupper($this->input->post('RMuKet')),
            'SaNm'   =>  strtoupper($this->input->post('SaNm')),
            'RMDibuatOleh' => $rmdibuat
        );
        if($ket=="i") {
            $this->Mutasi_req_model->insert($tr);
            $this->Log_model->log("CREATE PERMINTAAN MUTASI ".$MuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
            echo "simpan|".$MuANo;
        } elseif ($ket=="u") {
            $this->Mutasi_req_model->update($MuANo, $tr);
            $this->Log_model->log("EDIT PERMINTAAN MUTASI ".$MuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
            echo "edit|".$MuANo;
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() !== FALSE) {
            $this->db->query("DELETE FROM tempo WHERE user='$user' and ip='$ip' and status='$action'");
        }        
    }
    public function insert_detail($fml=false) {
        $dat = !$fml ? $this->input->post() : $fml;
        $btn = $dat['btn'];
        $act = $btn=='i' ? $this->tmp_create : $this->tmp_edit;
        $seq = (int) $this->input->post('seq');
        $det = array(
            'pdano' => $dat['pdano'],
            'pdnm'  => $dat['pdnm'],
            'merk'  => $dat['merk'],
            'pdsat' => $dat['pdsat'],
            'seri'  => $dat['seri'],
            'qty'   => $dat['qty'],
            'ip'    => $this->input->ip_address(),
            'user'  => $this->session->userdata("user_id"),
            'tgl'   => date('Ymd'),
            'status' => $act,
        );
        if($seq==0) {
            $this->db->insert("tempo", $det);
            echo "simpan";
        } else {
            $this->db->where("PdANo", $dat['pdano']);
            $this->db->where("ip", $this->input->ip_address());
            $this->db->where("user", $this->session->userdata("user_id"));
            $this->db->where("seq", $seq);
            $this->db->update("tempo", $det);
            echo "edit";
        }
    }
    public function insert_detail_fml() {
        $btn    = $this->input->post("btn");
        $id     = $this->input->post("pdano");
        $qty_p  = $this->input->post("qty");
        $dtfml  = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*")
        ->join("msprod b","a.DetPdANo=b.PdANo")
        ->join("msmerk d","b.MrANo=d.MrANo","left")
        ->where("a.PdANo",$id)
        ->get("mspdformula a")->result();
        foreach ($dtfml as $k => $v) {
            $d = [
                'btn'   => $btn,
                'pdano' => $v->PdANo,
                'pdnm'  => $v->PdNm,
                'merk'  => $v->MrNm,
                'pdsat' => $v->PdSat,
                'seri'  => "",
                'qty'   => (int)$v->DetQty * $qty_p
            ];
            $this->insert_detail($d);
        }
        echo "simpan";
    }
    public function hapus_detail() {
        if ($_POST) {
            $this->db->where("PdANo", $this->input->post('kode'));
            $this->db->where("ip", $this->input->ip_address());
            $this->db->where("user", $this->session->userdata("user_id"));
            $this->db->where("seq", $this->input->post("seq"));
            $this->db->delete("tempo");
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    function get_produk_tempo($akses = 'i') {
        if(!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $where = array(
                'ip' => $this->input->ip_address(),
                'user' => $this->session->userdata("user_id"),
                'status' => $akses=='i' ? $this->tmp_create : $this->tmp_edit
            );
            $q = $this->db->get_where("tempo", $where);
            $i = 0;
            foreach ($q->result() as $row) {
                $i++;
                echo '<tr onclick="edit_pd($(this),'.$row->seq.')">
                <td class="text-center">'.$i.'</td>
                <td class="text-center">
                <a href="javascript:void(0);" title="Hapus Produk"
                onclick="hapus_produk($(this),'.$row->seq.')" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>
                </td>
                <td class="text-center">'.$row->pdano.'</td>
                <td>'.$row->pdnm.'</td>
                <td>'.$row->merk.'</td>
                <td class="text-center">'.$row->pdsat.'</td>
                <td>'.$row->seri.'</td>
                <td class="text-right">'.$row->qty.'</td>
                </tr>';
            }
        }
    }
    function update_detail() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("DELETE FROM tempo WHERE 
                user='".$this->session->userdata("user_id")."' 
                and ip='".$this->input->ip_address()."'
                and status='Update'");
            $MuANo = $this->input->post("MuANo");
            $q = $this->db->join("msprod b","a.PdANo=b.PdANo")
            ->join("msmerk c","b.MrANo=c.MrANo")
            ->get_where("detmutasi a",array('a.MuANo' => $MuANo,));
            foreach ($q->result() as $row) {
                $det = array(
                    'pdano' => $row->PdANo,
                    'pdnm'  => $row->PdNm,
                    'merk'  => $row->MrNm,
                    'pdsat'  => $row->PdSat,
                    'seri'  => $row->PdSeri,
                    'qty'   => $row->DMuQty,
                    'ip'    => $this->input->ip_address(),
                    'user'  => $this->session->userdata("user_id"),
                    'tgl'   => date('Ymd'),
                    'status' => "Update",
                );
                $this->db->insert("tempo",$det);
            }
        }
    }
    function get_produk($akses = NULL) {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->db->join("msprod b","a.PdANo=b.PdANo")
            ->join("msmerk c","b.MrANo=c.MrANo")
            ->get_where("detreqmutasi a",array('a.RMuANo' => $this->input->post("RMuANo"),));
            $i = 0;
            foreach ($q->result() as $row) {
                $i++;
                echo '<tr onclick="edit_pd($(this),'.$row->DRMuSeq.')">
                <td class="text-center">'.$i.'</td>';
                if ($akses!="read") {
                    echo '
                    <td class="text-center">
                    <a style="color:#ffff" href="javascript:void(0);" title="Hapus Produk"
                    onclick="hapus_produk($(this),'.$row->DRMuSeq.')" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>
                    </td>';
                }
                echo '
                <td class="text-center"><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdANo.'</a></td>
                <td><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdNm.'</a></td>
                <td>'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td>'.$row->PdSeri.'</td>
                <td class="text-right">'.$row->DRMuQty.'</td>
                </tr>';
            }
        }
    }
    public function delete() {
        $id = $this->input->post("MuANo");
        $row = $this->Mutasi_req_model->get_by_id($id);
        if(count((array) $row)>0) {
            $this->Mutasi_req_model->delete($id);
            $this->Log_model->log("HAPUS PERMINTAAN MUTASI ".$id." DARI GUDANG ".$row->GdKd1." KE ".$row->GdKd2);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    public function apprv_satu(){
        $id = $this->input->post('rmano');
        $data_cek = [
            'RMuANo' => $id
        ];
        $cek = cek_apprv_req_mutasi($data_cek);
        if($cek->RMApprvSatu != "" || $cek->RMApprvSatu != null){
            $msg = [
                'pesan' => 'sdh_approve'
            ];
        }else{
            $data = [
                'RMApprvSatu' => date("YmdHi").'-'.$this->session->userdata("user_id")
            ];
            $update = $this->Mutasi_req_model->approve_mutasi($id, $data);
            if($update){
                $msg = [
                    'pesan' => 'ok'
                ];
            }else{
                $msg = [
                    'pesan' => 'ko'
                ];
            }
        }
        echo json_encode($msg);
    }
    public function apprv_dua(){
        $id = $this->input->post('rmano');
        $data_cek = [
            'RMuANo' => $id
        ];
        $cek = cek_apprv_req_mutasi($data_cek);
        if($cek->RMApprvDua != "" || $cek->RMApprvDua != null){
            $msg = [
                'pesan' => 'sdh_approve'
            ];
        }elseif($cek->RMApprvSatu == "" || $cek->RMApprvSatu == null){
            $msg = [
                'pesan' => 'blm_approve_satu'
            ];
        }else{
            $data = [
                'RMApprvDua' => date("YmdHi").'-'.$this->session->userdata("user_id")
            ];
            $update = $this->Mutasi_req_model->approve_mutasi($id, $data);
            if($update){
                $msg = [
                    'pesan' => 'ok'
                ];
            }else{
                $msg = [
                    'pesan' => 'ko'
                ];
            }
        }
        echo json_encode($msg);
    }
    public function apprv_tiga(){
        $id = $this->input->post('rmano');
        $data_cek = [
            'RMuANo' => $id
        ];
        $cek = cek_apprv_req_mutasi($data_cek);
        if($cek->RMApprvTiga != "" || $cek->RMApprvTiga != null){
            $msg = [
                'pesan' => 'sdh_approve'
            ];
        }elseif($cek->RMApprvSatu == "" || $cek->RMApprvSatu == null){
            $msg = [
                'pesan' => 'blm_approve_satu'
            ];
        }elseif($cek->RMApprvDua == "" || $cek->RMApprvDua == null){
            $msg = [
                'pesan' => 'blm_approve_dua'
            ];
        }else{
            $data = [
                'RMApprvTiga' => date("YmdHi").'-'.$this->session->userdata("user_id")
            ];
            $update = $this->Mutasi_req_model->approve_mutasi($id, $data);
            if($update){
                $msg = [
                    'pesan' => 'ok'
                ];
            }else{
                $msg = [
                    'pesan' => 'ko'
                ];
            }
        }
        echo json_encode($msg);
    }
}
<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Tagihan extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model(array('Tagihan_model', 'Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }
    public function index($act = "", $id = "") {
        if(cek_akses('tt')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'tagihan/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'produk_data'=> NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('tagihan/tt_home', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    public function carisupplier(){
        $url = 'https://supplier.qhomemart.cloud/apisupplier/caritagihan/'.str_replace('/','_',$this->input->post('keyword'));
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $dtTagihanSuplier=json_decode($response);
        $html='<table class="table table-bordered" style="width:100%;">
                    <tr>
                        <th>No. PO</th>
                        <th>Tanggal</th>
                        <th>Kode Supplier</th>
                        <th>Supplier</th>
                        <th>Total PO</th>
                        <th>Ditagihkan</th>
                        <th>ACTION</th>
                    </tr>';
        $dtTagihan='';
        foreach ($dtTagihanSuplier->data as $keyTagihan => $valTagihan) {
            $this->db->select('*');
            $this->db->from('trtagihan');
            $this->db->where(array('POANo'=>$valTagihan->POANo));
            //if($this->db->count_all_results()==0){
                $html .='<tr id="'.md5($valTagihan->POANo).'">
                            <td>'.$valTagihan->POANo.'</td>
                            <td class="text-center">'.$valTagihan->POTgl.'</td>
                            <td class="text-center">'.$valTagihan->SpANo.'</td>
                            <td>'.$valTagihan->SpNm.'</td>
                            <td class="text-right">'.rp($valTagihan->POTot).'</td>
                            <td class="text-right">'.rp($valTagihan->TtDitagih).'</td>
                            <td class="text-center"><button class="btn btn-success" type="button" onclick="perbaikiTagihan(\''.md5($valTagihan->POANo).'\',\''.$valTagihan->POANo.'\')"><i class="fa fa-check"></i></button></td>
                        </tr>';
                //$dtTagihan='1';
            }
        // }
        // if($dtTagihan==''){
        //     $html .='<tr><td colspan="7" style="text-align:center;">Data tidak ada</td></tr>';
        // }
        $html.='</table>';
        echo ($html);
        die();
    }
    public function perbaikan(){
       // die($this->input->post('noPo'));
        // $url = 'http://supplier.qhomemart.cloud/apisupplier/caritagihan/'.$this->input->post('keyword');
        $url = 'http://supplier.qhomemart.cloud/apisupplier/caritagihan/'.str_replace('/','_',$this->input->post('noPo'));
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $dtTagihanSuplier=json_decode($response);
        if(isset($dtTagihanSuplier->status)){
            foreach ($dtTagihanSuplier->data as $keyTagihan => $valTagihan) {
                unset($valTagihan->TtStatus);
                $this->db->insert('trtagihan',$valTagihan);
              //  print_r($valTagihan);die();
            } 
            $respon['status']='Sukses';
        }else{
            $respon['status']='Gagal';
        }
        header('Content-Type: application/json; charset=utf-8');
        print_r(json_encode($respon));
        die();
    }
    public function search($pg=0) {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');
        $start = $page ? $page : $pg;
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        $totalRec = 20;
        if($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Tagihan_model->total_rows($q, $param);
        }
        $order = "DESC";
        if ($this->input->post("desc")=="true") {
            $order = "DESC";
        }else{
            $order = "ASC";
        }
        $tagihan = $this->Tagihan_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'tagihan/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        $data = array(
            'tagihan' => $tagihan,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('tagihan/ajax', $data, FALSE);
    }
    public function read($mode=1) {
        $id = $this->input->post("POANo");
        $id = ($id==null) ? 1 : $id;
        $row = $this->Tagihan_model->get_by_id($id);
        $param['id'] = $id;
        $data = array(
            'button'    => '',
            'action'    => '',
            'mode'      => $mode,
            'POANo'         => isset($row->POANo) ? $row->POANo : "",
            'POTgl'         => isset($row->POTgl) ? tgl($row->POTgl) : date('d/m/Y'),
            'GdANo'         => isset($row->GdANo) ? $row->GdANo : "",
            'GdKd'          => isset($row->GdKd) ? $row->GdKd : "",
            'GdNm'          => isset($row->GdNm) ? $row->GdNm : "",
            'POAlmt'        => isset($row->POAlmt) ? $row->POAlmt : "",
            'POKet'         => isset($row->POKet) ? $row->POKet : "",
            'POKetRefSO'    => isset($row->POKetRefSO) ? $row->POKetRefSO : "",
            'POSopir'       => isset($row->POSopir) ? $row->POSopir : "",
            'POTag'         => isset($row->POTag) ? $row->POTag : "",
            'SpANo'         => isset($row->SpANo) ? $row->SpANo : "",
            'SpNm'          => isset($row->SpNm) ? $row->SpNm : "",
            'SaANo'         => isset($row->PoUsr) ? $row->PoUsr : "",
            'SaNm'          => isset($row->SaNm) ? $row->SaNm : "",
            'status_bm'     => isset($row->status) ? $row->status : "SUDAH BM",
            'POstPj'        => isset($row->POstPj) ? $row->POstPj : "",
            'po_total'      => isset($row->POTot) ? rp($row->POTot) : "",
            'poappusr'      => isset($row->UsrNm) ? $row->UsrNm : "",
            'poapptime'     => isset($row->TtAppStsFin) ? last_tgl($row->TtAppStsFin) : "",
            'TtPO'      => isset($row->TtPO) ? $row->TtPO : "",
            'TtInv'     => isset($row->TtInv) ? $row->TtInv : "",
            'TtSJ'      => isset($row->TtSJ) ? $row->TtSJ : "",
            'TtFP'      => isset($row->TtFP) ? $row->TtFP : "",
            'TtKwitansi'      => isset($row->TtKwitansi) ? $row->TtKwitansi : "",
            'TtBuktiByr'      => isset($row->TtBuktiByr) ? $row->TtBuktiByr : "",
            'TtTgl'     => isset($row->TtTgl) ? last_tgl($row->TtTgl) : "",
            'lastupdate'=> isset($row->TtTgl) ? ($row->TtTgl) : date('ymdHi'),
            'TtLsUsr'   => isset($row->TtLsUsr) ? $this->Log_model->akses_terakhir($row->TtLsUsr) : "",
            'folder'    => isset($row->POANo) ? 'http://supplier.qhomemart.cloud/upload/foto_tagihan/'.str_replace("/", "_", $row->POANo).'/' : "",
            'folderAll'    => isset($row->POANo) ? 'http://supplier.qhomemart.cloud/download/all/'.str_replace("/", "_", $row->POANo).'' : ""
        );
        $this->load->view('tagihan/tt_form', $data);
    }
    function get_detail_po()
    {
        $id = $this->input->post('id');
        $po = $this->Tagihan_model->get_detail_po($id);
        $no = 0;
        foreach ($po as $row) {
            $no++;
            echo '
            <tr>
                <td class="text-center">'.$no.'</td>
                <td class="text-center">'.$row->PdFormula.'</td>
                <td class="text-center">'.$row->PdANo.'</td>
                <td class="text-left">'.$row->PdNm.'</td>
                <td class="text-left">'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td class="text-left">'.$row->PdSeri.'</td>
                <td class="text-center">'.rp($row->DPOPs1).'</td>
                <td class="text-center">'.rp($row->DPOPs2).'</td>
                <td class="text-center">'.rp($row->DPOPs3).'</td>
                <td class="text-right">'.rp($row->DPORp).'</td>
                <td class="text-right">'.rp($row->DPOHrgSatNet).'</td>
                <td class="text-right">'.rp($row->DPOQty).'</td>
                <td class="text-right">'.rp($row->DPOQtyBM).'</td>
                <td class="text-right">'.rp($row->DPOQty*$row->DPOHrgSatNet).'</td>
            </tr>';
        }
    }
    function approve()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }
        $id = $this->input->post('id');
        if ($id!="") {
            $apv = $this->input->post('apv');
            $usr = ['ACC','MD','CC','MK','FIN','DIR'];
            $cek_akses = false;
                        //$stAprove=$this->Tagihan_model->cekAprovePosition($id,$akses);
            foreach ($usr as $akses) {
                //cek dulu hak akses user 
                $ak=getAkses('apvtt'.strtolower($akses));
                if(!empty($ak)){
                    $aksesUser=$ak->akses;
                    /*  
                    1.TAX -> TtAppStsCC - apvttcc
                    2.ACC -> TtAppStsACC - apvttacc
                    3.MD -> TtAppStsMD - apvttmd
                    4.MK -> TtAppStsMK - apvttmk
                    5.FIN -> TtAppStsFin - apvttfin
                    */
                    if($aksesUser=='apvttcc'){
                        if($apv=='2'){
                            $apPosition = $this->Tagihan_model->cekAprovePosition($id, 'TtAppStsACC');
                            if(!empty($apPosition->TtAppStsACC)){
                                $data = [
                                    'status' => 'Peringatan',
                                    'pesan'  => 'Anda tidak diijinkan pending, Karena ACC belum pending.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }else{
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsACC');
                            if(!empty($apPosition->TtAppStsACC)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda tidak diijinkan reject, Karena ACC sudah aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }
                    }elseif($aksesUser=='apvttacc'){//end CC
                        if($apv=='1'){
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsCC');
                            if(empty($apPosition->TtAppStsCC)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda belum bisa melakukan aprove, Karena TAX belum aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }else{
                                if(substr($apPosition->TtAppStsCC,0,1)=='0'){
                                    $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda tidak bisa melakukan aprove, Karena direject TAX.'
                                    ];
                                echo json_encode($data);
                                die();
                                }
                            }
                        }elseif($apv=='2'){
                            $apPosition = $this->Tagihan_model->cekAprovePosition($id, 'TtAppStsMD');
                            if(!empty($apPosition->TtAppStsMD)){
                                $data = [
                                    'status' => 'Peringatan',
                                    'pesan'  => 'Anda tidak diijinkan pending, Karena MD belum pending.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }else{
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsMD');
                            if(!empty($apPosition->TtAppStsMD)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda tidak diijinkan reject, Karena MD sudah aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }
                    }elseif($aksesUser=='apvttmd'){//end ACC
                        if($apv=='1'){
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsACC');
                            if(empty($apPosition->TtAppStsACC)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda belum bisa melakukan aprove, Karena ACC belum aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }else{
                                if(substr($apPosition->TtAppStsACC,0,1)=='0'){
                                    $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda tidak bisa melakukan aprove, Karena direject ACC.'
                                    ];
                                echo json_encode($data);
                                die();
                                }
                            }
                        }elseif($apv=='2'){
                            $apPosition = $this->Tagihan_model->cekAprovePosition($id, 'TtAppStsFin');
                            if(!empty($apPosition->TtAppStsFin)){
                                $data = [
                                    'status' => 'Peringatan',
                                    'pesan'  => 'Anda tidak diijinkan pending, Karena MA belum pending.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }else{
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsMD');
                            if(!empty($apPosition->TtAppStsMD)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda tidak diijinkan reject, Karena MA sudah aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }
                    }elseif($aksesUser=='apvttmk'){//end MD
                        if($apv=='1'){
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsMD');
                            if(empty($apPosition->TtAppStsMD)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda belum bisa melakukan aprove, Karena MD belum aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }elseif($apv=='2'){
                            $apPosition = $this->Tagihan_model->cekAprovePosition($id, 'TtAppStsFin');
                            if(!empty($apPosition->TtAppStsFin)){
                                $data = [
                                    'status' => 'Peringatan',
                                    'pesan'  => 'Anda tidak diijinkan pending, Karena FIN belum pending.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }else{
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsFin');
                            if(!empty($apPosition->TtAppStsFin)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda tidak diijinkan reject, Karena FIN sudah aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }
                    }elseif($aksesUser=='apvttfin'){//end MA
                        if($apv=='1'){
                            $apPosition=$this->Tagihan_model->cekAprovePosition($id,'TtAppStsMK');
                            if(empty($apPosition->TtAppStsMK)){
                                $data = [
                                        'status' => 'Peringatan',
                                        'pesan'  => 'Anda belum bisa melakukan aprove, Karena MA belum aproved.'
                                ];
                                echo json_encode($data);
                                die();
                            }
                        }
                    }
                //  $this->tagihan_model->cekAprovePosition($aksesUser,$id);
                    if (cek_akses("apvtt".strtolower($akses))) {
                        $this->approve_tt($akses,$id,$apv);
                        $cek_akses = true;
                        if($aksesUser=='apvttfin' or $apv=='0'){
                            $curl = curl_init();
                            curl_setopt_array($curl, array(
                            CURLOPT_URL => 'http://supplier.qhomemart.cloud/apisupplier/updatestatus',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'POST',
                            CURLOPT_POSTFIELDS => 'key=suksesmandiri96&poano='.$id.'&status='.($apv=="1"?"Approved":"Rejected").'',
                            CURLOPT_HTTPHEADER => array(
                                'Content-Type: application/x-www-form-urlencoded'
                            ),
                            ));
                            $response = curl_exec($curl);
                            curl_close($curl);
                        }
                    }
                }
            }
            if($apv !="2"){
                $data = [
                    'status' => $cek_akses?'Informasi':'Peringatan',
                    'pesan'  => $cek_akses?'Tagihan berhasil di '.($apv=="1"?"Approve":"Reject"):'Anda tidak punya akses'
                ];
            }else{
                $data = [
                    'status' => $cek_akses?'Informasi':'Peringatan',
                    'pesan'  => $cek_akses?'Tagihan berhasil di '.($apv=="2"?"Pending":""):'Anda tidak punya akses'
                ];
            }           
            echo json_encode($data);
        } else {
            $data = [
                'status' => 'Peringatan',
                'pesan'  => 'Pilih data terlebih dahulu'
            ];
            echo json_encode($data);
        }
    }
    private function approve_tt($usr,$po,$apv)
    {
        if($apv=="0"){
            $this->Tagihan_model->update($po,array('ttDitagih'=>"0"));
        }
        if($apv=="2"){
            $aprove = "";
            $sessionuser = "";
        }else{
            $aprove = $apv."-".date('ymdHi');
            $sessionuser = $this->session->userdata('user_id');
        }
        $data = [
            'POANo'         => $po,
            'TtAppSts'.$usr => $aprove,
            'TtAppUsr'.$usr => $sessionuser,
        ];
        if (!$this->Tagihan_model->is_exist($po)) {
            $this->db->insert('trtagihan_apv',$data);
        } else {
            $this->db->where('POANo',$po)
                ->update('trtagihan_apv',$data);
        }
        $this->Tagihan_model->update($po,array('TtLsUsr'=>$this->session->userdata('user_id')));
    }
    public function uploadbuktibayar(){
        $image_upload_val = array(
            'curl_image_upload'=> new CurlFile($_FILES['file']['tmp_name'], $_FILES['file']['type'], $_FILES['file']['name']),
            'idKB' => $this->input->post('idKB'),
        );
        $ch = curl_init();
        $curl_url = "http://supplier.qhomemart.cloud/apisupplier/prosesbayar";
        curl_setopt($ch, CURLOPT_URL,$curl_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,$image_upload_val); 
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $server_result = json_decode(curl_exec($ch));
        curl_close($ch);
        if($server_result->pesan==true){
            $this->Tagihan_model->update($this->input->post('idKB'),array('TtBuktiByr'=>$server_result->nmFile));
            redirect(base_url('tagihan?sup=1&q='.$this->input->post('idKB').''), 'refresh');
        }else{
            redirect(base_url('tagihan?gup=1'), 'refresh');
        }
        die();
    }
    //function delete tagihan
    public function hapus_tagihan(){
        $this->load->view('template');
        $this->load->view('fungsi/hapus_tagihan');
        $this->load->view('footer');
    }
    public function cari_notagihan()
    {
         if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM trtagihan WHERE POANo LIKE '%".$keyword."%'");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value'         => $row->POANo.' - '.$row->SpANo.' - '.$row->SpNm,
                'no_tagihan' => $row->POANo,
                'nama'      => $row->SpNm,
                'spano'    => $row->SpANo,
                'tagihan' => $row->POTot
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "No Tagihan tidak ditemukan",
                'no_tagihan' => "",
                'nama'      => "",
                'spano'    => "",
                'tagihan' => ""
            );
            echo json_encode($arr);
        }
     }
    }
    public function aksi_hapus_tagihan(){
            //delete tagihan from qhomepro
            $del_tagihanqhome= $this->db->query("DELETE FROM trtagihan WHERE POANo = '".$this->input->post('notagihan')."'");
            if($del_tagihanqhome){
                        //delete tagihan supplier from production db
                 $del_tagihansupp = json_decode(get_api("http://api.qhome.id/qhomeprov2/supplier/hapus_tagihan",['kunci' => 'SuksesMandiri***96','no_tagihan'=>$this->input->post('notagihan')],$this->session->userdata('token'),'POST')); 
                 //delete tagihan supplier from local db
                /*$del_tagihansupp = json_decode(get_api("http://localhost:8080/qhomepro/supplier/hapus_tagihan",['kunci' => 'SuksesMandiri***96','no_tagihan'=>$this->input->post('notagihan')],$this->session->userdata('token'),'POST'));*/
                if($del_tagihansupp = '1'){
                    echo json_encode('ok');
                }else{
                    echo json_encode('error_supp');
                }
            }else{
                echo json_encode('error_qhome');
            }
    }
}
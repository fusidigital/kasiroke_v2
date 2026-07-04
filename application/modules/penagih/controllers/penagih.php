<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');



class Penagih extends CI_Controller

{

    function __construct()

    {

        parent::__construct(); 

        $this->load->model(array('Log_model','Penagih_model')); 

        cek_session();

    }

    public function index($act = null)

    {

        if(cek_akses('so')!='1'){ redirect('home','refresh'); };

        $this->load->library('Ajax_pagination');

        $config['target']      = '#tbl_data';

        $config['base_url']    = base_url().'penagih/search';

        $this->ajax_pagination->initialize($config);

        $new_so_no = $this->Penagih_model->get_new_soID("SO");

        //get the posts data

        $data = array(

            'act'       => $act,

            'so_data'   => NULL,

            'q'         => NULL,

            'pagination'=> NULL,

            'total_rows'=> NULL,

            'start'     => NULL,

            'button'    => 'Simpan Transaksi',

            'action'    => site_url('penagih/create_action/'),

            'SOANo'     => $new_so_no,

            'BSOANo'    => null,

            'SOTgl'     => null,

            'DSOstBL'   => null, 

            'SOKet'     => null,

            'SOValue'   => null,

            'SOTglFnlz' => null,

            'DSOstBL'   => null,

            'DSOstPromo'=> null,

            'SOKetFnlz' => null,

            'SaANo'     => null,

            'SaNm'      => null,

            'CsANo'     => null,

            'CsNm'      => null,

            'CsMbNo'    => null,

            'CsMbNm'    => null,

            'SOAlmt'    => null,

            'terkirim'  => null,

            'totalnilai'    => null,

            'tidakterkirim' => null,

            'CsLimit'       => null,

        );

        $this->load->view('template');

        $this->load->view('penagih/detso_list', $data);

        $this->load->view('footer');

        $this->session->unset_userdata('message');

    }



    public function jatuhtempo()

    {

        $this->index('jatuhtempo');

    }



    public function search($pg=0)

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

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

            $totalRec = 20;

            if ($this->input->post('limit')=="true") {

                $start = 0;

                if ($totalRec > $this->perPage) {

                    $totalRec = $this->perPage;

                }

            }else{

                $totalRec = $this->Penagih_model->total_rows($q, $param);

            }

            $order = "ASC";

            if ($this->input->post('desc')=="true") {

                $order = "DESC";

            }

            $so = $this->Penagih_model->get_limit_data($this->perPage, $start, $q, $param);

            //pagination configuration

            $config['target']      = '#tbl_data';

            $config['keyword']     = '#keyword';

            $config['num_links']   = 10;

            $config['base_url']    = base_url().'penagih/search';

            $config['total_rows']  = $totalRec;

            $config['per_page']    = $this->perPage;

            $this->ajax_pagination->initialize($config);

            //get the posts data

            $data = array(

                'so_data' => $so,

                'q' => $q,

                'pagination' => $this->ajax_pagination->create_links(),

                'total_rows' => $config['total_rows'],

                'start' => $start,

            );

            $this->load->view('penagih/ajax_list', $data, FALSE);

        }

    }



    private function modal_cari_tagpromo($url = '')

    {

        $this->load->library('Ajax_pagination');

        //pagination configuration

        $config['target']      = '#tbl_data_tagpromo';

        $config['keyword']     = '#keyword_tagpromo';

        $config['link_func']   = 'getData_tagpromo';

        $config['base_url']    = base_url().$url;

        $this->ajax_pagination->initialize($config);

        //get the posts data

        $data = array(

            'so_data'      => NULL,

            'q'         => NULL,

            'pagination'=> NULL,

            'total_rows'=> NULL,

            'start'     => NULL,

        );

        return $data;

    }



    public function cari_tagpromo($pg=0)

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $this->load->library('Ajax_pagination');

            $this->load->model('Penagih_model');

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

            $param = array(

                $field[0] => $value[0], 

            );



            for ($i=0; $i < count($field); $i++) { 

                $param[$field[$i]] = $value[$i];

            }

        //total rows count

            $totalRec = 10;

            $tag = $this->Penagih_model->mdl_tag_promodata($this->perPage, $start, $q, $param);

        //pagination configuration

            $config['target']      = '#tbl_data_tagpromo';

            $config['keyword']     = '#keyword_tagpromo';

            $config['link_func']   = 'getData_tagpromo';

            $config['num_links']   = 3;

            $config['base_url']    = base_url().'penagih/cari_tagpromo';

            $config['total_rows']  = $totalRec;

            $config['per_page']    = $this->perPage;

            $this->ajax_pagination->initialize($config);



        //get the posts data

            $data = array(

                'tag_data' => $tag,

                'q' => $q,

                'pagination' => $this->ajax_pagination->create_links(),

                'total_rows' => $config['total_rows'],

                'start' => $start,

            );



        //load the view

            $this->load->view('modal/ajax_list_so_tagpromo', $data, FALSE);

        }

    }



    public function read() {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $id = $this->input->post('SOANo');

            $getid = $this->Penagih_model->get_id_so(str_replace("_","/",$id));

            $kirim = $this->db->query("SELECT Pdano,SUM(DSOQtyKrm*DSOHrgSatNet) AS terkirim,SUM(DSOQty*DSOHrgSatNet) AS totalnilai

                FROM detso WHERE soano='".str_replace("_","/",$id)."'")->row();

            $tidakterkirim = $this->db->query("SELECT Pdano,SUM(DSOHrgSatNet*(DSOQty-DSOQtyKrm)) AS tidakterkirim FROM detso WHERE soano='".str_replace("_","/",$id)."' ")->row();

            

            $row = $this->Penagih_model->get_by_id(str_replace("_","/", isset($getid->SOANo) ? $getid->SOANo: ""));



            $tipebyr = $this->db->query("SELECT m.* FROM mstpbyr m WHERE TBLock!='Y' AND (TBTrans='S' or TBTrans='A')")->result();

            $databank = $this->db->query("SELECT BnNm FROM msbank")->result();



            $data = array(

                'button'    => 'read',

                'BSOANo'    =>  '',

                'SOANo'     => isset($row->SOANo) ? $row->SOANo : "",

                'SOTgl'     => isset($row->SOTgl) ? $row->SOTgl : "",

                'SOTipe'    => isset($row->SOTipe) ? $row->SOTipe : "",

                'SOValue'   => isset($row->SOValue) ? rp($row->SOValue) : "",

                'DSOstBL'   => isset($row->DSOstBL) ? $row->DSOstBL : "",

                'DSOstPromo'=> isset($row->DSOstPromo) ? $row->DSOstPromo : "",

                'SOKet'     => isset($row->SOKet) ? $row->SOKet : "",

                'SOKetFnlz' => isset($row->SOKetFnlz) ? $row->SOKetFnlz : "",

                'SOTglFnlz' => isset($row->SOTglFnlz) ? $row->SOTglFnlz : "",

                'SaANo'     => isset($row->SOSales) ? $row->SOSales : "",

                'SaNm'      => isset($row->SaNm) ? $row->SaNm : "",

                'CsANo'     => isset($row->CsANo) ? $row->CsANo : "",

                'CsNm'      => isset($row->CsNm) ? $row->CsNm : "",

                'SOCsNm'    => isset($row->SOCsNm) ? $row->SOCsNm : "",

                'CsMbNo'    => isset($row->CsMbNo) ? $row->CsMbNo : "",

                'CsMbNm'    => isset($row->CsMbNm) ? $row->CsMbNm : "",

                'SOAlmt'    => isset($row->SOAlmt) ? $row->SOAlmt : "",

                'terkirim'  => isset($kirim->terkirim) ? $kirim->terkirim : "",

                'totalnilai' => isset($kirim->totalnilai) ? $kirim->totalnilai : "",

                'tidakterkirim' => isset($tidakterkirim->totalnilai) ? $tidakterkirim->totalnilai : "",

                'CsLimit'   => isset($row->CsLimit) ? $row->CsLimit : "",

                'data_tipebyr' => $tipebyr,

                'data_bank' => $databank,

                'user'      => $this->Log_model->lastuser("trso","SOLsUsr","SOANo",(isset($row->SOANo) ? $row->SOANo : "")),

                'tgl'       =>    isset($row->SOLsUpd) ? last_tgl($row->SOLsUpd) : "",

                'tagpromo'  => $this->Penagih_model->get_tagpromo(str_replace("_","/",$id)),

                'SOTag'     => isset($row->SOTag) ? $row->SOTag : "",

                'SOHK'      => isset($row->SOHK) ? $row->SOHK : "",

                'SOFP'      => isset($row->SOFP) ? $row->SOFP : "",

                'CsTempo'   => (isset($row->SOTglFnlz) && !empty($row->SOTglFnlz)) ? $this->hitungTempo($row->SOTglFnlz, $row->CsTempo) : ""

            );

            $this->load->view('penagih/detso_read', $data);

        }

    }



    private function hitungTempo($tf, $dt) {

        return date('d/m/Y', strtotime(str_replace('/', '-', tgl($tf)) . "+$dt days"));

    }

    public function create() 

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $tipebyr = $this->db->query("SELECT * FROM mstpbyr WHERE TBLock!='Y' AND (TBTrans='S' or TBTrans='A')")->result();

            $databank = $this->db->query("SELECT BnNm FROM msbank")->result();

            $data1 = $this->modal_cari_tagpromo('penagih/cari_tagpromo');

            $data = array(

                'button' => 'simpan',

                'action' => site_url('penagih/create_action/'),

                'SOANo' => null,

                'BSOANo' => null,

                'SOTgl' => date("Ymd"),

                'DSOstBL' => null, 

                'SOKet' => null,

                'SOValue' => null,

                'SOTglFnlz' =>null,

                'DSOstBL'=> null,

                'DSOstPromo'=> null,

                'SOKet'=> null,

                'SOKetFnlz'=> null,

                'SaANo'=> null,

                'SaNm'=> null,

                'CsANo'=> null,

                'SOCsNm' => null,

                'CsNm'=> null,

                'CsMbNo' => null,

                'CsMbNm'=> null,

                'SOAlmt' => null,

                'terkirim' => null,

                'totalnilai' => null,

                'tidakterkirim' => null,

                'CsLimit'   => null,

                'data_tipebyr' => $tipebyr,

                'data_bank' => $databank,

                'user'  => null,

                'tgl'   => null,

                'SOTag' => null,

                'SOTipe' => "",

                'SOHK' => "",

                'SOFP' => "N",

                'tagpromo' => $this->Penagih_model->get_tagpromo(null)

            );

            $this->load->view('penagih/detso_form', $data);

            $this->load->view('modal/modal_so_tagpromo', $data1); 

        }

    }


    public function update() 

    {

        $id = $this->input->post('SOANo');

        $byr = $this->Penagih_model->get_bayar_so1(str_replace("_","/",$id));

        $row = $this->Penagih_model->get_by_id(str_replace("_","/",$id));

        $kirim = $this->db->query("SELECT Pdano,SUM(DSOQtyKrm*DSOHrgSatNet) AS terkirim,SUM(DSOQty*DSOHrgSatNet) AS totalnilai

            FROM detso WHERE soano='".str_replace("_","/",$id)."'")->row();

        $tidakterkirim = $this->db->query("SELECT Pdano,SUM(DSOHrgSatNet) AS tidakterkirim FROM detso WHERE soano='".str_replace("_","/",$id)."' AND DSOQtyKrm='0'")->row();



        $tipebyr = $this->db->query("SELECT * FROM mstpbyr WHERE TBLock!='Y' AND TBTrans='S'")->result();

        $databank = $this->db->query("SELECT BnNm FROM msbank")->result();



        $data1 = $this->modal_cari_tagpromo('penagih/cari_tagpromo');

        $data = array(

            'button' => 'Update',

            'action' => site_url('penagih/create_action'),

            'SOANo' => set_value('SOANo', $row->SOANo),

            'SOTotByr' => set_value('SOTotByr', $row->SOTotByr),

            'SOTgl' => set_value('SOTgl', $row->SOTgl),

            'SOTipe' => set_value('SOTipe', $row->SOTipe),

            'SOValue' => set_value('SOValue', rp($row->SOValue)),

            'DSOstBL' => set_value('DSOstBL', $row->DSOstBL),

            'DSOstPromo' => set_value('DSOstPromo', $row->DSOstPromo),

            'SOKet' => set_value('SOKet', $row->SOKet),

            'SOKetFnlz' => set_value('SOKetFnlz', $row->SOKetFnlz),

            'SOTglFnlz' => $row->SOTglFnlz,

            'CsANo' => set_value('CsANo', $row->CsANo),

            'CsNm' => set_value('CsNm', $row->CsNm),

            'SOCsNm' => set_value('CsNm', $row->SOCsNm),

            'CsMbNo' => set_value('CsMbNo', $row->CsMbNo),

            'CsMbNm' => set_value('CsMbNm', $row->CsMbNm),

            'SOAlmt' => set_value('SOAlmt', $row->SOAlmt),

            'terkirim' => set_value('terkirim', $kirim->terkirim),

            'totalnilai' => set_value('totalnilai', $kirim->totalnilai),

            'tidakterkirim' => set_value('tidakterkirim', $tidakterkirim->tidakterkirim),

            'CsLimit'   => set_value('CsLimit', $row->CsLimit),

            'user'     => $this->Log_model->lastuser("trso","SOLsUsr","SOANo",(isset($row->SOANo) ? $row->SOANo : "")),

            'tgl' =>    isset($row->SOLsUpd) ? last_tgl($row->SOLsUpd) : "",

            'SOTag' => set_value('SOTag', $row->SOTag),

            'tagpromo' => $this->Penagih_model->get_tagpromo(str_replace("_","/",$id)),

            'data_tipebyr' => $tipebyr,

            'data_bank' => $databank,

            'SOHK' => isset($row->SOHK) ? $row->SOHK : "",

            'SOFP' => isset($row->SOFP) ? $row->SOFP : ""

        );



        $this->load->view('penagih/detso_form', $data);

        $this->load->view('modal/modal_so_tagpromo', $data1);



    }


function get_bayar_id()

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $SOANo = $this->input->post("SOANo");

        echo $this->Penagih_model->get_byr_id($SOANo);

    }

}



function cari_customer(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->get("query",TRUE);

        $data = $this->db->query("SELECT * FROM mscust 

            where CsLock!='Y' and (CsNm like '%".$keyword."%' or CsMbNo like '%".$keyword."%' or CsANo like '%".$keyword."%') limit 20");

            $arr['query'] = $keyword;

            foreach($data->result() as $row){

                $arr['suggestions'][] = array(

                    'value'     => $row->CsNm.' - '.$row->CsANo,

                    'id'        => $row->CsANo,

                    'nama'      => $row->CsNm,

                    'CsAlmt'      => $row->CsAlmt,

                    'CsMbNo'      => $row->CsMbNo,

                    'CsMbNm'      => $row->CsMbNm,

                    'CsLimit'     => $row->CsLimit,  

                );

            }

            if ($data->num_rows()>0) {

                echo json_encode($arr);

        } else { // jika tidak ditemukan

            $arr['suggestions'][] = array(

                'value'     => "Customer tidak ditemukan",

                'id'        => "",

                'nama'      => "",

                'CsMbNo'      => "",

                'CsMbNm'      => "",

                'CsAlmt'      => "",

                'CsLimit'     => "",

            );

            echo json_encode($arr);

        }

    }

}



function cari_member(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->get("query",TRUE);

        $data = $this->db->query("SELECT * FROM mscust 

            where CsLock!='Y' and (CsMbNo like '%".$keyword."%' or CsANo like '%".$keyword."%' or CsTelp like '%".$keyword."%' or CsCP like '%".$keyword."%' or CsCPDua like '%".$keyword."%' ) limit 20");

            $arr['query'] = $keyword;

            foreach($data->result() as $row){

                $arr['suggestions'][] = array(

                    'value'     => $row->CsMbNo."-".$row->CsANo."-".$row->CsTelp."-".$row->CsCP."-".$row->CsCPDua,

                    'id'        => $row->CsANo,

                    'nama'      => $row->CsNm,

                    'CsAlmt'      => $row->CsAlmt,

                    'CsMbNo'      => $row->CsMbNo,

                    'CsMbNm'      => $row->CsMbNm,

                    'CsLimit'     => $row->CsLimit,  

                );

            }

            if ($data->num_rows()>0) {

                echo json_encode($arr);

        } else { // jika tidak ditemukan

            $arr['suggestions'][] = array(

                'value'     => "Member tidak ditemukan",

                'id'        => "",

                'nama'      => "",

                'CsMbNo'      => "",

                'CsMbNm'      => "",

                'CsAlmt'      => "",

                'CsLimit'     => "",

            );

            echo json_encode($arr);

        }

    }

}



function cari(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->get("query",TRUE);

        $data = $this->db->query("SELECT p.PdANo, p.PdNm, m.MrNm, p.PdSat, h.PdHrgPL, p.PdFormula, h.PdHrgJKNet, h.PdHrgJKMinNet, h.PdHrgBeliNet FROM msprod p

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo

            LEFT JOIN mssupp s ON s.SpANo=p.SpANo

            LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo

            where p.PdLock!='Y' and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') limit 20");

            $arr['query'] = $keyword;

            foreach($data->result() as $row){

                $arr['suggestions'][] = array(

                    'value'     => $row->PdANo.' - '.$row->PdNm.' - '.$row->MrNm.' - '.$row->PdSat,

                    'id'        => $row->PdANo,

                    'nama'      => $row->PdNm,

                    'satuan'    => $row->PdSat,

                    'merk'      => $row->MrNm,

                    'pl'        => $row->PdHrgPL,

                    'fml'       => $row->PdFormula,

                    'hjk'       => $row->PdHrgJKNet,

                    'hjkmin'    => $row->PdHrgJKMinNet,

                    'hpp'       => $row->PdHrgBeliNet,

                    'qtykirim'  => 0,

                );

            }

            if ($data->num_rows()>0) {

                echo json_encode($arr);

        } else { // jika tidak ditemukan

            $arr['suggestions'][] = array(

                'value'     => "Produk tidak ditemukan",

                'id'        => "",

                'nama'      => "",

                'satuan'    => "",

                'merk'      => "",

                'pl'        => "0",

                'hjk'       => "0",

                'hjkmin'     => "0",

                'hpp'     => "0",

                'qtykirim'  => 0,

            );

            echo json_encode($arr);

        }

    }

}



function cari_tipe($sup=NULL){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->get("query",TRUE);

        $data = $this->db->query("SELECT * FROM mstpbyr

            where TBLock!='Y' and TBKd like '%".$keyword."%' limit 20");

        $arr['query'] = $keyword;

        foreach($data->result() as $row){

            $arr['suggestions'][] = array(

                'value'     => $row->TBKd.'-'.$row->TBKet,

                'id'        => $row->TBANo,

                'kd'        => $row->TBKd,

                'bank'        => $row->TBKd,

            );

        }

        if ($data->num_rows()>0) {

            echo json_encode($arr);

        } else { // jika tidak ditemukan

            $arr['suggestions'][] = array(

                'value'     => "Tidak ditemukan",

                'id'        => "",

                'kd'        => "",

            );

            echo json_encode($arr);

        }

    }

}



function cari_gir(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->post("REFID");



        $row = $this->db->query("SELECT * FROM trgiro where GiNo like '".$keyword."' 

            and GiJns='M'")->row();



        if (isset($row->GiNo)) {

            if ($row->GiLock == "Y") {

                echo "Giro ".$keyword." sudah di Lock dan tidak dapat digunakan";

            } else {

                $arr = array(

                    'id'        => $row->GiNo,

                    'bank'      => $row->GiNmBank,

                    'idbank'    => $row->BnANo,

                    'ket'       => $row->GiKet,

                    'tgltempo'  => tgl($row->GiTglTmpo),

                    'saldo'     => $row->GiRp-$row->GiUsed,

                );



                echo json_encode($arr);

            }

        } else {

            echo "Giro Masuk ".$keyword." tidak ditemukan";

        }

    }

}



function cari_voc(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->post("REFID");



        $row = $this->db->query("SELECT * FROM trvoucher WHERE VoNo LIKE '".$keyword."'")->row();



        if (isset($row->VoNo)) {

            if (intval($row->VoTglExp) < date("Ymd")) {

                echo "Voucher sudah expired pada tanggal ".$row->VoTglExp;

            } elseif ($row->BSOANo != "") {

                echo "Voucher sudah terpakai untuk pembayaran 

                <a href='".site_url("so?q=".str_replace("/", "_", substr($row->BSOANo, 0, 15)))."' target='_blank'>".$row->BSOANo."</a> ";

            } elseif ($row->VoLock == "Y") {

                echo "Voucher ".$keyword." sudah di Lock dan tidak dapat digunakan";

            } else {

                $arr = array(

                    'id'        => $row->VoNo,

                    'bank'      => "",

                    'idbank'    => "",

                    'tgltempo'  => "",

                    'ket'       => $row->VoKet,

                    'saldo'     => $row->VoRp,

                );

                echo json_encode($arr);

            }

        } else {

            echo "Kode Voucher ".$keyword." tidak ditemukan";

        }

    }

}



function cari_trf(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->post("REFID");



        $row = $this->db->query("SELECT * FROM trtransfer WHERE TfANo LIKE '".$keyword."' AND TfJns='M'")->row();



        if (isset($row->TfANo)) {

            if ($row->TfLock=="Y") {

                echo "Transfer Masuk ".$keyword." sudah di Lock dan tidak dapat digunakan";

            } else {

                $arr = array(

                    'id'        => $row->TfANo,

                    'bank'      => $row->TfNmBank,

                    'idbank'    => $row->BnANo,

                    'tgltempo'  => "",

                    'ket'       => $row->TfKet,

                    'saldo'     => $row->TfRp-$row->TfUsed,

                );



                echo json_encode($arr);

            }

        } else {

            echo "Transfer Masuk ".$keyword." tidak ditemukan";

        }

    }

}



function cari_ret(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $keyword = $this->input->post("REFID");



        $row = $this->db->query("SELECT * from 

            (select a.RJANo,a.RJKet,a.RJRefBSO, SUM(b.DRJQty*b.DRJHrgSatNet) harga,a.RJTglBM from trrjtr a

                LEFT JOIN detrjtr b on a.RJANo=b.RJANo WHERE a.RJANo LIKE '%".$keyword."%'

                UNION ALL

                SELECT a.RJANo,a.RJKet,a.RJRefBSO, SUM(b.DRJQty*b.DRJHrgSatNet) harga,a.RJTglBM FROM trretj a

                INNER JOIN detretj b ON a.RJANo=b.RJANo WHERE a.RJANo LIKE '%".$keyword."%') a

                where a.RJTglBM<>''

                ORDER BY a.RJANo desc

                limit 1")->row();



            if (isset($row->RJANo)) {

                if ($row->RJRefBSO!="") {

                    echo "Retur Jual ".$keyword." tidak dapat digunakan";

                } else {

                    $arr = array(

                        'id'        => $row->RJANo,

                        'bank'      => "",

                        'idbank'    => "",

                        'tgltempo'  => "",

                        'ket'       => $row->RJKet,

                        'saldo'     => $row->harga,

                    );



                    echo json_encode($arr);

                }

            } else {

                echo "Retur ".$keyword." tidak ditemukan";

            }

        }

    }



    function cari_bank(){

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $keyword = $this->input->get("query",TRUE);

            $data = $this->db->query("SELECT * FROM msbank

                where BnLock='N' 

                and BnNm like '%".$keyword."%' 

                or BnRek like '%".$keyword."%'  limit 20");

            $arr['query'] = $keyword;

            foreach($data->result() as $row){

                $arr['suggestions'][] = array(

                    'value'     => $row->BnANo.'-'.$row->BnNm,

                    'id'        => $row->BnANo,

                    'bank'        => $row->BnNm,

                    'rek'        => $row->BnRek,

                );

            }

            if ($data->num_rows()>0) {

                echo json_encode($arr);

            } else { 

                $arr['suggestions'][] = array(

                    'value'     => "Tidak ditemukan",

                    'id'        => "",

                    'bank'        => "",

                    'rek'        => "",

                );

                echo json_encode($arr);

            }

        }

    }



    function tambah_produk()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

         $in = $this->Penagih_model->insert_detso($this->input->post("ket"));

         $this->get_produk_so();

         $this->Log_model->log("TAMBAH DETAIL SO ".$this->input->post("SOANo").", ".$this->input->post("PdANo")." ");

     }

 }





 function tambah_byr()

 {

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $BSOANo = $this->Penagih_model->insert_detbyr();

        $this->get_detbayar();

        $cek_BSOANo = $this->input->post("BSOANo");



        if (trim($cek_BSOANo)!="") {

            $this->Log_model->log("EDIT BAYAR ".$this->input->post("rp").", ".$this->input->post("TBANo").", ".$BSOANo." ");

        } else {

            $this->Log_model->log("TAMBAH BAYAR ".$this->input->post("rp").", ".$this->input->post("TBANo").", ".$BSOANo." ");

        }

    }

}



function get_produk_so($akses = NULL)

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $q = $this->Penagih_model->get_produk_so($this->input->post("SOANo"),$akses);

        $i=0;

        foreach ($q as $row) {

            $i++;

            echo '<tr onclick="edit_pdSO($(this),'.$i.')">';

            echo '<td class="text-center">'.$i.'</td>';

            if ($akses!="read") {

                echo '

                <td class="text-center">

                <a href="javascript:void(0);" title="Hapus Produk SO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>

                </td>';

            }

            $kirim = $row->DSOKirim;

            if ($row->DSOKirim=="I") {

                $kirim = "INDENT";

            }elseif($row->DSOKirim=="K"){

                $kirim = "KIRIM Gudang: ".$row->DSOGdg;

            }elseif($row->DSOKirim=="D"){

                $kirim = "DO AMBIL"." Gudang:"." ".$row->DSOGdg." (".$row->pb.")";

            }elseif($row->DSOKirim=="P"){

                $kirim = "PO by SO";

            }elseif($row->DSOKirim=="B"){

                $kirim = "BWL : ".$row->DSOGdg." ".(isset($row->pb)?$row->pb:"");

            }

            if ($row->DSOPdFml=="N" || $row->DSOPdFml=="") {

                $fml_pd = $row->PdFormula;

            }else{

                $fml_pd = 'Ref : <a target="_blank" href="'.base_url().'produk/?q='.$row->DSOPdFml.'">'.$row->DSOPdFml.'</a>';

            }

            echo '

            <td class="text-center" style="font-size:10px">'.$row->SaNm.'</td>

            <td class="text-center">'.$fml_pd.'</td>

            <td class="text-center">'.$row->PdANo.'</td>

            <td>'.$row->PdNm.'</td>

            <td>'.$row->MrNm.'</td>

            <td class="text-center">'.$row->PdSat.'</td>

            <td>'.$row->PdSeri.'</td>

            <td class="text-center">'.$row->DSOPs1.'</td>

            <td class="text-center">'.$row->DSOPs2.'</td>

            <td class="text-center">'.$row->DSOPs3.'</td>

            <td class="text-center">'.$row->DSORp.'</td>

            <td class="text-right">

            <span class="nett">'.rp($row->DSOHrgSatNet).'</span>

            <span style="display:none" class="hjk">'.$row->DSOHrgSatNet.'</span>

            <span style="display:none" class="hjkmin">'.$row->DSOHjkMin.'</span>

            <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>

            <span class="hbeli" style="display:none">'.$row->DSOHPP.'</span>

            <span class="seq" style="display:none">'.$row->DSOSeq.'</span>

            <span class="qtykirim" style="display:none">'.$row->DSOQtyKrm.'</span>

            <span class="qtyrj" style="display:none">'.$row->DSOQtyRJ.'</span>

            <input type="hidden" class="pdano_formula" name="pdano_formula['.$i.']" value="'.$row->DSOPdFml.'">

            <input type="hidden" class="GdANo" name="GdANo['.$i.']" value="'.$row->GdANo.'">

            <input type="hidden" class="GdNm" name="GdNm['.$i.']" value="'.$row->GdKd.' - '.$row->GdNm.'">

            <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">

            <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">

            <input type="hidden" class="indis1" name="dis1['.$i.']" value="'.$row->DSOPs1.'">

            <input type="hidden" class="indis2" name="dis2['.$i.']" value="'.$row->DSOPs2.'">

            <input type="hidden" class="indis3" name="dis3['.$i.']" value="'.$row->DSOPs3.'">

            <input type="hidden" class="indisrp" name="disrp['.$i.']" value="'.$row->DSORp.'">

            <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DSOHrgSatNet.'">

            <input type="hidden" class="inhjkmin" name="hjkmin['.$i.']" value="'.$row->DSOHjkMin.'">

            <input type="hidden" class="inDSOQty" name="DSOQty['.$i.']" value="'.$row->DSOQty.'">

            <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->DSOHPP.'">

            <input type="hidden" class="inqtykirim" name="qtykirim['.$i.']" value="'.$row->DSOQtyKrm.'">

            <input type="hidden" class="inqtyrj" name="qtyrj['.$i.']" value="'.$row->DSOQtyRJ.'">

            <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DSOSeq.'">

            <input type="hidden" class="inDSOKirim" name="inDSOKirim['.$i.']" value="'.$row->DSOKirim.'">

            <input type="hidden" class="inPB" name="inPB['.$i.']" value="'.$row->pb.'">

            <input type="hidden" class="inDSOGdg" name="inDSOGdg['.$i.']" value="'.$row->DSOGdg.'">

            <input type="hidden" class="inSaANo" name="inSaANo['.$i.']" value="'.$row->DSOSales.'">

            </td>

            <td class="text-right">'.$row->DSOQty.'</span></td>';

            if ($akses=="Update") {

                echo '<td class="text-right">'.$row->DSOQtyKrm.'</td>

                <td class="text-right">'.$row->DSOQtyRJ.'</td>';

            }

            echo '<td class="text-right text-bold">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>

            <td style="font-size:10px">'.$kirim.'</td>

            </tr>';

        }

    }

}



function get_produk_sq($akses = NULL)

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $akses = $this->input->post('aksi');

        $q = $this->Penagih_model->get_produk_sq($this->input->post("SOANo"));

        $i=0;

        $seq = $this->input->post("seq");

        foreach ($q as $row) {

            $i++;

            echo '<tr onclick="edit_pdSO($(this),'.$row->DSOSeq.')">';

            echo '<td class="text-center">'.$i.'</td>';

            if ($akses!="read") {

                echo '

                <td class="text-center">

                <a href="javascript:void(0);" title="Hapus Produk SO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>

                </td>';

            }

            $kirim = $row->DSOKirim;

            if ($row->DSOKirim=="I") {

                $kirim = "INDENT";

            }elseif($row->DSOKirim=="K"){

                $kirim = "KIRIM Gudang: ".$row->DSOGdg;

            }elseif($row->DSOKirim=="D"){

                $kirim = "DO AMBIL"." Gudang:"." ".$row->DSOGdg." (".$row->pb.")";

            }elseif($row->DSOKirim=="P"){

                $kirim = "PO by SO";

            }elseif($row->DSOKirim=="B"){

             $kirim = "BWL : ".$row->DSOGdg." ".$row->pb;

         }

         if ($row->DSOPdFml=="N" || $row->DSOPdFml=="") {

            $fml_pd = $row->PdFormula;

        }else{

            $fml_pd = 'Ref : <a target="_blank" href="'.base_url().'produk/?q='.$row->DSOPdFml.'">'.$row->DSOPdFml.'</a>';

        }

        echo '

        <td class="text-center" style="font-size:10px">'.$row->SaNm.'</td>

        <td class="text-center">'.$fml_pd.'</td>

        <td class="text-center">'.$row->PdANo.'</td>

        <td>'.$row->PdNm.'</td>

        <td>'.$row->MrNm.'</td>

        <td class="text-center">'.$row->PdSat.'</td>

        <td>'.$row->PdSeri.'</td>

        <td class="text-center">'.$row->DSOPs1.'</td>

        <td class="text-center">'.$row->DSOPs2.'</td>

        <td class="text-center">'.$row->DSOPs3.'</td>

        <td class="text-center">'.$row->DSORp.'</td>

        <td class="text-right">

        <span class="nett">'.rp($row->DSOHrgSatNet).'</span>

        <span style="display:none" class="hjk">'.$row->PdHrgJKNet.'</span>

        <span style="display:none" class="hjkmin">'.$row->PdHrgJKMinNet.'</span>

        <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>

        <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>

        <span class="seq" style="display:none">'.$seq.'</span>

        <span class="qtykirim" style="display:none">'.$row->DSOQtyKrm.'</span>

        <span class="qtyrj" style="display:none">'.$row->DSOQtyRJ.'</span>

        <input type="hidden" class="pdano_formula" name="pdano_formula['.$i.']" value="'.$row->DSOPdFml.'">

        <input type="hidden" class="GdANo" name="GdANo['.$i.']" value="'.$row->GdANo.'">

        <input type="hidden" class="GdNm" name="GdNm['.$i.']" value="'.$row->GdKd.' - '.$row->GdNm.'">

        <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">

        <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">

        <input type="hidden" class="indis1" name="dis1['.$i.']" value="'.$row->DSOPs1.'">

        <input type="hidden" class="indis2" name="dis2['.$i.']" value="'.$row->DSOPs2.'">

        <input type="hidden" class="indis3" name="dis3['.$i.']" value="'.$row->DSOPs3.'">

        <input type="hidden" class="indisrp" name="disrp['.$i.']" value="'.$row->DSORp.'">

        <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DSOHrgSatNet.'">

        <input type="hidden" class="inhjkmin" name="hjkmin['.$i.']" value="'.$row->DSOHjkMin.'">

        <input type="hidden" class="inDSOQty" name="DSOQty['.$i.']" value="'.$row->DSOQty.'">

        <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->DSOHPP.'">

        <input type="hidden" class="inqtykirim" name="qtykirim['.$i.']" value="'.$row->DSOQtyKrm.'">

        <input type="hidden" class="inqtyrj" name="qtyrj['.$i.']" value="'.$row->DSOQtyRJ.'">

        <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$seq.'">

        <input type="hidden" class="inDSOKirim" name="inDSOKirim['.$i.']" value="'.$row->DSOKirim.'">

        <input type="hidden" class="inPB" name="inPB['.$i.']" value="'.$row->pb.'">

        <input type="hidden" class="inDSOGdg" name="inDSOGdg['.$i.']" value="'.$row->DSOGdg.'">

        <input type="hidden" class="inSaANo" name="inSaANo['.$i.']" value="'.$row->SOSales.'">

        </td>

        <td class="text-right">'.$row->DSOQty.'</span></td>';

        if ($akses=="Update") {

            echo '<td class="text-right">'.$row->DSOQtyKrm.'</td>

            <td class="text-right">'.$row->DSOQtyRJ.'</td>';

        }

        echo '<td class="text-right text-bold">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>

        <td style="font-size:10px">'.$kirim.'</td>

        </tr>';

        $seq++;

    }

}

}



function cek_diskonp($pdano){



    $this->db->query("SELECT p.PdNm,p.PdANo,t.DcTgl1,t.DcTgl2,t.DcPrs1,t.DcPrs2,t.DcPrs3,t.DcRp FROM msprod p 

        LEFT JOIN detdiscprod d ON d.PdANo=p.PdANo

        LEFT JOIN trdisc t ON t.DcANo=d.DcANo

        WHERE p.PdANo='$pdano' AND t.DcJns='P'")->row();



    return $q; 

}



function cek_diskonm($mrano){



    $this->db->query("SELECT p.MrANo,t.DcTgl1,t.DcTgl2,t.DcPrs1,t.DcPrs2,t.DcPrs3,t.DcRp FROM msprod p 

        LEFT JOIN detdiscmerk d ON d.MrANo=p.MrANo

        LEFT JOIN trdisc t ON t.DcANo=d.DcANo

        WHERE p.MrANo='$mrano' AND t.DcJns='M'")->row();



    return $q; 

}





function promo_link(){

    if (!$this->input->is_ajax_request()) {

       exit('No direct script access allowed');

   } else {

    $pdano = $this->input->post("pdno");

    $query = $this->db

    ->join("trdisc t","t.DcANo=d.DcANo")

    ->join("msprod p","p.PdANo=d.PdANo")

    ->where("d.PdANo",$pdano)

    ->order_by("t.DcTgl2 desc")

    ->get("detdiscprod d");



    foreach ($query->result() as $row) {

       echo '<tr>

       <td class="text-center">'.$row->DcANo.'</td>

       <td class="text-center">'.$row->PdANo.'</td>

       <td class="text-center">'.$row->PdNm.'</td>

       <td class="text-center">'.$row->DcKet.'</td>

       <td class="text-center">'.tgl($row->DcTgl1).'</td>

       <td class="text-center">'.tgl($row->DcTgl2).'</td>

       <td class="text-center">'.$row->DcRp.'</td>

       <td class="text-center">'.$row->DcPrs1.'</td>

       <td class="text-center">'.$row->DcPrs2.'</td>

       <td class="text-center">'.$row->DcPrs3.'</td>

       </tr>';

   }

}

}



function get_detbayar($akses=NULL){

    if (!$this->input->is_ajax_request()) {

     exit('No direct script access allowed');

 } else {

    $SOANo = $this->input->post("SOANo");

    $q = $this->Penagih_model->get_bayar_so($SOANo);

    $i = 0; $t = $f = [];

    foreach ($q as $row) {

        $tot = $row->BSORp-$row->BSOKbl;

        if(in_array($tot, $t)) { $f[] = $tot; }

        $t[] = $tot;

    }



    foreach ($q as $row) {

        if ($row->BSOBiaya>0) {

            $biaya = $row->BSOBiaya/$row->BSORp*100;

        }else{

            $biaya = $row->BSOBiaya;

        }

        $tot = $row->BSORp + $row->BSOBiaya - $row->BSOKbl;

        $green = in_array($tot, $f) ? 'class="success"' : '';



        echo '<tr '.$green.' onclick="read_byr($(this))">

        <td class="text-center">'.$row->BSOANo.'</td>

        <td class="text-center">'.$row->BSOFP.'</td>

        <td class="text-center">'.tgl($row->BSOTgl).'</td>

        <td class="text-center" style="display:none;">'.$row->BSODP.'</td>

        <td class="text-center">

        <span class="tipe"> '.$row->TBKd.' </span>

        <span class="id_tipe" style="display:none;">'.$row->TBANo.'</span>

        <span class="user" style="display:none;">'.$row->UsrKd.'</span>

        <span class="tgl" style="display:none;">'.last_tgl($row->BSOLsUpd).'</span>

        <input type="hidden" class="inBSOANo" name="BSOANo['.$i.']" value="'.$row->BSOANo.'">

        <input type="hidden" class="inBSOFP" name="BSOFP['.$i.']" value="'.$row->BSOFP.'">

        <input type="hidden" class="inBSOTgl" name="BSOTgl['.$i.']" value="'.tgl($row->BSOTgl).'">

        <input type="hidden" class="inTBANo" name="TBANo['.$i.']" value="'.$row->TBANo.'">

        <input type="hidden" class="injenis" name="jenis['.$i.']" value="'.$row->TBJenis.'">

        <input type="hidden" class="inBSORefNo" name="BSORefNo['.$i.']" value="'.$row->BSORefNo.'">

        <input type="hidden" class="inBSOBank" name="BSOBank['.$i.']" value="'.$row->BSOBank.'">

        <input type="hidden" class="inBSOKet" name="BSOKet['.$i.']" value="'.$row->BSOKet.'">

        <input type="hidden" class="inBSORp" name="BSORp['.$i.']" value="'.$row->BSORp.'">

        <input type="hidden" class="inBSOKbl" name="BSOKbl['.$i.']" value="'.$row->BSOKbl.'">

        <input type="hidden" class="inBSOBiaya" name="BSOBiaya['.$i.']" value="'.$row->BSOBiaya.'">

        <input type="hidden" class="inBSOLsUpd" name="BSOLsUpd['.$i.']" value="'.$row->BSOLsUpd.'">

        <input type="hidden" class="inBSOLsUsr" name="BSOLsUsr['.$i.']" value="'.$row->BSOLsUsr.'">

        </td>

        <td class="text-center">'.$row->BSORefNo.'</td>

        <td class="text-center">'.$row->BSOBank.'</td>

        <td class="text-left">'.$row->BSOKet.'</td>

        <td class="text-right">'.rp($row->BSORp).'</td>

        <td class="text-right">'.rp($row->BSOKbl).'</td>

        <td class="text-right">'.($biaya).'</td>

        <td class="text-right text-bold">'.rp($tot).'</td>

        </tr>';

        $i++;

    }

}

}



function tblcari_produk(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $query = $this->db->query("SELECT PdSeri AS seri,GdANo AS gd,

            IFNULL((SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0)-IFNULL((SELECT QtyAwal+QtyUpdate FROM trstok WHERE GdANo='0000' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0)

                FROM trstok WHERE PdANo='00111323' AND GdANo<>'0000' AND PdSeri=seri GROUP BY PdSeri),0) AS total,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS booking,



            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0001' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G01,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0002' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G02,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0003' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G03,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0004' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G04,



            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0005' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G05,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0006' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G06,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0007' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G07,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk01' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G08,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk02' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G09,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk03' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G10,

            IFNULL((SELECT SUM(`QtyAwal`+`QtyUpdate`) FROM `trstok` WHERE `GdANo`='yk04' AND PdANo='00000032' AND PdSeri=seri GROUP BY PdSeri),0) AS G11,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk05' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G12,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk06' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G131,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk07' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G14,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk08' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G15,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk09' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G16,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk10' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G17,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk11' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G18,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk12' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G19,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk13' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G20,

            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk14' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G21



            FROM trstok WHERE PdANo='00111323' GROUP BY PdSeri")->result();



        foreach ($query as $stk){

            echo'<tr>

            <td style="font-size:12px">'.$stk->seri.'</td>

            <td style="font-size:12px">'.$stk->total.'</td>

            <td style="font-size:12px">'.$stk->booking.'</td>

            <td style="font-size:12px">'.$stk->G10.'</td>

            <td style="font-size:12px">'.$stk->G11.'</td>

            <td style="font-size:12px">'.$stk->G12.'</td>

            <td style="font-size:12px">'.$stk->G131.'</td>

            <td style="font-size:12px">'.$stk->G14.'</td>

            <td style="font-size:12px">'.$stk->G15.'</td>

            <td style="font-size:12px">'.$stk->G16.'</td>

            <td style="font-size:12px">'.$stk->G17.'</td>

            <td style="font-size:12px">'.$stk->G18.'</td>

            <td style="font-size:12px">'.$stk->G19.'</td>

            <td style="font-size:12px">'.$stk->G20.'</td>

            <td style="font-size:12px">'.$stk->G21.'</td>

            </tr>';

        }

    }



}



function hapus_byr()

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $BSOANo = $this->input->post("BSOANo");

        $so = $this->input->post("BSOANo");

        if ($so!="" && $so!="0") {

            $this->Penagih_model->delete_byr($BSOANo);

            $this->get_detbayar();

            $this->Log_model->log("HAPUS BAYAR ".$this->input->post('BSOANo')." ");

        }

    }

}



//Hapus detail so

function hapus_produk()

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $so = $this->input->post("SOANo");

        if ($so!="" && $so!="0") {

            $kondisi = array(

                'SOANo' => $this->input->post("SOANo"),

                'PdANo' => $this->input->post("PdANo"),

                'DSOSeq'=> $this->input->post("seq")

            );

            $this->Penagih_model->delete_detso($kondisi); 

        }       

    }

}

#end of ajax

function pdf($id = NULL,$ket = NULL){

    if ($id!=NULL) {

        if ($ket=='cek') {

            $data = array(

                'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

                'SO_pd'  => $this->Penagih_model->get_produk_so(str_replace("_","/",$id)),

                'ket'    => $ket,

                'bayar'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            );

            $this->Penagih_model->update_print(str_replace("-","/",$id));

            $this->load->view('penagih/so_pdf', $data);

        } else {

            $this->Penagih_model->update_print(str_replace("-","/",$id));

            $data = array(

                'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

                'SO_pd'  => $this->Penagih_model->get_produk_so(str_replace("_","/",$id)),

                'ket'    => $ket,

                'bayar'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            );

            $html = $this->load->view('penagih/so_pdf', $data, TRUE);

            $this->load->library('pdf');

            $pdf = $this->pdf->load();

            $pdf->WriteHTML($html);

            $pdf->Output();

        }

    } else {

        redirect(site_url('so'));

    }

}





function faktur_pembayaran($id = NULL, $ket = null){

    if ($id!=NULL) {

        $data = array(

            'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

            'SO_pd'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            'ket'    => $ket,

        );

        $this->load->view('penagih/cetak_pembayaran', $data);

    } else {

        redirect(site_url('so'));

    }

}



function faktur_pajak($id = NULL){

    if ($id!=NULL) {

        $data = array(

            'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

            'SO_pd'  => $this->Penagih_model->get_produk_so(str_replace("_","/",$id)),

            'bayar'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            'ket'    => null,

        );

        $this->load->view('penagih/faktur', $data);

    } else {

        redirect(site_url('so'));

    }

}



function faktur($id = NULL){

    if ($id!=NULL) {

        $data = array(

            'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

            'SO_pd'  => $this->Penagih_model->get_produk_so(str_replace("_","/",$id)),

            'bayar'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            'ket'    => null,

        );

        $this->load->view('penagih/faktur', $data);

    } else {

        redirect(site_url('so'));

    }

}



function cetak_qr($so){

    $this->load->library('ciqrcode');

    header("Content-Type: image/png");



    $params['data'] = str_replace("_","/",$so);

    $params['level'] = 'H';

    $params['size'] = 3;

    

    $this->ciqrcode->generate($params);

}



function cetak_struk($id = NULL){

    if ($id!=NULL) {

        $data = array(

            'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

            'SO_pd'  => $this->Penagih_model->get_produk_so(str_replace("_","/",$id)),

            'data_byr'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            'tgl_bayar' => $this->Penagih_model->get_bayar(str_replace("_","/",$id)),

        );

        $this->load->view('penagih/cetak_struk', $data);

    } else {

        redirect(site_url('so'));

    }

}



function cetak_struk_m($id = NULL){

    if ($id!=NULL) {

        $data = array(

            'SOdata' => $this->Penagih_model->get_by_id(str_replace("_","/",$id)),

            'SO_pd'  => $this->Penagih_model->get_produk_so(str_replace("_","/",$id)),

            'data_byr'  => $this->Penagih_model->get_bayar_so(str_replace("_","/",$id)),

            'tgl_bayar' => $this->Penagih_model->get_bayar(str_replace("_","/",$id)),

        );

        $this->load->view('penagih/cetak_struk_m', $data);

    } else {

        redirect(site_url('so'));

    }

}



function cetak()

{

    if (!$this->input->is_ajax_request()) {

     exit('No direct script access allowed');

 } else {

    $user = $this->db->query("select * from msuserid where UsrANo='".$this->session->userdata("user_id")."'")->row();



    echo'

    <div class="kiri">

    <h3 class="span1"><b>SALES ORDER (SO)</b></h3>

    <h5>'.$this->input->post("soano").'</h5>

    </div>

    <div class="right">

    <p class="span1">['.$user->UsrNm.', '.date('d/m/Y H:i').']</p>

    <h3 class="red span1 font14">PT BANGUNAN JAYA MANDIRI</h3>

    <h4 class="red span1">YOGYAKARTA</h4>

    </div>



    <table class="tabel">

    <thead>

    <tr class="garis-atas garis-bawah">

    <td><b>Kode</b></td>

    <td><b>Deskripsi</b></td>

    <td><b>KW </b></td>

    <td><b>Merk</b></td>

    <td><b>Harga</b></td>

    <td><b>Disc.</b></td>

    <td><b>Harga satuan</b></td>

    <td><b>Qty</b></td>

    <td><b>Satuan</b></td>

    <td><b>Total</b></td>

    </tr>

    </thead>

    <tbody>';

    $so = $this->db->query("SELECT * FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        where t.SOANo='".$this->input->post("soano")."' ORDER BY d.DSOSeq ASC");

    foreach ($so->result() as $data) {

        echo '

        <tr>

        <td>'.$data->PdANo.'</td>

        <td>'.$data->PdNm.'</td>

        <td>'.$data->PdKw.'</td>

        <td>'.$data->MrNm.'</td>

        <td>'.rp($data->DSOHrgSatNet).'</td>

        <td>'.rp($data->DSOHrgSatNet).'%</td>

        <td>'.$data->DSOQty.'</td>

        <td>'.$data->PdSat.'</td>

        <td>'.rp($data->DSOQty*$data->DSOHrgSatNet).'</td>

        </tr>';

    }



    echo '<tr class="garis-atas">

    <td colspan=8>Pembayaran</td>

    </tr>';

    echo '</tbody>

    </table>';

}

}



function delete_tag(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $so = $this->input->post("SOANo");

        if ($so!="" && $so!="0") {

            $kondisi = array(

                'SOANo' => $this->input->post("SOANo"),

                'TgANo' => $this->input->post("tgano"),

            );

            $aksi = $this->Penagih_model->delete_tag($kondisi);

            if ($aksi) {

                echo "OK";

            }else{

                echo "notfound";

            }

        }

    }

}



function ambil_tag(){

    $i=0;

    $tagpromo = $this->Penagih_model->get_tagpromo(str_replace("_","/",$this->input->post("SOANo")));

    foreach ($tagpromo as $row){

        $i++;

        echo '<tr>

        <td width="60">

        <a href="javascript:void(0);" title="Hapus Tag SO" onclick="hapus_tagpromo($(this))" class="btn btn-danger btn-xs"><i class="fa fa-trash-o"></i></a>

        <a href="'.site_url('tagpromo?q=').$row->TgANo.'" class="btn btn-default btn-xs" target="_blank"><i class="fa fa-link"></i></a>

        <input type="hidden" class="inTag" name="TgANo[]" value="'.$row->TgANo.'">

        </td>

        <td>'.$row->TgNm.'</td>

        </tr>';

    }

}



function ambil_total(){

    $row = $this->db->query("SELECT SUM(d.DSOHrgSatNet*d.DSOQty) AS total,SUM(d.DSOHrgSatNet*d.DSOQtyKrm) kirim,SUM(d.DSOHrgSatNet*(d.DSOQty-d.DSOQtyKrm)) blmkirim FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        WHERE d.SOANo='".$this->input->post("SOANo")."'")->row(); 

    // $row = $this->db->query("SELECT a.soano,SUM(totalso) totalso,SUM(total) totalkirim,SUM(totaldo) totaldo FROM 

    //     (SELECT a.SOANo, a.DSOQty*a.DSOHrgSatNet totalso, a.DSOQtyKrm*a.DSOHrgSatNet total, SUM(IFNULL(b.DDOQty,0))*a.DSOHrgSatNet totaldo FROM detso a

    //     LEFT JOIN detdo b ON a.SOANo=LEFT(b.DOANo,15) AND a.DSOSeq=b.DDOSeq AND a.PdANo=b.PdANo

    //     WHERE a.SOANo='".$this->input->post("SOANo")."'

    //     GROUP BY a.PdANo, a.DSOSeq) a")->row(); 



    $arr[] = array(

        'kirim' => rp($row->kirim),

        'blmkirim' => rp($row->total - $row->kirim),

        'total' => rp($row->total),

    );

    echo  json_encode($arr);

}

function get_point(){

    $row = $this->db->query("SELECT SUM(d.DSOHrgSatNet*d.DSOQty) AS total FROM  detso d

        WHERE d.SOANo='".$this->input->post("SOANo")."'

        and d.DSOHrgSatNet>d.DSOHPP")->row();

    

    if ((float) $row->total>100000) {

        $point = floor($row->total/100000);

    }else{

     $point =0;

 }

 echo $point;

}



function otorisasi_tdp(){

    $query = $this->db->select('u.*,a.UsrGrpAkses')

    ->where('u.UsrKd', $this->input->post('user'))

    ->where('u.UsrPswd', $this->input->post('pass'))

    ->where('a.UsrGrpAkses','aptdp')

    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')

    ->get('msuserid u');



    if ($query->num_rows()==1){   

        $arr[] = array(

            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',

            'akses' => $query->row()->UsrGrpAkses,

            'cek' => '1',

        );

        $this->Log_model->log("APROVAL SO TDP ".$this->input->post('SOANo')." - ".$this->input->post('user')."");

        echo  json_encode($arr);



    }else{

        $arr[] = array(

            'pesan' => 'Login gagal, Akses ditolak',

            'akses' => '',

            'cek' => '0',

        );

        echo json_encode($arr);

    }

}



function otorisasi_hpp(){

    $query = $this->db->select('u.*,a.UsrGrpAkses')

    ->where('u.UsrKd', $this->input->post('user'))

    ->where('u.UsrPswd', $this->input->post('pass'))

    ->where('a.UsrGrpAkses','apso2')

    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')

    ->get('msuserid u');



    if ($query->num_rows()==1){   

        $arr[] = array(

            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',

            'akses' => $query->row()->UsrGrpAkses,

            'cek' => '1',

        );

        $this->Log_model->log("APROVAL SO DIBAWAH HPP ".$this->input->post('SOANo')." - ".$this->input->post('user')."");

        echo  json_encode($arr);

    }else{

        $arr[] = array(

            'pesan' => 'Login gagal',

            'akses' => '',

            'cek' => '0',

        );

        echo json_encode($arr);

    }

}



function otorisasihjk(){

    $query = $this->db->select('u.*,a.UsrGrpAkses')

    ->where('u.UsrKd', $this->input->post('user'))

    ->where('u.UsrPswd', $this->input->post('pass'))

    ->where('a.UsrGrpAkses','apso3')

    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')

    ->get('msuserid u');



    if ($query->num_rows()==1){   

        $arr[] = array(

            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',

            'akses' => $query->row()->UsrGrpAkses,

            'cek' => '1',

        );

        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");

        echo  json_encode($arr);



    }else{

        $arr[] = array(

            'pesan' => 'Login gagal',

            'akses' => '',

            'cek' => '0',

        );

        echo json_encode($arr);

    }

    die();

}



function otorisasi(){

    $query = $this->db->select('u.*,a.UsrGrpAkses')

    ->where('u.UsrKd', $this->input->post('user'))

    ->where('u.UsrPswd', $this->input->post('pass'))

    ->where('a.UsrGrpAkses','apso1')

    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')

    ->get('msuserid u');



    if ($query->num_rows()==1){   

        $arr[] = array(

            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',

            'akses' => $query->row()->UsrGrpAkses,

            'cek' => '1',

        );

        $this->Log_model->log("APROVAL SO DIBAWAH HJK MIN ".$this->input->post('SOANo')." - ".$this->input->post('user')."");

        echo  json_encode($arr);



    }else{

        $arr[] = array(

            'pesan' => 'Login gagal',

            'akses' => '',

            'cek' => '0',

        );

        echo json_encode($arr);

    }

}



function ubah_cus(){

  $user = $this->session->userdata("user_id");

  $data = array(

      'CsNm'       => $this->input->post("CsNm"),

      'CsAlmt'       => $this->input->post("CsAlmt"),

      'CsMbNo'       => $this->input->post("CsMbNo"),

      'CsMbNm'       => $this->input->post("CsMbNm"),

      'CsLsUpd'       => date('ymdHis'),

      'CsLsUsr'       => $user,

  );

  $this->db->where('CsANo', $this->input->post("no"));

  $this->db->update('mscust', $data);

}



function simpan_tagpromo()

{

  $data = array(

      'SOANo'   =>  $this->input->post("SOANo"),

      'TgANo'   =>  $this->input->post("TgANo"),

  );

  $this->db->insert('trsotagpromo',$data);

}



function cek_pengiriman()

{

    $SOANo = $this->input->post("SOANo");

    $PdANo = $this->input->post("PdANo");

    $DDOSeq = $this->input->post("DDOSeq");



    $row = $this->db->query("SELECT SUM(DDOQty) qtykirim FROM

        (SELECT SUM(DDOQty) DDOQty FROM detdo a WHERE LEFT(a.DOANo,15)='$SOANo' AND a.DDOSeq='$DDOSeq' AND a.PdANo='$PdANo'

            UNION ALL

            SELECT SUM(DPOQty) DDOQty FROM detporefso a WHERE LEFT(a.PSANo,15)='$SOANo' AND a.DPSSeq='$DDOSeq' AND a.PdANo='$PdANo') a")->row();

    $qty = isset($row->qtykirim) ? $row->qtykirim : "0";

    echo $qty;

}



public function cek_faktur()

{

    $soano = $this->input->post("SOANo");

    $data = $this->db->query("SELECT NoFaktur FROM detdo 

        WHERE LEFT(doano,15)='$soano'

        AND (NoFaktur!='' OR NoFaktur IS NOT NULL)")->row();

    if (isset($data->NoFaktur)) {

        if ($data->NoFaktur==NULL || $data->NoFaktur=="") {

            echo "N";

        } else {

            echo "Y";

        }

    } else {

        echo "N";

    }

}



}
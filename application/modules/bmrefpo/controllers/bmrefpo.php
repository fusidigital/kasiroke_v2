<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Bmrefpo extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Bmrefpo_model','Log_model'));
        cek_session();
    }
    public function index($act=null, $id=null)
    {
        if(cek_akses('bm')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'bmrefpo/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('bmrefpo/bmrefpo_list', $data);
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
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
                //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec>$this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Bmrefpo_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Bmrefpo_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'bmrefpo/search';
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
        $this->load->view('bmrefpo/bmrefpo_list_ajax', $data, FALSE);
    }
    private function modal_cari_po($url = '')
    {
        $this->load->library('Ajax_pagination');
                //pagination configuration
        $config['target']      = '#tbl_data_po';
        $config['keyword']     = '#keyword_po';
        $config['link_func']   = 'getData_po';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'po_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }
    function cari_po($pg = 0)
    {   
        $this->load->model('po/po_model');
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
        $param['statusApv']='no';
        $order = "ASC";
        if ($this->input->post('mdl_desc')=="true") {
            $order = "DESC";
        }
        
        //total rows count
        $totalRec = $this->po_model->mdl_total_rows($q, "N",  $param,'bmrefpo');
        $Po = $this->po_model->mdl_get_limit_data($this->perPage, $start, $q, "N", $param, $order,'bmrefpo');
                //pagination configuration
        $config['target']      = '#tbl_data_po';
        $config['keyword']     = '#keyword_po';
        $config['link_func']   = 'getData_po';
        $config['base_url']    = base_url().'bmrefpo/cari_po';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'po_data' => $Po,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
                //load the view
        $this->load->view('modal/ajax_list_po', $data, FALSE);
        
    }
    public function read()
    {
        $id = $this->input->post("BMANo");
        $row = $this->Bmrefpo_model->get_by_id($id);
        $data = array(
            'button'    => 'Read',
            'BMANo'     => isset($row->BMANo) ? $row->BMANo : "",
            'BMTgl'     => isset($row->BMTgl) ? tgl($row->BMTgl) : "",
            'BMKet'     => isset($row->BMKet) ? $row->BMKet : "",
            'GdANo'     => isset($row->GdANo) ? $row->GdANo : "",
            'BMSJSupp'  => isset($row->BMSJSupp) ? $row->BMSJSupp : "",
            'GdKd'      => isset($row->GdKd) ? $row->GdKd : "",
            'GdNm'      => isset($row->GdNm) ? $row->GdNm : "",
            'bmsts'     => isset($row->sts) ? $row->sts : "",
            'POANo'     => isset($row->POANo) ? $row->POANo : "",
            'POTgl'     => isset($row->POTgl) ? tgl($row->POTgl) : "",
            'POKonsy'   => isset($row->POKonsy) ? $row->POKonsy : "",
            'spano'     => isset($row->SpANo) ? $row->SpANo : "",
            'spnm'      => isset($row->SpNm) ? $row->SpNm : "",
            'POKet'     => isset($row->POKet) ? $row->POKet : "",
            'user'      => $this->Log_model->lastuser('trbmrefpo','BMLsUsr','BMANo',str_replace("_","/",$id)),
            'tgl'       => isset($row->BMLsUpd) ? last_tgl($row->BMLsUpd) : "",
        );
        $this->load->view('bmrefpo/bmrefpo_read', $data);
    }
    public function create($po=NULL) 
    {
        if ($po!="" && !$this->input->is_ajax_request()) {
            $this->index("create",$po);
        } else {
            $data1 = $this->modal_cari_po('bmrefpo/cari_po');
            $poano = $po!=NULL?str_replace("_", "/", $po):NULL;
            $data = array(
                'button'    => 'Simpan',
                'BMANo'     => NULL,
                'BMTgl'     => date("d/m/Y"),
                'BMTglSj'     => date("d/m/Y"),
                'BMKet'     => NULL,
                'GdANo'     => NULL,
                'BMSJSupp'  => NULL,
                'GdKd'      => NULL,
                'GdNm'      => NULL,
                'bmsts'     => NULL,
                'POANo'     => $poano,
                'POTgl'     => NULL,
                'spano'     => NULL,
                'spnm'      => NULL,
                'POKet'     => NULL,
            );
            $this->load->view('bmrefpo/bmrefpo_form', $data);
            $this->load->view('modal/modal_cari_po', $data1); 
        }
    }
    public function create_action()
    {
        $user = $this->session->userdata("user_id");
        $bmano = $this->input->post('BMANo');
        $pdno = $this->input->post('pdbm');
        $pdseq = $this->input->post('pdseq');
        $pdseri = $this->input->post('pdseri_bm');
        $pdseri_lama = $this->input->post('pdseri_lama');
        $qtybm_lama = $this->input->post('qtybm_lama');
        $qtybm = $this->input->post('qtybm');
        $poano = $this->input->post('POANo');
        $GdANo = $this->input->post('GdANo');
        $GdANo_vir = $this->input->post('GdANo_vir');
        $nett = $this->input->post('nett');
        $faktur = $this->input->post('faktur');
        $SpKonsy = $this->input->post('SpKonsy');
        $tr = array(
            'BMANo' => $bmano,
            'BMTgl' => tgl_convert($this->input->post("bm_tgl")),
            'BMTglSj' => tgl_convert($this->input->post("BMTglSj")),
            'BMKet' => $this->input->post('BMKet'),
            'GdANo' => $this->input->post('GdANo'),
            'GdANo_BM' => $this->input->post('GdANo_vir'),
            'BMSJSupp' => $this->input->post('BMSJSupp'),
            'BMCekInt' => 0,
            'BMPrint' => 0,
            'BMLsUpd' => date("ymdHi"),
            'id_cabang' => $this->session->userdata("id_cabang"),
            'BMLsUsr' => $user,
        );
        if ($bmano!='0' && trim($bmano)!='') {
            $this->db->query("DELETE FROM detbmrefpo WHERE BMANo='$bmano' and DBMQty='0'");
        }
        for ($i=0; $i < count($pdno); $i++) {
            if ($qtybm[$i]!=$qtybm_lama[$i] || $pdseri[$i]!=$pdseri_lama[$i]) {
                if ($bmano!='0' && $bmano!='') {
                    $this->db->delete("detbmrefpo",array('BMANo' => $bmano, 'PdANo' => $pdno[$i], 'DBMSeq' => $pdseq[$i]));
                }
                //insert detbm
                if ($qtybm[$i]>0) {
                    $data = array(
                        'BMANo'     => $bmano, 
                        'DBMSeq'    => $pdseq[$i], 
                        'PdANo'     => $pdno[$i], 
                        'PdSeri'    => $pdseri[$i], 
                        'DBMQty'    => $qtybm[$i],
                        'DBMQtyMutasi' => "0",
                    );
                    $this->db->insert("detbmrefpo",$data);
                    // insert bl
                    if ($SpKonsy!="Ya") {
                        $databl = array(
                            'BLANo'     => $bmano,
                            'DBLSeq'    => $pdseq[$i],
                            'PdANo'     => $pdno[$i],
                            'DBLQty'    => $qtybm[$i],
                            'DBLTotAdj' => "0",
                            'DBLHarga' => $nett[$i],
                            'DBLTotNet' => ($nett[$i] * $qtybm[$i]),
                            'DBLFaktur'  => (isset($faktur[$i])?$faktur[$i]:""),
                            'DBLDPP'    => (str_replace(",", "", $nett[$i])/1.11),
                        ); 
                        $this->db->insert("detbl", $databl);
                    }
                }
                //update qtybm tabel detpo
                $upqty = $qtybm[$i] - $qtybm_lama[$i];
                if ($upqty!=0) {
                    $this->db->query("UPDATE detpo SET DPOQtyBM=DPOQtyBM+(".$upqty.")
                        WHERE POANo='".$poano."' AND PdANo='".$pdno[$i]."' AND DPOSeq='".$pdseq[$i]."'");
                }
                //update jika ada perubahan seri
                if ($pdseri[$i]!=$pdseri_lama[$i]) {
                    //update stok seri lama
                    $this->db->query("UPDATE trstok SET QtyAwal=QtyAwal-(".($qtybm_lama[$i]).") 
                        WHERE GdANo='".$GdANo."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri_lama[$i]."'");
                    //update stok seri baru
                    $kondisi = array(
                        'GdANo'     => $GdANo, 
                        'PdANo'     => $pdno[$i], 
                        'PdSeri'    => $pdseri[$i], 
                    );
                    $q = $this->db->where($kondisi)->get("trstok");
                    if ($q->num_rows()==0) {
                        $kondisi['QtyAwal'] = $qtybm_lama[$i];
                        $kondisi['QtyUpdate'] = 0;
                        $this->db->insert("trstok",$kondisi); 
                    } else {
                        $this->db->query("UPDATE trstok SET QtyAwal=QtyAwal+(".($qtybm_lama[$i]).") 
                            WHERE GdANo='".$GdANo."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
                    }
                    //log hisstok
                    $dthisstok = array(
                        'noref' => $bmano, 
                        'PdANo' => $pdno[$i], 
                        'PdSeri' => $pdseri_lama[$i], 
                        'GdANo' => $GdANo, 
                        'in' => (-1*($qtybm_lama[$i])), 
                        'out' => 0,
                        'tanggal' => $tr['BMTgl'],
                        'lastupdate' =>date('ymdHi'),
                        'lastuser' => $user,
                        'ket' => $GdANo."-".$tr['BMKet'],
                    );
                    $jnstr = "GANTI SERI BM";
                    $this->Log_model->in_hisstok($jnstr,$dthisstok);
                    $dthisstok = array(
                        'noref' => $bmano, 
                        'PdANo' => $pdno[$i], 
                        'PdSeri' => $pdseri[$i], 
                        'GdANo' => $GdANo, 
                        'in' => $qtybm_lama[$i], 
                        'out' => 0,
                        'tanggal' => $tr['BMTgl'],
                        'lastupdate' =>date('ymdHi'),
                        'lastuser' => $user,
                        'ket' => $GdANo."-".$tr['BMKet'],
                    );
                    $jnstr = "GANTI SERI BM";
                    $this->Log_model->in_hisstok($jnstr,$dthisstok);
                }
                //update trstok
                $kondisi = array(
                    'GdANo'     => $GdANo, 
                    'PdANo'     => $pdno[$i], 
                    'PdSeri'    => $pdseri[$i], 
                );
                $q = $this->db->where($kondisi)->get("trstok");
                if ($q->num_rows()==0) {
                    $kondisi['QtyAwal'] = $upqty;
                    $kondisi['QtyUpdate'] = 0;
                    $this->db->insert("trstok",$kondisi);
                } else {
                    $this->db->query("UPDATE trstok SET QtyAwal=QtyAwal+(".$upqty.") 
                        WHERE GdANo='".$GdANo."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
                }
                //log hisstok
                $dthisstok = array(
                    'noref' => $bmano, 
                    'PdANo' => $pdno[$i], 
                    'PdSeri' => $pdseri[$i], 
                    'GdANo' => $GdANo,
                    'in' => $qtybm_lama[$i], 
                    'out' => 0,
                    'tanggal' => $tr['BMTgl'],
                    'lastupdate' =>date('ymdHi'),
                    'lastuser' => $user,
                    'ket' => $GdANo."-".$tr['BMKet'],
                );
                $jnstr = "BM";
                $this->Log_model->in_hisstok($jnstr,$dthisstok);

            }
        }
        
        
        if ($this->input->post("btn")=="Simpan") {
            $this->Bmrefpo_model->insert($tr);
            $data_bl = array(
                'BLANo'       => $bmano,
                'BLJnsRef'    => "B",
                'BLTgl'       => tgl_convert($this->input->post("bm_tgl")),
                'BLKet'       => "AUTO FROM SISTEM",
                'BLInvoice'   => $this->input->post('BMSJSupp'),
                'SpANo'   => $this->input->post('spano'),
                'id_cabang' => $this->session->userdata("id_cabang"),
            );
            if ($SpKonsy!="Ya") {
                $this->db->insert("trbl", $data_bl);
            }
            $this->Log_model->log("CREATE TRANSAKSI BL REFERENSI BM AUTO :".$bmano);
            
            $this->Log_model->log("CREATE BM ".$bmano." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
            echo "simpan";
        } else {
            $this->Bmrefpo_model->update($bmano,$tr);
            $this->Log_model->log("EDIT BM ".$bmano." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
            echo "edit";

        }

    }


    public function update() 
    {
        $id = $this->input->post("BMANo");
        $row = $this->Bmrefpo_model->get_by_id($id);
        $bmtgl = $row->BMTgl;
        $bmtgl = substr($bmtgl, 6,2).'/'.substr($bmtgl, 4,2).'/'.substr($bmtgl,0,4);

        $tgl = $row->POTgl;

        $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);

        $data = array(

            'button'    => 'Update',

            'BMANo'     => $row->BMANo,

            'BMTgl'     => $bmtgl,

            'BMKet'     => $row->BMKet,

            'GdANo'     => $row->GdANo,

            'BMSJSupp'  => $row->BMSJSupp,

            'GdKd'      => $row->GdKd,

            'GdNm'      => $row->GdNm,

            'bmsts'     => $row->sts,

            'POANo'     => $row->POANo,

            'POTgl'     => $tgl,

            'spano'     => $row->SpANo,

            'spnm'      => $row->SpNm,

            'POKet'     => $row->POKet,

        );

        $this->load->view('bmrefpo/bmrefpo_form', $data);

    }

    

    public function delete()

    {

        if ($_POST) {

            $id = $this->input->post("BMANo");

            $user = $this->session->userdata("user_id");

            $row = $this->Bmrefpo_model->get_by_id($id);

            if (count($row)>0) {

                $q = $this->db->select("b.*, a.GdANo, a.BMTgl, a.BMKet")

                ->from("trbmrefpo a")

                ->join("detbmrefpo b","a.BMANo=b.BMANo","INNER")

                ->where("a.BMANo",$id)

                ->get()->result();

                foreach ($q as $data_bm) {

                    //update qtybm tabel detpo

                    $ex = explode("-", $id);

                    $po = $ex[0];

                    $qty = $data_bm->DBMQty;

                    $this->db->query("UPDATE detpo SET DPOQtyBM = DPOQtyBM - (".$qty.") 

                        WHERE POANo='".$po."' AND PdANo='".$data_bm->PdANo."' AND DPOSeq='".$data_bm->DBMSeq."'");

                    //update trstok

                    $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$qty.") 

                        WHERE GdANo='".$data_bm->GdANo."' AND PdANo='".$data_bm->PdANo."' 

                        AND PdSeri='".$data_bm->PdSeri."'");

                    //log hisstok

                    $dthisstok = array(

                        'noref' => $id, 

                        'PdANo' => $data_bm->PdANo, 

                        'PdSeri' => $data_bm->PdSeri, 

                        'GdANo' => $data_bm->GdANo, 

                        'in' => (-1*$qty), 

                        'out' => 0,

                        'tanggal' => $data_bm->BMTgl,

                        'lastupdate' =>date('ymdHi'),

                        'lastuser' => $user,

                        'ket' => $data_bm->BMKet,

                    );

                    $this->Log_model->in_hisstok("DELETE BM",$dthisstok);

                }

                

                $this->Bmrefpo_model->delete($id);

                $this->Log_model->log("HAPUS BM ".$id." GUDANG: ".$row->GdKd." ".$row->GdNm);

                echo"OK";

            } else {

                echo"notfound";

            }

        }

    }
    function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')

    {

        if ($id!=NULL) {

            if ($tipe=='pdf') {

                // $this->Bmrefpo_model->update_print(str_replace_first("_","/",$id));

                $data = array(

                    'podata' => $this->Bmrefpo_model->get_by_id(str_replace_first("_","/",$id)),

                    'po_pd'  => $this->Bmrefpo_model->get_produk_bm(str_replace_first("_","/",$id)),

                    'ket'    => $ket

                );

                $html = $this->load->view('bmrefpo/bmrefpo_pdf', $data, TRUE);

                $this->load->library('pdf');

                $pdf = $this->pdf->load();

                $pdf->WriteHTML($html);

                $pdf->Output();

            } else {

                $data = array(

                    'podata' => $this->Bmrefpo_model->get_by_id(str_replace_first("_","/",$id)),

                    'po_pd'  => $this->Bmrefpo_model->get_produk_bm(str_replace_first("_","/",$id)),

                    'ket'    => $ket

                );

                $this->load->view('bmrefpo/bmrefpo_pdf', $data);

            }

        } else {

            redirect(site_url('bmrefpo'));

        }

    }
        # Ajax

    public function cari_refpo()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $keyword = $this->input->get("query",TRUE);

            $data = $this->Bmrefpo_model->cari_ref_po($keyword);

            $arr['query'] = $keyword;

            foreach ($data->result() as $row) {

                $tgl = $row->POTgl;

                $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);

                $arr['suggestions'][] = array(

                    'value'     =>$row->POANo.' - Supplier: '.$row->SpNm,

                    'id'        =>$row->POANo,

                    'tglpo'     =>$tgl,

                    'gd_id'     =>$row->GdANo,

                    'gd_nm'     =>$row->GdNm,

                    'gd_kd'     =>$row->GdKd,

                    'poket'     =>$row->POKet,

                    'spano'     =>$row->SpANo,

                    'spnm'      =>$row->SpNm,
                    'SpKonsy'      =>$row->SpKonsy,

                );

            }

            if ($data->num_rows()>0) {

                echo json_encode($arr);

            } else { // jika tidak ditemukan

                $arr['suggestions'][] = array(

                    'value'     =>"Nomor PO tidak ditemukan",

                    'id'        =>'',

                    'tglpo'     =>'',

                    'gd_id'     =>'',

                    'gd_nm'     =>'',

                    'gd_kd'     =>'',

                    'poket'     =>'',

                    'spano'     =>'',

                    'spnm'      =>'',

                );

                echo json_encode($arr);

            }

        }

    }
    public function cari_produk($po = NULL)

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $keyword = $this->input->get("query",TRUE);

            $po = str_replace("_", "/", $po);

            $data = $this->Bmrefpo_model->cari_produk_po($po,$keyword);

            $arr['query'] = $keyword;

            foreach ($data->result() as $row) {

                $arr['suggestions'][] = array(

                    'value'     =>$row->PdANo.' - '.$row->PdNm,

                    'id'        =>$row->PdANo,

                    'nama'      =>$row->PdNm,

                    'satuan'    =>$row->PdSat,

                    'merk'      =>$row->MrNm,

                    'qty'       =>$row->DPOQty,

                );

            }

            if ($data->num_rows()>0) {

                echo json_encode($arr);

            } else { // jika tidak ditemukan

                $arr['suggestions'][] = array(

                    'value'     =>"Nomor PO tidak ditemukan",

                    'id'        =>'',

                    'nama'      =>'',

                    'satuan'    =>'',

                    'merk'      =>'',

                    'qty'       =>'',

                );

                echo json_encode($arr);

            }

        }

    }
    public function get_bmrefpo_id()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $po = $this->input->post("po");

            if ($po!="") {

                $id = $this->Bmrefpo_model->get_new_bmrefpo_id($po);

                echo $id;

            } else {

                echo "";

            }

        }

    }
    public function get_produk($akses = NULL)

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $id_bm = $this->input->post("BMANo");

            $id_po = $this->input->post("POANo");

            $data = $this->Bmrefpo_model->get_detbm($id_po, $id_bm);

            $i=0; ;

            foreach ($data as $row) {

                $i++; $j=$i-1;

                echo '<tr '.($row->DBMQty!=NULL?'class="success"':'').'>';

                echo '

                <td class="text-center">'.$i.'</td>

                <td class="text-center">'.$row->PdANo.'</td>

                <td>'.$row->PdNm.'</td>

                <td class="text-center">'.$row->MrNm.'</td>

                <td class="text-center">'.$row->PdSat.'</td>';

                if ($akses!='read') {

                    echo '<td class="text-center" style="width:200px">

                    <input style="text-transform: uppercase" name="pdseri_bm['.$j.']" class="form-control input-sm" id="seri'.$i.'" value="'.$row->PdSeri.'" />

                    </td>';

                } else {

                    echo '<td class="text-center">'.$row->PdSeri.'</td>';

                }

                echo '<td class="text-center">'.$row->DPOQty.'</td>

                <td class="text-center blm_bm">'.$row->blm_bm.'</td>

                <td class="text-center bg-warning">'.$row->sdh_bm.'</td>';

                if ($akses!='read') {

                    if ($akses=="Update") {

                        $dis = ($row->blm_bm<=0 && $row->DBMQty==0)?"readonly":"";

                        $max = ($row->DPOQty-$row->DPOQtyBM+$row->DBMQty);

                        if ($max<0) {

                            $max = 0;

                        } 

                        echo '<td class="text-center" style="width:100px">
                        <input type="hidden" name="pdbm['.$j.']" value="'.$row->PdANo.'">

                        <input type="hidden" name="pdseri_lama['.$j.']" value="'.$row->PdSeri.'">

                        <input type="hidden" name="pdseq['.$j.']" value="'.$row->DPOSeq.'">

                        <input type="hidden" name="qtybm_lama['.$j.']" value="'.($row->DBMQty==NULL?0:$row->DBMQty).'">

                        <input type="number" '.$dis.' min="0" class="form-control input-sm" name="qtybm['.$j.']" min="0" max="'.$max.'" value="'.($row->DBMQty==NULL?0:$row->DBMQty).'">

                        </td>';

                    } else {
                        // insert baru
                        $dis = ($row->blm_bm<=0)?"readonly":"";

                        $max = ($row->DPOQty-$row->DPOQtyBM);

                        if ($max<0) {

                            $max = 0;

                        }
                        $qtycekbm = ($row->DBMQty==NULL?0:$row->DBMQty);

                        if ($row->DPOQtyCek>0 && $row->blm_bm>0) {
                            $qtycekbm = $row->DPOQtyCek;
                        }


                        echo '<td class="text-center" style="width:100px">
                        <input type="hidden" name="nett['.$j.']" value="'.$row->DPOHrgSatNet.'">
                        <input type="hidden" name="dpp['.$j.']" value="'.$row->DPODPP.'">
                        <input type="hidden" name="faktur['.$j.']" value="">
                        
                        <input type="hidden" name="pdbm['.$j.']" value="'.$row->PdANo.'">

                        <input type="hidden" name="pdseri_lama['.$j.']" value="'.$row->PdSeri.'">

                        <input type="hidden" name="pdseq['.$j.']" value="'.$row->DPOSeq.'">

                        <input type="hidden" name="qtybm_lama['.$j.']" value="'.($row->DBMQty==NULL?0:$row->DBMQty).'">

                        <input type="number" '.$dis.' min="0" class="form-control input-sm" name="qtybm['.$j.']" min="0" max="'.$max.'" value="'.$qtycekbm.'">

                        </td>';

                    }

                } else {

                    echo '<td class="text-center success">'.($row->DBMQty==NULL?0:$row->DBMQty).'</td>';

                }

                echo '</tr>';

                //NB : Sdh Kirim BLM

            }

        }

    }
    function tambah_produk()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $in = $this->Bmrefpo_model->insert_detbm();

            $this->get_produk();

        }

    }
    function get_status_bl()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            if ($_POST) {

                $bm = $this->input->post("bm");

                $data = explode(";", $bm);

                for ($i=0; $i < count($data); $i++) { 

                    if ($data[$i]!="") {

                        $sts = $this->Bmrefpo_model->get_status_bl($data[$i]);

                        $arr[] = array(

                            'bmano'     => $data[$i], 

                            'sts'       => $sts, 

                        );

                    }

                }

                if (isset($arr) && count($arr)>0) {

                    echo json_encode($arr);

                } else {

                    echo "";

                }

            } else {

                echo "";

            }

        }

    }
        # End Of Ajax

}

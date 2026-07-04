<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Produk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Produk_model','Log_model','kontrabon/Kontrabon_model'));
        $this->load->library('form_validation');
        header('Access-Control-Allow-Origin: *');
        cek_session();
    }
    public function index($act = "", $id = "")
    {
        if(cek_akses('mp')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'produk/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'produk_data' => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('produk/msprod_list', $data);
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
        for ($i=0; $i < count($field); $i++) {
            $param[$field[$i]] = $value[$i];
        }
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Produk_model->total_rows($q, $param);
        }
        // print_r($param);
        $order = "DESC";
        if ($this->input->post("desc")=="true") {
            $order = "DESC";
        }else{
            $order = "ASC";
        }
        $produk = $this->Produk_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'produk/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        $data = array(
            'produk_data' => $produk,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('produk/list_ajak', $data, FALSE);
    }
    public function update() 
    {
        $id = $this->input->post("PdANo");
        $row = $this->Produk_model->ambil_brg($id);
        $stok=$this->Produk_model->datastok($id);
        $totalstk=$this->Produk_model->totalstok($id);
        $sat = $this->db->group_by("PdSat")->get('msprod');
        $kw = $this->db->group_by("PdKw")->get('msprod');
        $warna = $this->db->group_by("PdWarna")->get('msprod');
        $foto = $this->db->get_where('msfoto',array('PdANo' => $id))->row();
        if ($row) {
            $data = array(
                'button' => 'update',
                'kw' => $kw->result(),
                'warna' => $warna->result(),
                'satuan' => $sat->result(),
                'histori' => $this->Produk_model->his_hrg($id),
                'stok' => $this->Produk_model->datastok($id),
                'totalstok' => $totalstk->totalstok,
                'promo' => $this->Produk_model->promo($id),
                'button' => 'Update',
                'action' => 'update_action',
                'merk' => $row->MrNm,
                'kat' => $row->KtgNm,
                'KtgANo' => $row->KtgANo,
                'sup' => $row->SpNm,
                'PdANo' => $row->PdANo,
                'PdNm' => $row->PdNm,
                'PdNmAlias' => $row->PdNmAlias,
                'jenis' => $row->JnsNm,
                'JnsANo' => $row->JnsANo,
                'SpANo' => $row->SpANo,
                'MrANo' => $row->MrANo,
                'PdSat' => $row->PdSat,
                'PdKw' => $row->PdKw,
                'PdIsi' => $row->PdIsi,
                'PdUkrn' => $row->PdUkrn,
                'PdWarna' => $row->PdWarna,
                'PdKet' => $row->PdKet,
                'PdLock' => $row->PdLock,
                'AlsnPdLock' => $row->AlsnPdLock,
                'ktgano_new' => $row->ktgano_new,
                'ktgnm_new' => $row->ktgnm_new,
                'PdHrgPL' => rp($row->PdHrgPL),
                'hjkmin' => rp($row->PdHrgJKMinNet),
                'PdHrgJKPs1' => $row->PdHrgJKPs1,
                'PdHrgJKPs2' => $row->PdHrgJKPs2,
                'PdHrgJKPs3' => $row->PdHrgJKPs3,
                'hjk' => rp($row->PdHrgJKNet),
                'PdHrgJKMinPs1' => $row->PdHrgJKMinPs1,
                'PdHrgJKMinPs2' => $row->PdHrgJKMinPs2,
                'PdHrgJKMinPs3' => $row->PdHrgJKMinPs3,
                'jd' => rp($row->PdHrgJDNet),
                'PdHrgJDPs1' => $row->PdHrgJDPs1,
                'PdHrgJDPs2' => $row->PdHrgJDPs2,
                'PdHrgJDPs3' => $row->PdHrgJDPs3,
                'jdmin' => rp($row->PdHrgJDMinNet),
                'PdHrgJDMinPs1' => $row->PdHrgJDMinPs1,
                'PdHrgJDMinPs2' => $row->PdHrgJDMinPs2,
                'PdHrgJDMinPs3' => $row->PdHrgJDMinPs3,
                'hpp' => rp($row->PdHrgBeliNet),
                'PdHrgBeliPs1' => $row->PdHrgBeliPs1,
                'PdHrgBeliPs2' => $row->PdHrgBeliPs2,
                'PdHrgBeliPs3' => $row->PdHrgBeliPs3,
                'PdKonsy' => $row->PdKonsy,
                'PdJasa' => $row->PdJasa,
                'PdPajak' => $row->PdPajak,
                'PdHrgLepas' => $row->PdHrgLepas,
                'PdMinStk' => $row->PdMinStk,
                'PdFormula' => $row->PdFormula,
                'PdNoAlter' => $row->PdNoAlter,
                'PdSODC' => $row->PdSODC,
                'PdOL' => $row->PdOL,
                'PdPPN' => $row->PdPPN,
                'PdSmbk' => $row->PdSmbk,
                'expired' => tgl($row->PdExpired),
                'foto' => isset($foto->foto) ? image_to_base64($foto->foto) : "",
            );
            $data1 = $this->modal_cari_supplier('produk/cari_supplier');
            $this->load->view('modal/modal_supplier', $data1);
            $this->load->view('produk/msprod_update', $data);
        }
    }
    function update_ktg($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data_ktg';
        $config['link_func']      = 'getData_ktg';
        $config['keyword']     = '#keyword_ktg';
        $config['base_url']    = base_url().'produk/search_ktg';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'produk_data'   => NULL,
            'q'             => NULL,
            'pagination'    => NULL,
            'total_rows'    => NULL,
            'start'         => NULL,
            'action'        => "updatektg_action",
        );
        $this->load->view('produk/msprod_update_ktg', $data, FALSE);
    }
    public function search_ktg($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 40;
        $page = $this->input->post('page');
        if(!$page){
            $start = $pg;
        }else{
            $start = $page;
        }
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array();
        for ($i=0; $i < count($field); $i++) {
            $fld = $field[$i];
            switch ($fld) {
                case "kolom1": $fld = "kolom"; break;
                case "input1": $fld = "kode"; break;
                case "status": $fld = "lunas"; break;
                case "kolom_so": $fld = "kirim"; break;
                case "pos": $fld = "f"; break;
                case "kolom_sup": $fld = "tipe"; break;
                case "kolom_tk": $fld = "select1"; break;
            }
            $param[$fld] = $value[$i];
        }
        // print_r($param);
        $totalRec = 40;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Produk_model->total_rows($q, $param);
        }
        $order = "DESC";
        if ($this->input->post("desc")=="true") {
            $order = "DESC";
        }else{
            $order = "ASC";
        }
        $produk = $this->Produk_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        $config['target']      = '#tbl_data_ktg';
        $config['keyword']     = '#keyword_ktg';
        $config['link_func']   = 'getData_ktg';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'produk/search_ktg';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        $data = array(
            'produk_data' => $produk,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('produk/list_ajak_ktg', $data, FALSE);
    }
    function updatektg_action()
    {
        $ktgano = $this->input->post("sktgid");
        $ktgnm = $this->input->post("sktgnm");
        $pilih = $this->input->post("pilih");
        for ($i = 0; $i < count($pilih); $i++) {
            //update
            if ($pilih[$i] != "N") {
                $data = array(
                    'ktgano_new' => $ktgano,
                    'PdLsUpd' => date('ymdHi'),
                    'PdLsUsr' => $this->session->userdata('user_id'),
                );
                $this->Produk_model->update($pilih[$i],$data);
                //log
                $this->Log_model->log("BATCH EDIT NEW POST PRODUK ".$pilih[$i]." KATEGORI ".$ktgano." ".$ktgnm);
            }
        }
        echo 'updatektg|'.$pilih[0];
    }
    public function read() 
    {
        $id = $this->input->post("PdANo");
        $row = $this->Produk_model->ambil_brg($id);
        $stok = $this->Produk_model->datastok($id);
        $totalstk = $this->Produk_model->totalstok($id);
        $foto = $this->db->get_where('msfoto',array('PdANo' => $id))->row();
      //  $this->Log_model->akses_terakhir($row->PdLsUsr);
     //  echo $this->db->last_query();die();
        $data = array(
            'histori' => $this->Produk_model->his_hrg($id),
            'stok' => $this->Produk_model->datastok($id),
            'totalstok' => $totalstk->totalstok,
            'promo' => $this->Produk_model->promo($id),
            'button' => 'Update',
            'action' => site_url('produk/update_action'),
            'merk' => isset($row->MrNm) ? $row->MrNm : "",
            'kat' => isset($row->KtgNm) ? $row->KtgNm : "",
            'KtgANo' => isset($row->KtgANo) ? $row->KtgANo : "",
            'sup' => isset($row->SpNm) ? $row->SpNm : "",
            'PdANo' => $id,
            'PdNm' => isset($row->PdNm) ? $row->PdNm : "",
            'PdNmAlias' => isset($row->PdNmAlias) ? $row->PdNmAlias : "",
            'jenis' => isset($row->JnsNm) ? $row->JnsNm : "",
            'JnsANo' => isset($row->JnsANo) ? $row->JnsANo : "",
            'SpANo' => isset($row->SpANo) ? $row->SpANo : "",
            'MrANo' => isset($row->MrANo) ? $row->MrANo : "",
            'PdSat' => isset($row->PdSat) ? $row->PdSat : "",
            'PdKw' => isset($row->PdKw) ? $row->PdKw : "",
            'PdIsi' => isset($row->PdIsi) ? $row->PdIsi : "",
            'PdUkrn' => isset($row->PdUkrn) ? $row->PdUkrn : "",
            'PdWarna' => isset($row->PdWarna) ? $row->PdWarna : "",
            'PdKet' => isset($row->PdKet) ? $row->PdKet : "",
            'PdLock' => isset($row->PdLock) ? $row->PdLock : "",
            'AlsnPdLock' => isset($row->AlsnPdLock) ? $row->AlsnPdLock : "",
            'ktgano_new' => isset($row->ktgano_new) ? $row->ktgano_new : "",
            'ktgnm_new' => isset($row->ktgnm_new) ? $row->ktgnm_new : "",
            'PdHrgPL' => isset($row->PdHrgPL) ? rp($row->PdHrgPL) : "",
            'hjkmin' => isset($row->PdHrgJKMinNet) ? rp($row->PdHrgJKMinNet) : "",
            'PdHrgJKPs1' => isset($row->PdHrgJKPs1) ? $row->PdHrgJKPs1 : "",
            'PdHrgJKPs2' => isset($row->PdHrgJKPs2) ? $row->PdHrgJKPs2 : "",
            'PdHrgJKPs3' => isset($row->PdHrgJKPs3) ? $row->PdHrgJKPs3 : "",
            'hjk' => isset($row->PdHrgJKNet) ? rp($row->PdHrgJKNet) : "",
            'PdHrgJKMinPs1' => isset($row->PdHrgJKMinPs1) ? $row->PdHrgJKMinPs1 : "",
            'PdHrgJKMinPs2' => isset($row->PdHrgJKMinPs2) ? $row->PdHrgJKMinPs2 : "",
            'PdHrgJKMinPs3' => isset($row->PdHrgJKMinPs3) ? $row->PdHrgJKMinPs3 : "",
            'jd' => isset($row->PdHrgJDNet) ? rp($row->PdHrgJDNet) : "",
            'PdHrgJDPs1' => isset($row->PdHrgJDPs1) ? $row->PdHrgJDPs1 : "",
            'PdHrgJDPs2' => isset($row->PdHrgJDPs2) ? $row->PdHrgJDPs2 : "",
            'PdHrgJDPs3' => isset($row->PdHrgJDPs3) ? $row->PdHrgJDPs3 : "",
            'jdmin' => isset($row->PdHrgJDMinNet) ? rp($row->PdHrgJDMinNet) : "",
            'PdHrgJDMinPs1' => isset($row->PdHrgJDMinPs1) ? $row->PdHrgJDMinPs1 : "",
            'PdHrgJDMinPs2' => isset($row->PdHrgJDMinPs2) ? $row->PdHrgJDMinPs2 : "",
            'PdHrgJDMinPs3' => isset($row->PdHrgJDMinPs3) ? $row->PdHrgJDMinPs3 : "",
            'hpp' => isset($row->PdHrgBeliNet) ? rp($row->PdHrgBeliNet) : "",
            'PdHrgBeliPs1' => isset($row->PdHrgBeliPs1) ? $row->PdHrgBeliPs1 : "",
            'PdHrgBeliPs2' => isset($row->PdHrgBeliPs2) ? $row->PdHrgBeliPs2 : "",
            'PdHrgBeliPs3' => isset($row->PdHrgBeliPs3) ? $row->PdHrgBeliPs3 : "",
            'PdKonsy' => isset($row->PdKonsy) ? $row->PdKonsy : "",
            'PdJasa' => isset($row->PdJasa) ? $row->PdJasa : "",
            'PdPajak' => isset($row->PdPajak) ? $row->PdPajak : "",
            'PdHrgLepas' => isset($row->PdHrgLepas) ? $row->PdHrgLepas : "",
            'PdMinStk' => isset($row->PdMinStk) ? $row->PdMinStk : "",
            'PdFormula' => isset($row->PdFormula) ? $row->PdFormula : "",
            'PdNoAlter' => isset($row->PdNoAlter) ? $row->PdNoAlter : "",
            'expired' => isset($row->PdExpired) ? tgl($row->PdExpired) : "",
            'PdLsUpd' => isset($row->PdLsUpd) ? last_tgl($row->PdLsUpd) : "",
            'PdLsUsr' => isset($row->PdLsUsr) ? $this->Log_model->akses_terakhir($row->PdLsUsr) : "",
            'PdSODC' => isset($row->PdSODC) ? $row->PdSODC : "",
            'PdOL' => isset($row->PdOL) ? $row->PdOL : "",
            'PdPPN' => isset($row->PdPPN) ? $row->PdPPN : "",
            'PdSmbk' => isset($row->PdSmbk) ? $row->PdSmbk : "",
            'PdRefSuppFoto' => isset($row->PdRefSuppFoto) ? $row->PdRefSuppFoto : "",
            'foto' => isset($foto->foto) ? image_to_base64($foto->foto) : "",
        ); 
$this->load->view('produk/msprod_readonly', $data);
}
private function modal_cari_supplier($url = '')
{
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data_sup';
    $config['keyword']     = '#keyword_sup';
    $config['link_func']   = 'getData_sup';
    $config['base_url']    = base_url().$url;
    $this->ajax_pagination->initialize($config);
    $data = array(
        'suplier_data'  => NULL,
        'q'         => NULL,
        'pagination'=> NULL,
        'total_rows'=> NULL,
        'start'     => NULL,
        'script_sup' => $this->ajax_pagination->create_script(),
    );
    return $data;
}
public function cari_supplier($pg=0)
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
        $totalRec = $this->Kontrabon_model->total_rows_sup($q, $param);
    }
    $order = 'ASC';
    if ($this->input->post('desc')=='true') {
        $order = 'DESC';
    }
    $sup = $this->Kontrabon_model->get_limit_data_sup($this->perPage, $start, $q, $param, $order);
    $config['target']      = '#tbl_data_sup';
    $config['keyword']     = '#keyword_sup';
    $config['link_func']   = 'getData_sup';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'produk/cari_supplier';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
    $data = array(
        'suplier_data' => $sup,
        'q' => $q,
        'pagination' => $this->ajax_pagination->create_links(),
        'total_rows' => $config['total_rows'],
        'start' => $start,
        'script_sup' => $this->ajax_pagination->create_script(),
    );
    $this->load->view('modal/ajax_list_supplier', $data, FALSE);
}
public function create() 
{
    header('Access-Control-Allow-Origin: *');
    $data = array(
        'button' => 'simpan',
        'action' => 'create_action',
        'PdANo' => $this->Produk_model->nourut(),
        'PdKonsy' => null,
        'PdJasa' => null,
        'PdPajak' => null,
        'PdFormula' => null,
        'PdSODC' => null,
        'PdOL' => null,
        'PdPPN' => null,
        'PdSmbk' => null,
        'foto' => null,
        'PdDeskripsi' => null,
        'PdAppTgl' => null,
        'PdAppUsr' => null,
        'UsrNmApp' => null,
        'UsrNmLs' => null,
        'UsrLsUpd' => null,
        'PdFoto1' => null,
        'FtLsUpd' => null,
    );
    $data1 = $this->modal_cari_supplier('produk/cari_supplier');
    $this->load->view('modal/modal_supplier', $data1);
    $this->load->view('produk/msprod_form', $data);
}
public function create_action() 
{
    $PdANo = $this->input->post('PdANo',TRUE);
    if (trim($PdANo)=="") {
        $PdANo = $this->Produk_model->nourut();
    }
    $np = $this->input->post('sktgid',TRUE);
    $npnm = $this->input->post('sktgnm',TRUE);
    $PdANo_Supp = $this->input->post('PdANo_Supp', TRUE);
    $data = array(
        'PdANo' => $PdANo,
        'PdNm' => $this->input->post('PdNm',TRUE),
        'PdNmAlias' => $this->input->post('PdNmAlias',TRUE),
        'JnsANo' => $this->input->post('JnsANo',TRUE),
        'ktgano_new' => $np,
        'SpANo' => $this->input->post('SpANo',TRUE),
        'MrANo' => $this->input->post('MrANo',TRUE),
        'PdSat' => $this->input->post('PdSat',TRUE),
        'PdKw' => $this->input->post('PdKw',TRUE),
        'PdIsi' => $this->input->post('PdIsi',TRUE),
        'PdUkrn' => $this->input->post('PdUkrn',TRUE),
        'PdWarna' => $this->input->post('PdWarna',TRUE),
        'PdKet' => $this->input->post('PdKet',TRUE),
        'PdExpired' => tgl_convert($this->input->post('expired',TRUE)),
        'PdLock' => 'N',
        'PdLsUpd' => date('ymdHi'),
        'PdLsUsr' => $this->session->userdata('user_id'),
        'PdKonsy' => ($this->input->post('PdKonsy',TRUE)=="Y"?"Y":"N"),
        'PdJasa' => ($this->input->post('PdJasa',TRUE)=="Y"?"Y":"N"),
        'PdPajak' => ($this->input->post('PdPajak',TRUE)=="Y"?"Y":"N"),
        'PdHrgLepas' => $this->input->post('PdHrgLepas',TRUE),
        'PdMinStk' => $this->input->post('PdMinStk',TRUE),
        'PdFormula' => ($this->input->post('PdFormula',TRUE)=="Y"?"Y":"N"),
        'PdNoAlter' => $this->input->post('PdNoAlter',TRUE),
        'PdSODC' => "N",
        'PdOL' => "N",
        'PdPPN' => "N",
        'PdSmbk' => "N",
    );
    $harga = array(
        'PdANo' => $PdANo,
        'PdHrgPL' => convert_rupiah($this->input->post('pricelist')),
        'PdHrgJKNet' => convert_rupiah($this->input->post('hjk')),
        'PdHrgJKPs1' => $this->input->post('hjk_dis1'),
        'PdHrgJKPs2' => $this->input->post('hjk_dis2'),
        'PdHrgJKPs3' => $this->input->post('hjk_dis3'),
        'PdHrgJKMinNet' => convert_rupiah($this->input->post('hjk_min')),
        'PdHrgJKMinPs1' => $this->input->post('hjkmin_d1'),
        'PdHrgJKMinPs2' => $this->input->post('hjkmin_d2'),
        'PdHrgJKMinPs3' => $this->input->post('hjkmin_d3'),
        'PdHrgJDNet' => convert_rupiah($this->input->post('hd')),
        'PdHrgJDPs1' => $this->input->post('hd1'),
        'PdHrgJDPs2' => $this->input->post('hd2'),
        'PdHrgJDPs3' =>$this->input->post('hd3'),
        'PdHrgJDMinNet' => convert_rupiah($this->input->post('hdmin')),
        'PdHrgJDMinPs1' => $this->input->post('hdmin1'),
        'PdHrgJDMinPs2' => $this->input->post('hdmin2'),
        'PdHrgJDMinPs3' =>$this->input->post('hdmin3'),
        'PdHrgBeliNet' => convert_rupiah($this->input->post('hpp')),
        'PdHrgBeliPs1' =>$this->input->post('hpp1'),
        'PdHrgBeliPs2' => $this->input->post('hpp2'),
        'PdHrgBeliPs3' => $this->input->post('hpp3'),
    );
    $hisharga = array(
        'PdANo' => $PdANo,
        'PdHrgPL' => convert_rupiah($this->input->post('pricelist')),
        'PdHrgJKNet' => convert_rupiah($this->input->post('hjk')),
        'PdHrgJKPs1' => $this->input->post('hjk_dis1'),
        'PdHrgJKPs2' => $this->input->post('hjk_dis2'),
        'PdHrgJKPs3' => $this->input->post('hjk_dis3'),
        'PdHrgJKMinNet' => convert_rupiah($this->input->post('hjk_min')),
        'PdHrgJKMinPs1' => $this->input->post('hjkmin_d1'),
        'PdHrgJKMinPs2' => $this->input->post('hjkmin_d2'),
        'PdHrgJKMinPs3' => $this->input->post('hjkmin_d3'),
        'PdHrgJDNet' => convert_rupiah($this->input->post('hd')),
        'PdHrgJDPs1' => $this->input->post('hd1'),
        'PdHrgJDPs2' => $this->input->post('hd2'),
        'PdHrgJDPs3' => $this->input->post('hd3'),
        'PdHrgJDMinNet' => convert_rupiah($this->input->post('hdmin')),
        'PdHrgJDMinPs1' => $this->input->post('hdmin1'),
        'PdHrgJDMinPs2' => $this->input->post('hdmin2'),
        'PdHrgJDMinPs3' => $this->input->post('hdmin3'),
        'PdHrgBeliNet' => convert_rupiah($this->input->post('hpp')),
        'PdHrgBeliPs1' => $this->input->post('hpp1'),
        'PdHrgBeliPs2' => $this->input->post('hpp2'),
        'PdHrgBeliPs3' => $this->input->post('hpp3'),
        'PdHrgLsUpd' => date('ymdHi'),
        'PdHrgLsUsr' => $this->session->userdata('user_id'),
    );
    $cekid = $this->Produk_model->cek_id($PdANo);
    if ($cekid) {
        echo "kodesama|".$PdANo;
    }else{
        $this->Produk_model->insert($data);
        $this->db->insert('mspdhrg', $harga);
        $this->db->insert('mshispdhrg', $hisharga);
        $image = array(
            'PdANo' => $PdANo, 
            'foto' => base64_to_image($this->input->post('foto'),"upload/foto_produk/".$PdANo)
        );
        $this->db->replace('msfoto',$image);
        $this->Log_model->log("SIMPAN PRODUK ".$PdANo);
        echo "simpan|".$PdANo;
    }
}
function simpan_foto()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $foto = $this->input->post('foto');
        $PdANo = $this->input->post('PdANo',TRUE);
        if (trim($PdANo)!="") {
            $image = array(
                'PdANo' => $PdANo, 
                'foto' => base64_to_image($foto,"upload/foto_produk/".$PdANo)
            );
            $this->db->replace('msfoto',$image);
            $this->Log_model->log("UBAH FOTO PRODUK ".$PdANo);
            echo "simpan|".$PdANo;
        } else {
            echo "error|".$PdANo;
        }
    }
}
public function simpan_harga() 
{
    $harga = array(
        'PdHrgPL' => convert_rupiah($this->input->post('hrg',TRUE)),
        'PdHrgJKNet' => convert_rupiah($this->input->post('hjk',TRUE)),
        'PdHrgJKPs1' => $this->input->post('hjk1',TRUE),
        'PdHrgJKPs2' => $this->input->post('hjk2',TRUE),
        'PdHrgJKPs3' => $this->input->post('hjk3',TRUE),
        'PdHrgJKMinNet' => convert_rupiah($this->input->post('hjk_min',TRUE)),
        'PdHrgJKMinPs1' => $this->input->post('dis1',TRUE),
        'PdHrgJKMinPs2' => $this->input->post('dis2',TRUE),
        'PdHrgJKMinPs3' => $this->input->post('dis3',TRUE),
        'PdHrgJDNet' => convert_rupiah($this->input->post('hd',TRUE)),
        'PdHrgJDPs1' => $this->input->post('hd1',TRUE),
        'PdHrgJDPs2' => $this->input->post('hd2',TRUE),
        'PdHrgJDPs3' =>$this->input->post('hd3',TRUE),
        'PdHrgJDMinNet' => convert_rupiah($this->input->post('hdmin',TRUE)),
        'PdHrgJDMinPs1' => $this->input->post('hdmin1',TRUE),
        'PdHrgJDMinPs2' => $this->input->post('hdmin2',TRUE),
        'PdHrgJDMinPs3' =>$this->input->post('hdmin3',TRUE),
        'PdHrgBeliNet' => convert_rupiah($this->input->post('hpp',TRUE)),
        'PdHrgBeliPs1' =>$this->input->post('hpp1',TRUE),
        'PdHrgBeliPs2' => $this->input->post('hpp2',TRUE),
        'PdHrgBeliPs3' => $this->input->post('hpp3',TRUE),
    );
    $hisharga = array(
        'PdANo'     => $this->input->post('PdANo'),
        'PdHrgPL' => convert_rupiah($this->input->post('hrg',TRUE)),
        'PdHrgJKNet' => convert_rupiah($this->input->post('hjk',TRUE)),
        'PdHrgJKPs1' => $this->input->post('hjk1',TRUE),
        'PdHrgJKPs2' => $this->input->post('hjk2',TRUE),
        'PdHrgJKPs3' => $this->input->post('hjk3',TRUE),
        'PdHrgJKMinNet' => convert_rupiah($this->input->post('hjk_min',TRUE)),
        'PdHrgJKMinPs1' => $this->input->post('dis1',TRUE),
        'PdHrgJKMinPs2' => $this->input->post('dis2',TRUE),
        'PdHrgJKMinPs3' => $this->input->post('dis3',TRUE),
        'PdHrgJDNet' => convert_rupiah($this->input->post('hd',TRUE)),
        'PdHrgJDPs1' => $this->input->post('hd1',TRUE),
        'PdHrgJDPs2' => $this->input->post('hd2',TRUE),
        'PdHrgJDPs3' =>$this->input->post('hd3',TRUE),
        'PdHrgJDMinNet' => convert_rupiah($this->input->post('hdmin',TRUE)),
        'PdHrgJDMinPs1' => $this->input->post('hdmin1',TRUE),
        'PdHrgJDMinPs2' => $this->input->post('hdmin2',TRUE),
        'PdHrgJDMinPs3' =>$this->input->post('hdmin3',TRUE),
        'PdHrgBeliNet' => convert_rupiah($this->input->post('hpp',TRUE)),
        'PdHrgBeliPs1' =>$this->input->post('hpp1',TRUE),
        'PdHrgBeliPs2' => $this->input->post('hpp2',TRUE),
        'PdHrgBeliPs3' => $this->input->post('hpp3',TRUE),
        'PdHrgLsUpd' => date('ymdHi'),
        'PdHrgLsUsr' => $this->session->userdata('user_id'),
    );
    $kode = $this->input->post('PdANo');
    $this->db->where('PdANo',$kode);
    $this->db->update('mspdhrg',$harga);
    $this->db->insert('mshispdhrg', $hisharga);

    echo "ok";
}
public function update_action() 
{
    $user = $this->session->userdata("user_id");
    $np = $this->input->post('sktgid',TRUE);
    $np_old = $this->input->post('sktgid_old',TRUE);
    $npnm = $this->input->post('sktgnm',TRUE);
    $data = array(
        'PdNm' => $this->input->post('PdNm',TRUE),
        'PdNmAlias' => $this->input->post('PdNmAlias',TRUE),
        'JnsANo' => $this->input->post('JnsANo',TRUE),
        'ktgano_new' => $this->input->post('sktgid',TRUE),
        'SpANo' => $this->input->post('SpANo',TRUE),
        'MrANo' => $this->input->post('MrANo',TRUE),
        'PdSat' => $this->input->post('PdSat',TRUE),
        'PdKw' => $this->input->post('PdKw',TRUE),
        'PdIsi' => $this->input->post('PdIsi',TRUE),
        'PdUkrn' => $this->input->post('PdUkrn',TRUE),
        'PdWarna' => $this->input->post('PdWarna',TRUE),
        'PdKet' => $this->input->post('PdKet',TRUE),
        'PdExpired' => tgl_convert($this->input->post('expired',TRUE)),
        'PdLock' => 'N',
        'PdLsUpd' => date('ymdHi'),
        'PdLsUsr' => $user,
        'PdPajak' => $this->input->post('PdPajak',TRUE),
        'PdHrgLepas' => $this->input->post('PdHrgLepas',TRUE),
        'PdMinStk' => $this->input->post('PdMinStk',TRUE),
        'PdNoAlter' => $this->input->post('PdNoAlter',TRUE),
        'PdSODC' => $this->input->post('PdSODC',TRUE),
        'PdOL' => $this->input->post('PdOL',TRUE),
        'PdSmbk' => $this->input->post('PdSmbk',TRUE),
    );
    $PdANo = $this->input->post('PdANo', TRUE);
    $aksi = $this->Produk_model->update($PdANo, $data);
   
    $image = array(
        'PdANo' => $PdANo, 
        'foto' => base64_to_image($this->input->post('foto'),"upload/foto_produk/".$PdANo)
    );
    $this->db->replace('msfoto',$image);
    if ($aksi) {
        echo "edit|".$PdANo;
    }else{
        echo "edit|".$PdANo;
    }
}
function cekpromo($no=NULL){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $tgl1 = date('Ymd');
        $id = $this->input->post('pdno');
        $data = $this->db->query("SELECT * FROM trdisc t LEFT JOIN detdiscprod p ON t.DcANo=p.DcANo 
            WHERE DcLock='N' 
            AND $tgl1 BETWEEN DcTgl1 AND DcTgl2
            and t.DcJns='P' and p.PdANo='$id'");
        foreach($data->result() as $row){
            $arr[] = array(
                'DcKet'  => 'Selamat Anda Dapat Promo '.$row->DcKet,
                'DcTgl2' => $row->DcTgl2,
                'DcTgl1' => $row->DcTgl1,
                'DcPrs1' => $row->DcPrs1,
                'DcPrs2' => $row->DcPrs2,
                'DcPrs3' => $row->DcPrs3,
                'DcRp'   => $row->DcRp,
                'DcHPP1' => $row->DcHPP1,
                'DcHPP2' => $row->DcHPP2,
                'DcHPP3' => $row->DcHPP3,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        }else{
            $arr[] = array(
                'DcKet' => '',
                'DcTgl2' => '',
                'DcTgl1' => '',
            );
            echo json_encode($arr);
        }
    }
}
public function lock() 
{
    if ($_POST) {
        $id = $this->input->post("PdANo");
        $alsn = $this->input->post('AlsnPdLock');
        $row = $this->Produk_model->get_by_id($id);
        if ($row) {
            $lock = $this->Produk_model->lock($id, $alsn);
            $this->Log_model->log(strtoupper($lock)." PRODUK ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}
public function unlock($id) 
{
    $row = $this->Produk_model->get_by_id($id);
    if ($row) {
        $this->db->where('PdANo', $id);
        $this->db->update('msprod', array('PdLock' => 'N' ));
        $this->session->set_userdata('message', 'UnLock Produk Berhasil');
        redirect(site_url('produk'));
    } else {
        $this->session->set_userdata('message', 'Record Not Found');
        redirect(site_url('produk'));
    }
}
public function _rules() 
{
    $this->form_validation->set_rules('PdANo', 'PdANo', 'trim');
    $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
}
public function cari_jenis(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msjnsprod j 
        LEFT join msktgprod k on k.KtgANo=j.KtgANo
        where j.JnsANo like '%".$keyword."%' or j.JnsNm like '%".$keyword."%' group by j.JnsANo limit 20");
    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->JnsANo.'-'.$row->JnsNm,
            'id' =>$row->JnsANo,
            'nama' =>$row->JnsNm,
            'idktg' =>$row->KtgANo,
            'ktg' =>$row->KtgNm,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
    } else {
        $arr['suggestions'][] = array(
            'value' =>"Jenis tidak ditemukan",
            'id' =>"",
            'nama' =>"",
            'idktg' =>"",
            'ktg' =>"",
        );
        echo json_encode($arr);
    }
}
public function cari_merk(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msmerk j
        where j.MrANo like '%".$keyword."%' or j.MrNm like '%".$keyword."%' and j.MrLock='N' group by j.MrANo limit 20");
    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->MrANo.'-'.$row->MrNm,
            'id' =>$row->MrANo,
            'nama' =>$row->MrNm,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
    } else { 
        $arr['suggestions'][] = array(
            'value' =>"Merk tidak ditemukan",
            'id' =>"",
            'nama' =>"",
        );
        echo json_encode($arr);
    }
}
public function cari_sup(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM mssupp
        where SpANo like '%".$keyword."%' or SpNm like '%".$keyword."%' and SpLock='N' group by SpANo limit 20");
    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->SpANo.'-'.$row->SpNm,
            'id' =>$row->SpANo,
            'nama' =>$row->SpNm,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
    } else { 
        $arr['suggestions'][] = array(
            'value' =>"Jenis tidak ditemukan",
            'id' =>"",
            'nama' =>"",
        );
        echo json_encode($arr);
    }
}
public function cari_produk(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msprod 
        where PdANo like '%".$keyword."%' or PdNm like '%".$keyword."%' or PdNmAlias like '%".$keyword."%' group by PdANo limit 20");
    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->PdANo.' (sudah ada barcode) -'.$row->PdNm,
            'id' =>$row->PdANo,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
    } else { 
        $arr['suggestions'][] = array(
            'value' =>"barcode belum ada, bisa di inputkan",
            'id' => $keyword,
        );
        echo json_encode($arr);
    }
}
public function barcode(){
    $PdANo =$this->Produk_model->nourut();
    echo $PdANo;
}
function cari_filter_produk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->Produk_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $user)
        {
            echo '
            <tr ondblclick="pilih_produk($(this))">
            <td class="text-center">'.$user->PdANo.'</td>
            <td>'.$user->PdNm.'</td>
            <td>'.$user->PdSat.'</td>
            <td class="text-center">'.
            ($user->PdFormula=='Y'?'<span class="label label-danger">Ya</span>':
                '<span class="label label-success">Tidak</span>').'
            </td>
            <td class="text-center">'.
            ($user->PdLock=='Y'?'<span class="label label-danger">Ya</span>':
                '<span class="label label-success">Tidak</span>').'
            </td>
            </tr>';
        }
    }
}
function cari_filter_produkst()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->Produk_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $user)
        {
            echo '
            <tr ondblclick="stpilih_produk($(this))">
            <td class="text-center">'.$user->PdANo.'</td>
            <td>'.$user->PdNm.'</td>
            <td>'.$user->PdSat.'</td>
            <td class="text-center">'.
            ($user->PdFormula=='Y'?'<span class="label label-danger">Ya</span>':
                '<span class="label label-success">Tidak</span>').'
            </td>
            <td class="text-center">'.
            ($user->PdLock=='Y'?'<span class="label label-danger">Ya</span>':
                '<span class="label label-success">Tidak</span>').'
            </td>
            </tr>';
        }
    }
}
//filter lap lain2
function carifilter_produkln()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->Produk_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $row)
        {
            echo '
            <tr ondblclick="lnpilih_produk($(this))">
            <td class="text-center">'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->PdSat.'</td>
            <td class="text-center">'.
            ($row->PdFormula=='Y'?'<span class="label label-danger">Ya</span>':
                '<span class="label label-success">Tidak</span>').'
            </td>
            <td class="text-center">'.
            ($row->PdLock=='Y'?'<span class="label label-danger">Ya</span>':
                '<span class="label label-success">Tidak</span>').'
            </td>
            </tr>';
        }
    }
}
// end
function daftar_promo()
{
    $hanya_aktif = $this->input->post("hanya_aktif");
    $this->cek_promo($hanya_aktif,"P");
}
function cekpromo_so()
{
    $csmember = $this->input->post("member");
    $PdANo = $this->input->post("PdANo");
    $SOTgl = tgl_convert($this->input->post("SOTgl"));
    $cek = $this->db->query("SELECT * FROM mspdhrg a WHERE a.PdANo = '$PdANo'")->row();
    $hrg = $cek->PdHrgJKNet;
    $hpp = $cek->PdHrgBeliNet;
    $hrg_diskon_print_umum = "";
    $ket = "";
    $tgl1 = "";
    $tgl2 = "";
    $row = $this->db->query("SELECT * FROM trdisc a
        INNER JOIN 
        (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
            LEFT JOIN msprod b ON a.MrANo=b.MrANo WHERE b.PdANo = '$PdANo'
            UNION ALL 
            SELECT a.DcANo, a.PdANo FROM detdiscprod a WHERE a.PdANo = '$PdANo') b
        ON a.DcANo=b.DcANo
        INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
        INNER JOIN msprod d ON b.PdANo=d.PdANo
        WHERE b.PdANo = '$PdANo' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
        and a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C')
        AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
        order by a.DcAkum DESC, a.DcJns desc, a.DcLsUpd DESC
        LIMIT 0,1")->row();
    if (isset($row->DcANo)) {
        $hrg = $row->PdHrgPL - ($row->PdHrgPL*$row->DcPrs1/100);
        $hrg = $hrg - ($hrg*$row->DcPrs2/100);
        $hrg = $hrg - ($hrg*$row->DcPrs3/100);
        $hrg = $hrg - $row->DcRp;
        if ($row->DcInclHPP=="Y") {
            $hpp = $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
            $hpp = $hpp - ($hpp*$row->DcHPP2/100);
            $hpp = $hpp - ($hpp*$row->DcHPP3/100);
            $hpp = $hpp - $row->DcHPPRp;
        }
        $hrg_diskon_print_umum = hrg_diskon_print($row->PdHrgPL,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
        $ket = "Selamat Anda Dapat <b>Promo Umum</b><br>".
        $row->DcKet."<br>
        Harga : Rp ".$hrg_diskon_print_umum." = <b>Rp ".rp($hrg)."</b>";
        $tgl1 = $row->DcTgl1;
        $tgl2 = $row->DcTgl2;
    }
    if ($csmember=="M") {
        $row = $this->db->query("SELECT * FROM trdisc a
            INNER JOIN 
            (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
                LEFT JOIN msprod b ON a.MrANo=b.MrANo WHERE b.PdANo = '$PdANo'
                UNION ALL 
                SELECT a.DcANo, a.PdANo FROM detdiscprod a WHERE a.PdANo = '$PdANo') b
            ON a.DcANo=b.DcANo
            INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
            INNER JOIN msprod d ON b.PdANo=d.PdANo
            WHERE b.PdANo = '$PdANo' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
            and a.DcLock='N' AND (a.DcAkum='B' OR a.DcAkum='A')
            AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
                (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
            order by a.DcAkum DESC, a.DcJns desc
            LIMIT 0,1")->row();
        if (isset($row->DcANo)) {
            if ($row->DcAkum=="A") {
                $jns = "Promo Member Akumulatif";
                $hrgawal = $hrg;
                if ($hrg_diskon_print_umum=="") {
                    $txt_dis = hrg_diskon_print($hrgawal,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
                } else {
                    $txt_dis = $hrg_diskon_print_umum." ".hrg_diskon_print("",$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
                }
            } else {
                $jns = "Promo Member";
                $hrgawal = $row->PdHrgPL;
                $hrg_b = $hrgawal - ($hrgawal*$row->DcPrs1/100);
                $hrg_b = $hrg_b - ($hrg*$row->DcPrs2/100);
                $hrg_b = $hrg_b - ($hrg*$row->DcPrs3/100);
                $hrg_b = $hrg_b - $row->DcRp;
                $txt_dis = hrg_diskon_print($hrgawal,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
            }
            $hrg= $hrgawal - ($hrgawal*$row->DcPrs1/100);
            $hrg= $hrg - ($hrg*$row->DcPrs2/100);
            $hrg= $hrg - ($hrg*$row->DcPrs3/100);
            $hrg= $hrg - $row->DcRp;
            if ($row->DcInclHPP=="Y") {
                $hpp= $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
                $hpp= $hpp - ($hpp*$row->DcHPP2/100);
                $hpp= $hpp - ($hpp*$row->DcHPP3/100);
                $hpp= $hpp - $row->DcHPPRp;
            }
            $ket = "Selamat Anda Dapat <b>$jns</b><br>".
            $row->DcKet."<br>
            Harga : Rp ".$txt_dis." = <b>Rp ".rp($hrg)."</b>";
            $tgl1 = $row->DcTgl1;
            $tgl2 = $row->DcTgl2;
        }
    }
    $json = array(
        'hrg' => $hrg, 
        'hpp' => $hpp,
        'ket' => $ket,
        'tgl1' => tgl($tgl1),
        'tgl2' => tgl($tgl2),
    );
    echo json_encode($json);
}
private function cek_promo($hanya_aktif = "Y", $ket = "P")
{
    $PdANo = $this->input->post("PdANo");
    $cek = $this->db->query("SELECT * FROM mspdhrg a 
        WHERE a.PdANo = '$PdANo'")->row();
    $hrgumum = $cek->PdHrgJKNet;
    $hrghpp_umum = $cek->PdHrgBeliNet;
    $hrgmember = $cek->PdHrgJKNet;
    $hrghpp_member = $cek->PdHrgBeliNet;
    $hrghpp = $cek->PdHrgBeliNet;
    $row1 = $this->db->query("SELECT *, 'AKTIF' cek FROM trdisc a
        INNER JOIN 
        (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
            LEFT JOIN msprod b ON a.MrANo=b.MrANo WHERE b.PdANo = '$PdANo'
            UNION ALL 
            SELECT a.DcANo, a.PdANo FROM detdiscprod a WHERE a.PdANo = '$PdANo') b
        ON a.DcANo=b.DcANo
        INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
        INNER JOIN msprod d ON b.PdANo=d.PdANo
        WHERE b.PdANo = '$PdANo' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
        and a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C')
        AND ((a.DcIncJam='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
        order by a.DcAkum DESC, a.DcJns desc, a.DcLsUpd DESC")->result();
    if(count($row1)<10) {
        $l = 10-count($row1);
        $row2 = $this->db->query("SELECT *, 'TIDAK AKTIF' cek FROM trdisc a
            INNER JOIN 
            (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
                LEFT JOIN msprod b ON a.MrANo=b.MrANo WHERE b.PdANo = '$PdANo'
                UNION ALL 
                SELECT a.DcANo, a.PdANo FROM detdiscprod a WHERE a.PdANo = '$PdANo') b
            ON a.DcANo=b.DcANo
            INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
            INNER JOIN msprod d ON b.PdANo=d.PdANo
            WHERE b.PdANo = '$PdANo' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
            and a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C')
            AND ((a.DcIncJam='N' AND DATE_FORMAT(NOW(),'%Y%m%d') NOT BETWEEN a.DcTgl1 and a.DcTgl2))
            order by a.DcTgl2 DESC LIMIT $l")->result();
        $row1 = array_merge($row1, $row2);
    }
    $promo_umum = "";
    $hrg_diskon_print_umum = "";
    $i=0;
    foreach ($row1 as $rowu) {
        $hrg= $rowu->PdHrgPL - ($rowu->PdHrgPL*$rowu->DcPrs1/100);
        $hrg= $hrg - ($hrg*$rowu->DcPrs2/100);
        $hrg= $hrg - ($hrg*$rowu->DcPrs3/100);
        $hrg= $hrg - $rowu->DcRp;
        if ($i==0 && $rowu->cek=="AKTIF") {
            $promo_umum .= "<tr class='success'>
            <td class='text-center'><b>UMUM</b></td>
            <td width='80'><a href='".base_url("promo?q=".$rowu->DcANo)."' target='_blank'>".$rowu->DcANo."</a></td>
            <td>Ket. : ".$rowu->DcKet.
            "&ensp;<u>Jenis Promo : ".tipe_diskon($rowu->DcAkum)."</u>
            &ensp;Periode : <b>".tgl($rowu->DcTgl1)."</b> s.d. <b>".tgl($rowu->DcTgl2)."</b>
            <br>Harga Jual : Rp ".hrg_diskon_print($rowu->PdHrgPL,$rowu->DcPrs1,$rowu->DcPrs2,$rowu->DcPrs3,$rowu->DcRp)." = <strong>Rp ".rp($hrg)."</strong></td>
            <td class='text-center'><b>AKTIF</b></td>
            </tr>";
            $hrg_diskon_print_umum = hrg_diskon_print($rowu->PdHrgPL,$rowu->DcPrs1,$rowu->DcPrs2,$rowu->DcPrs3,$rowu->DcRp);
            if ($rowu->DcInclHPP=="Y") {
                $hrghpp= $rowu->PdHrgPL - ($rowu->PdHrgPL*$rowu->DcHPP1/100);
                $hrghpp= $hrghpp - ($hrghpp*$rowu->DcHPP2/100);
                $hrghpp= $hrghpp - ($hrghpp*$rowu->DcHPP3/100);
                $hrghpp= $hrghpp - $rowu->DcHPPRp;
            }
            $hrgumum = $hrg;
            $hrgmember = $hrg;
            $hrghpp_umum = $hrghpp;
            $hrghpp_member = $hrghpp;
        } else {
            if (trim($hanya_aktif)=="N") {
                $promo_umum .= "<tr style='color: #888;background: #eee;'>
                <td class='text-center'>UMUM</td>
                <td width='80'><a href='".base_url("promo?q=".$rowu->DcANo)."' target='_blank'>".$rowu->DcANo."</a></td>
                <td>Ket. : ".$rowu->DcKet.
                "&ensp;<u>Jenis Promo : ".tipe_diskon($rowu->DcAkum)."</u>
                &ensp;Periode : <b>".tgl($rowu->DcTgl1)."</b> s.d. <b>".tgl($rowu->DcTgl2)."</b>
                <br>Harga Jual : Rp ".hrg_diskon_print($rowu->PdHrgPL,$rowu->DcPrs1,$rowu->DcPrs2,$rowu->DcPrs3,$rowu->DcRp)." = <strong>Rp ".rp($hrg)."</strong></td>
                <td class='text-center'>TIDAK AKTIF</td>
                </tr>";
            }
        }
        $i++;
    }
    $row1 = $this->db->query("SELECT * FROM trdisc a
        INNER JOIN 
        (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
            LEFT JOIN msprod b ON a.MrANo=b.MrANo WHERE b.PdANo = '$PdANo'
            UNION ALL 
            SELECT a.DcANo, a.PdANo FROM detdiscprod a WHERE a.PdANo = '$PdANo') b
        ON a.DcANo=b.DcANo
        INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
        INNER JOIN msprod d ON b.PdANo=d.PdANo
        WHERE b.PdANo = '$PdANo' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
        and a.DcLock='N' AND (a.DcAkum='B' OR a.DcAkum='A')
        AND ((a.DcIncJam='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
        order by a.DcAkum DESC, a.DcJns desc")->result();
    $i=0;
    $promo_member = "";
    $txt_dis = "";
    foreach ($row1 as $rowm) {
        if ($rowm->DcAkum=="A") {
            $hrgawal = $hrgumum;
            $txt_dis = $hrg_diskon_print_umum." ".hrg_diskon_print("",$rowm->DcPrs1,$rowm->DcPrs2,$rowm->DcPrs3,$rowm->DcRp);
        } else {
            $hrgawal = $rowm->PdHrgPL;
            $txt_dis = hrg_diskon_print($hrgawal,$rowm->DcPrs1,$rowm->DcPrs2,$rowm->DcPrs3,$rowm->DcRp);
        }
        $hrg= $hrgawal - ($hrgawal*$rowm->DcPrs1/100);
        $hrg= $hrg - ($hrg*$rowm->DcPrs2/100);
        $hrg= $hrg - ($hrg*$rowm->DcPrs3/100);
        $hrg= $hrg - $rowm->DcRp;
        if ($i==0) {
            $promo_member .= "<tr class='danger'>
            <td class='text-center'><b>MEMBER</b></td>
            <td width='80'><a href='".base_url("promo?q=".$rowm->DcANo)."' target='_blank'>".$rowm->DcANo."</a></td>
            <td>Ket. : ".$rowm->DcKet.
            "&ensp;<u>Jenis Promo : ".tipe_diskon($rowm->DcAkum)."</u>
            &ensp;Periode : <b>".tgl($rowm->DcTgl1)."</b> s.d. <b>".tgl($rowm->DcTgl2)."</b>
            <br>Harga Jual : Rp ".$txt_dis." = <strong>Rp ".rp($hrg)."</strong></td>
            <td class='text-center'><b>AKTIF</b></td>
            </tr>";
            if ($rowm->DcInclHPP=="Y") {
                $hrghpp= $rowm->PdHrgPL - ($rowm->PdHrgPL*$rowm->DcHPP1/100);
                $hrghpp= $hrghpp - ($hrghpp*$rowm->DcHPP2/100);
                $hrghpp= $hrghpp - ($hrghpp*$rowm->DcHPP3/100);
                $hrghpp= $hrghpp - $rowm->DcHPPRp;
            }
            $hrgmember = $hrg;
            $hrghpp_member = $hrghpp;
        } else {
            if (trim($hanya_aktif)=="N") {
                $promo_member .= "<tr style='color: #888;background: #eee;'>
                <td class='text-center'>MEMBER</td>
                <td width='80'><a href='".base_url("promo?q=".$rowm->DcANo)."' target='_blank'>".$rowm->DcANo."</a></td>
                <td>Ket. : ".$rowm->DcKet.
                "&ensp;<u>Jenis Promo : ".tipe_diskon($rowm->DcAkum)."</u>
                &ensp;Periode : <b>".tgl($rowm->DcTgl1)."</b> s.d. <b>".tgl($rowm->DcTgl2)."</b>
                <br>Harga Jual : Rp ".$txt_dis." = <strong>Rp ".rp($hrg)."</strong></td>
                <td class='text-center'>TIDAK AKTIF</td>
                </tr>";
            }
        }
        $i++;
    }
    echo "<div class='row'>
    <table class='table table-bordered' style='
    margin-left: 2px;
    margin-bottom: 15px;'>";
    if (trim($promo_umum)=="" && trim($promo_member)=="") {
        echo "<tr class='warning'><td><i class='fa fa-warning fa-fw'></i> Belum ada promo untuk produk ini</td></tr>";
    } else {
        echo $promo_umum;
        echo $promo_member;
    }
    echo "</table>";
    $txtumum = "";
    $txthpp = "";
    if(cek_akses('hpp')){
        $txthpp = "<p>HPP : <strong class='pull-right'>Rp ".rp($hrghpp_member)."</strong></p>";
        $txtumum = "<p>HPP : <strong class='pull-right'>Rp ".rp($hrghpp_umum)."</strong></p>";
    }
    echo "<div class='col-sm-3'>
    <div class='panel panel-success' style='margin:0'>
    <div class='panel-heading'>
    <h3 class='panel-title'>Harga Umum</h3>
    </div>
    <div class='panel-body'>
    <h4>Harga Jual : <strong class='pull-right'>Rp ".rp($hrgumum)."</strong></h4>
    $txtumum
    </div>
    </div>
    </div>
    <div class='col-sm-3'>
    <div class='panel panel-danger' style='margin:0'>
    <div class='panel-heading'>
    <h3 class='panel-title'>Harga Member</h3>
    </div>
    <div class='panel-body'>
    <h4>Harga Jual : <strong class='pull-right'>Rp ".rp($hrgmember)."</strong></h4>
    $txthpp
    </div>
    </div>
    </div>
    </div>";
}
function daftar_po()
{
    $PdANo = $this->input->post("PdANo");
    $q = $this->db->select("*")
    ->from("trpo a")
    ->join("detpo b","a.poano=b.poano","inner")
    ->join("mssupp c","a.SpANo=c.SpANo","left")
    ->where("b.PdANo",$PdANo)
    ->order_by("a.potgl","DESC")
    ->get()->result();
    foreach ($q as $row) {
        echo "<tr ondblclick='window.open(\"".base_url("po?q=".$row->POANo)."\", \"_blank\")' ><td>".tgl($row->POTgl)."</td>
        <td>PO</td>
        <td>".$row->POANo."</td>
        <td>".$row->SpANo."</td>
        <td>".$row->SpNm."</td>";
        if (cek_akses('hpp')) {
            echo"<td class='text-right'>".rp($row->DPOHrgSatNet)."</td>";
        }
    }
    if (count($q)==0) {
        echo "<tr class='danger'><td colspan='6' class='text-center'>Tidak ada PO untuk produk ini</td></tr>";
    }
}
function daftar_bl()
{
    $PdANo = $this->input->post("PdANo");
    $q = $this->db->query("SELECT a.BLANo, a.BLTgl, a.BLJnsRef, b.SpANo, c.SpNm, d.PdANo, d.DBLTotNet, d.DBLTotAdj, d.DBLQty FROM trbl a
        LEFT JOIN (
            SELECT BMANo ID, BMTgl, trpo.SpANo FROM trbmrefpo
            INNER JOIN trpo ON trpo.POANo=LEFT(trbmrefpo.BMANo,15)
            UNION ALL
            SELECT PSANo AS ID, POTgl, SpANo FROM trporefso
            ) b ON a.BLANo=b.ID
        LEFT JOIN mssupp c ON b.SpANo=c.SpANo
        INNER JOIN detbl d ON a.BLANo=d.BLANo
        WHERE d.PdANo = '$PdANo'")
    ->result();
    foreach ($q as $row) {
        $ref = "";
        if ($row->BLJnsRef=="B") {
            $ref = "blrefbm";
        } elseif ($row->BLJnsRef=="P") {
            $ref = "blrefpo";
        }
        echo "<tr ondblclick='window.open(\"".base_url($ref."?q=".$row->BLANo)."\", \"_blank\");' ><td>".tgl($row->BLTgl)."</td>
        <td>".$row->BLJnsRef."</td>
        <td>".$row->BLANo."</td>
        <td>".$row->SpANo."</td>
        <td>".$row->SpNm."</td>";
        if (cek_akses('hpp')) {
            echo"<td class='text-right'>".rp(($row->DBLTotNet-$row->DBLTotAdj)/$row->DBLQty)."</td>";
        }
    }
    if (count($q)==0) {
        echo "<tr class='danger'><td colspan='6' class='text-center'>Tidak ada BL untuk produk ini</td></tr>";
    }
}
function daftar_fml()
{
    $PdANo = $this->input->post("PdANo");
    $q = $this->db->query("SELECT *,(SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo=a.DetPdANo),0)
        FROM trstok WHERE PdANo=a.DetPdANo AND GdANo<>'0000') stok,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=a.DetPdANo) booking,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk01' AND PdANo=a.DetPdANo) G08,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk03' AND PdANo=a.DetPdANo) G10,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk04' AND PdANo=a.DetPdANo) G11,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk05' AND PdANo=a.DetPdANo) G12,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk06' AND PdANo=a.DetPdANo) G131,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk07' AND PdANo=a.DetPdANo) G14,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk08' AND PdANo=a.DetPdANo) G15,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk09' AND PdANo=a.DetPdANo) G16,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk10' AND PdANo=a.DetPdANo) G17,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk11' AND PdANo=a.DetPdANo) G18,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk12' AND PdANo=a.DetPdANo) G19,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk13' AND PdANo=a.DetPdANo) G20,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk14' AND PdANo=a.DetPdANo) G21,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk15' AND PdANo=a.DetPdANo) G88,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk18' AND PdANo=a.DetPdANo) G89,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk16' AND PdANo=a.DetPdANo) G22,
    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='yk30' AND PdANo=a.DetPdANo) G99
    FROM mspdformula a
    LEFT JOIN msprod b ON a.DetPdANo=b.PdANo
    left join msmerk c on c.MrANo=b.MrANo
    WHERE a.PdANo = '$PdANo'")
    ->result();
    foreach ($q as $row) {
        echo "<tr ondblclick='window.open(\"".base_url("produk?q=".$row->PdANo)."\", \"_blank\");' ><td>".($row->PdANo)."</td>
        <td>".$row->PdNm."</td>
        <td>".$row->MrNm."</td>
        <td class='text-center'>".$row->DetQty."</td>
        <td class='text-center' style='background: #3c8dbc'>".$row->booking."</td>
        <td class='text-center' style='background: #d60c0e'>".$row->stok."</td>
        <td class='text-center'>".$row->G08."</td>
        <td class='text-center'>".$row->G10."</td>
        <td class='text-center'>".$row->G11."</td>
        <td class='text-center'>".$row->G12."</td>
        <td class='text-center'>".$row->G131."</td>
        <td class='text-center'>".$row->G14."</td>
        <td class='text-center'>".$row->G15."</td>
        <td class='text-center'>".$row->G16."</td>
        <td class='text-center'>".$row->G17."</td>
        <td class='text-center'>".$row->G18."</td>
        <td class='text-center'>".$row->G19."</td>
        <td class='text-center'>".$row->G20."</td>
        <td class='text-center'>".$row->G21."</td>
        <td class='text-center'>".$row->G88."</td>
        <td class='text-center'>".$row->G89."</td>
        <td class='text-center'>".$row->G22."</td>
        <td class='text-center'>".$row->G99."</td>";
    }
    if (count($q)==0) {
        echo "<tr class='danger'><td colspan='4' class='text-center'>Tidak ada formula produk ini</td></tr>";
    }
}
function get_foto() {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $pdano = $this->input->post("ids");
        $pdano = explode(";", $pdano);
        $fotos = "";
        for ($i=0; $i < count($pdano); $i++) { 
            if (trim($pdano[$i])!="") {
                $data = $this->db->query("SELECT * FROM msfoto WHERE PdANo = '".$pdano[$i]."'")->row();
                $foto = isset($data->foto)?($data->foto!=""?site_url($data->foto):""):"";
                $fotos .= $foto.";";
            }
        }
        echo $fotos;
    }
}
public function copy_produk() {
    $this->db->trans_start();
    $PdANo = $this->input->post("PdANo");
    $data  = $this->db->query("SELECT * from msprod where PdANo='$PdANo'")->row_array();
    $lsupd = date('ymdHi');
    $lsusr = $this->session->userdata('user_id');
    $no              = $this->Produk_model->nourut();
    $data['PdANo']   = $no;
    $data['PdNm']    = $data['PdNm']." (copy)";
    $data['PdLsUpd'] = $lsupd;
    $data['PdLsUsr'] = $lsusr;
    $this->Produk_model->insert($data);
    $harga = $this->db->query("SELECT * from mspdhrg where PdANo='$PdANo'")->row_array();
    $harga['PdANo'] = $no;
    $this->db->insert('mspdhrg', $harga);
    $harga['PdHrgLsUpd'] = $lsupd;
    $harga['PdHrgLsUsr'] = $lsusr;
    $this->db->insert('mshispdhrg', $harga);
    $foto = $this->db->query("SELECT * from msfoto where PdANo='$PdANo'")->row_array();
    if(sizeof($foto)>1) {
        $newfile = str_replace($PdANo, $no, $foto['foto']);
        @copy($foto['foto'], $newfile);
        $image = [ 'PdANo'=> $no, 'foto'=> $newfile ];
        $this->db->replace('msfoto', $image);
    }
    $this->Log_model->log("COPY PRODUK No. ".$no);
    $this->db->trans_complete();
    if($this->db->trans_status() === FALSE) {
        @unlink($newfile);
        echo "failed|".$no;
    } else {
        echo "simpan|".$no;
    }
}
}
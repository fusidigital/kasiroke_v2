<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Surat_jalan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Surat_jalan_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('sj')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'surat_jalan/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'surat_jalan_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('surat_jalan/detsj_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2], $field[3] => $value[3]);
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
            $totalRec = $this->Surat_jalan_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $sj = $this->Surat_jalan_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'surat_jalan/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'surat_jalan_data' => $sj,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('surat_jalan/list_ajax', $data, FALSE);
    }


    public function read() 
    {
        $id = $this->input->post("SJANo");
        $row = $this->Surat_jalan_model->get_by_id(str_replace("_","/",$id));
        $cekfinal = $this->Surat_jalan_model->cek_final_sj($id);
        $data = array(
          'SJANo' => isset($row->SJANo) ? $row->SJANo : "",
          'SJTgl' => isset($row->SJANo) ? ($row->SJTgl) : "",
          'SJMobil' => isset($row->SJANo) ? $row->SJMobil : "",
          'SJSopir' => isset($row->SJANo) ? $row->SJSopir : "",
          'SJKpd' => isset($row->SJANo) ? $row->SJKpd : "",
          'SJAlmt' => isset($row->SJANo) ? $row->SJAlmt : "",
          'SJKet' => isset($row->SJANo) ? $row->SJKet : "",
          'AppUsr' => isset($row->SJANo) ? $row->AppUsr : "",
          'SJAppTime' => isset($row->SJANo) ? $row->SJAppTime : "",
          'SJLsUpd' => isset($row->SJLsUpd) ? last_tgl($row->SJLsUpd) : "",
          'SJLsUsr' =>  isset($row->SJLsUsr) ? $this->Log_model->akses_terakhir($row->SJLsUsr) : "",
          'final' =>  isset($cekfinal->SOTglFnlz) ? $cekfinal->SOTglFnlz : "",
          'approve' =>  $row->SJAppUsr!='' ? "true" : "false",
          'user'     => $this->Log_model->lastuser("trsj","SJLsUsr","SJANo",(isset($row->SJANo) ? $row->SJANo : "")),
          'tgl' =>    isset($row->SJLsUpd) ? last_tgl($row->SJLsUpd) : "",
          'SJPrint' =>    isset($row->SJPrint) ? ($row->SJPrint) : "",

      );
        $this->load->view('surat_jalan/detsj_read', $data);
    }

// po ref so
    private function modal_cari_ps($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_ps';
        $config['keyword']     = '#keyword_ps';
        $config['link_func']   = 'getData_ps';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'so_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_ps($pg=0)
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
        $so = $this->Surat_jalan_model->get_data_ps($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_ps';
        $config['keyword']     = '#keyword_ps';
        $config['link_func']   = 'getData_ps';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'surat_jalan/cari_ps';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'ps_data' => $so,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_list_ps', $data, FALSE);
    }
// end po ref so

    private function modal_cari_so($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_so';
        $config['keyword']     = '#keyword_so';
        $config['link_func']   = 'getData_so';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'so_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_so($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->load->model('So_model');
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
            $field[1] => $value[1], 
            $field[2] => $value[2], 
            $field[3] => $value[3], 
            $field[4] => $value[4],
            $field[5] => $value[5],
            $field[6] => $value[6],
        );
        
        //total rows count
        $totalRec = $this->So_model->total_rows($q, $param);
        $so = $this->So_model->get_limit_data($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_so';
        $config['keyword']     = '#keyword_so';
        $config['link_func']   = 'getData_so';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'surat_jalan/cari_so';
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

        //load the view
        $this->load->view('modal/ajax_list_so', $data, FALSE);
    }

    private function modal_cari_do($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_do';
        $config['keyword']     = '#keyword_do';
        $config['link_func']   = 'getData_do';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'do_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }


    function cari_do($pg = 0)
    {   
        $this->load->model('delivery/Delivery_model');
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
        $totalRec = 10;
        $delivery = $this->Delivery_model->msj_get_limit_data($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_do';
        $config['keyword']     = '#keyword_do';
        $config['link_func']   = 'getData_do';
        $config['base_url']    = base_url().'surat_jalan/cari_do';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'do_data' => $delivery,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_list_do', $data, FALSE);
        
    }

    public function create($kode=null) 
    {
        $data1 = $this->modal_cari_so('surat_jalan/cari_so');
        $data2 = $this->modal_cari_do('surat_jalan/cari_do');
        $data3 = $this->modal_cari_ps('surat_jalan/cari_ps');

        $data = array(
            'button' => 'Simpan',
            'action' => site_url('surat_jalan/create_action'),
            'SJANo' =>  null,
            'SJTgl' => date('Ymd'),
            'SJMobil' => NULL,
            'SJSopir' => NULL,
            'SJKpd' => NULL,
            'SJAlmt' => NULL,
            'SJKet' => NULL,
            'user' => NULL,
            'tgl' => NULL,
            'sjprint' => "0",
        );
        
        $this->load->view('surat_jalan/detsj_form', $data);
        $this->load->view('modal/modal_cari_so', $data1); 
        $this->load->view('modal/modal_cari_do', $data2);
        $this->load->view('modal/modal_cari_ps', $data3);
        
    }
    
    public function create_action()
    {
        $this->db->trans_start();
        $SJANo = $this->input->post('SJANo');
        $user = $this->session->userdata("user_id");
        $ket = "i";
        if ($SJANo=="" || $SJANo==null) {
            $SJANo = $this->Surat_jalan_model->get_new_ID();
            $ket = "i";
        } else {
            $ket = "u";
        }

        $PdANo    = $this->input->post('PdANo');
        $DSJRefNo   = $this->input->post('refno');
        $DSJRefJns  = $this->input->post('jns');
        $DSJSeq  = $this->input->post('refseq');
        $DSJQty  = $this->input->post('qty');
        $PdSeri  = $this->input->post('PdSeri');

        if ($SJANo!="" && $SJANo!="0" && strlen($SJANo)==15) {
            $this->db->query("DELETE FROM detsj WHERE SJANo='$SJANo'");
        }
        for ($i=1; $i <= count($PdANo); $i++) {
            $det = array(
             'SJANo'        => $SJANo,
             'DSJSeq'       => $DSJSeq[$i],
             'DSJRefNo'     => $DSJRefNo[$i],
             'DSJRefJns'    => $DSJRefJns[$i],
             'DSJDRefSeq'   => $DSJSeq[$i],
             'PdANo'        => $PdANo[$i],
             'PdSeri'       => $PdSeri[$i],
             'DSJQty'       => $DSJQty[$i],

         );
            $this->db->insert("detsj",$det);
        }

        $tr = array(
            'SJANo'     => $SJANo,
            'SJTgl'     => tgl_convert($this->input->post('SJTgl')),
            'SJMobil'   => $this->input->post('SJMobil'),
            'SJSopir'   => $this->input->post('SJSopir'),
            'SJKpd'     => $this->input->post('SJKpd'),
            'SJAlmt'    => $this->input->post('SJAlmt'),
            'SJKet'     => $this->input->post('SJKet'),
            'SJLsUpd'   => date("ymdHi"),
            'SJLsUsr'   => $this->session->userdata('user_id'),
            'id_cabang'   => $this->session->userdata('id_cabang')
        );

        if ($ket=="i") {
            $this->Surat_jalan_model->insert($tr);
            $this->Log_model->log("CREATE SURAT JALAN ".$SJANo." Cus: ".$this->input->post('SJKpd'));
            echo "simpan|".$SJANo;
        } elseif ($ket=="u") {
            $this->Surat_jalan_model->update($SJANo, $tr);
            $this->Log_model->log("EDIT SURAT JALAN ".$SJANo." Cus: ".$this->input->post('SJKpd'));
            echo "edit|".$SJANo;
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE)
        {
            echo "ERROR: ".$this->db->_error_message();
        }

    }

    public function update(){
        $id = $this->input->post("SJANo");
        $row = $this->Surat_jalan_model->get_by_id(str_replace("_","/",$id));
        $data1 = $this->modal_cari_so('surat_jalan/cari_so');
        $data2 = $this->modal_cari_do('surat_jalan/cari_do');
        $data3 = $this->modal_cari_ps('surat_jalan/cari_ps');

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('surat_jalan/create_action'),
                'SJANo' => $row->SJANo,
                'SJTgl' => $row->SJTgl==""?date("Ymd"):$row->SJTgl,
                'SJMobil' => $row->SJMobil,
                'SJSopir' => $row->SJSopir,
                'SJKpd' => $row->SJKpd,
                'SJAlmt' => $row->SJAlmt,
                'SJKet' => $row->SJKet,
                'user'     => $this->Log_model->lastuser("trsj","id_cabang","SJANo",(isset($row->SJANo) ? $row->SJANo : "")),
                'tgl' =>    isset($row->SJLsUpd) ? last_tgl($row->SJLsUpd) : "",
                'sjprint' =>    isset($row->SJPrint) ? ($row->SJPrint) : "0",
            );

            $this->load->view('surat_jalan/detsj_form', $data);
            $this->load->view('modal/modal_cari_so', $data1); 
            $this->load->view('modal/modal_cari_do', $data2);
            $this->load->view('modal/modal_cari_ps', $data3);

        } else {
            echo "notfound";
        }
    }

    public function delete() 
    {
        $id = $this->input->post("SJANo");
        $row = $this->Surat_jalan_model->get_by_id($id);
        if (count($row)>0) {
            $this->Surat_jalan_model->delete($id);
            $this->Log_model->log("HAPUS SURAT JALAN ".$id);
            echo "OK|".$id;
        } else {
            echo "notfound|".$id;
        }
    }

    public function cek_sjdo() 
    {
        $ref = $this->input->post("ref");
        $jnsref = $this->input->post("jnsref");

        $row = $this->db->query("SELECT d.DOANo,d.PdANo,d.PdSeri,s.SJANo,s.DSJRefNo,s.PdANo,s.PdSeri 
            FROM detdo d LEFT JOIN detsj s ON d.DOANo=s.DSJRefNo
            WHERE s.DSJRefNo='$ref'")->result();

        $do = $this->db->query("SELECT d.DOANo,d.PdANo,d.PdSeri  FROM detdo d 
            WHERE d.DOANo='$ref'")->result();

        if ($row!="" && $row!=null) {
            echo "yes";
        } else {
            echo "no";
        }
    }

    public function _rules() 
    {
       $this->form_validation->set_rules('SJANo', 'SJANo', 'trim');
       $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
   }

   function cetak($id = NULL)
   {
    if ($id!=NULL) {
        $data = array(
            'data' => $this->Surat_jalan_model->get_by_id(str_replace("_","/",$id)),
            'produk'  => $this->Surat_jalan_model->get_produk_sj(str_replace("_","/",$id)),
        );
        $sjano = str_replace("_","/",$id);
        $this->db->query("UPDATE trsj 
            SET SJPrint = IFNULL(SJPrint, 0) + 1 
            WHERE SJANo = '".$sjano."'");

        $this->load->view('surat_jalan/cetak', $data);
    }
}
function pdf($id = NULL,$ket = NULL)
{
    if ($id!=NULL) {

        if ($ket=='cek') {
            $data = array(
                'data' => $this->Surat_jalan_model->get_by_id(str_replace("_","/",$id)),
                'produk'  => $this->Surat_jalan_model->get_produk_sj(str_replace("_","/",$id)),
                'sumref' =>  $this->Surat_jalan_model->sum_detref(str_replace("_","/",$id)),
            );
            $sjano = str_replace("_","/",$id);
            $this->db->query("UPDATE trsj 
                SET SJPrint = IFNULL(SJPrint, 0) + 1 
                WHERE SJANo = '".$sjano."'");

            $this->load->view('surat_jalan/cetak', $data);
        } else {

            $this->Surat_jalan_model->update_print(str_replace("_","/",$id));
            $data = array(
                'data' => $this->Surat_jalan_model->get_by_id(str_replace("_","/",$id)),
                'produk'  => $this->Surat_jalan_model->get_produk_sj(str_replace("_","/",$id)),
                'sumref' =>  $this->Surat_jalan_model->sum_detref(str_replace("_","/",$id)),
            );
            $html = $this->load->view('surat_jalan/surat_jalan_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
            $pdf =$this->SetHeaderMargin(5);
            $pdf =$this->SetFooterMargin(18);
            $pdf =$this->setMargins(10, 40, 10);
            $pdf =$this->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
        }
    } else {
        redirect(site_url('surat_jalan'));
    }
}

#ajax
function pilih_do()
{
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $ref = $this->input->post("DSJRefNo");
    $q = $this->db->select("c.PdNm,c.PdSat,d.MrNm,a.*,b.SaNm, IF(s.SOTotByr>=s.SOValue, 'LNS', 'BLM') lunas")
    ->from("detdo a")
    ->join('detsj e','e.DSJRefNo=a.DOANo AND e.PdANo=a.PdANo AND a.DDOSeq=e.DSJDRefSeq','LEFT')
    ->join('trso s','s.SOANo=LEFT(a.DOANo,15)','LEFT')
    ->join('mssales b','s.SOSales=b.SaANo','LEFT')
    ->join('msprod c','a.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->where('a.DOANo',$ref)
    ->where('e.SJANo IS NULL',null,false)
    ->where("a.DDOQty!=0",null,false)
    ->order_by("a.DOANo","ASC")
    ->get();

    if ($q->num_rows()<=0) {
        echo"sama";
    } else {
        $seq = 0;
        foreach ($q->result() as $row) {
            $seq++;
            echo '<tr>';
            echo '<td class="text-center">'.$seq.'</td>
            <td class="text-center">
            <a href="javascript:void(0);" title="Hapus Detail" onclick="hapus_pd($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></a>
            <a href="javascript:void(0);" title="Hapus Per DO" onclick="hapus_pd_ref($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> DO</a>
            </td>
            <td class="text-center">DO</td>
            <td class="text-center"><a href="'.base_url("delivery?q=").$row->DOANo.'" target="_blank">'.$row->DOANo.'</a></td>
            <td class="text-center">'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td>'.$row->PdSeri.'</td>
            <td class="text-center">'.$row->DDOQty.'</span></td>
            <td class="text-center">'.$row->SaNm.'</td>
            <td class="text-center">
            <span class="nett">'.$row->lunas.'</span>
            <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inrefno" name="refno['.$seq.']" value="'.$row->DOANo.'">
            <input type="hidden" class="inrefseq" name="refseq['.$seq.']" value="'.$row->DDOSeq.'">
            <input type="hidden" class="inqty" name="qty['.$seq.']" value="'.$row->DDOQty.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->PdSeri.'">
            <input type="hidden" class="injns" name="jns['.$seq.']" value="DO">
            </td>
            </tr>';
        }
    }
}
}

function pilih_ps()
{
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $ref = $this->input->post("DSJRefNo");
    $q = $this->db->select("c.PdNm,c.PdSat,d.MrNm,a.*,b.SaNm, IF(s.SOTotByr>=s.SOValue, 'LNS', 'BLM') lunas")
    ->from("detporefso a")
    ->join('detsj e','e.DSJRefNo=a.PSANo AND e.PdANo=a.PdANo AND a.DPSSeq=e.DSJDRefSeq','LEFT')
    ->join('trso s','s.SOANo=LEFT(a.PSANo,15)','LEFT')
    ->join('mssales b','s.SOSales=b.SaANo','LEFT')
    ->join('msprod c','a.PdANo=c.PdANo','LEFT')
    ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
    ->where("a.PSANo",$ref)
    ->where('e.SJANo IS NULL',null,false)
    ->where("a.DPOQty!=0",null,false)
    ->order_by("a.PSANo","ASC")
    ->get();

    if ($q->num_rows()<=0) {
        echo"sama";
    } else {
        $seq = 0;
        foreach ($q->result() as $row) {
            $seq++;
            echo '<tr>
            <td class="text-center">'.$seq.'</td>
            <td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_pd($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></a>
            <a href="javascript:void(0);" title="Hapus Per PS" onclick="hapus_pd_ref($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> PS</a>
            </td>';
            echo '
            <td class="text-center">PS</td>
            <td class="text-center">'.$row->PSANo.'</td>
            <td class="text-center">'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td>'.$row->PdSeri.'</td>
            <td class="text-center">'.$row->DPOQty.'</span></td>
            <td class="text-center">'.$row->SaNm.'</td>
            <td class="text-center">
            <span class="nett">'.$row->lunas.'</span>
            <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inrefno" name="refno['.$seq.']" value="'.$row->PsANo.'">
            <input type="hidden" class="inrefseq" name="refseq['.$seq.']" value="'.$row->DPSSeq.'">
            <input type="hidden" class="inqty" name="qty['.$seq.']" value="'.$row->DPOQty.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->PdSeri.'">
            <input type="hidden" class="injns" name="jns['.$seq.']" value="PS">
            </td>
            </tr>';
        }
    }
}
}


function tambah_produk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $jns = $this->input->post("DSJRefJns");
        $ref = $this->input->post("DSJRefNo");
        $sjano = $this->input->post("SJANo");

        $ket = "";
        if ($jns=="DO") {
            $q = $this->db->query("SELECT a.*, a.doano as id, a.DDOQty as qty, a.DDOSeq as seq, b.SJANo
                FROM detdo a
                LEFT JOIN detsj b ON a.DOANo=b.DSJRefNo AND b.PdANo=a.PdANo AND a.DDOSeq=b.DSJDRefSeq
                WHERE DOANo='$ref' AND DDOQty!=0
                AND b.SJANo IS NULL");
        } else if ($jns=="SO") {
            $q = $this->db->query("SELECT *, soano as id, DSOQty as qty, DSOSeq as seq FROM detso WHERE soano='$ref'");
        } else if ($jns=="PO") {
            $q = $this->db->query("SELECT *, poano as id, DPOQty as qty, DPOSeq as seq FROM detpo WHERE poano='$ref'");
        } else if ($jns=="PS") {
            $q = $this->db->query("SELECT *, psano as id, DPOQty as qty, DPSSeq as seq FROM detporefso WHERE psano='$ref'");
        }

        foreach ($q->result() as $row) {
            $data = array(
             'SJANo'        => $sjano,
             'DSJSeq'       => $row->seq,
             'DSJRefNo'     => $row->id,
             'DSJRefJns'    => $jns,
             'DSJDRefSeq'   => $row->seq,
             'PdANo'        => $row->PdANo,
             'PdSeri'       => $row->PdSeri,
             'DSJQty'       => $row->qty,
         );
            $this->db->insert("detsj",$data);
        }

        if ($q->num_rows()<=0) {
            echo $jns." ".$ref." Sudah di SJ Semua";
        } else {
            echo "OK";
        }
    }
}

function get_produk($akses = NULL)
{
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $q = $this->Surat_jalan_model->get_produk($this->input->post("SJANo"));
    $seq=0;
    foreach ($q as $row) {
        $seq++;
        echo '<tr>';
        echo '<td class="text-center">'.$seq.'</td>';
        if ($akses!="read") {
            echo '
            <td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_pd($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></a>
            <a href="javascript:void(0);" title="Hapus Per '.$row->DSJRefJns.'" onclick="hapus_pd_ref($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> '.$row->DSJRefJns.'</a>
            </td>';
        }
        echo '
        <td class="text-center">'.$row->DSJRefJns.'</td>
        <td class="text-center"><a href="'.base_url("delivery?q=").$row->DSJRefNo.'" target="_blank">'.$row->DSJRefNo.'</a><br><small style="font-size:11px;">'.$row->inv.'</small></td>
        <td class="text-center">'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td>'.$row->MrNm.'</td>
        <td class="text-center">'.$row->PdSat.'</td>
        <td>'.$row->PdSeri.'</td>
        <td class="text-center">'.$row->DSJQty.'</span></td>
        <td class="text-center">'.$row->SaNm.'</td>
        <td class="text-center">
        <span class="lns">'.$row->lunas.'</span>
        <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
        <input type="hidden" class="inrefno" name="refno['.$seq.']" value="'.$row->DSJRefNo.'">
        <input type="hidden" class="inrefseq" name="refseq['.$seq.']" value="'.$row->DSJSeq.'">
        <input type="hidden" class="inqty" name="qty['.$seq.']" value="'.$row->DSJQty.'">
        <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->PdSeri.'">
        <input type="hidden" class="injns" name="jns['.$seq.']" value="'.$row->DSJRefJns.'">
        </td>
        </tr>';
    }
}
}

function export_xl()
{
    if($_POST){
        ini_set('memory_limit', '-1');
        $tgl1 = tgl_convert($this->input->post('tgl1'));
        $tgl2 = tgl_convert($this->input->post('tgl2'));
        $data = $this->db->query("SELECT a.SJTgl, a.SJANo, c.DOANo, a.SJKpd, a.SJAlmt, a.SJKet, IF(d.SOValue-d.SOTotByr=0,'LUNAS','BELUM LUNAS') sts FROM trsj a 
            INNER JOIN detsj b ON a.SJANo=b.SJANo
            INNER JOIN detdo c ON c.DOANo=b.DSJRefNo
            INNER JOIN trso d ON d.SOANo=LEFT(c.DOANo,15)
            WHERE a.SJTgl BETWEEN $tgl1 AND $tgl2
            GROUP BY a.SJANo, c.DOANo")->result();

        $this->load->library("excel");
        $this->excel->getProperties()->setCreator("Qhomepro");
        $this->excel->getProperties()->setTitle("Data Surat Jalan");
        $center = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            )
        );
        $border = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        $val = array("Tgl SJ","No. SJ","No. DO","Nama Customer SJ","Alamat SJ","Ket. SJ","Status");
        $this->excel->createSheet();
        $this->excel->setActiveSheetIndex(0);
        $this->excel->getActiveSheet()->getStyle("A1:G1")->applyFromArray($center);
        $this->excel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);
        $this->excel->getActiveSheet()->getRowDimension('1')->setRowHeight(25);
        $this->excel->getActiveSheet()->setCellValue('A1', $val[0]);
        $this->excel->getActiveSheet()->setCellValue('B1', $val[1]);
        $this->excel->getActiveSheet()->setCellValue('C1', $val[2]);
        $this->excel->getActiveSheet()->setCellValue('D1', $val[3]);
        $this->excel->getActiveSheet()->setCellValue('E1', $val[4]);
        $this->excel->getActiveSheet()->setCellValue('F1', $val[5]);
        $this->excel->getActiveSheet()->setCellValue('G1', $val[6]);
        
        $i = 1;
        foreach ($data as $row) {
            $i++;
            $this->excel->getActiveSheet()->setCellValue('A'.$i, $row->SJTgl);
            $this->excel->getActiveSheet()->setCellValue('B'.$i, $row->SJANo);
            $this->excel->getActiveSheet()->setCellValue('C'.$i, $row->DOANo);
            $this->excel->getActiveSheet()->setCellValue('D'.$i, $row->SJKpd);
            $this->excel->getActiveSheet()->setCellValue('E'.$i, $row->SJAlmt);
            $this->excel->getActiveSheet()->setCellValue('F'.$i, $row->SJKet);
            $this->excel->getActiveSheet()->setCellValue('G'.$i, $row->sts);
        }
        $this->excel->getActiveSheet()->getStyle("A1:G".$i)->applyFromArray($border);

        foreach(range('A','G') as $columnID) {
            $this->excel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $filename='tmp/Surat Jalan '.$tgl1.' sd '.$tgl2.'.xls';                
        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel2007');  
        $objWriter->save($filename);
        redirect($filename);
    } else {
        redirect('surat_jalan');
    }
}

function hapus_pd()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $id = $this->input->post("ID");
        $ex = explode('&', $id);
        $DSJRefNo = $ex[0];
        $PdANo = $ex[1];
        $kondisi = array(
            'SJANo' => $this->input->post("SJANo"),
            'DSJRefNo' => $DSJRefNo,
            'PdANo' => $PdANo,
        );
        $this->Surat_jalan_model->delete_det($kondisi);
        $this->Log_model->log("HAPUS DETAIL SURAT JALAN ".$this->input->post("SJANo")." REF: ".$DSJRefNo." PRODUK:".$PdANo);
        $this->get_produk();
    }
}

}


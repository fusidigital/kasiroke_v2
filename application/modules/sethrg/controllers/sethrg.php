<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Sethrg extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Sethrg_model','Log_model','rb/Rb_model'));
        $this->load->library('form_validation');
        cek_session();
    }
    public function index($act = "", $id = "")
    {
        if(cek_akses('rsh')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'sethrg/search';
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'sethrg_data' => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('sethrg/trsethrg_list', $data);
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
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
         $totalRec = $this->Sethrg_model->total_rows($q, $param);
     }
     $order = "ASC";
     if ($this->input->post('desc')=="true") {
        $order = "DESC";
    }
    $sethrg = $this->Sethrg_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 6;
    $config['base_url']    = base_url().'sethrg/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
        //get the posts data
    $data = array(
        'sethrg_data' => $sethrg,
        'q' => $q,
        'pagination' => $this->ajax_pagination->create_links(),
        'total_rows' => $config['total_rows'],
        'start' => $start,
    );
        //load the view
    $this->load->view('sethrg/ajax_list', $data, FALSE);
}
private function modal_cari_produk($url = '')
{
    $this->load->library('Ajax_pagination');
        //pagination configuration
    $config['target']      = '#tbl_data_produk';
    $config['keyword']     = '#keyword_p';
    $config['link_func']   = 'getData_produk';
    $config['base_url']    = base_url().$url;
    $this->ajax_pagination->initialize($config);
        //get the posts data
    $data = array(
        'data'      => NULL,
        'q'         => NULL,
        'pagination'=> NULL,
        'total_rows'=> NULL,
        'start'     => NULL,
        'script' => $this->ajax_pagination->create_script(),
    );
    return $data;
}
public function cari_produk($pg=0)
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
    $totalRec = $this->Rb_model->total_rows_produk($q, $param);
    $prod = $this->Rb_model->get_limit_data_produk($this->perPage, $start, $q, $param);
        //pagination configuration
    $config['target']      = '#tbl_data_produk';
    $config['keyword']     = '#keyword_p';
    $config['link_func']   = 'getData_produk';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'sethrg/cari_produk';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
        //get the posts data
    $data = array(
        'data' => $prod,
        'q' => $q,
        'pagination' => $this->ajax_pagination->create_links(),
        'total_rows' => $config['total_rows'],
        'start' => $start,
        'script' => $this->ajax_pagination->create_script(),
    );
        //load the view
    $this->load->view('modal/ajax_produk', $data, FALSE);
}
public function read() 
{
    $id = $this->input->post("SHANo");
    $row = $this->Sethrg_model->ambil_brg($id);
    $data = array(
     'button' => 'Update',
     'action' => site_url('produk/update_action'),
     'SHANo' => isset($row->SHANo) ? $row->SHANo : "",
     'SHTgl' => isset($row->SHTgl) ? tgl($row->SHTgl) : "",
     'SHTglRnc' => isset($row->SHTglRnc) ? tgl($row->SHTglRnc) : "",
     'SHKet' => isset($row->SHKet) ? $row->SHKet : "",
     'SHLock' => isset($row->SHLock) ? $row->SHLock : "",
     'SHLsUpd' => isset($row->SHLsUpd) ? $row->SHLsUpd : "",
     'SHLsUsr' => isset($row->SHLsUsr) ? $row->SHLsUsr : "",
     'SHLsUsrNm' => isset($row->SHLsUsrNm) ? $row->SHLsUsrNm : "",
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
 );
    $this->load->view('sethrg/trsethrg_read', $data);
}
public function create() 
{
    $data = array(
        'button' => 'Create',
        'action' => site_url('sethrg/create_action'),
        'SHANo' => null,
        'SHTgl' => set_value('SHTgl'),
        'SHTglRnc' => set_value('SHTglRnc'),
        'SHKet' => set_value('SHKet'),
        'PdANo' => set_value('PdANo'),
        'PdNm' => set_value('PdNm'),
        'JnsANo' => set_value('JnsANo'),
    );
    $data1 = $this->modal_cari_produk('sethrg/cari_produk');
    $this->load->view('modal/modal_cari_produk', $data1);
    $this->load->view('sethrg/trsethrg_form', $data);
}
public function create_action() 
{
    $tgl = substr(($this->input->post('SHTgl')),2,4);
    $SHANo = $this->input->post('SHANo');
    $ket = "i";
    if ($SHANo=="" || $SHANo==null) {
        $SHANo = $this->Sethrg_model->nourut();
        $ket = "i";
    } else {
        $ket = "u";
    }
    //simpan detail
    if ($SHANo!="" && $SHANo!="0") {
        $this->db->query("DELETE FROM detsethrg WHERE SHANo='$SHANo'");
    }
    $PdANo = $this->input->post("inPdANo");
    $PdHrgPL = $this->input->post("inrpricelist");
    $PdHrgJKPs1 = $this->input->post("inrhjk_dis1");
    $PdHrgJKPs2 = $this->input->post("inrhjk_dis2");
    $PdHrgJKPs3 = $this->input->post("inrhjk_dis3");
    $PdHrgJKNet = $this->input->post("inrhjk");
    $PdHrgJKMinPs1 = $this->input->post("inrhjkmin_d1");
    $PdHrgJKMinPs2 = $this->input->post("inrhjkmin_d2");
    $PdHrgJKMinPs3 = $this->input->post("inrhjkmin_d3");
    $PdHrgJKMinNet = $this->input->post("inrhjk_min");
    $PdHrgJDPs1 = $this->input->post("inrhd1");
    $PdHrgJDPs2 = $this->input->post("inrhd2");
    $PdHrgJDPs3 = $this->input->post("inrhd3");
    $PdHrgJDNet = $this->input->post("inrhdd");
    $PdHrgJDMinPs1 = $this->input->post("inrhdmin1");
    $PdHrgJDMinPs2 = $this->input->post("inrhdmin2");
    $PdHrgJDMinPs3 = $this->input->post("inrhdmin3");
    $PdHrgJDMinNet = $this->input->post("inrhddmin");
    $PdHrgBeliPs1 = $this->input->post("inrhpp1");
    $PdHrgBeliPs2 = $this->input->post("inrhpp2");
    $PdHrgBeliPs3 = $this->input->post("inrhpp3");
    $PdHrgBeliNet = $this->input->post("inrhpp");
    for ($i=1; $i <= count($PdANo); $i++) {
        $det = array(
            'SHANo' => $SHANo,
            'PdANo' => $PdANo[$i],
            'DSHPL' => str_replace(",", "",$PdHrgPL[$i]),
            'DSHJKPs1' => ($PdHrgJKPs1[$i]), 
            'DSHJKPs2' => ($PdHrgJKPs2[$i]), 
            'DSHJKPs3' => ($PdHrgJKPs3[$i]), 
            'DSHJKNet' => str_replace(",", "",$PdHrgJKNet[$i]), 
            'DSHJKMinPs1' => ($PdHrgJKMinPs1[$i]), 
            'DSHJKMinPs2' => ($PdHrgJKMinPs2[$i]), 
            'DSHJKMinPs3' => ($PdHrgJKMinPs3[$i]), 
            'DSHJKMinNet' => str_replace(",", "",$PdHrgJKMinNet[$i]), 
            'DSHJDPs1' => ($PdHrgJDPs1[$i]), 
            'DSHJDPs2' => ($PdHrgJDPs2[$i]), 
            'DSHJDPs3' => ($PdHrgJDPs3[$i]), 
            'DSHJDNet' => str_replace(",", "",$PdHrgJDNet[$i]), 
            'DSHJDMinPs1' => ($PdHrgJDMinPs1[$i]), 
            'DSHJDMinPs2' => ($PdHrgJDMinPs2[$i]), 
            'DSHJDMinPs3' => ($PdHrgJDMinPs3[$i]), 
            'DSHJDMinNet' => str_replace(",", "",$PdHrgJDMinNet[$i]), 
            'DSHBeliPs1' => ($PdHrgBeliPs1[$i]), 
            'DSHBeliPs2' => ($PdHrgBeliPs2[$i]), 
            'DSHBeliPs3' => ($PdHrgBeliPs3[$i]), 
            'DSHBeliNet' => str_replace(",", "",$PdHrgBeliNet[$i]), 
        );
        $this->db->insert('detsethrg', $det);
    }
    $data = array(
        'SHANo' => $SHANo,
        'SHTgl' => tgl_convert($this->input->post('SHTgl')),
        'SHTglRnc' => tgl_convert($this->input->post('SHTglRnc')),
        'SHKet' => $this->input->post('ket'),
        'SHLock' => 'N',
        'SHLsUpd' => date('ymdHi'),
        'SHLsUsr' => $this->session->userdata('user_id'),
    );
    if ($ket=="i") {
        $this->Sethrg_model->insert($data);
        $this->Log_model->log("CREATE SETTING HARGA. ".$SHANo."");
        echo "simpan";
    } elseif ($ket=="u") {
        $this->Sethrg_model->update($this->input->post('SHANo'), $data);
        $this->Log_model->log("EDIT SETTING HARGA. ".$SHANo." ");
        echo "edit";
    }
}
public function update() 
{
    $id = $this->input->post("SHANo");
    $row = $this->Sethrg_model->ambil_brg($id);
    $data = array(
     'button' => 'Update',
     'action' => site_url('produk/update_action'),
     'SHANo' => isset($row->SHANo) ? $row->SHANo : "",
     'SHTgl' => isset($row->SHTgl) ? tgl($row->SHTgl) : "",
     'SHTglRnc' => isset($row->SHTglRnc) ? tgl($row->SHTglRnc): "",
     'SHKet' => isset($row->SHKet) ? $row->SHKet : "",
     'SHLock' => isset($row->SHLock) ? $row->SHLock : "",
     'SHLsUpd' => isset($row->SHLsUpd) ? $row->SHLsUpd : "",
     'SHLsUsr' => isset($row->SHLsUsr) ? $row->SHLsUsr : "",
     'SHLsUsrNm' => isset($row->SHLsUsrNm) ? $row->SHLsUsrNm : "",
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
 );
    $data1 = $this->modal_cari_produk('sethrg/cari_produk');
    $this->load->view('modal/modal_cari_produk', $data1);
    $this->load->view('sethrg/trsethrg_form', $data);
}
#ajax
function tambah_produk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
       $in = $this->Sethrg_model->insert_detailhrg();
       $this->Sethrg_model->insert_no_sethrg($this->input->post("SHANo"));
       $this->get_produk();
   }
}
function his_realisasi()
{  
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
} else {
    $q = $this->db->query("select * from exesethrg a left join msuserid b on a.ESHLsUsr=b.UsrANo
     where a.SHANo='".$this->input->post("SHANo")."'");
    $i=0;
    foreach ($q->result() as $row) {
        $i++;
        echo '<tr>';
        echo'
        <td>'.last_tgl($row->ESHLsUpd).'</td>
        <td>'.$row->UsrNm.'</td>
        </tr>';
    }
}
}
function get_produk($akses=null)
{  
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
} else {
    $q = $this->Sethrg_model->tampil_produk($this->input->post("SHANo"));
    $i=0;
    foreach ($q as $row) {
        $i++;
        echo '<tr ondblclick="read_detail($(this), '.$row->PdANo.')">';
        echo'<td>'.$i.'</td>';
        if ($akses!="read") {
            echo'<td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk"
            onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>';
        }
        echo'<td>'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td>'.$row->MrNm.'</td>
        <td>'.$row->PdSat.'</td>
        <td>'.rp($row->DSHPL).'</td>
        <td>'.$row->DSHJKPs1.'</td>
        <td>'.$row->DSHJKPs2.'</td>
        <td>'.$row->DSHJKPs3.'</td>
        <td>'.rp($row->DSHJKNet).'</td>
        <td>'.$row->DSHJKMinPs1.'</td>
        <td>'.$row->DSHJKMinPs2.'</td>
        <td>'.$row->DSHJKMinPs3.'</td>
        <td>'.rp($row->DSHJKMinNet).'</td>
        <td>'.$row->DSHJDPs1.'</td>
        <td>'.$row->DSHJDPs2.'</td>
        <td>'.$row->DSHJDPs3.'</td>
        <td>'.rp($row->DSHJDNet).'</td>
        <td>'.$row->DSHJDMinPs1.'</td>
        <td>'.$row->DSHJDMinPs2.'</td>
        <td>'.$row->DSHJDMinPs3.'</td>
        <td>'.rp($row->DSHJDMinNet).'</td>
        <td>'.$row->DSHBeliPs1.'</td>
        <td>'.$row->DSHBeliPs2.'</td>
        <td>'.$row->DSHBeliPs3.'</td>
        <td class="text-right">
        <span style="color:red" class="DSHBeliNet">'.rp($row->DSHBeliNet).'</span>
        <input type="hidden" class="inPdANo" name="inPdANo['.$i.']" value="'.$row->PdANo.'">
        <input type="hidden" class="inrpricelist" name="inrpricelist['.$i.']" value="'.($row->DSHPL).'">
        <input type="hidden" class="inrhjk_dis1" name="inrhjk_dis1['.$i.']" value="'.$row->DSHJKPs1.'">
        <input type="hidden" class="inrhjk_dis2" name="inrhjk_dis2['.$i.']" value="'.$row->DSHJKPs2.'">
        <input type="hidden" class="inrhjk_dis3" name="inrhjk_dis3['.$i.']" value="'.$row->DSHJKPs3.'">
        <input type="hidden" class="inrhjk" name="inrhjk['.$i.']" value="'.($row->DSHJKNet).'">
        <input type="hidden" class="inrhjkmin_d1" name="inrhjkmin_d1['.$i.']" value="'.$row->DSHJKMinPs1.'">
        <input type="hidden" class="inrhjkmin_d2" name="inrhjkmin_d2['.$i.']" value="'.$row->DSHJKMinPs2.'">
        <input type="hidden" class="inrhjkmin_d3" name="inrhjkmin_d3['.$i.']" value="'.$row->DSHJKMinPs3.'">
        <input type="hidden" class="inrhjk_min" name="inrhjk_min['.$i.']" value="'.($row->DSHJKMinNet).'">
        <input type="hidden" class="inrhd1" name="inrhd1['.$i.']" value="'.$row->DSHJDPs1.'">
        <input type="hidden" class="inrhd2" name="inrhd2['.$i.']" value="'.$row->DSHJDPs2.'">
        <input type="hidden" class="inrhd3" name="inrhd3['.$i.']" value="'.$row->DSHJDPs3.'">
        <input type="hidden" class="inrhdd" name="inrhdd['.$i.']" value="'.($row->DSHJDNet).'">
        <input type="hidden" class="inrhdmin1" name="inrhdmin1['.$i.']" value="'.$row->DSHJDMinPs1.'">
        <input type="hidden" class="inrhdmin2" name="inrhdmin2['.$i.']" value="'.$row->DSHJDMinPs2.'">
        <input type="hidden" class="inrhdmin3" name="inrhdmin3['.$i.']" value="'.$row->DSHJDMinPs3.'">
        <input type="hidden" class="inrhddmin" name="inrhddmin['.$i.']" value="'.($row->DSHJDMinNet).'">
        <input type="hidden" class="inrhpp1" name="inrhpp1['.$i.']" value="'.$row->DSHBeliPs1.'">
        <input type="hidden" class="inrhpp2" name="inrhpp2['.$i.']" value="'.$row->DSHBeliPs2.'">
        <input type="hidden" class="inrhpp3" name="inrhpp3['.$i.']" value="'.$row->DSHBeliPs3.'">
        <input type="hidden" class="inrhpp" name="inrhpp['.$i.']" value="'.($row->DSHBeliNet).'">
        </td>
        </tr>';
    }
}
}
//Hapus detail po (detpo)
function hapus_sethrg()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $kondisi = array(
            'SHANo' => $this->input->post("SHANo"),
            'PdANo' => $this->input->post("PdANo"),
        );
        $this->Sethrg_model->delete_detail($kondisi);
        $this->get_produk();
    }
}
public function lock() 
{
    if ($_POST) {
        $id = $this->input->post("SHANo");
        $row = $this->Sethrg_model->get_by_id($id);
        if ($row) {
            $lock = $this->Sethrg_model->lock($id);
            $this->Log_model->log(strtoupper($lock)." SETTING HARGA ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    } 
}
public function copy_produk()
{
    $this->db->trans_start();
    $SHANo = $this->input->post("SHANo");
    $data = $this->db->query("SELECT * FROM trsethrg WHERE SHANo='$SHANo'")->row_array();
    $tglrnc = date('ymdHi');
    $lsusr = $this->session->userdata('user_id');
    $no              = $this->Sethrg_model->nourut();
    $data['SHANo']   = $no;
    $data['SHKet']    = $data['SHKet']." (copy)";
    $data['SHTglRnc'] = $tglrnc;
    $data['SHTgl'] = $tglrnc;
    $data['SHLsUsr'] = $lsusr;
    $this->Sethrg_model->insert($data);
    $detset = $this->db->query("SELECT * FROM detsethrg WHERE SHANo = '$SHANo'")->result();
    for($i = 0; $i<count($detset); $i++){
         $PdANo     = $detset[$i]->PdANo;
         $DSHPL     = $detset[$i]->DSHPL;
         $DSHJKPs1     = $detset[$i]->DSHJKPs1;
         $DSHJKPs2     = $detset[$i]->DSHJKPs2;
         $DSHJKPs3     = $detset[$i]->DSHJKPs3;
         $DSHJKNet     = $detset[$i]->DSHJKNet;
         $DSHJKMinPs1     = $detset[$i]->DSHJKMinPs1;
         $DSHJKMinPs2     = $detset[$i]->DSHJKMinPs2;
         $DSHJKMinPs3     = $detset[$i]->DSHJKMinPs3;
         $DSHJKMinNet = $detset[$i]->DSHJKMinNet;
         $DSHJDPs1 = $detset[$i]->DSHJDPs1;
         $DSHJDPs2 = $detset[$i]->DSHJDPs2;
         $DSHJDPs3 = $detset[$i]->DSHJDPs3;
         $DSHJDNet = $detset[$i]->DSHJDNet;
         $DSHJDMinPs1 = $detset[$i]->DSHJDMinPs1;
         $DSHJDMinPs2 = $detset[$i]->DSHJDMinPs2;
         $DSHJDMinPs3 = $detset[$i]->DSHJDMinPs3;
         $DSHJDMinNet = $detset[$i]->DSHJDMinNet;
         $DSHBeliPs1 = $detset[$i]->DSHBeliPs1;
         $DSHBeliPs2 = $detset[$i]->DSHBeliPs2;
         $DSHBeliPs3 = $detset[$i]->DSHBeliPs3;
         $DSHBeliNet = $detset[$i]->DSHBeliNet;
         $this->db->insert('detsethrg', ['SHANo' => $no,'PdANo' => $PdANo,'DSHPL' => $DSHPL,'DSHJKPs1' => $DSHJKPs1,'DSHJKPs2' => $DSHJKPs2,'DSHJKPs3' => $DSHJKPs3,'DSHJKNet' => $DSHJKNet,'DSHJKMinPs1' => $DSHJKMinPs1,'DSHJKMinPs2' => $DSHJKMinPs2,'DSHJKMinPs3' => $DSHJKMinPs3,'DSHJKMinNet' => $DSHJKMinNet,'DSHJDPs1' => $DSHJDPs1,'DSHJDPs2' => $DSHJDPs2,'DSHJDPs3' => $DSHJDPs3,'DSHJDNet' => $DSHJDNet,'DSHJDMinPs1' => $DSHJDMinPs1,'DSHJDMinPs2' => $DSHJDMinPs2,'DSHJDMinPs3' => $DSHJDMinPs3,'DSHJDMinNet' => $DSHJDMinNet,'DSHBeliPs1' => $DSHBeliPs1,'DSHBeliPs2' => $DSHBeliPs2,'DSHBeliPs3' => $DSHBeliPs3,'DSHBeliNet' => $DSHBeliNet]
            );
    }
     $this->Log_model->log("COPY RENCANA SETTING HARGA No. ".$no);
      $this->db->trans_complete();
      if($this->db->trans_status() === FALSE){
        echo "failed|".$no;
    }else{
        echo "simpan|".$no;
    }
} 
function realisasi()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $produk = $this->Sethrg_model->get_produk_detail($this->input->post("SHANo"));
        $this->db->query("update trsethrg set SHTglRnc='".date('Ymd')."' where SHANo='".$this->input->post("SHANo")."' ");
        foreach ($produk->result() as $data) {
            $prod = array(
                'PdANo' => $data->PdANo, 
                'PdHrgPL' => $data->DSHPL, 
                'PdHrgJKPs1' => $data->DSHJKPs1, 
                'PdHrgJKPs2' => $data->DSHJKPs2, 
                'PdHrgJKPs3' => $data->DSHJKPs3, 
                'PdHrgJKNet' => $data->DSHJKNet, 
                'PdHrgJKMinPs1' => $data->DSHJKMinPs1, 
                'PdHrgJKMinPs2' => $data->DSHJKMinPs2, 
                'PdHrgJKMinPs3' => $data->DSHJKMinPs3, 
                'PdHrgJKMinNet' => $data->DSHJKMinNet, 
                'PdHrgJDPs1' => $data->DSHJDPs1, 
                'PdHrgJDPs2' => $data->DSHJDPs2, 
                'PdHrgJDPs3' => $data->DSHJDPs3, 
                'PdHrgJDNet' => $data->DSHJDNet, 
                'PdHrgJDMinPs1' => $data->DSHJDMinPs1, 
                'PdHrgJDMinPs2' => $data->DSHJDMinPs2, 
                'PdHrgJDMinPs3' => $data->DSHJDMinPs3, 
                'PdHrgJDMinNet' => $data->DSHJDMinNet, 
                'PdHrgBeliPs1' => $data->DSHBeliPs1, 
                'PdHrgBeliPs2' => $data->DSHBeliPs2, 
                'PdHrgBeliPs3' => $data->DSHBeliPs3, 
                'PdHrgBeliNet' => $data->DSHBeliNet, 
            ); 
            $this->db->where('PdANo',$data->PdANo);
            $this->db->update('mspdhrg',$prod);
            $prod['PdHrgLsUpd']= date('ymdHi');
            $prod['PdHrgLsUsr']= $this->session->userdata('user_id');
            $this->db->insert("mshispdhrg", $prod);
        }
        $seq = $this->db->query("SELECT ESHSeq FROM exesethrg h WHERE h.SHANo='".$this->input->post("SHANo")."' ORDER BY ESHSeq DESC LIMIT 1")->row();
        $kondisi = array(
            'SHANo' => $this->input->post("SHANo"),
            'ESHSeq' => $seq->ESHSeq+1,
            'ESHLsUpd' => date('ymdHi'),
            'ESHLsUsr' => $this->session->userdata('user_id'),
        );
        $this->db->insert('exesethrg',$kondisi);
        echo "ok";
    }
}
public function cari(){
    $keyword = $this->input->get("query");
    $data = $this->db->query("SELECT * FROM msprod p 
        LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        WHERE (p.PdANo LIKE '%".$keyword."%') GROUP BY p.PdANo LIMIT 20");
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'pricelist' => rupiah($row->PdHrgPL),
            'hjkmin' => rupiah($row->PdHrgJKMinNet),
            'PdHrgJKPs1' => $row->PdHrgJKPs1,
            'PdHrgJKPs2' => $row->PdHrgJKPs2,
            'PdHrgJKPs3' => $row->PdHrgJKPs3,
            'hjk' => rupiah($row->PdHrgJKNet),
            'PdHrgJKMinPs1' => $row->PdHrgJKMinPs1,
            'PdHrgJKMinPs2' => $row->PdHrgJKMinPs2,
            'PdHrgJKMinPs3' => $row->PdHrgJKMinPs3,
            'jd' => rupiah($row->PdHrgJDNet),
            'PdHrgJDPs1' => $row->PdHrgJDPs1,
            'PdHrgJDPs2' => $row->PdHrgJDPs2,
            'PdHrgJDPs3' => $row->PdHrgJDPs3,
            'jdmin' => rupiah($row->PdHrgJDMinNet),
            'PdHrgJDMinPs1' => $row->PdHrgJDMinPs1,
            'PdHrgJDMinPs2' => $row->PdHrgJDMinPs2,
            'PdHrgJDMinPs3' => $row->PdHrgJDMinPs3,
            'hpp' => rupiah($row->PdHrgBeliNet),
            'PdHrgBeliPs1' => $row->PdHrgBeliPs1,
            'PdHrgBeliPs2' => $row->PdHrgBeliPs2,
            'PdHrgBeliPs3' => $row->PdHrgBeliPs3,
        );
    }
    echo json_encode($arr);
}
public function get_hargaproduk()
{
    $row = $this->Sethrg_model->get_harga($this->input->post("PdANo"));
    if ($row) {
        $data[] = array(
            'pl' => rp($row->PdHrgPL),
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
        );
        echo json_encode($data);
    }
}
    // end;
}
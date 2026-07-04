<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Promo extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Promo_model','Log_model','rb/Rb_model','Merek_model'));
    $this->load->library('form_validation');
    cek_session();
  }
  public function index($act ='', $id ='') {
    if(cek_akses('md')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'promo/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
      'act'        => $act,
      'id_sct'     => $id, 
      'promo_data' => NULL,
      'q'          => NULL,
      'pagination' => $this->ajax_pagination->create_script(),
      'total_rows' => NULL,
      'start'      => NULL,
    );
    $this->load->view('template');
    $this->load->view('promo/mssetprog_list', $data);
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
    $totalRec = 20;
    if ($this->input->post('limit')=='true') {
      $start = 0;
      if ($totalRec > $this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Promo_model->total_rows($q, $param);
    }
    $order = 'ASC';
    if ($this->input->post('desc')=='true') {
      $order = 'DESC';
    }
    $dat = $this->Promo_model->get_limit_data($this->perPage, $start, $q, $param, $order);
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'promo/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
    $data = array(
      'promo_data' => $dat,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );
    $this->load->view('promo/ajax', $data, FALSE);
  }
  public function cari(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msmerk
      where MrLock='N' and MrANo like '%".$keyword."%' or MrNm like '%".$keyword."%'limit 20");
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
      } else { // jika tidak ditemukan
        $arr['suggestions'][] = array(
          'value' =>"Produk tidak ditemukan",
          'id' =>"",
          'nama' =>"",
        );
        echo json_encode($arr);
      }
    }
    public function read() 
    {
      $id = $this->input->post("DcANo");
      $row = $this->Promo_model->get_by_id($id);
      $data = array(
        'DcANo' => isset($row->DcANo) ? $row->DcANo : "",
        'DcTgl1' =>  isset($row->DcTgl1) ? tgl($row->DcTgl1) : "",
        'DcTgl2' =>  isset($row->DcTgl2) ? tgl($row->DcTgl2) : "",
        'DcIncJam' => isset($row->DcIncJam) ? $row->DcIncJam : "",
        'DcJam1' => isset($row->DcJam1) ? $row->DcJam1 : "",
        'DcJam2' => isset($row->DcJam2) ? $row->DcJam2 : "",
        'DcKet' => isset($row->DcKet) ? $row->DcKet : "",
        'umum' =>  isset($row->DcAkum) ? $row->DcAkum : "",
        'DcPrs1' =>  isset($row->DcPrs1) ? $row->DcPrs1 : "",
        'DcPrs2' =>  isset($row->DcPrs2) ? $row->DcPrs2 : "",
        'DcPrs3' =>  isset($row->DcPrs3) ? $row->DcPrs3 : "",
        'DcRp'     => isset($row->DcRp) ? $row->DcRp : "",
        'DcHPP1' =>  isset($row->DcHPP1) ? $row->DcHPP1 : "",
        'DcHPP2' =>  isset($row->DcHPP2) ? $row->DcHPP2 : "",
        'DcHPP3' =>  isset($row->DcHPP3) ? $row->DcHPP3 : "",
        'inchpp' => isset($row->DcInclHPP) ? $row->DcInclHPP : "",
        'DcHPPRp' => isset($row->DcHPPRp) ? $row->DcHPPRp : "",
        'DcJns'=> isset($row->DcJns) ? $row->DcJns : "",
        'DcLock' => isset($row->DcLock) ? $row->DcLock : "",
        'cknofml' => isset($row->CkNoFml) ? $row->CkNoFml : "",
        'DcLsUpd' => isset($row->DcLsUpd) ? $row->DcLsUpd : "",
        'DcLsUsrNm' => isset($row->DcLsUsrNm) ? $row->DcLsUsrNm : "-",
      );
      $this->load->view('promo/mssetprog_read', $data);
    }
    private function modal_cari_produk($url = '') {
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
    public function cari_produk($pg=0) {
      $this->load->library('Ajax_pagination');
      $this->perPage = 10;
      $page = $this->input->post('page');
      $start = $pg;
      // if(!$page){
      //   $start = $pg;
      // }else{
      //   $start = $page;
      // }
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
      $config['base_url']    = base_url().'promo/cari_produk';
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
      // $this->load->view('modal/ajax_produk', $data, FALSE);
      $this->load->view('modal/ajax_produk_new', $data, FALSE);
    }
    // merk
    private function modal_cari_merk($url = '') {
      $this->load->library('Ajax_pagination');
      $config['target']      = '#tbl_data_merk';
      $config['keyword']     = '#keyword_m';
      $config['link_func']   = 'getData_merk';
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
    public function cari_merk($pg=0) {
      $this->load->library('Ajax_pagination');
      $this->perPage = 10;
      $page = $this->input->post('page');
      $start = $pg;
      // if(!$page){
      //   $start = $pg;
      // }else{
      //   $start = $page;
      // }
      $q = $this->input->post('keyword');
      $field = $this->input->post('name');
      $value = $this->input->post('value');
      $param = array($field[0] => $value[0]);
      for ($i=0; $i < count($field); $i++) {
        $param[$field[$i]] = $value[$i];
      }
      //total rows count
      $totalRec = $this->Merek_model->total_rows_modal($q, $param);
      $m = $this->Merek_model->get_merk_modal($this->perPage, $start, $q, $param, 'ASC');
      //pagination configuration
      $config['target']      = '#tbl_data_merk';
      $config['keyword']     = '#keyword_m';
      $config['link_func']   = 'getData_merk';
      $config['num_links']   = 3;
      $config['base_url']    = base_url().'promo/cari_merk';
      $config['total_rows']  = $totalRec;
      $config['per_page']    = $this->perPage;
      $this->ajax_pagination->initialize($config);
      $data = array(
        'data' => $m,
        'q' => $q,
        'pagination' => $this->ajax_pagination->create_links(),
        'total_rows' => $config['total_rows'],
        'start' => $start,
        'script' => $this->ajax_pagination->create_script(),
      );
      //load the view
      // $this->load->view('modal/ajax_list_merk', $data, FALSE);
      $this->load->view('modal/ajax_list_merk_new', $data, FALSE);
    }
    public function create() 
    {
      $data = array(
        'button' => 'Simpan',
        'action' => site_url('promo/update_action'),
        'DcANo' => null,
        'DcJns' => null,
        'DcTgl1' => set_value('DcTgl1'),
        'DcAkum' => set_value('DcAkum'),
        'DcTgl2' => set_value('DcTgl2'),
        'DcIncJam' => set_value('DcIncJam'),
        'DcJam1' => set_value('DcJam1'),
        'DcJam2' => set_value('DcJam2'),
        'DcKet' => set_value('DcKet'),
        'umum' => 'C',
        'DcKet' =>  set_value('DcKet'),
        'DcPrs1' =>  set_value('DcPrs1'),
        'DcPrs2' => set_value('DcPrs2'),
        'DcPrs3' =>  set_value('DcPrs3'),
        'DcRp' =>  set_value('DcRp'),
        'DcHPP1' =>  set_value('DcHPP1'),
        'DcHPP2'    =>  set_value('DcHPP2'), 
        'DcHPP3'    =>  set_value('DcHPP3'), 
        'inchpp' => set_value('DcInclHPP'),
        'DcHPPRp' => null,
        'cknofml' => '',
      );
      $data1 = $this->modal_cari_produk('promo/cari_produk');
      $this->load->view('modal/modal_cari_produk', $data1);
      $data2 = $this->modal_cari_merk('promo/cari_merk');
      $this->load->view('modal/modal_cari_merk', $data2);
      $this->load->view('promo/mssetprog_form', $data);
    }
    public function create_action() 
    {
      $id = $this->input->post('DcANo');
      $ket = "i";
      if ($id=="" || $id==null) {
        $id = $this->Promo_model->nourut();
        $ket = "i";
      } else {
        $ket = "u";
      }
      if ($this->input->post('DcIncJam')=="Y") {
        $DcIncJam = "Y";
        $DcJam1 = $this->input->post('DcJam1');
        $DcJam2 = $this->input->post('DcJam2');
      } else {
        $DcIncJam = "N";
        $DcJam1 = "";
        $DcJam2 = "";
      }
      $cknofml = $this->input->post('cknofml');
      $data = array(
        'DcANo' =>  $id,
        'DcAkum' => $this->input->post('DcAkum'),
        'DcTgl1' => tgl_convert($this->input->post('DcTgl1')),
        'DcTgl2' => tgl_convert($this->input->post('DcTgl2')),
        'DcIncJam' => $DcIncJam,
        'DcJam1' => $DcJam1,
        'DcJam2' => $DcJam2,
        'DcKet' => $this->input->post('DcKet'),
        'DcLock' => 'N',
        'DcJns'  => $this->input->post('jenis'),
        'DcLsUpd' => date('ymdHi'),
        'DcLsUsr' => $this->session->userdata('user_id'),
        'DcPrs1' => $this->input->post('dis1'),
        'DcPrs2' => $this->input->post('dis2'),
        'DcPrs3' => $this->input->post('dis3'),
        'DcRp' => convert_rupiah($this->input->post('disrp')),
        'DcHPP1' => $this->input->post('dis_hpp1'),
        'DcHPP2' => $this->input->post('dis_hpp2'),
        'DcHPP3' => $this->input->post('dis_hpp3'),
        'DcInclHPP' => $this->input->post('inchpp'),
        'DcHPPRp' => convert_rupiah($this->input->post('dis_hpp3rp')),
        'cknofml' => ($cknofml=='Y'?'Y':'N')
      );
      $PdANo = $this->input->post("PdANo");
      if ($id!="" && $id!="0") {
        $this->db->query("DELETE FROM detdiscprod WHERE DcANo='$id'");
      }
      if ($id!="" && $id!="0") {
        $this->db->query("DELETE FROM detdiscmerk WHERE DcANo='$id'");
      }
      for ($i=1; $i <= count($PdANo); $i++) {
        $detp = array(
          'DcANo' => $id,
          'PdANo' => $PdANo[$i],
        );
        $detm = array(
          'DcANo' => $id,
          'MrANo' => $PdANo[$i],
        );
        if ($this->input->post('jenis')=="P") {
          $this->db->insert('detdiscprod', $detp);
        }else if($this->input->post('jenis')=="M"){
          $this->db->insert('detdiscmerk', $detm);
        }
      }
      if ($ket=="i") {
        $this->Promo_model->insert($data);
        $this->Log_model->log("CREATE SETTING PROMO No. ".$this->input->post('DcANo')." ");
        echo "simpan|".$id;
      } elseif ($ket=="u") {
        $this->Promo_model->update($id, $data);
        $this->Log_model->log("EDIT SETTING PROMO No. ".$this->input->post('DcANo')." ");
        echo "edit|".$id;
      }
    }
    public function update() {
      $id = $this->input->post("DcANo");
      $row = $this->Promo_model->get_by_id($id);
      $data = array(
        'button' => 'Update',
        'action' => site_url('promo/update_action'),
        'DcANo' => set_value('DcANo', $row->DcANo),
        'DcTgl1' => set_value('DcTgl1', tgl($row->DcTgl1)),
        'DcTgl2' => set_value('DcTgl2', tgl($row->DcTgl2)),
        'DcIncJam' => set_value('DcIncJam', ($row->DcIncJam)),
        'DcJam1' => set_value('DcJam1', ($row->DcJam1)),
        'DcJam2' => set_value('DcJam2', ($row->DcJam2)),
        'DcKet' => set_value('DcKet', $row->DcKet),
        'umum' => set_value('DcAkum', $row->DcAkum),
        'DcPrs1' => set_value('DcPrs1', $row->DcPrs1),
        'DcPrs2' => set_value('DcPrs2', $row->DcPrs2),
        'DcPrs3' => set_value('DcPrs3', $row->DcPrs3),
        'DcRp'     => set_value('DcRp', $row->DcRp),
        'DcHPP1' => set_value('DcHPP1', $row->DcHPP1),
        'DcHPP2' => set_value('DcHPP2', $row->DcHPP2),
        'DcHPP3' => set_value('DcHPP2', $row->DcHPP3),
        'inchpp' => set_value('DcInclHPP', $row->DcInclHPP),
        'DcHPPRp' => $row->DcHPPRp,
        'DcJns' => $row->DcJns,
        'cknofml' => $row->CkNoFml,
      );
      $data1 = $this->modal_cari_produk('promo/cari_produk');
      $this->load->view('modal/modal_cari_produk', $data1);
      $data2 = $this->modal_cari_merk('promo/cari_merk');
      $this->load->view('modal/modal_cari_merk', $data2);
      $this->load->view('promo/mssetprog_form', $data);
    }
    public function update_action() 
    {
     $user = $this->session->userdata('user_id');
     $cknofml = $this->input->post('cknofml');
     $data = array(
      'DcAkum' => $this->input->post('DcAkum',TRUE),
      'DcTgl1' => tgl_convert($this->input->post('DcTgl1',TRUE)),
      'DcTgl2' => tgl_convert($this->input->post('DcTgl2',TRUE)),
      'DcKet' => $this->input->post('DcKet',TRUE),
      'DcLock' => 'N',
      'DcLsUpd' => date('Ymdhis'),
      'DcLsUsr' => $user,
      'DcPrs1' => $this->input->post('dis1',TRUE),
      'DcPrs2' => $this->input->post('dis2',TRUE),
      'DcPrs3' => $this->input->post('dis3',TRUE),
      'DcRp' => $this->input->post('disrp',TRUE),
      'DcHPP1' => $this->input->post('dis_hpp1',TRUE),
      'DcHPP2' => $this->input->post('dis_hpp2',TRUE),
      'DcHPP3' => $this->input->post('dis_hpp3',TRUE),
      'DcInclHPP' => $this->input->post('inchpp',TRUE),
      'cknofml' => $cknofml
    );
     $this->Promo_model->update($this->input->post('DcANo', TRUE), $data);
     $this->session->set_userdata('message', 'Berhasil Disimpan');
     redirect(site_url('promo'));
   }
   public function delete($id) 
   {
    $row = $this->Promo_model->get_by_id($id);
    if ($row) {
      $this->Promo_model->delete($id);
      $this->session->set_flashdata('message', 'Delete Record Success');
      redirect(site_url('promo'));
    } else {
      $this->session->set_flashdata('message', 'Record Not Found');
      redirect(site_url('promo'));
    }
  }
  function get_produk($akses=null) {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->Promo_model->get_produk($this->input->post("DcANo"));
      $jns = $this->input->post("jenis");
      $no=0;
      foreach ($q as $row) {
        $prsa = $row->PdHrgPL - ($row->PdHrgPL*$row->DcPrs1/100);
        $prsb = $prsa - ($prsa*$row->DcPrs2/100);
        $prsc = $prsb - ($prsb*$row->DcPrs3/100);
        $hj   = $prsc - $row->DcRp;
        if($row->DcInclHPP=='Y') {
          $hppa = $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
          $hppb = $hppa - ($hppa*$row->DcHPP2/100);
          $hppc = $hppb - ($hppb*$row->DcHPP3/100);
          $hpp  = $hppc - $row->DcHPPRp;
        } else {
          $hpp = $row->PdHrgPL;
        }
        $no++;
        echo '<tr id="tr-'.$row->PdANo.'"><td class="text-center">'.$no.'</td>';
        if ($akses!="read") {
          echo '<td class="text-center">
          <a href="javascript:void(0);" title="Hapus"
          onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></a></td>';
        }
        if ($jns=="P") {
          echo '
          <td class="text-left"><a target="_blank" href="'.base_url().'produk?q='.$row->PdANo.'">'.$row->PdANo.'</a></td>
          <td>
          <span>'.$row->PdNm.'</span>
          <input type="hidden" class="inPdANo" name="PdANo['.$no.']" value="'.$row->PdANo.'">
          <input type="hidden" class="hdhpl" id="hpl-'.$row->PdANo.'" value="'.$row->PdHrgPL.'" hbl="'.$row->PdHrgBeliNet.'">
          <input type="hidden" class="vtdhpp" data-pd="'.$row->PdANo.'" value="'.$row->PdHrgBeliNet.'">
          <input type="hidden" class="vtdhj" data-pd="'.$row->PdANo.'" value="'.$row->PdHrgBeliNet.'">
          <input type="hidden" id="over-'.$row->PdANo.'">
          <td class="text-right" id="tdhpp-'.$row->PdANo.'">'.rp($hpp).'</td>
          <td class="text-right" id="tdhj-'.$row->PdANo.'">'.rp($hj).'</td>';
        }else{
          echo '
          <td class="text-left"><a target="_blank" href="'.base_url().'merek?q='.$row->MrANo.'">'.$row->MrANo.'</a></td>
          <td>
          <span>'.$row->MrNm.'</span>
          <input type="hidden" class="inPdANo" name="PdANo['.$no.']" value="'.$row->MrANo.'">
          </td>';
        }
        echo "</tr>";
      }
    }
  }
  function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
  {
    if ($id!=NULL) {
      if ($tipe=='pdf') {
        $data = array(
          'data' => $this->Promo_model->get_by_id(str_replace("_","/",$id)),
          'promo'  => $this->Promo_model->get_produk(str_replace("_","/",$id)),
          'ket'    => $ket
        );
        $html = $this->load->view('po/po_pdf', $data, TRUE);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output();
      } else {
        $data = array(
          'data' => $this->Promo_model->get_by_id(str_replace("_","/",$id)),
          'promo'  => $this->Promo_model->get_produk(str_replace("_","/",$id)),
          'ket'    => $ket
        );
        $this->load->view('promo/promo_pdf', $data);
      }
    } else {
      echo "notfound";
    }
  }
  public function lock() 
  {
    if ($_POST) {
      $id = $this->input->post("DcANo");
      $row = $this->Promo_model->get_by_id($id);
      if ($row) {
        $lock = $this->Promo_model->lock($id);          
        $this->Log_model->log(strtoupper($lock)." PROMO DISKON ".$id);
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
    $DcANo = $this->input->post("DcANo");
    $tr = $this->db->query("SELECT * from trdisc where DcANo='$DcANo'")->row_array();
    $no = $this->Promo_model->nourut();
    $data = $tr;
    $data['DcANo'] = $no;
    $data['DcKet'] = $data['DcKet']." (copy)";
    $data['DcLock'] = 'Y';
    $data['DcLsUpd'] = date('ymdHi');
    $detailp = $this->db->query("SELECT * from detdiscprod where DcANo='$DcANo'");
    $detailm = $this->db->query("SELECT * from detdiscmerk where DcANo='$DcANo'");
    if (trim($tr['DcJns'])=="P") {
      foreach ($detailp->result() as $row) {
        $detp = array(
          'DcANo' => $no,
          'PdANo' => $row->PdANo,
        );
        $this->db->insert('detdiscprod', $detp);
      }
    }else{
      foreach ($detailm->result() as $rowm) {
        $detm = array(
          'DcANo' => $no,
          'MrANo' => $rowm->MrANo,
        );
        $this->db->insert('detdiscmerk', $detm);
      }
    }
    $this->Log_model->log("COPY SETTING PROMO No. ".$no);
    echo "simpan|".$no;
    $this->Promo_model->insert($data);
  }
// end;
}
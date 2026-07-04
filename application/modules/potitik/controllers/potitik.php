<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Potitik extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Pokonsi_model','Log_model'));
    cek_session();
  }
  public function index($act=null, $id=null)
  {
    if(cek_akses('po')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
        //pagination configuration
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'potitik/search';
    $this->ajax_pagination->initialize($config);
        //get the posts data
    $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'po_data'   => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
          );
    $this->load->view('template');
    $this->load->view('potitik/detpo_list', $data);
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
    $param = array($field[0] => $value[0], $field[1] => $value[1]);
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
      $totalRec = $this->Pokonsi_model->total_rows($q, $param);
    }
    $order = "ASC";
    if ($this->input->post('desc')=="true") {
      $order = "DESC";
    }
    $po = $this->Pokonsi_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'potitik/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
        //get the posts data
    $data = array(
      'po_data' => $po,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );
        //load the view
    $this->load->view('potitik/detpo_list_ajax', $data, FALSE);
  }
  public function read()
  {
    $id = $this->input->post("poano");
    $row = $this->Pokonsi_model->get_by_id($id);
    $data = array(
      'button'     => 'Read',
      'action'     => "",
      'POTgl'      => isset($row->POTgl) ? tgl($row->POTgl) : "",
      'POANo'      => isset($row->POANo) ? $row->POANo : "",
      'GdANo'      => isset($row->GdANo) ? $row->GdANo : "",
      'GdKd'       => isset($row->GdKd) ? $row->GdKd : "",
      'GdNm'       => isset($row->GdNm) ? $row->GdNm : "",
      'POBookTgl'  => isset($row->POBookTgl) ? tgl($row->POBookTgl) : "",
      'POAlmt'     => isset($row->POAlmt) ? $row->POAlmt : "",
      'POKet'      => isset($row->POKet) ? $row->POKet : "",
      'POKonsy'    => isset($row->POKonsy) ? $row->POKonsy : "",
      'POKetRefSO' => isset($row->POKetRefSO) ? $row->POKetRefSO : "",
      'POSopir'    => isset($row->POSopir) ? $row->POSopir : "",
      'POTag'      => isset($row->POTag) ? $row->POTag : "",
      'POLock'     => isset($row->POLock) ? $row->POLock : "",
      'SpANo'      => isset($row->SpANo) ? $row->SpANo : "",
      'SpNm'       => isset($row->SpNm) ? $row->SpNm : "",
      'POstPj'     => isset($row->POstPj) ? $row->POstPj : "",
      'POstMemo'   => isset($row->POstMemo) ? $row->POstMemo : "",
      'SaANo'      => isset($row->SaANo) ? $row->SaANo : "",
      'SaNm'       => isset($row->SaNm) ? $row->SaNm : "",
      'status_bm'  => isset($row->status_bm) ? $row->status_bm : "",
      'POStat'     => isset($row->POStat) ? $row->POStat : "",
      'poapptime'  => isset($row->POAppTime) ? $row->POAppTime : "",
      'POLsUsrNm'  => isset($row->POLsUsrNm) ? $row->POLsUsrNm : "",
      'POLsUpd'    => isset($row->POLsUpd) ? $row->POLsUpd : "",
      'poapptimestore' => (@$row->POAppTimeStore!='') ? $row->POAppTimeStore.'-'.$row->POstore : "",
      'poapptimemp' => !empty($row->POAppTimeMp) ? $row->POAppTimeMp.'-'.$row->POAppUsrMp : "",
      'poapptimedir' => (@$row->POAppDirTime!='') ? $row->POAppDirTime.'-'.$row->POdirUsrNm : "",
      'poapptimedibuat'=> !empty($row->POdiBuat) ? $row->ttPOdiBuat.'-'.$row->POdiBuat : "",
      'poappusr'   => isset($row->POAppUsrNm) ? $row->POAppUsrNm : "",
      'POAlsnLU'     => isset($row->POAlsnLU) ? $row->POAlsnLU : "",
      'POLampiranFoto'     => isset($row->POLampiranFoto) ? $row->POLampiranFoto : "",
    );
    $this->load->view('potitik/detpo_read', $data);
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
    $config['base_url']    = base_url().'rb/cari_produk';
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
  public function create() 
  {
    $data1 = $this->modal_cari_produk('rb/cari_produk');
    $data = array(
      'button'        => 'Simpan',
      'action'        => site_url('po/create_action'),
      'POANo'         => NULL,
      'POTgl'         => date('d/m/Y'),
      'GdANo'         => NULL,
      'GdKd'          => NULL,
      'GdNm'          => NULL,
      'POBookTgl'     => NULL,
      'POAlmt'        => NULL,
      'POKet'         => NULL,
      'POKonsy'       => NULL,
      'POKetRefSO'    => NULL,
      'POSopir'       => NULL,
      'POTag'         => NULL,
      'POLock'        => NULL,
      'SpANo'         => NULL,
      'SpNm'          => NULL,
      'POstPj'        => NULL,
      'POstMemo'      => NULL,
      'SaANo'         => NULL,
      'SaNm'          => NULL,
      'status_bm'     => NULL,
      'POStat'     => 'URGENT',
      'POLampiranFoto'     => NULL,
       'POAlsnLU'     => "",
    );
    $this->load->view('potitik/detpo_form', $data);
    $this->load->view('modal/modal_cari_produk', $data1);
  }
  public function create_action() 
  {
    $this->db->trans_start();
    $tgl = substr(tgl_convert($this->input->post('po_tgl',TRUE)),2,4);
    $POANo = $this->input->post('POANo');
    $RPANo = $this->input->post('RPANo');
    $ket = "i";
    if ($POANo=="" || $POANo==null) {
      $POANo = $this->Pokonsi_model->get_new_poID("PK",$tgl);
      $ket = "i";
    } else {
      $ket = "u";
    }
    $ex_lamp = $this->input->post('cek_ext_lamp');
    if($ex_lamp == 'jpg' || $ex_lamp == 'jpeg' || $ex_lamp == 'png'){
      $po_lammp = str_replace('/','_',$POANo);
      $val_po = "upload/lampiran_po/".$po_lammp.'.png';
    }elseif ($ex_lamp == 'pdf') {
      $po_lammp = str_replace('/','_',$POANo);
      $val_po = "upload/lampiran_po/".$po_lammp.'.pdf';
    }else{
      $val_po = '';
    }
    $dat = array(
      'POANo'        => $POANo,
      'POTgl'        => tgl_convert($this->input->post('po_tgl')),
      'SpANo'        => $this->input->post('id_sup'),
      'POstPj'       => $this->input->post('pajangan'),
      'POstMemo'     => $this->input->post('memo'),
      'POBookTgl'    => tgl_convert($this->input->post('po_book_tgl')),
      'POAlmt'       => $this->input->post('po_alamat'),
      'POKet'        => $this->input->post('po_ket'),
      'POTag'        => $this->input->post('po_tag'),
      'PoUsr'        => $this->input->post('SaANo'),
      'POKonsy'      => "Y",
      'POCekInt'     => '0',
      'POPrint'      => '0',
      'POLsUpd'      => date("ymdHi"),
      'POLsUsr'      => $this->session->userdata("user_id"),
      'POSopir'      => $this->input->post('po_sopir'),
      'GdANo'        => $this->input->post('GdANo'),
      'POLock'       => 'N',
      'POKetRefSO'   => $this->input->post('po_ketso'),
      'POStat'       => $this->input->post('POStat'),
      'POLampiranFoto' => $val_po,
    );
        //simpan detpo
    if ($POANo!="" && $POANo!="0" && strlen($POANo)==15) {
      $this->db->query("DELETE FROM detpo WHERE POANo='$POANo'");
    }
    $produks = $this->input->post("PdANo");
    $pdseri  = $this->input->post("PdSeri");
    $dis1    = $this->input->post("dis1");
    $dis2    = $this->input->post("dis2");
    $dis3    = $this->input->post("dis3");
    $disrp   = $this->input->post("disrp");
    $nett    = $this->input->post("nett");
    $dpp     = $this->input->post("dpp");
    $DPOQty  = $this->input->post("DPOQty");
    $qtybm   = $this->input->post("qtybm");
    $hpp     = $this->input->post("hpp");
    $inseq   = $this->input->post("inseq");
    for ($i=1; $i <= count($produks); $i++) {
      $bm = isset($qtybm[$i])?$qtybm[$i]:0;
      $detpo = array(
        'POANo' => $POANo,
        'DPOSeq' => $i,
        'PdANo' => $produks[$i],
        'PdSeri' => $pdseri[$i],
        'DPOPs1' => convert_rupiah($dis1[$i]),
        'DPOPs2' => convert_rupiah($dis2[$i]),
        'DPOPs3' => convert_rupiah($dis3[$i]),
        'DPORp' => convert_rupiah($disrp[$i]),
        'DPOHrgSatNet' => convert_rupiah($nett[$i]),
        'DPODPP' => convert_rupiah($dpp[$i]),
        'DPOQty' => convert_rupiah($DPOQty[$i]),
        'DPOQtyBM' => convert_rupiah($bm),
      );
      $this->db->insert('detpo', $detpo);
    }
    if(!empty($RPANo)) {
      $this->db->where('RefPO', $POANo)->update('trrp', ['RefPO'=>'']);
      $this->db->where('RPANo', $RPANo)->update('trrp', ['RefPO'=>$POANo]);
    }
    if ($ket=="i") {
      $this->Pokonsi_model->insert($dat);
      $this->Log_model->log("CREATE PO ".$POANo." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));
      echo "simpan|".$POANo;
    } elseif ($ket=="u") {
      $this->Pokonsi_model->update($POANo, $dat);
      $this->Log_model->log("EDIT PO ".$POANo." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));
      echo "edit|".$POANo;
    }
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE)
    {
      echo "ERROR: ".$this->db->_error_message();
    }
  }
  public function update() 
  {
    $id = $this->input->post("poano");
    $row = $this->Pokonsi_model->get_by_id($id);
    $this->Pokonsi_model->update_user($id);
    $data1 = $this->modal_cari_produk('rb/cari_produk');
    if ($row) {
      $data = array(
        'button'        => 'Update',
        'action'        => site_url('po/create_action'),
        'POTgl'         => tgl($row->POTgl),
        'POANo'         => $row->POANo,
        'GdANo'         => $row->GdANo,
        'GdKd'          => $row->GdKd,
        'GdNm'          => $row->GdNm,
        'POBookTgl'     => tgl($row->POBookTgl),
        'POAlmt'        => $row->POAlmt,
        'POKet'         => $row->POKet,
        'POKonsy'       => $row->POKonsy,
        'POKetRefSO'    => $row->POKetRefSO,
        'POSopir'       => $row->POSopir,
        'POTag'         => $row->POTag,
        'POLock'        => isset($row->POLock) ? $row->POLock : "",
        'SpANo'         => $row->SpANo,
        'SpNm'          => $row->SpNm,
        'SaANo'         => $row->SaANo,
        'SaNm'          => $row->SaNm,
        'POstPj'        => $row->POstPj,
        'POstMemo'      => $row->POstMemo,
        'status_bm'     => $row->status_bm,
        'POStat'     => isset($row->POStat) ? $row->POStat : "",
'POAlsnLU'     => isset($row->POAlsnLU) ? $row->POAlsnLU : "",
'POLampiranFoto'     => isset($row->POLampiranFoto) ? $row->POLampiranFoto : "",
      );
      $this->load->view('potitik/detpo_form', $data);
      $this->load->view('modal/modal_cari_produk', $data1);
    } else {
      echo "notfound";
    }
  }
  public function delete() 
  {
    if ($_POST) {
      $id = $this->input->post("poano");
      $row = $this->Pokonsi_model->get_by_id($id);
      if ($row) {
        if ($row->POLock=="Y") {
          echo "lock";
        } else {
          $this->Pokonsi_model->delete($id);
          $this->db->where('RefPO', $id)->update('trrp', ['RefPO'=>'']);
          $this->Log_model->log("HAPUS PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
          echo "OK";
        }
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    }
  }
  public function lock() 
  {
    if ($_POST) {
      $id = $this->input->post("POANo");
      $alsn = $this->input->post("POAlsnLU");
      $row = $this->Pokonsi_model->get_by_id($id);
      if ($row) {
        $lock = $this->Pokonsi_model->lock($id,$alsn);
        $this->Log_model->log(strtoupper($lock)." PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo $lock;
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    } 
  }
  function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
  {
    if ($id!=NULL) {
            // $this->Pokonsi_model->update_print(str_replace("-","/",$id));
      if ($tipe=='pdf') {
        $data = array(
          'podata' => $this->Pokonsi_model->get_by_id(str_replace("_","/",$id)),
          'po_pd'  => $this->Pokonsi_model->get_produk_po(str_replace("_","/",$id)),
          'ket'    => $ket
        );
        $html = $this->load->view('potitik/pokonsi_pdf', $data, TRUE);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output();
      } else {
        $data = array(
          'podata' => $this->Pokonsi_model->get_by_id(str_replace("_","/",$id)),
          'po_pd'  => $this->Pokonsi_model->get_produk_po(str_replace("_","/",$id)),
          'ket'    => $ket
        );
        $this->load->view('potitik/pokonsi_pdf', $data);
      }
    } else {
      echo "notfound";
    }
  }
#ajax
  function cek_promo(){
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $PdANo = $this->input->post("PdANo");
      $MrANo = $this->input->post("merk");
      $data = $this->db->query("SELECT IFNULL(tp.DcANo,'') DcANo, IFNULL(tp.DcAkum,'') DcAkum, IFNULL(tp.DcHPP1,'') DcHPP1,
        IFNULL(tp.DcHPP2,'') DcHPP2, IFNULL(tp.DcHPP3,'') DcHPP3, IFNULL(tp.DcInclHPP,'N') DcInclHPP,tp.DcHPPRp,
        IFNULL(tp.DcJns,'') DcJns, IFNULL(tp.DcKet,'') DcKet, IFNULL(tp.DcTgl1,'') DcTgl1, IFNULL(tp.DcTgl2,'') DcTgl2,
        g.PdHrgPL
        FROM trdisc tp 
        LEFT JOIN detdiscprod dp ON tp.DcANo=dp.DcANo
        LEFT JOIN detdiscmerk dm ON dm.DcANo=tp.DcANo
        LEFT JOIN msmerk e ON e.MrANo=dm.MrANo
        LEFT JOIN msprod f on f.PdANo=dp.PdANo
        LEFT JOIN mspdhrg g on f.PdANo=g.PdANo
        WHERE tp.DcLock='N'
        AND DATE(NOW()) BETWEEN DcTgl1 AND DcTgl2
        AND (dp.PdANo='$PdANo' OR e.MrNm='$MrANo')
        ORDER BY tp.DcLsUpd DESC");
      $row = $data->row();
      $arr[] = array(
        'DcInclHPP' => $row->DcInclHPP,
        'DcHPP1'    => $row->DcHPP1,
        'DcHPP2'    => $row->DcHPP2,
        'DcHPP3'    => $row->DcHPP3,
        'DcHPPRp'    => $row->DcHPPRp,
        'dcano'     => $row->DcANo,
        'DcKet'     => $row->DcKet,
        'DcTgl1'    => tgl($row->DcTgl1),
        'DcTgl2'    => tgl($row->DcTgl2),
      );
      if (isset($arr) && count($arr)>0) {
        echo json_encode($arr);
      } else {
        echo "";
      }
    }
  }
  public function get_formula()
  {
    $id = $this->input->post("id");
    $harga = $this->input->post("harga");
    $seq = $this->input->post("seq");
    $qty_paket = $this->input->post("qty");
    $akses = $this->input->post("akses");
    $dtfml = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
    ->from("mspdformula a")
    ->join("msprod b","a.DetPdANo=b.PdANo")
    ->join("mspdhrg c","b.PdANo=c.PdANo")
    ->join("msmerk d","b.MrANo=d.MrANo","left")
    ->where("a.PdANo",$id)
    ->get()->result();
    $hrgfml = str_replace(',', '', $harga);
    //hitung sum harga asli
    $hrgasli = 0;
    foreach ($dtfml as $row) {
      $hrgasli += ($row->DetQty * $row->PdHrgBeliNet);
    }
    $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
    $hrg_total = 0;
    $i = 0; $jml_dt = count($dtfml);
    foreach ($dtfml as $row) {
      $i++;
      if ($i == $jml_dt) {  
        $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
      } else {
        $hrg_sat = round($row->PdHrgBeliNet - ($dis/100*$row->PdHrgBeliNet), 2);
      }
      echo '<tr onclick="edit_pdSO($(this),'.$seq.')">';
      echo '<td class="text-center">'.$seq.'</td>';
      echo '<td class="text-center">
      <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
      </td>';
      echo '
      <td class="text-center">'.$row->PdFormula.'</td>
      <td class="text-center">'.$row->PdANo.'</td>
      <td>'.$row->PdNm.'</td>
      <td>'.$row->MrNm.'</td>
      <td class="text-center">'.$row->PdSat.'</td>
      <td></td>
      <td class="text-center">0</td>
      <td class="text-center">0</td>
      <td class="text-center">0</td>
      <td class="text-center">0</td>
      <td class="text-right">
      <span class="nett">'.rp($hrg_sat).'</span>
      <span style="display:none" class="hjk">'.$row->PdHrgJKNet.'</span>
      <span style="display:none" class="hjkmin">'.$row->PdHrgJKMinNet.'</span>
      <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>
      <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
      <span class="seq" style="display:none">'.$seq.'</span>
      <span class="qtybm" style="display:none">0</span>
      <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
      <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="">
      <input type="hidden" class="indis1" name="dis1['.$seq.']" value="0">
      <input type="hidden" class="indis2" name="dis2['.$seq.']" value="0">
      <input type="hidden" class="indis3" name="dis3['.$seq.']" value="0">
      <input type="hidden" class="indisrp" name="disrp['.$seq.']" value="0">
      <input type="hidden" class="innett" name="nett['.$seq.']" value="'.$hrg_sat.'">
      <input type="hidden" class="inDPOQty" name="DPOQty['.$seq.']" value="'.($qty_paket*$row->DetQty).'">
      <input type="hidden" class="inhpp" name="hpp['.$seq.']" value="'.$row->PdHrgBeliNet.'">
      <input type="hidden" class="inqtybm" name="qtybm['.$row->DPOSeq.']" value="0">
      </td>
      <td class="text-right">'.($qty_paket*$row->DetQty).'</span></td>
      <td class="text-right">0</td>';
      echo '<td class="text-right text-bold">'.rp(($qty_paket*$row->DetQty)*$hrg_sat).'</td>
      <td class="text-right"></td>
      </tr>';
      $seq++; 
      $hrg_total += ($row->DetQty*$hrg_sat);
    }
  }
  function get_status_bm()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      if ($_POST) {
        $po = $this->input->post("po");
        $data = explode(";", $po);
        for ($i=0; $i < count($data); $i++) { 
          if ($data[$i]!="") {
            $pobm = $this->Pokonsi_model->get_status_bm($data[$i]);
            $ex = explode("|", $pobm);
            $arr[] = array(
              'poano'     => $data[$i], 
              'qtypo'     => $ex[0], 
              'qtybm'     => $ex[1], 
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
  function tambah_produk()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
     $in = $this->Pokonsi_model->insert_detpo($this->input->post("ket"));
     $this->get_produk_po();
   }
 }
 function get_produk_po($akses = NULL)
 {
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
 } else {
  $q = $this->Pokonsi_model->get_produk_po($this->input->post("POANo"));
  $no=0;
  foreach ($q as $row) {
   $no++; $i=$no;
   echo '<tr onclick="edit_pdpo($(this),'.$row->DPOSeq.')">
   <td class="text-center">'.$no.'</td>';
   if ($akses!="read") {
    echo '
    <td class="text-center">
    <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>
    </td>';
  }
  echo '
  <td class="text-center">'.$row->PdFormula.'</td>
  <td class="text-center">'.$row->PdANo.'</td>
  <td>'.$row->PdNm.'</td>
  <td>'.$row->MrNm.'</td>
  <td class="text-center">'.$row->PdSat.'</td>
  <td>'.$row->PdSeri.'</td>';
  if (cek_akses('hpp')){
    echo'<td class="text-center">'.$row->DPOPs1.'</td>
    <td class="text-center">'.$row->DPOPs2.'</td>
    <td class="text-center">'.$row->DPOPs3.'</td>
    <td class="text-center">'.$row->DPORp.'</td>
    <td class="text-right">
    <span class="nett">'.number_format($row->DPOHrgSatNet,2,'.',',').'</span>
    <span class="pl" style="display:none">'.rp($row->PdHrgPL).'</span>
    <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
    <span class="hdpp" style="display:none">'.rp($row->DPODPP).'</span>
    <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">
    <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">
    <input type="hidden" class="indis1" name="dis1['.$i.']" value="'.$row->DPOPs1.'">
    <input type="hidden" class="indis2" name="dis2['.$i.']" value="'.$row->DPOPs2.'">
    <input type="hidden" class="indis3" name="dis3['.$i.']" value="'.$row->DPOPs3.'">
    <input type="hidden" class="indisrp" name="disrp['.$i.']" value="'.$row->DPORp.'">
    <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DPOHrgSatNet.'">
    <input type="hidden" class="inDPOQty" name="DPOQty['.$i.']" value="'.$row->DPOQty.'">
    <input type="hidden" class="inqtybm" name="qtybm['.$i.']" value="'.$row->DPOQtyBM.'">
    <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$row->DPODPP.'">
    <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->PdHrgBeliNet.'">
    </td>';
  }
  echo'<td class="text-right">'.$row->DPOQty.'</span></td>
  <td class="text-right">'.$row->DPOQtyBM.'</td>';
  if (cek_akses('hpp')){
    echo'<td class="text-right">'.number_format($row->DPOQty*$row->DPOHrgSatNet,2,'.',',').'</td>';
  }
  echo'<td>N</td>
  </tr>';
}
}
}
//Simpan detail po (detpo)
function simpan_pdpo()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $data = array(
      'PdSeri' => $this->input->post("PdSeri"), 
      'DPOQty' => $this->input->post("DPOQty"),
      'DPOHrgSatNet' => str_replace(',', '', $this->input->post("DPOHrg"))
    );
    $kondisi = array(
      'POANo' => $this->input->post("POANo"),
      'PdANo' => $this->input->post("PdANo"),
      'PdSeri' => $this->input->post("PdSeri")
    );
    $this->Pokonsi_model->update_detpo($data,$kondisi);
    $this->get_produk_po();
  }
}
//Hapus detail po (detpo)
function hapus_pdpo()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $kondisi = array(
      'POANo' => $this->input->post("POANo"),
      'PdANo' => $this->input->post("PdANo"),
      'PdSeri' => $this->input->post("PdSeri")
    );
    $this->Pokonsi_model->delete_detpo($kondisi);
    $this->get_produk_po();
  }
}
#end of ajax
function cari_rp()
{
  if(!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT t.*, g.GdKd GdKd, g.GdNm GdNm, 
      l.SaNm, s.SpNm
      FROM trrp t 
      left join mssupp s on t.SpANo=s.SpANo
      left join mssales l on t.RPUsr=l.SaANo
      left join msgud g on t.GdANo=g.GdAno
      where t.RPANo like '%".$keyword."%' 
      and t.RefPO='' and t.RPKonsy='Y'
      AND (SUBSTR(t.RPAppTime, 1, 1)='1' OR SUBSTR(t.RPAppTime, 1, 1)='2' )
      order by t.RPANo desc limit 20");
    $arr['query'] = $keyword;
    if($data->num_rows()>0) {
      foreach($data->result() as $row){
        $arr['suggestions'][] = array(
          'value'      => $row->RPANo,
          'id'         => $row->RPANo,
          'SpANo'      => $row->SpANo,
          'SpNm'       => $row->SpNm,
          'SaANo'      => $row->RPUsr,
          'SaNm'       => $row->SaNm,
          'GdKd'       => $row->GdKd,
          'GdNm'       => $row->GdNm,
          'GdANo'      => $row->GdANo,
          'RPAlmt'     => $row->RPAlmt,
          'RPKetRefSO' => $row->RPKetRefSO,
          'RPKet'      => $row->RPKet,
          'RPTag'      => $row->RPTag
        );
      }
      echo json_encode($arr);
    } else {
      $arr['suggestions'][] = array(
        'value'      => "No. PR tidak ditemukan",
        'id'         => '',
        'SpANo'      => '',
        'SpNm'       => '',
        'SaANo'      => '',
        'SaNm'       => '',
        'GdKd'       => '',
        'GdNm'       => '',
        'RPAlmt'     => '',
        'RPKetRefSO' => '',
        'RPKet'      => '',
        'RPTag'      => ''
      );
      echo json_encode($arr);
    }
  }
}
  public function approve() 
  {
    if ($_POST) {
      $id = $this->input->post("poano");
      $lvAprov = $this->input->post("lvaprove");
      $row = $this->Pokonsi_model->get_by_id($id);
      if ($row) {
        $apv = $this->Pokonsi_model->approve($id,$lvAprov);
        $this->Log_model->log(strtoupper($apv['status'])." PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo json_encode($apv);
      } else {
        echo json_encode(['status' => "nf"]);
      }
    } else {
      echo json_encode(['status' => "nf"]);
    } 
    die();
  }
  public function aksi_upload_lampiran(){
    if($this->input->post('cek_btn_lamp') == 'up'){
        if(isset($_FILES['file']['name'])){
          if(empty($this->input->post('po_lampiran')) || $this->input->post('po_lampiran') == ''){
            $tgl = substr(tgl_convert($this->input->post('po_tgl_lam',TRUE)),2,4);
            $get_po = $this->Pokonsi_model->get_new_poID("PK",$tgl);
            $po = str_replace('/','_',$get_po);
            $po_db = $get_po;
            $c = 'ins';
          }else{
            $po = str_replace('/','_',$this->input->post('po_lampiran'));
            $po_db = $this->input->post('po_lampiran');
            $c = '';
          }
          $filename = $_FILES['file']['name'];
          $location = "upload/lampiran_po/".$filename;
          $imageFileType = pathinfo($location,PATHINFO_EXTENSION);
          $imageFileType = strtolower($imageFileType);
          $valid_extensions = array("jpg","jpeg","png","pdf");
          if(in_array(strtolower($imageFileType), $valid_extensions)) {
            if($imageFileType == 'jpg' || $imageFileType == 'jpeg' || $imageFileType == 'png'){
              $ex2 = 'png';
            }else{
              $ex2 = 'pdf';
            }
            $loc2 = "upload/lampiran_po/".$po.'.'.$ex2;
            if(move_uploaded_file($_FILES['file']['tmp_name'],$loc2)){
              if($c == 'ins'){
                $this->send_value_lampiran($loc2, $po_db);
                $response = 'ok_baru';
              }else{
                $this->db->where('POANo', $po_db)->update('trpo', ['POLampiranFoto'=>$loc2]);
                $response = 'ok_edit';
              }
            }else{
              $response = 'gagal';
            }
        }else{
          $response = 'ext_invalid';
        }
      }else{
        $po_db = $this->input->post('po_lampiran');
        $this->db->where('POANo', $po_db)->update('trpo', ['POLampiranFoto'=>'']);
        $response = 'tidak_upload';
      }
    }elseif($this->input->post('cek_btn_lamp') == 'ada'){
      $response = 'ada_lampiran';
    }else{
        $po_db = $this->input->post('po_lampiran');
        $this->db->where('POANo', $po_db)->update('trpo', ['POLampiranFoto'=>'']);
        $response = 'hps_lampiran';
    }
    echo $response;
  }
  function send_value_lampiran($val, $po_db){
    $this->db->where('POANo', $po_db)->update('trpo', ['POLampiranFoto'=>$val]);
        echo $val.'send_insert';
  }
}
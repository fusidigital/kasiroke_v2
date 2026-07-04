<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Po extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Po_model','Log_model'));
    cek_session();
  }
  public function index($act=null, $id=null)
  {
    if(cek_akses('pok')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['link_func']   = 'getData';
    $config['keyword']     = '#keyword';
    $config['base_url']    = base_url().'po/search';
    $this->ajax_pagination->initialize($config);
    $po_script = $this->ajax_pagination->create_script();
    $config['target']      = '#tbl_pending';
    $config['link_func']   = 'getData_pending';
    $config['keyword']     = '#keyword_pending';
    $config['base_url']    = base_url().'po/search_pending';
    $this->ajax_pagination->initialize($config);
    $pending_script = $this->ajax_pagination->create_script();
    $data = array(
      'act'               => $act,
      'id_sct'            => $id, 
      'po_data'           => NULL,
      'q'                 => NULL,
      'pagination'        => NULL,
      'total_rows'        => NULL,
      'start'             => NULL,
      'po_script'         => $po_script,
      'pending_script'    => $pending_script,
    );
    $this->load->view('template');
    $this->load->view('po/detpo_list', $data);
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
    $totalRec = 20;
    if ($this->input->post('limit')=="true") {
      $start = 0;
      if ($totalRec>$this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Po_model->total_rows($q,"N",$param);
    }
    $order = "ASC";
    if ($this->input->post('desc')=="true") {
      $order = "DESC";
    }
    $po = $this->Po_model->get_limit_data($this->perPage, $start, $q,"N", $param, $order);
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'po/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
    $data = array(
      'po_data' => $po,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );
    $this->load->view('po/detpo_list_ajax', $data, FALSE);
  }
  public function search_pending($pg=0)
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
    $totalRec = $this->Po_model->total_rows_pending($q,"N",$param);
    $order = "DESC";
    $po = $this->Po_model->get_limit_data_pending($this->perPage, $start, $q,"N", $param, $order);
    $config['target']      = '#tbl_data_pending';
    $config['keyword']     = '#tbl_pending';
    $config['link_func']   = 'getData_pending';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'po/search_pending';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
    $data = array(
      'data'          => $po,
      'q'             => $q,
      'pagination'    => $this->ajax_pagination->create_links(),
      'total_rows'    => $config['total_rows'],
      'start'         => $start,
    );
    $this->load->view('po/popending_list_ajax', $data, FALSE);
  }
  function cek_limit_bulanan($output = null)
  {
    $spano = $this->input->post("id_sup");
    $spnm = $this->input->post("nama_sup");
    $q = $this->db->query("SELECT SUM(b.DPOQty*b.DPOHrgSatNet) total_po, 
      c.SpLimitPOBulanan lmt_bln FROM trpo a
      INNER JOIN detpo b ON a.POANo=b.POANo
      INNER JOIN mssupp c ON c.SpANo=a.SpANo
      WHERE a.SpANo='$spano' AND LEFT(a.POTgl,6)=DATE_FORMAT(NOW(),'%Y%m')")->row();
    $sts = true;
    $pesan = "";
    if (isset($q->total_po)) {
      if ($q->lmt_bln>0) {
        if ($q->total_po>=$q->lmt_bln) {
          $sts = false;
          $pesan = "<div class='alert alert-warning'>
          Supplier <b>$spnm</b> telah melebihi limit PO bulanan : <br>
          PO Bulan ini : <b>".rupiah($q->total_po)."</b><br>
          Limit Bulanan : <b>".rp($q->lmt_bln)."</b>
          </div>";
        }
      }
    }
    $json = [
      'status' => $sts,
      'pesan' => $pesan,
    ];
    if ($output=="json") {
      echo json_encode($json);
    } else {
      return (object) $json;
    }
  }
  function cek_umur_produk($output = null)
  {
    $produks = $this->input->post("PdANo");
    $prd = "(";
    for ($i = 1; $i <= count($produks); $i++) {
      $prd .= "'".$produks[$i]."',";
    }
    $prd .= "'00000000')";
    $q = $this->db->query("SELECT a.PdANo, a.PdNm, a.bm_terakhir, a.umurbm, (a.total_bm/a.bk)*30 umurp FROM (
      SELECT a.PdANo, a.MrANo, a.PdSat, a.PdNm, e.MrNm, IFNULL((SELECT MAX(z.BMTgl) FROM trbmrefpo z
      INNER JOIN detbmrefpo x ON x.BMANo=z.BMANo
      WHERE x.PdANo=a.PdANo),'20240403') bm_terakhir, 
      IFNULL(
      (SELECT IFNULL(SUM(x.DBMQty),0) FROM trbmrefpo z
      INNER JOIN detbmrefpo x ON x.BMANo=z.BMANo
      WHERE x.PdANo=a.PdANo)
      ,0) + IFNULL((SELECT SUM(y.QtyAwal+y.QtyUpdate) stok FROM trstok_awal y WHERE y.PdANo=a.PdANo),0) total_bm,
      SUM(IFNULL(b.QtyAwal,0)+IFNULL(b.QtyUpdate,0)) stok, 
      DATEDIFF(NOW(),DATE(IFNULL((SELECT MAX(z.BMTgl) FROM trbmrefpo z
      INNER JOIN detbmrefpo x ON x.BMANo=z.BMANo
      WHERE x.PdANo=a.PdANo),'20240403'))) umurbm, IFNULL((SELECT SUM(x.DDOQty) bk FROM trdo z
      INNER JOIN detdo x ON z.DOANo=x.DOANo
      WHERE z.DOTglBK<>'' AND x.PdANo=a.PdANo),0) bk
      FROM msprod a
      LEFT JOIN trstok b ON a.PdANo=b.PdANo AND b.GdANo<>'0000'
      INNER JOIN msmerk e ON e.MrANo=a.MrANo
      INNER JOIN msjnsprod f ON f.JnsAno=a.JnsAno
      WHERE a.PdANo IN $prd
      GROUP BY a.PdANo) a");
    $pesan = "Umur BM / Persediaan (P) Produk dibawah ini lebih dari 60 hari :<br>";
    $sts = true;
    $pesan .= "<table class='table table-bordered'>
    <tr>
    <td rowspan=2 class='text-center'>Barcode</td>
    <td rowspan=2 class='text-center'>Nama Produk</td>
    <td colspan=2 class='text-center'>Umur</td>
    </tr>
    <tr>
    <td class='text-center'>BM</td>
    <td class='text-center'>P</td>
    </tr>";
    foreach ($q->result() as $row) {
      if ($row->umurbm>60 || $row->umurp>60) {
        $pesan .= "<tr>
        <td class='text-center'>".$row->PdANo."</td>
        <td>".substr($row->PdNm,0,20)."</td>
        <td class='text-center ".(round($row->umurbm)>=60?"text-red":"")."'>".round($row->umurbm)."</td>
        <td class='text-center ".(round($row->umurp)>=60?"text-red":"")."'>".round($row->umurp)."</td>
        </tr>";
        $sts = FALSE;
      }     
    }
    $pesan .= "</table>";
    $pesan .= "<p><strong>Untuk Membuat PO Ini Dibutuhkan Approval</strong></p>";
    $json = [
      'status' => $sts,
      'pesan' => $pesan,
    ];
    if ($output=="json") {
      echo json_encode($json);
    } else {
      return (object) $json;
    }
  }
  private function modal_cari_produk($url = '')
  {
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data_produk';
    $config['keyword']     = '#keyword_p';
    $config['link_func']   = 'getData_produk';
    $config['base_url']    = base_url().$url;
    $this->ajax_pagination->initialize($config);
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
    $totalRec = $this->Rb_model->total_rows_produk($q, $param);
    $prod = $this->Rb_model->get_limit_data_produk($this->perPage, $start, $q, $param);
    $config['target']      = '#tbl_data_produk';
    $config['keyword']     = '#keyword_p';
    $config['link_func']   = 'getData_produk';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'rb/cari_produk';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);
    $data = array(
      'data' => $prod,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
      'script' => $this->ajax_pagination->create_script(),
    );
    $this->load->view('modal/ajax_produk', $data, FALSE);
  }
  public function read()
  {
    $id = $this->input->post("poano");
    $row = $this->Po_model->get_by_id($id);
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
      'POCBD'      => isset($row->POCBD) ? $row->POCBD : "",
      'POLock'     => isset($row->POLock) ? $row->POLock : "",
      'SpANo'      => isset($row->SpANo) ? $row->SpANo : "",
      'SpNm'       => isset($row->SpNm) ? $row->SpNm : "",
      'POstPj'     => isset($row->POstPj) ? $row->POstPj : "",
      'POstMemo'   => isset($row->POstMemo) ? $row->POstMemo : "",
      'SaANo'      => isset($row->SaANo) ? $row->SaANo : "",
      'SaNm'       => isset($row->SaNm) ? $row->SaNm : "",
      'status_bm'  => isset($row->status_bm) ? $row->status_bm : "",
      'poapptime'  => isset($row->POAppTime) ? $row->POAppTime : "",
      'poappusr'   => isset($row->POAppUsrNm) ? $row->POAppUsrNm : "",
      'POLsUsrNm'  => isset($row->POLsUsrNm) ? $row->POLsUsrNm : "",
      'POLsUpd'    => isset($row->POLsUpd) ? $row->POLsUpd : "",
      'POAppKet'   => isset($row->POAppKet) ? $row->POAppKet : "",
      'POStat'     => isset($row->POStat) ? $row->POStat : "",
      'poapptimestore' => (@$row->POAppTimeStore!='') ? $row->POAppTimeStore.'-'.$row->POstore : "",
      'poapptimemp' => !empty($row->POAppTimeMp) ? @$row->POAppTimeMp.'-'.@$row->POAppUsrMp : "",
      'poapptimedir' => (@$row->POAppDirTime!='') ? @$row->POAppDirTime.'-'.@$row->POdirUsrNm : "",
      'poapptimedibuat'=> !empty($row->POdiBuat) ? $row->ttPOdiBuat.'-'.$row->POdiBuat : "",
     'POAlsnLU'     => isset($row->POAlsnLU) ? $row->POAlsnLU : "",
     'POLampiranFoto'     => isset($row->POLampiranFoto) ? $row->POLampiranFoto : "",
    );
    $this->load->view('po/detpo_read', $data);
  }
  public function create() 
  {
    $data1 = $this->modal_cari_produk('rb/cari_produk');
    $data = array(
      'button'     => 'Simpan',
      'action'     => site_url('po/create_action'),
      'POANo'      => NULL,
      'POTgl'      => date('d/m/Y'),
      'GdANo'      => NULL,
      'GdKd'       => NULL,
      'GdNm'       => NULL,
      'POBookTgl'  => NULL,
      'POAlmt'     => NULL,
      'POKet'      => NULL,
      'POKonsy'    => NULL,
      'POKetRefSO' => NULL,
      'POSopir'    => NULL,
      'POTag'      => NULL,
      'POCBD'      => NULL,
      'POLock'     => NULL,
      'SpANo'      => NULL,
      'SpNm'       => NULL,
      'POstPj'     => NULL,
      'POstMemo'   => NULL,
      'SaANo'      => NULL,
      'SaNm'       => NULL,
      'status_bm'  => NULL,
      'poapptime'  => null,
      'poappusr'   => NULL,
      'POLsUsrNm'  => NULL,
      'POLsUpd'    => NULL,
      'POStat'     => 'URGENT',
      'POLampiranFoto'     => NULL,
      'POAlsnLU' => "",
    );
    $this->load->view('po/detpo_form', $data);
    $this->load->view('modal/modal_cari_produk', $data1);
  }
  public function create_action() 
  {
    $apv = $this->input->post('apv',true);
    $apvdir = $this->input->post('apvdir',true);
    $apvket = $this->input->post('alasan',true);
    if ($apv!="apv") {
      $cek = $this->cek_umur_produk();
      $cek_limit = $this->cek_limit_bulanan();
      $pesan = "";
      if (!$cek_limit->status) {
        $pesan = $cek_limit->pesan;
      }
      if (!$cek->status) {
        echo "APV|".$cek->pesan.$pesan;
        die;
      } else {
        if (!$cek_limit->status) {
          echo "APV|".$pesan;
          die;
        }
      }
    }
    $this->db->trans_start();
    $tgl = substr(tgl_convert($this->input->post('po_tgl',TRUE)),2,4);
    $POANo = $this->input->post('POANo');
    $RPANo = $this->input->post('RPANo');
    $ket = "i";
    if ($POANo=="" || $POANo==null) {
      $POANo = $this->Po_model->get_new_poID("PO",$tgl);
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
      'POstPj'       => $this->input->post('pajangan')=="Y"?"Y":"N",
      'POstMemo'     => $this->input->post('memo')=="Y"?"Y":"N",
      'POBookTgl'    => tgl_convert($this->input->post('po_book_tgl')),
      'POAlmt'       => $this->input->post('po_alamat'),
      'POKet'        => $this->input->post('po_ket'),
      'POTag'        => $this->input->post('po_tag'),
      'POCBD'        => $this->input->post('pocbd'),
      'PoUsr'        => $this->input->post('SaANo'),
      'POKonsy'      => "N",
      'POCekInt'     => '0',
      'POPrint'      => '0',
      'POLsUpd'      => date("ymdHi"),
      'POLsUsr'      => $this->session->userdata("user_id"),
      'POSopir'      => $this->input->post('po_sopir'),
      'GdANo'        => $this->input->post('GdANo'),
      'POLock'       => 'N',
      'POKetRefSO'   => $this->input->post('po_ketso'),
      'POAppKet'     => $apv==""?"":$apvket,
      'POAppDirUsr'  => $apvdir,
      'POAppDirTime' => "",
      'POStat'       => $this->input->post('POStat'),
      'POUsrCrt'      => $this->session->userdata("user_id"),
      'id_cabang'      => $this->session->userdata("id_cabang"),
      'POLampiranFoto' => $val_po,
    );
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
        'DPOSeq' => $inseq[$i],
        'PdANo' => $produks[$i],
        'PdSeri' => $pdseri[$i],
        'DPOPs1' => convert_rupiah($dis1[$i]),
        'DPOPs2' => convert_rupiah($dis2[$i]),
        'DPOPs3' => convert_rupiah($dis3[$i]),
        'DPORp' => convert_rupiah($disrp[$i]),
        'DPOHrgSatNet' => convert_rupiah($nett[$i]),
        'DPODPP' => convert_rupiah($dpp[$i]),
        'DPOQty' => $DPOQty[$i],
        'DPOQtyBM' => $bm,
      );
      $this->db->insert('detpo', $detpo);
    }
    if(!empty($RPANo)) {
      $this->db->where('RefPO', $POANo)->update('trrp', ['RefPO'=>'']);
      $this->db->where('RPANo', $RPANo)->update('trrp', ['RefPO'=>$POANo]);
    }
    if ($ket=="i") {
      $dat['POAppUsr']     = ($apv=="")?"SYSTEM":"";
      $dat['POAppTime']    = ($apv=="")?date("ymdHi"):"";
      $this->Po_model->insert($dat);
      $this->Log_model->log("CREATE PO ".$POANo." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));
      echo "simpan|".$POANo;
    } elseif ($ket=="u") {
      $this->Po_model->update($POANo, $dat);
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
    $row = $this->Po_model->get_by_id($id);
    $data1 = $this->modal_cari_produk('rb/cari_produk');
    if ($row) {
      $data = array(
        'button'     => 'Update',
        'action'     => site_url('po/create_action'),
        'POTgl'      => tgl($row->POTgl),
        'POANo'      => $row->POANo,
        'GdANo'      => $row->GdANo,
        'GdKd'       => $row->GdKd,
        'GdNm'       => $row->GdNm,
        'POBookTgl'  => tgl($row->POBookTgl),
        'POAlmt'     => $row->POAlmt,
        'POKet'      => $row->POKet,
        'POKonsy'    => $row->POKonsy,
        'POKetRefSO' => $row->POKetRefSO,
        'POSopir'    => $row->POSopir,
        'POTag'      => $row->POTag,
        'POCBD'      => $row->POCBD,
        'POCBD'      => $row->POCBD,
        'POLock'     => isset($row->POLock) ? $row->POLock : "",
        'SpANo'      => $row->SpANo,
        'SpNm'       => $row->SpNm,
        'SaANo'      => $row->SaANo,
        'SaNm'       => $row->SaNm,
        'POstPj'     => $row->POstPj,
        'POstMemo'   => $row->POstMemo,
        'status_bm'  => $row->status_bm,
        'poapptime'  => $row->POAppTime,
        'poappusr'   => $row->POAppUsr,
        'POLsUsrNm'  => isset($row->POLsUsrNm) ? $row->POLsUsrNm : "",
        'POLsUpd'    => isset($row->POLsUpd) ? $row->POLsUpd : "",
        'POStat'     => isset($row->POStat) ? $row->POStat : "",
        'POAlsnLU'     => isset($row->POAlsnLU) ? $row->POAlsnLU : "",
      );
      $this->load->view('po/detpo_form', $data);
      $this->load->view('modal/modal_cari_produk', $data1);
    } else {
      echo "notfound";
    }
  }
  public function delete() 
  {
    if ($_POST) {
      $id = $this->input->post("poano");
      $row = $this->Po_model->get_by_id($id);
      if ($row) {
        if ($row->POLock=="Y") {
          echo "lock";
        } else {
          $this->Po_model->delete($id);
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
      $row = $this->Po_model->get_by_id($id);
      if ($row) {
        $lock = $this->Po_model->lock($id,$alsn);
        $this->Log_model->log(strtoupper($lock)." PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo $lock;
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    } 
  }
  public function approve() 
  {
    if ($_POST) {
      $id = $this->input->post("poano");
      $lvAprov = $this->input->post("lvaprove");
      $row = $this->Po_model->get_by_id($id);
      if ($row) {
        $apv = $this->Po_model->approve($id,$lvAprov);
        $this->Log_model->log(strtoupper($apv['status'])." PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo json_encode($apv);
      } else {
        echo json_encode(['status' => "nf"]);
      }
    } else {
      echo json_encode(['status' => "nf"]);
    } 
  }
  function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
  {
    if ($id!=NULL) {
      $data = array(
          'podata' => $this->Po_model->get_by_id(str_replace("_","/",$id)),
          'po_pd'  => $this->Po_model->get_produk_po(str_replace("_","/",$id)),
          'ket'    => $ket
        );
      if ($tipe=='pdf') {
        $html = $this->load->view('po/po_pdf', $data, TRUE);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output();
      } else {
        $this->load->view('po/po_pdf', $data);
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
      $query="SELECT IFNULL(tp.DcANo,'') DcANo, IFNULL(tp.DcAkum,'') DcAkum, IFNULL(tp.DcHPP1,'') DcHPP1,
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
        ORDER BY tp.DcLsUpd DESC";
      $data = $this->db->query($query);
      $row = $data->row();
      if (isset($arr) && count($arr)>0) {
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
        echo json_encode($arr);
      } else {
        $arr[] = array(
          'DcInclHPP' => "N"
        );
        echo json_encode($arr);;
      }
    }
  }
#ajax
  function cari(){
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query",TRUE);
      $data = $this->db->query("SELECT IFNULL(tp.DcANo,tm.dcano) DcANo, IFNULL(tp.DcAkum,tm.DcAkum) DcAkum, IFNULL(tp.DcHPP1,tm.DcHPP1) DcHPP1,
        IFNULL(tp.DcHPP2,tm.DcHPP2) DcHPP2, IFNULL(tp.DcHPP3,tm.DcHPP3) DcHPP3, IFNULL(tp.DcInclHPP,tm.DcInclHPP) DcInclHPP,
        IFNULL(tp.DcJns,tm.DcJns) DcJns, IFNULL(tp.DcKet,tm.DcKet) DcKet, IFNULL(tp.DcTgl1,tm.DcTgl1) DcTgl1, IFNULL(tp.DcTgl2,tm.DcTgl2) DcTgl2, 
        p.*,m.MrNm,j.JnsNm,s.SpNm,h.PdHrgPL, h.PdHrgBeliNet
        FROM msprod p
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
        LEFT JOIN mssupp s ON s.SpANo=p.SpANo
        LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
        LEFT JOIN detdiscprod dp ON dp.PdANo=p.PdANo
        LEFT JOIN trdisc tp ON dp.DcANo=tp.DcANo AND tp.DcLock='N' AND DATE(NOW()) BETWEEN DATE(tp.DcTgl1) AND DATE(tp.DcTgl2)
        LEFT JOIN detdiscmerk dm ON dm.MrANo=p.MrANo
        LEFT JOIN trdisc tm ON dm.DcANo=tm.DcANo AND tm.DcLock='N' AND DATE(NOW()) BETWEEN DATE(tm.DcTgl1) AND DATE(tm.DcTgl2)
        where (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') GROUP BY p.PdANo LIMIT 20 ");
      $arr['query'] = $keyword;
      foreach($data->result() as $row){
        $arr['suggestions'][] = array(
          'value'     => $row->PdANo.'-'.$row->PdNm,
          'id'        => $row->PdANo,
          'nama'      => $row->PdNm,
          'satuan'    => $row->PdSat,
          'merk'      => $row->MrNm,
          'pl'        => $row->PdHrgPL,
          'hbeli'     => $row->PdHrgBeliNet,
          'dcano'     => $row->DcANo,
          'DcInclHPP' => $row->DcInclHPP,
          'DcKet'     => $row->DcKet,
          'DcTgl1'    => tgl($row->DcTgl1),
          'DcTgl2'    => tgl($row->DcTgl2),
          'DcHPP1'    => $row->DcHPP1,
          'DcHPP2'    => $row->DcHPP2,
          'DcHPP3'    => $row->DcHPP3,
          'PdFormula'    => $row->PdFormula,
        );
      }
      if ($data->num_rows()>0) {
        echo json_encode($arr);
      } else { 
        $arr['suggestions'][] = array(
          'value'     => "Produk tidak ditemukan",
          'id'        => "",
          'nama'      => "",
          'satuan'    => "",
          'merk'      => "",
          'pl'        => "0",
          'hbeli'     => "0",
          'dcano'     => "",
          'DcInclHPP' => "",
          'DcKet'     => "",
          'DcTgl1'    => "",
          'DcTgl2'    => "",
          'DcHPP1'    => "",
          'DcHPP2'    => "",
          'DcHPP3'    => "",
          'PdFormula'    => "",
        );
        echo json_encode($arr);
      }
    }
  }
  public function get_formula()
  {
    $id = $this->input->post("id");
    $harga = $this->input->post("harga");
    $seq = $this->input->post("seq");
    $inseq = $this->input->post("inseq");
    $qty_paket = $this->input->post("qty");
    $akses = $this->input->post("akses");
    $dtfml = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
    ->from("mspdformula a")
    ->join("msprod b","a.DetPdANo=b.PdANo")
    ->join("mspdhrg c","b.PdANo=c.PdANo")
    ->join("msmerk d","b.MrANo=d.MrANo","left")
    ->where("a.PdANo",$id)
    ->get()->result();
    $gethppfml = $this->db->query("SELECT PdHrgBeliNet FROM mspdhrg WHERE PdANo = '$id'")->result();
    $hrgfml = str_replace(',', '', $harga);
    $hrgasli = 0;
    foreach ($dtfml as $row) {
      /* hpp produk satuan */
      // $hrgasli += ($row->DetQty * $row->PdHrgBeliNet);
      /* hpp produk formula */
      $hrgasli += ($row->DetQty * $gethppfml[0]->PdHrgBeliNet);
    }
    $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
    $hrg_total = 0;
    $i = 0; $jml_dt = count($dtfml);
    $setPpn = getconfig("ppn");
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
      <input type="hidden" class="indpp" name="dpp['.$seq.']" value="'.($row->PdHrgBeliNet/$setPpn).'">
      <input type="hidden" class="innett" name="nett['.$seq.']" value="'.$hrg_sat.'">
      <input type="hidden" class="inDPOQty" name="DPOQty['.$seq.']" value="'.($qty_paket*$row->DetQty).'">
      <input type="hidden" class="inhpp" name="hpp['.$seq.']" value="'.$row->PdHrgBeliNet.'">
      <input type="hidden" class="inseq" name="inseq['.$seq.']" value="'.($inseq).'">
      <input type="hidden" class="inqtybm" name="qtybm['.$seq.']" value="0">
      </td>
      <td class="text-right">'.($qty_paket*$row->DetQty).'</span></td>
      <td class="text-right">0</td>';
      echo '<td class="text-right text-bold">'.rp(($qty_paket*$row->DetQty)*$hrg_sat).'</td>
      <td class="text-right"></td>
      </tr>';
      $seq++; 
      $hrg_total += ($row->DetQty*$hrg_sat);
      $inseq++;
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
            $pobm = $this->Po_model->get_status_bm($data[$i]);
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
      $in = $this->Po_model->insert_detpo($this->input->post("ket"));
      $this->get_produk_po();
    }
  }
  function get_produk_po($akses = NULL)
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->Po_model->get_produk_po($this->input->post("POANo"));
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
        }else{
          echo '
          <td style="display:none"></td>';
        }
        echo '
        <td class="text-center">'.$row->PdFormula.'</td>
        <td class="text-center">'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td>'.$row->MrNm.'</td>
        <td class="text-center">'.$row->PdSat.'</td>
        <td>'.$row->PdSeri.'</td>';
        if (cek_akses('hpp')=='1'){
            if(cek_akses('spls')=='1'){ 
          echo'<td class="text-center">'.$row->DPOPs1.'</td>
          <td class="text-center">'.$row->DPOPs2.'</td>
          <td class="text-center">'.$row->DPOPs3.'</td>
          <td class="text-center">'.$row->DPORp.'</td>';
          echo'
          <td class="text-right">
            <span class="nett">'.number_format($row->DPOHrgSatNet,2,'.',',').'</span>
            <span class="pl" style="display:none">'.rp($row->PdHrgPL).'</span>
            <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
            <span class="hdpp" style="display:none">'.rp($row->DPODPP).'</span>
            <span class="seq" style="display:none">'.$row->DPOSeq.'</span>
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
            <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DPOSeq.'">
          </td>';
           }
        }
        echo'<td class="text-right">'.$row->DPOQty.'</span></td>
        <td class="text-right">'.$row->DPOQtyBM.'</td>';
        if (cek_akses('hpp')=='1'){
          if(cek_akses('spls')=='1'){ 
          echo'<td class="text-right">'.number_format($row->DPOQty*$row->DPOHrgSatNet,2,'.',',').'</td>';
          }
        }
        echo'<td class="text-center">N</td>
        </tr>';
      }
    }
  }
//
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
      $this->Po_model->update_detpo($data,$kondisi);
      $this->get_produk_po();
    }
  }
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
      $this->Po_model->delete_detpo($kondisi);
      $this->get_produk_po();
    }
  }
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
        and (t.RefPO is null or t.RefPO='') and t.RPKonsy='N'
        AND (SUBSTR(t.AppTimeAts, 1, 1)='1')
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
            'GdANo'      => $row->GdANo,
            'GdNm'       => $row->GdNm,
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
  public function get_produk_rp($akses = NULL) {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $this->load->model('rp/Rp_model');
      $q = $this->Rp_model->get_produk_rp($this->input->post("RPANo"), true);
      $no = 0;
      foreach ($q as $row) {
        $no++;
        $i = $no;
        $pdnm  = $row->PdNm;
        $mrnm  = $row->MrNm;
        $pdsat = $row->PdSat;
        if($row->PdANo=='00000000') {
          $pdnm  = $row->DRPPdNm;
          $mrnm  = $row->DRPMrNm;
          $pdsat = $row->DRPPdSat;
        }
        echo '<tr onclick="edit_pdpo($(this),'.$row->DRPSeq.')">
        <td class="text-center">'.$no.'</td>';
        if ($akses != "read") {
          echo '
          <td class="text-center">
          <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>
          </td>';
        } else {
          echo '
          <td style="display:none"></td>';
        }
        echo '
        <td class="text-center ndelik">'.$row->PdFormula.'</td>
        <td class="text-center">'.$row->PdANo.'</td>
        <td>'.$pdnm.'</td>
        <td>'.$mrnm.'</td>
        <td class="text-center">'.$pdsat.'</td>
        <td>'.$row->PdSeri.'</td>';
        if (cek_akses('hpp')) {
          echo '<td class="text-center ndelik">'.$row->DRPPs1.'</td>
          <td class="text-center ndelik">'.$row->DRPPs2.'</td>
          <td class="text-center ndelik">'.$row->DRPPs3.'</td>
          <td class="text-center ndelik">'.$row->DRPRp.'</td>
          <td class="text-right ndelik">
          <span class="nett">'.number_format($row->DRPHrgSatNet, 2, '.', ',').'</span>
          <span class="pl" style="display:none">'.rp($row->PdHrgPL).'</span>
          <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
          <span class="hdpp" style="display:none">'.rp($row->DRPDPP).'</span>
          <span class="seq" style="display:none">'.$row->DRPSeq.'</span>
          <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">
          <input type="hidden" class="inPdNm" name="PdNm['.$i.']" value="'.$pdnm.'">
          <input type="hidden" class="inMrNm" name="MrNm['.$i.']" value="'.$mrnm.'">
          <input type="hidden" class="inPdSat" name="PdSat['.$i.']" value="'.$pdsat.'">
          <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">
          <input type="hidden" class="indis1" name="dis1['.$i.']" value="'.$row->DRPPs1.'">
          <input type="hidden" class="indis2" name="dis2['.$i.']" value="'.$row->DRPPs2.'">
          <input type="hidden" class="indis3" name="dis3['.$i.']" value="'.$row->DRPPs3.'">
          <input type="hidden" class="indisrp" name="disrp['.$i.']" value="'.$row->DRPRp.'">
          <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DRPHrgSatNet.'">
          <input type="hidden" class="inDPOQty" name="DPOQty['.$i.']" value="'.$row->DRPQty.'">
          <input type="hidden" class="inqtybm" name="qtybm['.$i.']" value="'.$row->DRPQtyBM.'">
          <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$row->DRPDPP.'">
          <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->PdHrgBeliNet.'">
          <input type="hidden" class="instok" name="stok['.$i.']" value="'.$row->DRPStok.'">
          <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DRPSeq.'">
          </td>';
        }
        echo '
        <td class="text-right">'.$row->DRPQty.'</span></td>
        <td class="text-right">'.$row->DRPQtyBM.'</td>';
        if (cek_akses('hpp')) {
          echo '<td class="text-right ndelik">'.number_format($row->DRPQty * $row->DRPHrgSatNet, 2, '.', ',').'</td>';
        }
        echo '<td class="text-center">N</td>
        </tr>';
      }
    }
  }
  public function aksi_upload_lampiran(){
    if($this->input->post('cek_btn_lamp') == 'up'){
        if(isset($_FILES['file']['name'])){
          if(empty($this->input->post('po_lampiran')) || $this->input->post('po_lampiran') == ''){
            $tgl = substr(tgl_convert($this->input->post('po_tgl_lam',TRUE)),2,4);
            $get_po = $this->Po_model->get_new_poID("PO",$tgl);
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
  function five_po_konsi(){
    $data = $this->Po_model->five_data_po_belum_lengkap(5,'%PK%')->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['POANo'].'</td>
                    <td class="text-right"><span class="badge">Rp '.rp($row['total']).'</span></td>
              </tr>';
      }
    }
  }
  function five_po(){
    $data = $this->Po_model->five_data_po_belum_lengkap(5,'%PO%')->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['POANo'].'</td>
                    <td class="text-right"><span class="badge">Rp '.rp($row['total']).'</span></td>
              </tr>';
      }
    }
  }
  function five_apv_po(){
    $data = $this->Po_model->five_data_po_tunggu_exc(5, '%PO%')->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['POANo'].'</td>
                    <td class="text-right"><span class="badge">Rp '.rp($row['total']).'</span></td>
              </tr>';
      }
    }
  }
  function five_apv_po_konsy(){
    $data = $this->Po_model->five_data_po_tunggu_exc(5, '%PK%')->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['POANo'].'</td>
                    <td class="text-right"><span class="badge">Rp '.rp($row['total']).'</span></td>
              </tr>';
      }
    }
  }
  function five_data_rp_pending(){
    $data = $this->Po_model->five_data_rp_pending(5, 'N')->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['RPANo'].'</td>
                    <td class="text-right">'.$row['SpNm'].'</td>
              </tr>';
      }
    }
  }
  function five_data_rp_konsy_pending(){
    $data = $this->Po_model->five_data_rp_pending(5, 'Y')->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['RPANo'].'</td>
                    <td class="text-right">'.$row['SpNm'].'</td>
              </tr>';
      }
    }
  }
  function five_data_performa(){
    $data = $this->Po_model->five_data_performa_model(5)->result_array();
    if(empty($data)){
      echo '<h5 class="text-center">Belum ada data</h5>';
    }else{
      for($i=0; $i<count($data); $i++){
      $row = $data[$i];
        echo '<tr>
                    <td>'.$row['PSANo'].'</td>
                    <td class="text-right"><span class="badge">Rp '.rp($row['total']).'</span></td>
              </tr>';
      }
    }
  }
  function total_data_all_dash(){
    $poapvdir = $this->db->query("select count(*) as tot_poapvdir FROM trpo a WHERE a.POKonsy = 'N' AND a.POAppUsrStore <> '' AND a.POAppUsrMP <> '' AND a.POAppDirUsr = ''")->row();
    $potapvdir = $this->db->query("select count(*) as tot_potapvdir FROM trpo a WHERE a.POKonsy = 'Y' AND a.POAppUsrStore <> '' AND a.POAppUsrMP <> '' AND a.POAppDirUsr = ''")->row();
    $result = [
      'poapvdir' => $poapvdir->tot_poapvdir,
      'potapvdir' => $potapvdir->tot_potapvdir
    ];
    echo json_encode($result);
  }
}
<?php if (!defined('BASEPATH'))
exit('No direct script access allowed');

class Laporan_card extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('Laporan_card_model');
    cek_session();
    $html = "";
  }

  public function index()
  {
    if (cek_akses('lap') != '1') {
      redirect('home', 'refresh');
    };

    $data = array(
      'total_page' => null,
      'teamGudang' => $this->Laporan_card_model->data_team_gudang(),
      'dtGudang' => $this->Laporan_card_model->data_gudang(),
    );

    $this->load->view('template');
    $this->load->view('laporan_card/laporan', $data);
  }

  function reset()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      echo '
      <div class="right">
      <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
      <h5 class="red span1">' . getconfig("kota") . '</h5>
      </div>';
      die();
    }
  }

  public function penilaian_persales()
  {
    echo '<pre>';
    print_r($_GET);
    echo '</pre>';
    die('Penilaian Sales');
  }

  private function render($html = '')
  {
    $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';
    $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';
    $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 60%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';
    $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.text-right{text-align:right;}.bg-gray{background:#eee}.bg-red{background:#ff6b6b6b}';
    $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';
    $print .= 'td{padding:3px;}';
    $print .= '</style></head><body>';
    $print .= $html;
    $print .= '</body></html>';
    echo $print;

    die();
  }

  private function header($judul = '', $filter = '')
  {
    return '<div class="kiri">
    <h2 class="span1 font16"><b>' . $judul . '</b></h2>
    ' . $filter . '
    </div>

    <div class="right">
    <p class="span1 font10">[' . $this->session->userdata('nama') . ', ' . date('d/m/Y H:i') . ']</p>
    <h2 class="red span1 font18">' . getconfig("nmpt") . '</h2>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </div>';
  }

  // lain1
  function omset_sales()
  {
    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
    $tgl1 = tgl_convert($this->input->get("tgl1"));
    $tgl2 = tgl_convert($this->input->get("tgl2"));

    $html = "";
    $html .= '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan=3>
    <h2><b>Omset Sales Harian</b></h2>
    <b>Tanggal BK : ' . tgl($tgl1) . ' s/d ' . tgl($tgl2) . '</b><br>
    </td>
    <td colspan=2 style="text-align: right;">
    <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </td>
    </tr>';

    $html .= '
    <tr class="garis-atas garis-bawah">
    <td><b>Kode Sales</b></td>
    <td><b>Nama Sales</b></td>
    <td class="right"><b>Total SO</b></td>
    <td class="right"><b>Total Terkirim</b></td>
    </tr>
    </thead>
    <tbody>';

    $q = "SELECT a.DSOSales, b.SaANo, b.SaNm, SUM(a.DSOQty*a.DSOHrgSatNet) total, SUM(a.DDOQty*a.DSOHrgSatNet) terkirim
    FROM (
      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'DO' jns,dd.DDOSeq,dd.PdANo,p.PdNm,t.CsANo,t.SOTipe,d.DSOSales,td.DOTglBK as SOTgl,td.DOANo as SOANo,dd.DDOQty, d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur
      FROM trdo td
      LEFT join detdo dd ON td.DOANo=dd.DOANo
      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq
      LEFT JOIN msprod p ON p.PdANo=dd.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      where td.DOTglBK<>''
      and td.DOTglBK between '$tgl1' and '$tgl2'
      AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      UNION ALL

      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'POS' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty DDOQty,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur
      FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
      LEFT JOIN msprod p ON p.PdANo=d.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE t.SOPOS='Y'
      and t.SOTgl between '$tgl1' and '$tgl2'
      UNION ALL

      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'PO' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,d.DSOSales,a.POTgl,a.PSANo,b.DPOQty DDOQty, d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
      FROM trporefso a
      LEFT JOIN detporefso b ON a.PSANo=b.PSANo
      LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo
      LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq
      LEFT JOIN msprod p ON p.PdANo=b.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'
      WHERE a.POTgl<>''
      AND a.POTgl BETWEEN '$tgl1' AND '$tgl2'
      AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      ) a
    LEFT JOIN mssales b ON a.DSOSales=b.SaANo
    GROUP BY a.DSOSales
    ORDER BY terkirim DESC";

    $data = $this->db->query($q)->result();

    $tot = 0;
    $totkrm = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      $html .= '
      <tr>
      <td>' . $row->SaANo . '</td>
      <td>' . $row->SaNm . '</td>
      <td class="right">' . rp($row->total) . '</td>
      <td class="right">' . rp($row->terkirim) . '</td>
      </tr>';

      $tot += $row->total;
      $totkrm += $row->terkirim;
    }

    $html .= '
    <tr>
    <td colspan=2></td>
    <td colspan=2 class="garis-atas font16 right"><b>Total SO Keseluruhan : ' . rp($tot) . '</b></td>
    </tr>';

    $html .= '
    <tr>
    <td colspan=2></td>
    <td colspan=2 class="garis-atas font16 right"><b>Total Terkirim : ' . rp($totkrm) . '</b></td>
    </tr>';

    $html .= '</tbody>
    </table>';

    $html .= '</tbody></table>';

    $this->render($html);
  }



  function omset_bulan()
  {
    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
    $tgl1 = tgl_convert($this->input->get("tgl1"));
    $tgl2 = tgl_convert($this->input->get("tgl2"));

    $html = "";

    $html .= '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td >
    <h2><b>Omset Per Bulan - Berdasarkan Tgl Pengiriman</b></h2>
    <b>Tanggal : ' . tgl($tgl1) . ' s/d ' . tgl($tgl2) . '</b><br>
    </td>
    <td  style="text-align: right;">
    <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </td>
    </tr>';

    $html .= '
    <tr class="garis-atas garis-bawah">
    <td><b>Bulan</b></td>
    <td class="right font14"><b>Omzet Perbulan</b></td>
    <td class="right font14">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
    </tr>
    </thead>
    <tbody>';

    $q = "SELECT LEFT(a.SOTgl,6) bln,ROUND(SUM(a.DSOQty*a.DSOHrgSatNet),2) total, ROUND(SUM(a.DSOQty*a.DSOHPP),2) hpp
    FROM (
      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'DO' jns,dd.DDOSeq,dd.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,td.DOTglBK as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur
      FROM trdo td
      LEFT join detdo dd ON td.DOANo=dd.DOANo
      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq
      LEFT JOIN msprod p ON p.PdANo=dd.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      where td.DOTglBK<>''
      and td.DOTglBK between '$tgl1' and '$tgl2'
      AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      UNION ALL

      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'POS' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur
      FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
      LEFT JOIN msprod p ON p.PdANo=d.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE t.SOPOS='Y'
      and t.SOTgl between '$tgl1' and '$tgl2'
      UNION ALL

      SELECT t.SOCsNm,j.DRJHPP DSOHPP, 'RJ' jns,j.DRJSeq,j.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur
      FROM trretj r 
      LEFT JOIN detretj j ON r.RJANo=j.RJANo
      LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
      LEFT JOIN msprod p ON p.PdANo=j.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      and r.RJTglBM between '$tgl1' and '$tgl2' 
      and r.RJTglBM<>''
      UNION ALL

      SELECT r.RJCsNm,j.DRJHPP DSOHPP, 'RJTR' jns,j.DRJSeq,j.PdANo,p.PdNm,0,'',0,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur
      FROM trrjtr r 
      LEFT JOIN detrjtr j ON r.RJANo=j.RJANo
      LEFT JOIN msprod p ON p.PdANo=j.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE r.RJTglBM between '$tgl1' and '$tgl2' 
      and r.RJTglBM<>''
      UNION ALL

      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'PO' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
      FROM trporefso a
      LEFT JOIN detporefso b ON a.PSANo=b.PSANo
      LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo
      LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq
      LEFT JOIN msprod p ON p.PdANo=b.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'
      WHERE a.POTgl<>''
      AND a.POTgl BETWEEN '$tgl1' AND '$tgl2'
      AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      ) a
    GROUP BY LEFT(a.SOTgl,6) ORDER BY bln ASC";

    $data = $this->db->query($q)->result();
    $tot = 0;
    $bulan = "JAN,FEB,MAR,APR,MEI,JUN,JUL,AGS,SEP,OKT,NOV,DES";
    $bulan = explode(",", $bulan);

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      $bln = $bulan[intval(substr($row->bln, 4, 2)) - 1] . " " . substr($row->bln, 0, 4);
      $html .= '

      <tr>
      <td>' . $bln . '</td>
      <td class="right font14">' . rp($row->total) . '</td>
      <td class="right font14">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      </tr>';

      $tot += $row->total;
    }

    $html .= '

    <tr>
    <td colspan=2 class="garis-atas font16 right"><b>Total Omzet Keseluruhan : ' . rp($tot) . '</b></td>
    <td class="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
    </tr>';

    $html .= '</tbody>
    </table>';
    $html .= '</tbody></table>';

    $this->render($html);
  }

  function omset_hari()
  {
    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
    $tgl1 = tgl_convert($this->input->get("tgl1"));
    $tgl2 = tgl_convert($this->input->get("tgl2"));

    $html = "";
    $html .= '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td >
    <h2><b>Omset Per Bulan - Berdasarkan Tgl Pengiriman</b></h2>
    <b>Tanggal : ' . tgl($tgl1) . ' s/d ' . tgl($tgl2) . '</b><br>
    </td>
    <td  style="text-align: right;">
    <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </td>
    </tr>';

    $html .= '
    <tr class="garis-atas garis-bawah">
    <td><b>Tanggal</b></td>
    <td class="right font14"><b>Omzet Perhari</b></td>
    <td class="right font14">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
    </tr>
    </thead>
    <tbody>';

    $q = "SELECT a.SOTgl tgl,ROUND(SUM(a.DSOQty*a.DSOHrgSatNet),2) total, ROUND(SUM(a.DSOQty*a.DSOHPP),2) hpp
    FROM (
      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'DO' jns,dd.DDOSeq,dd.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,td.DOTglBK as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur
      FROM trdo td
      LEFT join detdo dd ON td.DOANo=dd.DOANo
      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq
      LEFT JOIN msprod p ON p.PdANo=dd.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      where td.DOTglBK<>''
      and td.DOTglBK between '$tgl1' and '$tgl2'
      AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      UNION ALL

      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'POS' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur
      FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo
      LEFT JOIN msprod p ON p.PdANo=d.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE t.SOPOS='Y'
      and t.SOTgl between '$tgl1' and '$tgl2'
      UNION ALL

      SELECT t.SOCsNm,j.DRJHPP DSOHPP, 'RJ' jns,j.DRJSeq,j.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur
      FROM trretj r 
      LEFT JOIN detretj j ON r.RJANo=j.RJANo
      LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
      LEFT JOIN msprod p ON p.PdANo=j.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      and r.RJTglBM between '$tgl1' and '$tgl2' 
      and r.RJTglBM<>''
      UNION ALL

      SELECT r.RJCsNm,j.DRJHPP DSOHPP, 'RJTR' jns,j.DRJSeq,j.PdANo,p.PdNm,0,'',0,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur
      FROM trrjtr r 
      LEFT JOIN detrjtr j ON r.RJANo=j.RJANo
      LEFT JOIN msprod p ON p.PdANo=j.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE r.RJTglBM between '$tgl1' and '$tgl2' 
      and r.RJTglBM<>''
      UNION ALL

      SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'PO' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
      FROM trporefso a
      LEFT JOIN detporefso b ON a.PSANo=b.PSANo
      LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo
      LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq
      LEFT JOIN msprod p ON p.PdANo=b.PdANo
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'
      WHERE a.POTgl<>''
      AND a.POTgl BETWEEN '$tgl1' AND '$tgl2'
      AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')
      ) a
    GROUP BY a.SOTgl ORDER BY tgl asc";

    $data = $this->db->query($q)->result();
    $tot = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      $html .= '
      <tr>
      <td>' . tgl($row->tgl) . '</td>
      <td class="right font14">' . rp($row->total) . '</td>
      <td class="right font14">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      </tr>';

      $tot += $row->total;
    }

    $html .= '
    <tr>
    <td colspan=2 class="garis-atas font16 right"><b>Total Omzet Keseluruhan : ' . rp($tot) . '</b></td>
    <td class="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
    </tr>';

    $html .= '</tbody>
    </table>';

    $html .= '</tbody></table>';

    $this->render($html);
  }

  function point_customer()
  {

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $tgl1 = tgl_convert($this->input->get("tgl1"));

    $tgl2 = tgl_convert($this->input->get("tgl2"));

    $stts_cus = $this->input->get("stts_cus");

    $csano = $this->input->get("csano");



    $html = "";

    $html .= '

    <table class="tabel" id="tabel_excel">

    <thead>

    <tr>

    <td colspan=3>

    <h3><b>Histori Point Customer</b></h3>

    <b>Periode : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>

    <b>Customer : ' . $stts_cus . '</b><br>

    <i>T = Tukar Point, P = Penyesuaian<i>

    </td>

    <td colspan=2 style="text-align: right;">

    <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

    <h4 class="red span1">' . getconfig("kota") . '</h4>

    </td>

    </tr>';



    $html .= '

    <tr class="garis-atas garis-bawah">

    <td><b>No Transaksi</b></td>

    <td><b>Tanggal</b></td>

    <td><b>Jenis</b></td>

    <td><b>Point</b></td>

    </tr>

    </thead>

    <tbody>';



    $kondisi = " AND ";

    if ($stts_cus != "ALL") {

      $kondisi .= "a.CsANo='" . $csano . "' AND ";
    }

    $kondisi .= " TRUE ";



    $q = "SELECT * from trpoin a

    left join mscust b on a.CsANo=b.CsANo

    where b.CsLock='N'

    and a.PnTgl between '$tgl1' and '$tgl2'

    $kondisi";



    $data = $this->db->query($q)->result();

    $id = '';
    $tot = 0;

    for ($i = 0; $i < count($data); $i++) {

      $row = $data[$i];

      if ($id != $row->PnANo) {

        $html .= '

        <tr class="garis-atas">

        <td colspan=4 class="text-left"><b>#Penukaran : ' . $row->PnANo . ' ' . $row->CsANo . '-' . $row->CsNm . '</b></td>

        </tr>';

        $id = $row->PnANo;
      }



      $html .= '

      <tr>

      <td>' . $row->PnKet . '</td>

      <td>' . tgl($row->PnTgl) . '</td>

      <td>' . $row->PnJns . '</td>

      <td>' . $row->PnPoin . '</td>

      </tr>';



      $next_id = isset($data[$i + 1]->PnANo) ? $data[$i + 1]->PnANo : "";

      if ($row->PnANo != $next_id) {

        $tot += $row->PnPoin;

        $html .= '

        <tr>

        <td colspan=3></td>

        <td colspan=1 class="garis-atas text-right"><b>Total  : ' . ($row->PnPoin) . '</b></td>

        </tr>';
      }
    }

    $html .= '

    <tr>

    <td colspan=3></td>

    <td colspan=1 class="garis-atas text-right"><b>Total Keseluruhan: ' . ($tot) . '</b></td>

    </tr>';

    $html .= '</tbody>

    </table>';

    $html .= '</tbody></table>';



    $this->render($html);
  }



  function rencana_harga()

  { {

    $html = "";

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $produk = $this->input->get("ckproduk");

    $pdano = $this->input->get("pdano");

    $tgl1 = tgl_convert($this->input->get("tgl1"));

    $tgl2 = tgl_convert($this->input->get("tgl2"));

    $merk = $this->input->get("ckmerk");

    $mrano = $this->input->get("mrano");



    $html = "";

    $html .= '

    <table class="tabel" id="tabel_excel">

    <thead>

    <tr>

    <td colspan=3>

    <h4><b>RENCANA SETTING HARGA</b></h4>

    </td>

    <td colspan=8 style="text-align: right;">

    <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

    <b class="red span1">' . getconfig("kota") . '</b>

    </td>

    </tr>

    <tr>

    <td colspan=2>';

    $html .= '<b class="span1">Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b></br>';

    $html .= '<b class="span1">Merk : ' . $merk . '</b></br>';

    $html .= '<b class="span1">Produk : ' . $produk . '</b></br>';

    $html .= '<td colspan=3>

    <h6 class="span1"><b></b></h6>

    </td>

    </tr>



    <tr class="garis-atas garis-bawah">

    <td><b>Produk</b></td>

    <td><b>Pricelist</b></td>

    <td><b>Harga JK</b></td>

    <td><b>Harga JK Min</b></td>

    <td><b>Harga JD</b></td>

    <td><b>Harga JD Min</b></td>

    <td><b>Harga Beli</b></td>

    </tr>

    </thead>

    <tbody>';



    $kondisi = "WHERE ";

    if ($produk != "ALL") {

      $kondisi .= "d.PdANo='" . $pdano . "' AND ";
    }

    if ($merk != "ALL") {

      $kondisi .= "p.MrANo='" . $mrano . "' AND ";
    }

    $kondisi .= " TRUE";



    $q = "SELECT d.SHANo as no,t.SHKet,t.SHTgl,t.SHTglRnc,p.PdNm,d.* 

    FROM detsethrg d 

    LEFT JOIN trsethrg t ON d.SHANo=t.SHANo

    LEFT JOIN msprod p ON p.PdANo=d.PdANo

    $kondisi

    ORDER by t.SHANo, p.PdNm asc

    ";



    $data = $this->db->query($q)->result();

    $id = '';

    for ($i = 0; $i < count($data); $i++) {

      $row = $data[$i];

      if ($id != $row->no) {

        $html .= '

        <tr class="bg-gray">

        <td colspan=3 class="text-left"><b>#rencana : ' . $row->no . ' ' . $row->SHKet . '</b></td>

        <td colspan=2 class="text-left"><b>Tgl Buat : ' . tgl($row->SHTgl) . '</b></td>

        <td colspan=2 class="text-left"><b>Tgl Renc : ' . tgl($row->SHTglRnc) . '</b></td>

        </tr>';

        $id = $row->no;
      }

      $html .= '

      <tr>

      <td>' . $row->PdANo . ' ' . $row->PdNm . ' </td>

      <td>' . rp($row->DSHPL) . '</td>

      <td>' . rp($row->DSHJKNet) . '</td>

      <td>' . rp($row->DSHJKMinNet) . '</td>

      <td>' . rp($row->DSHJDNet) . '</td>

      <td>' . rp($row->DSHJDMinNet) . '</td>

      <td>' . rp($row->DSHBeliNet) . '</td>

      </tr>';
    }

    $html .= '</tbody>

    </table>';



    $this->render($html);
  }
}



function promo_diskon()

{ {

  $html = "";

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $produk = $this->input->get("ckproduk");

  $pdano = $this->input->get("pdano");

  $merk = $this->input->get("ckmerk");

  $mrano = $this->input->get("mrano");

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=2>

  <h4><b>SETTING PROMO DISKON PRODUK</b></h4>

  </td>

  <td colspan=4 style="text-align: right;">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <b class="red span1">' . getconfig("kota") . '</b>

  </td>



  </tr>

  <tr>

  <td colspan=2>';

  $html .= '<b class="span1">Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b></br>';

  $html .= '<b class="span1">Merk : ' . $merk . '</b></br>';

  $html .= '<b class="span1">Produk : ' . $produk . '</b></br>

  </tr>



  <tr class="garis-atas garis-bawah">

  <td><b>Merk</b></td>

  <td><b>Barcode</b></td>

  <td><b>Produk</b></td>

  <td><b>Satuan</b></td>

  <td><b>Pricelist</b></td>

  <td><b>HJK</b></td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "AND a.DcTgl1 between '" . $tgl1 . "' and '" . $tgl2 . "' and ";



  if ($produk != "ALL") {

    $kondisi .= "b.PdANo='" . $pdano . "' AND ";
  }

  if ($merk != "ALL") {

    $kondisi .= "c.MrANo='" . $mrano . "' AND ";
  }



  $kondisi .= " TRUE";



  $q = "SELECT * FROM trdisc a

  LEFT JOIN detdiscprod b ON b.DcANo=a.DcANo

  LEFT JOIN msprod c ON c.PdANo=b.PdANo

  left join mspdhrg e on e.PdANo=c.PdANo

  left join msmerk d on c.MrANo=d.MrANo

  where a.DcJns='P'

  $kondisi";



  $data = $this->db->query($q)->result();

  $id = '';
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($id != $row->DcANo) {

      $html .= '

      <tr class="bg-gray garis-atas">

      <td colspan=6><b>#DISKON : ' . $row->DcJns . ' ' . $row->DcANo . ' Ket : ' . $row->DcKet . '  -  Dari ' . tgl($row->DcTgl1) . ' Sampai ' . tgl($row->DcTgl2) . '</b></td>

      </tr>

      <tr>

      <td colspan=6><b>Diskon : ' . $row->DcPrs1 . '% +' . $row->DcPrs2 . '% + ' . $row->DcPrs3 . '% + + Rp. ' . $row->DcRp . '</b></td>

      </tr>';

      $id = $row->DcANo;
    }



    $html .= '

    <tr>

    <td>' . $row->MrNm . '</td>

    <td>' . $row->PdANo . '</td>

    <td>' . $row->PdNm . '</td>

    <td>' . $row->PdSat . '</td>

    <td>' . rp($row->PdHrgPL) . '</td>

    <td>' . rp($row->PdHrgJKNet) . '</td>

    </tr>';



    $next_id = isset($data[$i + 1]->DcANo) ? $data[$i + 1]->DcANo : "";

        // if ($row->DcANo!=$next_id) {

        //   $tot += $pen;

        //   $html .='

        //   <tr>

        //   <td colspan=6 class="garis-atas"><b>'.rp($pen).'</b></td>';

        //   $html .='</tr>';

        //   $tot=0;$pen=0;

        // }

  }

  $html .= '

  <tr>

  <td class="garis-atas"><b>Total </b></td>

  <td colspan=6 class="garis-atas"><b>' . rp($tot) . '</b></td>';

  $html .= '</tr>';

  $html .= '</tbody>

  </table>';



  $this->render($html);
}
}
function promo_diskon2()
{ {
  $html = "";
  $tgl1 = tgl_convert($this->input->get("tgl1"));
  $tgl2 = tgl_convert($this->input->get("tgl2"));
  $produk = $this->input->get("ckproduk");
  $pdano = $this->input->get("pdano");
  $merk = $this->input->get("ckmerk");
  $mrano = $this->input->get("mrano");
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "";
  $html .= '
  <table class="tabel" id="tabel_excel">
  <thead>
  <tr>
  <td colspan=2>
  <b class="font16">SETTING PROMO DISKON PRODUK</b></br>
  <b class="span1">Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b></br>
  <b class="span1">Merk : ' . $merk . '</b></br>
  <b class="span1">Produk : ' . $produk . '</b>
  </td>
  <td colspan=4 style="text-align: right;">
  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
  <b class="red span1">' . getconfig("kota") . '</b>
  </td>
  </tr>
  <tr class="garis-atas garis-bawah">
  <td><b>Merk</b></td>
  <td><b>Barcode</b></td>
  <td><b>Produk</b></td>
  <td><b>Satuan</b></td>
  <td><b>Pricelist</b></td>
  <td><b>HJK</b></td>
  </tr>
  </thead>
  <tbody>';

  $kondisi = "AND a.DcTgl1 between '" . $tgl1 . "' and '" . $tgl2 . "' and ";
  if ($produk != "ALL") {
    $kondisi .= "b.PdANo='" . $pdano . "' AND ";
  }
  if ($merk != "ALL") {
    $kondisi .= "c.MrANo='" . $mrano . "' AND ";
  }
  $kondisi .= " TRUE";

  $q = "SELECT * FROM trdisc a
  LEFT JOIN detdiscprod b ON b.DcANo=a.DcANo
  LEFT JOIN msprod c ON c.PdANo=b.PdANo
  left join mspdhrg e on e.PdANo=c.PdANo
  left join msmerk d on c.MrANo=d.MrANo
  where a.DcJns='P'
  $kondisi";

  $data = $this->db->query($q)->result();

  $id = '';
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {
    $row = $data[$i];
    if ($id != $row->DcANo) {
      $html .= '
      <tr class="bg-gray garis-atas">
      <td colspan=6><b>#DISKON : ' . $row->DcJns . ' ' . $row->DcANo . ' Ket : ' . $row->DcKet . '  -  Dari ' . tgl($row->DcTgl1) . ' Sampai ' . tgl($row->DcTgl2) . '</b></td>
      </tr>
      <tr>
      <td colspan=6><b>Diskon : ' . $row->DcPrs1 . '% +' . $row->DcPrs2 . '% + ' . $row->DcPrs3 . '% + + Rp. ' . $row->DcRp . '</b></td>
      </tr>';
      $id = $row->DcANo;
    }

    $html .= '
    <tr>
    <td>' . $row->MrNm . '</td>
    <td>' . $row->PdANo . '</td>
    <td>' . $row->PdNm . '</td>
    <td>' . $row->PdSat . '</td>
    <td>' . rp($row->PdHrgPL) . '</td>
    <td>' . rp($row->PdHrgJKNet) . '</td>
    </tr>';

    $next_id = isset($data[$i + 1]->DcANo) ? $data[$i + 1]->DcANo : "";

        // if ($row->DcANo!=$next_id) {
        //   $tot += $pen;
        //   $html .='
        //   <tr>
        //   <td colspan=6 class="garis-atas"><b>'.rp($pen).'</b></td>';
        //   $html .='</tr>';
        //   $tot=0;$pen=0;
        // }
  }

  $html .= '
  <tr>
  <td class="garis-atas"><b>Total </b></td>
  <td colspan=6 class="garis-atas"><b>' . rp($tot) . '</b></td>';
  $html .= '</tr>';
  $html .= '
  </tbody>
  </table>';

  $this->render($html);
}
}

  // END PROMO DISKON

function promo_merk()

{ {

  $html = "";

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $produk = $this->input->get("ckproduk");

  $pdano = $this->input->get("pdano");

  $merk = $this->input->get("ckmerk");

  $mrano = $this->input->get("mrano");

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=3>

  <h4><b>SETTING PROMO DISKON MERK</b></h4>

  </td>

  <td colspan=8 style="text-align: right;">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <b class="red span1">' . getconfig("kota") . '</b>

  </td>

  </tr>';

  $html .= '<tr>

  <td colspan=2>';

  $html .= '<b>Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b><br>

  <b>Merk : ' . $merk . '</b>

  </td>';

  $html .= '<td colspan=2>



  </td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "AND a.DcTgl1 between '" . $tgl1 . "' and '" . $tgl2 . "' and ";

  if ($merk != "ALL") {

    $kondisi .= "c.MrANo='" . $mrano . "' AND ";
  }

  $kondisi .= " TRUE";



  $q = "SELECT * FROM trdisc a

  LEFT JOIN detdiscmerk b ON b.DcANo=a.DcANo

  LEFT JOIN msmerk c ON c.MrANo=b.MrANo

  where a.DcJns='M'

  $kondisi

  order by b.MrANo";



  $data = $this->db->query($q)->result();

  $id = '';
  $pen = 0;
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($id != $row->MrANo) {

      $html .= '

      <tr class="garis-atas">

      <td colspan=9><b>Merk : ' . $row->MrANo . ' ' . $row->MrNm . ' ' . $row->DcANo . ' ' . $row->DcKet . '</b></td>

      </tr>';

      $id = $row->MrANo;
    }



    $html .= '

    <tr>

    <td>' . $row->MrANo . '</td>

    <td>' . $row->MrNm . '</td>

    <td>' . $row->DcPrs1 . '%</td>

    <td>' . $row->DcPrs2 . '%</td>

    <td>' . $row->DcPrs3 . '%</td>

    <td>Rp. ' . $row->DcRp . '%</td>

    <td>' . rp($tot) . '</td>';

    $html .= '</tr>';
  }

  $html .= '

  <tr>

  <td class="garis-atas"><b>Total </b></td>

  <td colspan=6 class="garis-atas"><b>' . rp($tot) . '</b></td>';

  $html .= '</tr>';

  $html .= '</tbody>

  </table>';



  $this->render($html);
}
}

  // END PROMO promo_merk



function pem_pen_sisastok()

{ {

  $html = "";

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $supplier = $this->input->get("cksupp");

  $spano = $this->input->get('spano');

  $produk = $this->input->get("ckproduk");

  $pdano = $this->input->get("pdano");

  $merek = $this->input->get('ckmerk');

  $mrano = $this->input->get('mrano');

  $ckhpp = $this->input->get('ckhpp');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $kondisi = "WHERE ";

  $subKondisi = " AND ";

  $kondisiStok = "WHERE ";

  $header = '';



  if ($produk != "ALL") {

    $subKondisi .= "c.PdANo='" . $pdano . "' AND ";

    $kondisiStok .= "a.PdANo='" . $pdano . "' AND ";

    $header .= "Produk : " . $produk . '<br />';
  } else {

    $header .= "Produk : All<br />";
  }



  if ($merek != "ALL") {

    $subKondisi .= "c.MrANo='" . $mrano . "' AND ";

    $kondisiStok .= "a.MrANo='" . $mrano . "' AND ";

    $header .= "Merek : " . $merek . '<br />';
  } else {

    $header .= "Merek : All<br />";
  }



  if ($supplier != "ALL") {

    $kondisi .= "a.SpaNo='" . $spano . "' AND ";

    $header .= 'Suplier : ' . $supplier . '<br />';
  } else {

    $header .= 'Suplier : All<br />';
  }



  if ($ckhpp == 'ok') {

    $headerhpp = '<td><b>HPP(Rp)</b></td><td><b>Margin(Rp)</b></td>';
  } else {

    $headerhpp = '';
  }



  $kondisi .= " TRUE";

  $subKondisi .= " TRUE";

  $kondisiStok .= " TRUE";

  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=3>

  <h4><b>PEMBELIAN, PENJUALAN, SISA STOK</b></h4>

  </td>

  <td colspan=8 style="text-align: right;">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <h4 class="red span1">' . getconfig("kota") . '</h4>

  </td>

  </tr>';

  $html .= '<tr>

  <td colspan=2>';

  $html .= '<b class="span1"><b>' . $header . ' Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b></b><br>

  </td>

  </tr>

  <tr class="garis-atas garis-bawah">

  <td></td>

  <td><b>Suplier</b></td>

  <td><b>Pembelian(qty)</b></td>

  <td><b>Pembelian(Rp)</b></td>

  <td><b>Penjualan(qty)</b></td>

  <td><b>Penjualan(Rp)</b></td>

  ' . $headerhpp . '

  <td><b>Stok(qty)</b></td>

  <td><b>Stok(Rp)</b></td>

  </tr>

  </thead>

  <tbody>';



  $q = "SELECT c.MrANo,c.MrNm,a.SpANo,a.SpNm,IFNULL(sum(masuk),0) masuk,IFNULL(sum(HargaSatNetMasuk),0) hagaMasuk,IFNULL(SUM(TotHargaMasuk),0) TotHargaMasuk,IFNULL(SUM(keluar),0) keluar,IFNULL(sum(HargaSatNetKeluar),0) hargaKeluar,IFNULL(sum(TotHargaKeluar),0) TotHargaKeluar,IFNULL(SUM(stok),0) stok,sum(hppStok) hppStok,sum(TotHppStok) TotHppStok, sum(hppJual) hppJual

  from (

    select c.PdANo,c.MrANo,c.SpANo,SUM(b.DBMQty) masuk,y.DPOHrgSatNet as HargaSatNetMasuk,SUM(b.DBMQty)*y.DPOHrgSatNet as TotHargaMasuk,0 keluar,0 HargaSatNetKeluar,0 TotHargaKeluar,0 stok,0 hppStok,0 TotHppStok, 0 hppJual from trbmrefpo a 

    LEFT JOIN detbmrefpo b on a.BMANo=b.BMANo

    INNER JOIN trpo t ON t.POANo=LEFT(a.BMANo,15) 

    INNER JOIN detpo y ON y.poano=t.poano AND y.dposeq=b.dbmseq AND y.pdano=b.pdano

    LEFT JOIN msprod c on c.PdANo=b.PdANo

    where t.POTgl BETWEEN '" . $tgl1 . "' and '" . $tgl2 . "' " . $subKondisi . "

    GROUP by c.PdANo

    UNION ALL

    select c.PdANo,c.MrANo,c.SpANo,0 masuk,0 HargaSatNetMasuk, 0 TotHargaMasuk,SUM(b.DDOQty) keluar,DSOHrgSatNet as HargaSatNetKeluar,SUM(b.DDOQty)*DSOHrgSatNet as TotHargaKeluar,0 stok,0 hppStok,0 TotHppStok, sum(d.DSOHPP*DSOQty) as hppJual from trdo a

    left join detdo b on a.DOANo=b.DOANo

    LEFT JOIN msprod c on c.PdANo=b.PdANo

    LEFT JOIN detso d on left(a.DOANo,15)=d.SOANo and d.PdANo=b.PdANo and d.DSOSeq=b.DDOSeq 

    where a.DOTgl BETWEEN '" . $tgl1 . "' and '" . $tgl2 . "' " . $subKondisi . "

    GROUP BY c.PdANo

    UNION ALL

    SELECT a.PdANo,a.MrANo,a.SpANo,0,0,0,0,0,0,sum(total-booking) stok,hpp hppStok,(sum(total-booking)*hpp) as TotHppStok, 0 hppJual FROM (

    SELECT h.PdHrgBeliNet as hpp,a.PdANo,a.SpANo, a.PdNm, b.MrANo,

    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE PdANo=a.PdANo AND GdANo<>'0000') total,

    (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo) booking

    FROM msprod a

    LEFT JOIN msmerk b ON a.MrANo=b.MrANo 

    INNER JOIN mspdhrg h ON h.PdANo=a.PdANo) a 

    " . $kondisiStok . "

    GROUP BY a.PdANo

    ) b

    INNER JOIN mssupp a on a.spano=b.spano

    left JOIN msmerk c on c.MrANo=b.MrANo 

    " . $kondisi . " 

    GROUP BY a.SpANo

    ORDER BY a.SpNm";



    $data = $this->db->query($q)->result();

    $id = '';
    $sp = '';
    $pen = 0;
    $tot = 0;

    for ($i = 0; $i < count($data); $i++) {

      $row = $data[$i];

      if ($id != $row->MrANo) {

        $html .= '

        <tr class="bg-gray garis-atas">

        <td colspan=8><b>Merk : ' . $row->MrNm . '</b></td>

        </tr>';

        $id = $row->MrANo;
      }

      if ($sp != $row->SpANo) {

        if ($ckhpp == 'ok') {

          $dthpp = '<td>' . rp($row->hppJual) . '</td><td>' . rp($row->TotHargaKeluar - $row->hppJual) . '</td>';
        } else {

          $dthpp = '';
        }

        $html .= '

        <tr>

        <td></td>

        <td><b>' . $row->SpNm . '</b></td>

        <td>' . $row->masuk . '</td>

        <td>' . rp($row->TotHargaMasuk) . '</td>

        <td>' . $row->keluar . '</td>

        <td>' . rp($row->TotHargaKeluar) . '</td>

        ' . $dthpp . '

        <td>' . round($row->stok, 2) . '</td>

        <td>' . rp($row->TotHppStok) . '</td>

        </tr>';

        $sp = $row->SpANo;
      }





      $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

      $pen += $tot;

      if ($row->MrANo != $next_id) {

        $tot += $pen;

        $html .= '

        <tr>

        <td colspan=2><b>Total </b></td>

        <td colspan=6 class="garis-atas"><b>' . rp($pen) . '</b></td>';

        $html .= '</tr>';

        $tot = 0;
        $pen = 0;
      }
    }

    $html .= '

    <tr>

    <td class="garis-atas"><b>Total </b></td>

    <td colspan=7 class="garis-atas"><b>' . rp($tot) . '</b></td>';

    $html .= '</tr>';

    $html .= '</tbody>

    </table>';





    $this->render($html);
  }
}



function data_customer()

{ {

  $html = "";

  $customer = $this->input->get("stts_cus");

  $csano = $this->input->get("csano");



  ini_set('memory_limit', '1024M');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=3>

  <h4><b>DATA CUSTOMER</b></h4>

  </td>

  <td colspan=5 style="text-align: right;">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <h4 class="red span1">' . getconfig("kota") . '</h4>

  </td>

  </tr>

  <tr>

  <th>Kode Cust.</th>

  <th nowrap>Nama Cust.</th>

  <th>Telp</td</th>

  <th>Alamat</th>

  <th>Lock</th>

  <th>Limit</th>

  <th>Point</th></tr>

  </thead>

  <tbody>';



  $kondisi = " AND ";

  if ($customer != "ALL") {

    $kondisi .= "CsANo='" . $csano . "' AND ";
  }

  $kondisi .= " TRUE";



  $q = "SELECT * FROM mscust where CsLock='N' $kondisi";

  $data = $this->db->query($q)->result();

  $id = '';
  $pen = 0;
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    $html .= '

    <tr>

    <td>' . ($row->CsANo) . '</td>

    <td nowrap>' . $row->CsNm . '</td>

    <td>' . $row->CsTelp . '</td>

    <td>' . $row->CsAlmt . '</td>

    <td>' . $row->CsLock . '</td>

    <td>' . $row->CsLimit . '</td>

    <td>' . $row->CsPoinAwal . '</td>';

    $html .= '</tr>';
  }



  $html .= '</tbody>

  </table>';

  $this->render($html);
}
}

function data_customer2()
{ {
  $html = "";
  $customer = $this->input->get("stts_cus");
  $csano = $this->input->get("csano");

  ini_set('memory_limit', '1024M');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "";
  $html .= '
  <table class="tabel" id="tabel_excel">
  <thead>
  <tr>
  <td colspan=3>
  <h4><b>DATA CUSTOMER</b></h4>
  </td>
  <td colspan=5 style="text-align: right;">
  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
  <h4 class="red span1">' . getconfig("kota") . '</h4>
  </td>
  </tr>
  <tr>
  <th>Kode Cust.</th>
  <th nowrap>Nama Cust.</th>
  <th>Telp</td</th>
  <th>Alamat</th>
  <th>Lock</th>
  <th>Limit</th>
  <th>Point</th>
  </tr>
  </thead>
  <tbody>';

  $kondisi = " AND ";
  if ($customer != "ALL") {
    $kondisi .= "CsANo='" . $csano . "' AND ";
  }
  $kondisi .= " TRUE";

  $q = "SELECT * FROM mscust where CsLock='N' $kondisi";
  $data = $this->db->query($q)->result();

  $id = '';
  $pen = 0;
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {
    $row = $data[$i];
    $html .= '
    <tr>
    <td>' . ($row->CsANo) . '</td>
    <td nowrap>' . $row->CsNm . '</td>
    <td>' . $row->CsTelp . '</td>
    <td>' . $row->CsAlmt . '</td>
    <td>' . $row->CsLock . '</td>
    <td>' . $row->CsLimit . '</td>
    <td>' . $row->CsPoinAwal . '</td>';

    $html .= '</tr>';
  }

  $html .=
  '</tbody>
  </table>';

  $this->render($html);
}
}

function point_curtomer_detail()

{ {

  $html = "";

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $customer = $this->input->get("ckproduk");

  $CsANo = $this->input->get("pdano");



  ini_set('memory_limit', '1024M');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=5>

  <b>POINT CUSTOMER</b>

  </td>

  <td colspan=4 style="text-align: right;">

  <b class="red span1 font14">' . getconfig("nmpt") . '</b><br>

  <b class="red span1">' . getconfig("kota") . '</b>

  </td>

  </tr>';

  $html .= '<tr>

  <td colspan=6>';

  $html .= '<b class="span1">Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b><br>

  </td>

  </tr>

  <tr class="garis-bawah garis-atas">

  <td>No. Transaksi</td>

  <td>Tanggal</td>

  <td>Kode Cust.</td>

  <td>Customer</td>

  <td>Tgl. Lahir</td>

  <td>No. Telp</td>

  <td>CP</td>

  <td>Alamat</td>

  <td>Kota</td>

  <td>Agama</td>

  <td>Point</td>

  <td>Trns SO</td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "WHERE a.PnTgl between '" . $tgl1 . "' and '" . $tgl2 . "' and ";

  if ($customer != "ALL") {

    $kondisi .= "a.CsANo='" . $CsANo . "' AND ";
  }

  $kondisi .= " TRUE";



  $q = "SELECT a.PnANo, a.PnTgl, b.CsANo, b.CsNm, b.CsTglLhr, b.CsTelp, b.CsCP, b.CsAlmt, b.CsKota, b.CsAgama, a.PnPoin, COUNT(c.soano) jml_so from trpoin a

  left join mscust b on a.CsANo=b.CsANo

  LEFT JOIN trso c ON c.csano=b.csano $kondisi GROUP BY a.PnANo";

  $data = $this->db->query($q)->result();

  $id = '';
  $pen = 0;
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    $html .= '

    <tr>

    <td>' . ($row->PnANo) . '</td>

    <td>' . tgl($row->PnTgl) . '</td>

    <td>' . $row->CsANo . '</td>

    <td>' . $row->CsNm . '</td>

    <td>' . tgl($row->CsTglLhr) . '</td>

    <td>' . $row->CsTelp . '</td>

    <td>' . $row->CsCP . '</td>

    <td>' . $row->CsAlmt . '</td>

    <td>' . $row->CsKota . '</td>

    <td>' . $row->CsAgama . '</td>

    <td class="right">' . $row->PnPoin . '</td>

    <td class="right">' . $row->jml_so . '</td>';

    $html .= '</tr>';
  }

  $html .= '</tbody>

  </table>';



  $print = '<html><head><title></title><style type="text/css">';

  $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

  $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red !important;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

  $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

  $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

  $print .= 'td{padding:3px;}';

  $print .= '</style></head><body style="padding:0.5cm">';

  $print .= $html;

  $print .= '</body></html>';

  echo $print;
}
}



function point_curtomer_rekap()

{ {

  $html = "";

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $customer = $this->input->get("ckproduk");

  $CsANo = $this->input->get("pdano");



  ini_set('memory_limit', '1024M');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=5>

  <b>POINT CUSTOMER</b>

  </td>

  <td colspan=4 style="text-align: right;">

  <b class="red span1 font14">' . getconfig("nmpt") . '</b><br>

  <b class="red span1">' . getconfig("kota") . '</b>

  </td>

  </tr>';

  $html .= '<tr>

  <td colspan=6>';

  $html .= '<b class="span1">Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b><br>

  </td>

  </tr>

  <tr class="garis-bawah garis-atas">

  <td>No. Transaksi</td>

  <td>Tanggal</td>

  <td>Kode Cust.</td>

  <td>Customer</td>

  <td>Tgl. Lahir</td>

  <td>No. Telp</td>

  <td>CP</td>

  <td>Alamat</td>

  <td>Kota</td>

  <td>Agama</td>

  <td>Point</td>

  <td>Trans SO</td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "WHERE a.PnTgl between '" . $tgl1 . "' and '" . $tgl2 . "' and ";

  if ($customer != "ALL") {

    $kondisi .= "a.CsANo='" . $CsANo . "' AND ";
  }

  $kondisi .= " TRUE";



  $q = "SELECT a.PnANo, a.PnTgl, b.CsANo, b.CsNm, b.CsTglLhr, b.CsTelp, b.CsCP, b.CsAlmt, b.CsKota, b.CsAgama, a.PnPoin, COUNT(c.soano) jml_so from trpoin a

  left join mscust b on a.CsANo=b.CsANo

  LEFT JOIN trso c ON c.csano=b.csano $kondisi GROUP BY a.PnANo";



  $data = $this->db->query($q)->result();

  $id = '';
  $pen = 0;
  $tot = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    $html .= '

    <tr>

    <td>' . ($row->PnANo) . '</td>

    <td>' . tgl($row->PnTgl) . '</td>

    <td>' . $row->CsANo . '</td>

    <td>' . $row->CsNm . '</td>

    <td>' . tgl($row->CsTglLhr) . '</td>

    <td>' . $row->CsTelp . '</td>

    <td>' . $row->CsCP . '</td>

    <td>' . $row->CsAlmt . '</td>

    <td>' . $row->CsKota . '</td>

    <td>' . $row->CsAgama . '</td>

    <td class="right">' . $row->PnPoin . '</td>

    <td class="right">' . $row->jml_so . '</td>';

    $html .= '</tr>';
  }

  $html .= '</tbody>

  </table>';



  $print = '<html><head><title></title><style type="text/css">';

  $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

  $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red !important;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

  $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

  $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

  $print .= 'td{padding:3px;}';

  $print .= '</style></head><body style="padding:0.5cm">';

  $print .= $html;

  $print .= '</body></html>';

  echo $print;
}
}



function selin_bulan_merk()

{

  $html = "";

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $ckmerk = $this->input->get("ckmerk");

  $mrano = $this->input->get("mrano");

  $mrnm = $this->input->get("mrnm");

  $cksupp = $this->input->get("cksupp");

  $spano = $this->input->get("spano");

  $spnm = $this->input->get("spnm");



  ini_set('memory_limit', '1024M');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=4>

  <h3><b>SELL IN SELL OUT PERBULAN-MERK</b></h3>

  </td>

  <td colspan=6 style="text-align: right;">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <h4 class="red span1">' . getconfig("kota") . '</h4>

  </td>

  </tr>';

  $html .= '<tr>

  <td colspan=4>';

  $html .= '<b>Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b><br>';

  $html .= '<b>Merk : ' . ($ckmerk) . ' </b><br>';

  $html .= '<b>Supplier : ' . ($cksupp) . ' </b><br>';

  $html .= '</td><td colspan=6>

  <h6 class="span1"><b></b></h6>

  </td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "WHERE ";

  if (trim($ckmerk) != "ALL") {

    $kondisi .= "a.MrNm = '$mrnm' AND ";
  }

  if (trim($cksupp) != "ALL") {

    $kondisi .= "a.SpNm = '$spnm' AND ";
  }

  $kondisi .= "TRUE";



  $q = "SELECT a.KtgNm, a.MrNm, a.SpNm, SUM(a.sellin) sellin, SUM(sellin_utama) sellin_utama, SUM(sellin_lain) sellin_lain, 

  SUM(sellout) sellout, SUM(sellout_k) sellout_k, SUM(sellout_d) sellout_d, SUM(sellout_c) sellout_c,

  SUM(sellout) - SUM(a.sellin) sellin_vs_sellout

  FROM (

   SELECT g.KtgNm, a.MrNm, c.SpNm, SUM(d.DBLTotNet - d.DBLTotAdj) sellin, 0 sellin_utama, 0 sellin_lain, 

   0 sellout,0 sellout_k, 0 sellout_d, 0 sellout_c

   FROM MsJnsProd f

   INNER JOIN MsKtgProd g ON g.KtgANo=f.KtgANo

   INNER JOIN MsProd b ON b.JnsANo=f.JnsANo

   INNER JOIN MsMerk a ON a.MrANo=b.MrANo

   INNER JOIN MsSupp c ON c.SpANo=b.SpANo

   INNER JOIN DetBL d ON b.PdANo=d.PdANo

   INNER JOIN TrBL e ON e.BLANo=d.BLANo

   WHERE e.BLTgl BETWEEN $tgl1 AND $tgl2

   GROUP BY a.MrNm, c.SpNm, g.KtgNm

   UNION ALL

   SELECT g.KtgNm, a.MrNm, c.SpNm, 0, SUM(d.DBLTotNet - d.DBLTotAdj) sellin_utama, 0, 0, 0, 0,0

   FROM MsJnsProd f

   INNER JOIN MsKtgProd g ON g.KtgANo=f.KtgANo

   INNER JOIN MsProd b ON b.JnsANo=f.JnsANo

   INNER JOIN MsMerk a ON a.MrANo=b.MrANo

   INNER JOIN MsSupp c ON c.SpANo=b.SpANo

   INNER JOIN DetBL d ON b.PdANo=d.PdANo

   INNER JOIN TrBL e ON e.BLANo=d.BLANo

   INNER JOIN TrPO h ON h.POANo=LEFT(e.BLANo,15) AND h.SpANo=c.SpANo

   WHERE e.BLTgl BETWEEN $tgl1 AND $tgl2

   GROUP BY a.MrNm, c.SpNm, g.KtgNm

   UNION ALL

   SELECT g.KtgNm, a.MrNm, c.SpNm, 0, 0, SUM(d.DBLTotNet - d.DBLTotAdj) sellin_lain, 0, 0, 0,0

   FROM MsJnsProd f

   INNER JOIN MsKtgProd g ON g.KtgANo=f.KtgANo

   INNER JOIN MsProd b ON b.JnsANo=f.JnsANo

   INNER JOIN MsMerk a ON a.MrANo=b.MrANo

   INNER JOIN MsSupp c ON c.SpANo=b.SpANo

   INNER JOIN DetBL d ON b.PdANo=d.PdANo

   INNER JOIN TrBL e ON e.BLANo=d.BLANo

   INNER JOIN TrPO h ON h.POANo=LEFT(e.BLANo,15) AND h.SpANo!=c.SpANo

   WHERE e.BLTgl BETWEEN $tgl1 AND $tgl2

   GROUP BY a.MrNm, c.SpNm, g.KtgNm

   UNION ALL

   SELECT a.KtgNm, a.MrNm, a.SpNm, 0, 0, 0, SUM(totso) sellout, 0, 0,0

   FROM (

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(h.DDOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrDO g ON f.SOANo=LEFT(g.DOANo,15)

     INNER JOIN DetDO h ON g.DOANo=h.DOANo AND f.DSOSeq=h.DDOSeq

     WHERE g.DOTglBK BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm

     UNION ALL

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(f.DSOQty*f.DSOHrgSatNet) FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrSO g ON f.SOANo=g.SOANo

     WHERE g.SOPOS='Y' AND g.SOTglFnlz BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm) a

   GROUP BY a.KtgNm, a.MrNm, a.SpNm

   UNION ALL

   SELECT KtgNm, MrNm, SpNm, 0, 0, 0, 0, SUM(totso) sellout_k, 0, 0

   FROM (

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(h.DDOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrDO g ON f.SOANo=LEFT(g.DOANo,15)

     INNER JOIN DetDO h ON g.DOANo=h.DOANo AND f.DSOSeq=h.DDOSeq

     INNER JOIN TrSO i ON i.SOANo=f.SOANo AND i.SOTipe='K'

     WHERE g.DOTglBK BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm

     UNION ALL

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(f.DSOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrSO g ON f.SOANo=g.SOANo AND g.SOTipe='K'

     WHERE g.SOPOS='Y' AND g.SOTglFnlz BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm) a

   GROUP BY a.KtgNm, a.MrNm, a.SpNm

   UNION ALL

   SELECT KtgNm, MrNm, SpNm, 0, 0, 0, 0, 0, SUM(totso) sellout_d , 0

   FROM (

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(h.DDOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrDO g ON f.SOANo=LEFT(g.DOANo,15)

     INNER JOIN DetDO h ON g.DOANo=h.DOANo AND f.DSOSeq=h.DDOSeq

     INNER JOIN TrSO i ON i.SOANo=f.SOANo AND i.SOTipe='D'

     WHERE g.DOTglBK BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm

     UNION ALL

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(f.DSOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrSO g ON f.SOANo=g.SOANo AND g.SOTipe='D'

     WHERE g.SOPOS='Y' AND g.SOTglFnlz BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm) a

   GROUP BY a.KtgNm, a.MrNm, a.SpNm

   UNION ALL

   SELECT KtgNm, MrNm, SpNm, 0, 0, 0, 0, 0, 0, SUM(totso) sellout_c 

   FROM (

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(h.DDOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrDO g ON f.SOANo=LEFT(g.DOANo,15)

     INNER JOIN DetDO h ON g.DOANo=h.DOANo AND f.DSOSeq=h.DDOSeq

     INNER JOIN TrSO i ON i.SOANo=f.SOANo AND i.SOTipe='C'

     WHERE g.DOTglBK BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm

     UNION ALL

     SELECT b.KtgNm, d.MrNm, e.SpNm, SUM(f.DSOQty*f.DSOHrgSatNet) totso FROM MsJnsProd a

     INNER JOIN MsKtgProd b ON a.KtgANo=b.KtgANo

     INNER JOIN MsProd c ON c.JnsANo=a.JnsANo

     INNER JOIN MsMerk d ON d.MrANo=c.MrANo

     INNER JOIN MsSupp e ON e.SpANo=c.SpANo

     INNER JOIN DetSO f ON f.PdANo=c.PdANo

     INNER JOIN TrSO g ON f.SOANo=g.SOANo AND g.SOTipe='C'

     WHERE g.SOPOS='Y' AND g.SOTglFnlz BETWEEN $tgl1 AND $tgl2

     GROUP BY b.KtgNm, d.MrNm, e.SpNm) a

   GROUP BY a.KtgNm, a.MrNm, a.SpNm

   ) a

$kondisi

GROUP BY a.KtgNm, a.MrNm, a.SpNm

ORDER BY a.KtgNm ASC, a.MrNm ASC, a.SpNm ASC";



$data = $this->db->query($q)->result();

$tmp_ktg = '';

$html .= '

<tr class="garis-atas garis-bawah">

<th nowrap>MERK</th>

<th nowrap>SUPPLIER</th>

<th >SELLIN</th>

<th >SELLIN SUP. UTAMA</th>

<th >SELLIN SUP. LAIN</th>

<th >SELLOUT</th>

<th >SELLOUT KONSUMEN</th>

<th >SELLOUT CABANG</th>

<th >SELLOUT DISTRIBUSI</th>

<th >SELLIN VS SELLOUT</th>';

$html .= '</tr>';

for ($i = 0; $i < count($data); $i++) {

  $row = $data[$i];

  if ($tmp_ktg != $row->KtgNm) {

    $html .= '<tr><td colspan=10 style="background:#ddd; border-top:1px solid #000; border-bottom:1px solid #000;"><strong>KATEGORI : ' . $row->KtgNm . '</strong></td></tr>';

    $tmp_ktg = $row->KtgNm;
  }

  $html .= '

  <tr>

  <td nowrap>' . $row->MrNm . '</td>

  <td nowrap>' . $row->SpNm . '</td>

  <td class="right">' . rp($row->sellin) . '</td>

  <td class="right">' . rp($row->sellin_utama) . '</td>

  <td class="right">' . rp($row->sellin_lain) . '</td>

  <td class="right">' . rp($row->sellout) . '</td>

  <td class="right">' . rp($row->sellout_k) . '</td>

  <td class="right">' . rp($row->sellout_c) . '</td>

  <td class="right">' . rp($row->sellout_d) . '</td>

  <td class="right">' . rp($row->sellin_vs_sellout) . '</td>';

  $html .= '</tr>';
}

$html .= '</tbody>

</table>';



$this->render($html);
}



  // pembelian

function detail_bl($page = null)
{
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
  $tglblbm1 = tgl_convert($this->input->get("tglblbm1"));
  $tglblbm2 = tgl_convert($this->input->get("tglblbm2"));
  $cek_suplier = $this->input->get("stts_suplier");
  $suplier = $this->input->get("suplier");
  $refbm = $this->input->get("refbm");
  $refso = $this->input->get("refso");
  $blkonsi = $this->input->get("blkonsi");
  $retb = $this->input->get("retb");
  $tgl_refso1 = tgl_convert($this->input->get("tgl_refso1"));
  $tgl_refso2 = tgl_convert($this->input->get("tgl_refso2"));
  $tgl_blkon1 = tgl_convert($this->input->get("tgl_blkon1"));
  $tgl_blkon2 = tgl_convert($this->input->get("tgl_blkon2"));
  $tgl_retb1 = tgl_convert($this->input->get("tgl_retb1"));
  $tgl_retb2 = tgl_convert($this->input->get("tgl_retb2"));
  $stts_kb = $this->input->get("stts_kb");

  $html = '
  <table class="tabel" id="tabel_excel">
  <thead>
  <tr>
  <td colspan=7>
  ' . $this->header('PURCHASE ORDER TERHADAP KONTRABON', '
    Tanggal BL ref BM : ' . $refbm . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </br>
    Tanggal BL ref SO : ' . $refso . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </br>
    Tanggal BL . : ' . $blkonsi . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </br>
    Tanggal Retur Beli : ' . $retb . ', ' . tgl($tgl_retb1) . ' s.d ' . tgl($tgl_retb2) . ' </br>
    Supplier : ' . $cek_suplier . '</br>
    Kontrabon : ' . $stts_kb . '</br>') . '
  </td>
  </tr>

  <tr class="garis-atas garis-bawah">
  <td class="red"><b>Faktur</b></td>
  <td><b>Barcode</b></td>
  <td><b>Nama Produk</b></td>
  <td style="text-align: right;"><b>QTY</b></td>
  <td style="text-align: right;"><b>DPP</b></td>
  <td style="text-align: right;"><b>PPN</b></td>
  <td style="text-align: right;"><b>Total</b></td>
  </tr>
  </thead>
  <tbody>';

  $kondisi = " AND ";
  if ($cek_suplier != "ALL") {
    $kondisi .= "a.SpANo='$suplier' AND ";
  }
  if ($stts_kb == "BELUM") {
    $kondisi .= "KBANo is NULL and ";
  } elseif ($stts_kb == "SUDAH") {
    $kondisi .= "KBANo is not NULL and ";
  }

  $bm = "";
  $po = "";
  $blk = "";
  $rb = "";

  if ($refbm == "YA") {
    $bm = "BM";
  }

  if ($refso == "YA") {
    $po = "PO";
  }

  if ($blkonsi == "YA") {
    $blk = "KO";
  }

  if ($retb == "YA") {
    $rb = "RB";
  }

  $kondisi .= " true ";

  if ($refbm != "ALL") {
    $tgl_bm = "and a.BLTgl BETWEEN '$tglblbm1' and '$tglblbm2'";
  } else {
    $tgl_bm = "";
  }

  if ($refso != "ALL") {
    $tgl_so = "and a.BLTgl BETWEEN '$tgl_refso1' and '$tgl_refso2'";
  } else {
    $tgl_so = "";
  }

  if ($blkonsi != "ALL") {
    $tgl_kons = "where a.BiTgl BETWEEN '$tgl_blkon1' and '$tgl_blkon2'";
  } else {
    $tgl_kons = "";
  }

  if ($retb != "ALL") {
    $tgl_retb = "where a.BKTgl BETWEEN '$tgl_retb1' and '$tgl_retb2'";
  } else {
    $tgl_retb = "";
  }

  $q = "SELECT a.BLInvoice,a.DBLFaktur,a.SpANo,a.SpNm,
  IFNULL(b.KBANo,'BELUM KB')kb,a.BLANo,a.jns,a.BLTgl,a.BLKet,a.total bl, PdANo,PdNm, qty 
  from ( SELECT a.BLInvoice,b.DBLFaktur,d.SpANo,d.SpNm,a.BLANo,'BM' jns,a.BLTgl,a.BLKet,b.DBLTotNet total,g.PdANo,g.PdNm,b.DBLQty qty
    from trbl a
    INNER join detbl b on a.BLANo=b.BLANo
    left join msprod g on g.PdANo=b.PdANo
    INNER join mssupp d on a.SpANo=d.SpANo
    where a.BLJnsRef='B'
    $tgl_bm
    UNION all
    SELECT a.BLInvoice,b.DBLFaktur,d.SpANo,d.SpNm,a.BLANo,'PO',a.BLTgl,a.BLKet,b.DBLTotNet total,g.PdANo,g.PdNm,b.DBLQty qty
    from trbl a
    INNER join detbl b on a.BLANo=b.BLANo 
    left join msprod g on g.PdANo=b.PdANo
    INNER join trporefso e on e.PSANo=a.BLANo
    INNER join mssupp d on e.SpANo=d.SpANo
    where a.BLJnsRef='P'
    $tgl_so
    UNION ALL
    SELECT '' BLInvoice,'' faktur,d.SpANo,d.SpNm,a.BKANo,'RB',a.BKTgl,a.BKKet,(e.DRBHrgSatNet*e.DRBQtyBK)*-1 total , g.PdANo,g.PdNm,e.DRBQtyBK qty
    from trbkrefrb a
    INNER join trretb c on c.RBANo=left(a.BKANo,15)
    INNER join detretb e on c.RBANo=e.RBANo
    left join msprod g on g.PdANo=e.PdANo
    INNER JOIN mssupp d on d.SpANo=c.SpANo
    $tgl_retb
    union ALL
    SELECT a.BiInvoice BLInvoice,b.DBiFaktur faktur,d.SpANo,d.SpNm,a.BiANo,'KO',a.BiTgl,a.BiKet,b.DBiTotNet total, g.PdANo,g.PdNm,b.DBiQty qty
    FROM trblkonsy a
    INNER JOIN detblkonsy b ON a.BiANo=b.BiANo
    left join msprod g on g.PdANo=b.PdANo
    INNER JOIN mssupp d ON d.SpANo=a.SpANo
    $tgl_kons
    ) a 
  left JOIN (select DKBRefNo,KBANo from detkb) b on a.BLANo=b.DKBRefNo
  where (jns='" . $bm . "' OR jns='" . $rb . "' OR jns='" . $blk . "' OR jns='" . $po . "')
    $kondisi
    ORDER BY a.SpANo ASC,BLANo Asc";

    $data = $this->db->query($q)->result();

    $id = '';
    $kb = '';
    $totbl = 0;
    $totkb = 0;
    $totbyr = 0;
    $totdpp = 0;
    $totppn = 0;
    $totqty = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      if ($id != $row->SpANo) {
        $html .= '

        <tr>
        <td colspan=7 class="text-left garis-atas"><b style="font-weight: 800;">SUPPLIER : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>
        </tr>';
        $id = $row->SpANo;
      }
      if ($kb != $row->BLANo) {
        $html .= '
        <tr class="bg-gray">
        <td nowrap class="text-left"><b>' . $row->kb . '</b></td>
        <td class="text-left"><b>' . $row->jns . '</b></td>
        <td nowrap class="text-left"><b>' . $row->BLANo . '</b></td>
        <td class="text-left" colspan=3><b>INV : ' . $row->BLInvoice . '</b></td>
        <td class="text-right"><b>' . tgl($row->BLTgl) . '</b></td>
        </tr>';
        $kb = $row->BLANo;
      }
      $setPpn = getconfig("ppn");
      $html .= '
      <tr>
      <td nowrap class="text-left"><b>' . $row->DBLFaktur . '</b></td>
      <td nowrap>' . $row->PdANo . '</td>
      <td>' . $row->PdNm . '</td>
      <td style="text-align: right;">' . $row->qty . '</td>
      <td style="text-align: right;">' . rp($row->bl / $setPpn) . '</td>
      <td style="text-align: right;">' . rp($row->bl - ($row->bl / $setPpn)) . '</td>
      <td style="text-align: right;">' . rp($row->bl) . '</td>
      </tr>';
      $next_id = isset($data[$i + 1]->BLANo) ? $data[$i + 1]->BLANo : "";
      $totqty += $row->qty;
      $totbl += $row->bl;
      $totdpp += $row->bl / $setPpn;
      $totppn += $row->bl - ($row->bl / $setPpn);
      if ($row->BLANo != $next_id) {

        $html .= '
        <tr>
        <td colspan=3 class="text-right"><b>TOTAL :</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totqty) . '</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totdpp) . '</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totppn) . '</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totbl) . '</b></td>
        </tr>';

        $html .= '

        <tr>
        <td colspan=7 class="text-right font10">&nbsp;</td>
        </tr>';

        $totbl = 0;
        $totdpp = 0;
        $totppn = 0;
        $totqty = 0;
      }
    }

    $html .= '</tbody>

    </table>';

    $this->render($html);
  }

  function detail_bl2($page = null)
  {
    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
    $tglblbm1 = tgl_convert($this->input->get("tglblbm1"));
    $tglblbm2 = tgl_convert($this->input->get("tglblbm2"));
    $cek_suplier = $this->input->get("stts_suplier");
    $suplier = $this->input->get("suplier");
    $refbm = $this->input->get("refbm");
    $refso = $this->input->get("refso");
    $blkonsi = $this->input->get("blkonsi");
    $retb = $this->input->get("retb");
    $tgl_refso1 = tgl_convert($this->input->get("tgl_refso1"));
    $tgl_refso2 = tgl_convert($this->input->get("tgl_refso2"));
    $tgl_blkon1 = tgl_convert($this->input->get("tgl_blkon1"));
    $tgl_blkon2 = tgl_convert($this->input->get("tgl_blkon2"));
    $tgl_retb1 = tgl_convert($this->input->get("tgl_retb1"));
    $tgl_retb2 = tgl_convert($this->input->get("tgl_retb2"));
    $stts_kb = $this->input->get("stts_kb");

    $tgl1 = tgl_convert($this->input->get("tgl1"));
    $tgl2 = tgl_convert($this->input->get("tgl2"));

    $html = '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan=7>
    ' . $this->header('PURCHASE ORDER TERHADAP KONTRABON', '
      Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </br> ') . '
    </td>
    </tr>
    <tr class="garis-atas garis-bawah">
    <td class="red"><b>Faktur</b></td>
    <td><b>Barcode</b></td>
    <td><b>Nama Produk</b></td>
    <td style="text-align: right;"><b>QTY</b></td>
    <td style="text-align: right;"><b>DPP</b></td>
    <td style="text-align: right;"><b>PPN</b></td>
    <td style="text-align: right;"><b>Total</b></td>
    </tr>
    </thead>
    <tbody>';

    $q = "SELECT a.BLInvoice,a.DBLFaktur,a.SpANo,a.SpNm,
    IFNULL(b.KBANo,'BELUM KB')kb,a.BLANo,a.jns,a.BLTgl,a.BLKet,a.total bl, PdANo,PdNm, qty 
    from ( SELECT a.BLInvoice,b.DBLFaktur,d.SpANo,d.SpNm,a.BLANo,'BM' jns,a.BLTgl,a.BLKet,b.DBLTotNet total,g.PdANo,g.PdNm,b.DBLQty qty
      from trbl a
      INNER join detbl b on a.BLANo=b.BLANo
      left join msprod g on g.PdANo=b.PdANo
      INNER join mssupp d on a.SpANo=d.SpANo
      where a.BLJnsRef='B'
      UNION all
      SELECT a.BLInvoice,b.DBLFaktur,d.SpANo,d.SpNm,a.BLANo,'PO',a.BLTgl,a.BLKet,b.DBLTotNet total,g.PdANo,g.PdNm,b.DBLQty qty
      from trbl a
      INNER join detbl b on a.BLANo=b.BLANo 
      left join msprod g on g.PdANo=b.PdANo
      INNER join trporefso e on e.PSANo=a.BLANo
      INNER join mssupp d on e.SpANo=d.SpANo
      where a.BLJnsRef='P'
      UNION ALL
      SELECT '' BLInvoice,'' faktur,d.SpANo,d.SpNm,a.BKANo,'RB',a.BKTgl,a.BKKet,(e.DRBHrgSatNet*e.DRBQtyBK)*-1 total , g.PdANo,g.PdNm,e.DRBQtyBK qty
      from trbkrefrb a
      INNER join trretb c on c.RBANo=left(a.BKANo,15)
      INNER join detretb e on c.RBANo=e.RBANo
      left join msprod g on g.PdANo=e.PdANo
      INNER JOIN mssupp d on d.SpANo=c.SpANo
      union ALL
      SELECT a.BiInvoice BLInvoice,b.DBiFaktur faktur,d.SpANo,d.SpNm,a.BiANo,'KO',a.BiTgl,a.BiKet,b.DBiTotNet total, g.PdANo,g.PdNm,b.DBiQty qty
      FROM trblkonsy a
      INNER JOIN detblkonsy b ON a.BiANo=b.BiANo
      left join msprod g on g.PdANo=b.PdANo
      INNER JOIN mssupp d ON d.SpANo=a.SpANo
      ) a 
    left JOIN (select DKBRefNo,KBANo from detkb) b on a.BLANo=b.DKBRefNo
    ORDER BY a.SpANo ASC,BLANo Asc";

    $data = $this->db->query($q)->result();

    $id = '';
    $kb = '';
    $totbl = 0;
    $totkb = 0;
    $totbyr = 0;
    $totdpp = 0;
    $totppn = 0;
    $totqty = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      if ($id != $row->SpANo) {
        $html .= '
        <tr>
        <td colspan=7 class="text-left garis-atas"><b style="font-weight: 800;">
        SUPPLIER : ' . $row->SpANo . ' ' . $row->SpNm . '</b>
        </td>
        </tr>';
        $id = $row->SpANo;
      }
      if ($kb != $row->BLANo) {
        $html .= '
        <tr class="bg-gray">
        <td nowrap class="text-left"><b>' . $row->kb . '</b></td>
        <td class="text-left"><b>' . $row->jns . '</b></td>
        <td nowrap class="text-left"><b>' . $row->BLANo . '</b></td>
        <td class="text-left" colspan=3><b>INV : ' . $row->BLInvoice . '</b></td>
        <td class="text-right"><b>' . tgl($row->BLTgl) . '</b></td>
        </tr>';
        $kb = $row->BLANo;
      }
      $setPpn = getconfig("ppn");
      $html .= '
      <tr>
      <td nowrap class="text-left"><b>' . $row->DBLFaktur . '</b></td>
      <td nowrap>' . $row->PdANo . '</td>
      <td>' . $row->PdNm . '</td>
      <td style="text-align: right;">' . $row->qty . '</td>
      <td style="text-align: right;">' . rp($row->bl / $setPpn) . '</td>
      <td style="text-align: right;">' . rp($row->bl - ($row->bl / $setPpn)) . '</td>
      <td style="text-align: right;">' . rp($row->bl) . '</td>
      </tr>';
      $next_id = isset($data[$i + 1]->BLANo) ? $data[$i + 1]->BLANo : "";
      $totqty += $row->qty;
      $totbl += $row->bl;
      $totdpp += $row->bl / $setPpn;
      $totppn += $row->bl - ($row->bl / $setPpn);
      if ($row->BLANo != $next_id) {
        $html .= '
        <tr>
        <td colspan=3 class="text-right"><b>TOTAL :</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totqty) . '</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totdpp) . '</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totppn) . '</b></td>
        <td nowrap style="text-align:right;" class="garis-atas"><b>' . rp($totbl) . '</b></td>
        </tr>';

        $html .= '
        <tr>
        <td colspan=7 class="text-right font10">&nbsp;</td>
        </tr>';

        $totbl = 0;
        $totdpp = 0;
        $totppn = 0;
        $totqty = 0;
      }
    }

    $html .=
    '</tbody>
    </table>';

    $this->render($html);
  }



  function rekap_bl_ref_kb($page = null)

  {

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $tglblbm1 = tgl_convert($this->input->get("tglblbm1"));

    $tglblbm2 = tgl_convert($this->input->get("tglblbm2"));

    $cek_suplier = $this->input->get("stts_suplier");

    $suplier = $this->input->get("suplier");

    $refbm = $this->input->get("refbm");

    $refso = $this->input->get("refso");

    $blkonsi = $this->input->get("blkonsi");

    $retb = $this->input->get("retb");

    $tgl_refso1 = tgl_convert($this->input->get("tgl_refso1"));

    $tgl_refso2 = tgl_convert($this->input->get("tgl_refso2"));

    $tgl_blkon1 = tgl_convert($this->input->get("tgl_blkon1"));

    $tgl_blkon2 = tgl_convert($this->input->get("tgl_blkon2"));

    $tgl_retb1 = tgl_convert($this->input->get("tgl_retb1"));

    $tgl_retb2 = tgl_convert($this->input->get("tgl_retb2"));

    $tglkb1 = tgl_convert($this->input->get("tglkb1"));

    $tglkb2 = tgl_convert($this->input->get("tglkb2"));

    $stts_kb = $this->input->get("stts_kb");

    $cektglkb = $this->input->get("cektglkb");



    $html = '

    <table class="tabel" id="tabel_excel">

    <thead>

    <tr>

    <td colspan=6>

    ' . $this->header('REKAP PURCHASE ORDER TERHADAP KONTRABON', 'Tanggal BL ref BM : ' . $refbm . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </br>

      Tanggal BL ref SO : ' . $refso . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </br>

      Tanggal BL . : ' . $blkonsi . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </br>

      Tanggal Retur Beli : ' . $retb . ', ' . tgl($tgl_retb1) . ' s.d ' . tgl($tgl_retb2) . ' </br>

      Supplier : ' . $cek_suplier . '</br>

      Kontrabon : ' . $stts_kb . '

      Per Tanggal : ' . ($cektglkb == "Y" ? (tgl($tglkb1) . ' s.d ' . tgl($tglkb2)) : "ALL") . ' ') . '

    </td>

    </tr>



    <tr class="garis-atas garis-bawah">

    <td class="red"><b>Kontrabon</b></td>

    <td><b>Jenis</b></td>

    <td><b>No Transaksi</b></td>

    <td><b>Tanggal</b></td>

    <td><b>Keterangan</b></td>

    <td style="text-align: right;"><b>Total</b></td>

    </tr>

    </thead>

    <tbody>';

    $kondisi = " AND ";

    if ($cek_suplier != "ALL") {

      $kondisi .= "a.SpANo='$suplier' AND ";
    }

    if ($stts_kb == "BELUM") {

      $kondisi .= "c.KBANo is NULL and ";
    } elseif ($stts_kb == "SUDAH") {

      $kondisi .= "c.KBANo is not NULL and ";
    }



    $kondisi_kb = "";

    if ($cektglkb == "Y") {

      $kondisi_kb = " AND c.kbtgl BETWEEN '$tglkb1' and '$tglkb2' ";
    }



    $bm = "";

    $po = "";

    $blk = "";

    $rb = "";

    if ($refbm == "YA") {

      $bm = "BM";
    }

    if ($refso == "YA") {

      $po = "PO";
    }

    if ($blkonsi == "YA") {

      $blk = "KO";
    }

    if ($retb == "YA") {

      $rb = "RB";
    }

    $kondisi .= " true ";





    if ($refbm != "ALL") {

      $tgl_bm = "and a.BLTgl BETWEEN '$tglblbm1' and '$tglblbm2'";
    } else {

      $tgl_bm = "";
    }

    if ($refso != "ALL") {

      $tgl_so = "and a.BLTgl BETWEEN '$tgl_refso1' and '$tgl_refso2'";
    } else {

      $tgl_so = "";
    }

    if ($blkonsi != "ALL") {

      $tgl_kons = "where a.BiTgl BETWEEN '$tgl_blkon1' and '$tgl_blkon2'";
    } else {

      $tgl_kons = "";
    }

    if ($retb != "ALL") {

      $tgl_retb = "where a.BKTgl BETWEEN '$tgl_retb1' and '$tgl_retb2'";
    } else {

      $tgl_retb = "";
    }



    $q = "SELECT a.SpANo,a.SpNm,IFNULL(b.KBANo,'BELUM KB')kb,a.BLANo,a.jns,a.BLTgl,a.BLKet,sum(a.total) bl,

    PdANo,PdNm,qty from (

      SELECT  d.SpANo,d.SpNm,a.BLANo,'BM' jns,a.BLTgl,a.BLKet,b.DBLTotNet total,g.PdANo,g.PdNm,b.DBLQty qty

      from trbl a

      INNER join detbl b on a.BLANo=b.BLANo

      left join msprod g on g.PdANo=b.PdANo

      INNER join mssupp d on a.SpANo=d.SpANo

      where a.BLJnsRef='B'

      $tgl_bm

      UNION all

      SELECT  d.SpANo,d.SpNm,a.BLANo,'PO',a.BLTgl,a.BLKet,b.DBLTotNet total,g.PdANo,g.PdNm,b.DBLQty qty

      from trbl a

      INNER join detbl b on a.BLANo=b.BLANo

      left join msprod g on g.PdANo=b.PdANo

      INNER join trporefso e on e.PSANo=a.BLANo

      INNER join mssupp d on e.SpANo=d.SpANo

      where a.BLJnsRef='P'

      $tgl_so

      UNION ALL

      SELECT d.SpANo,d.SpNm,a.BKANo,'RB',a.BKTgl,a.BKKet,(e.DRBHrgSatNet*e.DRBQtyBK)*-1 total ,

      g.PdANo,g.PdNm,e.DRBQtyBK qty

      from trbkrefrb a 

      INNER join trretb c on c.RBANo=left(a.BKANo,15)

      INNER join detretb e on c.RBANo=e.RBANo

      left join msprod g on g.PdANo=e.PdANo

      INNER JOIN mssupp d on d.SpANo=c.SpANo

      $tgl_retb

      union ALL

      SELECT d.SpANo,d.SpNm,a.BiANo,'KO',a.BiTgl,a.BiKet,b.DBiTotNet total, g.PdANo,g.PdNm,b.DBiQty qty

      FROM trblkonsy a

      INNER JOIN detblkonsy b ON a.BiANo=b.BiANo

      left join msprod g on g.PdANo=b.PdANo

      INNER JOIN mssupp d ON d.SpANo=a.SpANo

      $tgl_kons

      ) a 

    left JOIN (select DKBRefNo,KBANo from detkb) b on a.BLANo=b.DKBRefNo

    LEFT JOIN trkb c ON b.kbano=c.kbano $kondisi_kb

    where (jns='" . $bm . "' OR jns='" . $rb . "' OR jns='" . $blk . "' OR jns='" . $po . "')

      $kondisi

      group by BLANo

      ORDER BY a.SpANo ASC,BLANo Asc";



      $data = $this->db->query($q)->result();

      $id = '';
      $kb = '';
      $totbl = 0;
      $tot_all = 0;

      for ($i = 0; $i < count($data); $i++) {

        $row = $data[$i];

        if ($id != $row->SpANo) {

          $html .= '

          <tr>

          <td colspan=6 class="text-left garis-atas bg-gray"><b>Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>

          </tr>';



          $id = $row->SpANo;
        }

        if ($kb != $row->BLANo) {

          $html .= '

          <tr>

          <td nowrap class="text-left red">' . $row->kb . '</td>

          <td nowrap class="center">' . $row->jns . '</td>

          <td nowrap class="text-left">' . $row->BLANo . '</td>

          <td nowrap class="text-left">' . tgl($row->BLTgl) . '</td>

          <td class="text-left">' . ($row->BLKet) . '</td>

          <td nowrap class="text-right">' . rp($row->bl) . '</td>

          </tr>';

          $kb = $row->BLANo;
        }



        $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";

        $totbl += $row->bl;

        $tot_all += $row->bl;

        if ($row->SpANo != $next_id) {

          $html .= '

          <tr>

          <td colspan=6 nowrap class="garis-atas text-right bg-gray"><b>TOTAL UNTUK ' . $row->SpNm . ' :  ' . rp($totbl) . '</b></td>

          </tr>';

          $html .= '

          <tr>

          <td colspan=6 nowrap>&nbsp;</td>

          </tr>';



          $totbl = 0;
        }
      }



      $html .= '

      <tr>

      <td colspan=6 nowrap class="garis-atas text-right bg-gray font14"><b>TOTAL KESELURUHAN :  ' . rp($tot_all) . '</b></td>

      </tr>

      ';



      $html .= '</tbody>

      </table>';

      $this->render($html);
    }



    function rekap_po($page = null)
    {

      $user        = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

      $bm_tgl1     = tgl_convert($this->input->get("bm_tgl1"));

      $bm_tgl2     = tgl_convert($this->input->get("bm_tgl2"));

      $cek_suplier = $this->input->get("stts_suplier");

      $suplier     = $this->input->get("suplier");

      $tipe_po     = $this->input->get("tipe_supplier");





      $html = '

      <table class="tabel" id="tabel_excel">

      <thead>

      <tr>

      <td colspan=9>

      ' . $this->header(
        'REKAP PURCHASE ORDER',
        'Tanggal : ' . tgl($bm_tgl1) . ' s.d ' . tgl($bm_tgl2) . '</br>

        Supplier : ' . $cek_suplier . '</br>'

        ) . '

      </td>

      </tr>';



      $kondisi = "";

      $kondisi .= $cek_suplier == 'ALL' ? "" : " AND p.SpANo='$suplier'";

      switch ($tipe_po) {

        case 'N':

        $html .= $this->generate_rekap_po('N', $bm_tgl1, $bm_tgl2, $kondisi);

        break;

        case 'Y':

        $html .= $this->generate_rekap_po('Y', $bm_tgl1, $bm_tgl2, $kondisi);

        break;



        default:

        $html .= $this->generate_rekap_po('N', $bm_tgl1, $bm_tgl2, $kondisi);

        $html .= $this->generate_rekap_po('Y', $bm_tgl1, $bm_tgl2, $kondisi);

        break;
      }



      $html .= '</tbody>

      </table>';



      $this->render($html);
    }



    function generate_rekap_po($konsi, $tglblbm1, $tglblbm2, $kondisi)
    {

      $po = $konsi == 'N' ? 'PUTUS' : '.';

      $r = '<tr><td>&nbsp;</td></tr>

      <tr><td colspan=10 style="text-align: center;"><b>REKAP PO ' . $po . '</b></td></tr>

      <tr class="garis-atas garis-bawah">

      <td><b>No</b></td>

      <td><b>Tanggal PO</b></td>

      <td><b>No PO</b></td>

      <td><b>Supplier</b></td>

      <td><b>Merk</b></td>

      <td><b>Nominal PO</b></td>

      <td><b>Status</b></td>

      <td style="min-width: 90px;"><b>Hasil</b></td>

      <td><b>Keterangan</b></td>

      </tr>

      </thead>

      <tbody>';



      $q = "SELECT p.POTgl, p.POANo, s.`SpNm`, m.`MrNm`, p.`POStat`,

      (SELECT SUM(DPOHrgSatNet*DPOQty) FROM detpo dp WHERE dp.POANo=p.`POANo`) total

      FROM trpo p

      LEFT JOIN mssupp s ON s.`SpANo`=p.`SpANo`

      LEFT JOIN detpo d ON d.`POANo`=p.`POANo`

      LEFT JOIN msprod r ON r.`PdANo`=d.`PdANo`

      LEFT JOIN msmerk m ON m.`MrANo`=r.`MrANo`

      WHERE (p.`POTgl` BETWEEN '" . $tglblbm1 . "' AND '" . $tglblbm2 . "')

        AND p.`POKonsy`='$konsi' $kondisi

        GROUP BY p.`POANo` ORDER BY p.`POTgl` ASC, p.`POANo` ASC";

    // var_dump($q);die;

        $data = $this->db->query($q)->result();



        $n = 1;

        foreach ($data as $k => $v) {

          $r .= "<tr>

          <td>" . $n++ . "</td>

          <td>" . tgl($v->POTgl) . "</td>

          <td>$v->POANo</td>

          <td>$v->SpNm</td>

          <td>$v->MrNm</td>

          <td class='text-right'>" . rupiah($v->total) . "</td>

          <td>$v->POStat</td>

          <td></td>

          <td></td>

          </tr>

          ";
        }

        return $r;
      }



      function hutang_supplier($page = null)

      {

        $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

        $tglblbm1 = tgl_convert($this->input->get("tglblbm1"));

        $tglblbm2 = tgl_convert($this->input->get("tglblbm2"));

        $cek_suplier = $this->input->get("stts_suplier");

        $suplier = $this->input->get("suplier");

        $refbm = $this->input->get("refbm");

        $refso = $this->input->get("refso");

        $blkonsi = $this->input->get("blkonsi");

        $retb = $this->input->get("retb");

        $tgl_refso1 = tgl_convert($this->input->get("tgl_refso1"));

        $tgl_refso2 = tgl_convert($this->input->get("tgl_refso2"));

        $tgl_blkon1 = tgl_convert($this->input->get("tgl_blkon1"));

        $tgl_blkon2 = tgl_convert($this->input->get("tgl_blkon2"));

        $tgl_retb1 = tgl_convert($this->input->get("tgl_retb1"));

        $tgl_retb2 = tgl_convert($this->input->get("tgl_retb2"));

        $stts_byrkb = $this->input->get("stts_byrkb");

        $stts_kb = $this->input->get("stts_kb");





        $html = '

        <table class="tabel" id="tabel_excel">

        <thead>

        <tr>

        <td colspan=4>

        <h3 class="span1 font18"><b>HUTANG SUPPLIER</b></h3>

        <b>Status Bayar Kontrabon : ' . $stts_byrkb . '</b></br>

        <b>Tanggal BL ref BM : ' . $refbm . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </b></br>

        <b>Tanggal BL ref SO : ' . $refso . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </b></br>

        <b>Tanggal BL . : ' . $blkonsi . ', ' . tgl($tglblbm1) . ' s.d ' . tgl($tglblbm2) . ' </b></br>

        <b>Tanggal Retur Beli : ' . $retb . ', ' . tgl($tgl_retb1) . ' s.d ' . tgl($tgl_retb2) . ' </b></br>

        <b>Supplier : ' . $cek_suplier . '</b></br>

        <b>Kontrabon : ' . $stts_kb . '</b></br>

        </td>

        <td colspan=5 class="right">

        <h3 class="red span1 font18">' . getconfig("nmpt") . '</h3>

        <h4 class="red span1">' . getconfig("kota") . '</h4>

        </td>

        </tr>



        <tr class="garis-atas garis-bawah">

        <td></td>

        <td style="text-align: left;"><b>Tanggal BL/BK</b></td>

        <td><b>No.BL/BK</b></td>

        <td><b>Jenis</b></td>

        <td><b>Nilai BL</b></td>

        <td><b>Keterangan</b></td>

        <td><b class="red">Total KB</b></td>

        <td><b class="red">Terbayar</b></td>

        <td><b class="red">Sisa Bayar</b></td>

        </tr>

        </thead>

        <tbody>';

        $kondisi = " AND ";

        if ($cek_suplier != "ALL") {

          $kondisi .= "a.SpANo='$suplier' AND ";
        }

        if ($stts_kb == "BELUM") {

          $kondisi .= "KBANo is NULL and ";
        } elseif ($stts_kb == "SUDAH") {

          $kondisi .= "KBANo is not NULL and ";
        }

        if ($stts_byrkb == "BELUM LUNAS") {

          $kondisi .= "BKBANo is NULL and ";
        } elseif ($stts_byrkb == "SUDAH LUNAS") {

          $kondisi .= "BKBANo is not NULL and ";
        }

        $bm = "";

        $po = "";

        $blk = "";

        $rb = "";

        if ($refbm == "YA") {

          $bm = "BM";
        }

        if ($refso == "YA") {

          $po = "PO";
        }

        if ($blkonsi == "YA") {

          $blk = "KO";
        }

        if ($retb == "YA") {

          $rb = "RB";
        }

        $kondisi .= " true ";





        if ($refbm != "ALL") {

          $tgl_bm = "and a.BLTgl BETWEEN '$tglblbm1' and '$tglblbm2'";
        } else {

          $tgl_bm = "";
        }

        if ($refso != "ALL") {

          $tgl_so = "and a.BLTgl BETWEEN '$tgl_refso1' and '$tgl_refso2'";
        } else {

          $tgl_so = "";
        }

        if ($blkonsi != "ALL") {

          $tgl_kons = "where a.BiTgl BETWEEN '$tgl_blkon1' and '$tgl_blkon2'";
        } else {

          $tgl_kons = "";
        }

        if ($retb != "ALL") {

          $tgl_retb = "where a.BKTgl BETWEEN '$tgl_retb1' and '$tgl_retb2'";
        } else {

          $tgl_retb = "";
        }



        $q = "SELECT a.SpANo,a.SpNm,a.BLANo,a.jns,a.BLTgl,a.BLKet,a.total bl,b.totkb,c.byrkb,IFNULL(b.KBANo,'BELUM KB')kb,c.BKBANo from (

          SELECT  d.SpANo,d.SpNm,a.BLANo,'BM' jns,a.BLTgl,a.BLKet,sum(b.DBLTotNet) total

          from trbl a

          INNER join detbl b on a.BLANo=b.BLANo

          INNER join mssupp d on a.SpANo=d.SpANo

          where a.BLJnsRef='B'

          $tgl_bm

          GROUP BY a.BLANo

          UNION all

          SELECT  d.SpANo,d.SpNm,a.BLANo,'PO',a.BLTgl,a.BLKet,sum(b.DBLTotNet) total

          from trbl a

          INNER join detbl b on a.BLANo=b.BLANo

          INNER join trporefso e on e.PSANo=a.BLANo

          INNER join mssupp d on e.SpANo=d.SpANo

          where a.BLJnsRef='P'

          $tgl_so

          GROUP BY a.BLANo

          UNION ALL

          SELECT d.SpANo,d.SpNm,a.BKANo,'RB',a.BKTgl,a.BKKet,sum(e.DRBHrgSatNet*e.DRBQtyBK)*-1 total 

          from trbkrefrb a 

          INNER join trretb c on c.RBANo=left(a.BKANo,15)

          INNER join detretb e on c.RBANo=e.RBANo

          INNER JOIN mssupp d on d.SpANo=c.SpANo

          $tgl_retb

          GROUP BY a.BKANo

          union ALL

          SELECT d.SpANo,d.SpNm,a.BiANo,'KO',a.BiTgl,a.BiKet,sum(b.DBiTotNet) total 

          FROM trblkonsy a

          INNER JOIN detblkonsy b ON a.BiANo=b.BiANo

          INNER JOIN mssupp d ON d.SpANo=a.SpANo

          $tgl_kons

          GROUP BY a.BiANo

          ) a 

        left JOIN (select SUM(DKBHrgNet) totkb,DKBRefNo,KBANo from detkb GROUP BY KBANo,DKBRefNo) b on a.BLANo=b.DKBRefNo

        left JOIN (select SUM(BKBRp) byrkb,left(BKBANo,15) BKBANo from byrkb GROUP BY left(BKBANo,15)) c 

        on b.KBANo=c.BKBANo

        where (jns='" . $bm . "' OR jns='" . $rb . "' OR jns='" . $blk . "' OR jns='" . $po . "')

          $kondisi

          ORDER BY a.SpANo ASC,kb Asc";





          $data = $this->db->query($q)->result();

          $id = '';
          $kb = '';
          $totsis = 0;
          $totkb = 0;
          $totbyr = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->SpANo) {

              $html .= '

              <tr>

              <td colspan=6 class="text-left"><b style="font-weight: 800;">Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>

              <td colspan=3 class="garis-bawah"></td>

              </tr>';

              $id = $row->SpANo;
            }

            if ($kb != $row->kb) {

              $totniliaikb = 0;

              $qkb = $this->db->query("SELECT SUM(DKBHrgNet) total FROM detkb where KBANo='" . $row->kb . "'")->row();

              $totniliaikb = isset($qkb->total) ? $qkb->total : 0;

              $html .= '

              <tr class="garis-atas">

              <td style="color:blue;" colspan=6 class="text-left"><b>Kontrabon : ' . $row->kb . '</b></td>

              <td nowrap style="color:blue;" class="text-left garis-bawah"><b>' . rp($totniliaikb) . '</b></td>

              <td nowrap style="color:blue;" class="text-left garis-bawah"><b>' . rp($row->byrkb) . '</b></td>

              <td nowrap style="color:blue;" class="text-left garis-bawah"><b>' . rp($totniliaikb - $row->byrkb) . '</b></td>

              </tr>';

              $kb = $row->kb;

              $totkb += $totniliaikb;

              $totsis += $totniliaikb - $row->byrkb;

              $totbyr += $row->byrkb;
            }



            $html .= '

            <tr>

            <td width="50px"></td>

            <td class="text-left">' . tgl($row->BLTgl) . '</td>

            <td nowrap>' . $row->BLANo . '</td>

            <td>' . $row->jns . '</td>

            <td>' . rp($row->bl) . '</td>

            <td>' . $row->BLKet . '</td>

            </tr>';

            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";

            if ($row->SpANo != $next_id) {

              $html .= '

              <tr>

              <td class="garis-atas garis-bawah" colspan=6>Total Suplier : ' . $row->SpNm . '</td>

              <td nowrap class="garis-atas garis-bawah red"><b> ' . rp($totkb) . '</b></td>

              <td nowrap class="garis-atas garis-bawah red"><b>' . rp($totbyr) . '</b></td>

              <td nowrap class="garis-atas garis-bawah red"><b>' . rp($totsis) . '</b></td>

              </tr>';

              $totsis = 0;
              $totkb = 0;
              $totbyr = 0;
            }
          }

          $html .= '</tbody>

          </table>';
          $this->render($html);
        }



        function pembayaran_kontrabon($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $cek_tipe = $this->input->get("cek_tipe");

          $tipeb = $this->input->get("tipeb");

          $cek_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=4>

          <h3 class="span1 font18"><b>PEMBAYARAN KONTRABON</b></h3>

          <p class="span2">Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </p>

          <p>Supplier : ' . $cek_suplier . $suplier . '</p>

          <p>Tipe Bayar : ' . $cek_tipe . '</p>

          </td>

          <td colspan=2 class="right">

          <h3 class="red span1 font18">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>



          <tr class="garis-atas garis-bawah">

          <td><b>Tanggal BYR</b></td>

          <td><b>No. Pembayaran</b></td>

          <td><b>Keterangan</b></td>

          <td><b>Tipe Bayar</b></td>

          <td class="right"><b>Bayar RP</b></td>

          <td class="right"><b>Biaya</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = "WHERE b.BKBTgl between '" . $tgl1 . "' AND '" . $tgl2 . "' and ";

          if ($cek_suplier != "ALL") {

            $kondisi .= "d.SpANo='" . $suplier . "' AND ";
          }

          if ($cek_tipe != "ALL") {

            $kondisi .= "t.TBANo='" . $tipeb . "' AND ";
          }

          $kondisi .= " TRUE";



          $q = "SELECT b.BKBANo,b.BKBBiaya,b.BKBKet,b.BKBTgl,t.TBKd,t.TBKet,b.BKBRp,c.SpANo,d.SpNm FROM byrkb b

          LEFT JOIN trkb c on left(b.BKBANo,15)=c.KBANo

          LEFT JOIn mssupp d on d.SpANo=c.SpANo

          LEFT JOIN mstpbyr t ON b.TBANo=t.TBANo

          $kondisi

          ORDER BY SpANo,BKBANo asc,BKBTgl asc";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->SpANo) {

              $html .= '

              <tr class="bg-gray garis-atas garis-bawah">

              <td nowrap class="font14" colspan=6><b>SUpplier : ' . ($row->SpANo) . ' ' . ($row->SpNm) . '</b></td>

              </tr>';

              $id = $row->SpANo;
            }

            $html .= '

            <tr>

            <td class="font14">' . tgl($row->BKBTgl) . '</td>

            <td>' . $row->BKBANo . '</td>

            <td>' . $row->BKBKet . '</td>

            <td>' . $row->TBKd . ' - ' . $row->TBKet . '</td>

            <td class="font14 right">' . rp($row->BKBRp) . '</td>

            <td class="font14 right">' . rp($row->BKBBiaya) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";

            $tot += $row->BKBRp;



            if ($row->SpANo != $next_id) {

              $total += $tot;

              $html .= '

              <tr>

              <td colspan=6 class="font14 garis-atas right"><b>TOTAL :  ' . rp($tot) . '</b></td>

              </tr>';

              $tot = 0;
            }
          }

          $html .= '

          <tr>

          <td colspan=6 class="garis-atas font14"><b>TOTAL KESELURUHAN :  ' . rp($total) . '</b></td>

          </tr>';

          $html .=  '</tbody>

          </table>';


          $this->render($html);
        }



        function pembelian_bm_bl($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $jnspo = $this->input->get("bm");

          $jnsso = $this->input->get("so");

          $cek_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");

          $stts_mrk = $this->input->get("stts_mrk");

          $mrk = $this->input->get("mrk");

          $produk = $this->input->get("stts_produk");

          $pdano = $this->input->get("produk");

          $kategori = $this->input->get("stts_ktg");

          $KtgANo = $this->input->get("ktg");

          $jenis = $this->input->get("stts_jns");

          $JnsAno = $this->input->get("jns");

          $bl = $this->input->get("stbl");

          $konsi = $this->input->get("konsi");

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=4>

          <h3 class="span1 font18"><b>LAPORAN PEMBELIAN</b></h3>

          <b>Berdasarkan BM dan BL</b><br>

          <b>Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b><br>

          <b>Supplier : ' . $cek_suplier . $suplier . '</b><br>

          <b>. : ' . $konsi . '</b><br>

          <b>Merk : ' . $stts_mrk . $mrk . '</b><br>

          <b>Produk : ' . $cek_suplier . $suplier . '</b><br>

          <b>Kategori : ' . $kategori . '</b><br>

          <b>Jenis : ' . $jenis . '</b><br>

          <b>Status BL : ' . $bl . '</b><br>

          </td>

          <td colspan=5 class="right">

          <h3 class="red span1 font18">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>



          <tr class="garis-atas garis-bawah">

          <td><b>JENIS</b></td>

          <td><b>Tanggal</b></td>

          <td><b>No. Transaksi</b></td>

          <td><b>Produk</b></td>

          <td><b>Qty PO</b></td>

          <td><b>Qty BM</b></td>

          <td><b>Harga satuan</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";

          if ($produk != "ALL") {

            $kondisi .= "PdANo='" . $pdano . "' AND ";
          }

          if ($cek_suplier != "ALL") {

            $kondisi .= "SpANo='" . $suplier . "' AND ";
          }

          if ($stts_mrk != "ALL") {

            $kondisi .= "MrANo='" . $mrk . "' AND ";
          }

          if ($cek_suplier != "ALL") {

            $kondisi .= "SpANo='" . $suplier . "' AND ";
          }

          if ($kategori != "ALL") {

            $kondisi .= "KtgANo='" . $KtgANo . "' AND ";
          }

          if ($jenis != "ALL") {

            $kondisi .= "JnsAno='" . $JnsAno . "' AND ";
          }

          if ($bl != "ALL") {

            $kondisi .= "bl='" . $bl . "' AND ";
          }

          if ($konsi != "ALL") {

            $kondisi .= "SpKonsy='" . $konsi . "' AND ";
          }

          $kondisi .= " TRUE ";



          $q = "SELECT * from (

            SELECT 'B' jns,a.SpANo,g.MrANo,g.MrNm,f.PdNm,i.JnsANo,i.KtgANo,

            z.BMANo,z.BMTgl,e.PdANo,e.PdSeri,y.DPOHrgSatNet harga,

            y.DPOQty,e.dbmqty, b.SpNm,b.SpKonsy, c.GdKd,IF(h.BLANo IS NULL,'BELUM','SUDAH') bl

            FROM trbmrefpo z

            LEFT JOIN detbmrefpo e ON z.BMANo=e.BMANo

            INNER JOIN trpo a ON a.POANo=LEFT(z.BMANo,15)

            INNER JOIN detpo y ON y.poano=a.poano AND y.dposeq=e.dbmseq AND y.pdano=e.pdano

            LEFT JOIN mssupp b ON a.SpANo=b.SpANo

            LEFT JOIN msgud c ON z.GdANo=c.GdANo

            LEFT JOIN msprod f on f.PdANo=e.PdANo

            LEFT JOIN msjnsprod i on i.JnsAno=f.JnsAno

            left join msmerk g on f.MrANo=g.MrANo

            LEFT JOIN trbl h on h.BLANo=z.BMANo

            UNION ALL

            SELECT 'P' jns,a.SpANo,g.MrANo,g.MrNm,f.PdNm,j.JnsANo,

            j.KtgANo,a.PSANo,z.BLTgl,b.PdANo,b.PdSeri,b.DPOHrgSatNet,

            b.DPOQty,y.DBLQty, c.SpNm,c.SpKonsy,'GD','SUDAH'

            FROM trbl z

            INNER JOIN trporefso a ON z.BLANo=a.PSANo

            LEFT JOIN detbl y ON z.BLANo=y.BLANo

            INNER JOIN detporefso b ON a.PSANo=b.PSANo AND y.DBLSeq=b.DPSSeq and y.PdANo=b.PdANo

            LEFT JOIN mssupp c ON a.SpANo=c.SpANo

            LEFT JOIN msprod f on f.PdANo=b.PdANo

            LEFT JOIN msjnsprod j on j.JnsAno=f.JnsAno

            left join msmerk g on f.MrANo=g.MrANo) a

          WHERE BMTgl between '" . $tgl1 . "' AND '" . $tgl2 . "'

          AND (jns='$jnspo' or jns='$jnsso')

          $kondisi

          ORDER BY MrANo,BMANo asc";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $total = 0;
          $qty = 0;
          $totqty = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->MrANo) {

              $html .= '

              <tr class="">

              <td nowrap class="font14" colspan=6><b>Merk : ' . $row->MrANo . ' ' . $row->MrNm . '</b></td>

              </tr>';

              $id = $row->MrANo;
            }

            if ($row->jns == "B") {

              $jns = "PO";
            } else {

              $jns = "PO by SO";
            }

            $html .= '

            <tr>

            <td>' . $jns . '</td>

            <td><b>' . tgl($row->BMTgl) . '</b></td>

            <td nowrap><b>' . $row->BMANo . '</b></td>

            <td nowrap>' . $row->PdANo . ' - ' . $row->PdNm . '</td>

            <td>' . $row->DPOQty . '</td>

            <td style="color:red;">' . $row->dbmqty . '</td>

            <td>' . rp($row->harga) . '</td>

            <td>' . rp($row->harga * $row->dbmqty) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

            $tot += $row->harga * $row->dbmqty;

            $qty += $row->dbmqty;



            if ($row->MrANo != $next_id) {

              $total += $tot;

              $totqty += $qty;

              $html .= '

              <tr>

              <td colspan=4><b></td>

              <td colspan=2 class="font14 garis-atas LEFT"><b>Qty :  ' . ($qty) . '</b></td>

              <td colspan=2 class="font14 garis-atas right"><b>TOTAL :  ' . rp($tot) . '</b></td>

              <td></td>

              </tr>';

              $tot = 0;
              $qty = 0;
            }
          }

          $html .= '

          <tr>

          <td colspan=4 class="font14"><b>TOTAL KESELURUHAN</b></td>

          <td colspan=2 class="font14 garis-atas LEFT"><b>Qty :  ' . ($totqty) . '</b></td>

          <td colspan=2 class="garis-atas font14 right"><b>TOTAL :  ' . rp($total) . '</b></td>

          </tr>';

          $html .=  '</tbody>

          </table>';



          $this->render($html);
        }



        function po_belum_bm($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $cek_produk = $this->input->get("stts_produk");

          $produk = $this->input->get("produk");

          $cek_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");

          $cek_jenis = $this->input->get("stts_jns");

          $jns = $this->input->get("jns");

          $stts_mrk = $this->input->get("stts_mrk");

          $mrk = $this->input->get("mrk");

          $cek_gudang = $this->input->get("stts_gudang");

          $gudang = $this->input->get("gudang");

          $cek_merk = $this->input->get("stts_mrk");

          $merk = $this->input->get("mrk");

          $kategori = $this->input->get("stts_ktg");

          $KtgANo = $this->input->get("ktg");

          $stbm = $this->input->get("stbm");

          $stapp = $this->input->get("stapp");

          if ($stbm == 'SUDAH') {

            $ttl = 'SUDAH BM';
          } else if ($stbm == 'BELUM') {

            $ttl = 'BELUM BM';
          } else {

            $ttl = '';
          }

          if ($stapp == 'APROVE') {

            $ttl2 = 'SUDAH APROVED';
          } else if ($stapp == 'BELUMAPPROVE') {

            $ttl2 = 'BELUM APROVED';
          } else {

            $ttl2 = '';
          }

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=4>

          <h3 class="span1 font18"><b>LAPORAN PERFORMA PO ' . $ttl . ' ' . $ttl2 . '</b></h3>

          <b>Tanggal : ' . tgl($tgl1) . ' s.d ' . tgl($tgl2) . ' </b><br>

          <b>Supplier : ' . $cek_suplier . '</b><br>

          <b>Produk : ' . $cek_produk . '</b><br>

          <b>Merk : ' . $cek_merk . '</b><br>

          <b>Jenis : ' . $cek_jenis . '</b><br>

          <b>Ketegori : ' . $kategori . '</b><br>

          <b>Gudang : ' . $cek_gudang . '</b><br>

          </td>

          <td colspan=3 class="right">

          <h3 class="red span1 font18">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>



          <tr class="garis-atas garis-bawah">

          <td><b>Tanggal</b></td>

          <td><b>#PO</b></td>

          <td><b>Produk</b></td>

          <td><b>Harga satuan</b></td>

          <td><b>Qty PO</b></td>

          <td><b>Belum BM</b></td>

          <td class="right"><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = "AND a.POTgl between '" . $tgl1 . "' AND '" . $tgl2 . "' and ";

          if ($cek_suplier != "ALL") {

            $kondisi .= "b.SpANo='" . $suplier . "' AND ";
          }

          if ($cek_produk != "ALL") {

            $kondisi .= "e.PdANo='" . $produk . "' AND ";
          }

          if ($cek_gudang != "ALL") {

            $kondisi .= "a.GdANo='" . $gudang . "' AND ";
          }

          if ($cek_jenis != "ALL") {

            $kondisi .= "f.JnsAno='" . $jns . "' AND ";
          }

          if ($cek_merk != "ALL") {

            $kondisi .= "f.MrANo='" . $merk . "' AND ";
          }

          if ($kategori != "ALL") {

            $kondisi .= "i.KtgANo='" . $KtgANo . "' AND ";
          }

          if ($stapp == "APROVE") {

            $kondisi .= "a.POAppDirUsr!='' AND ";
          } else if ($stapp == "BELUMAPPROVE") {

            $kondisi .= "a.POAppDirUsr='' AND ";
          }

          $kondisi .= " TRUE";



          $having = "";

          if ($stbm != "ALL") {

            $having = "  HAVING IF((SUM(e.DPOQty) - SUM(e.DPOQtyBM)) > 0, 'BELUM','SUDAH') = '$stbm'";
          }





          $q = "SELECT a.*,e.*,f.PdNm,f.PdSat, b.SpNm, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm

          FROM (trpo a)

          LEFT JOIN mssupp b ON a.SpANo=b.SpANo

          LEFT JOIN msgud c ON a.GdANo=c.GdANo

          LEFT JOIN msuserid d ON a.POLsUsr=d.UsrANo

          LEFT JOIN detpo e ON a.POANo=e.POANo

          LEFT join msprod f on f.PdANo=e.PdANo

          LEFT JOIn msjnsprod h on h.JnsAno=f.JnsAno

          left join msktgprod i on i.KtgANo=h.KtgANo

          WHERE a.POLock ='N'

          $kondisi

          GROUP BY a.POANo,e.PdANo,e.DPOSeq

          $having

          ORDER BY b.SpANo ASC, a.POANo DESC";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $total = 0;
          $qty = 0;
          $totqty = 0;
          $totalsemua = 0;
          $totsemua = 0;
          $qtysemua = 0;
          $totqtysemua = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->SpANo) {

              $html .= '

              <tr class="">

              <td nowrap class="font14" colspan=7><b>Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>

              </tr>';

              $id = $row->SpANo;
            }



            $html .= '

            <tr>

            <td>' . tgl($row->POTgl) . '</td>

            <td class="font14"><b>' . $row->POANo . '</b></td>

            <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

            <td>' . rp($row->DPOHrgSatNet) . '</td>

            <td>' . $row->DPOQty . '</td>

            <td>' . ($row->DPOQty - $row->DPOQtyBM) . '</td>

            <td class="right"><b style="color:red">' . rp($row->DPOHrgSatNet * ($row->DPOQty)) . '</b></td>

            </tr>';



            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";

            $tot += $row->DPOHrgSatNet * ($row->DPOQty - $row->DPOQtyBM);

            $qty += $row->DPOQty - $row->DPOQtyBM;

            $totsemua = $totsemua + ($row->DPOHrgSatNet * ($row->DPOQty));

            $qtysemua += $row->DPOQty;



            if ($row->SpANo != $next_id) {

              $html .= '

              <tr>

              <td colspan=4><b></td>

              <td class="font14 garis-atas LEFT"><b>Qty Belum BM:  ' . ($qty) . '</b></td>

              <td colspan=2 class="font14 garis-atas right"><b>TOTAL :  ' . rp($tot) . '</b></td>

              <td></td>

              </tr>';

              $tot = 0;
              $qty = 0;
            }
          }

          $html .= '

          <tr>

          <td colspan=3><b></td>

          <td colspan=2 class="font14 garis-atas LEFT"><b>TOTAL KESELURUHAN Qty :  ' . ($qtysemua) . '</b></td>

          <td colspan=2 class="garis-atas font14"><b>TOTAL :  ' . rp($totsemua) . '</b></td>

          </tr>';

          $html .=  '</tbody>

          </table>';



          $this->render($html);
        }



  // pembelian

        function bmpo_putus_bl()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $stts_bl = $this->input->get("stts_bl");

          $stts_ktg = $this->input->get("stts_ktg");

          $kat = $this->input->get("ktg");

          $kat_nm = $this->input->get("ktg_nm");

          $stts_jns = $this->input->get("stts_jns");

          $jns = $this->input->get("jns");

          $stts_mrk = $this->input->get("stts_mrk");

          $merk = $this->input->get("mrk");

          $stts_produk = $this->input->get("stts_produk");

          $produk = $this->input->get("produk");

          $stts_gudang = $this->input->get("stts_gudang");

          $gudang = $this->input->get("gudang");

          $stts_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h4><b>BM(Ref. PO Putus) Terhadap BL</b></h4>

          <b>Tanggal BM : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>

          <b>Status BL : ' . $stts_bl . '</b><br>

          <b>PRODUK : ' . $stts_produk . '</b><br>

          <b>MERK : ' . $stts_mrk . '</b><br>

          <b>KATEGORI : ' . $stts_ktg . '</b><br>

          </td>

          <td colspan=4 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <b class="red span1">' . getconfig("kota") . '</b>

          </td>

          </tr>';



          $html .= '

          <tr class="garis-atas garis-bawah">

          <td><b>No.BM</b></td>

          <td><b>Tgl BM</b></td>

          <td><b>Gudang</b></td>

          <td><b>No SJ</b></td>

          <td><b>Supplier</b></td>

          <td><b>Keterangan</b></td>

          <td class="text-right"><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";

          if ($stts_mrk != "ALL") {

            $kondisi .= "m.MrANo='" . $merk . "' AND ";
          }

          if ($stts_gudang != "ALL") {

            $kondisi .= "b.GdANo='" . $gudang . "' AND ";
          }

          if ($stts_suplier != "ALL") {

            $kondisi .= "d.SpANo='" . $suplier . "' AND ";
          }

          if ($stts_produk != "ALL") {

            $kondisi .= "t.PdANo='" . $produk . "' AND ";
          }

          if ($stts_ktg != "ALL") {

            $kondisi .= "j.KtgANo='" . $kat . "' AND ";
          }

          $kondisi .= " TRUE ";



          if ($stts_bl == "BELUM BL") {

            $bl = "AND IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL')='BELUM BL'";
          } else if ($stts_bl == "SUDAH BL") {

            $bl = "AND IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL')='SUDAH BL'";
          } else {

            $bl = "";
          }





          $q = "SELECT a.*,b.GdKd, b.GdNm, d.*,c.POANo, c.POKet, c.POTgl,(f.DPOHrgSatNet*t.DBMQty) total, IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') sts

          FROM trbmrefpo a

          LEFT JOIN detbmrefpo t ON t.BMANo=a.BMANo

          left join msprod p on p.PdANo=t.PdANo

          left join msmerk m on m.MrANo=p.MrANo

          left join MsJnsProd j on j.JnsAno=p.JnsAno

          left join MsKtgProd k on j.KtgANo=k.KtgANo

          LEFT JOIN msgud b ON a.GdANo=b.GdANo

          LEFT JOIN trpo c ON LEFT(a.BMANo,15)=c.POANo

          LEFT JOIN detpo f ON f.POANo=c.POANo AND f.PdANo=t.PdANo

          LEFT JOIN mssupp d ON d.SpANo=c.SpANo

          LEFT JOIN trbl e ON a.BMANo=e.BLANo

          WHERE a.BMTgl BETWEEN '" . $tgl1 . "' AND '" . $tgl2 . "'

          and d.SpKonsy='N'

          $bl

          $kondisi

          GROUP BY a.BMANo

          order by d.SpANo, a.BMTgl asc

          ";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->SpANo) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=7 class="text-left"><b>Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>

              </tr>';

              $id = $row->SpANo;
            }



            $html .= '

            <tr>

            <td nowrap>' . $row->BMANo . '</td>

            <td>' . tgl($row->BMTgl) . '</td>

            <td>' . $row->GdKd . '</td>

            <td>' . $row->BMSJSupp . '</td>

            <td>' . $row->SpANo . ' ' . substr($row->SpNm, 0, 20) . '</td>

            <td>' . $row->BMKet . '</td>

            <td class="text-right">' . rp($row->total) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";

            $tot += $row->total;

            if ($row->SpANo != $next_id) {

              $total += $tot;

              $html .= '

              <tr>

              <td colspan=5></td>

              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>

              </tr>';

              $tot = 0;
            }
          }

          $html .= '<tr>

          <td class="garis-atas"><b>Total </b></td>

          <td colspan=6 class="garis-atas"><b><b>' . rp($total) . '</b></td>';

          $html .= '</tr>';

          $html .= '</tbody>

          </table>';



          $this->render($html);
        }



        function retur_pembelian()
        {
          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $tgl1 = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));
          $stts_ktg = $this->input->get("stts_ktg");
          $kat = $this->input->get("ktg");
          $stts_jns = $this->input->get("stts_jns");
          $jns = $this->input->get("jns");
          $stts_mrk = $this->input->get("stts_mrk");
          $merk = $this->input->get("mrk");
          $stts_produk = $this->input->get("stts_produk");
          $produk = $this->input->get("produk");
          $stts_gudang = $this->input->get("stts_gudang");
          $gudang = $this->input->get("gudang");
          $stts_suplier = $this->input->get("stts_suplier");
          $suplier = $this->input->get("suplier");
          $stts_kb = $this->input->get("stts_kb");
          $stts_bk = $this->input->get("stts_bk");
          $stts_bk_retur = $this->input->get("stts_bk_retur");

          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan=3>
          <h4><b>RETUR PEMBELIAN</b></h4>
          <b>Tanggal Retur : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>
          <b>Status KB : ' . $stts_kb . '</b><br>
          <b>Status BK : ' . $stts_bk . '</b><br>
          <b>Status Retur : ' . $stts_bk_retur . '</b><br>
          <b>Supplier : ' . $stts_suplier . '</b><br>
          <b>Merk : ' . $stts_mrk . '</b><br>
          <b>Produk : ' . $stts_produk . '</b><br>
          </td>
          <td colspan=8 style="text-align: right;">
          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
          <h4 class="red span1">' . getconfig("kota") . '</h4>
          </td>
          </tr>';

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td><b>Merk</b></td>
          <td><b>Produk</b></td>
          <td><b>Seri</b></td>
          <td style="text-align:center"><b>Qty Retur</b></td>
          <td><b>Total Rp</b></td>
          <td style="text-align:center"><b>Sudah BK</b></td>
          </tr>
          </thead>
          <tbody>';

          $kondisi = " AND ";
          if ($stts_mrk != "ALL") {
            $kondisi .= "e.MrANo='" . $merk . "' AND ";
          }

          if ($stts_suplier != "ALL") {
            $kondisi .= "a.SpANo='" . $suplier . "' AND ";
          }

          if ($stts_produk != "ALL") {
            $kondisi .= "d.PdANo='" . $produk . "' AND ";
          }

          $kondisi .= " TRUE";

          if ($stts_bk == "BELUM") {
            $bk = "AND IF((d.DRBQtyBK-d.DRBQty)='0','1','0')=0";
          } else if ($stts_bk == "SUDAH") {
            $bk = "AND IF((d.DRBQtyBK-d.DRBQty)='0','1','0')=1";
          } else {
            $bk = "";
          }

          if ($stts_bk_retur == "ALL") {
            $bk_retur = "AND a.RBANo LIKE '%%'";
          } else if ($stts_bk_retur == "RETUR") {
            $bk_retur = "AND a.RBANo LIKE '%yk.RB%'";
          } else if ($stts_bk_retur == "RETUR.") {
            $bk_retur = "AND a.RBANo LIKE '%yk.RK%'";
          } else {
            $bk_retur = "";
          }

          if ($stts_kb == "BELUM") {
            $joinkb = "left join detkb g on left(g.DKBRefNo,15)=a.RBANo AND g.DKBJnsRef='R'";
            $kb = "AND IF(g.DKBRefNo IS NULL,'0','1')=0";
          } else if ($stts_kb == "SUDAH") {
            $joinkb = "INNER JOIN detkb g on left(g.DKBRefNo,15)=a.RBANo AND g.DKBJnsRef='R'";
            $kb = "AND IF((d.DRBQtyBK-d.DRBQty)='0','1','0')=1";
          } else {
            $kb = "";
            $joinkb = "";
          }

          $q = "SELECT a.*,d.*, b.SpNm,c.PdNm,e.MrNm,f.SaNm
          FROM trretb a
          LEFT JOIN detretb d  ON d.RBANo=a.RBANo
          left join msprod c on c.PdANo=d.PdANo
          left join msmerk e on e.MrANo=c.MrANo
          LEFT JOIN mssupp b ON a.SpANo=b.SpANo
          left join mssales f on f.SaANo=a.RBUsr
          $joinkb
          WHERE a.RBTgl between '$tgl1' and '$tgl2'
          $bk
          $bk_retur
          $kb
          $kondisi
          ORDER BY a.RBANo DESC,a.RBTgl DESC";

          $data = $this->db->query($q)->result();
          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {
            $row = $data[$i];
            if ($id != $row->RBANo) {
              $html .= '
              <tr class="bg-gray garis-atas">
              <td colspan=6 class="text-left">
              <b>' . tgl($row->RBTgl) . ' &nbsp;&nbsp;&nbsp;&nbsp; ' . $row->RBANo . ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              Supplier : ' . $row->SpANo . ' ' . $row->SpNm . ' &nbsp;&nbsp;&nbsp;&nbsp; Sales : ' . $row->SaNm . '</b>
              </td>
              </tr>
              <tr>
              <td colspan=6 class="text-left">Keterangan : ' . $row->RBKet . '</td>
              </tr>';
              $id = $row->RBANo;
            }

            $html .= '
            <tr>
            <td>' . $row->MrNm . '</td>
            <td>' . $row->PdANo . '-' . $row->PdNm . '</td>
            <td>' . $row->PdSeri . '</td>
            <td style="text-align:center">' . $row->DRBQty . '</td>
            <td>' . rp($row->DRBHrgSatNet * $row->DRBQty) . '</td>
            <td style="text-align:center">' . $row->DRBQtyBK . '</td>
            </tr>';
            $next_id = isset($data[$i + 1]->RBANo) ? $data[$i + 1]->RBANo : "";
            $tot += $row->DRBHrgSatNet * $row->DRBQty;
            if ($row->RBANo != $next_id) {
              $total += $tot;

              $html .= '
              <tr>
              <td colspan=3></td>
              <td colspan=3 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>
              </tr>';
              $tot = 0;
            }
          }

          $html .= '<tr>
          <td colspan=4 class="garis-atas right"><b>Total Keseluruhan : </b></td>
          <td colspan=2 class="garis-atas"><b><b>' . rp($total) . '</b></td>';
          $html .= '</tr>';
          $html .= '</tbody>
          </table>';

          $this->render($html);
        }

        function retur_pembelian2()
        {
          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $tgl1 = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));
          $stts_ktg = $this->input->get("stts_ktg");
          $kat = $this->input->get("ktg");
          $stts_jns = $this->input->get("stts_jns");
          $jns = $this->input->get("jns");
          $stts_mrk = $this->input->get("stts_mrk");
          $merk = $this->input->get("mrk");
          $stts_produk = $this->input->get("stts_produk");
          $produk = $this->input->get("produk");
          $stts_gudang = $this->input->get("stts_gudang");
          $gudang = $this->input->get("gudang");
          $stts_suplier = $this->input->get("stts_suplier");
          $suplier = $this->input->get("suplier");
          $stts_kb = $this->input->get("stts_kb");
          $stts_bk = $this->input->get("stts_bk");
          $stts_bk_retur = $this->input->get("stts_bk_retur");

          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan=3>
          <h4><b>RETUR PEMBELIAN</b></h4>
          <b>Tanggal Retur : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>
          </td>
          <td colspan=8 style="text-align: right;">
          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
          <h4 class="red span1">' . getconfig("kota") . '</h4>
          </td>
          </tr>';

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td><b>Merk</b></td>
          <td><b>Produk</b></td>
          <td><b>Seri</b></td>
          <td style="text-align:center"><b>Qty Retur</b></td>
          <td><b>Total Rp</b></td>
          <td style="text-align:center"><b>Sudah BK</b></td>
          </tr>
          </thead>
          <tbody>';

          $q = "SELECT a.*,d.*, b.SpNm,c.PdNm,e.MrNm,f.SaNm
          FROM trretb a
          LEFT JOIN detretb d  ON d.RBANo=a.RBANo
          left join msprod c on c.PdANo=d.PdANo
          left join msmerk e on e.MrANo=c.MrANo
          LEFT JOIN mssupp b ON a.SpANo=b.SpANo
          left join mssales f on f.SaANo=a.RBUsr
          WHERE a.RBTgl between '$tgl1' and '$tgl2'
          ORDER BY a.RBANo DESC,a.RBTgl DESC";

          $data = $this->db->query($q)->result();
          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {
            $row = $data[$i];
            if ($id != $row->RBANo) {
              $html .= '
              <tr class="bg-gray garis-atas">
              <td colspan=6 class="text-left">
              <b>' . tgl($row->RBTgl) . ' &nbsp;&nbsp;&nbsp;&nbsp; ' . $row->RBANo . ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              Supplier : ' . $row->SpANo . ' ' . $row->SpNm . ' &nbsp;&nbsp;&nbsp;&nbsp; Sales : ' . $row->SaNm . '</b>
              </td>
              </tr>
              <tr>
              <td colspan=6 class="text-left">Keterangan : ' . $row->RBKet . '</td>
              </tr>';
              $id = $row->RBANo;
            }

            $html .= '
            <tr>
            <td>' . $row->MrNm . '</td>
            <td>' . $row->PdANo . '-' . $row->PdNm . '</td>
            <td>' . $row->PdSeri . '</td>
            <td style="text-align:center">' . $row->DRBQty . '</td>
            <td>' . rp($row->DRBHrgSatNet * $row->DRBQty) . '</td>
            <td style="text-align:center">' . $row->DRBQtyBK . '</td>
            </tr>';
            $next_id = isset($data[$i + 1]->RBANo) ? $data[$i + 1]->RBANo : "";
            $tot += $row->DRBHrgSatNet * $row->DRBQty;
            if ($row->RBANo != $next_id) {
              $total += $tot;

              $html .= '
              <tr>
              <td colspan=3></td>
              <td colspan=3 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>
              </tr>';
              $tot = 0;
            }
          }

          $html .= '<tr>
          <td colspan=4 class="garis-atas right"><b>Total Keseluruhan : </b></td>
          <td colspan=2 class="garis-atas"><b><b>' . rp($total) . '</b></td>';
          $html .= '</tr>';
          $html .= '</tbody>
          </table>';

          $this->render($html);
        }



        function detail_mutasi_hutang()
        {
          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $tgl1 = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));
          $stts_suplier = $this->input->get("stts_suplier");
          $suplier = $this->input->get("suplier");

          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan=3>
          <h3><b>DETAIL MUTASI HUTANG</b></h3>
          <b>Periode : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>
          <b>Supplier : ' . $stts_suplier . '</b>
          </td>
          <td colspan=2 style="text-align: right;">
          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
          <h4 class="red span1">' . getconfig("kota") . '</h4>
          </td>
          </tr>';

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td><b>Supplier</b></td>
          <td><b>Saldo Awal</b></td>
          <td><b>Debet</b></td>
          <td><b>Kredit</b></td>
          <td><b>Saldo Akhir</b></td>
          </tr>
          </thead>
          <tbody>';

          $kondisi = " AND ";
          if ($stts_suplier != "ALL") {
            $kondisi .= "SpANo='" . $suplier . "' AND ";
          }
          $kondisi .= " TRUE ";

          $q = "SELECT * from (
            SELECT 'BL ref BM' ket,0 d,SUM(b.DBLTotNet) k,a.BLTgl tgl,a.BLANo no,a.SpANo,d.SpNm
            FROM trbl a
            LEFT JOIN detbl b ON a.BLANo=b.BLANo
            LEFT JOIN mssupp d ON a.SpANo=d.SpANo
            where a.BLJnsRef='B'
            GROUP BY a.BLANo
            UNION ALL
            select 'Retur Jual',SUM(b.DRBHrgSatNet*b.DRBQty) d,0,a.RBTgl,a.RBANo,a.SpANo,d.SpNm from trretb a 
            left join detretb b on a.RBANo=b.RBANo
            LEFT JOIN mssupp d ON a.SpANo=d.SpANo
            UNION ALL
            select 'Pembayaran KB',sum(b.BKBRp),0,b.BKBTgl,b.BKBANo,a.SpANo,c.SpNm from trkb a
            left join byrkb b on a.KBANo=left(b.BKBANo,15)
            LEFT JOIN mssupp c ON a.SpANo=c.SpANo
            GROUP BY b.BKBANo
            ) tmp
          where tgl BETWEEN '$tgl1' and '$tgl2'
          $kondisi
          order by SpANo,tgl asc";

          $data = $this->db->query($q)->result();
          $id = '';
          $tot = 0;
          $saldo = 0;

          for ($i = 0; $i < count($data); $i++) {
            $row = $data[$i];
            if ($id != $row->SpANo) {

              $html .= '
              <tr class="bg-gray">
              <td colspan=5 class="text-left"><b>Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>
              </tr>';

              $id = $row->SpANo;
            }

            $saldo += $row->d;
            $saldo -= $row->k;

            $html .= '
            <tr>
            <td>' . tgl($row->tgl) . ' ' . $row->ket . ' ' . $row->no . '</td>
            <td>' . rp($row->d) . '</td>
            <td>' . rp($row->d) . '</td>
            <td>' . rp($row->k) . '</td>
            <td>' . rp($saldo) . '</td>
            </tr>';

            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";
            if ($row->SpANo != $next_id) {

              $html .= '
              <tr>
              <td colspan=3></td>
              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($saldo) . '</b></td>
              </tr>';

              $tot = 0;
            }
          }

          $html .=
          '</tbody>
          </table>';

          $this->render($html);
        }

        function detail_mutasi_hutang2()
        {
          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $tgl1 = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan=3>
          <h3><b>DETAIL MUTASI HUTANG</b></h3>
          <b>Periode : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>
          </td>
          <td colspan=2 style="text-align: right;">
          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
          <h4 class="red span1">' . getconfig("kota") . '</h4>
          </td>
          </tr>';

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td><b>Supplier</b></td>
          <td><b>Saldo Awal</b></td>
          <td><b>Debet</b></td>
          <td><b>Kredit</b></td>
          <td><b>Saldo Akhir</b></td>
          </tr>
          </thead>
          <tbody>';

          $q = "SELECT * from (
            SELECT 'BL ref BM' ket,0 d,SUM(b.DBLTotNet) k,a.BLTgl tgl,a.BLANo no,a.SpANo,d.SpNm
            FROM trbl a
            LEFT JOIN detbl b ON a.BLANo=b.BLANo
            LEFT JOIN mssupp d ON a.SpANo=d.SpANo
            where a.BLJnsRef='B'
            GROUP BY a.BLANo
            UNION ALL
            select 'Retur Jual',SUM(b.DRBHrgSatNet*b.DRBQty) d,0,a.RBTgl,a.RBANo,a.SpANo,d.SpNm from trretb a 
            left join detretb b on a.RBANo=b.RBANo
            LEFT JOIN mssupp d ON a.SpANo=d.SpANo
            UNION ALL
            select 'Pembayaran KB',sum(b.BKBRp),0,b.BKBTgl,b.BKBANo,a.SpANo,c.SpNm from trkb a
            left join byrkb b on a.KBANo=left(b.BKBANo,15)
            LEFT JOIN mssupp c ON a.SpANo=c.SpANo
            GROUP BY b.BKBANo
            ) tmp
          where tgl BETWEEN '$tgl1' and '$tgl2'
          order by SpANo,tgl asc";

          $data = $this->db->query($q)->result();
          $id = '';
          $tot = 0;
          $saldo = 0;

          for ($i = 0; $i < count($data); $i++) {
            $row = $data[$i];
            if ($id != $row->SpANo) {

              $html .= '
              <tr class="bg-gray">
              <td colspan=5 class="text-left"><b>Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>
              </tr>';

              $id = $row->SpANo;
            }

            $saldo += $row->d;
            $saldo -= $row->k;

            $html .= '
            <tr>
            <td>' . tgl($row->tgl) . ' ' . $row->ket . ' ' . $row->no . '</td>
            <td>' . rp($row->d) . '</td>
            <td>' . rp($row->d) . '</td>
            <td>' . rp($row->k) . '</td>
            <td>' . rp($saldo) . '</td>
            </tr>';

            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";
            if ($row->SpANo != $next_id) {

              $html .= '
              <tr>
              <td colspan=3></td>
              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($saldo) . '</b></td>
              </tr>';

              $tot = 0;
            }
          }

          $html .=
          '</tbody>
          </table>';

          $this->render($html);
        }

        function bb_hutang()
        {
          $tgl1 = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <td colspan="7" style="border-bottom: 1px solid #000;">
          <center>
          <h2 class="span1 red"><strong>' . getconfig("nmpt") . '</strong></h2>
          <b class="red">' . getconfig("kota") . '</b>
          <h2 class="span1"><strong>BUKU BANTU HUTANG</strong></h2>
          <h3 class="span1"><strong>Tanggal: ' . tgl($tgl1) . ' s.d. ' . tgl($tgl2) . '</strong></h3>
          </center>
          </td>';

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td class="text-center"><b>Tanggal</b></td>
          <td class="text-center"><b>Keterangan</b></td>
          <td class="text-center"><b>Ref</b></td>
          <td class="text-center"><b>Debet</b></td>
          <td class="text-center"><b>Kredit</b></td>
          <td class="text-right"><b>Saldo</b></td>
          </tr>
          </thead>
          <tbody>';


          $q = "SELECT * from (SELECT '1'urutan,'POSTING PO' ket,A.JoANo,a.JoTgl,DJoSaldoD d,DJoSaldoK k,b.AcPKd,c.AcPNm,d.SpNm,d.SpANo from trjuoto a 
            inner JOIN detjuoto b on a.JoANo=b.JoANo
            INNER JOIN msaccper c on c.AcPKd=b.AcPKd
            INNER join trbl ref on ref.BLANo=a.JoANo
            INNER join mssupp d on d.SpANo=ref.SpANo
            where b.AcPKd='3010000100' and a.JoTgl BETWEEN '$tgl1' and '$tgl2'
            union all
            SELECT '2' urutan,'PEMBAYARAN' ket,A.JoANo,a.JoTgl,DJoSaldoD d,DJoSaldoK k,b.AcPKd,c.AcPNm,d.SpNm,d.SpANo from trjuoto a 
            inner JOIN detjuoto b on a.JoANo=b.JoANo
            INNER JOIN msaccper c on c.AcPKd=b.AcPKd and b.AcPKd='3010000100'
            left join byrkb k on k.BKBANo=a.JoANo
            INNER JOIN trkb e on left(k.BKBANo,15)=e.KBANo
            INNER join mssupp d on d.SpANo=e.SpANo
            where a.JoTgl BETWEEN '$tgl1' and '$tgl2') a ORDER BY SpANo,urutan asc";

          $data = $this->db->query($q)->result();
          $id = '';
          $tot = 0;
          $saldo = 0;

          for ($i = 0; $i < count($data); $i++) {
            $row = $data[$i];
            if ($id != $row->SpANo) {
              $html .= '
              <tr class="bg-gray">
              <td colspan=6 class="text-left"><b>Supplier : ' . $row->SpANo . ' ' . $row->SpNm . '</b></td>
              </tr>';
              $id = $row->SpANo;

              $saldo_awal = $this->db->query("SELECT 'SALDO AWAL' ket,A.JoANo,a.JoTgl,DJoSaldoD d,DJoSaldoK k,b.AcPKd,c.AcPNm,d.SpNm,d.SpANo from trjuoto a 
                inner JOIN detjuoto b on a.JoANo=b.JoANo
                INNER JOIN msaccper c on c.AcPKd=b.AcPKd
                INNER join trbl ref on ref.BLANo=a.JoANo
                INNER join mssupp d on d.SpANo=ref.SpANo
                where b.AcPKd='3010000100' and a.JoTgl<$tgl1 and ref.SpANo='".$row->SpANo."'")->row()->k;

              $html .= '
              <tr>
              <td>'.$this->input->get("tgl1").'</td>
              <td colspan=4>SALDO AWAL</td>
              <td class="text-right">' . rp($saldo_awal) . '</td>
              </tr>';
            }

            $saldo += $row->k;
            $saldo -= $row->d;

            $html .= '
            <tr>
            <td>' . tgl($row->JoTgl) . '</td>
            <td>' . $row->ket . '</td>
            <td>' . $row->JoANo . '</td>
            <td>' . rp($row->d) . '</td>
            <td>' . rp($row->k) . '</td>
            <td class="text-right">' . rp($saldo_awal+$saldo) . '</td>
            </tr>';

            $next_id = isset($data[$i + 1]->SpANo) ? $data[$i + 1]->SpANo : "";
            if ($row->SpANo != $next_id) {

              $html .= '
              <tr>
              <td colspan=3></td>
              <td colspan=3 class="garis-atas text-right"><b>Saldo  : ' . rp($saldo) . '</b></td>
              </tr>';
              $tot += $saldo;
            }
          }

          $html .= '
          <tr>
          <td colspan=3></td>
          <td colspan=3 class="garis-atas text-right"><b>Total : ' . rp($tot) . '</b></td>
          </tr>';

          $html .=
          '</tbody>
          </table>';

          $this->render($html);
        }

        function bb_piutang()
        {
          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $tgl1 = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <td colspan="7" style="border-bottom: 1px solid #000;">
          <center>
          <h2 class="span1 red"><strong>' . getconfig("nmpt") . '</strong></h2>
          <b class="red">' . getconfig("kota") . '</b>
          <h2 class="span1"><strong>BUKU BANTU PIUTANG</strong></h2>
          <h3 class="span1"><strong>Tanggal: ' . tgl($tgl1) . ' s.d. ' . tgl($tgl2) . '</strong></h3>
          </center>
          </td>';

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td class="text-center"><b>Tanggal</b></td>
          <td class="text-center"><b>Keterangan</b></td>
          <td class="text-center"><b>Ref</b></td>
          <td class="text-center"><b>Debet</b></td>
          <td class="text-center"><b>Kredit</b></td>
          <td class="text-right"><b>Saldo</b></td>
          </tr>
          </thead>
          <tbody>';

          $q = "SELECT * from (
            SELECT 'SO Penjualan' ket,SUM(b.DSOHrgSatNet * b.DSOQty) d,0 k,a.SOTgl tgl,a.SOANo no,a.CsANo,a.SOCsNm
            FROM trso a
            LEFT JOIN detso b ON a.SOANo=b.SOANo
    -- LEFT JOIN mscust d ON a.CsANo=d.CsANo
    where a.SOTipe='K'
    GROUP BY a.SOANo
    UNION ALL
    select 'Retur Beli',SUM(b.DRBHrgSatNet*b.DRBQty) k,0,a.RBTgl,a.RBANo,a.SpANo,d.SpNm 
    FROM trretb a 
    left join detretb b on a.RBANo=b.RBANo
    LEFT JOIN mssupp d ON a.SpANo=d.SpANo
    UNION ALL
    select 'Pembayaran SO',0,sum(b.BSORp),b.BSOTgl,b.BSOANo,a.CsANo,a.SOCsNm 
    FROM trso a
    left join byrso b on a.SOANo=left(b.BSOANo,15)
    -- LEFT JOIN mscust c ON a.CsANo=c.CsANo
    GROUP BY b.BSOANo
    ) tmp
          where tgl BETWEEN '$tgl1' and '$tgl2'
          order by CsANo,tgl asc";

          $data = $this->db->query($q)->result();
          $id = '';
          $tot = 0;
          $saldo = 0;

          for ($i = 0; $i < count($data); $i++) {
            $row = $data[$i];
            if ($id != $row->CsANo) {

              $html .= '
              <tr class="bg-gray">
              <td colspan=6 class="text-left"><b>Customer : ' . $row->CsANo . ' ' . $row->SOCsNm . '</b></td>
              </tr>';

              $id = $row->CsANo;
            }

            $saldo += $row->d;
            $saldo -= $row->k;

            $html .= '
            <tr>
            <td>' . tgl($row->tgl) . '</td>
            <td>' . $row->ket . '</td>
            <td>' . $row->no . '</td>
            <td>' . rp($row->d) . '</td>
            <td>' . rp($row->k) . '</td>
            <td class="text-right">' . rp($saldo) . '</td>
            </tr>';

            $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";
            if ($row->CsANo != $next_id) {

              $html .= '
              <tr>
              <td colspan=3></td>
              <td colspan=3 class="garis-atas text-right"><b>Total  : ' . rp($saldo) . '</b></td>
              </tr>';

              $tot = 0;
            }
          }

          $html .=
          '</tbody>
          </table>';

          $this->render($html);
        }



        function rekap_mutasi_hutang()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $stts_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h3><b>REKAP MUTASI HUTANG</b></h3>

          <b>Periode : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b><br>

          <b>Supplier : ' . $stts_suplier . '</b>

          </td>

          <td colspan=2 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>';



          $html .= '

          <tr class="garis-atas garis-bawah">

          <td><b>Supplier</b></td>

          <td><b>Saldo Awal</b></td>

          <td><b>Debet</b></td>

          <td><b>Kredit</b></td>

          <td><b>Saldo Akhir</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";

          if ($stts_suplier != "ALL") {

            $kondisi .= "SpANo='" . $suplier . "' AND ";
          }

          $kondisi .= " TRUE ";



          $q = "SELECT * from (

            SELECT 'BL ref BM' ket,0 d,SUM(b.DBLTotNet) k,a.BLTgl tgl,a.BLANo no,a.SpANo,d.SpNm

            FROM trbl a

            LEFT JOIN detbl b ON a.BLANo=b.BLANo

            LEFT JOIN mssupp d ON a.SpANo=d.SpANo

            where a.BLJnsRef='B'

            GROUP BY a.BLANo

            UNION ALL

            select 'Retur Jual',SUM(b.DRBHrgSatNet*b.DRBQty) d,0,a.RBTgl,a.RBANo,a.SpANo,d.SpNm from trretb a 

            left join detretb b on a.RBANo=b.RBANo

            LEFT JOIN mssupp d ON a.SpANo=d.SpANo

            UNION ALL

            select 'Pembayaran KB',sum(b.BKBRp),0,b.BKBTgl,b.BKBANo,a.SpANo,c.SpNm from trkb a

            left join byrkb b on a.KBANo=left(b.BKBANo,15)

            LEFT JOIN mssupp c ON a.SpANo=c.SpANo

            GROUP BY b.BKBANo

            ) tmp

          where tgl BETWEEN '$tgl1' and '$tgl2'

          $kondisi

          group by SpANo

          order by SpANo,tgl asc";



          $data = $this->db->query($q)->result();

          $id = '';
          $saldo = 0;
          $saldok = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            $saldo += $row->d;

            $saldok += $row->k;

            $html .= '

            <tr>

            <td>' . $row->SpANo . ' ' . $row->SpNm . '</td>

            <td>0</td>

            <td>' . rp($row->d) . '</td>

            <td>' . rp($row->k) . '</td>

            <td>' . rp($row->d - $row->k) . '</td>

            </tr>';
          }



          $html .= '

          <tr>

          <td colspan=2></td>

          <td class="garis-atas text-right"><b>Total  : ' . rp($saldo) . '</b></td>

          <td class="garis-atas text-right"><b>' . rp($saldok) . '</b></td>

          <td class="garis-atas text-right"><b>' . rp($saldo - $saldok) . '</b></td>

          </tr>';

          $html .= '</tbody>

          </table>';



          $this->render($html);
        }



        function detail_perubahan_hpp()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $stts_bl = $this->input->get("stts_bl");

          $stts_ktg = $this->input->get("stts_ktg");

          $kat = $this->input->get("ktg");

          $stts_jns = $this->input->get("stts_jns");

          $jns = $this->input->get("jns");

          $stts_mrk = $this->input->get("stts_mrk");

          $merk = $this->input->get("mrk");

          $stts_produk = $this->input->get("stts_produk");

          $produk = $this->input->get("produk");

          $stts_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h4><b>LAPORAN PERUBAHAN HPP</b></h4>

          <b>Periode : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b>

          </td>

          <td colspan=8 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>';



          $html .= '

          <tr class="garis-atas garis-bawah">

          <td><b>Kode</b></td>

          <td><b>produk</b></td>

          <td><b>Qty</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";

          if ($stts_suplier != "ALL") {

            $kondisi .= "d.SpANo='" . $suplier . "' AND ";
          }

          if ($stts_produk != "ALL") {

            $kondisi .= "t.PdANo='" . $produk . "' AND ";
          }

          $kondisi .= " TRUE ";



          $periode = substr(tgl_convert($this->input->get("tgl1")), 0, 6);



          $q = "SELECT '$periode', a.PdANo, (DBLQty) qty, e.BLANo,

          (DBLTotNet), (DBLQty) 

          FROM msprod a 

          LEFT JOIN mspdhrg b ON a.PdANo=b.PdANo

          INNER JOIN (

            SELECT c.BLANo BLANo, d.PdANo, d.DBLQty, d.DBLTotAdj, d.DBLTotNet FROM trbl c 

            LEFT JOIN detbl d on c.BLANo=d.BLANo 

            WHERE LEFT(c.BLTgl,6) <= '$periode'

            UNION ALL

            SELECT f.biano BLANo, g.PdANo, g.DBiQty, g.DBiTotAdj, g.DBiTotNet FROM trblkonsy f 

            LEFT JOIN detblkonsy g on f.BiANo=g.BiANo 

            WHERE LEFT(f.BiTgl,6) <= '$periode'

            ) e ON a.PdANo=e.PdANo

          WHERE a.PdJasa='N' ";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->PdANo) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=7 class="text-left"><b>Supplier : ' . $row->PdANo . ' ' . $row->PdANo . '</b></td>

              </tr>';

              $id = $row->PdANo;
            }



            $html .= '

            <tr>

            <td>' . $row->PdANo . '</td>

            <td>' . $row->PdANo . '</td>

            <td>' . $row->qty . '</td>

            <td>' . $row->qty . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->PdANo) ? $data[$i + 1]->PdANo : "";

            $tot += $row->qty;

            if ($row->PdANo != $next_id) {

              $total += $tot;

              $html .= '

              <tr>

              <td colspan=5></td>

              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>

              </tr>';

              $tot = 0;
            }
          }



          $html .= '</tbody>

          </table>';



          $this->render($html);
        }

        function rekap_perubahan_hpp()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $stts_bl = $this->input->get("stts_bl");

          $stts_ktg = $this->input->get("stts_ktg");

          $kat = $this->input->get("ktg");

          $stts_jns = $this->input->get("stts_jns");

          $jns = $this->input->get("jns");

          $stts_mrk = $this->input->get("stts_mrk");

          $merk = $this->input->get("mrk");

          $stts_produk = $this->input->get("stts_produk");

          $produk = $this->input->get("produk");

          $stts_suplier = $this->input->get("stts_suplier");

          $suplier = $this->input->get("suplier");



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h4><b>LAPORAN PERUBAHAN HPPL</b></h4>

          <b>Periode : ' . tgl($tgl1) . ' - ' . tgl($tgl2) . '</b>

          </td>

          <td colspan=8 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>';



          $html .= '

          <tr class="garis-atas garis-bawah">

          <td><b>Kode</b></td>

          <td><b>produk</b></td>

          <td><b>Qty</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";

          if ($stts_suplier != "ALL") {

            $kondisi .= "d.SpANo='" . $suplier . "' AND ";
          }

          if ($stts_produk != "ALL") {

            $kondisi .= "t.PdANo='" . $produk . "' AND ";
          }

          $kondisi .= " TRUE ";



          $periode = substr(tgl_convert($this->input->get("tgl1")), 0, 6);



          $q = "SELECT '$periode', a.PdANo, (DBLQty) qty, e.BLANo,

          (DBLTotNet), (DBLQty) 

          FROM msprod a 

          LEFT JOIN mspdhrg b ON a.PdANo=b.PdANo

          INNER JOIN (

            SELECT c.BLANo BLANo, d.PdANo, d.DBLQty, d.DBLTotAdj, d.DBLTotNet FROM trbl c 

            LEFT JOIN detbl d on c.BLANo=d.BLANo 

            WHERE LEFT(c.BLTgl,6) <= '$periode'

            UNION ALL

            SELECT f.biano BLANo, g.PdANo, g.DBiQty, g.DBiTotAdj, g.DBiTotNet FROM trblkonsy f 

            LEFT JOIN detblkonsy g on f.BiANo=g.BiANo 

            WHERE LEFT(f.BiTgl,6) <= '$periode'

            ) e ON a.PdANo=e.PdANo

          WHERE a.PdJasa='N' ";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->PdANo) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=7 class="text-left"><b>Supplier : ' . $row->PdANo . ' ' . $row->PdANo . '</b></td>

              </tr>';

              $id = $row->PdANo;
            }



            $html .= '

            <tr>

            <td>' . $row->PdANo . '</td>

            <td>' . $row->PdANo . '</td>

            <td>' . $row->qty . '</td>

            <td>' . $row->qty . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->PdANo) ? $data[$i + 1]->PdANo : "";

            $tot += $row->qty;

            if ($row->PdANo != $next_id) {

              $total += $tot;

              $html .= '

              <tr>

              <td colspan=5></td>

              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>

              </tr>';

              $tot = 0;
            }
          }



          $html .= '</tbody>

          </table>';



          $this->render($html);
        }



  // penjualan

        function cek_tagihan_customer()
        {

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $tgl = tgl_convert($this->input->get("tgl_tempo"));

          $CsANo = $this->input->get("CsANo");

          $lunas = $this->input->get("lunas");

          $cus = $this->db->query("select * from mscust where CsANo='" . $CsANo . "'")->row();



          $kondisi = " AND ";

          if ($lunas != "all") {

            $kondisi .= "IF(a.SOValue <= a.SOTotByr, 'Y','N') ='" . $lunas . "' AND";
          }

          $kondisi .= " TRUE ";



          $SOdata = $this->db->query("select *,c.CsNm,c.CsAlmt from trso a

            left join mscust c on c.CsANo=a.CsANo

            left join mssales s on a.SOSales=s.SaANo

            where c.CsANo='" . $CsANo . "'

            and a.SOTgl between '" . $tgl1 . "' and '" . $tgl2 . "' 

            $kondisi");



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3 style="text-align: left;">

          <h2 class="span1">TAGIHAN CUSTOMER</h2>

          </td>

          <td colspan=3 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>  

          <tr>

          <td colspan=3 style="border: 1px #000 solid;padding: 5px;">

          Kepada Yth.<br>

          <b class="span1 font14">

          ' . $cus->CsANo . ' - ' . $cus->CsNm . '<br>

          ' . $cus->CsAlmt . '<br><br>

          Telp . ' . $cus->CsTelp . '

          </b>

          </td>

          <td colspan=3>

          <b class="span1 font14">Periode : ' . tgl($tgl1) . ' s.d. ' . tgl($tgl2) . '</b> <br>

          <b class="span1 font14">Jatuh Tempo : ' . tgl($tgl) . '</b>

          </td>

          </tr>



          <tr class="garis-atas garis-bawah">

          <td><b>Tanggal SO</b></td>

          <td><b>Tgl Finalize</b></td>

          <td><b>No Transaksi</b></td>

          <td><b>Total</b></td>

          <td><b>Dibayar</b></td>

          <td><b>Sisa</b></td>

          </tr>

          </thead>

          <tbody>';

          $i = 0;
          $total = 0;

          foreach ($SOdata->result() as $row) {

            $sisa = $row->SOValue - $row->SOTotByr;

            $html .= '

            <tr>

            <td>' . tgl($row->SOTgl) . '</td>

            <td>' . tgl($row->SOTglFnlz) . '</td>

            <td>' . $row->SOANo . '</td>

            <td>' . rp($row->SOValue) . '</td>

            <td>' . rp($row->SOTotByr) . '</td>

            <td>' . rp($sisa) . '</td>

            </tr>';

            $total += $row->SOValue;
          }

          for ($j = $i; $j < 7; $j++) {

            $html .= '<tr><td colspan="6">&nbsp;</td></tr>';
          }

          $html .= '<tr class="garis-atas">

          <td colspan=4 style="text-align:center"><b>MOHON DIBAYARKAN SESUAI TANGGAL JATUH TEMPO <BR> CUSTOMER CARE  087837378889, 0274 622003</b></td>

          <td class="garis-BAWAH" colspan=2><b style="text-align:right">Total : ' . rp($total) . '</b></td>

          </tr>

          <tr>

          <td colspan=4></td>

          <td colspan=2><b style="text-align:right"><b>YOGYAKARTA, ' . date('d/m/Y') . '</b></td>

          </tr>';



          $html .= '

          <tr>

          <td align="center" width="20%">

          Dibuat Oleh<br><br><br><br><br>

          ( _____________ )<br>

          AR



          </td>

          <td align="center" width="20%">

          Diketahui Oleh<br><br><br><br><br>

          ( _____________ )<br>

          ACC



          </td>

          <td align="center" width="20%">

          <br><br><br><br><br>

          ( _____________ )<br><br>



          </td>

          <td align="center" width="20%">

          <br><br><br><br><br>

          ( _____________ )<br><br>



          </td>

          <td align="center" width="20%">

          Diterima Oleh<br><br><br><br><br><br>

          ( _____________ )<br>

          CUSTOMER



          </td>

          </tr>';



          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function umur_piutang($page = null)
        {

          $pg = $page == '0' ? '1' : $page;

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl = tgl_convert($this->input->get('tgltempo'));

          $html = '

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN UMUR PIUTANG</b></h3>

          <h5 class="span2">Tanggal : ' . $tgl . ' S/D ' . $this->input->get('tgl2') . '</h5>

          <h5 class="span2"> </h5>

          <h5 class="span2"></h5>

          </div>

          <div class="right">

          <p class="span1">[' . $user->UsrNm . ', ' . date('d/m/Y H:i') . '] hal. ' . $pg . '</p>

          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>Tgl Finalize</b></td>

          <td><b>#SO</b></td>

          <td><b>Tipe</b></td>

          <td><b>Total Penjualan</b></td>

          <td><b>Sisa Pembayaran</b></td>

          <td class="center"><b>0-30</b></td>

          <td class="center"><b>31-60</b></td>

          <td class="center"><b>61-90</b></td>

          <td class="center"><b>91-120</b></td>

          <td class="center"><b> > 120</b></td>

          </tr>

          </thead>

          <tbody>';



          $so = "SELECT a.SOANo, a.SOTipe, a.CsANo, a.SOCsNm, b.CsNm, a.SOTglFnlz, a.SOValue, a.SOTotByr, ROUND(a.SOValue-a.SOTotByr,2) sisa,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)<30,ROUND(a.SOValue-a.SOTotByr,2),0) tiga,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=30 && DATEDIFF(DATE(NOW()),a.SOTglFnlz)<60,ROUND(a.SOValue-a.SOTotByr,2),0) enam,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=60 && DATEDIFF(DATE(NOW()),a.SOTglFnlz)<90,ROUND(a.SOValue-a.SOTotByr,2),0) sembilan,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=90 && DATEDIFF(DATE(NOW()),a.SOTglFnlz)<120,ROUND(a.SOValue-a.SOTotByr,2),0) satudua,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=120,ROUND(a.SOValue-a.SOTotByr,2),0) lebih120hr

          FROM trso a

          LEFT JOIN mscust b ON a.CsANo=b.CsANo

          WHERE a.SOTotByr<a.SOValue AND a.SOTglFnlz<>''

          ORDER BY a.CsANo ASC, a.SOCsNm ASC";



          $data = $this->db->query($so)->result();

          $id = '-';

          $t1 = 0;
          $t2 = 0;
          $t3 = 0;
          $t4 = 0;
          $t5 = 0;
          $t6 = 0;
          $t7 = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->CsANo) {

              $html .= '

              <tr class="garis-atas bg-gray">

              <td colspan=10 class="text-left"><b>Customer : ' . $row->CsANo . ' - ' . $row->CsNm . '</b></td>

              </tr>';

              $id = $row->CsANo;

              $t1 = 0;
              $t2 = 0;
              $t3 = 0;
              $t4 = 0;
              $t5 = 0;
              $t6 = 0;
              $t7 = 0;
            }



            $sisa = $row->SOValue - $row->SOTotByr;

            $html .= '

            <tr>

            <td>' . tgl($row->SOTglFnlz) . '</td>

            <td>' . $row->SOANo . '</td>

            <td class="center">' . $row->SOTipe . '</td>

            <td class="right">' . rp($row->SOValue) . '</td>

            <td class="right">' . rp($sisa) . '</td>

            <td class="right">' . rp($row->tiga) . '</td>

            <td class="right">' . rp($row->enam) . '</td>

            <td class="right">' . rp($row->sembilan) . '</td>

            <td class="right">' . rp($row->satudua) . '</td>

            <td class="right">' . rp($row->lebih120hr) . '</td>

            </tr>';

            $t1 += $row->SOValue;

            $t2 += $sisa;

            $t3 += $row->tiga;

            $t4 += $row->enam;

            $t5 += $row->sembilan;

            $t6 += $row->satudua;

            $t7 += $row->lebih120hr;



            $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";

            if ($row->CsANo != $next_id) {

              $html .= '

              <tr class="garis-atas bg-gray">

              <td colspan=3><b>TOTAL</b></td>

              <td class="right">' . rp($t1) . '</td>

              <td class="right">' . rp($t2) . '</td>

              <td class="right">' . rp($t3) . '</td>

              <td class="right">' . rp($t4) . '</td>

              <td class="right">' . rp($t5) . '</td>

              <td class="right">' . rp($t6) . '</td>

              <td class="right">' . rp($t7) . '</td>

              </tr>';

              $html .= '

              <tr class="garis-atas">

              <td colspan=10>&nbsp;</td>

              </tr>';
            }
          }

          $html .= '

          </tbody>

          </table>';



          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function prog_pemb_cust($page = null)
        {

          $pg   = $page == '0' ? '1' : $page;

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl  = tgl_convert($this->input->get('tgltempo'));

          $html = '

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN PROGRESS PEMBAYARAN CUSTOMER</b></h3>

          <h5 class="span2">Tanggal : ' . $tgl . ' S/D ' . $this->input->get('tgl2') . '</h5>

          <h5 class="span2"> </h5>

          <h5 class="span2"></h5>

          </div>

          <div class="right">

          <p class="span1">[' . $user->UsrNm . ', ' . date('d/m/Y H:i') . '] hal. ' . $pg . '</p>

          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td class="center" rowspan="3"><b>Tgl SO</b></td>

          <td class="center" rowspan="3"><b>No.SO</b></td>

          <td class="center" rowspan="3"><b>Finalize</b></td>

          <td class="center" rowspan="3"><b>JT</b></td>

          <td class="center" rowspan="2"><b>Saldo</b></td>

          <td class="center"><b>Total</b></td>

          <td class="center" colspan="6"><b>RECORD PEMBAYARAN</b></td>

          <td class="center" rowspan="2"><b>Saldo</b></td>

          <td class="center" rowspan="3"><b>Keterangan</b></td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td class="center"><b>Transaksi</b></td>

          <td class="center" rowspan="2"><b>0-30 Hari</b></td>

          <td class="center" colspan="4"><b>31-60 Hari</b></td>

          <td class="center" rowspan="2"><b>61-90 Hari</b></td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td class="center"><b>Per xxxx</b></td>

          <td class="center"><b>xxxxx</b></td>

          <td class="center"><b>Minggu I</b></td>

          <td class="center"><b>Minggu II</b></td>

          <td class="center"><b>Minggu III</b></td>

          <td class="center"><b>Minggu IV</b></td>

          <td class="center"><b>Per xxxx</b></td>

          </tr>

          </thead>

          <tbody>';



          $so = "SELECT a.SOANo, a.SOTipe, a.CsANo, a.SOCsNm, b.CsNm, a.SOTgl, a.SOTglFnlz, a.SOValue, a.SOTotByr, ROUND(a.SOValue-a.SOTotByr,2) sisa,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)<30,ROUND(a.SOValue-a.SOTotByr,2),0) tiga,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=30 && DATEDIFF(DATE(NOW()),a.SOTglFnlz)<60,ROUND(a.SOValue-a.SOTotByr,2),0) enam,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=60 && DATEDIFF(DATE(NOW()),a.SOTglFnlz)<90,ROUND(a.SOValue-a.SOTotByr,2),0) sembilan,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=90 && DATEDIFF(DATE(NOW()),a.SOTglFnlz)<120,ROUND(a.SOValue-a.SOTotByr,2),0) satudua,

          IF(DATEDIFF(DATE(NOW()),a.SOTglFnlz)>=120,ROUND(a.SOValue-a.SOTotByr,2),0) lebih120hr

          FROM trso a

          LEFT JOIN mscust b ON a.CsANo=b.CsANo

          WHERE a.SOTotByr<a.SOValue AND a.SOTglFnlz<>''

          ORDER BY a.CsANo ASC, a.SOCsNm ASC";



          $data = $this->db->query($so)->result();

          $id = '-';

          $t1 = 0;
          $t2 = 0;
          $t3 = 0;
          $t4 = 0;
          $t5 = 0;
          $t6 = 0;
          $t7 = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->CsANo) {

              $html .= '

              <tr class="garis-atas bg-gray">

              <td colspan=14 class="text-left"><b>' . $row->CsNm . '</b></td>

              </tr>';

              $id = $row->CsANo;

              $t1 = 0;
              $t2 = 0;
              $t3 = 0;
              $t4 = 0;
              $t5 = 0;
              $t6 = 0;
              $t7 = 0;
            }



            $sisa = $row->SOValue - $row->SOTotByr;

            $html .= '

            <tr>

            <td>' . tgl($row->SOTgl) . '</td>

            <td>' . $row->SOANo . '</td>

            <td>' . tgl($row->SOTglFnlz) . '</td>

            <td></td>

            <td class="center"></td>

            <td class="right">' . rp($row->SOValue) . '</td>

            <td class="right">' . rp($sisa) . '</td>

            <td class="right">' . rp($row->tiga) . '</td>

            <td class="right">' . rp($row->enam) . '</td>

            <td class="right">' . rp($row->sembilan) . '</td>

            <td class="right">' . rp($row->satudua) . '</td>

            <td class="right">' . rp($row->lebih120hr) . '</td>

            </tr>';

            $t1 += $row->SOValue;

            $t2 += $sisa;

            $t3 += $row->tiga;

            $t4 += $row->enam;

            $t5 += $row->sembilan;

            $t6 += $row->satudua;

            $t7 += $row->lebih120hr;



            $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";

            if ($row->CsANo != $next_id) {

              $html .= '

              <tr class="garis-atas bg-gray">

              <td colspan=3><b>TOTAL</b></td>

              <td class="right">' . rp($t1) . '</td>

              <td class="right">' . rp($t2) . '</td>

              <td class="right">' . rp($t3) . '</td>

              <td class="right">' . rp($t4) . '</td>

              <td class="right">' . rp($t5) . '</td>

              <td class="right">' . rp($t6) . '</td>

              <td class="right">' . rp($t7) . '</td>

              </tr>';

              $html .= '

              <tr class="garis-atas">

              <td colspan=10>&nbsp;</td>

              </tr>';
            }
          }

          $html .= '

          </tbody>

          </table>';



          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function cust_tukangutang($page = null)
        {

          $pg = $page == '0' ? '1' : $page;

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl = tgl_convert($this->input->get('tgltempo'));

          $html = '

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN KATEGORI CUSTOMER BERDASARKAN UMUR PIUTANG</b></h3>

          <h5 class="span2">Tanggal : ' . $tgl . ' S/D ' . $this->input->get('tgl2') . '</h5>

          <h5 class="span2"> </h5>

          <h5 class="span2"></h5>

          </div>

          <div class="right">

          <p class="span1">[' . $user->UsrNm . ', ' . date('d/m/Y H:i') . '] hal. ' . $pg . '</p>

          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>Kode</b></td>

          <td><b>Nama Customer</b></td>

          <td class="center"><b>No. Member</b></td>

          <td><b>CP</b></td>

          <td><b>Rata2 Umr Pituang</b></td>

          <td class="center"><b>Kategori</b></td>

          </tr>

          </thead>

          <tbody>';



          $so = "select *, avg(a.jmlhr) rt from (

          select a.csano, a.csmbno, a.csnm, a.cscp, b.soano, b.sovalue, b.sototbyr,

          max(c.bsotgl) tglbyr, b.sotglfnlz, (datediff(max(c.bsotgl),b.sotglfnlz)) jmlhr from mscust a

          inner join trso b on a.csano=b.csano

          inner join byrso c on b.soano=left(c.bsoano,15)

          group by soano) a

          GROUP BY a.CsNm

          order by rt desc";



          $data = $this->db->query($so)->result();

          $id = '-';

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            $ktg = "LANCAR";

            if ($row->rt > 60) {

              $ktg = "TIDAK LANCAR";
            } else if ($row->rt > 30) {

              $ktg = "KURANG LANCAR";
            }

            $html .= '

            <tr>

            <td class="center">' . $row->csano . '</td>

            <td>' . $row->csnm . '</td>

            <td class="center">' . $row->csmbno . '</td>

            <td >' . ($row->cscp) . '</td>

            <td class="center">' . round($row->rt) . ' Hari</td>

            <td class="center">' . ($ktg) . '</td>

            </tr>';
          }

          $html .= '

          </tbody>

          </table>';



          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }





        function transfer_masuk($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgltf1 = tgl_convert($this->input->get('tgltf1'));

          $tgltf2 = tgl_convert($this->input->get('tgltf2'));

          $tgltf_cek = $this->input->get('tgltf_cek');

          $used = $this->input->get('used');

          $sisa = $this->input->get('sisa');



          $html = '

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN TRANSFER MASUK</b></h3>

          <b class="span2">Tanggal Transfer: ' . $tgltf_cek . ',(' . tgl($tgltf1) . ' S/D ' . tgl($tgltf2) . ')</b><br>

          <b class="span2">Pengunaan : ' . $used . '</b><br>

          <b class="span2">Sisa Value : ' . $sisa . '</b>

          </div>

          <div class="right">

          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>TGL Transfer</b></td>

          <td><b>No. Transfer</b></td>

          <td><b>bank Rekanan</b></td>

          <td><b>Keterangan</b></td>

          <td><b>Sisa Value </b></td>

          <td><b>Nominal</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";
          $having = "";



          if ($used == ">=0") {

            $kondisi .= "t.TfUsed>=0 and ";
          } else if ($used == ">0") {

            $kondisi .= "t.TfUsed>0 and ";
          } else if ($used == "=0") {

            $kondisi .= "t.TfUsed=0 and ";
          }



          if ($sisa == ">=0") {

            $having .= "having IF((t.TfRp - t.TfUsed) >= 0, 'Y','N')='Y'";
          } else if ($sisa == ">0") {

            $having .= "having IF((t.TfRp - t.TfUsed) > 0, 'Y','N')='Y'";
          } else if ($sisa == "=0") {

            $having .= "having IF((t.TfRp - t.TfUsed) = 0, 'Y','N')='N'";
          }



          if ($tgltf_cek == "YA") {

            $kondisi .= "t.TfTgl between '" . $tgltf1 . "' AND '" . $tgltf2 . "' AND ";
          }

          $kondisi .= " TRUE";



          $poso = "SELECT b.BnNm,b.BnRek,b.BnANo,t.TfTgl,t.TfANo,t.TfKet,t.TfRp,t.TfNmBank,(t.TfRp - t.TfUsed) sisa,t.TfUsed FROM trtransfer t 

          LEFT JOIN msbank b ON t.BnANo=b.BnANo

          WHERE t.TfJns='M'

          $kondisi

          $having

          ORDER BY t.TfANo,t.TfTgl asc";



          $data = $this->db->query($poso)->result();

          $id = '';
          $stot = 0;
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];



            $total += $row->TfRp;



            if ($id != $row->BnANo) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=7 class="text-left"><b>Rekening Bank : ' . $row->BnANo . ' ' . $row->BnNm . ' ' . $row->BnRek . '</b></td>

              </tr>';

              $id = $row->BnANo;
            }

            $html .= '

            <tr>

            <td>' . tgl($row->TfTgl) . '</td>

            <td>' . $row->TfANo . '</td>

            <td>' . $row->TfNmBank . '</td>

            <td>' . $row->TfKet . '</td>

            <td>' . rp($row->sisa) . '</td>

            <td>' . rp($row->TfRp) . '</td>

            <td style="color:red">' . rp($total) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->BnANo) ? $data[$i + 1]->BnANo : "";

            $stot += $row->TfRp;

            if ($row->BnANo != $next_id) {

              $tot += $stot;

              $html .= '

              <tr>

              <td colspan=4></td>

              <td colspan=2 class="garis-atas text-right"><b>SUB Total  : ' . rp($stot) . '</b></td>

              <td></td>

              </tr>';

              $stot = 0;
            }
          }



          $html .= '

          <tr>

          <td colspan=4 class="garis-atas"></td>

          <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>

          <td></td>

          </tr>';



          $html .= '

          </tbody>

          </table>';

          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function transfer_keluar()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgltf1 = tgl_convert($this->input->get('tgltf1'));

          $tgltf2 = tgl_convert($this->input->get('tgltf2'));

          $tgltf_cek = $this->input->get('tgltf_cek');

          $used = $this->input->get('used');

          $sisa = $this->input->get('sisa');



          $html = '

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN TRANSFER KELUAR</b></h3>

          <h5 class="span2">Tanggal Transfer: ' . tgl($tgltf1) . ' S/D ' . tgl($tgltf2) . '</h5>

          <h5 class="span2">' . $tgltf_cek . '</h5>

          <h5 class="span2"></h5>

          </div>

          <div class="right">



          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>TGL Transfer</b></td>

          <td><b>No. Transfer</b></td>

          <td><b>bank Rekanan</b></td>

          <td><b>Keterangan</b></td>

          <td><b>Sisa Value </b></td>

          <td><b>Nominal</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";
          $having = "";



          if ($used == ">=0") {

            $kondisi .= "t.TfUsed>=0 and ";
          } else if ($used == ">0") {

            $kondisi .= "t.TfUsed>0 and ";
          } else if ($used == "=0") {

            $kondisi .= "t.TfUsed=0 and ";
          }





          if ($sisa == ">=0") {

            $having .= "having IF((t.TfRp - t.TfUsed) >= 0, 'Y','N')='Y'";
          } else if ($sisa == ">0") {

            $having .= "having IF((t.TfRp - t.TfUsed) > 0, 'Y','N')='Y'";
          } else if ($sisa == "=0") {

            $having .= "having IF((t.TfRp - t.TfUsed) = 0, 'Y','N')='N'";
          }



          if ($tgltf_cek == "YA") {

            $kondisi .= "t.TfTgl between '" . $tgltf1 . "' AND '" . $tgltf2 . "' AND ";
          }

          $kondisi .= " TRUE";



          $poso = "SELECT b.BnNm,b.BnRek,b.BnANo,t.TfTgl,t.TfANo,t.TfKet,t.TfRp,t.TfNmBank,(t.TfRp - t.TfUsed) sisa,t.TfUsed FROM trtransfer t 

          LEFT JOIN msbank b ON t.BnANo=b.BnANo

          WHERE t.TfJns='K'

          $kondisi

          $having

          ORDER BY t.TfANo DESC";



          $data = $this->db->query($poso)->result();

          $id = '';
          $stot = 0;
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];



            $total += $row->TfRp;



            if ($id != $row->BnANo) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=7 class="text-left"><b>Rekening Bank : ' . $row->BnANo . ' ' . $row->BnNm . ' ' . $row->BnRek . '</b></td>

              </tr>';

              $id = $row->BnANo;
            }

            $html .= '

            <tr>

            <td>' . tgl($row->TfTgl) . '</td>

            <td>' . $row->TfANo . '</td>

            <td>' . $row->TfNmBank . '</td>

            <td>' . $row->TfKet . '</td>

            <td>' . rp($row->sisa) . '</td>

            <td>' . rp($row->TfRp) . '</td>

            <td style="color:red">' . rp($total) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->BnANo) ? $data[$i + 1]->BnANo : "";

            $stot += $row->TfRp;

            if ($row->BnANo != $next_id) {

              $tot += $stot;

              $html .= '

              <tr>

              <td colspan=4></td>

              <td colspan=2 class="garis-atas text-right"><b>SUB Total  : ' . rp($stot) . '</b></td>

              <td></td>

              </tr>';

              $stot = 0;
            }
          }



          $html .= '

          <tr>

          <td colspan=4 class="garis-atas"></td>

          <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>

          <td></td>

          </tr>';



          $html .= '

          </tbody>

          </table>';

          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function giro_masuk($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgltempo1 = tgl_convert($this->input->get('tgltempo1'));

          $tgltempo2 = tgl_convert($this->input->get('tgltempo2'));

          $tgltr1 = tgl_convert($this->input->get('tgltr1'));

          $tgltr2 = tgl_convert($this->input->get('tgltr2'));

          $tgl_cair1 = tgl_convert($this->input->get('tgl_cair1'));

          $tgl_cair2 = tgl_convert($this->input->get('tgl_cair2'));

          $tgltmp_cek = $this->input->get('tgltmp_cek');

          $tgltr_cek = $this->input->get('tgltr_cek');

          $tglcair_cek = $this->input->get('tglcair_cek');

          $cair = $this->input->get('cair');

          $used = $this->input->get('used');

          $sisa = $this->input->get('sisa');

          $cek_bank = $this->input->get('cek_bank');

          $bank = $this->input->get('bank');

          $tgltrans = $tgltr_cek == "YA" ? "YA, " . tgl($tgltr1) . ' S/D ' . tgl($tgltr2) : "TIDAK";

          $tglcair = $tglcair_cek == "YA" ? "YA, " . tgl($tgl_cair1) . ' S/D ' . tgl($tgl_cair2) : "TIDAK";

          $tgltmp = $tgltmp_cek == "YA" ? "YA, " . tgl($tgltempo1) . ' S/D ' . tgl($tgltempo2) : "TIDAK";

          $stcair  = $cair == "" ? "SEMUA" : $cair;



          $html = '

          <div class="kiri" style="margin-bottom: 5px;width:50%">

          <h3 class="span1"><b>LAPORAN GIRO MASUK</b></h3>

          <b class="span2">Tanggal Transaksi: ' . $tgltrans . '</b><br>

          <b class="span2">Tanggal Cair: ' . $tglcair . ', Status Cair : ' . $stcair . '</b><br>

          <b class="span2">Tanggal Tempo: ' . $tgltmp . '</b><br>

          <b class="span2">Bank : ' . $cek_bank . '</b><br>

          <b class="span2">Digunakan : ' . $used . '</b><br>

          <b class="span2">Sisa : ' . $sisa . '</b><br>

          </div>

          <div class="right">



          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>No. Giro</b></td>

          <td><b>Bank</b></td>

          <td><b>Terima</b></td>

          <td><b>Jth Tempo</b></td>

          <td><b>Cair </b></td>

          <td><b>Bank Setor </b></td>

          <td><b>Sisa Value </b></td>

          <td><b>Nominal</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";
          $having = "";



          if ($used == ">=0") {

            $kondisi .= "t.GiUsed>=0 and ";
          } else if ($used == ">0") {

            $kondisi .= "t.GiUsed>0 and ";
          } else if ($used == "=0") {

            $kondisi .= "t.GiUsed=0 and ";
          }

          if ($sisa == ">=0") {

            $having .= "having IF((t.GiRp - t.GiUsed) >= 0, 'Y','N')='Y'";
          } else if ($sisa == ">0") {

            $having .= "having IF((t.GiRp - t.GiUsed) > 0, 'Y','N')='Y'";
          } else if ($sisa == "=0") {

            $having .= "having IF((t.GiRp - t.GiUsed) = 0, 'Y','N')='Y'";
          }



          if ($tgltr_cek == "YA") {

            $kondisi .= "t.GiTglTrans between '" . $tgltr1 . "' AND '" . $tgltr2 . "' AND ";
          }

          if ($cair == "Y") {

            $kondisi .= "t.GiTglCair<>'' and ";
          } else if ($cair == "N") {

            $kondisi .= "t.GiTglCair='' and ";
          }

          if ($tglcair_cek == "YA") {

            $kondisi .= "t.GiTglCair between '" . $tgl_cair1 . "' AND '" . $tgl_cair2 . "' AND ";
          }

          if ($tgltmp_cek == "YA") {

            $kondisi .= "t.GiTglTmpo between '" . $tgltempo1 . "' AND '" . $tgltempo2 . "' AND ";
          }

          if ($cek_bank != "ALL") {

            $kondisi .= "t.BnANo='" . $bank . "' AND ";
          }

          $kondisi .= " TRUE ";



          $poso = "SELECT t.GiUsed,t.GiNo,b.BnNm,b.BnRek,t.GiTglTrans,t.GiTglTmpo,t.GiTglCair,t.GiNmBank,t.GiRp,(t.GiRp-t.GiUsed) sisa FROM trgiro t 

          LEFT JOIN msbank b ON t.BnANo=b.BnANo

          WHERE t.GiJns='M'

          $kondisi

          $having

          ORDER BY t.GiNo DESC";



          $data = $this->db->query($poso)->result();

          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            $total += $row->GiRp;

            if ($id != $row->GiNmBank) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=9 class="text-left"><b>Bank Setor : ' . $row->GiNmBank . '</b></td>

              </tr>';

              $id = $row->GiNmBank;
            }

            $html .= '

            <tr>

            <td>' . $row->GiNo . '</td>

            <td>' . $row->GiNmBank . '</td>

            <td>' . tgl($row->GiTglTrans) . '</td>

            <td>' . tgl($row->GiTglTmpo) . '</td>

            <td>' . tgl($row->GiTglCair) . '</td>

            <td>' . $row->BnNm . ' [' . $row->BnRek . ']</td>

            <td>' . $row->sisa . '</td>

            <td>' . $row->GiRp . '</td>

            <td>' . $total . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->GiNmBank) ? $data[$i + 1]->GiNmBank : "";

            $tot += $row->GiRp;

            if ($row->GiNmBank != $next_id) {

              $html .= '

              <tr>

              <td colspan=7></td>

              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . $tot . '</b></td>

              </tr>';

              $tot = 0;
            }
          }

          $html .= '

          </tbody>

          </table>';

          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function giro_keluar($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgltempo1 = tgl_convert($this->input->get('tgltempo1'));

          $tgltempo2 = tgl_convert($this->input->get('tgltempo2'));

          $tgltr1 = tgl_convert($this->input->get('tgltr1'));

          $tgltr2 = tgl_convert($this->input->get('tgltr2'));

          $tgl_cair1 = tgl_convert($this->input->get('tgl_cair1'));

          $tgl_cair2 = tgl_convert($this->input->get('tgl_cair2'));

          $tgltmp_cek = $this->input->get('tgltmp_cek');

          $tgltr_cek = $this->input->get('tgltr_cek');

          $tglcair_cek = $this->input->get('tglcair_cek');

          $cair = $this->input->get('cair');

          $used = $this->input->get('used');

          $sisa = $this->input->get('sisa');

          $cek_bank = $this->input->get('cek_bank');

          $bank = $this->input->get('bank');

          $tgltrans = $tgltr_cek == "YA" ? "YA, " . tgl($tgltr1) . ' S/D ' . tgl($tgltr2) : "TIDAK";

          $tglcair = $tglcair_cek == "YA" ? "YA, " . tgl($tgl_cair1) . ' S/D ' . tgl($tgl_cair2) : "TIDAK";

          $tgltmp = $tgltmp_cek == "YA" ? "YA, " . tgl($tgltempo1) . ' S/D ' . tgl($tgltempo2) : "TIDAK";

          $stcair  = $cair == "" ? "SEMUA" : $cair;



          $html = '

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN GIRO KELUAR</b></h3>

          <b class="span2">Tanggal Transaksi: ' . $tgltrans . '</b><br>

          <b class="span2">Tanggal Cair: ' . $tglcair . ', Status Cair : ' . $stcair . '</b><br>

          <b class="span2">Tanggal Tempo: ' . $tgltmp . '</b><br>

          <b class="span2">Bank : ' . $cek_bank . '</b><br>

          <b class="span2">Digunakan : ' . $used . '</b><br>

          <b class="span2">Sisa : ' . $sisa . '</b><br>

          </div>

          <div class="right">



          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>No. Giro</b></td>

          <td><b>Bank</b></td>

          <td><b>Terima</b></td>

          <td><b>Jth Tempo</b></td>

          <td><b>Cair </b></td>

          <td><b>Bank Setor </b></td>

          <td><b>Sisa Value </b></td>

          <td><b>Nominal</b></td>

          <td><b>Total</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";
          $having = "";



          if ($used == ">=0") {

            $kondisi .= "t.GiUsed>=0 and ";
          } else if ($used == ">0") {

            $kondisi .= "t.GiUsed>0 and ";
          } else if ($used == "=0") {

            $kondisi .= "t.GiUsed=0 and ";
          }

          if ($sisa == ">=0") {

            $having .= "having IF((t.GiRp - t.GiUsed) >= 0, 'Y','N')='Y'";
          } else if ($sisa == ">0") {

            $having .= "having IF((t.GiRp - t.GiUsed) > 0, 'Y','N')='Y'";
          } else if ($sisa == "=0") {

            $having .= "having IF((t.GiRp - t.GiUsed) = 0, 'Y','N')='Y'";
          }



          if ($tgltr_cek == "YA") {

            $kondisi .= "t.GiTglTrans between '" . $tgltr1 . "' AND '" . $tgltr2 . "' AND ";
          }

          if ($cair == "Y") {

            $kondisi .= "t.GiTglCair<>'' and ";
          } else if ($cair == "N") {

            $kondisi .= "t.GiTglCair='' and ";
          }

          if ($tglcair_cek == "YA") {

            $kondisi .= "t.GiTglCair between '" . $tgl_cair1 . "' AND '" . $tgl_cair2 . "' AND ";
          }

          if ($tgltmp_cek == "YA") {

            $kondisi .= "t.GiTglTmpo between '" . $tgltempo1 . "' AND '" . $tgltempo2 . "' AND ";
          }

          if ($cek_bank != "ALL") {

            $kondisi .= "t.BnANo='" . $bank . "' AND ";
          }

          $kondisi .= " TRUE ";



          $poso = "SELECT t.GiUsed,t.GiNo,b.BnNm,b.BnRek,t.GiTglTrans,t.GiTglTmpo,t.GiTglCair,t.GiNmBank,t.GiRp,(t.GiRp-t.GiUsed) sisa FROM trgiro t 

          LEFT JOIN msbank b ON t.BnANo=b.BnANo

          WHERE t.GiJns='K'

          $kondisi

          $having

          ORDER BY t.GiNo DESC";



          $data = $this->db->query($poso)->result();

          $id = '';
          $tot = 0;
          $total = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            $total += $row->GiRp;

            if ($id != $row->GiNmBank) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=9 class="text-left"><b>Bank Setor : ' . $row->GiNmBank . '</b></td>

              </tr>';

              $id = $row->GiNmBank;
            }

            $html .= '

            <tr>

            <td>' . $row->GiNo . '</td>

            <td>' . $row->GiNmBank . '</td>

            <td>' . tgl($row->GiTglTrans) . '</td>

            <td>' . tgl($row->GiTglTmpo) . '</td>

            <td>' . tgl($row->GiTglCair) . '</td>

            <td>' . $row->BnNm . ' [' . $row->BnRek . ']</td>

            <td>' . $row->sisa . '</td>

            <td>' . rp($row->GiRp) . '</td>

            <td>' . rp($total) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->GiNmBank) ? $data[$i + 1]->GiNmBank : "";

            $tot += $row->GiRp;

            if ($row->GiNmBank != $next_id) {

              $html .= '

              <tr>

              <td colspan=7></td>

              <td colspan=2 class="garis-atas text-right"><b>Total  : ' . rp($tot) . '</b></td>

              </tr>';

              $tot = 0;
            }
          }

          $html .= '

          </tbody>

          </table>';

          $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function cek_supplier()
        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $sup = $this->input->get('sup');

          $sup_vendor = $this->input->get('sup_vendor');

          $supnm = $this->input->get('supnm');

          $sup_nojurnal = $this->input->get('sup_nojurnal');

          $sup_tgls1 = tgl_convert($this->input->get('sup_tgls1'));

          $sup_tgls2 = tgl_convert($this->input->get('sup_tgls2'));



          if ($sup == "all") {

            $q = $this->db->query("SELECT a.*,SUM(a.DJmSaldoD) as totalDebit, SUM(a.DJmSaldoD) as totalKredit, b.* FROM detjuman a INNER JOIN trjuman b ON b.JmANo = a.JmANo WHERE a.JmVendor LIKE 'y%' AND b.JmTgl BETWEEN '" . $sup_tgls1 . "' AND '" . $sup_tgls2 . "' GROUP BY (a.JmANo) ORDER BY a.JmVendor ")->result();



            $tv = $this->db->query("SELECT JmVendor,SUM(DJmSaldoD) totalYk FROM detjuman WHERE JmVendor LIKE '%y%' GROUP BY(JmVendor) ORDER BY JmVendor")->result();



            $html = '

            <div class="kiri" style="margin-bottom: 5px;width:50%">

            <h3 class="span1"><b>Laporan Semua Vendor</b></h3>

            <br>

            </div>

            <div class="right">



            <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

            <h4 class="red span1">' . getconfig("kota") . '</h4>

            </div>



            <table class="tabel" id="tabel_excel">

            <thead>

            <tr class="garis-atas garis-bawah">

            <td><b>Tanggal </b></td>

            <td><b>No. Jurnal</b></td>

            <td><b>Kode </b></td>

            <td><b>Debit</b></td>

            <td><b>Kredit </b></td>

            <td><b>Total</b></td>

            </tr>

            </thead>

            <tbody>';



            $totalRows = 0;

            $rows = 0;

            $stot = 0;

            $tot = 0;

            $id = '';



            for ($i = 0; $i < count($q); $i++) {

              $row = $q[$i];

              $rows += $q[$i]->totalDebit;

              $totalRows += $rows;



              $api_url = "http://192.168.50.5/api/getSupplier";

              $keyword = array(

                'keyword' => $row->JmVendor

              );



              $client = curl_init($api_url);

              curl_setopt($client, CURLOPT_POST, true);

              curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);

              curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

              $response = curl_exec($client);

              curl_close($client);

              $json = json_decode($response);



              foreach ($json->data as $nmrow) {

                $nmsup = array(

                  'SpNm' => $nmrow->SpNm

                );
              }



              if ($id != $row->JmVendor) {

                $html .= '

                <tr class="bg-gray">

                <td colspan=7 class="text-left"><b>' . $nmsup['SpNm'] . '</b></td>

                </tr>';

                $id = $row->JmVendor;
              }



              $html .= '

              <tr>

              <td>' . tgl($row->JmTgl) . '</td>

              <td>' . $row->JmANo . '</td>

              <td>' . $row->JmVendor . '</td>

              <td>' . rupiah($row->totalDebit) . '</td>

              <td>0</td>

              <td>' . rupiah($rows) . '</td>

              </tr>';



              $next_id = isset($q[$i + 1]->JmVendor) ? $q[$i + 1]->JmVendor : "";

              $stot += $row->DJmSaldoD;

              if ($row->JmVendor != $next_id) {

                $tot += $stot;

                $html .= '

                <tr>

                <td colspan="3"></td>

                <td colspan="2" class="garis-atas text-left"><b>SUB Total  : ' . rp($stot) . '</b></td>

                <td></td>

                </tr>';

                $stot = 0;
              }
            }





            $html .= "<tr class='garis-atas garis-bawah'>

            <td style='text-align:center' colspan='3'>TOTAL KESELURUHAN</td>

            <td style='text-align:left; padding-left:5px;'><b>" . rp($rows) . "<br>" . rp($rows) . "</b></td>

            <td style='text-align:left; padding-left:5px;'></td>

            <td style='text-align:left; padding-left:5px;'><b>" . rp($rows) . "</b></td>

            </tr>

            </tbody></table>";



            $this->render($html);
          } else if ($sup == "ok") {

            $q = $this->db->query("SELECT a.*,SUM(a.DJmSaldoD) as totalDebit, SUM(a.DJmSaldoK) as totalKredit, b.* FROM detjuman a INNER JOIN trjuman b ON b.JmANo = a.JmANo WHERE JmVendor='$sup_vendor' AND b.JmTgl BETWEEN '" . $sup_tgls1 . "' AND '" . $sup_tgls2 . "' GROUP BY(a.JmANo) ORDER BY b.JmTgl ASC")->result();



            $html = '

            <div class="kiri" style="margin-bottom: 5px;width:50%">

            <h3 class="span1"><b>Laporan Vendor</b></h3>

            <b class="span2">Nama Vendor : ' . $supnm . '   </b><br>

            <b class="span2">Kode Vendor : ' . $sup_vendor . ' </b><br><br>



            <p>Saldo Awal : 0</p>

            </div>

            <div class="right">

            <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

            <h4 class="red span1">' . getconfig("kota") . '</h4>

            </div>



            <table class="tabel" id="tabel_excel">

            <thead>

            <tr class="garis-atas garis-bawah">

            <td><b>Tanggal </b></td>

            <td><b>No. Jurnal</b></td>

            <td><b>Keterangan</b></td>

            <td><b>Debit</b></td>

            <td><b>Kredit </b></td>

            <td><b>Total </b></td>

            </tr>

            </thead>

            <tbody>';

            $saldoAwal = 0;

            $rows = 0;

            $rowTotal = 0;

            $finalTotal = 0;

            for ($i = 0; $i < count($q); $i++) {

              $row = $q[$i];

              $rows  += $saldoAwal + $q[$i]->totalDebit;

              $rowTotal += $rows;

              $html .= '

              <tr>

              <td>' . tgl($row->JmTgl) . '</td>

              <td>' . $row->JmANo . '</td>

              <td>' . $row->DJmKet . '</td>

              <td>' . rupiah($q[$i]->totalDebit) . '</td>

              <td>0</td>

              <td>' . rupiah($rows) . '</td>

              </tr>';
            }

            $html .= "<tr class='garis-atas garis-bawah'>

            <td style='text-align:center' colspan='3'>TOTAL KESELURUHAN</td>

            <td style='text-align:left; padding-left:5px;'><b>" . rp($rows) . "<br>" . rp($rows) . "</b></td>

            <td style='text-align:left; padding-left:5px;'></td>

            <td style='text-align:left; padding-left:5px;'><b>" . rp($rows) . "</b></td>

            </tr>

            </tbody></table>";

            $this->render($html);
          } else if ($sup == 'noju') {

            $j = $this->db->query("SELECT a.*, b.* FROM detjuman a JOIN trjuman b ON a.JmANo=b.JmANo WHERE a.JmANo LIKE '%" . $sup_nojurnal . "%' GROUP BY (a.JmANo)")->result();



            if (empty($j[0]->JmVendor)) {

              echo '<h3>No Jurnal tidak ada transaksi</h3>';
            } else {

              $api_url = "http://192.168.50.5/api/getSupplier";

              $keyword = array(

                'keyword' => $j[0]->JmVendor

              );



              $client = curl_init($api_url);

              curl_setopt($client, CURLOPT_POST, true);

              curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);

              curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

              $response = curl_exec($client);

              curl_close($client);

              $json = json_decode($response);



              foreach ($json->data as $nmrow) {

                $nmsup = array(

                  'SpANo' => $nmrow->SpANo,

                  'SpNm' => $nmrow->SpNm

                );
              }

              $html = '

              <div class="kiri" style="margin-bottom: 5px;width:50%">

              <h3 class="span1"><b>Laporan Vendor</b></h3><br>

              <b class="span2">Nama Vendor : ' . $nmsup['SpNm'] . '</b><br><br>

              <b class="span2">Kode Vendor : ' . $nmsup['SpANo'] . '  </b><br><br>



              <p>Saldo Awal : 0</p>

              </div>

              <div class="right">

              <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

              <h4 class="red span1">' . getconfig("kota") . '</h4>

              </div>



              <table class="tabel" id="tabel_excel">

              <thead>

              <tr class="garis-atas garis-bawah">

              <td><b>Tanggal </b></td>

              <td><b>No. Jurnal</b></td>

              <td><b>Keterangan</b></td>

              <td><b>Debit</b></td>

              <td><b>Kredit </b></td>

              <td><b>Total </b></td>

              </tr>

              </thead>

              <tbody>';

              for ($i = 0; $i < count($j); $i++) {

                $row = $j[$i];

                $html .= '

                <tr>

                <td>' . tgl($row->JmTgl) . '</td>

                <td>' . $row->JmANo . '</td>

                <td>' . $row->DJmKet . '</td>

                <td>' . rupiah($row->DJmSaldoD) . '</td>

                <td>0</td>

                <td>' . rupiah($row->DJmSaldoD) . '</td>

                </tr>';
              }



              $html .= "<tr class='garis-atas garis-bawah'>

              <td style='text-align:center' colspan='3'>TOTAL KESELURUHAN</td>

              <td style='text-align:left; padding-left:5px;'><b>" . rp($row->DJmSaldoD) . "</td>

              <td style='text-align:left; padding-left:5px;'></td>

              <td style='text-align:left; padding-left:5px;'><b>" . rp($row->DJmSaldoD) . "</b></td>

              </tr>

              </tbody></table>";

              $this->render($html);
            }
          } else if ($sup == 'sup_tgl') {

            $by_tgl = $this->db->query("SELECT a.*,SUM(a.DJmSaldoD) as totalDebit, SUM(a.DJmSaldoD) as totalKredit, b.* FROM detjuman a INNER JOIN trjuman b ON b.JmANo = a.JmANo WHERE a.JmVendor LIKE 'y%' AND b.JmTgl BETWEEN '" . $sup_tgls1 . "' AND '" . $sup_tgls2 . "'  GROUP BY (a.JmANo) ORDER BY b.JmTgl ASC")->result();



            $html = '

            <div class="kiri" style="margin-bottom: 5px;width:50%">

            <h3 class="span1"><b>Laporan Berdasarkan Tanggal</b></h3>

            <br>

            </div>

            <div class="right">



            <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

            <h4 class="red span1">' . getconfig("kota") . '</h4>

            </div>



            <table class="tabel" id="tabel_excel">

            <thead>

            <tr class="garis-atas garis-bawah">

            <td><b>Tanggal </b></td>

            <td><b>No. Jurnal</b></td>

            <td><b>Kode </b></td>

            <td><b>Debit</b></td>

            <td><b>Kredit </b></td>

            <td><b>Total</b></td>

            </tr>

            </thead>

            <tbody>';



            $totalRows = 0;

            $rows = 0;

            $stot = 0;

            $tot = 0;

            $id = '';



            for ($i = 0; $i < count($by_tgl); $i++) {

              $row = $by_tgl[$i];

              $rows += $by_tgl[$i]->totalDebit;

              $totalRows += $rows;



              $api_url = "http://192.168.50.5/api/getSupplier";

              $keyword = array(

                'keyword' => $row->JmVendor

              );



              $client = curl_init($api_url);

              curl_setopt($client, CURLOPT_POST, true);

              curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);

              curl_setopt($client, CURLOPT_RETURNTRANSFER, true);

              $response = curl_exec($client);

              curl_close($client);

              $json = json_decode($response);



              foreach ($json->data as $nmrow) {

                $nmsup = array(

                  'SpNm' => $nmrow->SpNm

                );
              }



              if ($id != $row->JmVendor) {

                $html .= '

                <tr class="bg-gray">

                <td colspan=7 class="text-left"><b>' . $nmsup['SpNm'] . '</b></td>

                </tr>';

                $id = $row->JmVendor;
              }



              $html .= '

              <tr>

              <td>' . tgl($row->JmTgl) . '</td>

              <td>' . $row->JmANo . '</td>

              <td>' . $row->JmVendor . '</td>

              <td>' . rupiah($row->totalDebit) . '</td>

              <td>0</td>

              <td>' . rupiah($rows) . '</td>

              </tr>';



              $next_id = isset($by_tgl[$i + 1]->JmVendor) ? $by_tgl[$i + 1]->JmVendor : "";

              $stot += $row->DJmSaldoD;

              if ($row->JmVendor != $next_id) {

                $tot += $stot;

                $html .= '

                <tr>

                <td colspan="3"></td>

                <td colspan="2" class="garis-atas text-left"><b>SUB Total  : ' . rp($stot) . '</b></td>

                <td></td>

                </tr>';

                $stot = 0;
              }
            }





            $html .= "<tr class='garis-atas garis-bawah'>

            <td style='text-align:center' colspan='3'>TOTAL KESELURUHAN</td>

            <td style='text-align:left; padding-left:5px;'><b>" . rp($rows) . "<br>" . rp($rows) . "</b></td>

            <td style='text-align:left; padding-left:5px;'></td>

            <td style='text-align:left; padding-left:5px;'><b>" . rp($rows) . "</b></td>

            </tr>

            </tbody></table>";



            $this->render($html);
          }
        }



        function lap_rekap_kasir($start = 0)
        {



          $user = $this->input->get("usrano");

          $usrkd = $this->input->get("usrkd");

          $nama_user = $this->input->get("nmuser");

          $jns = $this->input->get("jenis");

          $jam1 = $this->input->get("jam1");

          $jam2 = $this->input->get("jam2");

          $tgl = tgl_convert($this->input->get("tgl"));

          $usr = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $kondisi = $jns == "SO" ? "AND SOPOS='N' " : ($jns == "POS" ? "AND SOPOS='Y' " : "");

          $data = $this->db->query("SELECT SOJam, SOANo, SOPOS, SOTgl, SOValue 

            FROM trso a 

            WHERE SOUsr='$user' AND SOTgl='$tgl'

            $kondisi

            AND TIME(SOJam) BETWEEN TIME('$jam1') 

            AND TIME('$jam2')")->result();



          $jenis = $jns == "ALL" ? "POS & SO" : $jns;

          $html = "<center>

          <table id='tabel_excel' border='0' style='border-collapse: collapse; width: ' >

          <tr><td colspan='4' style='text-align:center; padding:3px 0;'>$usr->UsrNm " . date('d/m/Y h:i') . "</td></tr>

          <tr><td colspan='4' style='text-align:center; padding:3px 0; font-size:14px;'><strong>" . getconfig("nmpt") . "</strong></td></tr>

          <tr><td colspan='4' style='text-align:center; padding:3px 0;'>" . getconfig("kota") . "</td></tr>

          <tr><td colspan='4' style='text-align:center; padding:3px 0;'><strong>----- REKAP KASIR ($jenis) -----</strong></td></tr>

          <tr><td colspan='4' style='text-align:left; padding:3px 0;'>Kasir : $usrkd - $nama_user</td></tr>

          <tr><td colspan='4' style='border-bottom: 1px solid #000 !important; padding:3px 0;'>Tgl : " . $this->input->get("tgl") . " Jam : $jam1 - $jam2</td></tr>";

          $total = 0;

          foreach ($data as $row) {

            $total += $row->SOValue;

            $html .= "<tr>

            <td style='padding:3px' >$row->SOJam</td>

            <td colspan='2' style='padding:3px' >$row->SOANo</td>

            <td style='padding:3px 0; text-align:right !important;'>" . rp($row->SOValue) . "</td>

            </tr>";
          }

          $html .= "<tr>

          <td colspan='2' style='border-top:1px solid #000; border-bottom:1px solid #000; padding:3px' ><strong>TOTAL</strong></td>

          <td colspan='2' style='border-top:1px solid #000; border-bottom:1px solid #000; padding:3px 0; text-align:right !important;'><strong>" . rp($total) . "</strong></td>

          </tr>

          <tr><td colspan='4'><u>Rincian:</u></td></tr>



          ";



          $html .= "</table></center>";



          $print = '<html><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:15px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';

          echo $print;
        }



        function jenis_terima_pembayaran()

        {

          $cekuser = $this->input->get("cekuser");

          $user = $this->input->get("namauser");

          $u = $cekuser == "true" ? "All" : $user;



          $ceksales = $this->input->get("ceksales");

          $sales = $this->input->get("namasales");

          $jenis = $this->input->get("jenis");

          $s = $ceksales == "true" ? "All" : $sales;



          $jns = "";

          if ($jenis == "ALL") {

            $jns = "Pembayaran POS dan SO";
          } elseif ($jenis == "POS") {

            $jns = "Pembayaran POS";
          } elseif ($jenis == "SO") {

            $jns = "Pembayaran SO";
          }



          $usr = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=8>

          ' . $this->header("JENIS PENERIMAAN PEMBAYARAN", '

            <p class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>

            <p class="span2">Jenis Penjualan : ' . $jns . '</p>

            <p class="span2">User : ' . $u . '</p>

            <p class="span2">Sales : ' . $s . '</p>') . '

          </td>

          </tr>

          </thead>

          <tbody>';

          $data = $this->Laporan_card_model->group_bayar();

          $id = '';
          $tot = 0;
          $net = 0;
          $kbl = 0;
          $by = 0;

          $gtot = 0;
          $gnet = 0;
          $gkbl = 0;
          $gby = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->TBANo) {

              $html .=  '

              <tr class="garis-atas">

              <td><b>[' . $row->TBKd . ']</b></td>

              <td></td>

              <td colspan=6 class="font14"><b>' . $row->TBKet . '</b></td>

              </tr>

              <tr class="garis-atas garis-bawah">

              <td>Tanggal</td>

              <td width="30px">Tipe</td>

              <td>No Transaksi</td>

              <td>Referensi/Bank/Keterangan</td>

              <td class="right">Jumlah</td>

              <td class="right">Kembalian</td>

              <td class="right">Net</td>

              <td class="right">Biaya</td>

              </tr>';

              $id = $row->TBANo;
            }



            $html .= '

            <tr>

            <td nowrap >' . tgl($row->BSOTgl) . '</td>

            <td nowrap>SO-' . $row->SOTipe . '</td>

            <td nowrap >' . $row->BSOANo . '</td>

            <td class="font10">' . $row->BSORefNo . '' . substr($row->BSOKet, 0, 50) . '' . $row->BSOBank . '</td>

            <td nowrap class="right">' . rupiah($row->BSORp) . '</td>

            <td nowrap class="right">' . rupiah($row->BSOKbl) . '</td>

            <td nowrap class="right">' . rupiah($row->BSORp - $row->BSOKbl) . '</td>

            <td nowrap class="right">' . rupiah($row->BSOBiaya) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->TBANo) ? $data[$i + 1]->TBANo : "";

            $tot += $row->BSORp;

            $net += $row->BSORp - $row->BSOKbl;

            $kbl += $row->BSOKbl;

            $by += $row->BSOBiaya;



            if ($row->TBANo != $next_id) {

              $gtot += $tot;

              $gnet += $net;

              $gkbl += $kbl;

              $gby += $by;

              $html .=  '

              <tr>

              <td></td>

              <td nowrap colspan="2" class="garis-atas font14"><b>TOTAL : ' . rp($tot) . '</b></td>

              <td nowrap class="garis-atas font14"><b>KEMBALIAN :  ' . rp($kbl) . '</b></td>

              <td nowrap colspan="2" class="garis-atas font14"><b>NET : ' . rp($net) . '</b></td>

              <td nowrap colspan="2" class="garis-atas font14"><b>BIAYA :  ' . rp($by) . '</b></td>

              </tr>

              <tr><td colspan="8">&nbsp;</td></tr>';

              $tot = 0;
              $net = 0;
              $kbl = 0;
              $by = 0;
            }
          }

          $html .=  '

          <tr class="garis-atas">

          <td><b>KESELURUHAN</b></td>

          <td nowrap colspan="2" class="garis-atas font14"><b>TOTAL : ' . rp($gtot) . '</b></td>

          <td nowrap class="garis-atas font14"><b>KEMBALIAN :  ' . rp($gkbl) . '</b></td>

          <td nowrap colspan="2" class="garis-atas font14"><b>NET : ' . rp($gnet) . '</b></td>

          <td nowrap colspan="2" class="garis-atas font14 text-left"><b>BIAYA :  ' . rp($gby) . '</b></td>

          </tr>';





          $html .= '</tbody></table>';



          $this->render($html);
        }



        function terima_pembayaran_rek_harian()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $sales = $this->input->get("sales");

          $jenis = $this->input->get("jenis");

          $usrano = $this->input->get("usrano");

          $cekuser = $this->input->get("cekuser");

          $user = $this->input->get("namauser");

          $u = $cekuser == "true" ? "All" : $user;

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=5>

          ' . $this->header("PENERIMAAN PEMBAYARAN REKAP HARIAN", '

            <p class="span1">Jenis Penjualan : Pembayaran POS dan SO.</p>

            <p class="span1">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>

            <p class="span1">User : ' . $u . '</p>') . '

          </td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = "";

          if ($cekuser != "true") {

            $kondisi = "and a.BSOLsUsr='$usrano'";
          }



          $q = "SELECT a.BSOTgl, b.TBANo, b.TBKd, b.TBKet, SUM(a.BSORp-a.BSOKbl) BSORp FROM byrso a

          INNER JOIN mstpbyr b ON a.TBANo=b.TBANo

          left join msuserid c on c.UsrANo=a.BSOLsUsr

          WHERE a.BSOTgl BETWEEN $tgl1 AND $tgl2

          $kondisi

          GROUP BY b.TBANo, a.BSOTgl

          ORDER BY a.BSOTgl, b.TBKd";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->BSOTgl) {

              $html .=  '

              <tr class="garis-atas">

              <td colspan=5 class="font14"><b>TANGGAL : ' . tgl($row->BSOTgl) . '</b></td>

              </tr>';

              $id = $row->BSOTgl;
            }

            $total = $row->BSORp;

            $html .= '

            <tr>

            <td width=120></td>

            <td class="font14" nowrap>' . $row->TBKd . ' - ' . $row->TBKet . '</td>

            <td class="font14" style="text-align :right"><b>' . rp($total) . '</b></td>

            <td colspan=2 width=300></td>

            </tr>';



            $next_id = isset($data[$i + 1]->BSOTgl) ? $data[$i + 1]->BSOTgl : "";

            $tot += $total;

            if ($row->BSOTgl != $next_id) {

              $html .=  '

              <tr>

              <td width=120></td>

              <td align="right" class="font14"><b>TOTAL : </b></td>

              <td align="right" class="garis-atas font14"><b>' . rp($tot) . '</b></td>

              <td colspan=2 width=300></td>

              </tr>';

              $tot = 0;
            }
          }



    //Keseluruhan

          $q = "SELECT a.BSOTgl, b.TBANo, b.TBKd, b.TBKet, SUM(a.BSORp-a.BSOKbl) BSORp FROM byrso a

          INNER JOIN mstpbyr b ON a.TBANo=b.TBANo

          left join msuserid c on c.UsrANo=a.BSOLsUsr

          WHERE a.BSOTgl BETWEEN $tgl1 AND $tgl2 

          $kondisi

          GROUP BY b.TBANo

          ORDER BY b.TBKd";

          $data = $this->db->query($q)->result();

          $tot = 0;

          $html .=  '

          <tr class="garis-atas">

          <td colspan=5 class="font14"><b>KESELURUHAN</b></td>

          </tr>';

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            $total = $row->BSORp;

            $html .= '

            <tr>

            <td width=150></td>

            <td class="font14"><b>' . $row->TBKd . ' - ' . $row->TBKet . '<b></td>

            <td class="font14" style="text-align :right"><b>' . rp($row->BSORp) . '</b></td>

            <td colspan=2 width=400></td>

            </tr>';

            $tot += $total;
          }

          $html .=  '

          <tr>

          <td width=150></td>

          <td align="right" class="font14"><b>TOTAL : </b></td>

          <td align="right" class="garis-atas font14"><b>' . rp($tot) . '</b></td>

          <td colspan=2 width=400></td>

          </tr>';

          $html .=  '</tbody>

          </table>';



          $this->render($html);
        }



        function terima_pembayaran_pertransaksi($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=4>

          ' . $this->header("PENERIMAAN PEMBAYARAN PER TRANSAKSI", '

            <p class="span2">SO Tanggal : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>') . '

          </td>

          </tr>

          </thead>

          <tbody>';



          $perpage = $this->input->get('perpage');

          $start = abs(($page * $perpage) - $perpage);

          $start = 0 ? "1" : $start;

          $q = "SELECT LEFT(b.BSOANo,15) as BSOANo,b.BSOTgl,t.TBKd,t.TBKet,b.BSORp FROM byrso b

          LEFT JOIN mstpbyr t ON b.TBANo=t.TBANo

          WHERE b.BSOTgl between '" . tgl_convert($this->input->get("tgl1")) . "' and '" . tgl_convert($this->input->get("tgl2")) . "'

          ORDER BY BSOANo asc";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->BSOANo) {

              $html .= '

              <tr class="bg-gray garis-atas">

              <td nowrap class="font14"><b>' . tgl($row->BSOTgl) . '</b></td>

              <td nowrap class="font14">Transaksi : <b>' . $row->BSOANo . '</b></td> 

              <td nowrap class="font14" colspan=2></td>

              </tr>';

              $id = $row->BSOANo;
            }

            $html .= '

            <tr>

            <td></td>

            <td class="font14">' . $row->TBKd . ' - ' . $row->TBKet . '</td>

            <td class="font14 right">' . rp($row->BSORp) . '</td>

            <td class="font14"></td>

            </tr>';



            $next_id = isset($data[$i + 1]->BSOANo) ? $data[$i + 1]->BSOANo : "";

            $tot += $row->BSORp;

            if ($row->BSOANo != $next_id) {

              $html .= '

              <tr>

              <td></td>

              <td class="font14 right"><b>TOTAL : </b></td>

              <td class="font14 garis-atas right"><b>' . rp($tot) . '</b></td>

              <td width=200></td>

              </tr>';

              $tot = 0;
            }
          }



    //Keseluruhan

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $q = "SELECT a.BSOTgl, b.TBANo, b.TBKd, b.TBKet, SUM(a.BSORp-a.BSOKbl) BSORp FROM byrso a

          INNER JOIN mstpbyr b ON a.TBANo=b.TBANo

          WHERE a.BSOTgl BETWEEN $tgl1 AND $tgl2 

          GROUP BY b.TBANo

          ORDER BY b.TBKd";

          $data = $this->db->query($q)->result();

          $tot = 0;

          $html .=  '

          <tr class="garis-atas">

          <td colspan=5 class="font14"><b>KESELURUHAN</b></td>

          </tr>';

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            $total = $row->BSORp;

            $html .= '

            <tr>

            <td width=150></td>

            <td class="font14"><b>' . $row->TBKd . ' - ' . $row->TBKet . '<b></td>

            <td class="font14" style="text-align :right"><b>' . rp($row->BSORp) . '</b></td>

            <td colspan=2 width=400></td>

            </tr>';

            $tot += $total;
          }

          $html .=  '

          <tr>

          <td width=150></td>

          <td align="right" class="font14"><b>TOTAL : </b></td>

          <td align="right" class="garis-atas font14"><b>' . rp($tot) . '</b></td>

          <td colspan=2 width=400></td>

          </tr>';

          $html .=  '</tbody>

          </table>';



          $this->render($html);
        }



        function pembayaran_so_eror()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    // 

          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr><td colspan="2">

          <div class="kiri">

          <h3 class="span1"><b>LAPORAN SO / DO EROR</b></h3>

          </div>

          <div class="right">

          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>

          </td></tr>

          <tr class="garis-atas garis-bawah">

          <td><b>Nomor SO/DO</b></td>

          <td><b>Keterangan</b></td>

          </tr></thead><tbody>';

          $detail = $this->db->query("  

            SELECT a.SOANo, 'Tidak ada detail SO' ket FROM trso a

            LEFT JOIN detso b ON a.SOANo=b.SOANo

            WHERE b.SOANo IS NULL

            UNION ALL

            SELECT a.SOANo, 'Tidak ada transaksi SO' ket FROM detso a

            LEFT JOIN trso b ON a.SOANo=b.SOANo

            WHERE b.SOANo IS NULL

            UNION ALL

            SELECT a.DOANo, 'Tidak ada detail DO' ket FROM trdo a

            LEFT JOIN detdo b ON a.DOANo=b.DOANo

            WHERE b.DOANo IS NULL

            UNION ALL

            SELECT a.DOANo, 'Tidak ada transaksi DO' ket FROM detdo a

            LEFT JOIN trdo b ON a.DOANo=b.DOANo

            WHERE b.DOANo IS NULL

            ")->result();

          foreach ($detail as $data) {

            $html .= '

            <tr>

            <td>' . $data->SOANo . '</td>

            <td>' . $data->ket . '</td>

            </tr>';
          }

          $html .= '</tbody>

          </table>';



          $this->render($html);
        }



        function pembayaran_so()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $ceksales = $this->input->get("ceksales");

          $sales = $this->input->get("saano");

          $cekcust = $this->input->get("cekcust");

          $csano = $this->input->get("csano");

          $cektb = $this->input->get("cektb");

          $tbano = $this->input->get("tbano");

          $jenis = $this->input->get("jenis");

          $tgl1 = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=11>

          ' . $this->header("LAPORAN PEMBAYARAN SO / POS", '

            <p class="span1">Tipe SO : ' . $jenis . '</p>

            <p class="span1">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>

            <p class="span1">Sales : ' . ($sales) . ' </p>

            <p class="span1">Customer : ' . ($csano) . ' </p>') . '</td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td><b>Tgl Bayar</b></td>

          <td><b>Tgl SO</b></td>

          <td><b>Jenis</b></td>

          <td><b>Cust.</b></td>

          <td><b>No.Transaksi</b></td>

          <td><b>Referensi/Bank/Keterangan</b></td>

          <td><b>Tgl Jatuh Tempo</b></td>

          <td class="right"><b>Jumlah</b></td>

          <td class="right"><b>Kembalian</b></td>

          <td class="right"><b>Nett</b></td>

          <td class="right"><b>Biaya</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = " AND ";

          if ($ceksales != "true") {

            $kondisi .= "s.SOSales='" . $sales . "' AND ";
          }

          if ($cekcust != "true") {

            $kondisi .= "S.CsANo='" . $csano . "' AND ";
          }

          if ($cektb != "true") {

            $kondisi .= "b.TBANo='" . $tbano . "' AND ";
          }

          $kondisi .= " TRUE ";



          $q = "SELECT * from byrso b 

          left join mstpbyr t on b.TBANo=t.TBANo

          inner join trso s on LEFT(b.BSOANo,15)=s.SOANo

          LEFT JOIN mscust c ON c.`CsANo`=s.`CsANo`

          where b.BSOTgl BETWEEN '" . $tgl1 . "' AND '" . $tgl2 . "'

          $kondisi

          order by b.TBANo asc";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $jml = 0;
          $kembali = 0;
          $biaya = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->TBANo) {

              $html .= '

              <tr class="bg-gray garis-atas">

              <td colspan=11><b>Metode Bayar : ' . $row->TBANo . ' ' . $row->TBKd . '</b></td>

              </tr>';

              $id = $row->TBANo;
            }



            if ($row->SOTglFnlz != '' && $row->CsTempo != 0) {

              $tpo = intval($row->CsTempo);

              $x = strtotime($row->SOTglFnlz . ' +' . $tpo . ' day');

              $tgl_tpo = date('d/m/Y', $x);
            } else {

              $tgl_tpo = '';
            }



            $html .= '

            <tr>

            <td>' . tgl($row->BSOTgl) . '</td>

            <td>' . tgl($row->SOTgl) . '</td>

            <td>SO-' . $row->SOTipe . '</td>

            <td>' . $row->SOCsNm . '</td>

            <td nowrap>' . $row->BSOANo . '</td>

            <td class="font10">' . $row->BSORefNo . '' . substr($row->BSOKet, 0, 50) . '' . $row->BSOBank . '</td>

            <td nowrap>' . $tgl_tpo . '</td>

            <td class="right">' . rupiah($row->BSORp) . '</td>

            <td class="right">' . rupiah($row->BSOKbl) . '</td>

            <td class="right">' . rupiah($row->BSORp - $row->BSOKbl) . '</td>

            <td class="right">' . rupiah($row->BSOBiaya) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->TBANo) ? $data[$i + 1]->TBANo : "";

            $tot += ($row->BSORp - $row->BSOKbl);

            $jml += $row->BSORp;

            $kembali += $row->BSOKbl;

            $biaya += $row->BSOBiaya;



            if ($row->TBANo != $next_id) {

              $html .=  '<tr>

              <td colspan=2></td> 

              <td colspan=9 class="garis-atas left">

              <b>TOTAL = ' . rupiah($jml) . '

              KEM = ' . rupiah($kembali) . ' NET = ' . rupiah($tot) . ' BIAYA = ' . rupiah($biaya) . '</b>

              </td>

              </tr>';

              $tot = 0;
              $jml = 0;
              $kembali = 0;
              $biaya = 0;
            }
          }



          $html .=  '</tbody>

          </table>';



          $this->render($html);
        }



        function lap_terima_pembayaranso_pertransaksi()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $html = '

          <div class="kiri">

          <h3 class="span1"><b>PENERIMAAN PEMBAYARAN PERTRANSAKSI</b></h3>

          <h5 class="span2">SO Tanggal : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>

          </div>

          <div class="right">



          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div>



          <table class="tabel" id="tabel_excel">

          <thead>

          <tr class="garis-atas garis-bawah">

          <td><b>Tgl SO</b></td>

          <td><b>No.SO</b></td>

          <td><b>Tipe</b></td>

          <td><b>Sales</b></td>

          <td><b>Customer</b></td>

          <td class="right"><b>Total SO</b></td>

          <td class="right"><b>Total Kirim</b></td>

          <td class="right"><b>Total Bayar</b></td>

          <td class="right"><b>Sisa Bayar</b></td>

          <td class="right"><b>Tanggal Finalize</b></td>

          </tr>

          </thead>

          <tbody>';

          $group = $this->Laporan_card_model->group_bayar();

          foreach ($group as $row) {

            $html .= '<tr>

            <td><b>' . $row->TBKet . '</b></td>

            <td><b>' . $row->TBKd . '</b></td>

            <td colspan=5>' . $row->TBKet . '</td>

            </tr>

            <tr class="garis-atas garis-bawah">

            <td><b>Tgl Bayar</b></td>

            <td><b>Jenis</b></td>

            <td><b>No.Transaksi</b></td>

            <td><b>Referensi/Bank/Keterangan</b></td>

            <td><b>Jumlah</b></td>

            <td><b>Kembalian</b></td>

            <td><b>Nett</b></td>

            <td><b>Biaya</b></td>

            </tr>';

            $detail = $this->Laporan_card_model->data_bayar($row->TBANo);

            foreach ($detail as $data) {

              $html .= '

              <tr>

              <td nowrap >' . tgl($data->BSOTgl) . '</td>

              <td nowrap >SO-' . $data->SOTipe . '</td>

              <td nowrap >' . $data->BSOANo . '</td>

              <td nowrap class="font10">' . $data->BSORefNo . '' . substr($data->BSOKet, 0, 50) . '' . $data->BSOBank . '</td>

              <td nowrap class="right">' . rupiah($data->BSORp) . '</td>

              <td nowrap class="right">' . rupiah($data->BSOKbl) . '</td>

              <td nowrap class="right">' . rupiah($data->BSORp - $data->BSOKbl) . '</td>

              <td nowrap class="right">' . rupiah($data->BSOBiaya) . '</td>

              </tr>';
            }

            $sum = $this->Laporan_card_model->sum_bayar($row->BSOANo);

            $html .= '<tr>

            <td></td>

            <td nowrap colspan=2 class="garis-atas right"><b>TOTAL ' . rupiah($sum->jml) . '</b></td>

            <td nowrap class="garis-atas right"><b>KEMBALIAN ' . rupiah($sum->kembali) . '</b></td>

            <td nowrap colspan=2 class="garis-atas right"><b>NET ' . rupiah($sum->net) . '</b></td>

            <td nowrap colspan=2 class="garis-atas right"><b>BIAYA ' . rupiah($sum->biaya) . '</b></td>

            </tr>';
          }

          $sumAll = $this->Laporan_card_model->sum_bayar_all();

          $html .= '<tr class="garis-atas">

          <td class="garis-atas" colspan=4><b>KESELURUHAN</b></td>

          <td>' . rupiah($sumAll->jml) . '</td>

          <td>' . rupiah($sumAll->kembali) . '</td>

          <td>' . rupiah($sumAll->net) . '</td>

          <td class="right">' . rupiah($sumAll->biaya) . '</td>

          </tr>';

          $html .= '</tbody>

          </table>';



          $print = '<html><head><title></title><style type="text/css">';

          $print .= 'body,td,th{margin:0mm;font-family:Arial, Helvetica, sans-serif;font-size:11px;color:#000000}header{display:none;}footer{display:none;}';

          $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:10px;}.font14{font-size:14px;font-weight:800;}.font16{font-size:16px;font-weight:bold;}.font18{font-size:18px;font-weight:bold;}.right{text-align:right !important} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

          $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

          $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

          $print .= 'td{padding:3px;}';

          $print .= '</style></head><body>';

          $print .= $html;

          $print .= '</body></html>';



          echo $print;
        }



        function lap_status_pembayaranso_customer()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $csano = $this->input->get("csano");

          $cekcust = $this->input->get("cekcust");

          $st_kirim = $this->input->get("st_kirim");

          $st_lns = $this->input->get("st_lns");

          $st_fln = $this->input->get("st_fln");

          $cek_tglfnl = $this->input->get("cek_tglfnl");

          $jenis_so = $this->input->get("jenis_so");

          $tgl_fnl1 = tgl_convert($this->input->get("tgl_fnl1"));

          $tgl_fnl2  = tgl_convert($this->input->get("tgl_fnl2"));



          $fnl = $cek_tglfnl == "true" ? 'Tanggal Finalize : ' . tgl($tgl_fnl1) . ' s/d ' . tgl($tgl_fnl2) . '' : 'Tanggal Finalize : TIDAK';

          $st_krm = $st_kirim == "all" ? "Status Kirim : Semua Kondisi" : "Status Kirim : " . $st_kirim;



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=10>

          ' . $this->header("STATUS PEMBAYARAN SO", '

            <p class="span1"><b>Status Pembayaran SO Berdasarkan Customer</b></p>

            <p class="span1">Tanggal SO: ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>

            <p class="span1"> ' . $fnl . '</p>

            <p class="span1"> ' . $st_krm . '</p>

            <p class="span1">Finalize : ' . ucfirst($st_fln) . '</p>

            <p class="span1">Jenis SO : ' . ($jenis_so) . '</p>') . '

          </td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td><b>Tgl SO</b></td>

          <td><b>No.SO</b></td>

          <td><b>Tipe</b></td>

          <td style="display:none"><b>Customer</b></td>

          <td><b>Sales</b></td>

          <td class="right"><b>Total SO</b></td>

          <td class="right"><b>Total Kirim</b></td>

          <td class="right"><b>Total Bayar</b></td>

          <td class="right"><b>Sisa Bayar</b></td>

          <td class="right"><b>Tgl Fnlz</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = "AND ";
          $having = "";

          if ($cekcust != "true") {

            $kondisi .= "c.CsANo='" . $csano . "' AND ";
          }

          if ($st_lns == "Ya") {

            $kondisi .= "IF(t.SOValue <= t.SOTotByr, 'L','B') ='L' AND ";
          } else if ($st_lns == "Tidak") {

            $kondisi .= "IF(t.SOValue <= t.SOTotByr, 'L','B') ='B' AND ";
          }

          if ($st_fln == "Ya") {

            $kondisi .= "IF(t.SOTglFnlz='', '0','1') ='1' AND ";
          } else if ($st_fln == "Tidak") {

            $kondisi .= "IF(t.SOTglFnlz='', '0','1') ='0' AND ";
          }



          if ($cek_tglfnl == "true") {

            $kondisi .= "t.SOTglFnlz between '" . $tgl_fnl1 . "' AND '" . $tgl_fnl2 . "' AND ";
          }



          if ($jenis_so != "ALL") {

            $kondisi .= "t.SOTipe = '" . $jenis_so . "' AND ";
          }





          if ($st_kirim == "Belum ada Pengiriman sama sekali") {

            $having .= "having(SUM(d.DSOQtyKrm)<=0)";
          } else if ($st_kirim == "Pengiriman belum lengkap") {

            $having .= "having(SUM(d.DSOQty) - SUM(d.DSOQtyKrm) >= 1)";
          } else if ($st_kirim == "Pengiriman Sudah Lengkap") {

            $having .= "having(IF(SUM(d.DSOQty) - SUM(d.DSOQtyKrm) > 0, 'B','L')='L')";
          } else {

            $having .= "";
          }

          $kondisi .= " TRUE";



          $q = "SELECT GROUP_CONCAT(DISTINCT e.SaNm SEPARATOR ', ') SaNm,c.CsANo,c.CsNm,t.*,d.DSOQtyKrm,d.DSOHrgSatNet,SUM(d.DSOQtyKrm*d.DSOHrgSatNet) krm, c.CsMbNo, c.CsMbNm FROM trso t 

          left join detso d on d.SOANo=t.SOANo

          left join mssales e on d.DSOSales=e.SaANo

          left join mscust c ON t.CsANo=c.CsANo

          WHERE t.SOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' AND '" . tgl_convert($this->input->get("tgl2")) . "'

          $kondisi

          group by t.SOANo 

          $having

          order by c.CsANo,t.SOANo asc";



          $data = $this->db->query($q)->result();

          $id = '-';
          $tot = 0;
          $krm = 0;
          $sis = 0;
          $byr = 0;

          $gtot = 0;
          $gkrm = 0;
          $gsis = 0;
          $gbyr = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != ($row->CsANo . ' - ' . ($row->CsNm == null ? $row->SOCsNm : $row->CsNm))) {

              $html .= '

              <tr class="bg-gray">

              <td colspan=5><b>Customer : ' . $row->CsANo . ' - ' . ($row->CsNm == null ? $row->SOCsNm : $row->CsNm) . '</b></td>

              <td colspan=4></td>

              </tr>';

              $id = $row->CsANo . ' - ' . ($row->CsNm == null ? $row->SOCsNm : $row->CsNm);
            }

            $sisa = $row->SOValue - $row->SOTotByr;

            $html .= '

            <tr>

            <td>' . tgl($row->SOTgl) . '</td>

            <td>' . $row->SOANo . '</td>

            <td class="center">' . $row->SOTipe . '</td>

            <td style="display:none">' . $row->CsANo . ' - ' . ($row->CsNm == null ? $row->SOCsNm : $row->CsNm) . '</td>

            <td>' . $row->SaNm . '</td>

            <td class="right">' . rp($row->SOValue) . '</td>

            <td class="right">' . rp($row->krm) . '</td>

            <td class="right">' . rp($row->SOTotByr) . '</td>

            <td class="right">' . rp($sisa) . '</td>

            <td>' . tgl($row->SOTglFnlz) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->CsANo) ? $row->CsANo . ' - ' . ($data[$i + 1]->CsNm == null ? $data[$i + 1]->SOCsNm : $data[$i + 1]->CsNm) : "";

            $tot += $row->SOValue;

            $krm += $row->krm;

            $byr += $row->SOTotByr;

            $sis += $sisa;





            if ($id != $next_id) {

              $gtot += $tot;

              $gsis += $sis;

              $gkrm += $krm;

              $gbyr += $byr;



              $html .= '

              <tr class="garis-bawah">

              <td colspan=5 class="right"><b>TOTAL UNTUK CUSTOMER ' . ($row->CsNm == null ? $row->SOCsNm : $row->CsNm) . ' : </b></td>

              <td class="right garis-atas"><b>' . rp($tot) . '</b></td>

              <td class="right garis-atas"><b>' . rp($krm) . '</b></td>

              <td class="right garis-atas"><b>' . rp($byr) . '</b></td>

              <td class="right garis-atas"><b>' . rp($sis) . '</b></td>

              <td></td>

              </tr>';

              $tot = 0;
              $krm = 0;
              $sis = 0;
              $byr = 0;
            }
          }



          $html .= '

          <tr><td colspan=8>&nbsp;</td></tr>

          <tr class="garis-bawah garis-atas bg-gray">

          <td colspan=5 class="right"><b>TOTAL KESELURUHAN : </b></td>

          <td class="right"><b>' . rp($gtot) . '</b></td>

          <td class="right"><b>' . rp($gkrm) . '</b></td>

          <td class="right"><b>' . rp($gbyr) . '</b></td>

          <td class="right"><b>' . rp($gsis) . '</b></td>

          <td></td>

          </tr>';

          $html .= '</tbody>

          </table>';



          $this->render($html);
        }



        function status_pembayaranso_tanggal($page = null)

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $csano = $this->input->get("csano");

          $cekcust = $this->input->get("cekcust");

          $st_kirim = $this->input->get("st_kirim");

          $st_lns = $this->input->get("st_lns");

          $st_fln = $this->input->get("st_fln");

          $cek_tglfnl = $this->input->get("cek_tglfnl");

          $tgl_fnl1 = tgl_convert($this->input->get("tgl_fnl1"));

          $tgl_fnl2  = tgl_convert($this->input->get("tgl_fnl2"));



          if ($cek_tglfnl == true) {

            $fnl = '<h5>Tanggal Finalize : ' . $tgl_fnl1 . ' s/d ' . $tgl_fnl2 . '</h5>';
          }

          $fnl = $cek_tglfnl == "true" ? 'Tanggal Finalize : ' . tgl($tgl_fnl1) . ' s/d ' . tgl($tgl_fnl2) . '' : 'Tanggal Finalize : TIDAK';

          $st_krm = $st_kirim == "all" ? "Status Kirim : Semua Kondisi" : "Status Kirim : " . $st_kirim;

          $st_lunas = $st_lns == "all" ? "Status Lunas : Semua Kondisi" : "Status Lunas : " . $st_lns;



          $html = '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=10>

          ' . $this->header("STATUS PEMBAYARAN SO", '

            <p class="span1"><b>Status Pembayaran SO Berdasarkan Tanggal SO</b></p>

            <p class="span1">Tanggal SO : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>

            <p class="span1"> ' . $fnl . '</p>

            <p class="span1"> ' . $st_krm . '</p>

            <p class="span1"> ' . $st_lunas . '</p>

            <p class="span1">Finalize : ' . $st_fln . '</p>') . '

          </td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td><b>No.SO</b></td>

          <td><b>Tipe</b></td>

          <td><b>Sales</b></td>

          <td><b>Customer</b></td>

          <td class="right" ><b>Total SO</b></td>

          <td class="right" ><b>Total Kirim</b></td>

          <td class="right" ><b>Total Bayar</b></td>

          <td class="right" ><b>Sisa Bayar</b></td>

          <td><b>Tgl Fnlz</b></td>

          </tr>

          </thead>

          <tbody>';



          $kondisi = "AND ";
          $having = "";

          if ($cekcust != "true") {

            $kondisi .= "c.CsANo='" . $csano . "' AND ";
          }

          if ($st_lns == "Ya") {

            $kondisi .= "IF(round(t.SOValue-t.SOTotByr,2)<=0, 'L','B') ='L' AND ";
          } else if ($st_lns == "Tidak") {

            $kondisi .= "IF(round(t.SOValue-t.SOTotByr,2)<=0, 'L','B') ='B' AND ";
          }

          if ($st_fln == "Ya") {

            $kondisi .= "IF(t.SOTglFnlz='', '0','1') ='1' AND ";
          } else if ($st_fln == "Tidak") {

            $kondisi .= "IF(t.SOTglFnlz='', '0','1') ='0' AND ";
          }



          if ($cek_tglfnl == "true") {

            $kondisi .= "t.SOTglFnlz between '" . $tgl_fnl1 . "' AND '" . $tgl_fnl2 . "' AND ";
          }



          if ($st_kirim == "Belum ada Pengiriman sama sekali") {

            $having .= "having(SUM(d.DSOQtyKrm)<=0)";
          } else if ($st_kirim == "Pengiriman belum lengkap") {

            $having .= "having(SUM(d.DSOQty) - SUM(d.DSOQtyKrm) >= 1)";
          } else if ($st_kirim == "Pengiriman Sudah Lengkap") {

            $having .= "having(IF(SUM(d.DSOQty) - SUM(d.DSOQtyKrm) > 0, 'B','L')='L')";
          } else {

            $having .= "";
          }



          $kondisi .= " TRUE";



          $q = "SELECT GROUP_CONCAT(DISTINCT e.SaNm) SaNm,c.CsANo,c.CsNm,t.*,d.DSOQtyKrm,d.DSOHrgSatNet,SUM(d.DSOQtyKrm*d.DSOHrgSatNet) krm FROM trso t 

          left join detso d on d.SOANo=t.SOANo

          left join mssales e on d.DSOSales=e.SaANo

          left join mscust c ON t.CsANo=c.CsANo

          WHERE t.SOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' AND '" . tgl_convert($this->input->get("tgl2")) . "'

          $kondisi

          group by t.SOANo

          $having

          order by t.SOTgl,t.SOANo";



          $data = $this->db->query($q)->result();

          $id = '';
          $tot = 0;
          $krm = 0;
          $sis = 0;
          $byr = 0;

          $gtot = 0;
          $gkrm = 0;
          $gsis = 0;
          $gbyr = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->SOTgl) {

              $html .= '

              <tr class="bg-gray garis-atas">

              <td colspan=3><b>Tanggal SO : ' . tgl($row->SOTgl) . '</b></td>

              <td><b></b></td> 

              <td colspan=5></td>

              </tr>';

              $id = $row->SOTgl;
            }

            $sisa = $row->SOValue - $row->SOTotByr;

            $html .= '

            <tr>

            <td>' . $row->SOANo . '</td>

            <td class="center">' . $row->SOTipe . '</td>

            <td>' . $row->SaNm . '</td>

            <td>' . $row->SOCsNm . '</td>

            <td nowrap class="right">' . rp($row->SOValue) . '</td>

            <td nowrap class="right">' . rp($row->krm) . '</td>

            <td nowrap class="right">' . rp($row->SOTotByr) . '</td>

            <td nowrap class="right">' . rp($sisa) . '</td>

            <td nowrap>' . tgl($row->SOTglFnlz) . '</td>

            </tr>';



            $next_id = isset($data[$i + 1]->SOTgl) ? $data[$i + 1]->SOTgl : "";

            $tot += $row->SOValue;

            $krm += $row->krm;

            $sis += $sisa;

            $byr += $row->SOTotByr;

            if ($row->SOTgl != $next_id) {

              $gtot += $tot;

              $gsis += $sis;

              $gkrm += $krm;

              $gbyr += $byr;



              $html .= '

              <tr class="bg-gray garis-bawah">

              <td colspan=4 class="right"><b>TOTAL SO PADA TGL ' . tgl($row->SOTgl) . ' : </b></td>

              <td nowrap class="right garis-atas"><b>' . rp($tot) . '</b></td>

              <td nowrap class="right garis-atas"><b>' . rp($krm) . '</b></td>

              <td nowrap class="right garis-atas"><b>' . rp($byr) . '</b></td>

              <td nowrap class="right garis-atas"><b>' . rp($sis) . '</b></td>

              <td nowrap></td>

              </tr>

              <tr><td colspan=9>&nbsp;</td></tr>';

              $tot = 0;
              $krm = 0;
              $sis = 0;
              $byr = 0;
            }
          }



          $html .= '

          <tr><td colspan=9>&nbsp;</td></tr>

          <tr class="bg-gray garis-atas garis-bawah">

          <td colspan=4 class="right"><b>TOTAL KESELURUHAN : </b></td>

          <td nowrap class="right"><b>' . rp($gtot) . '</b></td>

          <td nowrap class="right"><b>' . rp($gkrm) . '</b></td>

          <td nowrap class="right"><b>' . rp($gbyr) . '</b></td>

          <td nowrap class="right"><b>' . rp($gsis) . '</b></td>

          <td nowrap></td>

          </tr>';

          $html .= '</tbody>

          </table>';



          $this->render($html);
        }





        function lap_jurnal_kk()
        {
    //kas keluar
          $cek = $this->input->get("cekuser");
          $user = $this->input->get("namauser");
          $u = ($cek == "true" ? "All" : $user);

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $html = '
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan=6 style="border-bottom:1px solid #000;">
          ' . $this->header("TRANSAKSI JURNAL", '
            <h5 class="span1"><b>Jurnal Manual Kas Masuk, Jurnal Manual Kas Keluar.</b></h5>
            <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
            <h5 class="span2">User : ' . $u . '</h5>') . '
          </td>
          </tr>
          </thead>
          <tbody>';

    //KAS KELUAR
          $group = $this->Laporan_card_model->lap_jurnal_kk_group();
          if (count($group) > 0) {
            $html .= "<tr><td class='garis-bawah bg-gray' colspan='6'><b class='font14'>JURNAL MANUAL KAS KELUAR</b></td></tr>";
            foreach ($group as $row) {
              $html .= '<tr>
              <td><b>' . tgl($row->JmTgl) . '</b></td>
              <td><b>' . $row->JmANo . '</b></td>
              <td colspan=2 >Voucher: ' . $row->JmVouc . '</td>
              <td colspan=2 class="font10">Ket: ' . substr($row->JmKet, 0, 25) . '</td>
              </tr>';
              $detail = $this->Laporan_card_model->lap_jurnal_kk($row->JmANo);
              foreach ($detail as $data) {
                $html .= '<tr>
                <td>' . $data->AcPKd . '</td>
                <td>' . $data->AcPNm . '</td>
                <td>' . $data->DpKd . '</td>
                <td class="font10">' . substr($data->DJmKet, 0, 25) . '</td>
                <td class="right">' . rupiah($data->DJmSaldoD) . '</td>
                <td class="right">' . rupiah($data->DJmSaldoK) . '</td>
                </tr>';
        } //data
        $sum = $this->Laporan_card_model->sum_kk($row->JmANo);
        $html .= '<tr>
        <td></td>
        <td></td>
        <td colspan=2 class="garis-atas" style="padding-bottom:8px;"><b>TOTAL</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->d) . '</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->k) . '</b></td>
        </tr>';
      } //group

      $sumAll = $this->Laporan_card_model->sum_all();
      $html .= '<tr class="garis-atas garis-bawah bg-gray font14">
      <td colspan=4><b>TOTAL JURNAL MANUAL KAS KELUAR</b></td>
      <td class="right"><b>' . rupiah($sumAll->d) . '</b></td>
      <td class="right"><b>' . rupiah($sumAll->k) . '</b></td>
      </tr>';
    }
    $html .= "<tr><td colspan='6'>&nbsp;</td></tr>";

    //kas masuk
    $group = $this->Laporan_card_model->lap_jurnal_km_group();
    if (count($group) > 0) {
      $html .= "<tr><td colspan='6' class='garis-bawah garis-atas bg-gray font14'><b>JURNAL MANUAL KAS MASUK</b></td></tr>";
      foreach ($group as $row) {
        $html .= '<tr>
        <td><b>' . tgl($row->JmTgl) . '</b></td>
        <td><b>' . $row->JmANo . '</b></td>
        <td colspan=2>Voucher: ' . $row->JmVouc . '</td>
        <td colspan=2 class="font10">Ket: ' . substr($row->JmKet, 0, 40) . '</td>
        </tr>';

        $detail = $this->Laporan_card_model->lap_jurnal_km($row->JmANo);
        foreach ($detail as $data) {
          $html .= '<tr>
          <td>' . $data->AcPKd . '</td>
          <td>' . $data->AcPNm . '</td>
          <td>' . $data->DpKd . '</td>
          <td class="font10">' . substr($data->DJmKet, 0, 40) . '</td>
          <td class="right">' . rupiah($data->DJmSaldoD) . '</td>
          <td class="right">' . rupiah($data->DJmSaldoK) . '</td>
          </tr>';
        } //data

        $sum = $this->Laporan_card_model->sum_kk($row->JmANo);
        $html .= '<tr>
        <td></td>
        <td></td>
        <td class="garis-atas" style="padding-bottom:8px;" colspan=2 ><b>TOTAL</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->d) . '</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->k) . '</b></td>
        </tr>';
      } //group

      $sumAllKm = $this->Laporan_card_model->sum_allKm();
      $html .= '<tr class="garis-atas garis-bawah bg-gray font14">
      <td colspan=4><b>TOTAL JURNAL MANUAL KAS MASUK</b></td>
      <td class="right"><b>' . rupiah($sumAllKm->d) . '</b></td>
      <td class="right"><b>' . rupiah($sumAllKm->k) . '</b></td>
      </tr>';
    }

    $html .= '</tbody>
    </table>';

    $this->render($html);
  }

  function lap_jurnal_kk2()
  {
    //kas keluar
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("namauser");
    $u = ($cek == "true" ? "All" : $user);

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $html = '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan=6 style="border-bottom:1px solid #000;">
    ' . $this->header("TRANSAKSI JURNAL", '
      <h5 class="span1"><b>Jurnal Manual Kas Masuk, Jurnal Manual Kas Keluar.</b></h5>
      <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
      <h5 class="span2">User : ' . $u . '</h5>') . '
    </td>
    </tr>
    </thead>
    <tbody>';

    //KAS KELUAR
    $group = $this->Laporan_card_model->lap_jurnal_kk_group();
    if (count($group) > 0) {
      $html .= "<tr><td class='garis-bawah bg-gray' colspan='6'><b class='font14'>JURNAL MANUAL KAS KELUAR</b></td></tr>";
      foreach ($group as $row) {
        $html .=
        '<tr>
        <td><b>' . tgl($row->JmTgl) . '</b></td>
        <td><b>' . $row->JmANo . '</b></td>
        <td colspan=2 >Voucher: ' . $row->JmVouc . '</td>
        <td colspan=2 class="font10">Ket: ' . substr($row->JmKet, 0, 25) . '</td>
        </tr>';
        $detail = $this->Laporan_card_model->lap_jurnal_kk($row->JmANo);
        foreach ($detail as $data) {
          $html .=
          '<tr>
          <td>' . $data->AcPKd . '</td>
          <td>' . $data->AcPNm . '</td>
          <td>' . $data->DpKd . '</td>
          <td class="font10">' . substr($data->DJmKet, 0, 25) . '</td>
          <td class="right">' . rupiah($data->DJmSaldoD) . '</td>
          <td class="right">' . rupiah($data->DJmSaldoK) . '</td>
          </tr>';
        } //data
        $sum = $this->Laporan_card_model->sum_kk($row->JmANo);
        $html .=
        '<tr>
        <td></td>
        <td></td>
        <td colspan=2 class="garis-atas" style="padding-bottom:8px;"><b>TOTAL</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->d) . '</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->k) . '</b></td>
        </tr>';
      } //group
      $sumAll = $this->Laporan_card_model->sum_all();

      $html .=
      '<tr class="garis-atas garis-bawah bg-gray font14">
      <td colspan=4><b>TOTAL JURNAL MANUAL KAS KELUAR</b></td>
      <td class="right"><b>' . rupiah($sumAll->d) . '</b></td>
      <td class="right"><b>' . rupiah($sumAll->k) . '</b></td>
      </tr>';
    }

    $html .= "<tr><td colspan='6'>&nbsp;</td></tr>";

    //kas masuk
    $group = $this->Laporan_card_model->lap_jurnal_km_group();
    if (count($group) > 0) {
      $html .= "<tr><td colspan='6' class='garis-bawah garis-atas bg-gray font14'><b>JURNAL MANUAL KAS MASUK</b></td></tr>";
      foreach ($group as $row) {
        $html .=
        '<tr>
        <td><b>' . tgl($row->JmTgl) . '</b></td>
        <td><b>' . $row->JmANo . '</b></td>
        <td colspan=2>Voucher: ' . $row->JmVouc . '</td>
        <td colspan=2 class="font10">Ket: ' . substr($row->JmKet, 0, 40) . '</td>
        </tr>';

        $detail = $this->Laporan_card_model->lap_jurnal_km($row->JmANo);

        foreach ($detail as $data) {
          $html .= '<tr>
          <td>' . $data->AcPKd . '</td>
          <td>' . $data->AcPNm . '</td>
          <td>' . $data->DpKd . '</td>
          <td class="font10">' . substr($data->DJmKet, 0, 40) . '</td>
          <td class="right">' . rupiah($data->DJmSaldoD) . '</td>
          <td class="right">' . rupiah($data->DJmSaldoK) . '</td>
          </tr>';
        } //data
        $sum = $this->Laporan_card_model->sum_kk($row->JmANo);

        $html .=
        '<tr>
        <td></td>
        <td></td>
        <td class="garis-atas" style="padding-bottom:8px;" colspan=2 ><b>TOTAL</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->d) . '</b></td>
        <td class="garis-atas" align="right" style="padding-bottom:8px;"><b>' . rupiah($sum->k) . '</b></td>
        </tr>';
      } //group
      $sumAllKm = $this->Laporan_card_model->sum_allKm();

      $html .=
      '<tr class="garis-atas garis-bawah bg-gray font14">
      <td colspan=4><b>TOTAL JURNAL MANUAL KAS MASUK</b></td>
      <td class="right"><b>' . rupiah($sumAllKm->d) . '</b></td>
      <td class="right"><b>' . rupiah($sumAllKm->k) . '</b></td>
      </tr>';
    }

    $html .=
    '</tbody>
    </table>';

    $this->render($html);
  }

  function lap_penjualan()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("namauser");
    $u = ($cek == "true" ? "All" : $user);

    $tgl_so2 = tgl_convert($this->input->get("tgl2"));
    $tgl_so1 = tgl_convert($this->input->get("tgl1"));
    $tglpos1 = tgl_convert($this->input->get("tglpos1"));
    $tglpos2 = tgl_convert($this->input->get("tglpos2"));
    $tglrj = tgl_convert($this->input->get("tglrj"));
    $tglrj2 = tgl_convert($this->input->get("tglrj2"));
    $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));
    $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));
    $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));
    $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));
    $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));
    $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));
    $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));
    $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));
    $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));
    $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));
    $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));
    $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));
    $merk = $this->input->get("merk");
    $sales = $this->input->get("sales");
    $namasales = $this->input->get("namasales");
    $supplier = $this->input->get("supplier");
    $namasupp = $this->input->get("namasupp");
    $produk = $this->input->get("produk");
    $stts = $this->input->get("stts");
    $PdPajak = $this->input->get("PdPajak");
    $PdKonsy = $this->input->get("PdKonsy");
    $kat = $this->input->get("kat");
    $jns = $this->input->get("jns");
    $hpp = $this->input->get("hpp");
    $hpp_cek = $this->input->get("hpp_cek");
    $hrg_cek = $this->input->get("hrg_cek");
    $hanya_total = $this->input->get("hanya_total");
    $margin_cek = $this->input->get("margin_cek");
    $ref_final = $this->input->get("ref_final");
    $ref_lunas = $this->input->get("ref_lunas");
    $p2_tgl_ret = $this->input->get("p2_tgl_ret");
    $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");
    $jnssok = $this->input->get("jnssok");
    $jnssod = $this->input->get("jnssod");
    $jnssoc = $this->input->get("jnssoc");
    $ref = $this->input->get("ref");
    $omset = $this->input->get("omset");
    $csano = $this->input->get("csano");
    $cek_ret_so = $this->input->get("cek_ret_so");
    $refposo = $this->input->get("p2_ref_po");
    $refrjtr = $this->input->get("refrjtr");
  // do
    $ref_tgl_do = $this->input->get("ref_tgl_do");
    $reftgl_bk = $this->input->get("reftgl_bk");
    $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));
    $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));
    $stts_bk = $this->input->get("stts_bk");
    $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));
    $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));
    $stts_fnl = $this->input->get("stts_fnl");
    $stts_lns = $this->input->get("stts_lns");
    $stts_bm = $this->input->get("stts_bm");
    $tglbm1 = tgl_convert($this->input->get("tglbm1"));
    $tglbm2 = tgl_convert($this->input->get("tglbm2"));
    $tglbl1 = tgl_convert($this->input->get("tglbl1"));
    $tglbl2 = tgl_convert($this->input->get("tglbl2"));
    $tgl_ps = tgl_convert($this->input->get("tgl_ps"));
    $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));
    $tgl_ps = tgl_convert($this->input->get("tgl_ps"));
    $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));
    $stts_bl = $this->input->get("stts_bl");
    $refretpos = $this->input->get("refretpos");
    $refpos = $this->input->get("refpos");
    $refso = $this->input->get("refso");
    $cknoso = $this->input->get("cknoso");
    $noso = $this->input->get("noso");
    $ref_tgl_so = $this->input->get("ref_tgl_so");
    $tag = $this->input->get("tag");
    $nottag = $this->input->get("nottag");
    $not_tag = $this->input->get("not_tag");
    $margin = $this->input->get("margin");
    $nilai_hpp = $this->input->get("nilai_hpp");
    $periode_hpp = substr($this->input->get("tglhpp_thn"),2,4).$this->input->get("tglhpp_bln");
    $order = $this->input->get("order");
    ini_set('memory_limit','1024M');
    $user = $this->db->query("select * from msuserid where UsrANo='".$this->session->userdata("user_id")."'")->row();
    $dataposo = $refposo=="YA"?"PO ref SO,":"";
    $dataretso = $cek_ret_so=="YA"?"RETUR SO,":"";
    $dataretpos = $refretpos =="YA"?"RETUR POS,":"";
    $datapos = $refpos =="YA"?"POS,":"";
  // hpp
    if($hpp=="HPP Pembukuan"){
      $fil_hpp = " Periode : ".$periode_hpp."";
    }else{
      $fil_hpp="";
    }

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "' limit 1")->row();

    $html = '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan="12">
    <div class="kiri">
    <h3 class="span1"><b>TRANSAKSI PENJUALAN</b></h3>
    <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
    <h5 class="span2">User : ' . $u . '</h5>
    </div>
    <div colspan="5" class="right">
    <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </div>
    </td>
    </tr>
    </thead>
    <tbody>
    <tr class="garis-atas garis-bawah">
    <td><b>Tanggal</b></td>
    <td><b>Barcode</b></td>
    <td style="width:300px;"><b>Produk</b></td>
    <td><b>Qty</b></td>
    <td class="right"><b>Harga Satuan</b></td>
    <td class="right"><b>Penjualan</b></td>
    <td class="right"><b>HPP</b></td>
    <td class="right"><b>Margin</b></td>
    </tr>';

    $kondisi = "WHERE ";
    if ($merk!="all") {
      $kondisi .= "p.MrANo='".$merk."' AND ";
    } 
    if($supplier!="all") {
      $kondisi .= "p.SpANo='".$supplier."' AND ";
    } 
    if($sales!="all") {
      $kondisi .= "a.DSOSales='".$sales."' AND ";
    }
    if ($tag!="all") {
      $kondisi .= "tg.TgANo like '%".$tag."%' AND ";
    } 
    if($produk!="all") {
      $kondisi .= "p.PdANo='".$produk."' AND ";
    }
    if($PdPajak!="all") {
      $kondisi .= "p.PdPajak='".$PdPajak."' AND ";
    }
    if($PdKonsy!="all") {
      $kondisi .= "p.PdKonsy='".$PdKonsy."' AND ";
    }
    if(substr($kat, 0, 3)=='div') {
      $kat = substr($kat, 3);
      $kondisi .= "skd.KtgANo='".$kat."' AND ";
    } else if(substr($kat, 0, 3)=='dep') {
      $kat = substr($kat, 3);
      $kondisi .= "skc.KtgANo='".$kat."' AND ";
    } else if($kat!="all") {
      $kondisi .= "jn.KtgANo='".$kat."' AND ";
    }
    if($jns!="all") {
      $kondisi .= "jn.JnsAno='".$jns."' AND ";
    }
    if($csano!="all") {
      $kondisi .= "a.CsANo='".$csano."' AND ";
    }
    if ($nilai_hpp!="ALL") {
      $kondisi .= "DSOHPP$nilai_hpp AND ";
    }
    if ($nottag=="yes") {
      $kondisi .= "tg.TgANo<>'".$not_tag."' AND ";
    }  
    $kondisi .= " TRUE";
// do bk
    $bk = "";
    if ($stts_bk=="Ya") {
      $bk = "and td.DOTglBK<>''";
    }else if($stts_bk=="Tidak"){
      $bk = "and td.DOTglBK=''";
    }
  // bm retur
    $bm = "";
    if ($stts_bm=="Ya") {
      $bm = "and r.RJTglBM between '".$tglbm1."' and '".$tglbm2."' and r.RJTglBM<>''";
    }else if($stts_bm=="Tidak"){
      $bm = "and r.RJTglBM=''";
    }
  // po so
    $bl ="";
    if ($stts_bl=="Ya") {
      $bl = "and c.BLTgl between '".$tglbl1."' and '".$tglbl2."'";
    }else if($stts_bl=="Tidak"){
      $bl = "AND d.DSOstBL='N'";
    }
    $final = "";
    if ($stts_fnl=="Ya") {
      $final = "and t.SOTglFnlz <> '' ";
    }else if($stts_fnl=="Tidak"){
      $final = "and t.SOTglFnlz = '' ";
    }
    if ($stts_fnl=="Ya" && $ref_final=="YA") {
      $tglfinal = "and t.SOTglFnlz between '".$tgl_fnl."' and '".$tgl_fnl2."'";
    }else{
      $tglfinal ="";
    }
  // lunas
    if ($stts_lns=="Ya") {
      $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
    }else if($stts_lns=="Tidak"){
      $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
    }else{
      $lunas ="";
    }
    $tgllunas = "";
    if ($stts_lns=="Ya" && $ref_lunas=="YA") {
      $tgllunas = "and b.BSOTgl between '".$tgl_lunas."' and '".$tgl_lunas2."'";
    }
    $tglso = "";
    $tgldo = "";
    $tglbk = "";
    if ($ref_tgl_so=="YA") {
      $tglso = "and t.SOTgl between '".$tgl_so1."' and '".$tgl_so2."'";
    }
    if ($ref_tgl_do=="YA") {
      $tgldo = "and td.DOTgl between '".$p2_dotgl1."' and '".$p2_dotgl2."'";
    }
    if ($reftgl_bk=="YA" && $stts_bk=="Ya") {
      $tglbk = "and td.DOTglBK between '".$tgl_bk1."' and '".$tgl_bk2."'";
    }
  // hpp
    if ($hpp=="HPP Saat Penjualan") {
      $qhpp = "";
      $kol_hpp ="d.DSOHPP,";
      $kol_hppr ="j.DRJHPP DSOHPP,";
    }else if($hpp=="HPP Saat Ini"){
      $qhpp = "";
      $kol_hpp ="hr.PdHrgBeliNet DSOHPP,";
      $kol_hppr ="hr.PdHrgBeliNet DSOHPP,";
    }else if($hpp=="HPP Pembukuan"){
      $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";
      $kol_hpp ="hp.HPPAve DSOHPP,";
      $kol_hppr ="hp.HPPAve DSOHPP,";
    }else{ 
      $qhpp ="";
      $kol_hpp ="hr.PdHrgBeliNet DSOHPP,";
      $kol_hppr ="hr.PdHrgBeliNet DSOHPP,";
    }
    if ($margin!="all") {
      $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
    }else{
      $having_margin = "";
    }
    $jnsso = "";
    $jnsdo = "";
    $jnsrj = "";
    $jnspos = "";
    $jnspo = "";
    $jnsrjtr = "";
    $jnsrjpos = "";
    $tgl_poso = "";
    $tglpos="";
    if ($refso=="YA") {
      if ($ref=="DO") {
        $jnsso = "";
        $jnsdo = "DO";
      }else{
        $jnsdo = "";
        $jnsso = "SO";
      }
    }
    if ($refpos=="YA") {
      $tglpos ="AND t.SOTgl between '$tglpos1' and '$tglpos2'";
      $jnspos = "POS";
    }
    if ($cek_ret_so=="YA") {
      $jnsrj = "RJ";
    }
    if ($refrjtr=="YA") {
      $jnsrjtr = "RJTR";
    }
    if ($refretpos=="YA") {
      $jnsrjpos = "RJPOS";
    }
    if ($refposo=="YA" && $refso=="YA") {
      $tgl_poso = "AND a.POTgl BETWEEN '".$tgl_ps."' AND '".$tgl_ps2."'";
      $jnspo = "PO";
    }

    $q="aSELECT a.*, p.PdNm,p.PdSat, s.SpANo,s.SpNm, jn.*, k.*, m.*, tg.TgANo FROM (".
      ($jnsdo=="DO"?"SELECT t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,d.DSOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP, dd.NoFaktur
        FROM trdo td 
        LEFT join detdo dd ON td.DOANo=dd.DOANo
        LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo".($tgllunas!=""?"
          LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo":"")."
        LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq
        where td.DOTgl<>''

        AND (t.SOTipe='".$jnssok."' OR t.SOTipe='".$jnssod."' OR t.SOTipe='".$jnssoc."')
        UNION ALL":"")
      .($jnsso=="SO"?"SELECT t.SOCsNm,'SO' jns,d.DSOSeq DDOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo".($tgllunas!=""?"
          LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo":"")."
        WHERE t.SOPOS='N' 

        AND (t.SOTipe='".$jnssok."' OR t.SOTipe='".$jnssod."' OR t.SOTipe='".$jnssoc."')
        UNION ALL":"")."
      SELECT t.SOCsNm,'POS' jns,d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur
      FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo".($tgllunas!=""?"
        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo":"")."
      WHERE t.SOPOS='Y' 
   
      UNION ALL
      SELECT  t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur
      FROM trretj r 
      LEFT JOIN detretj j ON r.RJANo=j.RJANo
      LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
      LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo
      AND d.PdANo = j.PdANo
      AND d.DSOSeq = j.DRJSeq
      WHERE t.SOPOS='N'
      AND (t.SOTipe='".$jnssok."' OR t.SOTipe='".$jnssod."' OR t.SOTipe='".$jnssoc."')
   
      UNION ALL
      SELECT  t.SOCsNm,'RJPOS',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur
      FROM trretj r 
      LEFT JOIN detretj j ON r.RJANo=j.RJANo
      LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
      LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo
      AND d.PdANo = j.PdANo
      AND d.DSOSeq = j.DRJSeq
      WHERE t.SOPOS='Y'
      AND (t.SOTipe='".$jnssok."' OR t.SOTipe='".$jnssod."' OR t.SOTipe='".$jnssoc."')
   
      UNION ALL
      SELECT  r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur
      FROM trrjtr r 
      LEFT JOIN detrjtr j ON r.RJANo=j.RJANo
      LEFT JOIN msprod p ON p.PdANo=j.PdANo
 
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      WHERE r.RJTgl between '$tgl_so1' and '$tgl_so2'
     
      UNION ALL
      SELECT t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
      FROM trporefso a
      LEFT JOIN detporefso b ON a.PSANo=b.PSANo
      LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo
      LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq
      LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'
      WHERE a.POTgl<>''
 ) a
      LEFT JOIN msprod p ON p.PdANo=a.PdANo
  
      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
      left join mssupp s on s.SpANo=p.SpANo
      left join msjnsprod jn on jn.JnsAno=p.JnsAno
      left join msktgprod k on k.KtgANo=jn.KtgANo
      LEFT JOIN msmerk m ON m.MrANo=p.MrANo
      left join (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg on tg.SOANo=left(a.SOANo,15)
      LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo
      LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo
      LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo
      LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo
      
   
      ORDER BY m.MrANo ASC,$order asc, a.SOANo asc";
      
      $data = $this->db->query($q)->result();
      $id = ''; $qty=0;$hpp=0;$pen=0;$qtytot=0;$total=0;$hpptot=0;$mrgntot=0;$mrgn=0;$mrgnp=0;
      for ($i=0; $i < count($data); $i++) {
       $row = $data[$i];
       if ($id!=$row->MrANo) {
        $html .='
        <tr class="garis-atas">
        <td colspan=12><b>Merk : '.$row->MrNm.'</b></td>
        </tr>';
        $id = $row->MrANo;
      }
      $tot= $row->DSOQty*$row->DSOHrgSatNet;
      $hppp= $row->DSOQty*$row->DSOHPP;
      $mrgnnp = ROUND(($tot-$hppp)/$tot*100);
      $mrgnn = ($tot-$hppp);
      $html .='
      <tr>
      <td nowrap>'.tgl($row->SOTgl).'</td>';
      if ($ref=="DO" && cek_akses("fpdo")==1) {
        $html .='<td nowrap>'.$row->NoFaktur.'</td>';
      }
      $html .='<td nowrap>'.$row->SOANo.'</td>
      <td nowrap>'.$row->PdANo.'</td>
      <td>'.$row->PdNm.'</td>
      <td nowrap>'.$row->DSOQty.'</td>
      <td nowrap>'.$row->PdSat.'</td>';
      if ($hrg_cek=="ok") {
        $html .='<td nowrap class="right">'.rp($row->DSOHrgSatNet).'</td>
        <td nowrap class="right">'.rp($tot).'</td>';
        if ($hpp_cek=="ok") {  $html .='<td nowrap class="right">'.rp($hppp).'</td>'; }
        if ($margin_cek=="ok") {
          $html .='<td nowrap class="right">'.rp($tot-$hppp).'</td>
          <td nowrap class="right">'.$mrgnnp.'%</td>';
        }
      }
      $html .='</tr>';
      $next_id = isset($data[$i+1]->MrANo)?$data[$i+1]->MrANo:"";
      $qty += $row->DSOQty;
      $pen += $tot;
      $hpp += $hppp;
      $mrgn += $mrgnn;
      $mrgnp += $mrgnnp;
      if ($row->MrANo!=$next_id) {
        $total += $pen;
        $qtytot += $qty;
        $hpptot += $hpp;
        $mrgntot += $mrgn;
        $html .='
        <tr>';
        $html .='<td colspan=2><b>Total QTY : '.$qty.'</b></td>';
        if ($hanya_total){$html .='<td colspan=3><b>PENJUALAN  : '.rp($pen).'</b></td>';}
        if ($hpp_cek=="ok") {$html .='<td colspan=2 class="text-left"><b>HPP  : '.rp($hpp).'</b></td>'; }
        if ($margin_cek=="ok") {$html .='<td colspan=3><b>Margin : '.round(($mrgn/$pen)*100).'% = '.rp($mrgn).'</b></td>';}
        $html .='</tr>';
        $qty=0;$hpp=0;$pen=0;$mrgn=0;$mrgnp=0;
      }
    }
    $html .='
    <tr style="color:red" class="garis-atas">
    <td class="garis-atas" colspan=2><b>Grand Total QTY  : '.$qtytot.'</b></td>';
    $totalif = rp($total);
    $html .='<td colspan=3 class="garis-atas">';if ($hrg_cek=="ok") {$html .='<b>PENJUALAN  : '.$totalif.'</b></td>';}
    $html .='<td colspan=4 class="garis-atas">';if ($margin_cek=="ok") {$html .='<b>Margin : '.round(($mrgntot/$total)*100).'% = '.rp($mrgntot).'</b>';}
    $html .='</td>';
    $html .='<td colspan=3 class="garis-atas text-center"><b>'.($hpp_cek=="ok"?'HPP   '.rp($hpptot):"").'</b></td>';
    $html .='</tr>';
    $html .='</tbody>
    </table>';
    $this->render($html);
  }

  function lap_penj_bymerk()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("namauser");
    $u = ($cek == "true" ? "All" : $user);

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $html =
    '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan="12">
    <div class="kiri">
    <h3 class="span1"><b>TRANSAKSI PENJUALAN By Merk</b></h3>
    <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
    <h5 class="span2">User : ' . $u . '</h5>
    </div>
    <div colspan="5" class="right">
    <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </div>
    </td>
    </tr>
    </thead>
    <tbody>
    <tr class="garis-atas garis-bawah">
    <td><b>Tanggal</b></td>
    <td><b>No transaksi</b></td>
    <td><b>Barcode</b></td>
    <td style="width:300px;"><b>Produk</b></td>
    <td><b>Qty</b></td>
    <td class="right"><b>Harga Satuan</b></td>
    <td class="right"><b>Penjualan</b></td>
    <td class="right"><b>HPP</b></td>
    <td class="right"><b>Margin</b></td>
    </tr>';

    $q = "SELECT * 
    FROM trso t
    LEFT JOIN detso d ON t.SOANo = d.SOANo
    LEFT JOIN msprod p on d.PdANo = p.PdANo
    LEFT JOIN mspdhrg h on p.PdANo = h.PdANo
    LEFT JOIN msmerk m on p.MrANo = m.MrANo";

    $data = $this->db->query($q)->result();

    $id = '';
    $qty = 0;
    $hpp = 0;
    $pen = 0;
    $qtytot = 0;
    $total = 0;
    $hpptot = 0;
    $mrgntot = 0;
    $mrgn = 0;
    $mrgnp = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      if ($id != $row->MrANo) {
        $html .= '
        <tr class="garis-atas bg-gray">
        <td colspan=12><b>Merk : ' . $row->MrNm . '</b></td>
        </tr>';
        $id = $row->MrANo;
      }

      $tot = $row->DSOQty * $row->DSOHrgSatNet;
      $hppp = $row->DSOQty * $row->DSOHPP;
      $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);
      $mrgnn = ($tot - $hppp);

      $html .= '
      <tr>
      <td nowrap>' . tgl($row->SOTgl) . '</td>
      <td nowrap>' . $row->SOANo . '</td>
      <td nowrap>' . $row->PdANo . '</td>
      <td>' . $row->PdNm . '</td>
      <td nowrap>' . $row->DSOQty . ' ' . $row->PdSat . '</td>
      <td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>
      <td nowrap class="right">' . rp($tot) . '</td>
      <td nowrap class="right">' . rp($hppp) . '</td>
      <td nowrap class="right">' . rp($tot - $hppp) . ' (' . $mrgnnp . '%)' . '</td>
      </tr>';

      $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

      $qty += $row->DSOQty;
      $pen += $tot;
      $hpp += $hppp;
      $mrgn += $mrgnn;
      $mrgnp += $mrgnnp;

      if ($row->MrANo != $next_id) {
        $total += $pen;
        $qtytot += $qty;
        $hpptot += $hpp;
        $mrgntot += $mrgn;

        $html .= '
        <tr>
        <td colspan=6><b>Total QTY : ' . $qty . '</b></td>
        <td colspan=1 class="right"><b>PENJUALAN  : ' . rp($pen) . '</b></td>
        <td colspan=1 class="right"><b>HPP  : ' . rp($hpp) . '</b></td>
        <td colspan=1 class="right"><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>
        </tr>';

        $qty = 0;
        $hpp = 0;
        $pen = 0;
        $mrgn = 0;
        $mrgnp = 0;
      }
    }

    $totalif = rp($total);

    $html .= '
    <tr style="color:red" class="garis-atas">
    <td colspan=6 class="garis-atas" colspan=2><b>Grand Total QTY  : ' . $qtytot . '</b></td>
    <td colspan=1 class="garis-atas right">
    <b>PENJUALAN  : ' . $totalif . '</b>
    </td>
    </tr>';

    $html .= '
    </tbody>
    </table>';

    $this->render($html);
  }

  function lap_penj_bysales()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("namauser");
    $u = ($cek == "true" ? "All" : $user);

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $html =
    '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan="12">
    <div class="kiri">
    <h3 class="span1"><b>TRANSAKSI PENJUALAN By Sales</b></h3>
    <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
    <h5 class="span2">User : ' . $u . '</h5>
    </div>
    <div colspan="5" class="right">
    <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </div>
    </td>
    </tr>
    </thead>
    <tbody>
    <tr class="garis-atas garis-bawah">
    <td><b>Tanggal</b></td>
    <td><b>No transaksi</b></td>
    <td><b>Barcode</b></td>
    <td style="width:300px;"><b>Produk</b></td>
    <td><b>Qty</b></td>
    <td class="right"><b>Harga Satuan</b></td>
    <td class="right"><b>Penjualan</b></td>
    <td class="right"><b>HPP</b></td>
    <td class="right"><b>Margin</b></td>
    </tr>';

    $q = "SELECT * 
    FROM trso t
    LEFT JOIN detso d ON t.SOANo = d.SOANo
    LEFT JOIN msprod p on d.PdANo = p.PdANo
    LEFT JOIN mspdhrg h on p.PdANo = h.PdANo
    LEFT JOIN msmerk m on p.MrANo = m.MrANo
    LEFT JOIN mssales s on d.DSOSales = s.SaANo";

    $data = $this->db->query($q)->result();

    $id = '';
    $qty = 0;
    $hpp = 0;
    $pen = 0;
    $qtytot = 0;
    $total = 0;
    $hpptot = 0;
    $mrgntot = 0;
    $mrgn = 0;
    $mrgnp = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      if ($id != $row->DSOSales) {
        $html .= '
        <tr class="garis-atas bg-gray">
        <td colspan=12><b>Sales : ' . $row->SaNm . '</b></td>
        </tr>';
        $id = $row->DSOSales;
      }

      $tot = $row->DSOQty * $row->DSOHrgSatNet;
      $hppp = $row->DSOQty * $row->DSOHPP;
      $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);
      $mrgnn = ($tot - $hppp);

      $html .= '
      <tr>
      <td nowrap>' . tgl($row->SOTgl) . '</td>
      <td nowrap>' . $row->SOANo . '</td>
      <td nowrap>' . $row->PdANo . '</td>
      <td>' . $row->PdNm . '</td>
      <td nowrap>' . $row->DSOQty . ' ' . $row->PdSat . '</td>
      <td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>
      <td nowrap class="right">' . rp($tot) . '</td>
      <td nowrap class="right">' . rp($hppp) . '</td>
      <td nowrap class="right">' . rp($tot - $hppp) . ' (' . $mrgnnp . '%)' . '</td>
      </tr>';

      $next_id = isset($data[$i + 1]->DSOSales) ? $data[$i + 1]->DSOSales : "";

      $qty += $row->DSOQty;
      $pen += $tot;
      $hpp += $hppp;
      $mrgn += $mrgnn;
      $mrgnp += $mrgnnp;

      if ($row->DSOSales != $next_id) {
        $total += $pen;
        $qtytot += $qty;
        $hpptot += $hpp;
        $mrgntot += $mrgn;

        $html .= '
        <tr>
        <td colspan=6><b>Total QTY : ' . $qty . '</b></td>
        <td colspan=1 class="right"><b>PENJUALAN  : ' . rp($pen) . '</b></td>
        <td colspan=1 class="right"><b>HPP  : ' . rp($hpp) . '</b></td>
        <td colspan=1 class="right"><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>
        </tr>';

        $qty = 0;
        $hpp = 0;
        $pen = 0;
        $mrgn = 0;
        $mrgnp = 0;
      }
    }

    $totalif = rp($total);

    $html .= '
    <tr style="color:red" class="garis-atas">
    <td colspan=6 class="garis-atas" colspan=2><b>Grand Total QTY  : ' . $qtytot . '</b></td>
    <td colspan=1 class="garis-atas right">
    <b>PENJUALAN  : ' . $totalif . '</b>
    </td>
    </tr>';

    $html .= '
    </tbody>
    </table>';

    $this->render($html);
  }

  function lap_penj_bycust()
  {
    $cek = $this->input->get("cekuser");
    $user = $this->input->get("namauser");
    $u = ($cek == "true" ? "All" : $user);

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $html =
    '
    <table class="tabel" id="tabel_excel">
    <thead>
    <tr>
    <td colspan="12">
    <div class="kiri">
    <h3 class="span1"><b>TRANSAKSI PENJUALAN By Customer</b></h3>
    <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
    <h5 class="span2">User : ' . $u . '</h5>
    </div>
    <div colspan="5" class="right">
    <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>
    <h4 class="red span1">' . getconfig("kota") . '</h4>
    </div>
    </td>
    </tr>
    </thead>
    <tbody>
    <tr class="garis-atas garis-bawah">
    <td><b>Tanggal</b></td>
    <td><b>No transaksi</b></td>
    <td><b>Barcode</b></td>
    <td style="width:300px;"><b>Produk</b></td>
    <td><b>Qty</b></td>
    <td class="right"><b>Harga Satuan</b></td>
    <td class="right"><b>Penjualan</b></td>
    <td class="right"><b>HPP</b></td>
    <td class="right"><b>Margin</b></td>
    </tr>';

    $q = "SELECT * 
    FROM trso t
    LEFT JOIN detso d ON t.SOANo = d.SOANo
    LEFT JOIN msprod p on d.PdANo = p.PdANo
    LEFT JOIN mspdhrg h on p.PdANo = h.PdANo
    LEFT JOIN msmerk m on p.MrANo = m.MrANo
    LEFT JOIN mssales s on d.DSOSales = s.SaANo";

    $data = $this->db->query($q)->result();

    $id = '';
    $qty = 0;
    $hpp = 0;
    $pen = 0;
    $qtytot = 0;
    $total = 0;
    $hpptot = 0;
    $mrgntot = 0;
    $mrgn = 0;
    $mrgnp = 0;

    for ($i = 0; $i < count($data); $i++) {
      $row = $data[$i];
      if ($id != $row->CsANo) {
        $html .= '
        <tr class="garis-atas bg-gray">
        <td colspan=12><b>Customer : ' . $row->SOCsNm . '</b></td>
        </tr>';
        $id = $row->CsANo;
      }

      $tot = $row->DSOQty * $row->DSOHrgSatNet;
      $hppp = $row->DSOQty * $row->DSOHPP;
      $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);
      $mrgnn = ($tot - $hppp);

      $html .= '
      <tr>
      <td nowrap>' . tgl($row->SOTgl) . '</td>
      <td nowrap>' . $row->SOANo . '</td>
      <td nowrap>' . $row->PdANo . '</td>
      <td>' . $row->PdNm . '</td>
      <td nowrap>' . $row->DSOQty . ' ' . $row->PdSat . '</td>
      <td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>
      <td nowrap class="right">' . rp($tot) . '</td>
      <td nowrap class="right">' . rp($hppp) . '</td>
      <td nowrap class="right">' . rp($tot - $hppp) . ' (' . $mrgnnp . '%)' . '</td>
      </tr>';

      $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";

      $qty += $row->DSOQty;
      $pen += $tot;
      $hpp += $hppp;
      $mrgn += $mrgnn;
      $mrgnp += $mrgnnp;

      if ($row->CsANo != $next_id) {
        $total += $pen;
        $qtytot += $qty;
        $hpptot += $hpp;
        $mrgntot += $mrgn;

        $html .= '
        <tr>
        <td colspan=6><b>Total QTY : ' . $qty . '</b></td>
        <td colspan=1 class="right"><b>PENJUALAN  : ' . rp($pen) . '</b></td>
        <td colspan=1 class="right"><b>HPP  : ' . rp($hpp) . '</b></td>
        <td colspan=1 class="right"><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>
        </tr>';

        $qty = 0;
        $hpp = 0;
        $pen = 0;
        $mrgn = 0;
        $mrgnp = 0;
      }
    }

    $totalif = rp($total);

    $html .= '
    <tr style="color:red" class="garis-atas">
    <td colspan=6 class="garis-atas" colspan=2><b>Grand Total QTY  : ' . $qtytot . '</b></td>
    <td colspan=1 class="garis-atas right">
    <b>PENJUALAN  : ' . $totalif . '</b>
    </td>
    </tr>';

    $html .= '
    </tbody>
    </table>';

    $this->render($html);
  }

  function cari_tpbayar()
  {
  }



  public function cari_user()
  {

    $keyword = $this->input->get("query", TRUE);

    $data = $this->db->query("SELECT * FROM msuserid

      where UsrNm like '" . $keyword . "%' and UsrLock='N' order by UsrNm limit 20");



    $arr['query'] = $keyword;

    foreach ($data->result() as $row) {

      $arr['suggestions'][] = array(

        'value' => $row->UsrNm,

        'id' => $row->UsrANo,

        'nama' => $row->UsrNm,

      );
    }

    if ($data->num_rows() > 0) {

      echo json_encode($arr);
    } else { // jika tidak ditemukan

      $arr['suggestions'][] = array(

        'value' => "User tidak ditemukan",

        'id' => "",

        'nama' => "",

      );

      echo json_encode($arr);
    }
  }

  // =================laporan 2 =======================

  function detail_omset_sales($page = null)

  {

    if (!$this->input->is_ajax_request()) {

      exit('No direct script access allowed');
    } else {

      $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

      $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

      $tgl_so2 = tgl_convert($this->input->get("tgl2"));

      $tglso = tgl_convert($this->input->get("tgl1"));

      $tglrj = tgl_convert($this->input->get("tglrj"));

      $tglrj2 = tgl_convert($this->input->get("tglrj2"));

      $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

      $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

      $merk = $this->input->get("merk");

      $sales = $this->input->get("sales");

      $supplier = $this->input->get("supplier");

      $produk = $this->input->get("produk");

      $stts = $this->input->get("stts");

      $PdPajak = $this->input->get("PdPajak");

      $PdKonsy = $this->input->get("PdKonsy");

      $kat = $this->input->get("kat");

      $jns = $this->input->get("jns");

      $hpp = $this->input->get("hpp");

      $hpp_cek = $this->input->get("hpp_cek");

      $hppcek = $this->input->get("hppcek");

      $jnsso = $this->input->get("jnsso");

      $ref = $this->input->get("ref");

      $omset = $this->input->get("omset");

      $csano = $this->input->get("csano");



      ini_set('memory_limit', '1024M');

      $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



      $html .= '

      <table class="tabel" id="tabel_excel">

      <thead>

      <tr>

      <td colspan=7>

      <div class="judulatas">

      <h3><b>LAPORAN BONUS SALES</b></h3>

      </div>

      <div class="kiri">

      <h6 class="span1">[' . $hpp . ']</h6>

      <h6 class="span1">Jenis SO/Retur SO:' . $jnsso . '</h6>

      <h5 class="span2">POS, Tanggal : ' . ($tglso) . ' s.d ' . ($tgl_so2) . ' </h5>

      <h6 class="span1">[Berdasarkan Data ' . $ref . ']</h6>

      <h6 class="span1">DO, Sudah BK: YA</h6>

      <h6 class="span1">DO, Tgl BK: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</h6>

      </div>

      <div class="right">



      <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

      <h4 class="red span1">' . getconfig("kota") . '</h4>

      </div>

      </td>

      </tr>

      <tr class="garis-atas garis-bawah">

      <td><b>Tanggal</b></td>

      <td><b>No transaksi</b></td>

      <td><b>Produk</b></td>

      <td><b>Qty</b></td>

      <td><b>Harga Satuan</b></td>

      <td><b>Penjualan</b></td>';

      if ($hpp_cek == "ok") {

        $html .= '<td><b>HPP</b></td>';
      }

      $html .= '

      </tr>

      </thead>

      <tbody>';



      $kondisi = "WHERE ";

      if ($merk != "all") {

        $kondisi .= "MrANo='" . $merk . "' AND ";
      }

      if ($supplier != "all") {

        $kondisi .= "SpANo='" . $supplier . "' AND ";
      }

      if ($sales != "all") {

        $kondisi .= "SOSales='" . $sales . "' AND ";
      }

      if ($produk != "all") {

        $kondisi .= "PdANo='" . $produk . "' AND ";
      }

      if ($PdPajak != "all") {

        $kondisi .= "PdPajak='" . $PdPajak . "' AND ";
      }

      if ($PdKonsy != "all") {

        $kondisi .= "PdKonsy='" . $PdKonsy . "' AND ";
      }

      if ($kat != "all") {

        $kondisi .= "KtgANo='" . $kat . "' AND ";
      }

      if ($jns != "all") {

        $kondisi .= "JnsAno='" . $jns . "' AND ";
      }

      if ($jnsso != "all") {

        $kondisi .= "SOTipe='" . $jnsso . "' AND ";
      }

      if ($csano != "all") {

        $kondisi .= "CsANo='" . $csano . "' AND ";
      }

      $kondisi .= " TRUE";





      $q = "SELECT * FROM

      (SELECT t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE t.SOTgl between '" . $tglso . "' and '" . $tgl_so2 . "'

        UNION ALL

        SELECT 0,p.PdPajak,p.PdKonsy,0,0,0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,j.DRJQty,j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trretj r LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE r.RJTgl between '" . $tglrj . "' and '" . $tglrj2 . "') a

        $kondisi

        ORDER BY MrANo ASC,SOTgl ASC";





        $data = $this->db->query($q)->result();

        $id = '';
        $qty = 0;
        $hpp = 0;
        $pen = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          if ($id != $row->MrANo) {

            $html .= '

            <tr class="bg-gray garis-atas">

            <td colspan=7><b>Merk : ' . $row->MrNm . '</b></td>

            </tr>';

            $id = $row->MrANo;
          }



          $tot = $row->DSOQty * $row->DSOHrgSatNet;

          $hppp = $row->DSOQty * $row->DSOHPP;

          $html .= '

          <tr>

          <td>' . tgl($row->SOTgl) . '</td>

          <td>' . $row->SOANo . '</td>

          <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

          <td>' . $row->DSOQty . '</td>

          <td>' . rp($row->DSOHrgSatNet) . '</td>

          <td>' . rp($tot) . '</td>';

          if ($hpp_cek == "ok") {
            $html .= '<td>' . rp($hppp) . '</td>';
          }

          $html .= '</tr>';



          $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

          $qty += $row->DSOQty;

          $pen += $tot;

          $hpp += $hppp;

          if ($row->MrANo != $next_id) {

            $html .= '

            <tr>

            <td colspan=2><b>Total ' . $row->MrNm . '</b></td>

            <td colspan=1 class="garis-atas"><b>QTY  : ' . $qty . '</b></td>

            <td colspan=2 class="garis-atas"><b>PENJUALAN  : ' . rp($pen) . '</b></td>';

            if ($hpp_cek == "ok") {
              $html .= '<td colspan=2 class="garis-atas text-right"><b>HPP  : ' . rp($hpp) . '</b></td>';
            }

            $html .= '</tr>';

            $qty = 0;
            $hpp = 0;
            $pen = 0;
          }
        }

        $html .= '</tbody>

        </table>';
      }
    }



    function rekap_omset_sales($page = null)

    { {

      $html = "";

      $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

      $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

      $tgl_so2 = tgl_convert($this->input->get("tgl2"));

      $tglso = tgl_convert($this->input->get("tgl1"));

      $tglrj = tgl_convert($this->input->get("tglrj"));

      $tglrj2 = tgl_convert($this->input->get("tglrj2"));

      $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

      $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

      $merk = $this->input->get("merk");

      $sales = $this->input->get("sales");

      $supplier = $this->input->get("supplier");

      $produk = $this->input->get("produk");

      $stts = $this->input->get("stts");

      $PdPajak = $this->input->get("PdPajak");

      $PdKonsy = $this->input->get("PdKonsy");

      $kat = $this->input->get("kat");

      $jns = $this->input->get("jns");

      $hpp = $this->input->get("hpp");

      $hpp_cek = $this->input->get("hpp_cek");

      $hppcek = $this->input->get("hppcek");

      $jnsso = $this->input->get("jnsso");

      $ref = $this->input->get("ref");

      $omset = $this->input->get("omset");

      $csano = $this->input->get("csano");



      ini_set('memory_limit', '1024M');

      $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



      $html = "";

      $html .= '

      <table class="tabel" id="tabel_excel">

      <thead>

      <tr>

      <td colspan=7>

      <div class="judulatas">

      <h3><b>REKAP BONUS SALES</b></h3>

      </div>

      <div class="kiri">

      <h6 class="span1">[' . $hpp . ']</h6>

      <h6 class="span1">Jenis SO/Retur SO:' . $jnsso . '</h6>

      <h5 class="span2">POS, Tanggal : ' . ($tglso) . ' s.d ' . ($tgl_so2) . ' </h5>

      <h6 class="span1">[Berdasarkan Data ' . $ref . ']</h6>

      <h6 class="span1">DO, Sudah BK: YA</h6>

      <h6 class="span1">DO, Tgl BK: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</h6>

      </div>

      <div class="right">



      <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

      <h4 class="red span1">' . getconfig("kota") . '</h4>

      </div>

      </td>

      </tr>

      <tr class="garis-atas garis-bawah">

      <td><b>Tanggal</b></td>

      <td><b>No transaksi</b></td>

      <td><b>Produk</b></td>

      <td><b>Qty</b></td>

      <td><b>Harga Satuan</b></td>

      <td><b>Penjualan</b></td>';

      if ($hpp_cek == "ok") {

        $html .= '<td><b>HPP</b></td>';
      }

      $html .= '

      </tr>

      </thead>

      <tbody>';



      $kondisi = "WHERE ";

      if ($merk != "all") {

        $kondisi .= "MrANo='" . $merk . "' AND ";
      }

      if ($supplier != "all") {

        $kondisi .= "SpANo='" . $supplier . "' AND ";
      }

      if ($sales != "all") {

        $kondisi .= "SOSales='" . $sales . "' AND ";
      }

      if ($produk != "all") {

        $kondisi .= "PdANo='" . $produk . "' AND ";
      }

      if ($PdPajak != "all") {

        $kondisi .= "PdPajak='" . $PdPajak . "' AND ";
      }

      if ($PdKonsy != "all") {

        $kondisi .= "PdKonsy='" . $PdKonsy . "' AND ";
      }

      if ($kat != "all") {

        $kondisi .= "KtgANo='" . $kat . "' AND ";
      }

      if ($jns != "all") {

        $kondisi .= "JnsAno='" . $jns . "' AND ";
      }

      if ($jnsso != "all") {

        $kondisi .= "SOTipe='" . $jnsso . "' AND ";
      }

      if ($csano != "all") {

        $kondisi .= "CsANo='" . $csano . "' AND ";
      }

      $kondisi .= " TRUE";







      $perpage = $this->input->get('perpage');

      $start = $this->input->get('dari');



      $q = "SELECT * FROM

      (SELECT t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE t.SOTgl between '" . $tglso . "' and '" . $tgl_so2 . "'

        UNION ALL

        SELECT 0,p.PdPajak,p.PdKonsy,0,0,0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,j.DRJQty,j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trretj r LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE r.RJTgl between '" . $tglrj . "' and '" . $tglrj2 . "') a

        $kondisi

        ORDER BY MrANo ASC,SOTgl ASC limit $start,$perpage";





        $data = $this->db->query($q)->result();

        $id = '';
        $qty = 0;
        $hpp = 0;
        $pen = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          if ($id != $row->MrANo) {

            $html .= '

            <tr class="bg-gray garis-atas">

            <td colspan=7><b>Merk : ' . $row->MrNm . '</b></td>

            </tr>';

            $id = $row->MrANo;
          }



          $tot = $row->DSOQty * $row->DSOHrgSatNet;

          $hppp = $row->DSOQty * $row->DSOHPP;

          $html .= '

          <tr>

          <td>' . tgl($row->SOTgl) . '</td>

          <td>' . $row->SOANo . '</td>

          <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

          <td>' . $row->DSOQty . '</td>

          <td>' . rp($row->DSOHrgSatNet) . '</td>

          <td>' . rp($tot) . '</td>';

          if ($hpp_cek == "ok") {
            $html .= '<td>' . rp($hppp) . '</td>';
          }

          $html .= '</tr>';



          $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

          $qty += $row->DSOQty;

          $pen += $tot;

          $hpp += $hppp;

          if ($row->MrANo != $next_id) {

            $html .= '

            <tr>

            <td colspan=2><b>Total ' . $row->MrNm . '</b></td>

            <td colspan=1 class="garis-atas"><b>QTY  : ' . $qty . '</b></td>

            <td colspan=2 class="garis-atas"><b>PENJUALAN  : ' . rp($pen) . '</b></td>';

            if ($hpp_cek == "ok") {
              $html .= '<td colspan=2 class="garis-atas text-right"><b>HPP  : ' . rp($hpp) . '</b></td>';
            }

            $html .= '</tr>';

            $qty = 0;
            $hpp = 0;
            $pen = 0;
          }
        }

        $html .= '</tbody>

        </table>';



        $this->render($html);
      }
    }



    function transaksi_retur_bonus($page = null)

    { {

      $html = "";

      $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

      $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

      $tgl_so2 = tgl_convert($this->input->get("tgl2"));

      $tglso = tgl_convert($this->input->get("tgl1"));

      $tglrj = tgl_convert($this->input->get("tglrj"));

      $tglrj2 = tgl_convert($this->input->get("tglrj2"));

      $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

      $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

      $merk = $this->input->get("merk");

      $sales = $this->input->get("sales");

      $supplier = $this->input->get("supplier");

      $produk = $this->input->get("produk");

      $stts = $this->input->get("stts");

      $PdPajak = $this->input->get("PdPajak");

      $PdKonsy = $this->input->get("PdKonsy");

      $kat = $this->input->get("kat");

      $jns = $this->input->get("jns");

      $hpp = $this->input->get("hpp");

      $hpp_cek = $this->input->get("hpp_cek");

      $hppcek = $this->input->get("hppcek");

      $jnsso = $this->input->get("jnsso");

      $ref = $this->input->get("ref");

      $omset = $this->input->get("omset");

      $csano = $this->input->get("csano");



      ini_set('memory_limit', '1024M');

      $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



      $html = "";

      $html .= '

      <table class="tabel" id="tabel_excel">

      <thead>

      <tr>

      <td colspan=7>

      <div class="judulatas">

      <h3><b>PER TRANSAKSI BONUS SALES</b></h3>

      </div>

      <div class="kiri">

      <h6 class="span1">[' . $hpp . ']</h6>

      <h6 class="span1">Jenis SO/Retur SO:' . $jnsso . '</h6>

      <h5 class="span2">POS, Tanggal : ' . ($tglso) . ' s.d ' . ($tgl_so2) . ' </h5>

      <h6 class="span1">[Berdasarkan Data ' . $ref . ']</h6>

      <h6 class="span1">DO, Sudah BK: YA</h6>

      <h6 class="span1">DO, Tgl BK: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</h6>

      </div>

      <div class="right">



      <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

      <h4 class="red span1">' . getconfig("kota") . '</h4>

      </div>

      </td>

      </tr>

      <tr class="garis-atas garis-bawah">

      <td><b>Tanggal</b></td>

      <td><b>No transaksi</b></td>

      <td><b>Produk</b></td>

      <td><b>Qty</b></td>

      <td><b>Harga Satuan</b></td>

      <td><b>Penjualan</b></td>';

      if ($hpp_cek == "ok") {

        $html .= '<td><b>HPP</b></td>';
      }

      $html .= '

      </tr>

      </thead>

      <tbody>';



      $kondisi = "WHERE ";

      if ($merk != "all") {

        $kondisi .= "MrANo='" . $merk . "' AND ";
      }

      if ($supplier != "all") {

        $kondisi .= "SpANo='" . $supplier . "' AND ";
      }

      if ($sales != "all") {

        $kondisi .= "SOSales='" . $sales . "' AND ";
      }

      if ($produk != "all") {

        $kondisi .= "PdANo='" . $produk . "' AND ";
      }

      if ($PdPajak != "all") {

        $kondisi .= "PdPajak='" . $PdPajak . "' AND ";
      }

      if ($PdKonsy != "all") {

        $kondisi .= "PdKonsy='" . $PdKonsy . "' AND ";
      }

      if ($kat != "all") {

        $kondisi .= "KtgANo='" . $kat . "' AND ";
      }

      if ($jns != "all") {

        $kondisi .= "JnsAno='" . $jns . "' AND ";
      }

      if ($jnsso != "all") {

        $kondisi .= "SOTipe='" . $jnsso . "' AND ";
      }

      if ($csano != "all") {

        $kondisi .= "CsANo='" . $csano . "' AND ";
      }

      $kondisi .= " TRUE";







      $perpage = $this->input->get('perpage');

      $start = $this->input->get('dari');



      $q = "SELECT * FROM

      (SELECT t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE t.SOTgl between '" . $tglso . "' and '" . $tgl_so2 . "'

        UNION ALL

        SELECT 0,p.PdPajak,p.PdKonsy,0,0,0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,j.DRJQty,j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trretj r LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE r.RJTgl between '" . $tglrj . "' and '" . $tglrj2 . "') a

        $kondisi

        ORDER BY MrANo ASC,SOTgl ASC limit $start,$perpage";





        $data = $this->db->query($q)->result();

        $id = '';
        $qty = 0;
        $hpp = 0;
        $pen = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          if ($id != $row->MrANo) {

            $html .= '

            <tr class="bg-gray garis-atas">

            <td colspan=7><b>Merk : ' . $row->MrNm . '</b></td>

            </tr>';

            $id = $row->MrANo;
          }



          $tot = $row->DSOQty * $row->DSOHrgSatNet;

          $hppp = $row->DSOQty * $row->DSOHPP;

          $html .= '

          <tr>

          <td>' . tgl($row->SOTgl) . '</td>

          <td>' . $row->SOANo . '</td>

          <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

          <td>' . $row->DSOQty . '</td>

          <td>' . rp($row->DSOHrgSatNet) . '</td>

          <td>' . rp($tot) . '</td>';

          if ($hpp_cek == "ok") {
            $html .= '<td>' . rp($hppp) . '</td>';
          }

          $html .= '</tr>';



          $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

          $qty += $row->DSOQty;

          $pen += $tot;

          $hpp += $hppp;

          if ($row->MrANo != $next_id) {

            $html .= '

            <tr>

            <td colspan=2><b>Total ' . $row->MrNm . '</b></td>

            <td colspan=1 class="garis-atas"><b>QTY  : ' . $qty . '</b></td>

            <td colspan=2 class="garis-atas"><b>PENJUALAN  : ' . rp($pen) . '</b></td>';

            if ($hpp_cek == "ok") {
              $html .= '<td colspan=2 class="garis-atas text-right"><b>HPP  : ' . rp($hpp) . '</b></td>';
            }

            $html .= '</tr>';

            $qty = 0;
            $hpp = 0;
            $pen = 0;
          }
        }

        $html .= '</tbody>

        </table>';



        $this->render($html);
      }
    }



    function produk_retur_bonus($page = null)

    { {

      $html = "";

      $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

      $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

      $tgl_so2 = tgl_convert($this->input->get("tgl2"));

      $tglso = tgl_convert($this->input->get("tgl1"));

      $tglrj = tgl_convert($this->input->get("tglrj"));

      $tglrj2 = tgl_convert($this->input->get("tglrj2"));

      $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

      $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

      $merk = $this->input->get("merk");

      $sales = $this->input->get("sales");

      $supplier = $this->input->get("supplier");

      $produk = $this->input->get("produk");

      $stts = $this->input->get("stts");

      $PdPajak = $this->input->get("PdPajak");

      $PdKonsy = $this->input->get("PdKonsy");

      $kat = $this->input->get("kat");

      $jns = $this->input->get("jns");

      $hpp = $this->input->get("hpp");

      $hpp_cek = $this->input->get("hpp_cek");

      $hppcek = $this->input->get("hppcek");

      $jnsso = $this->input->get("jnsso");

      $ref = $this->input->get("ref");

      $omset = $this->input->get("omset");

      $csano = $this->input->get("csano");



      ini_set('memory_limit', '1024M');

      $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



      $html = "";

      $html .= '

      <table class="tabel" id="tabel_excel">

      <thead>

      <tr>

      <td colspan=7>

      <div class="judulatas">

      <h3><b>REKAP BONUS SALES</b></h3>

      </div>

      <div class="kiri">

      <h6 class="span1">[' . $hpp . ']</h6>

      <h6 class="span1">Jenis SO/Retur SO:' . $jnsso . '</h6>

      <h5 class="span2">POS, Tanggal : ' . ($tglso) . ' s.d ' . ($tgl_so2) . ' </h5>

      <h6 class="span1">[Berdasarkan Data ' . $ref . ']</h6>

      <h6 class="span1">DO, Sudah BK: YA</h6>

      <h6 class="span1">DO, Tgl BK: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</h6>

      </div>

      <div class="right">



      <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

      <h4 class="red span1">' . getconfig("kota") . '</h4>

      </div>

      </td>

      </tr>

      <tr class="garis-atas garis-bawah">

      <td><b>Tanggal</b></td>

      <td><b>No transaksi</b></td>

      <td><b>Produk</b></td>

      <td><b>Qty</b></td>

      <td><b>Harga Satuan</b></td>

      <td><b>Penjualan</b></td>';

      if ($hpp_cek == "ok") {

        $html .= '<td><b>HPP</b></td>';
      }

      $html .= '

      </tr>

      </thead>

      <tbody>';



      $kondisi = "WHERE ";

      if ($merk != "all") {

        $kondisi .= "MrANo='" . $merk . "' AND ";
      }

      if ($supplier != "all") {

        $kondisi .= "SpANo='" . $supplier . "' AND ";
      }

      if ($sales != "all") {

        $kondisi .= "SOSales='" . $sales . "' AND ";
      }

      if ($produk != "all") {

        $kondisi .= "PdANo='" . $produk . "' AND ";
      }

      if ($PdPajak != "all") {

        $kondisi .= "PdPajak='" . $PdPajak . "' AND ";
      }

      if ($PdKonsy != "all") {

        $kondisi .= "PdKonsy='" . $PdKonsy . "' AND ";
      }

      if ($kat != "all") {

        $kondisi .= "KtgANo='" . $kat . "' AND ";
      }

      if ($jns != "all") {

        $kondisi .= "JnsAno='" . $jns . "' AND ";
      }

      if ($jnsso != "all") {

        $kondisi .= "SOTipe='" . $jnsso . "' AND ";
      }

      if ($csano != "all") {

        $kondisi .= "CsANo='" . $csano . "' AND ";
      }

      $kondisi .= " TRUE";







      $perpage = $this->input->get('perpage');

      $start = $this->input->get('dari');



      $q = "SELECT * FROM

      (SELECT t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE t.SOTgl between '" . $tglso . "' and '" . $tgl_so2 . "'

        UNION ALL

        SELECT 0,p.PdPajak,p.PdKonsy,0,0,0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,j.DRJQty,j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano

        FROM trretj r LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE r.RJTgl between '" . $tglrj . "' and '" . $tglrj2 . "') a

        $kondisi

        ORDER BY MrANo ASC,SOTgl ASC limit $start,$perpage";





        $data = $this->db->query($q)->result();

        $id = '';
        $qty = 0;
        $hpp = 0;
        $pen = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          if ($id != $row->MrANo) {

            $html .= '

            <tr class="bg-gray garis-atas">

            <td colspan=7><b>Merk : ' . $row->MrNm . '</b></td>

            </tr>';

            $id = $row->MrANo;
          }



          $tot = $row->DSOQty * $row->DSOHrgSatNet;

          $hppp = $row->DSOQty * $row->DSOHPP;

          $html .= '

          <tr>

          <td>' . tgl($row->SOTgl) . '</td>

          <td>' . $row->SOANo . '</td>

          <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

          <td>' . $row->DSOQty . '</td>

          <td>' . rp($row->DSOHrgSatNet) . '</td>

          <td>' . rp($tot) . '</td>';

          if ($hpp_cek == "ok") {
            $html .= '<td>' . rp($hppp) . '</td>';
          }

          $html .= '</tr>';



          $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

          $qty += $row->DSOQty;

          $pen += $tot;

          $hpp += $hppp;

          if ($row->MrANo != $next_id) {

            $html .= '

            <tr>

            <td colspan=2><b>Total ' . $row->MrNm . '</b></td>

            <td colspan=1 class="garis-atas"><b>QTY  : ' . $qty . '</b></td>

            <td colspan=2 class="garis-atas"><b>PENJUALAN  : ' . rp($pen) . '</b></td>';

            if ($hpp_cek == "ok") {
              $html .= '<td colspan=2 class="garis-atas text-right"><b>HPP  : ' . rp($hpp) . '</b></td>';
            }

            $html .= '</tr>';

            $qty = 0;
            $hpp = 0;
            $pen = 0;
          }
        }

        $html .= '</tbody>

        </table>';



        $this->render($html);
      }
    }

  // end bonus sales

  // penjualan 2 fix filter

    function penjualan_merk($page = null)

    {

      $tgl_so2 = tgl_convert($this->input->get("tgl2"));

      $tgl_so1 = tgl_convert($this->input->get("tgl1"));

      $tglpos1 = tgl_convert($this->input->get("tglpos1"));

      $tglpos2 = tgl_convert($this->input->get("tglpos2"));

      $tglrj = tgl_convert($this->input->get("tglrj"));

      $tglrj2 = tgl_convert($this->input->get("tglrj2"));

      $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));

      $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));

      $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));

      $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

      $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));

      $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));

      $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));

      $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));

      $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));

      $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

      $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));

      $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));

      $merk = $this->input->get("merk");

      $sales = $this->input->get("sales");

      $namasales = $this->input->get("namasales");

      $supplier = $this->input->get("supplier");

      $namasupp = $this->input->get("namasupp");

      $produk = $this->input->get("produk");

      $stts = $this->input->get("stts");

      $PdPajak = $this->input->get("PdPajak");

      $PdKonsy = $this->input->get("PdKonsy");

      $kat = $this->input->get("kat");

      $jns = $this->input->get("jns");

      $hpp = $this->input->get("hpp");

      $hpp_cek = $this->input->get("hpp_cek");

      $hrg_cek = $this->input->get("hrg_cek");

      $hanya_total = $this->input->get("hanya_total");

      $margin_cek = $this->input->get("margin_cek");

      $ref_final = $this->input->get("ref_final");

      $ref_lunas = $this->input->get("ref_lunas");

      $p2_tgl_ret = $this->input->get("p2_tgl_ret");

      $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");

      $jnssok = $this->input->get("jnssok");

      $jnssod = $this->input->get("jnssod");

      $jnssoc = $this->input->get("jnssoc");

      $ref = $this->input->get("ref");

      $omset = $this->input->get("omset");

      $csano = $this->input->get("csano");

      $cek_ret_so = $this->input->get("cek_ret_so");

      $refposo = $this->input->get("p2_ref_po");

      $refrjtr = $this->input->get("refrjtr");

    // do

      $ref_tgl_do = $this->input->get("ref_tgl_do");

      $reftgl_bk = $this->input->get("reftgl_bk");

      $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

      $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

      $stts_bk = $this->input->get("stts_bk");

      $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));

      $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));

      $stts_fnl = $this->input->get("stts_fnl");

      $stts_lns = $this->input->get("stts_lns");

      $stts_bm = $this->input->get("stts_bm");

      $tglbm1 = tgl_convert($this->input->get("tglbm1"));

      $tglbm2 = tgl_convert($this->input->get("tglbm2"));

      $tglbl1 = tgl_convert($this->input->get("tglbl1"));

      $tglbl2 = tgl_convert($this->input->get("tglbl2"));

      $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

      $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

      $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

      $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

      $stts_bl = $this->input->get("stts_bl");

      $refretpos = $this->input->get("refretpos");

      $refpos = $this->input->get("refpos");

      $refso = $this->input->get("refso");

      $cknoso = $this->input->get("cknoso");

      $noso = $this->input->get("noso");

      $ref_tgl_so = $this->input->get("ref_tgl_so");

      $tag = $this->input->get("tag");

      $nottag = $this->input->get("nottag");

      $not_tag = $this->input->get("not_tag");

      $margin = $this->input->get("margin");

      $nilai_hpp = $this->input->get("nilai_hpp");

      $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");

      $order = $this->input->get("order");

      ini_set('memory_limit', '1024M');

      $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



      $dataposo = $refposo == "YA" ? "PO ref SO," : "";

      $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";

      $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";

      $datapos = $refpos == "YA" ? "POS," : "";

    // hpp

      if ($hpp == "HPP Pembukuan") {

        $fil_hpp = " Periode : " . $periode_hpp . "";
      } else {

        $fil_hpp = "";
      }



      $html = "";

      $html .= '<style>td{vertical-align: top;}</style>

      <table class="tabel" id="tabel_excel">

      <thead>

      <tr>

      <td colspan=3>

      <h4><b>LAPORAN PENJUALAN MERK</b></h4>

      </td>

      <td colspan=9 style="text-align: right;">

      <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

      <h4 class="red span1">' . getconfig("kota") . '</h4>

      </td>

      </tr>';

      if ($cknoso == 'Y') {

        $html .= '<tr><td colspan=8><b>Transaksi: ' . $ref . ', ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td></tr>';

        $html .= '<tr><td colspan=8><b>Nomor SO: ' . $noso . '</b><td></tr>';
      } else {

        $html .= '<tr><td colspan=8><b>Transaksi: ' . $ref . ', ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td>';

        $colspan = "2";

        if ($ref == "DO" && cek_akses("fpdo") == 1) {

          $colspan = "3";
        }

        $html .= '</tr>

        <tr>

        <td colspan=' . $colspan . '>';

        $html .= '<b class="span1"><b>[' . $hpp . '] ' . $fil_hpp . ' ' . $nilai_hpp . ' </b></b><br>';

        if ($sales != "all") {

          $html .= '<b class="span1"><b>Sales : ' . substr($namasales, 0, 25) . '<b></b><br>';
        }

        if ($supplier != "all") {

          $html .= '<b class="span1"><b>Supplier : ' . $namasupp . '<b></b><br>';
        }

        if ($PdKonsy != "all") {

          $html .= '<b class="span1"><b>Status . : ' . ($PdKonsy == "Y" ? "Hanya Produk ." : "Hanya Produk Putus") . '<b></b><br>';
        }

        $html .= '<b class="span1"><b>Jenis SO/Retur SO:' . $jnssok . ',' . $jnssoc . ',' . $jnssod . '</b></b><br>';

        if ($refpos == "YA") {
          $html .= '<b class="span1"><b>POS ' . $refpos . ', Tgl : ' . tgl($tglpos1) . ' s.d ' . tgl($tglpos2) . ' </b></b><br>';
        }

        $html .= '<b class="span1"><b>SO, Tanggal : ' . tgl($tgl_so1) . ' s.d ' . tgl($tgl_so2) . ' </b></b><br>';

        $html .= '<b class="span1"><b>SO, Finalize: ' . $stts_fnl . '</b></b><br>';

        $html .= '<b class="span1"><b>SO, Tgl Finalize : ' . tgl($tgl_fnl) . ' s.d ' . tgl($tgl_fnl2) . ' </b></b><br>';

        $html .= '<b class="span1"><b>SO, Lunas: ' . $stts_lns . '</b></b><br>';

        $html .= '<b class="span1"><b>SO, Tgl Lunas : ' . tgl($tgl_lunas) . ' s.d ' . tgl($tgl_lunas2) . ' </b></b><br>';

        $html .= '</td>

        <td colspan=2>';

        if ($ref == "DO" && $refso == "YA") {

          $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>

          <b class="span1"><b>DO, Tgl: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</b></b><br>';

          $html .= '<b class="span1"><b>DO, Sudah BK: ' . $stts_bk . '</b></b><br>';

          if ($reftgl_bk == "YA") {
            $html .= '<b class="span1"><b>DO, Tgl BK: ' . tgl($tgl_bk1) . ' s.d ' . tgl($tgl_bk2) . '</b></b><br>';
          }

          $html .= '<b class="span1"><b>PO ref SO, Tgl: ' . tgl($tgl_ps) . ' s.d ' . tgl($tgl_ps2) . '</b></b><br>

          <b class="span1"><b>PO ref SO, Sudal BL : ' . $stts_bl . '</b></b><br>

          <b class="span1"><b>PO ref SO, Tgl BL: ' . tgl($tglbl1) . ' s.d ' . tgl($tglbl2) . '</b></b><br>';
        } else if ($ref == "SO" && $refso == "YA") {

          $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>';

          $html .= '<b class="span1"><b>Retur POS, Tgl: ' . tgl($tgl_retpos1) . ' s.d ' . tgl($tgl_retpos2) . '</b></b><br>

          <b class="span1"><b>Retur Tanparef, Tgl: ' . tgl($tgl_retrt) . ' s.d ' . tgl($tgl_retrt2) . '</b></b><br>

          </td>';
        }

        $html .= '<td colspan=5>

        <b class="span1"><b>Retur SO, Tgl: ' . tgl($p2_tgl_retso) . ' s.d ' . tgl($p2_tgl_retso2) . '</b></b><br>

        <b class="span1"><b>Retur SO, Sudah BM : ' . $stts_bm . '</b></b><br>

        <b class="span1"><b>Retur SO, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . '</b></b><br>

        <b class="span1"><b>Retur POS, Sudah BM : ' . $stts_bm . '</b></b><br>

        <b class="span1"><b>Retur POS, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . ' </b></b><br>

        <b class="span1"><b>Margin : ' . $margin . '</b></b>

        </td>

        </tr>';
      }



      $html .= '

      <tr class="garis-atas garis-bawah">

      <td><b>Tanggal</b></td>';

      if ($ref == "DO" && cek_akses("fpdo") == 1) {

        $html .= '<td><b>Faktur Pjk</b></td>';
      }

      $html .= '<td><b>No transaksi</b></td>

      <td><b>Barcode</b></td>

      <td style="width:300px;"><b>Produk</b></td>

      <td><b>Qty</b></td>

      <td><b></b></td>';

      if ($hrg_cek == "ok") {

        $html .= '<td class="right"><b>Harga Satuan</b></td>

        <td class="right"><b>Penjualan</b></td>';

        if ($hpp_cek == "ok") {

          $html .= '<td class="right"><b>HPP</b></td>';
        }

        if ($margin_cek == "ok") {

          $html .= '<td class="right"><b>Margin</b></td>

          <td class="right"><b>%</b></td>';
        }
      }

      $html .= '</tr>

      </thead>

      <tbody>';



      $kondisi = "WHERE ";

      if ($merk != "all") {

        $kondisi .= "p.MrANo='" . $merk . "' AND ";
      }

      if ($supplier != "all") {

        $kondisi .= "p.SpANo='" . $supplier . "' AND ";
      }

      if ($sales != "all") {

        $kondisi .= "a.DSOSales='" . $sales . "' AND ";
      }

      if ($tag != "all") {

        $kondisi .= "tg.TgANo like '%" . $tag . "%' AND ";
      }

      if ($produk != "all") {

        $kondisi .= "p.PdANo='" . $produk . "' AND ";
      }

      if ($PdPajak != "all") {

        $kondisi .= "p.PdPajak='" . $PdPajak . "' AND ";
      }

      if ($PdKonsy != "all") {

        $kondisi .= "p.PdKonsy='" . $PdKonsy . "' AND ";
      }

      if (substr($kat, 0, 3) == 'div') {

        $kat = substr($kat, 3);

        $kondisi .= "skd.KtgANo='" . $kat . "' AND ";
      } else if (substr($kat, 0, 3) == 'dep') {

        $kat = substr($kat, 3);

        $kondisi .= "skc.KtgANo='" . $kat . "' AND ";
      } else if ($kat != "all") {

        $kondisi .= "jn.KtgANo='" . $kat . "' AND ";
      }

      if ($jns != "all") {

        $kondisi .= "jn.JnsAno='" . $jns . "' AND ";
      }

      if ($csano != "all") {

        $kondisi .= "a.CsANo='" . $csano . "' AND ";
      }

      if ($nilai_hpp != "ALL") {

        $kondisi .= "DSOHPP$nilai_hpp AND ";
      }
      if ($nottag == "yes") {
        $kondisi .= "tg.TgANo<>'" . $not_tag . "' AND ";
      }

      $kondisi .= " TRUE";



    // do bk

      $bk = "";

      if ($stts_bk == "Ya") {

        $bk = "and td.DOTglBK<>''";
      } else if ($stts_bk == "Tidak") {

        $bk = "and td.DOTglBK=''";
      }

    // bm retur

      $bm = "";

      if ($stts_bm == "Ya") {

        $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
      } else if ($stts_bm == "Tidak") {

        $bm = "and r.RJTglBM=''";
      }

    // po so

      $bl = "";

      if ($stts_bl == "Ya") {

        $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
      } else if ($stts_bl == "Tidak") {

        $bl = "AND d.DSOstBL='N'";
      }

      $final = "";

      if ($stts_fnl == "Ya") {

        $final = "and t.SOTglFnlz <> '' ";
      } else if ($stts_fnl == "Tidak") {

        $final = "and t.SOTglFnlz = '' ";
      }

      if ($stts_fnl == "Ya" && $ref_final == "YA") {

        $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
      } else {

        $tglfinal = "";
      }

    // lunas

      if ($stts_lns == "Ya") {

        $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
      } else if ($stts_lns == "Tidak") {

        $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
      } else {

        $lunas = "";
      }

      $tgllunas = "";

      if ($stts_lns == "Ya" && $ref_lunas == "YA") {

        $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
      }

      $tglso = "";

      $tgldo = "";

      $tglbk = "";

      if ($ref_tgl_so == "YA") {

        $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
      }

      if ($ref_tgl_do == "YA") {

        $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
      }

      if ($reftgl_bk == "YA" && $stts_bk == "Ya") {

        $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
      }

    // hpp

      if ($hpp == "HPP Saat Penjualan") {

        $qhpp = "";

        $kol_hpp = "DSOHPP,";

        $kol_hppr = "j.DRJHPP DSOHPP,";
      } else if ($hpp == "HPP Saat Ini") {

        $qhpp = "";

        $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

        $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
      } else if ($hpp == "HPP Pembukuan") {

        $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";

        $kol_hpp = "hp.HPPAve DSOHPP,";

        $kol_hppr = "hp.HPPAve DSOHPP,";
      } else {

        $qhpp = "";

        $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

        $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
      }

      if ($margin != "all") {

        $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
      } else {

        $having_margin = "";
      }

      $jnsso = "";

      $jnsdo = "";

      $jnsrj = "";

      $jnspos = "";

      $jnspo = "";

      $jnsrjtr = "";

      $jnsrjpos = "";

      $tgl_poso = "";

      $tglpos = "";

      if ($refso == "YA") {

        if ($ref == "DO") {

          $jnsso = "";

          $jnsdo = "DO";
        } else {

          $jnsdo = "";

          $jnsso = "SO";
        }
      }

      if ($refpos == "YA") {

        $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";

        $jnspos = "POS";
      }

      if ($cek_ret_so == "YA") {

        $jnsrj = "RJ";
      }

      if ($refrjtr == "YA") {

        $jnsrjtr = "RJTR";
      }

      if ($refretpos == "YA") {

        $jnsrjpos = "RJPOS";
      }

      if ($refposo == "YA" && $refso == "YA") {

        $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";

        $jnspo = "PO";
      }



      if ($cknoso == 'Y') {

        $q = "SELECT DSOHPP, a.*, p.PdNm, p.PdSat, s.SpANo, s.SpNm, jn.*, k.*, m.*, tg.TgANo

        FROM

        (SELECT t.SOCsNm, 'DO' jns, dd.DDOSeq, dd.PdANo, t.CsANo, t.SOTipe, d.DSOSales, td.DOTgl AS SOTgl, td.DOANo AS SOANo, dd.DDOQty DSOQty, d.DSOHrgSatNet, d.DSOHPP, dd.NoFaktur

          FROM trdo td

          LEFT JOIN detdo dd ON td.DOANo = dd.DOANo

          LEFT JOIN trso t ON LEFT (td.DOANo, 15) = t.SOANo

          LEFT JOIN (

            SELECT LEFT (BSOANo, 15) soano, MAX(BSOTgl) BSOTgl

            FROM byrso

            GROUP BY LEFT (BSOANo, 15)

            ) b ON b.soano = t.SOANo

          LEFT JOIN detso d ON LEFT (td.DOANo, 15) = d.SOANo

          AND d.PdANo = dd.PdANo

          AND d.DSOSeq = dd.DDOSeq

          WHERE td.DOANo LIKE '$noso%'

          UNION ALL

          SELECT t.SOCsNm, 'SO', d.DSOSeq, d.PdANo, t.CsANo, t.SOTipe, d.DSOSales, t.SOTgl, t.SOANo, d.DSOQty, d.DSOHrgSatNet, d.DSOHPP hpp_pen, '' AS NoFaktur

          FROM trso t

          LEFT JOIN detso d ON t.SOANo = d.SOANo

          LEFT JOIN (

            SELECT LEFT (BSOANo, 15) soano, MAX(BSOTgl) BSOTgl

            FROM byrso

            GROUP BY LEFT (BSOANo, 15)

            ) b ON b.soano = t.SOANo

          WHERE t.SOANo LIKE '$noso%' AND t.SOPOS='N'

          UNION ALL 

          SELECT t.SOCsNm, 'POS', d.DSOSeq, d.PdANo, t.CsANo, t.SOTipe, d.DSOSales, t.SOTgl, t.SOANo, d.DSOQty, d.DSOHrgSatNet, d.DSOHPP hpp_pen, '' AS NoFaktur

          FROM trso t

          LEFT JOIN detso d ON t.SOANo = d.SOANo

          LEFT JOIN (

            SELECT LEFT (BSOANo, 15) soano, MAX(BSOTgl) BSOTgl

            FROM byrso

            GROUP BY LEFT (BSOANo, 15)

            ) b ON b.soano = t.SOANo

          WHERE t.SOANo LIKE '$noso%' AND t.SOPOS='Y'

          UNION ALL

          SELECT t.SOCsNm, 'RJ', j.DRJSeq, j.PdANo, t.CsANo, t.SOTipe, d.DSOSales, r.RJTgl, r.RJANo, (- 1 * j.DRJQty), j.DRJHrgSatNet, j.DRJHPP, '' AS NoFaktur

          FROM trretj r

          LEFT JOIN detretj j ON r.RJANo = j.RJANo

          LEFT JOIN trso t ON LEFT (r.RJANo, 15) = t.SOANo

          LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo

          AND d.PdANo = j.PdANo

          AND d.DSOSeq = j.DRJSeq

          WHERE r.RJANo LIKE '$noso%' AND t.SOPOS='N'

          UNION ALL

          SELECT t.SOCsNm, 'RJPOS', j.DRJSeq, j.PdANo, t.CsANo, t.SOTipe, d.DSOSales, r.RJTgl, r.RJANo, (- 1 * j.DRJQty), j.DRJHrgSatNet, j.DRJHPP, '' AS NoFaktur

          FROM trretj r

          LEFT JOIN detretj j ON r.RJANo = j.RJANo

          LEFT JOIN trso t ON LEFT (r.RJANo, 15) = t.SOANo

          LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo

          AND d.PdANo = j.PdANo

          AND d.DSOSeq = j.DRJSeq

          WHERE r.RJANo LIKE '$noso%' AND t.SOPOS='Y'

          UNION ALL

          SELECT r.RJCsNm, 'RJTR', j.DRJSeq, j.PdANo, 0, '', 0, r.RJTgl, r.RJANo, (- 1 * j.DRJQty), j.DRJHrgSatNet, j.DRJHPP, '' AS NoFaktur

          FROM trrjtr r

          LEFT JOIN detrjtr j ON r.RJANo = j.RJANo

          LEFT JOIN msprod p ON p.PdANo = j.PdANo

          LEFT JOIN mspdhrg hr ON hr.PdANo = p.PdANo

          LEFT JOIN mssupp s ON s.SpANo = p.SpANo

          LEFT JOIN msjnsprod jn ON jn.JnsAno = p.JnsAno

          LEFT JOIN msktgprod k ON k.KtgANo = jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo = p.MrANo

          WHERE r.RJANo LIKE '$noso%'

          UNION ALL

          SELECT t.SOCsNm, 'PO', d.DSOSeq, d.PdANo, t.CsANo, t.SOTipe, d.DSOSales, a.POTgl, a.PSANo, b.DPOQty, d.DSOHrgSatNet, d.DSOHPP, '' AS NoFaktur

          FROM

          trporefso a

          LEFT JOIN detporefso b ON a.PSANo = b.PSANo

          LEFT JOIN trso t ON LEFT (a.PSANo, 15) = t.SOANo

          LEFT JOIN detso d ON d.SOANo = t.SOANo

          AND d.PdANo = b.PdANo

          AND d.DSOSeq = b.DPSSeq

          LEFT JOIN trbl c ON c.BLANo = a.PSANo

          AND c.BLJnsRef = 'P'

          WHERE a.PSANo LIKE '$noso%'

          ) a

        LEFT JOIN msprod p ON p.PdANo = a.PdANo

        LEFT JOIN mspdhrg hr ON hr.PdANo = p.PdANo

        LEFT JOIN mssupp s ON s.SpANo = p.SpANo

        LEFT JOIN msjnsprod jn ON jn.JnsAno = p.JnsAno

        LEFT JOIN msktgprod k ON k.KtgANo = jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo = p.MrANo

        LEFT JOIN (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg ON tg.SOANo = a.SOANo

        LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo

        LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo

        LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo

        LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo

        WHERE (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "')

          ORDER BY m.MrANo ASC, SOTgl ASC, a.SOANo ASC";
        } else {

          $q = "SELECT $kol_hpp a.*, p.PdNm,p.PdSat, s.SpANo,s.SpNm, jn.*, k.*, m.*, tg.TgANo FROM (" .

            ($jnsdo == "DO" ? "SELECT t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,d.DSOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP, dd.NoFaktur

              FROM trdo td 

              LEFT join detdo dd ON td.DOANo=dd.DOANo

              LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo" . ($tgllunas != "" ? "

                LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "

              LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

              where td.DOTgl<>''

              $tglso

              $tgldo

              $tglbk

              $bk

              $final

              $lunas

              $tgllunas

              AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

              UNION ALL" : "")

            . ($jnsso == "SO" ? "SELECT t.SOCsNm,'SO' jns,d.DSOSeq DDOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

              FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo" . ($tgllunas != "" ? "

                LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "

              WHERE t.SOPOS='N' 

              $tglso

              $final

              $lunas

              $tgllunas

              AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

              UNION ALL" : "") . "

            SELECT t.SOCsNm,'POS',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

            FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo" . ($tgllunas != "" ? "

              LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "

            WHERE t.SOPOS='Y' 

            $tglpos

            UNION ALL

            SELECT  t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

            FROM trretj r 

            LEFT JOIN detretj j ON r.RJANo=j.RJANo

            LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

            LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo

            AND d.PdANo = j.PdANo

            AND d.DSOSeq = j.DRJSeq

            WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

            and t.SOPOS='N'

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            $bm

            UNION ALL

            SELECT  t.SOCsNm,'RJPOS',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

            FROM trretj r 

            LEFT JOIN detretj j ON r.RJANo=j.RJANo

            LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

            LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo

            AND d.PdANo = j.PdANo

            AND d.DSOSeq = j.DRJSeq

            WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

            and t.SOPOS='Y'

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            $bm

            UNION ALL

            SELECT  r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur

            FROM trrjtr r 

            LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

            LEFT JOIN msprod p ON p.PdANo=j.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            left join mssupp s on s.SpANo=p.SpANo

            left join msjnsprod jn on jn.JnsAno=p.JnsAno

            left join msktgprod k on k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

            $bm

            UNION ALL

            SELECT t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

            FROM trporefso a

            LEFT JOIN detporefso b ON a.PSANo=b.PSANo

            LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

            LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

            LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

            WHERE a.POTgl<>''

            $tgl_poso

            $bl

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            ) a

            LEFT JOIN msprod p ON p.PdANo=a.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            left join mssupp s on s.SpANo=p.SpANo

            left join msjnsprod jn on jn.JnsAno=p.JnsAno

            left join msktgprod k on k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            left join (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg on tg.SOANo=left(a.SOANo,15)

            LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo

            LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo

            LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo

            LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo

            $kondisi

            AND (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "' OR a.jns='" . $jnsrj . "' OR a.jns='" . $jnspos . "' OR a.jns='" . $jnspo . "' OR a.jns='" . $jnsrjtr . "' OR a.jns='" . $jnsrjpos . "')

            $having_margin

            ORDER BY m.MrANo ASC,$order asc, a.SOANo asc";
          }

          $data = $this->db->query($q)->result();

          $id = '';
          $qty = 0;
          $hpp = 0;
          $pen = 0;
          $qtytot = 0;
          $total = 0;
          $hpptot = 0;
          $mrgntot = 0;
          $mrgn = 0;
          $mrgnp = 0;

          for ($i = 0; $i < count($data); $i++) {

            $row = $data[$i];

            if ($id != $row->MrANo) {

              $html .= '

              <tr class="garis-atas">

              <td colspan=12><b>Merk : ' . $row->MrNm . '</b></td>

              </tr>';

              $id = $row->MrANo;
            }



            $tot = $row->DSOQty * $row->DSOHrgSatNet;

            $hppp = $row->DSOQty * $row->DSOHPP;

            $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);

            $mrgnn = ($tot - $hppp);

            $html .= '

            <tr>

            <td nowrap>' . tgl($row->SOTgl) . '</td>';

            if ($ref == "DO" && cek_akses("fpdo") == 1) {

              $html .= '<td nowrap>' . $row->NoFaktur . '</td>';
            }

            $html .= '<td nowrap>' . $row->SOANo . '</td>

            <td nowrap>' . $row->PdANo . '</td>

            <td>' . $row->PdNm . '</td>

            <td nowrap>' . $row->DSOQty . '</td>

            <td nowrap>' . $row->PdSat . '</td>';

            if ($hrg_cek == "ok") {

              $html .= '<td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>

              <td nowrap class="right">' . rp($tot) . '</td>';

              if ($hpp_cek == "ok") {
                $html .= '<td nowrap class="right">' . rp($hppp) . '</td>';
              }

              if ($margin_cek == "ok") {

                $html .= '<td nowrap class="right">' . rp($tot - $hppp) . '</td>

                <td nowrap class="right">' . $mrgnnp . '%</td>';
              }
            }

            $html .= '</tr>';



            $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

            $qty += $row->DSOQty;

            $pen += $tot;

            $hpp += $hppp;

            $mrgn += $mrgnn;

            $mrgnp += $mrgnnp;

            if ($row->MrANo != $next_id) {

              $total += $pen;

              $qtytot += $qty;

              $hpptot += $hpp;

              $mrgntot += $mrgn;

              $html .= '

              <tr>';

              $html .= '<td colspan=2><b>Total QTY : ' . $qty . '</b></td>';

              if ($hanya_total) {
                $html .= '<td colspan=3><b>PENJUALAN  : ' . rp($pen) . '</b></td>';
              }

              if ($hpp_cek == "ok") {
                $html .= '<td colspan=2 class="text-left"><b>HPP  : ' . rp($hpp) . '</b></td>';
              }

              if ($margin_cek == "ok") {
                $html .= '<td colspan=3><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>';
              }

              $html .= '</tr>';

              $qty = 0;
              $hpp = 0;
              $pen = 0;
              $mrgn = 0;
              $mrgnp = 0;
            }
          }

          $html .= '

          <tr style="color:red" class="garis-atas">

          <td class="garis-atas" colspan=2><b>Grand Total QTY  : ' . $qtytot . '</b></td>';

          $totalif = rp($total);

          $html .= '<td colspan=3 class="garis-atas">';
          if ($hrg_cek == "ok") {
            $html .= '<b>PENJUALAN  : ' . $totalif . '</b></td>';
          }

          $html .= '<td colspan=4 class="garis-atas">';
          if ($margin_cek == "ok") {
            $html .= '<b>Margin : ' . round(($mrgntot / $total) * 100) . '% = ' . rp($mrgntot) . '</b>';
          }

          $html .= '</td>';

          $html .= '<td colspan=3 class="garis-atas text-center"><b>' . ($hpp_cek == "ok" ? 'HPP   ' . rp($hpptot) : "") . '</b></td>';



          $html .= '</tr>';

          $html .= '</tbody>

          </table>';





          $this->render($html);
        }
        function penjualan_merk2($page = null)
        {
          $tgl_so1 = tgl_convert($this->input->get("tgl1"));
          $tgl_so2 = tgl_convert($this->input->get("tgl2"));
          $tglpos1 = tgl_convert($this->input->get("tgl1"));
          $tglpos2 = tgl_convert($this->input->get("tgl2"));
          $tglrj = tgl_convert($this->input->get("tgl1"));
          $tglrj2 = tgl_convert($this->input->get("tgl2"));
          $tgl_fnl = tgl_convert($this->input->get("tgl1"));
          $tgl_fnl2 = tgl_convert($this->input->get("tgl2"));
          $tgl_retpos1 = tgl_convert($this->input->get("tgl1"));
          $tgl_retpos2 = tgl_convert($this->input->get("tgl2"));
          $p2_tgl_retso = tgl_convert($this->input->get("tgl1"));
          $p2_tgl_retso2 = tgl_convert($this->input->get("tgl2"));
          $tgl_lunas = tgl_convert($this->input->get("tgl1"));
          $tgl_lunas2 = tgl_convert($this->input->get("tgl2"));
          $tgl_retpos = tgl_convert($this->input->get("tgl1"));
          $tgl_retpos2 = tgl_convert($this->input->get("tgl2"));
          $tgl_retrt = tgl_convert($this->input->get("tgl1"));
          $tgl_retrt2 = tgl_convert($this->input->get("tgl2"));
          $merk = $this->input->get("merk");
          $sales = $this->input->get("sales");
          $namasales = $this->input->get("namasales");
          $supplier = $this->input->get("supplier");
          $namasupp = $this->input->get("namasupp");
          $produk = $this->input->get("produk");
          $stts = $this->input->get("stts");
          $PdPajak = $this->input->get("PdPajak");
          $PdKonsy = $this->input->get("PdKonsy");
          $kat = $this->input->get("kat");
          $jns = $this->input->get("jns");
          $hpp = $this->input->get("hpp");
          $hpp_cek = $this->input->get("hpp_cek");
          $hrg_cek = $this->input->get("hrg_cek");
          $hanya_total = $this->input->get("hanya_total");
          $margin_cek = $this->input->get("margin_cek");
          $ref_final = $this->input->get("ref_final");
          $ref_lunas = $this->input->get("ref_lunas");
          $p2_tgl_ret = $this->input->get("p2_tgl_ret");
          $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");
          $jnssok = $this->input->get("jnssok");
          $jnssod = $this->input->get("jnssod");
          $jnssoc = $this->input->get("jnssoc");
          $ref = $this->input->get("ref");
          $omset = $this->input->get("omset");
          $csano = $this->input->get("csano");
          $cek_ret_so = $this->input->get("cek_ret_so");
          $refposo = $this->input->get("p2_ref_po");
          $refrjtr = $this->input->get("refrjtr");

    // do
          $ref_tgl_do = $this->input->get("ref_tgl_do");
          $reftgl_bk = $this->input->get("reftgl_bk");
          $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));
          $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));
          $stts_bk = $this->input->get("stts_bk");
          $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));
          $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));
          $stts_fnl = $this->input->get("stts_fnl");
          $stts_lns = $this->input->get("stts_lns");
          $stts_bm = $this->input->get("stts_bm");
          $tglbm1 = tgl_convert($this->input->get("tglbm1"));
          $tglbm2 = tgl_convert($this->input->get("tglbm2"));
          $tglbl1 = tgl_convert($this->input->get("tglbl1"));
          $tglbl2 = tgl_convert($this->input->get("tglbl2"));
          $tgl_ps = tgl_convert($this->input->get("tgl_ps"));
          $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));
          $tgl_ps = tgl_convert($this->input->get("tgl_ps"));
          $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));
          $stts_bl = $this->input->get("stts_bl");
          $refretpos = $this->input->get("refretpos");
          $refpos = $this->input->get("refpos");
          $refso = $this->input->get("refso");
          $cknoso = $this->input->get("cknoso");
          $noso = $this->input->get("noso");
          $ref_tgl_so = $this->input->get("ref_tgl_so");
          $tag = $this->input->get("tag");
          $nottag = $this->input->get("nottag");
          $not_tag = $this->input->get("not_tag");
          $margin = $this->input->get("margin");
          $nilai_hpp = $this->input->get("nilai_hpp");
          $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");
          $order = $this->input->get("order");
          ini_set('memory_limit', '1024M');

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $dataposo = $refposo == "YA" ? "PO ref SO," : "";
          $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";
          $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";
          $datapos = $refpos == "YA" ? "POS," : "";

    // hpp
          if ($hpp == "HPP Pembukuan") {
            $fil_hpp = " Periode : " . $periode_hpp . "";
          } else {
            $fil_hpp = "";
          }

          $html = "";
          $html .= '
          <style>td{vertical-align: top;}</style>
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan=3>
          <h4><b>LAPORAN PENJUALAN MERK</b></h4>
          </td>
          <td colspan=9 style="text-align: right;">
          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
          <h4 class="red span1">' . getconfig("kota") . '</h4>
          </td>
          </tr>';
          if ($cknoso == 'Y') {
            $html .= '<tr><td colspan=8><b>Transaksi: ' . $ref . ', ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td></tr>';
            $html .= '<tr><td colspan=8><b>Nomor SO: ' . $noso . '</b><td></tr>';
          } else {
            $html .= '<tr><td colspan=8><b>Transaksi: ' . $ref . ', ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td>';
            $colspan = "2";
            if ($ref == "DO" && cek_akses("fpdo") == 1) {
              $colspan = "3";
            }
            $html .= '
            </tr>
            <tr>
            <td colspan=' . $colspan . '>';
            $html .= '<b class="span1"><b>[' . $hpp . '] ' . $fil_hpp . ' ' . $nilai_hpp . ' </b></b><br>';

            if ($sales != "all") {
              $html .= '<b class="span1"><b>Sales : ' . substr($namasales, 0, 25) . '<b></b><br>';
            }
            if ($supplier != "all") {
              $html .= '<b class="span1"><b>Supplier : ' . $namasupp . '<b></b><br>';
            }
            if ($PdKonsy != "all") {
              $html .= '<b class="span1"><b>Status . : ' . ($PdKonsy == "Y" ? "Hanya Produk ." : "Hanya Produk Putus") . '<b></b><br>';
            }
            $html .= '<b class="span1"><b>Jenis SO/Retur SO:' . $jnssok . ',' . $jnssoc . ',' . $jnssod . '</b></b><br>';
            if ($refpos == "YA") {
              $html .= '<b class="span1"><b>POS ' . $refpos . ', Tgl : ' . tgl($tglpos1) . ' s.d ' . tgl($tglpos2) . ' </b></b><br>';
            }

            $html .= '<b class="span1"><b>SO, Tanggal : ' . tgl($tgl_so1) . ' s.d ' . tgl($tgl_so2) . ' </b></b><br>';
            $html .= '<b class="span1"><b>SO, Finalize: ' . $stts_fnl . '</b></b><br>';
            $html .= '<b class="span1"><b>SO, Tgl Finalize : ' . tgl($tgl_fnl) . ' s.d ' . tgl($tgl_fnl2) . ' </b></b><br>';
            $html .= '<b class="span1"><b>SO, Lunas: ' . $stts_lns . '</b></b><br>';
            $html .= '<b class="span1"><b>SO, Tgl Lunas : ' . tgl($tgl_lunas) . ' s.d ' . tgl($tgl_lunas2) . ' </b></b><br>';
            $html .= '
            </td>
            <td colspan=2>';
            if ($ref == "DO" && $refso == "YA") {
              $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>
              <b class="span1"><b>DO, Tgl: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</b></b><br>';
              $html .= '<b class="span1"><b>DO, Sudah BK: ' . $stts_bk . '</b></b><br>';
              if ($reftgl_bk == "YA") {
                $html .= '<b class="span1"><b>DO, Tgl BK: ' . tgl($tgl_bk1) . ' s.d ' . tgl($tgl_bk2) . '</b></b><br>';
              }
              $html .= '<b class="span1"><b>PO ref SO, Tgl: ' . tgl($tgl_ps) . ' s.d ' . tgl($tgl_ps2) . '</b></b><br>
              <b class="span1"><b>PO ref SO, Sudal BL : ' . $stts_bl . '</b></b><br>
              <b class="span1"><b>PO ref SO, Tgl BL: ' . tgl($tglbl1) . ' s.d ' . tgl($tglbl2) . '</b></b><br>';
            } else if ($ref == "SO" && $refso == "YA") {
              $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>';
              $html .= '<b class="span1"><b>Retur POS, Tgl: ' . tgl($tgl_retpos1) . ' s.d ' . tgl($tgl_retpos2) . '</b></b><br>
              <b class="span1"><b>Retur Tanparef, Tgl: ' . tgl($tgl_retrt) . ' s.d ' . tgl($tgl_retrt2) . '</b></b><br>
              </td>';
            }

            $html .= '
            <td colspan=5>
            <b class="span1"><b>Retur SO, Tgl: ' . tgl($p2_tgl_retso) . ' s.d ' . tgl($p2_tgl_retso2) . '</b></b><br>
            <b class="span1"><b>Retur SO, Sudah BM : ' . $stts_bm . '</b></b><br>
            <b class="span1"><b>Retur SO, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . '</b></b><br>
            <b class="span1"><b>Retur POS, Sudah BM : ' . $stts_bm . '</b></b><br>
            <b class="span1"><b>Retur POS, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . ' </b></b><br>
            <b class="span1"><b>Margin : ' . $margin . '</b></b>
            </td>
            </tr>';
          }

          $html .= '
          <tr class="garis-atas garis-bawah">
          <td><b>Tanggal</b></td>';
          if ($ref == "DO" && cek_akses("fpdo") == 1) {
            $html .= '<td><b>Faktur Pjk</b></td>';
          }
          $html .= '
          <td><b>No transaksi</b></td>
          <td><b>Barcode</b></td>
          <td style="width:300px;"><b>Produk</b></td>
          <td><b>Qty</b></td>
          <td><b></b></td>';

          if ($hrg_cek == "ok") {
            $html .= '<td class="right"><b>Harga Satuan</b></td>
            <td class="right"><b>Penjualan</b></td>';
            if ($hpp_cek == "ok") {
              $html .= '<td class="right"><b>HPP</b></td>';
            }
            if ($margin_cek == "ok") {
              $html .= '<td class="right"><b>Margin</b></td>
              <td class="right"><b>%</b></td>';
            }
          }

          $html .= '
          </tr>
          </thead>
          <tbody>';

          $kondisi = "WHERE ";

          if ($merk != "all") {
            $kondisi .= "p.MrANo='" . $merk . "' AND ";
          }
          if ($supplier != "all") {
            $kondisi .= "p.SpANo='" . $supplier . "' AND ";
          }
          if ($sales != "all") {
            $kondisi .= "a.DSOSales='" . $sales . "' AND ";
          }
          if ($tag != "all") {
            $kondisi .= "tg.TgANo like '%" . $tag . "%' AND ";
          }
          if ($produk != "all") {
            $kondisi .= "p.PdANo='" . $produk . "' AND ";
          }
          if ($PdPajak != "all") {
            $kondisi .= "p.PdPajak='" . $PdPajak . "' AND ";
          }
          if ($PdKonsy != "all") {
            $kondisi .= "p.PdKonsy='" . $PdKonsy . "' AND ";
          }
          if (substr($kat, 0, 3) == 'div') {
            $kat = substr($kat, 3);
            $kondisi .= "skd.KtgANo='" . $kat . "' AND ";
          } else if (substr($kat, 0, 3) == 'dep') {
            $kat = substr($kat, 3);
            $kondisi .= "skc.KtgANo='" . $kat . "' AND ";
          } else if ($kat != "all") {
            $kondisi .= "jn.KtgANo='" . $kat . "' AND ";
          }
          if ($jns != "all") {
            $kondisi .= "jn.JnsAno='" . $jns . "' AND ";
          }
          if ($csano != "all") {
            $kondisi .= "a.CsANo='" . $csano . "' AND ";
          }
          if ($nilai_hpp != "ALL") {
            $kondisi .= "DSOHPP$nilai_hpp AND ";
          }
          if ($nottag == "yes") {
            $kondisi .= "tg.TgANo<>'" . $not_tag . "' AND ";
          }

          $kondisi .= " TRUE";

    // do bk
          $bk = "";
          if ($stts_bk == "Ya") {
            $bk = "and td.DOTglBK<>''";
          } else if ($stts_bk == "Tidak") {
            $bk = "and td.DOTglBK=''";
          }

    // bm retur
          $bm = "";
          if ($stts_bm == "Ya") {
            $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
          } else if ($stts_bm == "Tidak") {
            $bm = "and r.RJTglBM=''";
          }

    // po so
          $bl = "";
          if ($stts_bl == "Ya") {
            $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
          } else if ($stts_bl == "Tidak") {
            $bl = "AND d.DSOstBL='N'";
          }

          $final = "";
          if ($stts_fnl == "Ya") {
            $final = "and t.SOTglFnlz <> '' ";
          } else if ($stts_fnl == "Tidak") {
            $final = "and t.SOTglFnlz = '' ";
          }

          if ($stts_fnl == "Ya" && $ref_final == "YA") {
            $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
          } else {
            $tglfinal = "";
          }

    // lunas
          if ($stts_lns == "Ya") {
            $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
          } else if ($stts_lns == "Tidak") {
            $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
          } else {
            $lunas = "";
          }

          $tgllunas = "";
          if ($stts_lns == "Ya" && $ref_lunas == "YA") {
            $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
          }

          $tglso = "";
          $tgldo = "";
          $tglbk = "";

          if ($ref_tgl_so == "YA") {
            $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
          }
          if ($ref_tgl_do == "YA") {
            $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
          }
          if ($reftgl_bk == "YA" && $stts_bk == "Ya") {
            $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
          }

    // hpp
          if ($hpp == "HPP Saat Penjualan") {
            $qhpp = "";
            $kol_hpp = "DSOHPP,";
            $kol_hppr = "j.DRJHPP DSOHPP,";
          } else if ($hpp == "HPP Saat Ini") {
            $qhpp = "";
            $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";
            $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
          } else if ($hpp == "HPP Pembukuan") {
            $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";
            $kol_hpp = "hp.HPPAve DSOHPP,";
            $kol_hppr = "hp.HPPAve DSOHPP,";
          } else {
            $qhpp = "";
            $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";
            $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
          }
          if ($margin != "all") {
            $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
          } else {
            $having_margin = "";
          }

          $jnsso = "";
          $jnsdo = "";
          $jnsrj = "";
          $jnspos = "";
          $jnspo = "";
          $jnsrjtr = "";
          $jnsrjpos = "";
          $tgl_poso = "";
          $tglpos = "";

          if ($refso == "YA") {
            if ($ref == "DO") {
              $jnsso = "";
              $jnsdo = "DO";
            } else {
              $jnsdo = "";
              $jnsso = "SO";
            }
          }
          if ($refpos == "YA") {
            $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";
            $jnspos = "POS";
          }
          if ($cek_ret_so == "YA") {
            $jnsrj = "RJ";
          }
          if ($refrjtr == "YA") {
            $jnsrjtr = "RJTR";
          }
          if ($refretpos == "YA") {
            $jnsrjpos = "RJPOS";
          }
          if ($refposo == "YA" && $refso == "YA") {
            $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";
            $jnspo = "PO";
          }

          if ($cknoso == 'Y') {
            $q = "SELECT DSOHPP, a.*, p.PdNm, p.PdSat, s.SpANo, s.SpNm, jn.*, k.*, m.*, tg.TgANo
            FROM
            (SELECT t.SOCsNm, 'DO' jns, dd.DDOSeq, dd.PdANo, t.CsANo, t.SOTipe, d.DSOSales, td.DOTgl AS SOTgl, td.DOANo AS SOANo, dd.DDOQty DSOQty, d.DSOHrgSatNet, d.DSOHPP, dd.NoFaktur
              FROM trdo td
              LEFT JOIN detdo dd ON td.DOANo = dd.DOANo
              LEFT JOIN trso t ON LEFT (td.DOANo, 15) = t.SOANo
              LEFT JOIN (
                SELECT LEFT (BSOANo, 15) soano, MAX(BSOTgl) BSOTgl
                FROM byrso
                GROUP BY LEFT (BSOANo, 15)
                ) b ON b.soano = t.SOANo
              LEFT JOIN detso d ON LEFT (td.DOANo, 15) = d.SOANo
              AND d.PdANo = dd.PdANo
              AND d.DSOSeq = dd.DDOSeq
              WHERE td.DOANo LIKE '$noso%'
              UNION ALL
              SELECT t.SOCsNm, 'SO', d.DSOSeq, d.PdANo, t.CsANo, t.SOTipe, d.DSOSales, t.SOTgl, t.SOANo, d.DSOQty, d.DSOHrgSatNet, d.DSOHPP hpp_pen, '' AS NoFaktur
              FROM trso t
              LEFT JOIN detso d ON t.SOANo = d.SOANo
              LEFT JOIN (
                SELECT LEFT (BSOANo, 15) soano, MAX(BSOTgl) BSOTgl
                FROM byrso
                GROUP BY LEFT (BSOANo, 15)
                ) b ON b.soano = t.SOANo
              WHERE t.SOANo LIKE '$noso%' AND t.SOPOS='N'
              UNION ALL 
              SELECT t.SOCsNm, 'POS', d.DSOSeq, d.PdANo, t.CsANo, t.SOTipe, d.DSOSales, t.SOTgl, t.SOANo, d.DSOQty, d.DSOHrgSatNet, d.DSOHPP hpp_pen, '' AS NoFaktur
              FROM trso t
              LEFT JOIN detso d ON t.SOANo = d.SOANo
              LEFT JOIN (
                SELECT LEFT (BSOANo, 15) soano, MAX(BSOTgl) BSOTgl
                FROM byrso
                GROUP BY LEFT (BSOANo, 15)
                ) b ON b.soano = t.SOANo
              WHERE t.SOANo LIKE '$noso%' AND t.SOPOS='Y'
              UNION ALL
              SELECT t.SOCsNm, 'RJ', j.DRJSeq, j.PdANo, t.CsANo, t.SOTipe, d.DSOSales, r.RJTgl, r.RJANo, (- 1 * j.DRJQty), j.DRJHrgSatNet, j.DRJHPP, '' AS NoFaktur
              FROM trretj r
              LEFT JOIN detretj j ON r.RJANo = j.RJANo
              LEFT JOIN trso t ON LEFT (r.RJANo, 15) = t.SOANo
              LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo
              AND d.PdANo = j.PdANo
              AND d.DSOSeq = j.DRJSeq
              WHERE r.RJANo LIKE '$noso%' AND t.SOPOS='N'
              UNION ALL
              SELECT t.SOCsNm, 'RJPOS', j.DRJSeq, j.PdANo, t.CsANo, t.SOTipe, d.DSOSales, r.RJTgl, r.RJANo, (- 1 * j.DRJQty), j.DRJHrgSatNet, j.DRJHPP, '' AS NoFaktur
              FROM trretj r
              LEFT JOIN detretj j ON r.RJANo = j.RJANo
              LEFT JOIN trso t ON LEFT (r.RJANo, 15) = t.SOANo
              LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo
              AND d.PdANo = j.PdANo
              AND d.DSOSeq = j.DRJSeq
              WHERE r.RJANo LIKE '$noso%' AND t.SOPOS='Y'
              UNION ALL
              SELECT r.RJCsNm, 'RJTR', j.DRJSeq, j.PdANo, 0, '', 0, r.RJTgl, r.RJANo, (- 1 * j.DRJQty), j.DRJHrgSatNet, j.DRJHPP, '' AS NoFaktur
              FROM trrjtr r
              LEFT JOIN detrjtr j ON r.RJANo = j.RJANo
              LEFT JOIN msprod p ON p.PdANo = j.PdANo
              LEFT JOIN mspdhrg hr ON hr.PdANo = p.PdANo
              LEFT JOIN mssupp s ON s.SpANo = p.SpANo
              LEFT JOIN msjnsprod jn ON jn.JnsAno = p.JnsAno
              LEFT JOIN msktgprod k ON k.KtgANo = jn.KtgANo
              LEFT JOIN msmerk m ON m.MrANo = p.MrANo
              WHERE r.RJANo LIKE '$noso%'
              UNION ALL
              SELECT t.SOCsNm, 'PO', d.DSOSeq, d.PdANo, t.CsANo, t.SOTipe, d.DSOSales, a.POTgl, a.PSANo, b.DPOQty, d.DSOHrgSatNet, d.DSOHPP, '' AS NoFaktur
              FROM
              trporefso a
              LEFT JOIN detporefso b ON a.PSANo = b.PSANo
              LEFT JOIN trso t ON LEFT (a.PSANo, 15) = t.SOANo
              LEFT JOIN detso d ON d.SOANo = t.SOANo
              AND d.PdANo = b.PdANo
              AND d.DSOSeq = b.DPSSeq
              LEFT JOIN trbl c ON c.BLANo = a.PSANo
              AND c.BLJnsRef = 'P'
              WHERE a.PSANo LIKE '$noso%'
              ) a
LEFT JOIN msprod p ON p.PdANo = a.PdANo
LEFT JOIN mspdhrg hr ON hr.PdANo = p.PdANo
LEFT JOIN mssupp s ON s.SpANo = p.SpANo
LEFT JOIN msjnsprod jn ON jn.JnsAno = p.JnsAno
LEFT JOIN msktgprod k ON k.KtgANo = jn.KtgANo
LEFT JOIN msmerk m ON m.MrANo = p.MrANo
LEFT JOIN (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg ON tg.SOANo = a.SOANo
LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo
LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo
LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo
LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo
WHERE (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "')
  ORDER BY m.MrANo ASC, SOTgl ASC, a.SOANo ASC";
} else {
  $q = "SELECT $kol_hpp a.*, p.PdNm,p.PdSat, s.SpANo,s.SpNm, jn.*, k.*, m.*, tg.TgANo FROM (" .
    ($jnsdo == "DO" ? "SELECT t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,d.DSOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP, dd.NoFaktur
      FROM trdo td 
      LEFT join detdo dd ON td.DOANo=dd.DOANo
      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo" . ($tgllunas != "" ? "
        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "
      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq
      where td.DOTgl<>''
      $tglso
      $tgldo
      $tglbk
      $bk
      $final
      $lunas
      $tgllunas
      AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')
      UNION ALL" : "")
    . ($jnsso == "SO" ? "SELECT t.SOCsNm,'SO' jns,d.DSOSeq DDOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
      FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo" . ($tgllunas != "" ? "
        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "
      WHERE t.SOPOS='N' 
      $tglso
      $final
      $lunas
      $tgllunas
      AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')
      UNION ALL" : "") . "
    SELECT t.SOCsNm,'POS',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur
    FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo" . ($tgllunas != "" ? "
      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "
    WHERE t.SOPOS='Y' 
    $tglpos
    UNION ALL
    SELECT  t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur
    FROM trretj r 
    LEFT JOIN detretj j ON r.RJANo=j.RJANo
    LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
    LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo
    AND d.PdANo = j.PdANo
    AND d.DSOSeq = j.DRJSeq
    WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'
    and t.SOPOS='N'
    AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')
    $bm
    UNION ALL
    SELECT  t.SOCsNm,'RJPOS',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur
    FROM trretj r 
    LEFT JOIN detretj j ON r.RJANo=j.RJANo
    LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo
    LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo
    AND d.PdANo = j.PdANo
    AND d.DSOSeq = j.DRJSeq
    WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'
    and t.SOPOS='Y'
    AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')
    $bm
    UNION ALL
    SELECT  r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur
    FROM trrjtr r 
    LEFT JOIN detrjtr j ON r.RJANo=j.RJANo
    LEFT JOIN msprod p ON p.PdANo=j.PdANo
    $qhpp
    LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
    left join mssupp s on s.SpANo=p.SpANo
    left join msjnsprod jn on jn.JnsAno=p.JnsAno
    left join msktgprod k on k.KtgANo=jn.KtgANo
    LEFT JOIN msmerk m ON m.MrANo=p.MrANo
    WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'
    $bm
    UNION ALL
    SELECT t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur
    FROM trporefso a
    LEFT JOIN detporefso b ON a.PSANo=b.PSANo
    LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo
    LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq
    LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'
    WHERE a.POTgl<>''
    $tgl_poso
    $bl
    AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')
    ) a
    LEFT JOIN msprod p ON p.PdANo=a.PdANo
    $qhpp
    LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo
    left join mssupp s on s.SpANo=p.SpANo
    left join msjnsprod jn on jn.JnsAno=p.JnsAno
    left join msktgprod k on k.KtgANo=jn.KtgANo
    LEFT JOIN msmerk m ON m.MrANo=p.MrANo
    left join (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg on tg.SOANo=left(a.SOANo,15)
    LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo
    LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo
    LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo
    LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo
    $kondisi
    AND (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "' OR a.jns='" . $jnsrj . "' OR a.jns='" . $jnspos . "' OR a.jns='" . $jnspo . "' OR a.jns='" . $jnsrjtr . "' OR a.jns='" . $jnsrjpos . "')
    $having_margin
    ORDER BY m.MrANo ASC,$order asc, a.SOANo asc";
  }

  $data = $this->db->query($q)->result();

  $id = '';
  $qty = 0;
  $hpp = 0;
  $pen = 0;
  $qtytot = 0;
  $total = 0;
  $hpptot = 0;
  $mrgntot = 0;
  $mrgn = 0;
  $mrgnp = 0;

  for ($i = 0; $i < count($data); $i++) {
    $row = $data[$i];
    if ($id != $row->MrANo) {
      $html .= '
      <tr class="garis-atas">
      <td colspan=12><b>Merk : ' . $row->MrNm . '</b></td>
      </tr>';
      $id = $row->MrANo;
    }

    $tot = $row->DSOQty * $row->DSOHrgSatNet;
    $hppp = $row->DSOQty * $row->DSOHPP;
    $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);
    $mrgnn = ($tot - $hppp);
    $html .= '
    <tr>
    <td nowrap>' . tgl($row->SOTgl) . '</td>';
    if ($ref == "DO" && cek_akses("fpdo") == 1) {
      $html .= '<td nowrap>' . $row->NoFaktur . '</td>';
    }

    $html .= '
    <td nowrap>' . $row->SOANo . '</td>
    <td nowrap>' . $row->PdANo . '</td>
    <td>' . $row->PdNm . '</td>
    <td nowrap>' . $row->DSOQty . '</td>
    <td nowrap>' . $row->PdSat . '</td>';

    if ($hrg_cek == "ok") {
      $html .= '<td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>
      <td nowrap class="right">' . rp($tot) . '</td>';
      if ($hpp_cek == "ok") {
        $html .= '<td nowrap class="right">' . rp($hppp) . '</td>';
      }
      if ($margin_cek == "ok") {
        $html .= '<td nowrap class="right">' . rp($tot - $hppp) . '</td>
        <td nowrap class="right">' . $mrgnnp . '%</td>';
      }
    }

    $html .= '</tr>';

    $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

    $qty += $row->DSOQty;
    $pen += $tot;
    $hpp += $hppp;
    $mrgn += $mrgnn;
    $mrgnp += $mrgnnp;

    if ($row->MrANo != $next_id) {
      $total += $pen;
      $qtytot += $qty;
      $hpptot += $hpp;
      $mrgntot += $mrgn;

      $html .= '<tr>';
      $html .= '<td colspan=2><b>Total QTY : ' . $qty . '</b></td>';

      if ($hanya_total) {
        $html .= '<td colspan=3><b>PENJUALAN  : ' . rp($pen) . '</b></td>';
      }
      if ($hpp_cek == "ok") {
        $html .= '<td colspan=2 class="text-left"><b>HPP  : ' . rp($hpp) . '</b></td>';
      }
      if ($margin_cek == "ok") {
        $html .= '<td colspan=3><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>';
      }

      $html .= '</tr>';

      $qty = 0;
      $hpp = 0;
      $pen = 0;
      $mrgn = 0;
      $mrgnp = 0;
    }
  }

  $html .= '
  <tr style="color:red" class="garis-atas">
  <td class="garis-atas" colspan=2><b>Grand Total QTY  : ' . $qtytot . '</b></td>';

  $totalif = rp($total);

  $html .= '<td colspan=3 class="garis-atas">';
  if ($hrg_cek == "ok") {
    $html .= '<b>PENJUALAN  : ' . $totalif . '</b></td>';
  }

  $html .= '<td colspan=4 class="garis-atas">';
  if ($margin_cek == "ok") {
    $html .= '<b>Margin : ' . round(($mrgntot / $total) * 100) . '% = ' . rp($mrgntot) . '</b>';
  }

  $html .= '</td>';

  $html .= '<td colspan=3 class="garis-atas text-center"><b>' . ($hpp_cek == "ok" ? 'HPP   ' . rp($hpptot) : "") . '</b></td>';

  $html .= '</tr>';

  $html .= '
  </tbody>
  </table>';

  $this->render($html);
}



  // END PENJUALAN MERK

function penjualan_customer($page = null)

{

  $html = "";

  $tgl_so2 = tgl_convert($this->input->get("tgl2"));

  $tgl_so1 = tgl_convert($this->input->get("tgl1"));

  $tglpos1 = tgl_convert($this->input->get("tglpos1"));

  $tglpos2 = tgl_convert($this->input->get("tglpos2"));

  $tglrj = tgl_convert($this->input->get("tglrj"));

  $tglrj2 = tgl_convert($this->input->get("tglrj2"));

  $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));

  $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));

  $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));

  $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

  $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));

  $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));

  $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));

  $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));

  $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));

  $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

  $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));

  $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));

  $merk = $this->input->get("merk");

  $sales = $this->input->get("sales");

  $namasales = $this->input->get("namasales");

  $supplier = $this->input->get("supplier");

  $namasupp = $this->input->get("namasupp");

  $produk = $this->input->get("produk");

  $stts = $this->input->get("stts");

  $PdPajak = $this->input->get("PdPajak");

  $PdKonsy = $this->input->get("PdKonsy");

  $kat = $this->input->get("kat");

  $jns = $this->input->get("jns");

  $hpp = $this->input->get("hpp");

  $hpp_cek = $this->input->get("hpp_cek");

  $hrg_cek = $this->input->get("hrg_cek");

  $margin_cek = $this->input->get("margin_cek");

  $ref_final = $this->input->get("ref_final");

  $ref_lunas = $this->input->get("ref_lunas");

  $p2_tgl_ret = $this->input->get("p2_tgl_ret");

  $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");

  $jnssok = $this->input->get("jnssok");

  $jnssod = $this->input->get("jnssod");

  $jnssoc = $this->input->get("jnssoc");

  $ref = $this->input->get("ref");

  $omset = $this->input->get("omset");

  $csano = $this->input->get("csano");

  $cek_ret_so = $this->input->get("cek_ret_so");

  $refposo = $this->input->get("p2_ref_po");

  $refrjtr = $this->input->get("refrjtr");

    // do

  $ref_tgl_do = $this->input->get("ref_tgl_do");

  $reftgl_bk = $this->input->get("reftgl_bk");

  $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

  $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

  $stts_bk = $this->input->get("stts_bk");

  $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));

  $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));

  $stts_fnl = $this->input->get("stts_fnl");

  $stts_lns = $this->input->get("stts_lns");

  $stts_bm = $this->input->get("stts_bm");

  $nottag = $this->input->get("nottag");
  $not_tag = $this->input->get("not_tag");

  $tglbm1 = tgl_convert($this->input->get("tglbm1"));

  $tglbm2 = tgl_convert($this->input->get("tglbm2"));

  $tglbl1 = tgl_convert($this->input->get("tglbl1"));

  $tglbl2 = tgl_convert($this->input->get("tglbl2"));

  $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

  $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

  $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

  $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

  $stts_bl = $this->input->get("stts_bl");

  $refretpos = $this->input->get("refretpos");

  $refpos = $this->input->get("refpos");

  $refso = $this->input->get("refso");

  $ref_tgl_so = $this->input->get("ref_tgl_so");

  $tag = $this->input->get("tag");

  $margin = $this->input->get("margin");

  $nilai_hpp = $this->input->get("nilai_hpp");

  $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");

  $order = $this->input->get("order");

  ini_set('memory_limit', '1024M');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $dataposo = $refposo == "YA" ? "PO ref SO," : "";

  $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";

  $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";

  $datapos = $refpos == "YA" ? "POS," : "";

    // hpp

  if ($hpp == "HPP Pembukuan") {

    $fil_hpp = " Periode : " . $periode_hpp . "";
  } else {

    $fil_hpp = "";
  }



  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=3>

  <h4><b>LAPORAN PENJUALAN BERDASARKAN CUSTOMER</b></h4>

  </td>

  <td colspan=7 style="text-align: right;">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <h4 class="red span1">' . getconfig("kota") . '</h4>

  </td>

  </tr>

  <tr>';

  $html .= '<td colspan=8><b>Transaksi: SO, ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td>';

  $colspan = "2";

  if ($ref == "DO" && cek_akses("fpdo") == 1) {

    $colspan = "3";
  }

  $html .= '</tr>

  <tr>

  <td colspan=' . $colspan . '>';

  $html .= '<b class="span1"><b>[' . $hpp . '] ' . $fil_hpp . ' ' . $nilai_hpp . ' </b></b><br>';

  if ($sales != "all") {

    $html .= '<b class="span1"><b>Sales : ' . substr($namasales, 0, 25) . '<b></b><br>';
  }

  if ($supplier != "all") {

    $html .= '<b class="span1"><b>Supplier : ' . $namasupp . '<b></b><br>';
  }

  if ($PdKonsy != "all") {

    $html .= '<b class="span1"><b>Status . : ' . ($PdKonsy == "Y" ? "Hanya Produk ." : "Hanya Produk Putus") . '<b></b><br>';
  }

  $html .= '<b class="span1"><b>Jenis SO/Retur SO:' . $jnssok . ',' . $jnssoc . ',' . $jnssod . '</b></b><br>';

  if ($refpos == "YA") {
    $html .= '<b class="span1"><b>POS ' . $refpos . ', Tgl : ' . tgl($tglpos1) . ' s.d ' . tgl($tglpos2) . ' </b></b><br>';
  }

  $html .= '<b class="span1"><b>SO, Tanggal : ' . tgl($tgl_so1) . ' s.d ' . tgl($tgl_so2) . ' </b></b><br>';

  $html .= '<b class="span1"><b>SO, Finalize: ' . $stts_fnl . '</b></b><br>';

  $html .= '<b class="span1"><b>SO, Tgl Finalize : ' . tgl($tgl_fnl) . ' s.d ' . tgl($tgl_fnl2) . ' </b></b><br>';

  $html .= '<b class="span1"><b>SO, Lunas: ' . $stts_lns . '</b></b><br>';

  $html .= '<b class="span1"><b>SO, Tgl Lunas : ' . tgl($tgl_lunas) . ' s.d ' . tgl($tgl_lunas2) . ' </b></b><br>';

  $html .= '</td>

  <td colspan=2>';

  if ($ref == "DO") {

    $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>

    <b class="span1"><b>DO, Tgl: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</b></b><br>';

    $html .= '<b class="span1"><b>DO, Sudah BK: ' . $stts_bk . '</b></b><br>';

    if ($reftgl_bk == "YA") {
      $html .= '<b class="span1"><b>DO, Tgl BK: ' . tgl($tgl_bk1) . ' s.d ' . tgl($tgl_bk2) . '</b></b><br>';
    }

    $html .= '<b class="span1"><b>PO ref SO, Tgl: ' . tgl($tgl_ps) . ' s.d ' . tgl($tgl_ps2) . '</b></b><br>

    <b class="span1"><b>PO ref SO, Sudal BL : ' . $stts_bl . '</b></b><br>

    <b class="span1"><b>PO ref SO, Tgl BL: ' . tgl($tglbl1) . ' s.d ' . tgl($tglbl2) . '</b></b><br>';
  } else {

    $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>';

    $html .= '<b class="span1"><b>Retur POS, Tgl: ' . tgl($tgl_retpos1) . ' s.d ' . tgl($tgl_retpos2) . '</b></b><br>

    <b class="span1"><b>Retur Tanparef, Tgl: ' . tgl($tgl_retrt) . ' s.d ' . tgl($tgl_retrt2) . '</b></b><br>

    </td>';
  }

  $html .= '<td colspan=3>

  <b class="span1"><b>Retur POS, Sudah BM : ' . $stts_bm . '</b></b><br>

  <b class="span1"><b>Retur POS, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . ' </b></b><br>

  <b class="span1"><b>Retur SO, Tgl: ' . tgl($p2_tgl_retso) . ' s.d ' . tgl($p2_tgl_retso2) . '</b></b><br>

  <b class="span1"><b>Retur SO, Sudah BM : ' . $stts_bm . '</b></b><br>

  <b class="span1"><b>Retur SO, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . '</b></b><br>

  <b class="span1"><b>Margin : ' . $margin . '</b></b>

  </td>

  </tr>

  <tr class="garis-atas garis-bawah">

  <td><b>Customer</b></td>

  <td><b>Tanggal</b></td>';

  if ($ref == "DO" && cek_akses("fpdo") == 1) {

    $html .= "<td><b>Faktur Pjk</b></td>";
  }

  $html .= '<td><b>No transaksi</b></td>

  <td><b>Produk</b></td>

  <td><b>Qty</b></td>';

  if ($hrg_cek == "ok") {

    $html .= '<td class="text-right"><b>Harga Satuan</b></td>

    <td class="text-right"><b>Penjualan</b></td>';

    if ($hpp_cek == "ok") {

      $html .= '<td class="text-right"><b>HPP</b></td>';
    }

    if ($margin_cek == "ok") {

      $html .= '<td class="text-right"><b>Margin</b></td>

      <td><b>%</b></td>';
    }
  }

  $html .= '</tr>

  </thead>

  <tbody>';



  $kondisi = "WHERE ";

  if ($merk != "all") {

    $kondisi .= "p.MrANo='" . $merk . "' AND ";
  }

  if ($supplier != "all") {

    $kondisi .= "p.SpANo='" . $supplier . "' AND ";
  }

  if ($sales != "all") {

    $kondisi .= "a.DSOSales='" . $sales . "' AND ";
  }

  if ($tag != "all") {

    $kondisi .= "tg.TgANo like '%" . $tag . "%' AND ";
  }

  if ($produk != "all") {

    $kondisi .= "p.PdANo='" . $produk . "' AND ";
  }

  if ($PdPajak != "all") {

    $kondisi .= "p.PdPajak='" . $PdPajak . "' AND ";
  }

  if ($PdKonsy != "all") {

    $kondisi .= "p.PdKonsy='" . $PdKonsy . "' AND ";
  }

  if (substr($kat, 0, 3) == 'div') {

    $kat = substr($kat, 3);

    $kondisi .= "skd.KtgANo='" . $kat . "' AND ";
  } else if (substr($kat, 0, 3) == 'dep') {

    $kat = substr($kat, 3);

    $kondisi .= "skc.KtgANo='" . $kat . "' AND ";
  } else if ($kat != "all") {

    $kondisi .= "jn.KtgANo='" . $kat . "' AND ";
  }

  if ($jns != "all") {

    $kondisi .= "jn.JnsAno='" . $jns . "' AND ";
  }

  if ($csano != "all") {

    $kondisi .= "a.CsANo='" . $csano . "' AND ";
  }

  if ($nilai_hpp != "ALL") {

    $kondisi .= "DSOHPP$nilai_hpp AND ";
  }
  if ($nottag == "yes") {
    $kondisi .= "tg.TgANo<>'" . $not_tag . "' AND ";
  }

  $kondisi .= " TRUE";



    // do bk

  $bk = "";

  if ($stts_bk == "Ya") {

    $bk = "and td.DOTglBK<>''";
  } else if ($stts_bk == "Tidak") {

    $bk = "and td.DOTglBK=''";
  }

    // bm retur

  $bm = "";

  if ($stts_bm == "Ya") {

    $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
  } else if ($stts_bm == "Tidak") {

    $bm = "and r.RJTglBM=''";
  }

    // po so

  $bl = "";

  if ($stts_bl == "Ya") {

    $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
  } else if ($stts_bl == "Tidak") {

    $bl = "AND d.DSOstBL='N'";
  }

  $final = "";

  if ($stts_fnl == "Ya") {

    $final = "and t.SOTglFnlz <> '' ";
  } else if ($stts_fnl == "Tidak") {

    $final = "and t.SOTglFnlz = '' ";
  }

  if ($stts_fnl == "Ya" && $ref_final == "YA") {

    $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
  } else {

    $tglfinal = "";
  }

    // lunas

  if ($stts_lns == "Ya") {

    $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
  } else if ($stts_lns == "Tidak") {

    $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
  } else {

    $lunas = "";
  }

  $tgllunas = "";

  if ($stts_lns == "Ya" && $ref_lunas == "YA") {

    $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
  }

  $tglso = "";

  $tgldo = "";

  $tglbk = "";

  if ($ref_tgl_so == "YA") {

    $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
  }

  if ($ref_tgl_do == "YA") {

    $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
  }

  if ($reftgl_bk == "YA" && $stts_bk == "Ya") {

    $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
  }

    // hpp

  if ($hpp == "HPP Saat Penjualan") {

    $qhpp = "";

    $kol_hpp = "DSOHPP,";

    $kol_hppr = "j.DRJHPP DSOHPP,";
  } else if ($hpp == "HPP Saat Ini") {

    $qhpp = "";

    $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

    $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
  } else if ($hpp == "HPP Pembukuan") {

    $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";

    $kol_hpp = "hp.HPPAve DSOHPP,";

    $kol_hppr = "hp.HPPAve DSOHPP,";
  } else {

    $qhpp = "";

    $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

    $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
  }

  if ($margin != "all") {

    $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
  } else {

    $having_margin = "";
  }

  $jnsso = "";

  $jnsdo = "";

  $jnsrj = "";

  $jnspos = "";

  $jnspo = "";

  $jnsrjtr = "";

  $jnsrjpos = "";

  $tgl_poso = "";

  $tglpos = "";

  if ($refso == "YA") {

    if ($ref == "DO") {

      $jnsso = "";

      $jnsdo = "DO";
    } else {

      $jnsdo = "";

      $jnsso = "SO";
    }
  }

  if ($refpos == "YA") {

    $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";

    $jnspos = "POS";
  }

  if ($cek_ret_so == "YA") {

    $jnsrj = "RJ";
  }

  if ($refrjtr == "YA") {

    $jnsrjtr = "RJTR";
  }

  if ($refretpos == "YA") {

    $jnsrjpos = "RJPOS";
  }

  if ($refposo == "YA" && $refso == "YA") {

    $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";

    $jnspo = "PO";
  }



  $q = "SELECT $kol_hpp a.*, p.PdNm,p.PdSat, s.SpANo,s.SpNm, jn.*, k.*, m.*, tg.TgANo FROM (" .

    ($jnsdo == "DO" ? "SELECT t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,d.DSOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP, dd.NoFaktur

      FROM trdo td 

      LEFT join detdo dd ON td.DOANo=dd.DOANo

      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo" . ($tgllunas != "" ? "

        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "

      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

      where td.DOTgl<>''

      $tglso

      $tgldo

      $tglbk

      $bk

      $final

      $lunas

      $tgllunas

      AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

      UNION ALL" : "")

    . ($jnsso == "SO" ? "SELECT t.SOCsNm,'SO' jns,d.DSOSeq DDOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

      FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo" . ($tgllunas != "" ? "

        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "

      WHERE t.SOPOS='N' 

      $tglso

      $final

      $lunas

      $tgllunas

      AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

      UNION ALL" : "") . "

    SELECT t.SOCsNm,'POS',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

    FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo" . ($tgllunas != "" ? "

      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo" : "") . "

    WHERE t.SOPOS='Y' 

    $tglpos

    UNION ALL

    SELECT  t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

    FROM trretj r 

    LEFT JOIN detretj j ON r.RJANo=j.RJANo

    LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

    LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo

    AND d.PdANo = j.PdANo

    AND d.DSOSeq = j.DRJSeq

    WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

    and t.SOPOS='N'

    AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

    $bm

    UNION ALL

    SELECT  t.SOCsNm,'RJPOS',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,d.DSOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

    FROM trretj r 

    LEFT JOIN detretj j ON r.RJANo=j.RJANo

    LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

    LEFT JOIN detso d ON LEFT (r.RJANo, 15) = d.SOANo

    AND d.PdANo = j.PdANo

    AND d.DSOSeq = j.DRJSeq

    WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

    and t.SOPOS='Y'

    AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

    $bm

    UNION ALL

    SELECT  r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur

    FROM trrjtr r 

    LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

    LEFT JOIN msprod p ON p.PdANo=j.PdANo

    $qhpp

    LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

    left join mssupp s on s.SpANo=p.SpANo

    left join msjnsprod jn on jn.JnsAno=p.JnsAno

    left join msktgprod k on k.KtgANo=jn.KtgANo

    LEFT JOIN msmerk m ON m.MrANo=p.MrANo

    WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

    $bm

    UNION ALL

    SELECT t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,d.DSOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

    FROM trporefso a

    LEFT JOIN detporefso b ON a.PSANo=b.PSANo

    LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

    LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

    LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

    WHERE a.POTgl<>''

    $tgl_poso

    $bl

    AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

    ) a

    LEFT JOIN msprod p ON p.PdANo=a.PdANo

    $qhpp

    LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

    left join mssupp s on s.SpANo=p.SpANo

    left join msjnsprod jn on jn.JnsAno=p.JnsAno

    left join msktgprod k on k.KtgANo=jn.KtgANo

    LEFT JOIN msmerk m ON m.MrANo=p.MrANo

    left join (SELECT SOANo, GROUP_CONCAT(TgANo) TgANo FROM trsotagpromo GROUP BY SOANo) tg on tg.SOANo=a.SOANo

    LEFT JOIN mskategori ska ON p.KtgANo_new = ska.KtgANo

    LEFT JOIN mskategori skb ON ska.KtgParent = skb.KtgANo

    LEFT JOIN mskategori skc ON skb.KtgParent = skc.KtgANo

    LEFT JOIN mskategori skd ON skc.KtgParent = skd.KtgANo

    $kondisi

    AND (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "' OR a.jns='" . $jnsrj . "' OR a.jns='" . $jnspos . "' OR a.jns='" . $jnspo . "' OR a.jns='" . $jnsrjtr . "' OR a.jns='" . $jnsrjpos . "')

    $having_margin

    ORDER BY a.CsANo ASC,$order asc, a.SOANo asc";



    $data = $this->db->query($q)->result();

    $id = '';
    $qty = 0;
    $hpp = 0;
    $pen = 0;
    $qtytot = 0;
    $total = 0;
    $hpptot = 0;
    $mrgntot = 0;
    $mrgn = 0;
    $mrgnp = 0;

    for ($i = 0; $i < count($data); $i++) {

      $row = $data[$i];

      if ($id != $row->CsANo) {

        $html .= '

        <tr class="bg-gray garis-atas">

        <td colspan=11><b>CUSTOMER : ' . $row->SOCsNm . '</b></td>

        </tr>';

        $id = $row->CsANo;
      }



      $tot = $row->DSOQty * $row->DSOHrgSatNet;

      $hppp = $row->DSOQty * $row->DSOHPP;

      $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);

      $mrgnn = ($tot - $hppp);

      $html .= '

      <tr>

      <td>' . $row->SOCsNm . '</td>

      <td>' . tgl($row->SOTgl) . '</td>';

      if ($ref == "DO" && cek_akses("fpdo") == 1) {

        $html .= '<td>' . $row->NoFaktur . '</td>';
      }

      $html .= '<td>' . $row->SOANo . '</td>

      <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

      <td>' . $row->DSOQty . '</td>';

      if ($hrg_cek == "ok") {

        $html .= '<td class="text-right">' . rp($row->DSOHrgSatNet) . '</td><td class="text-right">' . rp($tot) . '</td>';

        if ($hpp_cek == "ok") {
          $html .= '<td class="text-right">' . rp($hppp) . '</td>';
        }

        if ($margin_cek == "ok") {

          $html .= '<td class="text-right">' . rp($tot - $hppp) . '</td><td>' . $mrgnnp . '%</td>';
        }
      }

      $html .= '</tr>';



      $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";

      $qty += $row->DSOQty;

      $pen += $tot;

      $hpp += $hppp;

      $mrgn += $mrgnn;

      $mrgnp += $mrgnnp;

      if ($row->CsANo != $next_id) {

        $total += $pen;

        $qtytot += $qty;

        $hpptot += $hpp;

        $mrgntot += $mrgn;

        $html .= '

        <tr>

        <td colspan=2><b>Total ' . $row->SOCsNm . '</b></td>

        <td colspan=5 class="garis-atas"><b><b>QTY  : ' . $qty . '</b>  ||  PENJUALAN  : ' . rp($pen) . ' || Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>';

        if ($hpp_cek == "ok") {
          $html .= '<td colspan=2 class="garis-atas text-left"><b>HPP  : ' . rp($hpp) . '</b></td>';
        }

        $html .= '</tr>';

        $qty = 0;
        $hpp = 0;
        $pen = 0;
        $mrgn = 0;
        $mrgnp = 0;
      }
    }



    $html .= '

    <tr>

    <td class="garis-atas"><b>Total </b></td>

    <td colspan=6 class="garis-atas"><b><b>QTY  : ' . $qtytot . '</b>  |  PENJUALAN  : ' . rp($total) . ' || Margin : ' . round(($mrgntot / $total) * 100) . '% = ' . rp($mrgntot) . '</b></td>';

    if ($hpp_cek == "ok") {
      $html .= '<td colspan=2 class="garis-atas text-left"><b>HPP  : ' . rp($hpptot) . '</b></td>';
    }



    $html .= '</tr>';

    $html .= '</tbody>

    </table>';



    $this->render($html);
  }



  // END PENJUALAN MERK

  function penjualan_customer_merk($page = null)

  {

    $html = "";

    $tgl_so2 = tgl_convert($this->input->get("tgl2"));

    $tgl_so1 = tgl_convert($this->input->get("tgl1"));

    $tglpos1 = tgl_convert($this->input->get("tglpos1"));

    $tglpos2 = tgl_convert($this->input->get("tglpos2"));

    $tglrj = tgl_convert($this->input->get("tglrj"));

    $tglrj2 = tgl_convert($this->input->get("tglrj2"));

    $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));

    $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));

    $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));

    $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

    $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));

    $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));

    $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));

    $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));

    $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));

    $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

    $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));

    $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));

    $merk = $this->input->get("merk");

    $sales = $this->input->get("sales");

    $namasales = $this->input->get("namasales");

    $supplier = $this->input->get("supplier");

    $namasupp = $this->input->get("namasupp");

    $produk = $this->input->get("produk");

    $stts = $this->input->get("stts");

    $PdPajak = $this->input->get("PdPajak");

    $PdKonsy = $this->input->get("PdKonsy");

    $kat = $this->input->get("kat");

    $jns = $this->input->get("jns");

    $hpp = $this->input->get("hpp");

    $hpp_cek = $this->input->get("hpp_cek");

    $hrg_cek = $this->input->get("hrg_cek");

    $margin_cek = $this->input->get("margin_cek");

    $ref_final = $this->input->get("ref_final");

    $ref_lunas = $this->input->get("ref_lunas");

    $p2_tgl_ret = $this->input->get("p2_tgl_ret");

    $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");

    $jnssok = $this->input->get("jnssok");

    $jnssod = $this->input->get("jnssod");

    $jnssoc = $this->input->get("jnssoc");

    $ref = $this->input->get("ref");

    $omset = $this->input->get("omset");

    $csano = $this->input->get("csano");

    $cek_ret_so = $this->input->get("cek_ret_so");

    $refposo = $this->input->get("p2_ref_po");

    $refrjtr = $this->input->get("refrjtr");

    // do

    $ref_tgl_do = $this->input->get("ref_tgl_do");

    $reftgl_bk = $this->input->get("reftgl_bk");

    $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

    $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

    $stts_bk = $this->input->get("stts_bk");

    $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));

    $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));

    $stts_fnl = $this->input->get("stts_fnl");

    $stts_lns = $this->input->get("stts_lns");

    $stts_bm = $this->input->get("stts_bm");

    $nottag = $this->input->get("nottag");
    $not_tag = $this->input->get("not_tag");

    $tglbm1 = tgl_convert($this->input->get("tglbm1"));

    $tglbm2 = tgl_convert($this->input->get("tglbm2"));

    $tglbl1 = tgl_convert($this->input->get("tglbl1"));

    $tglbl2 = tgl_convert($this->input->get("tglbl2"));

    $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

    $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

    $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

    $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

    $stts_bl = $this->input->get("stts_bl");

    $refretpos = $this->input->get("refretpos");

    $refpos = $this->input->get("refpos");

    $refso = $this->input->get("refso");

    $ref_tgl_so = $this->input->get("ref_tgl_so");

    $tag = $this->input->get("tag");

    $margin = $this->input->get("margin");

    $nilai_hpp = $this->input->get("nilai_hpp");

    $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");

    $order = $this->input->get("order");

    ini_set('memory_limit', '1024M');

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



    $dataposo = $refposo == "YA" ? "PO ref SO," : "";

    $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";

    $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";

    $datapos = $refpos == "YA" ? "POS," : "";

    // hpp

    if ($hpp == "HPP Pembukuan") {

      $fil_hpp = " Periode : " . $periode_hpp . "";
    } else {

      $fil_hpp = "";
    }

    $kondisi = "WHERE ";

    if ($merk != "all") {

      $kondisi .= "MrANo='" . $merk . "' AND ";
    }

    if ($tag != "all") {

      $kondisi .= "tgano='" . $tag . "' AND ";
    }

    if ($supplier != "all") {

      $kondisi .= "SpANo='" . $supplier . "' AND ";
    }

    if ($sales != "all") {

      $kondisi .= "SOSales='" . $sales . "' AND ";
    }

    if ($produk != "all") {

      $kondisi .= "PdANo='" . $produk . "' AND ";
    }

    if ($PdPajak != "all") {

      $kondisi .= "PdPajak='" . $PdPajak . "' AND ";
    }

    if ($PdKonsy != "all") {

      $kondisi .= "PdKonsy='" . $PdKonsy . "' AND ";
    }

    if ($kat != "all") {

      $kondisi .= "KtgANo='" . $kat . "' AND ";
    }

    if ($jns != "all") {

      $kondisi .= "JnsAno='" . $jns . "' AND ";
    }

    if ($csano != "all") {

      $kondisi .= "CsANo='" . $csano . "' AND ";
    }

    if ($nilai_hpp != "ALL") {

      $kondisi .= "DSOHPP$nilai_hpp AND ";
    }
    if ($nottag == "yes") {
      $kondisi .= "tg.TgANo<>'" . $not_tag . "' AND ";
    }

    $kondisi .= " TRUE";



    $html .= '

    <table class="tabel" id="tabel_excel">

    <thead>

    <tr>

    <td colspan=3>

    <h4><b>LAPORAN PENJUALAN BERDASARKAN CUSTOMER - MERK</b></h4>

    </td>

    <td colspan=7 style="text-align: right;">

    <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

    <h4 class="red span1">' . getconfig("kota") . '</h4>

    </td>

    </tr>

    <tr>';

    $html .= '<td colspan=8><b>Transaksi: SO, ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td>';

    $colspan = "2";

    if ($ref == "DO" && cek_akses("fpdo") == 1) {

      $colspan = "3";
    }

    $html .= '</tr>

    <tr>

    <td colspan=' . $colspan . '>';

    $html .= '<b class="span1"><b>[' . $hpp . '] ' . $fil_hpp . ' ' . $nilai_hpp . ' </b></b><br>';

    if ($sales != "all") {

      $html .= '<b class="span1"><b>Sales : ' . substr($namasales, 0, 25) . '<b></b><br>';
    }

    if ($supplier != "all") {

      $html .= '<b class="span1"><b>Supplier : ' . $namasupp . '<b></b><br>';
    }

    if ($PdKonsy != "all") {

      $html .= '<b class="span1"><b>Status . : ' . ($PdKonsy == "Y" ? "Hanya Produk ." : "Hanya Produk Putus") . '<b></b><br>';
    }

    $html .= '<b class="span1"><b>Jenis SO/Retur SO:' . $jnssok . ',' . $jnssoc . ',' . $jnssod . '</b></b><br>';

    if ($refpos == "YA") {
      $html .= '<b class="span1"><b>POS ' . $refpos . ', Tgl : ' . tgl($tglpos1) . ' s.d ' . tgl($tglpos2) . ' </b></b><br>';
    }

    $html .= '<b class="span1"><b>SO, Tanggal : ' . tgl($tgl_so1) . ' s.d ' . tgl($tgl_so2) . ' </b></b><br>';

    $html .= '<b class="span1"><b>SO, Finalize: ' . $stts_fnl . '</b></b><br>';

    $html .= '<b class="span1"><b>SO, Tgl Finalize : ' . tgl($tgl_fnl) . ' s.d ' . tgl($tgl_fnl2) . ' </b></b><br>';

    $html .= '<b class="span1"><b>SO, Lunas: ' . $stts_lns . '</b></b><br>';

    $html .= '<b class="span1"><b>SO, Tgl Lunas : ' . tgl($tgl_lunas) . ' s.d ' . tgl($tgl_lunas2) . ' </b></b><br>';

    $html .= '</td>

    <td colspan=2>';

    if ($ref == "DO") {

      $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>

      <b class="span1"><b>DO, Tgl: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</b></b><br>';

      $html .= '<b class="span1"><b>DO, Sudah BK: ' . $stts_bk . '</b></b><br>';

      if ($reftgl_bk == "YA") {
        $html .= '<b class="span1"><b>DO, Tgl BK: ' . tgl($tgl_bk1) . ' s.d ' . tgl($tgl_bk2) . '</b></b><br>';
      }

      $html .= '<b class="span1"><b>PO ref SO, Tgl: ' . tgl($tgl_ps) . ' s.d ' . tgl($tgl_ps2) . '</b></b><br>

      <b class="span1"><b>PO ref SO, Sudal BL : ' . $stts_bl . '</b></b><br>

      <b class="span1"><b>PO ref SO, Tgl BL: ' . tgl($tglbl1) . ' s.d ' . tgl($tglbl2) . '</b></b><br>';
    } else {

      $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>';

      $html .= '<b class="span1"><b>Retur POS, Tgl: ' . tgl($tgl_retpos1) . ' s.d ' . tgl($tgl_retpos2) . '</b></b><br>

      <b class="span1"><b>Retur Tanparef, Tgl: ' . tgl($tgl_retrt) . ' s.d ' . tgl($tgl_retrt2) . '</b></b><br>

      </td>';
    }

    $html .= '<td colspan=3>

    <b class="span1"><b>Retur POS, Sudah BM : ' . $stts_bm . '</b></b><br>

    <b class="span1"><b>Retur POS, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . ' </b></b><br>

    <b class="span1"><b>Retur SO, Tgl: ' . tgl($p2_tgl_retso) . ' s.d ' . tgl($p2_tgl_retso2) . '</b></b><br>

    <b class="span1"><b>Retur SO, Sudah BM : ' . $stts_bm . '</b></b><br>

    <b class="span1"><b>Retur SO, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . '</b></b><br>

    <b class="span1"><b>Margin : ' . $margin . '</b></b>

    </td>

    </tr>

    <tr class="garis-atas garis-bawah">

    <td><b></b></td>

    <td><b></b></td>';

    if ($ref == "DO" && cek_akses("fpdo") == 1) {

      $html .= "<td><b>Faktur Pjk</b></td>";
    }

    $html .= '<td><b></b></td>

    <td><b>Produk</b></td>

    <td><b>Qty</b></td>';

    if ($hrg_cek == "ok") {

      $html .= '<td><b>Harga Satuan</b></td>

      <td><b>Penjualan</b></td>';

      if ($hpp_cek == "ok") {

        $html .= '<td><b>HPP</b></td>';
      }

      if ($margin_cek == "ok") {

        $html .= '<td><b>Margin</b></td>

        <td><b>%</b></td>';
      }
    }

    $html .= '</tr>

    </thead>

    <tbody>';



    // do bk

    $bk = "";

    if ($stts_bk == "Ya") {

      $bk = "and td.DOTglBK<>''";
    } else if ($stts_bk == "Tidak") {

      $bk = "and td.DOTglBK=''";
    }

    // bm retur

    $bm = "";

    if ($stts_bm == "Ya") {

      $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
    } else if ($stts_bm == "Tidak") {

      $bm = "and r.RJTglBM=''";
    }

    // po so

    $bl = "";

    if ($stts_bl == "Ya") {

      $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
    } else if ($stts_bl == "Tidak") {

      $bl = "AND d.DSOstBL='N'";
    }

    $final = "";

    if ($stts_fnl == "Ya") {

      $final = "and t.SOTglFnlz <> '' ";
    } else if ($stts_fnl == "Tidak") {

      $final = "and t.SOTglFnlz = '' ";
    }

    if ($stts_fnl == "Ya" && $ref_final == "YA") {

      $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
    } else {

      $tglfinal = "";
    }

    // lunas

    if ($stts_lns == "Ya") {

      $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
    } else if ($stts_lns == "Tidak") {

      $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
    } else {

      $lunas = "";
    }

    $tgllunas = "";

    if ($stts_lns == "Ya" && $ref_lunas == "YA") {

      $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
    }

    $tglso = "";

    $tgldo = "";

    $tglbk = "";

    if ($ref_tgl_so == "YA") {

      $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
    }

    if ($ref_tgl_do == "YA") {

      $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
    }

    if ($reftgl_bk == "YA" && $stts_bk == "Ya") {

      $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
    }

    // hpp

    if ($hpp == "HPP Saat Penjualan") {

      $qhpp = "";

      $kol_hpp = "d.DSOHPP DSOHPP,";

      $kol_hppr = "j.DRJHPP DSOHPP,";
    } else if ($hpp == "HPP Saat Ini") {

      $qhpp = "";

      $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

      $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
    } else if ($hpp == "HPP Pembukuan") {

      $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";

      $kol_hpp = "hp.HPPAve DSOHPP,";

      $kol_hppr = "hp.HPPAve DSOHPP,";
    } else {

      $qhpp = "";

      $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

      $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
    }

    if ($margin != "all") {

      $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
    } else {

      $having_margin = "";
    }

    $jnsso = "";

    $jnsdo = "";

    $jnsrj = "";

    $jnspos = "";

    $jnspo = "";

    $jnsrjtr = "";

    $tgl_poso = "";

    $tglpos = "";

    if ($refso == "YA") {

      if ($ref == "DO") {

        $jnsso = "";

        $jnsdo = "DO";
      } else {

        $jnsdo = "";

        $jnsso = "SO";
      }
    }

    if ($refpos == "YA") {

      $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";

      $jnspos = "POS";
    }

    if ($cek_ret_so == "YA") {

      $jnsrj = "RJ";
    }

    if ($refrjtr == "YA") {

      $jnsrjtr = "RJTR";
    }

    if ($refposo == "YA" && $refso == "YA") {

      $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";

      $jnspo = "PO";
    }



    $q = "SELECT * FROM (

      SELECT $kol_hpp 'DO' jns,tg.TgANo,dd.DDOSeq,t.CsANo,t.SOCsNm,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,td.DOANo as SOANo,p.PdANo,p.PdNm,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,jn.JnsAno,k.KtgANo,p.spano, dd.NoFaktur

      FROM trdo td 

      LEFT join detdo dd ON td.DOANo=dd.DOANo

      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

      LEFT JOIN msprod p ON p.PdANo=d.PdANo

      $qhpp

      LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

      left join mssupp s on s.SpANo=p.SpANo

      left join msjnsprod jn on jn.JnsAno=p.JnsAno

      left join msktgprod k on k.KtgANo=jn.KtgANo

      LEFT JOIN msmerk m ON m.MrANo=p.MrANo

      left join trsotagpromo tg on tg.SOANo=t.SOANo

      where td.DOTgl<>''

      $tglso

      $tgldo

      $tglbk

      $bk

      $final

      $lunas

      $tgllunas

      AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        UNION ALL

        SELECT $kol_hpp 'SO' jns,tg.TgANo,d.DSOSeq,t.CsANo, t.SOCsNm,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        $qhpp

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        left join trsotagpromo tg on tg.SOANo=t.SOANo

        WHERE t.SOPOS='N' 

        $tglso

        $final

        $lunas

        $tgllunas

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        UNION ALL

        SELECT $kol_hpp 'POS' jns,tg.TgANo,d.DSOSeq,t.CsANo,t.SOCsNm,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

        LEFT JOIN msprod p ON p.PdANo=d.PdANo

        $qhpp

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        left join trsotagpromo tg on tg.SOANo=t.SOANo

        WHERE t.SOPOS='Y' 

        $tglpos

        UNION ALL

        SELECT $kol_hppr 'RJ' jns,tg.TgANo,j.DRJSeq,0,t.SOCsNm,p.PdPajak,p.PdKonsy,0,t.SOTipe,0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur

        FROM trretj r 

        LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        $qhpp

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        left join trsotagpromo tg on tg.SOANo=t.SOANo

        WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

        and t.SOPOS='N'

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        $bm

        UNION ALL

        SELECT $kol_hppr 'RJTR' jns,'',j.DRJSeq,0,'' SOCsNm,p.PdPajak,p.PdKonsy,0,'',0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur

        FROM trrjtr r 

        LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        $qhpp

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

        $bm

        UNION ALL

        SELECT $kol_hpp 'PO' jns,tg.TgANo,d.DSOSeq,t.CsANo,t.SOCsNm,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,t.SOSales,m.MrANo,m.MrNm,a.POTgl,a.PSANo,p.PdANo,p.PdNm,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur

        FROM trporefso a

        LEFT JOIN detporefso b ON a.PSANo=b.PSANo

        LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

        LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

        LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

        LEFT JOIN mssupp s ON s.SpANo=a.SpANo

        LEFT JOIN msprod p ON p.PdANo=b.PdANo

        $qhpp

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno

        LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        left join trsotagpromo tg on tg.SOANo=t.SOANo

        WHERE a.POTgl<>''

        $tgl_poso

        $bl

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        ) a

        $kondisi

        AND (jns='" . $jnsso . "' OR jns='" . $jnsdo . "' OR jns='" . $jnsrj . "' OR jns='" . $jnspos . "' OR jns='" . $jnspo . "' OR jns='" . $jnsrjtr . "')

        $having_margin

        ORDER BY MrANo ASC,$order asc, SOANo asc";



        $data = $this->db->query($q)->result();

        $id = '';
        $qty = 0;
        $hpp = 0;
        $pen = 0;
        $qtytot = 0;
        $total = 0;
        $hpptot = 0;
        $mrgntot = 0;
        $mrgn = 0;
        $mrgnp = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          if ($id != $row->CsANo) {

            $html .= '

            <tr class="bg-gray garis-atas">

            <td colspan=11><b>CUSTOMER : ' . $row->SOCsNm . '</b></td>

            </tr>';

            $id = $row->CsANo;
          }



          $tot = $row->DSOQty * $row->DSOHrgSatNet;

          $hppp = $row->DSOQty * $row->DSOHPP;

          $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);

          $mrgnn = ($tot - $hppp);

          $html .= '

          <tr>

          <td></td>

          <td></td>';

          if ($ref == "DO" && cek_akses("fpdo") == 1) {

            $html .= '<td>' . $row->NoFaktur . '</td>';
          }

          $html .= '<td></td>

          <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

          <td>' . $row->DSOQty . '</td>

          <td>' . rp($row->DSOHrgSatNet) . '</td>

          <td>' . rp($tot) . '</td>';

          if ($hpp_cek == "ok") {
            $html .= '<td>' . rp($hppp) . '</td>';
          }

          $html .= '<td>' . rp($tot - $hppp) . '</td>

          <td>' . $mrgnnp . '%</td>';

          $html .= '</tr>';



          $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";

          $qty += $row->DSOQty;

          $pen += $tot;

          $hpp += $hppp;

          $mrgn += $mrgnn;

          $mrgnp += $mrgnnp;

          if ($row->CsANo != $next_id) {

            $total += $pen;

            $qtytot += $qty;

            $hpptot += $hpp;

            $mrgntot += $mrgn;

            $html .= '

            <tr>

            <td colspan=2><b>Total ' . $row->SOCsNm . '</b></td>

            <td colspan=5 class="garis-atas"><b><b>QTY  : ' . $qty . '</b>  ||  PENJUALAN  : ' . rp($pen) . ' || Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>';

            if ($hpp_cek == "ok") {
              $html .= '<td colspan=2 class="garis-atas text-left"><b>HPP  : ' . rp($hpp) . '</b></td>';
            }

            $html .= '</tr>';

            $qty = 0;
            $hpp = 0;
            $pen = 0;
            $mrgn = 0;
            $mrgnp = 0;
          }
        }



        $html .= '

        <tr>

        <td class="garis-atas"><b>Total </b></td>

        <td colspan=6 class="garis-atas"><b><b>QTY  : ' . $qtytot . '</b>  |  PENJUALAN  : ' . rp($total) . ' || Margin : ' . round(($mrgntot / $total) * 100) . '% = ' . rp($mrgntot) . '</b></td>';

        if ($hpp_cek == "ok") {
          $html .= '<td colspan=2 class="garis-atas text-left"><b>HPP  : ' . rp($hpptot) . '</b></td>';
        }



        $html .= '</tr>';

        $html .= '</tbody>

        </table>';



        $this->render($html);
      }

  // END penjualan_customer_merk



      function penjualan_sales_merk($page = null)

      {

        $tgl_so2 = tgl_convert($this->input->get("tgl2"));

        $tgl_so1 = tgl_convert($this->input->get("tgl1"));

        $tglpos1 = tgl_convert($this->input->get("tglpos1"));

        $tglpos2 = tgl_convert($this->input->get("tglpos2"));

        $tglrj = tgl_convert($this->input->get("tglrj"));

        $tglrj2 = tgl_convert($this->input->get("tglrj2"));

        $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));

        $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));

        $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));

        $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

        $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));

        $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));

        $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));

        $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));

        $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));

        $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

        $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));

        $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));

        $merk = $this->input->get("merk");

        $sales = $this->input->get("sales");

        $namasales = $this->input->get("namasales");

        $supplier = $this->input->get("supplier");

        $namasupp = $this->input->get("namasupp");

        $produk = $this->input->get("produk");

        $stts = $this->input->get("stts");

        $PdPajak = $this->input->get("PdPajak");

        $PdKonsy = $this->input->get("PdKonsy");

        $kat = $this->input->get("kat");

        $jns = $this->input->get("jns");

        $hpp = $this->input->get("hpp");

        $hpp_cek = $this->input->get("hpp_cek");

        $hrg_cek = $this->input->get("hrg_cek");

        $margin_cek = $this->input->get("margin_cek");

        $ref_final = $this->input->get("ref_final");

        $ref_lunas = $this->input->get("ref_lunas");

        $p2_tgl_ret = $this->input->get("p2_tgl_ret");

        $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");

        $jnssok = $this->input->get("jnssok");

        $jnssod = $this->input->get("jnssod");

        $jnssoc = $this->input->get("jnssoc");

        $ref = $this->input->get("ref");

        $omset = $this->input->get("omset");

        $csano = $this->input->get("csano");

        $cek_ret_so = $this->input->get("cek_ret_so");

        $refposo = $this->input->get("p2_ref_po");

        $refrjtr = $this->input->get("refrjtr");

    // do

        $ref_tgl_do = $this->input->get("ref_tgl_do");

        $reftgl_bk = $this->input->get("reftgl_bk");

        $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

        $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

        $stts_bk = $this->input->get("stts_bk");

        $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));

        $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));

        $stts_fnl = $this->input->get("stts_fnl");

        $stts_lns = $this->input->get("stts_lns");

        $stts_bm = $this->input->get("stts_bm");

        $tglbm1 = tgl_convert($this->input->get("tglbm1"));

        $tglbm2 = tgl_convert($this->input->get("tglbm2"));

        $tglbl1 = tgl_convert($this->input->get("tglbl1"));

        $tglbl2 = tgl_convert($this->input->get("tglbl2"));

        $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

        $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

        $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

        $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

        $stts_bl = $this->input->get("stts_bl");

        $refretpos = $this->input->get("refretpos");

        $refpos = $this->input->get("refpos");

        $refso = $this->input->get("refso");

        $ref_tgl_so = $this->input->get("ref_tgl_so");

        $tag = $this->input->get("tag");

        $margin = $this->input->get("margin");

        $nilai_hpp = $this->input->get("nilai_hpp");

        $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");

        $order = $this->input->get("order");

        ini_set('memory_limit', '1024M');

        $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



        $dataposo = $refposo == "YA" ? "PO ref SO," : "";

        $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";

        $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";

        $datapos = $refpos == "YA" ? "POS," : "";

    // hpp

        if ($hpp == "HPP Pembukuan") {

          $fil_hpp = " Periode : " . $periode_hpp . "";
        } else {

          $fil_hpp = "";
        }

        $kondisi = "WHERE ";

        if ($merk != "all") {

          $kondisi .= "MrANo='" . $merk . "' AND ";
        }

        if ($tag != "all") {

          $kondisi .= "tgano='" . $tag . "' AND ";
        }

        if ($supplier != "all") {

          $kondisi .= "SpANo='" . $supplier . "' AND ";
        }

        if ($sales != "all") {

          $kondisi .= "SOSales='" . $sales . "' AND ";
        }

        if ($produk != "all") {

          $kondisi .= "PdANo='" . $produk . "' AND ";
        }

        if ($PdPajak != "all") {

          $kondisi .= "PdPajak='" . $PdPajak . "' AND ";
        }

        if ($PdKonsy != "all") {

          $kondisi .= "PdKonsy='" . $PdKonsy . "' AND ";
        }

        if ($kat != "all") {

          $kondisi .= "KtgANo='" . $kat . "' AND ";
        }

        if ($jns != "all") {

          $kondisi .= "JnsAno='" . $jns . "' AND ";
        }

        if ($csano != "all") {

          $kondisi .= "CsANo='" . $csano . "' AND ";
        }

        if ($nilai_hpp != "ALL") {

          $kondisi .= "DSOHPP$nilai_hpp AND ";
        }

        $kondisi .= " TRUE";

        $html = "";

        $html .= '

        <table class="tabel" id="tabel_excel">

        <thead>

        <tr>

        <td colspan=3>

        <h4><b>LAPORAN PENJUALAN SALES - MERK</b></h4>

        </td>

        <td colspan=7 style="text-align: right;">

        <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

        <h4 class="red span1">' . getconfig("kota") . '</h4>

        </td>

        </tr>

        <tr>';

        $html .= '<td colspan=8><b>Transaksi: SO, ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td>';

        $colspan = "2";

        if ($ref == "DO" && cek_akses("fpdo") == 1) {

          $colspan = "3";
        }

        $html .= '</tr>

        <tr>

        <td colspan=' . $colspan . '>';

        $html .= '<b class="span1"><b>[' . $hpp . '] ' . $fil_hpp . ' ' . $nilai_hpp . ' </b></b><br>';

        if ($sales != "all") {

          $html .= '<b class="span1"><b>Sales : ' . substr($namasales, 0, 25) . '<b></b><br>';
        }

        if ($supplier != "all") {

          $html .= '<b class="span1"><b>Supplier : ' . $namasupp . '<b></b><br>';
        }

        if ($PdKonsy != "all") {

          $html .= '<b class="span1"><b>Status . : ' . ($PdKonsy == "Y" ? "Hanya Produk ." : "Hanya Produk Putus") . '<b></b><br>';
        }

        $html .= '<b class="span1"><b>Jenis SO/Retur SO:' . $jnssok . ',' . $jnssoc . ',' . $jnssod . '</b></b><br>';

        if ($refpos == "YA") {
          $html .= '<b class="span1"><b>POS ' . $refpos . ', Tgl : ' . tgl($tglpos1) . ' s.d ' . tgl($tglpos2) . ' </b></b><br>';
        }

        $html .= '<b class="span1"><b>SO, Tanggal : ' . tgl($tgl_so1) . ' s.d ' . tgl($tgl_so2) . ' </b></b><br>';

        $html .= '<b class="span1"><b>SO, Finalize: ' . $stts_fnl . '</b></b><br>';

        $html .= '<b class="span1"><b>SO, Tgl Finalize : ' . tgl($tgl_fnl) . ' s.d ' . tgl($tgl_fnl2) . ' </b></b><br>';

        $html .= '<b class="span1"><b>SO, Lunas: ' . $stts_lns . '</b></b><br>';

        $html .= '<b class="span1"><b>SO, Tgl Lunas : ' . tgl($tgl_lunas) . ' s.d ' . tgl($tgl_lunas2) . ' </b></b><br>';

        $html .= '</td>

        <td colspan=2>';

        if ($ref == "DO" && $refso == "YA") {

          $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>

          <b class="span1"><b>DO, Tgl: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</b></b><br>';

          $html .= '<b class="span1"><b>DO, Sudah BK: ' . $stts_bk . '</b></b><br>';

          if ($reftgl_bk == "YA") {
            $html .= '<b class="span1"><b>DO, Tgl BK: ' . tgl($tgl_bk1) . ' s.d ' . tgl($tgl_bk2) . '</b></b><br>';
          }

          $html .= '<b class="span1"><b>PO ref SO, Tgl: ' . tgl($tgl_ps) . ' s.d ' . tgl($tgl_ps2) . '</b></b><br>

          <b class="span1"><b>PO ref SO, Sudal BL : ' . $stts_bl . '</b></b><br>

          <b class="span1"><b>PO ref SO, Tgl BL: ' . tgl($tglbl1) . ' s.d ' . tgl($tglbl2) . '</b></b><br>';
        } else if ($ref == "SO" && $refso == "YA") {

          $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>';

          $html .= '<b class="span1"><b>Retur POS, Tgl: ' . tgl($tgl_retpos1) . ' s.d ' . tgl($tgl_retpos2) . '</b></b><br>

          <b class="span1"><b>Retur Tanparef, Tgl: ' . tgl($tgl_retrt) . ' s.d ' . tgl($tgl_retrt2) . '</b></b><br>

          </td>';
        }

        $html .= '<td colspan=3>

        <b class="span1"><b>Retur SO, Tgl: ' . tgl($p2_tgl_retso) . ' s.d ' . tgl($p2_tgl_retso2) . '</b></b><br>

        <b class="span1"><b>Retur SO, Sudah BM : ' . $stts_bm . '</b></b><br>

        <b class="span1"><b>Retur SO, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . '</b></b><br>

        <b class="span1"><b>Retur POS, Sudah BM : ' . $stts_bm . '</b></b><br>

        <b class="span1"><b>Retur POS, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . ' </b></b><br>

        <b class="span1"><b>Margin : ' . $margin . '</b></b>

        </td>

        </tr>

        <tr class="garis-atas garis-bawah">

        <td><b>Tanggal</b></td>';

        if ($ref == "DO" && cek_akses("fpdo") == 1) {

          $html .= '<td><b>Faktur Pjk</b></td>';
        }

        $html .= '<td><b>No transaksi</b></td>

        <td><b>Barcode</b></td>

        <td><b>Produk</b></td>

        <td><b>Qty</b></td>

        <td><b></b></td>';

        if ($hrg_cek == "ok") {

          $html .= '<td class="right"><b>Harga Satuan</b></td>

          <td class="right"><b>Penjualan</b></td>';

          if ($hpp_cek == "ok") {

            $html .= '<td class="right"><b>HPP</b></td>';
          }

          if ($margin_cek == "ok") {

            $html .= '<td class="right"><b>Margin</b></td>

            <td class="right"><b>%</b></td>';
          }
        }

        $html .= '</tr>

        </thead>

        <tbody>';

    // do bk

        $bk = "";

        if ($stts_bk == "Ya") {

          $bk = "and td.DOTglBK<>''";
        } else if ($stts_bk == "Tidak") {

          $bk = "and td.DOTglBK=''";
        }

    // bm retur

        $bm = "";

        if ($stts_bm == "Ya") {

          $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
        } else if ($stts_bm == "Tidak") {

          $bm = "and r.RJTglBM=''";
        }

    // po so

        $bl = "";

        if ($stts_bl == "Ya") {

          $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
        } else if ($stts_bl == "Tidak") {

          $bl = "AND d.DSOstBL='N'";
        }

        $final = "";

        if ($stts_fnl == "Ya") {

          $final = "and t.SOTglFnlz <> '' ";
        } else if ($stts_fnl == "Tidak") {

          $final = "and t.SOTglFnlz = '' ";
        }

        if ($stts_fnl == "Ya" && $ref_final == "YA") {

          $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
        } else {

          $tglfinal = "";
        }

    // lunas

        if ($stts_lns == "Ya") {

          $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
        } else if ($stts_lns == "Tidak") {

          $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
        } else {

          $lunas = "";
        }

        $tgllunas = "";

        if ($stts_lns == "Ya" && $ref_lunas == "YA") {

          $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
        }

        $tglso = "";

        $tgldo = "";

        $tglbk = "";

        if ($ref_tgl_so == "YA") {

          $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
        }

        if ($ref_tgl_do == "YA") {

          $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
        }

        if ($reftgl_bk == "YA" && $stts_bk == "Ya") {

          $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
        }

    // hpp

        if ($hpp == "HPP Saat Penjualan") {

          $qhpp = "";

          $kol_hpp = "d.DSOHPP DSOHPP,";

          $kol_hppr = "j.DRJHPP DSOHPP,";
        } else if ($hpp == "HPP Saat Ini") {

          $qhpp = "";

          $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

          $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
        } else if ($hpp == "HPP Pembukuan") {

          $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";

          $kol_hpp = "hp.HPPAve DSOHPP,";

          $kol_hppr = "hp.HPPAve DSOHPP,";
        } else {

          $qhpp = "";

          $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

          $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
        }

        if ($margin != "all") {

          $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
        } else {

          $having_margin = "";
        }

        $jnsso = "";

        $jnsdo = "";

        $jnsrj = "";

        $jnspos = "";

        $jnspo = "";

        $jnsrjtr = "";

        $tgl_poso = "";

        $tglpos = "";

        if ($refso == "YA") {

          if ($ref == "DO") {

            $jnsso = "";

            $jnsdo = "DO";
          } else {

            $jnsdo = "";

            $jnsso = "SO";
          }
        }

        if ($refpos == "YA") {

          $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";

          $jnspos = "POS";
        }

        if ($cek_ret_so == "YA") {

          $jnsrj = "RJ";
        }

        if ($refrjtr == "YA") {

          $jnsrjtr = "RJTR";
        }

        if ($refposo == "YA" && $refso == "YA") {

          $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";

          $jnspo = "PO";
        }



        $q = "SELECT a.*, z.SaNm FROM (

          SELECT $kol_hpp 'DO' jns,dd.DDOSeq,t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,d.DSOSales,m.MrANo,m.MrNm,t.SOTgl,td.DOANo as SOANo,p.PdANo,p.PdNm,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,jn.JnsAno,k.KtgANo,p.spano, dd.NoFaktur, p.PdSat

          FROM trdo td

          LEFT join detdo dd ON td.DOANo=dd.DOANo

          LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

          LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

          LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

          LEFT JOIN msprod p ON p.PdANo=d.PdANo

          $qhpp

          LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

          left join mssupp s on s.SpANo=p.SpANo

          left join msjnsprod jn on jn.JnsAno=p.JnsAno

          left join msktgprod k on k.KtgANo=jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo=p.MrANo

          where td.DOTgl<>''

          $tglso

          $tgldo

          $tglbk

          $bk

          $final

          $lunas

          $tgllunas

          AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            UNION ALL

            SELECT $kol_hpp 'SO' jns,d.DSOSeq,t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,d.DSOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur, p.PdSat

            FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

            LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

            LEFT JOIN msprod p ON p.PdANo=d.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            left join mssupp s on s.SpANo=p.SpANo

            left join msjnsprod jn on jn.JnsAno=p.JnsAno

            left join msktgprod k on k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            WHERE t.SOPOS='N' 

            $tglso

            $final

            $lunas

            $tgllunas

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            UNION ALL

            SELECT $kol_hpp 'POS' jns,d.DSOSeq,t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,d.DSOSales,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur, p.PdSat

            FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

            LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

            LEFT JOIN msprod p ON p.PdANo=d.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            left join mssupp s on s.SpANo=p.SpANo

            left join msjnsprod jn on jn.JnsAno=p.JnsAno

            left join msktgprod k on k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            WHERE t.SOPOS='Y' 

            $tglpos

            UNION ALL

            SELECT $kol_hppr 'RJ' jns,j.DRJSeq,t.CsANo,p.PdPajak,p.PdKonsy,0,t.SOTipe,d.DSOSales,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur, p.PdSat

            FROM trretj r 

            LEFT JOIN detretj j ON r.RJANo=j.RJANo

            LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

            LEFT JOIN detso d ON t.SOANo=d.SOANo AND d.DSOSeq=j.DRJSeq AND d.PdANo=j.PdANo

            LEFT JOIN msprod p ON p.PdANo=j.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            left join mssupp s on s.SpANo=p.SpANo

            left join msjnsprod jn on jn.JnsAno=p.JnsAno

            left join msktgprod k on k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

            and t.SOPOS='N'

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            $bm

            UNION ALL

            SELECT $kol_hppr 'RJTR' jns,r.CsANo,j.DRJSeq,p.PdPajak,p.PdKonsy,0,'',0,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur, p.PdSat

            FROM trrjtr r 

            LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

            LEFT JOIN msprod p ON p.PdANo=j.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            left join mssupp s on s.SpANo=p.SpANo

            left join msjnsprod jn on jn.JnsAno=p.JnsAno

            left join msktgprod k on k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

            $bm

            UNION ALL

            SELECT $kol_hpp 'PO' jns,d.DSOSeq,t.CsANo,p.PdPajak,p.PdKonsy,s.SpNm,t.SOTipe,d.DSOSales,m.MrANo,m.MrNm,a.POTgl,a.PSANo,p.PdANo,p.PdNm,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,jn.JnsAno,k.KtgANo,p.spano, '' as NoFaktur, p.PdSat

            FROM trporefso a

            LEFT JOIN detporefso b ON a.PSANo=b.PSANo

            LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

            LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

            LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

            LEFT JOIN mssupp s ON s.SpANo=a.SpANo

            LEFT JOIN msprod p ON p.PdANo=b.PdANo

            $qhpp

            LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

            LEFT JOIN msjnsprod jn ON jn.JnsAno=p.JnsAno

            LEFT JOIN msktgprod k ON k.KtgANo=jn.KtgANo

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            WHERE a.POTgl<>''

            $tgl_poso

            $bl

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

            ) a

            left JOIN mssales z on z.SaANo=a.DSOSales

            $kondisi

            AND (jns='" . $jnsso . "' OR jns='" . $jnsdo . "' OR jns='" . $jnsrj . "' OR jns='" . $jnspos . "' OR jns='" . $jnspo . "' OR jns='" . $jnsrjtr . "')

            $having_margin

            ORDER BY DSOSales ASC,MrANo ASC,$order asc, SOANo asc";



            $data = $this->db->query($q)->result();

            $id = '';
            $mrk = '';
            $qty = 0;
            $hpp = 0;
            $pen = 0;
            $qtytot = 0;
            $total = 0;
            $hpptot = 0;
            $mrgntot = 0;
            $mrgn = 0;
            $mrgnp = 0;

            for ($i = 0; $i < count($data); $i++) {

              $row = $data[$i];

              if ($id != $row->DSOSales) {

                $html .= '

                <tr class="garis-atas">

                <td colspan=10><b>Sales : ' . $row->SaNm . '</b></td>

                </tr>';

                $id = $row->DSOSales;
              }

              if ($mrk != $row->MrANo) {

                $html .= '

                <tr>

                <td></td>

                <td colspan=9><b>Merk : ' . $row->MrNm . '</b></td>

                </tr>';

                $mrk = $row->MrANo;
              }



              $tot = $row->DSOQty * $row->DSOHrgSatNet;

              $hppp = $row->DSOQty * $row->DSOHPP;

              $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);

              $mrgnn = ($tot - $hppp);

              $html .= '

              <tr>

              <td nowrap>' . tgl($row->SOTgl) . '</td>';

              if ($ref == "DO" && cek_akses("fpdo") == 1) {

                $html .= '<td nowrap>' . $row->NoFaktur . '</td>';
              }

              $html .= '<td nowrap>' . $row->SOANo . '</td>

              <td nowrap>' . $row->PdANo . '</td>

              <td nowrap>' . substr($row->PdNm, 0, 35) . '</td>

              <td nowrap>' . $row->DSOQty . '</td>

              <td nowrap>' . $row->PdSat . '</td>';

              if ($hrg_cek == "ok") {

                $html .= '<td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>

                <td nowrap class="right">' . rp($tot) . '</td>';

                if ($hpp_cek == "ok") {
                  $html .= '<td nowrap class="right">' . rp($hppp) . '</td>';
                }

                if ($margin_cek == "ok") {
                  $html .= '<td nowrap class="right">' . rp($tot - $hppp) . '</td>

                  <td nowrap class="right">' . $mrgnnp . '%</td>';
                }
              }

              $html .= '</tr>';



              $next_id = isset($data[$i + 1]->DSOSales) ? $data[$i + 1]->DSOSales : "";

              $qty += $row->DSOQty;

              $pen += $tot;

              $hpp += $hppp;

              $mrgn += $mrgnn;

              $mrgnp += $mrgnnp;

              if ($row->DSOSales != $next_id) {

                $total += $pen;

                $qtytot += $qty;

                $hpptot += $hpp;

                $mrgntot += $mrgn;

                $html .= '

                <tr>';

                $html .= '<td colspan=2><b>Total QTY : ' . $qty . '</b></td>';

                if ($hrg_cek == "ok") {
                  $html .= '<td colspan=3><b>PENJUALAN  : ' . rp($pen) . '</b></td>';
                }

                if ($hpp_cek == "ok") {
                  $html .= '<td colspan=2 class="text-left"><b>HPP  : ' . rp($hpp) . '</b></td>';
                }

                if ($margin_cek == "ok") {
                  $html .= '<td colspan=3><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>';
                }

                $html .= '</tr>';

                $qty = 0;
                $hpp = 0;
                $pen = 0;
                $mrgn = 0;
                $mrgnp = 0;
              }
            }

            $html .= '

            <tr style="color:red">

            <td class="garis-atas"><b>QTY  : ' . $qtytot . '</b></td>';

            $totalif = rp($total);

            $html .= '<td colspan=3 class="garis-atas">';
            if ($hrg_cek == "ok") {
              $html .= '<b>PENJUALAN  : ' . $totalif . '</b></td>';
            }

            $html .= '<td colspan=3 class="garis-atas">';
            if ($margin_cek == "ok") {
              $html .= '<b>Margin : ' . round(($mrgntot / $total) * 100) . '% = ' . rp($mrgntot) . '</b>';
            }
            $html .= '</td>';

            if ($hpp_cek == "ok") {
              $html .= '<td colspan=3 class="garis-atas text-center"><b>HPP   ' . rp($hpptot) . '</b></td>';
            }



            $html .= '</tr>';

            $html .= '</tbody>

            </table>';





            $this->render($html);
          }



          function rekap_penjualan_customer($page = null)

          { {

            $html = "";

            ini_set('memory_limit', '1024M');

            $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



            $html .= '

            <div class="judulatas">

            <h3><b>LAPORAN PENJUALAN CUSTOMER (REKAP)</b></h3>

            </div>

            <h3><b>Transaksi: POS, SO, Retur Tanpa Referensi</b></h3>

            <div class="kiri">

            <h6 class="span1">[HPP Saat Penjualan]</h6>

            <h6 class="span1">Jenis SO/Retur SO:K,D,C</h6>

            <h5 class="span2">POS, Tanggal : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>

            <h6 class="span1">[Berdasarkan Pengiriman]</h6>

            <h6 class="span1">DO, Sudah BK: YA</h6>

            <h6 class="span1">DO, Tgl BK: ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . '</h6>

            </div>

            <div class="tengah">

            <h6 class="span1">[HPP Saat Penjualan]</h6>

            <h6 class="span1">Jenis SO/Retur SO:K,D,C</h6>

            <h5 class="span2">POS, Tanggal : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>

            <h6 class="span1">[Berdasarkan Pengiriman]</h6>

            <h6 class="span1">DO, Sudah BK: YA</h6>

            <h6 class="span1">DO, Tgl BK: ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . '</h6>

            </div>

            <div class="right">



            <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

            <h4 class="red span1">' . getconfig("kota") . '</h4>

            </div>



            <table class="tabel" id="tabel_excel">

            <thead>

            <tr class="garis-atas garis-bawah">

            <td></td>

            <td></td>

            <td><b>Produk</b></td>

            <td><b>Qty</b></td>

            <td><b>Harga Satuan</b></td>

            <td><b>Penjualan</b></td>

            <td><b>HPP</b></td>

            </tr>

            </thead>

            <tbody>';



            $q = "SELECT CsANo,CsNm,SOTgl,SOANo,PdANo,PdNm,DSOQty,DSOHrgSatNet,DSOHPP FROM 

            (SELECT m.CsANo,m.CsNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

             LEFT JOIN msprod p ON p.PdANo=d.PdANo

             LEFT JOIN mscust m ON m.CsANo=t.CsANo

             WHERE t.SOTgl between '" . tgl_convert($this->input->get("tgl1")) . "' AND '" . tgl_convert($this->input->get("tgl2")) . "'

             UNION ALL

             SELECT m.CsANo,m.CsNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,j.DRJQty,j.DRJHrgSatNet,j.DRJHPP FROM trretj r LEFT JOIN detretj j ON r.RJANo=j.RJANo

             LEFT JOIN trso d ON LEFT(r.RJANo,15)=d.SOANo

             LEFT JOIN msprod p ON p.PdANo=j.PdANo

             LEFT JOIN mscust m ON m.CsANo=d.SOANo

             WHERE r.RJTgl between '" . tgl_convert($this->input->get("tgl1")) . "' and '" . tgl_convert($this->input->get("tgl2")) . "'

             and m.CsANo<>'') a

             ORDER BY CsANo ASC,SOTgl ASC limit";



             $data = $this->db->query($q)->result();

             $id = '';
             $qty = 0;
             $hpp = 0;
             $pen = 0;

             for ($i = 0; $i < count($data); $i++) {

              $row = $data[$i];

              if ($id != $row->CsANo) {

                $html .= '

                <tr class="bg-gray garis-atas">

                <td colspan=7><b>Customer : ' . $row->CsNm . '</b></td>

                </tr>';

                $id = $row->CsANo;
              }



              $tot = $row->DSOQty * $row->DSOHrgSatNet;

              $hppp = $row->DSOQty * $row->DSOHPP;

              $html .= '

              <tr>

              <td></td>

              <td></td>

              <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

              <td>' . $row->DSOQty . '</td>

              <td>' . rp($row->DSOHrgSatNet) . '</td>

              <td>' . rp($tot) . '</td>

              <td>' . rp($hppp) . '</td>

              </tr>';



              $next_id = isset($data[$i + 1]->CsANo) ? $data[$i + 1]->CsANo : "";

              $qty += $row->DSOQty;

              $pen += $tot;

              $hpp += $hppp;

              if ($row->CsANo != $next_id) {

                $html .= '

                <tr>

                <td colspan=2><b>Total ' . $row->CsNm . '</b></td>

                <td colspan=1 class="garis-atas"><b>QTY  : ' . $qty . '</b></td>

                <td colspan=2 class="garis-atas"><b>PENJUALAN  : ' . rp($pen) . '</b></td>

                <td colspan=2 class="garis-atas text-right"><b>HPP  : ' . rp($hpp) . '</b></td>

                </tr>';

                $qty = 0;
                $hpp = 0;
                $pen = 0;
              }
            }

            $html .= '</tbody>

            </table>';

            $print = '<html><head><title></title><style type="text/css">';

            $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

            $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red !important;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

            $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

            $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

            $print .= 'td{padding:3px;}';

            $print .= '</style></head><body style="padding:0.5cm">';

            $print .= $html;

            $print .= '</body></html>';

            echo $print;
          }
        }



        function rekap_penjualan_merk($page = null)

        {

          $tgl_so2 = tgl_convert($this->input->get("tgl2"));

          $tgl_so1 = tgl_convert($this->input->get("tgl1"));

          $tglpos1 = tgl_convert($this->input->get("tglpos1"));

          $tglpos2 = tgl_convert($this->input->get("tglpos2"));

          $tglrj = tgl_convert($this->input->get("tglrj"));

          $tglrj2 = tgl_convert($this->input->get("tglrj2"));

          $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));

          $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));

          $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));

          $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

          $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));

          $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));

          $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));

          $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));

          $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));

          $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

          $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));

          $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));

          $merk = $this->input->get("merk");

          $sales = $this->input->get("sales");

          $namasales = $this->input->get("namasales");

          $supplier = $this->input->get("supplier");

          $namasupp = $this->input->get("namasupp");

          $produk = $this->input->get("produk");

          $stts = $this->input->get("stts");

          $PdPajak = $this->input->get("PdPajak");

          $PdKonsy = $this->input->get("PdKonsy");

          $kat = $this->input->get("kat");

          $jns = $this->input->get("jns");

          $hpp = $this->input->get("hpp");

          $hpp_cek = $this->input->get("hpp_cek");

          $hrg_cek = $this->input->get("hrg_cek");

          $margin_cek = $this->input->get("margin_cek");

          $ref_final = $this->input->get("ref_final");

          $ref_lunas = $this->input->get("ref_lunas");

          $p2_tgl_ret = $this->input->get("p2_tgl_ret");

          $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");

          $jnssok = $this->input->get("jnssok");

          $jnssod = $this->input->get("jnssod");

          $jnssoc = $this->input->get("jnssoc");

          $ref = $this->input->get("ref");

          $omset = $this->input->get("omset");

          $csano = $this->input->get("csano");

          $cek_ret_so = $this->input->get("cek_ret_so");

          $refposo = $this->input->get("p2_ref_po");

          $refrjtr = $this->input->get("refrjtr");

    // do

          $ref_tgl_do = $this->input->get("ref_tgl_do");

          $reftgl_bk = $this->input->get("reftgl_bk");

          $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

          $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

          $stts_bk = $this->input->get("stts_bk");

          $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));

          $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));

          $stts_fnl = $this->input->get("stts_fnl");

          $stts_lns = $this->input->get("stts_lns");

          $stts_bm = $this->input->get("stts_bm");

          $tglbm1 = tgl_convert($this->input->get("tglbm1"));

          $tglbm2 = tgl_convert($this->input->get("tglbm2"));

          $tglbl1 = tgl_convert($this->input->get("tglbl1"));

          $tglbl2 = tgl_convert($this->input->get("tglbl2"));

          $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

          $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

          $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

          $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

          $stts_bl = $this->input->get("stts_bl");

          $refretpos = $this->input->get("refretpos");

          $refpos = $this->input->get("refpos");

          $refso = $this->input->get("refso");

          $ref_tgl_so = $this->input->get("ref_tgl_so");

          $tag = $this->input->get("tag");

          $margin = $this->input->get("margin");

          $nilai_hpp = $this->input->get("nilai_hpp");

          $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");

          $order = $this->input->get("order");

          ini_set('memory_limit', '1024M');

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



          $dataposo = $refposo == "YA" ? "PO ref SO," : "";

          $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";

          $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";

          $datapos = $refpos == "YA" ? "POS," : "";

    // hpp

          if ($hpp == "HPP Pembukuan") {

            $fil_hpp = " Periode : " . $periode_hpp . "";
          } else {

            $fil_hpp = "";
          }



          $html = "";

          $html .= '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h4><b>LAPORAN PENJUALAN MERK [REKAP]</b></h4>

          </td>

          <td colspan=7 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>

          <tr>';

          $html .= '<td colspan=8><b>Transaksi: SO, ' . $dataretpos . ' ' . $dataretso . ' ' . $dataposo . ' ' . $datapos . '</b><td>';

          $colspan = "2";

          if ($ref == "DO" && cek_akses("fpdo") == 1) {

            $colspan = "3";
          }

          $html .= '</tr>

          <tr>

          <td colspan=' . $colspan . '>';

          $html .= '<b class="span1"><b>[' . $hpp . '] ' . $fil_hpp . ' ' . $nilai_hpp . ' </b></b><br>';

          if ($sales != "all") {

            $html .= '<b class="span1"><b>Sales : ' . substr($namasales, 0, 25) . '<b></b><br>';
          }

          if ($supplier != "all") {

            $html .= '<b class="span1"><b>Supplier : ' . $namasupp . '<b></b><br>';
          }

          if ($PdKonsy != "all") {

            $html .= '<b class="span1"><b>Status . : ' . ($PdKonsy == "Y" ? "Hanya Produk ." : "Hanya Produk Putus") . '<b></b><br>';
          }

          $html .= '<b class="span1"><b>Jenis SO/Retur SO:' . $jnssok . ',' . $jnssoc . ',' . $jnssod . '</b></b><br>';

          if ($refpos == "YA") {
            $html .= '<b class="span1"><b>POS ' . $refpos . ', Tgl : ' . tgl($tglpos1) . ' s.d ' . tgl($tglpos2) . ' </b></b><br>';
          }

          $html .= '<b class="span1"><b>SO, Tanggal : ' . tgl($tgl_so1) . ' s.d ' . tgl($tgl_so2) . ' </b></b><br>';

          $html .= '<b class="span1"><b>SO, Finalize: ' . $stts_fnl . '</b></b><br>';

          $html .= '<b class="span1"><b>SO, Tgl Finalize : ' . tgl($tgl_fnl) . ' s.d ' . tgl($tgl_fnl2) . ' </b></b><br>';

          $html .= '<b class="span1"><b>SO, Lunas: ' . $stts_lns . '</b></b><br>';

          $html .= '<b class="span1"><b>SO, Tgl Lunas : ' . tgl($tgl_lunas) . ' s.d ' . tgl($tgl_lunas2) . ' </b></b><br>';

          $html .= '</td>

          <td colspan=2>';

          if ($ref == "DO" && $refso == "YA") {

            $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>

            <b class="span1"><b>DO, Tgl: ' . tgl($p2_dotgl1) . ' s.d ' . tgl($p2_dotgl2) . '</b></b><br>';

            $html .= '<b class="span1"><b>DO, Sudah BK: ' . $stts_bk . '</b></b><br>';

            if ($reftgl_bk == "YA") {
              $html .= '<b class="span1"><b>DO, Tgl BK: ' . tgl($tgl_bk1) . ' s.d ' . tgl($tgl_bk2) . '</b></b><br>';
            }

            $html .= '<b class="span1"><b>PO ref SO, Tgl: ' . tgl($tgl_ps) . ' s.d ' . tgl($tgl_ps2) . '</b></b><br>

            <b class="span1"><b>PO ref SO, Sudal BL : ' . $stts_bl . '</b></b><br>

            <b class="span1"><b>PO ref SO, Tgl BL: ' . tgl($tglbl1) . ' s.d ' . tgl($tglbl2) . '</b></b><br>';
          } else if ($ref == "SO" && $refso == "YA") {

            $html .= '<b class="span1"><b>[Berdasarkan Data ' . $ref . ']</b></b><br>';

            $html .= '<b class="span1"><b>Retur POS, Tgl: ' . tgl($tgl_retpos1) . ' s.d ' . tgl($tgl_retpos2) . '</b></b><br>

            <b class="span1"><b>Retur Tanparef, Tgl: ' . tgl($tgl_retrt) . ' s.d ' . tgl($tgl_retrt2) . '</b></b><br>

            </td>';
          }

          $html .= '<td colspan=3>

          <b class="span1"><b>Retur SO, Tgl: ' . tgl($p2_tgl_retso) . ' s.d ' . tgl($p2_tgl_retso2) . '</b></b><br>

          <b class="span1"><b>Retur SO, Sudah BM : ' . $stts_bm . '</b></b><br>

          <b class="span1"><b>Retur SO, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . '</b></b><br>

          <b class="span1"><b>Retur POS, Sudah BM : ' . $stts_bm . '</b></b><br>

          <b class="span1"><b>Retur POS, Tgl BM : ' . tgl($tglbm1) . ' s.d ' . tgl($tglbm2) . ' </b></b><br>

          <b class="span1"><b>Margin : ' . $margin . '</b></b>

          </td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td></td>';

          if ($ref == "DO" && cek_akses("fpdo") == 1) {

            $html .= '<td><b>Faktur Pjk</b></td>';
          }

          $html .= '<td><b></b></td>

          <td><b>Barcode</b></td>

          <td><b>Produk</b></td>

          <td><b>Qty</b></td>

          <td><b></b></td>';

          if ($hrg_cek == "ok") {

            $html .= '<td class="right"><b>Harga Satuan</b></td>

            <td class="right"><b>Penjualan</b></td>';

            if ($hpp_cek == "ok") {

              $html .= '<td class="right"><b>HPP</b></td>';
            }

            if ($margin_cek == "ok") {

              $html .= '<td class="right"><b>Margin</b></td>

              <td class="right"><b>%</b></td>';
            }
          }

          $html .= '</tr>

          </thead>

          <tbody>';



          $kondisi = "WHERE ";

          if ($merk != "all") {

            $kondisi .= "p.MrANo='" . $merk . "' AND ";
          }

          if ($supplier != "all") {

            $kondisi .= "p.SpANo='" . $supplier . "' AND ";
          }

          if ($sales != "all") {

            $kondisi .= "a.SOSales='" . $sales . "' AND ";
          }

          if ($tag != "all") {

            $kondisi .= "tg.tgano='" . $tag . "' AND ";
          }

          if ($produk != "all") {

            $kondisi .= "p.PdANo='" . $produk . "' AND ";
          }

          if ($PdPajak != "all") {

            $kondisi .= "p.PdPajak='" . $PdPajak . "' AND ";
          }

          if ($PdKonsy != "all") {

            $kondisi .= "p.PdKonsy='" . $PdKonsy . "' AND ";
          }

          if ($kat != "all") {

            $kondisi .= "jn.KtgANo='" . $kat . "' AND ";
          }

          if ($jns != "all") {

            $kondisi .= "jn.JnsAno='" . $jns . "' AND ";
          }

          if ($csano != "all") {

            $kondisi .= "a.CsANo='" . $csano . "' AND ";
          }

          if ($nilai_hpp != "ALL") {

            $kondisi .= "DSOHPP$nilai_hpp AND ";
          }

          $kondisi .= " TRUE";



    // do bk

          $bk = "";

          if ($stts_bk == "Ya") {

            $bk = "and td.DOTglBK<>''";
          } else if ($stts_bk == "Tidak") {

            $bk = "and td.DOTglBK=''";
          }

    // bm retur

          $bm = "";

          if ($stts_bm == "Ya") {

            $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
          } else if ($stts_bm == "Tidak") {

            $bm = "and r.RJTglBM=''";
          }

    // po so

          $bl = "";

          if ($stts_bl == "Ya") {

            $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
          } else if ($stts_bl == "Tidak") {

            $bl = "AND d.DSOstBL='N'";
          }

          $final = "";

          if ($stts_fnl == "Ya") {

            $final = "and t.SOTglFnlz <> '' ";
          } else if ($stts_fnl == "Tidak") {

            $final = "and t.SOTglFnlz = '' ";
          }

          if ($stts_fnl == "Ya" && $ref_final == "YA") {

            $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
          } else {

            $tglfinal = "";
          }

    // lunas

          if ($stts_lns == "Ya") {

            $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
          } else if ($stts_lns == "Tidak") {

            $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
          } else {

            $lunas = "";
          }

          $tgllunas = "";

          if ($stts_lns == "Ya" && $ref_lunas == "YA") {

            $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
          }

          $tglso = "";

          $tgldo = "";

          $tglbk = "";

          if ($ref_tgl_so == "YA") {

            $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
          }

          if ($ref_tgl_do == "YA") {

            $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
          }

          if ($reftgl_bk == "YA" && $stts_bk == "Ya") {

            $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
          }

    // hpp

          if ($hpp == "HPP Saat Penjualan") {

            $qhpp = "";

            $kol_hpp = "d.DSOHPP DSOHPP,";

            $kol_hppr = "j.DRJHPP DSOHPP,";
          } else if ($hpp == "HPP Saat Ini") {

            $qhpp = "";

            $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

            $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
          } else if ($hpp == "HPP Pembukuan") {

            $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";

            $kol_hpp = "hp.HPPAve DSOHPP,";

            $kol_hppr = "hp.HPPAve DSOHPP,";
          } else {

            $qhpp = "";

            $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

            $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
          }

          if ($margin != "all") {

            $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
          } else {

            $having_margin = "";
          }

          $jnsso = "";

          $jnsdo = "";

          $jnsrj = "";

          $jnspos = "";

          $jnspo = "";

          $jnsrjtr = "";

          $tgl_poso = "";

          $tglpos = "";

          if ($refso == "YA") {

            if ($ref == "DO") {

              $jnsso = "";

              $jnsdo = "DO";
            } else {

              $jnsdo = "";

              $jnsso = "SO";
            }
          }

          if ($refpos == "YA") {

            $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";

            $jnspos = "POS";
          }

          if ($cek_ret_so == "YA") {

            $jnsrj = "RJ";
          }

          if ($refrjtr == "YA") {

            $jnsrjtr = "RJTR";
          }

          if ($refposo == "YA" && $refso == "YA") {

            $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";

            $jnspo = "PO";
          }



          $q = "SELECT a.*, p.*, hr.*, s.*, jn.*, k.*, m.*, tg.TgANo FROM (

            SELECT $kol_hpp t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,t.SOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur

            FROM trdo td 

            LEFT join detdo dd ON td.DOANo=dd.DOANo

            LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

            LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

            LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

            where td.DOTgl<>''

            $tglso

            $tgldo

            $tglbk

            $bk

            $final

            $lunas

            $tgllunas

            AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

              UNION ALL

              SELECT $kol_hpp t.SOCsNm,'SO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

              FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

              LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

              WHERE t.SOPOS='N' 

              $tglso

              $final

              $lunas

              $tgllunas

              AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

              UNION ALL

              SELECT $kol_hpp t.SOCsNm,'POS',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

              FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

              LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

              WHERE t.SOPOS='Y' 

              $tglpos

              UNION ALL

              SELECT $kol_hppr t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,t.SOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

              FROM trretj r 

              LEFT JOIN detretj j ON r.RJANo=j.RJANo

              LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

              WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

              and t.SOPOS='N'

              AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

              $bm

              UNION ALL

              SELECT $kol_hppr r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur

              FROM trrjtr r 

              LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

              LEFT JOIN msprod p ON p.PdANo=j.PdANo

              $qhpp

              LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

              left join mssupp s on s.SpANo=p.SpANo

              left join msjnsprod jn on jn.JnsAno=p.JnsAno

              left join msktgprod k on k.KtgANo=jn.KtgANo

              LEFT JOIN msmerk m ON m.MrANo=p.MrANo

              WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

              $bm

              UNION ALL

              SELECT $kol_hpp t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

              FROM trporefso a

              LEFT JOIN detporefso b ON a.PSANo=b.PSANo

              LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

              LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

              LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

              WHERE a.POTgl<>''

              $tgl_poso

              $bl

              AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

              ) a

              LEFT JOIN msprod p ON p.PdANo=a.PdANo

              LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

              left join mssupp s on s.SpANo=p.SpANo

              left join msjnsprod jn on jn.JnsAno=p.JnsAno

              left join msktgprod k on k.KtgANo=jn.KtgANo

              LEFT JOIN msmerk m ON m.MrANo=p.MrANo

              left join trsotagpromo tg on tg.SOANo=a.SOANo

              $kondisi

              AND (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "' OR a.jns='" . $jnsrj . "' OR a.jns='" . $jnspos . "' OR a.jns='" . $jnspo . "' OR a.jns='" . $jnsrjtr . "')

              $having_margin

              ORDER BY m.MrANo ASC,$order asc, a.SOANo asc";



              $data = $this->db->query($q)->result();

              $id = '';
              $qty = 0;
              $hpp = 0;
              $pen = 0;
              $qtytot = 0;
              $total = 0;
              $hpptot = 0;
              $mrgntot = 0;
              $mrgn = 0;
              $mrgnp = 0;

              for ($i = 0; $i < count($data); $i++) {

                $row = $data[$i];

                if ($id != $row->MrANo) {

                  $html .= '

                  <tr class="garis-atas">

                  <td colspan=10><b>Merk : ' . $row->MrNm . '</b></td>

                  </tr>';

                  $id = $row->MrANo;
                }



                $tot = $row->DSOQty * $row->DSOHrgSatNet;

                $hppp = $row->DSOQty * $row->DSOHPP;

                $mrgnnp = ROUND(($tot - $hppp) / $tot * 100);

                $mrgnn = ($tot - $hppp);

                $html .= '

                <tr>

                <td></td>';

                if ($ref == "DO" && cek_akses("fpdo") == 1) {

                  $html .= '<td nowrap>' . $row->NoFaktur . '</td>';
                }

                $html .= '<td></td>

                <td nowrap>' . $row->PdANo . '</td>

                <td nowrap>' . substr($row->PdNm, 0, 35) . '</td>

                <td nowrap>' . $row->DSOQty . '</td>

                <td nowrap>' . $row->PdSat . '</td>';

                if ($hrg_cek == "ok") {

                  $html .= '<td nowrap class="right">' . rp($row->DSOHrgSatNet) . '</td>

                  <td nowrap class="right">' . rp($tot) . '</td>';

                  if ($hpp_cek == "ok") {
                    $html .= '<td nowrap class="right">' . rp($hppp) . '</td>';
                  }

                  if ($margin_cek == "ok") {
                    $html .= '<td nowrap class="right">' . rp($tot - $hppp) . '</td>

                    <td nowrap class="right">' . $mrgnnp . '%</td>';
                  }
                }

                $html .= '</tr>';



                $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

                $qty += $row->DSOQty;

                $pen += $tot;

                $hpp += $hppp;

                $mrgn += $mrgnn;

                $mrgnp += $mrgnnp;

                if ($row->MrANo != $next_id) {

                  $total += $pen;

                  $qtytot += $qty;

                  $hpptot += $hpp;

                  $mrgntot += $mrgn;

                  $html .= '

                  <tr>';

                  $html .= '<td colspan=2><b>Total QTY : ' . $qty . '</b></td>';

                  if ($hrg_cek == "ok") {
                    $html .= '<td colspan=3><b>PENJUALAN  : ' . rp($pen) . '</b></td>';
                  }

                  if ($hpp_cek == "ok") {
                    $html .= '<td colspan=2 class="text-left"><b>HPP  : ' . rp($hpp) . '</b></td>';
                  }

                  if ($margin_cek == "ok") {
                    $html .= '<td colspan=3><b>Margin : ' . round(($mrgn / $pen) * 100) . '% = ' . rp($mrgn) . '</b></td>';
                  }

                  $html .= '</tr>';

                  $qty = 0;
                  $hpp = 0;
                  $pen = 0;
                  $mrgn = 0;
                  $mrgnp = 0;
                }
              }

              $html .= '

              <tr style="color:red">

              <td class="garis-atas"><b>QTY  : ' . $qtytot . '</b></td>';

              $totalif = rp($total);

              $html .= '<td colspan=3 class="garis-atas">';
              if ($hrg_cek == "ok") {
                $html .= '<b>PENJUALAN  : ' . $totalif . '</b></td>';
              }

              $html .= '<td colspan=3 class="garis-atas">';
              if ($margin_cek == "ok") {
                $html .= '<b>Margin : ' . round(($mrgntot / $total) * 100) . '% = ' . rp($mrgntot) . '</b>';
              }
              $html .= '</td>';

              if ($hpp_cek == "ok") {
                $html .= '<td colspan=3 class="garis-atas text-center"><b>HPP   ' . rp($hpptot) . '</b></td>';
              }



              $html .= '</tr>';

              $html .= '</tbody>

              </table>';





              $this->render($html);
            }

  // END PENJUALAN MERK rekap



            function rekap_penjualan_customer_merk($page = null)

            { {

              $html = "";

              $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



              $html .= '

              <div class="judulatas">

              <h3><b>LAPORAN PENJUALAN CUSTOMER - MERK(rekap)</b></h3>

              </div>

              <h3><b>Transaksi: POS, SO, Retur Tanpa Referensi</b></h3>

              <div class="kiri">

              <h6 class="span1">[HPP Saat Penjualan]</h6>

              <h6 class="span1">Jenis SO/Retur SO:K,D,C</h6>

              <h5 class="span2">POS, Tanggal : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>

              <h6 class="span1">[Berdasarkan Pengiriman]</h6>

              <h6 class="span1">DO, Sudah BK: YA</h6>

              <h6 class="span1">DO, Tgl BK: ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . '</h6>

              </div>

              <div class="tengah">

              <h6 class="span1">[HPP Saat Penjualan]</h6>

              <h6 class="span1">Jenis SO/Retur SO:K,D,C</h6>

              <h5 class="span2">POS, Tanggal : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>

              <h6 class="span1">[Berdasarkan Pengiriman]</h6>

              <h6 class="span1">DO, Sudah BK: YA</h6>

              <h6 class="span1">DO, Tgl BK: ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . '</h6>

              </div>

              <div class="right">



              <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

              <h4 class="red span1">' . getconfig("kota") . '</h4>

              </div>



              <table class="tabel" id="tabel_excel">

              <thead>

              <tr class="garis-atas garis-bawah">

              <td><b>Tanggal</b></td>

              <td><b>No transaksi</b></td>

              <td><b>Produk</b></td>

              <td><b>Qty</b></td>

              <td><b>Harga Satuan</b></td>

              <td><b>Penjualan</b></td>

              <td><b>HPP</b></td>

              </tr>

              </thead>

              <tbody>';

              $group = $this->db->query("SELECT so.CsANo,so.SOCsNm,so.SOTgl FROM trso so

                WHERE so.SOTgl BETWEEN '" . tgl_convert($this->input->get("tgl1")) . "' 

                AND '" . tgl_convert($this->input->get("tgl2")) . "'

                GROUP BY so.CsANo")->result();

              foreach ($group as $row) {

                $html .= '<tr>

                <td colspan=8><b>Customer : ' . $row->CsANo . ' ' . $row->SOCsNm . '</b></td>

                </tr>';

                $detail = $this->db->query("SELECT * FROM trso so LEFT JOIN detso ds ON so.SOANo=ds.SOANo 

                  LEFT JOIN msprod c ON c.PdANo=ds.PdANo 

                  WHERE so.SOTgl between '" . tgl_convert($this->input->get("tgl1")) . "' 

                  and '" . tgl_convert($this->input->get("tgl2")) . "' and so.CsANo='$row->CsANo'")->result();

                foreach ($detail as $data) {

                  $tot = $data->DSOQty * $data->DSOHrgSatNet;

                  $hpp = $data->DSOQty * $data->DSOHPP;

                  $html .= '

                  <tr>

                  <td>' . tgl($data->SOTgl) . '</td>

                  <td>' . $data->SOANo . '</td>

                  <td>' . $data->PdANo . ' ' . $data->PdNm . '</td>

                  <td>' . $data->DSOHrgSatNet . '</td>

                  <td>' . rp($data->DSOQty) . '</td>

                  <td>' . rp($tot) . '</td>

                  <td>' . rp($hpp) . '</td>

                  </tr>';
                }





                $html .= '<tr>

                <td>Total : </td>

                </tr>';
              }



              $html .= '<tr class="garis-atas">

              <td class="garis-atas" colspan=4><b>TOTAL</b></td>

              </tr>';

              $html .= '</tbody>

              </table>';
            }
          }



          function rekap_penjualan_sales_merk($page = null)

          { {

            $html = "";

            ini_set('memory_limit', '1024M');

            $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

            $tgl1 = tgl_convert($this->input->get("tgl1"));

            $tgl2 = tgl_convert($this->input->get("tgl2"));

            $pdano = $this->input->get("pdano");

            $produk = $this->input->get("produk");

            $html .= '

            <div class="judulatas">

            <h3><b>LAPORAN PENJUALAN SALES - MERK (REKAP)</b></h3>

            </div>

            <h3><b>Transaksi: POS, SO, Retur Tanpa Referensi</b></h3>

            <div class="kiri">

            <h6 class="span1">[HPP Saat Penjualan]</h6>

            <h6 class="span1">Jenis SO/Retur SO:K,D,C</h6>

            <h5 class="span2">POS, Tanggal : ' . $tgl1 . ' s.d ' . $tgl2 . ' </h5>

            <h6 class="span1">[Berdasarkan Pengiriman]</h6>

            <h6 class="span1">DO, Sudah BK: YA</h6>

            <h6 class="span1">DO, Tgl BK: ' . $tgl1 . ' s.d ' . $tgl2 . '</h6>

            </div>

            <div class="tengah">

            <h6 class="span1">[HPP Saat Penjualan]</h6>

            <h6 class="span1">Jenis SO/Retur SO:K,D,C</h6>

            <h5 class="span2">POS, Tanggal : ' . $tgl1 . ' s.d ' . $tgl2 . ' </h5>

            <h6 class="span1">[Berdasarkan Pengiriman]</h6>

            <h6 class="span1">DO, Sudah BK: YA</h6>

            <h6 class="span1">DO, Tgl BK: ' . $tgl1 . ' s.d ' . $tgl2 . '</h6>

            </div>

            <div class="right">



            <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

            <h4 class="red span1">' . getconfig("kota") . '</h4>

            </div>



            <table class="tabel" id="tabel_excel">

            <thead>

            <tr class="garis-atas garis-bawah">

            <td></td>

            <td></td>

            <td><b>Produk</b></td>

            <td><b>Qty</b></td>

            <td><b>Harga Satuan</b></td>

            <td><b>Penjualan</b></td>

            <td><b>HPP</b></td>



            </tr>

            </thead>

            <tbody>';

            $perpage = $this->input->get('perpage');

            $start = abs(($page * $perpage) - $perpage);

            $start = 0 ? "1" : $start;

            $q1 = "SELECT SaANo,SaNm,MrANo,MrNm,SOTgl,SOANo,PdANo,PdNm,DSOQty,DSOHrgSatNet,DSOHPP FROM 

            (SELECT s.SaANo,s.SaNm,m.MrANo,m.MrNm,t.SOTgl,t.SOANo,p.PdANo,p.PdNm,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

             left join mssales s on s.SaANo=t.SOSales

             LEFT JOIN msprod p ON p.PdANo=d.PdANo

             LEFT JOIN msmerk m ON m.MrANo=p.MrANo

             WHERE t.SOTgl between '" . $tgl1 . "' and '" . $tgl2 . "'

             UNION ALL

             SELECT s.SaANo,s.SaNm,m.MrANo,m.MrNm,r.RJTgl,r.RJANo,p.PdANo,p.PdNm,j.DRJQty,j.DRJHrgSatNet,j.DRJHPP FROM trretj r LEFT JOIN detretj j ON r.RJANo=j.RJANo

             LEFT JOIN trso d ON LEFT(r.RJANo,15)=d.SOANo

             left join mssales s on s.SaANo=d.SOSales

             LEFT JOIN msprod p ON p.PdANo=j.PdANo

             LEFT JOIN msmerk m ON m.MrANo=p.MrANo

             WHERE r.RJTgl between '" . $tgl1 . "' and '" . $tgl2 . "') a";



             $order = " ORDER BY SaANo asc,MrANo ASC limit $start,$perpage";

             $where = " WHERE pdano='" . $pdano . "'";



             if ($produk == 'all') {

              $q = $q1 . $order;
            } else {

              $q = $q1 . $where . $order;
            }



            $data = $this->db->query($q)->result();

            $id = '-';
            $qty = 0;
            $hpp = 0;
            $pen = 0;
            $sa = '-';

            for ($i = 0; $i < count($data); $i++) {

              $row = $data[$i];

              if ($sa != $row->SaANo) {

                $html .= '

                <tr class="bg-gray garis-atas">

                <td colspan=7><b>Sales : ' . $row->SaNm . '</b></td>

                </tr>';

                $sa = $row->SaANo;
              }



              if ($id != $row->MrANo) {

                $html .= '

                <tr class="garis-atas">

                <td colspan=7><b>Merk : ' . $row->MrNm . '</b></td>

                </tr>';

                $id = $row->MrANo;
              }



              $tot = $row->DSOQty * $row->DSOHrgSatNet;

              $hppp = $row->DSOQty * $row->DSOHPP;

              $html .= '

              <tr>

              <td></td>

              <td></td>

              <td>' . $row->PdANo . ' ' . $row->PdNm . '</td>

              <td>' . $row->DSOQty . '</td>

              <td>' . rp($row->DSOHrgSatNet) . '</td>

              <td>' . rp($tot) . '</td>

              <td>' . rp($hppp) . '</td>

              </tr>';



              $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

              $qty += $row->DSOQty;

              $pen += $tot;

              $hpp += $hppp;

              if ($row->MrANo != $next_id) {

                $html .= '

                <tr>

                <td colspan=2><b>Total ' . $row->MrNm . '</b></td>

                <td colspan=1 class="garis-atas"><b>QTY  : ' . $qty . '</b></td>

                <td colspan=2 class="garis-atas"><b>PENJUALAN  : ' . rp($pen) . '</b></td>

                <td colspan=2 class="garis-atas text-right"><b>HPP  : ' . rp($hpp) . '</b></td>

                </tr>';

                $qty = 0;
                $hpp = 0;
                $pen = 0;
              }
            }

            $html .= '</tbody>

            </table>';



            $this->render($html);
          }
        }



        function laba_rugi()

        { {

          $html = "";

          $bln = $this->input->get('bulan');

          $thn = $this->input->get('tahun');

          $usr = $this->input->get('namauser');

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $b = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

          $ib = array_search($bln, $b) + 1;

          $ib2 = $ib - 1;

          $thn2 = $thn;

          if ($ib2 <= 0) {

            $ib2 = 12;

            $thn2 = $thn - 1;
          }



          $html .= "<span class='span1 abs-right red'>" . getconfig("kota") . "</span>";

          $html .= "<center>

          <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>

          <h2 class='span1'><strong>LAPORAN LABA RUGI</strong></h2>

          <h3 class='span1'><strong>PERIODE: " . $bln . " " . $thn . "</strong></h3></center>

          <br>

          <table style='width:100%; font-size:14px;'>

          <tr>

          <th colspan='2'></th>

          <th style='font-size:14px;text-align:right'><strong>" . $bln . " " . $thn . " (Rp)</strong></th>

          <th style='font-size:14px;text-align:right'><strong>(%)</strong></th>

          <th style='font-size:14px;text-align:right'><strong>s.d. " . $b[$ib2 - 1] . " " . $thn2 . " (Rp)</strong></th>

          <th style='font-size:14px;text-align:right'><strong>(%)</strong></th>

          </tr>

          <tr><td colspan='6' style='border-top: 1px solid #000;'>&nbsp;</td></tr>

          ";

          $pj = $this->db->query("SELECT d.AcGKd, d.AcGDK, d.AcGNm,b.KdHeadLR, c.AcSKd, c.AcSNm,c.AcSDK, IFNULL(SUM(K),0)-IFNULL(SUM(D),0) total FROM 

            (select a.AcPKd, a.AcPNm, b.AcSNm, SUM(a.saldoD) D, SUM(a.saldoK) K

              from posaccper a

              LEFT JOIN posaccsub b ON LEFT(a.AcPKd,5)=b.AcSKd AND b.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "

              where a.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "

              GROUP BY a.AcPKd) a 

              RIGHT JOIN mssetlr b ON LEFT(a.AcPKd,5)=b.AcSKd 

              LEFT JOIN posaccsub c ON b.AcSKd=c.AcSKd AND c.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "

              LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(b.AcSKd,2) AND d.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "

              GROUP BY b.AcSKd

              ORDER BY b.KdHeadLR ASC, b.AcSKd ASC")->result();

            $total = 0;

            foreach ($pj as $row) {

              if ($row->KdHeadLR == '1') {

                $jml = $row->total;

                $total += $jml;
              }
            }



      //s.d 1 BULAN SEBELUMNYA

            $ib--;

            if ($ib <= 0) {

              $ib = 12;

              $thn--;
            }

            $pj2 = $this->db->query("

              SELECT d.AcGKd, d.AcGDK, d.AcGNm,b.KdHeadLR, c.AcSKd, c.AcSNm,c.AcSDK, IFNULL(SUM(K),0)-IFNULL(SUM(D),0) total FROM 

              (select a.AcPKd, a.AcPNm, b.AcSNm, SUM(a.saldoD) D, SUM(a.saldoK) K

                from posaccper a

                LEFT JOIN posaccsub b ON LEFT(a.AcPKd,5)=b.AcSKd AND b.periode='" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "'

                where a.periode<=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . " AND LEFT(a.periode,4)=" . $thn . "

                GROUP BY a.AcPKd) a 

                RIGHT JOIN mssetlr b ON LEFT(a.AcPKd,5)=b.AcSKd 

                LEFT JOIN posaccsub c ON b.AcSKd=c.AcSKd AND c.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "

                LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(b.AcSKd,2) AND d.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "

                GROUP BY b.AcSKd

                ORDER BY b.KdHeadLR ASC, b.AcSKd ASC")->result();

              $total2 = 0;

              foreach ($pj2 as $row) {

                if ($row->KdHeadLR == '1') {

                  $jml = $row->total;

                  $total2 += $jml;
                }
              }



              $tot1 = array(0, 0, 0, 0, 0);
              $tot2 = array(0, 0, 0, 0, 0);

              $lk1 = 0;
              $lk2 = 0;
              $tmp = '';

              for ($i = 0; $i < count($pj); $i++) {

        //Bulan terpilih

                $row = $pj[$i];

                $jml = $row->total;

                $persen = ($jml / $total) * 100;

        //Bulan sebelumnya

                $row2 = $pj2[$i];

                $jml2 = $row2->total;

                $persen2 = ($jml2 / $total2) * 100;

                if ($tmp != $row->KdHeadLR) {

                  $html .= "<tr>

                  <th style='font-size:16px;text-align:left' colspan='6'><u>" . $pj[$i]->AcGNm . "</u></th>

                  </tr>";

                  $tmp = $row->KdHeadLR;
                }



                $dk = $pj[$i]->AcSDK == 'D' ? 'K' : 'D';

                $html .= "<tr>

                <td width='10'></td>

                <td style='font-size:14px;'>" . $row->AcSNm . "</td>

                <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $jml) . "</td>

                <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $persen) . "</td>

                <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $jml2) . "</td>

                <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $persen2) . "</td>

                </tr>";

                $tmp = $row->KdHeadLR;

                $tmp2 = isset($pj[$i + 1]->KdHeadLR) ? $pj[$i + 1]->KdHeadLR : '';

        //hitung total per sub

                $tot1[$tmp] += $jml;

                $tot2[$tmp] += $jml2;

                if ($tmp != $tmp2) {

                  $sub = "Penjualan Net";

                  $sub2 = "";

                  $title = "HARGA POKOK PENJUALAN :";

                  if ($tmp2 == 3) {

                    $sub = "Total HPP";

                    $sub2 = "LABA KOTOR";

                    $title = "BEBAN USAHA :";
                  } elseif ($tmp2 == 4) {

                    $sub = "Total Beban Usaha";

                    $sub2 = "LABA SETELAH BEBAN USAHA";

                    $title = "PENDAPATAN (BEBAN) LAIN-LAIN :";
                  } elseif ($tmp2 == '') {

                    $sub = "Total Pendapatan (Beban) Lain-lain";

                    $sub2 = "LABA BERSIH";

                    $title = "";
                  }

                  $persen1 = $tot1[$tmp] / $total * 100;

                  $persen2 = $tot2[$tmp] / $total2 * 100;

                  $dk = $pj[$i]->AcGDK == 'D' ? 'K' : 'D';

                  $html .= "<tr>

                  <th style='text-align:left;font-size:14px;' colspan='2'>" . $sub . "</th>

                  <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $tot1[$tmp]) . "</th>

                  <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $persen1) . "</th>

                  <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $tot2[$tmp]) . "</th>

                  <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $persen2) . "</th>

                  </tr>";

                  $lk1 += $tot1[$tmp];

                  $lk2 += $tot2[$tmp];

                  $persen1 = $lk1 / $total * 100;

                  $persen2 = $lk2 / $total2 * 100;

                  if ($sub2 != '') {

                    $html .= "<tr>

                    <th style='text-align:left;font-size:14px;' colspan='2'>" . $sub2 . "</th>

                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $lk1) . "</th>

                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $persen1) . "</th>

                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $lk2) . "</th>

                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $persen2) . "</th>

                    </tr>";
                  }

                  $html .= "<tr><td colspan='6'>&nbsp;</td></tr>";
                }
              }

              $html .= "</table>";



              $this->render($html);
            }
          }
          function laba_rugi2()
          { {
            $html = "";
            $bln = $this->input->get('bln');
            $thn = $this->input->get('thn');
            $usr = $this->input->get('namauser');
            $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
            $b = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
            $ib = array_search($bln, $b) + 1;
            $ib2 = $ib - 1;
            $thn2 = $thn;

            if ($ib2 <= 0) {
              $ib2 = 12;
              $thn2 = $thn - 1;
            }

            $html .= "<span class='span1 abs-right red'>" . getconfig("kota") . "</span>";
            $html .=
            "<center>
            <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>
            <h2 class='span1'><strong>LAPORAN LABA RUGI</strong></h2>
            <h3 class='span1'><strong>PERIODE: " . $bln . " " . $thn . "</strong></h3>
            </center>
            <br>
            <table style='width:100%; font-size:14px;'>
            <tr>
            <th colspan='2'></th>
            <th style='font-size:14px;text-align:right'><strong>" . $bln . " " . $thn . " (Rp)</strong></th>
            <th style='font-size:14px;text-align:right'><strong>(%)</strong></th>
            <th style='font-size:14px;text-align:right'><strong>s.d. " . $b[$ib2 - 1] . " " . $thn2 . " (Rp)</strong></th>
            <th style='font-size:14px;text-align:right'><strong>(%)</strong></th>
            </tr>
            <tr>
            <td colspan='6' style='border-top: 1px solid #000;'>&nbsp;</td>
            </tr>
            ";

            $pj = $this->db->query("SELECT d.AcGKd, d.AcGDK, d.AcGNm,b.KdHeadLR, c.AcSKd, c.AcSNm,c.AcSDK, IFNULL(SUM(K),0)-IFNULL(SUM(D),0) total FROM 
              (select a.AcPKd, a.AcPNm, b.AcSNm, SUM(a.saldoD) D, SUM(a.saldoK) K
                from posaccper a
                LEFT JOIN posaccsub b ON LEFT(a.AcPKd,5)=b.AcSKd AND b.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "
                where a.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "
                GROUP BY a.AcPKd) a 
                RIGHT JOIN mssetlr b ON LEFT(a.AcPKd,5)=b.AcSKd 
                LEFT JOIN posaccsub c ON b.AcSKd=c.AcSKd AND c.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "
                LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(b.AcSKd,2) AND d.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "
                GROUP BY b.AcSKd
                ORDER BY b.KdHeadLR ASC, b.AcSKd ASC")->result();

              $total = 0;
              foreach ($pj as $row) {
                if ($row->KdHeadLR == '1') {
                  $jml = $row->total;
                  $total += $jml;
                }
              }

      //s.d 1 BULAN SEBELUMNYA
              $ib--;
              if ($ib <= 0) {
                $ib = 12;
                $thn--;
              }

              $pj2 = $this->db->query("
                SELECT d.AcGKd, d.AcGDK, d.AcGNm,b.KdHeadLR, c.AcSKd, c.AcSNm,c.AcSDK, IFNULL(SUM(K),0)-IFNULL(SUM(D),0) total FROM 
                (select a.AcPKd, a.AcPNm, b.AcSNm, SUM(a.saldoD) D, SUM(a.saldoK) K
                  from posaccper a
                  LEFT JOIN posaccsub b ON LEFT(a.AcPKd,5)=b.AcSKd AND b.periode='" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "'
                  where a.periode<=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . " AND LEFT(a.periode,4)=" . $thn . "
                  GROUP BY a.AcPKd) a 
                  RIGHT JOIN mssetlr b ON LEFT(a.AcPKd,5)=b.AcSKd 
                  LEFT JOIN posaccsub c ON b.AcSKd=c.AcSKd AND c.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "
                  LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(b.AcSKd,2) AND d.periode=" . $thn . str_pad($ib, 2, '0', STR_PAD_LEFT) . "
                  GROUP BY b.AcSKd
                  ORDER BY b.KdHeadLR ASC, b.AcSKd ASC")->result();

                $total2 = 0;
                foreach ($pj2 as $row) {
                  if ($row->KdHeadLR == '1') {
                    $jml = $row->total;
                    $total2 += $jml;
                  }
                }

                $tot1 = array(0, 0, 0, 0, 0);
                $tot2 = array(0, 0, 0, 0, 0);

                $lk1 = 0;
                $lk2 = 0;
                $tmp = '';

                for ($i = 0; $i < count($pj); $i++) {
        //Bulan terpilih
                  $row = $pj[$i];
                  $jml = $row->total;
                  $persen = ($jml / $total) * 100;

        //Bulan sebelumnya
                  $row2 = $pj2[$i];
                  $jml2 = $row2->total;
                  $persen2 = ($jml2 / $total2) * 100;

                  if ($tmp != $row->KdHeadLR) {
                    $html .=
                    "<tr>
                    <th style='font-size:16px;text-align:left' colspan='6'><u>" . $pj[$i]->AcGNm . "</u></th>
                    </tr>";
                    $tmp = $row->KdHeadLR;
                  }

                  $dk = $pj[$i]->AcSDK == 'D' ? 'K' : 'D';
                  $html .=
                  "<tr>
                  <td width='10'></td>
                  <td style='font-size:14px;'>" . $row->AcSNm . "</td>
                  <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $jml) . "</td>
                  <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $persen) . "</td>
                  <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $jml2) . "</td>
                  <td style='text-align:right; font-size:14px;'>" . kurung_rp($dk, $persen2) . "</td>
                  </tr>";

                  $tmp = $row->KdHeadLR;
                  $tmp2 = isset($pj[$i + 1]->KdHeadLR) ? $pj[$i + 1]->KdHeadLR : '';

        //hitung total per sub
                  $tot1[$tmp] += $jml;
                  $tot2[$tmp] += $jml2;
                  if ($tmp != $tmp2) {
                    $sub = "Penjualan Net";
                    $sub2 = "";
                    $title = "HARGA POKOK PENJUALAN :";
                    if ($tmp2 == 3) {
                      $sub = "Total HPP";
                      $sub2 = "LABA KOTOR";
                      $title = "BEBAN USAHA :";
                    } elseif ($tmp2 == 4) {
                      $sub = "Total Beban Usaha";
                      $sub2 = "LABA SETELAH BEBAN USAHA";
                      $title = "PENDAPATAN (BEBAN) LAIN-LAIN :";
                    } elseif ($tmp2 == '') {
                      $sub = "Total Pendapatan (Beban) Lain-lain";
                      $sub2 = "LABA BERSIH";
                      $title = "";
                    }

                    $persen1 = $tot1[$tmp] / $total * 100;
                    $persen2 = $tot2[$tmp] / $total2 * 100;
                    $dk = $pj[$i]->AcGDK == 'D' ? 'K' : 'D';
                    $html .=
                    "<tr>
                    <th style='text-align:left;font-size:14px;' colspan='2'>" . $sub . "</th>
                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $tot1[$tmp]) . "</th>
                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $persen1) . "</th>
                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $tot2[$tmp]) . "</th>
                    <th style='text-align:right; font-size:14px; border-top: 1px solid #000;'>" . kurung_rp($dk, $persen2) . "</th>
                    </tr>";

                    $lk1 += $tot1[$tmp];
                    $lk2 += $tot2[$tmp];
                    $persen1 = $lk1 / $total * 100;
                    $persen2 = $lk2 / $total2 * 100;
                    if ($sub2 != '') {
                      $html .=
                      "<tr>
                      <th style='text-align:left;font-size:14px;' colspan='2'>" . $sub2 . "</th>
                      <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $lk1) . "</th>
                      <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $persen1) . "</th>
                      <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $lk2) . "</th>
                      <th style='text-align:right; font-size:14px; border-top: 1px solid #000;border-bottom: 1px solid #000;'>" . kurung_rp('D', $persen2) . "</th>
                      </tr>";
                    }

                    $html .= "<tr><td colspan='6'>&nbsp;</td></tr>";
                  }
                }

                $html .= "</table>";

                $this->render($html);
              }
            }



            function neraca()

            { {

              $html = "";

              $bln = $this->input->get('bulan');

              $thn = $this->input->get('tahun');

              $usr = $this->input->get('namauser');

              $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

              $b = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

              $ib = array_search($bln, $b) + 1;



              $html .= "<span class='span1 abs-right red'>" . getconfig("kota") . "</span>";

              $html .= "<center>

              <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>

              <h2 class='span1'><strong>LAPORAN NERACA</strong></h2>

              <h3 class='span1'><strong>PERIODE: " . strtoupper($bln) . " " . $thn . "</strong></h3></center>

              <div class='garis-bawah'></div>";

      //ACTIVA

              $html .= "<div style='float:left; width:49%;padding-right:1%;padding-bottom:30px;'>

              <table style='font-size:14px;width:100%;'>

              <tr>

              <td style='font-size:18px;' colspan='3'><strong><u>ASET</u></strong></td>

              <td style='font-size:14px;text-align:right'></td>

              </tr>";

              $ak = $this->Laporan_card_model->get_neraca("D", $thn . str_pad($ib, 2, '0', STR_PAD_LEFT));

              $kd = "";
              $tot = 0;
              $tot_ak = 0;
              $row_ak = 0;

              for ($i = 0; $i < count($ak); $i++) {

                if ($kd != $ak[$i]->AcGKd) {

                  $html .= "

                  <tr>

                  <td style='font-size:14px; width:2px'></td>

                  <td style='font-size:14px;' colspan='3'><strong>" . $ak[$i]->AcGNm . "</strong></td>

                  </tr>";

                  $kd = $ak[$i]->AcGKd;

                  $row_ak++;
                }



                if (!($ak[$i]->AcSLock == "Y" && kurung_rp($ak[$i]->AcGDK, $ak[$i]->total) == "0")) {

                  $html .= "

                  <tr>

                  <td style='width:2px'></td>

                  <td style='width:2px'></td>

                  <td style='font-size:14px;'>" . $ak[$i]->AcSNm . "</td>

                  <td style='font-size:14px;text-align:right;'>" . kurung_rp($ak[$i]->AcGDK, $ak[$i]->total) . "</td>

                  </tr>";

                  $row_ak++;
                }



                $tot += $ak[$i]->total;

                $tot_ak += $ak[$i]->total;

                $tmp2 = isset($ak[$i + 1]->AcGKd) ? $ak[$i + 1]->AcGKd : '';

                if ($kd != $tmp2) {

                  $html .= "

                  <tr>

                  <td style='font-size:14px; width:2px'></td>

                  <td style='font-size:14px;' colspan='2'><strong>JUMLAH " . $ak[$i]->AcGNm . "</strong></td>

                  <td style='font-size:14px;text-align:right;border-top:1px solid #000;border-bottom:1px solid #000;'><strong>" . kurung_rp($ak[$i]->AcGDK, $tot) . "</strong></td>

                  </tr>

                  <tr><td colspan=4></td></tr>";

                  $tot = 0;

                  $row_ak++;
                }
              }

              $html .= "

              <tr><td colspan=4><br></td></tr>

              <tr>

              <td style='font-size:14px;' colspan='3'><strong>TOTAL ASET</strong></td>

              <td style='border-bottom:1px solid #000;font-size:14px;text-align:right;border-top:1px solid #000;'><strong>" . kurung_rp('D', $tot_ak) . "</strong></td>

              </tr>

              <tr>

              <td colspan='3'></td>

              <td style='border-top:1px solid #000;'>&nbsp;</td>

              </tr>

              </table>

              </div>";



      //PASIVA

              $html .= "<div style='float:left; width:49%;padding-left:1%;padding-bottom:30px;'>

              <table style='font-size:14px;width:100%;'>

              <tr>

              <td style='font-size:18px;' colspan='3'><strong><u>KEWAJIBAN DAN EKUITAS</u></strong></td>

              <td style='font-size:14px;text-align:right;'></td>

              </tr>

              <tr>

              <td style='font-size:14px; width:2px'></td>

              <td style='font-size:14px;' colspan='3'><strong>KEWAJIBAN</strong></td>

              </tr>";

              $pas = $this->Laporan_card_model->get_neraca("K", $thn . str_pad($ib, 2, '0', STR_PAD_LEFT));

              $kd = "";
              $tot = 0;
              $tot_pas = 0;
              $row_pas = 0;

              for ($i = 0; $i < count($pas); $i++) {

                if ($kd != $pas[$i]->AcGKd) {

                  $html .= "

                  <tr>

                  <td style='font-size:14px; width:2px'></td>

                  <td style='font-size:14px;' colspan='3'><strong>" . $pas[$i]->AcGNm . "</strong></td>

                  </tr>";

                  $kd = $pas[$i]->AcGKd;

                  $row_pas++;
                }

                $html .= "

                <tr>

                <td style='width:2px'></td>

                <td style='width:2px'></td>

                <td style='font-size:14px;'>" . $pas[$i]->AcSNm . "</td>

                <td style='font-size:14px;text-align:right;'>" . kurung_rp($pas[$i]->AcGDK, $pas[$i]->total) . "</td>

                </tr>";

                $row_pas++;

                $tot += $pas[$i]->total;

                $tot_pas += $pas[$i]->total;

                $tmp2 = isset($pas[$i + 1]->AcGKd) ? $pas[$i + 1]->AcGKd : '';

                if ($kd != $tmp2) {

                  $html .= "

                  <tr>

                  <td style='font-size:14px; width:2px'></td>

                  <td style='font-size:14px;' colspan='2'><strong>JUMLAH " . $pas[$i]->AcGNm . "</strong></td>

                  <td style='font-size:14px;text-align:right;border-top:1px solid #000;border-bottom:1px solid #000;'><strong>" . kurung_rp($pas[$i]->AcGDK, $tot) . "</strong></td>

                  </tr>

                  <tr><td colspan=4></td></tr>";

                  $tot = 0;

                  $row_pas++;
                }
              }



              for ($i = 0; $i < abs($row_ak - $row_pas) - 1; $i++) {

                $html .= "<tr><td style='font-size:14px;' colspan=4>&nbsp;</td></tr>";
              }



              $html .= "

              <tr><td colspan=4><br></td></tr>

              <td style='font-size:14px;' colspan='3'><strong>TOTAL KEWAJIBAN DAN EKUITAS</strong></td>

              <td style='border-bottom:1px solid #000; font-size:14px;text-align:right;border-top:1px solid #000;'><strong>" . kurung_rp('K', $tot_pas) . "</strong></td>

              </tr>

              <tr>

              <td colspan='3'></td>

              <td style='border-top:1px solid #000;'>&nbsp;</td>

              </tr>

              </table>

              </div>";





              $this->render($html);
            }
          }

          function neraca2()
          { {
            $html = "";
            $bln = $this->input->get('bln');
            $thn = $this->input->get('thn');
            $usr = $this->input->get('namauser');
            $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
            $b = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
            $ib = array_search($bln, $b) + 1;
            $tgl1 = $this->input->get('tgl1');
            $tgl2 = $this->input->get('tgl2');

            $html .=
            "<span class='span1 abs-right red'>" . getconfig("kota") . "</span>";

            $html .=
            "<center>
            <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>
            <h2 class='span1'><strong>LAPORAN NERACA</strong></h2>
            <h3 class='span1'><strong>PERIODE: " . strtoupper($bln) . " " . $thn . "</strong></h3>
            </center>
            <div class='garis-bawah'></div>";

      //ACTIVA
            $html .=
            "<div style='float:left; width:49%;padding-right:1%;padding-bottom:30px;'>
            <table style='font-size:14px;width:100%;'>
            <tr>
            <td style='font-size:18px;' colspan='3'><strong><u>ASET</u></strong></td>
            <td style='font-size:14px;text-align:right'></td>
            </tr>";

            $ak = $this->Laporan_card_model->get_neraca("D", $thn . str_pad($ib, 2, '0', STR_PAD_LEFT));
            $kd = "";
            $tot = 0;
            $tot_ak = 0;
            $row_ak = 0;

            for ($i = 0; $i < count($ak); $i++) {
              if ($kd != $ak[$i]->AcGKd) {
                $html .= "
                <tr>
                <td style='font-size:14px; width:2px'></td>
                <td style='font-size:14px;' colspan='3'><strong>" . $ak[$i]->AcGNm . "</strong></td>
                </tr>";
                $kd = $ak[$i]->AcGKd;
                $row_ak++;
              }

              if (!($ak[$i]->AcSLock == "Y" && kurung_rp($ak[$i]->AcGDK, $ak[$i]->total) == "0")) {
                $html .= "
                <tr>
                <td style='width:2px'></td>
                <td style='width:2px'></td>
                <td style='font-size:14px;'>" . $ak[$i]->AcSNm . "</td>
                <td style='font-size:14px;text-align:right;'>" . kurung_rp($ak[$i]->AcGDK, $ak[$i]->total) . "</td>
                </tr>";
                $row_ak++;
              }

              $tot += $ak[$i]->total;
              $tot_ak += $ak[$i]->total;
              $tmp2 = isset($ak[$i + 1]->AcGKd) ? $ak[$i + 1]->AcGKd : '';

              if ($kd != $tmp2) {
                $html .= "
                <tr>
                <td style='font-size:14px; width:2px'></td>
                <td style='font-size:14px;' colspan='2'><strong>JUMLAH " . $ak[$i]->AcGNm . "</strong></td>
                <td style='font-size:14px;text-align:right;border-top:1px solid #000;border-bottom:1px solid #000;'><strong>" . kurung_rp($ak[$i]->AcGDK, $tot) . "</strong></td>
                </tr>
                <tr><td colspan=4></td></tr>";
                $tot = 0;
                $row_ak++;
              }
            }

            $html .= "
            <tr><td colspan=4><br></td></tr>
            <tr>
            <td style='font-size:14px;' colspan='3'><strong>TOTAL ASET</strong></td>
            <td style='border-bottom:1px solid #000;font-size:14px;text-align:right;border-top:1px solid #000;'><strong>" . kurung_rp('D', $tot_ak) . "</strong></td>
            </tr>
            <tr>
            <td colspan='3'></td>
            <td style='border-top:1px solid #000;'>&nbsp;</td>
            </tr>
            </table>
            </div>";

      //PASIVA
            $html .=
            "<div style='float:left; width:49%;padding-left:1%;padding-bottom:30px;'>
            <table style='font-size:14px;width:100%;'>
            <tr>
            <td style='font-size:18px;' colspan='3'><strong><u>KEWAJIBAN DAN EKUITAS</u></strong></td>
            <td style='font-size:14px;text-align:right;'></td>
            </tr>
            <tr>
            <td style='font-size:14px; width:2px'></td>
            <td style='font-size:14px;' colspan='3'><strong>KEWAJIBAN</strong></td>
            </tr>";

            $pas = $this->Laporan_card_model->get_neraca("K", $thn . str_pad($ib, 2, '0', STR_PAD_LEFT));
            $kd = "";
            $tot = 0;
            $tot_pas = 0;
            $row_pas = 0;

            for ($i = 0; $i < count($pas); $i++) {
              if ($kd != $pas[$i]->AcGKd) {
                $html .= "
                <tr>
                <td style='font-size:14px; width:2px'></td>
                <td style='font-size:14px;' colspan='3'><strong>" . $pas[$i]->AcGNm . "</strong></td>
                </tr>";
                $kd = $pas[$i]->AcGKd;
                $row_pas++;
              }

              $html .= "
              <tr>
              <td style='width:2px'></td>
              <td style='width:2px'></td>
              <td style='font-size:14px;'>" . $pas[$i]->AcSNm . "</td>
              <td style='font-size:14px;text-align:right;'>" . kurung_rp($pas[$i]->AcGDK, $pas[$i]->total) . "</td>
              </tr>";
              $row_pas++;
              $tot += $pas[$i]->total;
              $tot_pas += $pas[$i]->total;
              $tmp2 = isset($pas[$i + 1]->AcGKd) ? $pas[$i + 1]->AcGKd : '';

              if ($kd != $tmp2) {
                $html .= "
                <tr>
                <td style='font-size:14px; width:2px'></td>
                <td style='font-size:14px;' colspan='2'><strong>JUMLAH " . $pas[$i]->AcGNm . "</strong></td>
                <td style='font-size:14px;text-align:right;border-top:1px solid #000;border-bottom:1px solid #000;'><strong>" . kurung_rp($pas[$i]->AcGDK, $tot) . "</strong></td>
                </tr>
                <tr>
                <td colspan=4></td>
                </tr>";
                $tot = 0;
                $row_pas++;
              }
            }

            for ($i = 0; $i < abs($row_ak - $row_pas) - 1; $i++) {
              $html .=
              "<tr>
              <td style='font-size:14px;' colspan=4>&nbsp;</td>
              </tr>";
            }

            $html .=
            "<tr><td colspan=4><br></td></tr>
            <td style='font-size:14px;' colspan='3'><strong>TOTAL KEWAJIBAN DAN EKUITAS</strong></td>
            <td style='border-bottom:1px solid #000; font-size:14px;text-align:right;border-top:1px solid #000;'><strong>" . kurung_rp('K', $tot_pas) . "</strong></td>
            </tr>
            <tr>
            <td colspan='3'></td>
            <td style='border-top:1px solid #000;'>&nbsp;</td>
            </tr>
            </table>
            </div>";

            $this->render($html);
          }
        }



        public function booking()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $produk = $this->input->get("ckproduk");

          $PdANo = $this->input->get("pdano");

          $merk = $this->input->get("ckmerk");

          $MrANo = $this->input->get("mrano");

          $st_sttsprod = $this->input->get("st_sttsprod");

          $pdorder  = $this->input->get("pdorder");

          $html = "";

          $html .= '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h4><b>LAPORAN BOOKING STOK</b></h4>

          <b class="span2">Merk : ' . $merk . '</b><br>

          <b class="span2">Produk : ' . $produk . '</b><br>

          </td>

          <td colspan=5 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>';

          $html .= '<tr>

          <td colspan=2>';

          $html .= '</td>

          <td colspan=2>';

          $html .= '<td colspan=3>

          </td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td><b>Kode Produk</b></td>

          <td><b>Nama Produk</b></td>

          <td><b>Harga PL</b></td>

          <td><b>Harga HJK</b></td>

          <td><b>Warna</b></td>

          <td><b>Satuan</b></td>

          <td><b>Isi</b></td>

          <td><b>KW</b></td>

          <td><b>Ukuran</b></td>';

          $html .= '</tr>

          </thead>

          <tbody>';

          $kondisi = " AND ";

          if ($merk != "ALL") {

            $kondisi .= "p.MrANo='" . $MrANo . "' AND ";
          }

          if ($supplier != "ALL") {

            $kondisi .= "p.SpANo='" . $SpANo . "' AND ";
          }

          if ($produk != "ALL") {

            $kondisi .= "p.PdANo='" . $PdANo . "' AND ";
          }

          if ($st_sttsprod != "ALL") {

            $kondisi .= "p.PdKonsy='" . $st_sttsprod . "' AND ";
          }

          $kondisi .= " TRUE ";

          $order = $pdorder == "kode" ? "p.PdANo ASC" : "p.PdNm ASC";



          $prod = $this->db->query("SELECT * FROM trbook a

            left JOIN detbook b ON a.BoANo=b.BoANo

            where p.PdLock='N'

            $kondisi

            order by $order");



          foreach ($prod->result() as $data) {

            $html .= '

            <tr>

            <td>' . $data->PdANo . '</td>

            <td>' . $data->PdNm . '</td>

            <td>' . rp($data->PdHrgPL) . '</td>

            <td>' . rp($data->PdHrgJKNet) . '</td>

            <td>' . $data->PdWarna . '</td>

            <td>' . $data->PdSat . '</td>

            <td>' . $data->PdIsi . '</td>

            <td>' . $data->PdKw . '</td>

            <td>' . $data->PdUkrn . '</td>

            </tr>';
          }

          $html .= '</tbody>

          </table>';

          $html .= '</tbody></table>';



          $this->render($html);
        }



        function kartu_stok()

        {

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $pdnm = $this->input->get("pdnm");

          $produk = $this->input->get("ckproduk");

          $pdano = $this->input->get("pdano");

          $gudang = $this->input->get("cek_gudang");

          $gdano = $this->input->get("gdano");

          $supplier = $this->input->get("cek_sup");

          $spano = $this->input->get("spano");

          $tgl = tgl_convert($this->input->get("tgl1"));

          $tgl2 = tgl_convert($this->input->get("tgl2"));

          $pdseri = $this->input->get("pdseri");

          $mutasi = $this->input->get("ckmutasi");

          $ubahseri = $this->input->get("ckubahseri");

          $pystok = $this->input->get("ckpystok");

    // $booking = $this->input->get("ckbooking");



          $html = "";

          $html .= '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan="7">

          <div class="kiri">

          <h3 class="span1"><b>KARTU STOK</b></h3>

          <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>

          <h5 class="span2">Gudang : ' . $gudang . '</h5>

          <h5 class="span2">Produk : ' . ($produk != "ALL" ? $pdano . " " . $produk : $produk) . '</h5>

          <h5 class="span2">Seri : ' . $pdseri . '</h5>

          </div>

          <div class="right">



          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </div></td>

          </tr>';



          $kondisi = "AND (data='SISTEM LAMA' or data='BM' or data='DO' or data='RJ' or data='RJTR' 

          or data='BK' or data='$mutasi' or data='POS' or data='$ubahseri' or data='$pystok') AND ";

          if ($gudang != "ALL") {

            $kondisi .= "a.GdANo='" . $gdano . "' AND ";
          }

          if ($pdseri != "") {

            $kondisi .= "a.PdSeri='" . $pdseri . "' AND";
          }

          $kondisi .= " TRUE ";







          $qry = "SELECT * FROM 

          (SELECT 'SISTEM LAMA' data, '20181231' tgl,'STOK AWAL' no_trans, 'DARI SISTEM LAMA' ket, a.GdANo, a.PdANo, a.PdSeri, (a.QtyAwal+a.QtyUpdate) masuk, 0 keluar 

           FROM trstok_2018 a

           WHERE a.GdANo!='0000'

           AND (a.QtyAwal+a.QtyUpdate)!=0

           UNION ALL

           SELECT 'BM' data, b.BMTgl, b.BMANo, CONCAT('BM, Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar 

           FROM detbmrefpo a

           INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo

           INNER JOIN trpo c ON LEFT(b.BMANo,15)=c.POANo

           LEFT JOIN mssupp d ON c.SpANo=d.SpANo

           UNION ALL

           SELECT 'RJ' data, b.RJTglBM, b.RJANo, CONCAT('RJ, Customer : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a

           INNER JOIN trretj b ON a.RJANo=b.RJANo

           INNER JOIN trso c ON LEFT(b.RJANo,15)=c.SOANo

           WHERE b.RJTglBM!=''

           UNION ALL

           SELECT 'RJTR' data, b.RJTglBM, b.RJANo, CONCAT('RJ Tanpa Referensi : ',b.RJKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a

           INNER JOIN trrjtr b ON a.RJANo=b.RJANo

           WHERE b.RJTglBM!=''

           UNION ALL

           SELECT 'DO' data, b.DOTglBK, b.DOANo, CONCAT('DO-BK Cust : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a

           INNER JOIN trdo b ON a.DOANo=b.DOANo

           INNER JOIN trso c ON LEFT(b.DOANo,15)=c.SOANo

           WHERE b.DOTglBK!=''

           UNION ALL

           SELECT 'BK' data, b.BKTgl, b.BKANo, CONCAT('BK-RB Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a

           INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo

           INNER JOIN trretb c ON LEFT(a.BKANo,15)=c.RBANo

           LEFT JOIN mssupp d ON c.SpANo=d.SpANo

           WHERE b.BKTgl!=''

           UNION ALL

           SELECT 'MU' data, b.MuKonfTgl, b.MuANo, CONCAT('MUTASI DARI GUDANG : ',c.GdKd) ket, b.GdANo1, a.PdANo, a.PdSeri, 0 masuk, a.DMuQty keluar FROM detmutasi a

           INNER JOIN trmutasi b ON a.MuANo=b.MuANo

           LEFT JOIN msgud c ON b.GdANo1=c.GdANo

           WHERE b.MuKonfTgl!=''

           UNION ALL

           SELECT 'MU' data, b.MuKonfTgl, b.MuANo, CONCAT('MUTASI KE GUDANG : ',c.GdKd) ket, b.GdANo2, a.PdANo, a.PdSeri, a.DMuQty masuk,0 keluar FROM detmutasi a

           INNER JOIN trmutasi b ON a.MuANo=b.MuANo

           LEFT JOIN msgud c ON b.GdANo2=c.GdANo

           WHERE b.MuKonfTgl!=''

           UNION ALL

           SELECT 'POS' data, b.SOTglFnlz, b.SOANo, CONCAT('BK-POS Customer : ',b.SOCsNm) ket, 'yk06' GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DSOQtyKrm keluar FROM detso a

           INNER JOIN trso b ON a.SOANo=b.SOANo

           WHERE b.SOPOS='Y' AND b.SOTglFnlz!=''

           UNION ALL

           SELECT 'PY' data, b.PyTgl, b.PyANo, CONCAT('PS KELUAR : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, -1*a.DPyQty keluar FROM detpenystok a

           INNER JOIN trpenystok b ON a.PyANo=b.PyANo

           WHERE a.DPyQty<0

           UNION ALL

           SELECT 'PY' data, b.PyTgl, b.PyANo, CONCAT('PS MASUK : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DPyQty masuk, 0 keluar FROM detpenystok a

           INNER JOIN trpenystok b ON a.PyANo=b.PyANo

           WHERE a.DPyQty>0

           UNION ALL

           SELECT 'PS' data, CONCAT('20',LEFT(a.UsLsUpd,6)) tgl, a.UsANo, CONCAT('UBAH SERI DARI : ',a.PdSeri1) ket, a.GdANo1, a.PdANo, a.PdSeri1, 0 masuk, a.UsQty keluar FROM trubahseri a

           UNION ALL

           SELECT 'PS' data, CONCAT('20',LEFT(a.UsLsUpd,6)) tgl, a.UsANo, CONCAT('UBAH SERI KE : ',a.PdSeri2) ket, a.GdANo2, a.PdANo, a.PdSeri2, a.UsQty masuk, 0 keluar FROM trubahseri a

           ) a

          LEFT JOIN msgud b ON a.GdANo=b.GdANo

          left join msprod c on c.PdANo=a.PdANo

          left join mssupp d on c.SpANo=d.SpANo

          WHERE a.pdano='$pdano' ";



          $qtot = $this->db->query($qry . "

            AND tgl < $tgl

            $kondisi")->result();

          $stok_awl = 0;

          for ($i = 0; $i < count($qtot); $i++) {

            $data = $qtot[$i];

            $stok_awl += ($data->masuk - $data->keluar);
          }

          $html .= '<tr>

          <td class="" colspan="8" ><b>Quantity S/D Tanggal : ' . $this->input->get("tgl1") . ' = ' . ($stok_awl) . '</b></td>

          </tr>

          <tr>

          <tr class="garis-atas garis-bawah">

          <td><b>Tanggal</b></td>

          <td><b>No Transaksi</b></td>

          <td><b>Keterangan </b></td>

          <td><b>Seri</b></td>

          <td><b>Gudang</b></td>

          <td class="right"><b>Masuk</b></td>

          <td class="right"><b>Keluar</b></td>

          <td class="right"><b>Stok</b></td>

          </tr>

          </thead>

          <tbody>';



          $q = $this->db->query($qry . "

            AND tgl BETWEEN '$tgl' AND '$tgl2'

            $kondisi

            ORDER BY tgl ASC, data ASC, no_trans ASC, ket ASC");



          $row = $q->result();

          $msk = 0;
          $keluar = 0;

          $saldo = $stok_awl;

          for ($i = 0; $i < count($row); $i++) {

            $data = $row[$i];

            $saldo += ($data->masuk - $data->keluar);

            $html .= '

            <tr>

            <td>' . tgl($data->tgl) . '</td>

            <td nowrap>' . $data->no_trans . '</td>

            <td>' . $data->ket . '</td>

            <td>' . $data->PdSeri . '</td>

            <td>' . $data->GdKd . '</td>

            <td class="right">' . $data->masuk . '</td>

            <td class="right">' . $data->keluar . '</td>

            <td class="right">' . $saldo . '</td>

            </tr>';

            $msk += $data->masuk;

            $keluar += $data->keluar;
          }

          $html .= '<tr class="garis-atas">

          <td colspan=4></td>

          <td><b>Total</b></td>

          <td class="right"><b>' . ($msk) . '</b></td>

          <td class="right"><b>' . ($keluar) . '</b></td>

          <td class="right"><b>' . ($saldo) . '</b></td>

          </tr>';



          $html .= '

          <td class="" colspan="8" ><b>Quantity Akhir (Termasuk Booking) = ' . ($stok_awl + $msk - $keluar) . '</b></td>

          </tr>';

          $html .= '</tbody>

          </table>';





          $this->render($html);
        }
        function kartu_stok2()
        {
          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
          $pdnm = $this->input->get("pdnm");
          $produk = $this->input->get("ckproduk");
          $pdano = $this->input->get("pdano");
          $gudang = $this->input->get("cek_gudang");
          $gdano = $this->input->get("gdano");
          $supplier = $this->input->get("cek_sup");
          $spano = $this->input->get("spano");
          $tgl = tgl_convert($this->input->get("tgl1"));
          $tgl2 = tgl_convert($this->input->get("tgl2"));
          $pdseri = $this->input->get("pdseri");
          $mutasi = $this->input->get("ckmutasi");
          $ubahseri = $this->input->get("ckubahseri");
          $pystok = $this->input->get("ckpystok");
    // $booking = $this->input->get("ckbooking");

          $html = "";
          $html .= '
          <table class="tabel" id="tabel_excel">
          <thead>
          <tr>
          <td colspan="12">
          <div class="kiri">
          <h3 class="span1"><b>KARTU STOK</b></h3>
          <h5 class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </h5>
          </div>
          <div colspan="5" class="right">
          <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>
          <h4 class="red span1">' . getconfig("kota") . '</h4>
          </div>
          </td>
          </tr>';

          $kondisi = "AND (data='SISTEM LAMA' or data='BM' or data='DO' or data='RJ' or data='RJTR' 
          or data='BK' or data='$mutasi' or data='POS' or data='$ubahseri' or data='$pystok') AND ";
          if ($gudang != "ALL") {
            $kondisi .= "a.GdANo='" . $gdano . "' AND ";
          }
          if ($pdseri != "") {
            $kondisi .= "a.PdSeri='" . $pdseri . "' AND";
          }
          $kondisi .= " TRUE ";

          $qry = "SELECT * FROM 
          (SELECT 'SISTEM LAMA' data, '20181231' tgl,'STOK AWAL' no_trans, 'DARI SISTEM LAMA' ket, a.GdANo, a.PdANo, a.PdSeri, (a.QtyAwal+a.QtyUpdate) masuk, 0 keluar 
            FROM trstok_2018 a
            WHERE a.GdANo!='0000'
            AND (a.QtyAwal+a.QtyUpdate)!=0
            UNION ALL
            SELECT 'BM' data, b.BMTgl, b.BMANo, CONCAT('BM, Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar 
            FROM detbmrefpo a
            INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
            INNER JOIN trpo c ON LEFT(b.BMANo,15)=c.POANo
            LEFT JOIN mssupp d ON c.SpANo=d.SpANo
            UNION ALL
            SELECT 'RJ' data, b.RJTglBM, b.RJANo, CONCAT('RJ, Customer : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a
            INNER JOIN trretj b ON a.RJANo=b.RJANo
            INNER JOIN trso c ON LEFT(b.RJANo,15)=c.SOANo
            WHERE b.RJTglBM!=''
            UNION ALL
            SELECT 'RJTR' data, b.RJTglBM, b.RJANo, CONCAT('RJ Tanpa Referensi : ',b.RJKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a
            INNER JOIN trrjtr b ON a.RJANo=b.RJANo
            WHERE b.RJTglBM!=''
            UNION ALL
            SELECT 'DO' data, b.DOTglBK, b.DOANo, CONCAT('DO-BK Cust : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a
            INNER JOIN trdo b ON a.DOANo=b.DOANo
            INNER JOIN trso c ON LEFT(b.DOANo,15)=c.SOANo
            WHERE b.DOTglBK!=''
            UNION ALL
            SELECT 'BK' data, b.BKTgl, b.BKANo, CONCAT('BK-RB Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
            INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
            INNER JOIN trretb c ON LEFT(a.BKANo,15)=c.RBANo
            LEFT JOIN mssupp d ON c.SpANo=d.SpANo
            WHERE b.BKTgl!=''
            UNION ALL
            SELECT 'MU' data, b.MuKonfTgl, b.MuANo, CONCAT('MUTASI DARI GUDANG : ',c.GdKd) ket, b.GdANo1, a.PdANo, a.PdSeri, 0 masuk, a.DMuQty keluar FROM detmutasi a
            INNER JOIN trmutasi b ON a.MuANo=b.MuANo
            LEFT JOIN msgud c ON b.GdANo1=c.GdANo
            WHERE b.MuKonfTgl!=''
            UNION ALL
            SELECT 'MU' data, b.MuKonfTgl, b.MuANo, CONCAT('MUTASI KE GUDANG : ',c.GdKd) ket, b.GdANo2, a.PdANo, a.PdSeri, a.DMuQty masuk,0 keluar FROM detmutasi a
            INNER JOIN trmutasi b ON a.MuANo=b.MuANo
            LEFT JOIN msgud c ON b.GdANo2=c.GdANo
            WHERE b.MuKonfTgl!=''
            UNION ALL
            SELECT 'POS' data, b.SOTglFnlz, b.SOANo, CONCAT('BK-POS Customer : ',b.SOCsNm) ket, 'yk06' GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DSOQtyKrm keluar FROM detso a
            INNER JOIN trso b ON a.SOANo=b.SOANo
            WHERE b.SOPOS='Y' AND b.SOTglFnlz!=''
            UNION ALL
            SELECT 'PY' data, b.PyTgl, b.PyANo, CONCAT('PS KELUAR : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, -1*a.DPyQty keluar FROM detpenystok a
            INNER JOIN trpenystok b ON a.PyANo=b.PyANo
            WHERE a.DPyQty<0
            UNION ALL
            SELECT 'PY' data, b.PyTgl, b.PyANo, CONCAT('PS MASUK : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DPyQty masuk, 0 keluar FROM detpenystok a
            INNER JOIN trpenystok b ON a.PyANo=b.PyANo
            WHERE a.DPyQty>0
            UNION ALL
            SELECT 'PS' data, CONCAT('20',LEFT(a.UsLsUpd,6)) tgl, a.UsANo, CONCAT('UBAH SERI DARI : ',a.PdSeri1) ket, a.GdANo1, a.PdANo, a.PdSeri1, 0 masuk, a.UsQty keluar FROM trubahseri a
            UNION ALL
            SELECT 'PS' data, CONCAT('20',LEFT(a.UsLsUpd,6)) tgl, a.UsANo, CONCAT('UBAH SERI KE : ',a.PdSeri2) ket, a.GdANo2, a.PdANo, a.PdSeri2, a.UsQty masuk, 0 keluar FROM trubahseri a
            ) a
          LEFT JOIN msgud b ON a.GdANo=b.GdANo
          left join msprod c on c.PdANo=a.PdANo
          left join mssupp d on c.SpANo=d.SpANo
          WHERE a.pdano='$pdano' ";

          $qtot = $this->db->query($qry . "
            AND tgl < $tgl
            $kondisi")->result();
          $stok_awl = 0;

          for ($i = 0; $i < count($qtot); $i++) {
            $data = $qtot[$i];
            $stok_awl += ($data->masuk - $data->keluar);
          }

          $html .=
          '<tr>
          <td class="" colspan="8" ><b>Quantity S/D Tanggal : ' . $this->input->get("tgl1") . ' = ' . ($stok_awl) . '</b></td>
          </tr>
          <tr>
          <tr class="garis-atas garis-bawah">
          <td><b>Tanggal</b></td>
          <td><b>No Transaksi</b></td>
          <td><b>Keterangan </b></td>
          <td><b>Seri</b></td>
          <td><b>Gudang</b></td>
          <td class="right"><b>Masuk</b></td>
          <td class="right"><b>Keluar</b></td>
          <td class="right"><b>Stok</b></td>
          </tr>
          </thead>
          <tbody>';

          $q = $this->db->query($qry . "
            AND tgl BETWEEN '$tgl' AND '$tgl2'
            $kondisi
            ORDER BY tgl ASC, data ASC, no_trans ASC, ket ASC");

          $row = $q->result();
          $msk = 0;
          $keluar = 0;
          $saldo = $stok_awl;

          for ($i = 0; $i < count($row); $i++) {
            $data = $row[$i];
            $saldo += ($data->masuk - $data->keluar);

            $html .= '
            <tr>
            <td>' . tgl($data->tgl) . '</td>
            <td nowrap>' . $data->no_trans . '</td>
            <td>' . $data->ket . '</td>
            <td>' . $data->PdSeri . '</td>
            <td>' . $data->GdKd . '</td>
            <td class="right">' . $data->masuk . '</td>
            <td class="right">' . $data->keluar . '</td>
            <td class="right">' . $saldo . '</td>
            </tr>';

            $msk += $data->masuk;
            $keluar += $data->keluar;
          }

          $html .=
          '<tr class="garis-atas">
          <td colspan=4></td>
          <td><b>Total</b></td>
          <td class="right"><b>' . ($msk) . '</b></td>
          <td class="right"><b>' . ($keluar) . '</b></td>
          <td class="right"><b>' . ($saldo) . '</b></td>
          </tr>';

          $html .= '
          <td class="" colspan="8" ><b>Quantity Akhir (Termasuk Booking) = ' . ($stok_awl + $msk - $keluar) . '</b></td>
          </tr>';

          $html .=
          '</tbody>
          </table>';

          $this->render($html);
        }



        function daftar_produk($page = null)

        { {

          $html = "";

          $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

          $supplier = $this->input->get("cek_sup");

          $SpANo = $this->input->get("spano");

          $produk = $this->input->get("ckproduk");

          $PdANo = $this->input->get("pdano");

          $merk = $this->input->get("ckmerk");

          $MrANo = $this->input->get("mrano");

          $st_sttsprod = $this->input->get("st_sttsprod");

          $pdorder  = $this->input->get("pdorder");



          $html = "";

          $html .= '

          <table class="tabel" id="tabel_excel">

          <thead>

          <tr>

          <td colspan=3>

          <h4><b>DAFTAR PRODUK</b></h4>

          <b class="span2">Merk : ' . $merk . '</b><br>

          <b class="span2">Supplier : ' . $supplier . '</b><br>

          <b class="span2">Produk : ' . $produk . '</b><br>

          </td>

          <td colspan=5 style="text-align: right;">

          <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

          <h4 class="red span1">' . getconfig("kota") . '</h4>

          </td>

          </tr>';

          $html .= '<tr>

          <td colspan=2>';

          $html .= '</td>

          <td colspan=2>';

          $html .= '<td colspan=3>

          </td>

          </tr>

          <tr class="garis-atas garis-bawah">

          <td><b>Kode Produk</b></td>

          <td><b>Nama Produk</b></td>

          <td><b>Harga PL</b></td>

          <td><b>Harga HJK</b></td>

          <td><b>Warna</b></td>

          <td><b>Satuan</b></td>

          <td><b>Isi</b></td>

          <td><b>KW</b></td>

          <td><b>Ukuran</b></td>';

          $html .= '</tr>

          </thead>

          <tbody>';

          $kondisi = " AND ";

          if ($merk != "ALL") {

            $kondisi .= "p.MrANo='" . $MrANo . "' AND ";
          }

          if ($supplier != "ALL") {

            $kondisi .= "p.SpANo='" . $SpANo . "' AND ";
          }

          if ($produk != "ALL") {

            $kondisi .= "p.PdANo='" . $PdANo . "' AND ";
          }

          if ($st_sttsprod != "ALL") {

            $kondisi .= "p.PdKonsy='" . $st_sttsprod . "' AND ";
          }

          $kondisi .= " TRUE ";

          $order = $pdorder == "kode" ? "p.PdANo ASC" : "p.PdNm ASC";



          $prod = $this->db->query("SELECT p.PdANo, p.PdNm, p.PdWarna, p.PdSat, p.PdIsi, p.PdKw, p.PdUkrn,h.*

            FROM (msprod p)

            JOIN mspdhrg h ON p.PdANo=h.PdANo

            where p.PdLock='N'

            $kondisi

            order by $order");



          foreach ($prod->result() as $data) {

            $html .= '

            <tr>

            <td>' . $data->PdANo . '</td>

            <td>' . $data->PdNm . '</td>

            <td>' . rp($data->PdHrgPL) . '</td>

            <td>' . rp($data->PdHrgJKNet) . '</td>

            <td>' . $data->PdWarna . '</td>

            <td>' . $data->PdSat . '</td>

            <td>' . $data->PdIsi . '</td>

            <td>' . $data->PdKw . '</td>

            <td>' . $data->PdUkrn . '</td>

            </tr>';
          }

          $html .= '</tbody>

          </table>';

          $html .= '</tbody></table>';



          $this->render($html);
        }
      }



      function daftar_produk_hpp($page = null)

      { {

        ini_set('memory_limit', '1024M');

        $html = "";

        $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

        $supplier = $this->input->get("cek_sup");

        $SpANo = $this->input->get("spano");

        $produk = $this->input->get("ckproduk");

        $PdANo = $this->input->get("pdano");

        $merk = $this->input->get("ckmerk");

        $MrANo = $this->input->get("mrano");

        $ckktg = $this->input->get("ckktg");

        $ktgano = $this->input->get("ktgano");

        $ktgnm = $this->input->get("ktgnm");

        $st_sttsprod = $this->input->get("st_sttsprod");

        $pdorder  = $this->input->get("pdorder");

        $storder  = $this->input->get("storder");

        $stok = $this->input->get("stok");

        $cekhpp  = $this->input->get("cekhpp");

        $html .= '

        <div class="kiri">

        <h3 class="span1"><b>DAFTAR PRODUK HPP</b></h3>

        <b class="span2">Merk : ' . $merk . '</b><br>

        <b class="span2">Supplier : ' . $supplier . '</b><br>

        <b class="span2">Produk : ' . $produk . '</b><br>

        <b class="span2">Kategori : ' . $ktgano . ' ' . $ktgnm . '</b><br>

        <b class="span2">HPP : ' . $cekhpp . '</b><br>

        </div>

        <div class="right">

        <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

        <b class="red span1">' . getconfig("kota") . '</b>

        </div>



        <table class="tabel" id="tabel_excel">

        <thead>

        <tr class="garis-atas garis-bawah">

        <td><b>Kode Produk</b></td>

        <td><b>Nama Produk</b></td>

        <td><b>Satuan</b></td>

        <td class="right"><b>Min. Stok</b></td>

        <td class="right"><b>Qty</b></td>';

        if ($cekhpp == "YA") {

          $html .= '<td class="right"><b>HPP</b></td>

          <td class="right"><b>Total</b></td>';
        }

        $html .= '

        </tr>

        </thead>

        <tbody>';

        $qstok = "";

        if ($stok != "ALL" && $stok != "Qty Mulai Dari" && $stok != "Kurang Dari Min. Stok") {

          $qstok = "where a.stok $stok ";
        }



        $kondisi = " AND ";

        if ($merk != "ALL") {

          $kondisi .= "a.MrANo='" . $MrANo . "' AND ";
        }

        if ($ckktg != "ALL") {

          $kondisi .= "e.ktgano='" . $ktgano . "' AND ";
        }

        if ($supplier != "ALL") {

          $kondisi .= "a.SpANo='" . $SpANo . "' AND ";
        }

        if ($produk != "ALL") {

          $kondisi .= "a.PdANo='" . $PdANo . "' AND ";
        }

        if ($st_sttsprod != "ALL") {

          $kondisi .= "a.PdKonsy='" . $st_sttsprod . "' AND ";
        }

        $kondisi .= " TRUE ";

        $order = "PdANo ASC";

        switch ($storder) {

          case "kode":

          $order = "PdANo ASC";

          break;

          case "nama":

          $order = "PdNm ASC";

          break;

          case "stok":

          $order = "stok DESC";

          break;

          case "hpp":

          $order = "hpp DESC";

          break;

          case "total":

          $order = "total DESC";

          break;



          default:

          $order = "PdANo ASC";

          break;
        }



        $prod = $this->db->query("SELECT * from (SELECT b.MrNm,a.PdANo,a.PdNm, a.PdSat,a.PdMinStk,c.PdHrgBeliNet hpp,IFNULL((SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo),0)

          FROM trstok WHERE PdANo=a.PdANo AND GdANo<>'0000'),0) stok,

        IFNULL((SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo),0)

          FROM trstok WHERE PdANo=a.PdANo AND GdANo<>'0000'),0)*c.PdHrgBeliNet total

        FROM msprod a

        left JOIN mspdhrg c on c.PdANo=a.PdANo

        left join msmerk b on b.MrANo=a.MrANo

        left join msjnsprod d ON a.jnsano=d.jnsano

        left join msktgprod e on e.ktgano=d.ktgano

        where a.PdLock='N'

        and a.PdFormula='N'

        $kondisi) a

        $qstok 

        order by $order");

        $total_stok = 0;

        $total_hpp = 0;

        foreach ($prod->result() as $data) {

          $total_stok += $data->stok;

          $total_hpp += $data->stok * $data->hpp;

          $html .= '

          <tr>

          <td>' . $data->PdANo . '</td>

          <td>' . $data->PdNm . '</td>

          <td>' . $data->PdSat . '</td>

          <td class="right">' . $data->PdMinStk . '</td>

          <td class="right">' . $data->stok . '</td>';

          if ($cekhpp == "YA") {

            $html .= '<td class="right">' . rp($data->hpp) . '</td>

            <td class="right">' . rp($data->stok * $data->hpp) . '</td>';
          }

          $html .= '

          </tr>';
        }

        $html .= "<tr class='garis-atas'>

        <td colspan=4><b>Total Keseluruhan : </b></td>

        <td colspan=1 class='right'><b>" . rp($total_stok) . "</b></td>";

        if ($cekhpp == "YA") {

          $html .= "<td colspan=2 class='right'><b>" . rp($total_hpp) . "</b></td>";
        }

        $html .= "</tr>";

        $html .= '</tbody>

        </table>';

        $html .= '</tbody></table>';





        $this->render($html);
      }
    }



    function penyesuaian_stok($page = null)

    { {

      $html = "";

      $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

      $tgl1 = tgl_convert($this->input->get("tgl1"));

      $tgl2 = tgl_convert($this->input->get("tgl2"));

      $merk = $this->input->get("ckmerk");

      $mrano = $this->input->get("mrano");

      $produk = $this->input->get("ckproduk");

      $pdano = $this->input->get("pdano");

      $gudang = $this->input->get("cek_gudang");

      $gdano = $this->input->get("gdano");

      $usr = $this->input->get("cek_user");

      $stts = $this->input->get("st_sttsprod");

      $usrano = $this->input->get("usrano");

      $tgl  = '<b class="span2"> Tanggal :' . tgl($tgl1) . ' S/D ' . tgl($tgl2) . '</b><br>';



      $html .= '

      <div class="kiri">

      <h3 class="span1"><b>PENYESUAIAN STOK</b></h3>

      ' . $tgl . '

      <b class="span2">Produk : ' . $produk . '</b><br>

      <b class="span2">Merk : ' . $merk . '</b><br>

      <b class="span2">Gudang : ' . $gudang . '</b><br>

      <b class="span2">User : ' . $usr . '</b><br>

      <b class="span2">Hanya Produk . : ' . $stts . '</b><br>

      </div>

      <div class="right">

      <h4 span1 font14">' . getconfig("nmpt") . '</h4>

      <h5 span1">' . getconfig("kota") . '</h5>

      </div>



      <table class="tabel" id="tabel_excel">

      <thead>

      <tr class="garis-atas garis-bawah">

      <td><b>Kode Produk</b></td>

      <td><b>Nama Produk</b></td>

      <td><b>Seri </b></td>

      <td><b>Merk </b></td>

      <td><b>Update</b></td>

      <td><b>HPP satuan</b></td>

      <td><b>HPP Total</b></td>

      </tr>

      </thead>

      <tbody>';



      $kondisi = " AND ";

      if ($produk != "ALL") {

        $kondisi .= "b.PdANo='" . $pdano . "' AND ";
      }

      if ($merk != "ALL") {

        $kondisi .= "e.MrANo='" . $mrano . "' AND ";
      }

      if ($gudang != "ALL") {

        $kondisi .= "c.GdANo='" . $gdano . "' AND ";
      }

      if ($stts != "ALL") {

        $kondisi .= "e.PdKonsy='" . $stts . "' AND ";
      }

      if ($usr != "ALL") {

        $kondisi .= "d.UsrANo='" . $usrano . "' AND ";
      }

      $kondisi .= " TRUE";



      $q = "SELECT a.PyANo,a.PyTgl,a.PyKet,b.PdANo,b.PdSeri,b.DPyQty,e.PdNm,g.MrNm,f.PdHrgBeliNet,c.GdKd, c.GdNm, d.UsrANo,d.UsrNm

      FROM trpenystok a

      left join detpenystok b on a.PyANo=b.PyANo

      LEFT JOIN msgud c ON a.GdANo=c.GdANo

      LEFT JOIN msuserid d ON a.PyLsUsr=d.UsrANo

      left join msprod e on e.PdANo=b.PdANo

      left join msmerk g on g.MrANo=e.MrANo

      left join mspdhrg f on e.PdANo=f.PdANo

      WHERE a.PyTgl BETWEEN '$tgl1' and '$tgl2'

      $kondisi

      ORDER BY a.PyTgl DESC";



      $data = $this->db->query($q)->result();

      $id = '';
      $subtot = 0;
      $total = 0;

      for ($i = 0; $i < count($data); $i++) {

        $row = $data[$i];

        if ($id != $row->PyANo) {

          $html .= '

          <tr class="garis-atas">

          <td colspan="7"><b>' . $row->PyANo . ' &nbsp;&nbsp; Tanggal: ' . tgl($row->PyTgl) . ' &nbsp;&nbsp; Gudang : ' . $row->GdKd . '</b></td>

          </tr>

          <tr">

          <td colspan="6"><b>Keterangan : ' . $row->PyKet . '</b></td>

          </tr>';

          $id = $row->PyANo;
        }



        $tot = $row->PdHrgBeliNet * $row->DPyQty;

        $html .= '

        <tr>

        <td>' . $row->PdANo . '</td>

        <td >' . $row->PdNm . '</td>

        <td>' . $row->PdSeri . '</td>

        <td>' . $row->MrNm . '</td>

        <td>' . $row->DPyQty . '</td>

        <td>' . rp($row->PdHrgBeliNet) . '</td>

        <td>' . rp($tot) . '</td>

        </tr>';



        $next_id = isset($data[$i + 1]->PyANo) ? $data[$i + 1]->PyANo : "";

        $subtot += $tot;

        if ($row->PyANo != $next_id) {

          $total += $subtot;

          $html .= '

          <tr>

          <td colspan=5></td>

          <td colspan=2 class="garis-atas"><b>Total  : ' . rp($subtot) . '</b></td>

          </tr>';

          $subtot = 0;
        }
      }





      $html .= '

      <tr style="color:red">

      <td colspan=6 class="garis-atas"><b>Total  : ' . rp($total) . '</b></td>

      </tr>';



      $html .= '</tbody></table>';

      $this->render($html);
    }
  }





  function pengiriman_barang($page = null)

  { {

    $html = "";

    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

    $tgldo1 = tgl_convert($this->input->get("tgldo1"));

    $tgldo2 = tgl_convert($this->input->get("tgldo2"));

    $tglbkrb1 = tgl_convert($this->input->get("tglbkrb1"));

    $tglbkrb2 = tgl_convert($this->input->get("tglbkrb2"));

    $sttgldo = $this->input->get("sttgldo");

    $sttglbk = $this->input->get("sttglbk");

    $stbk = $this->input->get("stbk");

    $sttgldobk1 = tgl_convert($this->input->get("sttgldobk1"));

    $sttgldobk2 = tgl_convert($this->input->get("sttgldobk2"));

    $refbk = $this->input->get("refbk");

    $refdo = $this->input->get("refdo");

    $merk = $this->input->get("ckmerk");

    $mrano = $this->input->get("mrano");

    $produk = $this->input->get("ckproduk");

    $pdano = $this->input->get("pdano");

    $gudang = $this->input->get("cek_gudang");

    $gdano = $this->input->get("gdano");

    $ktgano = $this->input->get("ktgano");

    $kategori = $this->input->get("kategori");

    $supplier = $this->input->get("cek_sup");

    $spano = $this->input->get("spano");

    $pdkonsy = $this->input->get("st_sttsprod");

    $usr = $this->input->get("cek_user");

    $usrano = $this->input->get("usrano");

    $tgldo  = $sttgldo == 'YA' ? '<b class="span2"> Tanggal DO :' . tgl($tgldo1) . ' S/D ' . tgl($tgldo2) . '</b><br>' : "";

    $htglbk  = $sttglbk == 'YA' ? '<b class="span2"> DO, Tanggal BK : YA, ' . tgl($sttgldobk1) . ' S/D ' . tgl($sttgldobk2) . '</b><br>' : "";



    $html .= '

    <table class="tabel" id="tabel_excel">

    <thead>

    <tr>

    <td colspan=6>

    <div class="kiri">

    <h3 class="span1"><b>PENGELUARAN BARANG</b></h3>

    <b class="span2">Transaksi : [' . $refdo . ' ' . $refbk . ']</b><br>

    ' . $tgldo . '

    <b class="span2">DO, Sudah BK : ' . $stbk . '</b><br>

    ' . $htglbk . '

    <b class="span2">Tgl BK ref Retur Beli: ' . tgl($tglbkrb1) . ' S/D ' . tgl($tglbkrb2) . '</b><br>

    <b class="span2">Produk : ' . $produk . '</b><br>

    <b class="span2">Merk : ' . $merk . '</b><br>

    <b class="span2">Kategori : ' . $kategori . '</b><br>

    <b class="span2">Gudang : ' . $gudang . '</b><br>

    <b class="span2">User : ' . $usr . '</b><br>

    </div>

    <div class="right">

    <h4 span1 font14">' . getconfig("nmpt") . '</h4>

    <h5 span1">' . getconfig("kota") . '</h5>

    </div>

    </td>

    </tr>



    <tr class="garis-atas garis-bawah">

    <td><b>Merk</b></td>

    <td><b>Kode Produk</b></td>

    <td><b>Nama Produk</b></td>

    <td><b>Qty </b></td>

    <td><b>Satuan </b></td>

    <td><b>Seri</b></td>

    </tr>

    </thead>

    <tbody>';



    $kondisi = " AND ";

    if ($produk != "ALL") {

      $kondisi .= "PdANo='" . $pdano . "' AND ";
    }

    if ($merk != "ALL") {

      $kondisi .= "MrANo='" . $mrano . "' AND ";
    }

    if ($gudang != "ALL") {

      $kondisi .= "GdANo='" . $gdano . "' AND ";
    }

    if ($usr != "ALL") {

      $kondisi .= "usr='" . $usrano . "' AND ";
    }

    if ($pdkonsy != "ALL") {

      $kondisi .= "PdKonsy='" . $pdkonsy . "' AND ";
    }

    if ($supplier != "ALL") {

      $kondisi .= "sup='" . $spano . "' AND ";
    }

    if ($kategori != "ALL") {

      $kondisi .= "c.KtgANo='" . $ktgano . "' AND ";
    }

    $kondisi .= " TRUE";



    if ($sttgldo == "YA") {

      $sttgldo = "and a.DOTgl BETWEEN '$tgldo1' and '$tgldo2'";
    } else {

      $sttgldo = "";
    }



    if ($stbk == "YA") {

      $qbk = "AND a.DOTglBK!=''";
    } elseif ($stbk == "TIDAK") {

      $qbk = "AND a.DOTglBK=''";
    } else {

      $qbk = "";
    }



    if ($sttglbk == "YA") {

      $tglbk = "and a.DOTglBK between '" . $sttgldobk1 . "' and '" . $sttgldobk2 . "' and a.DOTglBK<>''";
    } else {

      $tglbk = "";
    }





    $q = "SELECT * from 

    (SELECT 'DO' jns,a.DOLsUsr usr,concat('Tgl BK : ',DATE_FORMAT(a.DOTglBK, '%d-%M-%Y')) sup,m.MrNm,a.DOANo no,DATE_FORMAT(a.DOTgl, '%d-%M-%Y') tgl,a.GdANo,a.DOKet ket,c.GdKd,d.PdNm,d.pdsat,b.PdANo,d.JnsAno,b.PdSeri,b.DDOQty qty,d.MrANo, d.PdKonsy

      FROM trdo a

      LEFT JOIN detdo b on b.DOANo=a.DOANo

      LEFT JOIN msgud c ON a.GdANo=c.GdANo

      LEFT JOIN msprod d ON d.PdANo=b.PdANo

      left join msmerk m on m.MrANo=d.MrANo

      INNER JOIN trso e ON e.SOANo=LEFT(a.DOANo,15)

      WHERE a.DOTgl != ''

      $sttgldo

      $tglbk

      $qbk

      UNION All

      SELECT 'BK' jns,a.BKLsUsr usr,concat('Suplier : ',d.SpNm) sup,m.MrNm,a.BKANo no,DATE_FORMAT(a.BKTgl, '%d-%M-%Y') tgl,a.GdANo,a.BKKet ket,f.GdKd,e.PdNm,e.pdsat,b.PdANo,e.JnsAno,b.PdSeri,b.DBKQty qty,e.MrANo, e.PdKonsy

      FROM trbkrefrb a

      LEFT JOIN detbkrefrb b ON b.BKANo=a.BKANo

      LEFT JOIN trretb c on c.RBANo=left(a.BKANo,15)

      LEFT JOIN mssupp d ON d.SpANo=c.SpANo

      LEFT JOIN msprod e ON e.PdANo=b.PdANo

      LEFT JOIN msmerk m on m.MrANo=e.MrANo

      LEFT JOIN msgud f ON f.GdANo=a.GdANo

      where a.BKTgl BETWEEN '$tglbkrb1' and '$tglbkrb2') a

    LEFT JOIN MsJnsProd b ON b.JnsAno=a.JnsAno

    LEFT JOIN MsKtgProd c ON c.KtgANo=b.KtgANo

    where (a.jns='$refdo' or a.jns='$refbk')

    $kondisi";



    $data = $this->db->query($q)->result();

    $id = '';
    $qty = 0;
    $hpp = 0;
    $pen = 0;

    for ($i = 0; $i < count($data); $i++) {

      $row = $data[$i];

      if ($id != $row->no) {

        $html .= '

        <tr class="garis-atas">

        <td colspan="6"><b>' . $row->no . ' &nbsp;&nbsp; Tanggal: ' . ($row->tgl) . ' &nbsp;&nbsp; Gudang : ' . $row->GdKd . ' &nbsp;&nbsp; ' . $row->sup . '</b></td>

        </tr>

        <tr">

        <td colspan="6"><b>Keterangan : ' . $row->ket . '</b></td>

        </tr>';

        $id = $row->no;
      }



      $tot = $row->qty * $row->qty;

      $html .= '

      <tr>

      <td class="text-right">' . $row->MrNm . '</td>

      <td>' . $row->PdANo . '</td>

      <td >' . $row->PdNm . '</td>

      <td>' . $row->qty . '</td>

      <td>' . $row->pdsat . '</td>

      <td>' . $row->PdSeri . '</td>

      </tr>';
    }



    $html .= '</tbody></table>';

    $this->render($html);
  }
}



function porefso($page = null)

{ {

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $supplier = $this->input->get("cek_sup");

  $spano = $this->input->get("spano");

  $customer = $this->input->get("cek_cus");

  $csano = $this->input->get("csano");

  $sales = $this->input->get("cek_sales");

  $SaANo = $this->input->get("saano");

  $stsbl = $this->input->get("stsbl");

  $st_sttsprod = $this->input->get("st_sttsprod");



  $html .= '

  <div class="kiri">

  <h3 class="span1"><b>LAPORAN PERFORMA PO ref. SO</b></h3>

  <b class="span2">Tanggal : ' . $this->input->get('tgl1') . ' s.d ' . $this->input->get('tgl1') . '</b><br>

  <b class="span2">Supplier : ' . $supplier . '</b><br>

  <b class="span2">Sales : ' . $sales . '</b><br>

  <b class="span2">Customer : ' . $customer . '</b><br>

  </div>

  <div class="right">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <h5 class="red span1">' . getconfig("kota") . '</h5>

  </div>



  <table class="tabel" id="tabel_excel">

  <thead>

  <tr class="garis-atas garis-bawah">

  <td><b>Merk</b></td>

  <td><b>Kode</b></td>

  <td><b>Nama Produk</b></td>

  <td><b>Seri </b></td>

  <td><b>KW </b></td>

  <td><b>Ukuran </b></td>

  <td><b>Satuan </b></td>

  <td><b>Qty</b></td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "AND ";

  if ($supplier != "ALL") {

    $kondisi .= "t.SpANo='" . $supplier . "' AND ";
  }

  if ($sales != "ALL") {

    $kondisi .= "s.SOSales='" . $SaANo . "' AND ";
  }

  if ($customer != "ALL") {

    $kondisi .= "s.CsANo='" . $csano . "' AND ";
  }

  if ($stsbl != "ALL") {

    $kondisi .= "IF(i.BLANo IS NULL,'BELUM','SUDAH')='$stsbl' AND ";
  }

  if ($st_sttsprod != "ALL") {

    $kondisi .= "t.POKonsy='" . $st_sttsprod . "' AND ";
  }

  $kondisi .= " TRUE";



  $poso = "SELECT s.CsANo,s.SOCsNm,sp.SpANo,sp.SpNm,t.POKonsy,t.POTgl,t.PSANo,d.DPOQty,d.PdSeri,p.PdANo,p.PdNm,p.PdSat,p.PdKw,p.PdUkrn,m.MrNm 

  FROM trporefso t

  INNER JOIN detporefso d ON t.PSANo=d.PSANo

  LEFT JOIN mssupp sp ON sp.SpANo=t.SpANo

  INNER JOIN trso s ON s.SOANo=LEFT(t.PSANo,15) 

  LEFT JOIN msprod p ON p.PdANo=d.PdANo

  LEFT JOIN msmerk m ON m.MrANo=p.MrANo

  LEFT JOIN trbl i on t.PSANo=i.BLANo and i.BLJnsRef='P'

  where t.POTgl BETWEEN '$tgl1' and '$tgl2'

  $kondisi

  ORDER BY t.PSANo,t.POTgl DESC";



  $data = $this->db->query($poso)->result();

  $id = '';
  $qty = 0;
  $totqty = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($id != $row->PSANo) {

      if ($row->POKonsy == "Y") {

        $ko = "[KO]";
      } else {

        $ko = "";
      }

      $html .= '

      <tr>

      <td colspan=8 class="text-left garis-atas"><b>' . tgl($row->POTgl) . ' &nbsp;&nbsp; ' . $row->PSANo . ' &nbsp;&nbsp; 

      Customer :' . $row->CsANo . ' ' . $row->SOCsNm . ' &nbsp;&nbsp; Supplier ' . $ko . ' :' . $row->SpNm . '</b></td>

      </tr>';

      $id = $row->PSANo;
    }

    $html .= '

    <tr>

    <td>' . $row->MrNm . '</td>

    <td>' . $row->PdANo . '</td>

    <td>' . $row->PdNm . '</td>

    <td>' . $row->PdSeri . '</td>

    <td>' . $row->PdKw . '</td>

    <td>' . $row->PdUkrn . '</td>

    <td>' . $row->PdSat . '</td>

    <td>' . $row->DPOQty . '</td>

    </tr>';



    $next_id = isset($data[$i + 1]->PSANo) ? $data[$i + 1]->PSANo : "";

    $qty += $row->DPOQty;

    if ($row->PSANo != $next_id) {

      $totqty += $qty;

      $html .= '

      <tr>

      <td colspan=6></td>

      <td colspan=2 class="garis-atas text-right"><b>Total  : ' . $qty . '</b></td>

      </tr>';

      $qty = 0;
    }
  }

  $html .= '

  <tr>

  <td colspan=8 class="garis-atas text-left"><b>Total Keseluruhan : ' . $totqty . '</b></td>

  </tr>';



  $html .= '

  </tbody>

  </table>';

  $html .= '</tbody></table>';

  $this->render($html);
}
}



function mutasi($page = null)

{

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $merk = $this->input->get("ckmerk");

  $mrano = $this->input->get("mrano");

  $produk = $this->input->get("ckproduk");

  $pdano = $this->input->get("pdano");

  $gudang = $this->input->get("cek_gudang");

  $gdano = $this->input->get("gdano");

  $gudang2 = $this->input->get("cek_gudang2");

  $gdano2 = $this->input->get("gdano2");

  $usr = $this->input->get("cek_user");

  $usrano = $this->input->get("usrano");

  $kategori = $this->input->get("kategori");

  $ktgano = $this->input->get("ktgano");

  $jenis = $this->input->get("jenis");

  $JnsAno = $this->input->get("jnsano");

  $st_sttsprod = $this->input->get("st_sttsprod");

  $pdorder = $this->input->get("pdorder");



  $tgl  = '<b class="span2"> Tanggal : ' . tgl($tgl1) . ' S/D ' . tgl($tgl2) . '</b><br>';



  $html .= '

  <div class="kiri">

  <h3 class="span1"><b>MUTASI BARANG</b></h3>

  ' . $tgl . '

  <b class="span2">Produk : ' . $produk . '</b><br>

  <b class="span2">.: ' . $st_sttsprod . '</b><br>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">Jenis : ' . $jenis . '</b><br>

  <b class="span2">Kategori : ' . $kategori . '</b><br>

  <b class="span2">Gudang Sumber: ' . $gudang . '</b><br>

  <b class="span2">Gudang Tujuan: ' . $gudang2 . '</b><br>

  <b class="span2">User : ' . $usr . '</b><br>

  </div>

  <div class="right">

  <h4 span1 font14">' . getconfig("nmpt") . '</h4>

  <h5 span1">' . getconfig("kota") . '</h5>

  </div>



  <table class="tabel" id="tabel_excel">

  <thead>

  <tr class="garis-atas garis-bawah">

  <td><b>Merk</b></td>

  <td><b>Kode Produk</b></td>

  <td><b>Nama Produk</b></td>

  <td><b>Qty </b></td>

  <td><b>Satuan </b></td>

  <td><b>Seri</b></td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = " AND ";

  if ($produk != "ALL") {

    $kondisi .= "c.PdANo='" . $pdano . "' AND ";
  }

  if ($merk != "ALL") {

    $kondisi .= "c.MrANo='" . $mrano . "' AND ";
  }

  if ($kategori != "ALL") {

    $kondisi .= "g.KtgANo='" . $ktgano . "' AND ";
  }

  if ($jenis != "ALL") {

    $kondisi .= "g.JnsAno='" . $JnsAno . "' AND ";
  }

  if ($gudang != "ALL") {

    $kondisi .= "a.GdANo1='" . $gdano . "' AND ";
  }

  if ($gudang2 != "ALL") {

    $kondisi .= "a.GdANo2='" . $gdano2 . "' AND ";
  }

  if ($usr != "ALL") {

    $kondisi .= "a.MuLsUsr='" . $usrano . "' AND ";
  }

  if ($st_sttsprod != "ALL") {

    $kondisi .= "c.PdKonsy='" . $st_sttsprod . "' AND ";
  }

  $kondisi .= " TRUE";



  if ($pdorder == "kode") {

    $order = "b.PdANo";
  } elseif ($pdorder == "PdANo") {

    $order = "c.PdNm";
  } else {

    $order = "a.MuTgl";
  }



  $q = "SELECT a.MuKet ket,a.MuANo no,a.MuTgl tgl,d.MrNm,c.PdANo,c.PdNm,b.DMuQty qty,c.PdSat,

  b.PdSeri,e.GdKd GdKd1,f.GdKd GdKd2

  FROM trmutasi a left join detmutasi b on a.MuANo=b.MuANo

  LEFT JOIN msgud e on a.GdANo1=e.GdANo

  LEFT JOIN msgud f on f.GdANo=a.GdANo2

  LEFT JOIN msprod c ON c.PdANo=b.PdANo

  left join msjnsprod g on g.JnsAno=c.JnsAno

  LEFT JOIN msmerk d ON d.MrANo=c.MrANo

  where a.MuTgl BETWEEN '$tgl1' and '$tgl2'

  $kondisi

  order by a.MuANo asc, $order asc";



  $data = $this->db->query($q)->result();

  $id = '';
  $qty = 0;
  $hpp = 0;
  $pen = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($id != $row->no) {

      $html .= '

      <tr class="garis-atas">

      <td colspan="6"><b>' . $row->no . ' &nbsp;&nbsp; Tanggal: ' . ($row->tgl) . ' &nbsp;&nbsp; Gudang Sumber : ' . $row->GdKd1 . '

      &nbsp;&nbsp; Gudang Tujuan : ' . $row->GdKd2 . '</b></td>

      </tr>

      <tr">

      <td colspan="6"><b>Keterangan : ' . $row->ket . '</b></td>

      </tr>';

      $id = $row->no;
    }



    $tot = $row->qty * $row->qty;

    $html .= '

    <tr>

    <td class="text-right">' . $row->MrNm . '</td>

    <td>' . $row->PdANo . '</td>

    <td >' . $row->PdNm . '</td>

    <td>' . $row->qty . '</td>

    <td>' . $row->PdSat . '</td>

    <td>' . $row->PdSeri . '</td>

    </tr>';
  }



  $html .= '</tbody></table>';

  $this->render($html);
}
function mutasi2($page = null)
{
  $html = "";
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
  $tgl1 = tgl_convert($this->input->get("tgl1"));
  $tgl2 = tgl_convert($this->input->get("tgl2"));
  $merk = $this->input->get("ckmerk");
  $mrano = $this->input->get("mrano");
  $produk = $this->input->get("ckproduk");
  $pdano = $this->input->get("pdano");
  $gudang = $this->input->get("cek_gudang");
  $gdano = $this->input->get("gdano");
  $gudang2 = $this->input->get("cek_gudang2");
  $gdano2 = $this->input->get("gdano2");
  $usr = $this->input->get("cek_user");
  $usrano = $this->input->get("usrano");
  $kategori = $this->input->get("kategori");
  $ktgano = $this->input->get("ktgano");
  $jenis = $this->input->get("jenis");
  $JnsAno = $this->input->get("jnsano");
  $st_sttsprod = $this->input->get("st_sttsprod");
  $pdorder = $this->input->get("pdorder");

  $tgl  = '<b class="span2"> Tanggal : ' . tgl($tgl1) . ' S/D ' . tgl($tgl2) . '</b><br>';

  $html .= '
  <div class="kiri">
  <h3 class="span1"><b>MUTASI BARANG</b></h3>
  ' . $tgl . '
  </div>
  <div class="right">
  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>
  <h5 class="red span1">' . getconfig("kota") . '</h5>
  </div>
  <table class="tabel" id="tabel_excel">
  <thead>
  <tr class="garis-atas garis-bawah">
  <td><b>Merk</b></td>
  <td><b>Kode Produk</b></td>
  <td><b>Nama Produk</b></td>
  <td><b>Qty </b></td>
  <td><b>Satuan </b></td>
  <td><b>Seri</b></td>
  </tr>
  </thead>
  <tbody>';

  $kondisi = " AND ";
  if ($produk != "ALL") {
    $kondisi .= "c.PdANo='" . $pdano . "' AND ";
  }

  if ($merk != "ALL") {
    $kondisi .= "c.MrANo='" . $mrano . "' AND ";
  }

  if ($kategori != "ALL") {
    $kondisi .= "g.KtgANo='" . $ktgano . "' AND ";
  }

  if ($jenis != "ALL") {
    $kondisi .= "g.JnsAno='" . $JnsAno . "' AND ";
  }

  if ($gudang != "ALL") {
    $kondisi .= "a.GdANo1='" . $gdano . "' AND ";
  }

  if ($gudang2 != "ALL") {
    $kondisi .= "a.GdANo2='" . $gdano2 . "' AND ";
  }

  if ($usr != "ALL") {
    $kondisi .= "a.MuLsUsr='" . $usrano . "' AND ";
  }

  if ($st_sttsprod != "ALL") {
    $kondisi .= "c.PdKonsy='" . $st_sttsprod . "' AND ";
  }

  $kondisi .= " TRUE";

  if ($pdorder == "kode") {
    $order = "b.PdANo";
  } elseif ($pdorder == "PdANo") {
    $order = "c.PdNm";
  } else {
    $order = "a.MuTgl";
  }

  $q = "SELECT a.MuKet ket,a.MuANo no,a.MuTgl tgl,d.MrNm,c.PdANo,c.PdNm,b.DMuQty qty,c.PdSat,
  b.PdSeri,e.GdKd GdKd1,f.GdKd GdKd2
  FROM trmutasi a left join detmutasi b on a.MuANo=b.MuANo
  LEFT JOIN msgud e on a.GdANo1=e.GdANo
  LEFT JOIN msgud f on f.GdANo=a.GdANo2
  LEFT JOIN msprod c ON c.PdANo=b.PdANo
  left join msjnsprod g on g.JnsAno=c.JnsAno
  LEFT JOIN msmerk d ON d.MrANo=c.MrANo
  where a.MuTgl BETWEEN '$tgl1' and '$tgl2'
  $kondisi
  order by a.MuANo asc, $order asc";

  $data = $this->db->query($q)->result();

  $id = '';
  $qty = 0;
  $hpp = 0;
  $pen = 0;

  for ($i = 0; $i < count($data); $i++) {
    $row = $data[$i];
    if ($id != $row->no) {
      $html .= '
      <tr class="garis-atas">
      <td colspan="6"><b>' . $row->no . ' &nbsp;&nbsp; Tanggal: ' . ($row->tgl) . ' &nbsp;&nbsp; Gudang Sumber : ' . $row->GdKd1 . '
      &nbsp;&nbsp; Gudang Tujuan : ' . $row->GdKd2 . '</b></td>
      </tr>
      <tr">
      <td colspan="6"><b>Keterangan : ' . $row->ket . '</b></td>
      </tr>';

      $id = $row->no;
    }

    $tot = $row->qty * $row->qty;
    $html .= '
    <tr>
    <td class="text-right">' . $row->MrNm . '</td>
    <td>' . $row->PdANo . '</td>
    <td >' . $row->PdNm . '</td>
    <td>' . $row->qty . '</td>
    <td>' . $row->PdSat . '</td>
    <td>' . $row->PdSeri . '</td>
    </tr>';
  }

  $html .= '</tbody></table>';
  $this->render($html);
}



function penerimaan_barang($page = null)

{ {

  $html = "";



  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $tglbm = tgl_convert($this->input->get("tglbm"));

  $tglbm2 = tgl_convert($this->input->get("tglbm2"));

  $tglrj = tgl_convert($this->input->get("tglrj"));

  $tglrj2 = tgl_convert($this->input->get("tglrj2"));

  $sttglbm1 = tgl_convert($this->input->get("sttglbm1"));

  $sttglbm2 = tgl_convert($this->input->get("sttglbm2"));

  $refbm = $this->input->get("refbm");

  $refrj = $this->input->get("refrj");

  $sttglbm = $this->input->get("sttglbm");

  $sttglrj = $this->input->get("sttglrj");

  $merk = $this->input->get("ckmerk");

  $mrano = $this->input->get("mrano");

  $produk = $this->input->get("ckproduk");

  $pdano = $this->input->get("pdano");

  $gudang = $this->input->get("cek_gudang");

  $gdano = $this->input->get("gdano");

  $supplier = $this->input->get("cek_sup");

  $spano = $this->input->get("spano");

  $pdkonsy = $this->input->get("st_sttsprod");

  $usr = $this->input->get("cek_user");

  $usrano = $this->input->get("usrano");

  $refb = $refbm == "YA" ? "BM" : "";

  $refr = $refrj == "YA" ? ",Retur Jual" : "";



  $html .= '

  <div class="kiri">

  <h3 class="span1"><b>PENERIMAAN BARANG</b></h3>

  <b class="span2">Transaksi : [' . $refb . ' ' . $refr . ']</b><br>

  <b class="span2">Tanggal BM : ' . tgl($tglbm) . ' S/D ' . tgl($tglbm2) . '</b><br>

  <b class="span2">Tanggal RJ : ' . tgl($tglrj) . ' S/D ' . tgl($tglrj2) . '</b><br>

  <b class="span2">RJ, Tgl BM : ' . $sttglbm . ' ,' . tgl($sttglbm1) . ' S/D ' . tgl($sttglbm2) . '</b><br>

  <b class="span2">Produk : ' . $produk . '</b><br>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">Gudang : ' . $gudang . '</b><br>

  <b class="span2">User : ' . $usr . '</b><br>

  </div>

  <div class="right">

  <h4 span1 font14">' . getconfig("nmpt") . '</h4>

  <h5 span1">' . getconfig("kota") . '</h5>

  </div>



  <table class="tabel" id="tabel_excel">

  <thead>

  <tr class="garis-atas garis-bawah">

  <td><b>Merk</b></td>

  <td><b>Kode Produk</b></td>

  <td><b>Nama Produk</b></td>

  <td><b>Qty </b></td>

  <td><b>Satuan </b></td>

  <td><b>Seri</b></td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = " WHERE ";

  if ($produk != "ALL") {

    $kondisi .= "PdANo='" . $pdano . "' AND ";
  }

  if ($merk != "ALL") {

    $kondisi .= "MrANo='" . $mrano . "' AND ";
  }

  if ($gudang != "ALL") {

    $kondisi .= "GdANo='" . $gdano . "' AND ";
  }

  if ($usr != "ALL") {

    $kondisi .= "usr='" . $usrano . "' AND ";
  }

  if ($supplier != "ALL") {

    $kondisi .= "sup='" . $spano . "' AND ";
  }

  if ($pdkonsy != "ALL") {

    $kondisi .= "PdKonsy='" . $pdkonsy . "' AND ";
  }

  $kondisi .= " TRUE";



  if ($sttglbm == "YA") {

    $sttglbm = "and a.RJTglBM BETWEEN '$sttglbm1' and '$sttglbm2'";
  } else {

    $sttglbm = "";
  }

  if ($sttglrj == "YA") {

    $sttglrj = "and a.RJTgl BETWEEN '$tglrj' and '$tglrj2'";
  } else {

    $sttglrj = "";
  }

  $union = "";

  if ($refbm == "YA") {

    $qrefbm = "SELECT p.BMLsUsr usr,concat('Suplier : ',c.SpANo) sup,m.MrNm,p.BMANo no,p.BMTgl tgl,p.GdANo,p.BMKet ket,g.GdKd,b.PdNm,b.pdsat,d.PdANo,d.PdSeri,d.DBMQty qty,b.MrANo, b.PdKonsy

    FROM trbmrefpo p

    LEFT JOIN detbmrefpo d ON p.BMANo=d.BMANo

    left join trpo c on c.POANo=left(p.BMANo,15)

    LEFT JOIN msprod b ON d.PdANo=b.PdANo

    left join msmerk m on m.MrANo=b.MrANo

    LEFT JOIN msgud g ON g.GdANo=p.GdANo

    where p.BMTgl BETWEEN '$tglbm' and '$tglbm2'";

    $union  = "UNION ALL";
  } else {

    $qrefbm = "";
  }



  if ($refrj == "YA") {

    $qrefrj = "$union SELECT a.RJLsUsr usr,'' sup,m.MrNm,a.RJANo no,concat(a.RJTgl , ' Tanggal BM ', a.RJTglBM) tgl,a.GdANo,a.RJKet ket,g.GdKd,c.PdNm,c.pdsat,b.PdANo,b.PdSeri,b.DRJQty qty,c.MrANo, c.PdKonsy

    from trretj a left join detretj b on a.RJANo=b.RJANo

    left JOIN msprod c on c.PdANo=b.PdANo

    left join msmerk m on m.MrANo=c.MrANo

    LEFT JOIN msgud g ON g.GdANo=a.GdANo

    where a.RJTgl<>''

    $sttglrj

    $sttglbm

    ";
  } else {

    $qrefrj = "";
  }



  $q = "SELECT * from ($qrefbm $qrefrj) a $kondisi";



  $data = $this->db->query($q)->result();

  $id = '';
  $qty = 0;
  $hpp = 0;
  $pen = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($id != $row->no) {

      $html .= '

      <tr class="garis-atas">

      <td colspan="6"><b>' . $row->no . ' &nbsp;&nbsp; Tanggal: ' . ($row->tgl) . ' &nbsp;&nbsp; Gudang : ' . $row->GdKd . ' &nbsp;&nbsp; ' . $row->sup . '</b></td>

      </tr>

      <tr">

      <td colspan="6"><b>Keterangan : ' . $row->ket . '</b></td>

      </tr>';

      $id = $row->no;
    }



    $tot = $row->qty * $row->qty;

    $html .= '

    <tr>

    <td class="text-right">' . $row->MrNm . '</td>

    <td>' . $row->PdANo . '</td>

    <td >' . $row->PdNm . '</td>

    <td>' . $row->qty . '</td>

    <td>' . $row->pdsat . '</td>

    <td>' . $row->PdSeri . '</td>

    </tr>';
  }





  $html .= '</tbody></table>';

  $this->render($html);
}
}





function pengiriman_so($page = null)

{

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $csano = $this->input->get("csano");

  $cekcust = $this->input->get("cek_cus");

  $st_kirim = $this->input->get("st_kirim");

  $st_lns = $this->input->get("st_lns");

  $st_fln = $this->input->get("st_fln");

  $cek_tglfnl = $this->input->get("cek_tglfnl");

  $tgl_fnl1 = tgl_convert($this->input->get("tgl_fnl1"));

  $tgl_fnl2  = tgl_convert($this->input->get("tgl_fnl2"));

  $tglso1 = tgl_convert($this->input->get("tglso1"));

  $tglso2  = tgl_convert($this->input->get("tglso2"));

  $mrano = $this->input->get("mrano");

  $merk = $this->input->get("ckmerk");

  $sales = $this->input->get("cek_sales");

  $saano = $this->input->get("saano");

  $pdano = $this->input->get("pdano");

  $jnssod = $this->input->get("jnssod");

  $jnssok = $this->input->get("jnssok");

  $jnssoc = $this->input->get("jnssoc");

  $ckproduk = $this->input->get("ckproduk");

  $st_namaproduk = $this->input->get("st_namaproduk");



  $fnl = $cek_tglfnl == "YA" ? "Tanggal Finalize : " . tgl($tgl_fnl1) . " s/d " . tgl($tgl_fnl2) . " " : "Tanggal Finalize : TIDAK";

  $st_krm = $st_kirim == "all" ? "Status Kirim : Semua Kondisi" : "Status Kirim : " . $st_kirim;



  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan="9">

  <div class="kiri">

  <h3 class="span1 font18"><b>STATUS PENGIRIMAN SO</b></h3>

  </div>

  <div class="right">

  <h4 class="red span1 font18">' . getconfig("nmpt") . '</h4>

  <b class="red span1">' . getconfig("kota") . '</b>

  </div>

  </td>

  </tr>

  <tr>

  <td colspan="9">

  <div class="kiri" style="width:30%">

  <b class="span2">SO Tanggal : ' . tgl($tglso1) . ' S/D ' . tgl($tglso2) . '</b><br>

  <b class="span2">Finalize : ' . $st_fln . '</b><br>

  <b class="span2">' . $fnl . '</b><br>

  <b class="span2"> ' . $st_krm . '</b><br>

  <b class="span2">Lunas : ' . $st_lns . '</b><br>

  <b class="span2">Customer : ' . $cekcust . '</b><br>

  </div>

  <div class="kiri">

  <b class="span2">Sales : ' . $cekcust . '</b><br>

  <b class="span2">Produk : ' . ($ckproduk == "ALL" ? $ckproduk : $pdano) . '</b><br>

  <b class="span2">Kategori : ' . $cekcust . '</b><br>

  <b class="span2">Status Produk : ' . $cekcust . '</b><br>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">Jenis SO : ' . ($jnssok != "" ? "SO-K, " : "") . ($jnssod != "" ? "SO-D, " : "") . ($jnssoc != "" ? "SO-C" : "") . '</b><br>

  </div>

  </td>

  </tr>

  <tr class="garis-atas garis-bawah">

  <td><b>Merk</b></td>

  <td><b>No Produk</b></td>

  <td><b>Nama Produk</b></td>

  <td class="center" width="50"><b>Qty SO</b></td>

  <td class="center" width="50"><b>Sdh DO</b></td>

  <td class="center" width="50"><b>Sdh BK</b></td>

  <td class="center" width="50"><b>Sdh PO</b></td>

  <td class="center" width="50"><b>Sdh BL</b></td>

  <td class="center" width="50"><b>Qty<br>Blm Krm</b></td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "WHERE ";
  $having = "";

  if ($cekcust != "ALL") {

    $kondisi .= "CsANo='" . $csano . "' AND ";
  }

  if ($st_lns == "Ya") {

    $kondisi .= "IF(SOValue <= SOTotByr, 'L','B') ='L' AND ";
  } else if ($st_lns == "Tidak") {

    $kondisi .= "IF(SOValue <= SOTotByr, 'L','B') ='B' AND ";
  }

  if ($st_fln == "Ya") {

    $kondisi .= "IF(SOTglFnlz='', '0','1') ='1' AND ";
  } else if ($st_fln == "Tidak") {

    $kondisi .= "IF(SOTglFnlz='', '0','1') ='0' AND ";
  }

  if ($cek_tglfnl == "YA") {

    $kondisi .= "SOTglFnlz between '" . $tgl_fnl1 . "' AND '" . $tgl_fnl2 . "' AND ";
  }

  if ($merk != "ALL") {

    $kondisi .= "MrANo='" . $mrano . "' AND ";
  }

  if ($ckproduk != "ALL") {

    $kondisi .= "PdANo='" . $pdano . "' AND ";
  }

  if (trim($st_namaproduk) != "") {

    $kondisi .= "PdNm LIKE '%" . trim($st_namaproduk) . "%' AND ";
  }



  if ($st_kirim == "Belum ada Pengiriman sama sekali") {

    $having .= "having(qty_do+ps = 0)";
  } else if ($st_kirim == "Pengiriman belum lengkap") {

    $having .= "having(qty_do+ps = 0 OR (qty_blmkrm<qty AND qty_blmkrm>0))";
  } else if ($st_kirim == "Pengiriman Sudah Lengkap") {

    $having .= "having(qty_blmkrm=0)";
  } else {

    $having .= "";
  }

  $kondisi .= "('" . $jnssok . $jnssod . $jnssoc . "' LIKE CONCAT('%',a.SOTipe,'%'))";



  $q = "SELECT a.SOANo, a.SOSales, a.SOTgl, a.SOTipe, a.SOTglFnlz, a.CsANo, a.SOCsNm, a.SoAlmt, a.MrANo, a.MrNm, a.SOKet, a.SOTotByr, a.SOValue, a.PdANo, a.PdNm, SUM(DISTINCTROW qty) qty, SUM(qty_do) qty_do, SUM(bk) bk, SUM(ps) ps, SUM(bl) bl, SUM(DISTINCTROW qty)-SUM(qty_do)-SUM(ps) qty_blmkrm

  FROM (

    SELECT a.SOANo, a.SOSales, a.SOTipe, a.SOTgl, a.SOTglFnlz, a.CsANo, a.SOCsNm, a.SoAlmt, f.MrANo, d.mrnm, a.SOKet, a.SOTotByr, a.SOValue, b.PdANo, f.PdNm, 

    (b.DSOQty) qty, IFNULL(c.DDOQty,0) qty_do, IF(DOTglBK<>'',c.DDOQty,0) bk, 0 ps, 0 bl

    FROM trso a

    LEFT join detso b on b.SOANo=a.SOANo

    LEFT JOIN detdo c on left(c.DOANo,15)=a.SOANo and b.PdANo=c.PdANo and b.DSOSeq=c.DDOSeq

    LEFT JOIN trdo e ON e.DOANo=c.DOANo

    LEFT join msprod f on f.PdANo=b.PdANo

    LEFT join msmerk d on d.MrANo=f.MrANo

    WHERE a.SOTgl BETWEEN '$tglso1' AND '$tglso2'

    UNION ALL

    SELECT a.SOANo, a.SOSales, a.SOTipe, a.SOTgl, a.SOTglFnlz, a.CsANo, a.SOCsNm, a.SoAlmt, f.MrANo, d.mrnm, a.SOKet, a.SOTotByr, a.SOValue, b.PdANo, f.PdNm, 0 qty, 0 qty_kirim, 0 bk, IFNULL(c.Dpoqty,0) ps, IFNULL(e.DBLQty,0) bl

    FROM trso a

    LEFT join detso b on b.SOANo=a.SOANo

    LEFT JOIN detporefso c on left(c.psano,15)=a.SOANo and b.PdANo=c.PdANo and b.DSOSeq=c.DPSSeq

    LEFT JOIN detbl e ON e.BLANo=c.PSANo AND e.PdANo=c.PdANo AND e.DBLSeq=c.DPSSeq

    LEFT join msprod f on f.PdANo=b.PdANo

    LEFT join msmerk d on d.MrANo=f.MrANo

    WHERE a.SOTgl BETWEEN '$tglso1' AND '$tglso2' AND c.Dpoqty IS NOT NULL

    ) a

  $kondisi

  GROUP BY a.soano, a.pdano

  $having

  ORDER BY a.soano, a.pdano";



  $data = $this->db->query($q)->result();

  $id = '';
  $qty = 0;
  $hpp = 0;
  $pen = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($id != $row->SOANo) {

      $lns = $row->SOValue == $row->SOTotByr ? "LUNAS" : "&emsp;&emsp;&emsp;&ensp;";

      $fnlz = $row->SOTglFnlz != "" ? tgl($row->SOTglFnlz) : "&emsp;&emsp;&emsp;&emsp;&emsp;";

      $html .= '

      <tr class="garis-atas" style="background:#eee">

      <td colspan="9" style="padding:0">

      <table class="tabel">

      <tr>

      <td width="20"><b>' . $row->SOTipe . '</b></td>

      <td width="120"><b>' . $row->SOANo . '</b></td>

      <td width="100">Tgl : <b>' . tgl($row->SOTgl) . '</b></td>

      <td width="60"><b style="color:red">' . $lns . '</b></td>

      <td width="190">Finalize : <b style="color:red">' . $fnlz . '</b></td>

      <td>Sales : <b>' . $row->SOSales . '</b></td>

      </tr>

      <tr>

      <td colspan="3">Cust : ' . $row->CsANo . '-' . $row->SOCsNm . '</td>

      <td colspan="2">Alamat : ' . substr($row->SoAlmt, 0, 30) . '</td>

      <td colspan="1">Ket : ' . $row->SOKet . '</td>

      </tr>

      </table>

      </td>

      </tr>';

      $id = $row->SOANo;
    }



    $html .= '

    <tr>

    <td>' . $row->MrNm . '</td>

    <td>' . $row->PdANo . '</td>

    <td>' . substr($row->PdNm, 0, 40) . '</td>

    <td class="right">' . $row->qty . '</td>

    <td class="right">' . $row->qty_do . '</td>

    <td class="right">' . $row->bk . '</td>

    <td class="right">' . $row->ps . '</td>

    <td class="right">' . $row->bl . '</td>

    <td class="right">' . $row->qty_blmkrm . '</td>

    </tr>';
  }



  $html .= '</tbody></table>';

  $print = '<html><head><title></title><style type="text/css">';

  $print .= 'body,td,th{margin:0mm;font-family:Arial, Helvetica, sans-serif;font-size:11px;color:#000000}header{display:none;}footer{display:none;}';

  $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 50%;float:left;}.divright{width: 50%;float: right;text-align:right;}.font10{font-size:10px;}.font14{font-size:14px;}.font16{font-size:16px;font-weight:bold;}.font18{font-size:18px;font-weight:bold;}.right{text-align:right}.center{text-align:center} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

  $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

  $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

  $print .= 'td{padding:3px;}';

  $print .= '</style></head><body>';

  $print .= $html;

  $print .= '</body></html>';

  echo $print;
}



function rekap_pengiriman_so($page = null)

{ {

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $csano = $this->input->get("csano");

  $cekcust = $this->input->get("cek_cus");

  $st_kirim = $this->input->get("st_kirim");

  $st_lns = $this->input->get("st_lns");

  $st_fln = $this->input->get("st_fln");

  $cek_tglfnl = $this->input->get("cek_tglfnl");

  $tgl_fnl1 = tgl_convert($this->input->get("fnltgl1"));

  $tgl_fnl2  = tgl_convert($this->input->get("fnltgl2"));

  $tglso1 = tgl_convert($this->input->get("tglso1"));

  $tglso2  = tgl_convert($this->input->get("tglso2"));

  $krmdo = $this->input->get("krmdo");

  $krmpo = $this->input->get("krmpo");

  $jnssok = $this->input->get("jnssok");

  $jnssod = $this->input->get("jnssod");

  $jnssoc = $this->input->get("jnssoc");



  $fnl = $cek_tglfnl == "YA" ? 'Tanggal Finalize : ' . tgl($tgl_fnl1) . ' s/d ' . tgl($tgl_fnl2) . '' : 'Tanggal Finalize : TIDAK';

  $st_krm = $st_kirim == "all" ? "Status Kirim : Semua Kondisi" : "Status Kirim : " . $st_kirim;



  $html .= '

  <div class="kiri">

  <h4 class="span1"><b>REKAP JENIS PENGIRIMAN SO</b></h4>

  <b class="span2">Tanggal : ' . tgl($tglso1) . ' S/D ' . tgl($tglso2) . '</b><br>

  <b class="span2">' . $fnl . '</b><br>

  <b class="span2">' . $st_krm . '</b><br>

  <b class="span2">Finalize : ' . $st_fln . '</b><br>

  </div>

  <div class="right">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  </div>



  <table class="tabel" id="tabel_excel">

  <thead>

  <tr class="garis-atas garis-bawah">

  <td><b>Tanggal SO</b></td>

  <td><b>Jenis SO</b></td>

  <td><b>Kode Pengiriman </b></td>

  <td><b>Customer </b></td>

  <td><b>Sales</b></td>

  <td><b>jenis Kirim</b></td>

  <td><b>Tgl Kirim</b></td>

  <td><b>Tgl Finalize</b></td>

  <td><b>Status Lunas</b></td>

  </tr>

  </thead>

  <tbody>';



  $kondisi = "AND ";
  $having = "";

  if ($cekcust != "ALL") {

    $kondisi .= "c.CsANo='" . $csano . "' AND ";
  }

  if ($st_lns == "Ya") {

    $kondisi .= "lns ='Y' AND ";
  } else if ($st_lns == "Tidak") {

    $kondisi .= "lns ='N' AND ";
  }

  if ($st_fln == "Ya") {

    $kondisi .= "IF(SOTglFnlz='', '0','1') ='1' AND ";
  } else if ($st_fln == "Tidak") {

    $kondisi .= "IF(SOTglFnlz='', '0','1') ='0' AND ";
  }



  if ($cek_tglfnl == "true") {

    $kondisi .= "t.SOTglFnlz between '" . $tgl_fnl1 . "' AND '" . $tgl_fnl2 . "' AND ";
  }



  $kondisi .= " TRUE";



  $kirim = $this->db->query("SELECT * from (

    SELECT c.SOTgl,c.SOTipe,a.DOANo,'DO' jns,c.CsANo,c.SOCsNm,c.SOSales,a.DOTgl,c.SOTglFnlz,IF(c.SOValue <= c.SOTotByr, 'Y','N') lns

    FROM trdo a

    LEFT JOIN detdo b on a.DOANo=b.DOANo

    LEFT JOIN trso c on left(a.DOANo,15)=c.SOANo

    WHERE a.DOTgl BETWEEN '" . $tglso1 . "' and '" . $tglso2 . "'

    UNION ALL

    select c.SOTgl,c.SOTipe,a.PSANo,'PO' jns,c.CsANo,c.SOCsNm,c.SOSales,a.POTgl,c.SOTglFnlz,IF(c.SOValue <= c.SOTotByr, 'Y','N') lns

    from trporefso a

    LEFT JOIN detporefso b on a.PSANo=b.PSANo

    LEFT JOIN trso c on left(a.PSANo,15)=c.SOANo

    WHERE a.POTgl BETWEEN '" . $tglso1 . "' AND '" . $tglso2 . "'

    ) a

    where (jns='" . $krmdo . "' OR jns='" . $krmpo . "')

    and (SOTipe='" . $jnssok . "' or SOTipe='" . $jnssod . "' or SOTipe='" . $jnssoc . "')

    $kondisi



    GROUP BY DOANo")->result();



  foreach ($kirim as $data) {

    $html .= '

    <tr>

    <td>' . $data->SOTgl . '</td>

    <td>' . $data->SOTipe . '</td>

    <td nowrap>' . $data->DOANo . '</td>

    <td>' . $data->SOCsNm . '</td>

    <td>' . $data->SOSales . '</td>

    <td>' . $data->jns . '</td>

    <td>' . $data->DOTgl . '</td>

    <td>' . $data->SOTglFnlz . '</td>

    <td>' . $data->lns . '</td>

    </tr>';
  }

  $html .= '

  </tbody>

  </table>';

  $html .= '</tbody></table>';



  $this->render($html);
}
}



function posisi_stok_merk()

{

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $produk = $this->input->get("ckproduk");

  $PdANo = $this->input->get("pdano");

  $merk = $this->input->get("ckmerk");

  $MrANo = $this->input->get("mrano");

  $tgl1 = tgl_convert($this->input->get("tgl1"));

  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $suplier = $this->input->get("cek_sup");

  $SpANo = $this->input->get("spano");

  $gudang = $this->input->get("cek_gudang");

  $gdano = $this->input->get("gdano");

  $jenis = $this->input->get("cek_jns");

  $JnsAno = $this->input->get("jnsano");

  $pdseri = $this->input->get("pdseri");

  $stts = $this->input->get("st_sttsprod");

  $stok = $this->input->get("stok");

  $order = $this->input->get("pdorder");

  $cekharga = $this->input->get("cekharga");

  $kategori = $this->input->get("kategori");

  $KtgANo = $this->input->get("ktgano");

  $namaproduk = $this->input->get("namaproduk");

  $qtymulai = $this->input->get("qtymulai");

  $qtysampai = $this->input->get("qtysampai");

  $ktgano_div = $this->input->get("ktgano_div");



  $html .= '

  <div class="kiri">

  <h3 class="span1"><b>POSISI STOK MERK</b></h3>

  <b class="span2">Periode : ' . tgl($tgl1) . ' S/D ' . tgl($tgl2) . '</b><br>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">Supplier : ' . $suplier . '</b><br>

  <b class="span2">Gudang : ' . $gudang . '</b><br>

  <b class="span2">Jenis : ' . $jenis . '</b><br>

  <b class="span2">Produk : ' . $produk . '</b><br>

  <b class="span2">Division : ' . $ktgano_div . '</b><br>

  <b class="span2">Seri : ' . $pdseri . '</b><br>

  <b class="span2">. : ' . $stts . '</b><br>

  <b class="span2">Qty Stok : ' . $stok . ' ' . $qtymulai . ' - ' . $qtysampai . '</b><br>

  </div>

  <div class="right">

  <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

  <b class="red span1">' . getconfig("kota") . '</b>

  </div>



  <table class="tabel" id="tabel_excel">

  <thead>

  <tr class="garis-atas garis-bawah">

  <td><b>Kode Produk</b></td>

  <td><b>Nama Produk</b></td>

  <td><b>Seri</b></td>

  <td><b>Gudang </b></td>

  <td><b>Awal</b></td>

  <td><b>Masuk</b></td>

  <td><b>Keluar</b></td>

  <td><b>Stok</b></td>';

  if ($cekharga == "YA") {

    $html .= '<td><b>Total</b></td>';
  }

  $html .= '<td><b>Keterangan</b></td>

  </tr>

  </thead>

  <tbody>';

  $kondisi = " AND ";

  if ($produk != "ALL") {

    $kondisi .= "d.PdANo='" . $PdANo . "' AND ";
  }

  if ($merk != "ALL") {

    $kondisi .= "d.MrANo='" . $MrANo . "' AND ";
  }

  if ($suplier != "ALL") {

    $kondisi .= "d.SpANo='" . $SpANo . "' AND ";
  }

  if ($gudang != "ALL") {

    $kondisi .= "a.GdANo='" . $gdano . "' AND ";
  }

  if ($pdseri != "") {

    $kondisi .= "a.PdSeri='" . $pdseri . "' AND ";
  }

  if ($jenis != "ALL") {

    $kondisi .= "d.JnsAno='" . $JnsAno . "' AND ";
  }

    /*if ($kategori!="ALL") {

  $kondisi .= "g.KtgANo='".$KtgANo."' AND ";

}*/

if ($kategori != "ALL") {
  if ($ktgano_div != "ALL") {
    $kondisi .= "mk.KtgANo='" . $ktgano_div . "' AND ";
  } else {
    $kondisi .= "g.KtgANo='" . $KtgANo . "' AND ";
  }
}


if ($stts != "ALL") {

  $kondisi .= "d.PdKonsy='" . $stts . "' AND ";
}

if ($qtysampai != "" && $qtymulai != "") {

  $kondisi .= "(awal+masuk)-keluar between '" . $qtymulai . "' AND '" . $qtysampai . "' AND";
}







if ($stok != "ALL" && $stok != "Qty Mulai Dari" && $stok != "Kurang Dari Min. Stok") {

  $kondisi .= "(awal+masuk)-keluar $stok AND ";
}

if ($namaproduk != "") {

  $kondisi .= "d.PdNm like '%" . $namaproduk . "%' AND ";
}

$kondisi .= " TRUE";



if ($order == "kode") {

  $orderby = "PdANo asc";
} elseif ($order == "nama") {

  $orderby = "PdNm asc";
} elseif ($order == "gudang") {

  $orderby = "GdANo asc";
} elseif ($order == "tanggal") {

  $orderby = "tgl asc";
} else {

  $orderby = "PdANo asc";
}



$q = "SELECT d.MrANo,f.MrNm,d.PdNm,e.PdHrgBeliNet,b.tgl,a.GdANo, c.GdKd, a.PdANo, a.PdSeri, sum(awal) awal, sum(ifnull(b.masuk,0)) masuk, sum(ifnull(b.keluar,0)) keluar FROM trstok a 

LEFT JOIN (

  SELECT tgl,a.GdANo, a.PdANo, a.PdSeri, awal, SUM(ifnull(a.masuk,0)) masuk, SUM(ifnull(a.keluar,0)) keluar FROM (

    SELECT '$tgl1' tgl,a.GdANo, a.PdANo, a.PdSeri, (a.QtyAwal+a.QtyUpdate) awal, 0 masuk, 0 keluar 

    FROM trstok_2018 a

    UNION ALL

-- bmrefpo

SELECT b.BMTgl,b.GdANo, a.PdANo, a.PdSeri, 0, a.DBMQty masuk, 0 keluar FROM detbmrefpo a

INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo

UNION ALL

-- retjual

SELECT b.RJTgl,b.GdANo, a.PdANo, a.PdSeri, 0, a.DRJQty masuk, 0 keluar FROM detretj a

INNER JOIN trretj b ON a.RJANo=b.RJANo

WHERE b.RJTglBM!=''

UNION ALL

-- retjual tanpa ref

SELECT b.RJTgl,b.GdANo, a.PdANo, a.PdSeri,0, a.DRJQty masuk, 0 keluar FROM detrjtr a

INNER JOIN trrjtr b ON a.RJANo=b.RJANo

WHERE b.RJTglBM!=''

UNION ALL

-- dobk

SELECT b.DOTglBK,b.GdANo, a.PdANo, a.PdSeri,0, 0 masuk, a.DDOQty keluar FROM detdo a

INNER JOIN trdo b ON a.DOANo=b.DOANo

WHERE b.DOTglBK!=''

UNION ALL

-- bkref retur beli

SELECT b.BKTgl,b.GdANo, a.PdANo, a.PdSeri,0, 0 masuk, a.DBKQty keluar FROM detbkrefrb a

INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo

WHERE b.BKTgl!=''

UNION ALL

-- mutasi keluar

SELECT b.MuKonfTgl,b.GdANo1, a.PdANo, a.PdSeri,0, 0 masuk, a.DMuQty keluar FROM detmutasi a

INNER JOIN trmutasi b ON a.MuANo=b.MuANo

WHERE b.MuKonfTgl!=''

UNION ALL

-- mutasi masuk

SELECT b.MuKonfTgl,b.GdANo2, a.PdANo, a.PdSeri,0, a.DMuQty masuk,0 keluar FROM detmutasi a

INNER JOIN trmutasi b ON a.MuANo=b.MuANo

WHERE b.MuKonfTgl!=''

UNION ALL

-- POS

SELECT b.SOTgl,'yk06' GdANo, a.PdANo, a.PdSeri,0, 0 masuk, a.DSOQtyKrm keluar FROM detso a

INNER JOIN trso b ON a.SOANo=b.SOANo

WHERE b.SOPOS='Y' AND b.SOTglFnlz!=''

UNION ALL

-- Penyesuaian Stok

SELECT b.PyTgl, b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DPyQty masuk, 0 keluar FROM detpenystok a

INNER JOIN trpenystok b ON a.PyANo=b.PyANo

where a.DPyQty>0

UNION ALL

-- Penyesuaian Stok

SELECT b.PyTgl, b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, (a.DPyQty*-1) keluar FROM detpenystok a

INNER JOIN trpenystok b ON a.PyANo=b.PyANo

where a.DPyQty<0

UNION ALL

-- perubahan seri

SELECT CONCAT('20',LEFT(a.UsLsUpd,8)) tgl,a.GdANo1, a.PdANo, a.PdSeri1,0, 0 masuk, a.UsQty keluar FROM trubahseri a

UNION ALL

SELECT CONCAT('20',LEFT(a.UsLsUpd,8)) tgl,a.GdANo2, a.PdANo, a.PdSeri2,0, a.UsQty masuk, 0 keluar FROM trubahseri a

) a GROUP BY a.GdANo, a.PdANo, a.PdSeri

) b

ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri

LEFT JOIN msgud c ON a.GdANo=c.GdANo

LEFT JOIN msprod d on d.PdANo=a.PdANo

left JOIn msjnsprod g on g.JnsAno=d.JnsAno

LEFT JOIN msmerk f on f.MrANo=d.MrANo

LEFT JOIN mspdhrg e on e.PdANo=d.PdANo

LEFT JOIN mskategori mk on d.ktgano_new = mk.KtgANo

WHERE a.GdANo!='0000'

and b.tgl between $tgl1 and $tgl2

$kondisi

GROUP BY PdANo,PdSeri,GdANo

ORDER BY d.MrANo, $orderby";




$data = $this->db->query($q)->result();

$id = '';
0;
$total = 0;
$keluar = 0;
$masuk = 0;
$tothpp = 0;
$tot = 0;
$tmasuk = 0;
$tkeluar = 0;
$ttotal = 0;

for ($i = 0; $i < count($data); $i++) {

  $row = $data[$i];

  if ($id != $row->MrANo) {

    $html .= '

    <tr class="bg-gray garis-atas">

    <td colspan=9><b>Merk : ' . $row->MrANo . ' - ' . $row->MrNm . '</b></td>

    </tr>';

    $id = $row->MrANo;
  }

  $sisa = ($row->awal + $row->masuk) - $row->keluar;

  $html .= '

  <tr style="border-bottom:1px solid #ddd;">

  <td>' . $row->PdANo . '</td>

  <td>' . $row->PdNm . '</td>

  <td>' . $row->PdSeri . '</td>

  <td>' . $row->GdKd . '</td>

  <td>' . $row->awal . '</td>

  <td>' . $row->masuk . '</td>

  <td>' . $row->keluar . '</td>

  <td>' . $sisa . '</td>';

  if ($cekharga == "YA") {

    $html .= '<td>' . rp($row->PdHrgBeliNet * $sisa) . '</td>';
  }

  $html .= '</tr>';

  $total += $sisa;

  $masuk += $row->masuk;

  $keluar += $row->keluar;

  $tot += ($row->PdHrgBeliNet * $sisa);



  $next_id = isset($data[$i + 1]->MrANo) ? $data[$i + 1]->MrANo : "";

  if ($row->MrANo != $next_id) {

    $tothpp += $tot;

    $ttotal += $total;

    $tmasuk += $masuk;

    $tkeluar += $keluar;

    $html .= '

    <tr>

    <td></td>

    <td colspan=8 class="garis-atas"><b><b>MASUK : ' . ($masuk) . ' | KELUAR : ' . ($keluar) . ' | SISA: ' . ($total) . ' | TOTAL: ' . rp($tot) . '</b></td>';

    $html .= '</tr>';

    $total = 0;
    $keluar = 0;
    $masuk = 0;
    $tot = 0;
  }
}

$html .= '<tr>

<td>Keseluruhan : </td>

<td colspan=8 class="garis-atas"><b><b>MASUK : ' . ($tmasuk) . ' | KELUAR : ' . ($tkeluar) . ' | SISA: ' . ($ttotal) . ' | TOTAL : ' . rp($tothpp) . '</b></td>

</tr>';

    //data

$html .= '</tbody>

</table>';

$html .= '</tbody></table>';


$this->render($html);
}



function total_stok_merk()

{

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $merk = $this->input->get("ckmerk");

  $MrANo = $this->input->get("mrano");

  $pdseri = $this->input->get("pdseri");

  $stts = $this->input->get("st_sttsprod");

  $kategori = $this->input->get("kategori");

  $KtgANo = $this->input->get("ktgano");

  $ktgnm = $this->input->get("ktgnm");

  $stok = $this->input->get("stok");

  $qtymulai = $this->input->get("qtymulai");

  $qtysampai = $this->input->get("qtysampai");



  if ($qtymulai != "") {

    $lblStok = 'Qty Mulai dari ' . $qtymulai . ' - ' . $qtysampai;
  } else {

    $lblStok = $stok;
  }



  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=5>

  <div class="kiri">

  <h3 class="span1 font18"><b>TOTAL STOK MERK</b></h3>

  <b class="span2">Kategori : ' . ($kategori != "ALL" ? $ktgnm : "ALL") . '</b><br>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">. : ' . $stts . '</b><br>

  <b class="span2">Total Stok : ' . $lblStok . '</b><br>

  </div>

  <div class="right">

  <h3 class="red span1 font18">' . getconfig("nmpt") . '</h3>

  <b class="red span1">' . getconfig("kota") . '</b>

  </div>

  </td>

  </tr>

  <tr class="garis-atas garis-bawah">

  <td><b>Jenis Produk</b></td>

  <td><b>Kode Merk</b></td>

  <td><b>Merk</b></td>

  <td class="right"><b>Total Stok</b></td>

  <td>&nbsp;&nbsp;</td>';

  $html .= '

  </tr>

  </thead>

  <tbody>';



  $kondisi = "";

  if ($stts != "ALL") {

    $kondisi .= " AND b.PdKonsy='$stts' ";
  }

  if ($merk != "ALL") {

    $kondisi .= " AND c.MrANo='$MrANo' ";
  }

  if ($kategori != "ALL") {

    $kondisi .= " AND e.KtgANo='$KtgANo' ";
  }



  $having = "";

  if ($stok != "ALL") {

    if ($qtymulai != "") {

      $having .= "HAVING qty BETWEEN $qtymulai AND $qtysampai";
    } else {

      $having .= "HAVING qty $stok";
    }
  }



  $q = $this->db->query("SELECT e.KtgANo, e.KtgNm, d.JnsNm, c.MrANo, c.MrNm, b.PdKonsy, ROUND(SUM(a.QtyAwal+a.QtyUpdate),2) qty FROM trstok a

   INNER JOIN msprod b ON a.PdANo=b.PdANo

   INNER JOIN msmerk c ON c.MrANo=b.MrANo

   INNER JOIN msjnsprod d ON d.JnsANo=b.JnsANo

   INNER JOIN msktgprod e ON e.KtgANo=d.KtgANo

   WHERE a.GdANo<>'0000' $kondisi

   GROUP BY e.KtgANo, d.JnsAno, c.MrANo $having

   ORDER BY e.KtgANo ASC, d.JnsAno ASC, c.MrANo ASC

   ");



  $tmp_ktg = "";

  $tmp_jns = "";

  $data = $q->result();

  $total = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

    if ($row->KtgNm <> $tmp_ktg) {

      $html .= '<tr style="background:#eee" >

      <td colspan=5 class="font14 garis-atas"><b>KATEGORI PRODUK : ' . $row->KtgNm . '</b></td></tr>';

      $tmp_ktg = $row->KtgNm;
    }

    $total += $row->qty;

    $html .= '<tr>

    <td>' . $row->JnsNm . '</td>

    <td>' . $row->MrANo . '</td>

    <td>' . $row->MrNm . '</td>

    <td class="right">' . rp($row->qty) . '</td>

    <td>&nbsp;&nbsp;</td></tr>';

    if ($row->KtgANo != (isset($data[$i + 1]->KtgANo) ? $data[$i + 1]->KtgANo : "")) {

      $html .= '<tr style="background:#eee">

      <td colspan=3 class="font14"><b>TOTAL QTY UNTUK KATEGORI ' . $row->KtgNm . '</b></td>

      <td class="right font14"><b>' . rp($total) . '</b></td>

      <td>&nbsp;&nbsp;</td>

      </tr>';

      $total = 0;
    }
  }



  $html .= '</tbody>

  </table>';



  $this->render($html);
}



function buku_besar($excel = '')

{

  $tgl1 = tgl_convert($this->input->get('tgl1'));

  $tgl2 = tgl_convert($this->input->get('tgl2'));

  $acc = ($this->input->get('acc'));

  $acs = ($this->input->get('acs'));

  $acg = ($this->input->get('acg'));

  $cekacc = ($this->input->get('cekacc'));

  $accnm = ($this->input->get('accnm'));

  $acsnm = ($this->input->get('acsnm'));

  $acgnm = ($this->input->get('acgnm'));

  $dep = ($this->input->get('dep'));

  $usr = ($this->input->get('namauser'));

  $group = $acg != "acc" ? $acgnm : "ALL";

  $sub = $acs != "acc" ? $acsnm : "ALL";

  $acp = $acc != "acc" ? $accnm : "ALL";



  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "";

  $html .= "

  <table style='width:100%; font-size:14px;' id='tabel_excel'>

  <thead>

  <td colspan='7' style='border-bottom: 1px solid #000;'>

  <center>

  <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>

  <b class='red'>" . getconfig("kota") . "</b>

  <h2 class='span1'><strong>LAPORAN BUKU BESAR</strong></h2>

  <h3 class='span1'><strong>Tanggal: " . tgl($tgl1) . " s.d. " . tgl($tgl2) . "</strong></h3>

  </center>

  <b class='span1 abs-left'>Departement: " . $dep . "</b><br>

  <b class='span1 abs-left'>Group Akun Perkiraan: " . $group . "</b><br>

  <b class='span1 abs-left'>Sub Akun Perkiraan: " . $sub . "</b><br>

  <b class='span1 abs-left'>Akun Perkiraan: " . $acp . "</b>

  <br>

  </td>

  </thead>

  <tbody>



  <tr >

  <th style='font-size:14px; text-align:center;'>Tanggal</th>

  <th style='font-size:14px; text-align:center;'>Voucher</th>

  <th style='font-size:14px; '>Keterangan</th>

  <th style='font-size:14px; '>Dept.</th>

  <th style='font-size:14px; text-align:right;'>Debet</th>

  <th style='font-size:14px; text-align:right;'>Kredit</th>

  <th style='font-size:14px; text-align:right;'>Saldo</th>

  </tr>

  ";



  if ($cekacc == "acp") {

    $filter = "AND f.AcPKd='" . $acc . "'";
  } elseif ($cekacc == "acs") {

    $filter = "AND d.AcSKd='" . $acs . "'";
  } elseif ($cekacc == "acg") {

    $filter = "AND e.AcGKd='" . $acg . "'";
  } else {

    $filter = "";
  }



  if ($cekacc == "acp") {

    $filter_sld = "AND f.AcPKd ='" . $acc . "'";
  } elseif ($cekacc == "acs") {

    $filter_sld = "AND d.AcSKd ='" . $acs . "'";
  } elseif ($cekacc == "acg") {

    $filter_sld = "AND e.AcGKd ='" . $acg . "'";
  } else {

    $filter_sld = "";
  }



  $que = "SELECT * FROM (SELECT e.AcGKd,b.JoANo,b.JoTgl,b.JoKet,a.AcPKd,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJoSaldoD, a.DJoSaldoK FROM detjuoto a

    LEFT JOIN trjuoto b ON a.JoANo=b.JoANo

    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)

    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)

    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd

    WHERE b.JoTgl BETWEEN $tgl1 AND $tgl2

    $filter

    UNION ALL

    SELECT e.AcGKd,b.JmVouc,b.JmTgl,a.DJmKet,a.AcPKd,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJmSaldoD, a.DJmSaldoK FROM detjuman a

    LEFT JOIN trjuman b ON a.JmANo=b.JmANo

    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)

    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)

    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd

    WHERE b.JmTgl BETWEEN $tgl1 AND $tgl2

    $filter

    ) a

  ORDER BY AcGKd asc, AcSKd asc, AcPKd asc, JoTgl asc, JoANo asc";



  $data = $this->db->query($que)->result();



    // saldo awal

  $que_saldo = "SELECT SUM(d) d, SUM(k) k , (sum(d)-sum(k)) s FROM

  (SELECT f.AcPKd,SUM(a.DJoSaldoD) d, SUM(a.DJoSaldoK) k  FROM detjuoto a

    LEFT JOIN trjuoto b ON a.JoANo=b.JoANo

    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)

    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)

    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd

    WHERE b.JoTgl < '$tgl1'

    $filter_sld 

    UNION ALL

    SELECT f.AcPKd,SUM(a.DJmSaldoD) d, SUM(a.DJmSaldoK) k FROM detjuman a

    LEFT JOIN trjuman b ON a.JmANo=b.JmANo

    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)

    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)

    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd

    WHERE b.JmTgl < '$tgl1'

    $filter_sld  

  ) a";



  $saldo_sblmnya = $this->db->query($que_saldo)->row();

  $saldo = $saldo_sblmnya->d - $saldo_sblmnya->k;

  $tot_debit = $saldo_sblmnya->d;

  $tot_kredit = $saldo_sblmnya->k;

  $html .= "<tr >

  <td nowrap style='text-align:center'>" . tgl($tgl1) . "</td>

  <td nowrap style='text-align:center'></td>

  <td nowrap >Saldo Awal</td>

  <td nowrap ></td>

  <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo_sblmnya->d) . "</td>

  <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo_sblmnya->k) . "</td>

  <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo) . "</td>

  </tr>";

    // end saldo awal

  $id = '';
  $acs = '';
  $acc = '';
  $tot_debit = 0;
  $tot_kredit = 0;
  $total_debit = 0;
  $total_kredit = 0;

  for ($i = 0; $i < count($data); $i++) {

    $row = $data[$i];

      // filter group

    if ($id != $row->AcGKd) {

      $html .= "<tr>

      <td nowrap colspan=4 style='color:red'><b>Group Perkiraan : " . $row->AcGKd . " - " . $row->AcGNm . "</b></td>

      </tr>";

      $id = $row->AcGKd;
    }

      // filter sub

    if ($acs != $row->AcSKd) {

      $html .= "<tr>

      <td nowrap ></td>

      <td nowrap colspan=3 style='color:#0a0fe0'><b>Sub Akun Perkiraan : " . $row->AcSKd . " - " . $row->AcSNm . "</b></td>

      </tr>";

      $acs = $row->AcSKd;
    }

      // filter perkiraan

    if ($acc != $row->AcPKd) {

      $html .= "<tr>

      <td colspan=2 ></td>

      <td nowrap colspan=2 style='color:#ba14bb'><b>Akun Perkiraan : " . $row->AcPKd . " - " . $row->AcPNm . "</b></td>

      </tr>";

      $acc = $row->AcPKd;
    }



    $saldo += $row->DJoSaldoD;

    $saldo -= $row->DJoSaldoK;

    $tot_debit += $row->DJoSaldoD;

    $tot_kredit += $row->DJoSaldoK;



    $html .= "<tr >

    <td nowrap style='text-align:center'>" . tgl($row->JoTgl) . "</td>

    <td nowrap style='text-align:left'><b>" . $row->JoANo . "</b></td>

    <td style='width:400px'>" . $row->JoKet . "</td>

    <td nowrap ></td>

    <td nowrap style='text-align:right; padding-left:5px;'>" . rp($row->DJoSaldoD) . "</td>

    <td nowrap style='text-align:right; padding-left:5px;'>" . rp($row->DJoSaldoK) . "</td>

    <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo) . "</td>

    </tr>";



    $next_id = isset($data[$i + 1]->AcPKd) ? $data[$i + 1]->AcPKd : "";



    if ($row->AcPKd != $next_id) {

      $total_debit += $tot_debit;

      $total_kredit +=  $tot_kredit;

      $html .= "<tr class='garis-atas garis-bawah'>

      <td colspan=3 ></td>

      <td style='color:#ba14bb' ><b>TOTAL</b></td>

      <td style='color:#ba14bb;text-align:right;'><b>" . rp($tot_debit) . "</b></td>

      <td style='color:#ba14bb;text-align:right;'><b>" . rp($tot_kredit) . "</b></td>

      </tr>";

      $tot_debit = 0;
      $tot_kredit = 0;
    }
  }



  $html .= "<tr class='garis-atas garis-bawah'>

  <td style='text-align:center' colspan='4'>TOTAL KESELURUHAN</td>

  <td style='text-align:right; padding-left:5px;'>" . rp($total_debit) . "</td>

  <td style='text-align:right; padding-left:5px;'>" . rp($total_kredit) . "</td>

  <td style='text-align:right; padding-left:5px;'>" . rp($saldo) . "</td>

  </tr></tbody></table>";



  if ($excel != '') {

    header("Content-type: application/vnd-ms-excel");

    header("Content-Disposition: attachment; filename=bukubesar.xls");
  }


  $this->render($html);
}

function buku_besar2($excel = '')
{
  $tgl1 = tgl_convert($this->input->get('tgl1'));
  $tgl2 = tgl_convert($this->input->get('tgl2'));
  $acc = ($this->input->get('acc'));
  $acs = ($this->input->get('acs'));
  $acg = ($this->input->get('acg'));
  $cekacc = ($this->input->get('cekacc'));
  $accnm = ($this->input->get('accnm'));
  $acsnm = ($this->input->get('acsnm'));
  $acgnm = ($this->input->get('acgnm'));
  $dep = ($this->input->get('dep'));
  $usr = ($this->input->get('namauser'));
  $group = $acg != "acc" ? $acgnm : "ALL";
  $sub = $acs != "acc" ? $acsnm : "ALL";
  $acp = $acc != "acc" ? $accnm : "ALL";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "";
  $html .= "
  <table style='width:100%; font-size:14px;' id='tabel_excel'>
  <thead>
  <td colspan='7' style='border-bottom: 1px solid #000;'>
  <center>
  <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>
  <b class='red'>" . getconfig("kota") . "</b>
  <h2 class='span1'><strong>LAPORAN BUKU BESAR</strong></h2>
  <h3 class='span1'><strong>Tanggal: " . tgl($tgl1) . " s.d. " . tgl($tgl2) . "</strong></h3>
  </center>
  <b class='span1 abs-left'>Departement: " . $dep . "</b><br>
  <b class='span1 abs-left'>Group Akun Perkiraan: " . $group . "</b><br>
  <b class='span1 abs-left'>Sub Akun Perkiraan: " . $sub . "</b><br>
  <b class='span1 abs-left'>Akun Perkiraan: " . $acp . "</b>
  <br>
  </td>
  </thead>
  <tbody>
  <tr >
  <th style='font-size:14px; text-align:center;'>Tanggal</th>
  <th style='font-size:14px; text-align:center;'>Voucher</th>
  <th style='font-size:14px; '>Keterangan</th>
  <th style='font-size:14px; '>Dept.</th>
  <th style='font-size:14px; text-align:right;'>Debet</th>
  <th style='font-size:14px; text-align:right;'>Kredit</th>
  <th style='font-size:14px; text-align:right;'>Saldo</th>
  </tr>
  ";

  if ($cekacc == "acp") {
    $filter = "AND f.AcPKd='" . $acc . "'";
  } elseif ($cekacc == "acs") {
    $filter = "AND d.AcSKd='" . $acs . "'";
  } elseif ($cekacc == "acg") {
    $filter = "AND e.AcGKd='" . $acg . "'";
  } else {
    $filter = "";
  }

  if ($cekacc == "acp") {
    $filter_sld = "AND f.AcPKd ='" . $acc . "'";
  } elseif ($cekacc == "acs") {
    $filter_sld = "AND d.AcSKd ='" . $acs . "'";
  } elseif ($cekacc == "acg") {
    $filter_sld = "AND e.AcGKd ='" . $acg . "'";
  } else {
    $filter_sld = "";
  }

  $que = "SELECT * FROM (SELECT e.AcGKd,b.JoANo,b.JoTgl,b.JoKet,a.AcPKd,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJoSaldoD, a.DJoSaldoK 
    FROM detjuoto a
    LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
    WHERE b.JoTgl BETWEEN $tgl1 AND $tgl2
    $filter
    UNION ALL
    SELECT e.AcGKd,b.JmVouc,b.JmTgl,a.DJmKet,a.AcPKd,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJmSaldoD, a.DJmSaldoK 
    FROM detjuman a
    LEFT JOIN trjuman b ON a.JmANo=b.JmANo
    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
    WHERE b.JmTgl BETWEEN $tgl1 AND $tgl2
    $filter
    ) a
  ORDER BY AcGKd asc, AcSKd asc, AcPKd asc, JoTgl asc, JoANo asc";

  $data = $this->db->query($que)->result();

    // saldo awal
  $que_saldo = "SELECT SUM(d) d, SUM(k) k , (sum(d)-sum(k)) s FROM
  (SELECT f.AcPKd,SUM(a.DJoSaldoD) d, SUM(a.DJoSaldoK) k  FROM detjuoto a
    LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
    WHERE b.JoTgl < '$tgl1'
    $filter_sld 
    UNION ALL
    SELECT f.AcPKd,SUM(a.DJmSaldoD) d, SUM(a.DJmSaldoK) k FROM detjuman a
    LEFT JOIN trjuman b ON a.JmANo=b.JmANo
    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
    WHERE b.JmTgl < '$tgl1'
    $filter_sld  
  ) a";

  $saldo_sblmnya = $this->db->query($que_saldo)->row();
  $saldo = $saldo_sblmnya->d - $saldo_sblmnya->k;
  $tot_debit = $saldo_sblmnya->d;
  $tot_kredit = $saldo_sblmnya->k;
  $html .=
  "<tr >
  <td nowrap style='text-align:center'>" . tgl($tgl1) . "</td>
  <td nowrap style='text-align:center'></td>
  <td nowrap >Saldo Awal</td>
  <td nowrap ></td>
  <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo_sblmnya->d) . "</td>
  <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo_sblmnya->k) . "</td>
  <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo) . "</td>
  </tr>";

    // end saldo awal
  $id = '';
  $acs = '';
  $acc = '';
  $tot_debit = 0;
  $tot_kredit = 0;
  $total_debit = 0;
  $total_kredit = 0;

  for ($i = 0; $i < count($data); $i++) {
    $row = $data[$i];
      // filter group
    if ($id != $row->AcGKd) {
      $html .=
      "<tr>
      <td nowrap colspan=4 style='color:red'><b>Group Perkiraan : " . $row->AcGKd . " - " . $row->AcGNm . "</b></td>
      </tr>";
      $id = $row->AcGKd;
    }

      // filter sub
    if ($acs != $row->AcSKd) {
      $html .=
      "<tr>
      <td nowrap ></td>
      <td nowrap colspan=3 style='color:#0a0fe0'><b>Sub Akun Perkiraan : " . $row->AcSKd . " - " . $row->AcSNm . "</b></td>
      </tr>";
      $acs = $row->AcSKd;
    }

      // filter perkiraan
    if ($acc != $row->AcPKd) {
      $html .= "<tr>
      <td colspan=2 ></td>
      <td nowrap colspan=2 style='color:#ba14bb'><b>Akun Perkiraan : " . $row->AcPKd . " - " . $row->AcPNm . "</b></td>
      </tr>";
      $acc = $row->AcPKd;
    }

    $saldo += $row->DJoSaldoD;
    $saldo -= $row->DJoSaldoK;
    $tot_debit += $row->DJoSaldoD;
    $tot_kredit += $row->DJoSaldoK;

    $html .=
    "<tr >
    <td nowrap style='text-align:center'>" . tgl($row->JoTgl) . "</td>
    <td nowrap style='text-align:left'><b>" . $row->JoANo . "</b></td>
    <td style='width:400px'>" . $row->JoKet . "</td>
    <td nowrap ></td>
    <td nowrap style='text-align:right; padding-left:5px;'>" . rp($row->DJoSaldoD) . "</td>
    <td nowrap style='text-align:right; padding-left:5px;'>" . rp($row->DJoSaldoK) . "</td>
    <td nowrap style='text-align:right; padding-left:5px;'>" . rp($saldo) . "</td>
    </tr>";

    $next_id = isset($data[$i + 1]->AcPKd) ? $data[$i + 1]->AcPKd : "";

    if ($row->AcPKd != $next_id) {
      $total_debit += $tot_debit;
      $total_kredit +=  $tot_kredit;
      $html .=
      "<tr class='garis-atas garis-bawah'>
      <td colspan=3 ></td>
      <td style='color:#ba14bb' ><b>TOTAL</b></td>
      <td style='color:#ba14bb;text-align:right;'><b>" . rp($tot_debit) . "</b></td>
      <td style='color:#ba14bb;text-align:right;'><b>" . rp($tot_kredit) . "</b></td>
      </tr>";
      $tot_debit = 0;
      $tot_kredit = 0;
    }
  }

  $html .=
  "<tr class='garis-atas garis-bawah'>
  <td style='text-align:center' colspan='4'>TOTAL KESELURUHAN</td>
  <td style='text-align:right; padding-left:5px;'>" . rp($total_debit) . "</td>
  <td style='text-align:right; padding-left:5px;'>" . rp($total_kredit) . "</td>
  <td style='text-align:right; padding-left:5px;'>" . rp($saldo) . "</td>
  </tr>
  </tbody>
  </table>";

  if ($excel != '') {
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=bukubesar.xls");
  }

  $this->render($html);
}



function neraca_saldo()

{

  $bln = $this->input->get('bln');

  $thn = $this->input->get('thn');

  $acc = $this->input->get('acc');

  $acs = $this->input->get('acs');

  $acg = $this->input->get('acg');

  $cekacc = $this->input->get('cekacc');

  $usr = $this->input->get('namauser');

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "

  <table style='width:100%; font-size:14px;'>

  <tr >

  <td colspan='6' align='right'>

  <span class='span1 abs-right red'>" . getconfig("kota") . "</span>

  </td>

  </tr>

  <tr >

  <td colspan='6'>

  <center>

  <span class='span1 red font18'><strong>" . getconfig("nmpt") . "</strong></span>

  </center>

  </td>

  </tr>

  <tr >

  <td colspan='6'>

  <center>

  <span class='span1 font18'><strong>LAPORAN NERACA SALDO</strong></span>

  </center>

  </td>

  </tr>

  <tr >

  <td colspan='6'>

  <center>

  <span class='span1 font14'><strong>PERIODE: " . $bln . " " . $thn . "</strong></span>

  </center>

  </td>

  </tr>

  <tr >

  <th style='font-size:12px;border-top: 1px solid #000; text-align:center;'>Kode Akun</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:left;'>Nama Akun Perkiraan</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Saldo Awal</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Debit</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Kredit</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Saldo Akhir</th>

  </tr>

  ";

  $b = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

  $ib = array_search($bln, $b) + 1;

  $kondisi = $thn . str_pad($ib, 2, '0', STR_PAD_LEFT);



  $filter = "";

  if ($cekacc == "acp") {

    $filter .= "AND a.AcPKd like '%" . $acc . "%'";
  }
  if ($cekacc == "acs") {

    $filter .= "AND c.AcSKd='" . $acs . "'";
  }
  if ($cekacc == "acg") {

    $filter .= "AND d.AcGKd='" . $acg . "'";
  }





  $que = "SELECT c.AcSDK, a.AcPKd, a.periode, a.AcPNm,

  IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<$kondisi),0) awal,

  a.saldoD d,

  a.saldoK k,

  IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<$kondisi),0)+a.saldoD-a.saldoK s

  FROM posaccper a

  LEFT JOIN posaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) AND c.periode=" . $kondisi . "

  LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(a.AcPKd,2) and d.periode=" . $kondisi . "

  where a.periode=" . $kondisi . " $filter";

  $buku = $this->db->query($que)->result();

  $tot_saldo = 0;
  $tot_debit = 0;
  $tot_kredit = 0;
  $tot_sa = 0;

  for ($i = 0; $i < count($buku); $i++) {

    $row = $buku[$i];

    $d = $row->d;

    $k = $row->k;

    $s = $row->s;

    $tot_saldo += $s;

    $tot_debit += $d;

    $tot_kredit += $k;

    $tot_sa += ($s + $d - $k);

    $html .= "<tr >

    <td style='text-align:center'>" . $row->AcPKd . "</td>

    <td style='text-align:left'>" . $row->AcPNm . "</td>

    <td style='text-align:right; padding-left:5px;'>" . rp($row->awal) . "</td>

    <td style='text-align:right; padding-left:5px;'>" . rp($row->d) . "</td>

    <td style='text-align:right; padding-left:5px;'>" . rp($row->k) . "</td>

    <td style='text-align:right; padding-left:5px;'>" . rp($row->s) . "</td>

    </tr>";
  }

  $html .=  "<tr >

  <th style='text-align:center' colspan='2'>TOTAL</th>

  <th style='text-align:right; padding-left:5px;'>" . rp(0) . "</th>

  <th style='text-align:right; padding-left:5px;'>" . rp($tot_debit) . "</th>

  <th style='text-align:right; padding-left:5px;'>" . rp($tot_kredit) . "</th>

  <th style='text-align:right; padding-left:5px;'>" . rp($tot_saldo) . "</th>

  </tr>";

  $html .= "</table>";

  $print = '<html><head><title></title><style type="text/css">';

  $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

  $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red !important;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

  $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

  $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

  $print .= 'td{padding:3px;}';

  $print .= '</style></head><body style="padding:0.5cm">';

  $print .= $html;

  $print .= '</body></html>';

  echo $print;
}
function neraca_saldo2()
{
  $bln = $this->input->get('bln');
  $thn = $this->input->get('thn');
  $acc = $this->input->get('acc');
  $acs = $this->input->get('acs');
  $acg = $this->input->get('acg');
  $cekacc = $this->input->get('cekacc');
  $usr = $this->input->get('namauser');
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "
  <table style='width:100%; font-size:14px;'>
  <tr >
  <td colspan='6' align='right'>
  <span class='span1 abs-right red'>" . getconfig("kota") . "</span>
  </td>
  </tr>
  <tr>
  <td colspan='6'>
  <center>
  <span class='span1 red font18'><strong>" . getconfig("nmpt") . "</strong></span>
  </center>
  </td>
  </tr>
  <tr >
  <td colspan='6'>
  <center>
  <span class='span1 font18'><strong>LAPORAN NERACA SALDO</strong></span>
  </center>
  </td>
  </tr>
  <tr >
  <td colspan='6'>
  <center>
  <span class='span1 font14'><strong>PERIODE: " . $bln . " " . $thn . "</strong></span>
  </center>
  </td>
  </tr>
  <tr >
  <th style='font-size:12px;border-top: 1px solid #000; text-align:center;'>Kode Akun</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:left;'>Nama Akun Perkiraan</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Saldo Awal</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Debit</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Kredit</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Saldo Akhir</th>
  </tr>
  ";

  $b = array('Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
  $ib = array_search($bln, $b) + 1;
  $kondisi = $thn . str_pad($ib, 2, '0', STR_PAD_LEFT);

  $filter = "";
  if ($cekacc == "acp") {
    $filter .= "AND a.AcPKd like '%" . $acc . "%'";
  }
  if ($cekacc == "acs") {
    $filter .= "AND c.AcSKd='" . $acs . "'";
  }
  if ($cekacc == "acg") {
    $filter .= "AND d.AcGKd='" . $acg . "'";
  }

  $que = "SELECT c.AcSDK, a.AcPKd, a.periode, a.AcPNm,
  IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<$kondisi),0) awal,
  a.saldoD d,
  a.saldoK k,
  IFNULL((SELECT SUM(saldoD-saldoK) FROM posaccper WHERE AcPKd=a.AcPKd AND periode<$kondisi),0)+a.saldoD-a.saldoK s
  FROM posaccper a
  LEFT JOIN posaccsub c ON c.AcSKd=LEFT(a.AcPKd,5) AND c.periode=" . $kondisi . "
  LEFT JOIN posaccgrp d ON d.AcGKd=LEFT(a.AcPKd,2) and d.periode=" . $kondisi . "
  where a.periode=" . $kondisi . " $filter";

  $buku = $this->db->query($que)->result();

  $tot_saldo = 0;
  $tot_debit = 0;
  $tot_kredit = 0;
  $tot_sa = 0;

  for ($i = 0; $i < count($buku); $i++) {
    $row = $buku[$i];
    $d = $row->d;
    $k = $row->k;
    $s = $row->s;
    $tot_saldo += $s;
    $tot_debit += $d;
    $tot_kredit += $k;
    $tot_sa += ($s + $d - $k);
    $html .=
    "<tr >
    <td style='text-align:center'>" . $row->AcPKd . "</td>
    <td style='text-align:left'>" . $row->AcPNm . "</td>
    <td style='text-align:right; padding-left:5px;'>" . rp($row->awal) . "</td>
    <td style='text-align:right; padding-left:5px;'>" . rp($row->d) . "</td>
    <td style='text-align:right; padding-left:5px;'>" . rp($row->k) . "</td>
    <td style='text-align:right; padding-left:5px;'>" . rp($row->s) . "</td>
    </tr>";
  }

  $html .=
  "<tr >
  <th style='text-align:center' colspan='2'>TOTAL</th>
  <th style='text-align:right; padding-left:5px;'>" . rp(0) . "</th>
  <th style='text-align:right; padding-left:5px;'>" . rp($tot_debit) . "</th>
  <th style='text-align:right; padding-left:5px;'>" . rp($tot_kredit) . "</th>
  <th style='text-align:right; padding-left:5px;'>" . rp($tot_saldo) . "</th>
  </tr>";

  $html .= "</table>";

  $print = '<html><head><title></title><style type="text/css">';
  $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';
  $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red !important;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';
  $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';
  $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';
  $print .= 'td{padding:3px;}';
  $print .= '</style></head><body style="padding:0.5cm">';
  $print .= $html;
  $print .= '</body></html>';

  echo $print;
}



  //pembukuan 2 > jurnal

function jurnal()

{

  $tgl1 = tgl_convert($this->input->get('tgl1'));

  $tgl2 = tgl_convert($this->input->get('tgl2'));

  $acc = ($this->input->get('acc'));

  $acs = ($this->input->get('acs'));

  $acg = ($this->input->get('acg'));

  $cekacc = ($this->input->get('cekacc'));

  $accnm = ($this->input->get('accnm'));

  $acsnm = ($this->input->get('acsnm'));

  $acgnm = ($this->input->get('acgnm'));

  $dep = ($this->input->get('dep'));

  $usr = ($this->input->get('namauser'));

  $group = ($acg) != "acc" ? $acgnm : "ALL";

  $sub = ($acs) != "acc" ? $acsnm : "ALL";

  $acp = ($acc) != "acc" ? $accnm : "ALL";





  $html = "<span class='span1 abs-right red'>" . getconfig("kota") . "</span>";

  $html .= "<center>

  <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>

  <h2 class='span1'><strong>JURNAL</strong></h2>

  <b class='span1'><strong>Tanggal: " . tgl($tgl1) . " " . tgl($tgl2) . "</strong></b><br>

  <b class='span1'><strong>Group Perkiraan : " . $group . "</strong></b><br>

  <b class='span1'><strong>Sub Perkiraan : " . $sub . "</strong></b><br>

  <b class='span1'><strong>Akun Perkiraan : " . $acp . "</strong></b>

  </center>

  <br>

  <table style='width:100%; font-size:14px;'>

  <tr >

  <th style='font-size:12px;border-top: 1px solid #000; text-align:left;' colspan='2'>Akun Perkiraan</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Keterangan</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Dept.</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Debet</th>

  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Kredit</th>

  </tr>

  ";



  if ($cekacc == "acp") {

    $filter = "AND a.AcPKd='" . $acc . "'";
  } elseif ($cekacc == "acs") {

    $filter = "AND c.AcSKd='" . $acs . "'";
  } elseif ($cekacc == "acg") {

    $filter = "AND d.AcGKd='" . $acg . "'";
  } else {

    $filter = "";
  }





  $que = "SELECT a.AcPNm, b.* FROM msaccper a

  INNER JOIN

  (   SELECT a.jmano id,a.jmtgl tgl, a.jmvouc, a.jmket, a.jmjns jns, b.AcPKd, 

    b.DJmKet, b.DpKd, b.DJmSaldoD d, b.DJmSaldoK k FROM trjuman a

    LEFT JOIN detjuman b ON a.JmANo=b.JmANo

    WHERE jmtgl BETWEEN $tgl1 AND $tgl2

    UNION ALL

    SELECT a.joano id,a.jotgl tgl, '' jmvouc, a.joket jmket, 'Jurnal Otomatis' jns, b.AcPKd,

    '' DJmKet, '' DpKd, b.DJoSaldoD d, b.DJoSaldoK k FROM trjuoto a

    LEFT JOIN detjuoto b ON a.JoANo=b.JoANo

    WHERE jotgl BETWEEN $tgl1 AND $tgl2

    ) b ON a.AcPKd=b.AcPKd

  left join msaccsub c on c.AcSKd=left(a.AcPKd,5)

  left join msaccgrp d on d.AcGKd=left(a.AcPKd,2)

  " . $filter . "

  ORDER BY b.tgl ASC, b.id ASC";

  $buku = $this->db->query($que)->result();

  $id = '';
  $jum_d = 0;
  $jum_k = 0;

  for ($i = 0; $i < count($buku); $i++) {

    $row = $buku[$i];

    if ($id != $row->id) {

      if ($row->jns == 'Jurnal Otomatis') {

        $jmano = "";

        $vouch = "";
      } else {

        $jmano = " " . $row->id;

        $vouch = " Vouch: " . $row->jmvouc;
      }

      $html .= "<tr >

      <td style='text-align:left; font-size:19px'><strong>" . tgl($row->tgl) . "</strong></td>

      <td style='text-align:left; font-size:19px' colspan='5'><strong>[" . $row->jns . "]" . $jmano . $vouch . " " . $row->jmket . "</strong></td>

      </tr>";

      $id = $row->id;
    }

    $html .= "<tr >

    <td style='text-align:left; font-size:19px'>" . $row->AcPKd . "</td>

    <td style='text-align:left; font-size:19px'>" . $row->AcPNm . "</td>

    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . $row->DJmKet . "</td>

    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . $row->DpKd . "</td>

    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . rp($row->d) . "</td>

    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . rp($row->k) . "</td>

    </tr>";

    $next_id = isset($buku[$i + 1]->id) ? $buku[$i + 1]->id : "";

    $jum_d += $row->d;

    $jum_k += $row->k;

    if ($row->id != $next_id) {

      $html .= "<tr >

      <td style='text-align:left' colspan='4'></td>

      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_d) . "</strong></td>

      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_k) . "</strong></td>

      </tr>";

      $jum_d = 0;
      $jum_k = 0;
    }
  }



  $html .= "</table>";





  $this->render($html);
}

function jurnal2()
{
  $tgl1 = tgl_convert($this->input->get('tgl1'));
  $tgl2 = tgl_convert($this->input->get('tgl2'));
  $acc = ($this->input->get('acc'));
  $acs = ($this->input->get('acs'));
  $acg = ($this->input->get('acg'));
  $cekacc = ($this->input->get('cekacc'));
  $accnm = ($this->input->get('accnm'));
  $acsnm = ($this->input->get('acsnm'));
  $acgnm = ($this->input->get('acgnm'));
  $dep = ($this->input->get('dep'));
  $usr = ($this->input->get('namauser'));
  $group = ($acg) != "acc" ? $acgnm : "ALL";
  $sub = ($acs) != "acc" ? $acsnm : "ALL";
  $acp = ($acc) != "acc" ? $accnm : "ALL";

  $html = "<span class='span1 abs-right red'>" . getconfig("kota") . "</span>";
  $html .=
  "<center>
  <h2 class='span1 red'><strong>" . getconfig("nmpt") . "</strong></h2>
  <h2 class='span1'><strong>JURNAL</strong></h2>
  <b class='span1'><strong>Tanggal: " . tgl($tgl1) . " " . tgl($tgl2) . "</strong></b><br>
  <b class='span1'><strong>Group Perkiraan : " . $group . "</strong></b><br>
  <b class='span1'><strong>Sub Perkiraan : " . $sub . "</strong></b><br>
  <b class='span1'><strong>Akun Perkiraan : " . $acp . "</strong></b>
  </center>
  <br>
  <table style='width:100%; font-size:14px;'>
  <tr >
  <th style='font-size:12px;border-top: 1px solid #000; text-align:left;' colspan='2'>Akun Perkiraan</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Keterangan</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Dept.</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Debet</th>
  <th style='font-size:12px;border-top: 1px solid #000; text-align:right;'>Kredit</th>
  </tr>
  ";

  if ($cekacc == "acp") {
    $filter = "AND a.AcPKd='" . $acc . "'";
  } elseif ($cekacc == "acs") {
    $filter = "AND c.AcSKd='" . $acs . "'";
  } elseif ($cekacc == "acg") {
    $filter = "AND d.AcGKd='" . $acg . "'";
  } else {
    $filter = "";
  }

  $que = "SELECT a.AcPNm, b.* FROM msaccper a
  INNER JOIN
  (   SELECT a.jmano id,a.jmtgl tgl, a.jmvouc, a.jmket, a.jmjns jns, b.AcPKd, 
    b.DJmKet, b.DpKd, b.DJmSaldoD d, b.DJmSaldoK k FROM trjuman a
    LEFT JOIN detjuman b ON a.JmANo=b.JmANo
    WHERE jmtgl BETWEEN $tgl1 AND $tgl2
    UNION ALL
    SELECT a.joano id,a.jotgl tgl, '' jmvouc, a.joket jmket, 'Jurnal Otomatis' jns, b.AcPKd,
    '' DJmKet, '' DpKd, b.DJoSaldoD d, b.DJoSaldoK k FROM trjuoto a
    LEFT JOIN detjuoto b ON a.JoANo=b.JoANo
    WHERE jotgl BETWEEN $tgl1 AND $tgl2
    ) b ON a.AcPKd=b.AcPKd
  left join msaccsub c on c.AcSKd=left(a.AcPKd,5)
  left join msaccgrp d on d.AcGKd=left(a.AcPKd,2)
  " . $filter . "
  ORDER BY b.tgl ASC, b.id ASC";

  $buku = $this->db->query($que)->result();
  $id = '';
  $jum_d = 0;
  $jum_k = 0;

  for ($i = 0; $i < count($buku); $i++) {
    $row = $buku[$i];
    if ($id != $row->id) {
      if ($row->jns == 'Jurnal Otomatis') {
        $jmano = "";
        $vouch = "";
      } else {
        $jmano = " " . $row->id;
        $vouch = " Vouch: " . $row->jmvouc;
      }

      $html .=
      "<tr >
      <td style='text-align:left; font-size:19px'><strong>" . tgl($row->tgl) . "</strong></td>
      <td style='text-align:left; font-size:19px' colspan='5'><strong>[" . $row->jns . "]" . $jmano . $vouch . " " . $row->jmket . "</strong></td>
      </tr>";

      $id = $row->id;
    }

    $html .=
    "<tr >
    <td style='text-align:left; font-size:19px'>" . $row->AcPKd . "</td>
    <td style='text-align:left; font-size:19px'>" . $row->AcPNm . "</td>
    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . $row->DJmKet . "</td>
    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . $row->DpKd . "</td>
    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . rp($row->d) . "</td>
    <td style='text-align:right; font-size:19px; padding-left:5px;'>" . rp($row->k) . "</td>
    </tr>";

    $next_id = isset($buku[$i + 1]->id) ? $buku[$i + 1]->id : "";
    $jum_d += $row->d;
    $jum_k += $row->k;
    if ($row->id != $next_id) {
      $html .=
      "<tr >
      <td style='text-align:left' colspan='4'></td>
      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_d) . "</strong></td>
      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_k) . "</strong></td>
      </tr>";

      $jum_d = 0;
      $jum_k = 0;
    }
  }

  $html .= "</table>";

  $this->render($html);
}
function pb2_jurnal_tdk_balance()
{

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



  $html = "

  <table style='width:100%; font-size:14px;'>

  <thead>

  <tr>

  <td colspan='6'>

  <div class='kiri' style='width:50%'>

  <h3 class='span1' style='font-size:22px'><b>JURNAL</b></h3>

  <h5 class='span2'>KHUSUS JURNAL TIDAK BALANCE</h5>

  </div>

  <div class='right'>

  <h3 class='red span1 font14'>" . getconfig("nmpt") . "</h3>

  <h4 class='red span1'>" . getconfig("kota") . "</h4>

  </div>

  </td>

  </tr>

  <tr><td colspan='6' style='border-bottom: 1px solid #000; padding-top:10px;'></td></tr>

  </thead>



  <tbody>

  <tr >

  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:left;' colspan='2'>Akun Perkiraan</th>

  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:left;'>Keterangan</th>

  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:right;'>Dept.</th>

  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:right;'>Debet</th>

  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:right;'>Kredit</th>

  </tr>

  ";



  $que = "SELECT * FROM trjuman a

  INNER JOIN (

    SELECT a.JmANo, ROUND(SUM(a.DJmSaldoD),2) D, ROUND(SUM(a.DJmSaldoK),2) K, 

    IF(ROUND(SUM(a.DJmSaldoD),2)=ROUND(SUM(a.DJmSaldoK),2),'B','TB') sts 

    FROM detjuman a

    GROUP BY a.JmANo

    HAVING ROUND(SUM(a.DJmSaldoD),2)!=ROUND(SUM(a.DJmSaldoK),2) ) AS b

  ON a.JmANo=b.JmANo

  INNER JOIN detjuman c ON a.JmANo=c.JmANo

  INNER JOIN msaccper d ON c.AcPKd=d.AcPKd

  ORDER BY a.JmANo ASC";

  $buku = $this->db->query($que)->result();

  $id = '';
  $jum_d = 0;
  $jum_k = 0;

  for ($i = 0; $i < count($buku); $i++) {

    $row = $buku[$i];

    if ($id != $row->JmANo) {

      if ($row->JmJns == 'Jurnal Otomatis') {

        $jmano = "";

        $vouch = "";
      } else {

        $jmano = " " . $row->JmANo;

        $vouch = " Vouch: " . $row->JmVouc;
      }

      $html .= "<tr >

      <td style='text-align:left'><strong>" . tgl($row->JmTgl) . "</strong></td>

      <td style='text-align:left' colspan='5'><strong>[JURNAL MANUAL]" . $jmano . $vouch . " " . $row->JmKet . "</strong></td>

      </tr>";

      $id = $row->JmANo;
    }

    $html .= "<tr >

    <td style='text-align:left'>" . $row->AcPKd . "</td>

    <td style='text-align:left'>" . $row->AcPNm . "</td>

    <td style='text-align:right; padding-left:5px;' nowrap>" . substr($row->DJmKet, 0, 37) . "</td>

    <td style='text-align:right; padding-left:5px;'>" . $row->DpKd . "</td>

    <td style='text-align:right; padding-left:5px;'>" . rp($row->DJmSaldoD) . "</td>

    <td style='text-align:right; padding-left:5px;'>" . rp($row->DJmSaldoK) . "</td>

    </tr>";

    $next_id = isset($buku[$i + 1]->JmANo) ? $buku[$i + 1]->JmANo : "";

    $jum_d += $row->DJmSaldoD;

    $jum_k += $row->DJmSaldoK;

    if ($row->JmANo != $next_id) {

      $html .= "<tr >

      <td style='text-align:left' colspan='4'></td>

      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_d) . "</strong></td>

      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_k) . "</strong></td>

      </tr>";

      $jum_d = 0;
      $jum_k = 0;
    }
  }

  $html .= "</tbody></table>";





  $this->render($html);
}

function pb2_jurnal_tdk_balance2()
{
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "
  <table style='width:100%; font-size:14px;'>
  <thead>
  <tr>
  <td colspan='6'>
  <div class='kiri' style='width:50%'>
  <h3 class='span1' style='font-size:22px'><b>JURNAL</b></h3>
  <h5 class='span2'>KHUSUS JURNAL TIDAK BALANCE</h5>
  </div>
  <div class='right'>
  <h3 class='red span1 font14'>" . getconfig("nmpt") . "</h3>
  <h4 class='red span1'>" . getconfig("kota") . "</h4>
  </div>
  </td>
  </tr>
  <tr><td colspan='6' style='border-bottom: 1px solid #000; padding-top:10px;'></td></tr>
  </thead>
  <tbody>
  <tr >
  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:left;' colspan='2'>Akun Perkiraan</th>
  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:left;'>Keterangan</th>
  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:right;'>Dept.</th>
  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:right;'>Debet</th>
  <th style='font-size:12px;border-bottom: 1px solid #000; text-align:right;'>Kredit</th>
  </tr>
  ";

  $que = "SELECT * FROM trjuman a
  INNER JOIN (
    SELECT a.JmANo, ROUND(SUM(a.DJmSaldoD),2) D, ROUND(SUM(a.DJmSaldoK),2) K, 
    IF(ROUND(SUM(a.DJmSaldoD),2)=ROUND(SUM(a.DJmSaldoK),2),'B','TB') sts 
    FROM detjuman a
    GROUP BY a.JmANo
    HAVING ROUND(SUM(a.DJmSaldoD),2)!=ROUND(SUM(a.DJmSaldoK),2) ) AS b
  ON a.JmANo=b.JmANo
  INNER JOIN detjuman c ON a.JmANo=c.JmANo
  INNER JOIN msaccper d ON c.AcPKd=d.AcPKd
  ORDER BY a.JmANo ASC";

  $buku = $this->db->query($que)->result();

  $id = '';
  $jum_d = 0;
  $jum_k = 0;

  for ($i = 0; $i < count($buku); $i++) {
    $row = $buku[$i];
    if ($id != $row->JmANo) {
      if ($row->JmJns == 'Jurnal Otomatis') {
        $jmano = "";
        $vouch = "";
      } else {
        $jmano = " " . $row->JmANo;
        $vouch = " Vouch: " . $row->JmVouc;
      }

      $html .=
      "<tr >
      <td style='text-align:left'><strong>" . tgl($row->JmTgl) . "</strong></td>
      <td style='text-align:left' colspan='5'><strong>[JURNAL MANUAL]" . $jmano . $vouch . " " . $row->JmKet . "</strong></td>
      </tr>";

      $id = $row->JmANo;
    }

    $html .=
    "<tr >
    <td style='text-align:left'>" . $row->AcPKd . "</td>
    <td style='text-align:left'>" . $row->AcPNm . "</td>
    <td style='text-align:right; padding-left:5px;' nowrap>" . substr($row->DJmKet, 0, 37) . "</td>
    <td style='text-align:right; padding-left:5px;'>" . $row->DpKd . "</td>
    <td style='text-align:right; padding-left:5px;'>" . rp($row->DJmSaldoD) . "</td>
    <td style='text-align:right; padding-left:5px;'>" . rp($row->DJmSaldoK) . "</td>
    </tr>";

    $next_id = isset($buku[$i + 1]->JmANo) ? $buku[$i + 1]->JmANo : "";
    $jum_d += $row->DJmSaldoD;
    $jum_k += $row->DJmSaldoK;
    if ($row->JmANo != $next_id) {
      $html .=
      "<tr >
      <td style='text-align:left' colspan='4'></td>
      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_d) . "</strong></td>
      <td style='text-align:right; padding-left:5px; border-top:1px solid #000;'><strong>" . rp($jum_k) . "</strong></td>
      </tr>";

      $jum_d = 0;
      $jum_k = 0;
    }
  }

  $html .= "</tbody></table>";
  $this->render($html);
}



function pb2_akun_perkiraan()

{

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "

  <table style='width:100%; font-size:14px;'>

  ";

  $html .= "<thead>

  <tr>

  <td colspan='6'>

  <div class='kiri' style='width:50%;'>

  <h2 class='span1' style='font-size: 22px;'><b>DAFTAR AKUN PERKIRAAN</b></h2>

  </div>

  <div class='right'>

  <p class='span1'>[" . $user->UsrNm . ", " . date('d/m/Y H:i') . "]</p>

  <h3 class='red span1 font14'>" . getconfig("nmpt") . "</h3>

  <h4 class='red span1'>" . getconfig("kota") . "</h4>

  </div>

  </td>

  </tr>

  <tr><td colspan='6' style='border-top: 1px solid #000; padding-bottom:10px;'></td></tr>

  </thead>

  <tbody>

  ";



  $que = "SELECT a.AcGKd, a.AcGNm, a.AcGDK, a.AcGNL, b.AcSKd, b.AcSNm, b.AcSLock, b.AcSDK, c.AcPKd, c.AcPNm, c.AcPLock

  FROM msaccgrp a

  LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)

  LEFT JOIN msaccper c ON b.AcSKd=LEFT(c.AcPKd,5)

  ORDER BY c.AcPKd ASC";

  $acc = $this->db->query($que)->result();

  $g = '';

  $s = '';

  for ($i = 0; $i < count($acc); $i++) {

    $row = $acc[$i];

    if ($g != $row->AcGKd) {

      $g = $row->AcGKd;

      $html .=  "<tr>

      <td style='padding-top:6px;' ><strong>GROUP:</strong></td>

      <td style='padding-top:6px;' colspan='3'>" . $row->AcGKd . " " . $row->AcGNm . "</td>

      <td style='padding-top:6px;' ><strong>SALDO NORMAL: " . $row->AcGDK . "</strong></td>

      <td style='padding-top:6px;' ><strong>JENIS: " . ($row->AcGNL == 'N' ? "NERACA" : "LABA/RUGI") . "</strong></td>

      </tr>";
    }

    if ($s != $row->AcSKd) {

      $s = $row->AcSKd;

      $html .=  "<tr>

      <td></td>

      <td style='padding-top:4px;' ><strong>SUBGROUP:</strong></td>

      <td style='padding-top:4px;' colspan='3'>" . $row->AcSKd . " " . $row->AcSNm . "</td>

      <td style='padding-top:4px;' align='right'>SALDO NORMAL: " . $row->AcSDK . "</td>

      ";
    }



    $html .=  "<tr>

    <td></td>

    <td align='right' class='red'><strong>" . ($row->AcPLock == 'Y' ? "LOCK" : "") . "</strong></td>

    <td>" . $row->AcPKd . "</td>

    <td >" . $row->AcPNm . "</td>

    <td colspan='2'></td>

    ";
  }

  $html .=  "

  <tbody></table>";



  $this->render($html);
}
function pb2_akun_perkiraan2()
{
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html =
  "<table style='width:100%; font-size:14px;'>";

  $html .=
  "<thead>
  <tr>
  <td colspan='6'>
  <div class='kiri' style='width:50%;'>
  <h2 class='span1' style='font-size: 22px;'><b>DAFTAR AKUN PERKIRAAN</b></h2>
  </div>
  <div class='right'>
  <p class='span1'>[" . $user->UsrNm . ", " . date('d/m/Y H:i') . "]</p>
  <h3 class='red span1 font14'>" . getconfig("nmpt") . "</h3>
  <h4 class='red span1'>" . getconfig("kota") . "</h4>
  </div>
  </td>
  </tr>
  <tr>
  <td colspan='6' style='border-top: 1px solid #000; padding-bottom:10px;'></td>
  </tr>
  </thead>
  <tbody>
  ";

  $que = "SELECT a.AcGKd, a.AcGNm, a.AcGDK, a.AcGNL, b.AcSKd, b.AcSNm, b.AcSLock, b.AcSDK, c.AcPKd, c.AcPNm, c.AcPLock
  FROM msaccgrp a
  LEFT JOIN msaccsub b ON a.AcGKd=LEFT(b.AcSKd,2)
  LEFT JOIN msaccper c ON b.AcSKd=LEFT(c.AcPKd,5)
  ORDER BY c.AcPKd ASC";

  $acc = $this->db->query($que)->result();
  $g = '';
  $s = '';

  for ($i = 0; $i < count($acc); $i++) {
    $row = $acc[$i];
    if ($g != $row->AcGKd) {
      $g = $row->AcGKd;
      $html .=
      "<tr>
      <td style='padding-top:6px;' ><strong>GROUP:</strong></td>
      <td style='padding-top:6px;' colspan='3'>" . $row->AcGKd . " " . $row->AcGNm . "</td>
      <td style='padding-top:6px;' ><strong>SALDO NORMAL: " . $row->AcGDK . "</strong></td>
      <td style='padding-top:6px;' ><strong>JENIS: " . ($row->AcGNL == 'N' ? "NERACA" : "LABA/RUGI") . "</strong></td>
      </tr>";
    }

    if ($s != $row->AcSKd) {
      $s = $row->AcSKd;
      $html .=
      "<tr>
      <td></td>
      <td style='padding-top:4px;' ><strong>SUBGROUP:</strong></td>
      <td style='padding-top:4px;' colspan='3'>" . $row->AcSKd . " " . $row->AcSNm . "</td>
      <td style='padding-top:4px;' align='right'>SALDO NORMAL: " . $row->AcSDK . "</td>
      ";
    }



    $html .=
    "<tr>
    <td></td>
    <td align='right' class='red'><strong>" . ($row->AcPLock == 'Y' ? "LOCK" : "") . "</strong></td>
    <td>" . $row->AcPKd . "</td>
    <td >" . $row->AcPNm . "</td>
    <td colspan='2'></td>
    ";
  }

  $html .=
  "<tbody></table>";

  $this->render($html);
}



function hitung_ulang_stok()

{

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $html = "

  <style>

  .table>thead>tr>th {

    line-height: 1;

    vertical-align: middle;

  }

  </style>

  <table id='tabel_excel' class='table table-bordered'>

  ";

  $html .= "<thead>

  <tr>

  <td colspan='9'>

  <div class='kiri' style='width:50%;'>

  <h2 class='span1' style='font-size: 22px;'><b>Laporan Hitung Ulang Stok</b></h2>

  <p class='span1'>*Kolom Stok Masuk dan Keluar dihitung dari BM dan BK di sistem</p>

  </div>

  <div class='right' style='width:50%;'>

  <p class='span1'>[" . $user->UsrNm . ", " . date('d/m/Y H:i') . "]</p>

  <h3 class='red span1 font14'>" . getconfig("nmpt") . "</h3>

  <h4 class='red span1'>" . getconfig("kota") . "</h4>

  </div>

  </td>

  </tr>

  <tr>

  <th rowspan='2' style='text-align:center;'>Gudang</th>

  <th rowspan='2' style='text-align:center;'>Barcode</th>

  <th rowspan='2' style='text-align:center;'>Nama Produk</th>

  <th rowspan='2' style='text-align:center;'>Seri</th>

  <th rowspan='2' style='text-align:center;'>Masuk</th>

  <th rowspan='2' style='text-align:center;'>Keluar</th>

  <th colspan='2' style='text-align:center; border-right-width:1px;' >Perbandingan Stok</th>

  </tr>

  <tr>

  <th style='text-align:center;' width=50>Hasil Perhitungan</th>

  <th style='text-align:center; border-right-width:1px;' width=50>Saat Ini</th>

  </tr>

  </thead>

  <tbody>

  ";

  $q = $this->db->query("SELECT a.GdANo, c.GdKd, c.GdNm, a.PdANo, p.PdNm, a.PdSeri, a.QtyAwal , a.QtyUpdate keluar_sistem, ifnull(b.masuk,0) masuk_real, 

    -1*ifnull(b.keluar,0) keluar_real, (ifnull(a.QtyAwal,0)+ifnull(a.QtyUpdate,0)) stoksistem, (ifnull(b.masuk,0)-IFNULL(b.keluar,0)) stokreal

    FROM trstok a 

    LEFT JOIN MsProd p ON a.PdANo=p.PdANo

    LEFT JOIN (

      SELECT a.GdANo, a.PdANo, a.PdSeri, SUM(a.masuk) masuk, SUM(a.keluar) keluar FROM (

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar FROM detbmrefpo a

        INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a

        INNER JOIN trretj b ON a.RJANo=b.RJANo

        WHERE b.RJTglBM!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a

        INNER JOIN trrjtr b ON a.RJANo=b.RJANo

        WHERE b.RJTglBM!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a

        INNER JOIN trdo b ON a.DOANo=b.DOANo

        WHERE b.DOTglBK!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a

        INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo

        WHERE b.BKTgl!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        ) a GROUP BY a.GdANo, a.PdANo, a.PdSeri

      ) b

    ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri

    LEFT JOIN msgud c ON a.GdANo=c.GdANo

    UNION

    SELECT b.GdANo, c.GdKd, c.GdNm, b.PdANo, p.PdNm, b.PdSeri, IFNULL(a.QtyAwal,0) QtyAwal, IFNULL(a.QtyUpdate,0) QtyAwal, ifnull(b.masuk,0) masuk , 

    -1*ifnull(b.keluar,0) keluar, 

    (ifnull(a.QtyAwal,0)+ifnull(a.QtyUpdate,0)) stoksistem, (ifnull(b.masuk,0)-IFNULL(b.keluar,0)) stokreal FROM trstok a 

    RIGHT JOIN (

      SELECT a.GdANo, a.PdANo, a.PdSeri, SUM(a.masuk) masuk, SUM(a.keluar) keluar FROM (

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar FROM detbmrefpo a

        INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a

        INNER JOIN trretj b ON a.RJANo=b.RJANo

        WHERE b.RJTglBM!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a

        INNER JOIN trrjtr b ON a.RJANo=b.RJANo

        WHERE b.RJTglBM!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a

        INNER JOIN trdo b ON a.DOANo=b.DOANo

        WHERE b.DOTglBK!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a

        INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo

        WHERE b.BKTgl!=''

        GROUP BY b.GdANo, a.PdANo, a.PdSeri

        ) a GROUP BY a.GdANo, a.PdANo, a.PdSeri

      ) b

    ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri

    LEFT JOIN MsProd p ON b.PdANo=p.PdANo

    LEFT JOIN msgud c ON b.GdANo=c.GdANo

    ORDER BY pdano, pdseri, gdkd

    ");

  foreach ($q->result() as $row) {

    $cls = "";

    if ($row->stokreal != $row->stoksistem) {

      $cls = "danger";
    }

    $html .=  "<tr class='$cls'>

    <td>" . $row->GdKd . "</td>

    <td>" . $row->PdANo . "</td>

    <td>" . $row->PdNm . "</td>

    <td>" . $row->PdSeri . "</td>

    <td style='text-align:center'>" . $row->masuk_real . "</td>

    <td style='text-align:center;'>" . $row->keluar_real . "</td>

    <td style='text-align:center;'>" . $row->stokreal . "</td>

    <td style='text-align:center; border-right-width:1px;'>" . $row->stoksistem . "</td>

    </tr>";
  }

  $html .=  "

  <tbody></table>";

    // $print = '<html><head><title></title><style type="text/css">';

    // $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

    // $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red !important;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

    // $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

    // $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

    // $print .= 'td{padding:3px;}';

    // $print .= '</style></head><body style="padding:0.5cm">';

    // $print .= $html;

    // $print .= '</body></html>';

  echo $html;
}

function hitung_ulang_stok2()
{
  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();
  $tgl1 = tgl_convert($this->input->get("tgl1"));
  $tgl2 = tgl_convert($this->input->get("tgl2"));

  $html = "
  <table class='tabel'  id='tabel_excel'>
  <thead>
  <tr  style='border-bottom: 1px solid #000;'>
  <center>
  <h2 class='span1 red'><strong>" . getconfig('nmpt') . "</strong></h2>
  <b class='red'>" . getconfig('kota') . "</b>
  <h2 class='span1'><strong>LAPORAN HITUNG ULANG STOK</strong></h2>
  <h3 class='span1'><strong>Tanggal: " . tgl($tgl1) . " s.d. " . tgl($tgl2) . "</strong></h3>
  </center>
  </tr>
  <tr>
  <p class='span1'>*Kolom Stok Masuk dan Keluar dihitung dari BM dan BK di sistem</p>
  </tr>
  <tr class='garis-atas garis-bawah'>
  <td rowspan='2' style='text-align:center;'>Gudang</td>
  <td rowspan='2' style='text-align:center;'>Barcode</td>
  <td rowspan='2' style='text-align:center;'>Nama Produk</td>
  <td rowspan='2' style='text-align:center;'>Seri</td>
  <td rowspan='2' style='text-align:center;'>Masuk</td>
  <td rowspan='2' style='text-align:center;'>Keluar</td>
  <td colspan='2' style='text-align:center; border-right-width:1px;' >Perbandingan Stok</td>
  </tr>
  <tr>
  <th style='text-align:center;' width=50>Hasil Perhitungan</th>
  <th style='text-align:center; border-right-width:1px;' width=50>Saat Ini</th>
  </tr>
  </thead>
  <tbody>
  ";

  $q = $this->db->query("SELECT a.GdANo, c.GdKd, c.GdNm, a.PdANo, p.PdNm, a.PdSeri, a.QtyAwal , a.QtyUpdate keluar_sistem, ifnull(b.masuk,0) masuk_real, 
    -1*ifnull(b.keluar,0) keluar_real, (ifnull(a.QtyAwal,0)+ifnull(a.QtyUpdate,0)) stoksistem, (ifnull(b.masuk,0)-IFNULL(b.keluar,0)) stokreal
    FROM trstok a 
    LEFT JOIN MsProd p ON a.PdANo=p.PdANo
    LEFT JOIN (
      SELECT a.GdANo, a.PdANo, a.PdSeri, SUM(a.masuk) masuk, SUM(a.keluar) keluar FROM (
        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar FROM detbmrefpo a
        INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a
        INNER JOIN trretj b ON a.RJANo=b.RJANo
        WHERE b.RJTglBM!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL
        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a
        INNER JOIN trrjtr b ON a.RJANo=b.RJANo
        WHERE b.RJTglBM!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a
        INNER JOIN trdo b ON a.DOANo=b.DOANo
        WHERE b.DOTglBK!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
        INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
        WHERE b.BKTgl!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        ) a GROUP BY a.GdANo, a.PdANo, a.PdSeri
      ) b
    ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri
    LEFT JOIN msgud c ON a.GdANo=c.GdANo
    UNION

    SELECT b.GdANo, c.GdKd, c.GdNm, b.PdANo, p.PdNm, b.PdSeri, IFNULL(a.QtyAwal,0) QtyAwal, IFNULL(a.QtyUpdate,0) QtyAwal, ifnull(b.masuk,0) masuk , 
    -1*ifnull(b.keluar,0) keluar, 
    (ifnull(a.QtyAwal,0)+ifnull(a.QtyUpdate,0)) stoksistem, (ifnull(b.masuk,0)-IFNULL(b.keluar,0)) stokreal FROM trstok a 
    RIGHT JOIN (
      SELECT a.GdANo, a.PdANo, a.PdSeri, SUM(a.masuk) masuk, SUM(a.keluar) keluar FROM (
        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar FROM detbmrefpo a
        INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a
        INNER JOIN trretj b ON a.RJANo=b.RJANo
        WHERE b.RJTglBM!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a
        INNER JOIN trrjtr b ON a.RJANo=b.RJANo
        WHERE b.RJTglBM!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a
        INNER JOIN trdo b ON a.DOANo=b.DOANo
        WHERE b.DOTglBK!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        UNION ALL

        SELECT b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
        INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
        WHERE b.BKTgl!=''
        GROUP BY b.GdANo, a.PdANo, a.PdSeri
        ) a GROUP BY a.GdANo, a.PdANo, a.PdSeri
      ) b
    ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri
    LEFT JOIN MsProd p ON b.PdANo=p.PdANo
    LEFT JOIN msgud c ON b.GdANo=c.GdANo
    ORDER BY pdano, pdseri, gdkd
    ");

  foreach ($q->result() as $row) {
    $cls = "";
    if ($row->stokreal != $row->stoksistem) {
      $cls = "danger";
    }

    $html .=  "
    <tr class='$cls'>
    <td>" . $row->GdKd . "</td>
    <td>" . $row->PdANo . "</td>
    <td>" . $row->PdNm . "</td>
    <td>" . $row->PdSeri . "</td>
    <td style='text-align:center'>" . $row->masuk_real . "</td>
    <td style='text-align:center;'>" . $row->keluar_real . "</td>
    <td style='text-align:center;'>" . $row->stokreal . "</td>
    <td style='text-align:center; border-right-width:1px;'>" . $row->stoksistem . "</td>
    </tr>";
  }

  $html .= "
  <tbody>
  </table>";

  echo $html;
}

function umur_produk()

{

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $supplier = $this->input->get("cek_sup");

  $SpANo = $this->input->get("spano");

  $produk = $this->input->get("ckproduk");

  $PdANo = $this->input->get("pdano");

  $merk = $this->input->get("ckmerk");

  $MrANo = $this->input->get("mrano");

  $kategori = $this->input->get("kategori");

  $ktgano = $this->input->get("ktgano");

  $cek_jns = $this->input->get("cek_jns");

  $jnsano = $this->input->get("jnsano");

  $st_sttsprod = $this->input->get("st_sttsprod");

  $pdorder  = $this->input->get("pdorder");

  $stok  = $this->input->get("stok");



  $html = "";

  $html .= '

  <table class="tabel" id="tabel_excel">

  <thead>

  <tr>

  <td colspan=3>

  <h2><b>UMUR PRODUK</b></h2>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">Supplier : ' . $supplier . '</b><br>

  <b class="span2">Produk : ' . $produk . '</b><br>

  <b class="span2">Kategori : ' . $kategori . '</b><br>

  <b class="span2">Jenis Produk : ' . $cek_jns . '</b><br>

  <b class="span2 bg-red">* STOK DARI SISTEM LAMA </b><br>

  </td>

  <td colspan=5 style="text-align: right; vertical-align:top;">

  <h4 class="red span1 font18">' . getconfig("nmpt") . '</h4>

  <h4 class="red span1">' . getconfig("kota") . '</h4>

  </td>

  </tr>';

  $html .= '<tr>

  <td colspan=2>';

  $html .= '</td>

  <td colspan=2>';

  $html .= '<td colspan=3>

  </td>

  </tr>

  <tr class="garis-atas garis-bawah">

  <td><b>Barcode</b></td>

  <td><b>Nama Produk</b></td>

  <td><b>BM Terakhir</b></td>

  <td class="right"><b>Umur Produk</b></td>

  <td class="right"><b>Umur Persediaan</b></td>

  <td class="right"><b>HPP</b></td>

  <td class="right"><b>Total BM</b></td>

  <td class="right"><b>Total BK</b></td>

  <td class="center" colspan=2><b>Stok</b></td>';

  $html .= '</tr>

  </thead>

  <tbody>';

  $kondisi = " WHERE ";

  if ($merk != "ALL") {

    $kondisi .= "a.MrANo='" . $MrANo . "' AND ";
  }

  if ($supplier != "ALL") {

    $kondisi .= "a.SpANo='" . $SpANo . "' AND ";
  }

  if ($produk != "ALL") {

    $kondisi .= "a.PdANo='" . $PdANo . "' AND ";
  }

  if ($st_sttsprod != "ALL") {

    $kondisi .= "a.PdKonsy='" . $st_sttsprod . "' AND ";
  }

  if ($kategori != "ALL") {

    $kondisi .= "f.KtgANo='" . $ktgano . "' AND ";
  }

  if ($cek_jns != "ALL") {

    $kondisi .= "f.JnsAno='" . $jnsano . "' AND ";
  }

  $having = "";

  if ($stok != "ALL") {

    $having .= "HAVING stok $stok";
  }

  $kondisi .= " a.PdJasa='N' AND a.PdFormula='N'";

  $order = $pdorder == "kode" ? "a.PdANo ASC" : "a.PdNm ASC";



  $query = "SELECT a.PdANo, a.MrANo, a.PdSat, a.PdNm, e.MrNm,mh.PdHrgBeliNet, IFNULL((SELECT MAX(z.BMTgl) FROM trbmrefpo z

    INNER JOIN detbmrefpo x ON x.BMANo=z.BMANo

    WHERE x.PdANo=a.PdANo),'20181231') bm_terakhir, 

  IFNULL(

    (SELECT IFNULL(SUM(x.DBMQty),0) FROM trbmrefpo z

      INNER JOIN detbmrefpo x ON x.BMANo=z.BMANo

      WHERE x.PdANo=a.PdANo)

    ,0) + IFNULL((SELECT SUM(y.QtyAwal+y.QtyUpdate) stok FROM trstok_2018 y WHERE y.PdANo=a.PdANo),0) total_bm,

  SUM(IFNULL(b.QtyAwal,0)+IFNULL(b.QtyUpdate,0)) stok, 

  DATEDIFF(NOW(),DATE(IFNULL((SELECT MAX(z.BMTgl) FROM trbmrefpo z

    INNER JOIN detbmrefpo x ON x.BMANo=z.BMANo

    WHERE x.PdANo=a.PdANo),'20181231'))) umur, IFNULL((SELECT SUM(x.DDOQty) bk FROM trdo z

  INNER JOIN detdo x ON z.DOANo=x.DOANo

  WHERE z.DOTglBK<>'' AND x.PdANo=a.PdANo),0) bk

    FROM msprod a

    LEFT JOIN trstok b ON a.PdANo=b.PdANo AND b.GdANo<>'0000' 

    left join mspdhrg mh on mh.PdANo=a.PdANo 

    INNER JOIN msmerk e ON e.MrANo=a.MrANo

    INNER JOIN MsJnsProd f ON f.JnsAno=a.JnsAno

    $kondisi

    GROUP BY a.PdANo

    $having

    ORDER BY a.mrano ASC, $order";

    //echo $query; die();



    $prod = $this->db->query($query);





    $tmp_merk = "";
    $total_stok = 0;

    $total_stok_merk = 0;

    $dt = $prod->result();

    for ($i = 0; $i < count($dt); $i++) {

      $data = $dt[$i];

      $startDate = $data->bm_terakhir;

      $endDate   = date("Y-m-d");



      $o_month = substr($startDate, 4, 2);

      $o_day = substr($startDate, 6, 2);

      $o_year = substr($startDate, 0, 4);

      $n_month = substr($endDate, 5, 2);

      $n_day = substr($endDate, 8, 2);

      $n_year = substr($endDate, 0, 4);



      if ($o_day > $n_day) {

        $r_days = 30 + ($n_day - $o_day);

        $o_month++;
      } else

      $r_days = $n_day  - $o_day;



      if ($o_month > $n_month) {

        $r_month = 12 + ($n_month - $o_month);

        $o_year++;
      } else

      $r_month = $n_month - $o_month;

      $r_year = $n_year - $o_year;



      $numDays = "";

      if ($r_year > 0) {

        $numDays  .= $r_year . " Thn ";
      }

      if ($r_month > 0) {

        $numDays .= $r_month . " Bln ";
      }

      if ($r_days > 0) {

        $numDays .= $r_days . " Hari";
      }



      if ($data->umur == "") {

        $numDays = "BLM ADA BM";
      }



      if ($tmp_merk <> $data->MrANo) {

        $html .= '

        <tr class="bg-gray garis-atas">

        <td colspan=9><b>MERK : ' . $data->MrANo . ' - ' . $data->MrNm . '</b></td>

        </tr>';

        $total_stok_merk = 0;

        $tmp_merk = $data->MrANo;
      }

      $html .= '

      <tr class="' . ($data->bm_terakhir == "20181231" ? "bg-red" : "") . '">

      <td>' . $data->PdANo . '</td>

      <td>' . substr($data->PdNm, 0, 50) . '</td>

      <td>' . tgl($data->bm_terakhir) . ($data->bm_terakhir == "20191231" ? "*" : "") . '</td>

      <td class="right" nowrap>' . $numDays . '</td>

      <td class="right">' . (($data->bk <= 0) ? '&infin;' : rp(round(($data->total_bm / $data->bk) * 30))) . ' Hari</td>

      <td class="right">' . rp($data->PdHrgBeliNet) . '</td>

      <td class="right">' . rp($data->total_bm) . '</td>

      <td class="right">' . rp($data->bk) . '</td>

      <td class="right">' . rp($data->stok) . ' </td>

      <td >' . $data->PdSat . '</td>

      </tr>';

      $total_stok_merk += $data->stok;

      if ($data->MrANo <> (isset($dt[$i + 1]->MrANo) ? $dt[$i + 1]->MrANo : "")) {

        $html .= '

        <tr class="bg-gray garis-bawah">

        <td class="right" colspan=7><b>TOTAL STOK MERK ' . $data->MrNm . ' :</b></td>

        <td class="right"><b>' . rp($total_stok_merk) . '</b></td>

        <td class="right"></td>

        </tr>';
      }

      $total_stok += $data->stok;
    }

    $html .= '

    <tr >

    <td colspan6>&nbsp;</td>

    </tr>';

    $html .= '

    <tr class="bg-gray garis-atas garis-bawah">

    <td colspan=7 class="right"><b>TOTAL STOK KESELURUHAN : </b></td>

    <td class="right"><b>' . rp($total_stok) . '</b></td>

    <td class="right"></td>

    </tr>';

    $html .= '</tbody>

    </table>';

    $html .= '</tbody></table>';

    $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

    $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

    $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';

    $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}.center{text-align:center;}.bg-gray{background:#eee}.bg-red{background:#ff6b6b6b}';

    $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

    $print .= 'td{padding:3px;}';

    $print .= '</style></head><body>';

    $print .= $html;

    $print .= '</body></html>';

    echo $print;
  }





  function penjualan_merk_json($page = null)

  {

    $tgl_so2 = tgl_convert($this->input->get("tgl2"));

    $tgl_so1 = tgl_convert($this->input->get("tgl1"));

    $tglpos1 = tgl_convert($this->input->get("tglpos1"));

    $tglpos2 = tgl_convert($this->input->get("tglpos2"));

    $tglrj = tgl_convert($this->input->get("tglrj"));

    $tglrj2 = tgl_convert($this->input->get("tglrj2"));

    $tgl_fnl = tgl_convert($this->input->get("tgl_fnl"));

    $tgl_fnl2 = tgl_convert($this->input->get("tgl_fnl2"));

    $tgl_retpos1 = tgl_convert($this->input->get("tgl_retpos1"));

    $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

    $p2_tgl_retso = tgl_convert($this->input->get("p2_tgl_retso"));

    $p2_tgl_retso2 = tgl_convert($this->input->get("p2_tgl_retso2"));

    $tgl_lunas = tgl_convert($this->input->get("tgl_lunas"));

    $tgl_lunas2 = tgl_convert($this->input->get("tgl_lunas2"));

    $tgl_retpos = tgl_convert($this->input->get("tgl_retpos"));

    $tgl_retpos2 = tgl_convert($this->input->get("tgl_retpos2"));

    $tgl_retrt = tgl_convert($this->input->get("tgl_retrt"));

    $tgl_retrt2 = tgl_convert($this->input->get("tgl_retrt2"));

    $merk = $this->input->get("merk");

    $sales = $this->input->get("sales");

    $namasales = $this->input->get("namasales");

    $supplier = $this->input->get("supplier");

    $namasupp = $this->input->get("namasupp");

    $produk = $this->input->get("produk");

    $stts = $this->input->get("stts");

    $PdPajak = $this->input->get("PdPajak");

    $PdKonsy = $this->input->get("PdKonsy");

    $kat = $this->input->get("kat");

    $jns = $this->input->get("jns");

    $hpp = $this->input->get("hpp");

    $hpp_cek = $this->input->get("hpp_cek");

    $hrg_cek = $this->input->get("hrg_cek");

    $hanya_total = $this->input->get("hanya_total");

    $margin_cek = $this->input->get("margin_cek");

    $ref_final = $this->input->get("ref_final");

    $ref_lunas = $this->input->get("ref_lunas");

    $p2_tgl_ret = $this->input->get("p2_tgl_ret");

    $p2_tgl_retpos = $this->input->get("p2_tgl_retpos");

    $jnssok = $this->input->get("jnssok");

    $jnssod = $this->input->get("jnssod");

    $jnssoc = $this->input->get("jnssoc");

    $ref = $this->input->get("ref");

    $omset = $this->input->get("omset");

    $csano = $this->input->get("csano");

    $cek_ret_so = $this->input->get("cek_ret_so");

    $refposo = $this->input->get("p2_ref_po");

    $refrjtr = $this->input->get("refrjtr");

    // do

    $ref_tgl_do = $this->input->get("ref_tgl_do");

    $reftgl_bk = $this->input->get("reftgl_bk");

    $p2_dotgl2 = tgl_convert($this->input->get("tgldo2"));

    $p2_dotgl1 = tgl_convert($this->input->get("tgldo1"));

    $stts_bk = $this->input->get("stts_bk");

    $tgl_bk1 = tgl_convert($this->input->get("tgl_bk1"));

    $tgl_bk2 = tgl_convert($this->input->get("tgl_bk2"));

    $stts_fnl = $this->input->get("stts_fnl");

    $stts_lns = $this->input->get("stts_lns");

    $stts_bm = $this->input->get("stts_bm");

    $tglbm1 = tgl_convert($this->input->get("tglbm1"));

    $tglbm2 = tgl_convert($this->input->get("tglbm2"));

    $tglbl1 = tgl_convert($this->input->get("tglbl1"));

    $tglbl2 = tgl_convert($this->input->get("tglbl2"));

    $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

    $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

    $tgl_ps = tgl_convert($this->input->get("tgl_ps"));

    $tgl_ps2 = tgl_convert($this->input->get("tgl_ps2"));

    $stts_bl = $this->input->get("stts_bl");

    $refretpos = $this->input->get("refretpos");

    $refpos = $this->input->get("refpos");

    $refso = $this->input->get("refso");

    $ref_tgl_so = $this->input->get("ref_tgl_so");

    $tag = $this->input->get("tag");

    $margin = $this->input->get("margin");

    $nilai_hpp = $this->input->get("nilai_hpp");

    $periode_hpp = substr($this->input->get("tglhpp_thn"), 2, 4) . $this->input->get("tglhpp_bln");

    $order = $this->input->get("order");



    // ini_set('memory_limit','-1');

    set_time_limit(0);

    ini_set('memory_limit', '20000M');



    $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();



    $dataposo = $refposo == "YA" ? "PO ref SO," : "";

    $dataretso = $cek_ret_so == "YA" ? "RETUR SO," : "";

    $dataretpos = $refretpos == "YA" ? "RETUR POS," : "";

    $datapos = $refpos == "YA" ? "POS," : "";

    // hpp

    if ($hpp == "HPP Pembukuan") {

      $fil_hpp = " Periode : " . $periode_hpp . "";
    } else {

      $fil_hpp = "";
    }



    $html = "";



    $kondisi = "WHERE ";

    if ($merk != "all") {

      $kondisi .= "p.MrANo='" . $merk . "' AND ";
    }

    if ($supplier != "all") {

      $kondisi .= "p.SpANo='" . $supplier . "' AND ";
    }

    if ($sales != "all") {

      $kondisi .= "a.SOSales='" . $sales . "' AND ";
    }

    if ($tag != "all") {

      $kondisi .= "tg.tgano='" . $tag . "' AND ";
    }

    if ($produk != "all") {

      $kondisi .= "p.PdANo='" . $produk . "' AND ";
    }

    if ($PdPajak != "all") {

      $kondisi .= "p.PdPajak='" . $PdPajak . "' AND ";
    }

    if ($PdKonsy != "all") {

      $kondisi .= "p.PdKonsy='" . $PdKonsy . "' AND ";
    }

    if ($kat != "all") {

      $kondisi .= "jn.KtgANo='" . $kat . "' AND ";
    }

    if ($jns != "all") {

      $kondisi .= "jn.JnsAno='" . $jns . "' AND ";
    }

    if ($csano != "all") {

      $kondisi .= "a.CsANo='" . $csano . "' AND ";
    }

    if ($nilai_hpp != "ALL") {

      $kondisi .= "DSOHPP$nilai_hpp AND ";
    }

    $kondisi .= " TRUE";



    // do bk

    $bk = "";

    if ($stts_bk == "Ya") {

      $bk = "and td.DOTglBK<>''";
    } else if ($stts_bk == "Tidak") {

      $bk = "and td.DOTglBK=''";
    }

    // bm retur

    $bm = "";

    if ($stts_bm == "Ya") {

      $bm = "and r.RJTglBM between '" . $tglbm1 . "' and '" . $tglbm2 . "' and r.RJTglBM<>''";
    } else if ($stts_bm == "Tidak") {

      $bm = "and r.RJTglBM=''";
    }

    // po so

    $bl = "";

    if ($stts_bl == "Ya") {

      $bl = "and c.BLTgl between '" . $tglbl1 . "' and '" . $tglbl2 . "'";
    } else if ($stts_bl == "Tidak") {

      $bl = "AND d.DSOstBL='N'";
    }

    $final = "";

    if ($stts_fnl == "Ya") {

      $final = "and t.SOTglFnlz <> '' ";
    } else if ($stts_fnl == "Tidak") {

      $final = "and t.SOTglFnlz = '' ";
    }

    if ($stts_fnl == "Ya" && $ref_final == "YA") {

      $tglfinal = "and t.SOTglFnlz between '" . $tgl_fnl . "' and '" . $tgl_fnl2 . "'";
    } else {

      $tglfinal = "";
    }

    // lunas

    if ($stts_lns == "Ya") {

      $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'L'";
    } else if ($stts_lns == "Tidak") {

      $lunas = "and IF(t.SOValue <= t.SOTotByr, 'L','B') = 'B'";
    } else {

      $lunas = "";
    }

    $tgllunas = "";

    if ($stts_lns == "Ya" && $ref_lunas == "YA") {

      $tgllunas = "and b.BSOTgl between '" . $tgl_lunas . "' and '" . $tgl_lunas2 . "'";
    }

    $tglso = "";

    $tgldo = "";

    $tglbk = "";

    if ($ref_tgl_so == "YA") {

      $tglso = "and t.SOTgl between '" . $tgl_so1 . "' and '" . $tgl_so2 . "'";
    }

    if ($ref_tgl_do == "YA") {

      $tgldo = "and td.DOTgl between '" . $p2_dotgl1 . "' and '" . $p2_dotgl2 . "'";
    }

    if ($reftgl_bk == "YA" && $stts_bk == "Ya") {

      $tglbk = "and td.DOTglBK between '" . $tgl_bk1 . "' and '" . $tgl_bk2 . "'";
    }

    // hpp

    if ($hpp == "HPP Saat Penjualan") {

      $qhpp = "";

      $kol_hpp = "d.DSOHPP DSOHPP,";

      $kol_hppr = "j.DRJHPP DSOHPP,";
    } else if ($hpp == "HPP Saat Ini") {

      $qhpp = "";

      $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

      $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
    } else if ($hpp == "HPP Pembukuan") {

      $qhpp = "inner join hishpp hp on hp.PdANo=p.PdANo and hp.Periode='$periode_hpp'";

      $kol_hpp = "hp.HPPAve DSOHPP,";

      $kol_hppr = "hp.HPPAve DSOHPP,";
    } else {

      $qhpp = "";

      $kol_hpp = "hr.PdHrgBeliNet DSOHPP,";

      $kol_hppr = "hr.PdHrgBeliNet DSOHPP,";
    }

    if ($margin != "all") {

      $having_margin = "HAVING (DSOHrgSatNet*DSOQty)-(DSOHPP*DSOQty) $margin";
    } else {

      $having_margin = "";
    }

    $jnsso = "";

    $jnsdo = "";

    $jnsrj = "";

    $jnspos = "";

    $jnspo = "";

    $jnsrjtr = "";

    $jnsrjpos = "";

    $tgl_poso = "";

    $tglpos = "";

    if ($refso == "YA") {

      if ($ref == "DO") {

        $jnsso = "";

        $jnsdo = "DO";
      } else {

        $jnsdo = "";

        $jnsso = "SO";
      }
    }

    if ($refpos == "YA") {

      $tglpos = "AND t.SOTgl between '$tglpos1' and '$tglpos2'";

      $jnspos = "POS";
    }

    if ($cek_ret_so == "YA") {

      $jnsrj = "RJ";
    }

    if ($refrjtr == "YA") {

      $jnsrjtr = "RJTR";
    }

    if ($refretpos == "YA") {

      $jnsrjpos = "RJPOS";
    }

    if ($refposo == "YA" && $refso == "YA") {

      $tgl_poso = "AND a.POTgl BETWEEN '" . $tgl_ps . "' AND '" . $tgl_ps2 . "'";

      $jnspo = "PO";
    }



    $q = "SELECT a.*, p.*, hr.*, s.*, jn.*, k.*, m.*, tg.TgANo FROM (

      SELECT $kol_hpp t.SOCsNm,'DO' jns,dd.DDOSeq,dd.PdANo,t.CsANo,t.SOTipe,t.SOSales,td.DOTgl as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur

      FROM trdo td 

      LEFT join detdo dd ON td.DOANo=dd.DOANo

      LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

      LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

      LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

      where td.DOTgl<>''

      $tglso

      $tgldo

      $tglbk

      $bk

      $final

      $lunas

      $tgllunas

      AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        UNION ALL

        SELECT $kol_hpp t.SOCsNm,'SO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

        WHERE t.SOPOS='N' 

        $tglso

        $final

        $lunas

        $tgllunas

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        UNION ALL

        SELECT $kol_hpp t.SOCsNm,'POS',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

        FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

        LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

        WHERE t.SOPOS='Y' 

        $tglpos

        UNION ALL

        SELECT $kol_hppr t.SOCsNm,'RJ',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,t.SOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

        FROM trretj r 

        LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

        WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

        and t.SOPOS='N'

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        $bm

        UNION ALL

        SELECT $kol_hppr t.SOCsNm,'RJPOS',j.DRJSeq,j.PdANo,t.CsANo,t.SOTipe,t.SOSales,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

        FROM trretj r 

        LEFT JOIN detretj j ON r.RJANo=j.RJANo

        LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

        WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

        and t.SOPOS='Y'

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        $bm

        UNION ALL

        SELECT $kol_hppr r.RJCsNm,'RJTR',j.DRJSeq,j.PdANo,0,'',0,r.RJTgl,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur

        FROM trrjtr r 

        LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

        LEFT JOIN msprod p ON p.PdANo=j.PdANo

        $qhpp

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        WHERE r.RJTgl between '$tgl_retrt' and '$tgl_retrt2'

        $bm

        UNION ALL

        SELECT $kol_hpp t.SOCsNm,'PO',d.DSOSeq,d.PdANo,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

        FROM trporefso a

        LEFT JOIN detporefso b ON a.PSANo=b.PSANo

        LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

        LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

        LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

        WHERE a.POTgl<>''

        $tgl_poso

        $bl

        AND (t.SOTipe='" . $jnssok . "' OR t.SOTipe='" . $jnssod . "' OR t.SOTipe='" . $jnssoc . "')

        ) a

        LEFT JOIN msprod p ON p.PdANo=a.PdANo

        LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

        left join mssupp s on s.SpANo=p.SpANo

        left join msjnsprod jn on jn.JnsAno=p.JnsAno

        left join msktgprod k on k.KtgANo=jn.KtgANo

        LEFT JOIN msmerk m ON m.MrANo=p.MrANo

        left join trsotagpromo tg on tg.SOANo=a.SOANo

        $kondisi

        AND (a.jns='" . $jnsso . "' OR a.jns='" . $jnsdo . "' OR a.jns='" . $jnsrj . "' OR a.jns='" . $jnspos . "' OR a.jns='" . $jnspo . "' OR a.jns='" . $jnsrjtr . "' OR a.jns='" . $jnsrjpos . "')

        $having_margin

        ORDER BY m.MrANo ASC,$order asc, a.SOANo asc";



        $data = $this->db->query($q)->result();

        $id = '';
        $qty = 0;
        $hpp = 0;
        $pen = 0;
        $qtytot = 0;
        $total = 0;
        $hpptot = 0;
        $mrgntot = 0;
        $mrgn = 0;
        $mrgnp = 0;

    // for ($i=0; $i < count($data); $i++) {

    //  $row = $data[$i];

    //  if ($id!=$row->MrANo) {

    //   $html .='

    //   <tr class="garis-atas">

    //   <td colspan=10><b>Merk : '.$row->MrNm.'</b></td>

    //   </tr>';

    //   $id = $row->MrANo;

    // }



    // $tot= $row->DSOQty*$row->DSOHrgSatNet;

    // $hppp= $row->DSOQty*$row->DSOHPP;

    // $mrgnnp = ROUND(($tot-$hppp)/$tot*100);

    // $mrgnn = ($tot-$hppp);

    // $html .='

    // <tr>

    // <td nowrap>'.tgl($row->SOTgl).'</td>';

    // if ($ref=="DO" && cek_akses("fpdo")==1) {

    //   $html .='<td nowrap>'.$row->NoFaktur.'</td>';

    // }

    // $html .='<td nowrap>'.$row->SOANo.'</td>

    // <td nowrap>'.$row->PdANo.'</td>

    // <td nowrap>'.substr($row->PdNm,0,35).'</td>

    // <td nowrap>'.$row->DSOQty.'</td>

    // <td nowrap>'.$row->PdSat.'</td>';

    // if ($hrg_cek=="ok") {

    //   $html .='<td nowrap class="right">'.rp($row->DSOHrgSatNet).'</td>

    //   <td nowrap class="right">'.rp($tot).'</td>';

    //   if ($hpp_cek=="ok") {  $html .='<td nowrap class="right">'.rp($hppp).'</td>'; }

    //   if ($margin_cek=="ok") {$html .='<td nowrap class="right">'.rp($tot-$hppp).'</td>

    //   <td nowrap class="right">'.$mrgnnp.'%</td>';}

    // }

    // $html .='</tr>';



    // $next_id = isset($data[$i+1]->MrANo)?$data[$i+1]->MrANo:"";

    // $qty += $row->DSOQty;

    // $pen += $tot;

    // $hpp += $hppp;

    // $mrgn += $mrgnn;

    // $mrgnp += $mrgnnp;

    // if ($row->MrANo!=$next_id) {

    //   $total += $pen;

    //   $qtytot += $qty;

    //   $hpptot += $hpp;

    //   $mrgntot += $mrgn;

    //   $html .='

    //   <tr>';

    //   $html .='<td colspan=2><b>Total QTY : '.$qty.'</b></td>';

    //   if ($hanya_total){$html .='<td colspan=3><b>PENJUALAN  : '.rp($pen).'</b></td>';}

    //   if ($hpp_cek=="ok") {$html .='<td colspan=2 class="text-left"><b>HPP  : '.rp($hpp).'</b></td>'; }

    //   if ($margin_cek=="ok") {$html .='<td colspan=3><b>Margin : '.round(($mrgn/$pen)*100).'% = '.rp($mrgn).'</b></td>';}

    //   $html .='</tr>';

    //   $qty=0;$hpp=0;$pen=0;$mrgn=0;$mrgnp=0;

    // }

        echo $html;

        $html = "";

    // }

      }



      public function rekap_budget_tahunan()

      {

        $tgl1 = tgl_convert($this->input->get("tgl1"));

        $tgl2 = tgl_convert($this->input->get("tgl2"));

        $periode = $this->input->get("periode");



        if ($periode == "") {

          $periode = date("Y");
        }



        $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

        $html = '

        <div class="kiri">

        <h3 class="span1"><b>REKAP LAPORAN PENGGUNAAN BUDGET</b></h3>

        <h5 class="span2">PERIODE : ' . $periode . '</h5>

        <h5 class="span2"> </h5>

        <h5 class="span2"></h5>

        </div>

        <div class="right">

        <p class="span1">[' . $user->UsrNm . ', ' . date('d/m/Y H:i') . ']</p>

        <h3 class="red span1 font14">' . getconfig("nmpt") . '</h3>

        <h4 class="red span1">' . getconfig("kota") . '</h4>

        </div>



        <table class="tabel" id="tabel_excel">

        <thead>

        <tr class="garis-atas garis-bawah">

        <td rowspan=2><b>Kode Akun</b></td>

        <td rowspan=2><b>Nama Akun Perkiraan</b></td>

        <td rowspan=2 class="right"><b>Budget</b></td>

        <td colspan=4 align="center"><b>PENGGUNAAN</b></td>

        <td rowspan=2 class="right"><b>Sisa Budget</b></td>

        </tr>

        <tr class="garis-bawah">

        <td class="right" ><b>Debit</b></td>

        <td class="right" ><b>Kredit</b></td>

        <td class="right" ><b>Total Used</b></td>

        <td class="right" ><b>%</b></td>

        </tr>

        </thead>

        <tbody>';



        $q = $this->db->query("SELECT a.bgano, f.AcGKd, f.AcGNm, e.AcSKd, e.AcSNm, a.bgperiode, b.acpkd, c.AcPNm, b.dbgvalue, SUM(IFNULL(d.d,0))-SUM(IFNULL(d.k,0)) used, SUM(IFNULL(d.d,0)) d, SUM(IFNULL(d.k,0)) k 

          FROM trbudget a

          INNER JOIN detbudget b ON a.bgano=b.bgano

          INNER JOIN msaccper c ON c.AcPKd=b.acpkd

          INNER JOIN msaccsub e ON e.AcSKd=LEFT(b.acpkd,5)

          INNER JOIN msaccgrp f ON f.AcGKd=LEFT(b.acpkd,2)

          LEFT JOIN (

            SELECT a.JoTgl tgl, b.AcPKd, SUM(b.DJoSaldoD) d, SUM(b.DJoSaldoK) k FROM trjuoto a INNER JOIN detjuoto b ON a.JoANo=b.JoANo 

            WHERE LEFT(a.JoTgl,4)=$periode

            GROUP BY b.AcPKd

            UNION ALL

            SELECT a.JmTgl tgl, b.AcPKd, SUM(b.DJmSaldoD) d, SUM(b.DJmSaldoK) k FROM trjuman a INNER JOIN detjuman b ON a.JmANo=b.JmANo

            WHERE LEFT(a.JmTgl,4)=$periode

            GROUP BY b.AcPKd

            ) d ON b.acpkd=d.AcPKd

          GROUP BY b.acpkd");



        $data = $q->result();

        $tot_bg = 0;

        $tot_used = 0;

        $tmp_sub = "";

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          $ngroup = isset($data[$i + 1]->AcSKd) ? $data[$i + 1]->AcSKd : "";

          if ($tmp_sub != $row->AcSKd) {

            $html .= '

            <tr>

            <td class="garis-atas gray" colspan=8><b>SUB GROUP : ' . $row->AcSNm . '</b></td>

            </tr>';

            $tmp_sub = $row->AcSKd;

            $tot_bgroup = 0;

            $tot_ugroup = 0;
          }

          $bgtr = $row->used > $row->dbgvalue ? "bgred" : "";

          $html .= '

          <tr class="' . $bgtr . '">

          <td>' . $row->acpkd . '</td>

          <td>' . $row->AcPNm . '</td>

          <td class="right">' . rp($row->dbgvalue) . '</td>

          <td class="right">' . rp($row->d) . '</td>

          <td class="right">' . rp($row->k) . '</td>

          <td class="right">' . rp($row->used) . '</td>

          <td class="right">' . rp($row->used / $row->dbgvalue * 100) . '%</td>

          <td class="right">' . rp($row->dbgvalue - $row->used) . '</td>

          </tr>';

          $tot_bgroup += $row->dbgvalue;

          $tot_ugroup += $row->used;

          if ($ngroup != $row->AcSKd) {

            $html .= '

            <tr>

            <td class="gray" colspan=8>

            <b style="width:30%; display:inline-block; margin-left:8%;">BUDGET : ' . rp($tot_bgroup) . '</b>

            <b style="width:30%; display:inline-block;">USED : ' . rp($tot_ugroup) . '</b>

            <b style="width:30%; display:inline-block;">SISA : ' . rp($tot_bgroup - $tot_ugroup) . '</b></td>

            </tr>';

            $tmp_sub = $row->AcSKd;
          }



          $tot_bg += $row->dbgvalue;

          $tot_used += $row->used;
        }

        $html .= '

        <tr>

        <td colspan=3></td>

        <td colspan=3 class="garis-atas right"><b>TOTAL BUDGET :  (100%)</b></td>

        <td colspan=2 class="garis-atas right"><b>' . rp($tot_bg) . '</b></td>

        </tr>';

        $html .= '

        <tr>

        <td colspan=3></td>

        <td colspan=3 class="right"><b>TOTAL USED :  (' . rp($tot_used / $tot_bg * 100) . '%)</b></td>

        <td colspan=2 class="right"><b>' . rp($tot_used) . '</b></td>

        </tr>';

        $html .= '

        <tr>

        <td colspan=3></td>

        <td colspan=3 class="garis-atas right"><b>SISA BUDGET :  (' . rp(100 - ($tot_used / $tot_bg * 100)) . '%)</b></td>

        <td colspan=2 class="garis-atas right"><b>' . rp($tot_bg - $tot_used) . '</b></td>

        </tr>';

        $html .= '

        </tbody>

        </table>';



        $print = '<html style="padding:10px;"><head><title></title><style type="text/css">';

        $print .= 'body,td,th{margin:0mm;font-family: "Trebuchet MS", Helvetica, sans-serif;font-size:14px;color:#000000}header{display:none;}footer{display:none;}';

        $print .= '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:12px;}.font14{font-size:16px;font-weight:800;}.font16{font-size:18px;font-weight:bold;}.font18{font-size:20px;font-weight:bold;}.right{text-align:right} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;} .gray{background:#eee;} .bgred{background:#ff6b6b;}';

        $print .= '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 100%;left: 0;position: relative;}';

        $print .= '.abs-right{position: absolute;right: 5mm;}.abs-left{position: absolute;left: 5mm}';

        $print .= 'td{padding:3px;}';

        $print .= '</style></head><body>';

        $print .= $html;

        $print .= '</body></html>';

        echo $print;
      }



      function terima_pembayaran_rek_harian_kb()

      {

        $tgl1 = tgl_convert($this->input->get("tgl1"));

        $tgl2 = tgl_convert($this->input->get("tgl2"));

        $cek_tipe = $this->input->get("cek_tipe");

        $tipeb = $this->input->get("tipeb");

        $tipenm = $this->input->get("tipenm");

        $cek_suplier = $this->input->get("stts_suplier");

        $suplier = $this->input->get("suplier");

        $spnm = $this->input->get("spnm");



        $html = '

        <table class="tabel" id="tabel_excel">

        <thead>

        <tr>

        <td colspan=5>

        <div class="kiri">

        <h3 class="span1 font18"><b>PEMBAYARAN KONTRABON REKAP HARIAN</b></h3>

        <p class="span2">Periode : ' . ($this->input->get("tgl1")) . ' s.d ' . ($this->input->get("tgl2")) . ' </p>

        <p class="span2">Supplier : ' . ($cek_suplier == "ALL" ? $cek_suplier : $suplier . ' - ' . $spnm) . ' </p>

        <p class="span2">Tipe Pembayaran : ' . ($cek_tipe == "ALL" ? $cek_tipe : $tipeb . ' - ' . $tipenm) . ' </p>

        </div>

        <div class="right">

        <h3 class="red span1 font18">' . getconfig("nmpt") . '</h3>

        <h4 class="red span1">' . getconfig("kota") . '</h4>

        </div>

        </td>

        </tr>

        </thead>

        <tbody>';



        $kondisi = "WHERE a.BKBTgl between '" . $tgl1 . "' AND '" . $tgl2 . "' and ";

        if ($cek_suplier != "ALL") {

          $kondisi .= "d.SpANo='" . $suplier . "' AND ";
        }

        if ($cek_tipe != "ALL") {

          $kondisi .= "b.TBANo='" . $tipeb . "' AND ";
        }

        $kondisi .= " TRUE";



        $q = "SELECT a.BKBTgl, b.TBANo, b.TBKd, b.TBKet, SUM(a.BKBRp-a.BKBKbl) BKBRp FROM byrkb a

        INNER JOIN mstpbyr b ON a.TBANo=b.TBANo

        INNER JOIN trkb d ON d.KBANo=LEFT(a.BKBANo,15)

        left join msuserid c on c.UsrANo=a.BKBLsUsr

        $kondisi

        GROUP BY b.TBANo, a.BKBTgl

        ORDER BY a.BKBTgl, b.TBKd";



        $data = $this->db->query($q)->result();

        $id = '';
        $tot = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          if ($id != $row->BKBTgl) {

            $html .=  '

            <tr class="garis-atas">

            <td colspan=5 class="font14"><b>TANGGAL : ' . tgl($row->BKBTgl) . '</b></td>

            </tr>';

            $id = $row->BKBTgl;
          }

          $total = $row->BKBRp;

          $html .= '

          <tr>

          <td width=150></td>

          <td class="font14">' . $row->TBKd . ' - ' . $row->TBKet . '</td>

          <td class="font14" style="text-align :right"><b>' . rp($total) . '</b></td>

          <td colspan=2 width=400></td>

          </tr>';



          $next_id = isset($data[$i + 1]->BKBTgl) ? $data[$i + 1]->BKBTgl : "";

          $tot += $total;

          if ($row->BKBTgl != $next_id) {

            $html .=  '

            <tr>

            <td width=150></td>

            <td align="right" class="font14"><b>TOTAL : </b></td>

            <td align="right" class="garis-atas font14"><b>' . rp($tot) . '</b></td>

            <td colspan=2 width=400></td>

            </tr>';

            $tot = 0;
          }
        }



    //Keseluruhan

        $q = "SELECT a.BKBTgl, b.TBANo, b.TBKd, b.TBKet, SUM(a.BKBRp-a.BKBKbl) BKBRp FROM byrkb a

        INNER JOIN mstpbyr b ON a.TBANo=b.TBANo

        INNER JOIN trkb d ON d.KBANo=LEFT(a.BKBANo,15)

        left join msuserid c on c.UsrANo=a.BKBLsUsr

        $kondisi

        GROUP BY b.TBANo

        ORDER BY b.TBKd";

        $data = $this->db->query($q)->result();

        $tot = 0;

        $html .=  '

        <tr class="garis-atas">

        <td colspan=5 class="font14"><b>KESELURUHAN</b></td>

        </tr>';

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          $total = $row->BKBRp;

          $html .= '

          <tr>

          <td width=150></td>

          <td class="font14"><b>' . $row->TBKd . ' - ' . $row->TBKet . '<b></td>

          <td class="font14" style="text-align :right"><b>' . rp($row->BKBRp) . '</b></td>

          <td colspan=2 width=400></td>

          </tr>';

          $tot += $total;
        }

        $html .=  '

        <tr>

        <td width=150></td>

        <td align="right" class="font14"><b>TOTAL : </b></td>

        <td align="right" class="garis-atas font14"><b>' . rp($tot) . '</b></td>

        <td colspan=2 width=400></td>

        </tr>';

        $html .=  '</tbody>

        </table>';



        $this->render($html);
      }



      function newpost()
      {

        $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

        $tgl1 = tgl_convert($this->input->get("tgl1"));

        $tgl2 = tgl_convert($this->input->get("tgl2"));



        $html = "";

        $html .= '

        <table class="tabel" id="tabel_excel">

        <thead>

        <tr>

        <td colspan=2>

        <h2><b>PENCAPAIAN NEW POST</b></h2>

        <b>Tanggal : ' . tgl($tgl1) . ' s/d ' . tgl($tgl2) . '</b><br>

        </td>

        <td colspan=2 style="text-align: right;">

        <h4 class="red span1 font18">' . getconfig("nmpt") . '</h4>

        <h4 class="red span1">' . getconfig("kota") . '</h4>

        </td>

        </tr>';



        $html .= '

        <tr class="garis-atas garis-bawah">

        <td><b>#User</b></td>

        <td><b>Kode User</b></td>

        <td><b>Nama User</b></td>

        <td class="right font14"><b>Jumlah New Post</b></td>

        </tr>

        </thead>

        <tbody>';



        $q = "SELECT a.LogLsUpd, a.UsrANo, a.UsrNm, a.UsrKd, COUNT(lk) jml FROM (

          SELECT a.LogLsUpd, b.UsrANo, b.UsrKd, b.UsrNm,

          IF(LEFT(a.LogKet,13)='EDIT NEW POST',SUBSTR(a.LogKet,22,8),(

            IF(LEFT(a.LogKet,19)='BATCH EDIT NEW POST',SUBSTR(a.LogKet,28,8),(

              IF(LEFT(a.LogKet,16)='SIMPAN NEW POST',SUBSTR(a.LogKet,17,8),a.LogKet

                ))))) lk FROM trlog a

          INNER JOIN msuserid b ON a.LogLsUsr=b.UsrANo

          WHERE a.LogKet LIKE '%NEW POST%'

          AND CONCAT('20',LEFT(a.LogLsUpd,6)) BETWEEN '$tgl1' AND '$tgl2'

          GROUP BY lk

          ORDER BY a.LogLsUpd DESC

          ) a

        INNER JOIN msprod b ON a.lk=b.PdANo WHERE b.ktgano_new<>''

        GROUP BY a.usrano

        ORDER BY b.PdANo ASC";



        $data = $this->db->query($q)->result();

        $tot = 0;

        for ($i = 0; $i < count($data); $i++) {

          $row = $data[$i];

          $html .= '

          <tr>

          <td>' . ($row->UsrANo) . '</td>

          <td class="">' . ($row->UsrKd) . '</td>

          <td class="">' . ($row->UsrNm) . '</td>

          <td class="right font14">' . rp($row->jml) . '</td>

          </tr>';

          $tot += $row->jml;
        }

        $html .= '

        <tr>

        <td colspan=4 class="garis-atas font14 right"><b>Total New Post : ' . rp($tot) . '</b></td>

        </tr>';

        $html .= '</tbody>

        </table>';

        $html .= '</tbody></table>';



        $this->render($html);
      }





      function omset_produk()
      {

        $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

        $tgl1 = tgl_convert($this->input->get("tgl1"));

        $tgl2 = tgl_convert($this->input->get("tgl2"));



        $html = "";

        $html .= '

        <table class="tabel" id="tabel_excel">

        <thead>

        <tr>

        <td >

        <h2><b>Omset Per Bulan - Berdasarkan Tgl Pengiriman</b></h2>

        <b>Tanggal : ' . tgl($tgl1) . ' s/d ' . tgl($tgl2) . '</b><br>

        </td>

        <td  style="text-align: right;">

        <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

        <h4 class="red span1">' . getconfig("kota") . '</h4>

        </td>

        </tr>';



        $html .= '

        <tr class="garis-atas garis-bawah">

        <td><b>Tanggal</b></td>

        <td class="right font14"><b>Omzet Perhari</b></td>

        <td class="right font14">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>

        </tr>

        </thead>

        <tbody>';



        $q = "SELECT a.SOTgl tgl,ROUND(SUM(a.DSOQty*a.DSOHrgSatNet),2) total, ROUND(SUM(a.DSOQty*a.DSOHPP),2) hpp

        FROM (

          SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'DO' jns,dd.DDOSeq,dd.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,td.DOTglBK as SOTgl,td.DOANo as SOANo,dd.DDOQty DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen, dd.NoFaktur

          FROM trdo td

          LEFT join detdo dd ON td.DOANo=dd.DOANo

          LEFT JOIN trso t ON LEFT(td.DOANo,15)=t.SOANo

          LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

          LEFT JOIN detso d on left(td.DOANo,15)=d.SOANo and d.PdANo=dd.PdANo and d.DSOSeq=dd.DDOSeq

          LEFT JOIN msprod p ON p.PdANo=dd.PdANo

          LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

          left join mssupp s on s.SpANo=p.SpANo

          left join msjnsprod jn on jn.JnsAno=p.JnsAno

          left join msktgprod k on k.KtgANo=jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo=p.MrANo

          where td.DOTglBK<>''

          and td.DOTglBK between '$tgl1' and '$tgl2'

          AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')

          UNION ALL

          SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'POS' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,t.SOTgl,t.SOANo,d.DSOQty,d.DSOHrgSatNet,d.DSOHPP hpp_pen,'' as NoFaktur

          FROM trso t LEFT JOIN detso d ON t.SOANo=d.SOANo

          LEFT JOIN (SELECT LEFT(BSOANo,15) soano, MAX(BSOTgl) BSOTgl  FROM byrso GROUP BY LEFT(BSOANo,15)) b ON b.soano=t.SOANo

          LEFT JOIN msprod p ON p.PdANo=d.PdANo

          LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

          left join mssupp s on s.SpANo=p.SpANo

          left join msjnsprod jn on jn.JnsAno=p.JnsAno

          left join msktgprod k on k.KtgANo=jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo=p.MrANo

          WHERE t.SOPOS='Y'

          and t.SOTgl between '$tgl1' and '$tgl2'

          UNION ALL

          SELECT t.SOCsNm,j.DRJHPP DSOHPP, 'RJ' jns,j.DRJSeq,j.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP, '' as NoFaktur

          FROM trretj r 

          LEFT JOIN detretj j ON r.RJANo=j.RJANo

          LEFT JOIN trso t ON LEFT(r.RJANo,15)=t.SOANo

          LEFT JOIN msprod p ON p.PdANo=j.PdANo

          LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

          left join mssupp s on s.SpANo=p.SpANo

          left join msjnsprod jn on jn.JnsAno=p.JnsAno

          left join msktgprod k on k.KtgANo=jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo=p.MrANo

          WHERE (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')

          and r.RJTglBM between '$tgl1' and '$tgl2' 

          and r.RJTglBM<>''

          UNION ALL

          SELECT r.RJCsNm,j.DRJHPP DSOHPP, 'RJTR' jns,j.DRJSeq,j.PdANo,p.PdNm,0,'',0,r.RJTglBM,r.RJANo,(-1*j.DRJQty),j.DRJHrgSatNet,j.DRJHPP,'' as NoFaktur

          FROM trrjtr r 

          LEFT JOIN detrjtr j ON r.RJANo=j.RJANo

          LEFT JOIN msprod p ON p.PdANo=j.PdANo

          LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

          left join mssupp s on s.SpANo=p.SpANo

          left join msjnsprod jn on jn.JnsAno=p.JnsAno

          left join msktgprod k on k.KtgANo=jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo=p.MrANo

          WHERE r.RJTglBM between '$tgl1' and '$tgl2' 

          and r.RJTglBM<>''

          UNION ALL

          SELECT t.SOCsNm,d.DSOHPP DSOHPP, 'PO' jns,d.DSOSeq,d.PdANo,p.PdNm,t.CsANo,t.SOTipe,t.SOSales,a.POTgl,a.PSANo,b.DPOQty,d.DSOHrgSatNet,d.DSOHPP,'' as NoFaktur

          FROM trporefso a

          LEFT JOIN detporefso b ON a.PSANo=b.PSANo

          LEFT JOIN trso t ON LEFT(a.PSANo,15)=t.SOANo

          LEFT JOIN detso d ON d.SOANo=t.SOANo AND d.PdANo=b.PdANo and d.DSOSeq=b.DPSSeq

          LEFT JOIN msprod p ON p.PdANo=b.PdANo

          LEFT JOIN mspdhrg hr on hr.PdANo=p.PdANo

          left join mssupp s on s.SpANo=p.SpANo

          left join msjnsprod jn on jn.JnsAno=p.JnsAno

          left join msktgprod k on k.KtgANo=jn.KtgANo

          LEFT JOIN msmerk m ON m.MrANo=p.MrANo

          LEFT JOIN trbl c ON c.BLANo=a.PSANo AND c.BLJnsRef='P'

          WHERE a.POTgl<>''

          AND a.POTgl BETWEEN '$tgl1' AND '$tgl2'

          AND (t.SOTipe='K' OR t.SOTipe='D' OR t.SOTipe='C')

          ) a

GROUP BY a.SOTgl ORDER BY tgl asc";



$data = $this->db->query($q)->result();

$tot = 0;

for ($i = 0; $i < count($data); $i++) {

  $row = $data[$i];

  $html .= '

  <tr>

  <td>' . tgl($row->tgl) . '</td>

  <td class="right font14">' . rp($row->total) . '</td>

  <td class="right font14">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>

  </tr>';

  $tot += $row->total;
}

$html .= '

<tr>

<td colspan=2 class="garis-atas font16 right"><b>Total Omzet Keseluruhan : ' . rp($tot) . '</b></td>

<td class="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>

</tr>';

$html .= '</tbody>

</table>';

$html .= '</tbody></table>';



$this->render($html);
}



function daftar_produk_terjual($page = null)

{ {

  ini_set('memory_limit', '1024M');

  $html = "";

  $user = $this->db->query("select * from msuserid where UsrANo='" . $this->session->userdata("user_id") . "'")->row();

  $supplier = $this->input->get("cek_sup");

  $SpANo = $this->input->get("spano");

  $produk = $this->input->get("ckproduk");

  $PdANo = $this->input->get("pdano");

  $merk = $this->input->get("ckmerk");

  $MrANo = $this->input->get("mrano");

  $st_sttsprod = $this->input->get("st_sttsprod");

  $pdorder  = $this->input->get("pdorder");

  $storder  = $this->input->get("storder");

  $stok = $this->input->get("stok");

  $html .= '

  <div class="kiri">

  <h3 class="span1"><b>DAFTAR PRODUK TERJUAL</b></h3>

  <b class="span2">Merk : ' . $merk . '</b><br>

  <b class="span2">Supplier : ' . $supplier . '</b><br>

  <b class="span2">Produk : ' . $produk . '</b><br>

  </div>

  <div class="right">

  <h4 class="red span1 font14">' . getconfig("nmpt") . '</h4>

  <b class="red span1">' . getconfig("kota") . '</b>

  </div>



  <table class="tabel" id="tabel_excel">

  <thead>

  <tr class="garis-atas garis-bawah">

  <td><b>Kode Produk</b></td>

  <td><b>Nama Produk</b></td>

  <td><b>Satuan</b></td>

  <td class="right"><b>Min. Stok</b></td>

  <td class="right"><b>Qty</b></td>';

  $html .= '<td class="right"><b>HPP</b></td>

  <td class="right"><b>Total</b></td>';

  $html .= '

  </tr>

  </thead>

  <tbody>';

  $qstok = "";

  if ($stok != "ALL" && $stok != "Qty Mulai Dari" && $stok != "Kurang Dari Min. Stok") {

    $qstok = "where a.stok $stok ";
  }



  $kondisi = " AND ";

  if ($merk != "ALL") {

    $kondisi .= "a.MrANo='" . $MrANo . "' AND ";
  }

  if ($supplier != "ALL") {

    $kondisi .= "a.SpANo='" . $SpANo . "' AND ";
  }

  if ($produk != "ALL") {

    $kondisi .= "a.PdANo='" . $PdANo . "' AND ";
  }

  if ($st_sttsprod != "ALL") {

    $kondisi .= "a.PdKonsy='" . $st_sttsprod . "' AND ";
  }

  $kondisi .= " TRUE ";

  $order = "PdANo ASC";

  switch ($storder) {

    case "kode":

    $order = "PdANo ASC";

    break;

    case "nama":

    $order = "PdNm ASC";

    break;

    case "stok":

    $order = "stok DESC";

    break;

    case "hpp":

    $order = "hpp DESC";

    break;

    case "total":

    $order = "total DESC";

    break;



    default:

    $order = "PdANo ASC";

    break;
  }



  $prod = $this->db->query("SELECT * from (SELECT b.MrNm,a.PdANo,a.PdNm, a.PdSat,a.PdMinStk,c.PdHrgBeliNet hpp,IFNULL((SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo),0)

    FROM trstok WHERE PdANo=a.PdANo AND GdANo<>'0000'),0) stok,

  IFNULL((SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo),0)

    FROM trstok WHERE PdANo=a.PdANo AND GdANo<>'0000'),0)*c.PdHrgBeliNet total

  FROM msprod a

  left JOIN mspdhrg c on c.PdANo=a.PdANo

  left join msmerk b on b.MrANo=a.MrANo

  where a.PdLock='N'

  and a.PdFormula='N'

  $kondisi) a

  $qstok 

  order by $order");



  $total_stok = 0;

  $total_hpp = 0;

  foreach ($prod->result() as $data) {

    $total_stok += $data->stok;

    $total_hpp += $data->stok * $data->hpp;

    $html .= '

    <tr>

    <td>' . $data->PdANo . '</td>

    <td>' . $data->PdNm . '</td>

    <td>' . $data->PdSat . '</td>

    <td class="right">' . $data->PdMinStk . '</td>

    <td class="right">' . $data->stok . '</td>';

    $html .= '<td class="right">' . rp($data->hpp) . '</td>

    <td class="right">' . rp($data->stok * $data->hpp) . '</td>';

    $html .= '

    </tr>';
  }

  $html .= "<tr class='garis-atas'>

  <td colspan=4><b>Total Keseluruhan : </b></td>

  <td colspan=1 class='right'><b>" . rp($total_stok) . "</b></td>";

  if ($cekhpp == "YA") {

    $html .= "<td colspan=2 class='right'><b>" . rp($total_hpp) . "</b></td>";
  }

  $html .= "</tr>";

  $html .= '</tbody>

  </table>';

  $html .= '</tbody></table>';





  $this->render($html);
}
}



public function kinerjagudang()
{

  if (cek_akses('lkgd') != '1') {

    echo 'Anda tidak diizinkan mengakses halaman ini.';

    die();
  }

  $tgl1 = explode('/', $this->input->get('tgl1'));

  $tgl2 = explode('/', $this->input->get('tgl2'));

  $tgl1 = $tgl1[2] . '-' . $tgl1[1] . '-' . $tgl1[0];

  $tgl2 = $tgl2[2] . '-' . $tgl2[1] . '-' . $tgl2[0];



  $html = '

  <style>

  .table>thead>tr>th {

    line-height: 1;

    vertical-align: middle;

    border : 1px solid #ccc;

    padding : 5px;

  }

  td{

    border : 1px solid #ccc;

  }

  </style>

  <div style="margin-bottom:5px;">

  <span style="font-size:18pt;"><b>LAPORAN KINERJA GUDANG</b></span><br />

  Tanggal = ' . $this->input->get('tgl1') . ' s.d ' . $this->input->get('tgl2') . '<br /> 

  </div>

  <table id="tabel_excel" width="100%" class="table table-bordered" style="border-collapse: collapse;">

  <thead>

  <tr>

  <th rowspan="2" width:"5%">NO</th>

  <th rowspan="2">GUDANG</th>

  <th rowspan="2">TEAM</th>';

  if ($this->input->get('llgudang') != '') {

    $html .= '<th colspan="2">TANGGAL</th>

    <th rowspan="2">WAKTU</th>';
  }

  $html .= '

  <th colspan="2">NILAI</th>

  </tr>

  <tr>';

  if ($this->input->get('llgudang') != '') {

    $html .= '<th>MULAI</th>

    <th>SELESAI</th>';
  }

  $html .= '  <th>BAIK</th>

  <th>KURANG</th>

  </tr>

  </thead>

  <tbody>

  ';



  if ($this->input->get('llgudang') == '') {



    $query = "select print_by,status_group_gudang as team,sum(baik) as baik,sum(kurang) as kurang from 

    (

    SELECT print_by,status_group_gudang,count(nilai_gudang) as baik,0 as kurang FROM `detsq` where print_by='G16' and nilai_gudang='BAIK' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by status_group_gudang  

    union all 

    SELECT print_by,status_group_gudang,0 as baik,count(nilai_gudang) as kurang FROM `detsq` where print_by='G16' and nilai_gudang='KURANG' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by status_group_gudang

    ) as c 

    group by status_group_gudang order by baik desc, kurang asc";
  } else {

    $whereteam = '';

    if ($this->input->get('teamgd') != '') {

      $whereteam = " and team='" . $this->input->get('teamgd') . "'";
    } else {

      $whereteam = '';
    }

    $query = "select tanggal,tgl_selesai, print_by,team,baik as baik,kurang as kurang from 

    (

    SELECT createAt as tanggal,waktu as tgl_selesai,print_by,status_group_gudang as team,nilai_gudang as baik,0 as kurang FROM `detsq` where print_by='G16' and nilai_gudang='BAIK' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by  createAt,status_group_gudang 

    union all 

    SELECT createAt as tanggal,waktu as tgl_selesai,print_by,status_group_gudang as team,0 as baik,nilai_gudang as kurang FROM `detsq` where print_by='G16' and nilai_gudang='KURANG' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by createAt,status_group_gudang

    ) as c 

    where print_by='" . $this->input->get('llgudang') . "' " . $whereteam . "



    order by tanggal asc,baik desc, kurang asc";
  }



  $dbNilai = $this->db->query($query);

  $no = 1;



  foreach ($dbNilai->result() as $dataNilai) {



    $html .= '<tr>

    <td style="text-align:center;">' . $no . '</td>

    <td style="text-align:center;">' . $dataNilai->print_by . '</td>

    <td style="text-align:center;">' . $dataNilai->team . '</td>';

    if ($this->input->get('llgudang') != '') {

      $tglStart = new DateTime($dataNilai->tanggal);

      $tglFinish = new DateTime($dataNilai->tgl_selesai);

      if ($tglStart->diff($tglFinish)->format("%d") == '0') {

        if ($tglStart->diff($tglFinish)->format("%h") == '0') {

          $wkt = $tglStart->diff($tglFinish)->format("%i Menit %s Detik");
        } else {

          $wkt = $tglStart->diff($tglFinish)->format("%h Jam %i Menit %s Detik");
        }
      } else {

        $wkt = $tglStart->diff($tglFinish)->format("%d Hari %h Jam %i Menit %s Detik");
      }

      $html .= '<td style="text-align:center;">' . $dataNilai->tanggal . '</td>

      <td style="text-align:center;">' . $dataNilai->tgl_selesai . '</td>

      <td>' . $wkt . '</td>';
    }

    $html .= '

    <td style="text-align:center;">' . $dataNilai->baik . '</td>

    <td style="text-align:center;">' . $dataNilai->kurang . '</td>

    </tr>';



    $no++;
  }





  $html .= "</table>";

  $this->render($html);
}
public function kinerjagudang2()
{
  if (cek_akses('lkgd') != '1') {
    echo 'Anda tidak diizinkan mengakses halaman ini.';
    die();
  }

  $tgl1 = explode('/', $this->input->get('tgl1'));
  $tgl2 = explode('/', $this->input->get('tgl2'));
  $tgl1 = $tgl1[2] . '-' . $tgl1[1] . '-' . $tgl1[0];
  $tgl2 = $tgl2[2] . '-' . $tgl2[1] . '-' . $tgl2[0];

  $html = '
  <style>
  .table>thead>tr>th {
    line-height: 1;
    vertical-align: middle;
    border : 1px solid #ccc;
    padding : 5px;
  }

  td{
    border : 1px solid #ccc;
  }
  </style>

  <div style="margin-bottom:5px;">
  <span style="font-size:18pt;"><b>LAPORAN KINERJA GUDANG</b></span><br />
  Tanggal = ' . $this->input->get('tgl1') . ' s.d ' . $this->input->get('tgl2') . '<br /> 
  </div>

  <table id="tabel_excel" width="100%" class="table table-bordered" style="border-collapse: collapse;">
  <thead>
  <tr>
  <th rowspan="2" width:"5%">NO</th>
  <th rowspan="2">GUDANG</th>
  <th rowspan="2">TEAM</th>';

  if ($this->input->get('llgudang') != '') {
    $html .= '<th colspan="2">TANGGAL</th>
    <th rowspan="2">WAKTU</th>';
  }

  $html .= '
  <th colspan="2">NILAI</th>
  </tr>
  <tr>';

  if ($this->input->get('llgudang') != '') {
    $html .= '<th>MULAI</th>
    <th>SELESAI</th>';
  }

  $html .= '  <th>BAIK</th>
  <th>KURANG</th>
  </tr>
  </thead>
  <tbody>
  ';

  if ($this->input->get('llgudang') == '') {
    $query = "select print_by,status_group_gudang as team,sum(baik) as baik,sum(kurang) as kurang from 
    (
    SELECT print_by,status_group_gudang,count(nilai_gudang) as baik,0 as kurang FROM `detsq` where print_by='G16' and nilai_gudang='BAIK' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by status_group_gudang  
    union all 

    SELECT print_by,status_group_gudang,0 as baik,count(nilai_gudang) as kurang FROM `detsq` where print_by='G16' and nilai_gudang='KURANG' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by status_group_gudang
    ) as c 

    group by status_group_gudang order by baik desc, kurang asc";
  } else {
    $whereteam = '';
    if ($this->input->get('teamgd') != '') {
      $whereteam = " and team='" . $this->input->get('teamgd') . "'";
    } else {
      $whereteam = '';
    }

    $query = "select tanggal,tgl_selesai, print_by,team,baik as baik,kurang as kurang from 
    (

    SELECT createAt as tanggal,waktu as tgl_selesai,print_by,status_group_gudang as team,nilai_gudang as baik,0 as kurang FROM `detsq` where print_by='G16' and nilai_gudang='BAIK' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by  createAt,status_group_gudang 
    union all 

    SELECT createAt as tanggal,waktu as tgl_selesai,print_by,status_group_gudang as team,0 as baik,nilai_gudang as kurang FROM `detsq` where print_by='G16' and nilai_gudang='KURANG' and createAt between '" . $tgl1 . " 00:00:00' and '" . $tgl2 . " 23:59:59' group by createAt,status_group_gudang
    ) as c 
    where print_by='" . $this->input->get('llgudang') . "' " . $whereteam . "
    order by tanggal asc,baik desc, kurang asc";
  }

  $dbNilai = $this->db->query($query);
  $no = 1;

  foreach ($dbNilai->result() as $dataNilai) {
    $html .= '<tr>
    <td style="text-align:center;">' . $no . '</td>
    <td style="text-align:center;">' . $dataNilai->print_by . '</td>
    <td style="text-align:center;">' . $dataNilai->team . '</td>';

    if ($this->input->get('llgudang') != '') {
      $tglStart = new DateTime($dataNilai->tanggal);
      $tglFinish = new DateTime($dataNilai->tgl_selesai);
      if ($tglStart->diff($tglFinish)->format("%d") == '0') {
        if ($tglStart->diff($tglFinish)->format("%h") == '0') {
          $wkt = $tglStart->diff($tglFinish)->format("%i Menit %s Detik");
        } else {
          $wkt = $tglStart->diff($tglFinish)->format("%h Jam %i Menit %s Detik");
        }
      } else {
        $wkt = $tglStart->diff($tglFinish)->format("%d Hari %h Jam %i Menit %s Detik");
      }

      $html .= '<td style="text-align:center;">' . $dataNilai->tanggal . '</td>
      <td style="text-align:center;">' . $dataNilai->tgl_selesai . '</td>
      <td>' . $wkt . '</td>';
    }

    $html .= '
    <td style="text-align:center;">' . $dataNilai->baik . '</td>
    <td style="text-align:center;">' . $dataNilai->kurang . '</td>
    </tr>';
    $no++;
  }

  $html .= "</table>";
  $this->render($html);
}

public function penjualan()
{
  if (cek_akses('lap') != '1') {
    redirect('home', 'refresh');
  };

  $kat = $this->input->get("kat");

  $view_name = '';

  if ($kat == 'penjualan') {
    $view_name = '/penjualan';
  } elseif ($kat == 'merk') {
    $view_name = '/merk';
  } elseif ($kat == 'sales') {
    $view_name = '/sales';
  } else {
    $view_name = '/customer';
  }

  if ($view_name != '') {
    $this->load->view('template');
    $this->load->view('laporan_card/lap_penjualan' . $view_name);
  }
}

public function pembelian()
{
  if (cek_akses('lap') != '1') {
    redirect('home', 'refresh');
  };

  $kat = $this->input->get("kat");

  $view_name = '';

  if ($kat == 'pembelian') {
    $view_name = '/pembelian';
  } elseif ($kat == 'hutang') {
    $view_name = '/hutang';
  } else {
    $view_name = '/retur';
  }

  if ($view_name != '') {
    $this->load->view('template');
    $this->load->view('laporan_card/lap_pembelian' . $view_name);
  }
}
public function inventory()
{
  if (cek_akses('lap') != '1') {
    redirect('home', 'refresh');
  };

  $kat = $this->input->get("kat");

  $view_name = '';

  if ($kat == 'stok') {
    $view_name = '/stok';
  } else {
    $view_name = '/mutasi';
  }

  if ($view_name != '') {
    $this->load->view('template');
    $this->load->view('laporan_card/lap_inventory' . $view_name);
  }
}
public function pembukuan()
{
  if (cek_akses('lap') != '1') {
    redirect('home', 'refresh');
  };

  $kat = $this->input->get("kat");

  $view_name = '';

  if ($kat == 'neraca') {
    $view_name = '/neraca';
  } elseif ($kat == 'saldo') {
    $view_name = '/saldo';
  } elseif ($kat == 'bukubesar') {
    $view_name = '/bukubesar';
  } elseif ($kat == 'jurnal') {
    $view_name = '/jurnal';
  } elseif ($kat == 'tidakbalance') {
    $view_name = '/tidakbalance';
  } elseif ($kat == 'hutang') {
    $view_name = '/hutang';
  } elseif ($kat == 'piutang') {
    $view_name = '/piutang';
  } else {
    $view_name = '/akun';
  }

  if ($view_name != '') {
    $this->load->view('template');
    $this->load->view('laporan_card/lap_pembukuan' . $view_name);
  }
}
public function labarugi()
{
  if (cek_akses('lap') != '1') {
    redirect('home', 'refresh');
  };

  $kat = $this->input->get("kat");

  $view_name = '';

  if ($kat == 'labarugi') {
    $view_name = '/labarugi';
  }

  if ($view_name != '') {
    $this->load->view('template');
    $this->load->view('laporan_card/lap_labarugi' . $view_name);
  }
}
public function lainlain()
{
  if (cek_akses('lap') != '1') {
    redirect('home', 'refresh');
  };

  $kat = $this->input->get("kat");

  $view_name = '';

  if ($kat == 'customer') {
    $view_name = '/customer';
  } elseif ($kat == 'promo') {
    $view_name = '/promo';
  } elseif ($kat == 'stok') {
    $view_name = '/stok';
  } else {
    $view_name = '/gudang';
  }

  if ($view_name != '') {
    $this->load->view('template');
    $this->load->view('laporan_card/lap_lainlain' . $view_name);
  }
}
}

<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Rp extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Rp_model', 'Log_model'));
    cek_session();
  }

  public function index($act = null, $id = null)
  {
    if(cek_akses('rp')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['link_func']   = 'getData';
    $config['keyword']     = '#keyword';
    $config['base_url']    = base_url().'rp/search';
    $this->ajax_pagination->initialize($config);
    $rp_script = $this->ajax_pagination->create_script();

    $data = array(
      'act'               => $act,
      'id_sct'            => $id,
      'rp_data'           => NULL,
      'q'                 => NULL,
      'pagination'        => NULL,
      'total_rows'        => NULL,
      'start'             => NULL,
      'rp_script'         => $rp_script
    );

    $this->load->view('template');
    $this->load->view('rp/rp_list', $data);
    $this->load->view('footer');
    $this->session->unset_userdata('message');
  }

  public function search($pg = 0)
  {
    $this->load->library('Ajax_pagination');
    $this->perPage = 20;
    $page = $this->input->post('page');

    if (!$page) {
      $start = $pg;
    } else {
      $start = $page;
    }
    $q     = $this->input->post('keyword');
    $field = $this->input->post('name');
    $value = $this->input->post('value');
    $param = array($field[0] => $value[0], $field[1] => $value[1]);

    for ($i = 0; $i < count($field); $i++) {
      $param[$field[$i]] = $value[$i];
    }

    $totalRec = 20;
    if ($this->input->post('limit') == "true") {
      $start = 0;
      if ($totalRec > $this->perPage) {
        $totalRec = $this->perPage;
      }
    } else {
      $totalRec = $this->Rp_model->total_rows($q, "N", $param);
    }
    $order = "ASC";
    if ($this->input->post('desc') == "true") {
      $order = "DESC";
    }
    $po = $this->Rp_model->get_limit_data($this->perPage, $start, $q, "N", $param, $order);
    // echo "<pre>";var_dump($po);die;

    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'rp/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    $data = array(
      'po_data'    => $po,
      'q'          => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start'      => $start,
    );

    $this->load->view('rp/rp_list_ajax', $data, FALSE);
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

  public function read()
  {
    $id = $this->input->post("rpano");
    $row = $this->Rp_model->get_by_id($id);
    if($row=='false') {
      echo $row;
    } else {
      $time = $stat_color = $code = '';
      $status = 'Pending';
      if(isset($row->RPAppTime) && !empty($row->RPAppTime)) {
        $time = last_tgl(substr($row->RPAppTime, 2));
        $code = substr($row->RPAppTime, 0, 1);
        switch($code) {
          case '2':
          $status = 'Approve Sebagian';
          $stat_color = 'blue';
          break;
          case '1':
          $status = 'Approve';
          $stat_color = 'yellow';
          break;
          case '0':
          $status = 'Reject';
          $stat_color = 'red';
          break;
        }
      }
      $data = [
        'button'      => 'Read',
        'action'      => "",
        'RPTgl'       => isset($row->RPTgl) ? tgl($row->RPTgl) : "",
        'RPANo'       => isset($row->RPANo) ? $row->RPANo : "",
        'GdANo'       => isset($row->GdANo) ? $row->GdANo : "",
        'GdKd'        => isset($row->GdKd) ? $row->GdKd : "",
        'GdNm'        => isset($row->GdNm) ? $row->GdNm : "",
        'RPAlmt'      => isset($row->RPAlmt) ? $row->RPAlmt : "",
        'RPKet'       => isset($row->RPKet) ? $row->RPKet : "",
        'RPTag'       => isset($row->RPTag) ? $row->RPTag : "",
        'SpANo'       => isset($row->SpANo) ? $row->SpANo : "",
        'SpNm'        => isset($row->SpNm) ? $row->SpNm : "",
        'RPstPj'      => isset($row->RPstPj) ? $row->RPstPj : "",
        'SaANo'       => isset($row->SaANo) ? $row->SaANo : "",
        'SaNm'        => isset($row->SaNm) ? $row->SaNm : "",
        'status_bm'   => isset($row->status_bm) ? $row->status_bm : "",
        'RPLsUsrNm'   => isset($row->RPLsUsrNm) ? $row->RPLsUsrNm : "",
        'RPLsUpd'     => isset($row->RPLsUpd) ? $row->RPLsUpd : "",
        'RefPO'       => isset($row->RefPO) ? $row->RefPO : "",
        'RPManualSO'  => isset($row->RPManualSO) ? $row->RPManualSO : "",
        'RPKetRefSO'  => isset($row->RPKetRefSO) ? $row->RPKetRefSO : "",
        'RPKetRefSO1' => isset($row->RPKetRefSO1) ? $row->RPKetRefSO1 : "",
        'RPKetRefSO2' => isset($row->RPKetRefSO2) ? $row->RPKetRefSO2 : "",
        'RPKetRefSO3' => isset($row->RPKetRefSO3) ? $row->RPKetRefSO3 : "",
        'RPKeperluan' => isset($row->RPKeperluan) ? $row->RPKeperluan : "",
        'code'        => $code,
        'status'      => $status,
        'stat_color'  => $stat_color,
        'RPAppTime'   => $time,
        'RPAppUsrNm'  => isset($row->RPAppUsrNm) && !empty($row->RPAppUsrNm) ? 'Oleh: '.$row->RPAppUsrNm : "",
        'RPAppAlsn'   => isset($row->RPAppAlsn) ? $row->RPAppAlsn : ""
      ];
      $this->load->view('rp/rp_read', $data);
    }
  }

  public function create()
  {
    $data1 = $this->modal_cari_produk('rb/cari_produk');
    $data = array(
      'button'      => 'Simpan',
      'action'      => site_url('rp/create_action'),
      'RPANo'       => NULL,
      'RPTgl'       => date('d/m/Y'),
      'GdANo'       => NULL,
      'GdKd'        => NULL,
      'GdNm'        => NULL,
      'RPBookTgl'   => NULL,
      'RPAlmt'      => NULL,
      'RPKet'       => NULL,
      'RPKetRefSO'  => NULL,
      'RPKetRefSO1' => NULL,
      'RPKetRefSO2' => NULL,
      'RPKetRefSO3' => NULL,
      'RPTag'       => NULL,
      'SpANo'       => NULL,
      'SpNm'        => NULL,
      'SaANo'       => NULL,
      'SaNm'        => NULL,
      'RPLsUsrNm'   => NULL,
      'RPLsUpd'     => NULL,
      'RPAppTime'   => null,
      'RPAppUsrNm'  => NULL,
      'RPManualSO'  => 'N',
      'RPKeperluan' => 'STOCK'
    );

    $this->load->view('rp/rp_form', $data);
    $this->load->view('modal/modal_cari_produk', $data1);
  }

  public function create_action()
  {
    $p = $this->input->post();
    $apv = $p['apv'];
    $apvket = $p['alasan'];

    $this->db->trans_start();
    $tgl   = substr(tgl_convert($p['rp_tgl']), 2, 4);
    $RPANo = $p['RPANo'];
    $ket   = "i";
    if($RPANo=="" || $RPANo==null) {
      $RPANo = $this->Rp_model->get_new_rpID("RP", $tgl);
      $ket = "i";
    } else {
      $ket = "u";
    }

    $kep = '';
    if($p['rp_manualso']=='K') {
      $kep = $p['RPKep']=='lain' ? $p['RPKepLain'] : $p['RPKep'];
    }
    $dat = array(
      'RPANo'         => $RPANo,
      'RPTgl'         => tgl_convert($p['rp_tgl']),
      'SpANo'         => $p['id_sup'],
      'RPAlmt'        => $p['rp_alamat'],
      'RPKet'         => $p['rp_ket'],
      'RPTag'         => $p['rp_tag'],
      'RpUsr'         => $p['SaANo'],
      'RPCekInt'      => '0',
      'RPLsUpd'       => date("ymdHi"),
      'RPLsUsr'       => $this->session->userdata("user_id"),
      'id_cabang'       => $this->session->userdata("id_cabang"),
      'GdANo'         => $p['GdANo'],
      'RPKonsy'       => 'N',
      'RPManualSO'    => $p['rp_manualso'],
      'RPKetRefSO'    => '',
      'RPKetRefSO1'   => $p['rp_manualso']!='Y' ? $p['rp_ketso1'] : '',
      'RPKetRefSO2'   => $p['rp_manualso']!='Y' ? $p['rp_ketso2'] : '',
      'RPKetRefSO3'   => $p['rp_manualso']!='Y' ? $p['rp_ketso3'] : '',
      'RPKeperluan'   => $kep
    );

    if ($RPANo != "" && $RPANo != "0" && strlen($RPANo) == 15) {
      $this->db->query("DELETE FROM detrp WHERE RPANo='$RPANo'");
    }
    $produks = $p["PdANo"];
    $pdseri  = $p["PdSeri"];
    $dis1    = $p["dis1"];
    $dis2    = $p["dis2"];
    $dis3    = $p["dis3"];
    $disrp   = $p["disrp"];
    $nett    = $p["nett"];
    $dpp     = $p["dpp"];
    $DRPQty  = $p["DRPQty"];
    $qtybm   = $p["qtybm"];
    $hpp     = $p["hpp"];
    $stok    = $p["stok"];
    for ($i  = 1; $i <= count($produks); $i++) {
      $bm    = isset($qtybm[$i]) ? $qtybm[$i] : 0;
      $detrp = array(
        'RPANo'        => $RPANo,
        'DRPSeq'       => $i,
        'PdANo'        => $produks[$i],
        'PdSeri'       => $pdseri[$i],
        'DRPStok'      => $stok[$i],
        'DRPPs1'       => 0,
        'DRPPs2'       => 0,
        'DRPPs3'       => 0,
        'DRPRp'        => 0,
        'DRPHrgSatNet' => convert_rupiah($nett[$i]),
        'DRPDPP'       => convert_rupiah($dpp[$i]),
        'DRPQty'       => convert_rupiah($DRPQty[$i]),
        'DRPQtyBM'     => convert_rupiah($bm),
        'DRPPdNm'      => $p["PdNm"][$i],
        'DRPMrNm'      => $p["MrNm"][$i],
        'DRPPdSat'     => $p["PdSat"][$i]
      );
      $this->db->insert('detrp', $detrp);
    }

    if ($ket == "i") {
      $this->Rp_model->insert($dat);
      $this->Log_model->log("CREATE RP ".$RPANo." SUPPLIER: ".$p['id_sup']." ".$p['nama_sup']);
      echo "simpan|".$RPANo;
    } elseif ($ket == "u") {
      $this->Rp_model->update($RPANo, $dat);
      $this->Log_model->log("EDIT RP ".$RPANo." SUPPLIER: ".$p['id_sup']." ".$p['nama_sup']);
      echo "edit|".$RPANo;
    }
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE) {
      echo "ERROR: ".$this->db->_error_message();
    }
  }

  public function update()
  {
    $id    = $this->input->post("rpano");
    $row   = $this->Rp_model->get_by_id($id);
    $data1 = $this->modal_cari_produk('rb/cari_produk');
    if ($row) {
      $data = array(
        'button'      => 'Update',
        'action'      => site_url('rp/create_action'),
        'RPTgl'       => tgl($row->RPTgl),
        'RPANo'       => $row->RPANo,
        'GdANo'       => $row->GdANo,
        'GdKd'        => $row->GdKd,
        'GdNm'        => $row->GdNm,
        'RPAlmt'      => $row->RPAlmt,
        'RPKet'       => $row->RPKet,
        'RPTag'       => $row->RPTag,
        'SpANo'       => $row->SpANo,
        'SpNm'        => $row->SpNm,
        'SaANo'       => $row->SaANo,
        'SaNm'        => $row->SaNm,
        'RPLsUsrNm'   => isset($row->RPLsUsrNm) ? $row->RPLsUsrNm : "",
        'RPLsUpd'     => isset($row->RPLsUpd) ? $row->RPLsUpd : "",
        'RPAppTime'   => "Pending",
        'RPAppUsrNm'  => NULL,
        'RPManualSO'  => $row->RPManualSO,
        'RPKetRefSO'  => str_ireplace('yk.SO', '', $row->RPKetRefSO),
        'RPKetRefSO1' => $row->RPKetRefSO1,
        'RPKetRefSO2' => $row->RPKetRefSO2,
        'RPKetRefSO3' => $row->RPKetRefSO3,
        'RPKeperluan' => $row->RPKeperluan,
      );

      $this->load->view('rp/rp_form', $data);
      $this->load->view('modal/modal_cari_produk', $data1);
    } else {
      echo "notfound";
    }
  }

  public function delete()
  {
    if($_POST) {
      $id  = $this->input->post("rpano");
      $row = $this->Rp_model->get_by_id($id);
      if ($row) {
        $this->Rp_model->delete($id);
        $this->Log_model->log("HAPUS RP ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo "OK";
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
      $row = $this->Rp_model->get_by_id($id);
      if ($row) {
        $lock = $this->Rp_model->lock($id);
        $this->Log_model->log(strtoupper($lock)." PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo $lock;
      } else {
        echo "notfound";
      }
    } else {
      echo "notfound";
    }
  }

  public function approve() {
    if($_POST) {
      $id   = $this->input->post("rpano");
      $apv  = $this->input->post('apv');
      $alsn = $this->input->post('alsn');
      $det  = $this->input->post('det');
      $tipe  = $this->input->post('tipe');
      $row  = $this->Rp_model->get_by_id($id);
      if($row) {
        if($tipe=='atasan'){
          $stat = $this->Rp_model->approveats($id, $apv, $alsn, $det);
          $this->Log_model->log(strtoupper($stat['log'])." RP ".$id." REQUESTER: ".$row->RPUsr);
          echo json_encode($stat);
        }else{
          //cek dulu atasan sudah aprove belum
          $apvAtasan=$this->Rp_model->cek_apvAtasan($id);
         // print_r(substr($apvAtasan->AppTimeAts,0,1));
          if(substr($apvAtasan->AppTimeAts,0,1) =='1' or substr($apvAtasan->AppTimeAts,0,1) =='2'){
            $stat = $this->Rp_model->approve($id, $apv, $alsn, $det);
            $this->Log_model->log(strtoupper($stat['log'])." RP ".$id." REQUESTER: ".$row->RPUsr);
            echo json_encode($stat);
          }else{
            if(substr($apvAtasan->AppTimeAts,0,1) =='0'){
              echo json_encode(['status' => "df",'pesan' => 'RP direject atasan']);
            }else{
              echo json_encode(['status' => "df",'pesan' => 'RP belum diaprove atasan']);
            }
            
          }
          die();
          
        }
        
        
      } else {
        echo json_encode(['status' => "nf"]);
      }
    } else {
      echo json_encode(['status' => "nf"]);
    }
    die();
  }

  public function approve_old()
  {
    if($_POST) {
      $id  = $this->input->post("rpano");
      $row = $this->Rp_model->get_by_id($id);
      if($row) {
        $apv = $this->Rp_model->approve($id);
        $this->Log_model->log(strtoupper($apv['status'])." PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
        echo json_encode($apv);
      } else {
        echo json_encode(['status' => "nf"]);
      }
    } else {
      echo json_encode(['status' => "nf"]);
    }
  }

  function cek_promo()
  {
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
      if (isset($arr) && count($arr) > 0) {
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
        echo "";
      }
    }
  }
#ajax
  function cari()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query", TRUE);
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
      foreach ($data->result() as $row) {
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
      if ($data->num_rows() > 0) {
        echo json_encode($arr);
      } else {
        $arr['suggestions'][] = array(
          'value'    => "Produk tidak ditemukan",
          'id'       => "",
          'nama'     => "",
          'satuan'   => "",
          'merk'     => "",
          'pl'       => "0",
          'hbeli'    => "0",
          'dcano'    => "",
          'DcInclHPP'=> "",
          'DcKet'    => "",
          'DcTgl1'   => "",
          'DcTgl2'   => "",
          'DcHPP1'   => "",
          'DcHPP2'   => "",
          'DcHPP3'   => "",
          'PdFormula'=> "",
        );
        echo json_encode($arr);
      }
    }
  }

  public function get_formula()
  {
    $id        = $this->input->post("id");
    $harga     = $this->input->post("harga");
    $seq       = $this->input->post("seq");
    $inseq     = $this->input->post("inseq");
    $qty_paket = $this->input->post("qty");
    $akses     = $this->input->post("akses");
    $dtfml     = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
    ->from("mspdformula a")
    ->join("msprod b", "a.DetPdANo=b.PdANo")
    ->join("mspdhrg c", "b.PdANo=c.PdANo")
    ->join("msmerk d", "b.MrANo=d.MrANo", "left")
    ->where("a.PdANo", $id)
    ->get()->result();

    $hrgfml = str_replace(',', '', $harga);
    $hrgasli = 0;
    foreach ($dtfml as $row) {
      $hrgasli += ($row->DetQty * $row->PdHrgBeliNet);
    }
    $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;

    $hrg_total = 0;
    $i = 0;
    $jml_dt = count($dtfml);
    foreach ($dtfml as $row) {
      $i++;
      if ($i == $jml_dt) {
        $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
      } else {
        $hrg_sat = round($row->PdHrgBeliNet - ($dis / 100 * $row->PdHrgBeliNet), 2);
      }
      $stok = $this->Rp_model->get_stok($row->PdANo);

      echo '<tr onclick="edit_pdSO($(this),'.$seq.')">';
      echo '<td class="text-center">'.$seq.'</td>';
      echo '<td class="text-center">
      <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
      </td>';
      echo '
      <td class="text-center">'.$row->PdANo.'</td>
      <td>'.$row->PdNm.'</td>
      <td>'.$row->MrNm.'</td>
      <td class="text-center">'.$row->PdSat.'</td>
      <td></td>
      <td class="text-center ndelik">0</td>
      <td class="text-center ndelik">0</td>
      <td class="text-center ndelik">0</td>
      <td class="text-center ndelik">0</td>
      <td class="text-right ndelik">
      <span class="nett">'.rp($hrg_sat).'</span>
      <span style="display:none" class="hjk">'.$row->PdHrgJKNet.'</span>
      <span style="display:none" class="hjkmin">'.$row->PdHrgJKMinNet.'</span>
      <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>
      <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
      <span class="seq" style="display:none">'.$seq.'</span>
      <span class="qtybm" style="display:none">0</span>
      <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
      <input type="hidden" class="inPdNm" name="PdNm['.$seq.']" value="'.$row->PdNm.'">
      <input type="hidden" class="inMrANo" name="MrANo['.$seq.']" value="'.$row->MrANo.'">
      <input type="hidden" class="inDRPMrNm" name="MrNm['.$seq.']" value="'.$row->MrNm.'">
      <input type="hidden" class="inPdSat" name="PdSat['.$seq.']" value="'.$row->PdSat.'">
      <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->PdSeri.'">
      <input type="hidden" class="indis1" name="dis1['.$seq.']" value="0">
      <input type="hidden" class="indis2" name="dis2['.$seq.']" value="0">
      <input type="hidden" class="indis3" name="dis3['.$seq.']" value="0">
      <input type="hidden" class="indisrp" name="disrp['.$seq.']" value="0">
      <input type="hidden" class="indpp" name="dpp['.$seq.']" value="'.($row->PdHrgBeliNet / 1.1).'">
      <input type="hidden" class="innett" name="nett['.$seq.']" value="'.$hrg_sat.'">
      <input type="hidden" class="inDRPQty" name="DRPQty['.$seq.']" value="'.($qty_paket * $row->DetQty).'">
      <input type="hidden" class="inqtybm" name="qtybm['.$row->DRPSeq.']" value="0">
      <input type="hidden" class="inhpp" name="hpp['.$seq.']" value="'.$row->PdHrgBeliNet.'">
      <input type="hidden" class="instok" name="stok['.$seq.']" value="'.$stok.'">
      <input type="hidden" class="inseq" name="inseq['.$seq.']" value="'.($inseq).'">
      </td>
      <td class="text-right">'.$stok.'</span></td>
      <td class="text-right">'.($qty_paket * $row->DetQty).'</span></td>
      <td class="text-right">0</td>
      <td class="text-right text-bold ndelik">'.rp(($qty_paket * $row->DetQty) * $hrg_sat).'</td>
      <td class="text-right"></td>
      </tr>';
      $seq++;
      $hrg_total += ($row->DetQty * $hrg_sat);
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
        for ($i = 0; $i < count($data); $i++) {
          if ($data[$i] != "") {
            $pobm = $this->Rp_model->get_status_bm($data[$i]);
            $ex = explode("|", $pobm);
            $arr[] = array(
              'poano'     => $data[$i],
              'qtypo'     => $ex[0],
              'qtybm'     => $ex[1],
            );
          }
        }
        if (isset($arr) && count($arr) > 0) {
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
      $in = $this->Rp_model->insert_detpo($this->input->post("ket"));
      $this->get_produk_rp();
    }
  }

  public function get_produk_rp($akses = NULL)
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->Rp_model->get_produk_rp($this->input->post("RPANo"));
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

        $apv = '';
        if($akses=='read') {
          $code = $this->input->post("code");
          $ckd = $row->DRPApp!="0" ? 'checked':'';
          if(cek_akses('apvrp')=='1') {
            $apv = '<td class="td-apv text-center"><input type="checkbox" class="cb-apv" value="'.$row->DRPSeq.'" '.$ckd.' /></td>';
          } elseif($code=='2') {
            $apv = '<td class="td-apv text-center"><input type="checkbox" disabled '.$ckd.' /></td>';
          }
        }

        echo '<tr onclick="edit_pdpo($(this),'.$row->DRPSeq.')">
        '.$apv.'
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
        // if (cek_akses('hpp')) {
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
        <input type="hidden" class="inDRPQty" name="DRPQty['.$i.']" value="'.$row->DRPQty.'">
        <input type="hidden" class="inqtybm" name="qtybm['.$i.']" value="'.$row->DRPQtyBM.'">
        <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$row->DRPDPP.'">
        <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->PdHrgBeliNet.'">
        <input type="hidden" class="instok" name="stok['.$i.']" value="'.$row->DRPStok.'">
        <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DRPSeq.'">
        </td>';
        // }
        echo '<td class="text-right">'.$row->DRPStok.'</span></td>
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

  function simpan_pdpo()
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $data = array(
        'PdSeri' => $this->input->post("PdSeri"),
        'DRPQty' => $this->input->post("DRPQty"),
        'DPOHrgSatNet' => str_replace(',', '', $this->input->post("DPOHrg"))
      );
      $kondisi = array(
        'POANo' => $this->input->post("POANo"),
        'PdANo' => $this->input->post("PdANo"),
        'PdSeri' => $this->input->post("PdSeri")
      );
      $this->Rp_model->update_detpo($data, $kondisi);
      $this->get_produk_rp();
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
      $this->Rp_model->delete_detpo($kondisi);
      $this->get_produk_rp();
    }
  }

  public function get_stok() {
    echo $this->Rp_model->get_stok($this->input->post('pdano'));
  }

  public function get_merk()   {
    if(!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query", TRUE);
      $data = $this->db->query("SELECT MrNm FROM msmerk 
        where MrNm like '%".$keyword."%' limit 20");
      $arr['query'] = $keyword;
      // var_dump($data->result());die;
      foreach($data->result() as $row){
        $arr['suggestions'][] = [
          'value' => $row->MrNm,
        ];
      }
      if($data->num_rows()<1) {
        $arr['suggestions'][] = [];
      }
      echo json_encode($arr);
    }
  }

  public function cari_so() {
    if(!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query", TRUE);
      $data = $this->db->query("SELECT SOANo FROM trso a
        -- LEFT JOIN trrp b ON a.SOANo=b.RPKetRefSO1
        -- LEFT JOIN trrp c ON a.SOANo=c.RPKetRefSO2
        -- LEFT JOIN trrp d ON a.SOANo=b.RPKetRefSO3
        WHERE a.SOANo LIKE '%".$keyword."%' 
        -- AND (b.RPANo IS NULL AND c.RPANo IS NULL AND d.RPANo IS NULL)
        LIMIT 20");
      $arr['query'] = $keyword;
      // var_dump($data->result());die;
      foreach($data->result() as $row){
        $arr['suggestions'][] = [
          'id'    => $row->SOANo,
          'value' => $row->SOANo,
        ];
      }
      if($data->num_rows()<1) {
        $arr['suggestions'][] = [
          'id'    => '',
          'value' => 'SO tidak ditemukan atau sudah dipakai',
        ];
      }
      echo json_encode($arr);
    }
  }

  public function get_produk_so_supp($akses = NULL)
  {
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $q = $this->Rp_model->so_availability($this->input->post("so"), $this->input->post("supp"));
      if($q>0) {
        echo "USED";
      } else {
        $q = $this->Rp_model->get_produk_sosupp($this->input->post("so"), $this->input->post("supp"));
        // var_dump($q);die;
        $no = 0;
        foreach ($q as $row) {
          $no++;
          $i    = $no;
          $stok = $this->Rp_model->get_stok($row->PdANo);

          echo '<tr>
          <td class="text-center">'.$no.'</td>
          <td class="text-center">
          <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>
          </td>
          <td class="text-center ndelik">'.$row->DSOPdFml.'</td>
          <td class="text-center">'.$row->PdANo.'</td>
          <td>'.$row->PdNm.'</td>
          <td>'.$row->MrNm.'</td>
          <td class="text-center">'.$row->PdSat.'</td>
          <td>'.$row->PdSeri.'</td>
          <td class="text-center ndelik">'.$row->DSOPs1.'</td>
          <td class="text-center ndelik">'.$row->DSOPs2.'</td>
          <td class="text-center ndelik">'.$row->DSOPs3.'</td>
          <td class="text-center ndelik">'.$row->DSORp.'</td>
          <td class="text-right ndelik">
          <span class="nett">'.number_format($this->Rp_model->get_hrgbelinet($row->PdANo), 2, '.', ',').'</span>
          <span class="pl" style="display:none">0</span>
          <span class="hdpp" style="display:none">0</span>
          <span class="seq" style="display:none"></span>
          <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">
          <input type="hidden" class="inPdNm" name="PdNm['.$i.']" value="'.$row->PdNm.'">
          <input type="hidden" class="inMrNm" name="MrNm['.$i.']" value="'.$row->MrNm.'">
          <input type="hidden" class="inPdSat" name="PdSat['.$i.']" value="'.$row->PdSat.'">
          <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">
          <input type="hidden" class="indis1" name="dis1['.$i.']" value="'.$row->DSOPs1.'">
          <input type="hidden" class="indis2" name="dis2['.$i.']" value="'.$row->DSOPs2.'">
          <input type="hidden" class="indis3" name="dis3['.$i.']" value="'.$row->DSOPs3.'">
          <input type="hidden" class="indisrp" name="disrp['.$i.']" value="'.$row->DSORp.'">
          <input type="hidden" class="indpp" name="dpp[1]" value="0">
          <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DSOHrgSatNet.'">
          <input type="hidden" class="inDRPQty" name="DRPQty['.$i.']" value="'.$row->DSOQty.'">
          <input type="hidden" class="inqtybm" name="qtybm['.$i.']" value="0">
          <input type="hidden" class="inhpp" name="hpp['.$i.']" value="0">
          <input type="hidden" class="instok" name="stok['.$i.']" value="'.$stok.'">
          <input type="hidden" class="inseq" name="inseq['.$i.']" value="">
          </td>
          <td class="text-right">'.$stok.'</span></td>
          <td class="text-right">'.$row->DSOQty.'</span></td>
          <td class="text-right">0</td>
          <td class="text-center">N</td>
          </tr>';
        }
      }
    }
  }

  public function count_pending() {
    $rp  = $this->Rp_model->count_pending();
    $rpk = $this->Rp_model->count_pending('Y');

    echo json_encode(['status'=>1, 'rp'=> $rp, 'rpk'=> $rpk]);
  }
}

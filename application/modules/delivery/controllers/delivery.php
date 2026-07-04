<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Delivery extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Delivery_model', 'Log_model', 'so/So_model','booking/Booking_model'));
    $this->load->library(array('form_validation'));
    cek_session();
  }

  public function index($act=null, $id=null)
  {
  //  if(cek_akses('do')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'delivery/search';
    $this->ajax_pagination->initialize($config);

      //get the posts data
    $data = array(
      'act'       => $act,
      'id_sct'    => $id,
      'data'      => NULL,
      'q'         => NULL,
      'pagination'=> $this->ajax_pagination->create_script(),
      'total_rows'=> NULL,
      'start'     => NULL,
    );
    $this->load->view('template');
    $this->load->view('delivery/trdo_list', $data);
    $this->load->view('footer');
  }

  function search($pg = 0)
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
      $totalRec = $this->Delivery_model->total_rows($q, $param);
    }
    $order = "ASC";
    if ($this->input->post('desc')=="true") {
      $order = "DESC";
    }
    $delivery = $this->Delivery_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    //pagination configuration
    $config['target']      = '#tbl_data';
    $config['keyword']     = '#keyword';
    $config['base_url']    = base_url().'delivery/search';
    $config['total_rows']  = $totalRec;
    $config['per_page']    = $this->perPage;
    $this->ajax_pagination->initialize($config);

    //get the posts data
    $data = array(
      'data' => $delivery,
      'q' => $q,
      'pagination' => $this->ajax_pagination->create_links(),
      'total_rows' => $config['total_rows'],
      'start' => $start,
    );

    //load the view
    $this->load->view('delivery/trdo_list_ajax', $data, FALSE);

  }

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
      'so_data'      => NULL,
      'q'         => NULL,
      'pagination'=> NULL,
      'total_rows'=> NULL,
      'start'     => NULL,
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
      $field[7] => $value[7],
    );

    for ($i=0; $i < count($field); $i++) { 
      $param[$field[$i]] = $value[$i];
    }

    //total rows count
    $totalRec = $this->So_model->mdl_total_rows($q, $param);
    $so = $this->So_model->mdl_get_limit_data($this->perPage, $start, $q, $param);

    //pagination configuration
    $config['target']      = '#tbl_data_so';
    $config['keyword']     = '#keyword_so';
    $config['link_func']   = 'getData_so';
    $config['num_links']   = 3;
    $config['base_url']    = base_url().'delivery/cari_so';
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

  public function create($DOANo="")
  {
    if ($DOANo!="" && !$this->input->is_ajax_request()) {
      $this->index("create",$DOANo);
    } else {
      $data1 = $this->modal_cari_so('delivery/cari_so');
      $data = array(
        'button' => 'Simpan',
        'action' => site_url('delivery/create_action'),
        'so' => ($DOANo!=NULL?str_replace_first("_","/",$DOANo):""),
        'DOANo' => NULL,
        'DOTgl' => date("d/m/Y"),
        'DOTglBK' => NULL,
        'DOKet' => NULL,
        'GdANo' => NULL,
        'GdKd' => NULL,
        'GdNm' => NULL,
        'DONmSopir' => NULL,
        'DOBookTgl' => NULL,
        'SOCsNm' => NULL,
        'SOAlmt' => NULL,
        'SOTglFnlz' => NULL,
        'SOTgl' => NULL,
        'SOKet' => NULL,
        'CsANo' => NULL,
        'user'  => null,
        'tgl'   => null,
        'doprint'   => 0,
      );
      $data = array_merge($data1,$data);
      $this->load->view('delivery/trdo_form', $data);
      $this->load->view('modal/modal_so_do'); 
    }
  }

  public function read($DOANo="") 
  {
    if ($DOANo!="" && !$this->input->is_ajax_request()) {
      // var_dump("expression");die;
      $this->index("read",$DOANo);
    } else {
      $id = $this->input->post("doano");
      $row = $this->Delivery_model->get_by_id($id);
      if($row || $DOANo=='') {
        $data = array(
          'button'    => 'Read',
          'action'    => site_url('delivery/create_action'),
          'so'        => isset($row->SOANo) ? $row->SOANo : "",
          'DOANo'     => isset($row->DOANo) ? $row->DOANo : "",
          'DOTgl'     => isset($row->DOTgl) ? tgl($row->DOTgl) : "",
          'DOTglBK'   => isset($row->DOTglBK) ? tgl($row->DOTglBK) : "",
          'DOKet'     => isset($row->DOKet) ? $row->DOKet : "",
          'GdANo'     => isset($row->GdANo) ? $row->GdANo : "",
          'GdKd'      => isset($row->GdKd) ? $row->GdKd : "",
          'GdNm'      => isset($row->GdNm) ? $row->GdNm : "",
          'DONmSopir' => isset($row->DONmSopir) ? $row->DONmSopir : "",
          'DOBookTgl' => isset($row->DOBookTgl) ? tgl($row->DOBookTgl) : "",
          'SOCsNm'    => isset($row->SOCsNm) ? $row->SOCsNm : "",
          'SOAlmt'    => isset($row->SOAlmt) ? $row->SOAlmt : "",
          'SOTglFnlz' => isset($row->SOTglFnlz) ? tgl($row->SOTglFnlz) : "",
          'SOTgl'     => isset($row->SOTgl) ? tgl($row->SOTgl) : "",
          'SOKet'     => isset($row->SOKet) ? $row->SOKet : "",
          'CsANo'     => isset($row->CsANo) ? $row->CsANo : "",
          'final'     => isset($row->SOTglFnlz) ? $row->SOTglFnlz : "",
          'user'      => $this->Log_model->lastuser("trdo","DOLsUsr","DOANo",(isset($row->DOANo) ? $row->DOANo : "")),
          'tgl'       => isset($row->DOLsUpd) ? last_tgl($row->DOLsUpd) : "",
          'lunas'     => isset($row->lunas) ? $row->lunas : "",
          'doprint'   => isset($row->DOPrint) ? $row->DOPrint : "",
        );
        $this->load->view('delivery/trdo_read', $data);
      } else {
        echo "notfound";
      }
    }
  }

  public function update() 
  {
    $id = $this->input->post("doano");
    $row = $this->Delivery_model->get_by_id($id);
    $user = $this->session->userdata('user_id');
    if($row) {
      $data = array(
        'button'    => 'Update',
        'action'    => site_url('delivery/create_action'),
        'so'        => $row->SOANo,
        'DOANo'     => $row->DOANo,
        'DOTgl'     => tgl($row->DOTgl),
        'DOTglBK'   => tgl($row->DOTglBK),
        'DOKet'     => $row->DOKet,
        'GdANo'     => $row->GdANo,
        'GdKd'      => $row->GdKd,
        'GdNm'      => $row->GdNm,
        'DONmSopir' => $row->DONmSopir,
        'DOBookTgl' => tgl($row->DOBookTgl),
        'SOCsNm'    => $row->SOCsNm,
        'SOAlmt'    => $row->SOAlmt,
        'SOTglFnlz' => tgl($row->SOTglFnlz),
        'SOTgl'     => tgl($row->SOTgl),
        'SOKet'     => $row->SOKet,
        'CsANo'     => $row->CsANo,
        'doprint'   => isset($row->DOPrint) ? $row->DOPrint : "0",
        'user'      => $this->Log_model->lastuser("trdo","DOLsUsr","DOANo",(isset($row->DOANo) ? $row->DOANo : "")),
        'tgl'       => isset($row->DOLsUpd) ? last_tgl($row->DOLsUpd) : "",
      );
      $this->load->view('delivery/trdo_form', $data);
    } else {
      echo "notfound";
    }
  }

  public function update_faktur() 
  {
    $id = $this->input->post("doano");
    $row = $this->Delivery_model->get_by_id($id);
    $user = $this->session->userdata('user_id');
    if($row) {
      $data = array(
        'button' => 'update_faktur',
        'action' => site_url('delivery/create_action'),
        'so' => $row->SOANo,
        'DOANo' => $row->DOANo,
        'DOTgl' => tgl($row->DOTgl),
        'DOTglBK' => tgl($row->DOTglBK),
        'DOKet' => $row->DOKet,
        'GdANo' => $row->GdANo,
        'GdKd' => $row->GdKd,
        'GdNm' => $row->GdNm,
        'DONmSopir' => $row->DONmSopir,
        'DOBookTgl' => tgl($row->DOBookTgl),
        'SOCsNm' => $row->SOCsNm,
        'SOAlmt' => $row->SOAlmt,
        'SOTglFnlz' => tgl($row->SOTglFnlz),
        'SOTgl' => tgl($row->SOTgl),
        'SOKet' => $row->SOKet,
        'CsANo' => $row->CsANo,
        'user'     => $this->Log_model->lastuser("trdo","DOLsUsr","DOANo",(isset($row->DOANo) ? $row->DOANo : "")),
        'tgl' =>    isset($row->DOLsUpd) ? last_tgl($row->DOLsUpd) : "",
      );
      $this->load->view('delivery/trdo_form_faktur', $data);
    } else {
      echo "notfound";
    }
  }

  public function create_action($cekbo)
  {
    $user = $this->session->userdata("user_id");
    $tr = array(
      'DOANo'     => $this->input->post('DOANo'),
      'DOTgl'     => tgl_convert($this->input->post("DOTgl")),
      'DOTglBK'   => tgl_convert($this->input->post("DOTglBK")),
      'DOKet'     => $this->input->post("DOKet"),
      'GdANo'     => $this->input->post("GdANo"),
      'DONmSopir' => $this->input->post("DONmSopir"),
      'DOBookTgl' => tgl_convert($this->input->post("do_book_tgl"))
    );
    if ($this->input->post("btn")!="update_faktur") {
      $tr['DOLsUpd'] = date("ymdHi");
      $tr['DOLsUsr'] = $user;
    }
    $pdno = $this->input->post('pdno');
    $seq = $this->input->post('seq');
    $pdseri = $this->input->post('pdseri');
    $qtydo_lama = $this->input->post('qtylama');
    $qtydo = $this->input->post('qty');
    $hpp = $this->input->post('hpp');
    $blso = $this->input->post('bl');
    $doano = $this->input->post('DOANo');
    $soano = $this->input->post('so');
    $gdano = $this->input->post('GdANo');
    $no_faktur = $this->input->post('no_faktur');

    $BoANo = $this->Booking_model->nourut("BO");
    if ($doano!='0' && $doano!='' && strlen(trim($doano))==20) {
      $this->db->query("DELETE FROM detdo WHERE DOANo='$doano'");
    }
    $valid = TRUE;
    for ($i=0; $i < count($pdno); $i++) {
      $up = $qtydo[$i]-$qtydo_lama[$i];
      if ($qtydo[$i]>0) {
        $data = array(
          'DOANo'     => $doano, 
          'DDOSeq'    => $seq[$i], 
          'PdANo'     => $pdno[$i], 
          'PdSeri'    => trim($pdseri[$i]), 
          'DDOQty'    => $qtydo[$i],  
          'DDOHPP'    => $hpp[$i],  
          'DDOstBL'   => $blso[$i],
          'NoFaktur'  => (isset($no_faktur[$i])?$no_faktur[$i]:""),
        );
        if ($doano!='0' && $doano!='' && strlen(trim($doano))==20) {
          $this->db->insert("detdo",$data);
        }
        //insert booking
        if ($cekbo=="Y") {
          $det = array(
            'BoANo' => $BoANo,
            'DBoSeq' => $i,
            'PdANo' => $pdno[$i],
            'PdSeri' => trim($pdseri[$i]),
            'DBoQty' => $qtydo[$i],
            'DBoQtyLepas' => "0",
          );
          $this->db->insert('detbook', $det);
          //update stok
          $kondisi = array(
            'GdANo'     => '0000',
            'PdANo'     => $pdno[$i],
            'PdSeri'    => trim($pdseri[$i]),
          );
          $qcekstok = $this->db->where($kondisi)->get("trstok");
          if ($qcekstok->num_rows()>0) {
            $this->db->query("UPDATE trstok 
              SET QtyUpdate=QtyUpdate - ".($qtydo[$i])."
              WHERE GdANo='0000' 
              AND PdSeri='".trim($pdseri[$i])."' 
              AND PdANo='".$pdno[$i]."'");
          } else {
            $stk = array(
              'GdANo'     => '0000',
              'PdANo'     => $pdno[$i],
              'PdSeri'    => trim($pdseri[$i]),
              'QtyAwal'   => '0',
              'QtyUpdate' => (-1*($qtydo[$i])),
            );
            $this->db->insert("trstok",$stk);
          }
        }
      } 
      //$this->db->query("UPDATE detso SET DSOQtyKrm=DSOQtyKrm+".$up." WHERE SOANo='".$soano."' AND PdANo='".$pdno[$i]."' AND DSOSeq='".$seq[$i]."'");
      //update jika qtykirim melebihi
      // $this->db->query("UPDATE detso SET DSOQtyKrm=DSOQty WHERE DSOQtyKrm>DSOQty");
    }
    // insert tr booking
    if ($cekbo=="Y") {
      $booking = array(
        'BoANo'        => $BoANo,
        'BoTgl'        => tgl_convert($this->input->post("DOTgl")),
        'BoTglExp'     => tgl_convert($this->input->post("DOTgl")),
        'BoKet'        => $this->input->post('DOKet'),
        'BoPrint'      => '0',
        'BoLsUpd'      => date("ymdHi"),
        'BoLsUsr'      => $this->session->userdata("user_id"),
        'SOANo'        => $this->input->post('DOANo'),
      );
      $this->Booking_model->insert($booking);
      $this->Log_model->log("CREATE BOOKING ref DO ".$BoANo." - ".$this->input->post('DOANo'));
    }

    //update qtykirim so
    $this->db->query("UPDATE detso a
      INNER JOIN 
      (SELECT a.SOANo, a.PdANo, a.dsoqtykrm, a.dsoseq, a.DSOQty, SUM(IFNULL(DDOQty,0)) + SUM(IFNULL(DPOQty,0)) kirim FROM detso a 
      LEFT JOIN detdo b ON a.SOANo=LEFT(b.DOANo,15) AND a.dsoseq=b.ddoseq and a.pdano=b.pdano
      LEFT JOIN detporefso c ON a.SOANo=LEFT(c.psano,15) AND a.dsoseq=c.dpsseq and a.pdano=c.pdano
      WHERE a.SOANo='".$soano."'
      GROUP BY a.PdANo, a.DSOSeq) b
      ON a.SOANo=b.SOANo and a.pdano=b.pdano and a.dsoseq=b.dsoseq
      SET a.dsoqtykrm=b.kirim
      where a.soano='".$soano."'");

    if ($valid) {
      if ($this->input->post("btn")=="Simpan") {
        $this->Delivery_model->insert($tr);
        $this->Log_model->log("CREATE DO ".$doano." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
        echo "simpan";
      } elseif($this->input->post("btn")=="Update"){
        $this->Delivery_model->update($doano,$tr);
        $this->Log_model->log("EDIT DO ".$doano." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
        echo "edit";
      } elseif($this->input->post("btn")=="update_faktur") {
        $this->Delivery_model->update($doano,$tr);
        $this->Log_model->log("EDIT NO FAKTUR DO ".$doano." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
        echo "edit";
      }
    } else {
      echo "error";
    }
  }

  public function insert_booking()
  {
    $tgl   = substr(tgl_convert($this->input->post('BoTgl',TRUE)),2,4);
    $BoANo = $this->input->post('BoANo');
    $ket   = "i";
    if ($BoANo=="" || $BoANo==null) {
      $BoANo = $this->Booking_model->nourut("BO");
      $ket = "i";
    } else {
      $ket = "u";
    }
    $produks    = $this->input->post("inPdANo");
    $pdseri     = $this->input->post("inpdseri");
    $DBoQty     = $this->input->post("inDBoQty");
    $lepas      = $this->input->post("inlepas");
    $lepas_lama = $this->input->post("inlepas_lama");
    $qty_lama   = $this->input->post('inqty_lama');
    $valid_stok = false;
    for ($i=1; $i <= count($produks); $i++) {
      $cek_stok = $this->db->query("SELECT SUM(a.QtyAwal+a.QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok
        WHERE GdANo='0000' AND PdANo='".$produks[$i]."' AND PdSeri='".trim($pdseri[$i])."'),0) AS stok,b.PdJasa, b.PdNm 
        FROM trstok a 
        left join msprod b on a.PdANo=b.PdANo
        WHERE b.PdANo='".$produks[$i]."' AND a.PdSeri='".trim($pdseri[$i])."'
        and GdANo<>'0000'")->row();
      $stok       = isset($cek_stok->stok)?$cek_stok->stok:0;
      $upqty      = $DBoQty[$i]-$lepas[$i];
      $cek_update = $DBoQty[$i]-$qty_lama[$i];
      $valid_stok = true;
      if ($stok < $upqty && $cek_update > 0 && $cek_stok->PdJasa=="N") {
        $valid_stok = false;
        echo "Produk : ".$produks[$i]." ".$cek_stok->PdNm;
        echo "\nSeri : ".trim($pdseri[$i]);
        echo "\nQuantity produk tidak mencukupi";
        echo "\nAkan Booking : ".$upqty;
        $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
          WHERE PdANo='".$produks[$i]."' AND PdSeri='".trim($pdseri[$i])."' AND GdANo<>'0000'")->row();
        $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
        echo "\nStok Total : ".$stok_total." (".$stok.")";
        $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
          WHERE PdANo='".$produks[$i]."' AND PdSeri='".trim($pdseri[$i])."' AND GdANo='0000'")->row();
        $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
        echo "\nBooking : ".$stok_booking;
        echo "\nQTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking);
        break;
      }
    }

    if ($valid_stok) {
      //simpan detbook
      if ($BoANo!="" && $BoANo!="0" && strlen($BoANo)==15) {
        $q = $this->db->query("SELECT * FROM detbook WHERE BoANo='$BoANo'");
        foreach ($q->result() as $row) {
          //update stok
          $kondisi = array(
            'GdANo'     => '0000',
            'PdANo'     => $row->PdANo,
            'PdSeri'    => $row->PdSeri,
          );
          $q = $this->db->where($kondisi)->get("trstok");
          if ($q->num_rows()>0) {
            $this->db->query("UPDATE trstok 
              SET QtyUpdate=QtyUpdate - ".($row->DBoQty-$row->DBoQtyLepas)."
              WHERE GdANo='0000' 
              AND PdSeri='".$row->PdSeri."' 
              AND PdANo='".$row->PdANo."'");
          } else {
            $stk = array(
              'GdANo'     => '0000',
              'PdANo'     => $row->PdANo,
              'PdSeri'    => $row->PdSeri,
              'QtyAwal'   => '0',
              'QtyUpdate' => (-1*($row->DBoQty-$row->DBoQtyLepas)),
            );
            $this->db->insert("trstok",$stk);
          }
          //log hisstok
          $dthisstok = array(
            'noref' => $BoANo, 
            'PdANo' => $row->PdANo, 
            'PdSeri' => $row->PdSeri, 
            'GdANo' => "0000", 
            'in' => (-1*($row->DBoQty-$row->DBoQtyLepas)), 
            'out' => 0,
            'tanggal' => tgl_convert($this->input->post("BoTgl")),
            'lastupdate' =>date('ymdHi'),
            'lastuser' => $this->session->userdata("user_id"),
            'ket' => $this->input->post('BoKet'),
          );
          $jnstr = ($ket=="i"?"CREATE BOOKING":"EDIT BOOKING");
          $this->Log_model->in_hisstok($jnstr,$dthisstok);
        }
        $this->db->query("DELETE FROM detbook WHERE BoANo='$BoANo'");
      }

      for ($i=1; $i <= count($produks); $i++) {
        $lps = isset($lepas[$i])?$lepas[$i]:0;
        $det = array(
          'BoANo' => $BoANo,
          'DBoSeq' => $i,
          'PdANo' => $produks[$i],
          'PdSeri' => trim($pdseri[$i]),
          'DBoQty' => convert_rupiah($DBoQty[$i]),
          'DBoQtyLepas' => convert_rupiah($lps),
        );
        $this->db->insert('detbook', $det);
        //update trstok
        $kondisi = array(
          'GdANo'     => '0000',
          'PdANo'     => $produks[$i],
          'PdSeri'    => trim($pdseri[$i]),
        );
        $q = $this->db->where($kondisi)->get("trstok");
        if ($q->num_rows()>0) {
          $this->db->query("UPDATE trstok 
            SET QtyUpdate=QtyUpdate + ".($DBoQty[$i]-$lps)."
            WHERE GdANo='0000' 
            AND PdSeri='".trim($pdseri[$i])."' 
            AND PdANo='".$produks[$i]."'");
        } else {
          $stk = array(
            'GdANo'     => '0000',
            'PdANo'     => $produks[$i],
            'PdSeri'    => trim($pdseri[$i]),
            'QtyAwal'   => '0',
            'QtyUpdate' => ($DBoQty[$i]-$lps),
          );
          $this->db->insert("trstok",$stk);
        }
        //log hisstok
        $dthisstok = array(
          'noref' => $BoANo, 
          'PdANo' => $produks[$i], 
          'PdSeri' => trim($pdseri[$i]), 
          'GdANo' => "0000", 
          'in' => ($DBoQty[$i]-$lps), 
          'out' => 0,
          'tanggal' => tgl_convert($this->input->post("BoTgl")),
          'lastupdate' =>date('ymdHi'),
          'lastuser' => $this->session->userdata("user_id"),
          'ket' => $this->input->post('BoKet'),
        );
        $jnstr = ($ket=="i"?"CREATE BOOKING":"EDIT BOOKING");
        $this->Log_model->in_hisstok($jnstr,$dthisstok);
      }

      $tr = array(
        'BoANo'        => $BoANo,
        'BoTgl'        => tgl_convert($this->input->post("BoTgl")),
        'BoTglExp'     => tgl_convert($this->input->post("BoTglExp")),
        'BoKet'        => $this->input->post('BoKet'),
        'BoPrint'      => '0',
        'BoLsUpd'      => date("ymdHi"),
        'BoLsUsr'      => $this->session->userdata("user_id"),
        'SOANo'        => $this->input->post('so'),
      );
      if ($ket=="i") {
        $this->Booking_model->insert($tr);
        echo"simpan|".$BoANo;
        $this->Log_model->log("CREATE BOOKING ".$this->input->post('BoANo'));
      } elseif ($ket=="u") {

      }
    }
  }

  public function delete() 
  {
    $id = $this->input->post("doano");
    $row1 = $this->Delivery_model->get_by_id($id);
    if (isset($row1->DOANo)) {
      // Jika sudah BK maka tidak dapat dihapus
      if ($row1->DOTglBK=="") {
      //jika sudah ada RJ tidak dapat dihapus
        $soano = substr($id, 0 , 15);
        $cek = $this->db->query("SELECT a.RJANo FROM trretj a WHERE LEFT(a.RJANo,15)='$soano'")->num_rows();
        if ($cek>0) {
          echo 'RJ';
          die;
        }
        $this->Delivery_model->delete($id);
      //update qtykirim so
        $this->db->query("UPDATE detso a
          INNER JOIN 
          (SELECT a.SOANo, a.PdANo, a.dsoqtykrm, a.dsoseq, a.DSOQty, SUM(IFNULL(DDOQty,0)) + SUM(IFNULL(DPOQty,0)) kirim FROM detso a 
          LEFT JOIN detdo b ON a.SOANo=LEFT(b.DOANo,15) AND a.dsoseq=b.ddoseq and a.pdano=b.pdano
          LEFT JOIN detporefso c ON a.SOANo=LEFT(c.psano,15) AND a.dsoseq=c.dpsseq and a.pdano=c.pdano
          WHERE a.SOANo='".$soano."'
          GROUP BY a.PdANo, a.DSOSeq) b
          ON a.SOANo=b.SOANo and a.pdano=b.pdano and a.dsoseq=b.dsoseq
          SET a.dsoqtykrm=b.kirim
          where a.soano='".$soano."'");
        $this->Log_model->log("HAPUS DO ".$id." GUDANG: ".$row1->GdKd." ".$row1->GdNm);
        echo "OK";
      } else {
        echo "BK";
      }
    } else {
      echo "notfound";
    }
  }

  function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
  {
    if ($id!=NULL) {
      $this->Delivery_model->update_print(str_replace_first("-","/",$id));
      if ($tipe=='pdf') {
        $data = array(
          'data' => $this->Delivery_model->get_by_id(str_replace_first("-","/",$id)),
          'pd'  => $this->Delivery_model->get_detdo(str_replace_first("-","/",$id)),
          'ket'    => $ket
        );
        $html = $this->load->view('delivery/trdo_pdf', $data, TRUE);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output();
      } else {
        $data = array(
          'data' => $this->Delivery_model->get_by_id(str_replace_first("-","/",$id)),
          'pd'  => $this->Delivery_model->get_detdo(str_replace_first("-","/",$id)),
          'ket'    => $ket
        );
        $this->load->view('delivery/trdo_pdf', $data);
      }
    } else {
      echo "notfound";
    }
  }

#ajax
  function cari(){
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query",TRUE);
      $data = $this->db->query("SELECT a.*, SUM(b.DSOQty) sqty, SUM(b.DSOQtyKrm) sqtykrm FROM trso a
        LEFT JOIN detso b ON a.SOANo=b.SOANo
        where a.SOANo like '%".$keyword."%' OR a.SOCsNm like '%".$keyword."%' 
        GROUP BY a.SOANo
        HAVING SUM(b.DSOQty)>SUM(b.DSOQtyKrm)
        ORDER BY a.SOANo DESC
        limit 20");
      $arr['query'] = $keyword;
      foreach($data->result() as $row){
        $arr['suggestions'][] = array(
          'value'         => $row->SOANo.' - '.$row->SOCsNm,
          'id'            => $row->SOANo,
          'tgl'           => tgl($row->SOTgl),
          'csano'         => $row->CsANo,
          'csnm'          => $row->SOCsNm,
          'almt'          => $row->SOAlmt,
          'ket'           => $row->SOKet,
          'tglfinalize'   => tgl($row->SOTglFnlz),
        );
      }
      if ($data->num_rows()>0) {
        echo json_encode($arr);
} else {       // jika tidak ditemukan
  $arr['suggestions'][] = array(
    'value'         => "SO tidak ditemukan",
    'id'            => "",
    'tgl'           => "",
    'csano'         => "",
    'csnm'          => "",
    'almt'          => "",
    'ket'           => "",
    'tglfinalize'   => "",
  );
  echo json_encode($arr);
}
}
}

function get_do_id()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $so = $this->input->post("so");
    if ($so!="") {
      $id = $this->Delivery_model->get_new_doid($so);
      $data_so = $this->So_model->get_id_so($so);
      $arr['SOTgl'] = $data_so->SOTgl;
      $arr['SOTglFnlz'] = $data_so->SOTglFnlz;
      $arr['SOCsNm'] = $data_so->SOCsNm;
      $arr['SOKet'] = $data_so->SOKet;
      $arr['SOAlmt'] = $data_so->SOAlmt;
      $arr['id_do'] = $id;
      echo json_encode($arr);
    } else {
      echo "";
    }
  }
}

function clear_tmp()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $this->Delivery_model->clearTmp();
    echo "tmp cleared";
  }
}

function cek_do()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $so = $this->input->post("so");
    if ($this->Delivery_model->is_sudah_do($so)) {
      echo "Y";
    } else {
      echo "N";
    }
  }
}

function get_produk($ket = NULL) {  
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $q = $this->Delivery_model->tampil_produk($this->input->post("so"),$this->input->post("do"));
      // echo "<pre>";var_dump($q);die;
    $i = 0; 
    foreach ($q as $row) {
      $i++; $j = $i-1;
      echo '<tr '.(($row->DDOQty!=NULL || $row->DDOQty==0)?'class="success"':'').'>';
      echo '<td class="text-center">'.$i.'</td>';
      if ($ket == "read") {
        echo '<td class="faktur">'.$row->NoFaktur.'<input type="hidden" name="seq['.($i-1).']" value="'.$row->DDOSeq.'"></span></td>';
      } elseif($ket == "update_faktur") {
        $r = ($row->DDOQty==NULL && $row->DDOQty==0)?"readonly":"";
        echo '<td class="text-center faktur">
        <div class="input-group">
        <input type="text" style="width:200px;" class="form-control input-sm no_faktur" '.$r.' name="no_faktur['.$j.']" value="'.$row->NoFaktur.'">
        <div class="input-group-btn">
        <button type="button" class="btn btn-sm btn-warning" onclick="copy_faktur($(this))" title="Copy Faktur"><i class="fa fa-copy"></i></button>
        </div>
        </div>
        </td>';
      } else {
        echo '<td class="text-center faktur" style="display:none;">
        <input type="hidden" name="no_faktur['.$j.']" value="'.$row->NoFaktur.'">
        </td>';
      }
      echo '<td class="text-center">'.$row->PdKonsy.'</td>
      <td class="text-center">'.$row->SpANo.'</td>
      <td class="text-center">'.$row->PdJasa.'</td>
      <td class="text-center"><a target="_blank" href="'.base_url().'produk?q='.$row->PdANo.'">'.$row->PdANo.'</a></td>
      <td><a target="_blank" href="'.base_url().'produk?q='.$row->PdANo.'">'.$row->PdNm.'</a></td>
      <td>'.$row->MrNm.'</td>
      <td class="text-center">'.$row->PdSat.'</td>';
      if ($ket == "read") {
        echo '<td >'.$row->PdSeri.'</td>';
      } elseif ($ket=="update_faktur") {
        echo '<td>'.$row->PdSeri.'
        <input type="hidden" name="pdseri['.$j.']" value="'.$row->PdSeri.'">
        <input type="hidden" name="pdno['.$j.']" value="'.$row->PdANo.'">
        <input type="hidden" name="qtylama['.$j.']" value="'.(is_null($row->DDOQty)?0:$row->DDOQty).'">
        <input type="hidden" name="hpp['.$j.']" value="'.(is_null($row->DSOHPP)?0:$row->DSOHPP).'">
        <input type="hidden" name="bl['.$j.']" value="'.$row->DSOstBL.'">
        <input type="hidden" name="seq['.$j.']" value="'.$row->DSOSeq.'">
        </td>';
      } else {
        echo '<td>
        <input type="text" style="width:100px;" class="form-control input-sm" name="pdseri['.$j.']" value="'.$row->PdSeri.'">
        <input type="hidden" name="pdno['.$j.']" value="'.$row->PdANo.'">
        <input type="hidden" name="qtylama['.$j.']" value="'.(is_null($row->DDOQty)?0:$row->DDOQty).'">
        <input type="hidden" name="hpp['.$j.']" value="'.(is_null($row->DSOHPP)?0:$row->DSOHPP).'">
        <input type="hidden" name="bl['.$j.']" value="'.$row->DSOstBL.'">
        <input type="hidden" name="seq['.$j.']" value="'.$row->DSOSeq.'">
        </td>';
      }
      echo '<td class="text-center">'.$row->DSOQty.'</td>
      <td class="text-center">'.$row->DSOQtyRJ.'</td>
      <td class="text-center">'.$row->DSOQtyKrm.'</td>';
      if ($ket == "read") {
        echo '<td class="text-center">'.(is_null($row->DDOQty)?0:$row->DDOQty).'</td>';
      } elseif ($ket=="update_faktur") {
        echo '<td class="text-center">'.(is_null($row->DDOQty)?0:$row->DDOQty).'
        <input type="number" style="display:none;" name="qty['.$j.']" value="'.(is_null($row->DDOQty)?0:$row->DDOQty).'">
        </td>';
      } else {
        if ($ket=="Update") {
          $r = ($row->DSOQty-$row->DSOQtyKrm<=0 && $row->DDOQty==0 || $row->sj=="YA")?"readonly":"";
          echo '<td ><input style="width:70px;" type="number" class="form-control input-sm" name="qty['.$j.']" '.$r.' min="0" 
          max="'.($row->DSOQty-$row->DSOQtyKrm+$row->DDOQty).'" value="'.(is_null($row->DDOQty)?0:$row->DDOQty).'" data-gd="'.$row->DSOGdg.'"></td>';
        } elseif($ket=="Simpan") {
          $r = $row->DSOQty-$row->DSOQtyKrm<=0?"readonly":"";
          echo '<td ><input style="width:70px;" type="number" class="form-control input-sm" name="qty['.$j.']" '.$r.' min="0" 
          max="'.($row->DSOQty-$row->DSOQtyKrm).'" value="'.(is_null($row->DDOQty)?0:$row->DDOQty).'" data-gd="'.$row->DSOGdg.'"></td>';
        }
      }
      echo '<td class="text-center">'.$row->SpKonsy.'</td>
      <td class="text-center"><a href="'.base_url('surat_jalan').'?q='.$row->SJANo.'" target="_blank">'.$row->sj.'</a></td>
      <td class="text-center">'.$row->DSOGdg.'</a></td>
      </tr>';
    }
  }
}
public function batal_bk($bo="N")
{
  $this->db->trans_start();
  $do = $this->input->post("do");
  $tgl = $this->input->post("tgl");
  $key = $this->Delivery_model->get_by_id($do);
  $this->Log_model->log("DO BATAL BARANG KELUAR (BK) ".$do." GUDANG: ".$key->GdANo." ".$tgl);
  $data = $this->Delivery_model->get_detdo($do);
  if ($bo=="Y") {
    $tgl1 = date("Ymd");
    $BoTglExp = date('Ymd', strtotime('+14 days', strtotime($tgl1)));
    $tr = array(
      'BoANo'        => "yk.BO".substr($do, 5,20),
      'BoTgl'        => $tgl1,
      'BoTglExp'     => $BoTglExp,
      'BoKet'        => "BOOKING SYSTEM [REF DO BK] ".$do,
      'BoPrint'      => '0',
      'BoLsUpd'      => date("ymdHi"),
      'BoLsUsr'      => $this->session->userdata("user_id"),
      'SOANo'        => $do,
    );
    $this->db->insert('trbook', $tr);
    $i=0;
    foreach ($data as $row) {
      $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate + (".$row->DDOQty.") 
        WHERE GdANo='".trim($row->GdANo)."' AND PdANo='".trim($row->PdANo)."' AND PdSeri='".trim($row->PdSeri)."'");
      //booking
      $det = array(
        'BoANo' => "yk.BO".substr($do, 5,20),
        'DBoSeq' => $i++,
        'PdANo'  => $row->PdANo,
        'PdSeri' => $row->PdSeri,
        'DBoQty' => $row->DDOQty,
        'DBoQtyLepas' => 0,
      );
      $this->db->insert('detbook', $det);
      //update stok
      $kondisi = array(
        'GdANo'     => '0000',
        'PdANo'     => $row->PdANo,
        'PdSeri'    => $row->PdSeri,
      );
      $q = $this->db->where($kondisi)->get("trstok");
      if ($q->num_rows()>0) {
        $this->db->query("UPDATE trstok 
          SET QtyUpdate=QtyUpdate + ".($row->DDOQty)."
          WHERE GdANo='0000'
          AND PdSeri='".$row->PdSeri."' 
          AND PdANo='".$row->PdANo."'");
      } else {
        $stk = array(
          'GdANo'     => '0000',
          'PdANo'     => $row->PdANo,
          'PdSeri'    => $row->PdSeri,
          'QtyAwal'   => '0',
          'QtyUpdate' => $row->DDOQty,
        );
        $this->db->insert("trstok",$stk);
      }
    }
    $this->db->query("UPDATE trdo SET DOTglBK='' WHERE DOANo='$do'");
  }else{
    foreach ($data as $row) {
      $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate + (".$row->DDOQty.") 
        WHERE GdANo='".trim($row->GdANo)."' AND PdANo='".trim($row->PdANo)."' AND PdSeri='".trim($row->PdSeri)."'");
      //log hisstok
      $dthisstok = array(
        'noref' => $do, 
        'PdANo' => $row->PdANo, 
        'PdSeri' => $row->PdSeri, 
        'GdANo' => $row->GdANo, 
        'in' => 0, 
        'out' => (-1*$row->DDOQty),
        'tanggal' => date('Ymd'),
        'lastupdate' =>date('ymdHi'),
        'lastuser' => $this->session->userdata("user_id"),
        'ket' => $row->DOKet,
      );
      $this->Log_model->in_hisstok("DO BATAL BK",$dthisstok);
    }
    $this->db->query("UPDATE trdo SET DOTglBK='' WHERE DOANo='$do'");
  }
  echo "BK";

  $this->db->trans_complete();
  if (!$this->db->trans_status())
  {
    echo "ERROR: ".$this->db->_error_message();
  } 
      //Batal BK
}

public function cek_aproval_sj()
{
  $doano = $this->input->post("doano");
  if ($doano!="") {
    if (cek_akses("apvsjdo")) {
      $cek = $this->db->query("SELECT * FROM detsj a 
        INNER JOIN trsj b ON a.SJANo=b.SJANo
        WHERE DSJRefNo='$doano' AND b.SJAppUsr!=''")->num_rows();
      if ($cek>0) {
        echo "TRUE";
      } else {
        echo "FALSE";
      }
    } else {
      echo "TRUE";
    }
  } else {
    echo "NF";
  }
}

public function bk()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $this->db->trans_start();
    $do = $this->input->post("do");
    $tgl = $this->input->post("tgl");
    $row = $this->Delivery_model->get_by_id($do);
    if (isset($row->DOANo)) {
      $ex = explode('/', $tgl);
      $tgl = $ex['2'].$ex['1'].$ex['0'];
      if ($row->DOTglBK=="" OR $row->DOTglBK==NULL) {
        $data = $this->Delivery_model->get_detdo($do);
        $valid_stok = true;
        if(!$data) {
          $valid_stok = false;
        }
        if (count($data)<=0) {
          $valid_stok = false;
        }
        foreach ($data as $row) {
          $cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate) stok,b.PdJasa FROM trstok a
            left join msprod b on a.PdANo=b.PdANo
            WHERE b.PdJasa='N' and a.GdANo='".$row->GdANo."' 
            AND a.PdANo='".$row->PdANo."' AND a.PdSeri='".$row->PdSeri."'")->row();
          $stok = isset($cek_stok->stok)?$cek_stok->stok:0;

          $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
            WHERE PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."' AND GdANo<>'0000'")->row();
          $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
          $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
            WHERE GdANo='0000' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
          $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
          $sisa_stlh_book = $stok_total - $stok_booking;

          if (($stok<$row->DDOQty || $sisa_stlh_book < $row->DDOQty) && $row->PdJasa=="N") {
            $valid_stok = false;
            echo "Produk : ".$row->PdANo." ".$row->PdNm;
            echo "<br /> Seri : ".$row->PdSeri;
            echo "<br /> Quantity produk tidak mencukupi";
            echo "<br /> Akan BK : ".$row->DDOQty;
            echo "<br /> QTY Gudang : ".$stok;
            echo "<br /> Stok Total : ".$stok_total;
            echo "<br /> Booking : ".$stok_booking;
            echo "<br /> QTY Tersedia (Stok Total - Booking) : ".$sisa_stlh_book;
            echo "<hr /> ";
          }               
        }

        if ($valid_stok) {
          $data = $this->Delivery_model->get_detdo($do);
          foreach ($data as $row) {
      //update trstok
            $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate - (".$row->DDOQty.") 
              WHERE GdANo='".$row->GdANo."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
          }
          $this->db->query("UPDATE trdo SET DOTglBK='$tgl' WHERE DOANo='$do'");
          $this->db->query("UPDATE trdo set DOLsUpd='".date('ymdHi')."', DOLsUsr='".$this->session->userdata("user_id")."' where DOANo='".$do."'");
          $this->Log_model->log("DO BARANG KELUAR (BK) ".$do." GUDANG: ".$row->GdANo." ".$tgl);
echo "OK";       //Sukses bk
}
}
} else {
echo "NF";       //Tidak Ditemkan (Not Found)
}

$this->db->trans_complete();
if (!$this->db->trans_status())
{
  echo "ERROR: ".$this->db->_error_message();
} 
}
}

function faktur($id = NULL){
  if ($id!=NULL) {
    $this->Delivery_model->update_faktur(str_replace("_","/",$id));
    $SOANo = explode('-', $id);
    $SOANo = $SOANo[0];
    $data = array(
      'SOdata' => $this->Delivery_model->get_by_id(str_replace("_","/",$id)),
      'SO_pd'  => $this->Delivery_model->get_detdo(str_replace("_","/",$id)),
      'bayar'  => $this->So_model->get_bayar_so(str_replace("_","/",$SOANo)),
      'ket'    => null,
    );
    $this->load->view('delivery/faktur', $data);
  } else {
    redirect(site_url('delivery'));
  }
}

function save_seri() {
  $do = $this->input->post('doid');
  $seri = $this->input->post('doseri');
  $seq = $this->input->post('seq');
  for ($i=0; $i < count($seq); $i++) {
    if (isset($seri[$i])) {
      $this->db->query("UPDATE detdo SET PDSeri='".$seri[$i]."' WHERE DOANo='$do' AND DDOSeq='".$seq[$i]."'");
    }
  }
  $this->Log_model->log("EDIT SERI DO ".$do." ");
  echo "ok";
}


      // end

}


<?php



if (!defined('BASEPATH'))

  exit('No direct script access allowed');



class Pr extends CI_Controller {

  var $tmp_folder;

  var $lamp_folder;



  function __construct() {

    parent::__construct();

    $this->load->model(array('Pr_model', 'Log_model'));

    $this->tmp_folder = "upload/foto_produk/tempo/";

    $this->lamp_folder = "upload/lampiran/";

    cek_session();

  }



  public function index($act = null, $id = null) {

    $this->load->library('Ajax_pagination');

    $config['target']      = '#tbl_data';

    $config['link_func']   = 'getData';

    $config['keyword']     = '#keyword';

    $config['base_url']    = base_url().'pr/search';

    $this->ajax_pagination->initialize($config);

    $pr_script = $this->ajax_pagination->create_script();



    $data = array(

      'act'               => $act,

      'id_sct'            => $id,

      'pr_data'           => NULL,

      'q'                 => NULL,

      'pagination'        => NULL,

      'total_rows'        => NULL,

      'start'             => NULL,

      'pr_script'         => $pr_script

    );



    $this->load->view('template');

    $this->load->view('pr/pr_list', $data);

    $this->load->view('footer');

    $this->session->unset_userdata('message');

  }



  public function search($pg = 0) {

    $this->load->library('Ajax_pagination');

    $this->perPage = 0;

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

      $totalRec = $this->Pr_model->total_rows($q, $param);

      $this->perPage = 20;

      $start = 0;

      if ($totalRec > $this->perPage) {

        $totalRec = $this->perPage;

      }

    } else {

      $totalRec = $this->Pr_model->total_rows($q, $param);

    }

    $order = "ASC";

    if ($this->input->post('desc') == "true") {

      $order = "DESC";

    }

    $pr = $this->Pr_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    // echo "<pre>";var_dump($pr);die;



    $config['target']      = '#tbl_data';

    $config['keyword']     = '#keyword';

    $config['num_links']   = 3;

    $config['base_url']    = base_url().'pr/search';

    $config['total_rows']  = $totalRec;

    $config['per_page']    = $this->perPage;

    $this->ajax_pagination->initialize($config);



    $data = array(

      'pr_data'    => $pr,

      'q'          => $q,

      'pagination' => $this->ajax_pagination->create_links(),

      'total_rows' => $config['total_rows'],

      'start'      => $start,

    );



    $this->load->view('pr/pr_list_ajax', $data, FALSE);

  }



  private function modal_cari_produk($url = '') {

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



  public function read() {

    $id = $this->input->post("prano");

    $row = $this->Pr_model->get_by_id($id);

    if($row=='false') {

      echo $row;

    } else {

      $time = $stat_color = $code = '';

      $status = 'Pending';

      if(isset($row->PRAppTime) && !empty($row->PRAppTime)) {

        $time = last_tgl(substr($row->PRAppTime, 2));

        $code = substr($row->PRAppTime, 0, 1);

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

      $data = array(

        'button'     => 'Read',

        'action'     => "",

        'PRTgl'      => isset($row->PRTgl) ? tgl($row->PRTgl) : "",

        'PRANo'      => isset($row->PRANo) ? $row->PRANo : "",

        'PRKet'      => isset($row->PRKet) ? $row->PRKet : "",

        'PRTag'      => isset($row->PRTag) ? $row->PRTag : "",

        'PRLsUsrNm'  => isset($row->PRLsUsrNm) ? $row->PRLsUsrNm : "",

        'PRLsUpd'    => isset($row->PRLsUpd) ? $row->PRLsUpd : "",

        'POANo'      => isset($row->POANo) ? $row->POANo : "",

        'PRUsr'      => isset($row->PRUsr) ? $row->PRUsr : "",

        'PRPT'       => isset($row->PRPT) ? $row->PRPT : "",

        'code'       => $code,

        'status'     => $status,

        'stat_color' => $stat_color,

        'PRAppTime'  => $time,

        'PRAppUsrNm' => isset($row->PRAppUsrNm) && !empty($row->PRAppUsrNm) ? 'Oleh: '.$row->PRAppUsrNm : "",

        'PRAppAlsn'  => isset($row->PRAppAlsn) ? $row->PRAppAlsn : ""

      );

      $this->load->view('pr/pr_read', $data);

    }

  }



  public function create() {

    $data1 = $this->modal_cari_produk('rb/cari_produk');

    $data = array(

      'button'    => 'Simpan',

      'action'    => site_url('pr/create_action'),

      'PRANo'     => NULL,

      'PRTgl'     => date('d/m/Y'),

      'PRKet'     => NULL,

      'PRTag'     => NULL,

      'PRUsr'     => NULL,

      'PRLsUsrNm' => NULL,

      'PRLsUpd'   => NULL,

      'PRPT'      => NULL,

      // 'PRKet'     => "TEST IT",

      // 'PRUsr'     => "YUDHA",

    );



    $this->load->view('pr/pr_form', $data);

    $this->load->view('modal/modal_cari_produk', $data1);

  }



  public function create_action() {

    $this->db->trans_start();

    $tgl   = substr(tgl_convert($this->input->post('pr_tgl', TRUE)), 2, 4);

    $PRANo = $this->input->post('PRANo');

    $ket   = "i";

    if ($PRANo == "" || $PRANo == null) {

      $PRANo = $this->Pr_model->get_new_rpID("PR", $tgl);

    } else {

      $ket = "u";

    }



    $dat = array(

      'PRANo'   => $PRANo,

      'PRTgl'   => tgl_convert($this->input->post('pr_tgl')),

      'PRKet'   => $this->input->post('pr_ket'),

      'PRTag'   => $this->input->post('pr_tag'),

      'PRUsr'   => $this->input->post('SaANo'),

      'PRPT'    => $this->input->post('PRPT'),

      'PRLsUpd' => date("ymdHi"),

      'PRLsUsr' => $this->session->userdata("user_id")

    );



    $produks = $this->input->post("PdANo");

    $dpoket  = $this->input->post("dpoket");

    $DPRQty  = $this->input->post("DPRQty");

    $qtybm   = $this->input->post("qtybm");

    $hpp     = $this->input->post("hpp");

    $inseq   = $this->input->post("inseq");

	

    if($ket=="u") {

      $this->Pr_model->delete_det($PRANo, $this->tmp_folder);

    }



    $fldrnm  = str_replace('/', '-', $PRANo);

    $path    = $this->lamp_folder.$fldrnm;

    for($i=1; $i<=count($produks); $i++) {

      if($produks[$i]=='00000000') {

        $foto = base64_to_image($this->input->post('foto')[$i], $this->tmp_folder.date('ymdhis').$i);

      } else {

        $foto = '';

      }



      $detpr = [

        'PRANo'     => $PRANo,

        'DPRSeq'    => $inseq[$i],

        'PdANo'     => $produks[$i],

        'dpoket'    => $dpoket[$i],

        'DPRQty'    => $DPRQty[$i],

        'DRPPdNm'   => $this->input->post("PdNm")[$i],

        'MrANo'     => $this->input->post("MrANo")[$i],

        'DRPMrNm'   => $this->input->post("MrNm")[$i],

        'DRPPdSat'  => $this->input->post("PdSat")[$i],

        'DPRLamp1'  => $ket=="u" ? $this->update_lamp($path, $i, $inseq[$i], 'a') : $this->upload_lamp($path, $i, $inseq[$i], 'a'),

        'DPRLamp2'  => $ket=="u" ? $this->update_lamp($path, $i, $inseq[$i], 'b') : $this->upload_lamp($path, $i, $inseq[$i], 'b'),

        'DPRLamp3'  => $ket=="u" ? $this->update_lamp($path, $i, $inseq[$i], 'c') : $this->upload_lamp($path, $i, $inseq[$i], 'c'),

        'DRPPdFoto' => $foto

      ];

      $this->db->insert('detpr', $detpr);

    }

    if($ket=="i") {

      $this->Pr_model->insert($dat);

      $this->Log_model->log("CREATE PR ".$PRANo." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));

      echo "simpan|".$PRANo;

    } elseif ($ket == "u") {

      $this->Pr_model->update($PRANo, $dat);

      $this->Log_model->log("EDIT PR ".$PRANo." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));

      echo "edit|".$PRANo;

    }

    $this->db->trans_complete();

    if ($this->db->trans_status()===FALSE) {

      echo "ERROR: ".$this->db->_error_message();

    }

  }



  private function upload_lamp($path, $i, $idx, $type) {

    $filenm = '';

    if($_FILES['lamp'.$type]['size'][$i] > 1) {

      $filenm = $idx.$type.'-'.basename($_FILES['lamp'.$type]['name'][$i]);

      if(!file_exists($path)) {

        mkdir($path, 0777, true);

      }

      $target = $path.'/'.$filenm;

      move_uploaded_file($_FILES['lamp'.$type]['tmp_name'][$i], $target);

    }

    return $filenm;

  }



  private function update_lamp($path, $i, $idx, $type) {

    $filenm = '';

    $do_upl = false;

    if(isset($this->input->post("lamp".$type."-on")[$i])) { 

      $on = $this->input->post("lamp".$type."-on")[$i];

      $nn = $this->input->post("lamp".$type."-nn")[$i];



      if(empty($on) && !empty($nn)) {

        //kosong->isi

        $do_upl = true;

      } elseif($nn==':') {

        //isi->kosong

        @unlink($path.'/'.$on);

      } elseif(!empty($on) && empty($nn)) {

        //isi->tetap

        $filenm = $on;

      } elseif(!empty($on) && !empty($nn) && ($on!=$nn)) {

        //isi->ganti

        @unlink($path.'/'.$on);

        $do_upl = true;

      }

    } else {

      $do_upl = true;

    }



    if($do_upl) { 

      $filenm = $this->upload_lamp($path, $i, $idx, $type);

      // if($_FILES['lamp'.$type]['size'][$i] > 1) {

      //   $filenm = $idx.$type.'-'.basename($_FILES['lamp'.$type]['name'][$i]);

      //   if(!file_exists($path)) {

      //     mkdir($path, 0777, true);

      //   }

      //   $target = $path.'/'.$filenm;

      //   move_uploaded_file($_FILES['lamp'.$type]['tmp_name'][$i], $target);

      // }

    }

    return $filenm;

  }



  public function update()

  {

    $id    = $this->input->post("prano");

    $row   = $this->Pr_model->get_by_id($id);

    $data1 = $this->modal_cari_produk('rb/cari_produk');

    if($row=='false') {

      echo $row;

    } else {

      $data = array(

        'button'    => 'Update',

        'action'    => site_url('pr/create_action'),

        'PRTgl'     => tgl($row->PRTgl),

        'PRANo'     => $row->PRANo,

        'PRKet'     => $row->PRKet,

        'PRTag'     => $row->PRTag,

        'PRUsr'     => $row->PRUsr,

        'PRPT'      => $row->PRPT,

        'PRLsUsrNm' => isset($row->PRLsUsrNm) ? $row->PRLsUsrNm : "",

        'PRLsUpd'   => isset($row->PRLsUpd) ? $row->PRLsUpd : "",

      );



      $this->load->view('pr/pr_form', $data);

      $this->load->view('modal/modal_cari_produk', $data1);

    }

  }



  public function delete() {

    if($_POST) {

      $id  = $this->input->post("prano");

      $row = $this->Pr_model->get_by_id($id);

      if ($row) {

        $this->db->trans_start();

        $this->Pr_model->delete($id, $this->tmp_folder, $this->lamp_folder);

        $this->Log_model->log("HAPUS PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);

        $this->db->trans_complete();

        echo "OK";

      } else {

        echo "notfound";

      }

    } else {

      echo "notfound";

    }

  }



  function pdf($id = NULL, $tipe = 'html', $ket = 'setengah')

  {

    if ($id != NULL) {



      if ($tipe == 'pdf') {

        $data = array(

          'podata' => $this->Pr_model->get_by_id(str_replace("_", "/", $id)),

          'po_pd'  => $this->Pr_model->get_produk_pr(str_replace("_", "/", $id)),

          'ket'    => $ket

        );

        $html = $this->load->view('po/po_pdf', $data, TRUE);

        $this->load->library('pdf');

        $pdf = $this->pdf->load();

        $pdf->WriteHTML($html);

        $pdf->Output();

      } else {

        $data = array(

          'podata' => $this->Pr_model->get_by_id(str_replace("_", "/", $id)),

          'po_pd'  => $this->Pr_model->get_produk_pr(str_replace("_", "/", $id)),

          'ket'    => $ket

        );

        $this->load->view('po/po_pdf', $data);

      }

    } else {

      echo "notfound";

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

          'DcHPPRp'   => $row->DcHPPRp,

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

          'PdFormula' => $row->PdFormula,

        );

      }

      if ($data->num_rows() > 0) {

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

          'PdFormula' => "",

        );

        echo json_encode($arr);

      }

    }

  }



  function get_produk_pr($akses = NULL) {

    if (!$this->input->is_ajax_request()) {

      exit('No direct script access allowed');

    } else {

      $PRANo = $this->input->post("PRANo");

      $q     = $this->Pr_model->get_produk_pr($PRANo);

      $no    = 0;

      foreach ($q as $row) {

        $no++;

        $i = $no;

        $ftbs = '';

        $mrano = $row->MrANo;

        if($row->PdANo=='00000000') {

          $pdnm  = $row->DRPPdNm;

          $mrnm  = $row->DRPMrNm;

          $pdsat = $row->DRPPdSat;

          $foto  = $row->DRPPdFoto;

          if(!empty($foto) && file_exists($foto)) {

            $type = pathinfo($foto, PATHINFO_EXTENSION);

            $data = file_get_contents($foto);

            $ftbs = 'data:image/'.$type.';base64,'.base64_encode($data);

          }  

        } else {

          $pdnm  = $row->PdNm;

          $mrnm  = $row->MrNm;

          $pdsat = $row->PdSat;          

          $foto  = $row->foto;

        }



        // Lampiran

        $path = $this->lamp_folder.str_replace('/', '-', $PRANo).'/';

        $lamp = $apv = '';

        if($akses != "read") {

          $aa = $ab = $ba = $bb = $ca = $cb = '';

          $dn = 'style="display: none"';

          $dv = 'showme';

          if(!empty($row->DPRLamp1)) { $aa = $dn; $ab = $dv; }

          if(!empty($row->DPRLamp2)) { $ba = $dn; $bb = $dv; }

          if(!empty($row->DPRLamp3)) { $ca = $dn; $cb = $dv; }



          $lamp .= '<label class="btn btn-default btn-sm btn-lamp" id="btn-lampa'.$i.'" '.$aa.'>

          Lamp 1 <input type="file" id="lampa'.$i.'" class="lamps" style="display: none" name="lampa['.$i.']" />

          <input type="hidden" name="lampa-on['.$i.']" value="'.$row->DPRLamp1.'" />

          <input id="nn-lampa'.$i.'" type="hidden" name="lampa-nn['.$i.']" />

          </label>

          <label class="btn btn-sm btn-info btn-del-lamp" id="del-lampa'.$i.'" no=1 title="'.$row->DPRLamp1.'" '.$ab.' data-placement="bottom">Lamp 1</label>



          <label class="btn btn-default btn-sm btn-lamp" id="btn-lampb'.$i.'" '.$ba.'>

          Lamp 2 <input type="file" id="lampb'.$i.'" class="lamps" style="display: none" name="lampb['.$i.']" />

          <input type="hidden" name="lampb-on['.$i.']" value="'.$row->DPRLamp2.'" />

          <input id="nn-lampb'.$i.'" type="hidden" name="lampb-nn['.$i.']" />

          </label>

          <label class="btn btn-sm btn-info btn-del-lamp" id="del-lampb'.$i.'" no=2 title="'.$row->DPRLamp2.'" '.$bb.' data-placement="bottom">Lamp 2</label>



          <label class="btn btn-default btn-sm btn-lamp" id="btn-lampc'.$i.'" '.$ca.'>

          Lamp 3 <input type="file" id="lampc'.$i.'" class="lamps" style="display: none" name="lampc['.$i.']" />

          <input type="hidden" name="lampc-on['.$i.']" value="'.$row->DPRLamp3.'" />

          <input id="nn-lampc'.$i.'" type="hidden" name="lampc-nn['.$i.']" />

          </label>

          <label class="btn btn-sm btn-info btn-del-lamp" id="del-lampc'.$i.'" no=3 title="'.$row->DPRLamp3.'" '.$cb.' data-placement="bottom">Lamp 3</label>';

        } else {

          $code = $this->input->post("code");

          $ckd = $row->DPRApp!="0" ? 'checked':'';

          if(cek_akses('apvpr')=='1') {

            $apv = '<td class="td-apv text-center"><input type="checkbox" class="cb-apv" value="'.$row->DPRSeq.'" '.$ckd.' /></td>';

          } elseif($code=='2') {

            $apv = '<td class="td-apv text-center"><input type="checkbox" disabled '.$ckd.' /></td>';

          }



          if(!empty($row->DPRLamp1)) {

            $lamp .= '<a href="'.$path.$row->DPRLamp1.'" target="_blank" class="btn-lamp"><label class="btn btn-success btn-sm" title="'.$row->DPRLamp1.'" data-placement="bottom">Lamp 1</label></a>';

          } else {

            $lamp .= '<label class="btn btn-default btn-sm btn-lamp" disabled>Lamp 1</label>';

          }

          if(!empty($row->DPRLamp2)) {

            $lamp .= '<a href="'.$path.$row->DPRLamp2.'" target="_blank" class="btn-lamp"><label class="btn btn-success btn-sm" title="'.$row->DPRLamp2.'" data-placement="bottom">Lamp 2</label></a>';

          } else {

            $lamp .= '<label class="btn btn-default btn-sm btn-lamp" disabled>Lamp 2</label>';

          }

          if(!empty($row->DPRLamp3)) {

            $lamp .= '<a href="'.$path.$row->DPRLamp3.'" target="_blank" class="btn-lamp"><label class="btn btn-success btn-sm" title="'.$row->DPRLamp3.'" data-placement="bottom">Lamp 3</label></a>';

          } else {

            $lamp .= '<label class="btn btn-default btn-sm btn-lamp" disabled>Lamp 3</label>';

          }

        }



        echo '<tr onclick="edit_pdpr($(this),'.$row->DPRSeq.')">

        '.$apv.'

        <td class="text-center">'.$no.'</td>';

        if($akses != "read") {

          echo '

          <td class="text-center">

          <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>

          </td>';

        } else {

          echo '<td style="display:none"></td>';

        }

        echo '<td class="text-center col-lamp" data-lamp='.$row->DPRSeq.'>'.$lamp.'</td>

        <td class="text-center"><img src="'.base_url($foto).'" onerror="this.onerror=null; this.src=\''.base_url($foto).'\'" alt="'.$row->PdANo.'" 

        class="img-thumb-table" onclick="img_box(this)"></td>

        <td class="text-center">'.$row->PdANo.'</td>

        <td class="tdnl">'.$pdnm.'</td>

        <td>'.$mrnm.'</td>

        <td class="text-center">'.$pdsat.'</td>

        <td>' . $row->dpoket . '</td>

        <td class="text-right">'.$row->DPRQty.'</td>

        <input type="hidden" class="seq" value="'.$row->DPRSeq.'">

        <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">

        <input type="hidden" class="inPdNm" name="PdNm['.$i.']" value="'.$pdnm.'">

        <input type="hidden" class="inMrANo" name="MrANo['.$i.']" value="'.$mrano.'">

        <input type="hidden" class="inMrNm" name="MrNm['.$i.']" value="'.$mrnm.'">

        <input type="hidden" class="inPdSat" name="PdSat['.$i.']" value="'.$pdsat.'">

        <input type="hidden" class="indpoket" name="dpoket['.$i.']" value="'.$row->dpoket.'">

        <input type="hidden" class="inDPRQty" name="DPRQty['.$i.']" value="'.$row->DPRQty.'">

        <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DPRSeq.'">

        <input type="hidden" class="infoto" name="foto['.$i.']" value="'.$ftbs.'">

        </tr>';

      }

    }

  }



  function simpan_pdpo() {

    if (!$this->input->is_ajax_request()) {

      exit('No direct script access allowed');

    } else {

      $data = array(

        'dpoket' => $this->input->post("dpoket"),

        'DPRQty' => $this->input->post("DPRQty"),

        'DPOHrgSatNet' => str_replace(',', '', $this->input->post("DPOHrg"))

      );

      $kondisi = array(

        'POANo' => $this->input->post("POANo"),

        'PdANo' => $this->input->post("PdANo"),

        'dpoket' => $this->input->post("dpoket")

      );

      $this->Pr_model->update_detpo($data, $kondisi);

      $this->get_produk_pr();

    }

  }



  function hapus_pdpo() {

    if (!$this->input->is_ajax_request()) {

      exit('No direct script access allowed');

    } else {

      $kondisi = array(

        'POANo'  => $this->input->post("POANo"),

        'PdANo'  => $this->input->post("PdANo"),

        'dpoket' => $this->input->post("dpoket")

      );

      $this->Pr_model->delete_detpo($kondisi);

      $this->get_produk_pr();

    }

  }



  public function approve() {

    if($_POST) {

      $id   = $this->input->post("prano");

      $apv  = $this->input->post('apv');

      $alsn = $this->input->post('alsn');

      $det  = $this->input->post('det');

      $tipe  = $this->input->post('tipe');

      $row  = $this->Pr_model->get_by_id($id);

      if($row) {

        if($tipe=='atasan'){

          $stat = $this->Pr_model->approveats($id, $apv, $alsn, $det);

          $this->Log_model->log(strtoupper($stat['log'])." PR ".$id." REQUESTER: ".$row->PRUsr);

          echo json_encode($stat);

        }else{

          //cek dulu atasan sudah aprove belum

          $apvAtasan=$this->Pr_model->cek_apvAtasan($id);

         // print_r(substr($apvAtasan->AppTimeAts,0,1));

          if(substr($apvAtasan->AppTimeAts,0,1) =='1' or substr($apvAtasan->AppTimeAts,0,1) =='2'){

            $stat = $this->Pr_model->approve($id, $apv, $alsn, $det);

            $this->Log_model->log(strtoupper($stat['log'])." PR ".$id." REQUESTER: ".$row->RPUsr);

            echo json_encode($stat);

          }else{

            if(substr($apvAtasan->AppTimeAts,0,1) =='0'){

              echo json_encode(['status' => "df",'pesan' => 'PR direject atasan']);

            }else{

              echo json_encode(['status' => "df",'pesan' => 'PR belum diaprove atasan']);

            }

          }

        }

      } else {

        echo json_encode(['status' => "nf"]);

      }

    } else {

      echo json_encode(['status' => "nf"]);

    }

  }



  // function get_status_bm() {

  //   if (!$this->input->is_ajax_request()) {

  //     exit('No direct script access allowed');

  //   } else {

  //     if ($_POST) {

  //       $po = $this->input->post("po");

  //       $data = explode(";", $po);

  //       for ($i = 0; $i < count($data); $i++) {

  //         if ($data[$i] != "") {

  //           $pobm = $this->Pr_model->get_status_bm($data[$i]);

  //           $ex = explode("|", $pobm);

  //           $arr[] = array(

  //             'prano'     => $data[$i],

  //             'qtypo'     => $ex[0],

  //             'qtybm'     => $ex[1],

  //           );

  //         }

  //       }

  //       if (isset($arr) && count($arr) > 0) {

  //         echo json_encode($arr);

  //       } else {

  //         echo "";

  //       }

  //     } else {

  //       echo "";

  //     }

  //   }

  // }



  // function tambah_produk() {

  //   if (!$this->input->is_ajax_request()) {

  //     exit('No direct script access allowed');

  //   } else {

  //     $in = $this->Pr_model->insert_detpo($this->input->post("ket"));

  //     $this->get_produk_pr();

  //   }

  // }



  // function simpan_pdpo() {

  //   if (!$this->input->is_ajax_request()) {

  //     exit('No direct script access allowed');

  //   } else {

  //     $data = array(

  //       'PdSeri' => $this->input->post("PdSeri"),

  //       'DPRQty' => $this->input->post("DPRQty"),

  //       'DPOHrgSatNet' => str_replace(',', '', $this->input->post("DPOHrg"))

  //     );

  //     $kondisi = array(

  //       'POANo' => $this->input->post("POANo"),

  //       'PdANo' => $this->input->post("PdANo"),

  //       'PdSeri' => $this->input->post("PdSeri")

  //     );

  //     $this->Pr_model->update_detpo($data, $kondisi);

  //     $this->get_produk_pr();

  //   }

  // }



  // function hapus_pdpo() {

  //   if (!$this->input->is_ajax_request()) {

  //     exit('No direct script access allowed');

  //   } else {

  //     $kondisi = array(

  //       'POANo'  => $this->input->post("POANo"),

  //       'PdANo'  => $this->input->post("PdANo"),

  //       'PdSeri' => $this->input->post("PdSeri")

  //     );

  //     $this->Pr_model->delete_detpo($kondisi);

  //     $this->get_produk_pr();

  //   }

  // }



}


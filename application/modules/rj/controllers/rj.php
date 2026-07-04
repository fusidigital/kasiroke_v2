<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Rj extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Rj_model', 'Log_model', 'so/So_model'));
    $this->load->library('form_validation');
    cek_session();
  }
  public function index($act = "", $id = "") {
   if(cek_akses('rj')!='1'){ redirect('home','refresh'); };

   $this->db->query("
    UPDATE trretj t
    JOIN (
      SELECT 
      RJANo,
      SUM(DRJQty * DRJHrgSatNet) AS total_retur
      FROM detretj
      GROUP BY RJANo
      ) d ON t.RJANo = d.RJANo
    SET t.TotalRetur = d.total_retur
    WHERE d.total_retur > 0
    AND (t.TotalRetur IS NULL OR t.TotalRetur = 0)
    ");

   
   $this->load->library('Ajax_pagination');
        //pagination configuration
   $config['target']      = '#tbl_data';
   $config['base_url']    = base_url().'rj/search';
   $this->ajax_pagination->initialize($config);
   $data = array(
    'act'       => $act,
    'id_sct'    => $id, 
    'rj_data'      => NULL,
    'q'         => NULL,
    'pagination'=> NULL,
    'total_rows'=> NULL,
    'start'     => NULL,
  );
   $this->load->view('template');
   $this->load->view('rj/detretj_list', $data);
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
        //total rows count
  $totalRec = 20;
  if ($this->input->post('limit')=="true") {
    $start = 0;
    if ($totalRec > $this->perPage) {
      $totalRec = $this->perPage;
    }
  } else {
    $totalRec = $this->Rj_model->total_rows($q, $param);
  }
  $order = "ASC";
  if ($this->input->post('desc')=="true") {
    $order = "DESC";
  }
  $rj = $this->Rj_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
  $config['target']      = '#tbl_data';
  $config['keyword']     = '#keyword';
  $config['num_links']   = 3;
  $config['base_url']    = base_url().'rj/search';
  $config['total_rows']  = $totalRec;
  $config['per_page']    = $this->perPage;
  $this->ajax_pagination->initialize($config);
        //get the posts data
  $data = array(
    'rj_data' => $rj,
    'q' => $q,
    'pagination' => $this->ajax_pagination->create_links(),
    'total_rows' => $config['total_rows'],
    'start' => $start,
  );
        //load the view
  $this->load->view('rj/ajax_list', $data, FALSE);
}
private function modal_cari_so($url = '')
{
  $this->load->library('Ajax_pagination');
        //pagination configuration
  $config['target']      = '#tdetail #tbl_data';
  $config['base_url']    = base_url().$url;
  $config['link_func']   = 'getData_so';
  $config['keyword']     = '#keyword_so';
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
  $param = array(
    $field[0] => $value[0], 
  );
  for ($i=0; $i < count($field); $i++) { 
    $param[$field[$i]] = $value[$i];
  }
        //total rows count
  $totalRec = $totalRec = 20; 
  $so = $this->Rj_model->get_so_data($this->perPage, $start, $q, $param);
        //pagination configuration
  $config['target']      = '#tdetail #tbl_data';
  $config['keyword']     = '#keyword_so';
  $config['link_func']   = 'getData_so';
  $config['num_links']   = 3;
  $config['base_url']    = base_url().'rj/cari_so';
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
function get_rj_id()
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $so = $this->input->post("so");
    if ($so!="") {
      $id = $this->Rj_model->get_new_rjid($so);
      $data_so = $this->So_model->get_id_so($so);
      $arr['SOTgl'] = $data_so->SOTgl;
      $arr['SOCsNm'] = $data_so->SOCsNm;
      $arr['CsANo'] = $data_so->SOCsNm;
      $arr['SaANo'] = $data_so->SaANo;
      $arr['SaNm'] = $data_so->SaNm;
      $arr['SOKet'] = $data_so->SOKet;
      $arr['SOAlmt'] = $data_so->SOAlmt;
      $arr['id_rj'] = $id;
      echo json_encode($arr);
    } else {
      echo "";
    }
  }
}
public function create($kode=null) 
{
  if ($kode!="" && !$this->input->is_ajax_request()) {
    $this->index("create",$kode);
  } else {
    $data1 = $this->modal_cari_so('rj/cari_so');
    $data = array(
      'gudang' => $this->db->where('GdLock','N')->get('msgud')->result(),
      'button' => 'Simpan',
      'action' => site_url('rj/create_action'),
      'RJANo' => null,
      'RJTglBM' => null,
      'GdKd' => null,
      'GdNm' => null,
      'GdANo' => null,
      'RJRefBSO' => null,
      'RJTgl' => date("d/m/Y"),
      'RJKet' => null,
      'noso' => str_replace("_","/", $kode),
      'SOTgl' => null,
      'SOCsNm' => null,
      'CsANo' => null,
      'SOAlmt' => null,
      'SOKet' => null,
      'SOSales' => null,
      'SaNm' => null,
      'BSOKet' => null,
      'user' => null,
      'RJPrint' => 0,
    );
    $data = array_merge($data1,$data);
    $this->load->view('rj/detretj_form', $data);
    if ($kode=="" or $kode==null) {
      $this->load->view('modal/cariso_rj');
    }
  }
}
public function create_action() 
{
  $SOANo = $this->input->post('noso');
  $RJANo = $this->Rj_model->get_new_rjid($SOANo);
  $tr = array(
    'RJANo' => $RJANo,
    'RJTgl' => tgl_convert($this->input->post('tglrj')),
    'RJKet' => $this->input->post('RJKet',TRUE),
    'GdANo' => $this->input->post('GdANo',TRUE),
    'RJCekInt' => 1,
    'RJPrint' => $this->input->post('RJPrint',TRUE),
    'RJLsUpd' => date('ymdHi'),
    'RJTglBM' => date('Ymd'),
    'RJLsUsr' => $this->session->userdata('user_id'),
    'id_cabang' => $this->session->userdata('id_cabang'),
  );
  $pdno = $this->input->post('PdANo');
  $seq = $this->input->post('seq');
  $pdseri = $this->input->post('PdSeri');
  $qty = $this->input->post('qty');
  $qtylama = $this->input->post('qtylama');
  $hpp = $this->input->post('hpp');
  $DSOHrgSatNet = $this->input->post('hjk');
  if ($RJANo!="" && $RJANo!="0") {
    $this->db->query("DELETE FROM detretj WHERE RJANo='$RJANo'");
  }
  for ($i=0; $i < count($pdno); $i++) {
    $qtyrj = $qty[$i]-$qtylama[$i];
    if ($qty[$i]>0) {
      $data = array(
        'RJANo'     => $RJANo, 
        'DRJSeq'    => $seq[$i], 
        'PdANo'     => $pdno[$i], 
        'PdSeri'    => $pdseri[$i],
        'DRJQty'    => $qty[$i],
        'DRJstBL'   => 'N',
        'DRJHPP'    => $hpp[$i],
        'DRJHrgSatNet'=> $DSOHrgSatNet[$i],
      ); 
      $this->db->insert("detretj",$data);

      $kondisi = array(
        'GdANo'     => $this->input->post('GdANo',TRUE),
        'PdANo'     => $pdno[$i],
        'PdSeri'    => $pdseri[$i],
      );
      $st = $this->db->where($kondisi)->get("trstok");
      if ($st->num_rows()==0) {
        $kondisi['QtyAwal'] = $qty[$i];
        $kondisi['QtyUpdate'] = 0;
        $this->db->insert("trstok",$kondisi); 
      } else {
        $this->db->query("UPDATE trstok SET QtyAwal=QtyAwal+(".$qty[$i].")
          WHERE GdANo='".$this->input->post('GdANo')."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
      }

    }
            //update qty rj so
    $this->db->query("UPDATE detso SET DSOQtyRJ=DSOQtyRJ+".$qtyrj." WHERE SOANo='".$SOANo."' AND PdANo='".$pdno[$i]."' AND DSOSeq='".$seq[$i]."'");
            //update jika qtyrj melebihi
    $this->db->query("UPDATE detso SET DSOQtyRJ=DSOQty WHERE DSOQtyRJ>DSOQty and SOANo='".$SOANo."'");
  }
  if ($this->input->post("btn")=="Simpan") {
    $this->Log_model->log("CREATE RJ ".$RJANo." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gudang'));
    $this->db->insert("trretj",$tr);
    echo "simpan|$RJANo";
  } else {
    $tr_edit = array(
      'RJTgl' => $this->input->post('tglrj'),
      'RJKet' => $this->input->post('RJKet',TRUE),
      'GdANo' => $this->input->post('GdANo',TRUE),
      'RJCekInt' => 1,
      'RJLsUpd' => date('ymdHi'),
      'RJLsUsr' => $this->session->userdata('user_id'),
    );
    $this->Log_model->log("EDIT RJ ".$RJANo." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gudang'));
    $this->Rj_model->update($RJANo, $tr_edit);
    echo "edit|$RJANo";
  }
}
public function read() 
{
  $id = $this->input->post("RJANo");
  $row = $this->Rj_model->get_by_id($id);
  $data = array(
    'RJANo' => isset($row->RJANo) ? $row->RJANo : "",
    'RJTglBM' => isset($row->RJTglBM) ? tgl($row->RJTglBM) : "",
    'GdKd' => isset($row->GdKd) ? $row->GdKd : "",
    'GdANo' => isset($row->GdANo) ? $row->GdANo : "",
    'GdNm' => isset($row->GdNm) ? $row->GdNm : "",
    'RJRefBSO' => isset($row->RJRefBSO) ? $row->RJRefBSO : "",
    'RJTgl' => isset($row->RJTgl) ? tgl($row->RJTgl) : "",
    'RJKet' => isset($row->RJKet) ? $row->RJKet : "",
    'noso' => isset($row->RJANo) ? substr($row->RJANo,0,15) : "",
    'SOTgl' => isset($row->SOTgl) ? tgl($row->SOTgl) : "",
    'SOCsNm' => isset($row->SOCsNm) ? $row->SOCsNm : "",
    'CsANo' => isset($row->CsANo) ? $row->CsANo : "",
    'SOAlmt' => isset($row->SOAlmt) ? $row->SOAlmt : "",
    'SOKet' => isset($row->SOKet) ? $row->SOKet : "",
    'SOSales' => isset($row->SOSales) ? $row->SOSales : "",
    'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
    'user' => isset($row->UsrNm) ? $row->UsrNm: "",
    'tgl'   => isset($row->RJLsUpd) ? last_tgl($row->RJLsUpd): "",
    'RJPrint'   => isset($row->RJPrint) ? $row->RJPrint: "",
  );
  $this->load->view('rj/detretj_read', $data);
}
public function update(){
  $id = $this->input->post("RJANo");
  $row = $this->Rj_model->get_by_id(str_replace("_","/",$id));
  $data = array(
    'action' => "",
    'button' => "Update",
    'gudang' => $this->db->where('GdLock','N')->get('msgud')->result(),
    'RJANo' => isset($row->RJANo) ? $row->RJANo : "",
    'RJTglBM' => isset($row->RJTglBM) ? tgl($row->RJTglBM) : "",
    'GdKd' => isset($row->GdKd) ? $row->GdKd : "",
    'GdANo' => isset($row->GdANo) ? $row->GdANo : "",
    'GdNm' => isset($row->GdNm) ? $row->GdNm : "",
    'RJRefBSO' => isset($row->RJRefBSO) ? $row->RJRefBSO : "",
    'RJTgl' => isset($row->RJTgl) ? $row->RJTgl : "",
    'RJKet' => isset($row->RJKet) ? $row->RJKet : "",
    'noso' => isset($row->RJANo) ? substr($row->RJANo,0,15) : "",
    'SOTgl' => isset($row->SOTgl) ? tgl($row->SOTgl) : "",
    'SOCsNm' => isset($row->SOCsNm) ? $row->SOCsNm : "",
    'CsANo' => isset($row->CsANo) ? $row->CsANo : "",
    'SOAlmt' => isset($row->SOAlmt) ? $row->SOAlmt : "",
    'SOKet' => isset($row->SOKet) ? $row->SOKet : "",
    'SOSales' => isset($row->SOSales) ? $row->SOSales : "",
    'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
    'user' => isset($row->UsrNm) ? $row->UsrNm: "",
    'tgl'   => isset($row->RJLsUpd) ? last_tgl($row->RJLsUpd): "",
    'RJPrint'   => isset($row->RJPrint) ? last_tgl($row->RJPrint): "",
  );
  $this->load->view('rj/detretj_form', $data);
  $data1 = $this->modal_cari_so('rj/cari_so');
  $this->load->view('modal/cariso_rj',$data1);
}
public function delete() {
  $id = $this->input->post("RJANo");
  $row = $this->Rj_model->get_by_id($id);
  if (count($row)>0) {
    $data = $this->Rj_model->get_detsj($id);
    foreach ($data as $row) {
                //update stok detso
     $this->db->query("UPDATE detso SET DSOQtyRJ=DSOQtyRJ-".$row->DRJQty." WHERE SOANo=LEFT('".$id."',15) AND PdANo='".$row->PdANo."' AND DSOSeq='".$row->DRJSeq."'");
   }
   $this->Rj_model->delete($id);
   echo "OK";
 } else {
  echo "notfound";
}
}
public function _rules(){
 $this->form_validation->set_rules('RJANo', 'RJANo', 'trim');
 $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
}
// ajax
public function cari($sup=NULL){
  $keyword = $this->input->get("query",TRUE);
  $data = $this->db->query("SELECT so.*,s.SaNm,s.SaANo,r.`RJRefBSO` FROM `trretj` r,trso so
    LEFT JOIN mssales s ON so.SOSales=s.SaANo
    WHERE so.SOANo LIKE '%".$keyword."%'
    AND so.SOANo=SUBSTR(r.RJANo,1,15)
    GROUP BY so.SOANo order by so.SOTgl desc LIMIT 5");
  $arr['query'] = $keyword;
  foreach($data->result() as $row){
    $arr['suggestions'][] = array(
      'value' =>$row->SOANo.' Cs:'.$row->SOCsNm,
      'RJRefBSO' =>$row->RJRefBSO,
      'id' =>$row->SOANo,
      'cus' =>$row->SOCsNm,
      'idcus' =>$row->CsANo,
      'idsales' =>$row->SaANo,
      'sales' =>$row->SaNm,
      'ket' =>$row->SOKet,
      'alamat' =>$row->SOAlmt,
      'tgl' =>tgl($row->SOTgl),
    );
  }
  echo json_encode($arr);
}
function get_so($ket = NULL)
{  
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
 } else {
  $q = $this->db
  ->limit('10')
  ->order_by('t.SOANo','desc')
  ->where('t.SOTgl != ""')
  ->get("trso t");
  $i = 0;
  foreach ($q->result() as $row) {
    echo '<tr>
    <td class="text-center">'.$row->SOANo.'</td>
    <td>'.tgl($row->SOTgl).'</td>
    <td>'.$row->SOCsNm.' total : '.$row->SOValue.'</td>
    <td>'.$row->SOSales.'
    <input type="hidden" class="input" value="'.$row->SOTgl.'">
    </td>
    <td class="text-center">
    <a href="javascript:void(0);" onclick="pilih($(this))" class="btn btn-sm btn-primary"><i class="fa fa-check"></i> Pilih</a>
    </td>.
    </tr>';
  }
}
}
function get_detail()
{
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
 } else {
  $q = $this->Rj_model->get_tempo_detail($this->input->post("SoANo"));
  $i = 0; $j=0;
  foreach ($q as $row) {
    $i++;
    $tot=$row->DSOHrgSatNet*$row->DSOQty;
    $max  = $row->DSOQtyKrm-$row->DSOQtyRJ;
    echo '<tr >
    <td class="text-center">'.$i.'</td>
    <td class="text-center">'.$row->PdANo.'</td>
    <td>
    <a href="'.base_url('produk?q=').$row->PdANo.'" target="_blank">'.$row->PdNm.'</a>
    </td>
    <td>'.$row->MrNm.'</td>
    <td class="text-center">'.$row->PdSat.'</td>
    <td>
    <input width="100px" class="form-control" type="text" name="PdSeri['.$j.']" value="'.$row->PdSeri.'">
    </td>
    <td class="text-right">'.rp($row->DSOHrgSatNet).'</td>
    <td class="text-right">'.$row->DSOQty.'</td>
    <td>'.$row->DSOQtyRJ.'</td>
    <td>
    <input type="hidden" name="hpp['.$j.']" value="'.$row->DSOHPP.'">
    <input type="hidden" name="PdANo['.$j.']" value="'.$row->PdANo.'">
    <input type="hidden" name="seq['.$j.']" value="'.$row->DSOSeq.'">
    <input type="hidden" name="qtylama['.$j.']" value="0">
    '.$row->DSOQtyKrm.'
    </td>
    <td>
    <input type="number" name="qty['.$j.']" min="0" max="'.$max.'" kirim="'.$row->DSOQtyKrm.'" style="min-width :100px"  onchange="hitung_qty(event,$(this))" onkeyup="hitung_qty(event,$(this))" class="form-control DRJQty input-sm" value=0>
    </td>
    <td class="text-right">
    <input style="min-width :100px;text-align: right;" onchange="hitung_qty(event,$(this))" onkeyup="hitung_qty(event,$(this))" class="form-control hjk input-sm" type="number" name="hjk['.$j.']" value="'.$row->DSOHrgSatNet.'">
    </td>
    <td class="text-right">0</td>
    <td class="text-right">'.$row->DSOstBL.'</td></tr>';
    $j++;
  }
}
}
function get_produk($ket=null)
{
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $q = $this->Rj_model->tampil_produk_rj($this->input->post("RJANo"));
    $i = 0; $j=0;
    foreach ($q as $row) {
      $i++;
      $tot=$row->DSOHrgSatNet*$row->DRJQty;
      if ($ket=="Update") {
        $max  = $row->DSOQtyKrm-$row->DSOQtyRJ+$row->DRJQty;
      } else {
        $max  = $row->DSOQtyKrm-$row->DSOQtyRJ;
      }
      if ($max==0) {
        $stts = "readonly";
      }else{
        $stts = "";
      }
      echo '<tr >
      <td class="text-center">'.$i.'</td>
      <td class="text-center">'.$row->PdANo.'</td>
      <td>
      <a href="'.base_url('produk?q=').$row->PdANo.'" target="_blank">'.$row->PdNm.'</a>
      </td>
      <td>'.$row->MrNm.'</td>
      <td class="text-center">'.$row->PdSat.'</td>';
      if ($ket == "read") {
        echo '<td >'.$row->PdSeri.'</td>';
      }else{
        echo '<td > <input width="100px" class="form-control" type="text" name="PdSeri['.$j.']" value="'.$row->PdSeri.'"></td>';
      }
      echo '<td class="text-right">'.rp($row->DSOHrgSatNet).'</td>
      <td class="text-right">'.$row->DSOQty.'</td>
      <td>'.$row->DSOQtyRJ.'</td>
      <td>
      <input type="hidden" name="hpp['.$j.']" value="'.$row->DSOHPP.'">
      <input type="hidden" name="PdANo['.$j.']" value="'.$row->PdANo.'">
      <input type="hidden" name="seq['.$j.']" value="'.$row->DSOSeq.'">
      <input type="hidden" name="qtylama['.$j.']" value="'.(is_null($row->DRJQty)?0:$row->DRJQty).'">
      '.$row->DSOQtyKrm.'
      </td>';
      if ($ket == "read") {
        echo '<td class="text-right">'.$row->DRJQty.'</td>';
      } else {
        $cek="";
        $kirim = $row->DSOQty - $row->DRJQty;
        if ($kirim<=0) {
          $cek = "disabled";
        }
        echo '<td>
        <input style="min-width :100px " '.$cek.' onchange="hitung_qty(event,$(this))" onkeyup="hitung_qty(event,$(this))" class="form-control DRJQty input-sm" type="number" name="qty['.$j.']" min="0" max="'.$max.'" value="'.$row->DRJQty.'">
        </td>';
      }
      echo '
      <td class="text-right">
      <input style="min-width :100px;text-align: right;" onchange="hitung_qty(event,$(this))" onkeyup="hitung_qty(event,$(this))" class="form-control hjk input-sm" type="number" name="hjk['.$j.']" value="'.$row->DSOHrgSatNet.'">
      </td>
      <td class="text-right">'.rp($tot).'</td>
      <td class="text-right">'.$row->DRJstBL.'</td></tr>';
      $j++;
    }
  }
}
function get_do_id(){
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $so = $this->input->post("so");
    if ($so!="") {
      $id = $this->Rj_model->get_new_rjid($so);
      echo $id;
    } else {
      echo "";
    }
  }
}
function pdf($id = NULL,$ket = NULL){
  if ($id!=NULL) {
    if ($ket=='cek') {
      $RJANo = str_replace("_","/",$id);
      $this->db->query("UPDATE trretj 
        SET RJPrint = IFNULL(RJPrint, 0) + 1 
        WHERE RJANo = '".$RJANo."'");

      $data = array(
        'RJdata' => $this->Rj_model->get_by_id(str_replace("_","/",$id)),
        'RJ_pd'  => $this->Rj_model->tampil_produk_rj_pdf(str_replace("_","/",$id)),
        'ket'    => $ket
      );
      $this->load->view('rj/rj_pdf', $data);
    } else {

      $data = array(
        'RJdata' => $this->Rj_model->get_by_id(str_replace("_","/",$id)),
        'RJ_pd'  => $this->Rj_model->tampil_produk_rj_pdf(str_replace("_","/",$id)),
        'ket'    => $ket
      );
      if ($this->Rj_model->get_by_id(str_replace("_","/",$id))) {
        $html = $this->load->view('rj/rj_pdf', $data, TRUE);
        $this->load->library('pdf');
        $pdf = $this->pdf->load();
        $pdf->WriteHTML($html);
        $pdf->Output();
      }else{
        redirect(site_url('rj'));
      }
    }
  } else {
    redirect(site_url('rj'));
  }
}
public function realisasi_bm()
{
  if (!$this->input->is_ajax_request()) {
   exit('No direct script access allowed');
 } else {
  $RJANo = $this->input->post("RJANo");
  $tgl = tgl_convert($this->input->post("tgl"));
  $tglbm = tgl_convert($this->input->post("tglbm"));
  $q = $this->db->select("a.GdANo,b.DRJQty,b.PdSeri,b.PdANo")
  ->from("trretj a")
  ->join("detretj b","a.RJANo=b.RJANo","LEFT")
  ->where("a.RJANo",$RJANo)
  ->get();
  if ($tglbm=="") {
    foreach ($q->result() as $row) {
                //update trstok
      $kondisi = array(
        'GdANo'     => $row->GdANo, 
        'PdANo'     => $row->PdANo, 
        'PdSeri'    => isset($row->PdSeri)?$row->PdSeri:"", 
      );
      $st = $this->db->where($kondisi)->get("trstok");
      if ($st->num_rows()==0) {
        $kondisi['QtyAwal'] = $row->DRJQty;
        $kondisi['QtyUpdate'] = 0;
        $this->db->insert("trstok",$kondisi); 
      } else {
        $this->db->query("UPDATE trstok SET QtyAwal=QtyAwal+(".$row->DRJQty.")
          WHERE GdANo='".$row->GdANo."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
      }
            } // for to
            $this->db->query("UPDATE trretj SET RJTglBM='$tgl' WHERE RJANo='$RJANo'");
            echo "bm"; //Sukses
          } else {
            foreach ($q->result() as $row) {
              $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$row->DRJQty.") 
                WHERE GdANo='".$row->GdANo."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
            }
            //Batal BM
            $this->db->query("UPDATE trretj SET RJTglBM='' WHERE RJANo='$RJANo'");
            echo "batal"; 
          }
        }
      }
    }
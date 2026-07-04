<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Rb extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Rb_model','Log_model'));
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('rb')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');

        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'rb/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
        );
        $this->load->view('template');
        $this->load->view('rb/detretb_list', $data);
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
        $konsi = 'N';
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
            $totalRec = $this->Rb_model->total_rows($q,'N', $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $rb = $this->Rb_model->get_limit_data($this->perPage, $start, $q, $param, 'N', $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'rb/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);

        $data = array(
            'data' => $rb,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        //load the view
        $this->load->view('rb/ajax_list', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("RBANo");
        $row = $this->Rb_model->get_by_id(str_replace("_", "/", $id));

        $data = array(
            'button'        => 'Read',
            'RBANo'         => isset($row->RBANo) ? $row->RBANo : "",
            'RBTgl'         => isset($row->RBTgl) ? tgl($row->RBTgl) : "",
            'RBTag'         => isset($row->RBTag) ? $row->RBTag : "",
            'RBKet'         => isset($row->RBKet) ? $row->RBKet : "",
            'kontra_bon'    => isset($row->sts_kb) ? $row->sts_kb : "",
            'SpANo'         => isset($row->SpANo) ? $row->SpANo : "",
            'SpNm'          => isset($row->SpNm) ? $row->SpNm : "",
            'SaANo'         => isset($row->SaANo) ? $row->SaANo : "",
            'SaNm'          => isset($row->SaNm) ? $row->SaNm : "",
            'RBKonsy'       => isset($row->RBKonsy) ? $row->RBKonsy : "",
        );

        $this->load->view('rb/detretb_read', $data);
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
            'RBANo'         => null,
            'RBTgl'         => date('d/m/Y'),
            'RBTag'         => NULL,
            'RBKet'         => NULL,
            'kontra_bon'    => NULL,
            'SpANo'         => NULL,
            'SpNm'          => NULL,
            'SaANo'         => NULL,
            'SaNm'          => NULL,
            'RBKonsy'       => NULL,
        );

        $this->load->view('rb/detretb_form', $data);
        $this->load->view('modal/modal_cari_produk', $data1);
    }
    
    public function create_action() 
    {
        $this->db->trans_start();
        $user = $this->session->userdata("user_id");
        $RBANo = $this->input->post('RBANo');
        $tgl = substr(tgl_convert($this->input->post('tgl')),2,4);
        $ket = "i";
        if ($RBANo=="" || $RBANo==null) {
            $RBANo = $this->Rb_model->get_new_ID("RB",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }

        $DRBSeq       = $this->input->post("DRBSeq");
        $PdANo        = $this->input->post("PdANo");
        $PdSeri       = $this->input->post("PdSeri");
        $DRBPs1       = $this->input->post("dis1");
        $DRBPs2       = $this->input->post("dis2");
        $DRBPs3       = $this->input->post("dis3");
        $DRBRp        = $this->input->post("disrp");
        $DRBHrgSatNet = $this->input->post("nett");
        $DRBQty       = $this->input->post("DRBQty");
        $DRBQtyBK     = $this->input->post("DRBQtyBK");

        if ($RBANo!="" && $RBANo!="0" && strlen($RBANo)==15) {
            $this->db->query("DELETE FROM detretb WHERE RBANo='$RBANo'");
        }
        for ($i=1; $i <= count($PdANo); $i++) {
            $det = array(
               'RBANo'        => $RBANo,
               'DRBSeq'       => $i,
               'PdANo'        => $PdANo[$i],
               'PdSeri'       => $PdSeri[$i],
               'DRBPs1'       => $DRBPs1[$i],
               'DRBPs2'       => $DRBPs2[$i],
               'DRBPs3'       => $DRBPs3[$i],
               'DRBRp'        => $DRBRp[$i],
               'DRBHrgSatNet' => convert_rupiah($DRBHrgSatNet[$i]),
               'DRBQty'       => $DRBQty[$i],
               'DRBQtyBK'     => $DRBQtyBK[$i],
           );
            $this->db->insert("detretb",$det);
        }

        $data = array(
           'RBANo'        => $RBANo,
           'RBTgl'        => tgl_convert($this->input->post('tgl')),
           'SpANo'        => $this->input->post('id_sup'),
           'RBKet'        => $this->input->post('rbket'),
           'RBTag'        => $this->input->post('tag'),
           'RBUsr'        => $this->input->post('id_sales'),
           'RBKonsy'      => 'N',
           'RBLsUpd'      => date("ymdHi"),
           'RBLsUsr'      => $user,
           'id_cabang'      => $this->session->userdata("id_cabang"),
       );

        if ($ket=="i") {
            $this->Rb_model->insert($data);
            $this->Log_model->log("CREATE RETUR BELI ".$this->input->post('RBANo')." SUP: ".$this->input->post('id_sup'));
            echo "simpan|".$RBANo;
        } elseif ($ket=="u") {
            $this->Rb_model->update($RBANo, $data);
            $this->Log_model->log("EDIT RETUR BELI ".$this->input->post('RBANo')." SUP: ".$this->input->post('id_sup'));
            echo "edit|".$RBANo;
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE)
        {
            echo "ERROR: ".$this->db->_error_message();
        }
    }
    
    public function update() 
    {
        $id = $this->input->post("RBANo");
        $row = $this->Rb_model->get_by_id($id);
        $data1 = $this->modal_cari_produk('rb/cari_produk');
        $data = array(
            'button'        => 'Update',
            'RBANo'         => $row->RBANo,
            'RBTgl'         => tgl($row->RBTgl),
            'RBTag'         => $row->RBTag,
            'RBKet'         => $row->RBKet,
            'kontra_bon'    => $row->sts_kb,
            'SpANo'         => $row->SpANo,
            'SpNm'          => $row->SpNm,
            'SaANo'         => $row->SaANo,
            'SaNm'          => $row->SaNm,
            'RBKonsy'       => $row->RBKonsy,
        );

        $this->load->view('rb/detretb_form', $data);
        $this->load->view('modal/modal_cari_produk', $data1);
    }
    
    function delete() 
    {
        if ($_POST) {
            $id = $this->input->post("hapus");
            $row = $this->Rb_model->get_by_id($id);
            if ($row) {
                $this->Rb_model->delete($id);
                $this->session->set_userdata('message', 'RB <strong>'.$id.'</strong> berhasil dihapus');
                $this->Log_model->log("HAPUS RB ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
                redirect(site_url('rb'));
            } else {
                $this->session->set_userdata('message', 'RB <strong>'.$id.'</strong> tidak ditemukan');
                redirect(site_url('rb'));
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('rb'));
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        if ($id!=NULL) {
            if ($ket=='cek') {
                $data = array(
                    'data'      => $this->Rb_model->get_by_id(str_replace("_","/",$id)),
                    'data_pd'   => $this->Rb_model->get_produk(str_replace("_","/",$id)),
                    'ket'       => $ket
                );
                $this->load->view('rb/detretb_pdf', $data);
            } else {
                $this->Rb_model->update_print(str_replace("_","/",$id));
                $data = array(
                    'data'      => $this->Rb_model->get_by_id(str_replace("_","/",$id)),
                    'data_pd'   => $this->Rb_model->get_produk(str_replace("_","/",$id)),
                    'ket'       => $ket
                );
                $html = $this->load->view('rb/detretb_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            redirect(site_url('rb'));
        }
    }

    #ajax
    function cari($sup=NULL){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT p.*,m.MrNm,j.JnsNm,s.SpNm,h.PdHrgPL
                FROM msprod p
                LEFT JOIN msmerk m ON m.MrANo=p.MrANo
                LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
                LEFT JOIN mssupp s ON s.SpANo=p.SpANo
                LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
                where (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') limit 20");
                $arr['query'] = $keyword;
                foreach($data->result() as $row){
                    $arr['suggestions'][] = array(
                        'value'     => $row->PdANo.'-'.$row->PdNm,
                        'id'        => $row->PdANo,
                        'nama'      => $row->PdNm,
                        'satuan'    => $row->PdSat,
                        'merk'      => $row->MrNm,
                        'pl'        => $row->PdHrgPL,
                    );
                }
                if ($data->num_rows()>0) {
                    echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'     => "Produk tidak ditemukan",
                    'id'        => "",
                    'nama'      => "",
                    'satuan'    => "",
                    'merk'      => "",
                    'pl'        => "0",
                );
                echo json_encode($arr);
            }
        }
    }

    function tambah_produk()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
         $in = $this->Rb_model->insert_detrb($this->input->post("ket"));
         $this->get_produk();
     }
 }

 function get_produk($akses = NULL){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->Rb_model->get_produk($this->input->post("RBANo"));
        $seq=0;
        foreach ($q as $row) {
            $seq++;
            echo '<tr onclick="edit_pd($(this),'.$row->DRBSeq.')">
            <td class="text-center">'.$seq.'</td>';
            if ($akses!="read") {
                echo '
                <td class="text-center">
                <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>
                </td>';
            }
            echo '
            <td class="text-center">'.$row->PdFormula.'</td>
            <td class="text-center">'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td class="text-center">'.$row->PdSeri.'</td>
            <td class="text-center">'.$row->DRBPs1.'</td>
            <td class="text-center">'.$row->DRBPs2.'</td>
            <td class="text-center">'.$row->DRBPs3.'</td>
            <td class="text-center">'.$row->DRBRp.'</td>
            <td class="text-right">
            <span class="nett">'.rp($row->DRBHrgSatNet).'</span>
            <span class="hjk" style="display:none">'.rp($row->DRBHrgSatNet).'</span>
            <span class="hjkmin" style="display:none">'.$row->DRBHrgSatNet.'</span>
            <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>
            <span class="seq" style="display:none">'.$seq.'</span>
            <input type="hidden" class="inDRBSeq" name="DRBSeq['.$seq.']" value="'.$row->DRBSeq.'">
            <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->PdSeri.'">
            <input type="hidden" class="indis1" name="dis1['.$seq.']" value="'.$row->DRBPs1.'">
            <input type="hidden" class="indis2" name="dis2['.$seq.']" value="'.$row->DRBPs2.'">
            <input type="hidden" class="indis3" name="dis3['.$seq.']" value="'.$row->DRBPs3.'">
            <input type="hidden" class="indisrp" name="disrp['.$seq.']" value="'.$row->DRBRp.'">
            <input type="hidden" class="innett" name="nett['.$seq.']" value="'.$row->DRBHrgSatNet.'">
            <input type="hidden" class="inDRBQty" name="DRBQty['.$seq.']" value="'.$row->DRBQty.'">
            <input type="hidden" class="inhpp" name="hpp['.$seq.']" value="'.$row->DRBHrgSatNet.'">
            <input type="hidden" class="inhjk" name="hjk['.$seq.']" value="'.$row->DRBHrgSatNet.'">
            <input type="hidden" class="inDRBQtyBK" name="DRBQtyBK['.$seq.']" value="'.$row->DRBQtyBK.'">
            </td>
            <td class="text-right">'.$row->DRBQty.'</span></td>
            <td class="text-right">'.$row->DRBQtyBK.'</td>
            <td class="text-right">'.rp($row->DRBQty*$row->DRBHrgSatNet).'</td>
            </tr>';
        }
    }
}

    //Hapus detail po (detpo)
function hapus_pd()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $kondisi = array(
            'RBANo' => $this->input->post("RBANo"),
            'PdANo' => $this->input->post("PdANo")
        );
        $this->Rb_model->delete_detrb($kondisi);
        $this->get_produk();
    }
}
    #end of ajax
function cari_po(){
  if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
} else {
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM trbl 
      where (BLANo like '%".$keyword."%') order by BlTgl desc limit 20");

      $arr['query'] = $keyword;
      foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->BLANo.' - '.tgl($row->BLTgl),
            'id'        => $row->BLANo,
            'nama'      => $row->BLKet,
            'SpANo'      => $row->SpANo
        );
      }
      if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Data tidak ditemukan",
            'id'        => "",
            'nama'      => "",
        );
          echo json_encode($arr);
      }
  }
}
function get_po($ket = NULL)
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

}


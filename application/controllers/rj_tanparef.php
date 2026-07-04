<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Rj_tanparef extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Rj_tanparef_model', 'Log_model','rb/Rb_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "") {
        if(cek_akses('rjr')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'rj_tanparef/search';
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
        $this->load->view('rj_tanparef/trrjtr_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2], $field[3] => $value[3]);
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Rj_tanparef_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $rj = $this->Rj_tanparef_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'rj_tanparef/search';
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
        $this->load->view('rj_tanparef/ajax_list', $data, FALSE);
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

    public function create($kode=null) 
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $data1 = $this->modal_cari_produk('rb/cari_produk');
            $data = array(
                'gudang' => $this->db->where('GdLock','N')->get('msgud')->result(),
                'button' => 'Simpan',
                'action' => site_url('rj_tanparef/create_action'),
                'RJANo' => null,
                'RJTglBM' => null,
                'GdKd' => null,
                'GdNm' => null,
                'GdANo' => null,
                'RJRefBSO' => null,
                'RJTgl' => date('d/m/Y'),
                'RJKet' => null,
                'SOTgl' => null,
                'SOCsNm' => null,
                'CsANo' => null,
                'SOAlmt' => null,
                'SOKet' => null,
                'SOSales' => null,
                'SaNm' => null,
                'BSOKet' => null,
                'user' => null,
            );
            $this->load->view('rj_tanparef/trrjtr_form', $data);
            $this->load->view('modal/modal_cari_produk', $data1);
        }
    }

    public function create_action() 
    {
        $tgl = substr(tgl_convert($this->input->post('tglrj',TRUE)),2,4);
        $RJANo = $this->input->post('RJANo');
        $ket = "i";
        if ($RJANo=="" || $RJANo==null) {
            $RJANo = $this->Rj_tanparef_model->get_new_rjid("RT",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }

        $tr = array(
            'RJANo' => $RJANo,
            'RJTgl' => date('Ymd'),
            'RJKet' => $this->input->post('RJKet',TRUE),
            'GdANo' => $this->input->post('GdANo',TRUE),
            'RJCekInt' => 1,
            'RJLsUpd' => date('ymdHi'),
            'RJLsUsr' => $this->session->userdata('user_id'),
            'CsANo' => $this->input->post('csno'),
            'CsABT' => $this->input->post('csno'),
            'RJCsNm' => $this->input->post('csnm'),
            'SaANo' => $this->input->post('SaANo'),
        );

        $pdno = $this->input->post('PdANo');
        $seq = $this->input->post('inseq');
        $pdseri = $this->input->post('pdseri');
        $qty = $this->input->post('inqty');
        $qtylama = $this->input->post('qtylama');
        $hpp = $this->input->post('inhpp');
        $nett = $this->input->post('nett');

        if ($RJANo!="" && $RJANo!="0") {
            $this->db->query("DELETE FROM detrjtr WHERE RJANo='$RJANo'");
        }
        for ($i=1; $i <= count($pdno); $i++) {
            if ($qty[$i]>0) {
                $det = array(
                    'RJANo'     => $RJANo, 
                    'DRJSeq'    => $seq[$i], 
                    'PdANo'     => $pdno[$i], 
                    'PdSeri'    => $pdseri[$i],
                    'DRJQty'    => $qty[$i],
                    'DRJstBL'   => 'N',
                    'DRJHPP'    => convert_rupiah($hpp[$i]),
                    'DRJHrgSatNet'=> convert_rupiah($nett[$i]),
                ); 
                $this->db->insert("detrjtr",$det);
            }
        }

        if ($ket=="i") {
            $this->Rj_tanparef_model->insert($tr);
            $this->Log_model->log("CREATE RETUR TANPAN REF ".$RJANo." GUDANG: ".$this->input->post('gudang')." CUS :".$this->input->post('csno'));
            echo "simpan|".$RJANo;
        } elseif ($ket=="u") {
            $this->Rj_tanparef_model->update($RJANo, $tr);
            $this->Log_model->log("EDIT RETUR TANPAN REF ".$RJANo." GUDANG: ".$this->input->post('gudang')." CUS :".$this->input->post('csno'));
            echo "edit|".$RJANo;
        }
    }

    public function read() 
    {
        $id = $this->input->post("RJANo");
        $row = $this->Rj_tanparef_model->get_by_id($id);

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
            'SOCsNm' => isset($row->RJCsNm) ? $row->RJCsNm : "",
            'CsANo' => isset($row->CsANo) ? $row->CsANo : "",
            'SOAlmt' => isset($row->SOAlmt) ? $row->SOAlmt : "",
            'SOKet' => isset($row->SOKet) ? $row->SOKet : "",
            'SOSales' => isset($row->SaANo) ? $row->SaANo : "",
            'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
            'user' => isset($row->UsrNm) ? $row->UsrNm: "",
            'tgl'   => isset($row->RJLsUpd) ? last_tgl($row->RJLsUpd): "",
        );
        $this->load->view('rj_tanparef/trrjtr_read', $data);
    }

    public function update(){
        $id = $this->input->post("RJANo");
        $row = $this->Rj_tanparef_model->get_by_id(str_replace("_","/",$id));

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
            'SOCsNm' => isset($row->RJCsNm) ? $row->RJCsNm : "",
            'CsANo' => isset($row->CsANo) ? $row->CsANo : "",
            'SOAlmt' => isset($row->SOAlmt) ? $row->SOAlmt : "",
            'SOKet' => isset($row->SOKet) ? $row->SOKet : "",
            'SOSales' => isset($row->SaANo) ? $row->SaANo : "",
            'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
            'user' => isset($row->UsrNm) ? $row->UsrNm: "",
            'tgl'   => isset($row->RJLsUpd) ? last_tgl($row->RJLsUpd): "",
        );
        $this->load->view('rj_tanparef/trrjtr_form', $data);
        $data1 = $this->modal_cari_produk('rb/cari_produk');
        $this->load->view('modal/modal_cari_produk', $data1);
    }


    public function delete() {
        $id = $this->input->post("RJANo");
        $row = $this->Rj_tanparef_model->get_by_id($id);
        if (count($row)>0) {
            $data = $this->Rj_tanparef_model->get_detsj($id);
            foreach ($data as $row) {
                //update stok detso
             $this->db->query("UPDATE detso SET DSOQtyRJ=DSOQtyRJ-".$row->DRJQty." WHERE SOANo=LEFT('".$id."',15) AND PdANo='".$row->PdANo."' AND DSOSeq='".$row->DRJSeq."'");
         }
         $this->Rj_tanparef_model->delete($id);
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
    $data = $this->db->query("SELECT so.*,s.SaNm,s.SaANo,r.`RJRefBSO` FROM `trrjtr` r,trso so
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

function get_produk($ket=null)
{
  if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $q = $this->Rj_tanparef_model->get_detrj($this->input->post("RJANo"));
    $i = 0; $j=0;
    foreach ($q as $row) {
        $i++;
        echo '<tr onclick="edit_detail($(this),'.$row->DRJSeq.')">
        <td class="text-center">'.$i.'</td>';
        if ($ket!="read") {
            echo'<td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" 
            onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a>
            </td>';
        }
        echo '
        <td class="text-center">'.$row->PdANo.'</td>
        <td>
        <a href="'.base_url('produk?q=').$row->PdANo.'" target="_blank">'.$row->PdNm.'</a>
        </td>
        <td>'.$row->MrNm.'</td>
        <td class="text-center">'.$row->PdSat.'</td>
        <td>'.$row->PdSeri.'</td>
        <td class="text-right">
        <span class="nett">'.$row->DRJHrgSatNet.'</span>
        <span class="seq" style="display:none">'.$row->DRJSeq.'</span>
        <input type="hidden" class="inPdANo" name="PdANo['.$j.']" value="'.$row->PdANo.'">
        <input type="hidden" class="inPdSeri" name="PdSeri['.$j.']" value="'.$row->PdSeri.'">
        <input type="hidden" class="innett" name="nett['.$j.']" value="'.rp($row->DRJHrgSatNet).'">
        <input type="hidden" class="inhpp" name="inhpp['.$j.']" value="'.rp($row->DRJHPP).'">
        <input type="hidden" class="inqty" name="inqty['.$j.']" value="'.$row->DRJQty.'">
        <input type="hidden" class="inqtylama" name="qtylama['.$j.']" value="'.$row->DRJQty.'">
        <input type="hidden" class="inseq" name="inseq['.$j.']" value="'.$row->DRJSeq.'">
        </td>
        <td class="text-right">'.$row->DRJQty.'</td>
        <td class="text-right">'.rp($row->DRJHrgSatNet*$row->DRJQty).'</td>
        <td class="text-right">'.$row->DRJstBL.'</td></tr>';
        $j++;
    }
}
}


function pdf($id = NULL,$ket = NULL){
    if ($id!=NULL) {
        if ($ket=='cek') {
            $data = array(
                'RJdata' => $this->Rj_tanparef_model->get_by_id(str_replace("_","/",$id)),
                'RJ_pd'  => $this->Rj_tanparef_model->get_detrj(str_replace("_","/",$id)),
                'ket'    => $ket
            );
            $this->load->view('rj_tanparef/rj_pdf', $data);
        } else {
            $this->Rj_tanparef_model->update_print(str_replace("_","/",$id));
            $data = array(
                'RJdata' => $this->Rj_tanparef_model->get_by_id(str_replace("_","/",$id)),
                'RJ_pd'  => $this->Rj_tanparef_model->get_detrj(str_replace("_","/",$id)),
                'ket'    => $ket
            );
            if ($this->Rj_tanparef_model->get_by_id(str_replace("_","/",$id))) {
                $html = $this->load->view('rj_tanparef/rj_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }else{
                redirect(site_url('rj'));
            }

        }
    } else {
        redirect(site_url('rj_tanparef'));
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
    $qrow = $this->Rj_tanparef_model->get_by_id($RJANo);
    if (count($qrow)>0) {
        $q = $this->db->select("a.GdANo,b.DRJQty,b.PdSeri,b.PdANo")
        ->from("trrjtr a")
        ->join("detrjtr b","a.RJANo=b.RJANo","LEFT")
        ->where("a.RJANo",$RJANo)
        ->get();
        if ($tglbm=="") {
            foreach ($q->result() as $row) {
                $seri = $row->PdSeri=="0"?"":$row->PdSeri;
                $kondisi = array(
                    'GdANo'     => $row->GdANo,
                    'PdANo'     => $row->PdANo,
                    'PdSeri'    => $seri,
                );
                $q = $this->db->where($kondisi)->get("trstok");
                if ($q->num_rows()==0) {
                    $kondisi['QtyAwal'] = $row->DRJQty;
                    $kondisi['QtyUpdate'] = 0;
                    $this->db->insert("trstok",$kondisi); 
                } else {
                    $this->db->query("UPDATE trstok SET QtyAwal=QtyAwal+(".$row->DRJQty.") 
                        WHERE GdANo='".$row->GdANo."' AND PdANo='".$row->PdANo."' AND PdSeri='".$seri."'");
                }
            } 
// for to
            $this->db->query("UPDATE trrjtr SET RJTglBM='$tgl' WHERE RJANo='$RJANo'");
            echo "bm"; 
 //Sukses
        } else {
            foreach ($q->result() as $row) {
                $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$row->DRJQty.") 
                    WHERE GdANo='".$row->GdANo."' AND PdANo='".$row->PdANo."' AND PdSeri='".$seri."'");
            }
            $this->db->query("UPDATE trrjtr SET RJTglBM='' WHERE RJANo='$RJANo'");
            echo "batal"; 
            //Batal BM
        }
    } else {
        echo "NF"; 
 //Tidak Ditemkan (Not Found)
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
        <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></a>
        </td>';
        echo '
        <td class="text-center">'.$row->PdANo.'</td>
        <td><a href="'.base_url('produk?q=').$row->PdANo.'" target="_blank">FML : '.$row->PdNm.'</a></td>
        <td>'.$row->MrNm.'</td>
        <td class="text-center">'.$row->PdSat.'</td>
        <td class="text-center"></td>
        <td class="text-right">
        <span class="nett">'.rp($hrg_sat).'</span>
        <span class="seq" style="display:none">'.$seq.'</span>
        <input type="hidden" class="inPdANo" name="PdANo["'.$seq.'"]" value="'.$row->PdANo.'">
        <input type="hidden" class="inpdseri" name="pdseri["'.$seq.'"]" value="'.$row->PdSeri.'">
        <input type="hidden" class="innett" name="nett["'.$seq.'"]" value="'.$hrg_sat.'">
        <input type="hidden" class="inhpp" name="hpp["'.$seq.'"]" value="'.$row->PdHrgBeliNet.'">
        <input type="hidden" class="inqty" name="inqty["'.$seq.'"]" value="'.($qty_paket*$row->DetQty).'">
        <input type="hidden" class="inqtylama" name="qtylama["'.$seq.'"]" value="0">
        <input type="hidden" class="inseq" name="inseq["'.$seq.'"]" value="'.$inseq.'">
        </td>
        <td class="text-right">'.($qty_paket*$row->DetQty).'</span></td>';
        echo '<td class="text-right text-bold">'.rp(($qty_paket*$row->DetQty)*$hrg_sat).'</td>
        <td class="text-right">N</td>
        </tr>';
        $seq++; 
        $hrg_total += ($row->DetQty*$hrg_sat);
        $inseq++;
    }
}



}

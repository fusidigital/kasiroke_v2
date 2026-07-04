<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Poaproval extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('poaproval_model','Log_model'));
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'poaproval/search';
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
        $this->load->view('poaproval/detpo_list', $data);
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
            $totalRec = $this->poaproval_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->poaproval_model->get_limit_data($this->perPage, $start, $q,$param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'po/search';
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
        $this->load->view('poaproval/detpo_list_ajax', $data, FALSE);
    }

    public function read()
    {
        $id = $this->input->post("poano");
        $row = $this->poaproval_model->get_by_id($id);
        $data = array(
            'button'        => 'Read',
            'action'        => "",
            'POTgl'         => isset($row->POTgl) ? tgl($row->POTgl) : "",
            'POANo'         => isset($row->POANo) ? $row->POANo : "",
            'GdANo'         => isset($row->GdANo) ? $row->GdANo : "",
            'GdKd'          => isset($row->GdKd) ? $row->GdKd : "",
            'GdNm'          => isset($row->GdNm) ? $row->GdNm : "",
            'POBookTgl'     => isset($row->POBookTgl) ? tgl($row->POBookTgl) : "",
            'POAlmt'        => isset($row->POAlmt) ? $row->POAlmt : "",
            'POKet'         => isset($row->POKet) ? $row->POKet : "",
            'POKonsy'       => isset($row->POKonsy) ? $row->POKonsy : "",
            'POKetRefSO'    => isset($row->POKetRefSO) ? $row->POKetRefSO : "",
            'POSopir'       => isset($row->POSopir) ? $row->POSopir : "",
            'POTag'         => isset($row->POTag) ? $row->POTag : "",
            'POLock'         => isset($row->POLock) ? $row->POLock : "",
            'SpANo'         => isset($row->SpANo) ? $row->SpANo : "",
            'SpNm'          => isset($row->SpNm) ? $row->SpNm : "",
            'POstPj'        => isset($row->POstPj) ? $row->POstPj : "",
            'POstMemo'      => isset($row->POstMemo) ? $row->POstMemo : "",
            'SaANo'         => isset($row->SaANo) ? $row->SaANo : "",
            'SaNm'          => isset($row->SaNm) ? $row->SaNm : "",
            'status_bm'     => isset($row->status_bm) ? $row->status_bm : "",
            'lastgl'        => isset($row->POLsUpd) ? last_tgl($row->POLsUpd) : "",
            'user'          => $this->Log_model->lastuser('trpo','POLsUsr','POANo',$id),
            'ket'          => isset($row->ket) ? $row->ket : "",
        );

        $this->load->view('poaproval/detpo_read', $data);
    }

    function get_produk_po($akses = NULL)
{
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $q = $this->poaproval_model->get_produk_po($this->input->post("POANo"));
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
        <td> </td>';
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

    function approve()
    {
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
       } else {
            $poano = $this->input->post("poano");
            if (trim($poano)!="") {
                $cek = $this->poaproval_model->get_by_id(trim($poano));
                if (isset($cek->POANo)) {
                    $usr = $this->session->userdata("user_id");
                    $lup = date('ymdHi');
                    $this->db->query("UPDATE trpo SET POAppUsr='$usr', POAppTime='$lup' WHERE poano='".trim($poano)."'");
                    $this->db->query("UPDATE trporefso SET POAppUsr='$usr', POAppTime='$lup' WHERE psano='".trim($poano)."'");
                    echo "S|PO $poano berhasil di approve";
                } else {
                    echo "F|Nomor PO tidak  ditemukan";
                }
            } else {
                echo "F|Nomor PO tidak  ditemukan";
            }
       }
    }

}


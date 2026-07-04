<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Blrefpo extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Blrefpo_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
     //   if(cek_akses('bl')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'blrefpo/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'bl_data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => NULL,
            'total_rows'    => NULL,
        );
        $this->load->view('template');
        $this->load->view('blrefpo/trbl_list', $data);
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
            $totalRec = $this->Blrefpo_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $sj = $this->Blrefpo_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'blrefpo/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'bl_data' => $sj,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('blrefpo/ajax', $data, FALSE);
    }


    public function read() 
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefpo_model->get_by_id($id); //Ref PO
        $data = array(
            'button' => 'Read',
            'BLANo' => isset($row->BLANo) ? $row->BLANo : "",
            'BLJnsRef' => isset($row->BLJnsRef) ? $row->BLJnsRef : "",
            'BLTgl' => isset($row->BLTgl) ? tgl($row->BLTgl) : "",
            'BLKet' => isset($row->BLKet) ? $row->BLKet : "",
            'BLInvoice' => isset($row->BLInvoice) ? $row->BLInvoice : "",
            'sts_kb' => isset($row->sts_kb) ? $row->sts_kb : "",
            'PSANo' => isset($row->PSANo) ? $row->PSANo : "",
            'POTgl' => isset($row->POTgl) ? tgl($row->POTgl) : "",
            'POKonsi' => isset($row->POKonsy) ? $row->POKonsy : "",
            'POKet' => isset($row->POKet) ? $row->POKet : "",
            'spano' => isset($row->SpANo) ? $row->SpANo : "",
            'spnm' => isset($row->SpNm) ? $row->SpNm : "",
        );

        $this->load->view('blrefpo/trbl_read', $data);
    }
    public function update_faktur($id="") 
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefpo_model->get_by_id($id);

        $data = array(
            'button' => 'update_faktur',
            'sts_kb' => NULL,
            'POTgl' => tgl($row->POTgl),
            'POKonsi' => $row->POKonsy,
            'POKet' => $row->POKet,
            'spano' => $row->SpANo,
            'spnm' => $row->SpNm,
            'BLANo' => $row->BLANo,
            'BLJnsRef' => $row->BLJnsRef,
            'BLTgl' => tgl($row->BLTgl),
            'BLKet' => $row->BLKet,
            'BLInvoice' => $row->BLInvoice,
            'sts_kb' => $row->sts_kb,
            'PSANo' => $row->PSANo,
        );
        $this->load->view('blrefpo/trbl_faktur', $data);
    }
// po ref so
    private function modal_cari_ps($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_ps';
        $config['keyword']     = '#keyword_ps';
        $config['link_func']   = 'getData_ps';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'so_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_ps($pg=0)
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
        $so = $this->Blrefpo_model->get_data_ps($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_ps';
        $config['keyword']     = '#keyword_ps';
        $config['link_func']   = 'getData_ps';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'blrefpo/cari_ps';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'ps_data' => $so,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_list_ps', $data, FALSE);
    }
    
    public function create($po=NULL) 
    {
        if ($po!="" && !$this->input->is_ajax_request()) {
            $this->index("create",$po);
        } else {

            $PSANo = $po!=NULL?str_replace_first("-", "/", $po):NULL;
            $data2 = $this->modal_cari_ps('surat_jalan/cari_ps');
            $data = array(
                'button' => 'Simpan',
                'action' => site_url('blrefpo/create_action'),
                'BLANo' => $PSANo,
                'BLJnsRef' => NULL,
                'BLTgl' => date('d/m/Y'),
                'BLKet' => NULL,
                'BLInvoice' => NULL,
                'sts_kb' => NULL,
                'POTgl' => NULL,
                'POKonsi' => NULL,
                'POKet' => null,
                'PSANo' => $PSANo,
                'BMTgl' => NULL,
                'spano' => NULL,
                'spnm' => NULL,
                'GdKd' => NULL,
                'GdNm' => NULL,
                'GdANo' => NULL,
            );
            $this->load->view('blrefpo/trbl_form', $data);
            $this->load->view('modal/modal_cari_ps', $data2);
        }
    }

    public function create_action() 
    {
        $user = $this->session->userdata("user_id");
        $blano = $this->input->post('BLANo');
        $data_bl = array(
            'BLANo'       => $blano,
            'SpANo'       => $this->input->post('spano'),
            'BLJnsRef'    => "P",
            'BLTgl'       => tgl_convert($this->input->post('bl_tgl')),
            'BLKet'       => $this->input->post('BLKet'),
            'BLInvoice'   => $this->input->post('invoice'),
        );
        if ($this->input->post("btn")!="update_faktur") {
            $data['BLLsUpd'] = date("ymdHi");
            $data['BLLsUsr'] = $user;
        }
        $row = $this->Blrefpo_model->get_by_id($blano);
        $sq = $this->input->post("seq");
        $pd = $this->input->post("pd");
        $qty = $this->input->post("qty");
        $peny = $this->input->post("peny");
        $net = $this->input->post("tot");
        $faktur = $this->input->post('no_faktur');
        if ($blano!="" && $blano!="0") {
            $this->db->query("DELETE FROM detbl WHERE BLANo='$blano'");
        }
        for ($i=0; $i < count($pd); $i++) {
            $det = array(
                'BLANo'     => $blano,
                'DBLSeq'    => $sq[$i],
                'PdANo'     => $pd[$i],
                'DBLQty'    => $qty[$i],
                'DBLTotAdj' => str_replace(",", "", $peny[$i]),
                'DBLFaktur'  => (isset($faktur[$i])?$faktur[$i]:""),
                'DBLTotNet' => str_replace(",", "",$net[$i]),
            );
            $this->db->insert("detbl",$det);
        }

        if ($this->input->post("btn")=="Simpan") {
            $this->db->insert("trbl",$data_bl);
            $this->Log_model->log("CREATE BL REF. PO ".$blano);
            echo "simpan";
        } else {
            $this->db->where('BLANo',$blano);
            $this->db->update("trbl",$data_bl);
            $this->Log_model->log("EDIT BL REF. PO ".$blano);
            echo "edit";
        }

    }
    
    public function update($id="") 
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefpo_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'BLANo' => $row->BLANo,
            'BLJnsRef' => $row->BLJnsRef,
            'BLTgl' => tgl($row->BLTgl),
            'BLKet' => $row->BLKet,
            'BLInvoice' => $row->BLInvoice,
            'sts_kb' => $row->sts_kb,
            'PSANo' => $row->PSANo,
            'POTgl' => tgl($row->POTgl),
            'POKonsi' => $row->POKonsy,
            'POKet' => $row->POKet,
            'spano' => $row->SpANo,
            'spnm' => $row->SpNm
        );
        $this->load->view('blrefpo/trbl_form', $data);
    }
    
    public function delete()
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefpo_model->get_by_id($id);
        if (count($row)>0 && $id!="" && $id!="0") {
            $this->db->query("delete from detbl where BLANo='$id'");
            $this->db->query("delete from trbl where BLANo='$id'");

            $this->Log_model->log("HAPUS BL Ref PO ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
            echo"OK";
        } else {
            echo"notfound";
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        if ($id!=NULL) {
            $this->Blrefpo_model->update_print(str_replace_first("-","/",$id));
            if ($ket=='cek') {
                $data = array(
                    'data' => $this->Blrefpo_model->get_by_id(str_replace_first("-","/",$id),"P"),
                    'pd'     => $this->Blrefpo_model->get_detbl(str_replace_first("-","/",$id),"P"),
                    'ket'    => $ket
                );
                $this->load->view('blrefpo/trbl_pdf', $data);
            } else {
                $data = array(
                    'data' => $this->Blrefpo_model->get_by_id(str_replace_first("-","/",$id),"P"),
                    'pd'     => $this->Blrefpo_model->get_detbl(str_replace_first("-","/",$id),"P"),
                    'ket'    => $ket
                );
                $html = $this->load->view('blrefpo/trbl_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            redirect(site_url('blrefpo'));
        }
    }

    # Ajax
    public function cari_refpo()
    {
        if (!$this->input->is_ajax_request()) {
         exit('No direct script access allowed');
     } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->Blrefpo_model->cari_ref_po($keyword);
        $arr['query'] = $keyword;
        foreach ($data->result() as $row) {
            $arr['suggestions'][] = array(
                'value'   => $row->PSANo." - Supplier : ".$row->SpANo." ".$row->SpNm,
                'id'      => $row->PSANo,
                'spano'   => $row->SpANo,
                'spnm'    => $row->SpNm,
                'pokonsi' => $row->POKonsy,
                'tglpo'   => tgl($row->POTgl),
                'psano'   => $row->PSANo,
                'poket'   => $row->POKet,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'   =>"Referensi PO tidak ditemukan",
                    'id'      => "",
                    'spano'   => "",
                    'spnm'    => "",
                    'pokonsi' => "",
                    'tglpo'   => "",
                    'psano'   => "",
                    'poket'   => "",
                );
                echo json_encode($arr);
            }
        }
    }

    public function getblrefpo_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id = $this->input->post("bl");
            if ($id!="") {
                $data_po = $this->Blrefpo_model->get_dataposo($id);

                $arr['tglpo'] = tgl($data_po->POTgl);
                $arr['spano'] = $data_po->SpANo;
                $arr['spnm'] = $data_po->SpNm;
                $arr['pokonsi'] = $data_po->POKonsy;
                $arr['PSANo'] = $data_po->PSANo;
                $arr['POKet'] = $data_po->POKet;
                echo json_encode($arr);
            } else {
                echo "";
            }
        }
    }

    function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id_bl = $this->input->post("BLANo");
            $no=0;
            $data = $this->Blrefpo_model->get_detbl($id_bl,"P");//REF PO
            foreach ($data as $row) {
                $no++; $i=$no-1;
                $hrg = "@ <strong>".rp($row->hrg_asli)."</strong>";
                if ($row->DPOPs1!=0) {
                    $hrg .= " - ".$row->DPOPs1;
                }
                if ($row->DPOPs2!=0) {
                    $hrg .= "-".$row->DPOPs2;
                }
                if ($row->DPOPs3!=0) {
                    $hrg .= "-".$row->DPOPs3;
                }
                if ($row->DPOPs1!=0 || $row->DPOPs2!=0 || $row->DPOPs3!=0) {
                    $hrg .= "%";
                }
                if ($row->DPORp!=0) {
                    $hrg .= " - Rp ".rp($row->DPORp);
                }
                if ($row->DPODPP>0) {
                  $dpp = ($row->DPOHrgSatNet-$row->DPODPP);
              }else{
                $dpp = "0";
            }
            echo '<tr>';
            if ($akses == "read") {
                echo '<td class="faktur">'.$row->DBLFaktur.'</td>';
            } elseif($akses == "update_faktur") {
                echo '<td class="text-center faktur">
                <input type="text" style="width:200px;" class="form-control input-sm" name="no_faktur['.$i.']" value="'.$row->DBLFaktur.'">
                </td>';
            }
            echo '
            <td class="text-center"><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdANo.'</a></td>
            <td>'.$row->PdNm.'</td>
            <td class="text-center">'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td class="text-center">'.$row->PdSeri.'</td>
            <td class="text-center">'.$row->DPOQty.'</td>
            <td class="text-center">'.$row->DBMQty.'</td>
            <td class="text-left">'.$hrg.'</td>
            <td class="text-right">'.rp($row->DBMQty*$row->DPOHrgSatNet).'</td>';
            if ($akses=='read') {
                echo '<td class="text-right">'.rp($row->DBLTotAdj==NULL?0:$row->DBLTotAdj).'</td>';
            } elseif($akses=="update_faktur") {
                echo '<td class="text-center">
                <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$row->DBLDPP.'">
                <input type="hidden" class="pd" name="pd['.$i.']" value="'.$row->PdANo.'">
                <input type="hidden" class="qty" name="qty['.$i.']" value="'.($row->DBMQty==NULL?0:$row->DBMQty).'">
                <input type="hidden" class="tot" name="tot['.$i.']" value="'.($row->DBLTotNet).'">
                <input style="width:90px;" readonly type="text" name="peny['.$i.']" value="'.rp($row->DBLTotAdj==NULL?0:$row->DBLTotAdj).'" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right">
                <input type="hidden" class="seq" name="seq['.$i.']" value="'.$row->DPSSeq.'">
                </td>';
            } elseif($akses=="Update") {
                echo '<td class="text-center">
                <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$row->DBLDPP.'">
                <input type="hidden" class="pd" name="pd['.$i.']" value="'.$row->PdANo.'">
                <input type="hidden" class="qty" name="qty['.$i.']" value="'.($row->DBMQty==NULL?0:$row->DBMQty).'">
                <input type="hidden" class="tot" name="tot['.$i.']" value="'.($row->DBLTotNet).'">
                <input style="width:90px;" readonly type="text" name="peny['.$i.']" value="'.rp($row->DBLTotAdj==NULL?0:$row->DBLTotAdj).'" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right">
                <input type="hidden" class="seq" name="seq['.$i.']" value="'.$row->DBLSeq.'">
                </td>';
            } else {
                echo '<td class="text-center">
                <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$dpp.'">
                <input type="hidden" class="pd" name="pd['.$i.']" value="'.$row->PdANo.'">
                <input type="hidden" class="qty" name="qty['.$i.']" value="'.($row->DBMQty==NULL?0:$row->DBMQty).'">
                <input type="hidden" class="tot" name="tot['.$i.']" value="'.rp($row->DBMQty*$row->DPOHrgSatNet+$row->DBLTotAdj).'">
                <input style="width:110px;" type="text" name="peny['.$i.']" value="'.rp($row->DBLTotAdj==NULL?0:$row->DBLTotAdj).'" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right">
                <input type="hidden" class="seq" name="seq['.$i.']" value="'.$row->DPSSeq.'">
                </td>';
            }
            echo '<td class="text-right tot"><strong>'.rp($row->DBLTotAdj==NULL?$row->DBMQty*$row->DPOHrgSatNet:$row->DBLTotNet).'</strong></td>';
            echo '</tr>';
                //NB : Sdh Kirim BLM
        }
    }
}
    # End Of Ajax

}


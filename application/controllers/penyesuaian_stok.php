<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Penyesuaian_stok extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Penystok_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('pus')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'penyesuaian_stok/search';
        $this->ajax_pagination->initialize($config);

        //get the posts data
        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'data'   => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('penyesuaian_stok/detpenystok_list', $data);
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
            $totalRec = $this->Penystok_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $py = $this->Penystok_model->get_limit_data($this->perPage, $start, $q, $param, $order);

        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'penyesuaian_stok/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $py,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('penyesuaian_stok/list_ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("PyANo");
        $row = $this->Penystok_model->getid_py($id);
        $data = array(
            'PyANo' => isset($row->PyANo) ? $row->PyANo : "",
            'GdANo' => isset($row->GdANo) ? $row->GdANo : "",
            'GdKd' => isset($row->GdKd) ? $row->GdKd : "",
            'GdNm' => isset($row->GdNm) ? $row->GdNm : "",
            'PyKet' => isset($row->PyKet) ? $row->PyKet : "",
            'PyTgl' => isset($row->PyTgl) ? tgl($row->PyTgl) : "",
            'user' =>  isset($row->UsrNm) ? $row->UsrNm.' -> '.last_tgl($row->PyLsUpd) : "",
            'PdANo' => isset($row->PdANo) ? $row->PdANo : "",
            'PdNm' => isset($row->PdNm) ? $row->PdNm : "",
            'DPyQty' => isset($row->DPyQt) ? $row->DPyQty : "",
            'PdSeri' => isset($row->PdSer) ? $row->PdSeri : "",
        );

        $this->load->view('penyesuaian_stok/detpenystok_read', $data);
    }

    function cari_barcode()
    {
      if (!$this->input->is_ajax_request()) {
         exit('No direct script access allowed');
     } else {
        $GdANo = $this->input->post("GdANo");
        $seri = $this->input->post("seri");
        $q = $this->db->select("*")
        ->where("p.PdANo", $this->input->post("PdANo"))
        ->join("msmerk m","m.MrANo=p.MrANo","LEFT")
        ->join("trstok s","s.PdANo=p.PdANo AND s.PdSeri='$seri' AND s.GdANo='$GdANo'","LEFT")
        ->get('msprod p');
        $qty = $this->input->post("qty");
        $seq = $this->input->post("seq");

        $no=0;
        foreach ($q->result() as $row) {
            $no++; $i=$no-1;
            echo '<tr onclick="edit_pdpo($(this),'.$i.')">
            <td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>
            <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inDPySeq" name="DPySeq['.$seq.']" value="'.$i.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$seri.'">
            </td>
            <td>'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->MrNm.'</td>
            <td>'.$row->PdSat.'</td>
            <td>'.$seri.'</td>
            <td class="text-right">'.($row->QtyAwal+$row->QtyUpdate).'</td>
            <td class="text-right" width="100"><input type="text" name="DPyQty['.$seq.']" class="form-control text-right" value="'.($qty-($row->QtyAwal+$row->QtyUpdate)).'"></input></td>
            </tr>';
        }
    }
}

function get_produk($akses=null)
{
  if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $q = $this->Penystok_model->tampil_produk($this->input->post("PyANo"));
    $no=0;
    foreach ($q as $row) {
        $no++;
        echo'<tr onclick="edit_pdpo($(this),'.$row->DPySeq.')">
        <td>'.$no.'</td>';
        if ($akses!="read") {
            echo '
            <td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>
            <input type="hidden" class="inPdANo" name="PdANo['.$no.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inDPySeq" name="DPySeq['.$no.']" value="'.$row->DPySeq.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$no.']" value="'.$row->PdSeri.'">
            <input type="hidden" class="inDPyQty" name="DPyQty['.$no.']" value="'.$row->DPyQty.'">
            <input type="hidden" class="inqty_lama" name="qty_lama['.$no.']" value="'.$row->DPyQty.'">
            </td>';
        }
        echo '
        <td><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdANo.'</a></td>
        <td>'.$row->PdNm.'</td>
        <td>'.$row->MrNm.'</td>
        <td>'.$row->PdSat.'</td>
        <td>'.$row->PdSeri.'</td>
        <td class="text-right">'.$row->DPyQty.'</td>';
        if (cek_akses('hpp')):
            echo'<td class="text-right">'.rp($row->PdHrgBeliNet).'</td>
            <td class="text-right">'.rp($row->PdHrgBeliNet*$row->DPyQty).'</td>';
        endif;
        echo'</tr>';
    }
}
}

//Hapus detail po (detpo)
function hapus_py()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $kondisi = array(
            'PyANo' => $this->input->post("PyANo"),
            'PdANo' => $this->input->post("PdANo"),
        );
        $this->Penystok_model->hapus_produk($kondisi);
        $this->get_produk();
    }
}

public function create() 
{
    $data = array(
        'button' => 'Simpan',
        'action' => 'update_action',
        'PyANo' =>  '',
        'PyTgl' => set_value('PyTgl'),
        'PyKet' => set_value('PyKet'),
        'GdANo' => set_value('GdANo'),
        'GdKd' => "",
        'GdNm' => set_value('GdNm'),
        'user' => $this->session->userdata('nama').' on '.last_tgl(date('ymdHi')),
    );

    $this->load->view('penyesuaian_stok/detpenystok_form', $data);

}

public function create_action() 
{
    $tgl = substr(tgl_convert($this->input->post('PyTgl',TRUE)),2,4);
    $PyANo = $this->input->post('PyANo');
    $ket = "i";
    if ($PyANo=="" || $PyANo==null) {
        $PyANo = $this->Penystok_model->get_new_pyID("PY",$tgl);
        $ket = "i";
    } else {
        $ket = "u";
    }

    $dat = array(
        'PyANo'    => $PyANo,
        'GdANo' => $this->input->post('GdANo'),
        'PyKet' => $this->input->post('PyKet'),
        'PyLsUsr' => $this->session->userdata('user_id'),
        'PyLsUpd' => date('ymdHi'),
        'PyTgl' => tgl_convert($this->input->post('PyTgl')),
        'PyPrint' => '0',
        'PyCekInt' => '0',
    );
     //simpan detpy
    if ($PyANo!="" && $PyANo!="0" && strlen($PyANo)==15) {
        $data = $this->Penystok_model->tampil_produk($PyANo);
        foreach ($data as $stok) {
            $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate-(".$stok->DPyQty.") 
                WHERE GdANo='".$this->input->post('GdANo')."' AND PdANo='".$stok->PdANo."' AND PdSeri='".$stok->PdSeri."'");
            $dthisstok = array(
                'noref' => $PyANo, 
                'PdANo' => $stok->PdANo, 
                'PdSeri' => $stok->PdSeri, 
                'GdANo' => $this->input->post('GdANo'), 
                'in' => (-1*$stok->DPyQty), 
                'out' => 0,
                'tanggal' => tgl_convert($this->input->post('PyTgl')),
                'lastupdate' =>date('ymdHi'),
                'lastuser' => $this->session->userdata('user_id'),
                'ket' => $this->input->post('PyKet'),
            );
            $jnstr = ($ket=="i"?"CREATE":"EDIT")." PENYESUAIAN STOK";
            $this->Log_model->in_hisstok($jnstr,$dthisstok);
        }
        $this->db->query("DELETE FROM detpenystok WHERE PyANo='$PyANo'");
    }
    $produks = $this->input->post("PdANo");
    $pdseri = $this->input->post("PdSeri");
    $DPyQty = $this->input->post("DPyQty");
    $DPySeq = $this->input->post("DPySeq");
    $qty_lama = $this->input->post("qty_lama");
    for ($i=1; $i <= count($produks); $i++) {
        $detpy = array(
            'PyANo' => $PyANo,
            'DPySeq' => $DPySeq[$i],
            'PdANo' => $produks[$i],
            'PdSeri' => trim($pdseri[$i]),
            'DPyQty' => $DPyQty[$i],
        );
        $this->db->insert('detpenystok', $detpy);
        //update trstok
        $kondisi = array(
            'GdANo'     => $this->input->post('GdANo'), 
            'PdANo'     => $produks[$i], 
            'PdSeri'    => $pdseri[$i], 
        );
        $q = $this->db->where($kondisi)->get("trstok");
        if ($q->num_rows()==0) {
            $kondisi['QtyAwal'] = 0;
            $kondisi['QtyUpdate'] = $DPyQty[$i];
            $this->db->insert("trstok",$kondisi); 
        } else {
            $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate+(".$DPyQty[$i].") 
                WHERE GdANo='".$this->input->post('GdANo')."' AND PdANo='".$produks[$i]."' AND PdSeri='".$pdseri[$i]."'");
        }
        //histok
        $dthisstok = array(
            'noref' => $PyANo, 
            'PdANo' => $produks[$i], 
            'PdSeri' => $pdseri[$i], 
            'GdANo' => $this->input->post('GdANo'), 
            'in' => $DPyQty[$i], 
            'out' => 0,
            'tanggal' => tgl_convert($this->input->post('PyTgl')),
            'lastupdate' =>date('ymdHi'),
            'lastuser' => $this->session->userdata('user_id'),
            'ket' => $this->input->post('PyKet'),
        );
        $jnstr = ($ket=="i"?"CREATE":"EDIT")." PENYESUAIAN STOK";
        $this->Log_model->in_hisstok($jnstr,$dthisstok);
    }

    if ($ket=="i") {
        $this->Penystok_model->insert($dat);
        $this->Log_model->log("CREATE PENYESUAIAN STOK ".$PyANo." GUDANG: ".$this->input->post('GdANo')." ");
        echo "simpan|".$PyANo;
    } elseif ($ket=="u") {
        $this->Penystok_model->update($PyANo, $dat);
        $this->Log_model->log("EDIT PENYESUAIAN STOK ".$PyANo." GUDANG: ".$this->input->post('GdANo')." ");
        echo "edit|".$PyANo;
    }

}

public function update() 
{
    $id = $this->input->post("PyANo");
    $row = $this->Penystok_model->get_by_id($id);
    $data = array(
        'button' => 'Update',
        'action' => 'create_action',
        'PyANo' => set_value('PyANo', $row->PyANo),
        'GdANo' => set_value('GdANo', $row->GdANo),
        'GdKd' => set_value('GdANo', $row->GdKd),
        'GdNm' => set_value('GdANo', $row->GdNm),
        'PyKet' => set_value('PyKet', $row->PyKet),
        'PyTgl' => tgl($row->PyTgl),
        'user' => $row->UsrNm.' -> '.last_tgl($row->PyLsUpd),
    );

    $this->load->view('penyesuaian_stok/detpenystok_form', $data);
}

public function delete() 
{
    $id = $this->input->post("PyANo");
    $row = $this->Penystok_model->get_by_id(str_replace("_","/",$id));
    if (count($row)>0) {
        $data = $this->Penystok_model->tampil_produk($id);
        foreach ($data as $stok) {
            $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate-(".$stok->DPyQty.") 
                WHERE GdANo='".$row->GdANo."' AND PdANo='".$stok->PdANo."' AND PdSeri='".$stok->PdSeri."'");
            $dthisstok = array(
                'noref' => $id, 
                'PdANo' => $stok->PdANo, 
                'PdSeri' => $stok->PdSeri, 
                'GdANo' => $row->GdANo, 
                'in' => (-1*$stok->DPyQty), 
                'out' => 0,
                'tanggal' => $row->PyTgl,
                'lastupdate' =>date('ymdHi'),
                'lastuser' => $this->session->userdata('user_id'),
                'ket' => $row->PyKet,
            );
            $jnstr = "HAPUS PENYESUAIAN STOK";
            $this->Log_model->in_hisstok($jnstr,$dthisstok);
        }
        $this->Penystok_model->delete(str_replace("_","/",$id));
        echo "OK";
    } else {
        echo "notfound";
    }
}

public function _rules() 
{
   $this->form_validation->set_rules('PyANo', 'PyANo', 'trim');
   $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
}

function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
{
    if ($id!=NULL) {
        $this->Penystok_model->update_print(str_replace("_","/",$id));
        if ($tipe=='pdf') {
            $data = array(
                'data' => $this->Penystok_model->get_by_id(str_replace("_","/",$id)),
                'produk'  => $this->Penystok_model->get_produk_py(str_replace("_","/",$id)),
                'ket'    => $ket
            );
            $html = $this->load->view('penyesuaian_stok/peny_stok_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
        } else {
            $data = array(
                'data' => $this->Penystok_model->get_by_id(str_replace("_","/",$id)),
                'produk'  => $this->Penystok_model->get_produk_py(str_replace("_","/",$id)),
                'ket'    => $ket
            );
            $this->load->view('penyesuaian_stok/peny_stok_pdf', $data); 
        }
    } else {
        echo "notfound";
    }
}
public function cari(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msprod p
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
        LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
        where (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') order by p.PdNm limit 20");

    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->PdANo.'-'.$row->PdNm,
            'id' =>$row->PdANo,
            'nama' =>$row->PdNm,
            'satuan' =>$row->PdSat,
            'merk' =>$row->MrNm,
            'fml' =>$row->PdFormula,
            'hpp' =>$row->PdHrgBeliNet,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Produk tidak ditemukan",
                'id' =>"",
                'nama' =>"",
                'satuan' =>"",
                'merk' =>"",
                'hpp' =>"",   
            );
            echo json_encode($arr);
        }
    }


}


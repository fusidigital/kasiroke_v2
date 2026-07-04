<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bl_konsi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Bl_konsi_model'));
        $this->load->library('form_validation');
        cek_session();
        error_reporting(0);
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('bl')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'bl_konsi/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'act'           => $act, //action
            'id_sct'        => $id, //
            'bl_data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => NULL,
            'total_rows'    => NULL,
        );
        $this->load->view('template');
        $this->load->view('bl_konsi/trblkonsy_list', $data);
        $this->load->view('footer');
    }

    public function search($pg=0) {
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
            $totalRec = $this->Bl_konsi_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $sj = $this->Bl_konsi_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'bl_konsi/search';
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
        $this->load->view('bl_konsi/ajax', $data, FALSE);
    }

    public function read($act='read') {
        $id = $this->input->post('BiANo');
        $row = $this->Bl_konsi_model->get_by_id($id);
        $data = array(
          'BiANo' => isset($row->BiANo) ? $row->BiANo : "",
          'BiTgl' => isset($row->BiTgl) ? tgl($row->BiTgl) : "",
          'spano' => isset($row->SpANo) ? $row->SpANo : "",
          'spnm' => isset($row->SpNm) ? $row->SpNm : "",
          'BiKet' => isset($row->BiKet) ? $row->BiKet : "",
          'BiCekInt' => isset($row->BiCekInt) ? $row->BiCekInt : "",
          'BiPrint' => isset($row->BiPrint) ? $row->BiPrint : "",
          'BiLsUpd' => isset($row->BiLsUpd) ? $row->BiLsUpd : "",
          'BiLsUsr' => isset($row->BiLsUsr) ? $row->BiLsUsr : "",
          'BiInvoice' => isset($row->BiInvoice) ? $row->BiInvoice : "",
          'sts_kb'  => isset($row->stts_kb) ? $row->stts_kb : "",
          'kb'  => isset($row->kb) ? $row->kb : "",
          'act' => $act
      );
        $this->load->view('bl_konsi/trblkonsy_read', $data);
    }

// po ref so
    private function modal_cari_bm($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_bm';
        $config['keyword']     = '#keyword_bm';
        $config['link_func']   = 'getData_bm';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_bm($pg=0)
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
        $totalRec = 10;
        $bm = $this->Blrefbm_model->get_databm($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_bm';
        $config['keyword']     = '#keyword_bm';
        $config['link_func']   = 'getData_bm';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'bl_konsi/cari_bm';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $bm,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_bm', $data, FALSE);
    }

    public function create() 
    {
        $ip  = $this->input->ip_address();
        $iduser  = $this->session->userdata("user_id");

        $data = array(
            'button' => 'Simpan',
            'action'    => null,
            'BiANo'     =>  null,
            'BiTgl'     => date("d/m/Y"),
            'SpANo'     => null,
            'BiKet'     => null,
            'BiCekInt'  => null,
            'BiPrint'   => null,
            'BiLsUpd'   => null,
            'sts_kb'    => null,
            'BiInvoice' => null,
            'spano'     => null,
            'spnm'      => null,
        );
        $this->load->view('bl_konsi/trblkonsy_form', $data);
        $this->db->query("DELETE from tempo_blkonsi where ip='$ip' and id_user='$iduser'");
    }
    
    public function create_action() {
        $user = $this->session->userdata("user_id");
        $ip  = $this->input->ip_address();
        $BiANo = $this->input->post('BiANo');
        $tgl = substr(tgl_convert($this->input->post('bl_tgl',TRUE)),2,4);
        $BiANo = $this->Bl_konsi_model->get_new_blID("BL",$tgl);
        $data_bl = array(
            'BiANo'       => $BiANo,
            'BiTgl'       => tgl_convert($this->input->post('bl_tgl')),
            'SpANo'       => $this->input->post('spanohide'),
            'BiKet'       => $this->input->post('BiKet'),
            'BiLsUpd'     => date("ymdHi"),
            'BiLsUsr'     => $user,
            'BiInvoice'   => $this->input->post('invoice'),
        );

        $cekk = $this->db->query("INSERT INTO detblkonsy (BiANo,DBiJnsRef,RefANo,DRefSeq,PdANo,DBiQty,DBiFaktur,DBiTotAdj,DBiHarga,DBiTotNet)
            (SELECT '$BiANo',jenis,ref,seq,pdano,qty,'',ifnull(sesuaikan,0) sesuaikan,harga,(qty*harga+ifnull(sesuaikan,0)) tot from tempo_blkonsi where ip='$ip' and id_user='$user')");

        if ($cekk) {
            $this->db->insert("trblkonsy",$data_bl);
            $this->Log_model->log("CREATE BL . ".$BiANo);
            $this->db->query("DELETE from tempo_blkonsi where ip='$ip' and id_user='$user'");
            echo "simpan|".$BiANo;
        }else{
            echo "gagal|".$BiANo;
        }
    }
    public function tesnomer($tgl='')
    {
        $BiANo = $this->Bl_konsi_model->get_new_blID("BL",substr($tgl,2,4));
        echo $BiANo;
    }

    public function update() 
    {
        $id = $this->input->post('BiANo');
        $row = $this->Bl_konsi_model->get_by_id($id);
        $data = array(
            'button' => 'Update',
            'action' => site_url('bl_konsi/update_action'),
            'BiANo' => set_value('BiANo', $row->BiANo),
            'BiTgl' => set_value('BiTgl', tgl($row->BiTgl)),
            'SpANo' => set_value('SpANo', $row->SpANo),
            'BiKet' => set_value('BiKet', $row->BiKet),
            'BiCekInt' => set_value('BiCekInt', $row->BiCekInt),
            'BiPrint' => set_value('BiPrint', $row->BiPrint),
            'BiLsUpd' => set_value('BiLsUpd', $row->BiLsUpd),
            'sts_kb' => set_value('stts_kb', $row->stts_kb),
            'kb' => set_value('kb', $row->kb),
            'BiInvoice' => set_value('BiInvoice', $row->BiInvoice),
            'spano' => set_value('SpANo', $row->SpANo),
            'spnm' => set_value('SpNm', $row->SpNm),
        );
        $this->load->view('bl_konsi/trblkonsy_form', $data);
    }

    public function update_action() 
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('BiANo', TRUE));
        } else {
            $data = array(
              'BiTgl' => $this->input->post('BiTgl',TRUE),
              'SpANo' => $this->input->post('SpANo',TRUE),
              'BiKet' => $this->input->post('BiKet',TRUE),
              'BiCekInt' => $this->input->post('BiCekInt',TRUE),
              'BiPrint' => $this->input->post('BiPrint',TRUE),
              'BiLsUpd' => $this->input->post('BiLsUpd',TRUE),
              'BiLsUsr' => $this->input->post('BiLsUsr',TRUE),
              'BiInvoice' => $this->input->post('BiInvoice',TRUE),
          );

            $this->Bl_konsi_model->update($this->input->post('BiANo', TRUE), $data);
            $this->session->set_userdata('message', 'Update Record Success');
            redirect(site_url('bl_konsi'));
        }
    }

    public function delete() 
    {
        $id = $this->input->post("BiANo");
        $row1 = $this->Bl_konsi_model->get_by_id($id);
        if (count($row1)>0) {
            $this->Bl_konsi_model->delete($id);
            $this->Log_model->log("HAPUS BL . ".$id."");
            echo "OK";
        } else {
            echo "notfound";
        }
    }

    public function _rules()
    {
       $this->form_validation->set_rules('BiTgl', 'bitgl', 'trim|required');
       $this->form_validation->set_rules('BiANo', 'BiANo', 'trim');
       $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
   }
// ajax

   public function cari()
   {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->Bl_konsi_model->get_cari();
        $arr['query'] = $keyword;
        foreach ($data as $row) {
            $arr['suggestions'][] = array(
                'value' => $row->SpANo.' - '.$row->SpNm,
                'id'    => $row->SpANo,
                'nama'  => $row->SpNm,
            );
        }
        if (count($data)>0) {
            echo json_encode($arr);
        } else {
            $arr['suggestions'][] = array(
                'value' => 'Suplier tidak ditemukan',
                'id'    => '',
                'nama'  => '',
            );
            echo json_encode($arr);
        }
    }
}

function tampil_detail($akses=null) {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $ip  = $this->input->ip_address();
        $iduser  = $this->session->userdata("user_id");
        $q = $this->db->query("SELECT * from tempo_blkonsi where ip='$ip' and id_user='$iduser'");
        $no=1;
        foreach ($q->result() as $row) {
            $hpptot = ($row->qty*$row->harga);
            echo '<tr>
            <td>'.$no++.'</td>
            <td class="text-center">'.$row->jenis.'</td>
            <td>'.$row->ref.'</td>
            <td>'.$row->pdano.'</td>
            <td>'.substr($row->pdnm,0,40).'</td>
            <td class="text-right">'.$row->qty.'</td>
            <td class="text-right">'.rp($row->harga).'</td>
            <td class="text-right">'.rp($row->qty*$row->harga).'</td>
            <td nowrap>
            <div class="input-group">
            <input style="width: 150px;" type="text" class="form-control input-sm text-right" id="peny'.$row->id.'" value="'.$row->sesuaikan.'">
            <div class="input-group-btn">
            <button type="button" class="btn btn-sm btn-primary" data-id="'.$row->id.'" id="btn_sesuaikan"><i class="fa fa-check"></i> Proses</button>
            </div>
            </div>
            </td>
            <td class="text-right tot">'.rp($hpptot+$row->sesuaikan).'</td>
            </tr>';
        }
    }
}

function read_tampilproduk($akses=null) {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $id = $this->input->post('BiANo');
        $q = $this->Bl_konsi_model->get_detbl_konsi($id);

        foreach ($q as $row) {
            $i= $row->DRefSeq;
            $hrg = ($row->DBiTotNet-$row->DBiTotAdj)/$row->DBiQty;
            echo '<tr>';
            if(cek_akses('fpbl')=='1'){
                echo '<td class="text-center">
                <div class="input-group">
                <input value="'.$row->DBiFaktur.'" type="text" style="width:200px;" class="form-control input-sm" id="faktur'.str_replace(".","-",str_replace("/","_",$row->BiANo)).''.str_replace(".","-",str_replace("/","_",$row->RefANo)).''.$row->PdANo.''.$row->DRefSeq.'">
                <div class="input-group-btn">
                <button  data-blano="'.$row->BiANo.'" data-ref="'.$row->RefANo.'" data-seq="'.$row->DRefSeq.'" data-pdano="'.$row->PdANo.'" type="button" id="btn_update_fktr_copy" class="btn btn-xs btn-warning" title="Copy Faktur"> Copy All</button>

                <button data-blano="'.$row->BiANo.'" data-ref="'.$row->RefANo.'" data-seq="'.$row->DRefSeq.'" data-pdano="'.$row->PdANo.'" type="button" id="btn_update_fktr" class="btn btn-xs btn-info"> Update</button>
                </div>
                </div>
                </div>
                </td>'; 
            } else { 
                echo '<td class="text-center">'.$row->DBiFaktur.'</td>'; 
            }
            echo '<td class="text-center">'.$row->DBiJnsRef.'</td>
            <td>'.$row->RefANo.'</td>
            <td>'.$row->PdANo.'</td>
            <td>'.substr($row->PdNm,0,60).'</td>
            <td class="text-right">'.$row->DBiQty.'</td>
            <td class="text-right">'.rp($row->DBiHarga).'</td>
            <td class="text-right">'.rp($row->DBiHarga*$row->DBiQty).'</td>
            <td class="text-right">'.rp($row->DBiTotAdj).'</td>
            <td class="text-right tot">'.rp($row->DBiTotNet).'</td>
            </tr>';
        }
    }
}

function update_faktur() {
    $this->db->trans_start();
    $seq = $this->input->post("seq");
    $biano = $this->input->post("BiANo");
    $ref = $this->input->post("ref");
    $pdano = $this->input->post("pdano");
    $faktur = $this->input->post("faktur");
    $this->Bl_konsi_model->update_faktur($seq, $biano,$ref, $pdano, $faktur);
    
    $this->db->trans_complete();
    return "OK";
}

function update_faktur_copy() {
    $this->db->trans_start();
    $faktur = $this->input->post("faktur");
    $biano = $this->input->post("BiANo");
    $this->Bl_konsi_model->update_faktur_copy($biano, $faktur);
    
    $this->db->trans_complete();
    return "OK";
}

function sesuaikan_action() {
    $this->db->trans_start();
    $id = $this->input->post("id");
    $sesuaikan = $this->input->post("nominal");
    $ip  = $this->input->ip_address();
    $iduser  = $this->session->userdata("user_id");
    $q = $this->db->query("UPDATE tempo_blkonsi set sesuaikan='".$sesuaikan."', total=total-(".$sesuaikan.") where ip='$ip' and id_user='$iduser' and id='$id'");

    $this->db->trans_complete();
    return "OK";
}
public function hitung_total()
{
    $ip  = $this->input->ip_address();
    $iduser  = $this->session->userdata("user_id");
    $q = $this->db->query("SELECT round(sum(qty*harga)+sum(IFNULL(sesuaikan,0)),2) total from tempo_blkonsi where ip='$ip' and id_user='$iduser'")->row();

    echo @rp($q->total);
}

public function hitung_total_read()
{
    $BiANo  = $this->input->post("BiANo");
    $q = $this->db->query("SELECT round(sum(DBiTotNet),2) total from detblkonsy where BiANo='$BiANo'")->row();

    echo @rp($q->total);
}

function get_detail(){
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $SpANo   = $this->input->post('idsup');
    $MrANo   = $this->input->post('MrANo');
    $tgl1    = tgl_convert($this->input->post('tgl1'));
    $tgl2    = tgl_convert($this->input->post('tgl2'));
    $ret     = $this->input->post('ret');
    $tref    = $this->input->post('tref');
    $order   = $this->input->post('order');
    $sort    = $this->input->post('sort');
    $periode  = $this->input->post('periode');
    $ip  = $this->input->ip_address();
    $iduser  = $this->session->userdata("user_id");
    $this->db->query("DELETE from tempo_blkonsi where ip='$ip' and id_user='$iduser'");

    $kondisi = " AND ";
    if ($MrANo!="") {
        $kondisi .= "p.MrANo='$MrANo' AND ";
    }
    $kondisi .= " TRUE ";

    $q= $this->db->query("insert into tempo_blkonsi (ref,jenis,pdano,seq,pdnm,pdseri,qty,harga,total,ip,id_user) (SELECT z.nomor,z.jns,z.PdANo,z.DDOSeq seq,z.PdNm,z.PdSeri,z.qty,z.harga, round(z.qty*z.harga,2) total,'$ip' ip,'$iduser' iduser FROM
        (SELECT 'DO' jns,t.DOANo nomor, t.DOTglBK tgl,d.PdANo,d.DDOSeq,D.PdSeri,
        p.PdNm,d.DDOQty qty,d.DDOHPP harga FROM trdo t 
        LEFT JOIN trso s ON LEFT(t.DOANo,15)=s.SOANo and s.SOPOS='N'
        LEFT JOIN detdo d ON t.DOANo=d.DOANo
        LEFT JOIN detso ds on left(d.DOANo,15)=ds.SOANo and ds.PdANo=d.PdANo and ds.DSOSeq=d.DDOSeq
        LEFT JOIN msprod p ON d.PdANo=p.PdANo
        LEFT JOIN mssupp f on f.SpANo=p.SpANo
        LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
        where p.SpANo='$SpANo'
        AND t.DOTglBK BETWEEN '$tgl1'  AND '$tgl2'
        $kondisi
        UNION ALL
        SELECT
        'POS' jns,
        s.SOANo nomor,
        s.SOTgl tgl,
        b.PdANo,
        b.DSOSeq,
        b.PdSeri,
        p.PdNm,
        b.DSOQty qty,
        b.DSOHPP harga 
        FROM
        trso s
        LEFT JOIN detso b ON s.SOANo = b.SOANo
        LEFT JOIN msprod p ON b.PdANo = p.PdANo
        LEFT JOIN mssupp f ON f.SpANo = p.SpANo
        LEFT JOIN mspdhrg h ON h.PdANo = p.PdANo 
        WHERE p.SpANo = '$SpANo'
        AND s.SOPOS = 'Y' 
        AND s.SOTgl BETWEEN '$tgl1'  AND '$tgl2'
        $kondisi
        UNION ALL
        SELECT
        'RJTR' jns,
        r.RJANo,
        r.RJTglBM tgl,
        d.PdANo,
        d.DRJSeq,
        d.PdSeri,
        p.PdNm,(
        d.DRJQty *- 1),( d.DRJHPP ) 
        FROM
        trrjtr r
        LEFT JOIN detrjtr d ON r.RJANo = d.RJANo
        LEFT JOIN msprod p ON p.PdANo = d.PdANo
        LEFT JOIN mssupp f ON f.SpANo = p.SpANo
        LEFT JOIN mspdhrg h ON h.PdANo = p.PdANo 
        WHERE p.SpANo = '$SpANo'
        AND r.RJTglBM BETWEEN '$tgl1'  AND '$tgl2'
        $kondisi
        UNION ALL
        SELECT
        'RJ' jns,
        r.RJANo,
        r.RJTglBM tgl,
        d.PdANo,
        d.DRJSeq,
        d.PdSeri,
        p.PdNm,(
        d.DRJQty *- 1),
        ( d.DRJHPP ) 
        FROM
        trretj r
        LEFT JOIN detretj d ON r.RJANo = d.RJANo
        LEFT JOIN msprod p ON p.PdANo = d.PdANo
        LEFT JOIN mssupp f ON f.SpANo = p.SpANo
        LEFT JOIN mspdhrg h ON h.PdANo = p.PdANo 
        WHERE p.SpANo = '$SpANo'
        AND r.RJTglBM BETWEEN '$tgl1'  AND '$tgl2'
        $kondisi) z
        LEFT JOIN detblkonsy k ON z.nomor=k.RefANo and k.PdANo=z.PdANo
        where k.RefANo is null
        GROUP BY z.nomor,z.PdANo,z.PdSeri,z.DDOSeq)");
}
}

function pdf($id = NULL, $ket = NULL)
{
    if ($id!=NULL) {
        // $this->Bl_konsi_model->update_print(str_replace_first("-","/",$id));
        if ($ket=='cek') {
            $data = array(
                'data' => $this->Bl_konsi_model->get_by_id(str_replace_first("-","/",$id)),
                'pd'     => $this->Bl_konsi_model->get_detbl_konsi(str_replace_first("-","/",$id)),
                'ket'    => $ket
            );
            $this->load->view('bl_konsi/blkonsi_pdf', $data);
        } else {
            $data = array(
                'data' => $this->Bl_konsi_model->get_by_id(str_replace_first("-","/",$id)),
                'pd'     => $this->Bl_konsi_model->get_detbl_konsi(str_replace_first("-","/",$id)),
                'ket'    => $ket
            );
            $html = $this->load->view('bl_konsi/blkonsi_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
        }
    } else {
        redirect(site_url('bl_konsi'));
    }
}

}


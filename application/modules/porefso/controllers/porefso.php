<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Porefso extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Porefso_model','Log_model'));
        $this->load->library('user_agent');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
    //    if(cek_akses('poso')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'porefso/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'PSANo'         => null,
            'po_data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => 0,
        );
        $this->load->view('template');
        $this->load->view('porefso/detporefso_list', $data);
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
            $totalRec = $this->Porefso_model->total_rows($q,"N",$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Porefso_model->get_limit_data($this->perPage, $start, $q,"N",$param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'porefso/search';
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
        $this->load->view('porefso/detporefso_list_ajax', $data, FALSE);

    }

    public function cari($sup=NULL, $so=null){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $so = str_replace("-", "/", $so);
            $data = $this->db->query("SELECT p.*, e.*,c.*,h.PdHrgPL
                FROM trso a
                LEFT JOIN detso c ON c.SOANo=a.SOANo
                LEFT JOIN msprod p ON p.PdANo=c.PdANo
                LEFT JOIN msmerk e ON e.MrANo=p.MrANo
                LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
                where p.SpANo='$sup' 
                AND a.SOANo='$so'
                and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') limit 20");

            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value' =>$row->PdANo.'-'.$row->PdNm,
                    'id' =>$row->PdANo,
                    'nama' =>$row->PdNm,
                    'satuan' =>$row->PdSat,
                    'merk' =>$row->MrNm,
                    'pl'    =>$row->PdHrgPL,
                    'qty'    =>$row->DSOQty,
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
                    'pl'    =>"0",
                    '_so'    =>$so,
                    '_key'    =>$keyword,
                    '_sup'    =>$sup,
                );
                echo json_encode($arr);
            }
        }
    }

    public function cari_refso($konsi = "non-konsinyasi")
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $spkonsi = ($konsi=="konsinyasi"?"Y":"N");
            $data = $this->Porefso_model->cari_ref_so($keyword,$spkonsi);
            $arr['query'] = $keyword;
            foreach ($data->result() as $row) {

                $arr['suggestions'][] = array(
                    'value'     =>$row->SOANo.' Cust.: '.$row->SOCsNm,
                    'id'        =>$row->SOANo,
                    'tgl'       =>tgl($row->SOTgl),
                    'jam'       =>$row->SOJam,
                    'csno'      =>$row->CsANo,
                    'csnama'    =>$row->SOCsNm,
                    'alamat'    =>$row->SOAlmt,
                    'ket'       =>$row->SOKet,
                    'sales_id'  =>$row->SOSales,
                    'sales_nm'  =>$row->SaNm,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'     =>"Nomor SO tidak ditemukan",
                    'id'        =>'',
                    'tgl'       =>'',
                    'jam'       =>'',
                    'csno'      =>'',
                    'csnama'    =>'',
                    'alamat'    =>'',
                    'ket'       =>'',
                    'sales_id'  =>'',
                    'sales_nm'  =>'',
                );
                echo json_encode($arr);
            }
        }
    }

    public function get_porefso_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $so = $this->input->post("so");
            if ($so!="") {
                $id = $this->Porefso_model->get_new_porefso_id($so);
                $data_so = $this->Porefso_model->get_id_poso($so);
                $arr['tgl'] = tgl($data_so->SOTgl);
                $arr['sales_id'] = $data_so->SOSales;
                $arr['sales_nm'] = $data_so->SaNm;
                $arr['csno'] = $data_so->CsANo;
                $arr['csnama'] = $data_so->SOCsNm;
                $arr['ket'] = $data_so->SOKet;
                $arr['alamat'] = $data_so->SOAlmt;
                $arr['PSANo'] = $id;
                echo json_encode($arr);
            } else {
                echo "";
            }
        }
    }

    private function str_replace_first($from, $to, $subject)
    {
        $from = '/'.preg_quote($from, '/').'/';
        return preg_replace($from, $to, $subject, 1);
    }

    public function read() 
    {
        $id = $this->input->post("PSANo");
        $row = $this->Porefso_model->get_by_id($id);

        $data = array(
            'button'        => 'Read',
            'POTgl'         => isset($row->POTgl) ? tgl($row->POTgl) : "",
            'PSANo'         => isset($row->PSANo) ? $row->PSANo : "",
            'POBookTgl'     => isset($row->POBookTgl) ? $row->POBookTgl : "",
            'POAlmt'        => isset($row->POAlmt) ? $row->POAlmt : "",
            'POKet'         => isset($row->POKet) ? $row->POKet : "",
            'POKonsy'       => isset($row->POKonsy) ? $row->POKonsy : "",
            'POSopir'       => isset($row->POSopir) ? $row->POSopir : "",
            'POTag'         => isset($row->POTag) ? $row->POTag : "",
            'SpANo'         => isset($row->SpANo) ? $row->SpANo : "",
            'SpNm'          => isset($row->SpNm) ? $row->SpNm : "",
            'csno'          => isset($row->CsANo) ? $row->CsANo : "",
            'csnm'          => isset($row->SOCsNm) ? $row->SOCsNm : "",
            'POstPj'        => isset($row->POstPj) ? $row->POstPj : "",
            'POstMemo'      => isset($row->POstMemo) ? $row->POstMemo : "",
            'SaANo'         => isset($row->SaANo) ? $row->SaANo : "",
            'SaNm'          => isset($row->SaNm) ? $row->SaNm : "",
            'SOAlmt'        => isset($row->SOAlmt) ? $row->SOAlmt : "",
            'SOKet'         => isset($row->SOKet) ? $row->SOKet : "",
            'SOTgl'         => isset($row->SOTgl) ? $row->SOTgl : "",
            'SOJam'         => isset($row->SOJam) ? $row->SOJam : "",
            'SOTglFnlz'         => isset($row->SOTglFnlz) ? $row->SOTglFnlz : "",
            'status_bl'     => isset($row->sts) ? $row->sts : "",
            'PSLampiranFoto' => isset($row->PSLampiranFoto) ? $row->PSLampiranFoto : "",
        );
        $this->load->view('porefso/detporefso_read', $data);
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
        $this->load->model('so/So_model');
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
        $config['base_url']    = base_url().'porefso/cari_so';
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

    public function create($PSANo=null) 
    {
        if ($PSANo!="" && !$this->input->is_ajax_request()) {
            $this->index("create",$PSANo);
        } else {
            $data1 = $this->modal_cari_so('porefso/cari_so');
            $data = array(
                'button'        => 'Simpan',
                'POTgl'         => date('d/m/Y'),
                'so'            => ($PSANo!=NULL?str_replace_first("_","/",$PSANo):""),
                'PSANo'         => null,
                'POBookTgl'     => NULL,
                'POAlmt'        => NULL,
                'POKet'         => NULL,
                'POKonsy'       => NULL,
                'POSopir'       => NULL,
                'POTag'         => NULL,
                'SpANo'         => NULL,
                'SpNm'          => NULL,
                'csno'          => NULL,
                'csnm'          => NULL,
                'POstPj'        => NULL,
                'POstMemo'      => NULL,
                'SaANo'         => NULL,
                'SaNm'          => NULL,
                'SOAlmt'        => NULL,
                'SOKet'         => NULL,
                'SOTgl'         => NULL,
                'SOJam'         => NULL,
                'status_bl'     => NULL,
                'PSLampiranFoto'    => NULL,
            );
            $this->load->view('porefso/detporefso_form', $data);
            $this->load->view('modal/modal_so_do', $data1);
        }
    }

    public function create_action() 
    {
        $pdano = $this->input->post('pdano');
        $seq = $this->input->post('seq');
        $pdseri = $this->input->post('pdseri');
        $dis1 = $this->input->post('dis1');
        $dis2 = $this->input->post('dis2');
        $dis3 = $this->input->post('dis3');
        $disrp = $this->input->post('disrp');
        $nett = $this->input->post('nett');
        $qtypo = $this->input->post('qtypo');
        $qty_lama = $this->input->post('qtylama');
        $soano = $this->input->post('SOANo');

        if ($this->input->post('PSANo')!="" && $this->input->post('PSANo')!="0") {
            $this->db->query("DELETE FROM detporefso WHERE PSANo='".$this->input->post('PSANo')."'");
        }
        for ($i=0; $i < count($pdano); $i++) {
            $up = $qtypo[$i]-$qty_lama[$i];
            if ($qtypo[$i]>0) {
                $insert_det = array(
                    'PSANo'     => $this->input->post('PSANo'),
                    'DPSSeq'    => $seq[$i], 
                    'PdANo'     => $pdano[$i], 
                    'PdSeri'    => $pdseri[$i], 
                    'DPOPs1'    => $dis1[$i],  
                    'DPOPs2'    => $dis2[$i],  
                    'DPOPs3'   => $dis3[$i],  
                    'DPORp'    => $disrp[$i],  
                    'DPOHrgSatNet' => $nett[$i],  
                    'DPOQty'   => $qtypo[$i],
                    'DPOQtyBM' => '0',
                );
                $this->db->insert("detporefso", $insert_det);
                // $this->db->query("UPDATE detso SET DSOQtyKrm=DSOQtyKrm+".$up." WHERE SOANo='".$soano."' AND PdANo='".$pdano[$i]."' AND DSOSeq='".$seq[$i]."'");
                // $this->db->query("UPDATE detso SET DSOQtyKrm=DSOQty WHERE DSOQtyKrm>DSOQty and SOANo='".$soano."'");
            }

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

        $user = $this->session->userdata("user_id");
        $PSANo = $this->input->post('PSANo');

        $ex_lamp = $this->input->post('cek_ext_lamp');
        if($ex_lamp == 'jpg' || $ex_lamp == 'jpeg' || $ex_lamp == 'png'){
            $po_lammp = str_replace('/','_',$PSANo);
            $val_po = "upload/lampiran_porefso/".$po_lammp.'.png';
        }elseif ($ex_lamp == 'pdf') {
            $po_lammp = str_replace('/','_',$PSANo);
            $val_po = "upload/lampiran_porefso/".$po_lammp.'.pdf';
        }else{
            $val_po = '';
        }

        $data = array(
           'PSANo'        => $this->input->post('PSANo'),
           'POTgl'        => tgl_convert($this->input->post('po_tgl')),
           'SpANo'        => $this->input->post('id_sup'),
           'POstPj'       => ($this->input->post('pajangan')==NULL?"N":"Y"),
           'POstMemo'     => ($this->input->post('memo')==NULL?"N":"Y"),
           'POBookTgl'    => $this->input->post('book_tgl')==""?"":tgl_convert($this->input->post('book_tgl')),
           'POAlmt'       => $this->input->post('po_alamat'),
           'POKet'        => $this->input->post('po_ket'),
           'POTag'        => '',
           'POUsr'        => $this->input->post('SaANo'),
           'POKonsy'      => $this->input->post('po_konsy'),
           'POLsUpd'      => date("ymdHi"),
           'POLsUsr'      => $user,
           'POSopir'      => $this->input->post('po_sopir'),
           'SaANo'      => $this->input->post('SaANo'),
           'PSLampiranFoto' => $val_po,
       );


        if ($this->input->post("btn")=="Simpan") {
            $this->Porefso_model->insert($data);
            $this->Log_model->log("CREATE PO REF. SO ".$this->input->post('PSANo')." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));
            echo "simpan";
        } else {
            $this->Porefso_model->update($this->input->post('PSANo'),$data);
            $this->Log_model->log("EDIT PO REF. SO ".$this->input->post('PSANo')." SUPPLIER: ".$this->input->post('id_sup')." ".$this->input->post('nama_sup'));
            echo "edit";
        }
    }

    public function update() 
    {
        $id = $this->input->post("PSANo");
        $row = $this->Porefso_model->get_by_id($id);
        $data = array(
            'button'        => 'Update',
            'action'        => site_url('porefso/update_action'),
            'POTgl'         => tgl($row->POTgl),
            'PSANo'         => $row->PSANo,
            'so'            => $row->SOANo,
            'POBookTgl'     => $row->POBookTgl,
            'POAlmt'        => $row->POAlmt,
            'POKet'         => $row->POKet,
            'POKonsy'       => $row->POKonsy,
            'POSopir'       => $row->POSopir,
            'POTag'         => $row->POTag,
            'SpANo'         => $row->SpANo,
            'SpNm'          => $row->SpNm,
            'csno'          => $row->CsANo,
            'csnm'          => $row->SOCsNm,
            'POstPj'        => $row->POstPj,
            'POstMemo'      => $row->POstMemo,
            'SaANo'         => $row->SOSales,
            'SaNm'          => $row->SaNm,
            'SOAlmt'        => $row->SOAlmt,
            'SOKet'         => $row->SOKet,
            'SOTgl'         => $row->SOTgl,
            'SOJam'         => $row->SOJam,
            'status_bl'     => $row->sts,
            'PSLampiranFoto'     => isset($row->PSLampiranFoto) ? $row->PSLampiranFoto : "",
        );
        $this->load->view('porefso/detporefso_form', $data);
    }

    public function delete() 
    {
        $id = $this->input->post("PSANo");
        $row1 = $this->Porefso_model->get_by_id($id);
        if (count($row1)>0) {
            $this->Porefso_model->delete($id);
            $soano = substr($id, 0 , 15);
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
            $this->Log_model->log("HAPUS PO REF. SO ".$id." SUPPLIER: ".$row1->SpANo." ".$row1->SpNm);
            echo "OK";
        } else {
            echo "notfound";
        }
    }


    function pdf($id = NULL,$ket = NULL)
    {
        // $this->Porefso_model->update_print($this->str_replace_first("_","/",$id));
        if ($id!=NULL) {
            if ($ket!=NULL) {
                $data = array(
                    'podata' => $this->Porefso_model->get_by_id($this->str_replace_first("_","/",$id)),
                    'po_pd'  => $this->Porefso_model->get_produk_poso($this->str_replace_first("_","/",$id)),
                    'ket'   => $ket
                );
                $this->load->view('porefso/porefso_pdf', $data);
            } else {
                $data = array(
                    'podata' => $this->Porefso_model->get_by_id($this->str_replace_first("_","/",$id)),
                    'po_pd'  => $this->Porefso_model->get_produk_poso($this->str_replace_first("_","/",$id)),
                    'ket'   => $ket
                );
                $html = $this->load->view('porefso/porefso_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            redirect(site_url('porefso'));
        }
    }

#ajax
    function tambah_produk()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $data = array(
               'PSANo'       => $this->input->post("PSANo"),
               'DPSSeq'       => $this->input->post("DPSSeq"),
               'PdANo'        => $this->input->post("PdANo"),
               'PdSeri'       => $this->input->post("PdSeri"),
               'DPOPs1'       => $this->input->post("dis1"),
               'DPOPs2'       => $this->input->post("dis2"),
               'DPOPs3'       => $this->input->post("dis3"),
               'DPORp'        => $this->input->post("disrp"),
               'DPOHrgSatNet' => convert_rupiah($this->input->post("PdHarga")),
               'DPOQty'       => $this->input->post("DPOQty"),
           );
            $this->db->insert("detporefso_tmp",$data);
            $this->get_produk_po();
        }
    }

    function get_produk_po_edit($ket=null) {
        if (!$this->input->is_ajax_request()) {
         exit('No direct script access allowed');
     } else {
        $q = $this->Porefso_model->get_produk_po_read($this->input->post("so"), $this->input->post("PSANo"));
        $no=0;
        foreach ($q as $row) {
            $no++; $i=$no-1;
            $ko=$row->SpKonsy=="Y"?"KO":"";
            echo '<tr onclick="edit_pdpo($(this),'.$row->DPSSeq.')">
            <td class="text-center">'.$no.'</td>
            <td class="text-center">'.$ko.'</td>
            <td class="text-center">'.$row->SpANo.'</td>
            <td class="text-center">'.$row->kode.'</td>
            <td>'.$row->PdNm.'</td>
            <td class="text-center">'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td class="text-center">'.$row->PdSeri.'</td>
            <td class="text-center">'.(is_null($row->DPOPs1)?0:$row->DPOPs1).'</td>
            <td class="text-center">'.(is_null($row->DPOPs2)?0:$row->DPOPs2).'</td>
            <td class="text-center">'.(is_null($row->DPOPs3)?0:$row->DPOPs3).'</td>
            <td class="text-center">'.rp((is_null($row->DPORp)?0:$row->DPORp)).'</td>
            <td class="text-center">'.$row->DSOQty.'</td>
            <td class="text-center">'.$row->DSOQtyRJ.'</td>
            <td class="text-center">'.$row->DSOQtyKrm.'</td> ';

            echo'<td class="text-center">
            <span class="qty">'.(is_null($row->DPOQty)?0:$row->DPOQty).'</span>
            <input class="seq" type="hidden" name="seq['.$i.']" value="'.$row->DPSSeq.'">
            <input class="pdseri" type="hidden" name="pdseri['.$i.']" value="'.$row->PdSeri.'">
            <input class="pdano" type="hidden" name="pdano['.$i.']" value="'.$row->kode.'">
            <input class="pl" type="hidden" name="pl['.$i.']" value="'.$row->PdHrgPL.'">
            <input class="nett" type="hidden" name="nett['.$i.']" value="'.(is_null($row->DPOHrgSatNet)?0:$row->DPOHrgSatNet).'">
            <input class="hrgso" type="hidden" name="hrgso['.$i.']" value="'.(is_null($row->DSOHrgSatNet)?0:$row->DSOHrgSatNet).'">
            <input class="hpp" type="hidden" name="hpp['.$i.']" value="'.$row->DSOHPP.'">
            <input class="dis1" type="hidden" name="dis1['.$i.']" value="'.(is_null($row->DPOPs1)?0:$row->DPOPs1).'">
            <input class="dis2" type="hidden" name="dis2['.$i.']" value="'.(is_null($row->DPOPs2)?0:$row->DPOPs2).'">
            <input class="dis3" type="hidden" name="dis3['.$i.']" value="'.(is_null($row->DPOPs3)?0:$row->DPOPs3).'">
            <input class="disrp" type="hidden" name="disrp['.$i.']" value="'.$row->DPORp.'">
            <input class="qtypo" type="hidden" name="qtypo['.$i.']" value="'.(is_null($row->DPOQty)?0:$row->DPOQty).'">
            <input class="qtykrm" type="hidden" name="qtykrm['.$i.']" value="'.$row->DSOQtyKrm.'">
            <input type="hidden" name="qtylama['.$i.']" value="'.(is_null($row->DPOQty)?0:$row->DPOQty).'">
            </td>';

            echo'<td class="text-right">'.number_format($row->DPOQty*$row->DPOHrgSatNet,2,'.',',').'</td>
            </tr>';
            //NB : Sdh Kirim BLM
        }
    }
}

function get_produk_po($akses = NULL)
{
    if (!$this->input->is_ajax_request()) {
     exit('No direct script access allowed');
 } else {
    $q = $this->Porefso_model->get_produk_po($this->input->post("PSANo"));
    $no=0;
    foreach ($q as $row) {
        $ko=$row->SpKonsy=="Y"?"KO":"";
        $no++; $i=$no-1;
        echo '<tr onclick="edit_pdpo($(this),'.$row->DSOSeq.')">
        <td class="text-center">'.$no.'</td>
        <td class="text-center">'.$row->SpKonsy.'</td>
        <td class="text-center">'.$row->SpANo.'</td>
        <td class="text-center">'.$row->PdANo.'</td>
        <td>'.$row->PdNm.'</td>
        <td class="text-center">'.$row->MrNm.'</td>
        <td class="text-center">'.$row->PdSat.'</td>
        <td class="text-center">'.$row->PdSeri.'</td>
        <td class="text-center">'.$row->PdHrgBeliPs1.'</td>
        <td class="text-center">'.$row->PdHrgBeliPs2.'</td>
        <td class="text-center">'.$row->PdHrgBeliPs3.'</td>
        <td class="text-center">'.$row->DSORp.'</td>
        <td class="text-center">'.$row->DSOQty.'</td>
        <td class="text-center">'.$row->DSOQtyRJ.'</td>
        <td class="text-center">'.$row->DSOQtyKrm.'</td>
        <td class="text-center">
        <span class="qty">0</span>
        <input class="seq" type="hidden" name="seq['.$i.']" value="'.$row->DSOSeq.'">
        <input class="pdseri" type="hidden" name="pdseri['.$i.']" value="'.$row->PdSeri.'">
        <input class="pdano" type="hidden" name="pdano['.$i.']" value="'.$row->PdANo.'">
        <input class="pl" type="hidden" name="pl['.$i.']" value="'.$row->PdHrgPL.'">
        <input class="nett" type="hidden" name="nett['.$i.']" value="'.$row->PdHrgBeliNet.'">
        <input class="hrgso" type="hidden" name="hrgso['.$i.']" value="'.$row->DSOHrgSatNet.'">
        <input class="hpp" type="hidden" name="hpp['.$i.']" value="'.$row->DSOHPP.'">
        <input class="dis1" type="hidden" name="dis1['.$i.']" value="'.$row->PdHrgBeliPs1.'">
        <input class="dis2" type="hidden" name="dis2['.$i.']" value="'.$row->PdHrgBeliPs2.'">
        <input class="dis3" type="hidden" name="dis3['.$i.']" value="'.$row->PdHrgBeliPs3.'">
        <input class="disrp" type="hidden" name="disrp['.$i.']" value="'.$row->DSORp.'">
        <input class="qtypo" type="hidden" name="qtypo['.$i.'] value="">
        <input class="qtykrm" type="hidden" name="qtykrm['.$i.']" value="'.$row->DSOQtyKrm.'">
        </td>
        <td class="text-right">0</td>
        </tr>';
            //NB : Sdh Kirim BLM
    }
}
}

function cari_promo_poso(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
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
            where p.PdLock!='Y' and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') GROUP BY p.PdANo LIMIT 20 ");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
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
                'hbeli'     => "0",
                'dcano'     => "",
                'DcInclHPP' => "",
                'DcKet'     => "",
                'DcTgl1'    => "",
                'DcTgl2'    => "",
                'DcHPP1'    => "",
                'DcHPP2'    => "",
                'DcHPP3'    => "",
            );
            echo json_encode($arr);
        }
    }
}

//Copy data SO 
function copy_data_so()
{
    $so = $this->input->post("so");
    $ps = $this->input->post("PSANo");
    $sup = $this->input->post("sup");
    if ($ps!='' && $so!='') {
        $this->db->where("PSANo",$ps);
        $this->db->delete("detporefso");
        $data_so = $this->db->select("a.*, b.*, d.PdHrgPL")
        ->from("trso a")
        ->join("detso b","a.SOANo=b.SOANo","LEFT")
        ->join("msprod c","b.PdANo=c.PdANo","LEFT")
        ->join("mspdhrg d","d.PdANo=c.PdANo","LEFT")
        ->where("a.SOANo",$so)
        ->where("c.SpANo",$sup)
        ->get()->result();
        $i = 0;
        foreach ($data_so as $row) {
            $i++;
            $data = array('PSANo'       => $ps,
               'DPSSeq'       => $i,
               'PdANo'        => $row->PdANo,
               'PdSeri'       => $row->PdSeri,
               'DPOPs1'       => 0,
               'DPOPs2'       => 0,
               'DPOPs3'       => 0,
               'DPORp'        => 0,
               'DPOHrgSatNet' => $row->PdHrgPL,
               'DPOQty'       => $row->DSOQty,
           );
            $this->db->insert("detporefso",$data);
        }
        $this->get_produk_po();
    }
}

function get_status_bl()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        if ($_POST) {
            $ps = $this->input->post("ps");
            $data = explode(";", $ps);
            for ($i=0; $i < count($data); $i++) { 
                if ($data[$i]!="") {
                    $sts = $this->Porefso_model->get_status_bl($data[$i]);
                    $arr[] = array(
                        'psano'     => $data[$i], 
                        'sts'       => $sts, 
                    );
                }
            }
            if (isset($arr) && count($arr)>0) {
                echo json_encode($arr);
            } else {
                echo "";
            }
        } else {
            echo "";
        }
    }
}

function cek_diskonhpp(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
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
            where (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') GROUP BY p.PdANo LIMIT 20 ")->row();

        $arr[] = array(
            'diskon'       => $data->DcInclHPP, 
        );

        if (isset($arr) && count($arr)>0) {
            echo json_encode($arr);
        }
    }
}
#end of ajax

public function aksi_upload_lampiran(){
    if($this->input->post('cek_btn_lamp_ps') == 'up'){
        if(isset($_FILES['file']['name'])){
          if(empty($this->input->post('ps_lampiran')) || $this->input->post('ps_lampiran') == ''){
            // $tgl = substr(tgl_convert($this->input->post('ps_tgl_lam',TRUE)),2,4);
            // $so = $this->input->post("so");
            // $get_po = $this->Porefso_model->get_new_soID();
            $get_po = $this->input->post('PSANo');
            $po = str_replace('/','_',$get_po);
            $po_db = $get_po;
            $c = 'ins';
            // echo "Upload gambar kiki \n";
          }else{
            $po = str_replace('/','_',$this->input->post('ps_lampiran'));
            $po_db = $this->input->post('ps_lampiran');
            $c = '';
            // echo "Upload gambar koko \n";
          }
          
          $filename = $_FILES['file']['name'];
          $location = "upload/lampiran_porefso/".$filename;
          $imageFileType = pathinfo($location,PATHINFO_EXTENSION);
          $imageFileType = strtolower($imageFileType);
          $valid_extensions = array("jpg","jpeg","png","pdf");
          if(in_array(strtolower($imageFileType), $valid_extensions)) {
            if($imageFileType == 'jpg' || $imageFileType == 'jpeg' || $imageFileType == 'png'){
              $ex2 = 'png';
            }else{
              $ex2 = 'pdf';
            }
            $loc2 = "upload/lampiran_porefso/".$po.'.'.$ex2;
            // $loc2 = "nama file lampiran";
            
            if(move_uploaded_file($_FILES['file']['tmp_name'], $loc2)){
              if($c == 'ins'){
                $this->send_value_lampiran($loc2, $po_db);
                $response = 'ok_baru';
                // echo "\n", $loc2, " baru tidak masuk \n";
              }else{
                $this->db->where('PSANo', $po_db)->update('trporefso', ['PSLampiranFoto'=>$loc2]);
                // echo "\n", $loc2, " edit tidak masuk\n";
                $response = 'ok_edit';
              }
              
              
            }else{
                $response = 'gagal';
            }
        }else{
          $response = 'ext_invalid';
        }
      }else{
        $po_db = $this->input->post('ps_lampiran');
        $this->db->where('PSANo', $po_db)->update('trporefso', ['PSLampiranFoto'=>'']);
        $response = 'tidak_upload';
        // echo "tidak terupload ifelse \n";
      }
    }elseif($this->input->post('cek_btn_lamp_ps') == 'ada'){
      $response = 'ada_lampiran';
    //   echo "ada lampiran ifelse \n";
    }else{
        $po_db = $this->input->post('ps_lampiran');
        $this->db->where('PSANo', $po_db)->update('trporefso', ['PSLampiranFoto'=>'']);
        $response = 'hps_lampiran';
        // echo "hps_lampiran  ifelse \n";
    }    

    echo $response;
    // echo "Masuk gak";
  }

  function send_value_lampiran($val, $po_db){
    $this->db->where('PSANo', $po_db)->update('trporefso', ['PSLampiranFoto'=>$val]);
        echo $val.'send_insert'.$po_db.'\n';
        // echo "Masuk gak2";
  }

}


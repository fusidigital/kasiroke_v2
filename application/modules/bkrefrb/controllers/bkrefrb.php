<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bkrefrb extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Bkrefrb_model','Log_model'));
        cek_session();
    }

    public function index($act = "", $id = "")
    {
     //   if(cek_akses('bk')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'bkrefrb/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('bkrefrb/detbkrefrb_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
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
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Bkrefrb_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Bkrefrb_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'bkrefrb/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $po,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('bkrefrb/detbkrefrb_list_ajax', $data, FALSE);
    }

    private function modal_cari_rb($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_rb';
        $config['keyword']     = '#keyword_rb';
        $config['link_func']   = 'getData_rb';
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


    function cari_rb($pg = 0)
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
        $delivery = $this->Bkrefrb_model->get_limit_data_rb($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_rb';
        $config['keyword']     = '#keyword_rb';
        $config['link_func']   = 'getData_rb';
        $config['base_url']    = base_url().'bkrefrb/cari_rb';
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
        $this->load->view('modal/ajax_rb', $data, FALSE);
        
    }

    public function read() 
    {
        $id = $this->input->post("BKANo");
        $row = $this->Bkrefrb_model->get_by_id($id);
        $data = array(
            'button'    => 'Read',
            'RBANo'     => isset($row->RBANo) ? $row->RBANo : "",
            'BKANo'     => isset($row->BKANo) ? $row->BKANo : "",
            'BKKet'     => isset($row->BKKet) ? $row->BKKet : "",
            'GdKd'      => isset($row->GdKd) ? $row->GdKd : "",
            'GdANo'     => isset($row->GdANo) ? $row->GdANo : "",
            'GdNm'      => isset($row->GdNm) ? $row->GdNm : "",
            'kb'        => isset($row->KBANo) ? $row->KBANo : "",
            'BKTgl'     => isset($row->BKTgl) ? tgl($row->BKTgl) : "",
            'spano'     => isset($row->SpANo) ? $row->SpANo : "",
            'spnm'      => isset($row->SpNm) ? $row->SpNm : "",
            'RBKet'     => isset($row->RBKet) ? $row->RBKet : "",
            'RBKonsy'   => isset($row->RBKonsy) ? $row->RBKonsy : "",
            'RBTgl'     => isset($row->RBTgl) ? tgl($row->RBTgl) : "",
        );
        $this->load->view('bkrefrb/detbkrefrb_read', $data);
    }

    public function create($rb = null) 
    {
        if ($rb!="" && !$this->input->is_ajax_request()) {
            $this->index("create",$rb);
        } else {

            $RBANo = str_replace("_", "/", $rb);
            $data2 = $this->modal_cari_rb('bkrefrb/cari_rb');
            $data = array(
                'button'    => 'Simpan',
                'RBANo'     => $RBANo,
                'BKANo'     => null,
                'BKKet'     => NULL,
                'GdKd'      => NULL,
                'GdANo'     => NULL,
                'GdNm'      => NULL,
                'kb'        => NULL,
                'BKTgl'     => date('d/m/Y'),
                'spano'     => NULL,
                'spnm'      => NULL,
                'RBKet'     => NULL,
                'RBKonsy'   => NULL,
                'RBTgl'     => NULL,
            );
            $this->load->view('bkrefrb/detbkrefrb_form', $data);
            $this->load->view('modal/modal_cari_rb', $data2);
        }
    }

    public function update() 
    {
        $id = $this->input->post("BKANo");
        $row = $this->Bkrefrb_model->get_by_id($id);
        if ($row) {
            $data = array(
                'button'    => 'Update',
                'RBANo'     => $row->RBANo,
                'BKANo'     => $row->BKANo,
                'BKKet'     => $row->BKKet,
                'GdKd'      => $row->GdKd,
                'GdANo'     => $row->GdANo,
                'GdNm'      => $row->GdNm,
                'kb'        => $row->KBANo,
                'BKTgl'     => tgl($row->BKTgl),
                'spano'     => $row->SpANo,
                'spnm'      => $row->SpNm,
                'RBKet'     => $row->RBKet,
                'RBKonsy'   => $row->RBKonsy,
                'RBTgl'     => tgl($row->RBTgl),
            );
            $this->load->view('bkrefrb/detbkrefrb_form', $data);
        } else {
            echo "notfound";
        }
    }

    public function create_action()
    {
        $this->db->trans_start();
        $user = $this->session->userdata("user_id");
        $RBANo = $this->input->post('RBANo');
        $BKANo = $this->input->post('BKANo');
        $ket = "i";
        if ($BKANo=="" || $BKANo==null) {
            $BKANo = $this->Bkrefrb_model->get_new_bkrefrb_id($RBANo);
            $ket = "i";
        } else {
            $ket = "u";
        }
        
        $tr = array(
            'BKANo' => $BKANo,
            'BKTgl' => tgl_convert($this->input->post("tgl")),
            'BKKet' => $this->input->post('bkket'),
            'GdANo' => $this->input->post('GdANo'),
            'BKLsUpd' => date("ymdHi"),
            'BKLsUsr' =>$this->session->userdata("user_id"),
        );
        $seq = $this->input->post('seq');
        $pdno = $this->input->post('pdano');
        $pdseri = $this->input->post('pdseri');
        $pdseri_lama = $this->input->post('pdseri_lama');
        $qtybk_lama = $this->input->post('qtybk_lama');
        $qtybk = $this->input->post('qtybk');
        $gdano = $this->input->post('GdANo');

        if ($BKANo!="" && $BKANo!="0") {
            $this->db->query("DELETE FROM detbkrefrb WHERE BKANo='$BKANo'");
        }

        //CEK VALID STOK
        $valid_stok = true;
        for ($n=0; $n < count($pdno); $n++) {
            $i=$n+1;
                // cek stok
            $cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate)+".$qtybk_lama[$i]." stok,b.PdJasa FROM trstok a 
                left join msprod b on a.PdANo=b.PdANo
                WHERE a.GdANo='".$gdano."' AND a.PdANo='".$pdno[$i]."' AND a.PdSeri='".$pdseri[$i]."'")->row();
            $stok = isset($cek_stok->stok)?$cek_stok->stok:0;
            $jasa = isset($cek_stok->PdJasa)?$cek_stok->PdJasa:"";

            $kondisi = array(
                'GdANo'     => $gdano, 
                'PdANo'     => $pdno[$i], 
                'PdSeri'    => $pdseri[$i], 
            );
            $q = $this->db->where($kondisi)->get("trstok");
            if ($q->num_rows()==0) {
                $kondisi['QtyAwal'] = 0;
                $kondisi['QtyUpdate'] = 0;
                $this->db->insert("trstok",$kondisi);
            }

            if ($stok < $qtybk[$i] && $jasa=="N") {
                $valid_stok = false;
                echo "Produk : ".$pdno[$i]." ";
                echo "\nSeri : ".$pdseri[$i];
                echo "\nQuantity produk tidak mencukupi";
                echo "\nAkan BK : ".$qtybk[$i];
                echo "\nQTY Gudang : ".$stok;
                $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)+".$qtybk_lama[$i]." stok FROM trstok 
                    WHERE PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'")->row();
                $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
                echo "\nStok Total : ".$stok_total;
                $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
                    WHERE GdANo='0000' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'")->row();
                $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
                echo "\nBooking : ".$stok_booking;
                echo "\nQTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking);
                break;
            } 
        }

        if ($valid_stok) {
            for ($n=0; $n < count($pdno); $n++) {
                $i=$n+1;
                //insert detbk
                if ($qtybk[$i]>0) {
                    $data = array(
                        'BKANo'     => $BKANo,
                        'DBKSeq'    => $seq[$i],
                        'PdANo'     => $pdno[$i], 
                        'PdSeri'    => $pdseri[$i], 
                        'DBKQty'    => $qtybk[$i],  
                    );

                    $this->db->insert("detbkrefrb",$data);
                    //update qtybk tabel detretb
                    $upqty = $qtybk[$i] - $qtybk_lama[$i];
                    $this->db->query("UPDATE detretb SET DRBQtyBK = DRBQtyBK + (".$upqty.") 
                        WHERE RBANo='".$RBANo."' AND PdANo='".$pdno[$i]."' and DRBSeq='".$seq[$i]."'");

                    //update jika ada perubahan seri
                    if ($pdseri[$i]!=$pdseri_lama[$i]) {
                        //update stok seri lama
                        $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate-(".($qtybk_lama[$i]).") 
                            WHERE GdANo='".$gdano."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri_lama[$i]."'");
                        //update stok seri baru
                        $kondisi = array(
                            'GdANo'     => $gdano, 
                            'PdANo'     => $pdno[$i], 
                            'PdSeri'    => $pdseri[$i], 
                        );
                        $q = $this->db->where($kondisi)->get("trstok");
                        if ($q->num_rows()==0) {
                            $kondisi['QtyAwal'] = 0;
                            $kondisi['QtyUpdate'] = $qtybk_lama[$i];
                            $this->db->insert("trstok",$kondisi); 
                        } else {
                            $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate+(".($qtybk_lama[$i]).") 
                                WHERE GdANo='".$gdano."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
                        }
                        //log hisstok
                        $dthisstok = array(
                            'noref' => $BKANo, 
                            'PdANo' => $pdno[$i], 
                            'PdSeri' => $pdseri_lama[$i], 
                            'GdANo' => $gdano, 
                            'in' => 0, 
                            'out' => (-1*($qtybk_lama[$i])),
                            'tanggal' => $tr['BKTgl'],
                            'lastupdate' =>date('ymdHi'),
                            'lastuser' => $user,
                            'ket' => $tr['BKKet'],
                        );
                        $jnstr = "GANTI SERI BK REF RB";
                        $this->Log_model->in_hisstok($jnstr,$dthisstok);
                        $dthisstok = array(
                            'noref' => $BKANo, 
                            'PdANo' => $pdno[$i], 
                            'PdSeri' => $pdseri[$i], 
                            'GdANo' => $gdano, 
                            'in' => 0, 
                            'out' => $qtybk_lama[$i],
                            'tanggal' => $tr['BKTgl'],
                            'lastupdate' =>date('ymdHi'),
                            'lastuser' => $user,
                            'ket' => $tr['BKKet'],
                        );
                        $jnstr = "GANTI SERI BK REF RB";
                        $this->Log_model->in_hisstok($jnstr,$dthisstok);
                    }

                    //update trstok
                    $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate - (".$upqty.") 
                        WHERE GdANo='".$gdano."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
                    //log hisstok
                    $dthisstok = array(
                        'noref' => $BKANo, 
                        'PdANo' => $pdno[$i], 
                        'PdSeri' => $pdseri[$i], 
                        'GdANo' => $gdano, 
                        'in' => 0, 
                        'out' => $upqty,
                        'tanggal' => $tr['BKTgl'],
                        'lastupdate' =>date('ymdHi'),
                        'lastuser' => $this->session->userdata("user_id"),
                        'ket' => $tr['BKKet'],
                    );
                    $jnstr = ($ket=="i"?"CREATE BK REF RB":"EDIT BK REF RB");
                    $this->Log_model->in_hisstok($jnstr,$dthisstok);
                }
            }

            if ($ket=="i") {
                $this->Bkrefrb_model->insert($tr);
                echo "simpan|".$BKANo;
                $this->Log_model->log("CREATE BK REF RB ".$BKANo." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
            } elseif ($ket=="u") {
                $this->Bkrefrb_model->update($BKANo, $tr);
                echo "edit|".$BKANo;
                $this->Log_model->log("EDIT BK REF RB ".$BKANo." GUDANG: ".$this->input->post('GdKd')." ".$this->input->post('gdnama'));
            }
        }


        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE)
        {
            echo "ERROR: ".$this->db->_error_message()."|".$BKANo;
        }
    }

    public function delete()
    {
        $id = $this->input->post("BKANo");
        $user = $this->session->userdata("user_id");
        $row = $this->Bkrefrb_model->get_by_id($id);
        if (count($row)>0) {
            $q = $this->db->select("b.*, a.GdANo, a.BKTgl, a.BKKet")
            ->from("trbkrefrb a")
            ->join("detbkrefrb b","a.BKANo=b.BKANo","INNER")
            ->where("a.BKANo",$id)
            ->get()->result();
            foreach ($q as $data_bk) {
                //update qtybk tabel detpo
                $ex = explode("-", $id);
                $rb = $ex[0];
                $qty = $data_bk->DBKQty;
                $this->db->query("UPDATE detretb SET DRBQtyBK = DRBQtyBK - (".$qty.")
                    WHERE RBANo='".$rb."' AND PdANo='".$data_bk->PdANo."' AND DRBSeq='".$data_bk->DBKSeq."'");
                //update trstok
                $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate + (".$qty.") 
                    WHERE GdANo='".$data_bk->GdANo."' AND PdANo='".$data_bk->PdANo."' 
                    AND PdSeri='".$data_bk->PdSeri."'");
                //log hisstok
                $dthisstok = array(
                    'noref' => $id, 
                    'PdANo' => $data_bk->PdANo, 
                    'PdSeri' => $data_bk->PdSeri, 
                    'GdANo' => $data_bk->GdANo, 
                    'in' => 0, 
                    'out' => (-1*$qty),
                    'tanggal' => $data_bk->BKTgl,
                    'lastupdate' =>date('ymdHi'),
                    'lastuser' => $user,
                    'ket' => $data_bk->BKKet,
                );
                $this->Log_model->in_hisstok("DELETE BK REF RB",$dthisstok);
            }

            $this->Bkrefrb_model->delete($id);
            $this->Log_model->log("HAPUS BK REF. RB ".$id." GUDANG: ".$row->GdKd." ".$row->GdNm);
            echo"ok";
        } else {
            echo"notfound";
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        if ($id!=NULL) {
            if ($ket=='cek') {
                $data = array(
                    'data' => $this->Bkrefrb_model->get_by_id(str_replace_first("_","/",$id)),
                    'pd'  => $this->Bkrefrb_model->get_produk(str_replace_first("_","/",$id)),
                    'ket'    => $ket
                );
                $this->load->view('bkrefrb/detbkrefrb_pdf', $data);
            } else {
                $this->Bkrefrb_model->update_print(str_replace_first("-","/",$id));
                $data = array(
                    'data' => $this->Bkrefrb_model->get_by_id(str_replace_first("_","/",$id)),
                    'pd'  => $this->Bkrefrb_model->get_produk(str_replace_first("_","/",$id)),
                    'ket'    => $ket
                );
                $html = $this->load->view('bkrefrb/detbkrefrb_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bkrefrb'));
        }
    }

    #ajax
    public function cari_refrb()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->Bkrefrb_model->cari_ref_rb($keyword);
            $arr['query'] = $keyword;
            foreach ($data->result() as $row) {
                $arr['suggestions'][] = array(
                    'value'     =>$row->RBANo.' - Supplier: '.$row->SpNm,
                    'id'        =>$row->RBANo,
                    'tglrb'     =>tgl($row->RBTgl),
                    'rbket'     =>$row->RBKet,
                    'spano'     =>$row->SpANo,
                    'spnm'      =>$row->SpNm,
                    'rbkonsi'   =>$row->RBKonsy,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'     =>"Nomor Retur Beli (RB) tidak ditemukan",
                    'id'        =>'',
                    'tglrb'     =>'',
                    'rbket'     =>'',
                    'spano'     =>'',
                    'spnm'      =>'',
                    'rbkonsi'   =>'',
                );
                echo json_encode($arr);
            }
        }
    }

    public function get_bkrefrb_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $rb = $this->input->post("rb");
            if ($rb!="") {
                $id = $this->Bkrefrb_model->get_new_bkrefrb_id($rb);
                echo $id;
            } else {
                echo "";
            }
        }
    }

    function get_bk_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $RBANo = $this->input->post("RBANo");
            if ($RBANo!="") {
                $id = $this->Bkrefrb_model->get_new_bkrefrb_id($RBANo);
                $data_rb = $this->Bkrefrb_model->get_datarb($RBANo);
                $arr['RBANo'] = $data_rb->RBANo;
                $arr['tglrb'] = $data_rb->RBTgl;
                $arr['spano'] = $data_rb->SpANo;
                $arr['spnm'] = $data_rb->SpNm;
                $arr['rbket'] = $data_rb->RBKet;
                $arr['bkket'] = $data_rb->RBKet;
                $arr['rbkonsi'] = $data_rb->SpKonsy;
                echo json_encode($arr);
            } else {
                echo "";
            }
        }
    }

    public function add_produk()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $RBANo = $this->input->post("RBANo");
            $seq=0;
            $data = $this->Bkrefrb_model->get_rb($RBANo);
            foreach ($data as $row) {
                $sdh_bk = $row->DRBQty-$row->DRBQtyBK;
                $seq++;
                echo '<tr>
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td class="text-center">'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td class="text-center" style="width:100px">
                <input type="text" name="pdseri['.$seq.']" class="form-control input-sm text-center" value="">
                </td>
                <td class="text-center">'.$row->DRBQty.'</td>
                <td class="text-center bg-success">'.$sdh_bk.'</td>
                <td class="text-center bg-success">'.$row->DRBQtyBK.'</td>
                <td class="text-center" style="width:100px">
                <input type="hidden" name="pdano['.$seq.']" value="'.$row->PdANo.'">
                <input type="hidden" name="seq['.$seq.']" value="'.$row->DRBSeq.'">
                <input type="hidden" name="pdseri_lama['.$seq.']" value="">
                <input type="hidden" name="qtybk_lama['.$seq.']" value="0">
                <input type="number" name="qtybk['.$seq.']" min="0" max="'.$sdh_bk.'" class="form-control input-sm" value="">
                </td>
                </tr>';
            }
        }
    }

    public function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id_bk = $this->input->post("BKANo");
            $id_rb = $this->input->post("RBANo");
            $seq=0;
            $data = $this->Bkrefrb_model->get_detbk($id_rb, $id_bk);
            foreach ($data as $row) {
                $seq++;
                echo '<tr '.($row->DBKQty!=NULL?'class="success"':'').'>';
                echo '
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td class="text-center">'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>';
                if ($akses!='read') {
                    echo '<td class="text-center" style="width:200px">
                    <input type="text" name="pdseri['.$seq.']" class="form-control input-sm text-center" value="'.$row->PdSeri.'">
                    </td>';
                } else {
                    echo '<td class="text-center">'.$row->PdSeri.'</td>';
                }
                echo '<td class="text-center">'.$row->DRBQty.'</td>
                <td class="text-center bg-danger blm_bk">'.$row->blm_bk.'</td>
                <td class="text-center bg-success">'.$row->sdh_bk.'</td>';
                if ($akses!='read') {
                    $dis = "";
                    $max = $row->DRBQty - ($row->sdh_bk - $row->DBKQty);
                    if ($max<=0) {
                        $dis = "readonly";
                    }
                    echo '<td class="text-center" style="width:100px">
                    <input type="hidden" name="pdano['.$seq.']" value="'.$row->PdANo.'">
                    <input type="hidden" name="seq['.$seq.']" value="'.$row->DRBSeq.'">
                    <input type="hidden" name="pdseri_lama['.$seq.']" value="'.$row->PdSeri.'">
                    <input type="hidden" name="qtybk_lama['.$seq.']" value="'.($row->DBKQty==NULL?0:$row->DBKQty).'">
                    <input type="number" name="qtybk['.$seq.']" '.$dis.' min="0" max="'.$max.'" class="form-control input-sm" value="'.$row->DBKQty.'">
                    </td>';
                } else {
                    echo '<td class="text-center success">'.($row->DBKQty==NULL?0:$row->DBKQty).'</td>';
                }
                echo '</tr>';
                //NB : Sdh Kirim BLM
            }
        }
    }
    #end of ajax

}


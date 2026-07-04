<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mutasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Mutasi_model');
        $this->load->model('Gudang_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');
        cek_session();
    }
    public function index($act = "", $id = "")
    {
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'mutasi/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
            'gudang'    => $this->Gudang_model->get_cari(""),
        );
        $this->load->view('template');
        $this->load->view('mutasi/trmutasi_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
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
            $totalRec = $this->Mutasi_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Mutasi_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'mutasi/search';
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
        $this->load->view('mutasi/trmutasi_list_ajax', $data, FALSE);
    }
    public function read() 
    {
        $id = $this->input->post('MuANo');
        $row = $this->Mutasi_model->get_by_id($id);
        $data = array(
            'button' => 'Read',
            'MuANo' => isset($row->MuANo) ? $row->MuANo : "",
            'MuTgl' => isset($row->MuTgl) ? tgl($row->MuTgl) : "",
            'MuKet' => isset($row->MuKet) ? $row->MuKet : "",
            'GdANo1' => isset($row->GdANo1) ? $row->GdANo1 : "",
            'GdKd1' => isset($row->GdKd1) ? $row->GdKd1 : "",
            'GdNm1' => isset($row->GdNm1) ? $row->GdNm1 : "",
            'GdANo2' => isset($row->GdANo2) ? $row->GdANo2 : "",
            'GdKd2' => isset($row->GdKd2) ? $row->GdKd2 : "",
            'GdNm2' => isset($row->GdNm2) ? $row->GdNm2 : "",
            'MuLsUsr' => isset($row->MuLsUsr) ? $row->MuLsUsr : "",
            'MuKonfTgl' => (isset($row->MuKonfTgl) || $row->MuKonfTgl=="") ? tgl($row->MuKonfTgl) : "BELUM KONFIRMASI",
            'user'     => $this->Log_model->lastuser("trmutasi","MuLsUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
            'tgl' =>    isset($row->MuLsUpd) ? $row->MuLsUpd : "",
            'MuKonfUsr' => 'Oleh User : '.$this->Log_model->lastuser("trmutasi","MuKonfUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
        );
        $this->load->view('mutasi/trmutasi_read', $data);
    }
    public function update() 
    {
        $id = $this->input->post('MuANo');
        $row = $this->Mutasi_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => site_url('mutasi/create_action'),
            'MuANo' => $row->MuANo,
            'MuTgl' => tgl($row->MuTgl),
            'MuKet' => $row->MuKet,
            'GdANo1' => $row->GdANo1,
            'GdKd1' => $row->GdKd1,
            'GdNm1' => $row->GdNm1,
            'GdANo2' => $row->GdANo2,
            'GdKd2' => $row->GdKd2,
            'GdNm2' => $row->GdNm2,
            'MuLsUsr' => $row->MuLsUsr,
            'MuKonfTgl' =>  $row->MuKonfTgl,
            'user'     => $this->Log_model->lastuser("trmutasi","MuLsUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
            'tgl' =>    isset($row->MuLsUpd) ? $row->MuLsUpd : "",
            'MuKonfTgl' => isset($row->MuKonfTgl) ? tgl($row->MuKonfTgl) : "BELUM KONFIRMASI",
            'MuKonfUsr' => 'Oleh User : '.$this->Log_model->lastuser("trmutasi","MuKonfUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
        );
        $this->load->view('mutasi/trmutasi_form', $data);
    }
    public function create() 
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('mutasi/create_action'),
            'MuANo' => null,
            'MuTgl' => date('d/m/Y'),
            'MuKet' => NULL,
            'GdANo1' => NULL,
            'GdKd1' => NULL,
            'GdNm1' => NULL,
            'GdANo2' => NULL,
            'GdKd2' => NULL,
            'GdNm2' => NULL,
            'MuLsUsr' => NULL,
            'LsUpd' => date("ymdhi"),
            'user'     => null,
            'tgl' =>    null,
            'MuKonfTgl' => null,
            'MuKonfUsr' => null,
        );
        $this->load->view('mutasi/trmutasi_form', $data);
    }
    public function create_action() 
    {
        $tgl = substr(tgl_convert($this->input->post('MuTgl')),2,4);
        $MuANo = $this->input->post('MuANo');
        $user = $this->session->userdata("user_id");
        $ket = "i";
        if ($MuANo=="" || $MuANo==null) {
            $MuANo = $this->Mutasi_model->nourut("MU",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }

        $PdANo = $this->input->post('PdANo');
        $PdSeri = $this->input->post('PdSeri');
        $DMuQty = $this->input->post('qty');
        $seq = $this->input->post('inseq');

        if ($MuANo!="" && $MuANo!="0" && strlen($MuANo)==15) {
            $this->db->query("DELETE FROM detmutasi WHERE MuANo='$MuANo'");
        }
        for ($i=1; $i <= count($PdANo); $i++) {
            $seri = isset($PdSeri[$i])?$PdSeri[$i]:"";
            $det = array(
                'MuANo'     => $MuANo,
                'DMuSeq'    => $seq[$i],
                'PdANo'     => $PdANo[$i],
                'PdSeri'    => $seri,
                'DMuQty'    => $DMuQty[$i],
            );
            $this->db->insert("detmutasi",$det);
        }
        $tr = array(
            'MuANo' => $MuANo,
            'MuTgl' => tgl_convert($this->input->post('MuTgl')),
            'MuKet' => $this->input->post('MuKet'),
            'GdANo1' => $this->input->post('GdANo1'),
            'GdANo2' => $this->input->post('GdANo2'),
            'MuLsUpd' => date("ymdHi"),
            'MuLsUsr' => $user,
        );
        if ($ket=="i") {
            $this->Mutasi_model->insert($tr);
            $this->Log_model->log("CREATE MUTASI ".$MuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
            echo "simpan|".$MuANo;
        } elseif ($ket=="u") {
            $this->Mutasi_model->update($MuANo, $tr);
            $this->Log_model->log("EDIT MUTASI ".$MuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
            echo "edit|".$MuANo;
        }
    }
    public function insert_detail(){
        $det = array(
            'kode'     => $MuANo,
            'produk'    => $seq[$i],
            'seri'     => $PdANo[$i],
            'qty'    => $seri,
        );
        $this->db->insert("detmutasi",$det);
    }
    public function delete() 
    {
        if ($_POST) {
            $id = $this->input->post("hapus");
            $row = $this->Mutasi_model->get_by_id($id);
            if (count($row)>0) {
                $this->Mutasi_model->delete($id);
                $this->Log_model->log("HAPUS MUTASI ".$id." DARI GUDANG ".$row->GdKd1." KE ".$row->GdKd2);
                echo "OK";
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }

    function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
    {
        if ($id!=NULL) {
            if ($ket=='pdf') {
                $this->Mutasi_model->update_print(str_replace("_","/",$id));
                $data = array(
                    'data' => $this->Mutasi_model->get_by_id(str_replace("_","/",$id)),
                    'pd'  => $this->Mutasi_model->get_produk(str_replace("_","/",$id)),
                    'ket'    => $ket
                );
                $html = $this->load->view('mutasi/trmutasi_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();

            } else {
                $data = array(
                    'data' => $this->Mutasi_model->get_by_id(str_replace("_","/",$id)),
                    'pd'  => $this->Mutasi_model->get_produk(str_replace("_","/",$id)),
                    'ket'    => $ket
                );
                $this->load->view('mutasi/trmutasi_pdf', $data);
            }
        } else {
            redirect(site_url('mutasi'));
        }
    }
    #ajax
    function cari(){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT p.*,m.MrNm,j.JnsNm,s.SpNm,h.PdHrgPL, h.PdHrgBeliNet
                FROM msprod p
                LEFT JOIN msmerk m ON m.MrANo=p.MrANo
                LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
                LEFT JOIN mssupp s ON s.SpANo=p.SpANo
                LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
                where p.PdLock='N' and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%' or m.MrNm like '%".$keyword."%' or p.PdSat like '%".$keyword."%') limit 20");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'     => $row->PdANo.'-'.$row->PdNm.' | Merk: '.$row->MrNm.' | Sat.: '.$row->PdSat,
                    'id'        => $row->PdANo,
                    'nama'      => $row->PdNm,
                    'satuan'    => $row->PdSat,
                    'merk'      => $row->MrNm,
                    'pl'        => $row->PdHrgPL,
                    'hbeli'     => $row->PdHrgBeliNet,
                );
            }
            if ($data->num_rows()>0) {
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
                );
                echo json_encode($arr);
            }
        }
    }

    function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->Mutasi_model->get_produk($this->input->post("MuANo"));
            $i = 0;
            foreach ($q as $row) {
                $i++;
                echo '<tr onclick="edit_pd($(this),'.$row->DMuSeq.')">
                <td class="text-center">'.$i.'</td>';
                if ($akses!="read") {
                    echo '
                    <td class="text-center">
                    <a href="javascript:void(0);" title="Hapus Produk"
                    onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>
                    </td>';
                }
                echo '
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td>'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td>'.$row->PdSeri.'</td>
                <td class="text-right">
                <span class="qty">'.$row->DMuQty.'</span>
                <span class="seq" style="display:none">'.$row->DMuSeq.'</span>
                <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">
                <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">
                <input type="hidden" class="inqty" name="qty['.$i.']" value="'.$row->DMuQty.'">
                <input type="hidden" class="inqtylama" name="qtylama['.$i.']" value="'.$row->DMuQty.'">
                <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DMuSeq.'">
                </td>
                </tr>';
            }
        }
    }
    public function konfirmasi()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $MuANo = $this->input->post("MuANo");
            $tgl = $this->input->post("tgl");
            $trmu = $this->Mutasi_model->get_by_id($MuANo);
            $user = $this->session->userdata("user_id");

            if (count($trmu)>0) {
                $ex = explode('/', $tgl);
                $tgl = $ex['2'].$ex['1'].$ex['0'];
                if ($trmu->MuKonfTgl=="" OR $trmu->MuKonfTgl==NULL) {
                    $data = $this->Mutasi_model->get_produk($MuANo);
                    $valid_stok = true;
                    foreach ($data as $row) {
                        $cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate) stok,b.PdJasa FROM trstok a
                            left join msprod b on a.PdANo=b.PdANo
                            WHERE b.PdJasa='N' and a.GdANo='".$trmu->GdANo1."' 
                            AND a.PdANo='".$row->PdANo."' AND a.PdSeri='".$row->PdSeri."'")->row();
                        $stok = isset($cek_stok->stok)?$cek_stok->stok:0;

                        if ($stok < $row->DMuQty && $row->PdJasa=="N") {
                            $valid_stok = false;
                            echo "Produk : ".$row->PdANo." ".$row->PdNm;
                            echo "<br> Seri : ".$row->PdSeri;
                            echo "<br> Quantity produk tidak mencukupi";
                            echo "<br> Akan Mutasi : ".$row->DMuQty;
                            echo "<br> QTY Gudang : ".$stok;
                            $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
                                WHERE PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
                            $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
                            echo "<br> Stok Total : ".$stok_total;
                            $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
                                WHERE GdANo='0000' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
                            $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
                            echo "<br> Booking : ".$stok_booking;
                            echo "<br> QTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking)."<hr>";
                        }
                    }

                    if($valid_stok) {
                        foreach ($data as $row) {
                            //kurangi trstok g1
                            $kondisi = array(
                                'GdANo'     => $trmu->GdANo1,
                                'PdANo'     => $row->PdANo, 
                                'PdSeri'    => $row->PdSeri, 
                            );
                            $q = $this->db->where($kondisi)->get("trstok");
                            if ($q->num_rows()==0) {
                                $kondisi['QtyAwal'] = (-1*$row->DMuQty);
                                $kondisi['QtyUpdate'] = 0;
                                $this->db->insert("trstok",$kondisi);
                            } else {
                                $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$row->DMuQty.") 
                                    WHERE GdANo='".$trmu->GdANo1."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
                            }
                            //log hisstok
                            $dthisstok = array(
                                'noref' => $trmu->MuANo, 
                                'PdANo' => $row->PdANo, 
                                'PdSeri' => $row->PdSeri, 
                                'GdANo' => $trmu->GdANo1, 
                                'in' => 0, 
                                'out' => ($row->DMuQty),
                                'tanggal' => $tgl,
                                'lastupdate' =>date('ymdHi'),
                                'lastuser' => $this->session->userdata("user_id"),
                                'ket' => $trmu->MuKet,
                            );
                            $this->Log_model->in_hisstok("KONFIRMASI MUTASI DARI",$dthisstok);
                            // menambah stok g2
                            $kondisi = array(
                                'GdANo'     => $trmu->GdANo2,
                                'PdANo'     => $row->PdANo, 
                                'PdSeri'    => $row->PdSeri, 
                            );
                            $q = $this->db->where($kondisi)->get("trstok");
                            if ($q->num_rows()==0) {
                                $kondisi['QtyAwal'] = $row->DMuQty;
                                $kondisi['QtyUpdate'] = 0;
                                $this->db->insert("trstok",$kondisi);
                            } else {
                                $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$row->DMuQty.") 
                                    WHERE GdANo='".$trmu->GdANo2."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
                            }
                            //log hisstok
                            $dthisstok = array(
                                'noref' => $trmu->MuANo, 
                                'PdANo' => $row->PdANo, 
                                'PdSeri' => $row->PdSeri, 
                                'GdANo' => $trmu->GdANo2, 
                                'in' => $row->DMuQty, 
                                'out' => 0,
                                'tanggal' => $tgl,
                                'lastupdate' =>date('ymdHi'),
                                'lastuser' => $this->session->userdata("user_id"),
                                'ket' => $trmu->MuKet,
                            );
                            $this->Log_model->in_hisstok("KONFIRMASI MUTASI KE",$dthisstok);
                        }
                        $this->db->query("UPDATE trmutasi SET MuKonfTgl='$tgl', MuKonfUsr='$user' WHERE MuANo='$MuANo'");
                        echo "OK"; //Sukses
                    }
                } else {
                    //BATAL KONFIRMASI
                    $data = $this->Mutasi_model->get_produk($MuANo);
                    $valid_stok = true;
                    foreach ($data as $row) {
                        $cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate) stok,b.PdJasa FROM trstok a
                            left join msprod b on a.PdANo=b.PdANo
                            WHERE b.PdJasa='N' and a.GdANo='".$row->GdANo2."' 
                            AND a.PdANo='".$row->PdANo."' AND a.PdSeri='".$row->PdSeri."'")->row();
                        $stok = isset($cek_stok->stok)?$cek_stok->stok:0;

                        if ($stok < $row->DMuQty && $row->PdJasa=="N") {
                            $valid_stok = false;
                            echo "Produk : ".$row->PdANo." ".$row->PdNm;
                            echo "\nSeri : ".$row->PdSeri;
                            echo "\nQuantity produk tidak mencukupi";
                            echo "\nAkan Mutasi : ".$row->DMuQty;
                            echo "\nQTY Gudang : ".$stok;
                            $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
                                WHERE PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
                            $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);
                            echo "\nStok Total : ".$stok_total;
                            $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 
                                WHERE GdANo='0000' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();
                            $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);
                            echo "\nBooking : ".$stok_booking;
                            echo "\nQTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking);
                            break;
                        }
                    }

                    if($valid_stok) {
                        foreach ($data as $row) {
                            //tambah trstok g1
                            $kondisi = array(
                                'GdANo'     => $trmu->GdANo1,
                                'PdANo'     => $row->PdANo, 
                                'PdSeri'    => $row->PdSeri, 
                            );
                            $q = $this->db->where($kondisi)->get("trstok");
                            if ($q->num_rows()==0) {
                                $kondisi['QtyAwal'] = ($row->DMuQty);
                                $kondisi['QtyUpdate'] = 0;
                                $this->db->insert("trstok",$kondisi);
                            } else {
                                $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$row->DMuQty.") 
                                    WHERE GdANo='".$trmu->GdANo1."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
                            }
                            //log hisstok
                            $dthisstok = array(
                                'noref' => $trmu->MuANo, 
                                'PdANo' => $row->PdANo, 
                                'PdSeri' => $row->PdSeri, 
                                'GdANo' => $trmu->GdANo1, 
                                'in' => 0, 
                                'out' => (-1*$row->DMuQty),
                                'tanggal' => $tgl,
                                'lastupdate' =>date('ymdHi'),
                                'lastuser' => $this->session->userdata("user_id"),
                                'ket' => $trmu->MuKet,
                            );
                            $this->Log_model->in_hisstok("BATAL KONFIRMASI MUTASI DARI",$dthisstok);
                            // kurangi stok g2
                            $kondisi = array(
                                'GdANo'     => $trmu->GdANo2,
                                'PdANo'     => $row->PdANo, 
                                'PdSeri'    => $row->PdSeri, 
                            );
                            $q = $this->db->where($kondisi)->get("trstok");
                            if ($q->num_rows()==0) {
                                $kondisi['QtyAwal'] = (-1*$row->DMuQty);
                                $kondisi['QtyUpdate'] = 0;
                                $this->db->insert("trstok",$kondisi);
                            } else {
                                $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$row->DMuQty.") 
                                    WHERE GdANo='".$trmu->GdANo2."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");
                            }
                            //log hisstok
                            $dthisstok = array(
                                'noref' => $trmu->MuANo, 
                                'PdANo' => $row->PdANo, 
                                'PdSeri' => $row->PdSeri, 
                                'GdANo' => $trmu->GdANo2, 
                                'in' => (-1*$row->DMuQty), 
                                'out' => 0,
                                'tanggal' => $tgl,
                                'lastupdate' =>date('ymdHi'),
                                'lastuser' => $this->session->userdata("user_id"),
                                'ket' => $trmu->MuKet,
                            );
                            $this->Log_model->in_hisstok("BATAL KONFIRMASI MUTASI KE",$dthisstok);
                        }
                        $this->db->query("UPDATE trmutasi SET MuKonfTgl='', MuKonfUsr='$user' WHERE MuANo='$MuANo'");
                        echo "BATAL"; //Sukses
                    }
                }
            } else {
                echo "NF"; //Tidak Ditemkan (Not Found)
            }
        }
    }

}


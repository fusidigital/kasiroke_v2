<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Mutasi extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model('Mutasi_model');
        $this->load->model('gudang/Gudang_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');
        cek_session();
    }
    public function index($act = "", $id = "") {
        if(cek_akses('mts')!='1'){ redirect('home','refresh'); };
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
    public function search($pg=0) {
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
    public function read() {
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
            'MuKonfTgl' => (isset($row->MuKonfTgl) || @$row->MuKonfTgl=="") ? tgl(@$row->MuKonfTgl) : "BELUM KONFIRMASI",
            'user'     => $this->Log_model->lastuser("trmutasi","MuLsUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
            'tgl' =>    isset($row->MuLsUpd) ? $row->MuLsUpd : "",
            'MuKonfUsr' => 'Oleh User : '.$this->Log_model->lastuser("trmutasi","MuKonfUsr","MuANo",(isset($row->MuANo) ? $row->MuANo : "")),
            'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
            'MuSopir' => isset($row->MuSopir) ? $row->MuSopir : "",
        );
        $this->load->view('mutasi/trmutasi_read', $data);
    }
    public function update() {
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
            'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
            'MuSopir' => isset($row->MuSopir) ? $row->MuSopir : "",
        );
        $this->load->view('mutasi/trmutasi_form', $data);
    }
    public function create() {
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
            'LsUpd' => date("ymdHi"),
            'user'     => null,
            'tgl' =>    null,
            'MuKonfTgl' => null,
            'MuKonfUsr' => null,
            'SaNm' => null,
            'MuSopir' => null,
        );
        $this->load->view('mutasi/trmutasi_form', $data);
    }
    public function create_action() {
        $this->db->trans_start();
        // echo"<pre>";var_dump($this->input->post());die;
        $action = $this->input->post('btn');
        $MuANo = $this->input->post('MuANo');
        $RMuANo = $this->input->post('RMuANo');
        $user = $this->session->userdata("user_id");
        $ip = $this->input->ip_address();
        $ket = "i";
        if ($MuANo=="" || $MuANo==null) {
            $MuANo = $this->Mutasi_model->nourut("MU");
            $ket = "i";
        } else {
            $ket = "u";
        }
        if ($MuANo!="" && $MuANo!="0" && strlen($MuANo)==15) {
            $this->db->query("DELETE FROM detmutasi WHERE MuANo='$MuANo'");
        }
        $tempo = $this->db->query("SELECT * from tempo WHERE user='$user' and ip='$ip' and status='$action'");
        $seq=1;
        foreach ($tempo->result() as $row) {
            $det = array(
                'MuANo'     => $MuANo,
                'DMuSeq'    => $seq++,
                'PdANo'     => $row->pdano,
                'PdSeri'    => $row->seri,
                'DMuQty'    => $row->qty,
            );
            $this->db->insert("detmutasi",$det);
        }
        $tr = array(
            'MuANo'     => $MuANo,
            'MuTgl'     => tgl_convert($this->input->post('MuTgl')),
            'MuKet'     => strtoupper($this->input->post('MuKet')),
            'GdANo1'    => $this->input->post('GdANo1'),
            'GdANo2'    => $this->input->post('GdANo2'),
            'MuLsUpd'   => date("ymdHi"),
            'MuLsUsr'   => $user,
            'SaNm'      => strtoupper($this->input->post('SaNm')),
            'MuSopir'   => strtoupper($this->input->post('MuSopir')),
        );
        if(!empty($RMuANo)) {
            $this->db->where('RefMu', $MuANo)->update('trreqmutasi', ['RefMu'=>'']);
            $this->db->where('RMuANo', $RMuANo)->update('trreqmutasi', ['RefMu'=>$MuANo]);
        }
        if ($ket=="i") {
            $this->Mutasi_model->insert($tr);
            $this->Log_model->log("CREATE MUTASI ".$MuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
            echo "simpan|".$MuANo;
        } elseif ($ket=="u") {
            $this->Mutasi_model->update($MuANo, $tr);
            $this->Log_model->log("EDIT MUTASI ".$MuANo." GUDANG: ".$this->input->post('GdANo1')." KE ".$this->input->post('GdANo2')." ");
            echo "edit|".$MuANo;
        }
        $this->db->query("DELETE FROM tempo WHERE user='$user' and ip='$ip' and status='$action'");
        $this->db->trans_complete();
    }
    public function insert_detail($fml=false) {
        $dat = !$fml ? $this->input->post() : $fml;
        $btn = $dat['btn'];
        $act = $dat['act'];
        $det = array(
            'pdano' => $dat['pdano'],
            'pdnm'  => $dat['pdnm'],
            'merk'  => $dat['merk'],
            'pdsat' => $dat['pdsat'],
            'seri'  => $dat['seri'],
            'qty'   => $dat['qty'],
            'ip'    => $this->input->ip_address(),
            'user'  => $this->session->userdata("user_id"),
            'tgl'   => date('Ymd'),
            'status' => $act,
        );
        if ($btn=="i") {
            $this->db->insert("tempo",$det);
            echo "simpan";
        }else{
            $this->db->where("PdANo", $dat['pdano']);
            $this->db->where("ip", $this->input->ip_address());
            $this->db->where("user", $this->session->userdata("user_id"));
            $this->db->where("seq", $this->input->post("seq"));
            $this->db->update("tempo", $det);
            echo "edit";
        }
    }
    public function insert_detail_fml() {
        $btn    = $this->input->post("btn");
        $act    = $this->input->post("act");
        $id     = $this->input->post("pdano");
        $qty_p  = $this->input->post("qty");
        $dtfml  = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*")
        ->join("msprod b","a.DetPdANo=b.PdANo")
        ->join("msmerk d","b.MrANo=d.MrANo","left")
        ->where("a.PdANo",$id)
        ->get("mspdformula a")->result();
        foreach ($dtfml as $k => $v) {
            $d = [
                'btn'   => $btn,
                'pdano' => $v->PdANo,
                'pdnm'  => $v->PdNm,
                'merk'  => $v->MrNm,
                'pdsat' => $v->PdSat,
                'seri'  => "",
                'qty'   => (int)$v->DetQty * $qty_p,
                'act'  => $act
            ];
            $this->insert_detail($d);
        }
        echo "simpan";
    }
    public function hapus_detail() 
    {
        if ($_POST) {
            $this->db->where("PdANo", $this->input->post('kode'));
            $this->db->where("ip", $this->input->ip_address());
            $this->db->where("user", $this->session->userdata("user_id"));
            $this->db->where("seq", $this->input->post("seq"));
            $this->db->delete("tempo");
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    function get_produk_tempo($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $where = array(
                'ip' => $this->input->ip_address(),
                'user' => $this->session->userdata("user_id"),
                'status' => $akses,
            );
            $q = $this->db->get_where("tempo", $where);
            $i = 0;
            foreach ($q->result() as $row) {
                $i++;
                echo '<tr onclick="edit_pd($(this),'.$row->seq.')">
                <td class="text-center">'.$i.'</td>';
                if ($akses!="read") {
                    echo '
                    <td class="text-center">
                    <a href="javascript:void(0);" title="Hapus Produk"
                    onclick="hapus_produk($(this),'.$row->seq.')" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>
                    </td>';
                }
                echo '
                <td class="text-center">'.$row->pdano.'</td>
                <td>'.$row->pdnm.'</td>
                <td>'.$row->merk.'</td>
                <td class="text-center">'.$row->pdsat.'</td>
                <td>'.$row->seri.'</td>
                <td class="text-right">'.$row->qty.'</td>
                </tr>';
            }
        }
    }
    function update_detail()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("DELETE FROM tempo WHERE 
                user='".$this->session->userdata("user_id")."' 
                and ip='".$this->input->ip_address()."'
                and status='Update'");
            $MuANo = $this->input->post("MuANo");
            $q = $this->db->join("msprod b","a.PdANo=b.PdANo")
            ->join("msmerk c","b.MrANo=c.MrANo")
            ->get_where("detmutasi a",array('a.MuANo' => $MuANo,));
            foreach ($q->result() as $row) {
                $det = array(
                    'pdano' => $row->PdANo,
                    'pdnm'  => $row->PdNm,
                    'merk'  => $row->MrNm,
                    'pdsat'  => $row->PdSat,
                    'seri'  => $row->PdSeri,
                    'qty'   => $row->DMuQty,
                    'ip'    => $this->input->ip_address(),
                    'user'  => $this->session->userdata("user_id"),
                    'tgl'   => date('Ymd'),
                    'status' => "Update",
                );
                $this->db->insert("tempo",$det);
            }
        }
    }
    function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->db->join("msprod b","a.PdANo=b.PdANo")
            ->join("msmerk c","b.MrANo=c.MrANo")
            ->get_where("detmutasi a",array('a.MuANo' => $this->input->post("MuANo"),));
            $i = 0;
            foreach ($q->result() as $row) {
                $i++;
                echo '<tr onclick="edit_pd($(this),'.$row->DMuSeq.')">
                <td class="text-center">'.$i.'</td>';
                if ($akses!="read") {
                    echo '
                    <td class="text-center">
                    <a style="color:#ffff" href="javascript:void(0);" title="Hapus Produk"
                    onclick="hapus_produk($(this),'.$row->DMuSeq.')" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>
                    </td>';
                }
                echo '
                <td class="text-center"><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdANo.'</a></td>
                <td><a href="'.base_url().'produk?q='.$row->PdANo.'" target="_blank">'.$row->PdNm.'</a></td>
                <td>'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td>'.$row->PdSeri.'</td>
                <td class="text-right">'.$row->DMuQty.'</td>
                </tr>';
            }
        }
    }
    public function delete() {
        $id = $this->input->post("MuANo");
        $row = $this->Mutasi_model->get_by_id($id);
        if (count((array) $row)>0) {
            $this->Mutasi_model->delete($id);
            $this->Log_model->log("HAPUS MUTASI ".$id." DARI GUDANG ".$row->GdKd1." KE ".$row->GdKd2);
            $this->db->where('RefMu', $id)->update('trreqmutasi', ['RefMu'=>'']);
            echo "OK";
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
                    'pdfml'     => $row->PdFormula,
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
                    'pdfml'     => "",
                );
                echo json_encode($arr);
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
            if ($trmu) {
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
                            $this->Log_model->log("KONFIRMASI MUTASI ".$trmu->MuANo."-".$row->PdANo."-".$trmu->GdANo2."-".$row->DMuQty);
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
                            $this->Log_model->log("BATAL KONFIRMASI MUTASI ".$trmu->MuANo."-".$row->PdANo."-".$trmu->GdANo2."-".$row->DMuQty);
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
    // function cari_pm() {
    //     if(!$this->input->is_ajax_request()) {
    //         exit('No direct script access allowed');
    //     } else {
    //         $keyword = $this->input->get("query",TRUE);
    //         $data = $this->db->query("SELECT t.*, ga.GdANo GdANoa, ga.GdKd GdKda, ga.GdNm GdNma, 
    //             gb.GdANo GdANob, gb.GdKd GdKdb, gb.GdNm GdNmb 
    //             FROM trreqmutasi t 
    //             left join msgud ga on t.GdANo1=ga.GdAno
    //             left join msgud gb on t.GdANo2=gb.GdAno
    //             where t.RMuANo like '%".$keyword."%' and t.RefMu=''
    //             order by t.RMuANo desc limit 20 ");
    //         $arr['query'] = $keyword;
    //         foreach($data->result() as $row){
    //             $arr['suggestions'][] = array(
    //                 'value' => $row->RMuANo,
    //                 'id'    => $row->RMuANo,
    //                 'RMuTgl'  => $row->RMuTgl,
    //                 'RMuKet'  => $row->RMuKet,
    //                 'GdANo1' => $row->GdANoa,
    //                 'GdKd1' => $row->GdKda,
    //                 'GdNma' => $row->GdNma,
    //                 'GdANo2' => $row->GdANob,
    //                 'GdKd2' => $row->GdKdb,
    //                 'GdNmb' => $row->GdNmb,
    //                 'SaNm' => $row->SaNm
    //             );
    //         }
    //         if($data->num_rows()>0) {
    //             echo json_encode($arr);
    //         } else {
    //             $arr['suggestions'][] = array(
    //                 'value'     => "No. Transaksi tidak ditemukan",
    //                 'id'        => "",
    //                 'RMuTgl'  => "",
    //                 'RMuKet'  => "",
    //                 'GdANo1' => "",
    //                 'GdNma'  => "",
    //                 'GdANo2' => "",
    //                 'GdNmb' => "",
    //                 'SaNm' => ""
    //             );
    //             echo json_encode($arr);
    //         }
    //     }
    // }
    function cari_pm() {
        if(!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT t.*, ga.GdANo GdANoa, ga.GdKd GdKda, ga.GdNm GdNma, 
                gb.GdANo GdANob, gb.GdKd GdKdb, gb.GdNm GdNmb 
                FROM trreqmutasi t 
                left join msgud ga on t.GdANo1=ga.GdAno
                left join msgud gb on t.GdANo2=gb.GdAno
                where t.RMApprvDua is not null AND t.RMuANo like '%".$keyword."%' and t.RefMu=''
                order by t.RMuANo desc limit 20 ");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value' => $row->RMuANo,
                    'id'    => $row->RMuANo,
                    'RMuTgl'  => $row->RMuTgl,
                    'RMuKet'  => $row->RMuKet,
                    'GdANo1' => $row->GdANoa,
                    'GdKd1' => $row->GdKda,
                    'GdNma' => $row->GdNma,
                    'GdANo2' => $row->GdANob,
                    'GdKd2' => $row->GdKdb,
                    'GdNmb' => $row->GdNmb,
                    'SaNm' => $row->SaNm
                );
            }
            if($data->num_rows()>0) {
                echo json_encode($arr);
            } else {
                $arr['suggestions'][] = array(
                    'value'     => "No. Transaksi tidak ditemukan",
                    'id'        => "",
                    'RMuTgl'  => "",
                    'RMuKet'  => "",
                    'GdANo1' => "",
                    'GdNma'  => "",
                    'GdANo2' => "",
                    'GdNmb' => "",
                    'SaNm' => ""
                );
                echo json_encode($arr);
            }
        }
    }
    function cek_pm_approve(){
        $id = $this->input->post('id');
        $query = $this->db->query("SELECT RMApprvDua FROM trreqmutasi WHERE RMuANo = '$id'")->row();
        // if($query->RMApprvTiga != "" || $query->RMApprvTiga != null){
        if($query->RMApprvDua != "" || $query->RMApprvDua != null){
            $msg = [
                'pesan' => 'sdh_approve'
            ];
        }else{
            $msg = [
                'pesan' => 'blm_approve'
            ];
        }
        echo json_encode($msg);
    }
    function pd_to_tmp($act) {
        // $btn = $this->input->post('btn');
        // $act = $btn=='i' ? 'Create' : 'Update';
        $w = [
            'ip'    => $this->input->ip_address(),
            'user'  => $this->session->userdata("user_id"),
            'status'=> $act
        ];
        $this->db->where($w)->delete('tempo');
        $p = $this->db->select('d.*, p.PdNm, p.PdSat, m.MrNm')->where('RMuANo', $this->input->post('id'))
        ->join('msprod p', 'p.PdANo=d.PdANo')->join('msmerk m', 'p.MrANo=m.MrANo')
        ->get('detreqmutasi d')->result();
        foreach($p as $k => $v) {
            $det = array(
                'pdano' => $v->PdANo,
                'pdnm'  => $v->PdNm,
                'merk'  => $v->MrNm,
                'pdsat' => $v->PdSat,
                'seri'  => $v->PdSeri,
                'qty'   => $v->DRMuQty,
                'ip'    => $this->input->ip_address(),
                'user'  => $this->session->userdata("user_id"),
                'tgl'   => date('Ymd'),
                'status'=> $act
            );
            $this->db->insert("tempo", $det);
        }
    }
}
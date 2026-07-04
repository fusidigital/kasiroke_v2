<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Apiv2 extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Log_model');
    }

    public function login()
    {
        $this->load->model('login_m');
        $username = $this->input->POST("u");
        $password = $this->input->POST("p") ;
        $en = $this->input->post("key");
        if ($en=="suksesmandiri96") {
            $cekidsales = $this->db->query("SELECT SaANo FROM msuserid WHERE UsrKd='$username'  and UsrPswd='$password'")->row();
            if (!isset($cekidsales->SaANo)) {
                $idsales="";
            } else{
                $idsales=$cekidsales->SaANo;
            }
            $data = $this->login_m->get_user_data($username,$password);
            if ($this->login_m->login_aksi($username, $password) > 0){
                echo json_encode(array('success' => '1','user' => @$data->UsrKd,'name' => @$data->UsrNm,'idsales' => @$data->UsrANo,'mobile' => @$data->UsrMobile));
            }else{
                echo json_encode(array('success' => '0','user' => $username));
            }
        } else {
            echo json_encode(array('success' => '0','msg' => "Invalid key"));
        }
    }

    public function getsq()
    {
        $en = $this->input->post("key");
        $key = $this->input->post("keyword");
        $order = $this->input->post("order");
        if ($en=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT 
                t.SOANo no_so, 
                SOCsNm nama_cust, 
                s.SaNm sales,
                s.SaANo no_sales, 
                t.SOValue total, 
                SOTgl tgl 
                FROM trsq t 
                left join mssales s on s.SaANo=t.SOSales
                WHERE t.SOANo LIKE '%$key%'
                order by t.SOANo $order LIMIT 100")->result_array();
            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success";
            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
    }



    public function getsq_SMBK()
    {
        $en = $this->input->post("key");
        $key = $this->input->post("keyword");
        $order = $this->input->post("order");
        if ($en=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT 
                t.SOANo no_so, 
                SOCsNm nama_cust, 
                s.SaNm sales,
                s.SaANo no_sales, 
                t.SOValue total, 
                SOTgl tgl 
                FROM trsq t 
                left join mssales s on s.SaANo=t.SOSales
                WHERE t.SOANo LIKE '%$key%' and SOSMBK='Y'
                order by t.SOANo $order LIMIT 100")->result_array();
            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success";
            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
    }
    
    public function getformula()
    {
        $en = $this->input->post("key");
        $pdano = $this->input->post("pdano");
        if ($en=="suksesmandiri96") {
            $data = $this->db->query("SELECT * from mspdformula a left join msprod b on a.DetPdANo=b.PdANo where a.PdANo='$pdano'")->result_array();
            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success";
            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
    }

    public function getallproduk()
    {
        $en = $this->input->post("key");
        $key = $this->input->post("keyword");
        $order = $this->input->post("order");
        if ($en=="suksesmandiri96") {
            $data = $this->db->query("SELECT 
                a.PdANo id,
                a.PdNm nama,
                a.PdFormula formula,
                b.MrNm merk,
                c.PdHrgJKNet hjk,
                c.PdHrgBeliNet hpp,
                d.SpNm supplier
                FROM msprod a
                left join msmerk b on a.MraNo=b.MraNo 
                left join mspdhrg c on a.PdANo=c.PdANo
                left join mssupp d on a.SpANo=d.SpANo
                where a.PdANo like '%$key%' 
                or a.PdNm like '%$key%'
                or b.MrNm like '%$key%'
                or d.SpNm like '%$key%'
                order by a.PdANo $order 
                LIMIT 100")->result_array();
            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success";
            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
    }
    public function getsales()
    {
        $en = $this->input->post("key");
        $key = $this->input->post("keyword");
        $ip = $this->input->post("ip");
        if ($en=="suksesmandiri96") {
            $key = $this->db->query("SELECT * FROM mssales a
                where (a.SaANo like '%$key' or a.SaNm like '%$key%') and a.SaLock='N' limit 1")->row();
            if ($ip!="") {
                $this->db->query("delete from tempo where ip='$ip' and user<>'".@$key->SaANo."'");
            }
            $result = array();
            $result[] = array(
                'SaANo' => @$key->SaANo, 
                'SaNm' => @$key->SaNm, 
                'SaAlmt' => @$key->SaAlmt,
            );
            echo json_encode(array('sales' => $result));
        }else{
            echo json_encode(array('sales' => false, 'msg' => "Invalid key"));
        }
    }

    public function getsalesAll()
    {
        $en = $this->input->post("key");
        $key = $this->input->post("keyword");
        $ip = $this->input->post("ip");
        if ($en=="suksesmandiri96") {
            $key = $this->db->query("SELECT * FROM mssales a
                where a.SaLock='N' limit 200")->result_array();
            if ($ip!="") {
                $this->db->query("delete from tempo where ip='$ip' and user<>'".@$key->SaANo."'");
            }

            $json['success'] = true;
            $json['msg'] = "Success";
            $json['data'] = $key;

            echo json_encode($json);
            
        }else{

            echo json_encode(array('success' => false, 'msg' => "Invalid key"));
        }
    }

     public function getsalesAllTest()
    {
        $en = $this->input->post("key");
        $key = $this->input->post("keyword");
        $ip = $this->input->post("ip");
        if ($en=="suksesmandiri96") {
            $key = $this->db->query("SELECT * FROM mssales a
                where a.SaLock='N' ")->result_array();
            if ($ip!="") {
                $this->db->query("delete from tempo where ip='$ip' and user<>'".@$key->SaANo."'");
            }

            $json['success'] = true;
            $json['msg'] = "Success";
            $json['data'] = $key;

            echo json_encode($json);
            
        }else{

            echo json_encode(array('success' => false, 'msg' => "Invalid key"));
        }
    }





    public function insert_tempo()
    {
        $en = $this->input->post("key");
        if ($en=="suksesmandiri96") {
            $PdANo = $this->input->post("pdano");
            $pdnm = $this->input->post("pdnm");
            $pdsat = $this->input->post("pdsat");
            $merk = $this->input->post("merk");
            $seri = $this->input->post("seri");
            $gudang = trim(substr($this->input->post("gudang"), 0,4));
            $indent = $this->input->post("indent");
            $harga = $this->input->post("harga");
            $hpp = $this->input->post("hpp");
            $hjkmin = $this->input->post("hjkmin");
            $qty = $this->input->post("qty");
            $dis = $this->input->post("dis");
            $ip = $this->input->post("ip");
            $user = $this->input->post("user");
            $tipedis = $this->input->post("tipedis");
            $pb = $this->input->post("pb");
            $konter = $this->input->post("konter");

            $app = "OK";
            if (convert_rupiah($harga) >= convert_rupiah($hjkmin)) {
                $app = "OK";
            } elseif (convert_rupiah($harga)<=convert_rupiah($hjkmin) 
                && convert_rupiah($harga)>=convert_rupiah($hpp)) {
                $app = "APROVAL HJK";
            } elseif (convert_rupiah($harga) <= convert_rupiah($hpp)) {
                $app = "APROVAL HPP";
            } 
            $cek_formula = $this->db->query("SELECT * FROM msprod a WHERE PdANo='$PdANo'")->row();
            if ($cek_formula->PdFormula=="Y") {
                $dtfml = $this->db->select("a.DetQty, d.MraNo, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
                ->from("mspdformula a")
                ->join("msprod b","a.DetPdANo=b.PdANo")
                ->join("mspdhrg c","b.PdANo=c.PdANo")
                ->join("msmerk d","b.MrANo=d.MrANo","left")
                ->where("a.PdANo",$PdANo)
                ->get()->result();

                $hrgfml = str_replace(',', '', $harga);
                $hrgfml_hjkmin = str_replace(',', '', $hjkmin);
                $hrgfml_hpp = str_replace(',', '', $hpp);
                $qty_paket = $qty;
                //hitung sum harga asli
                $hrgasli = 0;
                $hrgasli_hjkmin = 0;
                $hrgasli_hpp = 0;
                foreach ($dtfml as $row) {
                    $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
                    $hrgasli_hjkmin += ($row->DetQty * $row->PdHrgJKMinNet);
                    $hrgasli_hpp += ($row->DetQty * $row->PdHrgBeliNet);
                }
                $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
                $dis_hjkmin = ($hrgasli_hjkmin - $hrgfml_hjkmin) / $hrgasli_hjkmin * 100;
                $dis_hpp = ($hrgasli_hpp - $hrgfml_hpp) / $hrgasli_hpp * 100;

                $hrg_total = 0;
                $hrg_total_hjkmin = 0;
                $hrg_total_hpp = 0;
                $i = 0; $jml_dt = count($dtfml);
                $valid = true;
                foreach ($dtfml as $row) {
                    $i++;
                    if ($i == $jml_dt) {  
                        $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
                        $hrg_hjkmin = ($hrgfml_hjkmin - $hrg_total_hjkmin) / $row->DetQty;
                        $hrg_hpp = ($hrgfml_hpp - $hrg_total_hpp) / $row->DetQty;
                    } else {
                        $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
                        $hrg_hjkmin = round($row->PdHrgJKMinNet - ($dis_hjkmin/100*$row->PdHrgJKMinNet), 2);
                        $hrg_hpp = round($row->PdHrgBeliNet - ($dis_hpp/100*$row->PdHrgBeliNet), 2);
                    }

                    $data = array(
                        'pdano' => $row->PdANo, 
                        'status' => "mobile",
                        'pdnm' => $row->PdNm, 
                        'seri' => "", 
                        'merk' => $row->MraNo, 
                        'pdsat' => $row->PdSat, 
                        'qty' => ($qty_paket*$row->DetQty), 
                        'hjk' => ($hrg_sat), 
                        'hjkmin' => convert_rupiah($hrg_hjkmin), 
                        'hpp' => convert_rupiah($hrg_hpp), 
                        'dis1' => 0, 
                        'disrp' => 0, 
                        'total' => ($row->DetQty*$hrg_sat), 
                        'gudang' => $gudang,
                        'indent' => $indent,
                        'ip' => $ip, 
                        'tgl' => date("Ymd"), 
                        'user' => $user, 
                        'app' => $app,
                        'pb' => $pb,
                        'konter' => $konter,
                    );
                    $cek = $this->db->insert("tempo", $data);
                    if ($cek) {

                    } else {
                        $valid = false;
                    }
                    $hrg_total += ($row->DetQty*$hrg_sat);
                    $hrg_total_hjkmin += ($row->DetQty*$hrg_hjkmin);
                    $hrg_total_hpp += ($row->DetQty*$hrg_hpp);
                }
                if ($valid) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }

            } else {
                if ($tipedis=="RP") {
                    $total = (convert_rupiah($harga)-$dis)*$qty;
                    $dis1 = 0;
                    $disrp = $dis;
                } else {
                    $total = convert_rupiah($harga) - (convert_rupiah($harga)*$dis/100);
                    $total = $total * $qty;
                    $dis1 = $dis;
                    $disrp = 0;
                }
                $data = array(
                    'pdano' => $PdANo, 
                    'status' => "mobile",
                    'pdnm' => $pdnm, 
                    'seri' => $seri, 
                    'merk' => $merk, 
                    'pdsat' => $pdsat, 
                    'qty' => $qty, 
                    'hjk' => convert_rupiah($harga), 
                    'hjkmin' => convert_rupiah($hjkmin), 
                    'hpp' => convert_rupiah($hpp), 
                    'dis1' => $dis1, 
                    'disrp' => $disrp, 
                    'total' => $total, 
                    'gudang' => $gudang,
                    'indent' => $indent,
                    'ip' => $ip, 
                    'tgl' => date("Ymd"), 
                    'user' => $user, 
                    'app' => $app,
                    'pb' => $pb,
                    'konter' => $konter,
                );
                $cek = $this->db->insert("tempo", $data);
                if ($cek) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }
            }
        } else {
            echo json_encode(array('pesan' => false, 'msg' => "Invalid key"));
        }
    }



     public function insert_tempo_SMBK()
    {
        $en = $this->input->post("key");
        if ($en=="suksesmandiri96") {
            $PdANo = $this->input->post("pdano");
            $pdnm = $this->input->post("pdnm");
            $pdsat = $this->input->post("pdsat");
            $merk = $this->input->post("merk");
            $seri = $this->input->post("seri");
            $gudang = trim(substr($this->input->post("gudang"), 0,4));
            $indent = $this->input->post("indent");
            $harga = $this->input->post("harga");
            $hpp = $this->input->post("hpp");
            $hjkmin = $this->input->post("hjkmin");
            $qty = $this->input->post("qty");
            $dis = $this->input->post("dis");
            $ip = $this->input->post("ip");
            $user = $this->input->post("user");
            $tipedis = $this->input->post("tipedis");
            $pb = $this->input->post("pb");
            $hjk = $this->input->post("hjk");
            $konter = $this->input->post("konter");

             $app = "OK";
            if (convert_rupiah($harga) >= convert_rupiah($hjk)) {
                $app = "OK";
            } elseif (convert_rupiah($harga)<convert_rupiah($hjk)) {
                $app = "APROVAL HJK";
                    if (convert_rupiah($harga)<=convert_rupiah($hjkmin) 
                      && convert_rupiah($harga)>=convert_rupiah($hpp)) {
                        $app = "APROVAL HJK";
                    } elseif (convert_rupiah($harga) <= convert_rupiah($hpp)) {
                        $app = "APROVAL HPP";
                    } 
            } 
            $cek_formula = $this->db->query("SELECT * FROM msprod a WHERE PdANo='$PdANo'")->row();
            if ($cek_formula->PdFormula=="Y") {
                $dtfml = $this->db->select("a.DetQty, d.MraNo, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
                ->from("mspdformula a")
                ->join("msprod b","a.DetPdANo=b.PdANo")
                ->join("mspdhrg c","b.PdANo=c.PdANo")
                ->join("msmerk d","b.MrANo=d.MrANo","left")
                ->where("a.PdANo",$PdANo)
                ->get()->result();

                $hrgfml = str_replace(',', '', $harga);
                $hrgfml_hjkmin = str_replace(',', '', $hjkmin);
                $hrgfml_hpp = str_replace(',', '', $hpp);
                $qty_paket = $qty;
                //hitung sum harga asli
                $hrgasli = 0;
                $hrgasli_hjkmin = 0;
                $hrgasli_hpp = 0;
                foreach ($dtfml as $row) {
                    $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
                    $hrgasli_hjkmin += ($row->DetQty * $row->PdHrgJKMinNet);
                    $hrgasli_hpp += ($row->DetQty * $row->PdHrgBeliNet);
                }
                $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
                $dis_hjkmin = ($hrgasli_hjkmin - $hrgfml_hjkmin) / $hrgasli_hjkmin * 100;
                $dis_hpp = ($hrgasli_hpp - $hrgfml_hpp) / $hrgasli_hpp * 100;

                $hrg_total = 0;
                $hrg_total_hjkmin = 0;
                $hrg_total_hpp = 0;
                $i = 0; $jml_dt = count($dtfml);
                $valid = true;
                foreach ($dtfml as $row) {
                    $i++;
                    if ($i == $jml_dt) {  
                        $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
                        $hrg_hjkmin = ($hrgfml_hjkmin - $hrg_total_hjkmin) / $row->DetQty;
                        $hrg_hpp = ($hrgfml_hpp - $hrg_total_hpp) / $row->DetQty;
                    } else {
                        $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
                        $hrg_hjkmin = round($row->PdHrgJKMinNet - ($dis_hjkmin/100*$row->PdHrgJKMinNet), 2);
                        $hrg_hpp = round($row->PdHrgBeliNet - ($dis_hpp/100*$row->PdHrgBeliNet), 2);
                    }

                    $data = array(
                        'pdano' => $row->PdANo, 
                        'status' => "mobile",
                        'pdnm' => $row->PdNm, 
                        'seri' => "", 
                        'merk' => $row->MraNo, 
                        'pdsat' => $row->PdSat, 
                        'qty' => ($qty_paket*$row->DetQty), 
                        'hjk' => ($hrg_sat), 
                        'hjkmin' => convert_rupiah($hrg_hjkmin), 
                        'hpp' => convert_rupiah($hrg_hpp), 
                        'dis1' => 0, 
                        'disrp' => 0, 
                        'total' => ($row->DetQty*$hrg_sat), 
                        'gudang' => $gudang,
                        'indent' => $indent,
                        'ip' => $ip, 
                        'tgl' => date("Ymd"), 
                        'user' => $user, 
                        'app' => $app,
                        'pb' => $pb,
                        'konter' => $konter,
                    );
                    $cek = $this->db->insert("tempo", $data);
                    if ($cek) {

                    } else {
                        $valid = false;
                    }
                    $hrg_total += ($row->DetQty*$hrg_sat);
                    $hrg_total_hjkmin += ($row->DetQty*$hrg_hjkmin);
                    $hrg_total_hpp += ($row->DetQty*$hrg_hpp);
                }
                if ($valid) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }

            } else {
                if ($tipedis=="RP") {
                    $total = (convert_rupiah($harga)-$dis)*$qty;
                    $dis1 = 0;
                    $disrp = $dis;
                } else {
                    $total = convert_rupiah($harga) - (convert_rupiah($harga)*$dis/100);
                    $total = $total * $qty;
                    $dis1 = $dis;
                    $disrp = 0;
                }
                $data = array(
                    'pdano' => $PdANo, 
                    'status' => "mobile",
                    'pdnm' => $pdnm, 
                    'seri' => $seri, 
                    'merk' => $merk, 
                    'pdsat' => $pdsat, 
                    'qty' => $qty, 
                    'hjk' => convert_rupiah($harga), 
                    'hjkmin' => convert_rupiah($hjkmin), 
                    'hpp' => convert_rupiah($hpp), 
                    'dis1' => $dis1, 
                    'disrp' => $disrp, 
                    'total' => $total, 
                    'gudang' => $gudang,
                    'indent' => $indent,
                    'ip' => $ip, 
                    'tgl' => date("Ymd"), 
                    'user' => $user, 
                    'app' => $app,
                    'pb' => $pb,
                    'konter' => $konter,
                );
                $cek = $this->db->insert("tempo", $data);
                if ($cek) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }
            }
        } else {
            echo json_encode(array('pesan' => false, 'msg' => "Invalid key"));
        }
    }
    public function insert_tempo_edit_addnew_produk()
    {
        $en = $this->input->post("key");
        if ($en=="suksesmandiri96") {
            $PdANo = $this->input->post("pdano");
            $pdnm = $this->input->post("pdnm");
            $pdsat = $this->input->post("pdsat");
            $merk = $this->input->post("merk");
            $seri = $this->input->post("seri");
            $gudang = substr($this->input->post("gudang"), 0,4).trim();
            $indent = $this->input->post("indent");
            $harga = $this->input->post("harga");
            $hpp = $this->input->post("hpp");
            $hjkmin = $this->input->post("hjkmin");
            $qty = $this->input->post("qty");
            $dis = $this->input->post("dis");
            $ip = $this->input->post("ip");
            $user = $this->input->post("user");
            $tipedis = $this->input->post("tipedis");
            $pb = $this->input->post("pb");
            $konter = $this->input->post("konter");

            $app = "OK";
            if (convert_rupiah($harga) >= convert_rupiah($hjkmin)) {
                $app = "OK";
            } elseif (convert_rupiah($harga)<=convert_rupiah($hjkmin) 
                && convert_rupiah($harga)>=convert_rupiah($hpp)) {
                $app = "APROVAL HJK";
            } elseif (convert_rupiah($harga) <= convert_rupiah($hpp)) {
                $app = "APROVAL HPP";
            }

            $cek_formula = $this->db->query("SELECT * FROM msprod a WHERE PdANo='$PdANo'")->row();
            if ($cek_formula->PdFormula=="Y") {
                $dtfml = $this->db->select("a.DetQty, d.MraNo, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
                ->from("mspdformula a")
                ->join("msprod b","a.DetPdANo=b.PdANo")
                ->join("mspdhrg c","b.PdANo=c.PdANo")
                ->join("msmerk d","b.MrANo=d.MrANo","left")
                ->where("a.PdANo",$PdANo)
                ->get()->result();

                $hrgfml = str_replace(',', '', $harga);
                $hrgfml_hjkmin = str_replace(',', '', $hjkmin);
                $hrgfml_hpp = str_replace(',', '', $hpp);
                $qty_paket = $qty;
                //hitung sum harga asli
                $hrgasli = 0;
                $hrgasli_hjkmin = 0;
                $hrgasli_hpp = 0;
                foreach ($dtfml as $row) {
                    $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
                    $hrgasli_hjkmin += ($row->DetQty * $row->PdHrgJKMinNet);
                    $hrgasli_hpp += ($row->DetQty * $row->PdHrgBeliNet);
                }
                $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
                $dis_hjkmin = ($hrgasli_hjkmin - $hrgfml_hjkmin) / $hrgasli_hjkmin * 100;
                $dis_hpp = ($hrgasli_hpp - $hrgfml_hpp) / $hrgasli_hpp * 100;

                $hrg_total = 0;
                $hrg_total_hjkmin = 0;
                $hrg_total_hpp = 0;
                $i = 0; $jml_dt = count($dtfml);
                $valid = true;
                foreach ($dtfml as $row) {
                    $i++;
                    if ($i == $jml_dt) {  
                        $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
                        $hrg_hjkmin = ($hrgfml_hjkmin - $hrg_total_hjkmin) / $row->DetQty;
                        $hrg_hpp = ($hrgfml_hpp - $hrg_total_hpp) / $row->DetQty;
                    } else {
                        $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
                        $hrg_hjkmin = round($row->PdHrgJKMinNet - ($dis_hjkmin/100*$row->PdHrgJKMinNet), 2);
                        $hrg_hpp = round($row->PdHrgBeliNet - ($dis_hpp/100*$row->PdHrgBeliNet), 2);
                    }

                    $data = array(
                        'pdano' => $row->PdANo, 
                        'status' => "mobile edit",
                        'pdnm' => $row->PdNm, 
                        'seri' => "", 
                        'merk' => $row->MraNo, 
                        'pdsat' => $row->PdSat, 
                        'qty' => ($qty_paket*$row->DetQty), 
                        'hjk' => ($hrg_sat), 
                        'hjkmin' => convert_rupiah($hrg_hjkmin), 
                        'hpp' => convert_rupiah($hrg_hpp), 
                        'dis1' => 0, 
                        'disrp' => 0, 
                        'total' => ($row->DetQty*$hrg_sat), 
                        'gudang' => $gudang,
                        'indent' => $indent,
                        'ip' => $ip, 
                        'tgl' => date("Ymd"), 
                        'user' => $user, 
                        'app' => $app,
                        'pb' => $pb,
                        'konter' => $konter,
                    );
                    $cek = $this->db->insert("tempo", $data);
                    if ($cek) {

                    } else {
                        $valid = false;
                    }
                    $hrg_total += ($row->DetQty*$hrg_sat);
                    $hrg_total_hjkmin += ($row->DetQty*$hrg_hjkmin);
                    $hrg_total_hpp += ($row->DetQty*$hrg_hpp);
                }
                if ($valid) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }

            } else {
                if ($tipedis=="RP") {
                    $total = (convert_rupiah($harga)-$dis)*$qty;
                    $dis1 = 0;
                    $disrp = $dis;
                } else {
                    $total = convert_rupiah($harga) - (convert_rupiah($harga)*$dis/100);
                    $total = $total * $qty;
                    $dis1 = $dis;
                    $disrp = 0;
                }
                $data = array(
                    'pdano' => $PdANo, 
                    'status' => "mobile edit",
                    'pdnm' => $pdnm, 
                    'seri' => $seri, 
                    'merk' => $merk, 
                    'pdsat' => $pdsat, 
                    'qty' => $qty, 
                    'hjk' => convert_rupiah($harga), 
                    'hjkmin' => convert_rupiah($hjkmin), 
                    'hpp' => convert_rupiah($hpp), 
                    'dis1' => $dis1, 
                    'disrp' => $disrp, 
                    'total' => $total, 
                    'gudang' => $gudang,
                    'indent' => $indent,
                    'ip' => $ip, 
                    'tgl' => date("Ymd"), 
                    'user' => $user, 
                    'app' => $app,
                    'pb' => $pb,
                    'konter' => $konter,
                );
                $cek = $this->db->insert("tempo", $data);
                if ($cek) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }
            }
        } else {
            echo json_encode(array('pesan' => false, 'msg' => "Invalid key"));
        }
    }



      public function insert_tempo_edit_SMBK()
    {
        $en = $this->input->post("key");
        if ($en=="suksesmandiri96") {
            $PdANo = $this->input->post("pdano");
            $pdnm = $this->input->post("pdnm");
            $pdsat = $this->input->post("pdsat");
            $merk = $this->input->post("merk");
            $seri = $this->input->post("seri");
            $gudang = substr($this->input->post("gudang"), 0,4).trim();
            $indent = $this->input->post("indent");
            $harga = $this->input->post("harga");
            $hpp = $this->input->post("hpp");
            $hjkmin = $this->input->post("hjkmin");
            $qty = $this->input->post("qty");
            $dis = $this->input->post("dis");
            $ip = $this->input->post("ip");
            $user = $this->input->post("user");
            $tipedis = $this->input->post("tipedis");
            $pb = $this->input->post("pb");
            $konter = $this->input->post("konter");
            $hjk = $this->input->post("hjk");

            $app = "OK";
            if (convert_rupiah($harga) >= convert_rupiah($hjk)) {
                $app = "OK";
            } elseif (convert_rupiah($harga)<convert_rupiah($hjk)) {
                $app = "APROVAL HJK";
                    if (convert_rupiah($harga)<=convert_rupiah($hjkmin) 
                      && convert_rupiah($harga)>=convert_rupiah($hpp)) {
                        $app = "APROVAL HJK";
                    } elseif (convert_rupiah($harga) <= convert_rupiah($hpp)) {
                        $app = "APROVAL HPP";
                    } 
            } 

            $cek_formula = $this->db->query("SELECT * FROM msprod a WHERE PdANo='$PdANo'")->row();
            if ($cek_formula->PdFormula=="Y") {
                $dtfml = $this->db->select("a.DetQty, d.MraNo, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
                ->from("mspdformula a")
                ->join("msprod b","a.DetPdANo=b.PdANo")
                ->join("mspdhrg c","b.PdANo=c.PdANo")
                ->join("msmerk d","b.MrANo=d.MrANo","left")
                ->where("a.PdANo",$PdANo)
                ->get()->result();

                $hrgfml = str_replace(',', '', $harga);
                $hrgfml_hjkmin = str_replace(',', '', $hjkmin);
                $hrgfml_hpp = str_replace(',', '', $hpp);
                $qty_paket = $qty;
                //hitung sum harga asli
                $hrgasli = 0;
                $hrgasli_hjkmin = 0;
                $hrgasli_hpp = 0;
                foreach ($dtfml as $row) {
                    $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
                    $hrgasli_hjkmin += ($row->DetQty * $row->PdHrgJKMinNet);
                    $hrgasli_hpp += ($row->DetQty * $row->PdHrgBeliNet);
                }
                $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
                $dis_hjkmin = ($hrgasli_hjkmin - $hrgfml_hjkmin) / $hrgasli_hjkmin * 100;
                $dis_hpp = ($hrgasli_hpp - $hrgfml_hpp) / $hrgasli_hpp * 100;

                $hrg_total = 0;
                $hrg_total_hjkmin = 0;
                $hrg_total_hpp = 0;
                $i = 0; $jml_dt = count($dtfml);
                $valid = true;
                foreach ($dtfml as $row) {
                    $i++;
                    if ($i == $jml_dt) {  
                        $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
                        $hrg_hjkmin = ($hrgfml_hjkmin - $hrg_total_hjkmin) / $row->DetQty;
                        $hrg_hpp = ($hrgfml_hpp - $hrg_total_hpp) / $row->DetQty;
                    } else {
                        $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
                        $hrg_hjkmin = round($row->PdHrgJKMinNet - ($dis_hjkmin/100*$row->PdHrgJKMinNet), 2);
                        $hrg_hpp = round($row->PdHrgBeliNet - ($dis_hpp/100*$row->PdHrgBeliNet), 2);
                    }

                    $data = array(
                        'pdano' => $row->PdANo, 
                        'status' => "mobile edit",
                        'pdnm' => $row->PdNm, 
                        'seri' => "", 
                        'merk' => $row->MraNo, 
                        'pdsat' => $row->PdSat, 
                        'qty' => ($qty_paket*$row->DetQty), 
                        'hjk' => ($hrg_sat), 
                        'hjkmin' => convert_rupiah($hrg_hjkmin), 
                        'hpp' => convert_rupiah($hrg_hpp), 
                        'dis1' => 0, 
                        'disrp' => 0, 
                        'total' => ($row->DetQty*$hrg_sat), 
                        'gudang' => $gudang,
                        'indent' => $indent,
                        'ip' => $ip, 
                        'tgl' => date("Ymd"), 
                        'user' => $user, 
                        'app' => $app,
                        'pb' => $pb,
                        'konter' => $konter,
                    );
                    $cek = $this->db->insert("tempo", $data);
                    if ($cek) {

                    } else {
                        $valid = false;
                    }
                    $hrg_total += ($row->DetQty*$hrg_sat);
                    $hrg_total_hjkmin += ($row->DetQty*$hrg_hjkmin);
                    $hrg_total_hpp += ($row->DetQty*$hrg_hpp);
                }
                if ($valid) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }

            } else {
                if ($tipedis=="RP") {
                    $total = (convert_rupiah($harga)-$dis)*$qty;
                    $dis1 = 0;
                    $disrp = $dis;
                } else {
                    $total = convert_rupiah($harga) - (convert_rupiah($harga)*$dis/100);
                    $total = $total * $qty;
                    $dis1 = $dis;
                    $disrp = 0;
                }
                $data = array(
                    'pdano' => $PdANo, 
                    'status' => "mobile edit",
                    'pdnm' => $pdnm, 
                    'seri' => $seri, 
                    'merk' => $merk, 
                    'pdsat' => $pdsat, 
                    'qty' => $qty, 
                    'hjk' => convert_rupiah($harga), 
                    'hjkmin' => convert_rupiah($hjkmin), 
                    'hpp' => convert_rupiah($hpp), 
                    'dis1' => $dis1, 
                    'disrp' => $disrp, 
                    'total' => $total, 
                    'gudang' => $gudang,
                    'indent' => $indent,
                    'ip' => $ip, 
                    'tgl' => date("Ymd"), 
                    'user' => $user, 
                    'app' => $app,
                    'pb' => $pb,
                    'konter' => $konter,
                );
                $cek = $this->db->insert("tempo", $data);
                if ($cek) {
                    echo json_encode(array('pesan' => "OK"));
                } else {
                    echo json_encode(array('pesan' => "GAGAL"));
                }
            }
        } else {
            echo json_encode(array('pesan' => false, 'msg' => "Invalid key"));
        }
    }
    public function get_detailtempo($ip='')
    {
       $en = $this->input->post("key");
       $ip = $this->input->post("ip");
       $st = $this->input->post("st");
       if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT 
            a.* FROM tempo a where a.ip='$ip' and status='$st'");

        $result = array();
        foreach ($data->result() as $key) {
            $kirim = @$key->indent;
            if (@$key->indent=="I") {
                $kirim = "INDENT";
            }elseif(@$key->indent=="K"){
                $kirim = "KIRIM Gudang: ".$key->gudang;
            }elseif(@$key->indent=="D"){
                $kirim = "DO AMBIL"." Gudang:"." ".$key->gudang;
            }elseif(@$key->indent=="P"){
                $kirim = "PO by SO";
            }elseif(@$key->indent=="B"){
             $kirim = "BWL : ".$key->gudang." ".$key->pb;
         }

         $result[] = array(
             'pdano' => @$key->pdano, 
             'pdnm' => @$key->pdnm, 
             'qty' => @$key->qty, 
             'total' => @$key->total, 
             'dis' => @$key->dis1, 
             'disrp' => @$key->disrp, 
             'hjk' => rp(@$key->hjk),
             'merk' => @$key->merk,
             'pdsat' =>  @$key->pdsat,
             'seri' =>  @$key->seri,
             'seq'=> @$key->seq,
             'user'=>@$key->user,
             'app' => @$key->app,
             'status' => @$key->status,
             'kirim' => @$kirim,
         );
     }
     echo json_encode(array('tempo' => $result));
 }else{
    echo json_encode(array('tempo' => false, 'msg' => "Invalid key"));
}
}

public function cek_approval($ip='')
{
   $en = $this->input->post("key");
   $ip = $this->input->post("ip");
   if ($en=="suksesmandiri96") {
    $data = $this->db->query("SELECT a.* FROM tempo a 
        where a.ip='$ip'")->result();
    $app_hpp = false;
    $app_hjk = false;
    foreach ($data as $row) {
        if ($row->app == 'APROVAL HJK') {
            $app_hjk = true;
        }
        if ($row->app == 'APROVAL HPP') {
            $app_hpp = true;
        }
    }
    echo json_encode(array('app_hjk' => $app_hjk, 'app_hpp' => $app_hpp));
}else{
    echo json_encode(array('tempo' => false, 'msg' => "Invalid key"));
}
}

public function getdetailsq()
{
    $en = $this->input->post("key");
    $nosq = $this->input->post("nosq");
    if ($en=="suksesmandiri96") {
        $data[] = $this->db->query("SELECT 
            a.SOANo id,
            a.SOTgl tgl,
            a.SOValue total,
            a.SOAlmt alamat,
            a.SOSales id_sales,
            a.csano id_cust,
            b.SaNm nama_sales,
            a.SOCsNm nama_cust,
            c.CsMbNo id_member,
            c.CsMbNm nama_member,
            a.SOKet ket,
            true success,
            'Success' msg
            FROM trsq a
            LEFT JOIN mssales b ON b.SaANo=a.SOSales
            LEFT JOIN mscust c ON c.csano=a.csano
            where a.SOANo = '$nosq'")->row();
        echo json_encode($data);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}

public function getproduksq()
{
    $en = $this->input->post("key");
    $nosq = $this->input->post("nosq");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT 
            e.PdANo pdano,
            e.PdNm pdnm,
            CONCAT (b.MrNm,' / ',a.PdSeri) AS merk,
            e.PdSat pdsat,
            (a.DSOQty*a.DSOHrgSatNet) total,
            a.DSOHrgSatNet hjk,
            a.DSOQty qty,
            a.DSOPs1 dis,
            a.DSORp disrp,
            a.PdSeri seri,
            d.SpNm supplier,
            f.SOSales user,
            a.app app,
            'read' status,
            g.SaNm,
            CONCAT (a.DSOGdg,' ',a.pb) AS kirim
            FROM detsq a
            left join trsq f on a.SOANo=f.SOANo
            left join mssales g on g.SaANo=f.SOSales
            left join msprod e on e.PdANo=a.PdANo
            left join msmerk b on e.MraNo=b.MraNo 
            left join mspdhrg c on a.PdANo=c.PdANo
            left join mssupp d on e.SpANo=d.SpANo
            where a.SOANo = '$nosq'
            order by a.DSOSeq ASC")->result();
        echo json_encode(array('tempo' => $data));
    } else {
        echo json_encode(array('tempo' => false,'msg' => "Invalid key"));
    }
}


public function getcustomerid()
{
    $en = $this->input->post("key");
    $key = $this->input->post("keyword");
    if ($en=="suksesmandiri96") {
        if (!empty($key)) {
            $key = $this->db->query("SELECT * FROM mscust a
                where (a.CsANo like '%$key' or a.CsMbNo like '%$key' or a.CsNm like '%$key%') limit 1")->row();
            $result = array();
            $result[] = array(
                'CsANo' => @$key->CsANo, 
                'CsNm' => @$key->CsNm, 
                'CsMbNo' => @$key->CsMbNo,
                'CsMbNm' => @$key->CsMbNm,
                'CsAlmt' => @$key->CsAlmt,
                'CsCP' => @$key->CsCP,
                'CsKet' => @$key->CsKet,
            );
            echo json_encode(array('customer' => $result));
        } else if(empty($key)){
            $data = $this->db->query("SELECT * FROM mscust limit 1000")->result();
            $result = array();
            foreach ($data as $key) {
                $result[] = array(
                    'CsANo' => @$key->CsANo, 
                    'CsNm' => @$key->CsNm, 
                    'CsMbNo' => @$key->CsMbNo,
                    'CsMbNm' => @$key->CsMbNm,
                    'CsAlmt' => @$key->CsAlmt,
                    'CsCP' => @$key->CsCP,
                    'CsKet' => @$key->CsKet,
                );
            }
            echo json_encode(array('customer' => $result));
        }
    } else{
        echo json_encode(array('customer' => false, 'msg' => "Invalid key"));
    }
}

public function cekversion()
{
    $json['versi'] = "1.0";
    $json['date'] = "2019/07/06";
    $json['url'] = "http://qhomemart.com/download/apk";
    echo json_encode($json);
}

public function getpromotoday()
{
    $en = $this->input->post("key");
    $nosq = $this->input->post("nosq");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT * FROM 
            (SELECT 'PP' jns, a.DcKet, c.PdANo, c.PdNm, d.PdHrgJKNet, 
            d.PdHrgPL, a.DcPrs1, a.DcPrs2, a.DcPrs3, a.DcRp FROM trdisc a
            INNER JOIN detdiscprod b ON a.DcANo=b.DcANo
            INNER JOIN msprod c ON b.PdANo=c.PdANo
            INNER JOIN mspdhrg d ON d.PdANo=c.PdANo
            WHERE a.DcLock='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 AND a.DcTgl2 
            UNION ALL
            SELECT 'PM' jns, a.DcKet, c.PdANo, c.PdNm, d.PdHrgJKNet, 
            d.PdHrgPL, a.DcPrs1, a.DcPrs2, a.DcPrs3, a.DcRp FROM trdisc a
            INNER JOIN detdiscmerk b ON a.DcANo=b.DcANo
            INNER JOIN msprod c ON b.MrANo=c.MrANo
            INNER JOIN mspdhrg d ON d.PdANo=c.PdANo
            WHERE a.DcLock='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 AND a.DcTgl2) a
            ORDER BY a.DcPrs1 DESC, a.DcRp DESC, a.DcPrs2 DESC, a.DcPrs3 DESC
            LIMIT 100");

        $result = array();
        foreach ($data->result() as $key) { 
            $result[] = array(
                'barcode' => @$key->PdANo, 
                'nama' => @$key->PdNm,
                'hrg' => @$key->PdHrgPL, 
                'hrgcoret' => hrg_diskon($key->PdHrgPL,$key->DcPrs1,$key->DcPrs2,$key->DcPrs3,$key->DcRp), 
                'ket' => @$key->DcKet, 
            );
        }
        $json['data'] = $result;
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}

public function getcust()
{
    $en = $this->input->post("key");
    $key = $this->input->post("keyword");
    $order = $this->input->post("order");
    if ($en=="suksesmandiri96"  || true) {
        $data = $this->db->query("SELECT 
            a.csano id_cust,
            a.csnm nama,
            a.csalmt alamat,
            a.cstelp telp,
            a.csmbno no_member,
            a.cskota kota
            FROM mscust a
            where
            a.cslock='N' 
            AND (a.csano like '%$key%' 
            or a.csnm like '%$key%'
            or a.csTelp like '%$key%')
            order by a.csnm $order
            LIMIT 100")->result_array();
        $json['data'] = $data;
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}
function get_new_soID()
{
    $p = "";
    $soID = "";
    $pre = "SQ"."".$p;
    $user = $this->session->userdata('user_id');
    $q = $this->db->where("SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
    ->get('trsq',9);
    if ($q->num_rows()==0) {
      $soID = $pre.date('ymd').'001';   
  } else {
      $q = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED)) AS newid",FALSE)
      ->from('trsq a')
      ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
      ->get()->row();

      if ($q->newid>=999) {
        $nextd = date('d')+33;
        $ceknextid = $this->db->where("SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m$nextd'),'%')",'',FALSE)->get('trsq',9);
        if ($ceknextid->num_rows()==0) {
          $id = '001';   
      } else {
          $qnext = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED)+1) AS newid",FALSE)
          ->from('trsq a')
          ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m$nextd'),'%')",'',FALSE)
          ->get()->row();
          $id = $qnext->newid;
      }
      $soID = $pre.date('ym').$nextd.str_pad($id, 3, '0', STR_PAD_LEFT);
  }else{
    $q = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED)+1) AS newid",FALSE)
    ->from('trsq a')
    ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
    ->get()->row();
    $soID = $pre.date('ymd').str_pad($q->newid, 3, '0', STR_PAD_LEFT);
}
}
return $soID;
}
public function simpan_sq()
{
    $user = $this->input->post("user");
    $ip = $this->input->post("ip");
    $nosq = $this->input->post("nosq");
    if ($nosq==null || $nosq=="") {
        $SOANo = $this->get_new_soID();
    } else {
        $SOANo = $nosq;
    }
    if ($SOANo!="") {
        $this->db->query("delete from trsq where SOANo='$SOANo'");
        $this->db->query("delete from detsq where SOANo='$SOANo'");
    }
    $sum = $this->db->query("SELECT sum(qty*hjk) total from tempo WHERE ip='$ip' and status='mobile'")->row();
    $tr = array(
        'SOANo' => $SOANo,
        'SOTgl' => date('Ymd'),
        'SOJam' => date('H:i'),
        'SOSales' => $this->input->post('SaANo'),
        'CsANo' => $this->input->post('csno'),
        'SOCsNm' => strtoupper($this->input->post('csnm')),
        'SOAlmt' => strtoupper($this->input->post('alamat')),
        'SOKet' => strtoupper($this->input->post('SOKet')),
        'SOTipe' => 'K',
        'SOPOS' => 'N',
        'SOValue' => @$sum->total,
        'SOUsr' => $this->input->post('user'),
        'SOLsUpd' => date("YmdHis"),
        'SOFP' => $this->input->post('fp'),
        'nohp' => $this->input->post('nohp'),
        'SOSMBK' => 'N',
    );
    $cek = $this->db->insert("trsq", $tr);
    
    $tempo = $this->db->query("SELECT * from tempo WHERE ip='$ip' and status='mobile'");
    $seq=1;
    foreach ($tempo->result() as $row) {
        $det = array(
            'SOANo' => $SOANo,
            'DSOSeq' => $seq++,
            'PdANo' => $row->pdano,
            'PdSeri' => $row->seri,
            'DSOPs1' => convert_rupiah($row->dis1),
            'DSORp' => convert_rupiah($row->dis1),
            'DSOHrgSatNet' => convert_rupiah($row->hjk),
            'DSOHjkMin' => convert_rupiah($row->hjkmin),
            'DSOQty' => convert_rupiah($row->qty),
            'DSOHPP' => convert_rupiah($row->hpp),
            'DSOSales' => $row->user,
            'DSOGdg' => $row->gudang,
            'DSOKirim' => $row->indent,
            'app' => $row->app,
            'pb' => $row->pb,
            'createAt' => date('Y-m-d H:i:s'),
        );
        $this->db->insert("detsq",$det);
    }
    $this->db->query("DELETE FROM tempo WHERE ip='$ip' and status='mobile'");
    echo json_encode(array('pesan' => "OK", 'soano' => $SOANo));
}

public function delete_detailsq()
{
    $en = $this->input->post("key");
    $ip = $this->input->post("ip");
    $kode = $this->input->post("kode");
    if ($en=="suksesmandiri96" && $kode!="" && $ip!="") {
        $data = $this->db->query("DELETE from tempo where ip='$ip' and pdano='$kode'");
        echo json_encode(array('success' => "1", 'msg' => "OK"));
    } else {
        echo json_encode(array('success' => "0",'msg' => "Invalid key"));
    }
}

public function getlistgudang()
{
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    $seri = $this->input->post("seri");
    if ($en=="suksesmandiri96" || true) {
        if ($seri!="") {
           $kondisi = "AND b.PdSeri='".$seri."'";
       }else{
        $kondisi = "";
    }
    $data = $this->db->query("SELECT * from (
        SELECT a.GdKd kd,a.GdNm nama,IFNULL(SUM(QtyAwal+QtyUpdate),0) stok
        FROM msgud a
        LEFT JOIN trstok b on a.GdANo=b.GdANo AND b.PdANo='".$kode."' $kondisi
        WHERE a.GdLock='N'
        GROUP BY a.GdANo) a
        ORDER BY a.stok DESC")->result_array();
    $json['data'] = $data;
    $json['success'] = true;
    $json['msg'] = "Success";
    echo json_encode($json);
} else {
    echo json_encode(array('success' => false,'msg' => "Invalid key"));
}
}


public function getlistgudang_SMBK()
{
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    $seri = $this->input->post("seri");
    if ($en=="suksesmandiri96" || true) {
        if ($seri!="") {
           $kondisi = "AND b.PdSeri='".$seri."'";
       }else{
        $kondisi = "";
    }
    $data = $this->db->query("SELECT * from (
        SELECT a.GdKd kd,a.GdNm nama,IFNULL(SUM(QtyAwal+QtyUpdate),0) stok
        FROM msgud a
        LEFT JOIN trstok b on a.GdANo=b.GdANo AND b.PdANo='".$kode."' $kondisi
        WHERE a.GdLock='N' and a.GdKd='G131'
        GROUP BY a.GdANo) a
        ORDER BY a.stok DESC")->result_array();
    $json['data'] = $data;
    $json['success'] = true;
    $json['msg'] = "Success";
    echo json_encode($json);
} else {
    echo json_encode(array('success' => false,'msg' => "Invalid key"));
}
}

public function getlistseri()
{
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT * from (
            SELECT b.pdseri seri,IFNULL(SUM(QtyAwal+QtyUpdate),0) stok
            from trstok b
            where b.PdANo='".$kode."' and b.GdANo<>'0000'
            GROUP BY b.pdseri) a
            ORDER BY a.stok DESC")->result_array();
        $json['data'] = $data;
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    }else{
        echo json_encode(array('success' => false, 'msg' => "Invalid key"));
    }
}
public function getstok_gudang()
{
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    $seri = $this->input->post("seri");
    $gdg = $this->input->post("gdg");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT IFNULL(SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok 
            WHERE GdANo='0000' AND PdANo='".$kode."'),0),0) AS stok
            FROM trstok a
            LEFT JOIN msgud b on a.GdANo=b.GdANo
            WHERE a.PdANo='".$kode."' AND a.GdANo<>'0000'
            and b.GdKd='".$gdg."'
            and a.PdSeri='".$seri."'")->result_array();

        echo json_encode(array('produk' => $data));
    }else{
        echo json_encode(array('produk' => false, 'msg' => "Invalid key"));
    }
}
function getstok_total(){
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    if ($en=="suksesmandiri96") {
        $gd = $this->db->query("select * from msgud")->result();

        $query = "SELECT total-booking total_real, a.* FROM (
        SELECT a.PdANo, a.PdSeri,
        (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE PdANo=a.PdANo AND PdSeri=a.PdSeri AND GdANo<>'0000') total,
        (SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='0000' AND PdANo=a.PdANo  AND PdSeri=a.PdSeri) booking,";
        foreach ($gd as $row) {
            $query .= "(SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) FROM trstok WHERE GdANo='$row->GdANo' AND PdANo=a.PdANo  AND PdSeri=a.PdSeri) $row->GdKd, ";
        }
        $query .= " 0 as tmp  FROM trstok a
        WHERE a.PdANo='$kode'
        GROUP BY a.PdSeri) a
        ORDER by total_real DESC";
        $query = $this->db->query($query);
        $data = $query->result_array();
        echo json_encode(array('stok' => $data));
    }else{
        echo json_encode(array('stok' => false, 'msg' => "Invalid key"));
    }
}

public function copysqketempo()
{
    $en = $this->input->post("key");
    $ip = $this->input->post("ip");
    $noso = $this->input->post("noso");
    $user = $this->input->post("user");
    if ($en=="suksesmandiri96") {
        $this->db->query("DELETE from tempo where ip='$ip'");
        $this->db->query("
            INSERT INTO tempo (
            tgl,
            pdano,
            pdnm,
            merk,
            pdsat,
            qty,
            hjk,
            hjkmin,
            hpp,
            total,
            dis1,
            dis2,
            dis3,
            disrp,
            seri,
            gudang,
            indent,
            user,
            ip,
            status,
            app,
            pb)
            SELECT a.SOTgl, b.PdANo, c.PdNm, d.MrNm, c.PdSat, b.DSOQty, b.DSOHrgSatNet, 
            b.DSOHjkMin, b.DSOHPP, b.DSOQty*b.DSOHrgSatNet total,
            b.DSOPs1, b.DSOPs2, b.DSOPs3, b.DSORp, b.PdSeri, b.DSOGdg, b.DSOKirim, '$user', '$ip', 'mobile edit',app,b.pb FROM trsq a
            LEFT JOIN detsq b ON a.SOANo=b.SOANo
            LEFT JOIN msprod c ON c.PdANo=b.PdANo
            LEFT JOIN msmerk d ON d.mrano=c.mrano
            WHERE a.SOANo='$noso'");
        echo "OK";
    }else{
        echo "INVALID KEY";
    }
}

public function getstokproduk()
{
    $en = $this->input->post("key");
    $pdano = $this->input->post("pdano");
    if ($en=="suksesmandiri96") {
        $stoktotal = $this->db->query("SELECT a.PdANo, a.GdANo, IF(a.GdANo='0000','BOOKING',b.GdKd) GdKd, SUM(a.QtyAwal+a.QtyUpdate) total FROM trstok a 
            LEFT JOIN msgud b ON a.GdANo=b.GdANo
            WHERE PdANo='$pdano'
            GROUP BY a.GdANo")->result();
        $data = array();
        foreach ($stoktotal as $row) {
            $stokseri = $this->db->query("SELECT a.PdANo, a.PdSeri, SUM(IFNULL(c.QtyAwal,0)+IFNULL(c.QtyUpdate,0)) total 
                FROM (SELECT a.pdano, a.PdSeri, SUM(a.QtyAwal+QtyUpdate) stok FROM trstok a WHERE a.PdANo='$pdano' GROUP BY a.PdSeri HAVING stok!=0) a
                LEFT JOIN trstok c ON a.PdSeri=c.PdSeri AND a.pdano=c.PdANo 
                AND c.GdANo='".$row->GdANo."'
                GROUP BY a.PdSeri, c.GdANo")->result_array();
            $data[] = array(
                'PdANo' => $row->PdANo,
                'GdANo' => $row->GdANo,
                'GdKd' => $row->GdKd,
                'total' => $row->total,
                'stokseri' => $stokseri,
            );
        }
        $json = $this->db->query("SELECT a.pdano, a.pdnm, a.spano, c.spnm, a.mrano, b.mrnm, d.PdHrgPL, d.PdHrgJKNet, d.PdHrgJKMinNet
            FROM msprod a
            LEFT JOIN msmerk b on a.MraNo=b.MraNo
            LEFT JOIN mssupp c on c.SpANo=a.SpANo
            LEFT JOIN mspdhrg d ON d.PdANo=a.PdANo
            WHERE a.PdANo='$pdano'")->row_array();
        $json['stoktotal'] = $data;
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}

public function update_customer_sq()
{
    $en = $this->input->post("key");
    $nosq = $this->input->post("nosq");
    $csano = $this->input->post("csano");
    $namacust = $this->input->post("namacust");
    $alamat = $this->input->post("alamat");
    $ket = $this->input->post("ket");
    if ($en=="suksesmandiri96" || true) {
        $data = array(
            'SOANo' => $nosq,
            'CsANo' => $csano,
            'SOCsNm' => $namacust,
            'SOAlmt' => $alamat,
            'SOKet' => $ket,
        );
        $this->db->update("trsq",$data,array('SOANo' => $nosq));
        echo json_encode(array('success' => true,'msg' => "Berhasil Update Customer"));
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}
function otorisasi_hpp(){
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    if ($en=="suksesmandiri96") {
        $query = $this->db->query("SELECT c.UsrNm as users,a.UsrANo,a.kode,b.UsrGrpAkses from traprove a
            LEFT JOIN msuserid c on a.UsrANo=c.UsrANo
            LEFT JOIN msuserakses b on b.UsrGrpANo=c.UsrGrpANo
            where a.tanggal='".date('Ymd')."'
            AND a.kode='".$kode."'
            and b.UsrGrpAkses='apso2'");

        if ($query->num_rows()==1){
            $arr = array(
                'pesan' => 'Akses Berhasil, Tekan OK data otomatis Akan Tersimpan',
                'akses' => $query->row()->UsrGrpAkses,
                'cek' => '1',
                'users' => $query->row()->users,
            );
            echo  json_encode($arr);
        }else{
            $arr = array(
                'pesan' => 'Login gagal',
                'akses' => '',
                'cek' => '0',
            );
            echo json_encode($arr);
        }
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }

}

public function getpromoproduk()
{
    $en = $this->input->post("key");
    $pdano = $this->input->post("pdano");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT * FROM (
            SELECT a.PdANo, d.* FROM detdiscprod a INNER JOIN trdisc d ON a.DcANo=d.DcANo 
            WHERE d.DcLock='N' 
            AND a.PdANo='$pdano'
            AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN d.DcTgl1 AND d.DcTgl2
            UNION ALL
            SELECT c.PdANo, d.* FROM detdiscmerk b
            INNER JOIN msprod c ON b.MrANo=c.MrANo
            INNER JOIN trdisc d ON d.DcANo=b.DcANo
            WHERE d.DcLock='N'
            AND c.PdANo='$pdano' 
            AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN d.DcTgl1 AND d.DcTgl2) a
            ORDER BY a.dcano DESC")->row();
        if (isset($data->DcANo)) {
            $json['promo'] = $data->DcKet."\nBerlaku : ".tgl($data->DcTgl1)." s.d ".tgl($data->DcTgl2)."\nDisc. ".$data->DcPrs1."% + ".$data->DcPrs2."% + ".$data->DcPrs3."% + Rp ".rp($data->DcRp)."";
        } else {
            $json['promo'] = "Belum ada promo untuk produk ini";
        }
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}
public function gettotalstok()
{
    $en = $this->input->post("key");
    $pdano = $this->input->post("pdano");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$pdano'),0) AS stok
            FROM trstok WHERE PdANo='$pdano' AND GdANo<>'0000'")->row();

        if (isset($data->stok)) {
            $json['stok'] = @$data->stok;
        } else {
            $json['stok'] = "0";
        }
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}

public function get_produk_sq(){
    $ip = $this->input->post('ip');
    $seq = $this->input->post('seq');
    $sales = $this->input->post('sales');
    $pdano = $this->input->post('pdano');
    $en = $this->input->post("key");
    if ($en=="suksesmandiri96") {
        $q = $this->db->query("SELECT * FROM tempo a 
            WHERE seq='$seq' 
            AND ip='$ip'
            AND pdano='$pdano'
            AND user='$sales'")->row_array();
        if (isset($q['pdano'])) {
            $data[]  = $q;
            $json['tempo'] = $data;
        } else {
            $json['success'] = false;
            $json['msg'] = "Produk Tidak Ditemukan";
        }
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
}

public function simpan_sq_edit() 
{
    $user = $this->input->post("user");
    $ip = $this->input->post("ip");
    $nosq = $this->input->post("nosq");
    if ($nosq==null || $nosq=="") {
        $SOANo = $this->get_new_soID();
    } else {
        $SOANo = $nosq;
    }
    if ($SOANo!="") {
        $this->db->query("delete from trsq where SOANo='$SOANo'");
        $this->db->query("delete from detsq where SOANo='$SOANo'");
    }
    $tr = array(
        'SOANo' => $SOANo,
        'SOTgl' => date('Ymd'),
        'SOJam' => date('H:i'),
        'SOSales' => $this->input->post('SaANo'),
        'CsANo' => $this->input->post('csno'),
        'SOCsNm' => $this->input->post('csnm'),
        'SOAlmt' => $this->input->post('alamat'),
        'SOKet' => $this->input->post('SOKet'),
        'SOTipe' => 'K',
        'SOPOS' => 'N',
        'SOValue' => convert_rupiah($this->input->post('SOValue')),
        'SOUsr' => "",
        'SOLsUpd' => date("YmdHis"),
        'SOFP' => $this->input->post('fp'),
        'SOSMBK' =>'N',
    );
    $cek = $this->db->insert("trsq", $tr);
    
    $tempo = $this->db->query("SELECT * from tempo WHERE ip='$ip' and status='mobile edit'");
    $seq=1;
    foreach ($tempo->result() as $row) {
        $det = array(
            'SOANo' => $SOANo,
            'DSOSeq' => $seq++,
            'PdANo' => $row->pdano,
            'PdSeri' => $row->seri,
            'DSOPs1' => convert_rupiah($row->dis1),
            'DSORp' => convert_rupiah($row->dis1),
            'DSOHrgSatNet' => convert_rupiah($row->hjk),
            'DSOHjkMin' => convert_rupiah($row->hjkmin),
            'DSOQty' => convert_rupiah($row->qty),
            'DSOHPP' => convert_rupiah($row->hpp),
            'DSOSales' => $row->user,
            'DSOGdg' => $row->gudang,
            'pb' => $row->pb,
            
        );
        $this->db->insert("detsq",$det);
    }
    $this->db->query("DELETE FROM tempo WHERE ip='$ip' and status='mobile edit'");
    $this->Log_model->log("EDIT SQ ".$SOANo." ");
    echo json_encode(array('pesan' => "OK", 'soano' => $SOANo));
}


public function get_total_tempo(){
    $user = $this->input->post("user");
    $ip = $this->input->post("ip");
    $key = $this->input->post("key");
    if ($key=="suksesmandiri96") {
        $q = $this->db->query("SELECT SUM(total) total FROM tempo WHERE ip='$ip' AND user='$user' AND status='mobile edit'")->result_array();
        $json = $q;
        echo json_encode($json);
    }
}

public function cek_update()
{
    $q = $this->db->query("SELECT setchar versi FROM mssetprog WHERE setano='upd'");
    $data[] = $q->row();
    echo json_encode($data);
}


public function get_url_update()
{
    $q = $this->db->query("SELECT setchar url_update FROM mssetprog WHERE setano='url_upd'");
    $data[] = $q->row();
    echo json_encode($data);
}


public function get_url_version(){
    $q = $this->db->query("SELECT setchar url_version FROM mssetprog WHERE setano='versi'");
    $data[] = $q->row();
    echo json_encode($data);
}


//berubah
public function get_url_update2()
{
    $data = $this->db->query("SELECT setchar url_update FROM mssetprog WHERE setano='url_upd'")->row();
    if (!isset($data->url_update)) {
      $cekUrl = "";
    } else {
      $cekUrl = $data->url_update;
    }
    echo json_encode(array('success' => true, 'data' => $cekUrl));
}



//berubah
public function get_url_version2(){
    $data = $this->db->query("SELECT setchar url_version FROM mssetprog WHERE setano='versi'")->row();
    if (!isset($data->url_version)) {
      $cekVersi = "";
    } else {
      $cekVersi = $data->url_version;
    }
    echo json_encode(array('success' => true, 'data' => $cekVersi));
}

public function getproduk_lama()
{
    $en = $this->input->post("key");
    $key = $this->input->post("keyword");
    if ($en=="suksesmandiri96") {
        $key = $this->db->query("SELECT d.DcKet, d.DcPrs1, d.DcPrs2, d.DcPrs3, d.DcRp, d.DcInclHPP, 
            d.DcHPP1, d.DcHPP2, d.DcHPP3, d.DcHPPRp,
            a.*,b.MrNm,c.PdHrgPL,c.PdHrgJKNet,c.PdHrgJKMinNet,c.PdHrgBeliNet FROM msprod a
            left join msmerk b on a.MraNo=b.MraNo 
            left join mspdhrg c on a.PdANo=c.PdANo
            LEFT JOIN (SELECT 'PP' jns, a.DcKet, c.PdANo, c.PdNm, d.PdHrgJKNet, 
            d.PdHrgPL, a.DcPrs1, a.DcPrs2, a.DcPrs3, a.DcRp, a.DcInclHPP,
            a.DcHPP1, a.DcHPP2, a.DcHPP3, a.DcHPPRp FROM trdisc a
            INNER JOIN detdiscprod b ON a.DcANo=b.DcANo
            INNER JOIN msprod c ON b.PdANo=c.PdANo
            INNER JOIN mspdhrg d ON d.PdANo=c.PdANo
            WHERE a.DcLock='N'
            AND ((a.DcIncJam='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
            UNION ALL
            SELECT 'PM' jns, a.DcKet, c.PdANo, c.PdNm, d.PdHrgJKNet, 
            d.PdHrgPL, a.DcPrs1, a.DcPrs2, a.DcPrs3, a.DcRp, a.DcInclHPP,
            a.DcHPP1, a.DcHPP2, a.DcHPP3, a.DcHPPRp FROM trdisc a
            INNER JOIN detdiscmerk b ON a.DcANo=b.DcANo
            INNER JOIN msprod c ON b.MrANo=c.MrANo
            INNER JOIN mspdhrg d ON d.PdANo=c.PdANo
            WHERE a.DcLock='N' 
            AND ((a.DcIncJam='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))) d
            ON a.PdANo=d.PdANo
            where (a.PdANo like '%$key' OR a.PdNm LIKE '%$key%')
            and a.PdLock='N' ORDER BY a.PdANo asc limit 1")->row();

        $total_stok = $this->db->query("SELECT IFNULL(SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='".$key->PdANo."'),0),0) AS stok
            FROM trstok WHERE PdANo='".$key->PdANo."' AND GdANo<>'0000'")->row();
        $hjk = $key->PdHrgJKNet;
        $hjkmin = $key->PdHrgJKMinNet;
        $hpp = $key->PdHrgBeliNet;

            //CEK PROMO
        if ($key->DcKet!= null) {
            $hjk = hrg_diskon($key->PdHrgPL,$key->DcPrs1,$key->DcPrs2,$key->DcPrs3,$key->DcRp);
            if ($hjkmin>$hjk) {
                $hjkmin = $hjk;
            }
            if ($key->DcInclHPP=="Y") {
                $hpp = hrg_diskon($key->PdHrgPL,$key->DcHPP1,$key->DcHPP2,$key->DcHPP3,$key->DcHPPRp);
            }
        }
        $dis = $key->DcPrs1."% + ".$key->DcPrs2."% + ".$key->DcPrs3."% + ".rp($key->DcRp);

        $result = array();
        $result[] = array(
            'pdano' => @$key->PdANo, 
            'pdnm' => @$key->PdNm, 
            'hjk' => rp(@$hjk),
            'hjkmin' => rp(@$hjkmin),
            'hpp' => rp(@$hpp),
            'merk' => @$key->MrNm,
            'pdsat' =>  @$key->PdSat,
            'stok' => @$total_stok->stok,
            'dcket' => @$key->DcKet,
            'dis' => $dis
        );
        echo json_encode(array('produk' => $result));
    }else{
        echo json_encode(array('produk' => false, 'msg' => "Invalid key"));
    }
}

function getproduk()
{
    $member = $this->input->post("member");
    $PdANo = $this->input->post("keyword");

    $key = $this->db->query("SELECT a.*,b.MrNm,c.PdHrgPL,c.PdHrgJKNet,c.PdHrgJKMinNet,c.PdHrgBeliNet FROM msprod a
        left join msmerk b on a.MraNo=b.MraNo 
        left join mspdhrg c on a.PdANo=c.PdANo
        LEFT JOIN msjnsprod d ON a.JnsANo=d.JnsANo
        where (a.PdANo like '%".$PdANo."' OR a.PdNm LIKE '%".$PdANo."%')
        and a.PdLock='N' AND d.KtgANo<>'0012' limit 1")->row();

    $SOTgl = date('Ymd');
    $cek = $this->db->query("SELECT * FROM mspdhrg a WHERE a.PdANo = '".@$key->PdANo."'")->row();
    $hrg = @$cek->PdHrgJKNet;
    $hpp = @$cek->PdHrgBeliNet;
    $hrg_diskon_print_umum = "";
    $ket = "";
    $txt_dis="";

    $total_stok = $this->db->query("SELECT IFNULL(SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='".$key->PdANo."'),0),0) AS stok,
        IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='".$key->PdANo."'),0) booking
        FROM trstok WHERE PdANo='".@$key->PdANo."' AND GdANo<>'0000' AND GdANo<>'GVT'")->row();

    if (trim($member)!="") {
        $csmember="M";
    }else{
        $csmember="C";
    }
    //CEK PROMO UMUM
    $row = $this->db->query("SELECT * FROM trdisc a
        inner JOIN 
        (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
        LEFT JOIN msprod b ON a.MrANo=b.MrANo
        WHERE b.PdANo = '".$key->PdANo."'
        UNION ALL 
        SELECT a.DcANo, a.PdANo FROM detdiscprod a 
        WHERE a.PdANo = '".$key->PdANo."') b
        ON a.DcANo=b.DcANo
        INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
        INNER JOIN msprod d ON b.PdANo=d.PdANo
        WHERE a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C') AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
        AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
        (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
        order by a.DcAkum DESC, a.DcJns desc, a.DcLsUpd DESC
        LIMIT 0,1")->row();
    if (isset($row->DcANo)) {
        $hrg = $row->PdHrgPL - ($row->PdHrgPL*$row->DcPrs1/100);
        $hrg = $hrg - ($hrg*$row->DcPrs2/100);
        $hrg = $hrg - ($hrg*$row->DcPrs3/100);
        $hrg = $hrg - $row->DcRp;
        if ($row->DcInclHPP=="Y") {
            $hpp = $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
            $hpp = $hpp - ($hpp*$row->DcHPP2/100);
            $hpp = $hpp - ($hpp*$row->DcHPP3/100);
            $hpp = $hpp - $row->DcHPPRp;
        }
        $hrg_diskon_print_umum = hrg_diskon_print($row->PdHrgPL,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
        $ket = "Selamat Anda Dapat Promo Umum".$row->DcKet." Harga : Rp ".$hrg_diskon_print_umum." = Rp ".rp($hrg)."";
    }
        //CEK PROMO MEMBER
    if ($csmember=="M") {
        $row = $this->db->query("SELECT * FROM trdisc a
            inner JOIN 
            (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
            LEFT JOIN msprod b ON a.MrANo=b.MrANo
            UNION ALL 
            SELECT a.DcANo, a.PdANo FROM detdiscprod a) b
            ON a.DcANo=b.DcANo
            INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
            INNER JOIN msprod d ON b.PdANo=d.PdANo
            WHERE b.PdANo = '".$key->PdANo."' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
            and a.DcLock='N' AND (a.DcAkum='B' OR a.DcAkum='A')
            AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
            order by a.DcAkum DESC, a.DcJns desc
            LIMIT 0,1")->row();
        if (isset($row->DcANo)) {
            if ($row->DcAkum=="A") {
                $jns = "Promo Member Akumulatif";
                $hrgawal = $hrg;
                if ($hrg_diskon_print_umum=="") {
                    $txt_dis = hrg_diskon_print($hrgawal,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
                } else {
                    $txt_dis = $hrg_diskon_print_umum." ".hrg_diskon_print("",$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
                }
            } else {
                $jns = "Promo Member";
                $hrgawal = $row->PdHrgPL;
                $txt_dis = hrg_diskon_print($hrgawal,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
            }
            $hrg= $hrgawal - ($hrgawal*$row->DcPrs1/100);
            $hrg= $hrg - ($hrg*$row->DcPrs2/100);
            $hrg= $hrg - ($hrg*$row->DcPrs3/100);
            $hrg= $hrg - $row->DcRp;
            if ($row->DcInclHPP=="Y") {
                $hpp= $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
                $hpp= $hpp - ($hpp*$row->DcHPP2/100);
                $hpp= $hpp - ($hpp*$row->DcHPP3/100);
                $hpp= $hpp - $row->DcHPPRp;
            }
            $ket = "Selamat Anda Dapat $jns ".
            $row->DcKet." Harga : Rp ".$txt_dis." = Rp ".rp($hrg)."";
        }
    }

    $hjkmin = $key->PdHrgJKMinNet;
     //CEK PROMO
    if ($ket!= null || $ket!= "") {
        $hjkmin = $hrg;
    }
    $result = array();
    $result[] = array(
        'pdano' => @$key->PdANo, 
        'pdnm' => @$key->PdNm, 
        'hjkmin' => @$hjkmin,
        'merk' => @$key->MrNm,
        'pdsat' =>  @$key->PdSat,
        'stok' => @$total_stok->stok,
        'dis' => @$txt_dis,
        'hjk' => $hrg,
        'hpp' => $hpp,
        'dcket' => $ket,
        'booking' => $total_stok->booking,
    );
    echo json_encode(array('produk' => $result));
}

function getproduk_SMBK()
{
    $member = $this->input->post("member");
    $PdANo = $this->input->post("keyword");
    $key = $this->db->query("SELECT a.*,b.MrNm,c.PdHrgPL,c.PdHrgJKNet,c.PdHrgJKMinNet,c.PdHrgBeliNet FROM msprod a
        left join msmerk b on a.MraNo=b.MraNo 
        left join mspdhrg c on a.PdANo=c.PdANo
        where (a.PdANo like '%".$PdANo."' OR a.PdNm LIKE '%".$PdANo."%') and PdSmbk='Y'
        and a.PdLock='N' limit 1")->row();
    $SOTgl = date('Ymd');
    $cek = $this->db->query("SELECT * FROM mspdhrg a WHERE a.PdANo = '".@$key->PdANo."'")->row();
    $hrg = @$cek->PdHrgJKNet;
    $hpp = @$cek->PdHrgBeliNet;
    $hrg_diskon_print_umum = "";
    $ket = "";
    $txt_dis="";

    $total_stok = $this->db->query("SELECT IFNULL(SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='".$key->PdANo."'),0),0) AS stok
        FROM trstok WHERE PdANo='".@$key->PdANo."' AND GdANo<>'0000'")->row();
    if (trim($member)!="") {
        $csmember="M";
    }else{
        $csmember="C";
    }
    //CEK PROMO UMUM
    $row = $this->db->query("SELECT * FROM trdisc a
        inner JOIN 
        (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
        LEFT JOIN msprod b ON a.MrANo=b.MrANo
        WHERE b.PdANo = '".$key->PdANo."'
        UNION ALL 
        SELECT a.DcANo, a.PdANo FROM detdiscprod a 
        WHERE a.PdANo = '".$key->PdANo."') b
        ON a.DcANo=b.DcANo
        INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
        INNER JOIN msprod d ON b.PdANo=d.PdANo
        WHERE a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C') AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
        AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
        (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
        order by a.DcAkum DESC, a.DcJns desc, a.DcTgl1 DESC
        LIMIT 0,1")->row();
    if (isset($row->DcANo)) {
        $hrg = $row->PdHrgPL - ($row->PdHrgPL*$row->DcPrs1/100);
        $hrg = $hrg - ($hrg*$row->DcPrs2/100);
        $hrg = $hrg - ($hrg*$row->DcPrs3/100);
        $hrg = $hrg - $row->DcRp;
        if ($row->DcInclHPP=="Y") {
            $hpp = $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
            $hpp = $hpp - ($hpp*$row->DcHPP2/100);
            $hpp = $hpp - ($hpp*$row->DcHPP3/100);
            $hpp = $hpp - $row->DcHPPRp;
        }
        $hrg_diskon_print_umum = hrg_diskon_print($row->PdHrgPL,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
        $ket = "Selamat Anda Dapat Promo Umum".$row->DcKet." Harga : Rp ".$hrg_diskon_print_umum." = Rp ".rp($hrg)."";
    }
        //CEK PROMO MEMBER
    if ($csmember=="M") {
        $row = $this->db->query("SELECT * FROM trdisc a
            inner JOIN 
            (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
            LEFT JOIN msprod b ON a.MrANo=b.MrANo
            UNION ALL 
            SELECT a.DcANo, a.PdANo FROM detdiscprod a) b
            ON a.DcANo=b.DcANo
            INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
            INNER JOIN msprod d ON b.PdANo=d.PdANo
            WHERE b.PdANo = '".$key->PdANo."' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
            and a.DcLock='N' AND (a.DcAkum='B' OR a.DcAkum='A')
            AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
            (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
            order by a.DcAkum DESC, a.DcJns desc
            LIMIT 0,1")->row();
        if (isset($row->DcANo)) {
            if ($row->DcAkum=="A") {
                $jns = "Promo Member Akumulatif";
                $hrgawal = $hrg;
                if ($hrg_diskon_print_umum=="") {
                    $txt_dis = hrg_diskon_print($hrgawal,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
                } else {
                    $txt_dis = $hrg_diskon_print_umum." ".hrg_diskon_print("",$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
                }
            } else {
                $jns = "Promo Member";
                $hrgawal = $row->PdHrgPL;
                $txt_dis = hrg_diskon_print($hrgawal,$row->DcPrs1,$row->DcPrs2,$row->DcPrs3,$row->DcRp);
            }
            $hrg= $hrgawal - ($hrgawal*$row->DcPrs1/100);
            $hrg= $hrg - ($hrg*$row->DcPrs2/100);
            $hrg= $hrg - ($hrg*$row->DcPrs3/100);
            $hrg= $hrg - $row->DcRp;
            if ($row->DcInclHPP=="Y") {
                $hpp= $row->PdHrgPL - ($row->PdHrgPL*$row->DcHPP1/100);
                $hpp= $hpp - ($hpp*$row->DcHPP2/100);
                $hpp= $hpp - ($hpp*$row->DcHPP3/100);
                $hpp= $hpp - $row->DcHPPRp;
            }
            $ket = "Selamat Anda Dapat $jns ".
            $row->DcKet." Harga : Rp ".$txt_dis." = Rp ".rp($hrg)."";
        }
    }

    $hjkmin = $key->PdHrgJKMinNet;
     //CEK PROMO
    if ($ket!= null || $ket!= "") {
        $hjkmin = $hrg;
    }
    $result = array();
    $result[] = array(
        'pdano' => @$key->PdANo, 
        'pdnm' => @$key->PdNm, 
        'hjkmin' => @$hjkmin,
        'merk' => @$key->MrNm,
        'pdsat' =>  @$key->PdSat,
        'stok' => @$total_stok->stok,
        'dis' => @$txt_dis,
        'hjk' => $hrg,
        'hpp' => $hpp,
        'dcket' => $ket,
    );
    echo json_encode(array('produk' => $result));
}



function getdate(){
 $date="".date("d/m/Y");
 $en = $this->input->post("key");
 if ($en=="suksesmandiri96") {
   echo json_encode(array('tgl' => $date));
 }

}

function getdraft(){
        $id_draft=$this->input->POST('id_draft');
        $key = $this->input->post("key");
        $data = $this->db->query("SELECT SOUsr,SOSales,CsANo,SOCsNm,SOAlmt,SOKet,SOValue,CsMbNo,CsMbNm,ip,seq,STATUS  FROM  trdraftsq WHERE seq='$id_draft'")->result();

        if($key=="suksesmandiri96" and !empty($data)){

            echo json_encode(array('success' => true,'data' => @$data));
        }else{
            echo json_encode(array('success' => false,'data' => "Invalid key"));
        }
}


function getdetaildraft(){
    $id_draft=$this->input->POST('id_draft');
        $key = $this->input->post("key");
        $data = $this->db->query("SELECT STATUS seq,terseq,tgl,pdano,pdnm,merk,pdsat,qty,hjk,hjkmin,hpp,total,dis1,dis2,dis3,disrp,seri,gudang,indent,bwl,USER,ip,STATUS,app,pb,konter,ket FROM  trdraftsq WHERE seq='$id_draft'")->result();

        if($key=="suksesmandiri96" and !empty($data)){

            echo json_encode(array('success' => true,'data' => @$data));
        }else{
            echo json_encode(array('success' => false,'data' => "Invalid key"));
        }
}



function getproductdraft(){
        $id_trseq=$this->input->POST('trseq');
        $key = $this->input->post("key");
        $data = $this->db->query("SELECT IF(status IS NOT NULL,status,0) AS status,if(seq IS NOT NULL,seq,0) as seq,IF(trseq IS NOT NULL,trseq,0) AS trseq,IF(tgl IS NOT NULL,tgl,0) as  tgl,IF(pdano IS NOT NULL,pdano,0) as pdano,IF(pdnm IS NOT NULL,pdnm,0) as pdnm,IF(merk IS NOT NULL,merk,0)  as merk,IF(pdsat IS NOT NULL,pdsat,0) as pdsat,IF(qty IS NOT NULL,qty,0) as qty,IF(hjk IS NOT NULL,hjk,0)  as hjk,IF(hjkmin IS NOT NULL,hjkmin,0) as hjkmin,IF(hpp IS NOT NULL,hpp,0) as hpp,IF(total IS NOT NULL,total,0) as total,IF(dis1 IS NOT NULL,dis1,0) as dis1,IF(dis2 IS NOT NULL,dis2,0)  as dis2,IF(dis3 IS NOT NULL,dis3,0) as dis3, IF(disrp IS NOT NULL,disrp,0) as disrp,IF(seri IS NOT NULL,seri,0) as seri, IF(gudang IS NOT NULL,gudang,0) as gudang,IF(indent IS NOT NULL,indent,0) as indent,IF(bwl IS NOT NULL,bwl,0) as bwl,IF(USER IS NOT NULL,USER,0) as USER,IF(ip IS NOT NULL,ip,0) as ip, IF(status IS NOT NULL,status,0) as status,IF(app IS NOT NULL,app,0) as app,IF(pb IS NOT NULL,pb,0) as pb,IF(konter IS NOT NULL,konter,0) as konter,IF(ket IS NOT NULL,ket,0)  as ket FROM  detdraftsq WHERE trseq='$id_trseq'")->result();

        if($key=="suksesmandiri96" and !empty($data)){

            echo json_encode(array('success' => true,'data' => @$data));
        }else{
            echo json_encode(array('success' => false,'data' => "Invalid key"));
        }

}


function getListdraft(){
        $idsales=$this->input->POST('idsales');
        $id_seq=$this->input->POST('id_seq');
        $cari=$this->input->POST('cari');
        $key = $this->input->post("key");
        $sorting = $this->input->post("sort");

        if(empty($id_seq)){
            $data = $this->db->query("SELECT b.UsrNm as nama_pengguna,a.SOUsr AS nouser,a.SOSales AS nosales,c.SaNm as nama_sales ,a.CsANo as nocust,a.SOCsNm as namacust,a.SOAlmt as custalamat,a.SOKet as keterangan,a.SOValue ,a.CsMbNo as nomember,a.CsMbNm as nama_member,a.ip ,a.seq as noseq,a.status,a.tgl   FROM  trdraftsq a LEFT JOIN msuserid b ON a.SOUsr=b.UsrANo LEFT JOIN mssales c ON a.SOSales=c.SaANo WHERE c.SaANo='$idsales' and (a.status='2' or a.status='3' or a.status='1') and  (a.SOCsNm LIKE '%$cari%' or b.UsrNm LIKE '%$cari%') ORDER BY a.tgl ASC")->result();

    
        
        }else{
               $data = $this->db->query("SELECT b.UsrNm as nama_pengguna,a.SOUsr AS nouser,a.SOSales AS nosales,c.SaNm as nama_sales ,a.CsANo as nocust,a.SOCsNm as namacust,a.SOAlmt as custalamat,a.SOKet as keterangan,a.SOValue ,a.CsMbNo as nomember,a.CsMbNm as nama_member,a.ip ,a.seq as noseq,a.status,a.tgl   FROM  trdraftsq a LEFT JOIN msuserid b ON a.SOUsr=b.UsrANo LEFT JOIN mssales c ON a.SOSales=c.SaANo WHERE c.SaANo='$idsales' and (a.status='2' or a.status='3' or a.status='1') and  (a.SOCsNm LIKE '%$cari%' or b.UsrNm LIKE '%$cari%') ORDER BY a.tgl ASC")->result();


        }
        if($key=="suksesmandiri96" and !empty($data)){

            echo json_encode(array('success' => true,'data' => @$data));

        }else{
            echo json_encode(array('success' => false,'data' => "Invalid key"));
        }

}


function setDetilDraftsq(){
    $seq=$this->input->POST('seq');
    $ket=$this->input->POST('ket');
    $status=$this->input->POST('status');
    $key=$this->input->post('key');
    if($key=="suksesmandiri96"){
        $cek = $this->db->query("UPDATE detdraftsq set status='$status',ket='$ket' WHERE seq='$seq'");

            if ($cek) {
                echo json_encode(array('status' => true, 'ket' => "berhasil rubah status"));
            }
            else{
                echo json_encode(array('status' => false, 'ket' => "gagal rubah status"));
            }

    }else{
         echo json_encode(array('success' => false,'data' => "Invalid key"));
    }

}


function setListDraft(){
    $trseq=$this->input->POST('trseq');
    $status=$this->input->POST('status');
    $key=$this->input->post('key');
    if($key=="suksesmandiri96"){
        $cek = $this->db->query("UPDATE trdraftsq set status='$status' WHERE seq='$trseq'");

            if ($cek) {
                echo json_encode(array('status' => true, 'ket' => "berhasil rubah status"));
            }
            else{
                echo json_encode(array('status' => false, 'ket' => "gagal rubah status"));
            }

    }else{
         echo json_encode(array('success' => false,'data' => "Invalid key"));
    }

}




function getJmlnotfdraftsq(){
    $nosales=$this->input->POST('nosales');
    $key=$this->input->post('key');
    if($key=="suksesmandiri96"){
        $jml = $this->db->query("SELECT COUNT(seq) AS jmlnotifdraft FROM trdraftsq WHERE SOSales='$nosales' AND STATUS='1'")->row();
        if (!isset($jml->jmlnotifdraft)) {
            $jmlnotif="";
        } else{
            $jmlnotif=$jml->jmlnotifdraft;
        }

            if ($jmlnotif!="") {
                echo json_encode(array('status' => true, 'ket' => $jmlnotif));
            }
            else{
                echo json_encode(array('status' => false, 'ket' => "gagal"));
            }

    }else{
         echo json_encode(array('success' => false,'data' => "Invalid key"));
    }

}


function getTrsq(){
    $id_seq=$this->input->POST('idsq');
    $key = $this->input->post("key");
    $data = $this->db->query("SELECT SOANo as no_id,SOCsNm as nama_cs,SOTgl as tgl,SOSales as no_sales,SOKet as ket,b.SaNm as nama_sales FROM trsq a 
    LEFT JOIN mssales b ON a.SOSales =b.SaANo WHERE SOANo='$id_seq'")->result();
        
        if($key=="suksesmandiri96" and !empty($data)){
            echo json_encode(array('success' => true,'data' => @$data));
        }else{
            echo json_encode(array('success' => false,'data' => "Invalid key"));
        }

}


function getListPrint(){

    $key = $this->input->post("key");
    $comp_name = $this->input->post("comp_name");

        if($key=="suksesmandiri96"){
         if($comp_name==""){
                $data = $this->db->query("SELECT id_comp,ip,comp_name,last_online,if(last_print is not null,last_print,0) as last_print FROM mscomp")->result();
                 if(!empty($data)){
                    echo json_encode(array('success' => true,'data' => @$data));
                }else{
                    echo json_encode(array('success' => false,'data' => "Invalid key"));
                }

        }else{
             $data = $this->db->query("SELECT id_comp,ip,comp_name,last_online,if(last_print is not null,last_print,0) as last_print FROM mscomp where comp_name='$comp_name'")->result();
                 if(!empty($data)){
                    echo json_encode(array('success' => true,'data' => @$data));
                }else{
                    echo json_encode(array('success' => false,'data' => "Invalid key"));
                }

        }
           
        }else{
            echo json_encode(array('success' => false,'data' => "Invalid key"));
        }

}

function updatePrint(){
    $no_sq=$this->input->POST('no_sq');
    $comp_name=$this->input->POST('comp_name');
    $key=$this->input->post('key');
    $data = $this->db->query("SELECT id_comp FROM  mscomp  WHERE comp_name='$comp_name'")->row();
        if (!isset($data->id_comp)) {
            $idprint="";
        } else{
            $idprint=$data->id_comp;
        }
    if($key=="suksesmandiri96"){
        $cek = $this->db->query("UPDATE trsq set DstPrint='$idprint' WHERE SOANo='$no_sq'");
            if ($cek) {
                echo json_encode(array('status' => true, 'ket' => "berhasil"));
            }
            else{
                echo json_encode(array('status' => false, 'ket' => "gagal"));
            }

    }else{
         echo json_encode(array('success' => false,'data' => "Invalid key"));
    }

}

public function morePrint(){
    $no_sq=$this->input->POST('no_sq');
    $comp_name=$this->input->POST('comp_name');
    $key=$this->input->post('key');
    $data = $this->db->query("SELECT id_comp FROM  mscomp  WHERE comp_name='$comp_name'")->row();
        if (!isset($data->id_comp)) {
            $idprint="";
        } else{
            $idprint=$data->id_comp;
        }
    if($key=="suksesmandiri96"){

        $rest = $this->db->query("UPDATE trsq set DstPrint='', LsPrint='' WHERE SOANo='$no_sq'");
        if ($rest) {
            if ($rest) {
                echo json_encode(array('status' => true, 'ket' => "berhasil"));

                $ho_mi = date('H:i');

                $cek = $this->db->query("UPDATE trsq set SOJam= '$ho_mi', DstPrint='$idprint' WHERE SOANo='$no_sq'");
                if ($cek) {
                    echo json_encode(array('status' => true, 'ket' => "berhasil"));

                }
                else{
                    echo json_encode(array('status' => false, 'ket' => "gagal"));
                }

            }
            else{
                echo json_encode(array('status' => false, 'ket' => "gagal"));
            }

        }

        

    }else{
         echo json_encode(array('success' => false,'data' => "Invalid key"));
    }
}



// registrasi perangkat SQ
function registerDevice()
{
    // load helper string untuk generate random string SN
    $this->load->helper('string');

    // get imei
    $imei = $this->input->post('imei');
    $key = $this->input->post('key');
    $SN = random_string('alnum', 16);

    // cek key
    if($key=="suksesmandiri96"){
        $device = $this->db->query("SELECT * FROM msdevice WHERE DvcImei = '$imei'")->row();
        if($device) {
            // update kolom register pada tabel msdevice
            $registered = $this->db->update("msdevice", ['DvcSN' => $SN], ['DvcImei' => $device->DvcImei]);
            if($registered) {
                echo json_encode(array('success' => true,'data' => $SN,"lock" => $device->DvcLock));  // return berhasil
            }
            else {
                echo json_encode(array('success' => false,'data' => "Registrasi Gagal!","lock" => "0"));  // return gagal
            }
        } else {
            echo json_encode(array('success' => false,'data' => "Device Not Found!","lock" => "0"));  // return gagal
        }
    }else{
        echo json_encode(array('success' => false,'data' => "Invalid key","lock" => "0"));    // return salah key
    }
}

// cek perangkat sudah terdaftar
function cekRegDevice()
{
    // get imei
    $imei = $this->input->post('imei');
    $SN = $this->input->post('SN');
    $key = $this->input->post('key');

    // cek key
    if($key=="suksesmandiri96"){
        $device = $this->db->query("SELECT DvcANo FROM msdevice WHERE  DvcImei = '$imei'")->row();

        if($device) { // cek data tersedia atau tidak
            if($device->DvcSN != '' || $device->DvcSN != NULL) { // cek data punya SN atau tidak
                if($device->DvcSN == $SN) { // cek SN sesuai yang dikirim atau tidak
                    if($device->DvcLock == "N") { // cek device di lock atau tidak
                        $status = true;
                        $data = 'Device OK!';
                    } else {
                        $status = false;
                        $data = 'Device Locked!';
                    }
                } else {
                    $status = false;
                    $data = 'SN Not Match!';
                }
            } else {
                $status = false;
                $data = 'Device Not Registered!';
            }
        }else {
            $status = false;
            $data = 'Device Not Found!';
        }

        
    }else{
        $status = false;
        $data = 'Invalid Key!';
    }

    echo json_encode(array('success' => $status, 'data' => $data));  // return
}


//stok opname

public function getSeri(){
    $pdano = $this->input->post('pdano');
    $key = $this->input->post('key');
    if ($key=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT PdSeri AS seri FROM trstok WHERE PdANo='$pdano' AND PdSeri IS NOT NULL AND PdSeri!='' group by PdSeri;")->result_array();

            if($data){
                    $json['data'] = $data;
                    $json['success'] = true;
                    $json['msg'] = "Success";
                    echo json_encode($json);
            }else{
                   $json['success'] = false;
                   $json['msg'] = "Success";
                   echo json_encode($json);

            }
         
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }

}



public function getGudang(){
    $pdano = $this->input->post('pdano');
    $key = $this->input->post('key');
    if ($key=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT CONCAT(GdANo,'-',GdKd) as gudang FROM msgud")->result_array();
            if($data){
                    $json['data'] = $data;
                    $json['success'] = true;
                    $json['msg'] = "Success";
                    echo json_encode($json);
            }else{
                   $json['success'] = false;
                   $json['msg'] = "Success";
                   echo json_encode($json);
            }
         
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
        

}

public function getTrstokOpname(){
    $key = $this->input->post('key');
    $no_user = $this->input->post('no_user');
    $cari = $this->input->post('cari');
    if ($key=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT a.id,a.PdANo,b.PdNm,a.PdSeri,c.GdNm,a.QtyFisik,a.UsrANo,a.Waktu,a.shift FROM trstokopn a
            LEFT JOIN msprod b ON a.PdANo=b.PdANo 
            LEFT JOIN msgud c ON a.GdANo=c.GdANo 
            WHERE a.UsrANo='$no_user' AND (a.PdANo LIKE '%$cari%' or b.PdNm LIKE '%$cari%' or a.id LIKE '%$cari%')")->result_array();

             if($data){
                    $json['data'] = $data;
                    $json['success'] = true;
                    $json['msg'] = "Success";
                    echo json_encode($json);
            }else{
                  $json['data'] = $data;
                  $json['success'] = true;
                  $json['msg'] = "barcode yang dicari belum ada";
            echo json_encode($json);
            }
           
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }

}


public function insert_trstok_opname($key,$pdano,$pdseri,$gdano,$qty_fisik,$userano,$waktu,$shift){
    $key = $this->input->post('key');
    $pdano = $this->input->post('pdano');
    $pdseri = $this->input->post('pdseri');
    $gdano = $this->input->post('gdano');
    $qty_fisik = $this->input->post('qty_fisik');
    $userano = $this->input->post('userano');
    $waktu = $this->input->post('waktu');


    $tr = array(
        'PdANo' => $pdano,
        'PdSeri' => $pdseri,
        'GdANo' => $gdano,
        'QtyFisik' => $qty_fisik,
        'UsrANo' => $userano,
        'Waktu' => $waktu,
        'Shift' => $shift,
    );
    $cek = $this->db->insert("trstokopn", $tr);


      if ($cek) {
         echo json_encode(array('success' => true,'msg' => "data berhasil disimpan"));
      } else {
        echo json_encode(array('success' => false,'msg' => "data gagal disimpan"));
      }
}


public function updateOpname(){
    $key = $this->input->post('key');
    $pdseri = $this->input->post('pdseri');
    $gdano = $this->input->post('gdano');
    $qty_fisik = $this->input->post('qty_fisik');
    $waktu = $this->input->post('waktu');
    $key=$this->input->post('key');
    $id=$this->input->post('id');
    if($key=="suksesmandiri96"){
        $cek = $this->db->query("UPDATE trstokopn set PdSeri='$pdseri',GdANo='$gdano',QtyFisik='$qty_fisik' WHERE id='$id'");

            if ($cek) {
                echo json_encode(array('status' => true, 'ket' => "berhasil rubah status"));
            }
            else{
                echo json_encode(array('status' => false, 'ket' => "gagal rubah status"));
            }

    }else{
         echo json_encode(array('success' => false,'data' => "Invalid key"));
    }

}


public function checkShifting(){
    $key = $this->input->post('key');
    $shift = $this->input->post('shift');
    $pdano = $this->input->post('pdano');
    $seri = $this->input->post('pdseri');
    $gudang = $this->input->post('gdano');
    $qty_fisik = $this->input->post('qty_fisik');
    $userano = $this->input->post('userano');
    $waktu = $this->input->post('waktu');
    
    if ($key=="suksesmandiri96" || true) {
        if($shift=="1"){
            $data = $this->db->query("SELECT a.UsrANo,b.PdNm,c.GdNm FROM trstokopn a
            LEFT JOIN msprod b ON a.PdANo=b.PdANo
            LEFT JOIN msgud c ON a.GdANo=c.GdANo
            WHERE a.GdANo='$gudang' AND a.shift='$shift' AND a.PdSeri='$seri' AND a.PdANo='$pdano' AND a.UsrANo='$userano'")->row();
            if (!isset($data->UsrANo)) {
              $cek_shift = "1";
              $pesan = "";

            } else {
              $cek_shift = $data->UsrANo;
              $pesan = "shift ".$shift." sudah input stock opname \n".$data->PdNm." ".$data->GdNm;

            }                            
        }


        if($shift=="2"){
            $data = $this->db->query("SELECT a.UsrANo,b.PdNm,c.GdNm FROM trstokopn a
            LEFT JOIN msprod b ON a.PdANo=b.PdANo
            LEFT JOIN msgud c ON a.GdANo=c.GdANo
            WHERE a.GdANo='$gudang' AND a.shift='$shift' AND a.PdSeri='$seri' AND a.PdANo='$pdano'")->row();
            if (!isset($data->UsrANo)) {

                 $data = $this->db->query("SELECT a.UsrANo,b.PdNm,c.GdNm FROM trstokopn a
                LEFT JOIN msprod b ON a.PdANo=b.PdANo
                LEFT JOIN msgud c ON a.GdANo=c.GdANo
                WHERE a.GdANo='$gudang' AND a.shift='1' AND a.PdSeri='$seri' AND a.PdANo='$pdano'")->row();
                if (!isset($data->UsrANo)) {
                   $cek_shift = "2";
                   $pesan = "shift 1 belum input data stock opname";
                  
                } else {
                  $cek_shift = $data->UsrANo;
                  $pesan = "";
                 
                }


            } else {
              $cek_shift = $data->UsrANo;
              $pesan = "shift ".$shift." sudah input stock opname \n".$data->PdNm." ".$data->GdNm;
            }                            
        }

          if($shift=="3"){
            $data = $this->db->query("SELECT a.UsrANo,b.PdNm,c.GdNm FROM trstokopn a
            LEFT JOIN msprod b ON a.PdANo=b.PdANo
            LEFT JOIN msgud c ON a.GdANo=c.GdANo
            WHERE a.GdANo='$gudang' AND a.shift='$shift' AND a.PdSeri='$seri' AND a.PdANo='$pdano'")->row();
            if (!isset($data->UsrANo)) {

                 $data = $this->db->query("SELECT a.UsrANo,b.PdNm,c.GdNm FROM trstokopn a
                LEFT JOIN msprod b ON a.PdANo=b.PdANo
                LEFT JOIN msgud c ON a.GdANo=c.GdANo
                WHERE a.GdANo='$gudang' AND a.shift='1' AND a.PdSeri='$seri' AND a.PdANo='$pdano'")->row();
                if (!isset($data->UsrANo)) {
                  $cek_shift = "2";
                  $pesan = "shift 1 belum input data stock opname";
                 
                } else {
                  $cek_shift = $data->UsrANo;
                  $pesan = "";
                }

                 $data = $this->db->query("SELECT a.UsrANo,b.PdNm,c.GdNm FROM trstokopn a
                LEFT JOIN msprod b ON a.PdANo=b.PdANo
                LEFT JOIN msgud c ON a.GdANo=c.GdANo
                WHERE a.GdANo='$gudang' AND a.shift='2' AND a.PdSeri='$seri' AND a.PdANo='$pdano'")->row();
                if (!isset($data->UsrANo)) {
                    $cek_shift = "2";
                    $pesan = "shift 2 belum input data stock opname";
                } else {
                  $cek_shift = $data->UsrANo;
                  $pesan = "";
                
                }

            } else {
              $cek_shift = $data->UsrANo;
              $pesan = "shift ".$shift." sudah input stock opname \n".$data->PdNm." ".$data->GdNm;
            }

        }
            if($pesan==""){
                $this->insert_trstok_opname($key,$pdano,$seri,$gudang,$qty_fisik,$userano,$waktu,$shift); 
            }else{
              
                echo json_encode(array('success' => false,'msg' => $pesan));    
            }
           
        
    } else {
            echo json_encode(array('success' => $cek_shift,'msg' => $pesan));
     }

}



public function deleteOpname(){
    $id = $this->input->post('id');
    $key=$this->input->post('key');
    if($key=="suksesmandiri96"){
        $delete = $this->db->query("DELETE FROM trstokopn WHERE id='$id'");

            if ($delete) {
                echo json_encode(array('success' => true, 'msg' => "berhasil hapus"));
            }
            else{
                echo json_encode(array('success' => false, 'msg' => "gagal hapus"));
            }

    }else{
         echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }


}


//PENILAIAN 


public function getDataPenilaian(){
    $nomor_so = $this->input->post('no_so');
    $en = $this->input->post("key");
    
        if ($en=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT a.SoSales,a.SOANo AS no_transaksi,b.SaNm AS nama_sales,a.SOCsNm AS nama_cust
            FROM trso a LEFT JOIN mssales b ON a.SOSales=b.SaANo WHERE SOANo='$nomor_so'")->result_array();
            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success";
            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
}

public function getDataSales(){

    $nomor_so = $this->input->post('noso');
    $en = $this->input->post("key");
    
        if ($en=="suksesmandiri96" || true) {
            $data = $this->db->query("SELECT c.SaANo AS no_sales,c.SaNm AS nama_sales            
            FROM trso a 
            LEFT JOIN detso b ON a.SOANo=b.SOANo 
            LEFT JOIN mssales c ON b.DSOSales=c.SaANo
            WHERE b.SOANo='$nomor_so'
            GROUP BY c.SaNm")->result_array();
            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success_titit";
            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }

}


public function insertPenilaian(){
    $feedback = $this->input->post("penilaian");
    $tgl_feedback = date("Y-m-d H:i:s");
    $noSales = $this->input->post("noSales");
    $noSo = $this->input->post("noSo");
    $key = $this->input->post("key");
    
    if ($key == "suksesmandiri96") {
      $data = array(
        'feedback' => $feedback,
        'tgl' => $tgl_feedback,
        'SaANo' => $noSales,
        'SOANo' => $noSo,
      );
      $cek = $this->db->insert("trfeedback", $data);
      if ($cek) {
        echo json_encode(array('success' => true));
      } else {
        
        echo json_encode(array('success' => false));
      }
    } else {
      echo json_encode(array('success' => false));
      
    }
}

public function getMsetProg()
{
  $key = $this->input->post('key');
  $setano= $this->input->post('setano');
  $data = $this->db->query("SELECT * from mssetprog where setano='$setano'")->result();
  if ($key == "suksesmandiri96" and !empty($data)) {
    echo json_encode(array('success' => true, 'data' => @$data));
  } else {
    echo json_encode(array('success' => false, 'data' => "Invalid key"));
  }
}


public function getPB(){
    $pb1 = $this->db->query("SELECT setchar PB1 FROM mssetprog WHERE setano='pb1'")->row();
    $pb2 = $this->db->query("SELECT setchar PB2 FROM mssetprog WHERE setano='pb2'")->row();

    if (!isset($pb1->PB1)) {
      $pb1 = "";
    } else {
      $pb1 =$pb1->PB1;
    }

    if (!isset($pb2->PB2)) {
      $pb2 = "";
    } else {
      $pb2 =$pb2->PB2;
    }
    echo json_encode(array('success' => true, 'PB1' =>$pb1,'PB2' =>$pb2));

}

public function getBookingProduk()
    {
        $key = $this->input->post("key");
        $pdano = $this->input->post("pdano");

        if ($key=="suksesmandiri96" || true) {
            
//             $data = $this->db->query("SELECT BoANo, (DBoQty - DBoQtyLepas) AS hasil_selisih
// FROM detbook
// WHERE PdANo = '$pdano'
// ORDER BY BoANo DESC")->row();

            $data = $this->db->query("SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0) AS booking FROM trstok WHERE GdANo='0000' AND PdANo= '$pdano'")->row();

            $json['data'] = $data;
            $json['success'] = true;
            $json['msg'] = "Success";

            echo json_encode($json);
        } else {
            echo json_encode(array('success' => false,'msg' => "Invalid key"));
        }
    }


}


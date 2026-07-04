<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Api_pos extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Log_model');
        $this->load->model(array('Log_model','So_model')); 
    }

    public function login()
    {
        $this->load->model('login_m');
        $username = $this->input->POST("u");
        $password = $this->input->POST("p") ;
        $en = $this->input->post("key");
        $data = $this->db->query("SELECT a.UsrANo no_user,a.UsrKd username,a.UsrNm users,a.UsrPswd pass_user,b.UsrGrpNm FROM msuserid a
           LEFT JOIN msusergroup b on a.UsrGrpANo=b.UsrGrpANo WHERE a.UsrKd='$username' and a.UsrPswd='$password' ")->result_array();
        
        if($en=="suksesmandiri96" and !empty($data)){
          echo json_encode(array('success' => '1','data' => @$data));

      }else{
       echo json_encode(array('success' => '0','data' => "Invalid key"));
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

public function getallproduk()
{
    $en = $this->input->post("key");
    $key = $this->input->post("keyword");
    $order = $this->input->post("order");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT 
            a.PdANo id,
            a.PdNm nama,
            b.MrNm merk,
            c.PdHrgJKNet hjk,
            c.PdHrgBeliNet hpp,
            c.PdHrgJKMinNet hjkmin,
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
            where (a.SaANo like '%$key' or a.SaNm like '%$key%') limit 1")->row();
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
public function insert_tempo()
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
        } elseif (convert_rupiah($harga)<convert_rupiah($hjkmin) 
            && convert_rupiah($harga)>=convert_rupiah($hpp)) {
            $app = "APROVAL HJK";
        } elseif (convert_rupiah($harga) < convert_rupiah($hpp)) {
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
        } elseif (convert_rupiah($harga)<convert_rupiah($hjkmin) 
            && convert_rupiah($harga)>=convert_rupiah($hpp)) {
            $app = "APROVAL HJK";
        } elseif (convert_rupiah($harga) < convert_rupiah($hpp)) {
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
            b.MrNm merk,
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
                where (a.CsANo like '%$key' or a.CsMbNo like '%$key' or a.CsNm like '%$key%') limit 100")->row();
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

public function getlistseri()
{
    $en = $this->input->post("key");
    $kode = $this->input->post("kode");
    if ($en=="suksesmandiri96" || true) {
        $data = $this->db->query("SELECT b.PdSeri seri from  trstok b
            where b.PdANo='$kode' GROUP BY b.PdSeri")->result_array();
        $json['data'] = $data;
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

public function getpromoproduk()
{
    $en = $this->input->post("key");
    $pdano = $this->input->post("pdano");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT a.PdANo, d.* FROM detdiscprod a INNER JOIN trdisc d ON a.DcANo=d.DcANo 
            WHERE d.DcLock='N' 
            AND a.PdANo='$pdano'
            AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN d.DcTgl1 AND d.DcTgl2
            UNION ALL
            SELECT c.PdANo, d.* FROM detdiscmerk b
            INNER JOIN msprod c ON b.MrANo=c.MrANo
            INNER JOIN trdisc d ON d.DcANo=b.DcANo
            WHERE d.DcLock='N'
            AND c.PdANo='$pdano' 
            AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN d.DcTgl1 AND d.DcTgl2")->row();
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
            'konter' => $row->konter,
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
    $key = $this->db->query("SELECT a.PdANo,a.PdNm,a.MrANo,a.PdSat,b.MrNm,c.PdHrgPL,c.PdHrgJKNet,c.PdHrgJKMinNet,c.PdHrgBeliNet FROM msprod a
        left join msmerk b on a.MraNo=b.MraNo 
        left join mspdhrg c on a.PdANo=c.PdANo
        where (a.PdANo like '%".$PdANo."' OR a.PdNm LIKE '%".$PdANo."%')
        and a.PdLock='N' limit 1")->row();
    $SOTgl = date('Ymd');
    $cek = $this->db->query("SELECT a.PdHrgJKNet,a.PdHrgBeliNet FROM mspdhrg a WHERE a.PdANo = '".@$key->PdANo."'")->row();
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
        LEFT JOIN mspdhrg c ON c.PdANo=b.PdANo
        WHERE a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C')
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
            LEFT JOIN mspdhrg c ON c.PdANo=b.PdANo
            WHERE b.PdANo = '".$key->PdANo."'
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



public function get_search_sales()
{
    $en = $this->input->post("key");
    $cari = $this->input->post("keyword");
    if ($en=="suksesmandiri96") {
        $key = $this->db->query("SELECT * FROM mssales a
            where (a.SaANo like '%$cari%' or a.SaNm like '%$cari%') limit 100")->result_array();

        echo json_encode(array('success' => true,'sales' => $key));
    }else{
        echo json_encode(array('success' => false, 'msg' => "Invalid key"));
    }
}




public function get_search_customer(){
    $en = $this->input->post("key");
    $key = $this->input->post("keyword");
    $cari=$this->input->post("cari");
    if ($en=="suksesmandiri96") {

        if($cari=="nama"){
          $key = $this->db->query("SELECT * FROM mscust a
            where (a.CsANo like '%$key%' or a.CsMbNo like '%$key%' or a.CsNm like '%$key%') limit 100")->result_array();
          echo json_encode(array('success' => true,'customer' => $key));

      }else{
         $key = $this->db->query("SELECT * FROM mscust a
            where  a.CsMbNo='$key'")->result_array();
         echo json_encode(array('success' => true,'customer' => $key));

     }



 } else{
    echo json_encode(array('success' => false,'customer' => false, 'msg' => "Invalid key"));
}
}




public function getTagPromo(){
 $en = $this->input->post("key");
 $key = $this->input->post("keyword");
 if ($en=="suksesmandiri96") {
    $key = $this->db->query("SELECT a.TgANo,a.TgNm,a.TgKet FROM mssotagpromo a
        where (a.TgANo like '%$key%' or a.TgNm like '%$key%') limit 100")->result_array();
    echo json_encode(array('success' => true,'tag_promo' => $key));
} else{
    echo json_encode(array('success' => false,'tag_promo' => false, 'msg' => "Invalid key"));
}
}

public function get_SQ()
{
    $en = $this->input->post("key");
    $nosq = $this->input->post("nosq");
    if ($en=="suksesmandiri96") {
        $cek = $this->db->query("SELECT * from trsq a where a.SOANo like '%$nosq' order by a.SOANo desc limit 1")->row();
        $data = $this->db->query("SELECT
            z.SOAlmt,z.SOKet,z.CsANo,z.SOCsNm,
            e.PdANo pdano,
            e.PdNm pdnm,
            b.MrNm merk,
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
            FROM trsq z 
            left join detsq a on a.SOANo=z.SOANo
            left join trsq f on a.SOANo=f.SOANo
            left join mssales g on g.SaANo=f.SOSales
            left join msprod e on e.PdANo=a.PdANo
            left join msmerk b on e.MraNo=b.MraNo 
            left join mspdhrg c on a.PdANo=c.PdANo
            left join mssupp d on e.SpANo=d.SpANo
            where a.SOANo='".@$cek->SOANo."'
            order by a.PdANo ASC")->result();
        echo json_encode(array('tempo' => $data));
    } else {
        echo json_encode(array('tempo' => false,'msg' => "Invalid key"));
    }
}



function getPromo()
{
    $member = $this->input->post("member");
    $PdANo = $this->input->post("keyword");
    $qty = $this->input->post("qty");
    $seri =  $this->input->post("seri");
    $key = $this->db->query("SELECT a.*,b.MrNm,c.PdHrgPL,c.PdHrgJKNet,c.PdHrgJKMinNet,c.PdHrgBeliNet FROM msprod a
        left join msmerk b on a.MraNo=b.MraNo 
        left join mspdhrg c on a.PdANo=c.PdANo
        where a.PdANo ='".$PdANo."'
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
        LEFT JOIN mspdhrg c ON c.PdANo=b.PdANo
        WHERE a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C')
        AND ((a.DcIncJam='N' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2) OR 
        (a.DcIncJam='Y' AND $SOTgl BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
        order by a.DcAkum ASC, a.DcJns desc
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
            LEFT JOIN mspdhrg c ON c.PdANo=b.PdANo
            WHERE b.PdANo = '".$key->PdANo."'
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

// formula
    if (@$key->PdFormula=="Y") {
        $dtfml = $this->db->select("a.DetQty, d.MraNo, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
        ->from("mspdformula a")
        ->join("msprod b","a.DetPdANo=b.PdANo")
        ->join("mspdhrg c","b.PdANo=c.PdANo")
        ->join("msmerk d","b.MrANo=d.MrANo","left")
        ->where("a.PdANo", @$key->PdANo)
        ->get()->result();

        $hrgfml = str_replace(',', '', $hrg); // PROMO NENG KENE MBOK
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

        $result = array();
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


            
        $result[] = array(
        'pdano' => @$row->PdANo, 
        'pdnm' => @$row->PdNm, 
        'hjkmin' => $hrg_hjkmin,
        'merk' => @$row->MrNm,
        'pdsat' =>  $key->PdSat,
        'stok' => $total_stok->stok,
        'dis' => $txt_dis,
        'hjk' => $hrg_sat,
        'hpp' => $hrg_hpp,
        'dcket' => $ket,
    );

      

            $hrg_total += ($row->DetQty*$hrg_sat);
            $hrg_total_hjkmin += ($row->DetQty*$hrg_hjkmin);
            $hrg_total_hpp += ($row->DetQty*$hrg_hpp);
        }

            echo json_encode(array('produk' => $result));
       
    }else{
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
   
}


function otorisasi_tdp(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','aptdp')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');

    if ($query->num_rows()==1){   
        $arr = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);

    }else{
        $arr= array(
            'pesan' => 'Login gagal, Akses ditolak',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
}

function otorisasi_hpp(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','apso2')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');

    if ($query->num_rows()==1){   
        $arr = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);
    }else{
        $arr = array(
            'pesan' => 'Login gagal',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
}

function otorisasi_hjkmin(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','apso1')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');

    if ($query->num_rows()==1){   
        $arr = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);

    }else{
        $arr = array(
            'pesan' => 'Login gagal',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
}

function cari_gir(){
    $keyword = $this->input->post("REFID");
    $result = $this->db->query(" SELECT GiNo,(GiRp-GiUsed) sisa,GiLock,GiKet,GiRp,GiUsed,GiTglCair,GiTglTrans,GiTglTmpo, b.BnNm,a.BnANo no_bank FROM trgiro a
        LEFT JOIN msbank b ON a.BnANo=b.BnANo
        WHERE GiNo LIKE '$keyword'
        AND GiJns='M'");
    $row = $result->row();

    if (isset($row->GiNo)) {
        if(!empty($row->GiTglTrans)&&!empty($row->GiTglCair)&&!empty($row->GiTglTmpo)){
            if ($row->GiLock == "Y") {
             echo json_encode(array('success' => false, 'data' => 'Giro '.$keyword.' sudah di Lock dan tidak dapat digunakan' ));

         } else {
            $json['success'] = true;
            $json['data'] = $result->result_array();
            echo json_encode($json);
        }

    }else{
        echo json_encode(array('success' => false, 'data' => 'Giro '.$keyword.' tidak dapat digunakan' ));

    }

} else {

    echo json_encode(array('success' => false, 'data' => 'Giro Masuk '.$keyword.' tidak ditemukan' ));
}

}

function cari_voc(){
    $keyword = $this->input->post("REFID");
    $result = $this->db->query("SELECT * FROM trvoucher WHERE VoNo LIKE '$keyword'");
    $row = $result->row();
    if (isset($row->VoNo)) {
        if (intval($row->VoTglExp) < date("Ymd")) {
            echo json_encode(array('success' => false, 'data' => 'Voucher '.$keyword.' sudah expired pada tanggal' ));

        } elseif ($row->BSOANo != "") {
            echo json_encode(array('success' => false, 'data' => 'Voucher '.$keyword.' sudah terpakai untuk pembayaran' ));

        } elseif ($row->VoLock == "Y") {
            echo json_encode(array('success' => false, 'data' => 'Voucher '.$keyword.' sudah di Lock dan tidak dapat digunakan' ));
        } else {
            $json['success'] = true;
            $json['data'] = $result->result_array();
            echo json_encode($json);
        }
    } else {

        echo json_encode(array('success' => false, 'data' => 'Kode Voucher '.$keyword.' tidak ditemukan' ));
    }

    
}

function cari_trf(){
    $keyword = $this->input->post("REFID");
    $result = $this->db->query("SELECT a.TfANo,(TfRp-TfUsed) sisa,a.BnANo kodebank,a.TfNmBank bank,a.TfLock,b.BnNm FROM trtransfer a 
        LEFT JOIN msbank b ON a.BnANo=b.BnANo WHERE a.TfANo LIKE '$keyword' AND a.TfJns='M'");
    $row = $result->row();
    if (isset($row->TfANo)) {
        if ($row->TfLock=="Y") {
            echo json_encode(array('success' => false, 'data' => 'Transfer Masuk '.$keyword.' sudah di Lock dan tidak dapat digunakan' ));
        } else {
            $json['success'] = true;
            $json['data'] = $result->result_array();
            echo json_encode($json);
        }
    } else {
        echo json_encode(array('success' => false, 'data' => 'Transfer Masuk '.$keyword.' tidak ditemukan' ));
    }
}

function cari_ret(){

    $keyword = $this->input->post("REFID");
    $result = $this->db->query("SELECT * from 
        (select a.RJANo,a.RJKet,a.RJRefBSO, SUM(b.DRJQty*b.DRJHrgSatNet) harga,a.RJTglBM from trrjtr a
        LEFT JOIN detrjtr b on a.RJANo=b.RJANo WHERE a.RJANo LIKE '%$keyword%'
        UNION ALL
        SELECT a.RJANo,a.RJKet,a.RJRefBSO, SUM(b.DRJQty*b.DRJHrgSatNet) harga,a.RJTglBM FROM trretj a
        INNER JOIN detretj b ON a.RJANo=b.RJANo WHERE a.RJANo LIKE '%$keyword%') a
        where a.RJTglBM<>''
        ORDER BY a.RJANo desc
        limit 1");
    $row = $result->row();
    if (isset($row->RJANo)) {
        if ($row->RJRefBSO!="") {
            echo json_encode(array('success' => false, 'data' => 'retur jual '.$keyword.' tidak dapat digunakan' ));
        } else {
         $json['success'] = true;
         $json['data'] = $result->result_array();
         echo json_encode($json);
     }
 } else {

    echo json_encode(array('success' => false, 'data' => 'Retur '.$keyword.' tidak ditemukan' ));
}

}
public function insert_bayar(){

    // 'BSOANo' => $this->So_model->get_byr_id($SOANo),
    $key = $this->input->post("key");
    if ($key=="suksesmandiri96") {
        $tr = array(
            'BSOTgl' => date('Ymd'),
            'TBANo' => $this->input->post('TBANo'),
            'BSORefNo' => $this->input->post('ref'),
            'BSOBank' => $this->input->post('bank'),
            'BSOKet' => $this->input->post('ket'),
            'BSORp' => convert_rupiah($this->input->post('BSORp')),
            'BSOKbl' => convert_rupiah($this->input->post('BSOKbl')),
            'BSOBiaya' => convert_rupiah($this->input->post('BSOBiaya')),
            'BSOLsUsr' => $this->input->post('lsUsr'),
            'ip' => $this->input->post('ip'),
            'BSOLsUpd' => date("YmdHis"),

        );

        $cek = $this->db->insert("byrso_tmp", $tr);
        echo json_encode(array('pesan' => 'OK', 'data' =>$cek ));

    }else{
     echo json_encode(array('pesan' => 'OK', 'data' =>'inavlid key' ));

 }


}





public function cek_akses(){
    $user_id = $this->input->post("user_id");
    $akses = $this->input->post("akses");
    $query =$this->db->query("SELECT u.UsrANo,g.UsrGrpANo,a.UsrGrpAkses AS akses FROM msuserid u 
        LEFT JOIN msusergroup g ON u.UsrGrpANo=g.UsrGrpANo
        LEFT JOIN msuserakses a ON a.UsrGrpANo=g.UsrGrpANo
        WHERE u.UsrANo='$user_id' AND a.UsrGrpAkses='$akses'")->row();

    if ($query) {
        echo json_encode(array('success' => true, 'akses' => "1"));
    }else{
        echo json_encode(array('success' => false, 'akses' => "0"));
    }
}


public function cetak_produk(){
    $id = $this->input->post("id");
    $key = $this->input->post("key");
    if ($id!=NULL) {
        if ($key=="suksesmandiri96") {
            $data = array(
                'SOdata' => $this->So_model->get_by_id(str_replace("_","/",$id)),
                'SO_pd'  => $this->So_model->get_produk_so(str_replace("_","/",$id)),
                'bayar'  => $this->So_model->get_bayar_so(str_replace("_","/",$id)),
            );
            echo json_encode($data);
        } 
    } 
}


public function simpaDATA()
{
    $user = $this->input->post("user");
    $ip = $this->input->post("ip");
    $tipeSo = $this->input->post("tipeSo");
    $SOANo = $this->get_new_soID();
    $soTot = $this->input->post("soTot");
    $soValue = $this->input->post("soValue");
    

    
    $tr = array(
        'SOANo' => $SOANo,
        'SOTgl' => date('Ymd'),
        'SOJam' => date('H:i'),
        'SOSales' => $this->input->post('noSales'),
        'CsANo' => $this->input->post('csno'),
        'SOCsNm' => strtoupper($this->input->post('namaCust')),
        'SOAlmt' => strtoupper($this->input->post('alamat')),
        'SOKet' => strtoupper($this->input->post('SOKet')),
        'SOTipe' => $tipeSo,
        'SOPOS' => 'N',
        'SOTotByr' => $soTot,
        'SOValue' => $soValue,
        'SOUsr' => $this->input->post('user'),
        'SOLsUpd' => date("YmdHis"),

    );
    $cek = $this->db->insert("trso", $tr);
    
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
        );
        $this->db->insert("detsq",$det);
    }
    $this->db->query("DELETE FROM tempo WHERE ip='$ip' and status='mobile'");
    echo json_encode(array('pesan' => "OK", 'soano' => $SOANo));
}
public function get_new_soID($p = "SO")
{
    $soID = "";
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    $user = $this->session->userdata('user_id');
    $q = $this->db->where("SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
    ->get('trso',9);
    if ($q->num_rows()==0) {
      $soID = $pre.date('ymd').'/001';   
  } else {
      $q = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED))+1 AS newid",FALSE)
      ->from('trso a')
      ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
      ->get()->row();
      $soID = $pre.date('ymd').'/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);
  }
  return $soID;
}
function get_byr_id($so=''){
    if ($so!='') {
      $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.BSOANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
      ->from("byrso a")
      ->where("LEFT(a.BSOANo,15) ='$so'",NULL,FALSE)
      ->get()->row();
      $id=$so."-BY".str_pad($q->newid,2,'0',STR_PAD_LEFT);
      return $id;
  }
}

public function insert_produk($soano){
    $detso= $this->input->post('array');
    $detso = str_replace("[NO_SO]", $soano, $detso);
    $this->db->query($detso);
}

public function insert_tagPromo($soano){
    $TgANo = $this->input->post("TgANo");
    if(!$TgANo==""){
        if ($soano!="" && $soano!="0" && strlen($soano)==15) {
            $this->db->query("DELETE FROM trsotagpromo WHERE SOANo = '$soano'");
        }
        $TgANo = str_replace("[NO_SO]", $soano, $TgANo);
        $this->db->query($TgANo);
    }


}

public function insertAll() 
{
    $SOANo = $this->get_new_soID();
    $user = $this->input->post('users');
    $ip = $this->input->post('ip');
    $ket = "i";
    $key = $this->input->post("key");
    
    if ($key=="suksesmandiri96") {

        $trso = array(
            'SOANo' => $SOANo,
            'SOTgl' => ($this->input->post('SOTgl')!=""?tgl_convert($this->input->post('SOTgl')):date('Ymd')),
            'SOJam' => date('H:i'),
            'SOSales' => $this->input->post('SaANo'),
            'CsANo' => $this->input->post('csno'),
            'SOCsNm' => $this->input->post('csnm'),
            'SOAlmt' => $this->input->post('so_alamat'),
            'SOKet' => $this->input->post('SOKet'),
            'SOTipe' => ($this->input->post('SOTipe')!=""?$this->input->post('SOTipe'):"K"),
            'SOPOS' => 'N',
            'SOLsUpd' => date('ymdHi'),
            'SOLsUsr' => $user,
            'SOTglFnlz' => '',
            'SOPrnFnlz' => '0',
            'SOValue' => convert_rupiah($this->input->post('SOValue')),
            'SOKetFnlz' => '',
            'SOUsr' => $this->input->post('users'),
            'SOprmVou' => '0',
            'SOHK' => 'N',
            'SOCop' => 'N',
            'SOTag' => 'SUNMI',
            'SOFP' => $this->input->post('SOFP'),
        );
        $this->db->insert('trso',$trso);
        $this->insert_produk($SOANo);
        $this->insert_tagPromo($SOANo);

        $dtbyr = $this->db->query("SELECT * FROM byrso_tmp WHERE ip='$ip'")->result();
        foreach ($dtbyr as $row) {
            $BSOANo = $this->get_byr_id($SOANo);
            $this->db->query("INSERT INTO byrso (BSOANo,BSOBank,BSOBiaya,BSOKbl,BSOKet,BSOLsUpd,BSOLsUsr,BSORefNo,BSORp,BSOTgl,TBANo) 
                VALUES ('$BSOANo','".$row->BSOBank."','".$row->BSOBiaya."','".$row->BSOKbl."','".$row->BSOKet."','".$row->BSOLsUpd."','".$row->BSOLsUsr."'
                ,'".$row->BSORefNo."','".$row->BSORp."','".$row->BSOTgl."','".$row->TBANo."')");

        //simpan pembayaran
            if ($SOANo!="" && $SOANo!="0") {
                $dtbyr = $this->db->query("SELECT * FROM byrso a LEFT JOIN mstpbyr b on a.TBANo=b.TBANo WHERE a.BSOANo LIKE '$SOANo%'")->result();
                foreach ($dtbyr as $row) {
                   $tp = $row->TBJenis;
                   $bsorp =  $row->BSORp;
                   if ($tp=="G") {
                    $this->db->query("UPDATE trgiro SET GiUsed = GiUsed + ($bsorp) WHERE GiNo='".$row->BSORefNo."'");
                } elseif($tp=="T"){
                    $this->db->query("UPDATE trtransfer SET TfUsed = TfUsed + ($bsorp) WHERE TfANo='".$row->BSORefNo."'");
                } elseif($tp=="V") {
                    $this->db->query("UPDATE trvoucher SET BSOANo='', VoLsUpd='".date('ymdHi')."', 
                      VoLsUsr='".$this->input->post('users')."' WHERE VoNo='".$row->BSORefNo."'");
                } elseif($tp=="R"){
                    $this->db->query("UPDATE trretj SET RJRefBSO='".$row->BSOANo."' WHERE RJANo='".$row->BSORefNo."'");
                    $this->db->query("UPDATE trrjtr SET RJRefBSO='".$row->BSOANo."' WHERE RJANo='".$row->BSORefNo."'");
                }
            }
        }
    }

    $this->db->query("DELETE FROM byrso_tmp WHERE ip='$ip'");


//simpan tag promo
    //update value bayar
    if ($SOANo!="" && $SOANo!="0") {
        $this->db->query("UPDATE trso 
            SET SOTotByr=(SELECT SUM(BSORp - BSOKbl) tot_bayar FROM byrso WHERE BSOANo LIKE '$SOANo%')
            WHERE SOANo='$SOANo'");
    }
    $this->Log_model->log("CREATE SO ".$SOANo." Customer: ".$this->input->post('csnm')." tot :".$this->input->post('SOValue'));
        // rseset


    echo json_encode(array('simpan' => true,'no_so' =>$SOANo, 'BSOANo' => ""));
}else{
    echo json_encode(array('simpan' => false,'no_so' =>"", 'BSOANo' => ""));

}

}

public function get_byrso_temp(){
    $en = $this->input->post("key");
    $ip = $this->input->post("ip");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT a.BSOANo,a.BSOTgl,a.TBANo,a.BSORefNo,a.BSOBank,a.BSOKet,a.BSORp,a.BSOKbl,a.BSOBiaya,a.BSOLsUpd,a.BSOLsUsr,a.ip,b.TBKet from  byrso_tmp a left join mstpbyr b on a.TBANo=b.TBANo where a.ip ='$ip'")->result_array();
        $json['data'] = $data;
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }
    
}



public function delete_byrso_temp(){

    $en = $this->input->post("key");
    $ip = $this->input->post("ip");
    $id = $this->input->post("id");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("DELETE FROM byrso_tmp WHERE BSOANo='$id' and ip='$ip'");
        $json['success'] = true;
        $json['msg'] = "Success";
        echo json_encode($json);
    } else {
        echo json_encode(array('success' => false,'msg' => "Invalid key"));
    }

}



public function ceking_byrso_temp(){
    $en = $this->input->post("key");
    $ip = $this->input->post("ip");
    if ($en=="suksesmandiri96") {

        $data = $this->db->query("SELECT * from  byrso_tmp  where ip ='$ip'")->result_array();
        $total = $this->db->query("SELECT SUM(BSORp) AS total, BSOKbl FROM byrso_tmp WHERE ip='$ip'")->result_array();

        if(!empty($data)){
            echo json_encode(array('success' => true,'data'=>$total));

        }else{
            echo json_encode(array('success' => false,'data'=>"0"));
        }
    }
}


public function listBank(){
    $en = $this->input->post("key");
    if ($en=="suksesmandiri96") {
        $data = $this->db->query("SELECT BnANo,CONCAT (BnANo,'-',BnNm) AS bank FROM  msbank")->result_array();
        if(!empty($data)){
            echo json_encode(array('success' => true,'data'=>$data));

        }else{
            echo json_encode(array('success' => false,'data'=>'kosong'));
        }
    }

}

public function get_tipebayar()
{
    $en = $this->input->post("key");
    if ($en=="suksesmandiri96") {
        $result = $this->db->query("SELECT CONCAT(TBANo,'-',TBKd) AS tipe_bayar FROM mstpbyr 
            WHERE TBLock!='Y' 
            AND (TBTrans='S' OR TBTrans='A')")->result_array();
        $json['success'] = true;
        $json['data'] = $result;
        echo json_encode($json);
    }else{
        echo json_encode(array('success' => false, 'data' => "Invalid key"));
    }
}






}


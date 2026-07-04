<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class So_model extends CI_Model
{

  public $table = 'detso';
  public $id = 'SOANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }
  public function generate_no_faktur()
  {
        // Ambil tahun & bulan saat ini
        $tahun = date('y'); // misal 25
        $bulan = date('m'); // misal 08

        // Prefix
        $prefix = "FJ/SAP/{$tahun}/{$bulan}/";

        // Cari nomor urut terakhir di database
        $this->db->like('inv', $prefix);
        $this->db->from('trso');
        $count = $this->db->count_all_results();

        // Urut terakhir + 1
        $next = $count + 1;

        // Format dengan 4 digit nol depan
        $no_urut = str_pad($next, 4, '0', STR_PAD_LEFT);

        // Gabungkan
        $no_faktur = $prefix . $no_urut;

        return $no_faktur;
      }
    // get all
      function get_all()
      {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
      }

      function get_id_so($id)
      {
        $q = $this->db->select("*")
        ->from("trso a")
        ->join("mscust c","c.CsANo=a.CsANo","left")
        ->join("mssales s","a.SOSales=s.SaANo","left")
        ->where("a.SOANo", $id)
        ->group_by("a.SOANo");
        return $this->db->get()->row();
      }

    // get data by id
      function get_by_id($id)
      {
        $q = $this->db->select("a.*,b.*,GROUP_CONCAT(DISTINCT s.SaNm) sales,c.*, d.UsrNm as nama_user")
        ->from("trso a")
        ->join("detso b","a.SOANo=b.SOANo", "LEFT")
        ->join("mssales s","s.SaANo=b.DSOSales", "LEFT")
        ->join("mscust c","c.CsANo=a.CsANo", "LEFT")
        ->join("msuserid d","a.SOUsr=d.UsrANo", "LEFT")
        ->where("a.SOANo", $id)
        ->group_by("a.SOANo");
        return $this->db->get()->row();
      }

    // get total rows
      function total_rows($key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("a.SOANo")
        ->from("trso a")
        ->join("detso e","a.SOANo=e.SOANo")
        ->join('trretj rj','a.SOANo=left(rj.RJANo,15)','left')
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("msmerk m","m.MrANo=f.MrANo","LEFT")
        ->join("mssales s","s.SaANo=e.DSOSales","LEFT")
        ->join("mscust c","c.CsANo=a.CsANo","LEFT")
        ->join("msuserid u","u.UsrANo=a.SOUsr","LEFT")
        ->join("trsotagpromo p","p.SOANo=a.SOANo","LEFT")
        ->join("mssotagpromo o","o.TgANo=p.TgANo","LEFT")
        ->where("a.id_cabang", $this->session->userdata('id_cabang'))
        ->group_by("a.SOANo");


    //if ($key!="") {
        if (isset($param['kode']) && $param['kode']!="") {
          $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        } else {
          $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
    //}

        if ($param['kolom']!="a.SOANo") {
          $q = $q->order_by("a.SOANo", "DESC");
        }
        if (isset($param['lunas']) && $param['lunas']!="") {
          $q = $q->where("IF((a.SOValue- IFNULL(rj.TotalRetur,0) ) <= (a.SOTotByr), 'L','B') ='".$param['lunas']."' ");

        }

        if (isset($param['kirim']) && $param['kirim']!="") {
          if ($key=='') {
            $q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");
          }$q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");

        }
        if (isset($param['kode_field']) && $param['kode_field']!="" ) {
          $q = $q->where($param['kode_field']." LIKE '%".$param['kode']."%'", null,  false);
        }
        if (isset($param['input2']) && $param['input3']!="" ) {
          $q = $q->where("a.SOTgl between '".tgl_convert($param['input2'])."' and '".tgl_convert($param['input3'])."'", null,  false);
        }


        return $q->get()->num_rows();
      }

    // get data with limit and search
      function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order = "DESC") {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("a.*, u.UsrNm kasir, GROUP_CONCAT(DISTINCT s.SaNm) sanm_all, 
          GROUP_CONCAT(DISTINCT oa.TgNm SEPARATOR ', ') TgNm, IFNULL(DATEDIFF(NOW(),DATE(a.SOTglFnlz)),0) umur, rj.TotalRetur")
        ->from("trso a")
        ->join("detso e","a.SOANo=e.SOANo")
        ->join('trretj rj','a.SOANo=left(rj.RJANo,15)','left')
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("msmerk m","m.MrANo=f.MrANo","LEFT")
        ->join("mssales s","s.SaANo=e.DSOSales","LEFT")
        ->join("mscust c","c.CsANo=a.CsANo","LEFT")
        ->join("msuserid u","u.UsrANo=a.SOUsr","LEFT")
        ->join("trsotagpromo p","p.SOANo=a.SOANo","LEFT")
        ->join("mssotagpromo o","o.TgANo=p.TgANo","LEFT")
        ->join("trsotagpromo pa","pa.SOANo=a.SOANo","LEFT")
        ->join("mssotagpromo oa","oa.TgANo=pa.TgANo","LEFT")
        ->where("a.id_cabang", $this->session->userdata('id_cabang'))
        ->where('a.SOTgl != ""')
        ->limit($limit,$start)
        ->order_by("a.SOTgl", $order)
        ->order_by("a.SOANo", $order)
        ->group_by("a.SOANo");

        if ($param['kolom']!="a.SOANo") {
          $q = $q->order_by("a.SOANo", "DESC");
        }

        if (isset($param['kode']) && $param['kode']!="") {
          $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        } else {
          $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['lunas']) && $param['lunas']!="") {

          $q = $q->where("IF((a.SOValue- IFNULL(rj.TotalRetur,0) ) <= (a.SOTotByr), 'L','B') ='".$param['lunas']."'");


          // if ($param['lunas']=='BT') {
          //   $q = $q->where("IFNULL(DATEDIFF(NOW(),DATE(a.SOTglFnlz)),0) >= 30 AND a.SOValue > a.SOTotByr");
          // } else {
          //   $q = $q->where("IF(a.SOValue <= a.SOTotByr, 'L','B') = '".$param['lunas']."'");
          // }
        }

        if (isset($param['kirim']) && $param['kirim']!="") {
          if ($key=='') {
            $q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");
          }$q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");

        }
        if (isset($param['kode_field']) && $param['kode_field']!="" ) {
          $q = $q->where($param['kode_field']." LIKE '%".$param['kode']."%'", null,  false);
        }
        if (isset($param['input2']) && $param['input3']!="" ) {
          $q = $q->where("a.SOTgl between '".tgl_convert($param['input2'])."' and '".tgl_convert($param['input3'])."'", null,  false);
        }

        return $q->get()->result();
      }

      function mdl_total_rows($key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("a.SOANo")
        ->from("trso a")
        ->join("detso e","a.SOANo=e.SOANo")
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("mssales s","s.SaANo=a.SOSales","LEFT")
        ->join("mscust c","c.CsANo=a.CsANo","LEFT")
        ->where('a.SOTgl != ""')
        ->group_by("a.SOANo");

        if ($key!="") {
          if (isset($param['kode']) && $param['kode']!="") {
            $q = $q->where("(".$param['kolom_so']." LIKE '%".$key."%')",NULL,FALSE);
          } else {
            $q = $q->where("(".$param['kolom_so']." LIKE '%".$key."%')",NULL,FALSE);
          }
        }

        if (isset($param['f']) && $param['f']!="") {
          $q = $q->where("IF((a.SOTglFnlz)='', '0','1') ='".$param['f']."'");
        }

        $detso = false;
        if (isset($param['lunas']) && $param['lunas']!="") {
          $detso = true;
          $q = $q->where("IF(a.SOValue <= a.SOTotByr, 'L','B') = '".$param['lunas']."'");
        }

        if (isset($param['kirim']) && $param['kirim']!="") {
          if ($key=='') {
            $q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");
          }$q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");

        }
        if (isset($param['pos']) && $param['pos']!="") {
          $q = $q->where("a.SOPOS", $param['pos']);
        }
        if (isset($param['input1']) && $param['input1']!="") {
          $q = $q->where("a.SOKet like  '%".$param['input1']."%'", null, false);
        }
        if (isset($param['tipe']) && $param['tipe']!="") {
          $q = $q->where("a.SOTipe", $param['tipe']);
        }
        if (isset($param['kode']) && $param['kode']!="" ) {
          $q = $q->where("(e.PdANo LIKE '%".$param['kode']."%' OR f.PdNm LIKE '%".$param['kode']."')", null,  false);

        }

        return $q->get()->num_rows();
      }
// modal tag promo
      function mdl_tag_promodata($limit, $start = 0, $key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("*")
        ->from("mssotagpromo a")
        ->where("a.TgLock","N")
        ->limit($limit,$start);

        if ($key!="") {
          $q = $q->where("(".$param['kolom_tagpromo']." LIKE '%".$key."%')",NULL,FALSE);
        }

        return $q->order_by("a.TgNm", "DESC")->get()->result();
      }

    // get data with limit and search
      function mdl_get_limit_data($limit, $start = 0, $key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("*")
        ->from("trso a")
        ->join("detso e","a.SOANo=e.SOANo")
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("mssales s","s.SaANo=a.SOSales","LEFT")
        ->join("msuserid u","u.UsrANo=a.SOUsr","LEFT")
        ->join("mscust c","c.CsANo=a.CsANo","LEFT")
        ->where('a.SOTgl != ""')
        ->limit($limit,$start)
        ->group_by("a.SOANo");

    //if ($key!="") {
        if (isset($param['kode']) && $param['kode']!="") {
          $q = $q->where("(".$param['kolom_so']." LIKE '%".$key."%')",NULL,FALSE)
          ->order_by($param['kolom_so'], "DESC");
        } else {
          $q = $q->where("(".$param['kolom_so']." LIKE '%".$key."%')",NULL,FALSE)
          ->order_by($param['kolom_so'], "DESC");
        }
    //}

        if (isset($param['f']) && $param['f']!="") {
          $q = $q->where("IF((a.SOTglFnlz)='', '0','1') ='".$param['f']."'");
        }

        $detso = false;
        if (isset($param['lunas']) && $param['lunas']!="") {
          $detso = true;
          $q = $q->where("IF(a.SOValue <= a.SOTotByr, 'L','B') = '".$param['lunas']."'");
        }

        if (isset($param['kirim']) && $param['kirim']!="") {
          if ($key=='') {
            $q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");
          }$q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");

        }
        if (isset($param['pos']) && $param['pos']!="") {
          $q = $q->where("a.SOPOS", $param['pos']);
        }
        if (isset($param['input1']) && $param['input1']!="") {
          $q = $q->where("a.SOKet like  '%".$param['input1']."%'", null, false);
        }
        if (isset($param['tipe']) && $param['tipe']!="") {
          $q = $q->where("a.SOTipe", $param['tipe']);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
          if (isset($param['kode']) && $param['kode']!="") {
            $q = $q->join("msmerk g","f.MrANo=g.MrANo","LEFT")
            ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
          }
        }
        return $q->order_by("a.SOANo", "DESC")->get()->result();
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

      function isexist_po_no($soID){
        $q = $this->db->where("SOANo",$soID)
        ->get("trso")
        ->num_rows();
        return ($q>0);
      }

    //mendapatkan nomor SO baru
      function get_new_soID($p = "SO")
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
          $q = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED)) AS newid",FALSE)
          ->from('trso a')
          ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
          ->get()->row();

          if ($q->newid>=999) {
            $nextd = date('d')+33;
            $ceknextid = $this->db->where("SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m$nextd'),'%')",'',FALSE)->get('trso',9);
            if ($ceknextid->num_rows()==0) {
              $id = '001';   
            } else {
              $qnext = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED)+1) AS newid",FALSE)
              ->from('trso a')
              ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m$nextd'),'%')",'',FALSE)
              ->get()->row();
              $id = $qnext->newid;
            }
            $soID = $pre.date('ym').$nextd.'/'.str_pad($id, 3, '0', STR_PAD_LEFT);
          }else{
            $q = $this->db->select("MAX(CAST(RIGHT(a.SOANo,3) AS SIGNED)+1) AS newid",FALSE)
            ->from('trso a')
            ->where("a.SOANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
            ->get()->row();
            $soID = $pre.date('ymd').'/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);
          }
        }
        return $soID;
      }

      function isexist_so_no($poID){
        $q = $this->db->where("SOANo",$poID)
        ->get("trso")
        ->num_rows();
        return ($q>0);
      }

    // insert Nomor PO
      function insert_so_no($id = null)
      {
        if ($id!=null) {
          $user = $this->session->userdata('user_id');
          $data = array(
            'SOANo'   => $id,
            'SOTgl'   => '',
            'SOLsUsr' => $user,
            'SOLsUpd' => date('ymdhi'));
          $this->db->insert('trso',$data);
          return true;
        } else {
          return false;
        }
      }


    //insert detail PO
      function insert_detso($ket=NULL)
      {
    //cek produk formula
        $fml = $this->db->where("a.PdANo",$this->input->post("PdANo"))
        ->join("mspdhrg b","a.PdANo=b.PdANo")
        ->get("msprod a")->row();
        if ($fml->PdFormula=="Y") {
          $dtfml = $this->db->select("a.DetQty, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet")
          ->from("mspdformula a")
          ->join("msprod b","a.DetPdANo=b.PdANo")
          ->join("mspdhrg c","b.PdANo=c.PdANo")
          ->where("a.PdANo",$this->input->post("PdANo"))
          ->get()->result();

          $hrgfml = str_replace(',', '', $this->input->post("PdHarga"));
      //hitung sum harga asli
          $hrgasli = 0;
          foreach ($dtfml as $row) {
            $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
          }
          $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;

          $seq = $this->input->post("DSOSeq");
          $qty_paket = $this->input->post("DSOQty");
          $hrg_total = 0;
          $i = 0; $jml_dt = count($dtfml);
          foreach ($dtfml as $row) {
            $i++;
            if ($i == $jml_dt) {  
              $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
            } else {
              $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
            }
            $data = array(
              'SOANo'        => $this->input->post("SOANo"),
              'DSOSeq'       => $seq,
              'PdANo'        => $row->PdANo,
              'PdSeri'       => "",
              'DSOPs1'       => 0,
              'DSOPs2'       => 0,
              'DSOPs3'       => 0,
              'DSORp'        => 0,
              'DSOHrgSatNet' => $hrg_sat,
              'DSOQty'       => ($qty_paket*$row->DetQty),
              'DSOQtyKrm'    => '0',
              'DSOQtyRJ'     => '0',
              'DSOHPP'       => $row->PdHrgBeliNet,
              'DSOstPromo'   => $this->input->post("promo"),
            );
            $this->db->insert("detso",$data);
            $seq++; 
            $hrg_total += ($row->DetQty*$hrg_sat);
          }
        } else {
          $data = array(
            'SOANo'        => $this->input->post("SOANo"),
            'DSOSeq'       => $this->input->post("DSOSeq"),
            'PdANo'        => $this->input->post("PdANo"),
            'PdSeri'       => $this->input->post("PdSeri"),
            'DSOPs1'       => $this->input->post("dis1"),
            'DSOPs2'       => $this->input->post("dis2"),
            'DSOPs3'       => $this->input->post("dis3"),
            'DSORp'        => $this->input->post("disrp"),
            'DSOHrgSatNet' => str_replace(',', '', $this->input->post("PdHarga")),
            'DSOQty'       => $this->input->post("DSOQty"),
        // 'DSOQtyKrm'    => '0',
        // 'DSOQtyRJ'     => '0',
            'DSOHPP'       => convert_rupiah($this->input->post("hpp")),
            'DSOstPromo'   => $this->input->post("promo"),
          );
          if ($this->input->post("ket") == "edit") {
            $data['DSOSeq'] = $this->input->post("seq");
            $kondisi = array(
              'SOANo' => $this->input->post("SOANo"), 
              'PdANo' => $this->input->post("PdANo"),
              'DSOSeq' => $this->input->post("seq"),
            );
            $this->db->update("detso",$data, $kondisi);
          } else {
            $this->db->insert("detso",$data);
          }
        }

    //update so value
        $q = $this->db->query("SELECT SUM(DSOQty*DSOHrgSatNet) totval FROM detso WHERE SOANo='".$this->input->post("SOANo")."'")->row();
        $totval = isset($q->totval)?$q->totval:0;
        $this->db->query("UPDATE trso SET SOValue = $totval WHERE SOANo = '".$this->input->post("SOANo")."'");

        return true;
      }

      function update_refused($tp='', $nilai=0, $refno = "", $BSOANo = "")
      {
       if ($nilai!=0) {
        $user = $this->session->userdata("user_id");
        if ($tp=="G") {
          $this->db->query("UPDATE trgiro SET GiUsed = GiUsed + ($nilai) WHERE GiNo='$refno'");
        } elseif($tp=="T"){
          $this->db->query("UPDATE trtransfer SET TfUsed = TfUsed + ($nilai) WHERE TfANo='$refno'");
        } elseif($tp=="V") {
          $this->db->query("UPDATE trvoucher SET BSOANo='$BSOANo', VoLsUpd='".date('ymdhis')."', 
            VoLsUsr='$user' WHERE VoNo='$refno'");
        }
      }
    }

    function insert_detbyr($ket=NULL)
    {
      $BSOANo = $this->input->post("BSOANo");
      if (trim($BSOANo)!="") {
        $this->delete_byr($BSOANo);
      }

      $user = $this->session->userdata("user_id");
      if (trim($BSOANo)=="") {
        $BSOANo = $this->get_byr_id($this->input->post("SOANo"));
      }
      $data = array(
        'BSOANo'   => $BSOANo,
        'BSOTgl'   => tgl_convert($this->input->post("BSOTgl")),
        'TBANo'    => $this->input->post("TBANo"),
        'BSORefNo' => $this->input->post("giro"),
        'BSOBank'  => $this->input->post("bank"),
        'BSORp'    => convert_rupiah($this->input->post("rp")),
        'BSOKbl'   => convert_rupiah($this->input->post("kembali")),
        'BSOBiaya' => convert_rupiah($this->input->post("biaya")),
        'BSOKet'   => $this->input->post("ket_byr"),
        'BSOLsUpd' => date('ymdhis'),
        'BSOLsUsr' => $user,
        'BSODP'    => $this->input->post("BSODP"),
        'BSOFP'    => $this->input->post("nofp")
      );
      $this->db->insert("byrso",$data);

      $q = $this->db->query("SELECT SUM(BSORp-BSOKbl) totbyr FROM byrso WHERE LEFT(BSOANo,15)=LEFT('".$BSOANo."',15)")->row();
        $totbyr = isset($q->totbyr)?$q->totbyr:0;
        $this->db->query("UPDATE trso SET SOTotByr ='$totbyr' WHERE SOANo = '".substr($BSOANo, 0,15)."'");

  //update giused/tfused
        $tipe = $this->input->post("jenis");
        if ($tipe=="G" || $tipe=="T" || $tipe=="V") {
          $rp = (float) convert_rupiah($this->input->post("rp"));
          $kbl = (float) convert_rupiah($this->input->post("kembali"));

          $this->update_refused($tipe,$rp+$kbl, $this->input->post("giro"),$BSOANo);
        }
        if ($tipe=="R") {
          $rjano = $this->input->post("giro");
          $this->db->query("UPDATE trretj SET RJRefBSO='$BSOANo' WHERE RJANo='$rjano'");
        }

        return $BSOANo;
      }

      function get_bayar($SOANo = null){
        $q = $this->db->query("SELECT * FROM byrso b
          WHERE left(b.BSOANo,15)='".$SOANo."' order by b.BSOTgl desc limit 1");
        return $q->row();
      }

      function get_bayar_so($SOANo = null){
        $q = $this->db->query("SELECT * FROM byrso b LEFT JOIN mstpbyr m ON b.TBANo=m.TBANo
          left join msuserid u on b.BSOLsUsr=u.UsrANo
          WHERE left(b.BSOANo,15)='".$SOANo."' order by b.BSOANo asc");
        return $q->result();
      }

      function get_bayar_so1($SOANo = null){
        $q = $this->db->select("")
        ->from("byrso a")
        ->join('mstpbyr b','a.TBANo=b.TBANo')
        ->like("a.BSOANo",$SOANo)
        ->order_by("a.BSOANo","ASC")
        ->get();
        return $q;
      }

      function delete_byr($BSOANo = ""){
        if ($BSOANo!="" && $BSOANo != "0") {
    //cek ref bayar
          $cek = $this->db->join("mstpbyr b","a.TBANo=b.TBANo","LEFT")
          ->where("a.BSOANo",$BSOANo)->get("byrso a")->row();
          $tipe = "";
          if (isset($cek->BSOANo)) {
            $tipe = $cek->TBJenis;
            $ref = $cek->BSORefNo;
            $nilai = $cek->BSORp + $cek->BSOKbl;

            $this->db->delete("byrso",array('BSOANo' => $BSOANo));

            $q = $this->db->query("SELECT SUM(BSORp) totbyr FROM byrso WHERE LEFT(BSOANo,15)=LEFT('".$BSOANo."',15)")->row();
              $totbyr = isset($q->totbyr)?$q->totbyr:0;

              $this->db->query("UPDATE trso SET SOTotByr = $totbyr WHERE SOANo = '".substr($BSOANo, 0,15)."'");

              if ($tipe=="G" || $tipe=="T" || $tipe=="V") {
                $nilai = (-1) * $nilai;
                if ($tipe=="V") {
                  $BSOANo = "";
                }
                $this->update_refused($tipe, $nilai, $ref, $BSOANo);
              }
              if ($tipe=="R") {
                $this->db->query("UPDATE trretj SET RJRefBSO='' WHERE RJRefBSO='$BSOANo' AND RJANo='$ref'");
              }
            }
          }
        }

        function delete_detso($kondisi){
          $q = $this->db->where($kondisi)
          ->get("detso")->row();
          $seq = isset($q->DSOSeq) ? $q->DSOSeq : 0;
          $this->db->delete("detso", $kondisi);
          $this->db->query("UPDATE detso SET DSOSeq=DSOSeq-1 WHERE DSOSeq>$seq AND SOANo='".$kondisi['SOANo']."'");

  //update so value
          $q = $this->db->query("SELECT SUM(DSOQty*DSOHrgSatNet) totval FROM detso WHERE SOANo='".$kondisi['SOANo']."'")->row();
          $totval = isset($q->totval)?$q->totval:0;
          $this->db->query("UPDATE trso SET SOValue = $totval WHERE SOANo = '".$kondisi['SOANo']."'");
        }

        function delete_tag($kondisi){
          $q = $this->db->where($kondisi)->get("trsotagpromo")->row();
          $this->db->delete("trsotagpromo", $kondisi);

        }

    //get data produk PO
        function get_produk_so($SOANo = null){
          $q = $this->db->select("b.*, c.PdPPN, c.PdKw, c.PdPajak, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet,h.PdHrgJKNet,h.PdHrgJKMinNet, i.SaNm, e.GdANo, e.GdKd, e.GdNm")
          ->from("trso a")
          ->join('detso b','a.SOANo=b.SOANo','LEFT')
          ->join('msprod c','b.PdANo=c.PdANo','LEFT')
          ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
          ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
          ->join('mssales i','b.DSOSales=i.SaANo','LEFT')
          ->join('msgud e','b.DSOGdg=e.GdKd','LEFT')
          ->where("a.SOANo",$SOANo)
          ->order_by("b.DSOSeq","ASC")
          ->get();
          return $q->result();
        }

        function get_produk_sq($SOANo = null){
          $q = $this->db->select("b.*, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet,h.PdHrgJKNet,h.PdHrgJKMinNet,a.SOSales,i.SaNm, e.GdANo, e.GdKd, e.GdNm")
          ->from("trsq a")
          ->join('detsq b','a.SOANo=b.SOANo','INNER')
          ->join('msprod c','b.PdANo=c.PdANo','LEFT')
          ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
          ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
          ->join('mssales i','i.SaANo=a.SOSales','LEFT')
          ->join('msgud e','b.DSOGdg=e.GdKd','LEFT')
          ->where("a.SOANo",$SOANo)
          ->order_by("b.DSOSeq","ASC")
          ->get();
          return $q->result();
        }

    // insert data
        function insert($data)
        {
          $this->db->insert('trso', $data);
        }

        function set_akun($where){
          $query = $this->db->query("SELECT * FROM mssetjuoto 
            WHERE SJoTrans='$where'")->row();

          return ($query->AcPKd);
        }

        function insert_djurnal($data)
        {
          $this->db->insert('detjuoto', $data);
        }


        function insert_trjurnal($data)
        {
          $this->db->insert('trjuoto', $data);
        }

    // update data
        function update($id, $data)
        {
          $this->db->update('trso', $data, array('SOANo' => $id));
        }

        function update_limit($id, $limit)
        {
          $this->db->update('mscust', array('CsLimit' =>  $limit ), array('CsANo' => $id));
        }


        function update_point($id, $point)
        {
          $this->db->update('mscust', array('CsPoinAwal' =>  $point ), array('CsANo' => $id));
        }

        function update_print($id){
          $this->db->query("
            UPDATE trso 
            SET SOPrint = IFNULL(SOPrint, 0) + 1 
            WHERE SOANo = '".$id."'
            ");
        }

    // delete data
        function delete($id)
        {
          if ($id!="" && $id!="0") {
            $this->db->delete("trso", array($this->id => $id));
            $this->db->delete("detso", array("SOANo" => $id));
            $this->db->query("delete from byrso WHERE LEFT(BSOANo,15)='".$id."'");
          }
        }

        function login_aksi($arg, $arg2)
        {
          $query  = $this->db->get_where('msuserid', array ('UsrKd' => $arg, 'UsrPswd' => $arg2))->num_rows();
          return $query;
        }

        function get_tagpromo($so='')
        {
          $q = $this->db->join("trsotagpromo a","a.TgANo=b.TgANo","INNER")
          ->where("a.SOANo",$so)
          ->get("mssotagpromo b");
          return $q->result();
        }



      }
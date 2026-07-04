<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Pos extends CI_Controller
{	
	function __construct()
	{
		parent::__construct();
    $this->load->model(array('so/So_model','Log_model'));
    cek_session();
  }

  function index()
  {
    if(cek_akses('pos')!='1'){ redirect('home','refresh'); };
    $tipebyr = $this->db->query("SELECT * FROM mstpbyr WHERE TBLock!='Y' AND (TBTrans='S' or TBTrans='A')")->result();
    $databank = $this->db->query("SELECT BSOBank FROM byrso GROUP BY BSOBank")->result();
    $data = array(
     'button' => 'Simpan',
     'action' => site_url('so/create_action'),
     'user' => $this->session->set_userdata('nama'),
     'data_tipebyr' => $tipebyr,
     'data_bank' => $databank,
   );
    $this->load->view('template');
    $this->load->view('so/pos',$data);
    $this->load->view('footer');
  }

	function ac_produk(){ //autocomplite produk
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		} else {
			$keyword = $this->input->get("query",TRUE);
			$data = null;
			if ($keyword!="") {
				$data = $this->db->query("SELECT p.*,m.MrNm,j.JnsNm,s.SpNm,h.PdHrgPL, h.PdHrgJKNet
					FROM msprod p
					LEFT JOIN msmerk m ON m.MrANo=p.MrANo
					LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
					LEFT JOIN mssupp s ON s.SpANo=p.SpANo
					LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
					where p.PdLock!='Y' and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') limit 15");
			}

			if ($data!=null && $data->num_rows()>0) {
				$arr['query'] = $keyword;
				foreach($data->result() as $row){
					$arr['suggestions'][] = array(
						'value'			=> $row->PdANo." - ".$row->PdNm,
						'kode'        	=> $row->PdANo,
						'pdnm'			=> $row->PdNm,
						'merk'			=> $row->MrNm,
           'pl'        	=> $row->PdHrgPL,
           'harga'       	=> rp($row->PdHrgJKNet),
           'satuan'       	=> $row->PdSat,
         );
				}
				echo json_encode($arr);
	        } else { // jika tidak ditemukan
	        	$arr['suggestions'][] = array(
              'value'			=> '',
              'kode'        	=> '',
              'pdnm'			=> '',
              'merk'			=> '',
              'pl'        	=> '',
              'harga'       	=> '',
              'satuan'       	=> '',
            );
	        	echo json_encode($arr);
	        }
       }
     }

     function cari_produk(){
      if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
     } else {
       $keyword = $this->input->get("keyword",TRUE);
       $data = null;
       if ($keyword!="") {
        $data = $this->db->query("SELECT p.*,m.MrNm,j.JnsNm,s.SpNm,h.PdHrgPL, h.PdHrgJKNet
         FROM msprod p
         LEFT JOIN msmerk m ON m.MrANo=p.MrANo
         LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
         LEFT JOIN mssupp s ON s.SpANo=p.SpANo
         LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
         where p.PdLock!='Y' and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') limit 15");
        // $data = $this->db->query("SELECT a.PdANo, a.PdNm, b.PdHrgJKMinNet, b.PdHrgJKNet, b.PdHrgPL, b.PdHrgBeliNet, d.DcAkum,
        //  d.DcHPP1, d.DcHPP2, d.DcInclHPP, d.DcPrs1, d.DcPrs2, d.DcPrs3, d.DcRp, m.MrNm, a.PdSat, m.MrANo FROM msprod a
        //  LEFT JOIN mspdhrg b ON a.PdANo=b.PdANo
        //  LEFT JOIN msmerk m ON m.MrANo=a.MrANo
        //  LEFT JOIN detdiscprod c ON c.PdANo=a.PdANo
        //  LEFT JOIN trdisc d ON c.DcANo=d.DcANo AND d.DcLock='N' AND DATE_FORMAT(NOW(),'%Y%m%d') BETWEEN d.DcTgl1 AND d.DcTgl2 
        //  where a.PdLock!='Y' and (a.PdANo like '%".$keyword."%' or a.PdNm like '%".$keyword."%') limit 15");
      }

      if ($data!=null && $data->num_rows()>0) {
        $arr = null;
        foreach($data->result() as $row){
         $arr[] = array(
          'KODE'        => $row->PdANo,
          'NAMA PRODUK'      => $row->PdNm,
          'MERK'      => $row->MrNm,
          'HRG PL'        => rp($row->PdHrgPL),
          'HARGA'       => rp($row->PdHrgJKNet),
          'SATUAN'       => $row->PdSat,
        );
       }
       echo json_encode($arr);
        } else { // jika tidak ditemukan
        	$arr[] = array(
        		'KODE'        => "&nbsp;",
        		'NAMA PRODUK'      => "",
        		'MERK'    => "",
            'HRG PL'        => "0",
            'HARGA'       => "",
          );
        	echo json_encode($arr);
        }
      }
    }

    function get_produk_sq($akses = NULL)
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->So_model->get_produk_sq($this->input->post("SOANo"));
        $i=0;
        $seq = $this->input->post("seq");
        foreach ($q as $row) {
            $i++;
            echo '<tr><td class="text-center">'.$i.'</td>'.
            '<td class="text-center">'.$row->PdANo.'</td>'.
            '<td>'.$row->PdNm.'</td>'.
            '<td>'.$row->MrNm.'</td>'.
            '<td class="text-center">'.$row->PdSat.'</td>'.
            '<td class="text-right">'.
            '<span class="hjk">'.rp($row->DSOHrgSatNet).'</span>'.
            '<span class="hjkmin" style="display:none">'.$row->PdHrgJKMinNet.'</span>'.
            '<span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>'.
            '<span class="seq" style="display:none">'.$seq.'</span>'.
            '<input type="hidden" class="inPdANo" name="inPdANo['.$i.']" value="'.$row->PdANo.'">'.
            '<input type="hidden" class="inpdseri" name="pdseri['.$i.']" value="'.$row->PdSeri.'">'.
            '<input type="hidden" class="innett" name="innett['.$i.']" value="'.$row->DSOHrgSatNet.'">'.
            '<input type="hidden" class="inhjkmin" name="inhjkmin['.$i.']" value="'.$row->PdHrgJKMinNet.'">'.
            '<input type="hidden" class="inDSOQty" name="inDSOQty['.$i.']" value="'.$row->DSOQty.'">'.
            '<input type="hidden" class="inhpp" name="inhpp['.$i.']" value="'.$row->PdHrgBeliNet.'">'.
            '<input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$seq.'">'.
            '</td>'.
            '<td class="text-right">'.$row->DSOQty.'</span></td>'.
            '<td class="text-right">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</span></td>'.
            '<td>N</td></tr>';

            $seq++;
        }
    }
}


    function get_produk(){
      if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
     } else {
       $keyword = $this->input->get("keyword",TRUE);
       $keyword = substr('00000000'.$keyword, -8); 
       $data = null;
       if ($keyword!="") {
        $data = $this->db->query("SELECT p.*,m.MrNm,j.JnsNm,s.SpNm,h.*
         FROM msprod p
         LEFT JOIN msmerk m ON m.MrANo=p.MrANo
         LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
         LEFT JOIN mssupp s ON s.SpANo=p.SpANo
         LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
         where p.PdANo like '".$keyword."' limit 1");
      }
      if ($data!=null && $data->num_rows()>0) {
        $row = $data->row();
        $arr = array(
         'id'	=> $row->PdANo,
         'nm'	=> $row->PdNm,
         'mr'	=> $row->MrNm,
         'pl'  => rp($row->PdHrgPL),
         'hrg'	=> rp($row->PdHrgJKNet),
         'hpp'  => rp($row->PdHrgBeliNet),
         'hjkmin'  => rp($row->PdHrgJKMinNet),
         'sat'	=> $row->PdSat,
         'fml'  => $row->PdFormula,
         'lock'	=> $row->PdLock,
         'keyword'	=> $keyword,
       );
        echo json_encode($arr);
      } else { 
        $arr = array(
         'id'	=> '',
         'nm'	=> '',
         'mr'	=> '',
         'hrg'	=> '',
         'sat'	=> '',
         'lock'	=> '',
         'hpp'  => '',
         'hjkmin'  => '',
         'keyword'	=> $keyword,
       );
        echo json_encode($arr);
      }
    }
  }

  function cari_sales(){
   if (!$this->input->is_ajax_request()) {
    exit('No direct script access allowed');
  } else {
    $keyword = $this->input->get("keyword",TRUE);
    $data = null;
    if ($keyword!="") {
     $data = $this->db->query("SELECT * FROM mssales a WHERE a.SaLock='N' 
      AND (a.SaANo LIKE '%".$keyword."%' OR a.SaNm LIKE '%".$keyword."%')
      LIMIT 0,15");
   }

   if ($data!=null && $data->num_rows()>0) {
     $arr = null;
     foreach($data->result() as $row){
      $arr[] = array(
       'KODE SALES'        => $row->SaANo,
       'NAMA SALES'      => $row->SaNm
     );
    }
    echo json_encode($arr);
        } else { // jika tidak ditemukan
        	$arr[] = array(
        		'KODE SALES'        => "&nbsp;",
        		'NAMA SALES'      => "&nbsp;",
          );
        	echo json_encode($arr);
        }
      }
    }

    function cari_member(){
     if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("keyword",TRUE);
      $data = null;
      if ($keyword!="") {
       $data = $this->db->query("SELECT * FROM mscust a WHERE (a.CsMbNo LIKE '%".$keyword."%' OR a.CsMbNm LIKE '%".$keyword."%')
        LIMIT 0,15");
     }

     if ($data!=null && $data->num_rows()>0) {
       $arr = null;
       foreach($data->result() as $row){
        $arr[] = array(
         'KODE'        => $row->CsMbNo,
         'NAMA MEMBER'      => $row->CsMbNm,
         'ALAMAT'    => $row->CsAlmt,
         'KOTA'    => $row->CsKota,
       );
      }
      echo json_encode($arr);
        } else { // jika tidak ditemukan
        	$arr[] = array(
        		'KODE'        => "&nbsp;",
        		'NAMA MEMBER'      => "&nbsp;",
        		'ALAMAT'      => "&nbsp;",
        		'KOTA'      => "&nbsp;",
          );
        	echo json_encode($arr);
        }
      }
    }

    public function cari_tipe()
    {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("q",TRUE);
        $data = $this->db
        ->join("msbank b","a.TBKd=b.BnKd","LEFT")
        ->where("(TBKd LIKE '%".$keyword."%' OR TBKet LIKE '%".$keyword."%')",NULL,FALSE)
        ->where("TBTrans","S")
        ->where("TBLock","N")
        ->limit(20)
        ->get('mstpbyr a')
        ->result();
        $arr['query'] = $keyword;
        $arr['total_count'] = count($data);
        foreach ($data as $row) {
          $arr['suggestions'][] = array(
            'value' => $row->TBKd.' - '.$row->TBKet,
            'text' => $row->TBKd.' - '.$row->TBKet,
            'nama'  => $row->TBKet,
            'id'    => $row->TBANo,
            'kd'    => $row->TBKd,
            'nama_bank'  => $row->BnNm,
            'id_bank'    => $row->BnANo,
            'kd_bank'    => $row->BnKd,
            'rek_bank'    => $row->BnRek,
          );
        }
        if (count($data)>0) {
          echo json_encode($arr['suggestions']);
        } else {
          $arr['suggestions'][] = array(
            'value' => 'Tipe pembayaran tidak ditemukan',
            'text' => 'Tipe pembayaran tidak ditemukan',
            'id'    => '',
            'nama'  => '',
            'kd'    => '',
            'nama_bank'  => '',
            'id_bank'    => '',
            'kd_bank'    => '',
            'rek_bank'    => '',
          );
          echo json_encode($arr['suggestions']);
        }
      }
    }

    public function cari_bank()
    {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db
        ->where("(BnKd LIKE '%".$keyword."%' OR CONCAT(BnNm,' [',BnRek,']') LIKE '%".$keyword."%')",NULL,FALSE)
        ->where("BnLock","N")
        ->get('msbank')
        ->result();
        $arr['query'] = $keyword;
        foreach ($data as $row) {
          $arr['suggestions'][] = array(
            'value' => $row->BnNm.' ['.$row->BnRek.']',
            'nama'  => $row->BnNm,
            'id'    => $row->BnANo,
            'kd'    => $row->BnKd,
            'rek'    => $row->BnRek,
          );
        }
        if (count($data)>0) {
          echo json_encode($arr);
        } else {
          $arr['suggestions'][] = array(
            'value' => 'Tipe pembayaran tidak ditemukan',
            'id'    => '',
            'nama'  => '',
            'kd'    => '',
            'rek'   => '',
          );
          echo json_encode($arr);
        }
      }
    }

    function get_bayar_id()
    {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $soano = $this->input->post("soano");
        echo $this->So_model->get_byr_id($soano);
      }
    }

    public function cari_giro($id_bank=NULL)
    {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        if ($id_bank==NULL) {
          $data = $this->db->query("SELECT a.*, b.BnNm, b.BnRek, b.BnKd FROM trgiro a
            LEFT JOIN msbank b on a.BnANo=b.BnANo
            WHERE a.GiTglCair=''
            AND a.GiLock='N'
            AND a.GiUsed='0'
            AND (GiNo LIKE '%$keyword%')")
          ->result();
        } else {
          $data = $this->db->query("SELECT a.*, b.BnNm, b.BnRek, b.BnKd FROM trgiro a
            LEFT JOIN msbank b on a.BnANo=b.BnANo
            WHERE a.GiTglCair=''
            AND a.GiLock='N'
            AND a.GiUsed='0'
            AND a.BnANo='$id_bank'
            AND (GiNo LIKE '%$keyword%')")
          ->result();
        }

        $arr['query'] = $keyword;
        foreach ($data as $row) {
          $arr['suggestions'][] = array(
            'value' => $row->GiNo.' - Tgl. : '.$row->GiTglTrans,
            'id'    => $row->GiNo,
            'rp'    => $row->GiRp,
            'tgl_tempo'    => tgl($row->GiTglTmpo),
            'nama_bank'  => $row->BnNm,
            'id_bank'    => $row->BnANo,
            'kd_bank'    => $row->BnKd,
            'rek_bank'    => $row->BnRek,
          );
        }
        if (count($data)>0) {
          echo json_encode($arr);
        } else {
          $arr['suggestions'][] = array(
            'value' => 'Giro tidak ditemukan',
            'id'    => '',
            'rp'    => '',
            'tgl_tempo'    => '',
            'nama_bank'  => '',
            'id_bank'    => '',
            'kd_bank'    => '',
            'rek_bank'    => '',
          );
          echo json_encode($arr);
        }
      }
    }

//simpan det pos
    function simpan(){
     if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {

    }
  }

  public function create_action() 
  {
    $this->db->trans_start();
    $SOANo = $this->input->post('SOANo');
    $ket = "i";
    if ($SOANo=="" || $SOANo==null) {
      $SOANo = $this->So_model->get_new_soID();
      $ket = "i";
    } else {
      $ket = "u";
    }
        //simpan trso
    $trso = array(
      'SOANo' => $SOANo,
      'SOTgl' => date('Ymd'),
      'SOJam' => date('H:i'),
      'SOSales' => $this->input->post('sano'),
      'CsANo' => $this->input->post('mbno'),
      'SOCsNm' => $this->input->post('mbnm'),
      'SOTipe' => 'K',
      'SOPOS'  => 'Y',
      'SOLsUpd' => date('ymdHi'),
      'SOLsUsr' => $this->session->userdata('user_id'),
      'SOTag' => $this->input->post('SOTag'),
      'SOTglFnlz' => date('Ymd'),
      'SOPrnFnlz' => '0',
      'SOValue' => convert_rupiah($this->input->post('SOValue')),
      'SOTotByr' => convert_rupiah($this->input->post('SOValue')),
      'SOKetFnlz' => '',
      'SOUsr' => $this->session->userdata('user_id'),
      'SOprmVou' => '0',
      'SOHK' => $this->input->post('HK'),
      'SOCop' => 'N',
    );

    //simpan detso
    if ($SOANo!="" && $SOANo!="0" && strlen($SOANo)==15) {
      $this->db->query("DELETE FROM detso WHERE SOANo='$SOANo'");
    }
    $pdano = $this->input->post("inPdANo");
    $pdseri = $this->input->post("pdseri");
    $nett = $this->input->post("innett");
    $DSOQty = $this->input->post("inDSOQty");
    $hpp = $this->input->post("inhpp");
    $hjkmin = $this->input->post("inhjkmin");
    $inseq = $this->input->post("inseq");
    for ($i=1; $i <= count($pdano); $i++) {
      $detso = array(
        'SOANo' => $SOANo,
        'DSOSeq' => $inseq[$i],
        'PdANo' => $pdano[$i],
        'PdSeri' => (isset($pdseri[$i])?$pdseri[$i]:""),
        'DSOHrgSatNet' => convert_rupiah($nett[$i]),
        'DSOHjkMin' => convert_rupiah($hjkmin[$i]),
        'DSOQty' => convert_rupiah($DSOQty[$i]),
        'DSOQtyKrm' => convert_rupiah($DSOQty[$i]),
        'DSOHPP' => convert_rupiah($hpp[$i]),
        'DSOstBL' => 'N',
        'DSOstPromo' => 'N',
      );
      $this->db->insert('detso',$detso);
      $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate - (".$DSOQty[$i].") 
        WHERE GdANo='yk06' AND PdANo='".$pdano[$i]."' AND PdSeri='".(isset($pdseri[$i])?$pdseri[$i]:"")."'");
    }
   //simpan pembayaran
    if ($SOANo!="" && $SOANo!="0" && strlen($SOANo)==15) {
      $dtbyr = $this->db->query("select * FROM byrso a LEFT JOIN mstpbyr b on a.TBANo=b.TBANo WHERE a.BSOANo LIKE '$SOANo%'")->result();
      foreach ($dtbyr as $row) {
       $tp = $row->TBJenis;
       $bsorp =  $row->BSORp;
       if ($tp=="G") {
        $this->db->query("UPDATE trgiro SET GiUsed = GiUsed - ($bsorp) WHERE GiNo='".$row->BSORefNo."'");
      } elseif($tp=="T"){
        $this->db->query("UPDATE trtransfer SET TfUsed = TfUsed - ($bsorp) WHERE TfANo='".$row->BSORefNo."'");
      } elseif($tp=="V") {
        $this->db->query("UPDATE trvoucher SET BSOANo='', VoLsUpd='".date('ymdHi')."', 
          VoLsUsr='".$this->session->userdata('user_id')."' WHERE VoNo='".$row->BSORefNo."'");
      } elseif($tp=="R"){
        $this->db->query("UPDATE trretj SET RJRefBSO='' WHERE RJANo='".$row->BSORefNo."'");
        $this->db->query("UPDATE trrjtr SET RJRefBSO='' WHERE RJANo='".$row->BSORefNo."'");
      }
    }
    $this->db->query("DELETE FROM byrso WHERE BSOANo LIKE '$SOANo%'");
  }

  $BSOTgl = $this->input->post("BSOTgl");
  $TBANo = $this->input->post("TBANo");
  $jenis = $this->input->post("injenis");
  $BSORefNo = $this->input->post("BSORefNo");
  $BSOBank = $this->input->post("BSOBank");
  $BSOKet = $this->input->post("BSOKet");
  $BSORp = $this->input->post("BSORp");
  $BSOKbl = $this->input->post("BSOKbl");
  $BSOBiaya = $this->input->post("BSOBiaya");
  for ($i=0; $i < count($BSORp); $i++) {
    $kode_byr = $this->So_model->get_byr_id($SOANo);
    if (isset($TBANo[$i])) {
      $byrso = array(
        'BSOANo' => $this->So_model->get_byr_id($SOANo),
        'BSOTgl' => ($BSOTgl[$i]),
        'TBANo' => $TBANo[$i],
        'BSORefNo' => $BSORefNo[$i],
        'BSOBank' => $BSOBank[$i],
        'BSOKet' => $BSOKet[$i],
        'BSORp' => convert_rupiah($BSORp[$i]),
        'BSOKbl' => convert_rupiah($BSOKbl[$i]),
        'BSOBiaya' => convert_rupiah($BSOBiaya[$i]),
        'BSOLsUpd' => date("ymdHi"),
        'BSOLsUsr' => $this->session->userdata('user_id'),
      );
      $this->db->insert('byrso',$byrso);
    // update referensi bayar
      $tp = $jenis[$i];
      if ($tp=="G") {
        $this->db->query("UPDATE trgiro SET GiUsed = GiUsed + ($BSORp[$i]) WHERE GiNo='".$BSORefNo[$i]."'");
      } elseif($tp=="T"){
        $this->db->query("UPDATE trtransfer SET TfUsed = TfUsed + ($BSORp[$i]) WHERE TfANo='".$BSORefNo[$i]."'");
      } elseif($tp=="V") {
        $this->db->query("UPDATE trvoucher SET BSOANo='".$kode_byr."', VoLsUpd='".date('ymdHi')."', 
          VoLsUsr='".$this->session->userdata('user_id')."' WHERE VoNo='".$BSORefNo[$i]."'");
      } elseif($tp=="R"){
        $this->db->query("UPDATE trretj SET RJRefBSO='".$kode_byr."' WHERE RJANo='".$BSORefNo[$i]."'");
        $this->db->query("UPDATE trrjtr SET RJRefBSO='".$kode_byr."' WHERE RJANo='".$BSORefNo[$i]."'");
      }
    }
  }

  if ($ket=="i") {
    $this->So_model->insert($trso);

    $sq = $this->input->post('sq_');
    if ($sq!="") {
        if (isset($sq) && count($sq)>0) {
            foreach ($sq as $refsq) {
                $this->db->query("UPDATE trsq SET RefSO='$SOANo' WHERE SOANo='$refsq'");
            }
        }
    }
    $this->Log_model->log("CREATE SO POS ".$SOANo." Customer: ".$this->input->post('csnm')." tot :".$this->input->post('SOValue'));
    echo "simpan|".$SOANo;
  }   

  $this->db->trans_complete();
  if ($this->db->trans_status() === FALSE)
  {
    echo "ERROR: ".$this->db->_error_message();
  }
}

public function get_formula()
{
    $id = $this->input->post("id");
    $harga = $this->input->post("harga");
    $seq = $this->input->post("seq");
    $inseq = $this->input->post("inseq");
    $qty_paket = $this->input->post("qty");
    $akses = $this->input->post("akses");
    $dtfml = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
    ->from("mspdformula a")
    ->join("msprod b","a.DetPdANo=b.PdANo")
    ->join("mspdhrg c","b.PdANo=c.PdANo")
    ->join("msmerk d","b.MrANo=d.MrANo","left")
    ->where("a.PdANo",$id)
    ->get()->result();

    $hrgfml = str_replace(',', '', $harga);
    //hitung sum harga asli
    $hrgasli = 0;
    foreach ($dtfml as $row) {
        $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
    }
    $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;

    $hrg_total = 0;
    $i = 0; $jml_dt = count($dtfml);
    foreach ($dtfml as $row) {
        $i++;
        if ($i == $jml_dt) {  
            $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
        } else {
            $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
        }

        echo '<tr>';
        echo '<td class="text-center">'.$seq.'</td>'.
        '<td class="text-center">'.$row->PdANo.'</td>'.
        '<td>'.$row->PdNm.'</td>'.
        '<td>'.$row->MrNm.'</td>'.
        '<td class="text-center">'.$row->PdSat.'</td>'.
        '<td class="text-right">'.
        '<span class="hjk">'.rp($hrg_sat).'</span>'.
        '<span class="hjkmin" style="display:none">'.$row->PdHrgJKMinNet.'</span>'.
        '<span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>'.
        '<span class="seq" style="display:none">'.$seq.'</span>'.
        '<input type="hidden" class="inPdANo" name="inPdANo['.$seq.']" value="'.$row->PdANo.'">'.
        '<input type="hidden" class="inpdseri" name="pdseri['.$seq.']" value="">'.
        '<input type="hidden" class="innett" name="innett['.$seq.']" value="'.$hrg_sat.'">'.
        '<input type="hidden" class="inhjkmin" name="inhjkmin['.$seq.']" value="'.$row->PdHrgJKMinNet.'">'.
        '<input type="hidden" class="inDSOQty" name="inDSOQty['.$seq.']" value="'.($qty_paket*$row->DetQty).'">'.
        '<input type="hidden" class="inhpp" name="inhpp['.$seq.']" value="'.$row->PdHrgBeliNet.'">'.
        '<input type="hidden" class="inseq" name="inseq['.$seq.']" value="'.$inseq.'">'.
        '</td>'.
        '<td class="text-right">'.($qty_paket*$row->DetQty).'</span></td>'.
        '<td class="text-right">'.rp(($qty_paket*$row->DetQty)*$hrg_sat).'</span></td>'.
        '<td>N</td>
        </tr>';
        $seq++; 
        $hrg_total += ($row->DetQty*$hrg_sat);
        $inseq++;
    }
}

}

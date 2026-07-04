<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Piutangkaryawan extends CI_Controller{

  function __construct(){
    parent::__construct();
    $this->load->model('Piutangkaryawan_model');
    $this->load->library('form_validation');
    cek_session();
  }

  public function index($act ='', $id =''){
    if(cek_akses('pkry')!='1'){ redirect('home','refresh'); };
    $this->load->library('Ajax_pagination');
    $config['target']      = '#tbl_data';
    $config['base_url']    = base_url().'piutangkaryawan/search';
    $this->ajax_pagination->initialize($config);
    $data = array(
        'act'        => $act,
        'id_sct'     => $id, 
        // 'nf_data'    => NULL,
        'data_piutangkaryawan'    => NULL,
        'q'          => NULL,
        'qLawan'     => NULL,
        'qPajak'     => NULL,
        'thnSearch' => NULL,
        'blnSearch' => NULL,
        'pagination' => $this->ajax_pagination->create_script(),
        'total_rows' => NULL,
        'start'      => NULL,
        'blnNow'  =>$this->bulan_panjang(date('n',strtotime('-1 months'))),
    );
  //  $data='tes';
    $this->load->view('template');
    $this->load->view('piutangkaryawan/pk_list', $data);
    $this->load->view('footer');
  }

  public function bulan_panjang($bln){
      switch ($bln){
          case '1':
              return 'Januari';
          break;
          case '2':
              return 'Februari';
          break;
          case '3':
              return 'Maret';
          break;
          case '4':
              return 'April';
          break;
          case '5':
              return 'Mei';
          break;
          case '6':
              return 'Juni';
          break;
          case '7':
              return 'Juli';
          break;
          case '8':
              return 'Agustus';
          break;
          case '9':
              return 'September';
          break;
          case '10':
              return 'Oktober';
          break;
          case '11':
              return 'November';
          break;
          default:
              return 'Desember';
          break;
      }
  }


  public function detail(){
    $q=" SELECT * FROM (
        SELECT e.AcGKd,b.JoANo,b.JoTgl as tanggal,b.JoKet as keterangan,a.AcPKd as rekening,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJoSaldoD as debet, a.DJoSaldoK as kredit FROM detjuoto a
        LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
        LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
        LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
        LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
        WHERE f.StKr='1' and a.AcPKd='".$this->input->post('noAkun')[1]."'
      UNION ALL
        SELECT e.AcGKd,b.JmVouc,b.JmTgl as tanggal,a.DJmKet as keterangan,a.AcPKd as rekening,d.AcSKd,d.AcSNm,e.AcGNm,f.AcPNm, a.DJmSaldoD as debet, a.DJmSaldoK as kredit FROM detjuman a
        LEFT JOIN trjuman b ON a.JmANo=b.JmANo
        LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
        LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
        LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
        WHERE f.StKr='1' and a.AcPKd='".$this->input->post('noAkun')[1]."'
        ) a 
        ORDER BY tanggal asc";
    $dtPiutang=$this->db->query($q)->result();
    $html='<center><b>DETAIL DATA PIUTANG KARYAWAN<br />'.$this->input->post('noAkun')[1].' - '.$this->input->post('noAkun')[2].'<br /><br /></b></center>';
    $html.='<div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th class="text-center">TANGGAL</th>
            <th class="text-center">KETERANGAN</th>
            <th class="text-center">DEBET</th>
            <th class="text-center">KREDIT</th>
            <th class="text-center">SALDO</th>
          </tr>
        </thead>      
      ';
    $saldo=0;
    foreach ($dtPiutang as $keyPiut => $valPiut) {
      $saldo=($saldo+$valPiut->debet)-$valPiut->kredit;
      $html.='<tr>
          <td class="text-center">'.$valPiut->tanggal.'</td>
          <td>'.$valPiut->keterangan.'</td>
          <td class="text-right">'.number_format($valPiut->debet,0,'.',',').'</td>
          <td class="text-right">'.number_format($valPiut->kredit,0,'.',',').'</td>
          <td class="text-right">'.number_format($saldo,0,'.',',').'</td>
        </tr>';
    }
    $html.='</table></div>';
    print_r($html);
    //echo 'Piutang detail '.$this->input->post('noAkun')[2].'';
    die();
  }

  public function getdatatable(){
      $stBulan=$this->input->post('bulan');
      $stTahun=$this->input->post('tahun');
      $list = $this->Piutangkaryawan_model->get_datatables($stBulan,$stTahun);
     // print_r($list);die();
      $data = array();
      $no = $_POST['start'];
      $cekAkses=cek_akses('pkry');
      foreach ($list as $piutangKaryawan) {
       // $tempoex=explode("-",$piutangKaryawan->tgl_tempo);
       // $tbayarex=explode("-",$piutangKaryawan->tgl_bayar);
          $no++;
          $row = array();
          $row[] = $no;
          $row[] = $piutangKaryawan->rekening;
          $row[] = $piutangKaryawan->AcPNm;
          $row[] = $piutangKaryawan->keterangan;
          $row[] = number_format($piutangKaryawan->debet,0,',','.');
          $row[] = number_format($piutangKaryawan->kredit,0,',','.');
          $row[] = number_format($piutangKaryawan->saldo,0,',','.');
          $data[] = $row;
      }

      $output = array(
                      "draw" => $_POST['draw'],
                      "recordsTotal" => count($list),
                      "recordsFiltered" => count($list),
                      "data" => $data,
              );
      echo json_encode($output);
      die();
    }

}

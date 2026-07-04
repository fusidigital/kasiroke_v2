<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Autocomplete extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    cek_session();
  }

  function cari_tag(){
    if (!$this->input->is_ajax_request()) {
      exit('No direct script access allowed');
    } else {
      $keyword = $this->input->get("query",TRUE);
      $data = $this->db->query("SELECT * FROM mssotagpromo 
        where (TgANo like '%".$keyword."%' or TgNm like '%".$keyword."%') limit 20");
      $arr['query'] = $keyword;
      foreach($data->result() as $row){
        $arr['suggestions'][] = array(
          'value'     => $row->TgANo.' -- '.$row->TgNm,
          'id'        => $row->TgANo,
          'nama'      => $row->TgNm,
        );
      }
      if ($data->num_rows()>0) {
        echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Tag tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_supplier(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM mssupp 
          where SpLock!='Y' and (SpANo like '%".$keyword."%' or SpNm like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $k = $row->SpKonsy=="Y"? ".":"";
          $arr['suggestions'][] = array(
            'value'     => $row->SpANo.' - '.$row->SpNm.' '.$k,
            'id'        => $row->SpANo,
            'nama'      => $row->SpNm.' '.$k,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Supplier tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_bank(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msbank 
          where BnLock!='Y' and (BnANo like '%".$keyword."%' or BnNm like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->BnANo.' - '.$row->BnNm.' - '.$row->BnRek,
            'id'        => $row->BnANo,
            'nama'      => $row->BnNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Bank tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_customer(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM mscust 
          where CsLock!='Y' and (CsNm like '%".$keyword."%' or CsAlmt like '%".$keyword."%' or CsANo like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->CsNm.' -- '.$row->CsAlmt,
            'id'        => $row->CsANo,
            'nama'      => $row->CsNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Customer tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }


    function cari_kategori(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msktgprod 
          where KtgLock='N' and (KtgANo like '%".$keyword."%' or KtgNm like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->KtgANo.' - '.$row->KtgNm,
            'id'        => $row->KtgANo,
            'nama'      => $row->KtgNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Kategori tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_division($level=0) {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        if($level==0) {
          $q = "SELECT KtgANo, KtgNm FROM mskategori 
          where (KtgANo like '%".$keyword."%' or KtgNm like '%".$keyword."%') 
          AND KtgLock='N' AND KtgLevel=$level limit 15";
        } else {
          $q = "SELECT a.KtgANo, CONCAT(b.KtgNm, ' > ', a.KtgNm) KtgNm
          FROM mskategori a
          LEFT JOIN mskategori b ON a.KtgParent=b.`KtgANo`
          WHERE ( a.KtgANo LIKE '%".$keyword."%' OR a.KtgNm LIKE '%".$keyword."%' ) 
          AND a.KtgLock = 'N' AND a.KtgLevel = $level
          ORDER BY b.`KtgNm` LIMIT 15";
        }
        $data = $this->db->query($q);
        $arr['query'] = $keyword;
        if ($data->num_rows()>0) {
          foreach($data->result() as $row){
            $arr['suggestions'][] = array(
              'value' => $row->KtgANo.' - '.$row->KtgNm,
              'id'    => $row->KtgANo,
              'nama'  => $row->KtgNm,
            );
          }
          echo json_encode($arr);
        } else {
          $arr['suggestions'][] = [
            'value' => "Division tidak ditemukan",
            'id'    => "",
            'nama'  => "",
          ];
          echo json_encode($arr);
        }
      }
    }

    function cari_jenis(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msjnsprod 
          WHERE JnsLock='N' and (JnsANo like '%".$keyword."%' or JnsNm like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->JnsANo.' - '.$row->JnsNm,
            'id'        => $row->JnsANo,
            'nama'      => $row->JnsNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Jenis tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_sethrg(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM trsethrg a
          INNER JOIN exesethrg b ON a.SHANo=b.SHANo
          WHERE a.SHLock!='Y' AND CONCAT(a.SHANo,' - ',a.SHKet) LIKE '%".$keyword."%'
          GROUP BY a.SHANo 
          ORDER BY a.SHANo DESC
          LIMIT 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->SHANo.' - '.$row->SHKet,
            'id'        => $row->SHANo,
            'ket'      => $row->SHKet,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Rencana Set Harga tidak ditemukan",
            'id'        => "",
            'ket'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_merk(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msmerk 
          where MrLock='N' and (MrANo like '%".$keyword."%' or MrNm like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->MrANo.' -- '.$row->MrNm,
            'id'        => $row->MrANo,
            'nama'      => $row->MrNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Merk tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_produk(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msprod 
          where PdLock='N' and (PdANo like '%".$keyword."%' or PdNm like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->PdANo.' -- '.$row->PdNm,
            'id'        => $row->PdANo,
            'nama'      => $row->PdNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Produk tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_sales(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM mssales
          where SaLock!='Y' and (SaNm like '%".$keyword."%' or SaANo like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->SaANo.' -- '.$row->SaNm,
            'id'        => $row->SaANo,
            'nama'      => $row->SaNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Sales tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_sales_gudang(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM (
          SELECT a.SaANo, a.SaNm FROM mssales a WHERE a.SaLock!='Y'
          UNION ALL
          SELECT b.GdANo, CONCAT(b.GdKd, ' - ',b.GdNm) FROM msgud b
          ) c
          WHERE (SaNm like '%".$keyword."%' or SaANo like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => '('.$row->SaANo.') '.$row->SaNm,
            'id'        => $row->SaANo,
            'nama'      => $row->SaNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Sales/Gudang tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function tipe_bayar(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT TbKd, TbANo, TbKet FROM mstpbyr WHERE 
          CONCAT(TbKd,' - ',TbKet) LIKE '%$keyword%' LIMIT 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->TbKd.' - '.$row->TbKet,
            'id'        => $row->TbANo,
            'nama'      => $row->TbKet,
            'kode'      => $row->TbKd,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Tipe Pembayaran tidak ditemukan",
            'id'        => "",
            'nama'      => "",
            'kode'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_user(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msuserid 
          where UsrLock!='Y' and (UsrNm like '%".$keyword."%' or UsrANo like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->UsrANo.' -- '.$row->UsrNm,
            'id'        => $row->UsrANo,
            'nama'      => $row->UsrNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "User tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_groupperkiraan(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msaccgrp
          where (CONCAT(AcGKd,' - ',AcGNm) like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->AcGKd.' - '.$row->AcGNm,
            'id'        => $row->AcGKd,
            'nama'      => $row->AcGNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "ACC tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_subperkiraan(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msaccsub
          where (CONCAT(AcSKd,' - ',AcSNm) like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->AcSKd.' - '.$row->AcSNm,
            'id'        => $row->AcSKd,
            'nama'      => $row->AcSNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "ACC tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_seri($kode=null){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM trstok
          WHERE PdANo like '%".$keyword."' GROUP by PdSeri");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->PdSeri,
            'id'        => $row->PdSeri,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "Seri Tidak Ada",
            'id'        => "",
          );
          echo json_encode($arr);
        }
      }
    }

    function cari_perkiraan(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msaccper
          where AcPLock!='Y' and (CONCAT(AcPKd,' - ',AcPNm) like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
          $arr['suggestions'][] = array(
            'value'     => $row->AcPKd.' - '.$row->AcPNm,
            'id'        => $row->AcPKd,
            'nama'      => $row->AcPNm,
          );
        }
        if ($data->num_rows()>0) {
          echo json_encode($arr);
        } else { // jika tidak ditemukan
          $arr['suggestions'][] = array(
            'value'     => "ACC tidak ditemukan",
            'id'        => "",
            'nama'      => "",
          );
          echo json_encode($arr);
        }
      }
    }

    public function cari_supp_api()
    {
        $inp = $this->input->get("query",TRUE);
        $api_url = "http://192.168.50.5/api/getSupplier";

        $keyword = array(
            'keyword' => $inp
        );

        $client = curl_init($api_url);
        curl_setopt($client, CURLOPT_POST, true);
        curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($client);
        curl_close($client);
        $json = json_decode($response);

        if($json->data==""){
            $arr['query'] = $keyword;
                $arr['suggestions'][] = array(
                    'value' => $json->message, 
                    'SpANo' => "",
                    'SpNm' => ""
                );
        }else{
        $arr['query'] = $keyword;
        foreach($json->data as $row){
            $arr['suggestions'][] = array(
                'value' => $row->SpANo.' - '. $row->SpNm, 
                'SpANo' => $row->SpANo,
                'SpNm' => $row->SpNm
            );
        }

    }
        echo json_encode($arr);
    }

    public function cari_nojurnal(){
      if(!$this->input->is_ajax_request()){
        exit('No direct script access allowed');
      }else{
        $keyword = $this->input->get("query", TRUE);
        $data = $this->db->query("SELECT JmANo FROM detjuman WHERE JmVendor LIKE '%y%' AND JmANo LIKE '%".$keyword."%' GROUP BY(JmANo) LIMIT 10")->result();
        
        $arr['query'] = $keyword;
        foreach($data as $row){
          $arr['suggestions'][] = array(
            'value' => $row->JmANo,
            'JmANo' => $row->JmANo
          );
        }

        if(count($data) > 0){
          echo json_encode($arr);
        }else{
          $arr['suggestions'][] = array(
            'value' => 'No Jurnal tidak ditemukan',
            'JmANo' => ''
          );
          echo json_encode($arr);
        }
      }
    }

    public function cari_gudang()
    {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->select('a.GdANo, a.GdKd, a.GdNm, a.GdAlmt')
        ->from('msgud a')
        ->where('a.GdLock','N')
        ->where("(a.GdANo LIKE '%$keyword%' OR a.GdKd LIKE '%$keyword%' OR a.GdNm LIKE '%$keyword%')",'',false)
        ->get('',20)
        ->result();
        $arr['query'] = $keyword;
        foreach ($data as $row) {
          $arr['suggestions'][] = array(
            'value'     => $row->GdKd.' - '.$row->GdNm,
            'id'        => $row->GdANo,
            'kode'      => $row->GdKd,
            'nama'      => $row->GdNm,
            'alamat'    => $row->GdAlmt
          );
        }
        if (count($data)>0) {
          echo json_encode($arr);
        } else {
          $arr['suggestions'][] = array(
            'value' => 'Gudang tidak ditemukan',
            'id'    => '',
            'kode'  => '',
            'nama'  => '',
            'alamat'=> ''
          );
          echo json_encode($arr);
        }
      }
    }


    function get_new_print()
    {
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $gdkd = $this->input->post("gdkd");
        $data = $this->db->query("SELECT a.*, b.SOTgl, b.SOJam FROM detsq a
          LEFT JOIN trsq b ON a.SOANo=b.SOANo
          WHERE a.DSOGdg='$gdkd' AND print_by=''
          ORDER BY a.SOANo DESC, b.SOJam DESC")->row();
        echo json_encode($data);
      }
    }


    private function login_api()
    {
      $login_url = 'http://api.qhomedata.id/api_auth';

      $json_data = $this->api_request($login_url,[
        'username' => getconfig("hris_user_api"),
        'password' => getconfig("hris_pass_api"),
        'token' => ""
      ], 'POST');

      $login = json_decode($json_data);
      $this->session->set_userdata("token_api",$login->token);
        // var_dump($login); die();
      return $login->token;
    }

    function get_karyawan()
    {        
      $token = $this->session->userdata("token_api");
      if ($token=="") {
        $token = $this->login_api();
      } 

      $json_data = $this->api_request('http://api.qhomedata.id/hris/karyawan',[
        'token' => $token
      ]);

      $data = json_decode($json_data);
      if (!$data->status) {
        $token = $this->login_api();
        $json_data = $this->api_request('http://api.qhomedata.id/hris/karyawan',[
          'token' => $token
        ]);
        $data = json_decode($json_data);
      }
      $keyword = $this->input->get("query",TRUE);
      $arr['query'] = trim($keyword);
      foreach ($data->data as $row) {
        if (stripos($row->kyano.' - '.$row->kynm,trim($keyword))!==false) {
          $arr['suggestions'][] = array(
            'value'     => $row->kyano.' - '.$row->kynm,
            'id'        => $row->kyano,
            'nik'       => $row->nik,
            'nama'      => $row->kynm
          ); 
        }
      }

      if (isset($arr['suggestions'])) {
        echo json_encode($arr);
      } else {
        $arr['suggestions'][] = array(
          'value'     => "Karyawan tidak ditemukan",
          'id'        => "",
          'nik'       => "",
          'nama'      => "",
        );
        echo json_encode($arr);
      }

    }

    private function api_request($url, array $params, $method = "GET") {
      $query_content = http_build_query($params);
      $fp = fopen($url, 'r', TRUE, 
        stream_context_create([
          'http' => [
            'ignore_errors' => true,
            'header'  => [ 
              'Content-type: application/x-www-form-urlencoded',
              'Content-Length: ' . strlen($query_content),
              'Authorization: Bearer ' . $params['token']
            ],
            'method'  => $method,
            'content' => $query_content
          ]
        ]));
      if ($fp === FALSE) {
        return json_encode(['error' => 'Failed to get contents...', 'status'=>'error']);
      }
      $result = stream_get_contents($fp); 
      fclose($fp);
      return $result;
    }

    function api_request_new($url = "http://api.qhome.id/oauth_jwt", $method = "POST", $token = null)
    {
      $curl = curl_init();
      $username = "root";
      $password = "password";
      curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $method,
      ));

      if ($method == "POST") {
        curl_setopt($curl,CURLOPT_USERPWD,$username . ":" . $password);
      } else if ($method=="GET") {
        $authorization = "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJxaG9tZWRhdGEuaWQiLCJhdWQiOiJxaG9tZWRhdGEuaWQiLCJpYXQiOjE1OTcyMDA0MzgsIm5iZiI6MTU5NzIwMDQ0OCwiZXhwIjoxNTk3MjA0MDM4LCJhaWQiOiIxIiwiZ2lkIjpbeyJncm91cF9pZCI6IjEifSx7Imdyb3VwX2lkIjoiMiJ9XX0.lkA4N3AftFlx5ZtBWYu9Y--j3hrC3SzS_h-h_BUuhs8";
        curl_setopt($curl,CURLOPT_HTTPHEADER,array('Content-Type: application/json',$authorization));
      }

      $response = curl_exec($curl);

      curl_close($curl);
      echo $response;
    }

    function cari_kategori_baru(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      }
      $keyword = $this->input->get("query",TRUE);
      $ex = explode(' ', trim($keyword));
      $match = "";
      $search = "AND (";
      for ($i=0; $i < count($ex); $i++) { 
        $search .= "CONCAT(d.ktgano,' - ',a.KtgNm,' > ',b.KtgNm,' > ', c.KtgNm,' > ', d.KtgNm) LIKE '%".trim($ex[$i])."%' ";
        $match .= "((CONCAT(d.ktgano,' - ',a.KtgNm,' > ',b.KtgNm,' > ', c.KtgNm,' > ', d.KtgNm) LIKE '%".trim($ex[$i])."%')+".(count($ex)-($i)).")";
        if ($i+1 < count($ex)) {
          $search .= "OR ";
          $match .= "+";
        }
      }
      if ($match=="0)") {
        $match = "0";
      }
      if ($search == "AND (") {
        $search = "AND TRUE";
      } else {
        $search .= ")";
      }
      $data = $this->db->query("SELECT $match as m, d.*, CONCAT(d.ktgano,' - ',a.KtgNm,' > ',b.KtgNm,' > ', c.KtgNm,' > ', d.KtgNm) ktg FROM mskategori a
        INNER JOIN mskategori b ON a.KtgANo=b.KtgParent
        INNER JOIN mskategori c ON b.KtgANo=c.KtgParent
        INNER JOIN mskategori d ON c.KtgANo=d.KtgParent
        WHERE a.KtgLock='N' $search 
        ORDER BY m DESC");
      $arr['query'] = $keyword;
      foreach($data->result() as $row){
        $arr['suggestions'][] = array(
          'value'     => $row->ktg,
          'id'        => $row->KtgANo,
          'nama'      => $row->KtgNm,
          'alias'     => $row->KtgAlias,
        );
      }
      if ($data->num_rows()>0) {
        echo json_encode($arr);
      } else { 
        $arr['suggestions'][] = array(
          'value'     => "Kategori Produk tidak ditemukan",
          'id'        => "",
          'nama'      => "",
          'alias'     => "",
        );
        echo json_encode($arr);
      }
    }

    function test($value='')
    {
      print_r($_SERVER);
    }

    function get_all_supp_bj(){
      $SpANo = $this->input->post('SpANo');
      $data = $this->db->query("SELECT SpNm, SpKonsy FROM mssupp where SpANo = '$SpANo'")->row();
      echo json_encode($data);
    }

    function get_produk_supplier_bj(){
      $pdano = $this->input->get("query",TRUE);
      $kunci = 'suksesmandiri96';

      $api_url = "http://supplier.qhomemart.com/apisupplier/getproduk";

      $keyword = [
        'keyword' => $pdano,
        'kunci' => $kunci
      ];

        $client = curl_init($api_url);
        curl_setopt($client, CURLOPT_POST, true);
        curl_setopt($client, CURLOPT_POSTFIELDS, $keyword);
        curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($client);
        curl_close($client);
        $json = json_decode($response);

        if(empty($json)){
          $arr['query'] = $keyword;
              $arr['suggestions'][] = array(
                  'value' => "Tidak ditemukan",
                  'PdNm' => ""
              );
        }else{
          $arr['query'] = $keyword;
          foreach($json as $row){
              $rem_1 = str_replace('<p>','',$row->PdDeskripsi);
              $des_rem = str_replace('</p>','',$rem_1);
              $arr['suggestions'][] = array(
                  'value' => $row->PdANo.'-'.$row->PdNm,
                  'PdANo_Supp' => $row->PdANo,
                  'PdNm' => $row->PdNm,
                  'PdNmAlias' => $row->PdNmAlias,
                  'MrANo' => $row->MrANo,
                  'MrNm' => $row->MrNm,
                  'PdNoAlter' => $row->PdNoAlter,
                  'PdHrgBeliNet' => number_format($row->PdHrgBeliNet),
                  'SpANo' => $row->SpANo,
                  'PdExpired' => $row->PdExpired,
                  'PdMinStk' => $row->PdMinStk,
                  'PdSat' => $row->PdSat,
                  'PdUkrn' => $row->PdUkrn,
                  'PdKet' => $row->PdKet,
                  'PdDeskripsi' => $des_rem,
                  'PdWarna' => $row->PdWarna,
                  'PdFoto1' => $row->PdFoto1,
                  'PdIsi' => $row->PdIsi,
                  'PdKw' => $row->PdKw,
                  'PdHrgPL' => number_format($row->PdHrgPL),
                  'PdHrgJKPs1' => $row->PdHrgJKPs1,
                  'PdHrgJKPs2' => $row->PdHrgJKPs2,
                  'PdHrgJKPs3' => $row->PdHrgJKPs3,
                  'PdHrgJKNet' => number_format($row->PdHrgJKNet),
                  'PdHrgJKMinPs1' => $row->PdHrgJKMinPs1,
                  'PdHrgJKMinPs2' => $row->PdHrgJKMinPs2,
                  'PdHrgJKMinPs3' => $row->PdHrgJKMinPs3,
                  'PdHrgJKMinNet' => number_format($row->PdHrgJKMinNet),
                  'PdHrgJDPs1' => $row->PdHrgJDPs1,
                  'PdHrgJDPs2' => $row->PdHrgJDPs2,
                  'PdHrgJDPs3' => $row->PdHrgJDPs3,
                  'PdHrgJDNet' => number_format($row->PdHrgJDNet),
                  'PdHrgJDPs1' => $row->PdHrgJDPs1,
                  'PdHrgJDPs2' => $row->PdHrgJDPs2,
                  'PdHrgJDPs3' => $row->PdHrgJDPs3,
                  'PdHrgBeliPs1' => $row->PdHrgBeliPs1,
                  'PdHrgBeliPs2' => $row->PdHrgBeliPs2,
                  'PdHrgBeliPs3' => $row->PdHrgBeliPs3
              );
          }
        }

      echo json_encode($arr);
    }

    function get_produk_supplier()
    {
        // if (!$this->input->is_ajax_request()) {
        //     exit('No direct script access allowed');
        // }
        $keyword = $this->input->get("query",TRUE);
        $param['keyword'] = $keyword;
        // if ($this->session->userdata('token')!="") {
            $res = json_decode(get_token());
            $this->session->set_userdata("token",$res->access_token);
        // }


        $supp = json_decode(get_api("https://api.qhomedata.id/supplier/produk",$param,$this->session->userdata('token')));

        // var_dump($supp);
        $arr['query'] = $keyword;
        foreach ($supp->data as $row) {
            $dtmerge = (array) $row;
            $dt1 = array(
                'value'     => $row->PdANo." - ".$row->PdNm." - ".$row->SpANo,
                'id'        => $row->PdANo,
            );
            $arr['suggestions'][] = array_merge($dt1,$dtmerge);
        }
        if (count($supp->data)>0) {
            echo json_encode($arr);
        } else { 
            $arr['suggestions'][] = array(
                'value'     => "Produk tidak ditemukan",
                'id'        => "",
                'nama'      => "",
                'alias'     => "",
            );
            echo json_encode($arr);
        }
    }

  }

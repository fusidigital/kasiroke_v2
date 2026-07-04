<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Setheadgiro extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Log_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
   
      if(cek_akses('sach')!='1'){ redirect('home','refresh'); };
      $this->db->select('setano,setchar');
      $this->db->where('setano','header_jurnal_giro_keluar');
      $this->db->or_where('setano','header_jurnal_giro_masuk');
      $this->db->or_where('setano','header_jurnal_transfer_keluar');
      $this->db->or_where('setano','header_jurnal_transfer_masuk');
      $dataSetting=$this->db->get('mssetprog')->result();
      $data=array();
      foreach ($dataSetting as $keySetting => $valSetting) {
        $data[$valSetting->setano]=json_decode($valSetting->setchar);
      }
  
      $this->load->view('template');
      $this->load->view('setheadgiro/mssetheadgiro_list', $data);
      $this->load->view('footer');
    }

    public function cari(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msaccper
            where AcPLock='N' and (AcPKd like '".$keyword."%' or AcPNm like '%".$keyword."%') order by AcPKd limit 30");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->AcPKd.'-'.$row->AcPNm,
                'id' =>$row->AcPKd,
                'nama' =>$row->AcPNm,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Akun tidak ditemukan",
                'id' =>"",
                'nama' =>"",
            );
            echo json_encode($arr);
        }
        die();
    }

    public function cari_dep(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msdept
            where DpKd like '".$keyword."%' or DpNm like '%".$keyword."%'order by DpNm limit 30");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->DpKd.'-'.$row->DpNm,
                'id' =>$row->DpKd,
                'nama' =>$row->DpNm,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Departemen tidak ditemukan",
                'id' =>"",
                'nama' =>"",
            );
            echo json_encode($arr);
        }
        die();
    }

    public function create_action() 
    {
      $err=0;
      foreach ($_POST as $key => $value) {
        $this->db->where('setano',$key);
        $this->db->update('mssetprog',array('setchar'=>json_encode($value)));
        $err=1;
      }
      $this->Log_model->log("EDIT SETTING HEADER GIRO & TRANSAKSI");
      header("Content-type:application/json");
      echo '{"status":1}';
        die();
    }

}


<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Rencanabyrsuplier extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('kontrabon/Kontrabon_model','rencanabayarsuplier_model','Log_model'));
        $this->load->library('form_validation');
        header('Access-Control-Allow-Origin: *');
        cek_session();
    }
    public function index($act ='', $id ='')
    {
      if(cek_akses('rps')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'rencanabyrsuplier/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'        => $act,
            'id_sct'     => $id, 
            'nf_data'    => NULL,
            'q'          => NULL,
            'qLawan'     => NULL,
            'qPajak'     => NULL,
            'thnSearch' => NULL,
            'blnSearch' => NULL,
            'pagination' => $this->ajax_pagination->create_script(),
            'total_rows' => NULL,
            'start'      => NULL,
        );
        $this->load->view('template');
        $this->load->view('rencanabyrsuplier/v_list_rencanakb', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    public function datahome(){
      $dateNow=date('Y-m-d');
      $dateStart=date('Y-m-d', strtotime('-6 days', strtotime($dateNow)));
      $dataRencana=$this->rencanabayarsuplier_model->dataslide($dateStart,$dateNow);
      $dataSlide=array();
      foreach ($dataRencana as $keyRencana => $valRencana) {
        $dataSlide[$valRencana['tgl_create']][]=$valRencana;
      }
      $data['dataRencana']=$dataSlide;
    //  $this->load->view('template');
      $this->load->view('rencanabyrsuplier/v_slide', $data);
    //  $this->load->view('footer');
    }
    function cari_kb($stBayar){
        header("Content-type:application/json");
          $keyword = $this->input->get("query",TRUE);
          $data = $this->db->query("select t.KBANo,s.SpNm,SUM(d.DKBHrgNet) AS total, 
                      ROUND(SUM(d.DKBHrgNet)-
                  IFNULL((SELECT SUM(BKBRp-BKBKbl+BKBBiaya) FROM byrkb WHERE LEFT(BKBANo, 15)=t.KBANo),0), 2) as sisa from trkb t 
                  join detkb d on d.KBANo=t.KBANo 
                  join mssupp s on s.SpANo=t.SpANo where t.KBANo like '%".$keyword."%' GROUP BY t.KBANo limit 10 ");
          $arr['query'] = $keyword;
          foreach($data->result() as $row){
            if($stBayar=='BelumLunas'){
              if($row->sisa!='0.00'){
                $arr['suggestions'][] = array(
                    'value'     => $row->KBANo.' - '.$row->SpNm,
                    'id'        => $row->KBANo,
                    'SpNm' => $row->SpNm,
                    'sisa' => $row->sisa,
                );
              }
            }else{
              if($row->sisa=='0.00'){
                $arr['suggestions'][] = array(
                    'value'     => $row->KBANo.' - '.$row->SpNm,
                    'id'        => $row->KBANo,
                    'SpNm' => $row->SpNm,
                    'sisa' => $row->sisa,
                );
              }
            }
          }
         // echo $this->db->last_query();die();
          if (count($arr)>1) {
              echo json_encode($arr);
          } else { // jika tidak ditemukan
              $arr['suggestions'][] = array(
                  'value'     => 'Kontrabon tidak ditemukan',
                  'id' => '',
                  'SpNm' => '',
                  'sisa' => '',
              );
              echo json_encode($arr);
          }
        die();
      //}
    }
    public function create_action(){
      if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
      } else {
        $tempoex=explode("/",$this->input->post('tgltempo'));
        $bayarex=explode("/",$this->input->post('tglbayar'));
        header("Content-type:application/json");
        if(empty($this->input->post('idPerencanaan'))){
          $data=array(
              'KBANo' => $this->input->post('noKB'),
              'SpNm'  => $this->input->post('nmsuplier'),
              'nominal'  => $this->input->post('sisa'),
              'tgl_tempo'  => $tempoex[2].'-'.$tempoex[1].'-'.$tempoex[0],
              'tgl_create'  => date('Y-m-d'),
              'tgl_bayar' => $bayarex[2].'-'.$bayarex[1].'-'.$bayarex[0]
            );
          $insert=$this->rencanabayarsuplier_model->insert($data);
          if($insert){
            echo '{"code":"0","tipe":"baru"}';
          }else{
            echo '{"code":"1","tipe":"baru"}';
          }
        }else{
          $data=array(
              'KBANo' => $this->input->post('noKB'),
              'SpNm'  => $this->input->post('nmsuplier'),
              'nominal'  => $this->input->post('sisa'),
              'tgl_tempo'  => $tempoex[2].'-'.$tempoex[1].'-'.$tempoex[0],
              'tgl_create'  => date('Y-m-d'),
              'tgl_bayar' => $bayarex[2].'-'.$bayarex[1].'-'.$bayarex[0]
            );
          $update=$this->rencanabayarsuplier_model->update($this->input->post('idPerencanaan'),$data);
          if($update){
            echo '{"code":"0","tipe":"edit"}';
          }else{
            echo '{"code":"1","tipe":"edit"}';
          }
        }
        die();
      }
    }
    public function getdatatable(){
      $list = $this->rencanabayarsuplier_model->get_datatables();
      $data = array();
      $no = $_POST['start'];
      $cekAkses=cek_akses('rps');
      foreach ($list as $rencanaBayar) {
        $tempoex=explode("-",$rencanaBayar->tgl_tempo);
        $tbayarex=explode("-",$rencanaBayar->tgl_bayar);
          $no++;
          $row = array();
          $row[] = $no;
          $row[] = $rencanaBayar->SpNm;
          $row[] = $rencanaBayar->KBANo;
          $row[] = number_format($rencanaBayar->nominal,2,'.',',');
          $row[] = $tempoex[2].'/'.$tempoex[1].'/'.$tempoex[0];
          $row[] = $tbayarex[2].'/'.$tbayarex[1].'/'.$tbayarex[0];
          if($cekAkses==1){
            $row[] = '<a href="#" class="btn btn-primary btn-sm edit" data-toggle="tooltip" data-placement="top" title="Edit" data-idperencanaan="'.$rencanaBayar->id_rencanabyr.'"><i class="fa fa-edit" alt="Edit"></i></a>
                    <a href="#" onclick="delRencana(\''.$rencanaBayar->id_rencanabyr.'\',\''.$rencanaBayar->KBANo.'\')" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Hapus"><i class="fa fa-trash" alt="Hapus"></i></a>';
          }else{
            $row[]='';
          }
          $data[] = $row;
      }
      $output = array(
                      "draw" => $_POST['draw'],
                      "recordsTotal" => $this->rencanabayarsuplier_model->count_all(),
                      "recordsFiltered" => $this->rencanabayarsuplier_model->count_filtered(),
                      "data" => $data,
              );
      echo json_encode($output);
      die();
    }
    public function delete(){
      if(cek_akses('rps')){
        $this->rencanabayarsuplier_model->delete($this->input->post('idRencana'));
        echo '{"code":"1","tipe":"delete"}';
        die();
      }else{
        echo '{"code":"0","tipe":"delete"}';
        die();
      }
    }
    private function rp_dot($value)
    {
        return $value==null ? 0 : number_format($value, 0, ",", ".");
    }
}
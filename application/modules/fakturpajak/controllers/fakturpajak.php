<?php



if (!defined('BASEPATH'))

    exit('No direct script access allowed');

    

class Fakturpajak extends CI_Controller

{

    function __construct()

    {

        parent::__construct();

        $this->load->model(array('so/So_model','fakturpajak_model','Log_model'));

        $this->load->library('form_validation');

        header('Access-Control-Allow-Origin: *');

        cek_session();

    }



    



    public function index($act ='', $id ='')

    {

        if(cek_akses('fpj')!='1'){ redirect('home','refresh'); };

        $this->load->library('Ajax_pagination');

        $config['target']      = '#tbl_data';

        $config['base_url']    = base_url().'fakturpajak/search';

        $this->ajax_pagination->initialize($config);

        $data = array(

            'act'        => $act,

            'id_sct'     => $id, 

            // 'nf_data'    => NULL,

            'data_fakturpajak'    => NULL,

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

        $this->load->view('fakturpajak/v_list_fakturpajak', $data);

        $this->load->view('footer');

        $this->session->unset_userdata('message');

    }



    public function searchLawan(){

        $field= $this->input->post('field');

        $key= $this->input->post('key');

        if($key==''){

          $data['dataLawan']='';

        }else{

          $data['dataLawan']=$this->fakturpajak_model->data_lawan($field,$key);

        }

        $this->load->view('fakturpajak/v_list_lawan',$data);

    }



    function cari(){

        $npwp=$_GET['npwp'];

        $cari =$this->db->cari($npwp)->result();

        echo json_encode($cari);

    } 



    function cari_bydate()

    {

        if(!$this->input->is_ajax_request()){

            exit('No direct script access allowed');

        }else{

            header("Content-type:application/json");

            $awal = $this->input->get('tgl_mulai',TRUE);

            $akhir = $this->input->get('tgl_akhir',TRUE);

            $data = $this->db->query("SELECT * FROM trfaktur_pajak WHERE tanggal BETWEEN '$awal' AND '$akhir' ORDER BY tanggal DESC");

            $arr['tgl_mulai']['tgl_akhir'] = $keyword;



            if ($data->num_rows()>0) {

                echo json_encode($arr);

            }else{

                echo "Tidak ada data";

            }

            die();

            

        }

       

        

    }



   



    function cari_npwp(){

			if (!$this->input->is_ajax_request()) {

					exit('No direct script access allowed');

			} else {

				header("Content-type:application/json");

					$keyword = $this->input->get("query",TRUE);

					$data = $this->db->query("SELECT * FROM mslawanpajak

							where npwp like '%".$keyword."%' order by nama asc limit 10 ");

					$arr['query'] = $keyword;

					foreach($data->result() as $row){

							$arr['suggestions'][] = array(

									'value'     => $row->npwp.' - '.$row->nama,

									'id'        => $row->npwp,

									'nama' => $row->nama,

									'jalan' => $row->jalan,

									'blok' => $row->blok,

									'rt' => $row->rt,

									'rw' => $row->rw,

									'kelurahan' => $row->kelurahan,

									'kecamatan' => $row->kecamatan,

									'kabupaten' => $row->kabupaten,

									'propinsi' => $row->propinsi,

									'kodepos' => $row->kode_pos,

									'telp' => $row->no_telp,

							);

					}

					if ($data->num_rows()>0) {

							echo json_encode($arr);

					} else { // jika tidak ditemukan

							$arr['suggestions'][] = array(

									'value'     => 'No NPWP tidak ditemukan',

									'id' => '',

									'nama' => '',

									'alamat' => '',

									'blok' => '',

									'rt' => '',

									'rw' =>'',

									'keluarahan' => '',

									'kecamatan' => '',

									'kabupaten' => '',

									'propinsi' => '',

									'kodepos' => '',

									'telp' => '',

							);

							echo json_encode($arr);

					}

				die();

			}

    }



		function cari_so(){

			if (!$this->input->is_ajax_request()) {

					exit('No direct script access allowed');

			} else {

					header("Content-type:application/json");

					$keyword = $this->input->get("query",TRUE);

					$data = $this->db->query("SELECT * FROM trso t join mscust m on m.CsANo=t.CsANo  

							where t.SOANo like '%".$keyword."%' order by SOCsNm asc limit 10 ");

					$arr['query'] = $keyword;

					foreach($data->result() as $row){

							$arr['suggestions'][] = array(

									'value'     => $row->SOANo.' - '.$row->SOCsNm,

									'id'        => $row->SOANo,

							);

					}

					if ($data->num_rows()>0) {

							echo json_encode($arr);

					} else { // jika tidak ditemukan

							$arr['suggestions'][] = array(

									'value'     => 'No SO tidak ditemukan',

									'id' => '',

							);

							echo json_encode($arr);

					}

				

				die();

			}

    }



		public function detailtransaksi(){

			$noSo=$this->input->post('noSo');

			

			 $data = array(

                

            'SOdata' => $this->So_model->get_by_id($noSo),

            

            'SO_pd'  => $this->So_model->get_bayar_so($noSo)

        );

        // $data['produkSo']=$this->So_model->get_bayar_so($noSo);

        $data['produkSo']=$this->So_model->get_produk_so($noSo);	

		//	echo $this->db->last_query();die();

      $this->load->view('fakturpajak/det_transaksi', $data);

     



    //KALO ERROR SINI TES dulu 

    //   $this->load->view('fakturpajak/v_list_fakturpajak', $data);

			//die();

		}



    



    public function search($pg=0)

    {

        $this->load->library('Ajax_pagination');

        $this->perPage = 20;

        $page = $this->input->post('page');



        if(!$page) {

            $start = $pg;

        }else{

            $start = $page;

        }

        $q = $this->input->post('keyword');

        $field = $this->input->post('name');

        $value = $this->input->post('value');

        $param = array($field[0] => $value[0]);

        for ($i=0; $i < count($field); $i++) { 

            $param[$field[$i]] = $value[$i];

        }

        

        $totalRec = 20;

       

         if ($this->input->post('limit')=='true') {

            $start = 0;

            if ($totalRec > $this->perPage) {

                $totalRec = $this->perPage;

            }

        } else {

            $totalRec = $this->fakturpajak_model->total_rows($q, $param);

        }

        $order = 'ASC';

        if ($this->input->post('desc')=='true') {

            $order = 'DESC';

        }

         

       /*  print_r($totalRec);die(); */

       $dat = $this->fakturpajak_model->get_limit_data($this->perPage, $start, $q, $param, $order);

     //  echo $this->db->last_query();die();

        $config['target']      = '#tbl_data';

        $config['keyword']     = '#keyword';

        $config['num_links']   = 3;

        $config['base_url']    = base_url().'fakturpajak/search';

        $config['total_rows']  = $totalRec;

        $config['per_page']    = $this->perPage;

        $this->ajax_pagination->initialize($config);

        

        $data = array(

            'data_fakturpajak'    => $dat,

            'q'          => $q,

            'pagination' => $this->ajax_pagination->create_links(),

            'total_rows' => $config['total_rows'],

            'start'      => $start,

        );



        $this->load->view('fakturpajak/ajax', $data, FALSE);

    }



    public function read() 

    {

        // $id = $this->input->post('FPNo');

        //cek jika error

        $id = $this->input->post('id_fakturpajak');

        $setPpn = getconfig("ppn");

        $tinv = $tdpp = $tppn = 0;

        if(empty($id)) {

            $data        = new \stdClass();

            $data->NFANo = '';

            $data->SpNm  = '';

            $data->SpANo = '';

            $data->NFVia = '';

            $data->NFTgl = '';

            $data->tdpp  = '';

            $data->tppn  = '';

            $data->tinv  = '';

            $data->tta   = '';

            $data->ttb   = '';

            $data->ttc   = '';

            $data->ttd   = '';

            $data->SpTOP = '';

        } else {

            $data = $this->fakturpajak_model->get_by_id($id);

            

            if(!$data) {  echo 'notfound';die; }

            // foreach($data->det as $k => $v) {

            //     $inv = round((float) $v->SOANo);

            //     if($v->DSOSeq=='dt') {   

            //         $dpp = round($inv/$setPpn);

            //         $ppn = round($inv-$dpp);



            //         $data->det[$k]->invrp = rp($inv);

            //         $data->det[$k]->dpprp = rp($dpp);

            //         $data->det[$k]->ppnrp = rp($ppn);

            //         $tdpp = $tdpp+$dpp;

            //         $tppn = $tppn+$ppn;

            //     } else {

            //         $data->det[$k]->invrp = '-'.rp($inv*-1);

            //         $data->det[$k]->dpprp = '';

            //         $data->det[$k]->ppnrp = '-';

            //     }

            //     $tinv = $tinv+$inv;

            // }

            

        }

         /* echo'<pre>';

        print_r($data);

        '</pre>';  */



        // print_r($data);

        $this->load->view('fakturpajak/fp_form_tt', $data);

    }



    public function read_tt() 

    {

        // $id = $this->input->post('NFANo');

        $id = $this->input->post('id_fakturpajak');

        $tinv = $tdpp = $tppn = 0;

        if(empty($id)) {

            $data        = new \stdClass();

            $data->NFANo = '';

            $data->SpNm  = '';

            $data->NFVia = '';

            $data->NFTgl = '';

            $data->TTANo = '';

            $data->tinv  = '';

            $data->SpTOP = '';



            

        } else {

            $data = $this->notes_form_model->get_by_id($id);

            if(!$data) {  echo 'notfound';die; }

            // foreach($data->det as $k => $v) {

            //     if($v->DNFTipe=='dt') {   

            //         $inv = round((float) $v->DNFInv);

            //         $data->det[$k]->invrp = rp($inv);

            //         $tinv = $tinv+$inv;

            //     } else {

            //         unset($data->det[$k]);

            //     }

            // }

        }

        // $data->tinv   = rp($tinv);

        // $data->button = 'i';

        // $data->type   = 'read';



        // print_r($data);



        $this->load->view('fakturpajak/fp_form_tt', $data);

    }



    public function create() 

    {

			$data='';

      $this->load->view('fakturpajak/fp_form', $data);

    }



    public function datalawan() 

    {

      if (!$this->input->is_ajax_request()) {

          exit('No direct script access allowed');

      } else {

          /* $this->load->library('Ajax_pagination');

          $this->perPage = 20;

          $page = $this->input->post('page');

          if(!$page){

              $start = $pg;

          }else{

              $start = $page;

          }

          $q = $this->input->post('keyword');

          $field = $this->input->post('name');

          $value = $this->input->post('value');

          $param = array($field[0] => $value[0]);

          for ($i=0; $i < count($field); $i++) { 

              $param[$field[$i]] = $value[$i];

          }

          $totalRec = 20;

          if ($this->input->post('limit')=="true") {

              $start = 0;

              if ($totalRec > $this->perPage) {

                  $totalRec = $this->perPage;

              }

          }else{

              $totalRec = $this->So_model->total_rows($q, $param);

          }

          $order = "ASC";

          if ($this->input->post('desc')=="true") {

              $order = "DESC";

          }

          $so = $this->So_model->get_limit_data($this->perPage, $start, $q, $param);

          //pagination configuration

          $config['target']      = '#tbl_data';

          $config['keyword']     = '#keyword';

          $config['num_links']   = 10;

          $config['base_url']    = base_url().'so/search';

          $config['total_rows']  = $totalRec;

          $config['per_page']    = $this->perPage;

          $this->ajax_pagination->initialize($config);

          //get the posts data

          $data = array(

              'so_data' => $so,

              'q' => $q,

              'pagination' => $this->ajax_pagination->create_links(),

              'total_rows' => $config['total_rows'],

              'start' => $start,

          );

          $this->load->view('so/ajax_list', $data, FALSE); */

          echo 'data';

      }

    }



    public function create_action()

    {

        $p = $this->input->post();

        // print_r($p);die();

        // $id_fakturpajak = $this->input->post('id_fakturpajak');

        $data = array(

        

            "npwp"   => $p['npwp'],

            "nama"   => $p['namaLawan'],

            "jalan"   => $p['jalan'],

            "blok"   => $p['blok'],

            "no_rumah"   => $p['noRumah'],

            "rt"   => $p['rt'],

            "rw"   => $p['rw'],

            "kecamatan"   => $p['kecamatan'],

            "kelurahan"   => $p['kelurahan'],

            "kabupaten"   => $p['kabupaten'],

            "propinsi"   => $p['propinsi'],

            "kode_pos"   => $p['kodepos'],

            "no_telp"   => $p['notelp'],



        );

        



        $tglAuto = date("Y-m-d H:i:s");

        $nofaktur = $p['noFaktur1'].$p['noFaktur2'].$p['noFaktur3'].$p['noFaktur4'];



            

            $this->db->trans_start();

            

            

            if(empty($p['id_fakturpajak'])){

                $npwp = $p['npwpget'];

                $cek = $this->db->query("SELECT * FROM mslawanpajak WHERE npwp = '$npwp'");

                if($cek->num_rows > 0) {

                    

                    $dataTrfaktur = array(

                        "npwp_lawan" => $p['npwpget'],

                        "dpp" =>$p['dppadd'],

                        "ppn" => $p['ppnadd'],

                        "kd_jenis_transaksi" => $p['detTransaksi'],

                        "fg_pengganti" => $p['jenFaktur'],

                        "no_faktur" => $nofaktur,

                        "referensi" => substr($p['refrensi'],0,15),

                        "tanggal" => $p['tglFaktur'],

                        "masa" => $p['masa'],

                        "tahun" => $p['tahun'],

                        "create_at" =>$tglAuto,

                    );

                    

                    $this->fakturpajak_model->insertTrfaktur($dataTrfaktur);

                }else{

                    $dataTrfaktur = array(

                        "npwp_lawan" => $p['npwp'],

                        "dpp" =>$p['dppadd'],

                        "ppn" => $p['ppnadd'],

                        "kd_jenis_transaksi" => $p['detTransaksi'],

                        "fg_pengganti" => $p['jenFaktur'],

                        "no_faktur" => $nofaktur,

                        "referensi" => substr($p['refrensi'],0,15),

                        "tanggal" => $p['tglFaktur'],

                        "masa" => $p['masa'],

                        "tahun" => $p['tahun'],

                        "create_at" =>$tglAuto,

                    );

                    $this->fakturpajak_model->insert($data);

                    $this->fakturpajak_model->insertTrfaktur($dataTrfaktur);

                }

                

                echo "simpan";

                

            }elseif($p['id_fakturpajak']==$p['id_fakturpajak']){

                

                $dataTrfakturUp = array(

                    "npwp_lawan" => $p['npwp'],

                    //lanjut disini oke

                    "dpp" => $p['dppedit'],

                    "ppn" => $p['ppnedit'],

                    //cek index dulu ya

                    "kd_jenis_transaksi" => $p['detTransaksi'],

                    "fg_pengganti" => $p['jenFaktur'],

                    "no_faktur" => $nofaktur,

                    "referensi" => substr($p['refrensi'],0,15),

                    "tanggal" => $p['tglFaktur'],

                    "masa" => $p['masa'],

                    "tahun" => $p['tahun'],

                    "create_at" =>$tglAuto,

                );

                $this->fakturpajak_model->update($p['id_fakturpajak'], $dataTrfakturUp);

                $this->fakturpajak_model->updateLawanPajak($p['npwp'],$data);

                echo "edit";               

            }        

            

            $this->db->trans_complete();

            

             die();  

            

           

       

    }



    



    public function update() 

    {

        $id=$this->input->post('id_fakturpajak');

        if(empty($id)) {

            $data         = new \stdClass();

            $data->NFANo  = '';

            $data->SpNm   = '';

            $data->SpANo  = '';

            $data->NFVia  = '';

            $data->NFTgl  = '';

            $data->tdpp   = '';

            $data->tppn   = '';

            $data->tinv   = '';

            $data->tta    = '';

            $data->ttb    = '';

            $data->ttc    = '';

            $data->ttd    = '';

            $data->button = 'u';

            $data->type   = 'update';

        } else {

            $data = $this->fakturpajak_model->get_by_id($id);

            if(!$data) {

                $data = 'notfound';

            } else {

                $data->button = 'u';

                $data->type   = 'update';

            }

        }

        $this->load->view('fakturpajak/fp_form', $data);

    }

    

    

    public function delete() 

    {

        $id  = $this->input->post("id_fakturpajak");

        $npwp  = $this->input->post("npwp");

        $row = $this->fakturpajak_model->get_by_id($id);

        if(!$row) {

            echo "notfound";

        } else {

            $this->db->trans_start();

            $this->fakturpajak_model->delete($id);

            $this->fakturpajak_model->deleteLawan($npwp);

            

            $this->db->trans_complete();

            echo "OK";

        }

        die();

    }



    public function cetak($id=NULL){

        if ($id!=NULL) {

            $tinv = $tdpp = $tppn = 0;

            $setPpn=getconfig("ppn");

            $data = $this->notes_form_model->get_by_id($id);

            foreach($data->det as $k => $v) {

                $inv = round((float) $v->DNFInv);

                if($v->DNFTipe=='dt') {   

                    $dpp = round($inv/$setPpn);

                    $ppn = round($inv-$dpp);



                    $data->det[$k]->invrp = $this->rp_dot($inv);

                    $data->det[$k]->dpprp = $this->rp_dot($dpp);

                    $data->det[$k]->ppnrp = $this->rp_dot($ppn);

                    $tinv = $tinv+$inv;

                    $tdpp = $tdpp+$dpp;

                    $tppn = $tppn+$ppn;

                } else {

                    $data->det[$k]->invrp = $this->rp_dot($inv);

                    $data->det[$k]->dpprp = '';

                    $data->det[$k]->ppnrp = '-';

                    $tinv = $tinv+$inv;

                }

            }



            $data->tinv   = $this->rp_dot($tinv);

            $data->tdpp   = $this->rp_dot($tdpp);

            $data->tppn   = $this->rp_dot($tppn);

            $this->load->view('notes_form/nf_print', $data);

        } else {

            redirect(site_url('notes_form'));

        }

    }



    public function cetak_tt($id=NULL){

        if ($id!=NULL) {

            $tinv = 0;

            $data = $this->notes_form_model->get_by_id($id);

            foreach($data->det as $k => $v) {

                if($v->DNFTipe=='dt') {   

                    $inv = round((float) $v->DNFInv);

                    $data->det[$k]->invrp = $this->rp_dot($inv);

                    $tinv = $tinv+$inv;

                } else {

                    unset($data->det[$k]);

                }

            }

            $data->tinv   = $this->rp_dot($tinv);

            $this->load->view('notes_form/nf_print_tt', $data);

        } else {

            redirect(site_url('notes_form'));

        }

    }



    public function cari_supp()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $keyword      = $this->input->get("query", TRUE);

            $data         = $this->db->query("SELECT * FROM mssupp where SpNm LIKE '%$keyword%' limit 10");

            $arr['query'] = $keyword;

            foreach($data->result() as $row){

                $arr['suggestions'][] = array(

                    'value' => $row->SpNm.($row->SpKonsy=="Y"?" .":""),

                    'id'    => $row->SpANo,

                    'top'   => $row->SpTOP

                );

            }

            if ($data->num_rows()<1) {

                $arr['suggestions'][] = array(

                    'value' => "Data tidak ditemukan",

                    'id'    => "",

                    'top'   => ""

                );

            }

            echo json_encode($arr);

        }

    }



    public function cari_tt()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

            $keyword      = $this->input->get("query", TRUE);

            $data         = $this->db->query("SELECT * FROM msnftt where TTNm LIKE '%$keyword%' limit 10");

            $arr['query'] = $keyword;

            foreach($data->result() as $row){

                $arr['suggestions'][] = array(

                    'value' => $row->TTNm

                );

            }

            if ($data->num_rows()<1) {

                $arr['suggestions'][] = array(

                    'value' => "(tidak ditemukan)",

                );

            }

            echo json_encode($arr);

        }

    }



    public function get_bl()

    {

        $id    = $this->input->post("spano");

        $start = $this->input->post("start");

        $end   = $this->input->post("end");

        $upd   = $this->input->post("isupd")=='1' ? true : false;

        $setPpn = getconfig("ppn");

        $row   = $upd ? $this->notes_form_model->get_bl_upd($id) : $this->notes_form_model->get_bl($id, $start, $end);

        foreach ($row as $k => $v) {

            $row[$k]->DNFTipe = isset($v->DNFTipe) ? $v->DNFTipe : 'dt';



            $inv = (float) ($upd ? $v->DNFInv : $v->inv);

            $inv = $row[$k]->DNFTipe=='cn' ? $inv*-1 : $inv;

            $dpp = $inv/$setPpn;

            $ppn = $inv-$dpp;



            $row[$k]->inv     = $inv;

            $row[$k]->dpp     = $dpp;

            $row[$k]->ppn     = $ppn;

            $row[$k]->invrp   = rp($inv);

            $row[$k]->dpprp   = rp($dpp);

            $row[$k]->ppnrp   = rp($ppn);

            

            $row[$k]->BLTgl   = $upd ? $v->DNFTgl : tgl_indo_short($v->BLTgl);

            $row[$k]->iscek   = $upd ? ($v->DNFCek==1?'checked':'') : '';

            if($upd) {

                $row[$k]->BLInvoice = $v->DNFNoInv;

                $row[$k]->DBLFaktur = $v->DNFNoFP;

                $row[$k]->BLANo     = $v->DNFBLAno;

            } else {

                $row[$k]->DBLFaktur = substr(str_replace(',', '', $v->DBLFaktur), 0, 19);

                $row[$k]->DBLFaktur = !$row[$k]->DBLFaktur ? '' : $row[$k]->DBLFaktur;

            }

        }

        echo json_encode($row);

    }



    private function rp_dot($value)

    {

        return $value==null ? 0 : number_format($value, 0, ",", ".");

    }



    



    function csv($id = NULL){



            $row = $this->fakturpajak_model->get_by_id($id);

            if(!$row){

                echo "notfound";

            }else{

                $data = [];

            $data = $this->fakturpajak_model->get_by_id($id);

         /*    echo'<pre>';

            print_r($data);

            '</pre>'; */



            $almt = "JL. " . $data->jalan . " Blok " .  $data->blok . 

            " - No " . $data->no_rumah .   

            " RT: " . $data->rw . " RW: " . $data->rt. " Kel. " . $data->kelurahan .

            " Kec. " . $data->kecamatan . " Kota/Kab. " . $data->kabupaten. " " . $data->propinsi . " " .$data->kode_pos;



            // $dpp = round($data->dpp,0,PHP_ROUND_HALF_DOWN); 

            // $ppn = round($data->ppn,0,PHP_ROUND_HALF_DOWN);

            

            $dpp = floor($data->dpp); 

            $ppn = floor($data->ppn); 



            $filename = $data->referensi.'.csv';

            header( 'Content-Type: text/csv' );

            header( 'Content-Disposition: attachment;filename='.$filename);

            

            echo '"FK"'.','.'"KD_JENIS_TRANSAKSI"'.','.'"FG_PENGGANTI"'.','.'"NOMOR_FAKTUR"'.','.'"MASA_PAJAK"'.','.'"TAHUN_PAJAK"'.','.'"TANGGAL_FAKTUR"'.','.'"NPWP"'.','.'"NAMA"'.','.'"ALAMAT_LENGKAP"'.','.'"JUMLAH_DPP"'.','.'"JUMLAH_PPN"'.','.'"JUMLAH_PPNBM"'.','.'"ID_KETERANGAN_TAMBAHAN"'.','.'"FG_UANG_MUKA"'.','.'"UANG_MUKA_DPP"'.','.'"UANG_MUKA_PPN"'.','.'"UANG_MUKA_PPNBM"'.','.'"REFERENSI"'."\n";



             echo '"LT"'.','.'"NPWP"'.','.'"NAMA"'.','.'"JALAN"'.','.'"BLOK"'.','.'"NOMOR"'.','.'"RT"'.','.'"RW"'.','.'"KECAMATAN"'.','.'"KELURAHAN"'.','.'"KABUPATEN"'.','.'"PROPINSI"'.','.'"KODE_POS"'.','.'"NOMOR_TELEPON"'."\n";



             echo '"OF"'.','.'"KODE_OBJEK"'.','.'"NAMA"'.','.'"HARGA_SATUAN"'.','.'"JUMLAH_BARANG"'.','.'"HARGA_TOTAL"'.','.'"DISKON"'.','.'"DPP"'.','.'"PPN"'.','.'"TARIF_PPNBM"'.','.'"PPNBM"'."\n";

            

             $fk = 'FK';

             $lt = 'LT';

             $nol = '0';

             $nol2 = '0.0';

             $of = 'OF';

             //DATA

             echo "\"".$fk."\", \"".$data->kd_jenis_transaksi."\",\"".$data->fg_pengganti."\",\"".substr($data->no_faktur,3)."\",\"".$data->masa."\",\"".$data->tahun."\",\"".$data->tanggal."\",\"".$data->npwp."\",\"".$data->nama."\",\"".$almt."\",\"".$dpp."\",\"".$ppn."\",\"".$nol."\",\"".$nol."\",\"".$nol."\",\"".$nol."\",\"".$nol."\",\"".$nol."\",\"".$data->referensi."\"\n";



             echo "\"".$lt."\", \"".$data->npwp_lawan."\",\"".$data->nama."\",\"".$data->jalan."\",\"".$data->blok."\",\"".$data->no_rumah."\",\"".$data->rt."\",\"".$data->rw."\",\"".$data->kecamatan."\",\"".$data->kelurahan."\",\"".$data->kabupaten."\",\"".$data->propinsi."\",\"".$data->kode_pos."\",\"".$data->no_telp."\"\n";

            

            $dpptot = 0;

            $ppntot = 0;

            $setPpn = getconfig("ppn");

            foreach($data->det as $k=>$v){

                  $ht = $v->DSOHrgSatNet*$v->DSOQty;

                  $dpp = round($ht / 1.1,0);

                  $ppn = round($ht - $dpp,0);

                  $dpptot += ($v->DSOHrgSatNet*$v->DSOQty) / 1.1;

                  $ppntot += $ht - $dpp;

                echo "\"".$of."\",\"". $v->PdANo."\",\"".$v->PdNm."\",\"".round(($v->DSOHrgSatNet/$setPpn),0)."\",\"".$v->DSOQty."\",\""

                .round($dpptot,0)."\",\"".$nol2."\",\"".round($dpp,0)."\",\"".round($ppn,0)."\",\"".$nol."\",\"".$nol2."\"\n";

            }

    

            $fp = fopen('php://output', 'w');

            fclose($fp);



            }

        die();

    }



   



   



   



    



  





}




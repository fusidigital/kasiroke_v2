<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Kontrabon extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Kontrabon_model','Log_model', 'suplier/Suplier_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('kb')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'kontrabon/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'kontrabon_data' => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('kontrabon/trkb_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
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
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Kontrabon_model->total_rows($q, $param, $q);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $kb = $this->Kontrabon_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'kontrabon/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'kontrabon_data' => $kb,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('kontrabon/trkb_list_ajax', $data, FALSE);

    }

    private function modal_cari_supplier($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_sup';
        $config['keyword']     = '#keyword_sup';
        $config['link_func']   = 'getData_sup';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'suplier_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script_sup' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_supplier($pg=0)
    {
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
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=='true') {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Kontrabon_model->total_rows_sup($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $sup = $this->Kontrabon_model->get_limit_data_sup($this->perPage, $start, $q, $param, $order);
        //pagination configuration
        $config['target']      = '#tbl_data_sup';
        $config['keyword']     = '#keyword_sup';
        $config['link_func']   = 'getData_sup';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'kontrabon/cari_supplier';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'suplier_data' => $sup,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'script_sup' => $this->ajax_pagination->create_script(),
        );

        //load the view
        $this->load->view('modal/ajax_list_supplier', $data, FALSE);
    }

    private function modal_cari_ref($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_refkb';
        $config['keyword']     = '#keyword_refkb';
        $config['link_func']   = 'getData_refkb';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_ref($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        $start = 0;
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        $sup = $param['input1'];
        $ref = $param['select1'];
        
        //total rows count
        $totalRec = 20;
        $so = $this->Kontrabon_model->get_qref($sup, $q, $ref, $this->perPage, $start, FALSE);
        
        //pagination configuration
        $config['target']      = '#tbl_data_refkb';
        $config['keyword']     = '#keyword_refkb';
        $config['link_func']   = 'getData_refkb';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'kontrabon/cari_ref';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $so,
            'q' => $q,
            'pagination' => "",
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'script' => $this->ajax_pagination->create_script(),
        );

        //load the view
        $this->load->view('modal/ajax_list_refkb', $data, FALSE);
    }

    private function modal_cari_giro($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_giro';
        $config['keyword']     = '#keyword_giro';
        $config['link_func']   = 'getData_giro';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_giro($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        $start = 0;
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = 20;
        $giro = $this->Kontrabon_model->get_limit_data_giro($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_giro';
        $config['keyword']     = '#keyword_giro';
        $config['link_func']   = 'getData_giro';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'kontrabon/cari_giro';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $giro,
            'q' => $q,
            'pagination' => "",
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'script' => $this->ajax_pagination->create_script(),
        );

        //load the view
        $this->load->view('modal/ajax_refgiro', $data, FALSE);
    }

    private function modal_cari_tk($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_tk';
        $config['keyword']     = '#keyword_tk';
        $config['link_func']   = 'getData_tk';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_tk($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        $start = 0;
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = 20;
        $giro = $this->Kontrabon_model->get_limit_data_tk($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_tk';
        $config['keyword']     = '#keyword_tk';
        $config['link_func']   = 'getData_tk';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'kontrabon/cari_tk';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $giro,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'script' => $this->ajax_pagination->create_script(),
        );

        //load the view
        $this->load->view('modal/ajax_reftk', $data, FALSE);
    }

    public function create() 
    {
        $data1 = $this->modal_cari_supplier('kontrabon/cari_supplier');
        $data2 = $this->modal_cari_ref('kontrabon/cari_ref');
        $data3 = $this->modal_cari_giro('kontrabon/cari_giro');
        $data4 = $this->modal_cari_tk('kontrabon/cari_tk');
        $tipebyr = $this->db->query("SELECT * FROM mstpbyr WHERE TBLock!='Y' AND TBTrans='K'")->result();
        $databank = $this->db->query("SELECT concat(BnKd,'-',BnRek) as BSOBank FROM msbank")->result();
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('kontrabon/create_action'),
            'KBANo' =>  null,
            'BKBANo' =>  NULL,
            'KBTgl' => date('Ymd'),
            'SpANo' => NULL,
            'SpNm' => NULL,
            'KBKet' => NULL,
            'KBCekInt' => NULL,
            'KBPrint' => NULL,
            'KBLsUpd' => NULL,
            'KBLsUsr' => NULL,
            'data_tipebyr' => $tipebyr,
            'data_bank' => $databank,
        );

        //$data = array_merge($data1,$data);
        $this->load->view('kontrabon/trkb_form', $data);
        $this->load->view('modal/modal_supplier', $data1);
        $this->load->view('modal/modal_refkb', $data2);
        $this->load->view('modal/modal_refgiro', $data3);
        $this->load->view('modal/modal_reftk', $data4);
        $this->session->unset_userdata('message');
    }
    
    public function create_action() 
    {
        $this->db->trans_start();
        $KBANo = $this->input->post('KBANo');
        $tempo = tgl_convert($this->input->post('tempo'));
        $tgl = substr(tgl_convert($this->input->post('KBTgl',TRUE)),2,4);
        $ket = "i";
        if ($KBANo=="" || $KBANo==null) {
            $KBANo = $this->Kontrabon_model->nourut("KB", $tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }

        $tr = array(
          'KBANo' => $KBANo,
          'KBTgl' => tgl_convert($this->input->post('KBTgl')),
          'SpANo' => $this->input->post('SpANo'),
          'KBKet' => $this->input->post('KBKet'),
          'KBLsUpd' => date("ymdHi"),
          'KBLsUsr' => $this->session->userdata('user_id'),
      );

        //simpan detkb
        if ($KBANo!="" && $KBANo!="0" && strlen($KBANo)>=15) {
            $this->db->query("DELETE FROM detkb WHERE KBANo='$KBANo'");
        }
        $jnsref = $this->input->post("jnsref");
        $noref = $this->input->post("noref");
        $semula = ($this->input->post("semula"));
        $adj = ($this->input->post("adj"));
        $tot = ($this->input->post("tot"));

        for ($i=1; $i <= count($noref); $i++) {
            $det = array(
                'KBANo' => $KBANo,
                'DKBSeq' => $i,
                'DKBJnsRef' => $jnsref[$i],
                'DKBRefNo' => $noref[$i],
                'DKBHrgAdj' => convert_rupiah($adj[$i]),
                'DKBHrgNet' => convert_rupiah($tot[$i]),
            );
            $this->db->insert('detkb',$det);
        }

        //simpan pembayaran
        if ($KBANo!="" && $KBANo!="0" && strlen($KBANo)==15) {
            $this->db->query("DELETE FROM byrkb WHERE BKBANo like '$KBANo%'");
        }
        $BKBTgl = $this->input->post("BKBTgl");
        $TBANo = $this->input->post("TBANo");
        $BKBRefNo = $this->input->post("BSORefNo");
        $BKBBank = $this->input->post("BSOBank");
        $BKBKet = $this->input->post("BSOKet");
        $BKBRp = $this->input->post("BSORp");
        $BKBKbl = $this->input->post("BSOKbl");
        $BKBBiaya = $this->input->post("BSOBiaya");
        if ($BKBRp!="") {
            for ($i=0; $i < count($BKBRp); $i++) {
                if (isset($TBANo[$i])) {
                    $byrkb = array(
                        'BKBANo' => $this->Kontrabon_model->get_byr_id($KBANo),
                        'BKBTgl' => tgl_convert($BKBTgl[$i]),
                        'TBANo' => $TBANo[$i],
                        'BKBRefNo' => $BKBRefNo[$i],
                        'BKBBank' => $BKBBank[$i],
                        'BKBKet' => $BKBKet[$i],
                        'BKBRp' => convert_rupiah($BKBRp[$i]),
                        'BKBKbl' => convert_rupiah($BKBKbl[$i]),
                        'BKBBiaya' => convert_rupiah($BKBBiaya[$i]),
                        'BKBLsUpd' => date("dmyhis"),
                        'BKBLsUsr' => $this->session->userdata('user_id'),
                    );
                    $this->db->insert('byrkb',$byrkb);
                    if ($BKBRefNo[$i]!="") {
                        $this->db->query("update trgiro set GiUsed=GiUsed + '".convert_rupiah($BKBRp[$i])."', 
                            GiRp=GiRp + '".convert_rupiah($BKBRp[$i])."',
                            GiTglTrans='".tgl_convert($BKBTgl[$i])."',
                            GiTglTmpo='".$tempo."'
                            where GiNo='".$BKBRefNo[$i]."'");
                        $this->db->query("UPDATE trtransfer SET 
                            TfUsed=(SELECT SUM(BKBRp)  FROM byrkb WHERE BKBRefNo='".$BKBRefNo[$i]."')
                                WHERE TfANo='".$BKBRefNo[$i]."'");
                        }
                    }
                }
            }

            if ($ket=="i") {
                $this->Kontrabon_model->insert($tr);
                $this->Log_model->log("CREATE KB ".$KBANo." SUPPLIER: ".$this->input->post('SpANo'));
                echo "simpan|".$KBANo;
            } elseif ($ket=="u") {
                $this->Kontrabon_model->update($KBANo, $tr);
                $this->Log_model->log("EDIT KB ".$KBANo." SUPPLIER: ".$this->input->post('SpANo'));
                echo "edit|".$KBANo;
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === FALSE)
            {
                echo "ERROR: ".$this->db->_error_message();
            }
        }

        public function read() 
        {
            $id = $this->input->post("kbano");
            $row = $this->Kontrabon_model->get_by_id($id);
            $tipebyr = $this->db->query("SELECT * FROM mstpbyr WHERE TBLock!='Y' AND TBTrans='K'")->result();
            $databank = $this->db->query("SELECT BnKd as BSOBank FROM msbank")->result();
            $data3 = $this->modal_cari_giro('kontrabon/cari_giro');
            $data4 = $this->modal_cari_tk('kontrabon/cari_tk');
            $data = array(
              'button' => 'Read',
              'KBANo' => isset($row->KBANo) ? $row->KBANo : "",
              'KBTgl' => isset($row->KBTgl) ? $row->KBTgl : "",
              'SpANo' => isset($row->SpANo) ? $row->SpANo : "",
              'SpNm' => isset($row->SpNm) ? $row->SpNm : "",
              'KBKet' => isset($row->KBKet) ? $row->KBKet : "",
              'KBCekInt' => isset($row->KBCekInt) ? $row->KBCekInt : "",
              'KBPrint' => isset($row->KBPrint) ? $row->KBPrint : "",
              'KBLsUpd' => isset($row->KBLsUpd) ? $row->KBLsUpd : "",
              'KBLsUsr' => isset($row->KBLsUsr) ? $row->KBLsUsr : "",
              'data_tipebyr' => $tipebyr,
              'data_bank'   => $databank,
          );
            // $this->posting_kb($id);
            $this->load->view('modal/modal_refgiro', $data3);
            $this->load->view('modal/modal_reftk', $data4);
            $this->load->view('kontrabon/trkb_read', $data);
        }

        private function insert_detjuoto($JoANo = NULL, $AcPKd = NULL, $d = 0, $k=0){
            if ($JoANo!=NULL) {
                $kondisi = array(
                    'JoANo' => $JoANo, 
                    'AcPKd' => $AcPKd 
                );
                $q = $this->db->get_where("detjuoto",$kondisi);
                if ($q->num_rows() > 0) {
                    $q = $q->row();
                    $d = $q->DJoSaldoD + $d;
                    $k = $q->DJoSaldoK + $k;
                    $data = array(
                        'JoANo' => $JoANo, 
                        'AcPKd' => $AcPKd, 
                        'DJoSaldoD' => $d, 
                        'DJoSaldoK' => $k
                    );
                    $this->db->update("detjuoto",$data,$kondisi);
                } else {
                    $this->seq++;
                    $data = array(
                        'JoANo' => $JoANo, 
                        'DJoSeq' => $this->seq, 
                        'AcPKd' => $AcPKd, 
                        'DJoSaldoD' => $d, 
                        'DJoSaldoK' => $k
                    );
                    $this->db->insert("detjuoto",$data);
                }
            }
        }

        function posting_kb($KBANo)
        {
            $this->db->query("DELETE from detjuoto where left(JoANo,15)='$KBANo'");

            //Pembayaran Konta Bon
            $q = $this->db->query("REPLACE INTO trjuoto (SELECT a.BKBANo, a.BKBTgl,CONCAT('Pembayaran Kontrabon : ', c.KBANo,' Supplier:', c.SpANo) FROM byrkb a
                LEFT JOIN mstpbyr b ON a.TBANo=b.TBANo
                LEFT JOIN trkb c ON LEFT(a.BKBANo,15)=c.KBANo
                WHERE c.KBANo = '$KBANo'
                group by a.BKBANo)");

            //insert acp KB (D)
            $q = $this->db->query("REPLACE INTO detjuoto (SELECT a.BKBANo joano,1 djoseq,'" . get_accjuoto("SD1") . "' accpkd,(a.BKBRp-a.BKBKbl) byr,0 FROM byrkb a
                LEFT JOIN mstpbyr b ON a.TBANo=b.TBANo
                LEFT JOIN trkb c ON LEFT(a.BKBANo,15)=c.KBANo
                WHERE c.KBANo = '$KBANo'
                GROUP BY a.BKBANo
                ORDER BY a.BKBTgl ASC, a.BKBANo ASC)");

            //insert acp KB (K)
            $q = $this->db->query("REPLACE INTO detjuoto (SELECT a.BKBANo joano,2 djoseq,b.AcPKd accpkd,0,(a.BKBRp-a.BKBKbl) byr FROM byrkb a
                LEFT JOIN mstpbyr b ON a.TBANo=b.TBANo
                LEFT JOIN trkb c ON LEFT(a.BKBANo,15)=c.KBANo
                WHERE c.KBANo = '$KBANo'
                GROUP BY a.BKBANo
                ORDER BY a.BKBTgl ASC, a.BKBANo ASC)");

            // $q = $this->db->query("");
            // $q = $this->db->query("");
            // $q = $this->db->query("");


            // foreach ($q as $row) {
            //     $this->insert_detjuoto($JoANo,get_accjuoto("SD1"),$row->byr,0);

            //         
            //     $this->insert_detjuoto($JoANo,$row->AcPKd,0,$row->byr);
            //     if ($row->BKBBiaya>0) {
            //             //insert acp biaya (D)
            //         $this->insert_detjuoto($JoANo,get_accjuoto("SD2"),$row->BKBBiaya,0);
            //     } elseif ($row->BKBBiaya<0){
            //             //insert acp biaya (K)
            //         $this->insert_detjuoto($JoANo,get_accjuoto("SK1"),0,$row->BKBBiaya);
            //     }
            // }
                //Posting Pengurangan harga pembelian (T) && Penambahan harga pembelian (T)
                //Posting Pengurangan harga Retur Beli (T) && Penambahan harga Retur Beli (T)

            $q = $this->db->query("SELECT a.KBANo, a.KBTgl, b.dkbjnsref, b.DKBHrgAdj FROM trkb a
                LEFT JOIN detkb b ON a.KBANo=b.KBANo
                WHERE LEFT(a.KBANo,6)='$KBANo'
                ORDER BY a.KBANo ASC, a.KBTgl ASC")->result();
            // $tmp = "";
            // foreach ($q as $row) {
            //     $ket = ""; $joket = ""; $accd = ""; $acck ="";
            //     if ($row->dkbjnsref=="B") {
            //         if ($row->DKBHrgAdj<0) {
            //             $ket = "SUBBL";
            //             $joket = "KB (Pengurangan Nilai Pembelian) : ";
            //             $accd = "TD1"; $acck = "TK1";
            //         } elseif ($row->DKBHrgAdj>0) {
            //             $ket = "ADDBL";
            //             $joket = "KB (Penambahan Nilai Pembelian) : ";
            //             $accd = "TD2"; $acck = "TK2";
            //         }
            //     } elseif ($row->dkbjnsref=="R") {
            //         if ($row->DKBHrgAdj<0) {
            //             $ket = "SUBRB";
            //             $joket = "KB (Pengurangan Nilai Retur Pembelian) : ";
            //             $accd = "TD3"; $acck = "TK3";
            //         } elseif ($row->DKBHrgAdj>0) {
            //             $ket = "ADDRB";
            //             $joket = "KB (Penambahan Nilai Retur Pembelian) : ";
            //             $accd = "TD4"; $acck = "TK4";
            //         }
            //     }
            //     if ($ket!="") {
            //         $JoANo = substr($row->KBTgl,2,6).$row->KBANo.$ket;
            //             //insert trjuoto
            //         if ($tmp!=$JoANo) {
            //             $this->seq = 0; 
            //             $data = array(
            //                 'JoANo' => $JoANo, 
            //                 'JoTgl' => $row->KBTgl, 
            //                 'JoKet' => $joket.$row->KBANo
            //             );
            //             $this->db->insert("trjuoto",$data);
            //             $tmp = $JoANo;
            //         }
            //             //insert acp (D)
            //         $this->insert_detjuoto($JoANo,get_accjuoto($accd),abs($row->DKBHrgAdj),0);
            //             //insert acp (K)
            //         $this->insert_detjuoto($JoANo,get_accjuoto($acck),0,abs($row->DKBHrgAdj));
            //     }
            // }
        }

        function hitung_saldo($tgl)
        {
            $this->db->query("DELETE from posaccper where periode='$tgl'");
            $this->db->query("DELETE from posaccgrp where periode='$tgl'");
            $this->db->query("DELETE from posaccsub where periode='$tgl'");
            $this->db->query("INSERT INTO posaccper (SELECT a.AcPKd,a.AcPNm,b.DJoSeq,'N',IFNULL(SUM(d),0) d,IFNULL(SUM(k),0) k, '$tgl' periode FROM msaccper a
                left join
                (SELECT a.AcPKd,a.DJoSeq,f.AcPNm, a.DJoSaldoD d, a.DJoSaldoK k FROM detjuoto a
                    LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
                    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
                    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
                    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
                    WHERE left(b.JoTgl,6)='$tgl'
                    UNION ALL
                    SELECT a.AcPKd,a.DJmSeq,f.AcPNm, a.DJmSaldoD, a.DJmSaldoK FROM detjuman a
                    LEFT JOIN trjuman b ON a.JmANo=b.JmANo
                    LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
                    LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
                    LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
                    WHERE left(b.JmTgl,6)='$tgl'
                    ) b on a.AcPKd=b.AcPKd
                GROUP BY a.AcPKd)");
            $this->db->query("INSERT INTO posaccgrp (
                SELECT AcGKd, AcGNm, AcGSeq, AcGNL, AcGDK, AcGLock, '$tgl' periode FROM msaccgrp)");

            $this->db->query("INSERT INTO posaccsub (
                SELECT AcSKd, AcSNm, AcSSeq, AcSDK, AcSLock, '$tgl' periode FROM msaccsub)");
        }
        public function update() 
        {
            $id = $this->input->post("KBANo");
            $row = $this->Kontrabon_model->get_by_id($id);
            $data1 = $this->modal_cari_supplier('kontrabon/cari_supplier');
            $data2 = $this->modal_cari_ref('kontrabon/cari_ref');
            $data3 = $this->modal_cari_giro('kontrabon/cari_giro');
            $tipebyr = $this->db->query("SELECT * FROM mstpbyr WHERE TBLock!='Y' AND TBTrans='K'")->result();
            $databank = $this->db->query("SELECT concat(BnKd,'-',BnRek) as BSOBank FROM msbank")->result();
            $data = array(
                'button' => 'Update',
                'action' => site_url('kontrabon/create_action'),
                'KBANo' => $id,
                'BKBANo' => $this->Kontrabon_model->get_byr_id($row->KBANo),
                'KBTgl' => $row->KBTgl,
                'SpANo' => $row->SpANo,
                'SpNm' => $row->SpNm,
                'KBKet' => $row->KBKet,
                'KBCekInt' => $row->KBCekInt,
                'KBPrint' => $row->KBPrint,
                'KBLsUpd' => $row->KBLsUpd,
                'KBLsUsr' => $row->KBLsUsr,
                'data_tipebyr' => $tipebyr,
                'data_bank'   => $databank,
            );

            $this->load->view('kontrabon/trkb_form', $data);
            $this->load->view('modal/modal_supplier', $data1);
            $this->load->view('modal/modal_refkb', $data2);
            $this->load->view('modal/modal_refgiro', $data3);
        }

        public function delete() 
        {
            if ($_POST) {
                $id = $this->input->post("kbano");
                $row = $this->Kontrabon_model->get_by_id($id);
                if ($row) {
                    $this->Kontrabon_model->delete($id);
                    $this->Log_model->log("HAPUS KONTRABON ".$id." SUPPLIER: ".$row->SpANo." ".$row->SpNm);
                    echo "OK";
                } else {
                    echo "notfound";
                }
            } else {
                echo "notfound";
            }
        }

    // ajax
        public function cari_tipe()
        {
            if (!$this->input->is_ajax_request()) {
                exit('No direct script access allowed');
            } else {
                $keyword = $this->input->get("query",TRUE);
                $data = $this->db
                ->join("msbank b","a.TBKd=b.BnKd","LEFT")
                ->where("(TBKd LIKE '%".$keyword."%' OR TBKet LIKE '%".$keyword."%')",NULL,FALSE)
                ->where("TBTrans","K")
                ->where("TBLock","N")
                ->limit(20)
                ->get('mstpbyr a')
                ->result();
                $arr['query'] = $keyword;
                foreach ($data as $row) {
                    $arr['suggestions'][] = array(
                        'value' => $row->TBKd.' - '.$row->TBKet,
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
                    echo json_encode($arr);
                } else {
                    $arr['suggestions'][] = array(
                        'value' => 'Tipe pembayaran tidak ditemukan',
                        'id'    => '',
                        'nama'  => '',
                        'kd'    => '',
                        'nama_bank'  => '',
                        'id_bank'    => '',
                        'kd_bank'    => '',
                        'rek_bank'    => '',
                    );
                    echo json_encode($arr);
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

        function tampil_det_update($akses=null){
            if (!$this->input->is_ajax_request()) {
               exit('No direct script access allowed');
           } else {
            $KBANo = $this->input->post("KBANo");
            $q = $this->Kontrabon_model->tampil_det_update($KBANo);
            $no=0;
            foreach ($q as $row) {
                $no++; $i=$no;
                echo '<tr onclick="edit_det($(this),'.$row->DKBSeq.')">
                <td class="text-center">'.$no.'</td>';
                if ($akses!="read") {
                    echo '<td class="text-center">
                    <a href="javascript:void(0);" title="Hapus" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>
                    </td>';
                }
                echo'
                <td class="text-center">'.$row->DKBJnsRef.'</td>
                <td class="text-center">'.$row->DKBRefNo.'</td>
                <td>'.tgl($row->KBTgl).'</td>
                <td>'.rp($row->DKBHrgNet-$row->DKBHrgAdj).'</td>
                <td class="text-right">
                <span class="penyesuaian">'.$row->DKBHrgAdj.'</span>
                <span class="seq" style="display:none">'.$i.'</span>
                <input type="hidden" class="jnsref" name="jnsref['.$i.']" value="'.$row->DKBJnsRef.'">
                <input type="hidden" class="noref" name="noref['.$i.']" value="'.$row->DKBRefNo.'">
                <input type="hidden" class="tgl" name="tgl['.$i.']" value="'.$row->KBTgl.'">
                <input type="hidden" class="semula" name="semula['.$i.']" value="'.($row->DKBHrgNet-$row->DKBHrgAdj).'">
                <input type="hidden" class="adj" name="adj['.$i.']" value="'.$row->DKBHrgAdj.'">
                <input type="hidden" class="tot" name="tot['.$i.']" value="'.($row->DKBHrgNet-$row->DKBHrgAdj).'">
                </td>
                <td class="text-right">'.rp($row->DKBHrgNet).'</td>
                </tr>';
            }
        }
    }

    function get_detail($akses=NULL){
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
       } else {
        $KBANo = $this->input->post("KBANo");
        $q = $this->Kontrabon_model->get_detail($KBANo);
        foreach ($q as $row) {
            echo '<tr onclick="edit_det($(this),'.$row->DKBSeq.')">';
            if ($akses!="read") {
                echo '
                <td class="text-center">
                <a href="javascript:void(0);" title="Simpan" onclick="tambah_det()" class="btn btn-xs btn-primary edt"><i class="fa fa-save"></i> Simpan</a>
                <a href="javascript:void(0);" title="Edit" onclick="edit_det($(this),'.$row->DKBSeq.')" class="btn btn-xs btn-success sp"><i class="fa fa-pencil"></i> Edit</a>
                <a href="javascript:void(0);" title="Hapus" onclick="hapus_det($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i> Hapus</a>
                </td>';
            }
            echo '
            <td class="text-center">'.$row->DKBJnsRef.'</td>
            <td class="text-center"><a href="javascript:void(0);">'.$row->DKBRefNo.'</a></td>
            <td class="text-center">'.tgl($row->tgl).'</td>
            <td class="text-right">'.rp($row->DKBHrgNet-$row->DKBHrgAdj).'</td>
            <td class="text-right">'.rp($row->DKBHrgAdj).'</td>
            <td class="text-right">'.rp($row->DKBHrgNet).'</td>
            </tr>';
        }
    }
}

function get_detbayar($akses=NULL){
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $KBANo = $this->input->post("KBANo");
    $q = $this->Kontrabon_model->get_detbayar($KBANo);
    foreach ($q as $row) {
        echo '<tr onclick="read_byr($(this))">';
        echo '
        <td class="text-center">'.$row->BKBANo.'</td>
        <td class="text-center">'.tgl($row->BKBTgl).'</td>
        <td class="text-center">
        <span class="tipe">'.$row->TBKd.'</span>
        <span class="id_tipe" style="display:none;">'.$row->TBANo.'</span>
        <span class="tgl" style="display:none;">'.$row->BKBTgl.'</span>
        <input type="hidden" class="inBKBANo" name="BKBANo[]" value="'.$row->BKBANo.'">
        <input type="hidden" class="inBKBTgl" name="BKBTgl[]" value="'.$row->BKBTgl.'">
        <input type="hidden" class="inTBANo" name="TBANo[]" value="'.$row->TBANo.'">
        <input type="hidden" class="inBSORefNo" name="BSORefNo[]" value="'.$row->BSORefNo.'">
        <input type="hidden" class="inBSOBank" name="BSOBank[]" value="'.$row->BKBBank.'">
        <input type="hidden" class="inBSOKet" name="BSOKet[]" value="'.$row->BKBKet.'">
        <input type="hidden" class="inBSORp" name="BSORp[]" value="'.$row->BKBRp.'">
        <input type="hidden" class="inBSOKbl" name="BSOKbl[]" value="'.$row->BKBKbl.'">
        <input type="hidden" class="inBSOBiaya" name="BSOBiaya[]" value="'.$row->BKBTgl.'">
        </td>
        <td class="text-center">'.$row->BKBRefNo.'</td>
        <td class="text-center">'.$row->BKBBank.'</td>
        <td class="text-left">'.$row->BKBKet.'</td>
        <td class="text-right">'.rp($row->BKBRp).'</td>
        <td class="text-right">'.rp($row->BKBKbl).'</td>
        <td class="text-right">'.rp($row->BKBBiaya).'</td>
        <td class="text-right">'.rp($row->BKBBiaya).'</td>
        <td class="text-right text-bold">'.rp($row->BKBRp + $row->BKBBiaya - $row->BKBKbl).'</td>
        </tr>';
    }
}
}

function tambah_det(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $in = $this->Kontrabon_model->insert_det($this->input->post("ket"));
        $this->get_detail();
    }
} 

function cek_cair_giro() {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->db->query("SELECT * FROM  trgiro  WHERE GiNo='".$this->input->post("GiNo")."' and GiTglCair<>''");
        if ($q->num_rows()>0) {
            echo"1";
        }else{
            echo"0";
        }
    }
}

function cek_bayar_giro() {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->db->query("SELECT * FROM byrkb b 
            LEFT JOIN trgiro g ON b.BKBRefNo=g.GiNo
            WHERE g.GiNo='".$this->input->post("giro")."'");
        if ($q->num_rows()>0) {
            echo"1";
        }else{
            echo"0";
        }
    }
}

function tambah_byr(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $tombol = $this->input->post('tombol');
        if ($this->input->post('BKBANo')=="") {
            $BKBANo = $this->Kontrabon_model->get_byr_id($this->input->post('KBANo'));
        }else{
            $BKBANo = $this->input->post('BKBANo');
        }

        $data = array(
            'BKBANo'    => $BKBANo,
            'BKBTgl'    => tgl_convert($this->input->post('BKBTgl')), 
            'TBANo'     => $this->input->post('TBANo'), 
            'BKBRefNo'  => $this->input->post('BKBRefNo'), 
            'BKBBank'   => $this->input->post('BKBBank'), 
            'BKBKet'    => $this->input->post('BKBKet'), 
            'BKBRp'     => convert_rupiah($this->input->post('BKBRp')), 
            'BKBKbl'    => convert_rupiah($this->input->post('BKBKbl')), 
            'BKBBiaya'  => convert_rupiah($this->input->post('BKBBiaya')), 
            'BKBLsUpd'  => date('ymdHi'),
            'BKBLsUsr'  => $this->session->userdata('user_id'),
        );
        if ($tombol=="baru") {
            $this->db->insert("byrkb",$data);
            if ($this->input->post('BKBRefNo')!="") {
                $this->db->query("update trgiro set GiUsed=GiUsed + '".convert_rupiah($this->input->post('BKBRp'))."', 
                    GiRp=GiRp + '".convert_rupiah($this->input->post('BKBRp'))."',
                    GiTglTrans='".tgl_convert($this->input->post('BKBTgl'))."',
                    GiTglTmpo='".tgl_convert($this->input->post('tempo'))."'
                    where GiNo='".$this->input->post('BKBRefNo')."'");
                $this->db->query("UPDATE trtransfer SET 
                    TfUsed=(SELECT SUM(BKBRp)  FROM byrkb WHERE BKBRefNo='".$this->input->post('BKBRefNo')."')
                        WHERE TfANo='".$this->input->post('BKBRefNo')."'");
                }
                echo "simpan|".$BKBANo." ".$this->input->post('TBANo');
            }else if ($tombol=="edit"){
                $BKBRp_lama = convert_rupiah($this->input->post('BKBRp_lama'));
                $BKBRp      = convert_rupiah($this->input->post('BKBRp'));
                $kondisi = array(
                  'BKBANo' => $BKBANo,
                  'TBANo' => $this->input->post("TBANo_lama"),
              );
                $this->db->update("byrkb",$data, $kondisi);
                $girolama = $this->input->post('BKBRefNo_lama');
                if ($this->input->post('TBANo_lama')!=$this->input->post('TBANo')) {
                    $this->db->query("update trgiro set GiUsed=GiUsed - '".$BKBRp_lama."', GiRp=GiRp - '".$BKBRp_lama."' where GiNo='".$girolama."'");
                }
            // update jika giro dirubah nominal
                if ($BKBRp!=$BKBRp_lama) {
                    $this->db->query("update trgiro set GiUsed=GiUsed + '".($BKBRp-$BKBRp_lama)."', GiRp=GiRp + '".($BKBRp-$BKBRp_lama)."'
                      where GiNo='".$this->input->post('BKBRefNo')."'");
                }
                $this->db->query("UPDATE trtransfer SET 
                    TfUsed=(SELECT SUM(BKBRp) FROM byrkb WHERE BKBRefNo='".$this->input->post('BKBRefNo')."')
                        WHERE TfANo='".$this->input->post('BKBRefNo')."'");
                    echo "edit|".$BKBANo." ".$this->input->post('TBANo_lama');
                }


            }
        }

        function get_bayar_id()
        {
            if (!$this->input->is_ajax_request()) {
                exit('No direct script access allowed');
            } else {
                $KBANo = $this->input->post("KBANo");
                echo $this->Kontrabon_model->get_byr_id($KBANo);
            }
        }

        function hapus_byr()
        {
            if (!$this->input->is_ajax_request()) {
                exit('No direct script access allowed');
            } else {
                $BKBANo = $this->input->post("BKBANo");
                $tipe = $this->input->post("tipe");
                $rp = $this->input->post("rp");
                $giro = $this->input->post("giro");
                $this->db->query("DELETE FROM byrkb where BKBANo='".$BKBANo."' and TBANo='".$tipe."'");
                if ($giro!="") {
                    $this->db->query("update trgiro set GiUsed=GiUsed - '".convert_rupiah($rp)."', GiRp=GiRp - '".convert_rupiah($rp)."'
                      where GiNo='".$giro."'");
                    $this->db->query("update trtransfer set TfUsed=TfUsed - '".convert_rupiah($rp)."' where TfANo='".$giro."'");
                }
            }
        }

        function pdf($id = NULL,$ket = NULL)
        {
            if ($id!=NULL) {
                $this->Kontrabon_model->update_print(str_replace("_","/",$id));
                if ($ket=='cek') {
                    $data = array(
                        'data' => $this->Kontrabon_model->get_by_id(str_replace("_","/",$id)),
                        'det'  => $this->Kontrabon_model->get_detail(str_replace("_","/",$id)),
                        'byr'  => $this->Kontrabon_model->get_detbayar(str_replace("_","/",$id)),
                        'ket'    => $ket
                    );
                    $this->load->view('kontrabon/trkb_pdf', $data);
                } else {
                    $this->Kontrabon_model->update_print(str_replace("_","/",$id));
                    $data = array(
                        'data' => $this->Kontrabon_model->get_by_id(str_replace("_","/",$id)),
                        'det'  => $this->Kontrabon_model->get_detail(str_replace("_","/",$id)),
                        'byr'  => $this->Kontrabon_model->get_detbayar(str_replace("_","/",$id)),
                        'ket'    => $ket
                    );
                    $html = $this->load->view('kontrabon/trkb_pdf', $data, TRUE);
                    $this->load->library('pdf');
                    $pdf = $this->pdf->load();
                    $pdf->WriteHTML($html);
                    $pdf->Output();
                }
            } else {
                redirect(site_url('kontrabon'));
            }
        }
        public function getDataJurnal()
        {
            $kode = $this->input->post("kbano");
            $data = $this->db->query("SELECT AcPNm as Akun, 
                DJoSaldoD as Debit, 
                DJoSaldoK as Kredit 
                FROM trjuoto a
                JOIN detjuoto b ON a.JoANo = b.JoANo
                JOIN msaccper c ON b.AcPKd = c.AcPKd
                where left(a.JoANo,15)='$kode'")->result();

        // Mengirim data sebagai respons JSON
            echo json_encode($data);
        }

    }


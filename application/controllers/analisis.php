<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Analisis extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('analisis_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('anl')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'analisis/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'analisis_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('analisis/analisis_home', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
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
        
        $totalRec = 20;
        if ($this->input->post('limit')=='true') {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->analisis_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->analisis_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'analisis/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'analisis_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('analisis/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("IdUmur");
        $row = $this->analisis_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'IdUmur' => isset($row->IdUmur) ? $row->IdUmur : "",
            'sesi' => $this->session->userdata('user_id'),
        );
        $this->load->view('analisis/analisis_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'sesi' => $this->session->userdata('user_id'),
            'autoid' => null,
        );

        $this->load->view('analisis/analisis_form', $data);
    }

    public function create_action() {
        $id = $this->input->post('autoid');
        $user = $this->session->userdata("user_id");
        $ip = $this->input->ip_address();
        $ket = "i";
        if ($id=="" || $id==null) {
            $id = $this->analisis_model->nourut();
            $ket = "i";
        } else {
            $ket = "u";
        }
        $tempo = $this->db->query("SELECT * from umur WHERE user='$user' and ip='$ip'");
        foreach ($tempo->result() as $row) {
            $det = array(
                'IdUmur' => $id,
                'kode' => $row->kode,
                'nama_barang' => $row->nama_barang,
                'sisa_stok' => $row->sisa_stok,
                'tglso' => $row->tglso,
                'tgl_pembelian_pr' => $row->tgl_pembelian_pr,
                'tgl_pembelian_po' => $row->tgl_pembelian_po,
                'poqty' => $row->poqty,
                'tgl_bm_terakhir' => $row->tgl_bm_terakhir,
                'bm_terahir_qty' => $row->bm_terahir_qty,
                'prediksi_bm_tgl' => $row->prediksi_bm_tgl,
                'prediksi_bm_qty' => $row->prediksi_bm_qty,
                'rata2' => $row->rata2,
                'umur' => $row->umur,
                'kategori' => $row->kategori,
                'user' => $this->session->userdata("user_id"),
                'tgl' => date('Ymd'),
                'ip' => $this->input->ip_address(),
            );
            $this->db->insert("detumur",$det);
        }
        $this->db->where("ip", $this->input->ip_address());
        $this->db->where("user", $this->session->userdata("user_id"));
        $this->db->delete("umur");

        $data = array(
            'IdUmur' => $id,
            'ip' => $this->input->ip_address(),
            'user' => $this->session->userdata('username'),
            'Tanggal' => date('Ymd'),
            'LsUpdt' => date('ymdHi'),
        );
        if ($ket=="i") {
            $this->analisis_model->insert($data);
            $this->Log_model->log("CREATE ANALISIS NO. ".$id." ");
            echo "simpan|".$id;
        } elseif ($ket=="u") {
            $this->analisis_model->update($id, $data);
            $this->Log_model->log("EDIT ANALISIS NO. ".$id." ");
            echo "edit|".$id;
        }
    }

    public function update() 
    {
        $id = $this->input->post("BMANo");
        $row = $this->analisis_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'BMANo' => set_value('BMANo', $row->BMANo),
            'BMTgl' => set_value('BMTgl', $row->BMTgl),
            'BMKet' => set_value('BMKet', $row->BMKet),
            'GdANo' => set_value('GdANo', $row->GdANo),
            'BMSJSupp' => set_value('BMSJSupp', $row->BMSJSupp),
            'BMCekInt' => set_value('BMCekInt', $row->BMCekInt),
            'BMPrint' => set_value('BMPrint', $row->BMPrint),
            'BMLsUpd' => set_value('BMLsUpd', $row->BMLsUpd),
            'BMLsUsr' => set_value('BMLsUsr', $row->BMLsUsr),
        );
        $this->load->view('analisis/analisis_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'BMTgl' => $this->input->post('BMTgl',TRUE),
            'BMKet' => $this->input->post('BMKet',TRUE),
            'GdANo' => $this->input->post('GdANo',TRUE),
            'BMSJSupp' => $this->input->post('BMSJSupp',TRUE),
            'BMCekInt' => $this->input->post('BMCekInt',TRUE),
            'BMPrint' => $this->input->post('BMPrint',TRUE),
            'BMLsUpd' => $this->input->post('BMLsUpd',TRUE),
            'BMLsUsr' => $this->input->post('BMLsUsr',TRUE),
        );

        $this->analisis_model->update($this->input->post('BMANo', TRUE), $data);
        $this->Log_model->log("EDIT Analisis No. ".$this->input->post('BMANo',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("BMANo");
        $row = $this->analisis_model->get_by_id($id);
        if (count($row)>0) {
            $this->analisis_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    function simpan_detail()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $data = array(
                'kode' => $this->input->post('pdano'),
                'nama_barang' => $this->input->post('pdnm'),
                'sisa_stok' => $this->input->post('stok'),
                'tglso' => $this->input->post('tglso'),
                'tgl_pembelian_pr' => $this->input->post('tglpr'),
                'tgl_pembelian_po' => $this->input->post('tglpo'),
                'poqty' => $this->input->post('qtypo'),
                'tgl_bm_terakhir' => $this->input->post('tglbm'),
                'bm_terahir_qty' => $this->input->post('qtybm'),
                'prediksi_bm_tgl' => $this->input->post('pbmtgl'),
                'prediksi_bm_qty' => $this->input->post('pbmqty'),
                'rata2' => $this->input->post('rata'),
                'umur' => $this->input->post('turn'),
                'kategori' => $this->input->post('kategori'),
                'user' => $this->session->userdata("user_id"),
                'tgl' => date('Ymd'),
                'ip' => $this->input->ip_address(),
            );
            $this->db->insert("umur", $data);
            echo"ok";
        }
    }
    function tampil_detail($ket="umur")
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $table = "umur";
            if ($ket=="read") {
                $table = "detumur";
            }
            $user = $this->session->userdata("user_id");
            $row = $this->db->select("*")
            ->where("User", $user)
            ->where("ip", $this->input->ip_address())
            ->get($table)->result();
            $no=1;
            foreach ($row as $key) {
                echo"<tr> 
                <td>".$no."</td>
                <td>".$key->kode."</td>
                <td nowrap>".$key->nama_barang."</td>
                <td>".$key->sisa_stok."</td>
                <td>".$key->tglso."</td>
                <td>".$key->tgl_pembelian_pr."</td>
                <td>".$key->tgl_pembelian_po."</td>
                <td> ".$key->poqty."</td>
                <td>".$key->tgl_bm_terakhir."</td>
                <td> ".$key->bm_terahir_qty."</td>
                <td>".$key->prediksi_bm_tgl."</td>
                <td> ".$key->prediksi_bm_qty."</td>
                <td> ".$key->rata2."</td>
                <td nowrap> ".$key->umur."</td>
                <td> ".$key->kategori."</td>";
                if ($ket!="read") {
                    echo'
                    <td class="text-center">
                    <a href="javascript:void(0);" title="Hapus Produk"
                    onclick="hapus_produk($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i> </a></td>
                    </td>';
                }
                echo'</tr>';
                $no++;
            }
        }
    }
    public function hapus_detail() 
    {
        if ($_POST) {
            $this->db->where("kode", $this->input->post('kode'));
            $this->db->where("ip", $this->input->ip_address());
            $this->db->where("user", $this->session->userdata("user_id"));
            $this->db->delete("umur");
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    function get_produk()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id = $this->input->post("pdano");
            $user = $this->session->userdata("user_id");
            $stok = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$id'),0) AS totalstok
                FROM trstok WHERE PdANo='$id' AND GdANo<>'0000'")->row();
            $sqlbm = $this->db->query("SELECT * from trbmrefpo t 
                left join detbmrefpo d on t.BMANo=d.BMANo
                where  d.PdANo='$id'
                order by t.BMTgl desc")->row();
            $BMTgl = isset($sqlbm->BMTgl) ? $sqlbm->BMTgl : date('d/m/Y');
            $tglprediksi=date('d/m/Y', strtotime("+11 days"));
            $sqlpo = $this->db->query("SELECT t.POTgl,d.DPOQty from trpo t
                left join detpo d on t.POANo=d.POANo
                left join msprod p on p.PdANo=d.PdANo
                where  d.PdANo='$id'
                order by t.POTgl desc")->row();
// turn over/umur dr bm - so
            $sqlumur = $this->db->query("SELECT do.SOTgl,DATEDIFF('$BMTgl',do.SOTgl) as umur
                from trso do left join detso ddo on do.SOANo=ddo.SOANo 
                where ddo.PdANo='$id' order by do.SOTgl desc")->row();
            $tglso = isset($sqlumur->SOTgl) ? $sqlumur->SOTgl : "";

    // $timeso = strtotime($tglso);
    // $sodate = date('d-m-Y',$timeso);
            $tgl1 = date('Ymd');
            $tgl2 = date('Ymd', strtotime('-31 days', strtotime($tgl1))); 
    // rata2 jual perbulan
            $sqlso = $this->db->query("SELECT sum(so.DSOQty) as rata
                from detso so left join trso t on t.SOANo=so.SOANo
                left join msprod p on p.PdANo=so.PdANo
                where p.PdANo='$id' and t.SOTgl between '$tgl2' and '$tgl1' ")->row();

            $tgll2 = date('Ymd', strtotime('-31 days', strtotime($tglso))); 

            $sqlso2 = $this->db->query("SELECT sum(so.DSOQty) as rata2
                from detso so left join trso t on t.SOANo=so.SOANo
                left join msprod p on p.PdANo=so.PdANo
                where p.PdANo='$id' and t.SOTgl between '$tgll2' and '$tgl1' ")->row();

            if ($sqlso->rata==0) {
             $rata2=ceil($sqlso2->rata2);
         }else{
             $rata2=ceil($sqlso->rata);
         }

         $arr['SOTgl'] = isset($sqlumur->SOTgl) ? tgl($sqlumur->SOTgl) : "";
         $arr['stok']  = isset($stok->totalstok) ? $stok->totalstok : "0";
         $arr['tglpo'] = isset($sqlpo->POTgl) ? tgl($sqlpo->POTgl) : date('d/m/Y');
         $arr['tglpr'] = isset($sqlpo->POTgl) ? tgl($sqlpo->POTgl) : date('d/m/Y');
         $arr['qtypo'] = isset($sqlpo->DPOQty) ? $sqlpo->DPOQty : "0";
         $arr['tglbm'] = isset($sqlbm->BMTgl) ? tgl($sqlbm->BMTgl) : "2018/12/31";
         $arr['qtybm'] = isset($sqlbm->DBMQty) ? $sqlbm->DBMQty : "0";
         $arr['umur'] = isset($sqlumur->umur) ? abs($sqlumur->umur) : "0";
         $arr['prediksi'] = isset($tglprediksi) ? $tglprediksi : "";
         $arr['prediksiqty'] = isset($sqlbm->DBMQty) ? $sqlbm->DBMQty : "0";
         $arr['rata'] = abs($rata2);
         echo json_encode($arr);
     }
 }
 function cetak($id = NULL)
 {
    if ($id!=NULL) {
        $data = array(
            'key' => $this->analisis_model->get_by_id($id),
            'data'  => $this->analisis_model->get_umur($id),
        );
        $this->load->view('analisis/cetak', $data);
    } else {
        echo "notfound";
    }
}


}


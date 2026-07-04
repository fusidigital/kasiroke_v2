<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bmrefmutasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Bmrefmutasi_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $data = array(
            'data'          => NULL,
            'q'             => NULL,
            'pagination'    => NULL,
            'start'         => 0,
            );
        $this->load->view('template');
        $this->load->view('bmrefmutasi/list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'bmrefmutasi/search?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'bmrefmutasi/search?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'bmrefmutasi/search/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'bmrefmutasi/search/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['total_rows'] = $this->Bmrefmutasi_model->total_rows($q);
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['full_tag_close'] = '<li class="active"><a>Total Record: '.$config['total_rows'].'</a></li></ul>';
        $bkrefrb = $this->Bmrefmutasi_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'data' => $bkrefrb,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );
        $this->load->view('template');
        $this->load->view('bmrefmutasi/list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function read($id) 
    {
        $row = $this->Bmrefmutasi_model->get_by_id(str_replace_first("-","/",$id));
        if (count($row)>0) {
            $data = array(
                'button'    => 'Read',
                'MuANo'     => $row->MuANo,
                'MKANo'     => $row->MKANo,
                'MMANo'     => $row->MMANo,
                'MMKet'     => $row->MMKet,
                'GdKd'      => $row->GdKd,
                'GdANo'     => $row->GdANo,
                'GdNm'      => $row->GdNm,
                'MMTgl'     => tgl($row->MMTgl),
                'MKKet'     => $row->MMKet,
                'MKTgl'     => $row->MMTgl,
                'GdKd1'     => $row->GdKd1,
                'GdKd2'     => $row->GdKd2,
                'GdNm1'     => $row->GdNm1,
                'GdNm2'     => $row->GdNm2,
                );

            $this->load->view('template');
            $this->load->view('bmrefmutasi/read', $data);
            $this->load->view('footer');
            $this->session->unset_userdata('message');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bmrefmutasi'));
        }
    }

    public function create() 
    {
        $data = array(
            'button'    => 'Simpan',
            'MuANo'     => NULL,
            'MKANo'     => NULL,
            'MMANo'     => NULL,
            'MMKet'     => NULL,
            'GdKd'      => NULL,
            'GdANo'     => NULL,
            'GdNm'      => NULL,
            'MMTgl'     => date('d/m/Y'),
            'MKKet'     => NULL,
            'MKTgl'     => NULL,
            'GdKd1'     => NULL,
            'GdKd2'     => NULL,
            'GdNm1'     => NULL,
            'GdNm2'     => NULL,
            );

        $this->Bmrefmutasi_model->clearTmp();
        $this->load->view('template');
        $this->load->view('bmrefmutasi/form', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    
    public function update($id) 
    {
        $row = $this->Bmrefmutasi_model->get_by_id(str_replace_first("-","/",$id));
        if ($row) {
            $data = array(
                'button'    => 'Update',
                'MuANo'     => $row->MuANo,
                'MKANo'     => $row->MKANo,
                'MMANo'     => $row->MMANo,
                'MMKet'     => $row->MMKet,
                'GdKd'      => $row->GdKd,
                'GdANo'     => $row->GdANo,
                'GdNm'      => $row->GdNm,
                'MMTgl'     => tgl($row->MMTgl),
                'MKKet'     => $row->MMKet,
                'MKTgl'     => $row->MMTgl,
                'GdKd1'     => $row->GdKd1,
                'GdKd2'     => $row->GdKd2,
                'GdNm1'     => $row->GdNm1,
                'GdNm2'     => $row->GdNm2,
                );

            $this->load->view('template');
            $this->load->view('bmrefmutasi/form', $data);
            $this->load->view('footer');
            $this->session->unset_userdata('message');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bmrefmutasi'));
        }
    }
    
    public function create_action()
    {
        $user = $this->session->userdata("user_id");
        $data = array(
            'MMTgl' => tgl_convert($this->input->post("tgl")),
            'MMKet' => $this->input->post('mmket',TRUE),
            'GdANo' => $this->input->post('GdANo',TRUE),
            'MMLsUpd' => date('ymdHi'),
            'MMLsUsr' => $user,
            );

        $pdno = $this->input->post('pd');
        $pdseri = $this->input->post('pdseri_mm');
        $qtymm_lama = $this->input->post('qtymm_lama');
        $dmuqty = $this->input->post('dmuqty');
        $qtymm = $this->input->post('qtymm');
        $MKANo = $this->input->post('MKANo');
        $MuANo = $this->input->post('MuANo');
        $MMANo = $this->input->post('MMANo');
        $gdano = $this->input->post('GdANo');

        $this->Bmrefmutasi_model->update($MMANo,$data);
        $this->db->delete("detmutasibm",array('MMANo' => $MMANo, 'QtyMasuk' => 0));
        for ($i=0; $i < count($pdno); $i++) { 
            if ($qtymm[$i]!=$qtymm_lama[$i]) {
                $this->db->delete("detmutasibm",array('MMANo' => $MMANo, 'PdANo' => $pdno[$i]));
                //insert detbk
                if ($qtymm[$i]>0) {
                    $data = array(
                        'MMANo'     => $MMANo,  
                        'PdANo'     => $pdno[$i], 
                        'PdSeri'    => $pdseri[$i], 
                        'QtyMutasi' => $dmuqty[$i],  
                        'QtyMasuk'  => $qtymm[$i],  
                        );
                    $this->db->insert("detmutasibm",$data);
                }
                //update DMuQtyTerima tabel detmutasi
                $upqty = $qtymm[$i] - $qtymm_lama[$i];
                $this->db->query("UPDATE detmutasi SET DMuQtyTerima = DMuQtyTerima + (".$upqty.") 
                    WHERE MuANo='".$MuANo."' AND PdANo='".$pdno[$i]."'");
                //update trstok
                $kondisi = array(
                    'GdANo'     => $gdano, 
                    'PdANo'     => $pdno[$i], 
                    'PdSeri'    => $pdseri[$i], 
                    );
                $q = $this->db->where($kondisi)->get("trstok");
                if ($q->num_rows()>0) {
                    $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$upqty.") 
                        WHERE GdANo='".$gdano."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
                }
            }
        }

        if ($this->input->post("btn")=="Simpan") {
            $this->session->set_userdata('message', 'BM REF BK MUTASI <strong>'.$MMANo.'</strong> berhasil disimpan');
            $this->Log_model->log("CREATE BM REF BK MUTASI ".$MMANo." DARI GUDANG: ".$this->input->post('GdKd1')." KE ".$this->input->post('GdKd2'));
        } else {
            $this->session->set_userdata('message', 'BM REF BK MUTASI <strong>'.$MMANo.'</strong> berhasil di-update');
            $this->Log_model->log("EDIT BM REF BK MUTASI ".$MMANo." DARI GUDANG: ".$this->input->post('GdKd1')." KE ".$this->input->post('GdKd2'));
        }
        //redirect(site_url('bmrefmutasi/search?q='.urlencode($MKANo)));
        redirect(site_url('bmrefmutasi/read/'.str_replace("/","-",$MMANo)));
    }

    public function delete() 
    {
        if ($_POST) {
            $id = $this->input->post("hapus");
            $row = $this->Bmrefmutasi_model->get_by_id($id);
            if (count($row)>0) {
                $q = $this->db->select("b.*, a.GdANo")
                ->from("trmutasibm a")
                ->join("detmutasibm b","a.MMANo=b.MMANo","INNER")
                ->where("a.MMANo",$id)
                ->get()->result();
                foreach ($q as $data) {
                    //update qtybk tabel detpo
                    $ex = explode("-", $id);
                    $muano = $ex[0];
                    $qty = $data->QtyMasuk;
                    $this->db->query("UPDATE detmutasi SET DMuQtyTerima = DMuQtyTerima - (".$qty.") 
                        WHERE MuANo='".$muano."' AND PdANo='".$data->PdANo."'");
                    //update trstok
                    $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$qty.") 
                        WHERE GdANo='".$data->GdANo."' AND PdANo='".$data->PdANo."' 
                        AND PdSeri='".$data->PdSeri."'");
                }
                $this->Bmrefmutasi_model->delete($id);
                $this->session->set_userdata('message', 'BM REF. MUTASI <strong>'.$id.'</strong> berhasil dihapus');
                $this->Log_model->log("HAPUS BM REF. MUTASI ".$id." GUDANG: ".$row->GdKd." ".$row->GdNm);
                redirect(site_url('bmrefmutasi'));
            } else {
                $this->session->set_userdata('message', 'BM REF. MUTASI <strong>'.$id.'</strong> tidak ditemukan');
                redirect(site_url('bmrefmutasi'));
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bmrefmutasi'));
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        if ($id!=NULL) {
            if ($ket=='cek') {
                $data = array(
                    'data' => $this->Bmrefmutasi_model->get_by_id(str_replace_first("-","/",$id)),
                    'pd'  => $this->Bmrefmutasi_model->get_produk(str_replace_first("-","/",$id)),
                    'ket'    => $ket
                    );
                $this->load->view('bmrefmutasi/pdf', $data);
            } else {
                $this->Bmrefmutasi_model->update_print(str_replace_first("-","/",$id));
                $data = array(
                    'data' => $this->Bmrefmutasi_model->get_by_id(str_replace_first("-","/",$id)),
                    'pd'  => $this->Bmrefmutasi_model->get_produk(str_replace_first("-","/",$id)),
                    'ket'    => $ket
                    );
                $html = $this->load->view('bmrefmutasi/pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bmrefmutasi'));
        }
    }

    #ajax
    public function cari_ref($gd=NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->Bmrefmutasi_model->cari_ref($gd,$keyword);
            $arr['query'] = $keyword;
            foreach ($data->result() as $row) {
                $arr['suggestions'][] = array(
                    'value'     =>$row->MKANo.' - Dari '.$row->GdKd1.' Ke '.$row->GdKd2,
                    'id'        =>$row->MKANo,
                    'tglmk'     =>tgl($row->MKTgl),
                    'mkket'     =>$row->MKKet,
                    'GdKd1'     =>$row->GdKd1,
                    'GdNm1'     =>$row->GdNm1,
                    'GdKd2'     =>$row->GdKd2,
                    'GdNm2'     =>$row->GdNm2,
                    'MuANo'     =>$row->MuANo,
                    );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'     =>"Nomor Mutasi tidak ditemukan",
                    'id'        =>'',
                    'tglmk'     =>'',
                    'mkket'     =>'',
                    'GdKd1'     =>'',
                    'GdNm1'     =>'',
                    'GdKd2'     =>'',
                    'GdNm2'     =>'',
                    'MuANo'     =>$row->MuANo,
                    );
                echo json_encode($arr);
            }
        }
    }

    public function get_bmrefmutasi_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $muano = $this->input->post("muano");
            $mkano = $this->input->post("mkano");
            if ($muano!="" && $mkano!= "") {
                $id = $this->Bmrefmutasi_model->get_new_id($muano,$mkano);
                echo $id;
            } else {
                echo "";
            }
        }
    }

    public function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $mmano = $this->input->post("MMANo");
            $data = $this->Bmrefmutasi_model->get_detail($mmano);
            foreach ($data as $row) {
                echo '<tr '.($row->QtyMasuk!=NULL?'class=""':'').'>';
                echo '
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td class="text-center">'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>';
                if ($akses!='read') {
                    echo '<td class="text-center" style="width:200px">
                    <input type="text" name="pdseri_mm[]" class="form-control input-sm text-center" value="'.$row->PdSeri.'">
                </td>';
            } else {
                echo '<td class="text-center">'.$row->PdSeri.'</td>';
            }
            echo '<td class="text-center">'.$row->DMuQty.'</td>
            <td class="text-center bg-danger">'.($row->QtyKeluar==NULL?0:$row->QtyKeluar).'</td>
            <td class="text-center bg-success">'.$row->DMuQtyTerima.'</td>';
            if ($akses!='read') {
                $dis = "";
                if ($row->DMuQty==$row->DMuQtyTerima) {
                    $dis = "readonly";
                }
                echo '<td class="text-center" style="width:100px">
                <input type="hidden" name="pd[]" value="'.$row->PdANo.'">
                <input type="hidden" name="dmuqty[]" value="'.$row->DMuQty.'">
                <input type="hidden" name="qtymm_lama[]" value="'.($row->QtyMasuk==NULL?0:$row->QtyMasuk).'">
                <input type="number" '.$dis.' min="0" class="form-control input-sm" name="qtymm[]" value="'.($row->QtyMasuk==NULL?0:$row->QtyMasuk).'">
            </td>';
        } else {
            echo '<td class="text-center success">'.($row->QtyMasuk==NULL?0:$row->QtyMasuk).'</td>';
        }
        echo '</tr>';
                //NB : Sdh Kirim BLM
    }
}
}
    #end of ajax

}


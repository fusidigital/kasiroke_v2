<?php



if (!defined('BASEPATH'))

    exit('No direct script access allowed');



class Booking extends CI_Controller

{

    function __construct()

    {

        parent::__construct();

        $this->load->model(array('Booking_model','Log_model'));

        $this->load->library('form_validation');

        cek_session();

    }



    public function index($act = "", $id = "")

    {

        if(cek_akses('bs')!='1'){ redirect('home','refresh'); };

        $this->load->library('Ajax_pagination');

        //pagination configuration

        $config['target']      = '#tbl_data';

        $config['base_url']    = base_url().'booking/search';

        $this->ajax_pagination->initialize($config);

        

        //get the posts data

        $data = array(

            'act'       => $act,

            'id_sct'    => $id, 

            'booking_data'=> NULL,

            'q'         => NULL,

            'pagination'=> NULL,

            'total_rows'=> NULL,

            'start'     => NULL,

        );



        $this->load->view('template');

        $this->load->view('booking/detbook_list', $data);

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

            $totalRec = $this->Booking_model->total_rows($q, $param);

        }

        $order = "ASC";

        if ($this->input->post('desc')=="true") {

            $order = "DESC";

        }

        $bo = $this->Booking_model->get_limit_data($this->perPage, $start, $q, $param, $order);

        

        //pagination configuration

        $config['target']      = '#tbl_data';

        $config['keyword']     = '#keyword';

        $config['num_links']   = 3;

        $config['base_url']    = base_url().'booking/search';

        $config['total_rows']  = $totalRec;

        $config['per_page']    = $this->perPage;

        $this->ajax_pagination->initialize($config);

        

        //get the posts data

        $data = array(

            'booking_data' => $bo,

            'q' => $q,

            'pagination' => $this->ajax_pagination->create_links(),

            'total_rows' => $config['total_rows'],

            'start' => $start,

        );



        //load the view

        $this->load->view('booking/ajax_list', $data, FALSE);

    }



    public function cari(){

        $keyword = $this->input->get("query",TRUE);

        $data = $this->db->query("SELECT * FROM msprod p

            LEFT JOIN msmerk m ON m.MrANo=p.MrANo

            LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo

            LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo

            where p.PdSmbk='N' AND (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') order by p.PdNm limit 20");



        $arr['query'] = $keyword;

        foreach($data->result() as $row){

            $arr['suggestions'][] = array(

                'value' =>$row->PdANo.'-'.$row->PdNm,

                'id' =>$row->PdANo,

                'nama' =>$row->PdNm,

                'satuan' =>$row->PdSat,

                'merk' =>$row->MrNm,

                'fml' =>$row->PdFormula,

                'hpp' =>$row->PdHrgBeliNet,

            );

        }

        if ($data->num_rows()>0) {

            echo json_encode($arr);

        } else { // jika tidak ditemukan

            $arr['suggestions'][] = array(

                'value' =>"Produk tidak ditemukan",

                'id' =>"",

                'nama' =>"",

                'satuan' =>"",

                'merk' =>"",

                'hpp' =>"",   

            );

            echo json_encode($arr);

        }

    }

    public function read()

    {

        $id = $this->input->post("BoANo");

        $row = $this->Booking_model->get_by_id($id);

        $data = array(

          'BoANo' => isset($row->BoANo) ? $row->BoANo : "",

          'SOANo' => isset($row->SOANo) ? $row->SOANo : "",

          'SOTgl' => isset($row->SOTgl) ? tgl($row->SOTgl) : "",

          'SOCsNm' => isset($row->SOCsNm) ? $row->SOCsNm : "",

          'SOTipe' => isset($row->SOTipe) ? $row->SOTipe : "",

          'BoTgl' => isset($row->BoTgl) ? tgl($row->BoTgl) : "",

          'BoTglExp' => isset($row->BoTglExp) ? tgl($row->BoTglExp) : "",

          'BoKet' => isset($row->BoKet) ? $row->BoKet : "",

          'user' => $this->Log_model->lastuser('trbook','BoLsUsr','BoANo',str_replace("_","/",$id)),

          'BoLsUpd' => isset($row->BoLsUpd) ? $row->BoLsUpd : "",

          'BoStsExp' => isset($row->BoStsExp) ? $row->BoStsExp : "",

          

      );

        $this->load->view('booking/detbook_read', $data);

    }

    public function update() 

    {

        $id = $this->input->post("BoANo");

        $row = $this->Booking_model->get_by_id($id);

        $data = array(

            'button' => 'Update',

            'action' => 'create_action',

            'BoTgl' => isset($row->BoTgl) ? tgl($row->BoTgl) : "",

            'BoTglExp' => isset($row->BoTglExp) ? tgl($row->BoTglExp) : "",

            'BoKet' => isset($row->BoKet) ? ($row->BoKet) : "",

            'BoANo' => isset($row->BoANo) ? ($row->BoANo) : "",

          'SOANo' => isset($row->SOANo) ? $row->SOANo : "",

          'SOTgl' => isset($row->SOTgl) ? tgl($row->SOTgl) : "",

          'SOCsNm' => isset($row->SOCsNm) ? $row->SOCsNm : "",

          'SOTipe' => isset($row->SOTipe) ? $row->SOTipe : "",



            'user' => $this->Log_model->lastuser('trbook','BoLsUsr','BoANo',str_replace("_","/",$id)),

            'BoLsUpd' => isset($row->BoLsUpd) ? $row->BoLsUpd : "",

            'BoStsExp' => isset($row->BoStsExp) ? $row->BoStsExp : "",

        );

        $this->load->view('booking/detbook_form', $data);

    }

    public function create() 

    {

        $data = array(

            'button' => 'Simpan',

            'action' => site_url('booking/create_action'),

            'BoANo' => null,

            'SOANo' => null,

            'SOTgl' => null,

            'SOTipe' => null,

            'SOCsNm' => null,

            'SOTgl' => null,

            'BoTgl' => set_value('BoTgl'),

            'BoTglExp' => set_value('BoTglExp'),

            'BoKet' => set_value('BoKet'),

            'user' => null,

            'BoLsUpd' =>  null,

            'BoStsExp' =>  null,

        );

        $this->load->view('booking/detbook_form', $data);

    }

    public function create_action()

    {

        $tgl = substr(tgl_convert($this->input->post('BoTgl',TRUE)),2,4);

        $BoANo = $this->input->post('BoANo');

        $ket = "i";

        if ($BoANo=="" || $BoANo==null) {

            $BoANo = $this->Booking_model->nourut("BO");

            $ket = "i";

        } else {

            $ket = "u";

        }

        $produks = $this->input->post("inPdANo");

        $seqs = $this->input->post("seq");

        $pdseri = $this->input->post("inpdseri");

        $DBoQty = $this->input->post("inDBoQty");

        $lepas = $this->input->post("inlepas");

        $lepas_lama = $this->input->post("inlepas_lama");

        $qty_lama = $this->input->post('inqty_lama');

        $valid_stok = true;

        for ($i=1; $i <= count($produks); $i++) {

            $cek_stok = $this->db->query("SELECT SUM(a.QtyAwal+a.QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok

                WHERE GdANo='0000' AND PdANo='".$produks[$i]."' AND PdSeri='".$pdseri[$i]."'),0) AS stok,b.PdJasa, b.PdNm 

                FROM trstok a 

                left join msprod b on a.PdANo=b.PdANo

                WHERE b.PdANo='".$produks[$i]."' AND a.PdSeri='".$pdseri[$i]."'

                and GdANo<>'0000'")->row();

            $stok = isset($cek_stok->stok)?$cek_stok->stok:0;

            $upqty = $DBoQty[$i]-$lepas[$i];

            $cek_update = $DBoQty[$i]-$qty_lama[$i];

            if ($stok < $upqty && $cek_update > 0 && $cek_stok->PdJasa=="N") {

                $valid_stok = false;

                echo "Produk : ".$produks[$i]." ".$cek_stok->PdNm;

                echo "\nSeri : ".$pdseri[$i];

                echo "\nQuantity produk tidak mencukupi";

                echo "\nAkan Booking : ".$upqty;

                $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 

                    WHERE PdANo='".$produks[$i]."' AND PdSeri='".$pdseri[$i]."' AND GdANo<>'0000'")->row();

                $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);

                echo "\nStok Total : ".$stok_total." (".$stok.")";

                $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 

                    WHERE PdANo='".$produks[$i]."' AND PdSeri='".$pdseri[$i]."' AND GdANo='0000'")->row();

                $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);

                echo "\nBooking : ".$stok_booking;

                echo "\nQTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking);

                break;

            }

        }



        if ($valid_stok) {

            //simpan detbook

            if ($BoANo!="" && $BoANo!="0" && strlen($BoANo)==15) {

                $this->db->trans_start();

                $this->db->query("DELETE FROM detbook WHERE BoANo='$BoANo'");

                for ($i=1; $i <= count($produks); $i++) {

                    $lps = isset($lepas[$i])?$lepas[$i]:0;

                    $det = array(

                        'BoANo' => $BoANo,

                        'DBoSeq' => $seqs[$i],

                        'PdANo' => $produks[$i],

                        'PdSeri' => $pdseri[$i],

                        'DBoQty' => convert_rupiah($DBoQty[$i]),

                        'DBoQtyLepas' => convert_rupiah($lps),

                    );

                    $this->db->insert('detbook', $det);

                    //update trstok

                    $kondisi = array(

                        'GdANo'     => '0000',

                        'PdANo'     => $produks[$i],

                        'PdSeri'    => $pdseri[$i],

                    );

                    $q = $this->db->where($kondisi)->get("trstok");

                    if ($q->num_rows()==0) {

                        $stk = array(

                            'GdANo'     => '0000',

                            'PdANo'     => $produks[$i],

                            'PdSeri'    => $pdseri[$i],

                            'QtyAwal'   => '0',

                            'QtyUpdate' => ($DBoQty[$i]-$lps),

                        );

                        $this->db->insert("trstok",$stk);

                    }

                }



                $tr = array(

                   'BoANo'        => $BoANo,

                   'BoTgl'        => tgl_convert($this->input->post("BoTgl")),

                   'BoTglExp'     => tgl_convert($this->input->post("BoTglExp")),

                   'BoKet'        => $this->input->post('BoKet'),

                   'BoPrint'      => '0',

                   'BoLsUpd'      => date("ymdHi"),

                   'BoLsUsr'      => $this->session->userdata("user_id"),

                   'SOANo'        => $this->input->post('so'),

               );

                if ($ket=="i") {

                    $this->Booking_model->insert($tr);

                    echo"simpan|".$BoANo;

                    $this->Log_model->log("CREATE BOOKING ".$BoANo);

                } elseif ($ket=="u") {

                    $this->Booking_model->update($BoANo, $tr);

                    echo"edit|".$BoANo;

                    $this->Log_model->log("EDIT BOOKING ".$this->input->post('BoANo'));

                }



                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE)

                {

                    echo "ERROR: ".$this->db->_error_message();

                }



                //update stok booking

                $this->db->query("UPDATE trstok s

                    INNER JOIN 

                    (SELECT  b.PdANo, b.PdSeri, '0000' GdANo, 0 QtyAwal, SUM(b.DBoQty-b.DBoQtyLepas) QtyUpdate, c.QtyUpdate stok FROM trbook a

                    LEFT JOIN detbook b ON a.BoANo=b.BoANo

                    LEFT JOIN trstok c ON c.PdANo=b.PdANo AND c.PdSeri=b.PdSeri AND c.GdANo='0000'

                    GROUP BY b.PdANo, b.PdSeri

                    HAVING QtyUpdate!=stok) a

                    ON s.PdANo=a.PdANo AND s.PdSeri=a.PdSeri AND s.GdANo='0000'

                    SET s.QtyUpdate=a.QtyUpdate");

            }

        }

    }

    public function get_formula()

    {

        $id = $this->input->post("id");

        $seq = $this->input->post("seq");

        $inseq = $this->input->post("inseq");

        $qty_paket = $this->input->post("qty");

        $akses = $this->input->post("akses");

        $dtfml = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*")

        ->from("mspdformula a")

        ->join("msprod b","a.DetPdANo=b.PdANo")

        ->join("mspdhrg c","b.PdANo=c.PdANo")

        ->join("msmerk d","b.MrANo=d.MrANo","left")

        ->where("a.PdANo",$id)

        ->get()->result();

        $i=0;

        foreach ($dtfml as $row) {

            $i++;

            echo '<tr onclick="read_detail($(this),'.$seq.')">';

            echo '<td class="text-center">'.$seq.'</td>

            <td class="text-center">

            <a href="javascript:void(0);" title="Hapus Produk" 

            onclick="delete_detail($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>

            <td>'.$row->PdANo.'</td>

            <td>'.$row->PdNm.'</td>

            <td>'.$row->MrNm.'</td>

            <td>'.$row->PdSat.'</td>

            <td></td>

            <td>'.$row->DetQty*$qty_paket.'</td>

            <td class="text-right">

            <span class="lepas">0</span>

            <input type="hidden" class="seq" name="seq['.$seq.']" value="'.$seq.'">

            <input type="hidden" class="inPdANo" name="inPdANo['.$seq.']" value="'.$row->PdANo.'">

            <input type="hidden" class="inpdseri" name="inpdseri['.$seq.']" value="">

            <input type="hidden" class="inDBoQty" name="inDBoQty['.$seq.']" value="'.($row->DetQty*$qty_paket).'">

            <input type="hidden" class="inlepas" name="inlepas['.$seq.']" value="0">

            <input type="hidden" class="inlepas_lama" name="inlepas_lama['.$seq.']" value="0">

            <input type="hidden" class="inqty_lama" name="inqty_lama['.$seq.']" value="0">

            </td>

            </tr>';

            $seq++; 

        }

    }

#ajax

    function tambah_produk()

    {

        if (!$this->input->is_ajax_request()) {

            exit('No direct script access allowed');

        } else {

         $in = $this->Booking_model->insert_detbo();

         $this->Booking_model->insert_no_bo($this->input->post("BoANo"));

     }

 }



 function simpan_boso(){

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {



     $so = $this->Booking_model->isexist_so_no($this->input->post("so"));

     $this->db->where("BoANo", $this->input->post("BoANo"));

     $this->db->delete("detbook");

     foreach ($so as $row) {

        $data=array(

            'BoANo' => $this->input->post("BoANo"),

            'PdANo'    => $row->PdANo,

            'DBoQty'    => $row->DSOQty,

            'PdSeri'    => $row->PdSeri        

        );

        $this->db->insert("detbook",$data);

    }

}

}



function get_produk($akses=null)

{  

  if (!$this->input->is_ajax_request()) {

     exit('No direct script access allowed');

 } else {

    $q = $this->Booking_model->tampil_produk($this->input->post("BoANo"));

    $no=0;

    foreach ($q as $row) {

        $no++;

        echo '<tr onclick="read_detail($(this),'.$row->DBoSeq.')">

        <td class="text-center">'.$no.'</td>';

        if ($akses!='read') {

            echo'<td class="text-center">

            <a href="javascript:void(0);" title="Hapus Produk" onclick="delete_detail($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>

            </td>';

        }

        echo'<td class="text-center">'.$row->PdANo.'</td>

        <td>'.$row->PdNm.'</td>

        <td>'.$row->MrNm.'</td>

        <td>'.$row->PdSat.'</td>

        <td>'.$row->PdSeri.'</td>

        <td class="text-center">'.$row->DBoQty.'</span></td>

        <td class="text-center">

        <span class="lepas">'.$row->DBoQtyLepas.'</span>

        <input type="hidden" class="seq" name="seq['.$no.']" value="'.$row->DBoSeq.'">

        <input type="hidden" class="inPdANo" name="inPdANo['.$no.']" value="'.$row->PdANo.'">

        <input type="hidden" class="inpdseri" name="inpdseri['.$no.']" value="'.$row->PdSeri.'">

        <input type="hidden" class="inDBoQty" name="inDBoQty['.$no.']" value="'.$row->DBoQty.'">

        <input type="hidden" class="inqty_lama" name="inqty_lama['.$no.']" value="'.($row->DBoQty==NULL?0:$row->DBoQty).'">

        <input type="hidden" class="inlepas" name="inlepas['.$no.']" value="'.$row->DBoQtyLepas.'">

        <input type="hidden" class="inlepas_lama" name="inlepas_lama['.$no.']" value="'.$row->DBoQtyLepas.'">

        </td>

        </tr>';

    }

}

}

function ambil_so($akses=null)

{

  if (!$this->input->is_ajax_request()) {

   exit('No direct script access allowed');

} else {

    $q = $this->Booking_model->produk_so($this->input->post("soano"));

    // echo "<pre>";var_dump($q);die;

    $no=1; $tmp = "";

    foreach ($q as $row) {

        if($row->qty>0) {

            $tmp .= '<tr onclick="read_detail($(this),'.$row->DSOSeq.')">

            <td class="text-center">'.$no++.'</td>';

            if ($akses!='read') {

                $tmp .= '<td class="text-center">

                <a href="javascript:void(0);" title="Hapus Produk" onclick="delete_detail($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>

                </td>';

            }

            $tmp .= '<td class="text-center">'.$row->PdANo.'</td>

            <td>'.$row->PdNm.'</td>

            <td>'.$row->MrNm.'</td>

            <td>'.$row->PdSat.'</td>

            <td>'.$row->PdSeri.'</td>

            <td class="text-center">'.$row->qty.'</span></td>

            <td class="text-center">

            <span class="lepas">0</span>

            <input type="hidden" class="seq" name="seq['.$row->DSOSeq.']" value="'.$row->DSOSeq.'">

            <input type="hidden" class="inPdANo" name="inPdANo['.$row->DSOSeq.']" value="'.$row->PdANo.'">

            <input type="hidden" class="inpdseri" name="inpdseri['.$row->DSOSeq.']" value="'.$row->PdSeri.'">

            <input type="hidden" class="inDBoQty" name="inDBoQty['.$row->DSOSeq.']" value="'.$row->DSOQty.'">

            <input type="hidden" class="inqty_lama" name="inqty_lama['.$row->DSOSeq.']" value="0">

            <input type="hidden" class="inlepas" name="inlepas['.$row->DSOSeq.']" value="0">

            <input type="hidden" class="inlepas_lama" name="inlepas_lama['.$row->DSOSeq.']" value="0">

            </td>

            </tr>';

        }

    } 

    echo $tmp;

}

}

public function cek_stok()

{

    if (!$this->input->is_ajax_request()) {

       exit('No direct script access allowed');

   } else {

    $bo = $this->input->post("bo");

    $tgl = tgl_convert($this->input->post("tgl"));

    $row = $this->Booking_model->get_by_id($bo);



    if (count($row)>0) {

        $data = $this->Booking_model->get_detdo($bo);

        $valid_stok = true;

        foreach ($data as $row) {

            $cek_stok = $this->db->query("SELECT (a.QtyAwal+a.QtyUpdate) stok,b.PdJasa FROM trstok a

                left join msprod b on a.PdANo=b.PdANo

                WHERE b.PdJasa='N' and a.GdANo='".$row->GdANo."' 

                AND a.PdANo='".$row->PdANo."' AND a.PdSeri='".$row->PdSeri."'")->row();

            $stok = isset($cek_stok->stok)?$cek_stok->stok:0;



            if ($stok < $row->DDOQty && $row->PdJasa=="N") {

                $valid_stok = false;

                echo "Produk : ".$row->PdANo." ".$row->PdNm;

                echo "\nSeri : ".$row->PdSeri;

                echo "\nQuantity produk tidak mencukupi";

                echo "\nAkan BK : ".$row->DDOQty;

                echo "\nQTY Gudang : ".$stok;

                $stok_total = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 

                    WHERE PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();

                $stok_total = (isset($stok_total->stok)?$stok_total->stok:0);

                echo "\nStok Total : ".$stok_total;

                $stok_booking = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate) stok FROM trstok 

                    WHERE GdANo='0000' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'")->row();

                $stok_booking = (isset($stok_booking->stok)?$stok_booking->stok:0);

                echo "\nBooking : ".$stok_booking;

                echo "\nQTY Tersedia (Stok Total - Booking) : ".($stok_total - $stok_booking);

                break;

            }                    

        }



        if ($valid_stok) {

            foreach ($data as $row) {

                //update trstok

                $this->db->query("UPDATE trstok SET QtyUpdate = QtyUpdate - (".$row->DDOQty.") 

                    WHERE GdANo='".$row->GdANo."' AND PdANo='".$row->PdANo."' AND PdSeri='".$row->PdSeri."'");

            }

            echo "OK"; 

            //Sukses

        }

    } else {

       echo "NF"; 

       //Tidak Ditemkan (Not Found)

   }

}

}

function lepas_bo()

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $qty =  $this->input->post("qtylepas");

        $qty1 = $this->input->post("qty");



        $data = array(

            'PdANo' => $this->input->post("PdANo"),

            'QtyAwal' => $qty-$qty1,

        );



        $this->db->where('GdANo', '0000')

        ->where('PdSeri', $this->input->post("seri"))

        ->where('PdANo', $this->input->post("PdANo"))

        ->update('trstok',$data);



        $data1 = array(

            'DBoQtyLepas' => $this->input->post("qty"),

        );

        $this->db->where('PdSeri', $this->input->post("seri"))

        ->where('PdANo', $this->input->post("PdANo"))

        ->where('BoANo', $this->input->post("BoANo"))

        ->update('detbook',$data1);

    }

}

//Hapus detail po (detpo)

function hapus_bo()

{

    if (!$this->input->is_ajax_request()) {

        exit('No direct script access allowed');

    } else {

        $kondisi = array(

            'BoANo' => $this->input->post("BoANo"),

            'PdANo' => $this->input->post("PdANo")

        );

        $this->Booking_model->delete_detbo($kondisi);

    }

}



public function update_action() 

{

    $this->_rules();

    if ($this->form_validation->run() == FALSE) {

        $this->update($this->input->post('BoANo', TRUE));

    } else {

        $data = array(

            'BoTgl' => $this->input->post('BoTgl', TRUE),

            'BoTglExp' => $this->input->post('BoTglExp', TRUE),

            'BoKet' => $this->input->post('BoKet', TRUE),

            'BoANo' => $this->input->post('BoANo', TRUE),

        );



        $this->Booking_model->update($this->input->post('BoANo', TRUE), $data);

        $this->session->set_userdata('message', 'BO <strong>'.$this->input->post('BoANo').'</strong> berhasil Diubah');

        redirect(site_url('booking'));

    }

}



public function delete()

{

    if ($_POST) {

        $id = $this->input->post("BoANo");

        $row = $this->Booking_model->get_by_id($id);

        if (count($row)>0) {

            $q = $this->db->select("*")

            ->from("trbook a")

            ->join("detbook b","a.BoANo=b.BoANo","INNER")

            ->where("a.BoANo",$id)

            ->get()->result();

            foreach ($q as $row) {

                $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate-(".($row->DBoQty-$row->DBoQtyLepas).")

                    WHERE GdANo='0000' AND PdSeri='".$row->PdSeri."' AND PdANo='".$row->PdANo."'");

                //log hisstok

                $dthisstok = array(

                    'noref' => $id, 

                    'PdANo' => $row->PdANo, 

                    'PdSeri' => $row->PdANo, 

                    'GdANo' => "0000", 

                    'in' => (-1*($row->DBoQty-$row->DBoQtyLepas)), 

                    'out' => 0,

                    'tanggal' => $row->BoTgl,

                    'lastupdate' =>date('ymdHi'),

                    'lastuser' => $this->session->userdata("user_id"),

                    'ket' => $row->BoKet,

                );

                $jnstr = "DELETE BOOKING";

                $this->Log_model->in_hisstok($jnstr,$dthisstok);

            }

        }

        $this->Booking_model->delete(str_replace("_","/",$id));

        $this->Log_model->log("HAPUS BOOKING ".$id);

        echo "OK";

    } else{

        echo "notfound";

    }

}





function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')

{

    if ($id!=NULL) {

        if ($tipe=='pdf') {

            $data = array(

                'databo' => $this->Booking_model->get_by_id(str_replace("-","/",$id)),

                'detail'  => $this->Booking_model->tampil_produk(str_replace("-","/",$id)),

                'ket'    => $ket

            );

            $html = $this->load->view('booking/cetak_pdf', $data, TRUE);

            $this->load->library('pdf');

            $pdf = $this->pdf->load();

            $pdf->WriteHTML($html);

            $pdf->Output();

        } else {

            $data = array(

                'databo' => $this->Booking_model->get_by_id(str_replace("-","/",$id)),

                'detail'  => $this->Booking_model->tampil_produk(str_replace("-","/",$id)),

                'ket'    => $ket

            );

            $this->load->view('booking/cetak_pdf', $data);

        }

    } else {

        echo "notfound";

    }

}



public function so(){

    $keyword = $this->input->get("query",TRUE);

    $data = $this->db->query("SELECT * FROM trso t

        where t.SOPos='N' AND t.SOANo like '%".$keyword."%'

        group by t.SOANo desc limit 20");



    $arr['query'] = $keyword;

    foreach($data->result() as $row){

        $arr['suggestions'][] = array(

            'value' =>$row->SOANo.' - '.$row->SOCsNm,

            'id' =>$row->SOANo,

            'csnm' =>$row->SOCsNm,

            'sotgl' =>tgl($row->SOTgl),

            'sotipe' =>$row->SOTipe,

        );

    }

    if ($data->num_rows()>0) {

        echo json_encode($arr);

    } else { 

        $arr['suggestions'][] = array(

            'value' =>"SO tidak ditemukan",

            'id' =>"",

            'csnm' =>"",

            'sotgl' =>"",

            'sotipe' =>"",

        );

        echo json_encode($arr);

    }

}

public function cariseri($kode=null){

    $keyword = $this->input->get("query",TRUE);

    $data = $this->db->query("SELECT * FROM `trstok` 

        where PdANo='$kode'

        GROUP BY `PdSeri` limit 30");



    $arr['query'] = $keyword;

    foreach($data->result() as $row){

        $arr['suggestions'][] = array(

            'value' =>$row->PdSeri,

            'id' =>$row->PdSeri,

        );

    }

    if ($data->num_rows()>0) {

        echo json_encode($arr);

    } else {

        $arr['suggestions'][] = array(

            'value' =>"Seri tidak ditemukan",

            'id' =>"",

        );

        echo json_encode($arr);

    }

}

public function lepas_all()

{

    $BoANo = $this->input->post('BoANo');

    $q = $this->db->query("SELECT * FROM detbook WHERE BoANo='$BoANo'");

    foreach ($q->result() as $row) {

        $this->db->query("UPDATE detbook

            SET DBoQtyLepas=".$row->DBoQty."

            WHERE BoANo='".$BoANo."' 

            AND PdSeri='".$row->PdSeri."' 

            AND PdANo='".$row->PdANo."'");



        $this->db->query("UPDATE trstok 

            SET QtyUpdate=QtyUpdate - ".$row->DBoQty."

            WHERE GdANo='0000' 

            AND PdSeri='".$row->PdSeri."' 

            AND PdANo='".$row->PdANo."'");

    }

    $tr = array(

                'BoLsUpd'      => date("ymdHi"),

                'BoLsUsr'      => $this->session->userdata("user_id")

            );

    $this->Booking_model->update($BoANo, $tr);
    $this->Log_model->log("LEPAS BOOKING ".$this->input->post('BoANo'));

    echo "OK";

}





}



